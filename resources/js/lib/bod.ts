export type StageKey = 'cold' | 'warm' | 'hot' | 'closing' | 'unclassified';
export type Counts = Record<StageKey, number> & {
    total: number;
    complete: number;
    scheduled: number;
};
export type BranchCounts = Counts & { id: number | null; name: string };
export type Outcome = {
    total: number;
    factors: { key: string; label: string; count: number }[];
};
export type Note = {
    analisa: string;
    kesimpulan: string;
    rekomendasi: string;
};
export type MoveCounts = {
    up: number;
    /** Leads that moved up from a marked stage. */
    advanced: number;
    /** Leads marked for the first time; part of `up`. */
    marked: number;
    hot: number;
    closing: number;
    down: number;
};
export type Moves = {
    /** First day with recorded moves. */
    since: string | null;
    branches: (MoveCounts & { id: number | null; name: string })[];
    totals: MoveCounts;
    /** Leads per start and end stage, for the selected branches. */
    directions: Partial<Record<StageKey, Partial<Record<StageKey, number>>>>;
};
type CsCounts = Record<StageKey, number> & {
    total: number;
    complete: number;
    followed: number;
    scheduled: number;
    /** Part of `scheduled`. */
    overdue: number;
    up: number;
    advanced: number;
    marked: number;
    down: number;
};
/** One active CS account, or (id null) all leads without a linked CS. */
export type CsRow = CsCounts & {
    key: string;
    /** Only an account and a recorded name stand for one person. */
    kind: 'account' | 'name' | 'pair' | 'unlinked';
    id: number | null;
    name: string | null;
    branch: string;
    /** Leads this account updated in the period, whoever they belong to. */
    worked: number | null;
    outcomes: { closing: Outcome; loss: Outcome };
};
type CsGroup = {
    branch: string;
    total: number;
    causes: {
        reason: string;
        label: string;
        /** As written in the sheet, or "A dan B" for a pair. */
        name: string | null;
        total: number;
        closing: number;
    }[];
};
export type CsReport = {
    rows: CsRow[];
    /** Leads with two CS names, per branch and pair. */
    pairs: CsGroup[];
    /** Why leads have no linked CS, per branch. */
    unlinked: CsGroup[];
    totals: CsCounts & { worked: number };
    accounts: number;
    active_accounts: number;
};
export type Report = {
    generated_at: string;
    branches: BranchCounts[];
    totals: Counts;
    selected: Counts;
    /** Active leads of the selected branches, whatever their lead date. */
    active_total: number;
    moves: Moves;
    cs: CsReport;
    outcomes: { closing: Outcome; loss: Outcome };
    narratives: Record<'ringkasan' | 'cabang' | 'cs' | 'hasil', Note | null>;
};
export type Period = 'today' | 'yesterday' | 'month' | 'custom' | 'all';
export type Filters = {
    branch: number | null;
    period: Period;
    from: string | null;
    to: string | null;
};

/** Fixed order; `dark` is the lighter step used on the green stage. */
export const STAGES: {
    key: StageKey;
    label: string;
    light: string;
    dark: string;
}[] = [
    { key: 'cold', label: 'Cold', light: '#577B94', dark: '#6F9DBD' },
    { key: 'warm', label: 'Warm', light: '#C99C4E', dark: '#D9A94F' },
    { key: 'hot', label: 'Hot', light: '#C66048', dark: '#D9694F' },
    { key: 'closing', label: 'Closing', light: '#187364', dark: '#2F9C86' },
    {
        key: 'unclassified',
        label: 'Belum ditandai',
        light: '#C3C6BF',
        dark: '#A9AEA6',
    },
];

/** From unmarked to Closing, so a move to the right is a move up. */
export const MOVE_STAGES = [STAGES[4], ...STAGES.slice(0, 4)];

export const PERIODS: { key: Period; label: string }[] = [
    { key: 'today', label: 'Hari ini' },
    { key: 'yesterday', label: 'Kemarin' },
    { key: 'month', label: 'Bulan ini' },
    { key: 'all', label: 'Seluruh periode' },
];

export const formatNumber = (value: number) => value.toLocaleString('id-ID');

/** A ratio without a denominator is unknown, not zero. */
export const formatPercent = (value: number, total: number) =>
    total > 0
        ? `${((value / total) * 100).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 })}%`
        : '—';

export const share = (value: number, total: number) =>
    total > 0 ? (value / total) * 100 : 0;

/** Column shading: a darker cell holds a larger count within its column. */
export const heat = (color: string, value: number, highest: number) => ({
    background: highest
        ? `color-mix(in srgb, ${color} ${Math.round(6 + (value / highest) * 44)}%, white)`
        : undefined,
});

const MONTHS = 'Jan Feb Mar Apr Mei Jun Jul Agu Sep Okt Nov Des'.split(' ');

export function periodLabel(from: string | null, to: string | null): string {
    if (!from || !to) return 'Seluruh periode';
    const [fromYear, fromMonth, fromDay] = from.split('-').map(Number);
    const [toYear, toMonth, toDay] = to.split('-').map(Number);
    const end = `${toDay} ${MONTHS[toMonth - 1]} ${toYear}`;
    if (from === to) return end;
    if (fromYear !== toYear) {
        return `${fromDay} ${MONTHS[fromMonth - 1]} ${fromYear} – ${end}`;
    }
    return fromMonth === toMonth
        ? `${fromDay}–${end}`
        : `${fromDay} ${MONTHS[fromMonth - 1]} – ${end}`;
}

export function filterQuery(filters: Filters): Record<string, string> {
    return {
        ...(filters.branch ? { branch: String(filters.branch) } : {}),
        ...(filters.period === 'month' ? {} : { period: filters.period }),
        ...(filters.period === 'custom'
            ? { from: filters.from ?? '', to: filters.to ?? '' }
            : {}),
    };
}
