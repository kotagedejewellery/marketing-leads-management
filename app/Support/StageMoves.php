<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/** Stage moves on the BOD dashboard, with the definitions of the stage-move report in Statistik. */
final class StageMoves
{
    /** Moves (t) between stage groups by active leads (l) in the period. Arrivals are left out. */
    public static function query(?string $from, ?string $to): Builder
    {
        return DB::table('lead_stage_transitions as t')
            ->join('leads as l', 'l.id', '=', 't.lead_id')
            ->whereNull('l.archived_at')
            ->where('t.is_entry', false)
            ->whereRaw(LeadCountSql::stageRank('t.from_stage').' <> '.LeadCountSql::stageRank('t.to_stage'))
            ->when($from, fn (Builder $moved) => $moved->whereDate('t.changed_at', '>=', $from))
            ->when($to, fn (Builder $moved) => $moved->whereDate('t.changed_at', '<=', $to));
    }

    /**
     * Distinct leads that moved up, moved up from a marked stage, were marked first, reached Hot or Closing, or moved down.
     *
     * @return literal-string
     */
    public static function counts(): string
    {
        $from = LeadCountSql::stageRank('t.from_stage');
        $to = LeadCountSql::stageRank('t.to_stage');
        $up = "{$to} > {$from}";

        return "COUNT(DISTINCT CASE WHEN {$up} THEN t.lead_id END) as up, COUNT(DISTINCT CASE WHEN {$up} AND {$from} > 0 THEN t.lead_id END) as advanced, COUNT(DISTINCT CASE WHEN {$from} = 0 THEN t.lead_id END) as marked, COUNT(DISTINCT CASE WHEN {$up} AND {$to} = 3 THEN t.lead_id END) as hot, COUNT(DISTINCT CASE WHEN {$to} = 4 THEN t.lead_id END) as closing, COUNT(DISTINCT CASE WHEN {$to} < {$from} THEN t.lead_id END) as down";
    }
}
