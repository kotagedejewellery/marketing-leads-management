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
        Schema::create('lead_activity', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id');
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action');
            $table->timestamp('created_at')->nullable();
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
            $table->string('source_name_key');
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

    /** Moves in December: Palagan 3 leads up (1 newly marked) and 1 down, Solo 1 up, without branch 1 up. */
    private function seedMoves(): void
    {
        $lead = fn (?int $branch, array $attributes = []): int => DB::table('leads')->insertGetId(['source_branch_id' => $branch, 'current_stage' => 'asked', 'lead_created_on' => '2026-11-20', ...$attributes]);
        $move = fn (int $lead, ?string $from, ?string $to, string $at = '2026-12-10 09:00:00', bool $entry = false) => DB::table('lead_stage_transitions')->insert(['lead_id' => $lead, 'is_entry' => $entry, 'from_stage' => $from, 'to_stage' => $to, 'changed_at' => $at]);

        $twice = $lead($this->palagan);
        $move($twice, null, 'clicked', '2026-11-27 09:00:00', true);
        $move($twice, 'clicked', 'asked');
        $move($twice, 'price_list', 'online', '2026-12-11 09:00:00');
        $move($lead($this->palagan), null, 'closing_repeat');
        $move($lead($this->palagan), 'offline', 'closing_repeat');
        $move($lead($this->palagan), 'asked', null);
        $move($lead($this->solo), 'asked', 'closing_repeat', '2026-12-24 23:30:00');
        $move($lead(null), 'clicked', 'asked');
        // Not a move between groups, an arrival, outside the period, and an archived lead.
        $move($lead($this->solo), 'asked', 'price_list');
        $move($lead($this->solo), null, 'online', '2026-12-10 09:00:00', true);
        $move($lead($this->solo), 'clicked', 'asked', '2026-11-28 09:00:00');
        $move($lead($this->solo, ['archived_at' => '2026-12-12 09:00:00']), 'clicked', 'asked');
    }

    public function test_stage_moves_are_counted_per_branch_by_the_date_of_the_move(): void
    {
        $this->seedMoves();
        $moves = $this->report($this->bod())['moves'];

        $this->assertSame([
            ['id' => $this->palagan, 'name' => 'Palagan', 'up' => 3, 'advanced' => 2, 'marked' => 1, 'hot' => 1, 'closing' => 2, 'down' => 1],
            ['id' => $this->solo, 'name' => 'Solo', 'up' => 1, 'advanced' => 1, 'marked' => 0, 'hot' => 0, 'closing' => 1, 'down' => 0],
            ['id' => null, 'name' => 'Tanpa cabang sumber', 'up' => 1, 'advanced' => 1, 'marked' => 0, 'hot' => 0, 'closing' => 0, 'down' => 0],
        ], $moves['branches']);
        $this->assertSame(['up' => 5, 'advanced' => 4, 'marked' => 1, 'hot' => 1, 'closing' => 3, 'down' => 1], $moves['totals']);
        $this->assertEquals(['unclassified' => ['closing' => 1], 'cold' => ['warm' => 2], 'warm' => ['hot' => 1, 'closing' => 1, 'unclassified' => 1], 'hot' => ['closing' => 1]], $moves['directions']);
        $this->assertSame('2026-11-27', $moves['since']);

        $solo = $this->report($this->bod(), "?branch={$this->solo}")['moves'];
        $this->assertSame(5, $solo['totals']['up']);
        $this->assertSame(['warm' => ['closing' => 1]], $solo['directions']);
        $this->assertSame(2, $this->report($this->bod(), '?period=all')['moves']['branches'][1]['up']);
    }

    public function test_restricted_account_only_receives_moves_of_its_branches(): void
    {
        $this->seedMoves();
        $moves = $this->report($this->bod(false, [$this->solo]))['moves'];
        $this->assertSame(['Solo'], array_column($moves['branches'], 'name'));
        $this->assertSame(1, $moves['totals']['up']);
        $this->assertSame(['warm' => ['closing' => 1]], $moves['directions']);

        $none = $this->report($this->bod(false))['moves'];
        $this->assertSame([[], 0, []], [$none['branches'], $none['totals']['up'], $none['directions']]);
    }

    public function test_stage_moves_match_statistik(): void
    {
        $this->seedMoves();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        foreach (['', "&branch={$this->palagan}", "&branch={$this->solo}"] as $branch) {
            $report = $this->report($admin, "?period=custom&from=2026-12-01&to=2026-12-24{$branch}")['moves'];
            $statistics = $this->actingAs($admin)->get("/statistics?outcome_date_from=2026-12-01&outcome_date_to=2026-12-24{$branch}");
            $row = $branch === '' ? $report['totals'] : collect($report['branches'])->firstWhere('id', (int) substr($branch, 8));
            $this->assertSame($statistics->inertiaProps('transitionSummary.up'), $row['up'], $branch);
            $this->assertSame($statistics->inertiaProps('transitionSummary.down'), $row['down'], $branch);
            foreach ($statistics->inertiaProps('transitions') as $direction) {
                if ($direction['from'] !== 'entry') {
                    $key = fn (string $stage): string => $stage === 'none' ? 'unclassified' : $stage;
                    $this->assertSame($direction['count'], $report['directions'][$key($direction['from'])][$key($direction['to'])]);
                }
            }
        }
    }

    public function test_moves_reach_the_branch_note_and_the_csv(): void
    {
        $this->seedLeads();
        $this->assertStringNotContainsString('naik antar tahap', $this->report($this->bod())['narratives']['cabang']['analisa']);

        $this->seedMoves();
        // Palagan 2 and Solo 1 without the newly marked lead; the one without a branch is in the total.
        $this->assertStringEndsWith('4 lead naik antar tahap di luar yang baru ditandai, terbanyak di Palagan (2).', $this->report($this->bod())['narratives']['cabang']['analisa']);
        $this->assertStringEndsWith('1 lead naik antar tahap di luar yang baru ditandai.', $this->report($this->bod(), "?branch={$this->solo}")['narratives']['cabang']['analisa']);

        $csv = mb_convert_encoding(substr($this->actingAs($this->bod())->get('/bod/export')->streamedContent(), 2), 'UTF-8', 'UTF-16LE');
        $rows = collect(explode("\r\n", trim($csv)))->map(fn (string $line): array => str_getcsv($line, "\t", '"', ''));
        $value = fn (string $branch, string $group, string $label): array => array_slice($rows->first(fn (array $row): bool => [$row[4], $row[5], $row[6]] === [$branch, $group, $label]), 7);
        $this->assertSame(['3', '', '', 'Tanggal perpindahan'], $value('Palagan', 'Perpindahan tahap', 'Naik tahap'));
        $this->assertSame(['1', '20,0', 'Naik tahap', 'Tanggal perpindahan'], $value('Semua cabang', 'Perpindahan tahap', 'Baru ditandai'));
        $this->assertSame('2', $value('Semua cabang', 'Arah perpindahan', 'Cold ke Warm')[0]);
        $this->assertSame('0', $value('Solo', 'Arah perpindahan', 'Cold ke Warm')[0]);
    }

    /**
     * Putri (Palagan, alias "putri kgj") has 4 leads, Nanda (Palagan) 1 through an empty name, Rina (Solo) 1.
     * One Palagan lead has an unknown name, one Solo lead belongs to an inactive account.
     *
     * @return array{putri: int, nanda: int, rina: int}
     */
    private function seedCs(): array
    {
        $account = function (string $name, int $branch, bool $active = true): int {
            $user = User::factory()->create(['name' => $name]);
            $user->forceFill(['role' => 'cs', 'branch_id' => $branch, 'active' => $active])->save();

            return $user->id;
        };
        [$putri, $nanda, $rina, $gone] = [$account('Putri', $this->palagan), $account('Nanda', $this->palagan), $account('Rina', $this->solo), $account('Dewi', $this->solo, false)];
        DB::table('cs_source_name_aliases')->insert(['branch_id' => $this->palagan, 'user_id' => $putri, 'source_name_key' => 'putri kgj']);
        $lead = fn (int $branch, ?string $cs, array $attributes = []): int => DB::table('leads')->insertGetId(['source_branch_id' => $branch, 'imported_cs_name' => $cs, 'lead_created_on' => '2026-12-10', 'current_stage' => 'asked', ...$attributes]);
        $update = fn (int $lead, int $actor, string $at = '2026-12-12 09:00:00', string $action = 'Lead diperbarui') => DB::table('lead_activity')->insert(['lead_id' => $lead, 'actor_id' => $actor, 'action' => $action, 'created_at' => $at]);

        // The sheet name decides whose lead it is, even when another CS is the assigned owner.
        $first = $lead($this->palagan, 'Putri', ['assigned_user_id' => $nanda, 'current_stage' => 'online', 'next_follow_up_at' => '2026-12-20 09:00:00', 'intent_buying' => 'Nikahan', 'usage_date' => '2027-01-01', 'budget' => 'x']);
        $second = $lead($this->palagan, ' PUTRI KGJ', ['current_stage' => 'closing_repeat', 'outcome' => 'closing', 'outcome_factor' => 'custom_design', 'outcome_recorded_at' => '2026-12-12 10:00:00']);
        $lead($this->palagan, 'putri', ['next_follow_up_at' => '2026-12-26 09:00:00']);
        $lead($this->palagan, 'Putri', ['current_stage' => null]);
        $lead($this->palagan, 'Putri', ['archived_at' => '2026-12-20 10:00:00', 'outcome' => 'loss', 'outcome_factor' => 'ghosting', 'outcome_recorded_at' => '2026-12-14 10:00:00']);
        $blank = $lead($this->palagan, null, ['assigned_user_id' => $nanda]);
        $lead($this->palagan, 'Tidak Dikenal', ['next_follow_up_at' => '2026-12-01 09:00:00']);
        $lead($this->solo, 'Rina');
        $lead($this->solo, 'Dewi', ['assigned_user_id' => $gone]);
        // Same name in another branch is another person.
        $lead($this->solo, 'Putri');
        $old = $lead($this->palagan, 'Nanda', ['lead_created_on' => '2026-11-10']);

        $update($first, $nanda);
        $update($first, $nanda, '2026-12-13 09:00:00');
        $update($second, $putri, '2026-12-12 09:00:00', 'Hasil akhir lead diperbarui');
        $update($blank, $putri, '2026-11-30 09:00:00');
        $update($old, $nanda);
        $update($old, $putri, '2026-12-12 09:00:00', 'Lead diarsipkan');
        DB::table('lead_stage_transitions')->insert(['lead_id' => $first, 'is_entry' => false, 'from_stage' => 'asked', 'to_stage' => 'online', 'changed_at' => '2026-12-12 09:00:00']);
        DB::table('lead_stage_transitions')->insert(['lead_id' => $second, 'is_entry' => false, 'from_stage' => null, 'to_stage' => 'closing_repeat', 'changed_at' => '2026-12-12 09:00:00']);

        return ['putri' => $putri, 'nanda' => $nanda, 'rina' => $rina];
    }

    public function test_cs_report_attributes_leads_by_sheet_name_and_work_by_account(): void
    {
        $accounts = $this->seedCs();
        $cs = $this->report($this->bod())['cs'];
        $rows = collect($cs['rows']);
        $only = fn (array $row, array $keys): array => array_map(fn (string $key): mixed => $row[$key], $keys);

        $putri = $rows->firstWhere('id', $accounts['putri']);
        $this->assertSame(['Putri', 'Palagan', 4, 2, 1, 1, 1, 2, 1, 1], $only($putri, ['name', 'branch', 'total', 'followed', 'complete', 'hot', 'closing', 'scheduled', 'overdue', 'worked']));
        $this->assertSame([2, 1, 1, 0], $only($putri, ['up', 'advanced', 'marked', 'down']));
        // Results include archived leads and only list recorded reasons.
        $this->assertSame(['total' => 1, 'factors' => [['key' => 'custom_design', 'label' => 'Bisa Custom Sesuai Keinginan', 'count' => 1]]], $putri['outcomes']['closing']);
        $this->assertSame(1, $putri['outcomes']['loss']['total']);
        // Nanda worked on Putri's lead and on an older one; the empty name falls back to the assigned CS.
        $this->assertSame([1, 1, 2], $only($rows->firstWhere('id', $accounts['nanda']), ['total', 'followed', 'worked']));
        $this->assertSame([1, 0, 0], $only($rows->firstWhere('id', $accounts['rina']), ['total', 'followed', 'worked']));

        // One closing row for every lead without a CS, explained per branch and cause.
        $this->assertSame([null, '2 cabang', 3, null], $only($rows->last(), ['id', 'branch', 'total', 'worked']));
        $this->assertCount(1, $rows->whereNull('id'));
        $this->assertSame([['Palagan', 1], ['Solo', 2]], array_map(fn (array $row): array => [$row['branch'], $row['total']], $cs['unlinked']));
        $this->assertSame([['unknown', 'Tidak Dikenal', 1]], array_map(fn (array $cause): array => $only($cause, ['reason', 'name', 'total']), $cs['unlinked'][0]['causes']));
        $this->assertEqualsCanonicalizing([['inactive', 'Dewi', 1], ['unknown', 'Putri', 1]], array_map(fn (array $cause): array => $only($cause, ['reason', 'name', 'total']), $cs['unlinked'][1]['causes']));
        $this->assertSame([3, 2], [$cs['accounts'], $cs['active_accounts']]);
        $this->assertSame([9, 3, 3, 2, 3], $only($cs['totals'], ['total', 'followed', 'scheduled', 'overdue', 'worked']));
    }

    public function test_unlinked_leads_state_every_cause(): void
    {
        $accounts = $this->seedCs();
        DB::table('cs_source_name_aliases')->insert(['branch_id' => $this->palagan, 'user_id' => $accounts['nanda'], 'source_name_key' => 'putri']);
        foreach ([null, '  '] as $name) {
            DB::table('leads')->insert(['source_branch_id' => $this->solo, 'imported_cs_name' => $name, 'lead_created_on' => '2026-12-10', 'current_stage' => 'closing_repeat']);
        }
        $cs = $this->report($this->bod())['cs'];
        $causes = collect($cs['unlinked'])->mapWithKeys(fn (array $row): array => [$row['branch'] => collect($row['causes'])->mapWithKeys(fn (array $cause): array => [$cause['reason'].':'.$cause['name'] => [$cause['total'], $cause['closing']]])->all()]);

        // "Putri" now belongs to two accounts of Palagan; blank names count once, whatever their spacing.
        $this->assertSame([3, 0], $causes['Palagan']['ambiguous:Putri']);
        $this->assertSame([2, 2], $causes['Solo']['empty:']);
        $this->assertSame(collect($cs['rows'])->last()['total'], collect($cs['unlinked'])->flatMap(fn (array $row): array => $row['causes'])->sum('total'));
    }

    /** Adds recorded names, two-name leads and one lead whose second name stays unknown. */
    private function seedSharedLeads(): void
    {
        DB::table('cs_names_without_account')->insert([
            ['branch_id' => $this->palagan, 'name' => 'Ira', 'name_key' => 'ira'],
            ['branch_id' => $this->solo, 'name' => 'Putri', 'name_key' => 'putri'],
            ['branch_id' => $this->solo, 'name' => 'Dewi', 'name_key' => 'dewi'],
        ]);
        foreach ([[$this->palagan, 'ira'], [$this->palagan, 'nanda ira'], [$this->palagan, 'Ira & NANDA'], [$this->palagan, 'Putri KGJ, Nanda'], [$this->solo, 'rina / nanda'], [$this->solo, 'Rina Joko'], [$this->solo, 'rina crm']] as [$branch, $name]) {
            $this->lead($branch, 'closing_repeat', ['imported_cs_name' => $name]);
        }
    }

    public function test_recorded_names_and_pairs_get_their_own_rows(): void
    {
        $accounts = $this->seedCs();
        $this->seedSharedLeads();
        $cs = $this->report($this->bod())['cs'];
        $rows = collect($cs['rows']);

        // The inactive account "Dewi" and "Putri" of Solo are recorded, so they leave the unlinked row.
        $this->assertEqualsCanonicalizing([['Ira', 'Palagan', 1, null], ['Putri', 'Solo', 1, null], ['Dewi', 'Solo', 1, null]], $rows->where('kind', 'name')->map(fn (array $row): array => [$row['name'], $row['branch'], $row['total'], $row['worked']])->values()->all());
        $this->assertSame(['pair', 'unlinked'], $rows->slice(-2)->pluck('kind')->all());
        $this->assertSame([4, 4, '2 cabang'], [$rows->firstWhere('kind', 'pair')['total'], $rows->firstWhere('kind', 'pair')['closing'], $rows->firstWhere('kind', 'pair')['branch']]);
        $pairs = collect($cs['pairs'])->flatMap(fn (array $group): array => array_map(fn (array $pair): array => [$group['branch'], $pair['name'], $pair['total'], $pair['closing']], $group['causes']))->all();
        // Order and spelling do not matter, and an alias shows the account it belongs to.
        $this->assertSame([['Palagan', 'Ira dan Nanda', 2, 2], ['Palagan', 'Nanda dan Putri', 1, 1], ['Solo', 'Nanda dan Rina', 1, 1]], $pairs);
        // One unknown name or a remark is not a second CS.
        $this->assertEqualsCanonicalizing(['Tidak Dikenal', 'Rina Joko', 'rina crm'], collect($cs['unlinked'])->flatMap(fn (array $group): array => array_column($group['causes'], 'name'))->all());
        // Accounts keep only their own leads.
        $this->assertSame([4, 1], [$rows->firstWhere('id', $accounts['putri'])['total'], $rows->firstWhere('id', $accounts['rina'])['total']]);
        $this->assertCount($rows->count(), $rows->pluck('key')->unique());

        $csv = collect($this->csv($this->actingAs($this->bod())->get('/bod/export?view=cs')->assertOk()->streamedContent()));
        $this->assertSame(['CS' => 3, 'CS tanpa akun' => 3, 'Ditangani dua CS' => 2, 'Belum terhubung' => 2, 'Total' => 1], $csv->countBy('Jenis baris')->all());
        $this->assertSame('Ira dan Nanda (2); Nanda dan Putri (1)', $csv->firstWhere('Jenis baris', 'Ditangani dua CS')['Pasangan CS']);
        $this->assertSame((int) $csv->last()['Lead'], $csv->slice(0, -1)->sum('Lead'));
    }

    public function test_cs_totals_equal_the_branch_totals_and_statistik(): void
    {
        $accounts = $this->seedCs();
        $this->seedSharedLeads();
        $this->lead(null, 'asked');
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        foreach (['', '&branch='.$this->palagan, '&branch='.$this->solo] as $branch) {
            foreach (['period=month', 'period=all'] as $period) {
                $report = $this->report($admin, "?{$period}{$branch}");
                foreach (['total', 'cold', 'warm', 'hot', 'closing', 'unclassified', 'complete', 'scheduled'] as $key) {
                    $this->assertSame($report['selected'][$key], $report['cs']['totals'][$key], "{$key} {$period}{$branch}");
                    $this->assertSame($report['selected'][$key], array_sum(array_column($report['cs']['rows'], $key)));
                }
            }
        }
        $rows = collect($this->report($admin)['cs']['rows']);
        foreach ($accounts as $id) {
            $statistics = $this->actingAs($admin)->get("/statistics?outcome_date_from=2026-12-01&outcome_date_to=2026-12-24&cs_user_id={$id}");
            $row = $rows->firstWhere('id', $id);
            foreach (['total', 'cold', 'warm', 'hot', 'closing', 'unclassified'] as $key) {
                $this->assertSame($statistics->inertiaProps("stats.{$key}"), $row[$key], "{$row['name']} {$key}");
            }
            $this->assertSame($statistics->inertiaProps('quality.complete'), $row['complete']);
            $this->assertSame([$statistics->inertiaProps('transitionSummary.up'), $statistics->inertiaProps('transitionSummary.down')], [$row['up'], $row['down']]);
            $this->assertSame($statistics->inertiaProps('outcomes.closing.total'), $row['outcomes']['closing']['total']);
            $this->assertSame($statistics->inertiaProps('outcomes.loss.total'), $row['outcomes']['loss']['total']);
        }
    }

    public function test_restricted_account_only_receives_cs_of_its_branches(): void
    {
        $this->seedCs();
        $user = $this->bod(false, [$this->solo]);
        $cs = $this->report($user)['cs'];
        $this->assertSame(['Rina', null], array_column($cs['rows'], 'name'));
        $this->assertSame([1, 3], [$cs['accounts'], $cs['totals']['total']]);
        $this->assertStringNotContainsString('Nanda', (string) json_encode($this->report($user)));

        $csv = $this->csv($this->actingAs($user)->get('/bod/export?view=cs')->assertOk()->streamedContent());
        $this->assertStringNotContainsString('Nanda', (string) json_encode($csv));
        $this->assertSame([], $this->report($this->bod(false))['cs']['rows']);
    }

    public function test_cs_note_and_csv(): void
    {
        $this->assertNull($this->report($this->bod())['narratives']['cs']);
        $this->seedCs();
        $note = $this->report($this->bod())['narratives']['cs'];
        $this->assertSame('3 dari 9 lead (33,3%) sudah di-follow up dan dicatat CS. 2 dari 3 CS mencatat pekerjaan pada periode ini.', $note['analisa']);
        $this->assertStringStartsWith('2 jadwal tindak lanjut sudah terlewat.', $note['kesimpulan']);
        $this->assertStringContainsString('membantu Putri (Palagan) meninjau 1 jadwal yang terlewat', $note['rekomendasi']);
        $this->assertStringEndsWith('Minta admin menghubungkan 3 lead ke CS yang tepat, terbanyak di Solo (2).', $note['rekomendasi']);

        $rows = $this->csv($this->actingAs($this->bod())->get('/bod/export?view=cs')->assertOk()->streamedContent());
        // 3 accounts, 2 branches with unlinked names, and the total.
        $this->assertCount(6, $rows);
        $putri = collect($rows)->firstWhere('CS', 'Putri');
        $this->assertSame(['CS', 'Palagan', '4', '2', '50,0', '2', '1', '1', 'Bisa Custom Sesuai Keinginan', 'Tidak Ada Kabar Lagi (Ghosting)'], array_map(fn (string $key): string => $putri[$key], ['Jenis baris', 'Cabang', 'Lead', 'Sudah di-follow up', 'Sudah di-follow up (%)', 'Terjadwal', 'Jadwal terlewat', 'Lead dikerjakan', 'Alasan closing terbanyak', 'Alasan loss terbanyak']));
        $this->assertSame(['Nama belum dikenal: Tidak Dikenal (1)', ''], [collect($rows)->firstWhere('Jenis baris', 'Belum terhubung')['Penyebab belum terhubung'], $putri['Penyebab belum terhubung']]);
        $this->assertSame(['Total', '9', '3'], [end($rows)['Jenis baris'], end($rows)['Lead'], end($rows)['Lead dikerjakan']]);
    }

    /** @return list<array<string, string>> */
    private function csv(string $content): array
    {
        $lines = array_map(fn (string $line): array => str_getcsv($line, "\t", '"', ''), explode("\r\n", trim(mb_convert_encoding(substr($content, 2), 'UTF-8', 'UTF-16LE'))));
        $header = array_shift($lines);

        return array_map(fn (array $line): array => array_combine($header, $line), $lines);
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
        $this->assertSame(['ringkasan' => null, 'cabang' => null, 'hasil' => null, 'cs' => null], $this->report($user)['narratives']);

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

        // 3 indicators, 5 stages, 5 move counts, 20 move directions, 2 results and 30 factors for 3 branch rows and the total.
        $this->assertCount(65 * 4, $rows);
        $active = array_filter($rows, fn (array $row): bool => $row[6] === 'Lead aktif');
        $branchRows = array_filter($active, fn (array $row): bool => $row[3] === 'Cabang');
        $totalRows = array_values(array_filter($active, fn (array $row): bool => $row[3] === 'Total'));
        $this->assertSame(6, array_sum(array_column($branchRows, 7)));
        $this->assertSame('6', $totalRows[0][7]);
        $this->assertSame(['2026-12-01', '2026-12-24', '2026-12-24 10:00 WIB'], array_slice($rows[0], 0, 3));
        $this->assertContains("'=Solo", array_column($rows, 4));
    }
}
