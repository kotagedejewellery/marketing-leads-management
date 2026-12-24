<?php

namespace App\Services;

use App\Models\User;
use App\Support\BodNarrative;
use App\Support\LeadCountSql;
use App\Support\LeadOutcomeFactors;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Aggregates for the BOD dashboard. Nothing here selects a lead row, name, or contact.
 *
 * @phpstan-type Counts array{total: int, cold: int, warm: int, hot: int, closing: int, unclassified: int, complete: int, scheduled: int}
 * @phpstan-type BranchCounts array{id: int|null, name: string, total: int, cold: int, warm: int, hot: int, closing: int, unclassified: int, complete: int, scheduled: int}
 * @phpstan-type MoveCounts array{up: int, advanced: int, marked: int, hot: int, closing: int, down: int}
 * @phpstan-type BranchMoves array{id: int|null, name: string, up: int, advanced: int, marked: int, hot: int, closing: int, down: int}
 * @phpstan-type Directions array<string, array<string, int>>
 * @phpstan-type Outcome array{total: int, factors: list<array{key: string, label: string, count: int}>}
 */
class BodReport
{
    private const COUNTS = ['total' => 0, 'cold' => 0, 'warm' => 0, 'hot' => 0, 'closing' => 0, 'unclassified' => 0, 'complete' => 0, 'scheduled' => 0];

    private const MOVES = ['up' => 0, 'advanced' => 0, 'marked' => 0, 'hot' => 0, 'closing' => 0, 'down' => 0];

    /** @return array<int, string> branch names by id, limited to what this account may see */
    public function permittedBranches(User $user): array
    {
        $query = DB::table('branches')->orderBy('name');
        if (! $this->seesAllBranches($user)) {
            $query->whereIn('id', DB::table('bod_branch_access')->where('user_id', $user->id)->select('branch_id'));
        }

        return $query->pluck('name', 'id')->all();
    }

