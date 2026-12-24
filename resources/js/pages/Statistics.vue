<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ArrowDown,
    ArrowRight,
    ArrowUp,
    CalendarClock,
    CheckCircle2,
    ChevronRight,
    ClipboardCheck,
    Plus,
    UsersRound,
    X,
} from '@lucide/vue';
import { useMediaQuery } from '@vueuse/core';
import { computed, ref, watch } from 'vue';
import { isReversedRange, reversedRangeMessage } from '@/lib/lead-period';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';

const props = defineProps<{
    stats: {
        total: number;
        cold: number;
        warm: number;
        hot: number;
        closing: number;
        unclassified: number;
    };
    quality: {
        total: number;
        complete: number;
        follow_up_set: number;
        needs_qualification: number;
        without_follow_up: number;
    };
    outcomes: {
        closing: {
            total: number;
            factors: {
                key: string;
                label: string;
                count: number;
                active_count: number;
            }[];
        };
        loss: {
            total: number;
            factors: {
                key: string;
                label: string;
                count: number;
                active_count: number;
            }[];
        };
    };
    outcomePeriod: { from: string | null; to: string | null };
    branches: Array<{ id: number; name: string }>;
    filters: { branch: number | null; cs_user_id: number | null };
    csAccounts: Array<{
        id: number;
        name: string;
        branch_id: number;
        branch_name: string;
    }>;
    workload: Array<{
        id: number | null;
        name: string;
        lead_count: number;
        is_unassigned_source_branch?: boolean;
    }>;
    transitions: Array<{ from: string; to: string; count: number }>;
    transitionsSince: string | null;
    transitionSummary: { up: number; down: number; entry: number };
    panel: {
        key: string;
        total: number;
        per_page: number;
        current_page: number;
        last_page: number;
        data: Array<{
            id: number;
            name: string | null;
            contact_raw: string | null;
            cs_name: string | null;
            lead_created_on: string | null;
            current_stage: string | null;
            next_follow_up_at: string | null;
            moved_at: string | null;
        }>;
    } | null;
}>();

const isAdmin = usePage().props.auth.user?.role === 'admin';
const outcomeDateFrom = ref(props.outcomePeriod.from || '');
const outcomeDateTo = ref(props.outcomePeriod.to || '');
const outcomeDatesReversed = computed(() =>
    isReversedRange(outcomeDateFrom.value, outcomeDateTo.value),
);
const branch = ref(props.filters.branch ? String(props.filters.branch) : '');
const csUserId = ref(
    props.filters.cs_user_id ? String(props.filters.cs_user_id) : '',
);
// CS choices follow the chosen branch; picking a CS while all branches are shown selects its branch.
const csAccountGroups = computed(() => {
    const groups = new Map<string, typeof props.csAccounts>();
    for (const account of props.csAccounts) {
        if (branch.value && account.branch_id !== Number(branch.value)) {
            continue;
        }
        groups.set(account.branch_name, [
            ...(groups.get(account.branch_name) ?? []),
            account,
        ]);
    }

    return [...groups].map(([branchName, accounts]) => ({
        branchName,
        accounts,
    }));
});
const csAccountFor = (id: string | number | null) =>
    props.csAccounts.find((account) => account.id === Number(id));
watch(branch, (value) => {
    const account = csAccountFor(csUserId.value);
    if (value && account && account.branch_id !== Number(value)) {
        csUserId.value = '';
    }
});
watch(csUserId, (value) => {
    const account = csAccountFor(value);
    if (isAdmin && account && !branch.value) {
        branch.value = String(account.branch_id);
    }
});
const appliedCsName = computed(
    () => csAccountFor(props.filters.cs_user_id)?.name || '',
);
const withCsFilter = (params: URLSearchParams) => {
    if (props.filters.cs_user_id) {
        params.set('cs_user_id', String(props.filters.cs_user_id));
    }

    return params;
};
const selectedBranchName = computed(
    () =>
        props.branches.find((item) => item.id === Number(branch.value))?.name ||
        'Semua cabang',
);
const workloadTitle = computed(() =>
    branch.value ? 'Ringkasan cabang' : 'Beban per cabang',
);
const workloadDescription = computed(() =>
    branch.value
        ? 'Jumlah lead aktif dari cabang sumber yang dipilih.'
        : 'Jumlah lead aktif berdasarkan cabang sumber.',
);
const stages = computed(() => [
    {
        key: 'clicked',
        label: 'Cold',
        note: 'Klik saja',
        value: props.stats.cold,
    },
    {
        key: 'warm',
        label: 'Warm',
        note: 'Tanya-Tanya atau pricelist',
        value: props.stats.warm,
    },
    {
        key: 'hot',
        label: 'Hot',
        note: 'Datang offline atau diskusi online',
        value: props.stats.hot,
    },
    {
        key: 'closing_repeat',
        label: 'Closing',
        note: 'Closing / Repeat Order',
        value: props.stats.closing,
    },
    {
        key: 'none',
        label: 'Belum ditandai',
        note: 'Tahap belum dipilih saat input atau impor',
        value: props.stats.unclassified,
    },
]);
const outcomeReports = computed(() => [
    {
        key: 'closing',
        title: 'Faktor Closing',
        description: 'Kenapa customer deal.',
        total: props.outcomes.closing.total,
        factors: props.outcomes.closing.factors,
    },
    {
        key: 'loss',
        title: 'Faktor Loss',
        description: 'Kenapa customer tidak melanjutkan.',
        total: props.outcomes.loss.total,
        factors: props.outcomes.loss.factors,
    },
]);
const percentage = (value: number, total = props.stats.total) =>
    total ? `${Math.round((value / total) * 100)}%` : '0%';
