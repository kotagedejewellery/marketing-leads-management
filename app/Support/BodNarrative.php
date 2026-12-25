<?php

namespace App\Support;

use App\Services\BodCsReport;

/**
 * Rule-based reading notes for the BOD dashboard. Every sentence restates a count from the filtered
 * report; none claims a cause the data does not hold. A tab without data gets no note.
 *
 * @phpstan-type Counts array{total: int, cold: int, warm: int, hot: int, closing: int, unclassified: int, complete: int, scheduled: int}
 * @phpstan-type BranchCounts array{id: int|null, name: string, total: int, cold: int, warm: int, hot: int, closing: int, unclassified: int, complete: int, scheduled: int}
 * @phpstan-type BranchMoves array{id: int|null, name: string, up: int, advanced: int, marked: int, hot: int, closing: int, down: int}
 * @phpstan-type Outcome array{total: int, factors: list<array{key: string, label: string, count: int}>}
 * @phpstan-type Note array{analisa: string, kesimpulan: string, rekomendasi: string}
 */
final class BodNarrative
{
    private const STAGES = ['cold' => 'Cold', 'warm' => 'Warm', 'hot' => 'Hot', 'closing' => 'Closing', 'unclassified' => 'Belum ditandai'];

    /** Next step for the most recorded loss reason. */
    private const LOSS_ACTIONS = [
        'price_expectation' => 'Tawarkan dua pilihan desain dengan rincian harga sejak penawaran pertama',
        'production_time' => 'Sampaikan perkiraan waktu pengerjaan sejak awal percakapan',
        'design_mismatch' => 'Tinjau model yang diminta pelanggan dan lengkapi pilihan katalognya',
        'material_budget' => 'Siapkan pilihan kadar dan bahan untuk beberapa rentang budget',
        'trust_issue' => 'Sertakan testimoni, sertifikat, dan informasi garansi dalam penawaran',
        'slow_response' => 'Tinjau waktu respons CS dan pembagian jam jaga',
        'bought_elsewhere' => 'Minta CS mencatat alasan pelanggan memilih toko lain',
        'budget_cancelled' => 'Tawarkan pilihan dengan harga lebih ringan dan jadwalkan kontak ulang',
        'ghosting' => 'Tetapkan jadwal kontak ulang untuk lead yang berhenti membalas',
        'partner_discussion' => 'Siapkan ringkasan penawaran yang mudah dibagikan ke pasangan atau keluarga',
        'buyback' => 'Pisahkan permintaan buyback dari lead pembelian',
        'survey' => 'Jadwalkan kontak ulang mendekati tanggal pemakaian pelanggan',
        'selecting_model' => 'Jadwalkan kontak ulang setelah katalog dikirim',
        'nusantara_overbudget' => 'Siapkan pilihan Nusantara untuk beberapa rentang budget',
        'diamond_overbudget' => 'Siapkan pilihan berlian untuk beberapa rentang budget',
        'wait_weekend' => 'Konfirmasi janji kunjungan toko menjelang akhir pekan',
        'inaccessible_store' => 'Tawarkan konsultasi online untuk pelanggan yang sulit datang ke toko',
        'other' => 'Minta CS melengkapi catatan pada alasan “Lainnya” agar penyebabnya bisa dikelompokkan',
    ];

    /**
     * @param  list<BranchCounts>  $branches
     * @param  Counts  $totals
     * @param  Counts  $selected
     * @param  array{closing: Outcome, loss: Outcome}  $outcomes
     * @param  array{since: string|null, branches: list<BranchMoves>, totals: array{up: int, advanced: int, marked: int, hot: int, closing: int, down: int}, directions: array<string, array<string, int>>}  $moves
     * @param  int|null  $hotOutsidePeriod  null when the report covers every period
     * @return array{ringkasan: Note|null, cabang: Note|null, hasil: Note|null}
     */
    public static function build(array $branches, array $totals, array $selected, ?string $branchName, array $outcomes, array $moves, ?int $hotOutsidePeriod): array
    {
        // Notes name real branches only; leads without a source branch stay in the totals.
        $named = array_values(array_filter($branches, fn (array $branch): bool => $branch['id'] !== null && $branch['total'] > 0));

        return [
            'ringkasan' => $selected['total'] > 0 ? self::summary($named, $selected, $branchName, $hotOutsidePeriod) : null,
            'cabang' => $selected['total'] > 0 ? self::withMoves(self::branches($named, $totals, $selected, $branchName), $moves, $branchName) : null,
            'hasil' => $outcomes['closing']['total'] + $outcomes['loss']['total'] > 0 ? self::outcomes($outcomes) : null,
        ];
    }

