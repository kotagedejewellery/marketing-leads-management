<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BodDashboardTest extends TestCase
{
    use RefreshDatabase;

    private int $palagan;

    private int $solo;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('imported_cs_name')->nullable();
            $table->unsignedBigInteger('assigned_user_id')->nullable();
            $table->unsignedBigInteger('source_branch_id')->nullable();
            $table->string('current_stage')->nullable();
            $table->string('intent_buying')->nullable();
            $table->date('usage_date')->nullable();
            $table->string('budget')->nullable();
            $table->date('lead_created_on')->nullable();
            $table->string('outcome')->nullable();
            $table->string('outcome_factor')->nullable();
            $table->timestamp('outcome_recorded_at')->nullable();
            $table->timestamp('next_follow_up_at')->nullable();
            $table->timestamp('archived_at')->nullable();
        });
        Schema::create('lead_stage_transitions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id');
            $table->boolean('is_entry')->default(false);
            $table->string('from_stage')->nullable();
            $table->string('to_stage')->nullable();
            $table->timestamp('changed_at')->nullable();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('password_hash')->nullable();
            $table->string('role')->default('cs');
            $table->boolean('active')->default(true);
            $table->boolean('bod_all_branches')->default(false);
        });
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('bod_branch_access', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('branch_id');
            $table->primary(['user_id', 'branch_id']);
        });

        $this->palagan = DB::table('branches')->insertGetId(['name' => 'Palagan']);
        $this->solo = DB::table('branches')->insertGetId(['name' => 'Solo']);
        Carbon::setTestNow('2026-12-24 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** @param list<int> $branches */
    private function bod(bool $all = true, array $branches = []): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'bod', 'bod_all_branches' => $all])->save();
        foreach ($branches as $branch) {
            DB::table('bod_branch_access')->insert(['user_id' => $user->id, 'branch_id' => $branch]);
        }

        return $user;
    }

    /** @param array<string, mixed> $attributes */
    private function lead(?int $branch, ?string $stage, array $attributes = []): void
    {
        DB::table('leads')->insert(['source_branch_id' => $branch, 'current_stage' => $stage, 'lead_created_on' => '2026-12-10', 'name' => 'Pelanggan Rahasia', ...$attributes]);
    }

    /** 6 active December leads: Palagan 3, Solo 2, without branch 1; plus an older and an undated lead. */
    private function seedLeads(): void
    {
        $this->lead($this->palagan, 'clicked');
        $this->lead($this->palagan, 'asked', ['next_follow_up_at' => '2026-12-26 09:00:00']);
        $this->lead($this->palagan, 'closing_repeat', ['intent_buying' => 'Nikahan', 'usage_date' => '2027-01-01', 'budget' => 'x', 'outcome' => 'closing', 'outcome_factor' => 'custom_design', 'outcome_recorded_at' => '2026-12-12 10:00:00']);
        $this->lead($this->solo, 'online', ['outcome' => 'loss', 'outcome_factor' => 'price_expectation', 'outcome_recorded_at' => '2026-12-13 10:00:00']);
        $this->lead($this->solo, 'price_list');
        $this->lead(null, null);
        $this->lead($this->solo, 'clicked', ['lead_created_on' => '2026-11-20']);
        $this->lead($this->solo, 'clicked', ['lead_created_on' => null]);
        $this->lead($this->solo, 'clicked', ['archived_at' => '2026-12-20 10:00:00', 'outcome' => 'loss', 'outcome_factor' => 'ghosting', 'outcome_recorded_at' => '2026-12-14 10:00:00']);
    }

    /** @return array<string, mixed> */
    private function report(User $user, string $query = ''): array
    {
        $report = null;
        $this->actingAs($user)->get("/bod{$query}")->assertOk()->assertInertia(function (Assert $page) use (&$report): void {
            $page->component('Bod/Index')->missing('report')->reloadOnly('report', function (Assert $reload) use (&$report): void {
                $report = $reload->toArray()['props']['report'];
            });
        });

        return $report;
    }

    public function test_bod_account_only_opens_its_own_dashboard(): void
    {
        $this->lead($this->palagan, 'asked');
        $this->actingAs($this->bod());

        $this->get('/dashboard')->assertRedirect('/bod');
        $this->get('/bod')->assertOk();
        foreach (['/leads', '/leads/1', '/leads/1/history-preview', '/statistics', '/branches', '/accounts'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->patch('/leads/1', ['current_stage' => 'online'])->assertForbidden();
        $this->delete('/leads/1')->assertForbidden();
    }

    public function test_admin_can_open_the_bod_dashboard_but_cs_cannot(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $cs = User::factory()->create();
        $cs->forceFill(['role' => 'cs', 'branch_id' => $this->palagan])->save();

        $this->actingAs($admin)->get('/bod')->assertOk();
        $this->actingAs($cs)->get('/bod')->assertForbidden();
        $this->actingAs($cs)->get('/bod/export')->assertForbidden();
    }

    public function test_default_report_covers_the_current_month_and_every_branch(): void
    {
        $this->seedLeads();
        $report = $this->report($this->bod());

        $this->assertSame(['total' => 6, 'cold' => 1, 'warm' => 2, 'hot' => 1, 'closing' => 1, 'unclassified' => 1, 'complete' => 1, 'scheduled' => 1], $report['totals']);
        $this->assertSame($report['totals'], $report['selected']);
        $this->assertSame([['Palagan', 3], ['Solo', 2], ['Tanpa cabang sumber', 1]], array_map(fn (array $branch): array => [$branch['name'], $branch['total']], $report['branches']));
        // Archived results stay in the outcome totals.
        $this->assertSame(1, $report['outcomes']['closing']['total']);
        $this->assertSame(2, $report['outcomes']['loss']['total']);
        $this->assertCount(12, $report['outcomes']['closing']['factors']);
        $this->assertCount(18, $report['outcomes']['loss']['factors']);
    }

    public function test_period_presets_and_all_periods(): void
    {
        $this->seedLeads();
        $this->lead($this->palagan, 'asked', ['lead_created_on' => '2026-12-24']);
        $this->lead($this->palagan, 'asked', ['lead_created_on' => '2026-12-23']);
        $user = $this->bod();

        $this->assertSame(1, $this->report($user, '?period=today')['totals']['total']);
        $this->assertSame(1, $this->report($user, '?period=yesterday')['totals']['total']);
        $this->assertSame(1, $this->report($user, '?period=custom&from=2026-11-01&to=2026-11-30')['totals']['total']);
        $this->assertSame(10, $this->report($user, '?period=all')['totals']['total']);
        $this->actingAs($user)->get('/bod?period=custom&from=2026-12-10&to=2026-12-01')->assertSessionHasErrors('to');
        $this->actingAs($user)->get('/bod?period=custom')->assertSessionHasErrors(['from', 'to']);
    }

    public function test_branch_filter_changes_the_selection_but_keeps_every_branch_row(): void
    {
        $this->seedLeads();
        $report = $this->report($this->bod(), "?branch={$this->solo}");

        $this->assertSame(2, $report['selected']['total']);
        $this->assertSame(6, $report['totals']['total']);
        $this->assertCount(3, $report['branches']);
        $this->assertSame(0, $report['outcomes']['closing']['total']);
        $this->assertSame(2, $report['outcomes']['loss']['total']);
    }

    public function test_restricted_account_never_receives_other_branches(): void
    {
        $this->seedLeads();
        $user = $this->bod(false, [$this->solo]);
        $report = $this->report($user);

        $this->assertSame(['Solo'], array_column($report['branches'], 'name'));
        $this->assertSame(2, $report['totals']['total']);
        $this->assertSame(0, $report['outcomes']['closing']['total']);
        $this->assertStringNotContainsString('Palagan', (string) json_encode($report));
        $this->actingAs($user)->get("/bod?branch={$this->palagan}")->assertForbidden();
        $this->actingAs($user)->get("/bod/export?branch={$this->palagan}")->assertForbidden();
        $csv = $this->actingAs($user)->get('/bod/export')->assertOk()->streamedContent();
        $this->assertStringNotContainsString('Palagan', $csv);
        $this->assertStringNotContainsString('Tanpa cabang sumber', $csv);
    }

    public function test_restricted_account_without_branches_sees_nothing(): void
    {
        $this->seedLeads();
        $report = $this->report($this->bod(false));

        $this->assertSame([], $report['branches']);
        $this->assertSame(0, $report['totals']['total']);
        $this->assertSame(0, $report['outcomes']['loss']['total']);
    }

    public function test_numbers_match_statistik_for_the_same_filter(): void
    {
        $this->seedLeads();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        foreach (['', "&branch={$this->palagan}", "&branch={$this->solo}"] as $branch) {
            $report = $this->report($admin, "?period=custom&from=2026-12-01&to=2026-12-24{$branch}");
            $statistics = $this->actingAs($admin)->get("/statistics?outcome_date_from=2026-12-01&outcome_date_to=2026-12-24{$branch}");
            $stats = $statistics->inertiaProps('stats');
            foreach (['total', 'cold', 'warm', 'hot', 'closing', 'unclassified'] as $key) {
                $this->assertSame($stats[$key], $report['selected'][$key], $key.$branch);
            }
            $this->assertSame($statistics->inertiaProps('quality.complete'), $report['selected']['complete']);
            $this->assertSame($statistics->inertiaProps('quality.follow_up_set'), $report['selected']['scheduled']);
            foreach (['closing', 'loss'] as $outcome) {
                $this->assertSame($statistics->inertiaProps("outcomes.{$outcome}.total"), $report['outcomes'][$outcome]['total']);
            }
        }
    }

    public function test_active_total_ignores_the_period_but_keeps_the_branch_scope(): void
    {
        $this->seedLeads();
        $all = $this->bod();
        $active = fn (User $user, string $query = ''): int => $this->report($user, $query)['active_total'];

        // The November and the undated lead count; the archived one does not.
        $this->assertSame(8, $active($all));
        $this->assertSame(8, $active($all, '?period=today'));
        $this->assertSame(8, $active($all, '?period=all'));
        $this->assertSame(3, $active($all, "?branch={$this->palagan}"));
        $this->assertSame(4, $active($all, "?branch={$this->solo}"));
        $this->assertSame(4, $active($this->bod(false, [$this->solo])));
        $this->assertSame(0, $active($this->bod(false)));
    }

    public function test_recommendation_mentions_hot_leads_outside_the_period(): void
    {
        $this->seedLeads();
        $user = $this->bod();
        $advice = fn (User $user, string $query = ''): string => $this->report($user, $query)['narratives']['ringkasan']['rekomendasi'];
        $this->assertStringNotContainsString('di luar periode', $advice($user));

        $this->lead($this->palagan, 'offline', ['lead_created_on' => '2026-11-05']);
        $this->lead($this->solo, 'online', ['lead_created_on' => null]);
        $this->lead($this->solo, 'online', ['lead_created_on' => '2026-11-05', 'archived_at' => '2026-12-01 10:00:00']);

        $this->assertStringEndsWith('Ada juga 2 lead Hot di luar periode ini yang masih aktif.', $advice($user));
        // Palagan has no Hot lead in December, so the older one is the only mention.
        $this->assertStringEndsWith('Ada juga 1 lead Hot di luar periode ini yang masih aktif.', $advice($user, "?branch={$this->palagan}"));
        $this->assertStringEndsWith('Ada juga 1 lead Hot di luar periode ini yang masih aktif.', $advice($this->bod(false, [$this->solo])));
        $all = $this->report($user, '?period=all')['narratives']['ringkasan'];
        $this->assertStringNotContainsString('di luar periode', $all['rekomendasi']);
        $this->assertStringContainsString('dari 10 lead aktif (', $all['analisa']);
    }

    public function test_responses_hold_no_lead_details(): void
    {
        $this->seedLeads();
        $user = $this->bod();

        $this->assertStringNotContainsString('Rahasia', (string) json_encode($this->report($user)));
        $this->assertStringNotContainsString('Rahasia', $this->actingAs($user)->get('/bod/export')->streamedContent());
    }

    public function test_narrative_restates_the_filtered_numbers_and_is_absent_without_data(): void
    {
        $user = $this->bod();
        $this->assertSame(['ringkasan' => null, 'cabang' => null, 'hasil' => null], $this->report($user)['narratives']);

        $this->seedLeads();
        $notes = $this->report($user)['narratives'];
        $this->assertStringContainsString('2 dari 6 lead yang masuk pada periode ini (33,3%) berada pada tahap Warm.', $notes['ringkasan']['analisa']);
        $this->assertStringContainsString('Kualifikasi 5 lead (83,3%) belum lengkap.', $notes['ringkasan']['kesimpulan']);
        $this->assertStringContainsString('Hubungi 1 lead Hot lebih dulu.', $notes['ringkasan']['rekomendasi']);
        $this->assertStringContainsString('Palagan mencatat 1 dari 1 lead terjadwal (100,0%). Solo memiliki 2 lead aktif tanpa jadwal', $notes['cabang']['analisa']);
        $this->assertStringContainsString('“Harga Tidak Sesuai Ekspektasi” muncul pada 1 dari 2 loss (50,0%).', $notes['hasil']['kesimpulan']);
    }

    public function test_csv_flags_total_rows_and_lists_every_factor(): void
    {
        $this->seedLeads();
        DB::table('branches')->where('id', $this->solo)->update(['name' => '=Solo']);
        $response = $this->actingAs($this->bod())->get('/bod/export')->assertOk();
        $lines = explode("\r\n", trim(mb_convert_encoding(substr($response->streamedContent(), 2), 'UTF-8', 'UTF-16LE')));
        $rows = array_map(fn (string $line): array => str_getcsv($line, "\t", '"', ''), array_slice($lines, 1));

        // 3 indicators, 5 stages, 2 results and 30 factors for 3 branch rows and the total.
        $this->assertCount(40 * 4, $rows);
        $active = array_filter($rows, fn (array $row): bool => $row[6] === 'Lead aktif');
        $branchRows = array_filter($active, fn (array $row): bool => $row[3] === 'Cabang');
        $totalRows = array_values(array_filter($active, fn (array $row): bool => $row[3] === 'Total'));
        $this->assertSame(6, array_sum(array_column($branchRows, 7)));
        $this->assertSame('6', $totalRows[0][7]);
        $this->assertSame(['2026-12-01', '2026-12-24', '2026-12-24 10:00 WIB'], array_slice($rows[0], 0, 3));
        $this->assertContains("'=Solo", array_column($rows, 4));
    }
}