const outcomePeriodText = computed(() => {
    if (outcomeDateFrom.value && outcomeDateTo.value) {
        return `${outcomeDateFrom.value} s.d. ${outcomeDateTo.value}`;
    }

    return outcomeDateFrom.value
        ? `sejak ${outcomeDateFrom.value}`
        : outcomeDateTo.value
          ? `sampai ${outcomeDateTo.value}`
          : 'seluruh periode';
});
const applyOutcomePeriod = () => {
    if (outcomeDatesReversed.value) return;
    router.get(
        '/statistics',
        {
            branch: isAdmin && branch.value ? branch.value : undefined,
            cs_user_id: csUserId.value || undefined,
            outcome_date_from: outcomeDateFrom.value || undefined,
            outcome_date_to: outcomeDateTo.value || undefined,
        },
        { preserveScroll: true, preserveState: true, replace: true },
    );
};
const outcomeLeadsHref = (outcome: string, factor: string) => {
    const params = new URLSearchParams({ outcome, outcome_factor: factor });
    if (isAdmin && branch.value) {
        params.set('branch', branch.value);
    }

    return `/leads?${withCsFilter(params).toString()}`;
};
// Leads opened from a statistic carry the applied period, so the list matches the count.
const periodLeadsHref = (filters: Record<string, string>) => {
    const params = new URLSearchParams(filters);
    if (props.outcomePeriod.from) {
        params.set('lead_date_from', props.outcomePeriod.from);
    }
    if (props.outcomePeriod.to) {
        params.set('lead_date_to', props.outcomePeriod.to);
    }

    return `/leads?${withCsFilter(params).toString()}`;
};
const workloadLeadsHref = (item: (typeof props.workload)[number]) =>
    periodLeadsHref(
        item.is_unassigned_source_branch
            ? { source_branch_missing: '1' }
            : { branch: String(item.id) },
    );
const stageGroupLabels: Record<string, string> = {
    entry: 'Masuk langsung',
    none: 'Belum ditandai',
    cold: 'Cold',
    warm: 'Warm',
    hot: 'Hot',
    closing: 'Closing',
};
const transitionLeadsHref = (transition: { from: string; to: string }) => {
    const params = new URLSearchParams({
        transition: `${transition.from}:${transition.to}`,
    });
    if (isAdmin && props.filters.branch) {
        params.set('branch', String(props.filters.branch));
    }
    if (props.outcomePeriod.from) {
        params.set('transition_date_from', props.outcomePeriod.from);
    }
    if (props.outcomePeriod.to) {
        params.set('transition_date_to', props.outcomePeriod.to);
    }

    return `/leads?${withCsFilter(params).toString()}`;
};
// Stage-move data starts on transitionsSince; only a period starting earlier is incomplete.
const transitionsIncomplete = computed(
    () =>
        !props.transitionsSince ||
        Boolean(
            props.outcomePeriod.from &&
            props.outcomePeriod.from < props.transitionsSince,
        ),
);
const stageGroupRank: Record<string, number> = {
    none: 0,
    cold: 1,
    warm: 2,
    hot: 3,
    closing: 4,
};
type StageMove = (typeof props.transitions)[number];
// Moves read as a sales funnel: grouped by origin stage in funnel order, destinations nearest first.
const byOrigin = (moves: StageMove[], direction: 1 | -1) => {
    const origins = new Map<string, StageMove[]>();
    for (const move of [...moves].sort(
        (a, b) =>
            stageGroupRank[a.from] - stageGroupRank[b.from] ||
            direction * (stageGroupRank[a.to] - stageGroupRank[b.to]),
    )) {
        origins.set(move.from, [...(origins.get(move.from) ?? []), move]);
    }

    return [...origins].map(([from, items]) => ({ from, items }));
};
const transitionGroups = computed(() => {
    const moves = props.transitions.filter((item) => item.from !== 'entry');

    return {
        up: byOrigin(
            moves.filter(
                (item) => stageGroupRank[item.to] > stageGroupRank[item.from],
            ),
            1,
        ),
        down: byOrigin(
            moves.filter(
                (item) => stageGroupRank[item.to] < stageGroupRank[item.from],
            ),
            -1,
        ),
        entry: props.transitions
            .filter((item) => item.from === 'entry')
            .sort((a, b) => stageGroupRank[a.to] - stageGroupRank[b.to]),
    };
});
const transitionColumns = computed(() => [
    {
        key: 'up',
        title: 'Naik tahap',
        icon: ArrowUp,
        tone: 'text-[#49654e]',
        total: props.transitionSummary.up,
        origins: transitionGroups.value.up,
        empty: 'Tidak ada lead yang naik tahap.',
    },
    {
        key: 'down',
        title: 'Turun tahap',
        icon: ArrowDown,
        tone: 'text-[#865124]',
        total: props.transitionSummary.down,
        origins: transitionGroups.value.down,
        empty: 'Tidak ada lead yang turun tahap.',
    },
]);
// The stage and stage-move rows open a read-only panel; its key lives in the URL so Back from a lead restores it.
const panelKey = ref(props.panel?.key || '');
const panelLoading = ref(false);
const isWide = useMediaQuery('(min-width: 640px)');
const appliedFilters = () => ({
    branch: isAdmin && props.filters.branch ? props.filters.branch : undefined,
    cs_user_id: props.filters.cs_user_id || undefined,
    outcome_date_from: props.outcomePeriod.from || undefined,
    outcome_date_to: props.outcomePeriod.to || undefined,
});
const visitPanel = (key: string, page = 1, replace = false) =>
    router.get(
        '/statistics',
        {
            ...appliedFilters(),
            panel: key || undefined,
            panel_page: key && page > 1 ? page : undefined,
        },
        {
            only: ['panel'],
            preserveState: true,
            preserveScroll: true,
            replace,
            onStart: () => (panelLoading.value = true),
            onFinish: () => (panelLoading.value = false),
        },
    );
