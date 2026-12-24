<?php

namespace App\Http\Controllers;

use App\Services\BodReport;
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

    public function __construct(private readonly BodReport $report) {}

    public function show(Request $request): Response
    {
        $filters = $this->filters($request);

        return Inertia::render('Bod/Index', [
            'filters' => $filters,
            'branchOptions' => collect($this->report->permittedBranches($request->user()))
                ->map(fn (string $name, int $id): array => ['id' => $id, 'name' => $name])->values(),
            // Requested by the page after it opens, so it can show a skeleton and offer a retry.
            'report' => Inertia::optional(fn (): array => collect($this->report->build($request->user(), $filters['branch'], $filters['from'], $filters['to']))
                ->except(['outcomes_by_branch', 'directions_by_branch'])->all()),
        ]);
    }

    /** One row per branch and measure. Total rows are flagged in "Jenis baris" so a sum does not count them twice. */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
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
