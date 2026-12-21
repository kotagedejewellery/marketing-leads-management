<?php

namespace App\Console\Commands;

use App\Services\StageTransitionRecorder;
use Carbon\CarbonInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Rebuilds stage moves from before live recording started, by replaying each lead's milestone history
 * backwards from its current milestones. Without --apply it reports what would be written and rolls back.
 */
class BackfillStageTransitions extends Command
{
    protected $signature = 'leads:backfill-stage-transitions {--apply : Write the rebuilt moves instead of only reporting them}';

    protected $description = 'Backfill lead stage moves from lead history before live recording started';

    /** Milestones from lowest to highest, with the labels used in lead_activity. */
    private const MILESTONES = [
        'clicked' => 'Klik saja',
        'asked' => 'Tanya-Tanya',
        'price_list' => 'Sampai Pricelist',
        'offline' => 'Datang Offline',
        'online' => 'Diskusi Online',
        'closing_repeat' => 'Closing / Repeat Order',
    ];

    private const ENTRY_ACTIONS = ['Diimpor dari tab harian', 'Diimpor dari CSV/XLSX', 'Lead dibuat manual'];

    private const GROUP_LABELS = ['none' => 'Belum ditandai', 'cold' => 'Cold', 'warm' => 'Warm', 'hot' => 'Hot', 'closing' => 'Closing'];

    public function handle(StageTransitionRecorder $recorder): int
    {
        if (DB::table('lead_stage_transitions')->where('source', 'history')->exists()) {
            $this->error('Perpindahan dari riwayat sudah pernah diisi. Tidak ada data yang ditulis.');

            return self::FAILURE;
        }

        $apply = (bool) $this->option('apply');
        $firstLive = DB::table('lead_stage_transitions')->min('changed_at');
        $timezone = (string) config('app.timezone');
        $cutoff = $firstLive ? Carbon::parse($firstLive)->timezone($timezone) : now();
        $labels = array_flip(self::MILESTONES);
        $processed = 0;
        $skipped = [];

        DB::beginTransaction();
        try {
            DB::table('leads')->orderBy('id')->select(['id', 'current_stage', 'created_at'])->chunkById(500, function ($leads) use ($recorder, $cutoff, $timezone, $labels, &$processed, &$skipped): void {
                $ids = $leads->pluck('id')->all();
                $milestones = DB::table('lead_milestones')->whereIn('lead_id', $ids)->where('is_active', true)->get(['lead_id', 'milestone'])->groupBy('lead_id');
                $activities = DB::table('lead_activity')->whereIn('lead_id', $ids)
                    ->where(fn ($query) => $query->whereIn('action', self::ENTRY_ACTIONS)->orWhere('detail', 'like', '%diaktifkan%')->orWhere('detail', 'like', '%dihapus%'))
                    ->orderBy('id')
                    ->get(['lead_id', 'actor_id', 'action', 'detail', 'created_at'])
                    ->groupBy('lead_id');
                $entered = DB::table('lead_stage_transitions')->whereIn('lead_id', $ids)->where('is_entry', true)->pluck('lead_id')->flip();

                foreach ($leads as $lead) {
                    $leadId = (int) $lead->id;
                    $active = array_values(array_intersect(array_keys(self::MILESTONES), ($milestones[$leadId] ?? collect())->pluck('milestone')->all()));
                    if ($this->stage($active) !== $lead->current_stage) {
                        $skipped[$leadId] = 'penanda tahap tersimpan tidak cocok dengan tahap lead';

                        continue;
                    }

                    // Walk back from the current milestones to the state before each change.
                    $changes = [];
                    $state = $active;
                    $consistent = true;
                    foreach (($activities[$leadId] ?? collect())->reverse() as $activity) {
                        $after = $state;
                        foreach (array_reverse(explode('; ', (string) $activity->detail)) as $fragment) {
                            if (preg_match('/^(.+) (diaktifkan|dihapus)$/', $fragment, $match) !== 1 || ! isset($labels[$match[1]])) {
                                continue;
                            }
                            $milestone = $labels[$match[1]];
                            $isActive = in_array($milestone, $state, true);
                            if (($match[2] === 'diaktifkan') !== $isActive) {
                                $consistent = false;
                                break 2;
                            }
                            $state = $isActive ? array_values(array_diff($state, [$milestone])) : [...$state, $milestone];
                        }
                        $changes[] = ['activity' => $activity, 'from' => $this->stage($state), 'to' => $this->stage($after)];
                    }
                    if (! $consistent) {
                        $skipped[$leadId] = 'riwayat penanda tahap tidak konsisten';

                        continue;
                    }

                    $entry = ($activities[$leadId] ?? collect())->first(fn (\stdClass $activity): bool => in_array($activity->action, self::ENTRY_ACTIONS, true));
                    $enteredAt = Carbon::parse($entry->created_at ?? $lead->created_at)->timezone($timezone);
                    if (! isset($entered[$leadId]) && $enteredAt->lt($cutoff)) {
                        DB::table('lead_stage_transitions')->insert([
                            'lead_id' => $leadId,
                            'is_entry' => true,
                            'from_stage' => null,
                            'to_stage' => $this->stage($state),
                            'changed_by' => $entry->actor_id ?? null,
                            'changed_at' => $enteredAt,
                            'source' => 'history',
                        ]);
                    }
                    foreach (array_reverse($changes) as $change) {
                        $at = Carbon::parse($change['activity']->created_at)->timezone($timezone);
                        if ($at->lt($cutoff)) {
                            $actorId = $change['activity']->actor_id;
                            $recorder->record($leadId, $change['from'], $change['to'], $actorId === null ? null : (int) $actorId, $at, 'history');
                        }
                    }
                    $processed++;
                }
            });

            $this->report($apply, $cutoff, $processed, $skipped);
            $apply ? DB::commit() : DB::rollBack();
        } catch (\Throwable $exception) {
            DB::rollBack();
            throw $exception;
        }

        return self::SUCCESS;
    }