const openPanel = (key: string) => {
    panelKey.value = key;
    visitPanel(key);
};
const setPanelOpen = (open: boolean) => {
    if (open) return;
    panelKey.value = '';
    visitPanel('', 1, true);
};
const panelData = computed(() =>
    props.panel && props.panel.key === panelKey.value ? props.panel : null,
);
const panelInfo = computed(() => {
    const [kind, first, second] = panelKey.value.split(':');
    if (kind === 'stage') {
        const stage = stages.value.find((item) => item.key === first);
        return {
            title: stage ? `Tahap ${stage.label}` : 'Tahap',
            count: stage?.value ?? 0,
            leadsHref: stageLeadsHref(first),
        };
    }
    if (kind === 'branch') {
        const item = props.workload.find((row) =>
            first === 'none'
                ? row.is_unassigned_source_branch
                : row.id === Number(first),
        );
        return {
            title: item?.name || 'Cabang',
            count: item?.lead_count ?? 0,
            leadsHref: item
                ? workloadLeadsHref(item)
                : periodLeadsHref({ branch: first }),
        };
    }
    const transition = { from: first, to: second };
    return {
        title: `${stageGroupLabels[first] || first} → ${stageGroupLabels[second] || second}`,
        count:
            props.transitions.find(
                (item) => item.from === first && item.to === second,
            )?.count ?? 0,
        leadsHref: transitionLeadsHref(transition),
    };
});
// Stage and branch lists follow the lead date; stage-move lists follow the date the lead moved.
const panelScope = computed(() => {
    const kind = panelKey.value.split(':')[0];
    const branchName =
        isAdmin && kind !== 'branch'
            ? `${props.branches.find((item) => item.id === props.filters.branch)?.name || 'Semua cabang'} · `
            : '';
    const csName = appliedCsName.value ? `CS ${appliedCsName.value} · ` : '';
    const dateBasis =
        kind === 'transition' ? 'Tanggal perpindahan' : 'Tanggal lead';

    return `${branchName}${csName}${dateBasis} ${outcomePeriodText.value}`;
});
const leadStageLabel = (value: string | null) =>
    ({
        clicked: 'Klik saja',
        asked: 'Tanya-Tanya',
        price_list: 'Sampai Pricelist',
        offline: 'Datang Offline',
        online: 'Diskusi Online',
        closing_repeat: 'Closing / Repeat Order',
    })[value || ''] || 'Belum ditandai';
const formatLeadDate = (value: string | null) =>
    value
        ? new Intl.DateTimeFormat('id-ID', {
              day: '2-digit',
              month: 'short',
              year: 'numeric',
          }).format(new Date(`${value}T12:00:00`))
        : 'Tanggal belum tercatat';
const formatFollowUp = (value: string | null) =>
    value
        ? `Follow-up ${new Intl.DateTimeFormat('id-ID', {
              day: '2-digit',
              month: 'short',
              hour: '2-digit',
              minute: '2-digit',
          }).format(new Date(value.replace(' ', 'T')))}`
        : 'Belum ada follow-up';
const stageLeadsHref = (stage: string) =>
    periodLeadsHref(
        isAdmin && props.filters.branch
            ? { stage, branch: String(props.filters.branch) }
            : { stage },
    );
</script>