    /**
     * @param  list<BranchCounts>  $branches
     * @param  Counts  $selected
     * @return Note
     */
    private static function summary(array $branches, array $selected, ?string $branchName, ?int $hotOutsidePeriod): array
    {
        $stage = array_key_first(self::STAGES);
        foreach (array_keys(self::STAGES) as $key) {
            $stage = $selected[$key] > $selected[$stage] ? $key : $stage;
        }
        $analysis = sprintf('%s dari %s %s (%s) berada pada tahap %s.', self::number($selected[$stage]), self::number($selected['total']), $hotOutsidePeriod === null ? 'lead aktif' : 'lead yang masuk pada periode ini', self::percent($selected[$stage], $selected['total']), self::STAGES[$stage]);
        if ($branchName === null && count($branches) > 1) {
            $ranked = self::rank($branches, $stage);
            if ($ranked[0][$stage] > $ranked[1][$stage]) {
                $analysis .= sprintf(' %s mencatat %s, terbanyak di antara %d cabang.', $ranked[0]['name'], self::number($ranked[0][$stage]), count($branches));
            }
        }

        $incomplete = $selected['total'] - $selected['complete'];
        $conclusion = $incomplete > 0
            ? sprintf('Kualifikasi %s lead (%s) belum lengkap. Kesiapan beli mereka belum bisa dinilai dari catatan ini.', self::number($incomplete), self::percent($incomplete, $selected['total']))
            : 'Kualifikasi semua lead aktif sudah lengkap.';

        $unscheduled = $selected['total'] - $selected['scheduled'];
        if ($selected['hot'] > 0) {
            $leaders = $branchName === null
                ? array_slice(array_filter(self::rank($branches, 'hot'), fn (array $branch): bool => $branch['hot'] > 0), 0, 2)
                : [];
            $recommendation = sprintf('Hubungi %s lead Hot lebih dulu', self::number($selected['hot']))
                .(count($leaders) > 1 ? ', mulai dari '.self::join(array_map(fn (array $branch): string => "{$branch['name']} (".self::number($branch['hot']).')', $leaders)) : '')
                .'. Pastikan setiap lead memiliki jadwal tindak lanjut.';
        } elseif ($unscheduled > 0) {
            $recommendation = sprintf('Tetapkan jadwal tindak lanjut untuk %s lead yang belum terjadwal.', self::number($unscheduled));
        } else {
            $recommendation = 'Tinjau jadwal yang sudah lewat dan perbarui tahap setiap lead setelah dihubungi.';
        }
        if ($hotOutsidePeriod > 0) {
            $recommendation .= sprintf(' Ada juga %s lead Hot di luar periode ini yang masih aktif.', self::number($hotOutsidePeriod));
        }

        return ['analisa' => $analysis, 'kesimpulan' => $conclusion, 'rekomendasi' => $recommendation];
    }

