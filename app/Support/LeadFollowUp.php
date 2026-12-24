<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

final class LeadFollowUp
{
    /**
     * Recorded follow-ups: lead updates saved by a CS account. Imports, syncs and admin edits do not count,
     * and next_follow_up_at is only a plan.
     */
    public static function activities(): Builder
    {
        return DB::table('lead_activity as fa')
            ->join('users as fu', 'fu.id', '=', 'fa.actor_id')
            ->where('fu.role', 'cs')
            ->whereIn('fa.action', ['Lead diperbarui', 'Hasil akhir lead diperbarui']);
    }
}
