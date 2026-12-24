<?php

namespace App\Support;

/** Count definitions shared by Statistik and the BOD dashboard, so both always report the same numbers. */
final class LeadCountSql
{
    public const STAGES = "COUNT(*) as total, COALESCE(SUM(CASE WHEN l.current_stage = 'clicked' THEN 1 ELSE 0 END), 0) as cold, COALESCE(SUM(CASE WHEN l.current_stage IN ('asked', 'price_list') THEN 1 ELSE 0 END), 0) as warm, COALESCE(SUM(CASE WHEN l.current_stage IN ('offline', 'online') THEN 1 ELSE 0 END), 0) as hot, COALESCE(SUM(CASE WHEN l.current_stage = 'closing_repeat' THEN 1 ELSE 0 END), 0) as closing, COALESCE(SUM(CASE WHEN l.current_stage IS NULL THEN 1 ELSE 0 END), 0) as unclassified";

    public const COMPLETE = 'COALESCE(SUM(CASE WHEN l.intent_buying IS NOT NULL AND l.usage_date IS NOT NULL AND l.budget IS NOT NULL THEN 1 ELSE 0 END), 0) as complete';

    public const FOLLOW_UP_SET = 'COALESCE(SUM(CASE WHEN l.next_follow_up_at IS NOT NULL THEN 1 ELSE 0 END), 0) as follow_up_set';

    /**
     * Stage group of a stage column; an unmarked lead is "none".
     *
     * @param  literal-string  $column
     * @return literal-string
     */
    public static function stageGroup(string $column): string
    {
        return "CASE WHEN {$column} = 'clicked' THEN 'cold' WHEN {$column} IN ('asked', 'price_list') THEN 'warm' WHEN {$column} IN ('offline', 'online') THEN 'hot' WHEN {$column} = 'closing_repeat' THEN 'closing' ELSE 'none' END";
    }

    /**
     * Stage group order, from "Belum ditandai" (0) to Closing (4).
     *
     * @param  literal-string  $column
     * @return literal-string
     */
    public static function stageRank(string $column): string
    {
        return "CASE WHEN {$column} = 'clicked' THEN 1 WHEN {$column} IN ('asked', 'price_list') THEN 2 WHEN {$column} IN ('offline', 'online') THEN 3 WHEN {$column} = 'closing_repeat' THEN 4 ELSE 0 END";
    }
}