    /** @param list<string> $milestones */
    private function stage(array $milestones): ?string
    {
        foreach (array_reverse(array_keys(self::MILESTONES)) as $milestone) {
            if (in_array($milestone, $milestones, true)) {
                return $milestone;
            }
        }

        return null;
    }

    private function group(?string $stage): string
    {
        return match ($stage) {
            'clicked' => 'cold',
            'asked', 'price_list' => 'warm',
            'offline', 'online' => 'hot',
            'closing_repeat' => 'closing',
            default => 'none',
        };
    }

    /** @param array<int, string> $skipped */
    private function report(bool $apply, CarbonInterface $cutoff, int $processed, array $skipped): void
    {
        $rows = DB::table('lead_stage_transitions')->where('source', 'history')->get(['is_entry', 'from_stage', 'to_stage']);
        $moves = $rows->reject(fn (object $row): bool => (bool) $row->is_entry)
            ->map(fn (object $row): array => [$this->group($row->from_stage), $this->group($row->to_stage)])
            ->reject(fn (array $move): bool => $move[0] === $move[1])
            ->countBy(fn (array $move): string => self::GROUP_LABELS[$move[0]].' → '.self::GROUP_LABELS[$move[1]]);

        $this->info($apply ? 'Diterapkan: perpindahan dari riwayat telah ditulis.' : 'Uji coba: tidak ada data yang ditulis. Jalankan dengan --apply untuk menulis.');
        $this->line('Riwayat dipakai sampai sebelum: '.$cutoff->timezone(config('app.timezone'))->format('Y-m-d H:i:s'));
        $this->line("Lead diproses: {$processed}");
        $this->line('Baris Masuk langsung: '.$rows->filter(fn (object $row): bool => (bool) $row->is_entry)->count());
        $this->line('Perpindahan antar tahap: '.$moves->sum());
        foreach ($moves->sortKeys() as $direction => $count) {
            $this->line("  {$direction}: {$count}");
        }
        $this->line('Lead dilewati: '.count($skipped));
        foreach ($skipped as $leadId => $reason) {
            $this->line("  - Lead #{$leadId}: {$reason}");
        }
    }
}
