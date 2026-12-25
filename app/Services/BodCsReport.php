<?php

namespace App\Services;

use App\Models\User;
use App\Support\CsName;
use App\Support\LeadCountSql;
use App\Support\LeadFollowUp;
use App\Support\LeadOutcomeFactors;
use App\Support\StageMoves;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * Counts per CS for the BOD dashboard. A lead belongs to the CS named in the sheet, or to its assigned CS when
 * that name is empty, as in the CS filter of Leads and Statistik. Leads that match no active account of their
 * branch share one closing row, so the rows always add up to the branch totals; "unlinked" explains it per branch.
 *
 * @phpstan-type Outcome array{total: int, factors: list<array{key: string, label: string, count: int}>}
 * @phpstan-type CsCounts array{total: int, cold: int, warm: int, hot: int, closing: int, unclassified: int, complete: int, followed: int, scheduled: int, overdue: int, up: int, advanced: int, marked: int, down: int}
 * @phpstan-type CsRow array{id: int|null, name: string|null, branch: string, total: int, cold: int, warm: int, hot: int, closing: int, unclassified: int, complete: int, followed: int, scheduled: int, overdue: int, up: int, advanced: int, marked: int, down: int, worked: int|null, outcomes: array{closing: Outcome, loss: Outcome}}
 * @phpstan-type Cause array{reason: string, label: string, name: string|null, total: int, closing: int}
 * @phpstan-type UnlinkedRow array{branch: string, total: int, causes: list<Cause>, row: CsRow}
 * @phpstan-type CsReport array{rows: list<CsRow>, unlinked: list<UnlinkedRow>, totals: array{total: int, cold: int, warm: int, hot: int, closing: int, unclassified: int, complete: int, followed: int, scheduled: int, overdue: int, up: int, advanced: int, marked: int, down: int, worked: int}, accounts: int, active_accounts: int}
 */
class BodCsReport
{
    private const LEADS = ['total' => 0, 'cold' => 0, 'warm' => 0, 'hot' => 0, 'closing' => 0, 'unclassified' => 0, 'complete' => 0, 'followed' => 0, 'scheduled' => 0, 'overdue' => 0];

    private const MOVES = ['up' => 0, 'advanced' => 0, 'marked' => 0, 'down' => 0];

    /** @var array<string, string> */
    private const REASONS = [
        'unknown' => 'Nama belum dikenal',
        'inactive' => 'Akun CS tidak aktif',
        'ambiguous' => 'Nama cocok dengan beberapa akun',
        'empty' => 'Nama CS kosong',
        'owner' => 'Nama CS kosong, CS utama tidak aktif di cabang ini',
        'branch' => 'Cabang sumber kosong',
    ];

    public const NO_BRANCH = 'Tanpa cabang sumber';

    /** Whose lead it is, before the sheet name is matched to an account. */
    private const OWNER = "l.source_branch_id as branch_id, l.imported_cs_name as cs_name, CASE WHEN l.imported_cs_name IS NULL OR l.imported_cs_name = '' THEN l.assigned_user_id END as owner_id";

    public function __construct(private readonly BodReport $report) {}

