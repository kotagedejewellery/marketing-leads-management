<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Records a lead's stage moves. A change by the same person within five minutes of their previous move on the
 * lead is a quick correction: it is merged into that move, and a move that ends where it started is removed.
 */
class StageTransitionRecorder
{
    public const MERGE_WINDOW_SECONDS = 300;

    public function record(int $leadId, ?string $fromStage, ?string $toStage, ?int $actorId, CarbonInterface $at, string $source = 'live'): void
    {
        if ($fromStage === $toStage) {
            return;
        }

        DB::table('leads')->where('id', $leadId)->lockForUpdate()->value('id');
        $previous = DB::table('lead_stage_transitions')
            ->where('lead_id', $leadId)
            ->where('changed_at', '<=', $at)
            ->orderByDesc('changed_at')
            ->orderByDesc('id')
            ->first(['id', 'is_entry', 'from_stage', 'changed_by', 'changed_at']);

        if ($previous
            && ! $previous->is_entry
            && $actorId !== null
            && (int) $previous->changed_by === $actorId
            && Carbon::parse($previous->changed_at)->diffInSeconds($at, true) <= self::MERGE_WINDOW_SECONDS) {
            $previous->from_stage === $toStage
                ? DB::table('lead_stage_transitions')->where('id', $previous->id)->delete()
                : DB::table('lead_stage_transitions')->where('id', $previous->id)->update(['to_stage' => $toStage, 'changed_at' => $at]);

            return;
        }

        DB::table('lead_stage_transitions')->insert([
            'lead_id' => $leadId,
            'is_entry' => false,
            'from_stage' => $fromStage,
            'to_stage' => $toStage,
            'changed_by' => $actorId,
            'changed_at' => $at,
            'source' => $source,
        ]);
    }
}
