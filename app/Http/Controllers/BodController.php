<?php

namespace App\Http\Controllers;

use App\Services\BodCsReport;
use App\Services\BodReport;
use App\Support\BodNarrative;
use App\Support\CsvDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BodController extends Controller
{
    private const STAGES = ['cold' => 'Cold', 'warm' => 'Warm', 'hot' => 'Hot', 'closing' => 'Closing', 'unclassified' => 'Belum ditandai'];

    /** Count key => label and the label of the count its percentage is based on. */
    private const MOVES = ['up' => ['Naik tahap', ''], 'marked' => ['Baru ditandai', 'Naik tahap'], 'hot' => ['Masuk ke Hot', 'Naik tahap'], 'closing' => ['Masuk ke Closing', 'Naik tahap'], 'down' => ['Turun tahap', '']];

    public function __construct(private readonly BodReport $report, private readonly BodCsReport $csReport) {}

    public function show(Request $request): Response
    {
        $filters = $this->filters($request);

        return Inertia::render('Bod/Index', [
            'filters' => $filters,
            'branchOptions' => collect($this->report->permittedBranches($request->user()))
                ->map(fn (string $name, int $id): array => ['id' => $id, 'name' => $name])->values(),
            // Requested by the page after it opens, so it can show a skeleton and offer a retry.
            'report' => Inertia::optional(function () use ($request, $filters): array {
                $report = $this->report->build($request->user(), $filters['branch'], $filters['from'], $filters['to']);
                $cs = $this->csReport->build($request->user(), $filters['branch'], $filters['from'], $filters['to']);
                unset($report['outcomes_by_branch'], $report['directions_by_branch']);

                return [...$report, 'cs' => $cs, 'narratives' => [...$report['narratives'], 'cs' => BodNarrative::cs($cs)]];
            }),
        ]);
    }

    /** One row per branch and measure. Total rows are flagged in "Jenis baris" so a sum does not count them twice. */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        if ($request->input('view') === 'cs') {
            return $this->exportCs($request, $filters);
        }
        $report = $this->report->build($request->user(), $filters['branch'], $filters['from'], $filters['to']);
        $branches = array_values(array_filter($report['branches'], fn (array $branch): bool => $filters['branch'] === null || $branch['id'] === $filters['branch']));
        $emptyOutcomes = fn (string $outcome): array => ['total' => 0, 'factors' => array_map(fn (array $factor): array => [...$factor, 'count' => 0], $report['outcomes'][$outcome]['factors'])];

        $moves = array_column($report['moves']['branches'], null, 'id');

        $scopes = array_map(fn (array $branch): array => [
            'Cabang', $branch['name'], $branch,
            $report['outcomes_by_branch'][(int) $branch['id']] ?? ['closing' => $emptyOutcomes('closing'), 'loss' => $emptyOutcomes('loss')],
            $moves[$branch['id']] ?? null, $report['directions_by_branch'][(int) $branch['id']] ?? [],
        ], $branches);
        if ($filters['branch'] === null) {
            $scopes[] = ['Total', 'Semua cabang', $report['totals'], $report['outcomes'], $report['moves']['totals'], $report['moves']['directions']];
        }

        $period = [$filters['from'] ?? 'Seluruh periode', $filters['to'] ?? 'Seluruh periode', Carbon::parse($report['generated_at'])->timezone('Asia/Jakarta')->format('Y-m-d H:i').' WIB'];
        $rows = [];
        foreach ($scopes as [$type, $name, $counts, $outcomes, $moved, $directions]) {
            $add = function (string $group, string $label, int $count, ?int $base, string $baseLabel, string $dateBasis) use (&$rows, $period, $type, $name): void {
                $rows[] = [...$period, $type, CsvDownload::text($name), $group, $label, $count, $base ? number_format($count / $base * 100, 1, ',', '') : '', $baseLabel, $dateBasis];
            };
            $add('Indikator', 'Lead aktif', $counts['total'], null, '', 'Tanggal lead');
            $add('Indikator', 'Kualifikasi lengkap', $counts['complete'], $counts['total'], 'Lead aktif', 'Tanggal lead');
            $add('Indikator', 'Follow-up terjadwal', $counts['scheduled'], $counts['total'], 'Lead aktif', 'Tanggal lead');
            foreach (self::STAGES as $key => $label) {
                $add('Tahap', $label, $counts[$key], $counts['total'], 'Lead aktif', 'Tanggal lead');
            }
            foreach (self::MOVES as $key => [$label, $baseLabel]) {
                $add('Perpindahan tahap', $label, $moved[$key] ?? 0, $baseLabel === '' ? null : ($moved['up'] ?? 0), $baseLabel, 'Tanggal perpindahan');
            }
            foreach (self::STAGES as $start => $startLabel) {
                foreach (self::STAGES as $end => $endLabel) {
                    if ($start !== $end) {
                        $add('Arah perpindahan', "{$startLabel} ke {$endLabel}", $directions[$start][$end] ?? 0, null, '', 'Tanggal perpindahan');
                    }
                }
            }
            foreach (['closing' => 'Closing', 'loss' => 'Loss'] as $outcome => $label) {
                $add('Hasil akhir', "Hasil {$label}", $outcomes[$outcome]['total'], null, '', 'Tanggal hasil dicatat');
                foreach ($outcomes[$outcome]['factors'] as $factor) {
                    $add("Faktor {$label}", $factor['label'], $factor['count'], $outcomes[$outcome]['total'], "Hasil {$label}", 'Tanggal hasil dicatat');
                }
            }
        }

        return CsvDownload::make(
            'dashboard-bod-'.($filters['from'] ? "{$filters['from']}-sd-{$filters['to']}" : 'seluruh-periode').'.csv',
            ['Periode dari', 'Periode sampai', 'Data per', 'Jenis baris', 'Cabang', 'Kelompok', 'Nama', 'Jumlah', 'Persentase', 'Dasar persentase', 'Dasar tanggal'],
            $rows,
        );
    }

    /**
     * One row per CS. Leads without a linked CS name and the total are flagged in "Jenis baris".
     *
     * @param  array{branch: int|null, period: string, from: string|null, to: string|null}  $filters
     */
    private function exportCs(Request $request, array $filters): StreamedResponse
    {
        $report = $this->csReport->build($request->user(), $filters['branch'], $filters['from'], $filters['to']);
        $percent = fn (int $count, int $base): string => $base ? number_format($count / $base * 100, 1, ',', '') : '';
        $period = [$filters['from'] ?? 'Seluruh periode', $filters['to'] ?? 'Seluruh periode', now('Asia/Jakarta')->format('Y-m-d H:i').' WIB'];
        $line = fn (string $type, string $name, string $branch, array $row, string $cause = '', string $pairs = ''): array => [
            ...$period, $type, CsvDownload::text($name), CsvDownload::text($branch), $row['total'],
            $row['followed'], $percent($row['followed'], $row['total']), $row['complete'], $percent($row['complete'], $row['total']),
            ...array_map(fn (string $stage): int => $row[$stage], array_keys(self::STAGES)),
            $percent($row['closing'], $row['total']), $row['scheduled'], $row['overdue'], $row['worked'] ?? '', $row['up'], $row['marked'], $row['down'],
            $row['outcomes']['closing']['total'] ?? '', $row['outcomes']['closing']['factors'][0]['label'] ?? '',
            $row['outcomes']['loss']['total'] ?? '', $row['outcomes']['loss']['factors'][0]['label'] ?? '', CsvDownload::text($cause), CsvDownload::text($pairs),
        ];
        $rows = [];
        foreach ($report['rows'] as $row) {
            if ($row['name'] !== null) {
                $rows[] = $line($row['kind'] === 'account' ? 'CS' : 'CS tanpa akun', $row['name'], $row['branch'], $row);
            }
        }
        // The page shows one row for each of these groups; the file keeps them per branch.
        foreach ($report['pairs'] as $group) {
            $rows[] = $line('Ditangani dua CS', 'Ditangani dua CS', $group['branch'], $group['row'], '', implode('; ', array_map(fn (array $pair): string => "{$pair['name']} ({$pair['total']})", $group['causes'])));
        }
        foreach ($report['unlinked'] as $unlinked) {
            $rows[] = $line('Belum terhubung', 'Belum terhubung ke CS', $unlinked['branch'], $unlinked['row'], implode('; ', array_map(
                fn (array $cause): string => $cause['label'].($cause['name'] === null ? '' : ": {$cause['name']}")." ({$cause['total']})",
                $unlinked['causes'],
            )));
        }
        $rows[] = $line('Total', 'Semua CS', $filters['branch'] === null ? 'Semua cabang' : $this->report->permittedBranches($request->user())[$filters['branch']], $report['totals']);

        return CsvDownload::make(
            'dashboard-bod-cs-'.($filters['from'] ? "{$filters['from']}-sd-{$filters['to']}" : 'seluruh-periode').'.csv',
            ['Periode dari', 'Periode sampai', 'Data per', 'Jenis baris', 'CS', 'Cabang', 'Lead', 'Sudah di-follow up', 'Sudah di-follow up (%)', 'Kualifikasi lengkap', 'Kualifikasi lengkap (%)', ...array_values(self::STAGES), 'Closing (%)', 'Terjadwal', 'Jadwal terlewat', 'Lead dikerjakan', 'Naik tahap', 'Baru ditandai', 'Turun tahap', 'Hasil closing', 'Alasan closing terbanyak', 'Hasil loss', 'Alasan loss terbanyak', 'Penyebab belum terhubung', 'Pasangan CS'],
            $rows,
        );
    }

    /** @return array{branch: int|null, period: string, from: string|null, to: string|null} */
    private function filters(Request $request): array
    {
        $data = $request->validate([
            'branch' => ['nullable', 'integer'],
            'period' => ['nullable', Rule::in(['today', 'yesterday', 'month', 'custom', 'all'])],
            'from' => ['nullable', 'required_if:period,custom', 'date_format:Y-m-d'],
            'to' => ['nullable', 'required_if:period,custom', 'date_format:Y-m-d', 'after_or_equal:from'],
        ], [
            'from.*' => 'Isi tanggal mulai yang valid.',
            'to.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
            'to.*' => 'Isi tanggal akhir yang valid.',
        ]);
        $branch = isset($data['branch']) ? (int) $data['branch'] : null;
        abort_if($branch !== null && ! array_key_exists($branch, $this->report->permittedBranches($request->user())), 403);

        $period = $data['period'] ?? 'month';
        $today = now('Asia/Jakarta');
        [$from, $to] = match ($period) {
            'today' => [$today->toDateString(), $today->toDateString()],
            'yesterday' => [$today->copy()->subDay()->toDateString(), $today->copy()->subDay()->toDateString()],
            'custom' => [(string) $data['from'], (string) $data['to']],
            'all' => [null, null],
            default => [$today->copy()->startOfMonth()->toDateString(), $today->toDateString()],
        };

        return ['branch' => $branch, 'period' => $period, 'from' => $from, 'to' => $to];
    }
}