    /** @return CsReport */
    public function build(User $user, ?int $branchId, ?string $from, ?string $to): array
    {
        $names = $this->report->permittedBranches($user);
        if ($branchId !== null) {
            $names = array_intersect_key($names, [$branchId => true]);
        }
        $includesUnassigned = $branchId === null && $this->report->seesAllBranches($user);
        $scoped = fn (Builder $query): Builder => $query
            ->when(! $includesUnassigned, fn (Builder $leads) => $leads->whereIn('l.source_branch_id', array_keys($names)));

        $all = DB::table('users')->where('role', 'cs')->whereIn('branch_id', array_keys($names))
            ->orderBy('name')->get(['id', 'name', 'branch_id', 'active'])->keyBy('id');
        $accounts = $all->filter(fn (stdClass $account): bool => (bool) $account->active);
        $byName = [];
        foreach ($all as $account) {
            $byName[$account->branch_id.'|'.CsName::key((string) $account->name)][(int) $account->id] = true;
        }
        foreach (DB::table('cs_source_name_aliases')->whereIn('user_id', $all->keys())->get(['user_id', 'branch_id', 'source_name_key']) as $alias) {
            if ((int) $all[$alias->user_id]->branch_id === (int) $alias->branch_id) {
                $byName[$alias->branch_id.'|'.CsName::key((string) $alias->source_name_key)][(int) $alias->user_id] = true;
            }
        }
        // Accounts, active or not, that a lead points to.
        $owners = fn (stdClass $row): array => $row->owner_id !== null
            ? [(int) $row->owner_id]
            : array_keys($byName[$row->branch_id.'|'.CsName::key($row->cs_name)] ?? []);
        // Account id, or "branch:<id>" for a lead without exactly one active account.
        $key = function (stdClass $row) use ($accounts, $owners): int|string {
            $matches = array_values(array_filter($owners($row), fn (int $id): bool => $accounts->has($id)));

            return count($matches) === 1 ? $matches[0] : 'branch:'.$row->branch_id;
        };
        $reason = fn (stdClass $row): string => match (true) {
            $row->branch_id === null => 'branch',
            $row->owner_id !== null => 'owner',
            CsName::key($row->cs_name) === '' => 'empty',
            $owners($row) === [] => 'unknown',
            count(array_filter($owners($row), fn (int $id): bool => $accounts->has($id))) > 1 => 'ambiguous',
            default => 'inactive',
        };

        $counts = [];
        $add = function (int|string $row, object $values, array $keys) use (&$counts): void {
            foreach (array_keys($keys) as $name) {
                $counts[$row][$name] = ($counts[$row][$name] ?? 0) + (int) $values->{$name};
            }
        };
        $leads = $scoped(DB::table('leads as l'))
            ->leftJoinSub(LeadFollowUp::activities()->select('fa.lead_id')->distinct(), 'f', 'f.lead_id', '=', 'l.id')
            ->whereNull('l.archived_at')
            ->when($from, fn (Builder $query) => $query->whereDate('l.lead_created_on', '>=', $from))
            ->when($to, fn (Builder $query) => $query->whereDate('l.lead_created_on', '<=', $to))
            ->selectRaw(self::OWNER.', '.LeadCountSql::STAGES.', '.LeadCountSql::COMPLETE.', COUNT(f.lead_id) as followed, COUNT(l.next_follow_up_at) as scheduled, COALESCE(SUM(CASE WHEN l.next_follow_up_at <= ? THEN 1 ELSE 0 END), 0) as overdue', [now()])
            ->groupByRaw('1, 2, 3')->get();
        $causes = [];
        foreach ($leads as $row) {
            $id = $key($row);
            $add($id, $row, self::LEADS);
            if (is_string($id)) {
                $why = $reason($row);
                $name = trim((string) $row->cs_name);
                $cause = $why.'|'.CsName::key($name);
                $causes[$id][$cause] ??= ['reason' => $why, 'label' => self::REASONS[$why], 'name' => $name === '' ? null : $name, 'total' => 0, 'closing' => 0];
                $causes[$id][$cause]['total'] += (int) $row->total;
                $causes[$id][$cause]['closing'] += (int) $row->closing;
            }
        }
        foreach ($scoped(StageMoves::query($from, $to))->selectRaw(self::OWNER.', '.StageMoves::counts())->groupByRaw('1, 2, 3')->get() as $row) {
            $add($key($row), $row, self::MOVES);
        }

        $outcomes = [];
        $results = $scoped(DB::table('leads as l'))
            ->whereNotNull('l.outcome')->whereNotNull('l.outcome_factor')
            ->when($from, fn (Builder $query) => $query->whereDate('l.outcome_recorded_at', '>=', $from))
            ->when($to, fn (Builder $query) => $query->whereDate('l.outcome_recorded_at', '<=', $to))
            ->selectRaw(self::OWNER.', l.outcome, l.outcome_factor, COUNT(*) as total')
            ->groupByRaw('1, 2, 3, 4, 5')->get();
        foreach ($results as $row) {
            $id = $key($row);
            $outcomes[$id][$row->outcome][$row->outcome_factor] = ($outcomes[$id][$row->outcome][$row->outcome_factor] ?? 0) + (int) $row->total;
        }

        // Work follows the account that saved the update and its date, whoever the lead belongs to.
        $work = fn (): Builder => LeadFollowUp::activities()->whereIn('fa.actor_id', $accounts->keys())
            ->when($from, fn (Builder $query) => $query->whereDate('fa.created_at', '>=', $from))
            ->when($to, fn (Builder $query) => $query->whereDate('fa.created_at', '<=', $to));
        $worked = $work()->groupBy('fa.actor_id')->selectRaw('fa.actor_id, COUNT(DISTINCT fa.lead_id) as total')->pluck('total', 'actor_id');

        $rows = [];
        foreach ($accounts as $id => $account) {
            $rows[] = $this->row((int) $id, (string) $account->name, $names[(int) $account->branch_id], $counts[$id] ?? [], (int) ($worked[$id] ?? 0), $outcomes[$id] ?? []);
        }
        usort($rows, fn (array $a, array $b): int => $b['total'] <=> $a['total'] ?: strcasecmp((string) $a['name'], (string) $b['name']));
        $unlinked = [];
        $merged = [];
        $mergedOutcomes = [];
        foreach ($names + ($includesUnassigned ? ['' => self::NO_BRANCH] : []) as $id => $name) {
            $branch = "branch:{$id}";
            if (! isset($counts[$branch]) && ! isset($outcomes[$branch])) {
                continue;
            }
            $list = array_values($causes[$branch] ?? []);
            usort($list, fn (array $a, array $b): int => $b['total'] <=> $a['total']);
            $row = $this->row(null, null, $name, $counts[$branch] ?? [], null, $outcomes[$branch] ?? []);
            $unlinked[] = ['branch' => $name, 'total' => $row['total'], 'causes' => $list, 'row' => $row];
            foreach ($counts[$branch] ?? [] as $count => $value) {
                $merged[$count] = ($merged[$count] ?? 0) + $value;
            }
            foreach ($outcomes[$branch] ?? [] as $outcome => $factors) {
                foreach ($factors as $factor => $value) {
                    $mergedOutcomes[$outcome][$factor] = ($mergedOutcomes[$outcome][$factor] ?? 0) + $value;
                }
            }
        }
        if ($unlinked !== []) {
            $branches = count(array_filter($unlinked, fn (array $branch): bool => $branch['branch'] !== self::NO_BRANCH));
            $label = count($unlinked) === 1 ? $unlinked[0]['branch'] : $branches.' cabang'.($branches < count($unlinked) ? ' dan tanpa cabang' : '');
            $rows[] = $this->row(null, null, $label, $merged, null, $mergedOutcomes);
        }

        $totals = [...self::LEADS, ...self::MOVES];
        foreach ($rows as $row) {
            foreach (array_keys($totals) as $name) {
                $totals[$name] += $row[$name];
            }
        }

        return [
            'rows' => $rows,
            'unlinked' => $unlinked,
            'totals' => [...$totals, 'worked' => $work()->distinct()->count('fa.lead_id')],
            'accounts' => $accounts->count(),
            'active_accounts' => $worked->count(),
        ];
    }