<template>
    <Head title="Statistik" />
    <section class="kgj-page">
        <div
            class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
        >
            <div>
                <h1 class="kgj-title">Kesiapan tindak lanjut.</h1>
                <p class="kgj-subtitle">
                    Ringkasan pekerjaan yang perlu dituntaskan pada lead dalam
                    cakupan akses Anda.
                </p>
                <p
                    v-if="isAdmin || appliedCsName"
                    class="mt-2 text-sm text-kgj-muted"
                >
                    Cakupan statistik:
                    <strong class="text-kgj-ink"
                        >{{ isAdmin ? selectedBranchName : ''
                        }}{{ isAdmin && appliedCsName ? ' · ' : ''
                        }}{{
                            appliedCsName ? `CS ${appliedCsName}` : ''
                        }}</strong
                    >
                </p>
            </div>
        </div>

        <form
            class="kgj-surface mt-7 flex flex-col gap-3 p-4 sm:flex-row sm:items-end"
            @submit.prevent="applyOutcomePeriod"
        >
            <label
                v-if="isAdmin"
                class="grid flex-1 gap-2 text-sm font-semibold"
                >Cabang sumber<select v-model="branch" class="kgj-input">
                    <option value="">Semua cabang</option>
                    <option
                        v-for="item in branches"
                        :key="item.id"
                        :value="String(item.id)"
                    >
                        {{ item.name }}
                    </option>
                </select></label
            >
            <label
                v-if="csAccounts.length"
                class="grid flex-1 gap-2 text-sm font-semibold"
                >Nama CS<select v-model="csUserId" class="kgj-input">
                    <option value="">Semua CS</option>
                    <optgroup
                        v-for="group in csAccountGroups"
                        :key="group.branchName"
                        :label="group.branchName"
                    >
                        <option
                            v-for="account in group.accounts"
                            :key="account.id"
                            :value="String(account.id)"
                        >
                            {{ account.name }}
                        </option>
                    </optgroup>
                </select></label
            >
            <label class="grid flex-1 gap-2 text-sm font-semibold"
                >Periode dari<input
                    v-model="outcomeDateFrom"
                    :aria-invalid="outcomeDatesReversed"
                    aria-describedby="outcome-date-error"
                    class="kgj-input"
                    type="date"
            /></label>
            <label class="grid flex-1 gap-2 text-sm font-semibold"
                >Periode sampai<input
                    v-model="outcomeDateTo"
                    :aria-invalid="outcomeDatesReversed"
                    aria-describedby="outcome-date-error"
                    class="kgj-input"
                    type="date"
            /></label>
            <button class="kgj-button-primary" type="submit">
                Terapkan filter
            </button>
            <Link
                v-if="outcomeDateFrom || outcomeDateTo || branch || csUserId"
                class="kgj-button-secondary text-center"
                href="/statistics"
            >
                Reset
            </Link>
        </form>
        <p
            v-if="outcomeDatesReversed"
            id="outcome-date-error"
            class="mt-2 text-sm text-kgj-rose"
            role="alert"
        >
            {{ reversedRangeMessage }}
        </p>
        <p class="mt-2 text-xs leading-5 text-kgj-muted">
            Ringkasan, tahap, dan beban cabang memakai tanggal lead; lead tanpa
            tanggal tidak ikut saat periode dipilih. Laporan Closing dan Loss
            memakai tanggal hasil akhir dicatat. Filter Nama CS memakai Nama CS
            sumber di spreadsheet, sama seperti filter CS di halaman Leads.
        </p>

        <section
            class="kgj-surface mt-8 overflow-hidden"
            aria-label="Ringkasan kualitas data"
        >
            <dl
                class="grid divide-y divide-kgj-line sm:grid-cols-3 sm:divide-x sm:divide-y-0"
            >
                <div class="px-5 py-5 sm:px-7">
                    <dt class="text-sm text-kgj-muted">Lead tersedia</dt>
                    <dd class="mt-1 text-2xl font-semibold tabular-nums">
                        {{ quality.total }}
                    </dd>
                </div>
                <div class="px-5 py-5 sm:px-7">
                    <dt class="text-sm text-kgj-muted">Kualifikasi lengkap</dt>
                    <dd class="mt-1 text-2xl font-semibold tabular-nums">
                        {{ quality.complete }}
                        <span class="text-sm font-medium text-kgj-muted">{{
                            percentage(quality.complete, quality.total)
                        }}</span>
                    </dd>
                    <p
                        v-if="quality.needs_qualification"
                        class="mt-1 text-xs text-[#865124]"
                    >
                        {{ quality.needs_qualification }} perlu dilengkapi
                    </p>
                </div>
                <div class="px-5 py-5 sm:px-7">
                    <dt class="text-sm text-kgj-muted">Follow-up terjadwal</dt>
                    <dd class="mt-1 text-2xl font-semibold tabular-nums">
                        {{ quality.follow_up_set }}
                        <span class="text-sm font-medium text-kgj-muted">{{
                            percentage(quality.follow_up_set, quality.total)
                        }}</span>
                    </dd>
                    <p
                        v-if="quality.without_follow_up"
                        class="mt-1 text-xs text-[#865124]"
                    >
                        {{ quality.without_follow_up }} belum dijadwalkan
                    </p>
                </div>
            </dl>
        </section>

        <div
            class="mt-7 grid gap-7 xl:grid-cols-[minmax(0,1fr)_minmax(340px,0.72fr)]"
        >
            <section
                class="kgj-surface overflow-hidden"
                aria-labelledby="stages-heading"
            >
                <div class="px-5 py-5 sm:px-7">
                    <h2 id="stages-heading" class="text-lg font-semibold">
                        Sebaran tahap aktif
                    </h2>
                    <p class="mt-1 text-sm text-kgj-muted">
                        Komposisi tahap terakhir, bukan perhitungan konversi
                        antar tahap.
                    </p>
                </div>
                <div class="border-t border-kgj-line">
                    <button
                        v-for="stage in stages"
                        :key="stage.label"
                        type="button"
                        :aria-label="`Lihat ${stage.value} lead tahap ${stage.label}`"
                        aria-haspopup="dialog"
                        class="grid w-full cursor-pointer grid-cols-[minmax(0,1fr)_auto_auto_auto] items-center gap-4 border-b border-kgj-line px-5 py-4 text-left transition last:border-b-0 hover:bg-[#faf7ef] focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-kgj-gold sm:px-7"
                        @click="openPanel(`stage:${stage.key}`)"
                    >
                        <span>
                            <strong class="block text-sm">{{
                                stage.label
                            }}</strong>
                            <span class="mt-1 block text-xs text-kgj-muted">{{
                                stage.note
                            }}</span>
                        </span>
                        <span class="text-xs text-kgj-muted" aria-hidden="true"
                            >Lihat lead</span
                        >
                        <strong
                            class="min-w-12 text-right text-2xl font-bold tabular-nums"
                            >{{ percentage(stage.value) }}</strong
                        >
                        <span
                            class="min-w-12 text-right text-xs font-medium text-kgj-muted tabular-nums"
                            >{{ stage.value }} lead</span
                        >
                    </button>
                </div>
            </section>

            <section
                v-if="isAdmin"
                class="kgj-surface overflow-hidden"
                aria-labelledby="workload-heading"
            >
                <div class="px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-2">
                        <UsersRound class="size-5 text-kgj-gold-deep" />
                        <h2 id="workload-heading" class="text-lg font-semibold">
                            {{ workloadTitle }}
                        </h2>
                    </div>
                    <p class="mt-1 text-sm text-kgj-muted">
                        {{ workloadDescription }}
                    </p>
                </div>
                <ul
                    v-if="workload.length"
                    class="divide-y divide-kgj-line border-t border-kgj-line"
                >
                    <li v-for="branch in workload" :key="branch.name">
                        <button
                            type="button"
                            :aria-label="`Lihat ${branch.lead_count} lead ${branch.name}`"
                            aria-haspopup="dialog"
                            class="flex min-h-14 w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left transition hover:bg-[#faf7ef] focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-kgj-gold sm:px-7"
                            @click="
                                openPanel(
                                    `branch:${branch.is_unassigned_source_branch ? 'none' : branch.id}`,
                                )
                            "
                        >
                            <strong class="block text-sm">{{
                                branch.name
                            }}</strong>
                            <span class="flex items-center gap-3">
                                <span
                                    class="text-xs text-kgj-muted"
                                    aria-hidden="true"
                                    >Lihat lead</span
                                >
                                <strong class="text-lg tabular-nums"
                                    >{{ branch.lead_count }}
                                    <span
                                        class="text-xs font-medium text-kgj-muted"
                                        >lead</span
                                    ></strong
                                >
                            </span>
                        </button>
                    </li>
                </ul>
                <p
                    v-else
                    class="border-t border-kgj-line px-5 py-10 text-center text-sm text-kgj-muted sm:px-7"
                >
                    Belum ada cabang untuk dianalisis.
                </p>
            </section>

            <section
                v-else
                class="kgj-surface overflow-hidden"
                aria-labelledby="priority-heading"
            >
                <div class="p-5 sm:p-7">
                    <ClipboardCheck class="size-5 text-kgj-gold-deep" />
                    <h2
                        id="priority-heading"
                        class="mt-4 text-lg font-semibold"
                    >
                        Prioritas Anda
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-kgj-muted">
                        Mencakup lead yang Anda tangani, dampingi, atau tersedia
                        dari cabang Anda.
                    </p>
                </div>
                <div
                    v-if="
                        quality.needs_qualification > 0 ||
                        quality.without_follow_up > 0
                    "
                    class="divide-y divide-kgj-line border-t border-kgj-line"
                >
                    <Link
                        v-if="quality.needs_qualification > 0"
                        href="/leads?queue=needs_qualification"
                        class="flex min-h-16 items-center gap-3 px-5 py-4 transition hover:bg-[#faf7ef] sm:px-7"
                    >
                        <ClipboardCheck
                            class="size-5 shrink-0 text-kgj-gold-deep"
                        />
                        <span class="min-w-0 flex-1">
                            <strong class="block text-sm"
                                >Lengkapi kualifikasi</strong
                            >
                            <span class="mt-1 block text-xs text-kgj-muted"
                                >{{ quality.needs_qualification }} lead perlu
                                intent, waktu pakai, atau budget.</span
                            >
                        </span>
                        <ArrowRight class="size-4 shrink-0" />
                    </Link>
                    <Link
                        v-if="quality.without_follow_up > 0"
                        href="/leads?follow_up=none"
                        class="flex min-h-16 items-center gap-3 px-5 py-4 transition hover:bg-[#faf7ef] sm:px-7"
                    >
                        <CalendarClock
                            class="size-5 shrink-0 text-kgj-gold-deep"
                        />
                        <span class="min-w-0 flex-1">
                            <strong class="block text-sm"
                                >Jadwalkan follow-up</strong
                            >
                            <span class="mt-1 block text-xs text-kgj-muted"
                                >{{ quality.without_follow_up }} lead belum
                                memiliki jadwal tindak lanjut.</span
                            >
                        </span>
                        <ArrowRight class="size-4 shrink-0" />
                    </Link>
                </div>
                <p
                    v-if="
                        quality.needs_qualification === 0 &&
                        quality.without_follow_up === 0
                    "
                    class="flex items-center gap-2 border-t border-kgj-line px-5 py-4 text-sm font-semibold text-[#49654e] sm:px-7"
                >
                    <CheckCircle2 class="size-4" /> Semua lead siap
                    ditindaklanjuti.
                </p>
            </section>
        </div>

        <section
            class="kgj-surface mt-7 overflow-hidden"
            aria-labelledby="transitions-heading"
        >
            <div class="px-5 py-5 sm:px-7">
                <h2 id="transitions-heading" class="text-lg font-semibold">
                    Perpindahan tahap
                </h2>
                <p class="mt-1 text-sm text-kgj-muted">
                    Lead yang naik atau turun tahap pada periode ini, menurut
                    tanggal perpindahannya. Lead yang lompat tahap tercatat
                    langsung.
                </p>
                <p
                    v-if="transitionsIncomplete"
                    class="mt-2 text-xs text-[#865124]"
                >
                    {{
                        transitionsSince
                            ? `Data perpindahan tersedia sejak ${transitionsSince}; perpindahan sebelum tanggal itu tidak tercatat.`
                            : 'Belum ada data perpindahan tahap.'
                    }}
                </p>
            </div>
            <dl
                class="grid divide-y divide-kgj-line border-t border-kgj-line sm:grid-cols-3 sm:divide-x sm:divide-y-0"
            >
                <div
                    v-for="item in [
                        {
                            key: 'up',
                            label: 'Naik tahap',
                            icon: ArrowUp,
                            tone: 'text-[#49654e]',
                            value: transitionSummary.up,
                        },
                        {
                            key: 'down',
                            label: 'Turun tahap',
                            icon: ArrowDown,
                            tone: 'text-[#865124]',
                            value: transitionSummary.down,
                        },
                        {
                            key: 'entry',
                            label: 'Lead masuk',
                            icon: Plus,
                            tone: 'text-kgj-gold-deep',
                            value: transitionSummary.entry,
                        },
                    ]"
                    :key="item.key"
                    class="px-5 py-4 sm:px-7"
                >
                    <dt
                        class="flex items-center gap-1.5 text-sm text-kgj-muted"
                    >
                        <component
                            :is="item.icon"
                            class="size-4"
                            :class="item.tone"
                            aria-hidden="true"
                        />
                        {{ item.label }}
                    </dt>
                    <dd class="mt-1 text-2xl font-semibold tabular-nums">
                        {{ item.value.toLocaleString('id-ID') }}
                        <span class="text-sm font-medium text-kgj-muted"
                            >lead</span
                        >
                    </dd>
                </div>
            </dl>
            <template v-if="transitions.length">
                <div
                    class="grid divide-y divide-kgj-line border-t border-kgj-line lg:grid-cols-2 lg:divide-x lg:divide-y-0"
                >
                    <section
                        v-for="column in transitionColumns"
                        :key="column.key"
                        :aria-labelledby="`transitions-${column.key}-heading`"
                    >
                        <h3
                            :id="`transitions-${column.key}-heading`"
                            class="flex items-center gap-1.5 border-b border-kgj-line bg-[#f8f5ee] px-5 py-2.5 text-xs font-bold tracking-[0.12em] text-kgj-muted uppercase sm:px-7"
                        >
                            <component
                                :is="column.icon"
                                class="size-3.5"
                                :class="column.tone"
                                aria-hidden="true"
                            />
                            {{ column.title }}
                        </h3>
                        <template v-if="column.origins.length">
                            <section
                                v-for="origin in column.origins"
                                :key="origin.from"
                                :aria-labelledby="`transitions-${column.key}-${origin.from}`"
                                class="border-b border-kgj-line last:border-b-0"
                            >
                                <h4
                                    :id="`transitions-${column.key}-${origin.from}`"
                                    class="px-5 pt-4 pb-1 text-sm font-semibold sm:px-7"
                                >
                                    Dari {{ stageGroupLabels[origin.from] }}
                                    <span
                                        v-if="
                                            column.key === 'up' &&
                                            origin.from === 'none'
                                        "
                                        class="font-normal text-kgj-muted"
                                        >· baru ditandai</span
                                    >
                                </h4>
                                <ul class="pb-2">
                                    <li
                                        v-for="transition in origin.items"
                                        :key="`${transition.from}:${transition.to}`"
                                    >
                                        <button
                                            type="button"
                                            :aria-label="`Lihat ${transition.count} lead dari ${stageGroupLabels[transition.from]} ke ${stageGroupLabels[transition.to]}`"
                                            aria-haspopup="dialog"
                                            class="flex min-h-11 w-full cursor-pointer items-center justify-between gap-4 py-2 pr-5 pl-9 text-left transition hover:bg-[#faf7ef] focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-kgj-gold sm:pr-7 sm:pl-11"
                                            @click="
                                                openPanel(
                                                    `transition:${transition.from}:${transition.to}`,
                                                )
                                            "
                                        >
                                            <span
                                                class="flex min-w-0 items-center gap-2 text-sm"
                                            >
                                                <ArrowRight
                                                    class="size-4 shrink-0 text-kgj-gold-deep"
                                                    aria-hidden="true"
                                                />
                                                {{
                                                    stageGroupLabels[
                                                        transition.to
                                                    ]
                                                }}
                                            </span>
                                            <span
                                                class="flex items-center gap-3"
                                            >
                                                <span
                                                    class="text-xs text-kgj-muted"
                                                    aria-hidden="true"
                                                    >Lihat lead</span
                                                >
                                                <strong
                                                    class="min-w-16 text-right text-lg tabular-nums"
                                                    >{{ transition.count }}
                                                    <span
                                                        class="text-xs font-medium text-kgj-muted"
                                                        >lead</span
                                                    ></strong
                                                >
                                            </span>
                                        </button>
                                    </li>
                                </ul>
                            </section>
                        </template>
                        <p
                            v-else
                            class="px-5 py-6 text-sm text-kgj-muted sm:px-7"
                        >
                            {{ column.empty }}
                        </p>
                    </section>
                </div>
                <div
                    v-if="transitionGroups.entry.length"
                    class="flex flex-col gap-3 border-t border-kgj-line px-5 py-4 sm:flex-row sm:items-center sm:px-7"
                >
                    <h3
                        class="flex shrink-0 items-center gap-1.5 text-sm font-semibold"
                    >
                        <Plus
                            class="size-4 text-kgj-gold-deep"
                            aria-hidden="true"
                        />
                        Tahap saat lead masuk
                    </h3>
                    <ul class="flex flex-wrap gap-2">
                        <li
                            v-for="transition in transitionGroups.entry"
                            :key="transition.to"
                        >
                            <button
                                type="button"
                                :aria-label="`Lihat ${transition.count} lead yang masuk sebagai ${stageGroupLabels[transition.to]}`"
                                aria-haspopup="dialog"
                                class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-lg border border-kgj-line bg-kgj-paper px-3 text-sm transition hover:border-[#c3b28f] hover:bg-[#faf7ef] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-kgj-gold"
                                @click="
                                    openPanel(
                                        `transition:entry:${transition.to}`,
                                    )
                                "
                            >
                                {{ stageGroupLabels[transition.to] }}
                                <strong class="tabular-nums">{{
                                    transition.count.toLocaleString('id-ID')
                                }}</strong>
                            </button>
                        </li>
                    </ul>
                </div>
            </template>
            <p
                v-else
                class="border-t border-kgj-line px-5 py-10 text-center text-sm text-kgj-muted sm:px-7"
            >
                Belum ada perpindahan tahap pada periode ini.
            </p>
        </section>

        <section class="mt-7 grid gap-7 xl:grid-cols-2">
            <section
                v-for="report in outcomeReports"
                :key="report.key"
                class="kgj-surface overflow-hidden"
                :aria-labelledby="`${report.key}-factors-heading`"
            >
                <div class="px-5 py-5 sm:px-7">
                    <div class="flex items-baseline justify-between gap-4">
                        <div>
                            <h2
                                :id="`${report.key}-factors-heading`"
                                class="text-lg font-semibold"
                            >
                                {{ report.title }}
                            </h2>
                            <p class="mt-1 text-sm text-kgj-muted">
                                {{ report.description }}
                            </p>
                            <p class="mt-1 text-xs text-kgj-muted">
                                Hasil akhir dicatat
                                {{ outcomePeriodText }}. Termasuk lead yang
                                telah diarsipkan.
                            </p>
                        </div>
                        <strong class="text-2xl tabular-nums">
                            {{ report.total }}
                        </strong>
                    </div>
                </div>
                <dl class="divide-y divide-kgj-line border-t border-kgj-line">
                    <template
                        v-for="factor in report.factors"
                        :key="factor.key"
                    >
                        <Link
                            v-if="factor.active_count"
                            :href="outcomeLeadsHref(report.key, factor.key)"
                            class="flex items-center justify-between gap-4 px-5 py-3 transition hover:bg-[#faf7ef] sm:px-7"
                        >
                            <span class="min-w-0 text-sm leading-5">
                                {{ factor.label }}
                                <span class="block text-xs text-kgj-muted"
                                    >{{ factor.active_count }} aktif — buka
                                    daftar</span
                                >
                            </span>
                            <span
                                class="flex shrink-0 items-baseline gap-2 tabular-nums"
                            >
                                <strong class="text-sm">
                                    {{ percentage(factor.count, report.total) }}
                                </strong>
                                <span class="text-xs text-kgj-muted">
                                    {{ factor.count }} lead
                                </span>
                            </span>
                        </Link>
                        <div
                            v-else
                            class="flex items-center justify-between gap-4 px-5 py-3 sm:px-7"
                        >
                            <span class="text-sm leading-5">{{
                                factor.label
                            }}</span>
                            <span
                                class="flex shrink-0 items-baseline gap-2 tabular-nums"
                            >
                                <strong class="text-sm">
                                    {{ percentage(factor.count, report.total) }}
                                </strong>
                                <span class="text-xs text-kgj-muted">
                                    {{ factor.count }} lead
                                </span>
                            </span>
                        </div>
                    </template>
                </dl>
            </section>
        </section>

        <Sheet :open="Boolean(panelKey)" @update:open="setPanelOpen">
            <SheetContent
                :side="isWide ? 'right' : 'bottom'"
                :show-close-button="false"
                :class="
                    isWide
                        ? 'w-full gap-0 bg-kgj-paper p-0 sm:max-w-md'
                        : 'h-[85dvh] gap-0 rounded-t-2xl bg-kgj-paper p-0'
                "
            >
                <div
                    class="relative shrink-0 border-b border-kgj-line px-5 pt-5 pb-4 sm:px-6"
                >
                    <SheetHeader class="gap-1 p-0 pr-12 text-left">
                        <SheetTitle class="text-lg">
                            {{ panelInfo.title }}
                            <span
                                class="font-medium text-kgj-muted tabular-nums"
                                >·
                                {{ panelData?.total ?? panelInfo.count }}
                                lead</span
                            >
                        </SheetTitle>
                        <SheetDescription class="text-xs text-kgj-muted">
                            {{ panelScope }}
                        </SheetDescription>
                    </SheetHeader>
                    <button
                        class="absolute top-3 right-3 flex size-11 cursor-pointer items-center justify-center rounded-lg text-kgj-muted transition hover:bg-[#f3f0e8] hover:text-kgj-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-kgj-gold"
                        type="button"
                        aria-label="Tutup daftar lead"
                        @click="setPanelOpen(false)"
                    >
                        <X class="size-4" aria-hidden="true" />
                    </button>
                </div>
                <div
                    class="min-h-0 flex-1 overflow-y-auto overscroll-contain"
                    :aria-busy="panelLoading"
                >
                    <p
                        v-if="!panelData"
                        class="px-5 py-10 text-center text-sm text-kgj-muted sm:px-6"
                        role="status"
                    >
                        Memuat daftar lead…
                    </p>
                    <p
                        v-else-if="!panelData.data.length"
                        class="px-5 py-10 text-center text-sm text-kgj-muted sm:px-6"
                    >
                        Tidak ada lead pada periode ini.
                    </p>
                    <ul
                        v-else
                        class="divide-y divide-kgj-line transition-opacity"
                        :class="panelLoading ? 'opacity-60' : ''"
                    >
                        <li v-for="lead in panelData.data" :key="lead.id">
                            <Link
                                :href="`/leads/${lead.id}`"
                                class="flex min-h-16 items-center gap-3 px-5 py-3 transition hover:bg-[#faf7ef] focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-kgj-gold sm:px-6"
                            >
                                <span class="min-w-0 flex-1">
                                    <span
                                        class="flex items-baseline justify-between gap-3"
                                    >
                                        <strong class="truncate text-sm">{{
                                            lead.name || lead.contact_raw || '—'
                                        }}</strong>
                                        <span
                                            class="shrink-0 text-xs text-kgj-muted tabular-nums"
                                            >{{
                                                lead.moved_at
                                                    ? `Pindah ${formatLeadDate(lead.moved_at)}`
                                                    : formatLeadDate(
                                                          lead.lead_created_on,
                                                      )
                                            }}</span
                                        >
                                    </span>
                                    <span
                                        class="mt-0.5 block truncate text-xs text-kgj-muted tabular-nums"
                                        >{{
                                            lead.name && lead.contact_raw
                                                ? `${lead.contact_raw} · `
                                                : ''
                                        }}CS
                                        {{ lead.cs_name || 'belum ada' }}</span
                                    >
                                    <span
                                        class="mt-0.5 block truncate text-xs text-kgj-muted"
                                        >{{
                                            leadStageLabel(lead.current_stage)
                                        }}
                                        ·
                                        {{
                                            formatFollowUp(
                                                lead.next_follow_up_at,
                                            )
                                        }}</span
                                    >
                                </span>
                                <ChevronRight
                                    class="size-4 shrink-0 text-kgj-muted"
                                    aria-hidden="true"
                                />
                            </Link>
                        </li>
                    </ul>
                </div>
                <div
                    class="flex shrink-0 flex-col gap-3 border-t border-kgj-line px-5 py-4 pb-[calc(1rem_+_env(safe-area-inset-bottom))] sm:px-6"
                >
                    <div
                        v-if="panelData && panelData.last_page > 1"
                        class="flex items-center justify-between gap-3"
                    >
                        <button
                            type="button"
                            class="kgj-button-secondary"
                            :disabled="
                                panelLoading || panelData.current_page <= 1
                            "
                            @click="
                                visitPanel(
                                    panelKey,
                                    panelData.current_page - 1,
                                    true,
                                )
                            "
                        >
                            Sebelumnya
                        </button>
                        <span class="text-xs text-kgj-muted tabular-nums"
                            >Halaman {{ panelData.current_page }} dari
                            {{ panelData.last_page }}</span
                        >
                        <button
                            type="button"
                            class="kgj-button-secondary"
                            :disabled="
                                panelLoading ||
                                panelData.current_page >= panelData.last_page
                            "
                            @click="
                                visitPanel(
                                    panelKey,
                                    panelData.current_page + 1,
                                    true,
                                )
                            "
                        >
                            Berikutnya
                        </button>
                    </div>
                    <Link
                        :href="panelInfo.leadsHref"
                        class="inline-flex min-h-11 items-center justify-center gap-2 text-sm font-semibold text-kgj-gold-deep underline underline-offset-4 hover:text-kgj-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-kgj-gold"
                    >
                        Kelola di halaman Leads
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                </div>
            </SheetContent>
        </Sheet>
    </section>
</template>