    /**
     * @return array{generated_at: string, branches: list<BranchCounts>, totals: Counts, selected: Counts, active_total: int, moves: array{since: string|null, branches: list<BranchMoves>, totals: MoveCounts, directions: Directions}, directions_by_branch: array<int, Directions>, outcomes: array{closing: Outcome, loss: Outcome}, outcomes_by_branch: array<int, array{closing: Outcome, loss: Outcome}>, narratives: array<string, array{analisa: string, kesimpulan: string, rekomendasi: string}|null>}
     */
    public function build(User $user, ?int $branchId, ?string $from, ?string $to): array
    {
        $names = $this->permittedBranches($user);
        $includesUnassigned = $this->seesAllBranches($user);

        $rows = DB::table('leads as l')
            ->whereNull('l.archived_at')
            ->when($from, fn ($query) => $query->whereDate('l.lead_created_on', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('l.lead_created_on', '<=', $to))
            ->groupBy('l.source_branch_id')
            ->selectRaw('l.source_branch_id as branch_id, '.LeadCountSql::STAGES.', '.LeadCountSql::COMPLETE.', '.LeadCountSql::FOLLOW_UP_SET)
            ->get()
            ->keyBy(fn (object $row): string => (string) $row->branch_id);

        $branches = [];
        foreach ($names as $id => $name) {
            $branches[] = ['id' => $id, 'name' => $name, ...$this->counts($rows->get((string) $id))];
        }
        usort($branches, fn (array $a, array $b): int => $b['total'] <=> $a['total'] ?: strcasecmp($a['name'], $b['name']));
        if ($includesUnassigned && $rows->has('')) {
            $branches[] = ['id' => null, 'name' => 'Tanpa cabang sumber', ...$this->counts($rows->get(''))];
        }

        $totals = self::COUNTS;
        $selected = self::COUNTS;
        foreach ($branches as $branch) {
            foreach (array_keys(self::COUNTS) as $key) {
                $totals[$key] += $branch[$key];
                if ($branch['id'] === $branchId) {
                    $selected[$key] = $branch[$key];
                }
            }
        }
        if ($branchId === null) {
            $selected = $totals;
        }

        $active = $from || $to ? $this->activeCounts($names, $includesUnassigned, $branchId) : $selected;

        // Key 0 holds results without a source branch.
        $outcomeCounts = [];
        $outcomeRows = DB::table('leads as l')
            ->whereNotNull('l.outcome')
            ->whereNotNull('l.outcome_factor')
            ->when($from, fn ($query) => $query->whereDate('l.outcome_recorded_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('l.outcome_recorded_at', '<=', $to))
            ->groupBy('l.source_branch_id', 'l.outcome', 'l.outcome_factor')
            ->selectRaw('l.source_branch_id as branch_id, l.outcome, l.outcome_factor, COUNT(*) as total')
            ->get();
        foreach ($outcomeRows as $row) {
            $permitted = $row->branch_id === null ? $includesUnassigned : isset($names[(int) $row->branch_id]);
            if ($permitted) {
                $outcomeCounts[(int) $row->branch_id][$row->outcome][$row->outcome_factor] = (int) $row->total;
            }
        }
        $outcomesByBranch = array_map(fn (array $counts): array => $this->outcomes([$counts]), $outcomeCounts);
        $outcomes = $this->outcomes($branchId === null ? array_values($outcomeCounts) : [$outcomeCounts[$branchId] ?? []]);

        [$moves, $directionsByBranch] = $this->moves($names, $includesUnassigned, $branchId, $from, $to);
        $selectedName = $branchId === null ? null : ($names[$branchId] ?? null);

        return [
            'generated_at' => now()->toIso8601String(),
            'branches' => $branches,
            'totals' => $totals,
            'selected' => $selected,
            'active_total' => $active['total'],
            'moves' => $moves,
            'directions_by_branch' => $directionsByBranch,
            'outcomes' => $outcomes,
            'outcomes_by_branch' => $outcomesByBranch,
            'narratives' => BodNarrative::build($branches, $totals, $selected, $selectedName, $outcomes, $moves, $from || $to ? $active['hot'] - $selected['hot'] : null),
        ];
    }

    /**
     * Active leads of the same branches whatever their lead date, including leads without one.
     *
     * @param  array<int, string>  $names
     * @return Counts
     */
    private function activeCounts(array $names, bool $includesUnassigned, ?int $branchId): array
    {
        return $this->counts(DB::table('leads as l')
            ->whereNull('l.archived_at')
            ->when($branchId !== null, fn ($query) => $query->where('l.source_branch_id', $branchId))
            ->when(! $includesUnassigned, fn ($query) => $query->whereIn('l.source_branch_id', array_keys($names)))
            ->selectRaw(LeadCountSql::STAGES)
            ->first());
    }

    /**
     * Leads that changed stage group in the period, by the date of the move and whatever their lead date.
     * Counts are distinct leads, with the definitions of the stage-move report in Statistik. Arrivals are left out.
     *
     * @param  array<int, string>  $names
     * @return array{array{since: string|null, branches: list<BranchMoves>, totals: MoveCounts, directions: Directions}, array<int, Directions>} the second holds directions by branch, key 0 for leads without one
     */
    private function moves(array $names, bool $includesUnassigned, ?int $branchId, ?string $from, ?string $to): array
    {
        $fromRank = LeadCountSql::stageRank('t.from_stage');
        $toRank = LeadCountSql::stageRank('t.to_stage');
        $query = fn (): Builder => DB::table('lead_stage_transitions as t')
            ->join('leads as l', 'l.id', '=', 't.lead_id')
            ->whereNull('l.archived_at')
            ->where('t.is_entry', false)
            ->whereRaw("{$fromRank} <> {$toRank}")
            ->when($from, fn (Builder $moved) => $moved->whereDate('t.changed_at', '>=', $from))
            ->when($to, fn (Builder $moved) => $moved->whereDate('t.changed_at', '<=', $to))
            ->when(! $includesUnassigned, fn (Builder $moved) => $moved->whereIn('l.source_branch_id', array_keys($names)));

        $up = "{$toRank} > {$fromRank}";
        $rows = $query()->groupBy('l.source_branch_id')
            ->selectRaw("l.source_branch_id as branch_id, COUNT(DISTINCT CASE WHEN {$up} THEN t.lead_id END) as up, COUNT(DISTINCT CASE WHEN {$up} AND {$fromRank} > 0 THEN t.lead_id END) as advanced, COUNT(DISTINCT CASE WHEN {$fromRank} = 0 THEN t.lead_id END) as marked, COUNT(DISTINCT CASE WHEN {$up} AND {$toRank} = 3 THEN t.lead_id END) as hot, COUNT(DISTINCT CASE WHEN {$toRank} = 4 THEN t.lead_id END) as closing, COUNT(DISTINCT CASE WHEN {$toRank} < {$fromRank} THEN t.lead_id END) as down")
            ->get()
            ->keyBy(fn (object $row): string => (string) $row->branch_id);

        $branches = [];
        $totals = self::MOVES;
        foreach ($names + ($rows->has('') ? ['' => 'Tanpa cabang sumber'] : []) as $id => $name) {
            $counts = array_map('intval', array_intersect_key((array) $rows->get((string) $id), self::MOVES)) + self::MOVES;
            $counts = ['up' => $counts['up'], 'advanced' => $counts['advanced'], 'marked' => $counts['marked'], 'hot' => $counts['hot'], 'closing' => $counts['closing'], 'down' => $counts['down']];
            $branches[] = ['id' => $id === '' ? null : $id, 'name' => $name, ...$counts];
            foreach ($counts as $key => $count) {
                $totals[$key] += $count;
            }
        }
        usort($branches, fn (array $a, array $b): int => (int) ($a['id'] === null) <=> (int) ($b['id'] === null) ?: $b['up'] <=> $a['up'] ?: strcasecmp($a['name'], $b['name']));

        $directions = [];
        $byBranch = [];
        $stage = fn (string $group): string => $group === 'none' ? 'unclassified' : $group;
        foreach ($query()->selectRaw('l.source_branch_id as branch_id, '.LeadCountSql::stageGroup('t.from_stage').' as from_group, '.LeadCountSql::stageGroup('t.to_stage').' as to_group, COUNT(DISTINCT t.lead_id) as total')->groupByRaw('1, 2, 3')->get() as $row) {
            [$start, $end, $id] = [$stage((string) $row->from_group), $stage((string) $row->to_group), (int) $row->branch_id];
            $byBranch[$id][$start][$end] = (int) $row->total;
            if ($branchId === null || $branchId === $id) {
                $directions[$start][$end] = ($directions[$start][$end] ?? 0) + (int) $row->total;
            }
        }
        $since = DB::table('lead_stage_transitions')->min('changed_at');

        return [[
            'since' => $since === null ? null : Carbon::parse((string) $since)->timezone((string) config('app.timezone'))->toDateString(),
            'branches' => $branches,
            'totals' => $totals,
            'directions' => $directions,
        ], $byBranch];
    }

    private function seesAllBranches(User $user): bool
    {
        return $user->role === 'admin' || ($user->role === 'bod' && $user->bod_all_branches);
    }

    /** @return Counts */
    private function counts(?object $row): array
    {
        $values = (array) $row;

        return [
            'total' => (int) ($values['total'] ?? 0),
            'cold' => (int) ($values['cold'] ?? 0),
            'warm' => (int) ($values['warm'] ?? 0),
            'hot' => (int) ($values['hot'] ?? 0),
            'closing' => (int) ($values['closing'] ?? 0),
            'unclassified' => (int) ($values['unclassified'] ?? 0),
            'complete' => (int) ($values['complete'] ?? 0),
            'scheduled' => (int) ($values['follow_up_set'] ?? 0),
        ];
    }

    /**
     * Factors sorted by count; ties keep the category order of LeadOutcomeFactors.
     *
     * @param  list<array<string, array<string, int>>>  $groups
     * @return array{closing: Outcome, loss: Outcome}
     */
    private function outcomes(array $groups): array
    {
        $build = function (string $outcome) use ($groups): array {
            $factors = [];
            foreach (LeadOutcomeFactors::forOutcome($outcome) as $key => $label) {
                $factors[] = ['key' => $key, 'label' => $label, 'count' => array_sum(array_map(fn (array $group): int => $group[$outcome][$key] ?? 0, $groups))];
            }
            usort($factors, fn (array $a, array $b): int => $b['count'] <=> $a['count']);

            return ['total' => array_sum(array_column($factors, 'count')), 'factors' => $factors];
        };

        return ['closing' => $build('closing'), 'loss' => $build('loss')];
    }
}
