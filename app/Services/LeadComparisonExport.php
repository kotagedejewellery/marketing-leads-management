<?php

namespace App\Services;

use App\Support\CsvDownload;
use App\Support\LeadFollowUp;
use App\Support\LeadOutcomeFactors;
use Generator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/** One row per lead (one lead per number): its state on arrival beside its current state. */
class LeadComparisonExport
{
    public const HEADER = [
        'Nomor', 'Kontak di spreadsheet', 'Nama', 'Cabang', 'CS', 'Tanggal lead',
        'Awal: tahap', 'Awal: Definisi Leads', 'Awal: keterangan', 'Awal: kebutuhan',
        'Sekarang: tahap', 'Sekarang: keterangan CS', 'Sekarang: kebutuhan', 'Sekarang: waktu pemakaian', 'Sekarang: budget',
        'Sekarang: tindak lanjut berikutnya', 'Sekarang: hasil akhir', 'Sekarang: alasan hasil', 'Sekarang: catatan hasil',
        'Perubahan tahap', 'Sudah di-follow up', 'Follow-up pertama', 'Follow-up terakhir', 'Jumlah pembaruan CS',
    ];

    /** Rank of the stage group and label; moves inside one group count as unchanged, as in Statistik. */
    private const STAGES = [
        '' => [0, 'Belum ditandai'],
        'clicked' => [1, 'Cold - Klik saja'],
        'asked' => [2, 'Warm - Tanya-Tanya'],
        'price_list' => [2, 'Warm - Sampai Pricelist'],
        'offline' => [3, 'Hot - Datang Offline'],
        'online' => [3, 'Hot - Diskusi Online'],
        'closing_repeat' => [4, 'Closing / Repeat Order'],
    ];

    private const UNRECORDED = 'Tidak tercatat';

    /**
     * @param  list<int>  $leadIds  in output order
     * @return Generator<int, list<string|int>>
     */
    public function rows(array $leadIds): Generator
    {
        foreach (array_chunk($leadIds, 500) as $ids) {
            $leads = DB::table('leads as l')
                ->leftJoin('users as u', 'u.id', '=', 'l.assigned_user_id')
                ->leftJoin('branches as b', 'b.id', '=', 'l.source_branch_id')
                ->whereIn('l.id', $ids)
                ->get(['l.*', 'u.name as owner_name', 'b.name as branch_name'])
                ->keyBy('id');
            $entries = DB::table('lead_stage_transitions')->whereIn('lead_id', $ids)->where('is_entry', true)
                ->orderByDesc('changed_at')->orderByDesc('id')->get(['lead_id', 'to_stage'])->keyBy('lead_id');
            $followUps = LeadFollowUp::activities()->whereIn('fa.lead_id', $ids)->groupBy('fa.lead_id')
                ->selectRaw('fa.lead_id, COUNT(*) as total, MIN(fa.created_at) as first_at, MAX(fa.created_at) as last_at')
                ->get()->keyBy('lead_id');

            foreach ($ids as $id) {
                if ($lead = $leads->get($id)) {
                    yield $this->row($lead, $entries->get($id), $followUps->get($id));
                }
            }
        }
    }

    /** @return list<string|int> */
    private function row(\stdClass $lead, ?\stdClass $entry, ?\stdClass $followUp): array
    {
        $current = self::STAGES[(string) $lead->current_stage] ?? null;
        $initial = $entry ? (self::STAGES[(string) $entry->to_stage] ?? null) : null;
        $outcome = (string) $lead->outcome;

        return [
            $this->phone((string) $lead->contact_key),
            CsvDownload::number(trim((string) $lead->contact_raw)),
            CsvDownload::text($lead->name),
            CsvDownload::text($lead->branch_name),
            CsvDownload::text(trim((string) $lead->imported_cs_name) ?: $lead->owner_name),
            (string) $lead->lead_created_on,
            $initial[1] ?? self::UNRECORDED,
            CsvDownload::text($lead->imported_definition),
            CsvDownload::text($lead->imported_keterangan),
            CsvDownload::text($lead->raw_kebutuhan),
            $current[1] ?? self::UNRECORDED,
            CsvDownload::text($lead->keterangan),
            CsvDownload::text($lead->intent_buying),
            (string) $lead->usage_date,
            CsvDownload::text($lead->budget),
            $this->time($lead->next_follow_up_at),
            match ($outcome) {
                'closing' => 'Closing', 'loss' => 'Loss', default => ''
            },
            $outcome === '' ? '' : CsvDownload::text(LeadOutcomeFactors::label($outcome, (string) $lead->outcome_factor)),
            CsvDownload::text($lead->outcome_note),
            $initial && $current ? ['Turun', 'Tetap', 'Naik'][($current[0] <=> $initial[0]) + 1] : self::UNRECORDED,
            $followUp ? 'Ya' : 'Belum',
            $this->time($followUp?->first_at),
            $this->time($followUp?->last_at),
            (int) ($followUp->total ?? 0),
        ];
    }

    /** Every number in the same 62 form, so it can be matched with another file. Empty when the contact is not a number. */
    private function phone(string $contactKey): string
    {
        return str_starts_with($contactKey, 'phone:')
            ? CsvDownload::number((string) preg_replace('/^0/', '62', substr($contactKey, 6)))
            : '';
    }

    private function time(?string $value): string
    {
        return $value === null ? '' : Carbon::parse($value)->timezone((string) config('app.timezone'))->format('Y-m-d H:i');
    }
}
