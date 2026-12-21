<?php

namespace App\Services;

use App\Support\CsName;
use App\Support\LeadSourceDate;
use Illuminate\Support\Facades\DB;

class LeadImportService
{
    private const MILESTONES = [
        'clicked' => 'Klik saja',
        'asked' => 'Tanya-Tanya',
        'price_list' => 'Sampai Pricelist',
        'offline' => 'Datang Offline',
        'online' => 'Diskusi Online',
        'closing_repeat' => 'Closing / Repeat Order',
    ];

    /** @var array<string, array<string, true>> Non-empty source CS names per "contactKey|lead date" in the current import. */
    private array $sourceCsNamesByDate = [];

    /**
     * @param  list<array<string, string|null>>  $rows
     * @return array{enriched: int, inserted: int, skipped: int, resurfaced: int, unassigned: int, awaiting_account: int, needs_review: int, missing_dates: int}
     */
    public function import(array $rows, ?int $actorId, ?string $spreadsheetId = null, ?int $sourceBranchId = null, bool $refreshKnownSourceData = false, bool $historicalSource = false): array
    {
        $known = $this->knownContacts($rows);
        /** @var object{id: int, name: string, default_import_user_id: int|null, default_import_name: string|null}|null $sourceBranch */
        $sourceBranch = $sourceBranchId
            ? DB::table('branches as b')
                ->leftJoin('users as u', fn ($join) => $join->on('u.id', '=', 'b.default_import_user_id')
                    ->where('u.branch_id', '=', $sourceBranchId)
                    ->where('u.role', 'cs')
                    ->where('u.active', true))
                ->where('b.id', $sourceBranchId)
                ->first(['b.id', 'b.name', 'u.id as default_import_user_id', 'u.name as default_import_name'])
            : null;
        /** @var (object{id: int, name: string}&\stdClass)|null $branchOwner */
        $branchOwner = $sourceBranch?->default_import_user_id
            ? (object) ['id' => (int) $sourceBranch->default_import_user_id, 'name' => (string) $sourceBranch->default_import_name]
            : null;
        if ($sourceBranchId && ! $sourceBranch) {
            throw new \RuntimeException('Cabang sumber tidak ditemukan.');
        }
        $activeCs = DB::table('users')->where('role', 'cs')->where('active', true)
            ->when($sourceBranchId, fn ($query) => $query->where('branch_id', $sourceBranchId))
            ->get(['id', 'name'])
            ->map(fn (object $user): array => ['user_id' => (int) $user->id, 'key' => CsName::key($user->name)]);
        $sourceNames = $sourceBranchId
            ? $activeCs->concat(DB::table('cs_source_name_aliases as alias')
                ->join('users as user', 'user.id', '=', 'alias.user_id')
                ->where('alias.branch_id', $sourceBranchId)
                ->where('user.role', 'cs')
                ->where('user.active', true)
                ->where('user.branch_id', $sourceBranchId)
                ->get(['alias.user_id', 'alias.source_name_key'])
                ->map(fn (object $alias): array => ['user_id' => (int) $alias->user_id, 'key' => CsName::key($alias->source_name_key)]))
            : $activeCs;
        $csByName = $sourceNames
            ->groupBy('key')
            ->map(function ($identities): ?int {
                $userIds = $identities->pluck('user_id')->unique()->values();

                return $userIds->count() === 1 ? (int) $userIds->first() : null;
            })
            ->all();
        $summary = ['enriched' => 0, 'inserted' => 0, 'skipped' => 0, 'resurfaced' => 0, 'unassigned' => 0, 'awaiting_account' => 0, 'needs_review' => 0, 'missing_dates' => 0];
        $lastPhoneRow = [];
        $this->sourceCsNamesByDate = [];
        foreach ($rows as $index => $row) {
            $key = $this->contactKey((string) ($row['contact_raw'] ?? ''));
            if (str_starts_with($key, 'phone:')) {
                $lastPhoneRow[$key] = $index;
            }
            $date = LeadSourceDate::parse($row['source_date_raw'] ?? null);
            $name = trim((string) ($row['imported_cs_name'] ?? ''));
            if ($date !== null && $name !== '') {
                $this->sourceCsNamesByDate[$key.'|'.$date][CsName::key($name)] = true;
            }
        }

        DB::transaction(function () use ($rows, $actorId, $spreadsheetId, $sourceBranchId, $sourceBranch, $branchOwner, $known, $csByName, $refreshKnownSourceData, $historicalSource, $lastPhoneRow, &$summary): void {
            foreach ($rows as $index => $row) {
                $contact = trim((string) ($row['contact_raw'] ?? ''));
                if ($contact === '') {
                    continue;
                }

                $contactKey = $this->contactKey($contact);
                $nameOnly = ! str_starts_with($contactKey, 'phone:');
                $key = $nameOnly ? 'name-source:'.hash('sha256', json_encode([$spreadsheetId, $sourceBranchId, $row['source_tab'] ?? null, $row['source_date_raw'] ?? null, $row['source_row_no'] ?? null, $contactKey], JSON_THROW_ON_ERROR)) : $contactKey;
                $isLatest = ! isset($lastPhoneRow[$contactKey]) || $lastPhoneRow[$contactKey] === $index;
                $sourceHash = $spreadsheetId ? $this->sourceHash($spreadsheetId, $row, $contactKey) : null;
                $sourceOccurrenceLeadId = $sourceHash
                    ? DB::table('lead_source_occurrences')->where('source_hash', $sourceHash)->value('lead_id')
                    : null;
                if ($sourceOccurrenceLeadId !== null) {
                    $sourceOccurrenceLeadId = (int) $sourceOccurrenceLeadId;
                }
                if (! $nameOnly && $sourceOccurrenceLeadId === null && $spreadsheetId && $sourceHash && ($row['source_tab'] ?? null)) {
                    $sourceOccurrenceLeadId = $this->sourceOccurrenceLeadIdForMovedRow($spreadsheetId, $row, $contact);
                    if ($sourceOccurrenceLeadId !== null) {
                        $this->recordSourceOccurrence($sourceOccurrenceLeadId, $spreadsheetId, $sourceBranchId, $row, $sourceHash);
                    }
                }
                if ($sourceOccurrenceLeadId !== null) {
                    $leadSourceBranchId = DB::table('leads')->where('id', $sourceOccurrenceLeadId)->value('source_branch_id');
                    if ($sourceBranchId && $leadSourceBranchId && (int) $leadSourceBranchId !== $sourceBranchId) {
                        $summary['skipped']++;

                        continue;
                    }
                    if ($this->refreshSourceData((int) $sourceOccurrenceLeadId, $row, $spreadsheetId, $sourceBranchId, $isLatest && ! $historicalSource, $actorId)) {
                        $summary['enriched']++;
                        DB::table('lead_activity')->insert([
                            'lead_id' => $sourceOccurrenceLeadId,
                            'actor_id' => $actorId,
                            'action' => 'Data sumber diperbarui dari Google Sheets',
                            'detail' => "Sumber: tab {$row['source_tab']} ({$row['source_date_raw']}). Data kerja CS tidak diubah.",
                            'created_at' => now(),
                        ]);
                    } else {
                        $summary['skipped']++;
                    }

                    continue;
                }

                if ($nameOnly && DB::table('leads')->where('contact_key', $key)->exists()) {
                    $summary['skipped']++;

                    continue;
                }

                $knownLead = null;
                foreach ($nameOnly ? [$key] : $this->contactKeys($contact) as $candidate) {
                    if (isset($known[$candidate])) {
                        $knownLead = $known[$candidate];

                        break;
                    }
                }
                if ($knownLead) {
                    $leadId = $knownLead['id'];
                    if ($spreadsheetId && $sourceHash) {
                        $isCrossBranch = $sourceBranchId
                            && $knownLead['source_branch_id']
                            && $knownLead['source_branch_id'] !== $sourceBranchId;
                        $sourceDataUpdated = ! $isCrossBranch && ! $historicalSource && $isLatest && $this->refreshSourceData(
                            $leadId,
                            $refreshKnownSourceData ? $row : ['imported_previous_keterangan' => $row['imported_previous_keterangan'] ?? null],
                        );
                        $sourceCsFilled = ! $isCrossBranch && $this->fillMissingSourceCs($leadId, $row, $sourceBranchId, $actorId);
                        $sourceDataUpdated = $sourceDataUpdated || $sourceCsFilled;
                        $this->recordSourceOccurrence($leadId, $spreadsheetId, $sourceBranchId, $row, $sourceHash);
                        if ($isCrossBranch) {
                            DB::table('leads')->where('id', $leadId)->update([
                                'source_conflict_at' => now(),
                                'source_conflict_branch_id' => $sourceBranchId,
                                'updated_at' => now(),
                            ]);
                        }
                        DB::table('lead_activity')->insert([
                            'lead_id' => $leadId,
                            'actor_id' => $actorId,
                            'action' => $isCrossBranch
                                ? 'Konflik sumber cabang'
                                : ($sourceDataUpdated ? ($refreshKnownSourceData ? 'Data sumber diperbarui dari spreadsheet pengganti' : 'Data sumber diperbarui dari Google Sheets') : 'Lead muncul kembali dari Google Sheets'),
                            'detail' => $isCrossBranch
                                ? "Nomor ini sudah berasal dari {$knownLead['source_branch_name']}; kemunculan dari {$sourceBranch->name} tidak memindahkan CS pemilik."
                                : "Sumber: tab {$row['source_tab']} ({$row['source_date_raw']}). Data kerja CS tidak diubah.",
                            'created_at' => now(),
                        ]);
                        $summary[$sourceDataUpdated ? 'enriched' : 'resurfaced']++;
                        $summary['needs_review'] += $isCrossBranch ? 1 : 0;
                    } else {
                        $summary['skipped']++;
                    }

                    continue;
                }

                preg_match('/^(\+?[0-9][0-9\s-]*)(?:\s+(.+))?$/u', $contact, $match);
                $sourceCsName = trim((string) ($row['imported_cs_name'] ?? ''));
                if ($sourceBranchId && ! $branchOwner && $sourceCsName === '') {
                    throw new \RuntimeException('Cabang sumber harus memiliki CS fallback impor yang aktif sebelum lead dapat disinkronkan.');
                }
                [$owner, $ownerResolution] = $this->resolveOwner(
                    $sourceCsName,
                    $sourceBranchId,
                    $branchOwner,
                    $csByName,
                );
                $milestones = $this->initialMilestones($row);
                $classification = $this->classification($row, $milestones);
                $leadCreatedOn = LeadSourceDate::parse($row['source_date_raw'] ?? null);
                $leadId = DB::table('leads')->insertGetId([
                    'assigned_user_id' => $owner,
                    'owner_resolution' => $ownerResolution,
                    'source_branch_id' => $sourceBranchId,
                    'import_fingerprint' => hash('sha256', json_encode($nameOnly ? [$key, $row] : $row, JSON_THROW_ON_ERROR)),
                    'contact_key' => $key,
                    'source_row_no' => $row['source_row_no'] ?? null,
                    'source_date_raw' => $row['source_date_raw'] ?? null,
                    'lead_created_on' => $leadCreatedOn,
                    'contact_raw' => $contact,
                    'name' => $match[2] ?? null,
                    'phone' => $match[1] ?? null,
                    'respond_time' => $row['respond_time'] ?? null,
                    'imported_cs_name' => $row['imported_cs_name'] ?? null,
                    'imported_previous_keterangan' => $row['imported_previous_keterangan'] ?? null,
                    'imported_keterangan' => $row['imported_keterangan'] ?? null,
                    'raw_kebutuhan' => $row['raw_kebutuhan'] ?? null,
                    'greeting' => $row['greeting'] ?? null,
                    'chat_time' => $row['chat_time'] ?? null,
                    'source_description' => $row['source_description'] ?? null,
                    'campaign_description' => $row['campaign_description'] ?? null,
                    'imported_definition' => $classification,
                    'current_stage' => $this->currentStage($milestones),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                foreach ($milestones as $milestone) {
                    DB::table('lead_milestones')->insert([
                        'lead_id' => $leadId,
                        'milestone' => $milestone,
                        'is_active' => true,
                        'marked_at' => now(),
                        'marked_by' => $actorId,
                    ]);
                }
                DB::table('lead_stage_transitions')->insert([
                    'lead_id' => $leadId,
                    'is_entry' => true,
                    'from_stage' => null,
                    'to_stage' => $this->currentStage($milestones),
                    'changed_by' => $actorId,
                    'changed_at' => now(),
                ]);
                DB::table('lead_activity')->insert([
                    'lead_id' => $leadId,
                    'actor_id' => $actorId,
                    'action' => $row['source_tab'] ? 'Diimpor dari tab harian' : 'Diimpor dari CSV/XLSX',
                    'detail' => $this->ownerImportDetail($row, $sourceBranch, $branchOwner, $sourceCsName, $owner, $ownerResolution),
                    'created_at' => now(),
                ]);
                if ($spreadsheetId && $sourceHash) {
                    $this->recordSourceOccurrence($leadId, $spreadsheetId, $sourceBranchId, $row, $sourceHash);
                    DB::table('lead_sheet_origins')->insert(['lead_id' => $leadId, 'spreadsheet_id' => $spreadsheetId, 'source_branch_id' => $sourceBranchId]);
                }
                foreach ($nameOnly ? [$key] : $this->contactKeys($contact) as $candidate) {
                    $known[$candidate] = [
                        'id' => $leadId,
                        'source_branch_id' => $sourceBranchId,
                        'source_branch_name' => $sourceBranch?->name,
                        'lead_created_on' => $leadCreatedOn,
                    ];
                }
                $summary['inserted']++;
                $summary['unassigned'] += $owner ? 0 : 1;
                $summary['awaiting_account'] += $ownerResolution === 'awaiting_account' ? 1 : 0;
                $summary['needs_review'] += $nameOnly || ! $classification ? 1 : 0;
                $summary['missing_dates'] += $leadCreatedOn ? 0 : 1;
            }
        });

        return $summary;
    }

    /**
     * @param  list<array<string, string|null>>  $rows
     * @return array{rows: int, matching: int, new: int, updates: int, conflicts: int}
     */
    public function preview(array $rows, int $sourceBranchId, ?string $spreadsheetId = null): array
    {
        $known = $this->knownContacts($rows);
        $summary = ['rows' => 0, 'matching' => 0, 'new' => 0, 'updates' => 0, 'conflicts' => 0];
        $seenPhones = [];

        foreach ($rows as $row) {
            $contact = trim((string) ($row['contact_raw'] ?? ''));
            if ($contact === '') {
                continue;
            }
            $summary['rows']++;
            $key = $this->contactKey($contact);
            if (! str_starts_with($key, 'phone:')) {
                $sourceHash = $spreadsheetId ? $this->sourceHash($spreadsheetId, $row, $key) : null;
                $exists = $sourceHash && DB::table('lead_source_occurrences')->where('source_hash', $sourceHash)->exists();
                $summary[$exists ? 'matching' : 'new']++;

                continue;
            }
            if (isset($seenPhones[$key])) {
                continue;
            }
            $seenPhones[$key] = true;

            $knownLead = null;
            foreach ($this->contactKeys($contact) as $candidate) {
                if (isset($known[$candidate])) {
                    $knownLead = $known[$candidate];

                    break;
                }
            }
            if (! $knownLead) {
                $summary['new']++;

                continue;
            }
            if ($knownLead['source_branch_id'] && $knownLead['source_branch_id'] !== $sourceBranchId) {
                $summary['conflicts']++;

                continue;
            }

            $summary['matching']++;
            $summary['updates'] += $this->sourceDataUpdates($knownLead, $row) === [] ? 0 : 1;
        }

        return $summary;
    }

    /**
     * @param  list<array<string, string|null>>  $rows
     * @return array{changes: list<array{lead_id: int, contact: string, tab: string, old_date: string|null, old_source_date: string|null, old_revision: int, new_date: string, old_cs: string|null, new_cs: string|null, old_chat_time: string|null, new_chat_time: string|null}>, matched: int, conflicts: int, uncertain: int, missing: int, archive_candidates: list<array{lead_id: int, contact: string, revision: int, lead_created_on: string|null}>, reappeared_archived: list<array{lead_id: int, contact: string, tab: string}>, chat_time_review: int, review: list<array{contact: string, tab: string, reason: string}>}
     */
    public function previewReconciliation(array $rows, int $branchId): array
    {
        $known = $this->knownContacts($rows);
        $groups = [];
        $conflicts = [];
        $ambiguous = [];
        $seen = [];
        $reappearedArchived = [];
        foreach ($rows as $row) {
            $contact = trim((string) ($row['contact_raw'] ?? ''));
            if (! str_starts_with($this->contactKey($contact), 'phone:')) {
                $ambiguous[$this->contactKey($contact)] = ['contact' => $contact, 'tab' => (string) ($row['source_tab'] ?? ''), 'reason' => 'Kontak tanpa nomor perlu ditinjau secara manual.'];

                continue;
            }
            $lead = null;
            $matches = [];
            foreach ($this->contactKeys($contact) as $key) {
                if (isset($known[$key])) {
                    $lead = $known[$key];
                    $matches[$lead['id']] = $lead;
                    $seen[$lead['id']] = true;
                }
            }
            if (count($matches) > 1) {
                $ambiguous[$this->contactKey($contact)] = ['contact' => $contact, 'tab' => (string) ($row['source_tab'] ?? ''), 'reason' => 'Nomor cocok dengan lebih dari satu lead.'];

                continue;
            }
            if (! $lead) {
                continue;
            }
            $id = $lead['id'];
            if ($lead['source_branch_id'] !== $branchId || $lead['source_conflict_at'] !== null) {
                $conflicts[$id] = ['contact' => $contact, 'tab' => (string) ($row['source_tab'] ?? ''), 'reason' => 'Kontak tercatat di cabang lain atau sumber cabang belum diketahui.'];

                continue;
            }
            if ($lead['archived_at'] !== null) {
                $reappearedArchived[$id] = ['lead_id' => $id, 'contact' => $contact, 'tab' => (string) ($row['source_tab'] ?? '')];

                continue;
            }
            $date = LeadSourceDate::parse($row['source_date_raw'] ?? null);
            $name = trim((string) ($row['imported_cs_name'] ?? ''));
            $groups[$id] ??= ['lead' => $lead, 'rows' => [], 'uncertain' => false, 'contact' => $contact, 'tab' => (string) ($row['source_tab'] ?? '')];
            if ($date === null || empty($row['source_tab'])) {
                $groups[$id]['uncertain'] = true;

                continue;
            }
            $groups[$id]['rows'][] = ['date' => $date, 'name' => $name, 'tab' => (string) $row['source_tab'], 'contact' => $contact, 'chat_time' => trim((string) ($row['chat_time'] ?? ''))];
        }

        ksort($groups);
        $changes = [];
        $uncertain = count($ambiguous);
        $matched = 0;
        $chatTimeReview = 0;
        $review = [...array_values($conflicts), ...array_values($ambiguous)];
        $missingCount = 0;
        $archiveCandidates = [];
        $missing = DB::table('leads')->where('source_branch_id', $branchId)->whereNull('archived_at')->orderBy('id')->get(['id', 'contact_raw', 'contact_key', 'import_fingerprint', 'archived_at', 'source_conflict_at', 'revision', 'lead_created_on']);
        $origins = DB::table('lead_activity')->whereIn('lead_id', $missing->pluck('id'))->whereIn('action', ['Lead dibuat manual', 'Diimpor dari tab harian', 'Diimpor dari CSV/XLSX'])->get(['lead_id', 'action'])->groupBy('lead_id');
        foreach ($missing as $lead) {
            if (! isset($seen[(int) $lead->id])) {
                $missingCount++;
                $review[] = ['lead_id' => (int) $lead->id, 'lead_created_on' => $lead->lead_created_on, 'contact' => (string) $lead->contact_raw, 'tab' => '', 'reason' => 'Lead tidak ditemukan di spreadsheet aktif; periksa sumber historis.'];
                $actions = $origins->get($lead->id, collect())->pluck('action')->all();
                if (str_starts_with((string) $lead->contact_key, 'phone:') && ! in_array('Lead dibuat manual', $actions, true) && ($lead->import_fingerprint !== null || in_array('Diimpor dari tab harian', $actions, true) || in_array('Diimpor dari CSV/XLSX', $actions, true)) && $lead->source_conflict_at === null) {
                    $archiveCandidates[] = ['lead_id' => (int) $lead->id, 'contact' => (string) $lead->contact_raw, 'revision' => (int) $lead->revision, 'lead_created_on' => $lead->lead_created_on];
                }
            }
        }
        foreach ($groups as $id => $group) {
            $sourceRows = $group['rows'];
            if ($group['uncertain'] || $sourceRows === []) {
                $uncertain++;
                $review[] = ['contact' => $group['contact'], 'tab' => $group['tab'], 'reason' => 'Tanggal, tab, atau Nama CS sumber belum lengkap.'];

                continue;
            }
            usort($sourceRows, fn (array $a, array $b): int => $a['date'] <=> $b['date']);
            $first = $sourceRows[0];
            $lead = $group['lead'];
            $ignoreBlankNames = trim((string) $lead['imported_cs_name']) === '';
            $names = [];
            $times = [];
            foreach ($sourceRows as $sourceRow) {
                if ($sourceRow['date'] === $first['date']) {
                    if (! $ignoreBlankNames || $sourceRow['name'] !== '') {
                        $names[CsName::key($sourceRow['name'])] = $sourceRow['name'];
                    }
                    $times[$sourceRow['chat_time']] = true;
                }
            }
            if ($lead['lead_created_on'] !== null && $lead['lead_created_on'] < $first['date']) {
                $uncertain++;
                $review[] = ['contact' => $group['contact'], 'tab' => $group['tab'], 'reason' => 'Tanggal tersimpan lebih awal dari spreadsheet aktif; periksa sumber historis.'];

                continue;
            }
            $newCs = count($names) === 1 ? (string) reset($names) : $first['name'];
            $needsReview = false;
            if (count($names) !== 1 || $newCs === '') {
                $needsReview = true;
                $review[] = ['contact' => $group['contact'], 'tab' => $group['tab'], 'reason' => 'Nama CS pada tanggal pertama kosong atau saling berbeda; tanggal diperiksa terpisah.'];
                $newCs = $lead['imported_cs_name'];
            }
            $newChatTime = $lead['chat_time'];
            if (count($times) === 1 && $first['chat_time'] !== '') {
                $newChatTime = $first['chat_time'];
                if ($newChatTime !== $lead['chat_time']) {
                    $chatTimeReview++;
                }
            } elseif (count($times) > 1 || $lead['chat_time'] !== null && $lead['chat_time'] !== '') {
                $chatTimeReview++;
                $needsReview = true;
                $reason = count($times) > 1
                    ? 'Waktu chat pada tanggal pertama berbeda; periksa sumber.'
                    : 'Waktu chat pada tanggal pertama kosong; waktu tersimpan belum terverifikasi.';
                $review[] = ['contact' => $group['contact'], 'tab' => $group['tab'], 'reason' => $reason];
            }
            if ($needsReview) {
                $uncertain++;
            }
            if ($lead['lead_created_on'] === $first['date'] && $lead['imported_cs_name'] === $newCs && $lead['chat_time'] === $newChatTime) {
                $matched += $needsReview ? 0 : 1;

                continue;
            }
            $changes[] = [
                'lead_id' => $id, 'contact' => $first['contact'], 'tab' => $first['tab'],
                'old_date' => $lead['lead_created_on'], 'new_date' => $first['date'],
                'old_source_date' => $lead['source_date_raw'], 'old_revision' => $lead['revision'],
                'old_cs' => $lead['imported_cs_name'], 'new_cs' => $newCs,
                'old_chat_time' => $lead['chat_time'], 'new_chat_time' => $newChatTime,
            ];
        }

        return ['changes' => $changes, 'matched' => $matched, 'conflicts' => count($conflicts), 'uncertain' => $uncertain, 'missing' => $missingCount, 'archive_candidates' => $archiveCandidates, 'reappeared_archived' => array_values($reappearedArchived), 'chat_time_review' => $chatTimeReview, 'review' => $review];
    }

    /** @param list<array{lead_id: int, contact: string, revision: int}> $candidates */
    public function archiveMissing(array $candidates, int $branchId, int $actorId): int
    {
        return DB::transaction(function () use ($candidates, $branchId, $actorId): int {
            foreach ($candidates as $candidate) {
                $lead = DB::table('leads')->where('id', $candidate['lead_id'])->lockForUpdate()->first();
                $actions = DB::table('lead_activity')->where('lead_id', $candidate['lead_id'])->whereIn('action', ['Lead dibuat manual', 'Diimpor dari tab harian', 'Diimpor dari CSV/XLSX'])->pluck('action')->all();
                if (! $lead || (int) $lead->source_branch_id !== $branchId || $lead->archived_at !== null
                    || in_array('Lead dibuat manual', $actions, true) || ($lead->import_fingerprint === null && ! in_array('Diimpor dari tab harian', $actions, true) && ! in_array('Diimpor dari CSV/XLSX', $actions, true)) || $lead->source_conflict_at !== null || (int) $lead->revision !== $candidate['revision']) {
                    throw new \RuntimeException('Data lead berubah setelah pratinjau. Periksa kembali sebelum mengarsipkan.');
                }
                DB::table('leads')->where('id', $candidate['lead_id'])->update(['archived_at' => now(), 'updated_at' => now(), 'revision' => DB::raw('revision + 1')]);
                DB::table('lead_activity')->insert(['lead_id' => $candidate['lead_id'], 'actor_id' => $actorId, 'action' => 'Lead diarsipkan', 'detail' => 'Lead impor tidak ditemukan di spreadsheet aktif; arsip dapat dipulihkan.', 'created_at' => now()]);
            }

            return count($candidates);
        });
    }

    /** @param list<array{lead_id: int, contact: string, tab: string, old_date: string|null, old_source_date: string|null, old_revision: int, new_date: string, old_cs: string|null, new_cs: string|null, old_chat_time: string|null, new_chat_time: string|null}> $changes */
    public function applyReconciliation(array $changes, int $branchId, int $actorId): int
    {
        return DB::transaction(function () use ($changes, $branchId, $actorId): int {
            foreach ($changes as $change) {
                $lead = DB::table('leads')->where('id', $change['lead_id'])->lockForUpdate()->first();
                if (! $lead || (int) $lead->source_branch_id !== $branchId
                    || $lead->lead_created_on !== $change['old_date'] || $lead->source_date_raw !== $change['old_source_date']
                    || (int) $lead->revision !== $change['old_revision'] || $lead->imported_cs_name !== $change['old_cs'] || $lead->chat_time !== $change['old_chat_time']) {
                    throw new \RuntimeException('Data lead berubah setelah pratinjau. Periksa kembali sebelum melanjutkan.');
                }
                $updates = [
                    'lead_created_on' => $change['new_date'],
                    'source_date_raw' => $change['old_date'] === $change['new_date'] ? $change['old_source_date'] : $change['new_date'],
                    'imported_cs_name' => $change['new_cs'],
                    'chat_time' => $change['new_chat_time'],
                    'updated_at' => now(),
                    'revision' => DB::raw('revision + 1'),
                ];
                if ($lead->owner_resolution === 'source_matched' && CsName::key((string) $lead->imported_cs_name) !== CsName::key($change['new_cs'])) {
                    $updates['owner_resolution'] = 'manual';
                }
                DB::table('leads')->where('id', $change['lead_id'])->update($updates);
                DB::table('lead_activity')->insert([
                    'lead_id' => $change['lead_id'], 'actor_id' => $actorId,
                    'action' => 'Data sumber direkonsiliasi',
                    'detail' => "Tab {$change['tab']}: tanggal ".($change['old_date'] ?? 'kosong')." menjadi {$change['new_date']}; Nama CS ".($change['old_cs'] ?? 'kosong')." menjadi {$change['new_cs']}; waktu chat ".($change['old_chat_time'] ?? 'kosong').' menjadi '.($change['new_chat_time'] ?? 'kosong').'.',
                    'created_at' => now(),
                ]);
            }

            return count($changes);
        });
    }

    /**
     * @param  list<array<string, string|null>>  $rows
     * @return list<int>
     */
    public function sourceLeadIds(array $rows, int $branchId, string $spreadsheetId): array
    {
        $known = $this->knownContacts($rows);
        $ids = [];
        $nameHashes = [];
        foreach ($rows as $row) {
            $contact = (string) ($row['contact_raw'] ?? '');
            if (! str_starts_with($this->contactKey($contact), 'phone:')) {
                if ($contact !== '') {
                    $nameHashes[] = $this->sourceHash($spreadsheetId, $row, $this->contactKey($contact));
                }

                continue;
            }
            foreach ($this->contactKeys($contact) as $key) {
                $lead = $known[$key] ?? null;
                if ($lead && $lead['source_branch_id'] === $branchId && $lead['source_conflict_at'] === null) {
                    $ids[$lead['id']] = $lead['id'];
                }
            }
        }

        foreach (DB::table('lead_source_occurrences')->where('spreadsheet_id', $spreadsheetId)->where('source_branch_id', $branchId)->whereIn('source_hash', $nameHashes)->pluck('lead_id') as $leadId) {
            $ids[(int) $leadId] = (int) $leadId;
        }

        return array_values($ids);
    }

    /**
     * @param  list<array<string, string|null>>  $rows
     * @return array<string, array{id: int, source_branch_id: int|null, source_branch_name: string|null, source_conflict_at: string|null, archived_at: string|null, source_date_raw: string|null, lead_created_on: string|null, revision: int, respond_time: string|null, imported_cs_name: string|null, imported_keterangan: string|null, raw_kebutuhan: string|null, greeting: string|null, chat_time: string|null, source_description: string|null, campaign_description: string|null, imported_definition: string|null}>
     */
    private function knownContacts(array $rows): array
    {
        $keys = [];
        foreach ($rows as $row) {
            foreach ($this->contactKeys((string) ($row['contact_raw'] ?? '')) as $key) {
                $keys[$key] = true;
            }
        }

        $known = [];
        foreach (DB::table('leads as l')
            ->leftJoin('branches as b', 'b.id', '=', 'l.source_branch_id')
            ->whereIn('l.contact_key', array_keys($keys))
            ->get([
                'l.id', 'l.contact_key', 'l.source_branch_id', 'l.source_conflict_at', 'l.archived_at', 'b.name as source_branch_name',
                'l.source_date_raw', 'l.lead_created_on', 'l.revision', 'l.respond_time', 'l.imported_cs_name',
                'l.imported_previous_keterangan', 'l.imported_keterangan', 'l.raw_kebutuhan', 'l.greeting', 'l.chat_time',
                'l.source_description', 'l.campaign_description', 'l.imported_definition',
            ]) as $lead) {
            $known[(string) $lead->contact_key] = [
                'id' => (int) $lead->id,
                'source_branch_id' => $lead->source_branch_id === null ? null : (int) $lead->source_branch_id,
                'source_branch_name' => $lead->source_branch_name,
                'source_conflict_at' => $lead->source_conflict_at,
                'archived_at' => $lead->archived_at,
                'source_date_raw' => $lead->source_date_raw,
                'lead_created_on' => $lead->lead_created_on,
                'revision' => (int) $lead->revision,
                'respond_time' => $lead->respond_time,
                'imported_cs_name' => $lead->imported_cs_name,
                'imported_keterangan' => $lead->imported_keterangan,
                'imported_previous_keterangan' => $lead->imported_previous_keterangan,
                'raw_kebutuhan' => $lead->raw_kebutuhan,
                'greeting' => $lead->greeting,
                'chat_time' => $lead->chat_time,
                'source_description' => $lead->source_description,
                'campaign_description' => $lead->campaign_description,
                'imported_definition' => $lead->imported_definition,
            ];
        }

        return $known;
    }

    /** @param array<string, string|null> $row */
    private function sourceHash(string $spreadsheetId, array $row, string $contactKey): string
    {
        return hash('sha256', implode('|', [$spreadsheetId, $row['source_tab'] ?? '', $row['source_row_no'] ?? '', $contactKey]));
    }

    /** @param array<string, string|null> $row */
    private function sourceOccurrenceLeadIdForMovedRow(string $spreadsheetId, array $row, string $contact): ?int
    {
        $leadId = DB::table('lead_source_occurrences as occurrence')
            ->join('leads as lead', 'lead.id', '=', 'occurrence.lead_id')
            ->where('occurrence.spreadsheet_id', $spreadsheetId)
            ->where('occurrence.source_tab', $row['source_tab'])
            ->whereIn('lead.contact_key', $this->contactKeys($contact))
            ->orderByDesc('occurrence.created_at')
            ->value('occurrence.lead_id');

        return $leadId === null ? null : (int) $leadId;
    }

    /** @param array<string, string|null> $row */
    private function recordSourceOccurrence(int $leadId, string $spreadsheetId, ?int $sourceBranchId, array $row, string $sourceHash): void
    {
        DB::table('lead_source_occurrences')->insertOrIgnore([
            'lead_id' => $leadId,
            'source_branch_id' => $sourceBranchId,
            'spreadsheet_id' => $spreadsheetId,
            'source_tab' => $row['source_tab'] ?? '',
            'source_row_no' => $row['source_row_no'] ?? null,
            'source_date_raw' => $row['source_date_raw'] ?? null,
            'source_hash' => $sourceHash,
            'created_at' => now(),
        ]);
    }

    /** @param array<string, string|null> $row */
    private function refreshSourceData(int $leadId, array $row, ?string $spreadsheetId = null, ?int $sourceBranchId = null, bool $refreshOtherFields = true, ?int $actorId = null): bool
    {
        $lead = (array) DB::table('leads')->where('id', $leadId)->lockForUpdate()->first([
            'source_row_no', 'source_branch_id', 'source_date_raw', 'lead_created_on', 'respond_time', 'imported_cs_name', 'imported_previous_keterangan', 'imported_keterangan',
            'raw_kebutuhan', 'greeting', 'chat_time', 'source_description', 'campaign_description', 'imported_definition',
        ]);
        if (! $lead) {
            return false;
        }

        $updates = $refreshOtherFields ? $this->sourceDataUpdates($lead, $row) : [];
        $sourceName = $spreadsheetId ? $this->missingSourceCsName($leadId, $lead, $row, $sourceBranchId) : null;
        if ($sourceName !== null) {
            $updates['imported_cs_name'] = $sourceName;
            $updates['revision'] = DB::raw('revision + 1');
        }
        if ($updates === []) {
            return false;
        }

        DB::table('leads')->where('id', $leadId)->update([...$updates, 'updated_at' => now()]);
        if ($sourceName !== null) {
            $this->recordSourceCsFilled($leadId, $actorId, $sourceName);
        }

        return true;
    }

    private function recordSourceCsFilled(int $leadId, ?int $actorId, string $sourceName): void
    {
        DB::table('lead_activity')->insert([
            'lead_id' => $leadId,
            'actor_id' => $actorId,
            'action' => 'Nama CS sumber diisi dari Google Sheets',
            'detail' => "Nama CS sumber diisi: {$sourceName}. CS utama tidak diubah.",
            'created_at' => now(),
        ]);
    }

    /** @param array<string, string|null> $row */
    private function fillMissingSourceCs(int $leadId, array $row, ?int $sourceBranchId, ?int $actorId): bool
    {
        $lead = (array) DB::table('leads')->where('id', $leadId)->lockForUpdate()->first(['source_branch_id', 'imported_cs_name', 'lead_created_on']);
        $sourceName = $lead ? $this->missingSourceCsName($leadId, $lead, $row, $sourceBranchId) : null;
        if ($sourceName === null) {
            return false;
        }
        DB::table('leads')->where('id', $leadId)->update(['imported_cs_name' => $sourceName, 'revision' => DB::raw('revision + 1'), 'updated_at' => now()]);
        $this->recordSourceCsFilled($leadId, $actorId, $sourceName);

        return true;
    }

    /**
     * A blank source CS name is filled from a synced row of the lead's own branch and first date,
     * whatever spreadsheet or row it now sits in, when that date carries exactly one name.
     * Only the source name changes; the primary CS stays as assigned.
     *
     * @param  array<string, int|string|null>  $lead
     * @param  array<string, string|null>  $row
     */
    private function missingSourceCsName(int $leadId, array $lead, array $row, ?int $sourceBranchId): ?string
    {
        $sourceName = trim((string) ($row['imported_cs_name'] ?? ''));
        $date = LeadSourceDate::parse($row['source_date_raw'] ?? null);
        if (! $sourceBranchId || $sourceName === '' || trim((string) ($lead['imported_cs_name'] ?? '')) !== ''
            || (int) $lead['source_branch_id'] !== $sourceBranchId || empty($row['source_tab'])
            || $lead['lead_created_on'] === null || $date !== $lead['lead_created_on']
            || count($this->sourceCsNamesByDate[$this->contactKey((string) ($row['contact_raw'] ?? '')).'|'.$date] ?? []) !== 1) {
            return null;
        }

        return DB::table('lead_sheet_origins')->where('lead_id', $leadId)->where('source_branch_id', $sourceBranchId)->exists() ? $sourceName : null;
    }

    /** @param array<string, int|string|null> $lead
     * @param  array<string, string|null>  $row
     * @return array<string, string>
     */
    private function sourceDataUpdates(array $lead, array $row): array
    {
        $updates = [];
        foreach ([
            'respond_time', 'imported_previous_keterangan', 'imported_keterangan', 'raw_kebutuhan',
            'greeting', 'source_description', 'campaign_description',
        ] as $field) {
            $value = $row[$field] ?? null;
            if ($value !== null && $value !== '' && ($lead[$field] ?? null) !== $value) {
                $updates[$field] = $value;
            }
        }
        $classification = $this->classification($row, $this->initialMilestones($row));
        if ($classification !== null && ($lead['imported_definition'] ?? null) !== $classification) {
            $updates['imported_definition'] = $classification;
        }

        return $updates;
    }

    public function contactKey(string $contact): string
    {
        $key = $this->legacyContactKey($contact);

        return str_starts_with($key, 'phone:0') ? 'phone:62'.substr($key, 7) : $key;
    }

    /** @return list<string> */
    private function contactKeys(string $contact): array
    {
        $normalized = $this->contactKey($contact);
        $keys = [$normalized, $this->legacyContactKey($contact)];
        if (str_starts_with($normalized, 'phone:62')) {
            $keys[] = 'phone:0'.substr($normalized, 8);
        }

        return array_values(array_unique($keys));
    }

    private function legacyContactKey(string $contact): string
    {
        $contact = trim($contact);
        $digits = preg_replace('/\D/', '', $contact) ?? '';

        return strlen($digits) >= 8 ? "phone:{$digits}" : 'contact:'.mb_strtolower($contact);
    }

    /** @param array<string, string|null> $row
     *  @return list<string> */
    private function initialMilestones(array $row): array
    {
        $text = mb_strtolower(trim(($row['imported_keterangan'] ?? '').' '.($row['imported_definition'] ?? '')));

        return match (true) {
            str_contains($text, 'repeat') || str_contains($text, 'closing') => ['closing_repeat'],
            str_contains($text, 'offline') || str_contains($text, 'datang') => ['offline'],
            str_contains($text, 'online') => ['online'],
            str_contains($text, 'pricelist') || str_contains($text, 'sampai pl') => ['price_list'],
            str_contains($text, 'tanya') || str_contains($text, 'warm') => ['asked'],
            str_contains($text, 'klik') || str_contains($text, 'cold') => ['clicked'],
            default => [],
        };
    }

    /** @param array<string, string|null> $row
     *  @param list<string> $milestones */
    private function classification(array $row, array $milestones): ?string
    {
        $definition = mb_strtolower(trim((string) ($row['imported_definition'] ?? '')));
        if (in_array($definition, ['cold', 'warm', 'hot'], true)) {
            return ucfirst($definition);
        }

        return match ($milestones[0] ?? null) {
            'clicked' => 'Cold',
            'asked', 'price_list' => 'Warm',
            'offline', 'online', 'closing_repeat' => 'Hot',
            default => null,
        };
    }

    /** @param list<string> $milestones */
    private function currentStage(array $milestones): ?string
    {
        foreach (array_reverse(array_keys(self::MILESTONES)) as $milestone) {
            if (in_array($milestone, $milestones, true)) {
                return $milestone;
            }
        }

        return null;
    }

    /**
     * @param  array<string, int|null>  $csByName
     * @param  object{id: int, name: string}|null  $branchOwner
     * @return array{0: int|null, 1: 'manual'|'source_matched'|'fallback'|'awaiting_account'|'unassigned'}
     */
    private function resolveOwner(string $sourceCsName, ?int $sourceBranchId, ?object $branchOwner, array $csByName): array
    {
        if ($sourceCsName !== '') {
            $owner = $csByName[CsName::key($sourceCsName)] ?? null;

            return $owner ? [(int) $owner, 'source_matched'] : [null, $sourceBranchId ? 'awaiting_account' : 'unassigned'];
        }

        if ($sourceBranchId && $branchOwner) {
            return [(int) $branchOwner->id, 'fallback'];
        }

        return [null, 'unassigned'];
    }

    /**
     * @param  array<string, string|null>  $row
     * @param  object{name: string}|null  $sourceBranch
     * @param  object{id: int, name: string}|null  $branchOwner
     */
    private function ownerImportDetail(array $row, ?object $sourceBranch, ?object $branchOwner, string $sourceCsName, ?int $owner, string $ownerResolution): string
    {
        $source = $row['source_tab']
            ? "Sumber: tab {$row['source_tab']} ({$row['source_date_raw']}). "
            : '';

        return $source.match ($ownerResolution) {
            'source_matched' => 'Ditugaskan dari Nama CS sumber ke akun CS cabang yang aktif.',
            'fallback' => "Nama CS sumber kosong; ditugaskan sementara ke {$branchOwner->name} ({$sourceBranch->name}).",
            'awaiting_account' => "Nama CS sumber {$sourceCsName} belum memiliki akun CS aktif di {$sourceBranch->name}; menunggu akun CS.",
            default => $owner ? 'CS terhubung dari nama pada CSV/XLSX.' : 'Belum ditugaskan ke CS.',
        };
    }
}
