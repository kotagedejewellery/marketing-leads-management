<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\GoogleSheetSyncService;
use App\Services\LeadImportService;
use App\Services\SheetPresenceService;
use App\Support\DailyLeadTabParser;
use App\Support\LeadSourceDate;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Mockery;
use Tests\TestCase;

class LeadManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('password_hash')->nullable();
            $table->string('role')->default('cs');
            $table->boolean('bod_all_branches')->default(false);
            $table->boolean('active')->default(true);
        });
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('default_import_user_id')->nullable();
            $table->string('google_spreadsheet_id')->nullable()->unique();
            $table->timestamp('google_sheets_synced_at')->nullable();
            $table->text('google_sheets_sync_error')->nullable();
        });
        Schema::create('branch_monthly_sheets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->string('period', 7);
            $table->string('spreadsheet_id')->unique();
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamp('last_success_at')->nullable();
            $table->string('last_status')->nullable();
            $table->text('last_error')->nullable();
            $table->json('last_summary')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->unique(['branch_id', 'period']);
        });
        Schema::create('bod_branch_access', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('branch_id');
            $table->primary(['user_id', 'branch_id']);
        });
        Schema::create('cs_names_without_account', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->string('name');
            $table->string('name_key');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->unique(['branch_id', 'name_key']);
        });
        Schema::create('cs_source_name_aliases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('user_id');
            $table->string('source_name');
            $table->string('source_name_key');
            $table->timestamp('created_at')->nullable();
            $table->unique(['branch_id', 'source_name_key']);
        });
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assigned_user_id')->nullable();
            $table->string('owner_resolution')->default('manual');
            $table->unsignedBigInteger('source_branch_id')->nullable();
            $table->unsignedBigInteger('source_conflict_branch_id')->nullable();
            $table->timestamp('source_conflict_at')->nullable();
            $table->string('import_fingerprint')->nullable()->unique();
            $table->string('contact_key')->nullable()->unique();
            $table->string('source_row_no')->nullable();
            $table->string('source_date_raw')->nullable();
            $table->date('lead_created_on')->nullable();
            $table->text('contact_raw')->nullable();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->string('respond_time')->nullable();
            $table->string('imported_cs_name')->nullable();
            $table->text('imported_previous_keterangan')->nullable();
            $table->text('imported_keterangan')->nullable();
            $table->text('raw_kebutuhan')->nullable();
            $table->text('greeting')->nullable();
            $table->text('chat_time')->nullable();
            $table->string('source_description')->nullable();
            $table->string('campaign_description')->nullable();
            $table->string('imported_definition')->nullable();
            $table->string('intent_buying')->nullable();
            $table->date('usage_date')->nullable();
            $table->string('budget')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('outcome')->nullable();
            $table->string('outcome_factor')->nullable();
            $table->text('outcome_note')->nullable();
            $table->timestamp('outcome_recorded_at')->nullable();
            $table->string('current_stage')->nullable();
            $table->timestamp('next_follow_up_at')->nullable();
            $table->timestamp('crm_taken_over_at')->nullable();
            $table->unsignedBigInteger('revision')->default(0);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });
        Schema::create('lead_milestones', function (Blueprint $table) {
            $table->unsignedBigInteger('lead_id');
            $table->string('milestone');
            $table->boolean('is_active')->default(true);
            $table->timestamp('marked_at')->nullable();
            $table->unsignedBigInteger('marked_by')->nullable();
            $table->unique(['lead_id', 'milestone']);
        });
        Schema::create('lead_activity', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id');
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action');
            $table->text('detail')->nullable();
            $table->timestamp('created_at')->nullable();
        });
        Schema::create('lead_stage_transitions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id');
            $table->boolean('is_entry')->default(false);
            $table->string('from_stage')->nullable();
            $table->string('to_stage')->nullable();
            $table->unsignedBigInteger('changed_by')->nullable();
            $table->timestamp('changed_at')->nullable();
            $table->string('source')->default('live');
        });
        Schema::create('lead_collaborators', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('added_by')->nullable();
            $table->timestamp('added_at')->nullable();
            $table->timestamp('removed_at')->nullable();
            $table->unique(['lead_id', 'user_id']);
        });
        Schema::create('lead_source_occurrences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id');
            $table->unsignedBigInteger('source_branch_id')->nullable();
            $table->string('spreadsheet_id');
            $table->string('source_tab');
            $table->string('source_row_no')->nullable();
            $table->string('source_date_raw')->nullable();
            $table->string('source_hash')->unique();
            $table->timestamp('created_at')->nullable();
        });
        Schema::create('branch_source_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action');
            $table->string('previous_spreadsheet_id')->nullable();
            $table->string('spreadsheet_id')->nullable();
            $table->text('detail')->nullable();
            $table->timestamp('created_at')->nullable();
        });
        Schema::create('lead_sync_runs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('source');
            $table->string('status');
            $table->json('summary')->nullable();
            $table->text('error')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('completed_at')->nullable();
        });
        Schema::create('sheet_presence_snapshots', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id');
            $table->string('spreadsheet_id');
            $table->json('snapshot');
            $table->primary(['branch_id', 'spreadsheet_id']);
        });
        Schema::create('lead_sheet_origins', function (Blueprint $table) {
            $table->unsignedBigInteger('lead_id')->primary();
            $table->string('spreadsheet_id');
            $table->unsignedBigInteger('source_branch_id')->nullable();
        });
    }

    public function test_manual_and_file_creation_are_retired_without_changing_existing_leads(): void
    {
        $admin = $this->user('admin');
        $cs = $this->user('cs');
        $leadId = \DB::table('leads')->insertGetId(['contact_raw' => 'Existing', 'contact_key' => 'contact:existing', 'created_at' => now(), 'updated_at' => now()]);

        foreach ([$admin, $cs] as $user) {
            $this->actingAs($user)->post('/leads', ['contact_raw' => 'New'])->assertStatus(410);
        }
        $this->actingAs($admin)->post('/leads/import')->assertStatus(410);
        $this->actingAs($cs)->post('/leads/import')->assertForbidden();
        $this->assertDatabaseCount('leads', 1);
        $this->assertDatabaseHas('leads', ['id' => $leadId, 'contact_raw' => 'Existing']);
    }

    public function test_existing_manual_and_file_imported_leads_keep_access_history_and_assignment(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branch]);
        $admin = $this->user('admin');

        foreach (['Lead dibuat manual', 'Diimpor dari CSV/XLSX'] as $index => $action) {
            $leadId = \DB::table('leads')->insertGetId([
                'contact_raw' => 'Lead lama '.$index,
                'contact_key' => 'contact:lama'.$index,
                'source_branch_id' => $branch,
                'assigned_user_id' => $cs->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            \DB::table('lead_activity')->insert(['lead_id' => $leadId, 'actor_id' => $admin->id, 'action' => $action, 'detail' => 'Riwayat lama', 'created_at' => now()]);

            foreach ([$admin, $cs] as $user) {
                $this->actingAs($user)->get("/leads/{$leadId}")->assertOk();
                $this->get("/leads/{$leadId}/history-preview")->assertOk()->assertJsonFragment(['action' => $action, 'detail' => 'Riwayat lama']);
            }
            $this->actingAs($cs)->patch("/leads/{$leadId}", ['inline' => true, 'keterangan' => 'Tindak lanjut lama'])->assertRedirect();
            $this->assertDatabaseHas('leads', ['id' => $leadId, 'source_branch_id' => $branch, 'assigned_user_id' => $cs->id, 'keterangan' => 'Tindak lanjut lama']);
            $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'action' => $action, 'detail' => 'Riwayat lama']);
        }
    }

    public function test_monthly_sources_select_current_month_and_sync_historical_without_archiving(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10 12:00:00', 'Asia/Jakarta'));
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'legacy']);
        $cs = $this->user('cs', ['branch_id' => $branch, 'name' => 'Dilla']);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $cs->id]);
        $november = \DB::table('branch_monthly_sheets')->insertGetId(['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'november']);
        $december = \DB::table('branch_monthly_sheets')->insertGetId(['branch_id' => $branch, 'period' => '2026-12', 'spreadsheet_id' => 'december']);
        $row = ['source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'source_tab' => '1', 'contact_raw' => '081234567890', 'imported_cs_name' => '', 'greeting' => 'Lama'];
        $missing = [...$row, 'source_row_no' => '2', 'contact_raw' => '081234567891'];
        $importer = app(LeadImportService::class);
        $importer->import([$row, $missing], null, 'november', $branch);
        $lead = (int) \DB::table('leads')->where('contact_key', 'phone:6281234567890')->value('id');
        $missingLead = (int) \DB::table('leads')->where('contact_key', 'phone:6281234567891')->value('id');
        \DB::table('leads')->where('id', $lead)->update(['greeting' => 'Terbaru']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [$importer, app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->times(3)->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->with(Mockery::any(), 'december')->andReturn(['rows' => [], 'tabs' => ['1'], 'spreadsheet_title' => 'Desember 2026', 'missing_source_fields' => 0, 'errors' => []]);
        $sync->shouldReceive('readBranch')->twice()->with(Mockery::any(), 'november')->andReturn(['rows' => [[...$row, 'imported_cs_name' => 'Dilla']], 'tabs' => ['1'], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []]);
        $sync->sync(null, $branch);
        $sync->syncMonthly($cs->id, $branch, $november);
        $sync->syncMonthly($cs->id, $branch, $november);
        $this->assertDatabaseHas('leads', ['id' => $lead, 'archived_at' => null, 'greeting' => 'Terbaru', 'imported_cs_name' => 'Dilla']);
        $this->assertDatabaseHas('leads', ['id' => $missingLead, 'archived_at' => null]);
        $this->assertDatabaseHas('branches', ['id' => $branch, 'google_spreadsheet_id' => 'legacy']);
        $this->assertDatabaseHas('branch_monthly_sheets', ['id' => $november, 'last_status' => 'success']);
        $this->assertDatabaseHas('branch_monthly_sheets', ['id' => $december, 'last_status' => 'success']);
        $this->travelBack();
    }

    public function test_monthly_registration_requires_matching_title_and_admin(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'legacy']);
        $admin = $this->user('admin');
        $cs = $this->user('cs', ['branch_id' => $branch]);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->twice()->andReturn('token');
        $sync->shouldReceive('readBranch')->twice()->andReturn(['rows' => [], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []]);
        $this->app->instance(GoogleSheetSyncService::class, $sync);
        $input = ['period' => '2026-11', 'spreadsheet_id' => 'november'];
        $this->actingAs($cs)->post("/branches/{$branch}/monthly-sheets", $input)->assertForbidden();
        \DB::table('branches')->insert(['name' => 'Solo', 'google_spreadsheet_id' => 'other-legacy']);
        $this->actingAs($admin)->post("/branches/{$branch}/monthly-sheets", ['period' => '2026-10', 'spreadsheet_id' => 'other-legacy'])->assertSessionHasErrors('spreadsheet_id');
        $this->actingAs($admin)->post("/branches/{$branch}/monthly-sheets", [...$input, 'period' => '2026-12'])->assertSessionHasErrors('spreadsheet_id');
        $this->actingAs($admin)->post("/branches/{$branch}/monthly-sheets", $input)->assertRedirect();
        $this->assertDatabaseHas('branch_monthly_sheets', ['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'november']);
        $this->assertDatabaseHas('branches', ['id' => $branch, 'google_spreadsheet_id' => 'legacy']);
        $this->actingAs($admin)->post("/branches/{$branch}/monthly-sheets", $input)->assertSessionHasErrors(['period', 'spreadsheet_id']);
    }

    public function test_monthly_sync_does_not_reuse_legacy_source_when_current_month_is_missing(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10 12:00:00', 'Asia/Jakarta'));
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'legacy']);
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'november']);
        try {
            app(GoogleSheetSyncService::class)->sync(null, $branch);
            $this->fail('Sumber lama tidak boleh dipakai untuk bulan yang belum terdaftar.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('belum memiliki', $exception->getMessage());
        }
        $this->assertDatabaseHas('branches', ['id' => $branch, 'google_spreadsheet_id' => 'legacy']);
        $this->assertDatabaseCount('leads', 0);
        $this->travelBack();
    }

    public function test_monthly_sync_rejects_changed_title_before_import(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10 12:00:00', 'Asia/Jakarta'));
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $source = \DB::table('branch_monthly_sheets')->insertGetId(['branch_id' => $branch, 'period' => '2026-12', 'spreadsheet_id' => 'december']);
        $cs = $this->user('cs', ['branch_id' => $branch]);
        $admin = $this->user('admin');
        $this->actingAs($cs)->post("/branches/{$branch}/monthly-sheets/{$source}/sync")->assertForbidden();
        $other = \DB::table('branches')->insertGetId(['name' => 'Solo']);
        $this->actingAs($admin)->post("/branches/{$other}/monthly-sheets/{$source}/sync")->assertNotFound();
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->andReturn(['rows' => [['contact_raw' => '081234567890']], 'tabs' => ['1'], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []]);
        try {
            $sync->sync(null, $branch);
            $this->fail('Judul dengan periode yang berubah tidak boleh diimpor.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('Periode', $exception->getMessage());
        }
        $this->assertDatabaseHas('branch_monthly_sheets', ['id' => $source, 'last_status' => 'failed']);
        $this->assertDatabaseCount('leads', 0);
        $this->travelBack();
    }

    public function test_monthly_reconciliation_rejects_a_changed_spreadsheet_period(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10 12:00:00', 'Asia/Jakarta'));
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2026-12', 'spreadsheet_id' => 'december']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->andReturn(['rows' => [], 'tabs' => ['1'], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []]);
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Periode');
        $sync->previewReconciliation($branch);
    }

    public function test_monthly_source_can_be_replaced_without_changing_leads(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $source = \DB::table('branch_monthly_sheets')->insertGetId(['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'old']);
        $admin = $this->user('admin');
        $cs = $this->user('cs', ['branch_id' => $branch]);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->twice()->andReturn('token');
        $sync->shouldReceive('readBranch')->twice()->andReturn(
            ['rows' => [], 'spreadsheet_title' => 'Desember 2026', 'missing_source_fields' => 0, 'errors' => []],
            ['rows' => [], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []],
        );
        $this->app->instance(GoogleSheetSyncService::class, $sync);
        $url = "/branches/{$branch}/monthly-sheets/{$source}";
        $this->actingAs($cs)->patch($url, ['spreadsheet_id' => 'new'])->assertForbidden();
        $this->actingAs($admin)->patch($url, ['spreadsheet_id' => 'new'])->assertSessionHasErrors('spreadsheet_id');
        $this->assertDatabaseHas('branch_monthly_sheets', ['id' => $source, 'spreadsheet_id' => 'old']);
        $this->actingAs($admin)->patch($url, ['spreadsheet_id' => 'new'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('branch_monthly_sheets', ['id' => $source, 'spreadsheet_id' => 'new']);
        $this->assertDatabaseHas('branch_source_events', ['branch_id' => $branch, 'action' => 'replaced', 'previous_spreadsheet_id' => 'old', 'spreadsheet_id' => 'new']);
        $this->assertDatabaseCount('leads', 0);
    }

    public function test_reconciliation_can_select_a_historical_month(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10 12:00:00', 'Asia/Jakarta'));
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $source = \DB::table('branch_monthly_sheets')->insertGetId(['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'november']);
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2026-12', 'spreadsheet_id' => 'december']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->with(Mockery::any(), 'november')->andReturn(['rows' => [], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []]);
        $preview = $sync->previewReconciliation($branch, $source);
        $this->assertSame('november', $preview['spreadsheet_id']);
        $this->assertSame('2026-11', $preview['source_period']);
        $this->assertSame([], $preview['changes']);
        $this->travelBack();
    }

    public function test_historical_scheduler_only_reads_past_registered_months(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10 12:00:00', 'Asia/Jakarta'));
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $past = \DB::table('branch_monthly_sheets')->insertGetId(['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'november']);
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2026-12', 'spreadsheet_id' => 'december']);
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2027-01', 'spreadsheet_id' => 'january']);
        $sync = Mockery::mock(GoogleSheetSyncService::class);
        $sync->shouldReceive('syncMonthly')->once()->with(null, $branch, $past)->andReturn(['failed' => 0, 'partial' => 0]);
        $this->app->instance(GoogleSheetSyncService::class, $sync);
        $this->artisan('leads:sync-historical-google-sheets')->assertSuccessful();
        $this->travelBack();
    }

    public function test_monthly_preview_only_offers_safe_current_source_archive_candidates(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10 12:00:00', 'Asia/Jakarta'));
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $this->user('cs', ['branch_id' => $branch, 'name' => 'Dilla']);
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2026-12', 'spreadsheet_id' => 'december']);
        $row = ['source_row_no' => '1', 'source_date_raw' => '2026-12-01', 'source_tab' => '1', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $missing = [...$row, 'source_row_no' => '2', 'contact_raw' => '081234567891'];
        $shared = [...$row, 'source_row_no' => '3', 'contact_raw' => '081234567892'];
        $importer = app(LeadImportService::class);
        $importer->import([$row, $missing, $shared], null, 'december', $branch);
        $sharedId = (int) \DB::table('leads')->where('contact_key', 'phone:6281234567892')->value('id');
        \DB::table('lead_source_occurrences')->insert(['lead_id' => $sharedId, 'source_branch_id' => $branch, 'spreadsheet_id' => 'november', 'source_tab' => '1', 'source_hash' => str_repeat('a', 64)]);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [$importer, app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->andReturn(['rows' => [$row], 'tabs' => ['1'], 'spreadsheet_title' => 'Desember 2026', 'missing_source_fields' => 0, 'errors' => []]);
        $preview = $sync->previewReconciliation($branch);
        $this->assertSame('december', $preview['spreadsheet_id']);
        $this->assertSame(['081234567891'], array_column($preview['archive_candidates'], 'contact'));
        $this->travelBack();
    }

    public function test_google_sheet_sync_refuses_to_overlap_an_existing_sync(): void
    {
        $lock = Cache::lock('lead-google-sheets-sync', 120);
        $this->assertTrue($lock->get());

        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessage('Sinkronisasi Google Sheets sedang berjalan');

            app(GoogleSheetSyncService::class)->sync();
        } finally {
            $lock->release();
        }
    }

    public function test_google_sheet_sync_rejects_an_incomplete_batch_response(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        Http::fake(fn (Request $request) => str_contains($request->url(), 'fields=sheets.properties')
            ? Http::response(['properties' => ['title' => 'November 2026'], 'sheets' => [['properties' => ['title' => '1']], ['properties' => ['title' => '2']]]])
            : Http::response(['valueRanges' => [['values' => []]]]));
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('tidak mencakup seluruh tab');
        $sync->sync(null, $branchId);
    }

    public function test_reconciliation_rejects_malformed_sheet_response(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        Http::fake(fn (Request $request) => str_contains($request->url(), 'fields=sheets.properties')
            ? Http::response(['properties' => ['title' => 'November 2026'], 'sheets' => [['properties' => ['title' => '1']]]])
            : Http::response(['valueRanges' => [null]]));
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Respons Google Sheets');
        $sync->previewReconciliation($branchId);
    }

    public function test_reconciliation_reports_google_sheets_access_failure(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        Http::fake(['*' => Http::response([], 403)]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Google Sheets tidak dapat diakses');
        $sync->previewReconciliation($branchId);
    }

    public function test_reconciliation_keeps_manual_leads_and_detects_legacy_imports_and_archived_leads(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $importer = app(LeadImportService::class);
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $importer->import([$row, [...$row, 'source_row_no' => '2', 'contact_raw' => '081234567891']], null, 'sheet', $branchId);
        $legacy = (int) \DB::table('leads')->where('contact_raw', '081234567891')->value('id');
        \DB::table('leads')->where('id', $legacy)->update(['import_fingerprint' => null]);
        $archived = (int) \DB::table('leads')->where('contact_raw', '081234567890')->value('id');
        \DB::table('leads')->where('id', $archived)->update(['archived_at' => now()]);
        $manual = \DB::table('leads')->insertGetId(['source_branch_id' => $branchId, 'contact_key' => 'phone:6281234567892', 'contact_raw' => '081234567892']);
        \DB::table('lead_activity')->insert(['lead_id' => $manual, 'action' => 'Lead dibuat manual', 'created_at' => now()]);
        $preview = $importer->previewReconciliation([$row], $branchId);
        $this->assertSame([$legacy], array_column($preview['archive_candidates'], 'lead_id'));
        $this->assertSame([$archived], array_column($preview['reappeared_archived'], 'lead_id'));
        $this->assertSame(1, $importer->archiveMissing($preview['archive_candidates'], $branchId, $this->user('admin')->id));
        $this->assertNotNull(\DB::table('leads')->where('id', $legacy)->value('archived_at'));
        $this->assertDatabaseHas('leads', ['id' => $manual, 'archived_at' => null]);
        $this->assertNotNull(\DB::table('leads')->where('id', $archived)->value('archived_at'));
    }

    public function test_reconciliation_blocks_archiving_when_data_is_outside_import_limits(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $admin = $this->user('admin');
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        app(LeadImportService::class)->import([$row], null, 'sheet', $branchId);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $headers = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        Http::fake(fn (Request $request) => str_contains($request->url(), 'fields=sheets.properties')
            ? Http::response(['properties' => ['title' => 'November 2026'], 'sheets' => [['properties' => ['title' => '1']]]])
            : Http::response(['valueRanges' => [['range' => "'1'!A1:BA6", 'values' => [[], [], ['Whatsapp 1'], $headers, ['1', '081234567891'], [...array_fill(0, 52, ''), 'data']]]]]));
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->twice()->andReturn('token');
        $plan = $sync->previewReconciliation($branchId);
        $this->assertNotEmpty($plan['coverage_errors']);
        try {
            $sync->archiveMissing($branchId, $admin->id, hash('sha256', json_encode($plan, JSON_THROW_ON_ERROR)), [(int) ($plan['archive_candidates'][0]['lead_id'] ?? 0)]);
            $this->fail('Sumber yang terpotong tidak boleh mengarsipkan lead.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('Buat pratinjau baru', $exception->getMessage());
        }
        $this->assertSame(0, \DB::table('leads')->whereNotNull('archived_at')->count());
    }

    public function test_sync_archives_missing_phone_after_two_complete_reads_and_restores_it(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        \DB::table('branches')->where('id', $branchId)->update(['default_import_user_id' => $cs->id]);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $row = fn (string $contact, string $number) => ['source_row_no' => $number, 'source_date_raw' => '2026-12-01', 'source_tab' => '1', 'contact_raw' => $contact, 'imported_cs_name' => 'Dilla'];
        $a = $row('081234567891', '1');
        $b = $row('081234567892', '2');
        $name = $row('Daus', '3');
        $snapshot = fn (array $rows) => ['rows' => $rows, 'tabs' => ['1'], 'spreadsheet_title' => 'Desember 2026', 'missing_source_fields' => 0, 'errors' => [], 'coverage_errors' => []];
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->times(4)->andReturn('token');
        $sync->shouldReceive('readBranch')->times(4)->andReturn($snapshot([$a, $b, $name]), $snapshot([$b]), $snapshot([$b]), $snapshot([$a, $b]));

        $sync->sync(null, $branchId);
        $sync->sync(null, $branchId);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567891', 'archived_at' => null]);
        $summary = json_decode((string) \DB::table('lead_sync_runs')->where('branch_id', $branchId)->latest('id')->value('summary'), true);
        $this->assertSame(1, $summary['review_missing']);
        $sync->sync(null, $branchId);
        $lead = \DB::table('leads')->where('contact_key', 'phone:6281234567891')->first();
        $this->assertNotNull($lead->archived_at);
        $this->assertDatabaseHas('leads', ['contact_raw' => 'Daus', 'archived_at' => null]);
        $sync->sync(null, $branchId);
        $this->assertDatabaseHas('leads', ['id' => $lead->id, 'archived_at' => null]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $lead->id, 'action' => 'Lead diarsipkan otomatis']);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $lead->id, 'action' => 'Lead dipulihkan otomatis']);
    }

    public function test_sync_does_not_archive_after_incomplete_or_empty_reads(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        \DB::table('branches')->where('id', $branchId)->update(['default_import_user_id' => $cs->id]);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $row = fn (string $contact, string $number) => ['source_row_no' => $number, 'source_date_raw' => '2026-12-01', 'source_tab' => '1', 'contact_raw' => $contact, 'imported_cs_name' => 'Dilla'];
        $a = $row('081234567891', '1');
        $b = $row('081234567892', '2');
        $snapshot = fn (array $rows, array $errors = []) => ['rows' => $rows, 'tabs' => ['1'], 'spreadsheet_title' => 'Desember 2026', 'missing_source_fields' => 0, 'errors' => $errors, 'coverage_errors' => []];
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->times(6)->andReturn('token');
        $sync->shouldReceive('readBranch')->times(6)->andReturn($snapshot([$a, $b]), $snapshot([$b]), $snapshot([$b], ['Tab gagal']), $snapshot([$b]), $snapshot([]), $snapshot([$b]));

        for ($i = 0; $i < 6; $i++) {
            $sync->sync(null, $branchId);
        }
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567891', 'archived_at' => null]);
    }

    public function test_sync_preserves_leads_with_another_source_or_manual_archive(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $otherSource = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567891', 'contact_raw' => '081234567891', 'source_branch_id' => $branch, 'lead_created_on' => '2026-12-01']);
        $manualArchive = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567892', 'contact_raw' => '081234567892', 'source_branch_id' => $branch, 'lead_created_on' => '2026-12-01']);
        \DB::table('lead_source_occurrences')->insert(['lead_id' => $otherSource, 'source_branch_id' => $branch, 'spreadsheet_id' => 'older-sheet', 'source_tab' => '1', 'source_hash' => str_repeat('a', 64)]);
        $presence = app(SheetPresenceService::class);
        $presence->reconcile($branch, 'sheet', [$otherSource, $manualArchive], ['1' => 2], true, '2026-12-01');
        \DB::table('leads')->where('id', $manualArchive)->update(['archived_at' => now()]);
        \DB::table('lead_activity')->insert(['lead_id' => $manualArchive, 'action' => 'Lead diarsipkan', 'created_at' => now()]);
        $presence->reconcile($branch, 'sheet', [$manualArchive], ['1' => 1], true, '2026-12-01');
        $presence->reconcile($branch, 'sheet', [$manualArchive], ['1' => 1], true, '2026-12-01');
        $this->assertDatabaseHas('leads', ['id' => $otherSource, 'archived_at' => null]);
        $this->assertNotNull(\DB::table('leads')->where('id', $manualArchive)->value('archived_at'));
        $presence->reconcile($branch, 'new-sheet', [$manualArchive], ['1' => 1], true, '2026-12-01');
        $this->assertDatabaseHas('leads', ['id' => $otherSource, 'archived_at' => null]);
    }

    public function test_sync_preserves_older_leads_and_holds_archiving_when_a_tab_disappears(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $older = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567891', 'source_branch_id' => $branch, 'lead_created_on' => '2026-11-01']);
        $current = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567892', 'source_branch_id' => $branch, 'lead_created_on' => '2026-12-01']);
        \DB::table('lead_sheet_origins')->insert(['lead_id' => $current, 'spreadsheet_id' => 'sheet', 'source_branch_id' => $branch]);
        $presence = app(SheetPresenceService::class);
        $presence->reconcile($branch, 'sheet', [$older, $current], ['1' => 1, '2' => 1], true, '2026-12-01');
        $held = $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $this->assertTrue($held['archive_held']);
        $presence->reconcile($branch, 'sheet', [], ['1' => 1, '2' => 1], true, '2026-12-01');
        $result = $presence->reconcile($branch, 'sheet', [], ['1' => 1, '2' => 1], true, '2026-12-01');
        $this->assertSame(1, $result['review_missing']);
        $this->assertDatabaseHas('leads', ['id' => $older, 'archived_at' => null]);
        $this->assertNotNull(\DB::table('leads')->where('id', $current)->value('archived_at'));
    }

    public function test_sync_does_not_restore_a_lead_archived_manually_after_an_automatic_archive(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $lead = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567891', 'source_branch_id' => $branch, 'lead_created_on' => '2026-12-01']);
        \DB::table('lead_sheet_origins')->insert(['lead_id' => $lead, 'spreadsheet_id' => 'sheet', 'source_branch_id' => $branch]);
        $presence = app(SheetPresenceService::class);
        $presence->reconcile($branch, 'sheet', [$lead], ['1' => 2], true, '2026-12-01');
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $this->assertNotNull(\DB::table('leads')->where('id', $lead)->value('archived_at'));
        \DB::table('leads')->where('id', $lead)->update(['archived_at' => null]);
        \DB::table('lead_activity')->insert(['lead_id' => $lead, 'action' => 'Lead dipulihkan', 'created_at' => now()]);
        \DB::table('leads')->where('id', $lead)->update(['archived_at' => now()]);
        \DB::table('lead_activity')->insert(['lead_id' => $lead, 'action' => 'Lead diarsipkan', 'created_at' => now()]);
        $presence->reconcile($branch, 'sheet', [$lead], ['1' => 1], true, '2026-12-01');
        $this->assertNotNull(\DB::table('leads')->where('id', $lead)->value('archived_at'));
    }

    public function test_sync_respects_manual_restore_while_missing_and_restores_from_a_new_sheet(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $lead = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567891', 'source_branch_id' => $branch, 'lead_created_on' => '2026-12-01']);
        \DB::table('lead_sheet_origins')->insert(['lead_id' => $lead, 'spreadsheet_id' => 'sheet', 'source_branch_id' => $branch]);
        $presence = app(SheetPresenceService::class);
        $presence->reconcile($branch, 'sheet', [$lead], ['1' => 2], true, '2026-12-01');
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $this->assertNotNull(\DB::table('leads')->where('id', $lead)->value('archived_at'));
        $presence->reconcile($branch, 'new-sheet', [$lead], ['1' => 1], true, '2027-01-01');
        $this->assertDatabaseHas('leads', ['id' => $lead, 'archived_at' => null]);
        \DB::table('lead_activity')->insert(['lead_id' => $lead, 'action' => 'Lead dipulihkan massal', 'created_at' => now()]);
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $this->assertDatabaseHas('leads', ['id' => $lead, 'archived_at' => null]);
    }

    public function test_sync_keeps_ambiguous_file_origins_and_future_dates_active(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $fileLead = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567891', 'source_branch_id' => $branch, 'lead_created_on' => '2026-12-01']);
        $futureLead = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567892', 'source_branch_id' => $branch, 'lead_created_on' => '2027-01-01']);
        \DB::table('lead_sheet_origins')->insert(['lead_id' => $futureLead, 'spreadsheet_id' => 'sheet', 'source_branch_id' => $branch]);
        $presence = app(SheetPresenceService::class);
        $presence->reconcile($branch, 'sheet', [$fileLead, $futureLead], ['1' => 3], true, '2026-12-01');
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $this->assertDatabaseHas('leads', ['id' => $fileLead, 'archived_at' => null]);
        $this->assertDatabaseHas('leads', ['id' => $futureLead, 'archived_at' => null]);
    }

    public function test_missing_block_holds_archiving_until_admin_accepts_coverage(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $lead = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567891', 'source_branch_id' => $branch, 'lead_created_on' => '2026-12-01']);
        \DB::table('lead_sheet_origins')->insert(['lead_id' => $lead, 'spreadsheet_id' => 'sheet', 'source_branch_id' => $branch]);
        $presence = app(SheetPresenceService::class);
        $presence->reconcile($branch, 'sheet', [$lead], ['1' => 2], true, '2026-12-01', ['1|kiri' => 1, '1|kanan' => 1]);
        $result = $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01', ['1|kiri' => 1]);
        $this->assertTrue($result['archive_held']);
        $this->assertDatabaseHas('leads', ['id' => $lead, 'archived_at' => null]);
        $presence->acceptCoverage($branch, 'sheet', ['1' => 1], ['1|kiri' => 1], 1);
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01', ['1|kiri' => 1]);
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01', ['1|kiri' => 1]);
        $this->assertNotNull(\DB::table('leads')->where('id', $lead)->value('archived_at'));
    }

    public function test_confirmed_empty_sheet_resumes_after_two_reads(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $lead = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567891', 'source_branch_id' => $branch, 'lead_created_on' => '2026-12-01']);
        \DB::table('lead_sheet_origins')->insert(['lead_id' => $lead, 'spreadsheet_id' => 'sheet', 'source_branch_id' => $branch]);
        $presence = app(SheetPresenceService::class);
        $presence->reconcile($branch, 'sheet', [$lead], ['1' => 1], true, '2026-12-01');
        $held = $presence->reconcile($branch, 'sheet', [], ['1' => 0], true, '2026-12-01');
        $this->assertTrue($held['archive_held']);
        $presence->acceptCoverage($branch, 'sheet', ['1' => 0], [], 1);
        $presence->reconcile($branch, 'sheet', [], ['1' => 0], true, '2026-12-01');
        $this->assertDatabaseHas('leads', ['id' => $lead, 'archived_at' => null]);
        $presence->reconcile($branch, 'sheet', [], ['1' => 0], true, '2026-12-01');
        $this->assertNotNull(\DB::table('leads')->where('id', $lead)->value('archived_at'));
    }

    public function test_sync_marks_missing_name_only_and_legacy_sheet_leads_for_review(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $name = \DB::table('leads')->insertGetId(['contact_key' => 'name-source:daus', 'contact_raw' => 'Daus', 'source_branch_id' => $branch, 'lead_created_on' => '2026-12-01']);
        $legacy = \DB::table('leads')->insertGetId(['contact_key' => 'phone:6281234567891', 'source_branch_id' => $branch, 'lead_created_on' => '2026-12-01']);
        $presence = app(SheetPresenceService::class);
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        foreach ([$name, $legacy] as $id) {
            \DB::table('lead_source_occurrences')->insert(['lead_id' => $id, 'source_branch_id' => $branch, 'spreadsheet_id' => 'sheet', 'source_tab' => '1', 'source_hash' => hash('sha256', (string) $id)]);
        }
        $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $result = $presence->reconcile($branch, 'sheet', [], ['1' => 1], true, '2026-12-01');
        $this->assertSame(2, $result['review_missing']);
        $this->assertDatabaseHas('leads', ['id' => $name, 'archived_at' => null]);
        $this->assertDatabaseHas('leads', ['id' => $legacy, 'archived_at' => null]);
    }

    public function test_accepting_sheet_coverage_requires_admin_and_matching_preview(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $cs = $this->user('cs', ['branch_id' => $branch]);
        $this->actingAs($cs)->post("/branches/{$branch}/accept-sheet-coverage", [])->assertForbidden();
        $this->actingAs($this->user('admin'))->post("/branches/{$branch}/accept-sheet-coverage", ['period_confirmed' => true, 'source_coverage_confirmed' => true])->assertSessionHasErrors('reconciliation');
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $data = ['rows' => [], 'tabs' => ['1'], 'spreadsheet_title' => 'Desember 2026', 'missing_source_fields' => 0, 'errors' => [], 'coverage_errors' => []];
        $changed = [...$data, 'tabs' => ['1', '2']];
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->times(3)->andReturn('token');
        $sync->shouldReceive('readBranch')->times(3)->andReturn($data, $data, $changed);
        $plan = $sync->previewReconciliation($branch);
        $hash = hash('sha256', json_encode($plan, JSON_THROW_ON_ERROR));
        try {
            $sync->acceptCoverage($branch, $cs->id, $hash);
            $this->fail('The changed source must not be accepted.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('Sumber berubah', $exception->getMessage());
        }
        $this->assertDatabaseCount('sheet_presence_snapshots', 0);
        $valid = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $valid->shouldReceive('accessToken')->times(3)->andReturn('token');
        $valid->shouldReceive('readBranch')->times(3)->andReturn($data);
        $plan = $valid->previewReconciliation($branch);
        $valid->acceptCoverage($branch, $cs->id, hash('sha256', json_encode($plan, JSON_THROW_ON_ERROR)));
        $state = json_decode((string) \DB::table('sheet_presence_snapshots')->value('snapshot'), true);
        $this->assertTrue($state['empty_confirmed']);
        $this->assertSame($cs->id, $state['coverage_confirmed_by']);
    }

    public function test_branch_page_shows_automatic_archive_counts_for_last_24_hours(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $lead = \DB::table('leads')->insertGetId(['source_branch_id' => $branch, 'contact_raw' => 'Rini']);
        \DB::table('lead_activity')->insert([
            ['lead_id' => $lead, 'action' => 'Lead diarsipkan otomatis', 'created_at' => now()],
            ['lead_id' => $lead, 'action' => 'Lead dipulihkan otomatis', 'created_at' => now()],
            ['lead_id' => $lead, 'action' => 'Lead diarsipkan otomatis', 'created_at' => now()->subHours(25)],
        ]);
        $this->actingAs($this->user('admin'))->get('/branches')->assertInertia(fn (Assert $page) => $page
            ->where('branches.0.auto_archive_24h', 1)
            ->where('branches.0.auto_restore_24h', 1));
    }

    public function test_sync_holds_when_the_right_table_header_becomes_unrecognizable(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $this->user('cs', ['branch_id' => $branch, 'name' => 'Dilla']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $primary = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        $neighbor = ['No', 'Nama/Nomor', 'Nama CS', 'Keterangan Sebelumnya', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        $round = 0;
        Http::fake(function (Request $request) use ($primary, $neighbor, &$round) {
            if (str_contains($request->url(), 'fields=sheets.properties')) {
                return Http::response(['properties' => ['title' => 'Desember 2026'], 'sheets' => [['properties' => ['title' => '1']]]]);
            }
            $header = $neighbor;
            if ($round++ > 0) {
                $header[3] = 'Catatan lama';
            }

            return Http::response(['valueRanges' => [[
                'range' => "'1'!A1:AZ10",
                'values' => [[], [], [...$primary, '', ...$header], ['1', '081234567891', '0', 'Dilla', '', '', '', '', '', '', '', '', '1', '081234567892', 'Dilla', '', '', '', '', '', '', '', '']],
            ]]]);
        });
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->times(3)->andReturn('token');
        $sync->sync(null, $branch);
        $sync->sync(null, $branch);
        $sync->sync(null, $branch);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567892', 'archived_at' => null]);
        $this->assertDatabaseHas('lead_sync_runs', ['branch_id' => $branch, 'status' => 'partial']);
    }

    public function test_google_sheet_sync_records_a_partial_branch_when_valid_daily_tabs_are_imported(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet-palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Palagan']);
        \DB::table('branches')->where('id', $branchId)->update(['default_import_user_id' => $cs->id]);
        config(['leads.google_sheets.credentials_path' => __FILE__]);

        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->andReturn([
            'rows' => [[
                'source_row_no' => 'Whatsapp 1 #1',
                'source_date_raw' => '1 November 2026',
                'source_tab' => '1',
                'contact_raw' => '+62 851-0000-0999 Rini',
                'respond_time' => '0',
                'imported_cs_name' => 'Sisil',
                'imported_keterangan' => 'Tanya-Tanya',
                'raw_kebutuhan' => 'Cincin nikah',
                'greeting' => 'Halo Rini',
                'chat_time' => '10.46',
                'source_description' => 'Organik',
                'campaign_description' => 'Other',
                'imported_definition' => 'Warm',
            ]],
            'missing_source_fields' => 0,
            'errors' => ['Tab 2: Header lead utama pada tab 2 belum lengkap.'],
        ]);

        $summary = $sync->sync($cs->id, $branchId);

        $this->assertSame(1, $summary['inserted']);
        $this->assertSame(1, $summary['partial']);
        $this->assertDatabaseHas('lead_sync_runs', ['branch_id' => $branchId, 'status' => 'partial']);
        $this->assertDatabaseHas('branches', ['id' => $branchId, 'google_sheets_sync_error' => 'Tab 2: Header lead utama pada tab 2 belum lengkap.']);
    }

    public function test_google_sheet_sync_uses_primary_columns_when_follow_up_columns_repeat_headers(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet-palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $header = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        $neighbor = ['', 'No', 'Nama/Nomor', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        Http::fake(fn (Request $request) => str_contains($request->url(), 'fields=sheets.properties')
            ? Http::response(['properties' => ['title' => 'NOVEMBER 2026'], 'sheets' => [['properties' => ['title' => '15']]]])
            : Http::response(['valueRanges' => [['range' => "'15'!A1:AZ10", 'values' => [[], [], [...array_fill(0, 15, ''), ...$header, ...$neighbor], [...array_fill(0, 15, ''), '1', '081234567890', '0', 'Dilla', 'Tanya', 'Cincin', 'Halo', '10.30', 'Iklan', 'Bio', 'Warm', '', '2', '081299999999', 'Lain']]]]]));
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $summary = $sync->sync(null, $branchId);
        $this->assertSame(1, $summary['inserted']);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'assigned_user_id' => $cs->id, 'imported_cs_name' => 'Dilla', 'lead_created_on' => '2026-11-15', 'chat_time' => '10.30']);
        $this->assertDatabaseMissing('leads', ['contact_key' => 'phone:6281299999999']);
    }

    public function test_google_sheet_sync_retries_a_temporary_failure_and_reads_headers_beyond_column_z(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Solo', 'google_spreadsheet_id' => 'sheet-solo']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Solo']);
        $otherCs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Kedua']);
        \DB::table('branches')->where('id', $branchId)->update(['default_import_user_id' => $cs->id]);
        config(['leads.google_sheets.credentials_path' => __FILE__]);

        $headers = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        $batchRequests = 0;
        Http::fake(function (Request $request) use (&$batchRequests, $headers) {
            if (str_contains($request->url(), 'fields=sheets.properties')) {
                return Http::response(['properties' => ['title' => 'Monitoring Leads NOVEMBER 2026'], 'sheets' => [['properties' => ['title' => '1']]]]);
            }
            $batchRequests++;
            if ($batchRequests === 1) {
                return Http::response([], 503);
            }

            return Http::response(['valueRanges' => [[
                'range' => "'1'!A1:AZ10",
                'values' => [
                    [],
                    ['', '26 November 2026'],
                    [...array_fill(0, 26, ''), 'Whatsapp 1'],
                    [...array_fill(0, 26, ''), ...$headers],
                    [...array_fill(0, 26, ''), '1', '+62 851-0000-0888 Rini', '0', 'Sisil', 'Tanya-Tanya', 'Cincin nikah', 'Halo Rini', '10.46', 'Organik', 'Other', 'Warm'],
                ],
            ]]]);
        });

        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');

        $summary = $sync->sync($cs->id, $branchId);

        $this->assertSame(1, $summary['inserted']);
        $this->assertSame(2, $batchRequests);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6285100000888', 'greeting' => 'Halo Rini', 'lead_created_on' => '2026-11-01']);
        foreach ([$cs, $otherCs] as $account) {
            $this->actingAs($account)->get('/leads')->assertInertia(fn (Assert $page) => $page
                ->component('Leads/Index')
                ->where('leads.data.0.imported_cs_name', 'Sisil')
                ->where('leads.data.0.chat_time', '10.46')
                ->where('leads.data.0.lead_created_on', '2026-11-01'));
        }
    }

    public function test_cs_can_record_a_single_closing_or_loss_outcome_with_its_factor(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId]);
        $leadId = \DB::table('leads')->insertGetId([
            'name' => 'Lead outcome',
            'contact_key' => 'phone:6285112345678',
            'assigned_user_id' => $cs->id,
            'source_branch_id' => $branchId,
            'next_follow_up_at' => now()->addDay(),
            'revision' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($cs)->from('/leads')->patch("/leads/{$leadId}", [
            'inline' => true,
            'revision' => 0,
            'outcome' => 'closing',
            'outcome_factor' => 'offline_experience',
        ])->assertRedirect('/leads');

        $this->assertDatabaseHas('leads', [
            'id' => $leadId,
            'outcome' => 'closing',
            'outcome_factor' => 'offline_experience',
            'outcome_note' => null,
            'current_stage' => 'closing_repeat',
            'next_follow_up_at' => null,
        ]);
        $this->assertDatabaseHas('lead_activity', [
            'lead_id' => $leadId,
            'action' => 'Hasil akhir lead diperbarui',
        ]);

        $this->actingAs($cs)->from('/leads')->patch("/leads/{$leadId}", [
            'inline' => true,
            'revision' => 1,
            'outcome' => 'loss',
            'outcome_factor' => 'ghosting',
        ])->assertRedirect('/leads');

        $this->assertDatabaseHas('leads', [
            'id' => $leadId,
            'outcome' => 'loss',
            'outcome_factor' => 'ghosting',
        ]);
    }

    public function test_final_outcome_keeps_the_first_recorded_time_when_its_factor_is_corrected(): void
    {
        $cs = $this->user('cs');
        $recordedAt = now()->subDay()->startOfSecond();
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285112345688',
            'contact_key' => 'phone:6285112345688',
            'assigned_user_id' => $cs->id,
            'outcome' => 'loss',
            'outcome_factor' => 'ghosting',
            'outcome_recorded_at' => $recordedAt,
            'revision' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($cs)->from('/leads')->patch("/leads/{$leadId}", [
            'inline' => true,
            'revision' => 0,
            'outcome' => 'loss',
            'outcome_factor' => 'slow_response',
        ])->assertRedirect('/leads');

        $this->assertDatabaseHas('leads', [
            'id' => $leadId,
            'outcome_factor' => 'slow_response',
            'outcome_recorded_at' => $recordedAt,
        ]);
    }

    public function test_closing_outcome_keeps_the_closing_repeat_milestone_active(): void
    {
        $cs = $this->user('cs');
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285112345699',
            'contact_key' => 'phone:6285112345699',
            'assigned_user_id' => $cs->id,
            'outcome' => 'closing',
            'outcome_factor' => 'offline_experience',
            'revision' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \DB::table('lead_milestones')->insert([
            'lead_id' => $leadId,
            'milestone' => 'closing_repeat',
            'is_active' => true,
            'marked_at' => now(),
        ]);

        $this->actingAs($cs)->from('/leads')->patch("/leads/{$leadId}", [
            'inline' => true,
            'revision' => 0,
            'milestones' => ['offline'],
        ])->assertRedirect('/leads');

        $this->assertDatabaseHas('leads', [
            'id' => $leadId,
            'current_stage' => 'closing_repeat',
        ]);
        $this->assertDatabaseHas('lead_milestones', [
            'lead_id' => $leadId,
            'milestone' => 'closing_repeat',
            'is_active' => true,
        ]);
    }

    public function test_loss_outcome_deactivates_the_closing_repeat_milestone(): void
    {
        $cs = $this->user('cs');
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285112345700',
            'contact_key' => 'phone:6285112345700',
            'assigned_user_id' => $cs->id,
            'outcome' => 'closing',
            'outcome_factor' => 'offline_experience',
            'current_stage' => 'closing_repeat',
            'revision' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \DB::table('lead_milestones')->insert([
            'lead_id' => $leadId,
            'milestone' => 'closing_repeat',
            'is_active' => true,
            'marked_at' => now(),
        ]);

        $this->actingAs($cs)->from('/leads')->patch("/leads/{$leadId}", [
            'inline' => true,
            'revision' => 0,
            'outcome' => 'loss',
            'outcome_factor' => 'ghosting',
        ])->assertRedirect('/leads');

        $this->assertDatabaseHas('leads', [
            'id' => $leadId,
            'outcome' => 'loss',
            'current_stage' => null,
        ]);
        $this->assertDatabaseHas('lead_milestones', [
            'lead_id' => $leadId,
            'milestone' => 'closing_repeat',
            'is_active' => false,
        ]);
    }

    public function test_outcome_lainnya_requires_a_note(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Pusat']);
        $cs = $this->user('cs', ['branch_id' => $branchId]);
        $leadId = \DB::table('leads')->insertGetId([
            'contact_key' => 'phone:6285112345679',
            'assigned_user_id' => $cs->id,
            'source_branch_id' => $branchId,
            'revision' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($cs)->patch("/leads/{$leadId}", [
            'inline' => true,
            'revision' => 0,
            'outcome' => 'loss',
            'outcome_factor' => 'other',
        ])->assertSessionHasErrors('outcome_note');
    }

    public function test_cs_cannot_open_a_lead_owned_by_another_cs(): void
    {
        $owner = $this->user('cs');
        $viewer = $this->user('cs');
        $leadId = \DB::table('leads')->insertGetId(['assigned_user_id' => $owner->id, 'contact_raw' => '+6285100000000', 'contact_key' => 'phone:6285100000000', 'created_at' => now(), 'updated_at' => now()]);

        $this->actingAs($viewer)->get("/leads/{$leadId}")->assertNotFound();
    }

    public function test_cs_can_filter_visible_leads_by_business_date_and_work_context(): void
    {
        $cs = $this->user('cs');
        $otherCs = $this->user('cs');
        $admin = $this->user('admin');
        \DB::table('leads')->insert([
            [
                'assigned_user_id' => $cs->id,
                'contact_raw' => '+6285200000001',
                'contact_key' => 'phone:6285200000001',
                'current_stage' => 'asked',
                'intent_buying' => 'Nikahan',
                'budget' => 'Rp10,1–15 juta',
                'lead_created_on' => '2026-11-01',
                'next_follow_up_at' => now()->addDay(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'assigned_user_id' => $cs->id,
                'contact_raw' => '+6285200000002',
                'contact_key' => 'phone:6285200000002',
                'current_stage' => 'clicked',
                'intent_buying' => null,
                'budget' => null,
                'lead_created_on' => null,
                'next_follow_up_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'assigned_user_id' => $otherCs->id,
                'contact_raw' => '+6285200000003',
                'contact_key' => 'phone:6285200000003',
                'current_stage' => 'asked',
                'intent_buying' => 'Nikahan',
                'budget' => 'Rp10,1–15 juta',
                'lead_created_on' => '2026-11-01',
                'next_follow_up_at' => now()->addDay(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->actingAs($cs)->get('/leads?stage=asked&intent=Nikahan&budget=Rp10%2C1%E2%80%9315%20juta&lead_date_from=2026-11-01&lead_date_to=2026-11-01&follow_up=scheduled&handling=primary')->assertInertia(
            fn (Assert $page) => $page
                ->component('Leads/Index')
                ->where('leads.total', 1)
                ->where('leads.data.0.contact_raw', '+6285200000001')
                ->where('leads.data.0.lead_created_on', '2026-11-01'),
        );

        $this->actingAs($cs)->get('/leads?lead_date_status=missing')->assertInertia(
            fn (Assert $page) => $page
                ->component('Leads/Index')
                ->where('leads.total', 1)
                ->where('leads.data.0.contact_raw', '+6285200000002'),
        );

        $sharedLeadId = (int) \DB::table('leads')->where('contact_key', 'phone:6285200000001')->value('id');
        \DB::table('lead_collaborators')->insert([
            'lead_id' => $sharedLeadId,
            'user_id' => $otherCs->id,
            'added_at' => now(),
        ]);
        \DB::table('leads')->where('id', $sharedLeadId)->update(['updated_at' => now()->addSecond()]);
        $this->actingAs($cs)->get("/leads?cs_user_id={$otherCs->id}")->assertInertia(
            fn (Assert $page) => $page
                ->component('Leads/Index')
                ->where('leads.total', 0),
        );

        $this->actingAs($admin)->get("/leads?cs_user_id={$otherCs->id}")->assertInertia(
            fn (Assert $page) => $page
                ->component('Leads/Index')
                ->where('leads.total', 1)
                ->where('leads.data.0.cs_filter_match', 'CS utama'),
        );
    }

    public function test_invalid_lead_date_filter_is_rejected_safely(): void
    {
        $cs = $this->user('cs');

        $this->actingAs($cs)
            ->get('/leads?lead_date_from=not-a-date')
            ->assertSessionHasErrors('lead_date_from');
    }

    public function test_admin_can_set_missing_source_branch_without_changing_existing_assignment(): void
    {
        $admin = $this->user('admin');
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branch]);
        $lead = \DB::table('leads')->insertGetId(['contact_raw' => '081234567890']);
        $legacy = \DB::table('leads')->insertGetId(['contact_raw' => '081234567891', 'assigned_user_id' => $cs->id]);
        $this->actingAs($cs)->post('/leads/source-branch', ['lead_ids' => [$lead], 'source_branch_id' => $branch])->assertForbidden();
        $this->actingAs($admin)->post('/leads/source-branch', ['lead_ids' => [$lead, $legacy], 'source_branch_id' => $branch])->assertRedirect();
        $this->assertDatabaseHas('leads', ['id' => $lead, 'source_branch_id' => $branch, 'assigned_user_id' => null]);
        $this->assertDatabaseHas('leads', ['id' => $legacy, 'source_branch_id' => $branch, 'assigned_user_id' => $cs->id]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $lead, 'actor_id' => $admin->id, 'action' => 'Cabang sumber ditetapkan']);
        $this->actingAs($cs)->patch("/leads/{$lead}", ['inline' => true, 'keterangan' => 'Follow-up'])->assertRedirect();
        $this->actingAs($admin)->post('/leads/source-branch', ['lead_ids' => [$lead], 'source_branch_id' => $branch])->assertSessionHasErrors('lead_ids');
    }

    public function test_source_branch_selection_rejects_mixed_or_archived_leads_without_partial_updates(): void
    {
        $admin = $this->user('admin');
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $empty = \DB::table('leads')->insertGetId(['contact_raw' => 'one']);
        $existing = \DB::table('leads')->insertGetId(['contact_raw' => 'two', 'source_branch_id' => $branch]);
        $archived = \DB::table('leads')->insertGetId(['contact_raw' => 'three', 'archived_at' => now()]);
        foreach ([$existing, $archived] as $ineligible) {
            $this->actingAs($admin)->post('/leads/source-branch', ['lead_ids' => [$empty, $ineligible], 'source_branch_id' => $branch])->assertSessionHasErrors('lead_ids');
            $this->assertDatabaseHas('leads', ['id' => $empty, 'source_branch_id' => null]);
        }
    }

    public function test_manual_assignment_is_rejected_without_changing_the_lead(): void
    {
        $admin = $this->user('admin');
        $cs = $this->user('cs');
        $leadId = \DB::table('leads')->insertGetId(['contact_raw' => '+6285200000000']);
        $this->actingAs($admin)->patch("/leads/{$leadId}", ['assigned_user_id' => $cs->id])->assertSessionHasErrors('assigned_user_id');
        $this->actingAs($admin)->post('/leads/assign', ['lead_ids' => [$leadId], 'assigned_user_id' => $cs->id])->assertStatus(410);
        $this->assertDatabaseHas('leads', ['id' => $leadId, 'assigned_user_id' => null]);
    }

    public function test_lead_list_has_the_data_needed_for_inline_quick_updates(): void
    {
        $admin = $this->user('admin');
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285100000999',
            'contact_key' => 'phone:6285100000999',
            'intent_buying' => 'Nikahan',
            'usage_date' => '2026-12-12',
            'budget' => '10 juta',
            'keterangan' => 'Menunggu referensi model.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \DB::table('lead_milestones')->insert([
            'lead_id' => $leadId,
            'milestone' => 'asked',
            'is_active' => true,
            'marked_at' => now(),
        ]);
        \DB::table('lead_activity')->insert([
            'lead_id' => $leadId,
            'action' => 'Lead diperbarui',
            'detail' => 'Keterangan diperbarui',
            'created_at' => now(),
        ]);

        $this->actingAs($admin)->get('/leads')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Leads/Index')
                ->where('leads.data.0.id', $leadId)
                ->where('leads.data.0.intent_buying', 'Nikahan')
                ->has('leads.data.0.created_at')
                ->where('leads.data.0.milestones', ['asked'])
                ->where('leads.data.0.latest_activity', 'Lead diperbarui')
                ->where('leads.data.0.latest_activity_detail', 'Keterangan diperbarui'),
            );
    }

    public function test_leads_are_ordered_by_source_date_then_id_with_missing_dates_last(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $admin = $this->user('admin');
        $cs = $this->user('cs', ['branch_id' => $branchId]);
        $insert = fn (?string $date, string $updated) => \DB::table('leads')->insertGetId(['source_branch_id' => $branchId, 'lead_created_on' => $date, 'updated_at' => $updated]);
        $missing = $insert(null, '2026-11-29 00:00:00');
        $old = $insert('2026-11-02', '2026-11-30 00:00:00');
        $new1 = $insert('2026-11-23', '2026-11-01 00:00:00');
        $new2 = $insert('2026-11-23', '2026-11-01 00:00:00');
        foreach ([$admin, $cs] as $viewer) {
            $this->actingAs($viewer)->get('/leads')->assertInertia(fn (Assert $page) => $page
                ->where('leads.data.0.id', $new2)->where('leads.data.1.id', $new1)
                ->where('leads.data.2.id', $old)->where('leads.data.3.id', $missing));
        }
    }

    public function test_sync_all_from_branches_keeps_admin_on_source_management(): void
    {
        $admin = $this->user('admin');
        $cs = $this->user('cs');
        $sync = Mockery::mock(GoogleSheetSyncService::class);
        $sync->shouldReceive('sync')->once()->with($admin->id)->andReturn([
            'failed' => 0, 'partial' => 0, 'inserted' => 0, 'enriched' => 0, 'resurfaced' => 0,
            'missing_dates' => 0, 'chat_time_review' => 0, 'missing_source_fields' => 0, 'awaiting_account' => 0,
        ]);
        $this->app->instance(GoogleSheetSyncService::class, $sync);
        $this->actingAs($cs)->post('/leads/sync-google-sheet', ['return_to' => 'branches'])->assertForbidden();
        $this->actingAs($admin)->post('/leads/sync-google-sheet', ['return_to' => 'branches'])->assertRedirect('/branches');
    }

    public function test_lead_list_returns_every_matching_lead_without_pagination(): void
    {
        $admin = $this->user('admin');

        foreach (range(1, 21) as $number) {
            \DB::table('leads')->insert([
                'contact_raw' => sprintf('+628510000%04d', $number),
                'contact_key' => sprintf('phone:628510000%04d', $number),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->actingAs($admin)->get('/leads')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Leads/Index')
                ->where('leads.total', 21)
                ->has('leads.data', 21),
            );
    }

    public function test_cs_can_view_the_five_latest_activity_entries_for_an_assigned_lead(): void
    {
        $cs = $this->user('cs');
        $crmTakenOverAt = now()->subMinute()->startOfSecond();
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $cs->id,
            'contact_raw' => '+6285100000998',
            'contact_key' => 'phone:6285100000998',
            'lead_created_on' => '2026-11-15',
            'next_follow_up_at' => now()->addHour(),
            'crm_taken_over_at' => $crmTakenOverAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        foreach (range(1, 6) as $number) {
            \DB::table('lead_activity')->insert([
                'lead_id' => $leadId,
                'actor_id' => $cs->id,
                'action' => "Riwayat {$number}",
                'created_at' => now()->addSeconds($number),
            ]);
        }

        $this->actingAs($cs)
            ->getJson("/leads/{$leadId}/history-preview")
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('data.0.action', 'Riwayat 6')
            ->assertJsonPath('data.4.action', 'Riwayat 2')
            ->assertJsonPath('meta.lead_created_on', '2026-11-15')
            ->assertJsonPath('meta.crm_taken_over_at', $crmTakenOverAt->toDateTimeString())
            ->assertJsonStructure(['meta' => ['last_activity_at', 'next_follow_up_at', 'crm_taken_over_at']]);
    }

    public function test_cs_cannot_view_activity_entries_for_an_unassigned_lead(): void
    {
        $owner = $this->user('cs');
        $viewer = $this->user('cs');
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $owner->id,
            'contact_raw' => '+6285100000997',
            'contact_key' => 'phone:6285100000997',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($viewer)
            ->getJson("/leads/{$leadId}/history-preview")
            ->assertNotFound();
    }

    public function test_inline_lead_update_returns_to_the_lead_list(): void
    {
        $admin = $this->user('admin');
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285100000998',
            'contact_key' => 'phone:6285100000998',
            'next_follow_up_at' => '2026-12-20 10:00:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)->from('/leads')->patch("/leads/{$leadId}", [
            'inline' => true,
            'intent_buying' => 'Nikahan',
            'usage_date' => '2026-12-12',
            'budget' => 'Rp5,1–10 juta',
            'keterangan' => 'Update dari daftar lead.',
            'milestones' => ['asked'],
        ])->assertRedirect('/leads');

        $this->assertDatabaseHas('leads', [
            'id' => $leadId,
            'current_stage' => 'asked',
            'keterangan' => 'Update dari daftar lead.',
            'next_follow_up_at' => '2026-12-20 10:00:00',
        ]);
    }

    public function test_inline_lead_autosave_partial_reload_does_not_return_the_lead_list(): void
    {
        $admin = $this->user('admin');
        \DB::table('leads')->insert([
            'contact_raw' => '+6285100000997',
            'contact_key' => 'phone:6285100000997',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $initialResponse = $this->actingAs($admin)->get('/leads');
        $initialResponse->assertInertia(
            fn (Assert $page) => $page->component('Leads/Index'),
        );
        $version = $initialResponse->inertiaPage()['version'];
        $leadListQueries = [];
        \DB::listen(function ($query) use (&$leadListQueries): void {
            if (preg_match('/from "(leads|lead_milestones|lead_activity|lead_collaborators)"/', $query->sql) === 1) {
                $leadListQueries[] = $query->sql;
            }
        });

        $this->get('/leads', [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => $version,
            'X-Inertia-Partial-Component' => 'Leads/Index',
            'X-Inertia-Partial-Data' => 'flash',
        ])
            ->assertOk()
            ->assertHeader('X-Inertia', 'true')
            ->assertJsonMissingPath('props.leads');
        $this->assertSame([], $leadListQueries);
    }

    public function test_lead_list_is_paginated_by_one_hundred_newest_first(): void
    {
        $admin = $this->user('admin');
        \DB::table('leads')->insert(array_map(fn (int $n): array => [
            'contact_raw' => "+62851000{$n}",
            'contact_key' => "phone:62851000{$n}",
            'lead_created_on' => Carbon::parse('2026-09-01')->addDays($n)->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ], range(1, 101)));
        $newestId = (int) \DB::table('leads')->where('contact_key', 'phone:62851000101')->value('id');
        $oldestId = (int) \DB::table('leads')->where('contact_key', 'phone:628510001')->value('id');

        $this->actingAs($admin)->get('/leads')->assertInertia(fn (Assert $page) => $page
            ->has('leads.data', 100)
            ->where('leads.data.0.id', $newestId)
            ->where('leads.total', 101)
            ->where('leads.current_page', 1)
            ->where('leads.last_page', 2)
            ->where('leads.from', 1)
            ->where('leads.to', 100));
        $this->get('/leads?page=2')->assertInertia(fn (Assert $page) => $page
            ->has('leads.data', 1)
            ->where('leads.data.0.id', $oldestId)
            ->where('leads.current_page', 2)
            ->where('leads.from', 101)
            ->where('leads.to', 101));
        $this->get('/leads?page=9')->assertInertia(fn (Assert $page) => $page
            ->has('leads.data', 1)
            ->where('leads.current_page', 2));
        $this->get('/leads?page=0')->assertSessionHasErrors('page');
    }

    public function test_lead_list_filters_by_stage_group_and_unmarked_stage(): void
    {
        $admin = $this->user('admin');
        foreach (['Klik' => 'clicked', 'Tanya' => 'asked', 'Pricelist' => 'price_list', 'Offline' => 'offline', 'Online' => 'online', 'Closing' => 'closing_repeat', 'Kosong' => null] as $name => $stage) {
            \DB::table('leads')->insert(['name' => $name, 'contact_raw' => $name, 'contact_key' => "contact:{$name}", 'current_stage' => $stage, 'created_at' => now(), 'updated_at' => now()]);
        }
        $names = fn (string $stage): array => collect($this->actingAs($admin)->get("/leads?stage={$stage}")->inertiaProps('leads.data'))->pluck('name')->sort()->values()->all();

        $this->assertSame(['Pricelist', 'Tanya'], $names('warm'));
        $this->assertSame(['Offline', 'Online'], $names('hot'));
        $this->assertSame(['Kosong'], $names('none'));
        $this->assertSame(['Tanya'], $names('asked'));
        $this->actingAs($admin)->get('/leads?stage=lukewarm')->assertSessionHasErrors('stage');
    }

    public function test_statistics_stage_counts_match_the_drill_down_lead_list(): void
    {
        $admin = $this->user('admin');
        $palagan = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $bandung = \DB::table('branches')->insertGetId(['name' => 'Bandung']);
        $rows = [
            ['clicked', $palagan, '2026-12-02'], ['asked', $palagan, '2026-12-03'], ['price_list', $palagan, '2026-12-04'],
            ['offline', $palagan, '2026-12-05'], ['closing_repeat', $palagan, '2026-12-06'], [null, $palagan, '2026-12-07'],
            ['asked', $palagan, '2026-11-30'], ['asked', $bandung, '2026-12-03'], ['online', $palagan, null],
        ];
        foreach ($rows as $index => [$stage, $branch, $date]) {
            \DB::table('leads')->insert(['name' => "Lead {$index}", 'contact_raw' => "Lead {$index}", 'contact_key' => "contact:lead-{$index}", 'current_stage' => $stage, 'source_branch_id' => $branch, 'lead_created_on' => $date, 'created_at' => now(), 'updated_at' => now()]);
        }
        \DB::table('leads')->insert(['name' => 'Arsip', 'contact_raw' => 'Arsip', 'contact_key' => 'contact:arsip', 'current_stage' => 'asked', 'source_branch_id' => $palagan, 'lead_created_on' => '2026-12-03', 'archived_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        $period = "branch={$palagan}&lead_date_from=2026-12-01&lead_date_to=2026-12-20";
        $stats = $this->actingAs($admin)->get("/statistics?branch={$palagan}&outcome_date_from=2026-12-01&outcome_date_to=2026-12-20")->inertiaProps('stats');

        foreach (['clicked' => 'cold', 'warm' => 'warm', 'hot' => 'hot', 'closing_repeat' => 'closing', 'none' => 'unclassified'] as $stage => $stat) {
            $this->assertSame($stats[$stat], $this->get("/leads?stage={$stage}&{$period}")->inertiaProps('leads.total'), "Tahap {$stage}");
            $this->assertSame($stats[$stat], $this->get("/statistics?branch={$palagan}&outcome_date_from=2026-12-01&outcome_date_to=2026-12-20&panel=stage:{$stage}")->inertiaProps('panel.total'), "Panel tahap {$stage}");
        }
        $this->assertSame(2, $stats['warm']);
    }

    public function test_statistics_stage_transitions_match_the_drill_down_lead_list(): void
    {
        $admin = $this->user('admin');
        $palagan = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $bandung = \DB::table('branches')->insertGetId(['name' => 'Bandung']);
        $moves = [
            'A' => [$palagan, null, [[true, null, 'clicked', '2026-12-02'], [false, 'clicked', 'asked', '2026-12-05'], [false, 'asked', 'price_list', '2026-12-06']]],
            'B' => [$palagan, null, [[true, null, null, '2026-12-02'], [false, null, 'offline', '2026-12-07']]],
            'C' => [$palagan, null, [[true, null, 'clicked', '2026-11-20'], [false, 'clicked', 'asked', '2026-11-28']]],
            'D' => [$palagan, null, [[false, 'offline', 'asked', '2026-12-08']]],
            'E' => [$bandung, null, [[false, 'clicked', 'asked', '2026-12-05']]],
            'F' => [$palagan, now(), [[false, 'clicked', 'asked', '2026-12-05']]],
            'G' => [$palagan, null, [[false, 'clicked', 'asked', '2026-12-03'], [false, 'price_list', 'clicked', '2026-12-04'], [false, 'clicked', 'price_list', '2026-12-09']]],
        ];
        foreach ($moves as $name => [$branch, $archivedAt, $transitions]) {
            $leadId = \DB::table('leads')->insertGetId(['name' => $name, 'contact_raw' => $name, 'contact_key' => "contact:{$name}", 'source_branch_id' => $branch, 'archived_at' => $archivedAt, 'created_at' => now(), 'updated_at' => now()]);
            foreach ($transitions as [$isEntry, $from, $to, $date]) {
                \DB::table('lead_stage_transitions')->insert(['lead_id' => $leadId, 'is_entry' => $isEntry, 'from_stage' => $from, 'to_stage' => $to, 'changed_at' => "{$date} 10:00:00"]);
            }
        }
        $response = $this->actingAs($admin)->get("/statistics?branch={$palagan}&outcome_date_from=2026-12-01&outcome_date_to=2026-12-20");

        $this->assertSame([
            ['from' => 'entry', 'to' => 'none', 'count' => 1],
            ['from' => 'entry', 'to' => 'cold', 'count' => 1],
            ['from' => 'none', 'to' => 'hot', 'count' => 1],
            ['from' => 'cold', 'to' => 'warm', 'count' => 2],
            ['from' => 'warm', 'to' => 'cold', 'count' => 1],
            ['from' => 'hot', 'to' => 'warm', 'count' => 1],
        ], $response->inertiaProps('transitions'));
        $this->assertSame('2026-11-20', $response->inertiaProps('transitionsSince'));
        // Lead-level totals: A, B and G moved up; D and G moved down; A and B entered in the period.
        $this->assertSame(['up' => 3, 'down' => 2, 'entry' => 2], $response->inertiaProps('transitionSummary'));
        foreach ($response->inertiaProps('transitions') as $row) {
            $total = $this->get("/leads?transition={$row['from']}:{$row['to']}&transition_date_from=2026-12-01&transition_date_to=2026-12-20&branch={$palagan}")->inertiaProps('leads.total');
            $this->assertSame($row['count'], $total, "{$row['from']} ke {$row['to']}");
            $panel = $this->get("/statistics?branch={$palagan}&outcome_date_from=2026-12-01&outcome_date_to=2026-12-20&panel=transition:{$row['from']}:{$row['to']}")->inertiaProps('panel.total');
            $this->assertSame($row['count'], $panel, "Panel {$row['from']} ke {$row['to']}");
        }
        $this->get("/statistics?branch={$palagan}&outcome_date_from=2026-12-01&outcome_date_to=2026-12-20&panel=transition:cold:warm")->assertInertia(fn (Assert $page) => $page
            ->where('panel.data.0.name', 'G')
            ->where('panel.data.0.moved_at', '2026-12-09')
            ->where('panel.data.1.name', 'A')
            ->where('panel.data.1.moved_at', '2026-12-05'));
        $this->get('/leads?transition=cold:entry')->assertSessionHasErrors('transition');
    }

    public function test_statistics_panel_pages_the_leads_of_a_stage_without_leaving_statistics(): void
    {
        $admin = $this->user('admin');
        $cs = $this->user('cs');
        foreach (range(1, 27) as $n) {
            \DB::table('leads')->insert(['name' => "Cold {$n}", 'contact_raw' => "+62852000{$n}", 'contact_key' => "phone:62852000{$n}", 'current_stage' => 'clicked', 'assigned_user_id' => $cs->id, 'lead_created_on' => Carbon::parse('2026-11-01')->addDays($n)->toDateString(), 'created_at' => now(), 'updated_at' => now()]);
        }
        \DB::table('leads')->insert(['name' => 'Warm', 'contact_raw' => 'Warm', 'contact_key' => 'contact:warm', 'current_stage' => 'asked', 'created_at' => now(), 'updated_at' => now()]);

        $this->actingAs($admin)->get('/statistics')->assertInertia(fn (Assert $page) => $page->where('panel', null));
        $this->get('/statistics?panel=stage:clicked')->assertInertia(fn (Assert $page) => $page
            ->where('panel.key', 'stage:clicked')
            ->where('panel.total', 27)
            ->where('panel.current_page', 1)
            ->where('panel.last_page', 2)
            ->has('panel.data', 25)
            ->where('panel.data.0.name', 'Cold 27')
            ->where('panel.data.0.contact_raw', '+6285200027')
            ->where('panel.data.0.cs_name', $cs->name)
            ->where('panel.data.0.lead_created_on', '2026-11-28')
            ->where('panel.data.0.current_stage', 'clicked'));
        $this->get('/statistics?panel=stage:clicked&panel_page=2')->assertInertia(fn (Assert $page) => $page
            ->where('panel.current_page', 2)
            ->has('panel.data', 2)
            ->where('panel.data.1.name', 'Cold 1'));
        $this->get('/statistics?panel=stage:lukewarm')->assertSessionHasErrors('panel');
    }

    public function test_statistics_branch_workload_matches_its_panel(): void
    {
        $admin = $this->user('admin');
        $palagan = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $bandung = \DB::table('branches')->insertGetId(['name' => 'Bandung']);
        $rows = [[$palagan, '2026-12-02', null], [$palagan, '2026-12-03', null], [$palagan, '2026-11-30', null], [$palagan, '2026-12-04', now()], [$bandung, '2026-12-05', null], [null, '2026-12-06', null], [null, null, null]];
        foreach ($rows as $index => [$branch, $date, $archivedAt]) {
            \DB::table('leads')->insert(['name' => "Lead {$index}", 'contact_raw' => "Lead {$index}", 'contact_key' => "contact:lead-{$index}", 'source_branch_id' => $branch, 'lead_created_on' => $date, 'archived_at' => $archivedAt, 'created_at' => now(), 'updated_at' => now()]);
        }
        $period = 'outcome_date_from=2026-12-01&outcome_date_to=2026-12-20';
        $workload = $this->actingAs($admin)->get("/statistics?{$period}")->inertiaProps('workload');

        $this->assertSame(['Bandung' => 1, 'Palagan' => 2, 'Tanpa cabang sumber' => 1], collect($workload)->mapWithKeys(fn ($item) => [((array) $item)['name'] => (int) ((array) $item)['lead_count']])->all());
        foreach ($workload as $item) {
            $item = (array) $item;
            $key = 'branch:'.($item['id'] ?? 'none');
            $this->get("/statistics?{$period}&panel={$key}")->assertInertia(fn (Assert $page) => $page
                ->where('panel.key', $key)
                ->where('panel.total', (int) $item['lead_count']));
        }
        $this->get("/statistics?branch={$palagan}&{$period}&panel=branch:{$palagan}")->assertInertia(fn (Assert $page) => $page->where('panel.total', 2));
        $this->get('/statistics?panel=branch:abc')->assertSessionHasErrors('panel');
        $this->actingAs($this->user('cs', ['branch_id' => $palagan]))->get("/statistics?panel=branch:{$palagan}")->assertSessionHasErrors('panel');
    }

    public function test_statistics_cs_filter_matches_the_cs_filtered_lead_list(): void
    {
        $admin = $this->user('admin');
        $palagan = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $bandung = \DB::table('branches')->insertGetId(['name' => 'Bandung']);
        $ilfi = $this->user('cs', ['name' => 'Ilfi', 'branch_id' => $palagan]);
        $sisil = $this->user('cs', ['name' => 'Sisil', 'branch_id' => $palagan]);
        $bandungCs = $this->user('cs', ['name' => 'Hendri', 'branch_id' => $bandung]);
        \DB::table('cs_source_name_aliases')->insert(['branch_id' => $palagan, 'user_id' => $ilfi->id, 'source_name' => 'ilfi kgj', 'source_name_key' => 'ilfi kgj', 'created_at' => now()]);
        $rows = [
            'nama' => [$palagan, 'Ilfi', null, 'clicked', null],
            'alias' => [$palagan, 'ilfi kgj', null, 'asked', null],
            'kosong' => [$palagan, '', $ilfi->id, 'offline', null],
            'lain' => [$palagan, 'Sisil', $sisil->id, 'asked', null],
            'arsip' => [$palagan, 'Ilfi', null, 'asked', now()],
            'cabang-lain' => [$bandung, 'Ilfi', null, 'asked', null],
        ];
        $ids = [];
        foreach ($rows as $key => [$branch, $sourceName, $assigned, $stage, $archivedAt]) {
            $ids[$key] = \DB::table('leads')->insertGetId(['name' => $key, 'contact_raw' => $key, 'contact_key' => "contact:{$key}", 'source_branch_id' => $branch, 'imported_cs_name' => $sourceName, 'assigned_user_id' => $assigned, 'current_stage' => $stage, 'lead_created_on' => '2026-12-03', 'archived_at' => $archivedAt, 'created_at' => now(), 'updated_at' => now()]);
        }
        \DB::table('leads')->where('id', $ids['nama'])->update(['outcome' => 'closing', 'outcome_factor' => 'competitive_price', 'outcome_recorded_at' => '2026-12-05 10:00:00']);
        foreach (['alias', 'lain'] as $key) {
            \DB::table('lead_stage_transitions')->insert(['lead_id' => $ids[$key], 'is_entry' => false, 'from_stage' => 'clicked', 'to_stage' => 'asked', 'changed_at' => '2026-12-05 10:00:00']);
        }
        $period = 'outcome_date_from=2026-12-01&outcome_date_to=2026-12-20';
        $response = $this->actingAs($admin)->get("/statistics?{$period}&cs_user_id={$ilfi->id}");

        $this->assertSame(['total' => 3, 'cold' => 1, 'warm' => 1, 'hot' => 1, 'closing' => 0, 'unclassified' => 0], $response->inertiaProps('stats'));
        $this->assertSame(3, $this->get("/leads?cs_user_id={$ilfi->id}&lead_date_from=2026-12-01&lead_date_to=2026-12-20")->inertiaProps('leads.total'));
        $this->assertSame(1, $this->get("/statistics?{$period}&cs_user_id={$ilfi->id}&panel=stage:warm")->inertiaProps('panel.total'));
        $this->assertSame([['from' => 'cold', 'to' => 'warm', 'count' => 1]], $response->inertiaProps('transitions'));
        $this->assertSame(['up' => 1, 'down' => 0, 'entry' => 0], $response->inertiaProps('transitionSummary'));
        $this->assertSame(1, $response->inertiaProps('outcomes.closing.total'));
        $this->assertSame(3, (int) collect($response->inertiaProps('workload'))->firstWhere('name', 'Palagan')['lead_count']);
        $this->assertSame(0, (int) collect($response->inertiaProps('workload'))->firstWhere('name', 'Bandung')['lead_count']);
        $this->assertSame($ilfi->id, $response->inertiaProps('filters.cs_user_id'));
        $this->assertSame(['Hendri', 'Ilfi', 'Sisil'], collect($response->inertiaProps('csAccounts'))->pluck('name')->sort()->values()->all());

        $colleague = $this->actingAs($sisil)->get("/statistics?{$period}&cs_user_id={$ilfi->id}");
        $this->assertSame(3, $colleague->inertiaProps('stats.total'));
        $this->assertSame(['Ilfi', 'Sisil'], collect($colleague->inertiaProps('csAccounts'))->pluck('name')->sort()->values()->all());
        $this->actingAs($bandungCs)->get("/statistics?cs_user_id={$ilfi->id}")->assertSessionHasErrors('cs_user_id');
    }

    public function test_empty_lead_list_reports_an_empty_first_page(): void
    {
        $this->actingAs($this->user('admin'))->get('/leads')->assertInertia(fn (Assert $page) => $page
            ->has('leads.data', 0)
            ->where('leads.total', 0)
            ->where('leads.current_page', 1)
            ->where('leads.last_page', 1)
            ->where('leads.from', 0)
            ->where('leads.to', 0));
    }

    public function test_budget_updates_only_accept_the_supported_ranges(): void
    {
        $admin = $this->user('admin');
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285100000994',
            'contact_key' => 'phone:6285100000994',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)->patch("/leads/{$leadId}", [
            'inline' => true,
            'budget' => '10 juta',
        ])->assertSessionHasErrors('budget');

        $this->assertDatabaseHas('leads', ['id' => $leadId, 'budget' => null]);
    }

    public function test_importing_the_same_contact_from_a_new_daily_tab_records_a_reappearance(): void
    {
        $rows = [[
            'source_row_no' => '1',
            'source_date_raw' => '1 November 2026',
            'source_tab' => '1',
            'contact_raw' => '+62 851-7777-1999 Rini',
            'respond_time' => '0',
            'imported_cs_name' => 'Dila',
            'imported_keterangan' => 'tanya-tanya',
            'raw_kebutuhan' => 'cincin nikah',
            'greeting' => 'Halo',
            'chat_time' => '10.38',
            'source_description' => 'Iklan',
            'campaign_description' => 'Bio',
            'imported_definition' => 'Warm',
        ]];

        $first = app(LeadImportService::class)->import($rows, null, 'sheet-utama');
        $again = app(LeadImportService::class)->import($rows, null, 'sheet-utama');
        $rows[0]['source_tab'] = '2';
        $rows[0]['source_date_raw'] = '2 November 2026';
        $reappeared = app(LeadImportService::class)->import($rows, null, 'sheet-utama');
        app(LeadImportService::class)->import($rows, null, 'sheet-utama');

        $this->assertSame(['enriched' => 0, 'inserted' => 1, 'skipped' => 0, 'resurfaced' => 0, 'unassigned' => 1, 'awaiting_account' => 0, 'needs_review' => 0, 'missing_dates' => 0], $first);
        $this->assertSame(['enriched' => 0, 'inserted' => 0, 'skipped' => 1, 'resurfaced' => 0, 'unassigned' => 0, 'awaiting_account' => 0, 'needs_review' => 0, 'missing_dates' => 0], $again);
        $this->assertSame(['enriched' => 0, 'inserted' => 0, 'skipped' => 0, 'resurfaced' => 1, 'unassigned' => 0, 'awaiting_account' => 0, 'needs_review' => 0, 'missing_dates' => 0], $reappeared);
        $this->assertDatabaseCount('leads', 1);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6285177771999', 'lead_created_on' => '2026-11-01']);
        $this->assertDatabaseCount('lead_source_occurrences', 2);
        $this->assertDatabaseHas('lead_activity', ['action' => 'Lead muncul kembali dari Google Sheets']);
    }

    public function test_an_earlier_source_tab_does_not_automatically_reconcile_an_existing_lead(): void
    {
        $row = [
            'source_row_no' => '1',
            'source_date_raw' => '2 November 2026',
            'source_tab' => '2',
            'contact_raw' => '+62 851-7777-1997',
            'imported_cs_name' => 'Nanda',
        ];
        app(LeadImportService::class)->import([$row], null, 'sheet-utama');
        $row['source_date_raw'] = '1 November 2026';
        $row['source_tab'] = '1';
        $row['imported_cs_name'] = 'Dilla';
        app(LeadImportService::class)->import([$row], null, 'sheet-utama');

        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771997',
            'lead_created_on' => '2026-11-02',
            'imported_cs_name' => 'Nanda',
        ]);
    }

    public function test_sync_does_not_reconcile_historical_date_or_source_cs_automatically(): void
    {
        $row = [
            'source_row_no' => '1',
            'source_date_raw' => '26 November 2026',
            'source_tab' => '13',
            'contact_raw' => '+62 851-7777-1996',
            'imported_cs_name' => 'Nama lama',
        ];
        app(LeadImportService::class)->import([$row], null, 'sheet-utama');
        $row['source_date_raw'] = '13 November 2026';
        $row['imported_cs_name'] = 'Nama baru';
        app(LeadImportService::class)->import([$row], null, 'sheet-utama');

        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771996',
            'lead_created_on' => '2026-11-26',
            'imported_cs_name' => 'Nama lama',
        ]);
    }

    public function test_reconciliation_preview_compares_source_without_changing_work(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $row = [
            'source_row_no' => '1', 'source_tab' => '13', 'source_date_raw' => '26 November 2026',
            'contact_raw' => '+62 851-7777-1995', 'imported_cs_name' => 'Dilla',
        ];
        $importer = app(LeadImportService::class);
        $importer->import([$row], null, 'sheet-palagan', $branchId);
        $row['source_date_raw'] = '13 November 2026';
        $row['imported_cs_name'] = 'Nanda';

        $preview = $importer->previewReconciliation([$row], $branchId);

        $this->assertCount(1, $preview['changes']);
        $this->assertSame('2026-11-13', $preview['changes'][0]['new_date']);
        $this->assertSame('Nanda', $preview['changes'][0]['new_cs']);
        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771995', 'lead_created_on' => '2026-11-26',
            'assigned_user_id' => $cs->id, 'imported_cs_name' => 'Dilla',
        ]);
    }

    public function test_reconciliation_pairs_chat_time_with_first_source_tab(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $importer = app(LeadImportService::class);
        $first = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla', 'chat_time' => '09.17'];
        $later = [...$first, 'source_tab' => '13', 'source_date_raw' => '2026-11-13', 'chat_time' => '16.56'];
        $importer->import([$first], null, 'sheet', $branchId);
        \DB::table('leads')->where('contact_key', 'phone:6281234567890')->update(['lead_created_on' => null, 'chat_time' => '16.56']);
        $preview = $importer->previewReconciliation([$later, $first], $branchId);
        $this->assertSame('09.17', $preview['changes'][0]['new_chat_time']);
        $importer->applyReconciliation($preview['changes'], $branchId, $cs->id);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'lead_created_on' => '2026-11-01', 'chat_time' => '09.17']);
    }

    public function test_later_source_tab_does_not_overwrite_first_chat_time(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $importer = app(LeadImportService::class);
        $first = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla', 'chat_time' => '09.17'];
        $later = [...$first, 'source_tab' => '13', 'source_date_raw' => '2026-11-13', 'chat_time' => '16.56'];
        $importer->import([$first, $later], null, 'sheet', $branchId);
        $importer->import([$later], null, 'sheet', $branchId);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'lead_created_on' => '2026-11-01', 'chat_time' => '09.17']);
    }

    public function test_reconciliation_retains_chat_time_when_first_day_is_ambiguous(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $importer = app(LeadImportService::class);
        $first = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla', 'chat_time' => '09.17'];
        $importer->import([$first], null, 'sheet', $branchId);
        $preview = $importer->previewReconciliation([$first, [...$first, 'source_row_no' => '2', 'chat_time' => '16.56']], $branchId);
        $this->assertSame([], $preview['changes']);
        $this->assertSame(0, $preview['matched']);
        $this->assertStringContainsString('Waktu chat', $preview['review'][0]['reason']);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'chat_time' => '09.17']);
    }

    public function test_reconciliation_marks_missing_first_chat_time_for_review(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $importer = app(LeadImportService::class);
        $row = ['source_tab' => '13', 'source_row_no' => '1', 'source_date_raw' => '2026-11-13', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla', 'chat_time' => '16.56'];
        $importer->import([$row], null, 'sheet', $branchId);
        $preview = $importer->previewReconciliation([[...$row, 'source_tab' => '1', 'source_date_raw' => '2026-11-01', 'chat_time' => '']], $branchId);
        $this->assertSame('16.56', $preview['changes'][0]['new_chat_time']);
        $this->assertStringContainsString('Waktu chat', $preview['review'][0]['reason']);
        $this->assertSame(0, $preview['matched']);
    }

    public function test_google_sheet_sync_reports_changed_first_chat_time_for_admin_review(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla', 'chat_time' => ''];
        app(LeadImportService::class)->import([$row], null, 'sheet', $branchId);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->andReturn(['rows' => [[...$row, 'chat_time' => '09.17']], 'missing_source_fields' => 0, 'errors' => []]);
        $summary = $sync->sync(null, $branchId);
        $this->assertSame(1, $summary['chat_time_review']);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'chat_time' => '']);
    }

    public function test_google_sheet_sync_reports_conflicting_chat_times_on_first_import(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla', 'chat_time' => '09.17'];
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->andReturn(['rows' => [$row, [...$row, 'source_row_no' => '2', 'chat_time' => '16.56']], 'missing_source_fields' => 0, 'errors' => []]);
        $this->assertSame(1, $sync->sync(null, $branchId)['chat_time_review']);
    }

    public function test_active_source_preview_reports_new_and_existing_rows_without_importing(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        app(LeadImportService::class)->import([$row], null, 'sheet', $branchId);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->andReturn(['rows' => [$row, [...$row, 'contact_raw' => '081234567891']], 'missing_source_fields' => 0, 'errors' => []]);

        $plan = $sync->previewReconciliation($branchId);

        $this->assertSame(1, $plan['source_comparison']['matching']);
        $this->assertSame(1, $plan['source_comparison']['new']);
        $this->assertSame(1, \DB::table('leads')->count());
    }

    public function test_replacement_preview_identifies_the_spreadsheet_period(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->twice()->andReturn('token');
        $sync->shouldReceive('readBranch')->twice()->andReturn(
            ['rows' => [], 'missing_source_fields' => 0, 'errors' => [], 'spreadsheet_title' => 'Desember 2026'],
            ['rows' => [], 'missing_source_fields' => 0, 'errors' => [], 'spreadsheet_title' => 'Data cabang'],
        );

        $this->assertSame('2026-12', $sync->previewReplacement($branchId, 'sheet')['period']);
        $this->assertNull($sync->previewReplacement($branchId, 'sheet')['period']);
    }

    public function test_reconciliation_reports_missing_leads_and_protects_older_dates(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $importer = app(LeadImportService::class);
        $old = ['source_tab' => '15', 'source_date_raw' => '2026-10-15', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $missing = [...$old, 'contact_raw' => '081234567891'];
        $importer->import([$old, $missing], null, 'sheet', $branchId);
        $preview = $importer->previewReconciliation([[...$old, 'source_tab' => '1', 'source_date_raw' => '2026-11-01']], $branchId);
        $this->assertSame([], $preview['changes']);
        $this->assertCount(2, $preview['review']);
    }

    public function test_reconciliation_identifies_missing_imports_without_including_manual_leads(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $importer = app(LeadImportService::class);
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $missing = [...$row, 'source_row_no' => '2', 'contact_raw' => '081234567891'];
        $importer->import([$row, $missing], null, 'sheet-lama', $branchId);
        \DB::table('leads')->insert(['source_branch_id' => $branchId, 'contact_key' => 'phone:6281234567892', 'contact_raw' => '081234567892']);
        $preview = $importer->previewReconciliation([$row], $branchId);
        $this->assertCount(1, $preview['archive_candidates']);
        $this->assertSame('081234567891', $preview['archive_candidates'][0]['contact']);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567892', 'archived_at' => null]);
        $admin = $this->user('admin');
        $this->assertSame(1, $importer->archiveMissing($preview['archive_candidates'], $branchId, $admin->id));
        $this->assertNotNull(\DB::table('leads')->where('contact_key', 'phone:6281234567891')->value('archived_at'));
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567892', 'archived_at' => null]);
        $this->assertDatabaseHas('lead_activity', ['actor_id' => $admin->id, 'action' => 'Lead diarsipkan']);
        $after = $importer->previewReconciliation([$row], $branchId);
        $this->assertSame(1, $after['missing']);
        $this->assertSame([], $after['archive_candidates']);
    }

    public function test_archive_missing_rejects_changed_leads_without_partial_archiving(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $admin = $this->user('admin');
        $importer = app(LeadImportService::class);
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $importer->import([$row, [...$row, 'source_row_no' => '2', 'contact_raw' => '081234567891']], null, 'sheet', $branchId);
        $preview = $importer->previewReconciliation([], $branchId);
        \DB::table('leads')->where('id', $preview['archive_candidates'][1]['lead_id'])->update(['revision' => 1]);
        try {
            $importer->archiveMissing($preview['archive_candidates'], $branchId, $admin->id);
            $this->fail('Pratinjau yang kedaluwarsa harus ditolak.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('berubah setelah pratinjau', $exception->getMessage());
        }
        $this->assertSame(0, \DB::table('leads')->whereNotNull('archived_at')->count());
    }

    public function test_admin_can_archive_missing_imports_from_a_current_preview_and_restore_them(): void
    {
        $admin = $this->user('admin');
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $missing = [...$row, 'source_row_no' => '2', 'contact_raw' => '081234567891'];
        app(LeadImportService::class)->import([$row, $missing], null, 'sheet', $branchId);
        \DB::table('leads')->insert(['source_branch_id' => $branchId, 'contact_key' => 'phone:6281234567892', 'contact_raw' => '081234567892']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->twice()->andReturn('token');
        $sync->shouldReceive('readBranch')->twice()->andReturn(['rows' => [$row], 'missing_source_fields' => 0, 'errors' => [], 'spreadsheet_title' => 'November 2026']);
        $this->app->instance(GoogleSheetSyncService::class, $sync);
        $this->actingAs($cs)->post("/branches/{$branchId}/archive-missing-leads")->assertForbidden();
        $this->actingAs($admin)->post("/branches/{$branchId}/preview-reconciliation")->assertRedirect();
        $id = (int) \DB::table('leads')->where('contact_key', 'phone:6281234567891')->value('id');
        $this->actingAs($admin)->post("/branches/{$branchId}/archive-missing-leads", ['backup_confirmed' => true, 'period_confirmed' => true, 'lead_ids' => [$id]])->assertSessionHasErrors('source_coverage_confirmed');
        $this->actingAs($admin)->post("/branches/{$branchId}/archive-missing-leads", ['backup_confirmed' => true, 'period_confirmed' => true, 'source_coverage_confirmed' => true, 'lead_ids' => [$id], 'month' => '2026-11'])->assertRedirect();
        $this->assertNotNull(\DB::table('leads')->where('id', $id)->value('archived_at'));
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567892', 'archived_at' => null]);
        $this->actingAs($admin)->patch("/leads/{$id}/restore")->assertRedirect();
        $this->assertDatabaseHas('leads', ['id' => $id, 'archived_at' => null]);
    }

    public function test_reconciliation_archives_only_selected_leads_in_the_requested_month(): void
    {
        $admin = $this->user('admin');
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $this->user('cs', ['branch_id' => $branch, 'name' => 'Dilla']);
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $november = [...$row, 'source_row_no' => '2', 'contact_raw' => '081234567891'];
        $december = [...$row, 'source_row_no' => '3', 'contact_raw' => '081234567892', 'source_date_raw' => '2026-12-01'];
        app(LeadImportService::class)->import([$row, $november, $december], null, 'sheet', $branch);
        $novemberId = (int) \DB::table('leads')->where('contact_key', 'phone:6281234567891')->value('id');
        $decemberId = (int) \DB::table('leads')->where('contact_key', 'phone:6281234567892')->value('id');
        \DB::table('lead_activity')->insert(['lead_id' => $novemberId, 'actor_id' => $admin->id, 'action' => 'Diimpor dari CSV/XLSX', 'created_at' => now()]);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->times(4)->andReturn('token');
        $sync->shouldReceive('readBranch')->times(4)->andReturn(['rows' => [$row], 'missing_source_fields' => 0, 'errors' => [], 'spreadsheet_title' => 'November 2026']);
        $this->app->instance(GoogleSheetSyncService::class, $sync);
        $this->actingAs($admin)->post("/branches/{$branch}/preview-reconciliation")->assertRedirect();
        $preview = session('reconciliation_preview');
        $this->assertSame('2026-11', $preview['source_period']);
        $this->assertSame('Lead pernah diimpor dari CSV/XLSX.', collect($preview['archive_candidates'])->firstWhere('lead_id', $novemberId)['archive_reason']);
        $this->assertSame('2026-12-01', collect($preview['archive_candidates'])->firstWhere('lead_id', $decemberId)['lead_created_on']);
        $this->assertSame('Tanggal awal lead di luar bulan spreadsheet aktif.', collect($preview['archive_candidates'])->firstWhere('lead_id', $decemberId)['archive_reason']);
        $confirm = ['backup_confirmed' => true, 'period_confirmed' => true, 'source_coverage_confirmed' => true, 'month' => '2026-11'];
        $this->actingAs($admin)->post("/branches/{$branch}/archive-missing-leads", $confirm)->assertSessionHasErrors('lead_ids');
        $this->actingAs($admin)->post("/branches/{$branch}/archive-missing-leads", [...$confirm, 'lead_ids' => [$decemberId]])->assertRedirect();
        $this->assertDatabaseHas('leads', ['id' => $decemberId, 'archived_at' => null]);
        $this->actingAs($admin)->post("/branches/{$branch}/preview-reconciliation")->assertRedirect();
        $this->actingAs($admin)->post("/branches/{$branch}/archive-missing-leads", [...$confirm, 'lead_ids' => [$novemberId]])->assertRedirect();
        $this->assertNotNull(\DB::table('leads')->where('id', $novemberId)->value('archived_at'));
        $this->assertDatabaseHas('leads', ['id' => $decemberId, 'archived_at' => null]);
    }

    public function test_archive_missing_refuses_empty_or_failed_source(): void
    {
        $admin = $this->user('admin');
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        app(LeadImportService::class)->import([$row], null, 'sheet', $branchId);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->times(4)->andReturn('token');
        $empty = ['rows' => [], 'missing_source_fields' => 0, 'errors' => [], 'spreadsheet_title' => 'November 2026'];
        $failed = ['rows' => [[...$row, 'contact_raw' => '081234567891']], 'missing_source_fields' => 0, 'errors' => ['Tab gagal dibaca'], 'spreadsheet_title' => 'November 2026'];
        $sync->shouldReceive('readBranch')->times(4)->andReturn($empty, $empty, $failed, $failed);
        foreach ([0, 1] as $case) {
            $plan = $sync->previewReconciliation($branchId);
            try {
                $sync->archiveMissing($branchId, $admin->id, hash('sha256', json_encode($plan, JSON_THROW_ON_ERROR)), [(int) ($plan['archive_candidates'][0]['lead_id'] ?? 0)]);
                $this->fail('Sumber kosong atau tidak lengkap harus ditolak.');
            } catch (\RuntimeException $exception) {
                $this->assertStringContainsString('Buat pratinjau baru', $exception->getMessage());
            }
        }
        $this->assertSame(0, \DB::table('leads')->whereNotNull('archived_at')->count());
    }

    public function test_archive_missing_rechecks_changed_spreadsheet_before_mutation(): void
    {
        $admin = $this->user('admin');
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet']);
        $row = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        app(LeadImportService::class)->import([$row], null, 'sheet', $branchId);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sourceRows = [[...$row, 'contact_raw' => '081234567891']];
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->twice()->andReturn('token');
        $sync->shouldReceive('readBranch')->twice()->andReturnUsing(function () use (&$sourceRows) {
            return ['rows' => $sourceRows, 'missing_source_fields' => 0, 'errors' => [], 'spreadsheet_title' => 'November 2026'];
        });
        $plan = $sync->previewReconciliation($branchId);
        $sourceRows = [$row];
        try {
            $sync->archiveMissing($branchId, $admin->id, hash('sha256', json_encode($plan, JSON_THROW_ON_ERROR)), [(int) ($plan['archive_candidates'][0]['lead_id'] ?? 0)]);
            $this->fail('Pratinjau sumber yang berubah harus ditolak.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('Buat pratinjau baru', $exception->getMessage());
        }
        $this->assertSame(0, \DB::table('leads')->whereNotNull('archived_at')->count());
    }

    public function test_reconciliation_can_correct_date_when_source_cs_is_missing(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $importer = app(LeadImportService::class);
        $row = ['source_tab' => '13', 'source_date_raw' => '2026-11-26', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $importer->import([$row], null, 'sheet', $branchId);
        $preview = $importer->previewReconciliation([[...$row, 'source_date_raw' => '2026-11-13', 'imported_cs_name' => '']], $branchId);
        $this->assertSame('2026-11-13', $preview['changes'][0]['new_date']);
        $this->assertSame('Dilla', $preview['changes'][0]['new_cs']);
        $this->assertNotEmpty($preview['review']);
        $importer->applyReconciliation($preview['changes'], $branchId, $cs->id);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'lead_created_on' => '2026-11-13', 'imported_cs_name' => 'Dilla', 'assigned_user_id' => $cs->id]);
    }

    public function test_reconciliation_does_not_choose_between_duplicate_phone_formats(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        foreach (['phone:081234567890', 'phone:6281234567890'] as $key) {
            \DB::table('leads')->insert(['contact_key' => $key, 'contact_raw' => $key, 'source_branch_id' => $branchId]);
        }
        $row = ['source_tab' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $preview = app(LeadImportService::class)->previewReconciliation([$row], $branchId);
        $this->assertSame([], $preview['changes']);
        $this->assertSame(1, $preview['uncertain']);
    }

    public function test_existing_row_without_cs_does_not_require_fallback(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $existing = ['source_tab' => '1', 'source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $importer = app(LeadImportService::class);
        $importer->import([$existing], null, 'sheet', $branchId);
        $new = [...$existing, 'source_row_no' => '2', 'contact_raw' => '081234567891'];
        $importer->import([[...$existing, 'imported_cs_name' => ''], $new], null, 'sheet', $branchId);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567891', 'assigned_user_id' => $cs->id]);
    }

    public function test_daily_tab_date_supports_numeric_month_and_year(): void
    {
        $this->assertSame('2026-11-13', LeadSourceDate::fromDailyTab('13', 'Monitoring 11-2026'));
        $this->assertNull(LeadSourceDate::fromDailyTab('13', 'Monitoring 11-2026 12-2026'));
    }

    public function test_reconciliation_applies_only_confirmed_source_fields(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $row = [
            'source_row_no' => '1', 'source_tab' => '13', 'source_date_raw' => '26 November 2026',
            'contact_raw' => '+62 851-7777-1994', 'imported_cs_name' => 'Dilla',
        ];
        $importer = app(LeadImportService::class);
        $importer->import([$row], null, 'sheet-palagan', $branchId);
        $row['source_date_raw'] = '13 November 2026';
        $row['imported_cs_name'] = 'Nanda';
        $preview = $importer->previewReconciliation([$row], $branchId);

        $this->assertSame(1, $importer->applyReconciliation($preview['changes'], $branchId, $cs->id));
        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771994', 'lead_created_on' => '2026-11-13',
            'assigned_user_id' => $cs->id, 'imported_cs_name' => 'Nanda',
        ]);
        $this->assertDatabaseHas('lead_activity', ['actor_id' => $cs->id, 'action' => 'Data sumber direkonsiliasi']);
    }

    public function test_changed_source_cs_without_account_is_visible_for_admin_review(): void
    {
        $admin = $this->user('admin');
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $row = ['source_row_no' => '1', 'source_tab' => '1', 'source_date_raw' => '2026-11-01', 'contact_raw' => '081234567890', 'imported_cs_name' => 'Dilla'];
        $importer = app(LeadImportService::class);
        $importer->import([$row], null, 'sheet', $branchId);
        $preview = $importer->previewReconciliation([[...$row, 'imported_cs_name' => 'Nanda']], $branchId);
        $importer->applyReconciliation($preview['changes'], $branchId, $admin->id);
        $this->assertDatabaseHas('leads', ['assigned_user_id' => $cs->id, 'owner_resolution' => 'manual', 'imported_cs_name' => 'Nanda']);
        $this->actingAs($admin)->get('/accounts')->assertInertia(fn (Assert $page) => $page
            ->component('Accounts/Index')
            ->where('unmatched_source_names.0.name', 'Nanda')
            ->where('unmatched_source_names.0.count', 1)
            ->where('unmatched_source_names.0.branch_name', 'Palagan'));
    }

    public function test_admin_records_a_cs_name_without_account_and_can_undo_it(): void
    {
        $admin = $this->user('admin');
        $branch = \DB::table('branches')->insertGetId(['name' => 'Surabaya']);
        $this->user('cs', ['branch_id' => $branch, 'name' => 'Liya']);
        foreach (['nobita', 'NOBITA', 'Liya, Nobita', 'h'] as $name) {
            \DB::table('leads')->insert(['source_branch_id' => $branch, 'imported_cs_name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }
        $unmatched = fn (): array => collect($this->actingAs($admin)->get('/accounts')->assertOk()->inertiaProps('unmatched_source_names'))->mapWithKeys(fn (array $item): array => [$item['name'] => $item['count']])->all();
        $this->assertSame(['nobita' => 2, 'Liya, Nobita' => 1, 'h' => 1], $unmatched());

        $data = ['branch_id' => $branch, 'name' => ' nobita '];
        $this->post('/accounts/names-without-account', $data)->assertSessionHasNoErrors();
        $this->post('/accounts/names-without-account', $data)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('cs_names_without_account', 1);
        $this->assertDatabaseHas('cs_names_without_account', ['branch_id' => $branch, 'name' => 'Nobita', 'name_key' => 'nobita', 'created_by' => $admin->id]);
        // The pair needs no follow-up either, because both of its names are known now.
        $this->assertSame(['h' => 1], $unmatched());
        $this->assertSame('Nobita', $this->get('/accounts')->inertiaProps('names_without_account.0.name'));

        // A name that already belongs to an active account cannot be recorded.
        $this->post('/accounts/names-without-account', ['branch_id' => $branch, 'name' => 'liya'])->assertSessionHasErrors('name');
        $this->actingAs($this->user('cs', ['branch_id' => $branch, 'name' => 'Alif']))->post('/accounts/names-without-account', $data)->assertForbidden();

        $id = (int) \DB::table('cs_names_without_account')->value('id');
        $this->actingAs($admin)->delete("/accounts/names-without-account/{$id}")->assertSessionHasNoErrors();
        $this->assertSame(['nobita' => 2, 'Liya, Nobita' => 1, 'h' => 1], $unmatched());
        $this->assertDatabaseCount('leads', 4);
    }

    public function test_an_alias_keeps_its_comma_instead_of_claiming_both_names(): void
    {
        $admin = $this->user('admin');
        $branch = \DB::table('branches')->insertGetId(['name' => 'Surabaya']);
        $cs = $this->user('cs', ['branch_id' => $branch, 'name' => 'Yulinda']);
        $this->actingAs($admin)->patch("/accounts/{$cs->id}", ['name' => 'Yulinda', 'email' => $cs->email, 'password' => '', 'role' => 'cs', 'branch_id' => $branch, 'source_name_aliases' => "linda, Nobita\nlinda", 'active' => true])->assertSessionHasNoErrors();
        $this->assertSame(['linda', 'linda, nobita'], \DB::table('cs_source_name_aliases')->orderBy('source_name_key')->pluck('source_name_key')->all());
    }

    public function test_reconciliation_rejects_a_stale_preview_without_overwriting_changes(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $row = [
            'source_row_no' => '1', 'source_tab' => '13', 'source_date_raw' => '26 November 2026',
            'contact_raw' => '+62 851-7777-1993', 'imported_cs_name' => 'Dilla',
        ];
        $importer = app(LeadImportService::class);
        $importer->import([$row], null, 'sheet-palagan', $branchId);
        $row['source_date_raw'] = '13 November 2026';
        $preview = $importer->previewReconciliation([$row], $branchId);
        \DB::table('leads')->where('id', $preview['changes'][0]['lead_id'])->update(['imported_cs_name' => 'Koreksi lain']);

        try {
            $importer->applyReconciliation($preview['changes'], $branchId, $cs->id);
            $this->fail('Pratinjau lama harus ditolak.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('berubah setelah pratinjau', $exception->getMessage());
        }
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6285177771993', 'lead_created_on' => '2026-11-26', 'imported_cs_name' => 'Koreksi lain']);
    }

    public function test_reconciliation_excludes_ambiguous_names_and_cross_branch_contacts(): void
    {
        $palagan = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $solo = \DB::table('branches')->insertGetId(['name' => 'Solo']);
        $row = ['source_row_no' => '1', 'source_tab' => '13', 'source_date_raw' => '13 November 2026', 'contact_raw' => '+62 851-7777-1990', 'imported_cs_name' => 'Dilla'];
        $other = [...$row, 'contact_raw' => '+62 851-7777-1991'];
        $shared = [...$row, 'contact_raw' => '+62 851-7777-1989'];
        $importer = app(LeadImportService::class);
        $importer->import([$row], null, 'sheet-palagan', $palagan);
        $importer->import([$other], null, 'sheet-solo', $solo);
        $importer->import([$shared], null, 'sheet-palagan', $palagan);
        $importer->import([$shared], null, 'sheet-solo', $solo);
        $ambiguous = [...$row, 'imported_cs_name' => 'Nanda'];

        $preview = $importer->previewReconciliation([$row, $ambiguous, $other, $shared], $palagan);

        $this->assertSame([], $preview['changes']);
        $this->assertSame(1, $preview['uncertain']);
        $this->assertSame(2, $preview['conflicts']);
    }

    public function test_only_admin_can_preview_and_apply_reconciliation_after_confirming_backup(): void
    {
        $admin = $this->user('admin');
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'sheet-palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'Dilla']);
        $row = [
            'source_row_no' => '1', 'source_tab' => '13', 'source_date_raw' => '26 November 2026',
            'contact_raw' => '+62 851-7777-1992', 'imported_cs_name' => 'Dilla',
        ];
        app(LeadImportService::class)->import([$row], null, 'sheet-palagan', $branchId);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $headers = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        $sourceName = 'Nanda';
        Http::fake(function (Request $request) use ($headers, &$sourceName) {
            return str_contains($request->url(), 'fields=sheets.properties')
                ? Http::response(['properties' => ['title' => 'NOVEMBER 2026'], 'sheets' => [['properties' => ['title' => '13']]]])
                : Http::response(['valueRanges' => [['range' => "'13'!A1:AZ10", 'values' => [[], ['', '26 November 2026'], ['Whatsapp 1'], $headers, ['1', '+62 851-7777-1992', '0', $sourceName, 'Klik saja', '', '', '', '', '', 'Cold']]]]]);
        });
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])
            ->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->andReturn('token');
        $this->app->instance(GoogleSheetSyncService::class, $sync);

        $this->actingAs($cs)->post("/branches/{$branchId}/preview-reconciliation")->assertForbidden();
        $this->actingAs($admin)->from('/branches')->post("/branches/{$branchId}/preview-reconciliation")->assertRedirect('/branches');
        $this->assertCount(1, session('reconciliation_preview.changes'));
        $this->actingAs($cs)->post("/branches/{$branchId}/apply-reconciliation", ['backup_confirmed' => true])->assertForbidden();
        $this->actingAs($admin)->from('/branches')->post("/branches/{$branchId}/apply-reconciliation", [])->assertSessionHasErrors('backup_confirmed');
        $this->actingAs($admin)->from('/branches')->post("/branches/{$branchId}/apply-reconciliation", ['backup_confirmed' => true])->assertSessionHasErrors('period_confirmed');
        $sourceName = 'Nama berubah';
        $this->actingAs($admin)->from('/branches')->post("/branches/{$branchId}/apply-reconciliation", ['backup_confirmed' => true, 'period_confirmed' => true])->assertRedirect('/branches')
            ->assertSessionHas('inertia.flash_data.toast.type', 'error');
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6285177771992', 'lead_created_on' => '2026-11-26', 'imported_cs_name' => 'Dilla']);
        $sourceName = 'Nanda';
        $this->actingAs($admin)->from('/branches')->post("/branches/{$branchId}/preview-reconciliation")->assertRedirect('/branches');
        $this->actingAs($admin)->from('/branches')->post("/branches/{$branchId}/apply-reconciliation", ['backup_confirmed' => true, 'period_confirmed' => true])->assertRedirect('/branches');
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6285177771992', 'lead_created_on' => '2026-11-13', 'imported_cs_name' => 'Nanda', 'assigned_user_id' => $cs->id]);
    }

    public function test_reimporting_the_same_source_row_enriches_source_data_without_touching_cs_work(): void
    {
        $row = [
            'source_row_no' => '5',
            'source_date_raw' => '1 November 2026',
            'source_tab' => '1',
            'contact_raw' => '+62 851-7777-1777 Rini',
            'respond_time' => null,
            'imported_cs_name' => 'Dila',
            'imported_keterangan' => 'klik saja',
            'raw_kebutuhan' => null,
            'greeting' => null,
            'chat_time' => '10.38',
            'source_description' => 'Iklan',
            'campaign_description' => 'Bio',
            'imported_definition' => 'Cold',
        ];
        app(LeadImportService::class)->import([$row], null, 'sheet-utama');
        $leadId = (int) \DB::table('leads')->where('contact_key', 'phone:6285177771777')->value('id');
        \DB::table('leads')->where('id', $leadId)->update(['keterangan' => 'Catatan follow-up CS', 'current_stage' => 'asked']);

        $row['greeting'] = 'Halo, saya ingin konsultasi cincin.';
        $row['imported_previous_keterangan'] = 'Tanya sebelumnya';
        $row['raw_kebutuhan'] = 'Cincin nikah';
        $summary = app(LeadImportService::class)->import([$row], null, 'sheet-utama');

        $this->assertSame(1, $summary['enriched']);
        $this->assertDatabaseHas('leads', [
            'id' => $leadId,
            'greeting' => 'Halo, saya ingin konsultasi cincin.',
            'imported_previous_keterangan' => 'Tanya sebelumnya',
            'raw_kebutuhan' => 'Cincin nikah',
            'keterangan' => 'Catatan follow-up CS',
            'current_stage' => 'asked',
        ]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'action' => 'Data sumber diperbarui dari Google Sheets']);
    }

    public function test_previous_source_note_updates_existing_lead_without_changing_cs_work(): void
    {
        $row = ['source_row_no' => '1', 'source_date_raw' => '1 November 2026', 'source_tab' => '1', 'contact_raw' => '081234567890', 'imported_keterangan' => 'Tanya'];
        $importer = app(LeadImportService::class);
        $importer->import([$row], null, 'sheet');
        \DB::table('leads')->where('contact_key', 'phone:6281234567890')->update(['keterangan' => 'Catatan CS']);
        $row['source_row_no'] = '1 (kolom 13)';
        $row['imported_previous_keterangan'] = 'Tanya sebelumnya';
        $importer->import([$row], null, 'sheet');
        $importer->import([$row], null, 'sheet');

        $this->assertDatabaseCount('leads', 1);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'imported_previous_keterangan' => 'Tanya sebelumnya', 'keterangan' => 'Catatan CS']);
    }

    public function test_sync_fills_missing_source_cs_only_for_the_original_source_row(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $fallback = $this->user('cs', ['branch_id' => $branch, 'name' => 'Fallback']);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $row = ['source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'source_tab' => '1', 'contact_raw' => 'Refifareli', 'imported_cs_name' => ''];
        $other = [...$row, 'source_row_no' => '2'];
        $importer = app(LeadImportService::class);
        $importer->import([$row, $other], null, 'sheet', $branch);
        $ids = \DB::table('leads')->orderBy('id')->pluck('id')->all();
        $importer->import([[...$row, 'imported_cs_name' => 'Dila'], $other], null, 'sheet', $branch);
        $this->assertDatabaseHas('leads', ['id' => $ids[0], 'imported_cs_name' => 'Dila', 'assigned_user_id' => $fallback->id, 'owner_resolution' => 'fallback', 'revision' => 1]);
        $this->assertDatabaseHas('leads', ['id' => $ids[1], 'imported_cs_name' => '', 'assigned_user_id' => $fallback->id]);
        $importer->import([[...$row, 'imported_cs_name' => 'Nanda']], null, 'sheet', $branch);
        $this->assertDatabaseHas('leads', ['id' => $ids[0], 'imported_cs_name' => 'Dila']);
        $this->assertDatabaseCount('leads', 2);
    }

    public function test_sync_fills_source_cs_from_first_row_when_later_phone_row_is_present(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $fallback = $this->user('cs', ['branch_id' => $branch, 'name' => 'Fallback']);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $first = ['source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'source_tab' => '1', 'contact_raw' => '081234567890', 'imported_cs_name' => ''];
        $later = [...$first, 'source_date_raw' => '2026-11-02', 'source_tab' => '2', 'imported_cs_name' => 'Nanda'];
        $importer = app(LeadImportService::class);
        $importer->import([$first, $later], null, 'sheet', $branch);
        $importer->import([[...$first, 'imported_cs_name' => 'Dila'], $later], null, 'sheet', $branch);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'imported_cs_name' => 'Dila', 'assigned_user_id' => $fallback->id]);
    }

    public function test_historical_name_only_source_cs_requires_confirmed_reconciliation(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $fallback = $this->user('cs', ['branch_id' => $branch, 'name' => 'Fallback']);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $first = ['source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'source_tab' => '1', 'contact_raw' => 'Refifareli', 'imported_cs_name' => ''];
        $other = [...$first, 'source_row_no' => '2'];
        $importer = app(LeadImportService::class);
        $importer->import([$first, $other], null, 'sheet', $branch);
        $ids = \DB::table('leads')->orderBy('id')->pluck('id')->all();
        \DB::table('lead_sheet_origins')->whereIn('lead_id', $ids)->delete();
        $rows = [[...$first, 'imported_cs_name' => 'Dila'], $other];
        $importer->import($rows, null, 'sheet', $branch);
        $this->assertDatabaseHas('leads', ['id' => $ids[0], 'imported_cs_name' => '']);
        $admin = $this->user('admin');
        $this->actingAs($fallback)->patch("/leads/{$ids[0]}/source-cs", ['name' => 'Dila', 'revision' => 0, 'confirmed' => true])->assertForbidden();
        $this->actingAs($admin)->patch("/leads/{$ids[0]}/source-cs", ['name' => 'Dila', 'revision' => 0])->assertSessionHasErrors('confirmed');
        $this->actingAs($admin)->patch("/leads/{$ids[0]}/source-cs", ['name' => '   ', 'revision' => 0, 'confirmed' => true])->assertSessionHasErrors('name');
        $this->actingAs($admin)->patch("/leads/{$ids[0]}/source-cs", ['name' => 'Dila', 'revision' => 0, 'confirmed' => true])->assertRedirect();
        $this->assertDatabaseHas('leads', ['id' => $ids[0], 'imported_cs_name' => 'Dila', 'assigned_user_id' => $fallback->id]);
        $this->assertDatabaseHas('leads', ['id' => $ids[1], 'imported_cs_name' => '', 'assigned_user_id' => $fallback->id]);
        $this->actingAs($admin)->patch("/leads/{$ids[0]}/source-cs", ['name' => 'Nanda', 'revision' => 0, 'confirmed' => true])->assertSessionHasErrors('revision');
        $this->actingAs($admin)->patch("/leads/{$ids[0]}/source-cs", ['name' => 'Nanda', 'revision' => 1, 'confirmed' => true])->assertSessionHasErrors('name');
        $this->assertDatabaseHas('leads', ['id' => $ids[0], 'imported_cs_name' => 'Dila']);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $ids[0], 'actor_id' => $admin->id, 'action' => 'Nama CS sumber dikoreksi']);
        $manual = \DB::table('leads')->insertGetId(['source_branch_id' => $branch, 'contact_raw' => 'Manual']);
        $this->actingAs($admin)->patch("/leads/{$manual}/source-cs", ['name' => 'Dila', 'revision' => 0, 'confirmed' => true])->assertSessionHasErrors('name');
        $this->assertDatabaseHas('leads', ['id' => $manual, 'imported_cs_name' => null]);
    }

    public function test_admin_can_inspect_source_cs_candidates_for_a_historical_name_only_lead(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $fallback = $this->user('cs', ['branch_id' => $branch]);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $row = ['source_row_no' => 'LEADS OFFLINE #2', 'source_date_raw' => '2026-11-29', 'source_tab' => '29', 'contact_raw' => 'Refifareli', 'imported_cs_name' => ''];
        app(LeadImportService::class)->import([$row], null, 'november', $branch);
        $lead = (int) \DB::table('leads')->value('id');
        \DB::table('lead_sheet_origins')->where('lead_id', $lead)->delete();
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'november']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->with(Mockery::any(), 'november')->andReturn(['rows' => [[...$row, 'imported_cs_name' => 'Dila'], [...$row, 'source_row_no' => 'LEADS OFFLINE #3', 'imported_cs_name' => 'Nanda']], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []]);
        $this->app->instance(GoogleSheetSyncService::class, $sync);
        $this->actingAs($fallback)->getJson("/leads/{$lead}/source-cs-candidates")->assertForbidden();
        $this->actingAs($this->user('admin'))->getJson("/leads/{$lead}/source-cs-candidates")
            ->assertOk()->assertJsonPath('reason', 'origin_unknown')
            ->assertJsonPath('candidates.0.name', 'Dila')
            ->assertJsonPath('candidates.0.tab', '29')
            ->assertJsonPath('candidates.0.row', 'LEADS OFFLINE #2')
            ->assertJsonPath('warnings.0', 'Ada beberapa kandidat. Nama yang sama belum tentu orang yang sama.');
        $this->assertDatabaseHas('leads', ['id' => $lead, 'imported_cs_name' => '', 'assigned_user_id' => $fallback->id]);
    }

    public function test_source_cs_candidates_report_missing_source_and_keep_duplicate_names_separate(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $fallback = $this->user('cs', ['branch_id' => $branch]);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $row = ['source_row_no' => '1', 'source_date_raw' => '2026-11-29', 'source_tab' => '29', 'contact_raw' => 'Nama Sama', 'imported_cs_name' => ''];
        app(LeadImportService::class)->import([$row], null, 'november', $branch);
        $lead = (int) \DB::table('leads')->value('id');
        $this->assertSame('source_unavailable', app(GoogleSheetSyncService::class)->sourceCsCandidates($lead)['reason']);
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'november']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->andReturn(['rows' => [[...$row, 'imported_cs_name' => 'Dila'], [...$row, 'source_row_no' => '2', 'imported_cs_name' => 'Nanda']], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => ['Tab gagal dibaca']]);
        $result = $sync->sourceCsCandidates($lead);
        $this->assertSame('ambiguous', $result['reason']);
        $this->assertTrue($result['partial']);
        $this->assertSame(['Dila', 'Nanda'], array_column($result['candidates'], 'name'));
        $this->assertDatabaseHas('leads', ['id' => $lead, 'imported_cs_name' => '', 'assigned_user_id' => $fallback->id]);
    }

    public function test_source_cs_selected_candidate_is_rechecked_before_save(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $fallback = $this->user('cs', ['branch_id' => $branch]);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $row = ['source_row_no' => '1', 'source_date_raw' => '2026-11-29', 'source_tab' => '29', 'contact_raw' => 'Nama', 'imported_cs_name' => ''];
        app(LeadImportService::class)->import([$row], null, 'november', $branch);
        $lead = (int) \DB::table('leads')->value('id');
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'november']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->twice()->andReturn('token');
        $sync->shouldReceive('readBranch')->twice()->andReturn(
            ['rows' => [[...$row, 'imported_cs_name' => 'Dila']], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []],
            ['rows' => [[...$row, 'imported_cs_name' => 'Nanda']], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []],
        );
        $this->app->instance(GoogleSheetSyncService::class, $sync);
        $admin = $this->user('admin');
        $preview = $this->actingAs($admin)->getJson("/leads/{$lead}/source-cs-candidates")->assertOk();
        $token = $preview->json('candidates.0.token');
        $this->assertNotEmpty($token);
        $this->actingAs($admin)->patch("/leads/{$lead}/source-cs", ['name' => 'Dila', 'revision' => 0, 'confirmed' => true, 'candidate_token' => $token])->assertSessionHasErrors('candidate_token');
        $this->assertDatabaseHas('leads', ['id' => $lead, 'imported_cs_name' => '', 'assigned_user_id' => $fallback->id]);
    }

    public function test_source_cs_candidates_include_other_dates_normalized_phone_and_legacy_source(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan', 'google_spreadsheet_id' => 'legacy']);
        $fallback = $this->user('cs', ['branch_id' => $branch]);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $row = ['source_row_no' => '1', 'source_date_raw' => '2026-11-29', 'source_tab' => '29', 'contact_raw' => '081234567890', 'imported_cs_name' => ''];
        app(LeadImportService::class)->import([$row], null, 'legacy', $branch);
        $lead = (int) \DB::table('leads')->value('id');
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->with(Mockery::any(), 'legacy')->andReturn(['rows' => [[...$row, 'contact_raw' => '+62 812-3456-7890', 'source_date_raw' => '2026-11-28', 'source_tab' => '28', 'imported_cs_name' => 'Dila']], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []]);
        $result = $sync->sourceCsCandidates($lead);
        $this->assertSame('Dila', $result['candidates'][0]['name']);
        $this->assertSame(['Tanggal berbeda dari lead', 'Format kontak berbeda'], $result['candidates'][0]['differences']);
        $this->assertStringContainsString('konfigurasi spreadsheet lama', implode(' ', $result['warnings']));
        $this->assertDatabaseHas('leads', ['id' => $lead, 'imported_cs_name' => '', 'assigned_user_id' => $fallback->id]);
    }

    public function test_source_cs_selected_candidate_saves_when_source_is_unchanged(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $fallback = $this->user('cs', ['branch_id' => $branch]);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $row = ['source_row_no' => '1', 'source_date_raw' => '2026-11-29', 'source_tab' => '29', 'contact_raw' => 'Nama', 'imported_cs_name' => ''];
        app(LeadImportService::class)->import([$row], null, 'november', $branch);
        $lead = (int) \DB::table('leads')->value('id');
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'november']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->twice()->andReturn('token');
        $sync->shouldReceive('readBranch')->twice()->andReturn(['rows' => [[...$row, 'imported_cs_name' => 'Dila']], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []]);
        $this->app->instance(GoogleSheetSyncService::class, $sync);
        $admin = $this->user('admin');
        $token = $this->actingAs($admin)->getJson("/leads/{$lead}/source-cs-candidates")->assertOk()->json('candidates.0.token');
        $this->actingAs($admin)->patch("/leads/{$lead}/source-cs", ['name' => 'Dila', 'revision' => 0, 'confirmed' => true, 'candidate_token' => $token])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('leads', ['id' => $lead, 'imported_cs_name' => 'Dila', 'assigned_user_id' => $fallback->id]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $lead, 'actor_id' => $admin->id, 'action' => 'Nama CS sumber dikoreksi']);
    }

    public function test_source_cs_candidate_recheck_detects_new_ambiguous_match(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $fallback = $this->user('cs', ['branch_id' => $branch]);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $row = ['source_row_no' => '1', 'source_date_raw' => '2026-11-29', 'source_tab' => '29', 'contact_raw' => 'Nama', 'imported_cs_name' => ''];
        app(LeadImportService::class)->import([$row], null, 'november', $branch);
        $lead = (int) \DB::table('leads')->value('id');
        \DB::table('branch_monthly_sheets')->insert(['branch_id' => $branch, 'period' => '2026-11', 'spreadsheet_id' => 'november']);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])->makePartial()->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->twice()->andReturn('token');
        $sync->shouldReceive('readBranch')->twice()->andReturn(
            ['rows' => [[...$row, 'imported_cs_name' => 'Dila']], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []],
            ['rows' => [[...$row, 'imported_cs_name' => 'Dila'], [...$row, 'source_row_no' => '2', 'imported_cs_name' => 'Nanda']], 'spreadsheet_title' => 'November 2026', 'missing_source_fields' => 0, 'errors' => []],
        );
        $this->app->instance(GoogleSheetSyncService::class, $sync);
        $admin = $this->user('admin');
        $token = $this->actingAs($admin)->getJson("/leads/{$lead}/source-cs-candidates")->assertOk()->json('candidates.0.token');
        $this->actingAs($admin)->patch("/leads/{$lead}/source-cs", ['name' => 'Dila', 'revision' => 0, 'confirmed' => true, 'candidate_token' => $token])->assertSessionHasErrors('candidate_token');
        $this->assertDatabaseHas('leads', ['id' => $lead, 'imported_cs_name' => '']);
    }

    public function test_sync_does_not_fill_source_cs_from_a_later_occurrence(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $fallback = $this->user('cs', ['branch_id' => $branch, 'name' => 'Fallback']);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $row = ['source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'source_tab' => '1', 'contact_raw' => '081234567890', 'imported_cs_name' => ''];
        $later = [...$row, 'source_date_raw' => '2026-11-02', 'source_tab' => '2', 'imported_cs_name' => 'Nanda'];
        $importer = app(LeadImportService::class);
        $importer->import([$row], null, 'sheet', $branch);
        $importer->import([$later], null, 'sheet', $branch);
        $importer->import([$later], null, 'sheet', $branch);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'imported_cs_name' => '', 'assigned_user_id' => $fallback->id]);
        $importer->import([[...$row, 'imported_cs_name' => 'Dila']], null, 'sheet', $branch);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'imported_cs_name' => 'Dila', 'assigned_user_id' => $fallback->id]);
    }

    /** @return array{0: int, 1: User, 2: array<string, string>} */
    private function blankSourceCsLead(): array
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $fallback = $this->user('cs', ['branch_id' => $branch, 'name' => 'Fallback']);
        $this->user('cs', ['branch_id' => $branch, 'name' => 'Nanda']);
        \DB::table('branches')->where('id', $branch)->update(['default_import_user_id' => $fallback->id]);
        $row = ['source_row_no' => 'Whatsapp 1 #5', 'source_date_raw' => '2026-12-02', 'source_tab' => '2', 'contact_raw' => '+62 858-1531-6702', 'imported_cs_name' => ''];
        app(LeadImportService::class)->import([$row], null, 'sheet-a', $branch);

        return [$branch, $fallback, $row];
    }

    public function test_sync_fills_blank_source_cs_after_the_spreadsheet_id_changes(): void
    {
        [$branch, $fallback, $row] = $this->blankSourceCsLead();
        app(LeadImportService::class)->import([[...$row, 'imported_cs_name' => 'Nanda']], null, 'sheet-b', $branch);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6285815316702', 'imported_cs_name' => 'Nanda', 'assigned_user_id' => $fallback->id, 'owner_resolution' => 'fallback']);
    }

    public function test_replacement_sync_fills_blank_source_cs(): void
    {
        [$branch, $fallback, $row] = $this->blankSourceCsLead();
        app(LeadImportService::class)->import([[...$row, 'imported_cs_name' => 'Nanda']], null, 'sheet-b', $branch, true);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6285815316702', 'imported_cs_name' => 'Nanda', 'assigned_user_id' => $fallback->id]);
    }

    public function test_sync_fills_blank_source_cs_after_the_source_row_changes(): void
    {
        [$branch, $fallback, $row] = $this->blankSourceCsLead();
        app(LeadImportService::class)->import([[...$row, 'source_row_no' => 'Whatsapp 2 #1', 'imported_cs_name' => 'Nanda']], null, 'sheet-a', $branch);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6285815316702', 'imported_cs_name' => 'Nanda', 'assigned_user_id' => $fallback->id]);
    }

    public function test_sync_keeps_blank_source_cs_when_first_date_names_conflict(): void
    {
        [$branch, , $row] = $this->blankSourceCsLead();
        app(LeadImportService::class)->import([
            [...$row, 'source_row_no' => 'Whatsapp 2 #1', 'imported_cs_name' => 'Nanda'],
            [...$row, 'source_row_no' => 'Whatsapp 2 #2', 'imported_cs_name' => 'Dila'],
        ], null, 'sheet-b', $branch);
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6285815316702', 'imported_cs_name' => '']);
    }

    public function test_sync_records_source_cs_filled_on_the_same_row_in_lead_history(): void
    {
        [$branch, , $row] = $this->blankSourceCsLead();
        $filled = [...$row, 'imported_cs_name' => 'Nanda'];
        app(LeadImportService::class)->import([$filled], null, 'sheet-a', $branch);
        app(LeadImportService::class)->import([$filled], null, 'sheet-a', $branch);
        $leadId = \DB::table('leads')->where('contact_key', 'phone:6285815316702')->value('id');
        $this->assertSame(1, \DB::table('lead_activity')->where('lead_id', $leadId)->where('action', 'Nama CS sumber diisi dari Google Sheets')->count());
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'actor_id' => null, 'action' => 'Nama CS sumber diisi dari Google Sheets', 'detail' => 'Nama CS sumber diisi: Nanda. CS utama tidak diubah.']);
    }

    public function test_sync_records_source_cs_filled_from_another_spreadsheet_and_skips_conflicts(): void
    {
        [$branch, , $row] = $this->blankSourceCsLead();
        $admin = $this->user('admin');
        app(LeadImportService::class)->import([
            [...$row, 'source_row_no' => 'Whatsapp 2 #1', 'imported_cs_name' => 'Nanda'],
            [...$row, 'source_row_no' => 'Whatsapp 2 #2', 'imported_cs_name' => 'Dila'],
        ], $admin->id, 'sheet-b', $branch);
        $this->assertDatabaseMissing('lead_activity', ['action' => 'Nama CS sumber diisi dari Google Sheets']);
        app(LeadImportService::class)->import([[...$row, 'imported_cs_name' => 'Nanda']], $admin->id, 'sheet-c', $branch);
        $leadId = \DB::table('leads')->where('contact_key', 'phone:6285815316702')->value('id');
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'actor_id' => $admin->id, 'action' => 'Nama CS sumber diisi dari Google Sheets', 'detail' => 'Nama CS sumber diisi: Nanda. CS utama tidak diubah.']);
    }

    public function test_reconciliation_ignores_blank_duplicate_rows_only_for_blank_source_cs(): void
    {
        [$branch, , $row] = $this->blankSourceCsLead();
        $importer = app(LeadImportService::class);
        $rows = [[...$row, 'source_row_no' => 'TAMBAHAN LEADS SERIUS #1 (kolom 28)'], [...$row, 'imported_cs_name' => 'Nanda']];
        $this->assertSame('Nanda', $importer->previewReconciliation($rows, $branch)['changes'][0]['new_cs']);
        \DB::table('leads')->update(['imported_cs_name' => 'Dila']);
        $this->assertSame([], $importer->previewReconciliation($rows, $branch)['changes']);
    }

    public function test_same_name_without_phone_creates_separate_reviewable_leads_and_resync_is_idempotent(): void
    {
        $first = ['source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'source_tab' => '1', 'contact_raw' => 'Nama Sama'];
        $second = [...$first, 'source_row_no' => '2'];
        $importer = app(LeadImportService::class);
        $importer->import([$first, $second], null, 'sheet');
        $importer->import([$first, $second], null, 'sheet');
        $this->assertDatabaseCount('leads', 2);
        $this->assertSame(2, \DB::table('leads')->where('contact_key', 'like', 'name-source:%')->count());
    }

    public function test_duplicate_phone_rows_do_not_repeat_source_updates_on_resync(): void
    {
        $first = ['source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'source_tab' => '1', 'contact_raw' => '081234567890', 'imported_keterangan' => 'Tanya'];
        $second = [...$first, 'source_row_no' => '1 (kolom 13)', 'imported_keterangan' => 'Closing'];
        $importer = app(LeadImportService::class);
        $importer->import([$first, $second], null, 'sheet');
        $activityCount = \DB::table('lead_activity')->count();
        $importer->import([$first, $second], null, 'sheet');
        $this->assertDatabaseCount('leads', 1);
        $this->assertSame($activityCount, \DB::table('lead_activity')->count());
        $this->assertDatabaseHas('leads', ['contact_key' => 'phone:6281234567890', 'imported_keterangan' => 'Closing']);
    }

    public function test_replacement_preview_counts_duplicate_phone_as_one_new_lead(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $row = ['source_row_no' => '1', 'source_date_raw' => '2026-11-01', 'source_tab' => '1', 'contact_raw' => '081234567890'];
        $preview = app(LeadImportService::class)->preview([$row, [...$row, 'contact_raw' => '+6281234567890']], $branchId, 'sheet');
        $this->assertSame(2, $preview['rows']);
        $this->assertSame(1, $preview['new']);
    }

    public function test_replacing_a_branch_sheet_refreshes_matching_source_data_without_touching_cs_work(): void
    {
        $branchId = \DB::table('branches')->insertGetId([
            'name' => 'Palagan',
            'google_spreadsheet_id' => 'sheet-lama',
        ]);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Palagan']);
        \DB::table('branches')->where('id', $branchId)->update(['default_import_user_id' => $cs->id]);
        $row = [
            'source_row_no' => '1',
            'source_date_raw' => '1 November 2026',
            'source_tab' => '1',
            'contact_raw' => '+62 851-7777-1779 Rini',
            'respond_time' => '0',
            'imported_cs_name' => 'Nama lama',
            'imported_keterangan' => 'Klik saja',
            'raw_kebutuhan' => 'Cincin nikah',
            'greeting' => 'Halo',
            'chat_time' => '10.38',
            'source_description' => 'Iklan lama',
            'campaign_description' => 'Bio lama',
            'imported_definition' => 'Cold',
        ];
        app(LeadImportService::class)->import([$row], null, 'sheet-lama', $branchId);
        $leadId = (int) \DB::table('leads')->where('contact_key', 'phone:6285177771779')->value('id');
        \DB::table('leads')->where('id', $leadId)->update([
            'keterangan' => 'Catatan follow-up CS',
            'current_stage' => 'asked',
        ]);
        $row['greeting'] = 'Halo dari master baru';
        $row['raw_kebutuhan'] = 'Cincin tunangan';
        $row['source_description'] = 'Iklan baru';
        $unmatchedRow = [...$row, 'source_row_no' => '2', 'contact_raw' => '+62 851-7777-1780 Sari'];
        app(LeadImportService::class)->import([$unmatchedRow], null, 'sheet-lama', $branchId);

        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->with(Mockery::type(PendingRequest::class), 'sheet-baru')->andReturn([
            'rows' => [$row],
            'missing_source_fields' => 0,
            'errors' => [],
        ]);

        $summary = $sync->replaceSource($cs->id, $branchId, 'sheet-baru');

        $this->assertSame(1, $summary['enriched']);
        $this->assertSame(0, $summary['inserted']);
        $this->assertDatabaseHas('branches', [
            'id' => $branchId,
            'google_spreadsheet_id' => 'sheet-baru',
        ]);
        $this->assertDatabaseHas('leads', [
            'id' => $leadId,
            'greeting' => 'Halo dari master baru',
            'raw_kebutuhan' => 'Cincin tunangan',
            'source_description' => 'Iklan baru',
            'keterangan' => 'Catatan follow-up CS',
            'current_stage' => 'asked',
        ]);
        $this->assertDatabaseCount('leads', 2);
        $this->assertDatabaseCount('lead_source_occurrences', 3);
        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771780',
            'source_branch_id' => $branchId,
        ]);
        $this->assertDatabaseHas('branch_source_events', [
            'branch_id' => $branchId,
            'actor_id' => $cs->id,
            'action' => 'replaced',
            'previous_spreadsheet_id' => 'sheet-lama',
            'spreadsheet_id' => 'sheet-baru',
        ]);
    }

    public function test_failed_branch_sheet_replacement_keeps_the_previous_source_active(): void
    {
        $branchId = \DB::table('branches')->insertGetId([
            'name' => 'Palagan',
            'google_spreadsheet_id' => 'sheet-lama',
            'google_sheets_synced_at' => now()->subHour(),
            'google_sheets_sync_error' => 'Catatan lama',
        ]);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Palagan']);
        \DB::table('branches')->where('id', $branchId)->update(['default_import_user_id' => $cs->id]);
        config(['leads.google_sheets.credentials_path' => __FILE__]);
        $sync = Mockery::mock(GoogleSheetSyncService::class, [app(LeadImportService::class), app(DailyLeadTabParser::class)])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();
        $sync->shouldReceive('accessToken')->once()->andReturn('token');
        $sync->shouldReceive('readBranch')->once()->with(Mockery::type(PendingRequest::class), 'sheet-baru')
            ->andThrow(new \RuntimeException('Spreadsheet baru tidak dapat dibaca.'));

        try {
            $sync->replaceSource($cs->id, $branchId, 'sheet-baru');
            $this->fail('Penggantian seharusnya gagal.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Sinkronisasi cabang gagal. Palagan: Spreadsheet baru tidak dapat dibaca.', $exception->getMessage());
        }

        $this->assertDatabaseHas('branches', [
            'id' => $branchId,
            'google_spreadsheet_id' => 'sheet-lama',
            'google_sheets_sync_error' => 'Catatan lama',
        ]);
        $this->assertDatabaseHas('branch_source_events', [
            'branch_id' => $branchId,
            'actor_id' => $cs->id,
            'action' => 'replacement_failed',
            'previous_spreadsheet_id' => 'sheet-lama',
            'spreadsheet_id' => 'sheet-baru',
        ]);
    }

    public function test_source_occurrence_keeps_the_importing_branch_when_the_contact_belongs_to_another_branch(): void
    {
        $palaganId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $soloId = \DB::table('branches')->insertGetId(['name' => 'Solo']);
        $palaganCs = $this->user('cs', ['branch_id' => $palaganId, 'name' => 'CS Palagan']);
        $soloCs = $this->user('cs', ['branch_id' => $soloId, 'name' => 'CS Solo']);
        \DB::table('branches')->where('id', $palaganId)->update(['default_import_user_id' => $palaganCs->id]);
        \DB::table('branches')->where('id', $soloId)->update(['default_import_user_id' => $soloCs->id]);
        $row = [
            'source_row_no' => '1',
            'source_date_raw' => '1 November 2026',
            'source_tab' => '1',
            'contact_raw' => '+62 851-7777-1880 Rini',
            'respond_time' => '0',
            'imported_cs_name' => 'CS Solo',
            'imported_keterangan' => 'Klik saja',
            'raw_kebutuhan' => 'Cincin nikah',
            'greeting' => 'Halo',
            'chat_time' => '10.38',
            'source_description' => 'Iklan',
            'campaign_description' => 'Bio',
            'imported_definition' => 'Cold',
        ];
        app(LeadImportService::class)->import([$row], null, 'sheet-solo', $soloId);
        $row['imported_cs_name'] = 'CS Palagan';
        app(LeadImportService::class)->import([$row], null, 'sheet-palagan', $palaganId);
        app(LeadImportService::class)->import([$row], null, 'sheet-palagan', $palaganId);

        $this->assertDatabaseHas('lead_source_occurrences', [
            'spreadsheet_id' => 'sheet-palagan',
            'source_branch_id' => $palaganId,
        ]);
        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771880',
            'source_branch_id' => $soloId,
            'imported_cs_name' => 'CS Solo',
        ]);
    }

    public function test_moving_a_row_inside_the_same_daily_tab_keeps_the_same_lead(): void
    {
        $row = [
            'source_row_no' => 'Whatsapp 1 #1',
            'source_date_raw' => '1 November 2026',
            'source_tab' => '1',
            'contact_raw' => '+62 851-7777-1778 Rini',
            'respond_time' => '0',
            'imported_cs_name' => 'Dila',
            'imported_keterangan' => 'Tanya-Tanya',
            'raw_kebutuhan' => 'Cincin nikah',
            'greeting' => 'Halo',
            'chat_time' => '10.38',
            'source_description' => 'Iklan',
            'campaign_description' => 'Bio',
            'imported_definition' => 'Warm',
        ];
        app(LeadImportService::class)->import([$row], null, 'sheet-utama');

        $row['source_row_no'] = 'Whatsapp 2 #1';
        $row['greeting'] = 'Halo, saya ingin konsultasi cincin.';
        $summary = app(LeadImportService::class)->import([$row], null, 'sheet-utama');

        $this->assertSame(1, $summary['enriched']);
        $this->assertSame(0, $summary['resurfaced']);
        $this->assertDatabaseCount('leads', 1);
        $this->assertDatabaseCount('lead_source_occurrences', 2);
        $this->assertDatabaseMissing('lead_activity', ['action' => 'Lead muncul kembali dari Google Sheets']);
    }

    public function test_import_from_a_branch_assigns_the_matching_source_cs_instead_of_the_fallback(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Yogyakarta']);
        $sourceCs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Yogyakarta 1']);
        $fallbackCs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Yogyakarta 2']);
        \DB::table('branches')->where('id', $branchId)->update(['default_import_user_id' => $fallbackCs->id]);
        $rows = [[
            'source_row_no' => '1',
            'source_date_raw' => '1 November 2026',
            'source_tab' => '1',
            'contact_raw' => '+62 851-7777-1888 Rini',
            'respond_time' => '0',
            'imported_cs_name' => 'CS Yogyakarta 1',
            'imported_keterangan' => 'tanya-tanya',
            'raw_kebutuhan' => 'cincin nikah',
            'greeting' => 'Halo',
            'chat_time' => '10.38',
            'source_description' => 'Iklan',
            'campaign_description' => 'Bio',
            'imported_definition' => 'Warm',
        ]];

        app(LeadImportService::class)->import($rows, null, 'sheet-yogyakarta', $branchId);

        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771888',
            'source_branch_id' => $branchId,
            'assigned_user_id' => $sourceCs->id,
            'owner_resolution' => 'source_matched',
        ]);
    }

    public function test_import_from_a_branch_waits_for_an_account_when_source_cs_is_not_registered(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Yogyakarta']);
        $fallbackCs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Yogyakarta']);
        \DB::table('branches')->where('id', $branchId)->update(['default_import_user_id' => $fallbackCs->id]);
        $row = [
            'source_row_no' => '1', 'source_date_raw' => '1 November 2026', 'source_tab' => '1',
            'contact_raw' => '+62 851-7777-1889 Rini', 'respond_time' => '0', 'imported_cs_name' => 'CS Baru',
            'imported_keterangan' => 'tanya-tanya', 'raw_kebutuhan' => 'cincin nikah', 'greeting' => 'Halo',
            'chat_time' => '10.38', 'source_description' => 'Iklan', 'campaign_description' => 'Bio', 'imported_definition' => 'Warm',
        ];

        $summary = app(LeadImportService::class)->import([$row], null, 'sheet-yogyakarta', $branchId);

        $this->assertSame(1, $summary['awaiting_account']);
        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771889',
            'assigned_user_id' => null,
            'owner_resolution' => 'awaiting_account',
            'imported_cs_name' => 'CS Baru',
        ]);
        $this->assertDatabaseMissing('lead_collaborators', ['user_id' => $fallbackCs->id]);
    }

    public function test_import_with_a_source_cs_name_does_not_require_a_fallback_account(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Yogyakarta']);
        $row = [
            'source_row_no' => '1', 'source_date_raw' => '1 November 2026', 'source_tab' => '1',
            'contact_raw' => '+62 851-7777-1891 Rini', 'respond_time' => '0', 'imported_cs_name' => 'CS Baru',
            'imported_keterangan' => 'tanya-tanya', 'raw_kebutuhan' => 'cincin nikah', 'greeting' => 'Halo',
            'chat_time' => '10.38', 'source_description' => 'Iklan', 'campaign_description' => 'Bio', 'imported_definition' => 'Warm',
        ];

        $summary = app(LeadImportService::class)->import([$row], null, 'sheet-yogyakarta', $branchId);

        $this->assertSame(1, $summary['awaiting_account']);
        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771891',
            'assigned_user_id' => null,
            'owner_resolution' => 'awaiting_account',
        ]);
    }

    public function test_import_matches_a_configured_source_cs_alias(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Yogyakarta']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Yogyakarta']);
        \DB::table('cs_source_name_aliases')->insert([
            'branch_id' => $branchId,
            'user_id' => $cs->id,
            'source_name' => 'Yogyakarta 1',
            'source_name_key' => 'yogyakarta 1',
            'created_at' => now(),
        ]);
        $row = [
            'source_row_no' => '1', 'source_date_raw' => '1 November 2026', 'source_tab' => '1',
            'contact_raw' => '+62 851-7777-1892 Rini', 'respond_time' => '0', 'imported_cs_name' => 'Yogyakarta 1',
            'imported_keterangan' => 'tanya-tanya', 'raw_kebutuhan' => 'cincin nikah', 'greeting' => 'Halo',
            'chat_time' => '10.38', 'source_description' => 'Iklan', 'campaign_description' => 'Bio', 'imported_definition' => 'Warm',
        ];

        app(LeadImportService::class)->import([$row], null, 'sheet-yogyakarta', $branchId);

        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771892',
            'assigned_user_id' => $cs->id,
            'owner_resolution' => 'source_matched',
        ]);
    }

    public function test_admin_can_link_awaiting_source_leads_to_a_matching_cs_account_without_changing_collaborators(): void
    {
        $admin = $this->user('admin');
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Yogyakarta']);
        $cs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Baru']);
        $helper = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Pendamping']);
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285177771890', 'contact_key' => 'phone:6285177771890', 'source_branch_id' => $branchId,
            'imported_cs_name' => 'CS Baru', 'owner_resolution' => 'awaiting_account', 'created_at' => now(), 'updated_at' => now(),
        ]);
        \DB::table('lead_collaborators')->insert(['lead_id' => $leadId, 'user_id' => $helper->id, 'added_at' => now()]);

        $this->actingAs($admin)->post("/accounts/{$cs->id}/link-awaiting-leads")->assertRedirect();

        $this->assertDatabaseHas('leads', ['id' => $leadId, 'assigned_user_id' => $cs->id, 'owner_resolution' => 'source_matched']);
        $this->assertDatabaseHas('lead_collaborators', ['lead_id' => $leadId, 'user_id' => $helper->id, 'removed_at' => null]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'action' => 'CS utama dihubungkan dari Nama CS sumber']);
    }

    public function test_admin_can_reconcile_a_historical_lead_without_changing_its_collaborators(): void
    {
        $admin = $this->user('admin');
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Yogyakarta']);
        $targetCs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Baru']);
        $previousCs = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Lama']);
        $helper = $this->user('cs', ['branch_id' => $branchId, 'name' => 'CS Pendamping']);
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285177771893', 'contact_key' => 'phone:6285177771893', 'source_branch_id' => $branchId,
            'assigned_user_id' => $previousCs->id, 'imported_cs_name' => 'CS Baru', 'owner_resolution' => 'manual', 'created_at' => now(), 'updated_at' => now(),
        ]);
        \DB::table('lead_collaborators')->insert(['lead_id' => $leadId, 'user_id' => $helper->id, 'added_at' => now()]);

        $this->actingAs($admin)->post("/accounts/{$targetCs->id}/reconcile-source-leads")->assertRedirect();

        $this->assertDatabaseHas('leads', ['id' => $leadId, 'assigned_user_id' => $targetCs->id, 'owner_resolution' => 'source_matched']);
        $this->assertDatabaseHas('lead_collaborators', ['lead_id' => $leadId, 'user_id' => $helper->id, 'removed_at' => null]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'action' => 'CS utama direkonsiliasi dari Nama CS sumber']);
    }

    public function test_same_contact_from_a_different_branch_is_flagged_without_changing_its_owner(): void
    {
        $yogyakarta = \DB::table('branches')->insertGetId(['name' => 'Yogyakarta']);
        $solo = \DB::table('branches')->insertGetId(['name' => 'Solo']);
        $yogyakartaCs = $this->user('cs', ['branch_id' => $yogyakarta, 'name' => 'CS Yogyakarta']);
        $soloCs = $this->user('cs', ['branch_id' => $solo, 'name' => 'CS Solo']);
        \DB::table('branches')->where('id', $yogyakarta)->update(['default_import_user_id' => $yogyakartaCs->id]);
        \DB::table('branches')->where('id', $solo)->update(['default_import_user_id' => $soloCs->id]);
        $row = [
            'source_row_no' => '1',
            'source_date_raw' => '1 November 2026',
            'source_tab' => '1',
            'contact_raw' => '+62 851-7777-1998 Rini',
            'respond_time' => '0',
            'imported_cs_name' => '',
            'imported_keterangan' => 'tanya-tanya',
            'raw_kebutuhan' => 'cincin nikah',
            'greeting' => 'Halo',
            'chat_time' => '10.38',
            'source_description' => 'Iklan',
            'campaign_description' => 'Bio',
            'imported_definition' => 'Warm',
        ];

        app(LeadImportService::class)->import([$row], null, 'sheet-yogyakarta', $yogyakarta);
        $row['source_tab'] = '2';
        $row['source_date_raw'] = '2 November 2026';
        $summary = app(LeadImportService::class)->import([$row], null, 'sheet-solo', $solo);

        $this->assertSame(1, $summary['resurfaced']);
        $this->assertSame(1, $summary['needs_review']);
        $this->assertDatabaseHas('leads', [
            'contact_key' => 'phone:6285177771998',
            'assigned_user_id' => $yogyakartaCs->id,
            'source_branch_id' => $yogyakarta,
            'source_conflict_branch_id' => $solo,
        ]);
        $this->assertDatabaseHas('lead_activity', ['action' => 'Konflik sumber cabang']);
    }

    public function test_admin_can_filter_unassigned_leads_by_their_source_branch(): void
    {
        $admin = $this->user('admin');
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Yogyakarta']);
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285177771887',
            'contact_key' => 'phone:6285177771887',
            'source_branch_id' => $branchId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)->get("/leads?branch={$branchId}")
            ->assertInertia(fn (Assert $page) => $page
                ->where('leads.data.0.id', $leadId)
                ->where('leads.data.0.branch_name', 'Yogyakarta'),
            );
    }

    public function test_admin_branch_filter_uses_source_branch_for_assigned_leads(): void
    {
        $admin = $this->user('admin');
        $palaganId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $bandungId = \DB::table('branches')->insertGetId(['name' => 'Bandung']);
        $bandungCs = $this->user('cs', ['branch_id' => $bandungId]);
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $bandungCs->id,
            'source_branch_id' => $palaganId,
            'contact_raw' => '+6285177771888',
            'contact_key' => 'phone:6285177771888',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)->get("/leads?branch={$palaganId}")
            ->assertInertia(fn (Assert $page) => $page
                ->where('leads.data.0.id', $leadId),
            );
        $this->actingAs($admin)->get("/leads?branch={$bandungId}")
            ->assertInertia(fn (Assert $page) => $page
                ->where('leads.data', []),
            );
    }

    public function test_admin_can_filter_leads_without_a_source_branch(): void
    {
        $admin = $this->user('admin');
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285177771889',
            'contact_key' => 'phone:6285177771889',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)->get('/leads?source_branch_missing=1')
            ->assertInertia(fn (Assert $page) => $page
                ->where('leads.data.0.id', $leadId)
                ->where('filters.source_branch_missing', '1'),
            );
    }

    public function test_inline_lead_update_can_schedule_the_next_follow_up(): void
    {
        $admin = $this->user('admin');
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285100000995',
            'contact_key' => 'phone:6285100000995',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)->from('/leads')->patch("/leads/{$leadId}", [
            'inline' => true,
            'next_follow_up_at' => '2026-12-25T10:00',
        ])->assertRedirect('/leads');

        $this->assertDatabaseHas('leads', [
            'id' => $leadId,
            'next_follow_up_at' => '2026-12-25 10:00:00',
        ]);
    }

    public function test_cs_cannot_update_another_cs_lead_from_inline_workspace(): void
    {
        $owner = $this->user('cs');
        $viewer = $this->user('cs');
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $owner->id,
            'contact_raw' => '+6285100000996',
            'contact_key' => 'phone:6285100000996',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($viewer)->from('/leads')->patch("/leads/{$leadId}", [
            'inline' => true,
            'milestones' => ['asked'],
        ])->assertNotFound();
    }

    public function test_stage_changes_are_recorded_as_transitions(): void
    {
        $admin = $this->user('admin');
        app(LeadImportService::class)->import([['source_row_no' => '1', 'source_date_raw' => '2026-12-01', 'source_tab' => null, 'contact_raw' => '+6285400000101', 'imported_keterangan' => 'tanya harga']], null);
        $leadId = (int) \DB::table('leads')->where('contact_key', 'phone:6285400000101')->value('id');
        $transitions = fn (): array => \DB::table('lead_stage_transitions')->where('lead_id', $leadId)->orderBy('id')
            ->get(['is_entry', 'from_stage', 'to_stage', 'changed_by'])->map(fn ($row) => [(bool) $row->is_entry, $row->from_stage, $row->to_stage, $row->changed_by === null ? null : (int) $row->changed_by])->all();

        $this->actingAs($admin)->patch("/leads/{$leadId}", ['milestones' => ['asked', 'offline']])->assertRedirect();
        $this->actingAs($admin)->patch("/leads/{$leadId}", ['milestones' => ['asked', 'offline'], 'keterangan' => 'Datang Sabtu'])->assertRedirect();
        $this->travel(6)->minutes();
        $this->actingAs($admin)->patch("/leads/{$leadId}", ['milestones' => []])->assertRedirect();

        $this->assertSame([
            [true, null, 'asked', null],
            [false, 'asked', 'offline', $admin->id],
            [false, 'offline', null, $admin->id],
        ], $transitions());
    }

    public function test_quick_stage_corrections_by_the_same_person_merge_into_one_move(): void
    {
        $admin = $this->user('admin');
        $otherAdmin = $this->user('admin');
        app(LeadImportService::class)->import([['source_row_no' => '1', 'source_date_raw' => '2026-12-01', 'source_tab' => null, 'contact_raw' => '+6285400000102', 'imported_keterangan' => 'tanya harga']], null);
        $leadId = (int) \DB::table('leads')->where('contact_key', 'phone:6285400000102')->value('id');
        $moves = fn (): array => \DB::table('lead_stage_transitions')->where('lead_id', $leadId)->where('is_entry', false)->orderBy('id')
            ->get(['from_stage', 'to_stage', 'changed_by', 'source'])->map(fn ($row) => [$row->from_stage, $row->to_stage, (int) $row->changed_by, $row->source])->all();
        $patch = fn ($user, array $milestones) => $this->actingAs($user)->patch("/leads/{$leadId}", ['milestones' => $milestones])->assertRedirect();

        $patch($admin, ['asked', 'price_list']);
        $this->travel(20)->seconds();
        $patch($admin, ['asked']);
        $this->assertSame([], $moves(), 'A correction back to the starting stage leaves no move.');

        $patch($admin, ['clicked']);
        $this->travel(4)->minutes();
        $patch($admin, ['clicked', 'offline']);
        $this->travel(1)->minutes();
        $patch($otherAdmin, []);
        $this->travel(6)->minutes();
        $patch($otherAdmin, ['asked']);

        $this->assertSame([
            ['asked', 'offline', $admin->id, 'live'],
            ['offline', null, $otherAdmin->id, 'live'],
            [null, 'asked', $otherAdmin->id, 'live'],
        ], $moves());
    }

    public function test_stage_transitions_are_backfilled_from_history_before_live_recording(): void
    {
        $cs = $this->user('cs');
        $admin = $this->user('admin');
        $lead = function (string $key, ?string $stage, array $milestones, array $activities): int {
            $leadId = \DB::table('leads')->insertGetId(['contact_raw' => $key, 'contact_key' => "contact:{$key}", 'current_stage' => $stage, 'created_at' => '2026-12-01 08:00:00', 'updated_at' => now()]);
            foreach ($milestones as $milestone => $active) {
                \DB::table('lead_milestones')->insert(['lead_id' => $leadId, 'milestone' => $milestone, 'is_active' => $active, 'marked_at' => now()]);
            }
            foreach ($activities as [$at, $actor, $action, $detail]) {
                \DB::table('lead_activity')->insert(['lead_id' => $leadId, 'actor_id' => $actor, 'action' => $action, 'detail' => $detail, 'created_at' => $at]);
            }

            return $leadId;
        };
        $corrected = $lead('koreksi', 'clicked', ['clicked' => true, 'asked' => false, 'price_list' => false], [
            ['2026-12-03 11:04:25', null, 'Diimpor dari tab harian', 'Sumber: tab 3 Des.'],
            ['2026-12-03 16:48:36', $cs->id, 'Lead diperbarui', 'Tanya-Tanya diaktifkan; Status kerja diperbarui'],
            ['2026-12-03 16:48:40', $cs->id, 'Lead diperbarui', 'Sampai Pricelist diaktifkan; Status kerja diperbarui'],
            ['2026-12-03 16:48:45', $cs->id, 'Lead diperbarui', 'Sampai Pricelist dihapus; Status kerja diperbarui'],
            ['2026-12-03 16:48:47', $cs->id, 'Lead diperbarui', 'Tanya-Tanya dihapus; Status kerja diperbarui'],
        ]);
        $moved = $lead('pindah', 'offline', ['clicked' => true, 'asked' => false, 'price_list' => true, 'offline' => true], [
            ['2026-12-05 10:00:00', null, 'Diimpor dari tab harian', 'Sumber: tab 5 Des.'],
            ['2026-12-05 10:30:00', null, 'Data sumber diperbarui dari Google Sheets', 'Keterangan diperbarui'],
            ['2026-12-05 11:00:00', $admin->id, 'Lead diperbarui', 'Keterangan diperbarui; Klik saja diaktifkan; Status kerja diperbarui'],
            ['2026-12-06 09:00:00', $cs->id, 'Hasil akhir lead diperbarui', 'Hasil akhir: Closing; Tanya-Tanya diaktifkan; Status kerja diperbarui'],
            ['2026-12-06 09:02:00', $cs->id, 'Lead diperbarui', 'Tanya-Tanya dihapus; Sampai Pricelist diaktifkan; Status kerja diperbarui'],
            ['2026-12-06 09:03:00', $cs->id, 'Lead diperbarui', 'Tanya-Tanya diaktifkan'],
            ['2026-12-06 09:03:30', $cs->id, 'Lead diperbarui', 'Tanya-Tanya dihapus'],
            ['2026-12-21 14:29:33', $cs->id, 'Lead diperbarui', 'Datang Offline diaktifkan; Status kerja diperbarui'],
        ]);
        \DB::table('lead_stage_transitions')->insert(['lead_id' => $moved, 'is_entry' => false, 'from_stage' => 'price_list', 'to_stage' => 'offline', 'changed_by' => $cs->id, 'changed_at' => '2026-12-21 14:29:33']);
        $broken = $lead('rusak', 'clicked', ['clicked' => true], [
            ['2026-12-07 10:00:00', null, 'Diimpor dari tab harian', ''],
            ['2026-12-08 10:00:00', $cs->id, 'Lead diperbarui', 'Klik saja dihapus; Status kerja diperbarui'],
        ]);
        $recent = $lead('baru', 'asked', ['asked' => true], [['2026-12-21 15:00:00', null, 'Diimpor dari tab harian', '']]);
        \DB::table('lead_stage_transitions')->insert(['lead_id' => $recent, 'is_entry' => true, 'to_stage' => 'asked', 'changed_at' => '2026-12-21 15:00:00']);
        $rows = fn (int $leadId): array => \DB::table('lead_stage_transitions')->where('lead_id', $leadId)->orderBy('changed_at')->orderBy('id')
            ->get(['is_entry', 'from_stage', 'to_stage', 'changed_by', 'changed_at', 'source'])
            ->map(fn ($row) => [(bool) $row->is_entry, $row->from_stage, $row->to_stage, $row->changed_by === null ? null : (int) $row->changed_by, Carbon::parse($row->changed_at)->format('Y-m-d H:i:s'), $row->source])->all();

        $this->assertSame(0, \Artisan::call('leads:backfill-stage-transitions'));
        $dryRun = \Artisan::output();
        $this->assertStringContainsString('Uji coba', $dryRun);
        $this->assertStringContainsString('Baris Masuk langsung: 2', $dryRun);
        $this->assertStringContainsString('Cold → Warm: 1', $dryRun);
        $this->assertStringContainsString("Lead #{$broken}", $dryRun);
        $this->assertSame(0, \DB::table('lead_stage_transitions')->where('source', 'history')->count());

        $this->assertSame(0, \Artisan::call('leads:backfill-stage-transitions', ['--apply' => true]));
        $this->assertSame([[true, null, 'clicked', null, '2026-12-03 11:04:25', 'history']], $rows($corrected));
        $this->assertSame([
            [true, null, null, null, '2026-12-05 10:00:00', 'history'],
            [false, null, 'clicked', $admin->id, '2026-12-05 11:00:00', 'history'],
            [false, 'clicked', 'price_list', $cs->id, '2026-12-06 09:02:00', 'history'],
            [false, 'price_list', 'offline', $cs->id, '2026-12-21 14:29:33', 'live'],
        ], $rows($moved));
        $this->assertSame([], $rows($broken));
        $this->assertSame([[true, null, 'asked', null, '2026-12-21 15:00:00', 'live']], $rows($recent));

        $this->assertSame(1, \Artisan::call('leads:backfill-stage-transitions', ['--apply' => true]));
        $this->assertSame(4, \DB::table('lead_stage_transitions')->where('source', 'history')->count());
    }

    public function test_current_stage_follows_the_highest_milestone(): void
    {
        $admin = $this->user('admin');
        $firstLead = \DB::table('leads')->insertGetId(['contact_raw' => '+6285400000001', 'contact_key' => 'phone:6285400000001', 'created_at' => now(), 'updated_at' => now()]);

        $this->actingAs($admin)->patch("/leads/{$firstLead}", [
            'milestones' => ['clicked', 'price_list', 'closing_repeat'],
            'next_follow_up_at' => '2026-11-12T09:30',
        ])->assertRedirect("/leads/{$firstLead}");

        $this->assertDatabaseHas('leads', [
            'id' => $firstLead,
            'current_stage' => 'closing_repeat',
            'next_follow_up_at' => '2026-11-12 09:30:00',
        ]);
    }

    public function test_incomplete_qualification_queue_matches_dashboard_priority(): void
    {
        $admin = $this->user('admin');
        $incompleteLead = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285500000001',
            'contact_key' => 'phone:6285500000001',
            'intent_buying' => 'Nikahan',
            'budget' => '10 juta',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \DB::table('leads')->insert([
            'contact_raw' => '+6285500000002',
            'contact_key' => 'phone:6285500000002',
            'intent_buying' => 'Nikahan',
            'usage_date' => '2026-12-12',
            'budget' => '10 juta',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)->get('/leads?queue=needs_qualification')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Leads/Index')
                ->where('leads.total', 1)
                ->where('leads.data.0.id', $incompleteLead),
            );
    }

    public function test_cs_can_open_its_dashboard_priority_queues(): void
    {
        $cs = $this->user('cs');
        $priorityLead = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $cs->id,
            'contact_raw' => '+6285500000003',
            'contact_key' => 'phone:6285500000003',
            'intent_buying' => 'Nikahan',
            'budget' => '10 juta',
            'next_follow_up_at' => now()->subMinute(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \DB::table('leads')->insert([
            'assigned_user_id' => $cs->id,
            'contact_raw' => '+6285500000004',
            'contact_key' => 'phone:6285500000004',
            'intent_buying' => 'Nikahan',
            'usage_date' => '2026-12-12',
            'budget' => '10 juta',
            'next_follow_up_at' => now()->addDay(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($cs)->get('/leads?queue=needs_qualification')
            ->assertInertia(fn (Assert $page) => $page
                ->where('leads.total', 1)
                ->where('leads.data.0.id', $priorityLead),
            );
        $this->actingAs($cs)->get('/leads?queue=follow_up_due')
            ->assertInertia(fn (Assert $page) => $page
                ->where('leads.total', 1)
                ->where('leads.data.0.id', $priorityLead),
            );
    }

    public function test_cs_cannot_manage_archives_even_for_their_own_leads(): void
    {
        $cs = $this->user('cs');
        $active = \DB::table('leads')->insertGetId(['assigned_user_id' => $cs->id, 'contact_raw' => 'active']);
        $archived = \DB::table('leads')->insertGetId(['assigned_user_id' => $cs->id, 'contact_raw' => 'archived', 'archived_at' => now()]);

        $this->actingAs($cs)->patch("/leads/{$active}/archive")->assertForbidden();
        $this->actingAs($cs)->post('/leads/archive', ['lead_ids' => [$active]])->assertForbidden();
        $this->actingAs($cs)->patch("/leads/{$archived}/restore")->assertForbidden();
        $this->actingAs($cs)->post('/leads/restore', ['lead_ids' => [$archived]])->assertForbidden();
        $this->actingAs($cs)->delete("/leads/{$archived}")->assertForbidden();
        $this->actingAs($cs)->delete('/leads', ['lead_ids' => [$archived]])->assertForbidden();
        $this->actingAs($cs)->get('/leads?archived=1')->assertForbidden();
        $this->actingAs($cs)->get("/leads/{$archived}")->assertNotFound();
        $this->actingAs($cs)->get("/leads/{$archived}/history-preview")->assertNotFound();
        $this->assertDatabaseHas('leads', ['id' => $active, 'archived_at' => null]);
        $this->assertDatabaseHas('leads', ['id' => $archived]);
    }

    public function test_admin_can_manage_selected_lead_archive_and_delete(): void
    {
        $admin = $this->user('admin');
        $lead = \DB::table('leads')->insertGetId(['contact_raw' => '081234567890']);
        $this->actingAs($admin)->post('/leads/archive', ['lead_ids' => [$lead]])->assertRedirect();
        $this->assertNotNull(\DB::table('leads')->where('id', $lead)->value('archived_at'));
        $this->actingAs($admin)->post('/leads/restore', ['lead_ids' => [$lead]])->assertRedirect();
        $this->assertDatabaseHas('leads', ['id' => $lead, 'archived_at' => null]);
        $this->actingAs($admin)->post('/leads/archive', ['lead_ids' => [$lead]])->assertRedirect();
        $this->actingAs($admin)->delete('/leads', ['lead_ids' => [$lead]])->assertRedirect();
        $this->assertDatabaseMissing('leads', ['id' => $lead]);
    }

    public function test_admin_can_archive_a_lead_without_removing_its_history(): void
    {
        $admin = $this->user('admin');
        $leadId = \DB::table('leads')->insertGetId(['contact_raw' => '+6285300000000', 'contact_key' => 'phone:6285300000000', 'created_at' => now(), 'updated_at' => now()]);
        \DB::table('lead_activity')->insert(['lead_id' => $leadId, 'action' => 'Riwayat awal', 'created_at' => now()]);

        $this->actingAs($admin)->patch("/leads/{$leadId}/archive")->assertRedirect('/leads');

        $this->assertDatabaseMissing('leads', ['id' => $leadId, 'archived_at' => null]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'action' => 'Riwayat awal']);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'action' => 'Lead diarsipkan']);
    }

    public function test_lead_history_can_load_older_entries(): void
    {
        $admin = $this->user('admin');
        $leadId = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285300000001',
            'contact_key' => 'phone:6285300000001',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        foreach (range(1, 31) as $number) {
            \DB::table('lead_activity')->insert([
                'lead_id' => $leadId,
                'action' => "Riwayat {$number}",
                'created_at' => now(),
            ]);
        }

        $this->actingAs($admin)
            ->get("/leads/{$leadId}?history_page=2")
            ->assertInertia(fn (Assert $page) => $page
                ->component('Leads/Show')
                ->where('history.current_page', 2)
                ->where('history.total', 31),
            );
    }

    public function test_legacy_collaborator_can_update_and_cannot_be_removed_through_retired_endpoint(): void
    {
        $admin = $this->user('admin');
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $owner = $this->user('cs', ['branch_id' => $branchId]);
        $collaborator = $this->user('cs', ['branch_id' => $branchId]);
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $owner->id,
            'source_branch_id' => $branchId,
            'contact_raw' => '+6285100000011',
            'contact_key' => 'phone:6285100000011',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \DB::table('lead_collaborators')->insert(['lead_id' => $leadId, 'user_id' => $collaborator->id, 'added_at' => now()]);
        $this->assertDatabaseHas('lead_collaborators', ['lead_id' => $leadId, 'user_id' => $collaborator->id, 'removed_at' => null]);

        $this->actingAs($collaborator)
            ->patch("/leads/{$leadId}", ['inline' => true, 'keterangan' => 'Follow-up oleh CS pendamping'])
            ->assertRedirect();
        $this->assertDatabaseHas('leads', ['id' => $leadId, 'keterangan' => 'Follow-up oleh CS pendamping']);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'actor_id' => $collaborator->id]);

        $this->actingAs($admin)
            ->patch("/leads/{$leadId}/collaborators", ['user_ids' => []])
            ->assertStatus(410);
        $this->assertDatabaseHas('lead_collaborators', ['lead_id' => $leadId, 'user_id' => $collaborator->id, 'removed_at' => null]);
        $this->actingAs($collaborator)->get("/leads/{$leadId}")->assertInertia(
            fn (Assert $page) => $page
                ->component('Leads/Show')
                ->where('handlingRole', 'collaborator'),
        );
        $this->actingAs($collaborator)->patch("/leads/{$leadId}/archive")->assertForbidden();
        $this->assertNull(\DB::table('leads')->where('id', $leadId)->value('archived_at'));
    }

    public function test_only_admin_can_mark_a_lead_as_taken_over_by_crm(): void
    {
        $admin = $this->user('admin');
        $cs = $this->user('cs');
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $cs->id,
            'contact_raw' => '+6285100000012',
            'contact_key' => 'phone:6285100000012',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($cs)
            ->patch("/leads/{$leadId}", ['inline' => true, 'crm_taken_over' => true])
            ->assertForbidden();
        $this->assertDatabaseHas('leads', ['id' => $leadId, 'crm_taken_over_at' => null]);

        $this->actingAs($admin)
            ->patch("/leads/{$leadId}", ['crm_taken_over' => true])
            ->assertRedirect("/leads/{$leadId}");
        $this->assertDatabaseMissing('leads', ['id' => $leadId, 'crm_taken_over_at' => null]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'action' => 'Lead diperbarui']);
    }

    public function test_overdue_lead_without_newer_activity_is_marked_for_crm(): void
    {
        $overdueLead = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285100000013',
            'contact_key' => 'phone:6285100000013',
            'next_follow_up_at' => now()->subMinute(),
            'created_at' => now()->subHours(2),
            'updated_at' => now()->subHours(2),
        ]);
        $activeLead = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285100000014',
            'contact_key' => 'phone:6285100000014',
            'next_follow_up_at' => now()->subMinute(),
            'created_at' => now()->subHours(2),
            'updated_at' => now(),
        ]);
        $unscheduledLead = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285100000017',
            'contact_key' => 'phone:6285100000017',
            'created_at' => now()->subHours(2),
            'updated_at' => now()->subHours(2),
        ]);
        $closedLead = \DB::table('leads')->insertGetId([
            'contact_raw' => '+6285100000018',
            'contact_key' => 'phone:6285100000018',
            'outcome' => 'loss',
            'outcome_factor' => 'ghosting',
            'next_follow_up_at' => now()->subMinute(),
            'created_at' => now()->subHours(2),
            'updated_at' => now()->subHours(2),
        ]);
        \DB::table('lead_activity')->insert([
            'lead_id' => $activeLead,
            'action' => 'Lead diperbarui',
            'created_at' => now(),
        ]);

        Artisan::call('leads:mark-overdue-crm');

        $this->assertDatabaseMissing('leads', ['id' => $overdueLead, 'crm_taken_over_at' => null]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $overdueLead, 'action' => 'Lead ditandai CRM otomatis']);
        $this->assertDatabaseHas('leads', ['id' => $activeLead, 'crm_taken_over_at' => null]);
        $this->assertDatabaseHas('leads', ['id' => $unscheduledLead, 'crm_taken_over_at' => null]);
        $this->assertDatabaseHas('leads', ['id' => $closedLead, 'crm_taken_over_at' => null]);
    }

    public function test_admin_cannot_add_collaborators_through_retired_bulk_endpoint(): void
    {
        $admin = $this->user('admin');
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $owner = $this->user('cs', ['branch_id' => $branchId]);
        $collaborator = $this->user('cs', ['branch_id' => $branchId]);
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $owner->id,
            'source_branch_id' => $branchId,
            'contact_raw' => '+6285100000015',
            'contact_key' => 'phone:6285100000015',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post('/leads/collaborators', ['lead_ids' => [$leadId], 'user_id' => $collaborator->id])
            ->assertStatus(410);

        $this->assertDatabaseMissing('lead_collaborators', ['lead_id' => $leadId, 'user_id' => $collaborator->id]);
    }

    public function test_cs_can_see_leads_from_its_branch_but_not_other_branches(): void
    {
        $palaganId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $bandungId = \DB::table('branches')->insertGetId(['name' => 'Bandung']);
        $primary = $this->user('cs', ['branch_id' => $palaganId]);
        $backup = $this->user('cs', ['branch_id' => $palaganId]);
        $otherBranchCs = $this->user('cs', ['branch_id' => $bandungId]);

        \DB::table('leads')->insert([
            [
                'name' => 'Lead Palagan',
                'assigned_user_id' => $primary->id,
                'source_branch_id' => $palaganId,
                'contact_raw' => '+6285100000021',
                'contact_key' => 'phone:6285100000021',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lead Bandung',
                'assigned_user_id' => $otherBranchCs->id,
                'source_branch_id' => $bandungId,
                'contact_raw' => '+6285100000022',
                'contact_key' => 'phone:6285100000022',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->actingAs($backup)->get('/leads')->assertInertia(
            fn (Assert $page) => $page
                ->component('Leads/Index')
                ->has('leads.data', 1)
                ->where('leads.data.0.name', 'Lead Palagan')
                ->where('leads.data.0.handling_role', 'team'),
        );
    }

    public function test_cs_can_see_a_lead_waiting_for_its_source_account(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branchId]);
        \DB::table('leads')->insert([
            'name' => 'Lead menunggu akun',
            'source_branch_id' => $branchId,
            'owner_resolution' => 'awaiting_account',
            'imported_cs_name' => 'CS Baru',
            'contact_raw' => '+6285100000025',
            'contact_key' => 'phone:6285100000025',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($cs)->get('/leads')->assertInertia(
            fn (Assert $page) => $page
                ->component('Leads/Index')
                ->has('leads.data', 1)
                ->where('leads.data.0.imported_cs_name', 'CS Baru'),
        );
    }

    public function test_branches_show_only_the_configured_service_account_email(): void
    {
        $admin = $this->user('admin');
        $path = tempnam(sys_get_temp_dir(), 'kgj-credentials-');
        $this->assertNotFalse($path);
        try {
            file_put_contents($path, json_encode(['client_email' => 'sync@example.test', 'private_key' => 'secret-test-key'], JSON_THROW_ON_ERROR));
            config(['leads.google_sheets.credentials_path' => $path]);
            $this->actingAs($admin)->get('/branches')->assertInertia(fn (Assert $page) => $page->where('service_account_email', 'sync@example.test')->missing('private_key'));
            file_put_contents($path, '{invalid');
            $this->actingAs($admin)->get('/branches')->assertInertia(fn (Assert $page) => $page->where('service_account_email', null));
        } finally {
            unlink($path);
        }
    }

    public function test_source_cs_account_status_uses_active_branch_accounts_and_aliases(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $otherBranch = \DB::table('branches')->insertGetId(['name' => 'Solo']);
        $admin = $this->user('admin');
        $cs = $this->user('cs', ['name' => 'Linda', 'branch_id' => $branchId]);
        $this->user('cs', ['name' => 'Tidak Aktif', 'branch_id' => $branchId, 'active' => false]);
        $this->user('cs', ['name' => 'Cabang Lain', 'branch_id' => $otherBranch]);
        $this->user('cs', ['name' => 'Ganda', 'branch_id' => $branchId]);
        $this->user('cs', ['name' => 'Ganda', 'branch_id' => $branchId]);
        \DB::table('cs_source_name_aliases')->insert(['branch_id' => $branchId, 'user_id' => $cs->id, 'source_name' => 'Lindy', 'source_name_key' => 'lindy']);
        $id = \DB::table('leads')->insertGetId(['name' => 'Lead', 'source_branch_id' => $branchId, 'imported_cs_name' => 'Linda', 'owner_resolution' => 'manual', 'created_at' => now(), 'updated_at' => now()]);
        foreach ([' LINDA ' => 'matched', 'Lindy' => 'matched', 'Tidak Aktif' => 'missing', 'Cabang Lain' => 'missing', 'Ganda' => 'ambiguous', 'Baru' => 'missing', '' => null] as $name => $expected) {
            \DB::table('leads')->where('id', $id)->update(['imported_cs_name' => $name]);
            foreach ([$admin, $cs] as $viewer) {
                $this->actingAs($viewer)->get('/leads')->assertInertia(fn (Assert $page) => $page->where('leads.data.0.source_cs_account_status', $expected));
            }
        }
        \DB::table('leads')->where('id', $id)->update(['source_branch_id' => null, 'imported_cs_name' => 'Linda']);
        $this->actingAs($admin)->get('/leads')->assertInertia(fn (Assert $page) => $page->where('leads.data.0.source_cs_account_status', 'branch_missing'));
    }

    public function test_lead_source_account_status_distinguishes_import_history_pending_link_and_archive(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $admin = $this->user('admin');
        $cs = $this->user('cs', ['name' => 'Linda', 'branch_id' => $branchId]);
        $id = \DB::table('leads')->insertGetId(['source_branch_id' => $branchId, 'imported_cs_name' => 'Linda', 'owner_resolution' => 'awaiting_account', 'created_at' => now(), 'updated_at' => now()]);
        $this->actingAs($admin)->get('/leads')->assertInertia(fn (Assert $page) => $page->where('leads.data.0.source_cs_account_status', 'awaiting_link'));
        $this->assertDatabaseHas('leads', ['id' => $id, 'assigned_user_id' => null, 'owner_resolution' => 'awaiting_account']);
        \DB::table('leads')->where('id', $id)->update(['imported_cs_name' => '', 'owner_resolution' => 'manual', 'assigned_user_id' => $cs->id]);
        $this->actingAs($admin)->get('/leads')->assertInertia(fn (Assert $page) => $page->where('leads.data.0.source_cs_account_status', null));
        \DB::table('lead_activity')->insert(['lead_id' => $id, 'action' => 'Diimpor dari tab harian', 'created_at' => now()]);
        $this->actingAs($admin)->get('/leads')->assertInertia(fn (Assert $page) => $page->where('leads.data.0.source_cs_account_status', 'source_empty'));
        \DB::table('lead_activity')->insert(['lead_id' => $id, 'action' => 'Lead dibuat manual', 'created_at' => now()]);
        $this->actingAs($admin)->get('/leads')->assertInertia(fn (Assert $page) => $page->where('leads.data.0.source_cs_account_status', null));
        \DB::table('leads')->where('id', $id)->update(['imported_cs_name' => 'Tidak Ada', 'archived_at' => now()]);
        $this->actingAs($admin)->get('/leads?archived=1')->assertInertia(fn (Assert $page) => $page->where('leads.data.0.source_cs_account_status', null));
    }

    public function test_retired_assistance_endpoints_preserve_existing_collaborators(): void
    {
        $palaganId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $primary = $this->user('cs', ['name' => 'CS Utama', 'branch_id' => $palaganId]);
        $backup = $this->user('cs', ['name' => 'CS Pendamping', 'branch_id' => $palaganId]);
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $primary->id,
            'source_branch_id' => $palaganId,
            'contact_raw' => '+6285100000023',
            'contact_key' => 'phone:6285100000023',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($backup)
            ->post("/leads/{$leadId}/start-assisting")
            ->assertStatus(410);

        $this->assertDatabaseMissing('lead_collaborators', [
            'lead_id' => $leadId,
            'user_id' => $backup->id,
        ]);
        \DB::table('lead_collaborators')->insert(['lead_id' => $leadId, 'user_id' => $backup->id, 'added_at' => now()]);
        $this->actingAs($backup)
            ->delete("/leads/{$leadId}/stop-assisting")
            ->assertStatus(410);

        $this->assertDatabaseHas('lead_collaborators', [
            'lead_id' => $leadId,
            'user_id' => $backup->id,
            'removed_at' => null,
        ]);
    }

    public function test_cs_only_receives_cs_filter_options_from_its_own_branch(): void
    {
        $palaganId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $bandungId = \DB::table('branches')->insertGetId(['name' => 'Bandung']);
        $palaganCs = $this->user('cs', ['name' => 'CS Palagan', 'branch_id' => $palaganId]);
        $this->user('cs', ['name' => 'CS Bandung', 'branch_id' => $bandungId]);

        $this->actingAs($palaganCs)->get('/leads')->assertInertia(
            fn (Assert $page) => $page
                ->component('Leads/Index')
                ->has('csAccounts', 1)
                ->where('csAccounts.0.name', 'CS Palagan')
                ->where('csAccounts.0.branch_id', $palaganId),
        );
    }

    public function test_retired_assistance_endpoint_does_not_add_collaborators_across_branches(): void
    {
        $palaganId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $bandungId = \DB::table('branches')->insertGetId(['name' => 'Bandung']);
        $palaganCs = $this->user('cs', ['branch_id' => $palaganId]);
        $bandungCs = $this->user('cs', ['branch_id' => $bandungId]);
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $bandungCs->id,
            'source_branch_id' => $bandungId,
            'contact_raw' => '+6285100000024',
            'contact_key' => 'phone:6285100000024',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($palaganCs)
            ->post("/leads/{$leadId}/start-assisting")
            ->assertStatus(410);

        $this->assertDatabaseMissing('lead_collaborators', [
            'lead_id' => $leadId,
            'user_id' => $palaganCs->id,
        ]);
    }

    public function test_team_member_can_update_but_not_archive_a_branch_lead(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $primary = $this->user('cs', ['branch_id' => $branchId]);
        $teamMember = $this->user('cs', ['branch_id' => $branchId]);
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $primary->id,
            'source_branch_id' => $branchId,
            'contact_raw' => '+6285100000025',
            'contact_key' => 'phone:6285100000025',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($teamMember)
            ->patch("/leads/{$leadId}", ['inline' => true, 'keterangan' => 'Diperbarui tim cabang'])
            ->assertRedirect();
        $this->actingAs($teamMember)
            ->patch("/leads/{$leadId}/archive")
            ->assertForbidden();

        $this->assertDatabaseHas('leads', ['id' => $leadId, 'assigned_user_id' => $primary->id, 'keterangan' => 'Diperbarui tim cabang', 'archived_at' => null]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'actor_id' => $teamMember->id, 'action' => 'Lead diperbarui']);
    }

    public function test_team_filter_includes_legacy_collaborators_and_leads_without_an_owner(): void
    {
        $branchId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $owner = $this->user('cs', ['branch_id' => $branchId]);
        $member = $this->user('cs', ['branch_id' => $branchId]);
        $first = \DB::table('leads')->insertGetId(['assigned_user_id' => $owner->id, 'source_branch_id' => $branchId, 'contact_raw' => '081234567890']);
        \DB::table('leads')->insert(['source_branch_id' => $branchId, 'contact_raw' => '081234567891']);
        \DB::table('lead_collaborators')->insert(['lead_id' => $first, 'user_id' => $member->id, 'added_at' => now()]);
        $this->actingAs($member)->get('/leads?handling=team')->assertInertia(
            fn (Assert $page) => $page->component('Leads/Index')->has('leads.data', 2),
        );
    }

    public function test_cross_branch_legacy_collaboration_does_not_grant_access(): void
    {
        $a = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $b = \DB::table('branches')->insertGetId(['name' => 'Solo']);
        $cs = $this->user('cs', ['branch_id' => $a]);
        $leadId = \DB::table('leads')->insertGetId(['source_branch_id' => $b, 'contact_raw' => '081234567890']);
        $assignedId = \DB::table('leads')->insertGetId(['source_branch_id' => $b, 'assigned_user_id' => $cs->id, 'contact_raw' => '081234567899']);
        $unknownId = \DB::table('leads')->insertGetId(['contact_raw' => '081234567898']);
        \DB::table('lead_collaborators')->insert(['lead_id' => $leadId, 'user_id' => $cs->id, 'added_at' => now()]);
        \DB::table('lead_collaborators')->insert(['lead_id' => $unknownId, 'user_id' => $cs->id, 'added_at' => now()]);
        $this->actingAs($cs)->get('/leads')->assertInertia(fn (Assert $page) => $page->has('leads.data', 0));
        $this->actingAs($cs)->get("/leads/{$leadId}")->assertNotFound();
        $this->actingAs($cs)->patch("/leads/{$leadId}", ['inline' => true, 'keterangan' => 'lintas cabang'])->assertNotFound();
        $this->actingAs($cs)->patch("/leads/{$leadId}/archive")->assertForbidden();
        $this->actingAs($cs)->get("/leads/{$assignedId}")->assertNotFound();
        $this->actingAs($cs)->get("/leads/{$unknownId}")->assertNotFound();
        $this->assertDatabaseHas('lead_collaborators', ['lead_id' => $leadId, 'user_id' => $cs->id, 'removed_at' => null]);
    }

    public function test_old_collaborator_filter_is_normalized_to_team(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $cs = $this->user('cs', ['branch_id' => $branch]);
        \DB::table('leads')->insert(['source_branch_id' => $branch, 'contact_raw' => '081234567891']);
        $this->actingAs($cs)->get('/leads?handling=collaborator')->assertInertia(
            fn (Assert $page) => $page->where('filters.handling', 'team')->has('leads.data', 1),
        );
    }

    public function test_cs_filter_matches_source_name_and_alias_not_legacy_collaboration(): void
    {
        $branch = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $other = $this->user('cs', ['branch_id' => $branch, 'name' => 'Nanda']);
        $cs = $this->user('cs', ['branch_id' => $branch, 'name' => 'Dilla']);
        \DB::table('cs_source_name_aliases')->insert(['branch_id' => $branch, 'user_id' => $cs->id, 'source_name' => 'Dil', 'source_name_key' => 'dil']);
        $wrong = \DB::table('leads')->insertGetId(['source_branch_id' => $branch, 'assigned_user_id' => $other->id, 'imported_cs_name' => 'Nanda', 'contact_raw' => '081234567890']);
        \DB::table('lead_collaborators')->insert(['lead_id' => $wrong, 'user_id' => $cs->id, 'added_at' => now()]);
        \DB::table('leads')->insert(['source_branch_id' => $branch, 'assigned_user_id' => $other->id, 'imported_cs_name' => 'Dil', 'contact_raw' => '081234567891']);
        $this->actingAs($cs)->get("/leads?cs_user_id={$cs->id}")->assertInertia(
            fn (Assert $page) => $page->has('leads.data', 1)->where('leads.data.0.imported_cs_name', 'Dil'),
        );
    }

    public function test_branch_transfer_requires_confirmation_to_end_legacy_assignments(): void
    {
        $admin = $this->user('admin');
        $a = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $b = \DB::table('branches')->insertGetId(['name' => 'Solo']);
        $cs = $this->user('cs', ['branch_id' => $a, 'name' => 'Dilla']);
        $leadId = \DB::table('leads')->insertGetId(['source_branch_id' => $a, 'contact_raw' => '081234567890']);
        \DB::table('lead_collaborators')->insert(['lead_id' => $leadId, 'user_id' => $cs->id, 'added_at' => now()]);
        $data = ['name' => 'Dilla', 'email' => $cs->email, 'role' => 'cs', 'branch_id' => $b, 'active' => true];
        $this->actingAs($admin)->patch("/accounts/{$cs->id}", $data)->assertSessionHasErrors('release_historical_confirmed');
        $this->assertDatabaseHas('lead_collaborators', ['lead_id' => $leadId, 'user_id' => $cs->id, 'removed_at' => null]);
        $this->actingAs($admin)->patch("/accounts/{$cs->id}", [...$data, 'release_historical_confirmed' => true])->assertRedirect();
        $this->assertNotNull(\DB::table('lead_collaborators')->where('lead_id', $leadId)->where('user_id', $cs->id)->value('removed_at'));
        $this->assertDatabaseHas('users', ['id' => $cs->id, 'branch_id' => $b]);
        $this->assertDatabaseHas('lead_activity', ['lead_id' => $leadId, 'actor_id' => $admin->id, 'action' => 'Hak pendamping historis diakhiri']);
    }

    public function test_admin_cannot_assign_or_add_a_pendamping_from_a_different_source_branch(): void
    {
        $admin = $this->user('admin');
        $palaganId = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $bandungId = \DB::table('branches')->insertGetId(['name' => 'Bandung']);
        $palaganCs = $this->user('cs', ['branch_id' => $palaganId]);
        $bandungCs = $this->user('cs', ['branch_id' => $bandungId]);
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $palaganCs->id,
            'source_branch_id' => $palaganId,
            'contact_raw' => '+6285100000026',
            'contact_key' => 'phone:6285100000026',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post('/leads/assign', ['lead_ids' => [$leadId], 'assigned_user_id' => $bandungCs->id])
            ->assertStatus(410);
        $this->actingAs($admin)
            ->post('/leads/collaborators', ['lead_ids' => [$leadId], 'user_id' => $bandungCs->id])
            ->assertStatus(410);

        $this->assertDatabaseHas('leads', ['id' => $leadId, 'assigned_user_id' => $palaganCs->id]);
        $this->assertDatabaseMissing('lead_collaborators', ['lead_id' => $leadId, 'user_id' => $bandungCs->id]);
    }

    /** @return array{admin: User, cs: User, palagan: int, solo: int, leads: array<string, int>} */
    private function seedFollowUpLeads(): array
    {
        $palagan = \DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $solo = \DB::table('branches')->insertGetId(['name' => 'Solo']);
        $admin = $this->user('admin', ['name' => 'Admin']);
        $cs = $this->user('cs', ['name' => 'Mega', 'branch_id' => $palagan]);
        $lead = fn (array $attributes): int => \DB::table('leads')->insertGetId($attributes + ['source_branch_id' => $palagan, 'imported_cs_name' => 'Mega', 'lead_created_on' => '2026-12-01', 'created_at' => now(), 'updated_at' => now()]);
        $activity = fn (int $leadId, ?int $actorId, string $action, string $at) => \DB::table('lead_activity')->insert(['lead_id' => $leadId, 'actor_id' => $actorId, 'action' => $action, 'created_at' => $at]);
        $entry = fn (int $leadId, ?string $stage) => \DB::table('lead_stage_transitions')->insert(['lead_id' => $leadId, 'is_entry' => true, 'to_stage' => $stage, 'changed_at' => '2026-12-01 08:00:00']);

        $up = $lead(['name' => 'Naik', 'contact_raw' => '0851-0000-0001 Naik', 'contact_key' => 'phone:6285100000001', 'current_stage' => 'offline', 'imported_definition' => 'Cold', 'imported_keterangan' => '=1+1', 'raw_kebutuhan' => 'Cincin nikah', 'keterangan' => "Sudah datang; minta desain\nbaris dua", 'intent_buying' => 'Nikahan', 'usage_date' => '2027-02-14', 'budget' => 'Rp5,1–10 juta', 'outcome' => 'closing', 'outcome_factor' => 'trusted_quality', 'outcome_note' => 'DP masuk']);
        $entry($up, 'clicked');
        $activity($up, $admin->id, 'Diimpor dari tab harian', '2026-12-01 08:00:00');
        $activity($up, $cs->id, 'Lead diperbarui', '2026-12-02 09:15:00');
        $activity($up, $admin->id, 'Lead diperbarui', '2026-12-05 10:00:00');
        $activity($up, $cs->id, 'Hasil akhir lead diperbarui', '2026-12-04 16:30:00');

        $down = $lead(['contact_raw' => '085100000002', 'contact_key' => 'phone:085100000002', 'current_stage' => 'clicked', 'source_branch_id' => $solo]);
        $entry($down, 'price_list');
        $activity($down, $cs->id, 'Lead diperbarui', '2026-12-03 09:00:00');

        // Moves inside one group (Warm) count as unchanged, as in Statistik.
        $same = $lead(['contact_raw' => '085100000003', 'contact_key' => 'phone:6285100000003', 'current_stage' => 'price_list']);
        $entry($same, 'asked');
        $activity($same, $cs->id, 'Lead diperbarui', '2026-12-03 09:00:00');

        $unknown = $lead(['contact_raw' => 'Bu Rina', 'contact_key' => 'contact:bu rina', 'current_stage' => 'asked']);
        $activity($unknown, $cs->id, 'Lead diperbarui', '2026-12-03 09:00:00');

        // A schedule, an admin edit, a sync, or a CS action other than an update is not a follow-up.
        $untouched = $lead(['contact_raw' => '085100000005', 'contact_key' => 'phone:6285100000005', 'next_follow_up_at' => '2026-12-30 09:00:00']);
        $entry($untouched, null);
        $activity($untouched, $admin->id, 'Lead diperbarui', '2026-12-03 09:00:00');
        $activity($untouched, null, 'Data sumber diperbarui dari Google Sheets', '2026-12-03 09:00:00');
        $activity($untouched, $cs->id, 'CS mulai membantu', '2026-12-03 09:00:00');

        $archived = $lead(['contact_raw' => '085100000006', 'contact_key' => 'phone:6285100000006', 'archived_at' => now()]);
        $activity($archived, $cs->id, 'Lead diperbarui', '2026-12-03 09:00:00');

        return ['admin' => $admin, 'cs' => $cs, 'palagan' => $palagan, 'solo' => $solo, 'leads' => compact('up', 'down', 'same', 'unknown', 'untouched', 'archived')];
    }

    /** @return list<array<string, string>> */
    private function exportedLeads(User $user, string $query = ''): array
    {
        $content = $this->actingAs($user)->get('/leads/export'.$query)->assertOk()->streamedContent();
        // UTF-16LE with tabs: the one form Excel splits into columns under any regional separator.
        $this->assertStringStartsWith("\xFF\xFE", $content);
        $file = fopen('php://memory', 'r+');
        fwrite($file, mb_convert_encoding(substr($content, 2), 'UTF-8', 'UTF-16LE'));
        rewind($file);
        $header = fgetcsv($file, null, "\t", '"', '');
        $rows = [];
        while (($row = fgetcsv($file, null, "\t", '"', '')) !== false) {
            $rows[] = array_combine($header, $row);
        }

        return $rows;
    }

    public function test_leads_can_be_filtered_by_recorded_cs_follow_up(): void
    {
        $data = $this->seedFollowUpLeads();
        $ids = fn (string $value, User $user): array => $this->actingAs($user)->get("/leads?followed_up={$value}")->assertOk()->viewData('page')['props']['leads']['data'];

        $this->assertEqualsCanonicalizing(
            [$data['leads']['up'], $data['leads']['down'], $data['leads']['same'], $data['leads']['unknown']],
            collect($ids('yes', $data['admin']))->pluck('id')->all(),
        );
        $this->assertSame([$data['leads']['untouched']], collect($ids('no', $data['admin']))->pluck('id')->all());
        $this->assertSame([$data['leads']['untouched']], collect($ids('no', $data['cs']))->pluck('id')->all());
        $this->actingAs($data['admin'])->get('/leads?followed_up=maybe')->assertSessionHasErrors('followed_up');
    }

    public function test_lead_export_compares_the_arrival_with_the_current_state_per_number(): void
    {
        $data = $this->seedFollowUpLeads();
        $rows = collect($this->exportedLeads($data['admin'], '?followed_up=yes'));

        $this->assertCount(4, $rows);
        $this->assertSame([
            'Nomor' => '="6285100000001"',
            'Kontak di spreadsheet' => '0851-0000-0001 Naik',
            'Nama' => 'Naik',
            'Cabang' => 'Palagan',
            'CS' => 'Mega',
            'Tanggal lead' => '2026-12-01',
            'Awal: tahap' => 'Cold - Klik saja',
            'Awal: Definisi Leads' => 'Cold',
            'Awal: keterangan' => "'=1+1",
            'Awal: kebutuhan' => 'Cincin nikah',
            'Sekarang: tahap' => 'Hot - Datang Offline',
            'Sekarang: keterangan CS' => "Sudah datang; minta desain\nbaris dua",
            'Sekarang: kebutuhan' => 'Nikahan',
            'Sekarang: waktu pemakaian' => '2027-02-14',
            'Sekarang: budget' => 'Rp5,1–10 juta',
            'Sekarang: tindak lanjut berikutnya' => '',
            'Sekarang: hasil akhir' => 'Closing',
            'Sekarang: alasan hasil' => 'Kualitas & Kadar Terpercaya',
            'Sekarang: catatan hasil' => 'DP masuk',
            'Perubahan tahap' => 'Naik',
            'Sudah di-follow up' => 'Ya',
            'Follow-up pertama' => '2026-12-02 09:15',
            'Follow-up terakhir' => '2026-12-04 16:30',
            'Jumlah pembaruan CS' => '2',
        ], $rows->firstWhere('Nama', 'Naik'));
        // Old records may still hold the 0-prefixed key; every number is written in the same 62 form.
        $byContact = $rows->keyBy('Kontak di spreadsheet');
        $this->assertSame(['="6285100000002"', 'Turun'], [$byContact['="085100000002"']['Nomor'], $byContact['="085100000002"']['Perubahan tahap']]);
        $this->assertSame('Tetap', $byContact['="085100000003"']['Perubahan tahap']);
        $this->assertSame(['', 'Tidak tercatat', 'Tidak tercatat'], [$byContact['Bu Rina']['Nomor'], $byContact['Bu Rina']['Awal: tahap'], $byContact['Bu Rina']['Perubahan tahap']]);
    }

    public function test_lead_export_follows_filters_and_archive_mode_beyond_one_page(): void
    {
        $data = $this->seedFollowUpLeads();
        $this->assertCount(1, $this->exportedLeads($data['admin'], '?followed_up=yes&branch='.$data['solo']));
        $untouched = $this->exportedLeads($data['admin'], '?followed_up=no');
        $this->assertSame(['Belum ditandai', 'Tetap', 'Belum', '', '0', '2026-12-30 09:00'], [$untouched[0]['Awal: tahap'], $untouched[0]['Perubahan tahap'], $untouched[0]['Sudah di-follow up'], $untouched[0]['Follow-up pertama'], $untouched[0]['Jumlah pembaruan CS'], $untouched[0]['Sekarang: tindak lanjut berikutnya']]);
        $this->assertSame(['="6285100000006"'], array_column($this->exportedLeads($data['admin'], '?archived=1'), 'Nomor'));
        $this->assertSame([], $this->exportedLeads($data['admin'], '?lead_date_from=2030-01-01&lead_date_to=2030-01-31'));

        \DB::table('leads')->insert(array_map(fn (int $number): array => ['contact_raw' => "Massal {$number}", 'contact_key' => "contact:massal {$number}", 'lead_created_on' => '2025-01-01', 'created_at' => now(), 'updated_at' => now()], range(1, 620)));
        $this->assertCount(620, array_unique(array_column($this->exportedLeads($data['admin'], '?lead_date_from=2025-01-01&lead_date_to=2025-12-31'), 'Kontak di spreadsheet')));
    }

    public function test_only_admin_can_export_leads(): void
    {
        $data = $this->seedFollowUpLeads();
        $this->get('/leads/export')->assertRedirect('/login');
        $this->actingAs($data['cs'])->get('/leads/export')->assertForbidden();
        $this->actingAs($this->user('bod', ['bod_all_branches' => true]))->get('/leads/export')->assertForbidden();
    }

    public function test_date_filters_accept_an_open_ended_range_but_reject_a_reversed_one(): void
    {
        $admin = $this->user('admin');
        foreach (['2026-11-30', '2026-12-01', '2026-12-02'] as $index => $date) {
            $leadId = \DB::table('leads')->insertGetId(['contact_raw' => "Lead {$index}", 'contact_key' => "contact:lead {$index}", 'current_stage' => 'clicked', 'lead_created_on' => $date, 'created_at' => now(), 'updated_at' => now()]);
            \DB::table('lead_stage_transitions')->insert(['lead_id' => $leadId, 'is_entry' => true, 'to_stage' => 'clicked', 'changed_at' => "{$date} 09:00:00"]);
        }

        $this->actingAs($admin);
        foreach (['/leads?' => ['lead_date', 'leads.total'], '/leads?transition=entry:cold&' => ['transition_date', 'leads.total'], '/statistics?' => ['outcome_date', 'stats.total']] as $url => [$field, $total]) {
            $this->assertSame(2, $this->get("{$url}{$field}_from=2026-12-01")->assertOk()->inertiaProps($total), "{$field}_from");
            $this->assertSame(2, $this->get("{$url}{$field}_to=2026-12-01")->assertOk()->inertiaProps($total), "{$field}_to");
            $this->get("{$url}{$field}_from=2026-12-02&{$field}_to=2026-12-01")->assertSessionHasErrors("{$field}_to");
        }
    }

    public function test_stale_inline_lead_update_is_rejected_instead_of_overwriting(): void
    {
        $cs = $this->user('cs');
        $leadId = \DB::table('leads')->insertGetId([
            'assigned_user_id' => $cs->id,
            'contact_raw' => '+6285100000016',
            'contact_key' => 'phone:6285100000016',
            'keterangan' => 'Catatan baru',
            'revision' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($cs)
            ->patch("/leads/{$leadId}", ['inline' => true, 'revision' => 0, 'keterangan' => 'Catatan lama'])
            ->assertSessionHasErrors('revision');

        $this->assertDatabaseHas('leads', ['id' => $leadId, 'keterangan' => 'Catatan baru', 'revision' => 1]);
    }

    /** @param array<string, mixed> $attributes */
    private function user(string $role, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->forceFill(['role' => $role] + $attributes)->save();

        return $user;
    }
}