    /**
     * @param  list<BranchCounts>  $branches
     * @param  Counts  $totals
     * @param  Counts  $selected
     * @return Note
     */
    private static function branches(array $branches, array $totals, array $selected, ?string $branchName): array
    {
        $unscheduled = $selected['total'] - $selected['scheduled'];
        $conclusion = $unscheduled > 0
            ? sprintf('%s lead aktif belum memiliki jadwal di sistem. Jadwal kosong belum membuktikan bahwa CS tidak menghubungi pelanggan.', self::number($unscheduled))
            : 'Semua lead aktif sudah memiliki jadwal tindak lanjut di sistem.';

        if ($branchName !== null) {
            return [
                'analisa' => sprintf('%s memiliki %s lead aktif, %s dari seluruh lead yang ditampilkan. %s sudah terjadwal dan %s lengkap kualifikasinya.', $branchName, self::number($selected['total']), self::percent($selected['total'], $totals['total']), self::number($selected['scheduled']), self::number($selected['complete'])),
                'kesimpulan' => $conclusion,
                'rekomendasi' => $selected['hot'] > 0
                    ? sprintf('Minta supervisor %s meninjau %s lead Hot dan mencocokkan riwayat percakapan dengan jadwal di Lead Control.', $branchName, self::number($selected['hot']))
                    : sprintf('Minta supervisor %s meninjau lead Warm yang belum terjadwal dan melengkapi kualifikasinya.', $branchName),
            ];
        }

        $analysis = sprintf('%s dari %s lead aktif sudah terjadwal (%s).', self::number($totals['scheduled']), self::number($totals['total']), self::percent($totals['scheduled'], $totals['total']));
        $byScheduled = self::rank($branches, 'scheduled');
        if (count($byScheduled) > 1 && $byScheduled[0]['scheduled'] > $byScheduled[1]['scheduled']) {
            $analysis = sprintf('%s mencatat %s dari %s lead terjadwal (%s).', $byScheduled[0]['name'], self::number($byScheduled[0]['scheduled']), self::number($totals['scheduled']), self::percent($byScheduled[0]['scheduled'], $totals['scheduled']));
        }
        $withoutSchedule = array_values(array_filter($branches, fn (array $branch): bool => $branch['scheduled'] === 0));
        if ($withoutSchedule !== [] && $totals['scheduled'] > 0) {
            $analysis .= sprintf(' %s memiliki %s lead aktif tanpa jadwal yang tercatat.', self::join(array_column($withoutSchedule, 'name')), self::number(array_sum(array_column($withoutSchedule, 'total'))));
        }

        $hotWithoutSchedule = array_sum(array_column($withoutSchedule, 'hot'));
        if ($hotWithoutSchedule > 0) {
            $recommendation = sprintf('Minta supervisor %s meninjau %s lead Hot. Cocokkan riwayat percakapan dengan jadwal di Lead Control.', self::join(array_column(array_filter($withoutSchedule, fn (array $branch): bool => $branch['hot'] > 0), 'name')), self::number($hotWithoutSchedule));
        } elseif ($branches !== []) {
            $lowest = $branches[0];
            foreach ($branches as $branch) {
                $lowest = $branch['complete'] / $branch['total'] < $lowest['complete'] / $lowest['total'] ? $branch : $lowest;
            }
            $recommendation = sprintf('Mulai pelengkapan kualifikasi dari %s: baru %s dari %s lead yang lengkap (%s).', $lowest['name'], self::number($lowest['complete']), self::number($lowest['total']), self::percent($lowest['complete'], $lowest['total']));
        } else {
            $recommendation = 'Lengkapi cabang sumber pada lead yang belum memilikinya.';
        }

        return ['analisa' => $analysis, 'kesimpulan' => $conclusion, 'rekomendasi' => $recommendation];
    }

    /**
     * Adds the leads that moved up from a marked stage; a first marking is not progress.
     *
     * @param  Note  $note
     * @param  array{since: string|null, branches: list<BranchMoves>, totals: array{up: int, advanced: int, marked: int, hot: int, closing: int, down: int}, directions: array<string, array<string, int>>}  $moves
     * @return Note
     */
    private static function withMoves(array $note, array $moves, ?string $branchName): array
    {
        $named = array_values(array_filter($moves['branches'], fn (array $branch): bool => $branch['id'] !== null && ($branchName === null || $branch['name'] === $branchName)));
        usort($named, fn (array $a, array $b): int => $b['advanced'] <=> $a['advanced']);
        $advanced = $branchName === null ? $moves['totals']['advanced'] : ($named[0]['advanced'] ?? 0);
        if ($advanced > 0) {
            $leads = count($named) > 1 && $named[0]['advanced'] > $named[1]['advanced']
                ? sprintf(', terbanyak di %s (%s)', $named[0]['name'], self::number($named[0]['advanced']))
                : '';
            $note['analisa'] .= sprintf(' %s lead naik antar tahap di luar yang baru ditandai%s.', self::number($advanced), $leads);
        }

        return $note;
    }

