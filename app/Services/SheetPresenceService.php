<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class SheetPresenceService
{
    public function invalidate(int $branchId, string $spreadsheetId): void
    {
        $stored = DB::table('sheet_presence_snapshots')->where('branch_id', $branchId)->where('spreadsheet_id', $spreadsheetId)->value('snapshot');
        if (! $stored) {
            return;
        }
        $state = json_decode((string) $stored, true, flags: JSON_THROW_ON_ERROR);
        foreach ($state['leads'] as &$presence) {
            $presence['misses'] = 0;
        }
        unset($presence);
        $this->save($branchId, $spreadsheetId, $state);
    }

    /**
     * @param  list<int>  $seenIds
     * @param  array<int|string, int>  $tabCounts
     * @param  array<string, int>  $blockCounts
     * @return array{auto_archived: int, auto_restored: int, review_missing: int, archive_held: bool}
     */
    public function reconcile(int $branchId, string $spreadsheetId, array $seenIds, array $tabCounts, bool $complete, ?string $periodStart = null, array $blockCounts = []): array
    {
        $stored = DB::table('sheet_presence_snapshots')->where('branch_id', $branchId)->where('spreadsheet_id', $spreadsheetId)->value('snapshot');
        $state = $stored ? json_decode((string) $stored, true, flags: JSON_THROW_ON_ERROR) : ['tabs' => [], 'leads' => []];
        $state += ['tabs' => [], 'leads' => []];
        foreach (DB::table('lead_source_occurrences')->where('source_branch_id', $branchId)->where('spreadsheet_id', $spreadsheetId)->distinct()->pluck('lead_id') as $leadId) {
            $state['leads'][(int) $leadId] ??= ['misses' => 0, 'archived_at' => null];
        }
        $unsafe = ! $complete || $periodStart === null || (array_sum($tabCounts) === 0 && ! ($state['empty_confirmed'] ?? false));
        foreach ($state['tabs'] as $tab => $count) {
            if (! array_key_exists($tab, $tabCounts) || ($count > 0 && $tabCounts[$tab] === 0)) {
                $unsafe = true;
            }
            if ($count >= 10 && ($tabCounts[$tab] ?? 0) * 2 < $count) {
                $unsafe = true;
            }
        }
        foreach ($state['blocks'] ?? [] as $block => $count) {
            if ($count > 0 && ($blockCounts[$block] ?? 0) === 0) {
                $unsafe = true;
            }
            if ($count >= 10 && ($blockCounts[$block] ?? 0) * 2 < $count) {
                $unsafe = true;
            }
        }

        if ($unsafe) {
            foreach ($state['leads'] as &$presence) {
                $presence['misses'] = 0;
            }
            unset($presence);
            $this->save($branchId, $spreadsheetId, $state);

            return ['auto_archived' => 0, 'auto_restored' => 0, 'review_missing' => 0, 'archive_held' => $state['leads'] !== [] || ! $complete || $periodStart === null];
        }

        $seen = array_fill_keys($seenIds, true);
        $archived = 0;
        $restored = 0;
        $reviewMissing = 0;
        foreach (DB::table('leads')->whereIn('id', $seenIds)->where('source_branch_id', $branchId)->whereNull('source_conflict_at')->whereNotNull('archived_at')->lockForUpdate()->get(['id']) as $lead) {
            $lastArchive = $this->lastArchiveAction((int) $lead->id);
            if ($lastArchive === 'Lead diarsipkan otomatis') {
                DB::table('leads')->where('id', $lead->id)->update(['archived_at' => null, 'updated_at' => now(), 'revision' => DB::raw('revision + 1')]);
                $this->activity((int) $lead->id, 'Lead dipulihkan otomatis', 'Lead kembali ditemukan di spreadsheet sumber.');
                $restored++;
            }
        }
        foreach ($state['leads'] as $leadId => &$presence) {
            if (isset($seen[$leadId]) && ($presence['archived_at'] ?? null) === null) {
                $presence['misses'] = 0;
                $presence['manual_override'] = false;

                continue;
            }
            $lead = DB::table('leads')->where('id', $leadId)->lockForUpdate()->first();
            if (! $lead) {
                continue;
            }
            if (isset($seen[$leadId])) {
                $presence['misses'] = 0;
                $presence['archived_at'] = null;
                $presence['manual_override'] = false;

                continue;
            }
            if (($presence['archived_at'] ?? null) !== null && $lead->archived_at === null && in_array($this->lastArchiveAction((int) $leadId), ['Lead dipulihkan', 'Lead dipulihkan massal'], true)) {
                $presence['manual_override'] = true;
                $presence['archived_at'] = null;
            }
            if ($presence['manual_override'] ?? false) {
                $presence['misses'] = 0;

                continue;
            }
            $presence['misses'] = min(2, ($presence['misses'] ?? 0) + 1);
            if ($lead->archived_at === null && ! str_starts_with((string) $lead->contact_key, 'phone:')) {
                $reviewMissing++;
            }
            if ($presence['misses'] >= 2 && $lead->archived_at === null && str_starts_with((string) $lead->contact_key, 'phone:') && ((int) $lead->source_branch_id !== $branchId || $lead->source_conflict_at !== null || $lead->lead_created_on === null || $lead->lead_created_on < $periodStart || $lead->lead_created_on >= CarbonImmutable::parse($periodStart)->addMonth()->toDateString())) {
                $reviewMissing++;
            }
            if ($presence['misses'] < 2 || $lead->archived_at !== null || (int) $lead->source_branch_id !== $branchId || $lead->source_conflict_at !== null || ! str_starts_with((string) $lead->contact_key, 'phone:') || $lead->lead_created_on === null || $lead->lead_created_on < $periodStart || $lead->lead_created_on >= CarbonImmutable::parse($periodStart)->addMonth()->toDateString()) {
                continue;
            }
            $otherSource = DB::table('lead_source_occurrences')->where('lead_id', $leadId)->where(function ($query) use ($spreadsheetId, $branchId): void {
                $query->where('spreadsheet_id', '<>', $spreadsheetId)->orWhereNull('source_branch_id')->orWhere('source_branch_id', '<>', $branchId);
            })->exists();
            $otherOrigin = DB::table('lead_activity')->where('lead_id', $leadId)->whereIn('action', ['Lead dibuat manual', 'Diimpor dari CSV/XLSX'])->exists();
            $sheetOrigin = DB::table('lead_sheet_origins')->where('lead_id', $leadId)->where('spreadsheet_id', $spreadsheetId)->where('source_branch_id', $branchId)->exists();
            if ($otherSource || $otherOrigin || ! $sheetOrigin) {
                $reviewMissing++;

                continue;
            }
            DB::table('leads')->where('id', $leadId)->update(['archived_at' => now(), 'updated_at' => now(), 'revision' => DB::raw('revision + 1')]);
            $presence['archived_at'] = DB::table('leads')->where('id', $leadId)->value('archived_at');
            $this->activity((int) $leadId, 'Lead diarsipkan otomatis', 'Lead tidak ditemukan pada dua sinkronisasi lengkap spreadsheet sumber.');
            $archived++;
        }
        unset($presence);
        foreach ($seenIds as $leadId) {
            $state['leads'][$leadId] ??= ['misses' => 0, 'archived_at' => null];
        }
        $state['tabs'] = $tabCounts;
        $state['blocks'] = $blockCounts;
        if (array_sum($tabCounts) > 0) {
            $state['empty_confirmed'] = false;
        }
        $this->save($branchId, $spreadsheetId, $state);

        return ['auto_archived' => $archived, 'auto_restored' => $restored, 'review_missing' => $reviewMissing, 'archive_held' => false];
    }

    /**
     * @param  array<int|string, int>  $tabCounts
     * @param  array<string, int>  $blockCounts
     */
    public function acceptCoverage(int $branchId, string $spreadsheetId, array $tabCounts, array $blockCounts, int $actorId): void
    {
        $stored = DB::table('sheet_presence_snapshots')->where('branch_id', $branchId)->where('spreadsheet_id', $spreadsheetId)->value('snapshot');
        $state = $stored ? json_decode((string) $stored, true, flags: JSON_THROW_ON_ERROR) : ['leads' => []];
        foreach ($state['leads'] as &$presence) {
            $presence['misses'] = 0;
        }
        unset($presence);
        $state['tabs'] = $tabCounts;
        $state['blocks'] = $blockCounts;
        $state['empty_confirmed'] = array_sum($tabCounts) === 0;
        $state['coverage_confirmed_by'] = $actorId;
        $state['coverage_confirmed_at'] = now()->toIso8601String();
        $this->save($branchId, $spreadsheetId, $state);
    }

    /** @param array<string, mixed> $state */
    private function save(int $branchId, string $spreadsheetId, array $state): void
    {
        DB::table('sheet_presence_snapshots')->updateOrInsert(['branch_id' => $branchId, 'spreadsheet_id' => $spreadsheetId], ['snapshot' => json_encode($state, JSON_THROW_ON_ERROR)]);
    }

    private function activity(int $leadId, string $action, string $detail): void
    {
        DB::table('lead_activity')->insert(['lead_id' => $leadId, 'actor_id' => null, 'action' => $action, 'detail' => $detail, 'created_at' => now()]);
    }

    private function lastArchiveAction(int $leadId): ?string
    {
        return DB::table('lead_activity')->where('lead_id', $leadId)->whereIn('action', ['Lead diarsipkan', 'Lead diarsipkan massal', 'Lead diarsipkan otomatis', 'Lead dipulihkan', 'Lead dipulihkan massal', 'Lead dipulihkan otomatis'])->orderByDesc('id')->value('action');
    }
}
