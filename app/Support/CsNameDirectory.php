<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Sheet names that match no active account but are still understood: names an admin recorded as "CS tanpa akun",
 * and two known CS names written together. Shared by the BOD dashboard and the review list in Akun.
 */
final class CsNameDirectory
{
    /**
     * @param  array<string, string>  $recorded  Recorded name by "branch|key".
     * @param  array<string, string>  $display  Account or recorded name by "branch|key", aliases included.
     * @param  array<string, true>  $known  Every CS name key of any branch, since CS help other branches.
     */
    private function __construct(private readonly array $recorded, private readonly array $display, private readonly array $known) {}

    public static function load(): self
    {
        $recorded = [];
        foreach (DB::table('cs_names_without_account')->get(['branch_id', 'name', 'name_key']) as $row) {
            $recorded[$row->branch_id.'|'.$row->name_key] = (string) $row->name;
        }
        $display = $recorded;
        $accounts = DB::table('users')->where('role', 'cs')->orderBy('active')->get(['id', 'name', 'branch_id'])->keyBy('id');
        foreach (DB::table('cs_source_name_aliases')->get(['user_id', 'branch_id', 'source_name_key']) as $alias) {
            if (isset($accounts[$alias->user_id])) {
                $display[$alias->branch_id.'|'.CsName::key((string) $alias->source_name_key)] = (string) $accounts[$alias->user_id]->name;
            }
        }
        foreach ($accounts as $account) {
            $display[$account->branch_id.'|'.CsName::key((string) $account->name)] = (string) $account->name;
        }
        $known = [];
        foreach (array_keys($display) as $key) {
            $known[explode('|', $key, 2)[1]] = true;
        }

        return new self($recorded, $display, $known);
    }

    /** @return array<string, string> */
    public function recorded(): array
    {
        return $this->recorded;
    }

    public function withoutAccount(?int $branchId, ?string $name): ?string
    {
        return $this->recorded[$branchId.'|'.CsName::key($name)] ?? null;
    }

    /** "A dan B" when the text holds exactly two known CS names, whatever their order; otherwise null. */
    public function pair(?int $branchId, ?string $name): ?string
    {
        $names = [];
        foreach (preg_split('/[,\/&+]|\sdan\s/iu', (string) $name) ?: [] as $part) {
            $keys = isset($this->known[CsName::key($part)]) ? [$part] : (preg_split('/\s+/u', $part, -1, PREG_SPLIT_NO_EMPTY) ?: []);
            foreach ($keys as $key) {
                $key = CsName::key($key);
                // "CRM" is a remark in the sheet, not a person.
                if ($key === 'crm') {
                    continue;
                }
                if (! isset($this->known[$key])) {
                    return null;
                }
                $label = $this->display[$branchId.'|'.$key] ?? Str::title($key);
                $names[CsName::key($label)] = $label;
            }
        }
        ksort($names);

        return count($names) === 2 ? implode(' dan ', $names) : null;
    }
}
