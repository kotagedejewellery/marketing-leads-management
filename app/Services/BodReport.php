<?php

namespace App\Services;

use App\Models\User;
use App\Support\BodNarrative;
use App\Support\LeadCountSql;
use App\Support\LeadOutcomeFactors;
use Illuminate\Support\Facades\DB;

/**
 * Aggregates for the BOD dashboard. Nothing here selects a lead row, name, or contact.
 *
 * @phpstan-type Counts array{total: int, cold: int, warm: int, hot: int, closing: int, unclassified: int, complete: int, scheduled: int}
 * @phpstan-type BranchCounts array{id: int|null, name: string, total: int, cold: int, warm: int, hot: int, closing: int, unclassified: int, complete: int, scheduled: int}
 * @phpstan-type Outcome array{total: int, factors: list<array{key: string, label: string, count: int}>}
 */
class BodReport
{
    private const COUNTS = ['total' => 0, 'cold' => 0, 'warm' => 0, 'hot' => 0, 'closing' => 0, 'unclassified' => 0, 'complete' => 0, 'scheduled' => 0];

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
     * @return array{generated_at: string, branches: list<BranchCounts>, totals: Counts, selected: Counts, active_total: int, outcomes: array{closing: Outcome, loss: Outcome}, outcomes_by_branch: array<int, array{closing: Outcome, loss: Outcome}>, narratives: array<string, array{analisa: string, kesimpulan: string, rekomendasi: string}|null>}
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

        $selectedName = $branchId === null ? null : ($names[$branchId] ?? null);

        return [
            'generated_at' => now()->toIso8601String(),
            'branches' => $branches,
            'totals' => $totals,
            'selected' => $selected,
            'active_total' => $active['total'],
            'outcomes' => $outcomes,
            'outcomes_by_branch' => $outcomesByBranch,
            'narratives' => BodNarrative::build($branches, $totals, $selected, $selectedName, $outcomes, $from || $to ? $active['hot'] - $selected['hot'] : null),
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