    /**
     * @param  array{closing: Outcome, loss: Outcome}  $outcomes
     * @return Note
     */
    private static function outcomes(array $outcomes): array
    {
        ['closing' => $closing, 'loss' => $loss] = $outcomes;
        $analysis = 'Belum ada hasil closing yang tercatat pada periode ini.';
        if ($closing['total'] > 0) {
            $top = array_slice(array_filter($closing['factors'], fn (array $factor): bool => $factor['count'] > 0), 0, 2);
            $analysis = sprintf('Dari %s hasil closing, %s.', self::number($closing['total']), self::join(array_map(fn (array $factor): string => self::number($factor['count'])." mencatat “{$factor['label']}”", $top)));
        }

        if ($loss['total'] === 0) {
            return [
                'analisa' => $analysis,
                'kesimpulan' => 'Belum ada hasil loss yang tercatat, sehingga alasan pelanggan tidak melanjutkan belum bisa dibandingkan.',
                'rekomendasi' => 'Pastikan CS mencatat hasil dan alasan setiap kali pelanggan tidak melanjutkan.',
            ];
        }

        $topLoss = $loss['factors'][0];

        return [
            'analisa' => $analysis,
            'kesimpulan' => sprintf('“%s” muncul pada %s dari %s loss (%s). Angka ini hanya menjelaskan loss yang alasannya tercatat.', $topLoss['label'], self::number($topLoss['count']), self::number($loss['total']), self::percent($topLoss['count'], $loss['total'])),
            'rekomendasi' => (self::LOSS_ACTIONS[$topLoss['key']] ?? self::LOSS_ACTIONS['other']).'. Bandingkan porsinya pada periode berikutnya.',
        ];
    }

    /**
     * Notes on recorded work per CS. They name a CS only to say where help is needed, never as a ranking.
     *
     * @param  array{rows: list<array{id: int|null, name: string|null, branch: string, total: int, overdue: int}>, unlinked: list<array{branch: string, total: int}>, totals: array{total: int, followed: int, overdue: int}, accounts: int, active_accounts: int}  $report
     * @return Note|null
     */
    public static function cs(array $report): ?array
    {
        $totals = $report['totals'];
        if ($totals['total'] === 0) {
            return null;
        }
        $named = array_values(array_filter($report['rows'], fn (array $row): bool => $row['id'] !== null));
        usort($named, fn (array $a, array $b): int => $b['overdue'] <=> $a['overdue']);
        $branches = array_values(array_filter($report['unlinked'], fn (array $branch): bool => $branch['total'] > 0));
        usort($branches, fn (array $a, array $b): int => $b['total'] <=> $a['total']);
        $unlinked = array_sum(array_column($branches, 'total'));
        $waiting = $totals['total'] - $totals['followed'];

        $recommendation = match (true) {
            ($named[0]['overdue'] ?? 0) > 0 => sprintf('Minta supervisor membantu %s (%s) meninjau %s jadwal yang terlewat.', $named[0]['name'], $named[0]['branch'], self::number($named[0]['overdue'])),
            $waiting > 0 => sprintf('Minta CS menghubungi dan mencatat %s lead yang belum pernah di-follow up.', self::number($waiting)),
            default => 'Tinjau tahap dan kualifikasi lead setelah setiap follow-up.',
        };
        if ($unlinked > 0) {
            $recommendation .= sprintf(' Minta admin menghubungkan %s lead ke CS yang tepat', self::number($unlinked))
                .(count($branches) > 1 && $branches[0]['branch'] !== BodCsReport::NO_BRANCH ? sprintf(', terbanyak di %s (%s).', $branches[0]['branch'], self::number($branches[0]['total'])) : '.');
        }

        return [
            'analisa' => sprintf('%s dari %s lead (%s) sudah di-follow up dan dicatat CS.', self::number($totals['followed']), self::number($totals['total']), self::percent($totals['followed'], $totals['total']))
                .($report['accounts'] > 0 ? sprintf(' %d dari %d CS mencatat pekerjaan pada periode ini.', $report['active_accounts'], $report['accounts']) : ''),
            'kesimpulan' => ($totals['overdue'] > 0 ? sprintf('%s jadwal tindak lanjut sudah terlewat.', self::number($totals['overdue'])) : 'Tidak ada jadwal tindak lanjut yang terlewat.')
                .' Follow-up yang tidak dicatat di Lead Control tidak terlihat di sini.',
            'rekomendasi' => $recommendation,
        ];
    }

    /**
     * @param  list<BranchCounts>  $branches
     * @return list<BranchCounts>
     */
    private static function rank(array $branches, string $key): array
    {
        usort($branches, fn (array $a, array $b): int => $b[$key] <=> $a[$key]);

        return $branches;
    }

    /** @param array<string> $items */
    private static function join(array $items): string
    {
        $items = array_values($items);
        $last = array_pop($items);

        return $items === [] ? (string) $last : implode(', ', $items).(count($items) > 1 ? ',' : '')." dan {$last}";
    }

    private static function number(int $value): string
    {
        return number_format($value, 0, ',', '.');
    }

    private static function percent(int $value, int $total): string
    {
        return $total > 0 ? number_format($value / $total * 100, 1, ',', '.').'%' : '—';
    }
}
