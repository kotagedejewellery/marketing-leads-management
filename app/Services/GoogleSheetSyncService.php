<?php

namespace App\Services;

use App\Support\DailyLeadTabParser;
use App\Support\LeadSourceDate;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class GoogleSheetSyncService
{
    private const ROW_LIMIT = 5000;

    public const LOCK_NAME = 'lead-google-sheets-sync';

    public const LOCK_SECONDS = 600;

    public function __construct(
        private readonly LeadImportService $leadImporter,
        private readonly DailyLeadTabParser $dailyLeadTabParser,
    ) {}

    /** @return array{enriched: int, inserted: int, skipped: int, resurfaced: int, unassigned: int, awaiting_account: int, needs_review: int, missing_dates: int, chat_time_review: int, missing_source_fields: int, failed: int, partial: int} */
    public function sync(?int $actorId = null, ?int $branchId = null): array
    {
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }

        try {
            return $this->syncUnlocked($actorId, $branchId);
        } finally {
            $lock->release();
        }
    }

    /** @return array{enriched: int, inserted: int, skipped: int, resurfaced: int, unassigned: int, awaiting_account: int, needs_review: int, missing_dates: int, chat_time_review: int, missing_source_fields: int, failed: int, partial: int} */
    public function syncMonthly(?int $actorId, int $branchId, int $sourceId): array
    {
        $source = DB::table('branch_monthly_sheets')->where('id', $sourceId)->where('branch_id', $branchId)->first() ?? abort(404);
        if ($source->period > now('Asia/Jakarta')->format('Y-m')) {
            throw new RuntimeException('Spreadsheet bulan mendatang akan disinkronkan saat bulannya tiba.');
        }
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }
        try {
            return $this->syncUnlocked($actorId, $branchId, false, $sourceId);
        } finally {
            $lock->release();
        }
    }

    public function replaceMonthlySource(int $actorId, int $branchId, int $sourceId, string $spreadsheetId): void
    {
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }
        try {
            $source = DB::table('branch_monthly_sheets')->where('id', $sourceId)->where('branch_id', $branchId)->first() ?? abort(404);
            $data = $this->readBranch($this->googleClient(), $spreadsheetId);
            $date = LeadSourceDate::fromDailyTab('1', $data['spreadsheet_title'] ?? '');
            if ($date === null || substr($date, 0, 7) !== $source->period || $data['errors'] !== [] || ($data['coverage_errors'] ?? []) !== []) {
                throw new RuntimeException('Periode judul harus sesuai bulan dan semua tab harus dapat dibaca lengkap.');
            }
            DB::transaction(function () use ($actorId, $branchId, $sourceId, $spreadsheetId, $source): void {
                DB::table('branch_monthly_sheets')->where('id', $sourceId)->where('branch_id', $branchId)->update([
                    'spreadsheet_id' => $spreadsheetId, 'last_attempt_at' => null, 'last_success_at' => null,
                    'last_status' => null, 'last_error' => null, 'last_summary' => null,
                ]);
                $this->recordSourceEvent($branchId, $actorId, 'replaced', $source->spreadsheet_id, $spreadsheetId, 'Spreadsheet bulanan '.$source->period.' diganti.');
            });
        } finally {
            $lock->release();
        }
    }

    /** @return array{reason: string, warnings: list<string>, period: string|null, title: string|null, candidates: list<array{name: string|null, contact: string, tab: string|null, row: string|null, date: string|null, token: string, differences: list<string>}>, partial: bool} */
    public function sourceCsCandidates(int $leadId): array
    {
        $lead = DB::table('leads')->where('id', $leadId)->whereNull('archived_at')->first(['id', 'contact_raw', 'source_branch_id', 'lead_created_on', 'source_row_no']) ?? abort(404);
        $period = $lead->lead_created_on ? substr((string) $lead->lead_created_on, 0, 7) : null;
        $result = ['reason' => 'source_unavailable', 'warnings' => [], 'period' => $period, 'title' => null, 'candidates' => [], 'partial' => false];
        if (! $period || ! $lead->source_branch_id) {
            return $result;
        }
        $spreadsheetId = DB::table('branch_monthly_sheets')->where('branch_id', $lead->source_branch_id)->where('period', $period)->value('spreadsheet_id');
        $legacy = false;
        if (! is_string($spreadsheetId) || $spreadsheetId === '') {
            $spreadsheetId = DB::table('branches')->where('id', $lead->source_branch_id)->value('google_spreadsheet_id');
            if (! is_string($spreadsheetId) || $spreadsheetId === '') {
                return $result;
            }
            $legacy = true;
        }
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }
        try {
            $data = $this->readBranch($this->googleClient(), $spreadsheetId);
        } catch (Throwable $exception) {
            throw new RuntimeException($this->failureMessage($exception), previous: $exception);
        } finally {
            $lock->release();
        }
        $title = $data['spreadsheet_title'] ?? '';
        $sourceDate = LeadSourceDate::fromDailyTab('1', $title);
        if ($sourceDate === null || substr($sourceDate, 0, 7) !== $period) {
            throw new RuntimeException('Periode judul spreadsheet tidak sesuai dengan bulan yang didaftarkan.');
        }
        $origin = DB::table('lead_sheet_origins')->where('lead_id', $leadId)->where('spreadsheet_id', $spreadsheetId)->where('source_branch_id', $lead->source_branch_id)->exists();
        $matches = [];
        $leadContact = $this->leadImporter->contactKey((string) $lead->contact_raw);
        foreach ($data['rows'] as $row) {
            $contact = (string) ($row['contact_raw'] ?? '');
            if ($contact === '' || $this->leadImporter->contactKey($contact) !== $leadContact) {
                continue;
            }
            $candidate = ['name' => $row['imported_cs_name'] ?? null, 'contact' => $contact, 'tab' => $row['source_tab'] ?? null, 'row' => $row['source_row_no'] ?? null, 'date' => LeadSourceDate::parse($row['source_date_raw'] ?? null)];
            $differences = [];
            if ($candidate['date'] !== $lead->lead_created_on) {
                $differences[] = 'Tanggal berbeda dari lead';
            }
            if (mb_strtolower(trim($contact)) !== mb_strtolower(trim((string) $lead->contact_raw))) {
                $differences[] = 'Format kontak berbeda';
            }
            $matches[] = [...$candidate, 'differences' => $differences];
        }
        $snapshot = hash('sha256', json_encode($matches, JSON_THROW_ON_ERROR));
        foreach ($matches as &$candidate) {
            $candidate['token'] = hash_hmac('sha256', json_encode([$leadId, $spreadsheetId, $candidate, $snapshot], JSON_THROW_ON_ERROR), (string) config('app.key'));
        }
        unset($candidate);

        $reason = match (true) {
            ! $origin => 'origin_unknown',
            $matches === [] => 'row_not_found',
            count($matches) > 1 => 'ambiguous',
            trim((string) $matches[0]['name']) === '' => 'source_name_empty',
            $matches[0]['row'] !== $lead->source_row_no => 'row_changed',
            default => 'verify_source',
        };

        $warnings = [];
        if (count($matches) > 1) {
            $warnings[] = 'Ada beberapa kandidat. Nama yang sama belum tentu orang yang sama.';
        }
        if ($legacy) {
            $warnings[] = 'Menggunakan konfigurasi spreadsheet lama; periode judul sudah diperiksa.';
        }

        return ['reason' => $reason, 'warnings' => $warnings, 'period' => $period, 'title' => $title, 'candidates' => $matches, 'partial' => $data['errors'] !== [] || ($data['coverage_errors'] ?? []) !== []];
    }

    /** @return array{rows: int, matching: int, new: int, updates: int, conflicts: int, period: string|null, missing_source_fields: int, failed_tabs: int, coverage_errors: list<string>} */
    public function previewReplacement(int $branchId, string $spreadsheetId): array
    {
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }

        try {
            abort_unless(DB::table('branches')->where('id', $branchId)->exists(), 404);
            $sourceData = $this->readBranch($this->googleClient(), $spreadsheetId);

            return [
                ...$this->leadImporter->preview($sourceData['rows'], $branchId, $spreadsheetId),
                'period' => substr(LeadSourceDate::fromDailyTab('1', $sourceData['spreadsheet_title'] ?? '') ?? '', 0, 7) ?: null,
                'missing_source_fields' => $sourceData['missing_source_fields'],
                'failed_tabs' => count($sourceData['errors']),
                'coverage_errors' => $sourceData['coverage_errors'] ?? [],
            ];
        } finally {
            $lock->release();
        }
    }

    /** @return array{spreadsheet_id: string, spreadsheet_title: string, source_period: string|null, source_rows: int, source_fingerprint: string, source_comparison: array{rows: int, matching: int, new: int, updates: int, conflicts: int}, changes: list<array{lead_id: int, contact: string, tab: string, old_date: string|null, old_source_date: string|null, old_revision: int, new_date: string, old_cs: string|null, new_cs: string|null, old_chat_time: string|null, new_chat_time: string|null}>, matched: int, conflicts: int, uncertain: int, missing: int, archive_candidates: list<array{lead_id: int, contact: string, revision: int, lead_created_on: string|null, archive_reason: string}>, reappeared_archived: list<array{lead_id: int, contact: string, tab: string}>, coverage_errors: list<string>, chat_time_review: int, review: list<array{contact: string, tab: string, reason: string}>, failed_tabs: int} */
    public function previewReconciliation(int $branchId, ?int $sourceId = null): array
    {
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }
        try {
            return $this->reconciliationPlan($branchId, $sourceId);
        } finally {
            $lock->release();
        }
    }

    public function applyReconciliation(int $branchId, int $actorId, string $expectedHash, ?int $sourceId = null): int
    {
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }
        try {
            $plan = $this->reconciliationPlan($branchId, $sourceId);
            if ($plan['failed_tabs'] > 0 || $plan['changes'] === []
                || ! hash_equals($expectedHash, hash('sha256', json_encode($plan, JSON_THROW_ON_ERROR)))) {
                throw new RuntimeException('Sumber atau data lead berubah, atau ada tab gagal dibaca. Buat pratinjau baru.');
            }

            return $this->leadImporter->applyReconciliation($plan['changes'], $branchId, $actorId);
        } finally {
            $lock->release();
        }
    }

    /** @param list<int> $selectedLeadIds */
    public function archiveMissing(int $branchId, int $actorId, string $expectedHash, array $selectedLeadIds, ?string $month = null, ?int $sourceId = null): int
    {
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }
        try {
            $plan = $this->reconciliationPlan($branchId, $sourceId);
            if ($plan['failed_tabs'] > 0 || $plan['coverage_errors'] !== [] || $plan['source_rows'] === 0 || $selectedLeadIds === []
                || ! hash_equals($expectedHash, hash('sha256', json_encode($plan, JSON_THROW_ON_ERROR)))) {
                throw new RuntimeException('Sumber atau data lead berubah, tidak ada data sumber, atau ada tab gagal dibaca. Buat pratinjau baru.');
            }

            $selected = array_values(array_filter($plan['archive_candidates'], fn (array $candidate): bool => in_array($candidate['lead_id'], $selectedLeadIds, true) && ($month === null || ($candidate['lead_created_on'] !== null && substr($candidate['lead_created_on'], 0, 7) === $month))));
            if (count($selected) !== count($selectedLeadIds)) {
                throw new RuntimeException('Lead pilihan tidak lagi termasuk dalam pratinjau. Buat pratinjau baru.');
            }

            return $this->leadImporter->archiveMissing($selected, $branchId, $actorId);
        } finally {
            $lock->release();
        }
    }

    /** @return array{spreadsheet_id: string, spreadsheet_title: string, source_period: string|null, source_rows: int, source_fingerprint: string, source_comparison: array{rows: int, matching: int, new: int, updates: int, conflicts: int}, changes: list<array{lead_id: int, contact: string, tab: string, old_date: string|null, old_source_date: string|null, old_revision: int, new_date: string, old_cs: string|null, new_cs: string|null, old_chat_time: string|null, new_chat_time: string|null}>, matched: int, conflicts: int, uncertain: int, missing: int, archive_candidates: list<array{lead_id: int, contact: string, revision: int, lead_created_on: string|null, archive_reason: string}>, reappeared_archived: list<array{lead_id: int, contact: string, tab: string}>, coverage_errors: list<string>, chat_time_review: int, review: list<array{contact: string, tab: string, reason: string}>, failed_tabs: int} */
    private function reconciliationPlan(int $branchId, ?int $sourceId = null): array
    {
        $monthly = DB::table('branch_monthly_sheets')->where('branch_id', $branchId);
        $registered = (clone $monthly)->exists();
        $selected = $registered ? (clone $monthly)->when($sourceId !== null, fn ($query) => $query->where('id', $sourceId), fn ($query) => $query->where('period', now('Asia/Jakarta')->format('Y-m')))->first() : null;
        if ($sourceId !== null && ! $selected) {
            throw new RuntimeException('Spreadsheet bulanan tidak ditemukan pada cabang ini.');
        }
        $spreadsheetId = $registered
            ? $selected?->spreadsheet_id
            : DB::table('branches')->where('id', $branchId)->value('google_spreadsheet_id');
        if (! is_string($spreadsheetId) || $spreadsheetId === '') {
            throw new RuntimeException('Cabang ini belum memiliki spreadsheet sumber.');
        }
        try {
            $sourceData = $this->readBranch($this->googleClient(), $spreadsheetId);
        } catch (Throwable $exception) {
            throw new RuntimeException($this->failureMessage($exception), previous: $exception);
        }

        $sourceDate = LeadSourceDate::fromDailyTab('1', $sourceData['spreadsheet_title'] ?? '');
        if ($registered && ($sourceDate === null || substr($sourceDate, 0, 7) !== $selected->period)) {
            throw new RuntimeException('Periode judul spreadsheet tidak sesuai dengan bulan yang didaftarkan.');
        }
        $reconciliation = $this->leadImporter->previewReconciliation($sourceData['rows'], $branchId);
        if ($selected && $selected->period < now('Asia/Jakarta')->format('Y-m')) {
            $reconciliation['changes'] = [];
        }
        $reconciliation['archive_candidates'] = $this->explainArchiveCandidates($reconciliation['archive_candidates'], $branchId, $spreadsheetId, $sourceData['spreadsheet_title'] ?? '');

        if ($registered) {
            $ids = array_column($reconciliation['archive_candidates'], 'lead_id');
            $origins = DB::table('lead_sheet_origins')->whereIn('lead_id', $ids)->where('spreadsheet_id', $spreadsheetId)->where('source_branch_id', $branchId)->pluck('lead_id')->all();
            $other = DB::table('lead_source_occurrences')->whereIn('lead_id', $ids)->where(function ($query) use ($spreadsheetId, $branchId): void {
                $query->where('spreadsheet_id', '<>', $spreadsheetId)->orWhereNull('source_branch_id')->orWhere('source_branch_id', '<>', $branchId);
            })->pluck('lead_id')->all();
            $reconciliation['archive_candidates'] = array_values(array_filter($reconciliation['archive_candidates'], fn (array $candidate): bool => in_array($candidate['lead_id'], $origins) && ! in_array($candidate['lead_id'], $other) && $candidate['lead_created_on'] !== null && substr($candidate['lead_created_on'], 0, 7) === substr($sourceDate, 0, 7)));
        }

        return ['spreadsheet_id' => $spreadsheetId, 'spreadsheet_title' => $sourceData['spreadsheet_title'] ?? '', 'source_period' => $sourceDate === null ? null : substr($sourceDate, 0, 7), 'source_rows' => count($sourceData['rows']), 'source_fingerprint' => hash('sha256', json_encode($sourceData, JSON_THROW_ON_ERROR)), 'source_comparison' => $this->leadImporter->preview($sourceData['rows'], $branchId, $spreadsheetId), ...$reconciliation, 'failed_tabs' => count($sourceData['errors']), 'coverage_errors' => $sourceData['coverage_errors'] ?? []];
    }

    /**
     * @param  list<array{lead_id: int, contact: string, revision: int, lead_created_on: string|null}>  $candidates
     * @return list<array{lead_id: int, contact: string, revision: int, lead_created_on: string|null, archive_reason: string}>
     */
    private function explainArchiveCandidates(array $candidates, int $branchId, string $spreadsheetId, string $title): array
    {
        $ids = array_column($candidates, 'lead_id');
        $origins = DB::table('lead_sheet_origins')->whereIn('lead_id', $ids)->get(['lead_id', 'spreadsheet_id', 'source_branch_id'])->keyBy('lead_id');
        $occurrences = DB::table('lead_source_occurrences')->whereIn('lead_id', $ids)->get(['lead_id', 'spreadsheet_id', 'source_branch_id'])->groupBy('lead_id');
        $fileImports = DB::table('lead_activity')->whereIn('lead_id', $ids)->where('action', 'Diimpor dari CSV/XLSX')->pluck('lead_id')->all();
        $snapshot = DB::table('sheet_presence_snapshots')->where('branch_id', $branchId)->where('spreadsheet_id', $spreadsheetId)->value('snapshot');
        $state = is_string($snapshot) ? json_decode($snapshot, true) : [];
        $period = LeadSourceDate::fromDailyTab('1', $title);
        $syncError = (string) DB::table('branches')->where('id', $branchId)->value('google_sheets_sync_error');
        foreach ($candidates as &$candidate) {
            $id = $candidate['lead_id'];
            $origin = $origins->get($id);
            $otherSource = $occurrences->get($id, collect())->contains(fn ($occurrence): bool => $occurrence->spreadsheet_id !== $spreadsheetId || $occurrence->source_branch_id === null || (int) $occurrence->source_branch_id !== $branchId);
            $presence = $state['leads'][$id] ?? null;
            $candidate['archive_reason'] = match (true) {
                str_contains($syncError, 'Pengarsipan otomatis ditahan') => 'Pengarsipan otomatis ditahan; periksa cakupan sumber.',
                $period === null => 'Periode spreadsheet belum dapat dipastikan.',
                $candidate['lead_created_on'] === null => 'Tanggal awal lead belum tercatat.',
                substr($candidate['lead_created_on'], 0, 7) !== substr($period, 0, 7) => 'Tanggal awal lead di luar bulan spreadsheet aktif.',
                $otherSource => 'Lead pernah tercatat pada sumber lain.',
                in_array($id, $fileImports) => 'Lead pernah diimpor dari CSV/XLSX.',
                ! $origin || $origin->spreadsheet_id !== $spreadsheetId || (int) $origin->source_branch_id !== $branchId => 'Asal impor awal belum dapat dipastikan.',
                (bool) ($presence['manual_override'] ?? false) => 'Lead dipulihkan manual oleh Admin.',
                $presence === null => 'Lead belum dipantau pada sumber aktif.',
                ($presence['misses'] ?? 0) < 2 => 'Menunggu dua sinkronisasi lengkap.',
                default => 'Periksa riwayat dan sumber sebelum mengarsipkan.',
            };
        }
        unset($candidate);

        return $candidates;
    }

    public function acceptCoverage(int $branchId, int $actorId, string $expectedHash, ?int $sourceId = null): void
    {
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }
        try {
            $plan = $this->reconciliationPlan($branchId, $sourceId);
            if ($plan['failed_tabs'] > 0 || $plan['coverage_errors'] !== [] || LeadSourceDate::fromDailyTab('1', $plan['spreadsheet_title']) === null || ! hash_equals($expectedHash, hash('sha256', json_encode($plan, JSON_THROW_ON_ERROR)))) {
                throw new RuntimeException('Sumber berubah atau belum lengkap. Perbaiki sumber dan buat pratinjau baru.');
            }
            $sourceData = $this->readBranch($this->googleClient(), $plan['spreadsheet_id']);
            if (! hash_equals($plan['source_fingerprint'], hash('sha256', json_encode($sourceData, JSON_THROW_ON_ERROR)))) {
                throw new RuntimeException('Sumber berubah. Buat pratinjau baru.');
            }
            [$tabs, $blocks] = $this->coverageCounts($sourceData);
            app(SheetPresenceService::class)->acceptCoverage($branchId, $plan['spreadsheet_id'], $tabs, $blocks, $actorId);
        } finally {
            $lock->release();
        }
    }

    /**
     * @param  array{rows: list<array<string, string|null>>, tabs?: list<string>}  $sourceData
     * @return array{array<int|string, int>, array<string, int>}
     */
    private function coverageCounts(array $sourceData): array
    {
        $counts = array_fill_keys($sourceData['tabs'] ?? [], 0);
        $blocks = [];
        foreach ($sourceData['rows'] as $row) {
            $tab = (string) ($row['source_tab'] ?? '');
            if (array_key_exists($tab, $counts)) {
                $counts[$tab]++;
            }
            $sourceRow = (string) ($row['source_row_no'] ?? '');
            if (preg_match('/ (?:#|@)\d+/', $sourceRow)) {
                $block = preg_replace('/ (?:#|@)\d+/', '', $sourceRow, 1);
                $key = $tab.'|'.$block;
                $blocks[$key] = ($blocks[$key] ?? 0) + 1;
            }
        }

        return [$counts, $blocks];
    }

    /** @return array{enriched: int, inserted: int, skipped: int, resurfaced: int, unassigned: int, awaiting_account: int, needs_review: int, missing_dates: int, chat_time_review: int, missing_source_fields: int, failed: int, partial: int} */
    public function replaceSource(?int $actorId, int $branchId, string $spreadsheetId): array
    {
        if (DB::table('branch_monthly_sheets')->where('branch_id', $branchId)->exists()) {
            throw new RuntimeException('Cabang memakai sumber bulanan. Tambahkan spreadsheet melalui daftar bulan.');
        }
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }

        try {
            $branch = DB::table('branches')->where('id', $branchId)->first([
                'id',
                'google_spreadsheet_id',
                'google_sheets_synced_at',
                'google_sheets_sync_error',
            ]) ?? abort(404);
            DB::table('branches')->where('id', $branchId)->update([
                'google_spreadsheet_id' => $spreadsheetId,
                'google_sheets_synced_at' => null,
                'google_sheets_sync_error' => null,
            ]);

            try {
                $summary = $this->syncUnlocked($actorId, $branchId, true);
            } catch (Throwable $exception) {
                DB::table('branches')->where('id', $branchId)->update([
                    'google_spreadsheet_id' => $branch->google_spreadsheet_id,
                    'google_sheets_synced_at' => $branch->google_sheets_synced_at,
                    'google_sheets_sync_error' => $branch->google_sheets_sync_error,
                ]);
                $this->recordSourceEvent($branchId, $actorId, 'replacement_failed', $branch->google_spreadsheet_id, $spreadsheetId, $this->failureMessage($exception));

                throw $exception instanceof RuntimeException
                    ? $exception
                    : new RuntimeException($this->failureMessage($exception), previous: $exception);
            }

            $this->recordSourceEvent($branchId, $actorId, 'replaced', $branch->google_spreadsheet_id, $spreadsheetId, "{$summary['inserted']} lead baru, {$summary['enriched']} data sumber diperbarui.");

            return $summary;
        } finally {
            $lock->release();
        }
    }

    public function disconnect(?int $actorId, int $branchId): void
    {
        if (DB::table('branch_monthly_sheets')->where('branch_id', $branchId)->exists()) {
            throw new RuntimeException('Cabang memakai sumber bulanan dan tidak dapat diputus melalui pengaturan lama.');
        }
        $lock = Cache::lock(self::LOCK_NAME, self::LOCK_SECONDS);
        if (! $lock->get()) {
            throw new RuntimeException('Sinkronisasi Google Sheets sedang berjalan. Coba lagi beberapa saat lagi.');
        }

        try {
            $branch = DB::table('branches')->where('id', $branchId)->first(['id', 'google_spreadsheet_id']) ?? abort(404);
            DB::table('branches')->where('id', $branchId)->update([
                'google_spreadsheet_id' => null,
                'google_sheets_synced_at' => null,
                'google_sheets_sync_error' => null,
            ]);
            if ($branch->google_spreadsheet_id) {
                $this->recordSourceEvent($branchId, $actorId, 'disconnected', $branch->google_spreadsheet_id, null, 'Sinkronisasi Google Sheets dihentikan.');
            }
        } finally {
            $lock->release();
        }
    }

    /** @return array{enriched: int, inserted: int, skipped: int, resurfaced: int, unassigned: int, awaiting_account: int, needs_review: int, missing_dates: int, chat_time_review: int, missing_source_fields: int, failed: int, partial: int} */
    private function syncUnlocked(?int $actorId, ?int $branchId, bool $refreshKnownSourceData = false, ?int $sourceId = null): array
    {
        $sources = DB::table('branches')
            ->when($branchId, fn ($query) => $query->where('id', $branchId))
            ->orderBy('name')
            ->get(['id', 'name', 'google_spreadsheet_id']);
        $period = now('Asia/Jakarta')->format('Y-m');
        $monthly = DB::table('branch_monthly_sheets')->whereIn('branch_id', $sources->pluck('id'))->get()->groupBy('branch_id');
        $sources = $sources->map(function (object $source) use ($monthly, $period, $sourceId): object {
            $registered = $monthly->get($source->id, collect());
            $selected = $sourceId !== null ? $registered->firstWhere('id', $sourceId) : $registered->firstWhere('period', $period);
            $source->monthly_source_id = $selected?->id;
            $source->monthly_period = $selected?->period;
            if ($sourceId !== null || $registered->isNotEmpty()) {
                $source->google_spreadsheet_id = $selected?->spreadsheet_id;
            }

            return $source;
        })->filter(fn (object $source): bool => $source->google_spreadsheet_id !== null)->values();
        if ($sources->isEmpty()) {
            throw new RuntimeException($branchId ? 'Cabang ini belum memiliki Spreadsheet ID.' : 'Belum ada Spreadsheet ID pada konfigurasi cabang.');
        }

        try {
            $client = $this->googleClient();
        } catch (Throwable $exception) {
            $message = $this->failureMessage($exception);
            foreach ($sources as $source) {
                app(SheetPresenceService::class)->invalidate((int) $source->id, (string) $source->google_spreadsheet_id);
                if ($source->monthly_source_id !== null) {
                    DB::table('branch_monthly_sheets')->where('id', $source->monthly_source_id)->update(['last_attempt_at' => now(), 'last_status' => 'failed', 'last_error' => $message]);
                }
                if ($source->monthly_period === null || $source->monthly_period === $period) {
                    $this->recordFailure((int) $source->id, $message);
                }
            }
            $this->record('failed', null, $message);

            throw new RuntimeException($message, previous: $exception);
        }

        $summary = ['enriched' => 0, 'inserted' => 0, 'skipped' => 0, 'resurfaced' => 0, 'unassigned' => 0, 'awaiting_account' => 0, 'needs_review' => 0, 'missing_dates' => 0, 'chat_time_review' => 0, 'missing_source_fields' => 0, 'failed' => 0, 'partial' => 0];
        $failures = [];
        foreach ($sources as $source) {
            try {
                $sourceData = $this->readBranch($client, (string) $source->google_spreadsheet_id);
                if ($source->monthly_source_id !== null && substr(LeadSourceDate::fromDailyTab('1', $sourceData['spreadsheet_title'] ?? '') ?? '', 0, 7) !== $source->monthly_period) {
                    throw new RuntimeException('Periode judul spreadsheet tidak sesuai dengan bulan yang didaftarkan.');
                }
                $sourceSummary = DB::transaction(function () use ($actorId, $source, $sourceData, $refreshKnownSourceData): array {
                    $importSummary = $this->leadImporter->import(
                        $sourceData['rows'],
                        $actorId,
                        (string) $source->google_spreadsheet_id,
                        (int) $source->id,
                        $refreshKnownSourceData,
                        $source->monthly_period !== null && $source->monthly_period < now('Asia/Jakarta')->format('Y-m'),
                    );
                    if (isset($sourceData['tabs']) && ($source->monthly_period === null || $source->monthly_period === now('Asia/Jakarta')->format('Y-m'))) {
                        [$counts, $blocks] = $this->coverageCounts($sourceData);
                        $presence = app(SheetPresenceService::class)->reconcile(
                            (int) $source->id,
                            (string) $source->google_spreadsheet_id,
                            $this->leadImporter->sourceLeadIds($sourceData['rows'], (int) $source->id, (string) $source->google_spreadsheet_id),
                            $counts,
                            $sourceData['errors'] === [] && ($sourceData['coverage_errors'] ?? []) === [],
                            LeadSourceDate::fromDailyTab('1', $sourceData['spreadsheet_title'] ?? ''),
                            $blocks,
                        );
                        $importSummary = [...$importSummary, ...$presence];
                    }
                    $errors = [...$sourceData['errors'], ...($sourceData['coverage_errors'] ?? [])];
                    if ($importSummary['archive_held'] ?? false) {
                        $errors[] = 'Pengarsipan otomatis ditahan. Periksa periode, cakupan, dan tab pada Periksa data historis.';
                    }
                    $partialError = $errors === [] ? null : implode(' ', $errors);
                    $chatTimeReview = $this->leadImporter->previewReconciliation($sourceData['rows'], (int) $source->id)['chat_time_review'];
                    $branchSummary = [...$importSummary, 'chat_time_review' => $chatTimeReview, 'missing_source_fields' => $sourceData['missing_source_fields'], 'failed_tabs' => count($errors)];

                    if ($source->monthly_period === null || $source->monthly_period === now('Asia/Jakarta')->format('Y-m')) {
                        DB::table('branches')->where('id', $source->id)->update(['google_sheets_synced_at' => now(), 'google_sheets_sync_error' => $partialError]);
                    }
                    if ($source->monthly_source_id !== null) {
                        DB::table('branch_monthly_sheets')->where('id', $source->monthly_source_id)->update(['last_attempt_at' => now(), 'last_success_at' => now(), 'last_status' => $partialError === null ? 'success' : 'partial', 'last_error' => $partialError, 'last_summary' => json_encode($branchSummary, JSON_THROW_ON_ERROR)]);
                    }
                    if ($source->monthly_period === null || $source->monthly_period === now('Asia/Jakarta')->format('Y-m')) {
                        $this->record($partialError === null ? 'success' : 'partial', $branchSummary, $partialError, (int) $source->id);
                    }

                    return $branchSummary;
                });
                foreach (['enriched', 'inserted', 'skipped', 'resurfaced', 'unassigned', 'awaiting_account', 'needs_review', 'missing_dates', 'chat_time_review', 'missing_source_fields'] as $key) {
                    $summary[$key] += $sourceSummary[$key];
                }
                $summary['partial'] += $sourceSummary['failed_tabs'] > 0 || ($sourceSummary['archive_held'] ?? false) ? 1 : 0;
            } catch (Throwable $exception) {
                $message = $this->failureMessage($exception);
                app(SheetPresenceService::class)->invalidate((int) $source->id, (string) $source->google_spreadsheet_id);
                if ($source->monthly_source_id !== null) {
                    DB::table('branch_monthly_sheets')->where('id', $source->monthly_source_id)->update(['last_attempt_at' => now(), 'last_status' => 'failed', 'last_error' => $message]);
                }
                if ($source->monthly_period === null || $source->monthly_period === now('Asia/Jakarta')->format('Y-m')) {
                    $this->recordFailure((int) $source->id, $message);
                }
                $failures[] = "{$source->name}: {$message}";
                $summary['failed']++;
            }
        }

        if ($summary['failed'] === $sources->count()) {
            $message = $branchId
                ? "Sinkronisasi cabang gagal. {$failures[0]}"
                : 'Tidak ada cabang yang berhasil disinkronkan. '.implode(' ', $failures);
            $this->record('failed', $summary, $message);

            throw new RuntimeException($message);
        }
        $this->record($summary['failed'] || $summary['partial'] ? 'partial' : 'success', $summary);

        return $summary;
    }

    /** @return array{rows: list<array<string, string|null>>, missing_source_fields: int, errors: list<string>, spreadsheet_title?: string, coverage_errors?: list<string>, tabs?: list<string>} */
    protected function readBranch(PendingRequest $client, string $spreadsheetId): array
    {
        $metadata = $client->get("https://sheets.googleapis.com/v4/spreadsheets/{$spreadsheetId}?fields=sheets.properties,properties.title")->throw()->json();
        $sheets = is_array($metadata) && is_array($metadata['sheets'] ?? null) ? $metadata['sheets'] : [];
        /** @var list<string> $tabs */
        $tabs = collect($sheets)->map(fn (mixed $sheet) => $sheet['properties']['title'] ?? null)
            ->filter(fn (mixed $title) => is_string($title) && preg_match('/^\d{1,2}$/', $title) === 1 && (int) $title >= 1 && (int) $title <= 31)
            ->sortBy(fn (string $title) => (int) $title)->values()->all();
        if ($tabs === []) {
            throw new RuntimeException('Tidak menemukan tab harian bernama angka, misalnya 1 sampai 31.');
        }
        $ranges = array_map(fn (string $tab) => "'{$tab}'", $tabs);
        $query = implode('&', array_map(fn (string $range) => 'ranges='.rawurlencode($range), $ranges));
        $response = $client->get("https://sheets.googleapis.com/v4/spreadsheets/{$spreadsheetId}/values:batchGet?{$query}")->throw()->json('valueRanges', []);
        $valueRanges = is_array($response) ? $response : [];
        if (count($valueRanges) !== count($tabs)) {
            throw new RuntimeException('Respons Google Sheets tidak mencakup seluruh tab harian. Coba lagi sebelum mengarsipkan lead.');
        }
        $tabValues = [];
        $coverageErrors = [];
        foreach ($tabs as $index => $tab) {
            $range = $valueRanges[$index];
            if (! is_array($range) || (array_key_exists('values', $range) && ! is_array($range['values']))
                || ! is_string($range['range'] ?? null) || (! str_starts_with($range['range'], "'{$tab}'!") && ! str_starts_with($range['range'], "{$tab}!"))) {
                throw new RuntimeException('Respons Google Sheets tidak valid untuk tab '.$tab.'. Coba lagi.');
            }
            $values = $range['values'] ?? [];
            foreach ($values as $rowIndex => $row) {
                if (! is_array($row)) {
                    throw new RuntimeException('Respons Google Sheets tidak valid untuk tab '.$tab.'. Coba lagi.');
                }
                if (($rowIndex >= self::ROW_LIMIT || count($row) > 52) && array_filter($rowIndex >= self::ROW_LIMIT ? $row : array_slice($row, 52), fn ($cell) => $cell !== null && $cell !== '') !== []) {
                    $coverageErrors[$tab] = 'Tab '.$tab.' berisi data di luar batas A1:AZ5000; pengarsipan ditahan.';
                }
            }
            $tabValues[$tab] = array_map(fn (array $row) => array_slice($row, 0, 52), array_slice($values, 0, self::ROW_LIMIT));
        }
        $parsed = $this->dailyLeadTabParser->parseAll($tabValues);
        $spreadsheetTitle = is_string($metadata['properties']['title'] ?? null) ? $metadata['properties']['title'] : '';
        foreach ($parsed['rows'] as &$row) {
            $row['source_date_raw'] = LeadSourceDate::fromDailyTab((string) $row['source_tab'], $spreadsheetTitle);
        }
        unset($row);
        if ($parsed['rows'] === [] && $parsed['errors'] !== []) {
            throw new RuntimeException(implode(' ', $parsed['errors']));
        }
        if (count($parsed['rows']) > self::ROW_LIMIT) {
            throw new RuntimeException('Maksimal 5.000 lead total dari seluruh tab harian.');
        }

        return [...$parsed, 'spreadsheet_title' => $spreadsheetTitle, 'coverage_errors' => array_values($coverageErrors), 'tabs' => $tabs];
    }

    protected function accessToken(string $credentialsPath): string
    {
        $token = (new ServiceAccountCredentials(
            ['https://www.googleapis.com/auth/spreadsheets.readonly'],
            $credentialsPath,
        ))->fetchAuthToken();
        $accessToken = $token['access_token'] ?? null;
        if (! is_string($accessToken) || $accessToken === '') {
            throw new RuntimeException('Token Google Sheets tidak dapat dibuat.');
        }

        return $accessToken;
    }

    private function googleClient(): PendingRequest
    {
        $credentialsPath = (string) config('leads.google_sheets.credentials_path');
        if ($credentialsPath === '' || ! is_readable($credentialsPath)) {
            throw new RuntimeException('File kredensial Google Sheets belum dikonfigurasi di server.');
        }

        return Http::withToken($this->accessToken($credentialsPath))->acceptJson()->timeout(25)->retry(3, 500);
    }

    private function recordFailure(int $branchId, string $message): void
    {
        DB::transaction(function () use ($branchId, $message): void {
            DB::table('branches')->where('id', $branchId)->update(['google_sheets_sync_error' => $message]);
            $this->record('failed', null, $message, $branchId);
        });
    }

    private function recordSourceEvent(int $branchId, ?int $actorId, string $action, ?string $previousSpreadsheetId, ?string $spreadsheetId, ?string $detail = null): void
    {
        DB::table('branch_source_events')->insert([
            'branch_id' => $branchId,
            'actor_id' => $actorId,
            'action' => $action,
            'previous_spreadsheet_id' => $previousSpreadsheetId,
            'spreadsheet_id' => $spreadsheetId,
            'detail' => $detail,
            'created_at' => now(),
        ]);
    }

    private function failureMessage(Throwable $exception): string
    {
        if ($exception instanceof RuntimeException) {
            return $exception->getMessage();
        }
        if ($exception instanceof RequestException) {
            return match ($exception->response->status()) {
                401, 403 => 'Google Sheets tidak dapat diakses. Pastikan spreadsheet dibagikan ke email Service Account.',
                404 => 'Spreadsheet tidak ditemukan. Periksa ID spreadsheet pada cabang ini.',
                default => 'Google Sheets sementara tidak dapat diakses. Coba lagi beberapa saat lagi.',
            };
        }

        return 'Sistem tidak dapat menyimpan hasil sinkronisasi. Coba lagi.';
    }

    /** @param array<string, int|bool>|null $summary */
    private function record(string $status, ?array $summary = null, ?string $error = null, ?int $branchId = null): void
    {
        DB::table('lead_sync_runs')->insert([
            'branch_id' => $branchId,
            'source' => 'google_sheets',
            'status' => $status,
            'summary' => $summary ? json_encode($summary, JSON_THROW_ON_ERROR) : null,
            'error' => $error,
            'created_at' => now(),
            'completed_at' => now(),
        ]);
    }
}