    /**
     * @param  array<string, int>  $counts
     * @param  array<string, array<string, int>>  $outcomes
     * @return CsRow
     */
    private function row(?int $id, ?string $name, string $branch, array $counts, ?int $worked, array $outcomes): array
    {
        return [
            'id' => $id, 'name' => $name, 'branch' => $branch,
            'total' => $counts['total'] ?? 0, 'cold' => $counts['cold'] ?? 0, 'warm' => $counts['warm'] ?? 0, 'hot' => $counts['hot'] ?? 0, 'closing' => $counts['closing'] ?? 0,
            'unclassified' => $counts['unclassified'] ?? 0, 'complete' => $counts['complete'] ?? 0, 'followed' => $counts['followed'] ?? 0, 'scheduled' => $counts['scheduled'] ?? 0, 'overdue' => $counts['overdue'] ?? 0,
            'up' => $counts['up'] ?? 0, 'advanced' => $counts['advanced'] ?? 0, 'marked' => $counts['marked'] ?? 0, 'down' => $counts['down'] ?? 0,
            'worked' => $worked,
            'outcomes' => ['closing' => $this->outcome('closing', $outcomes['closing'] ?? []), 'loss' => $this->outcome('loss', $outcomes['loss'] ?? [])],
        ];
    }

    /**
     * Recorded reasons only, most frequent first.
     *
     * @param  array<string, int>  $counts
     * @return Outcome
     */
    private function outcome(string $outcome, array $counts): array
    {
        arsort($counts);
        $factors = [];
        foreach ($counts as $key => $count) {
            $factors[] = ['key' => $key, 'label' => LeadOutcomeFactors::label($outcome, $key), 'count' => $count];
        }

        return ['total' => array_sum($counts), 'factors' => $factors];
    }
}
