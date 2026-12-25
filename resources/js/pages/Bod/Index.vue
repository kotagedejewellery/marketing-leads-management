<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ChevronDown,
    Download,
    RefreshCw,
    Store,
    TriangleAlert,
    X,
} from '@lucide/vue';
import { useIntervalFn } from '@vueuse/core';
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import '../../../css/bod.css';
import BodBranchBars from '@/components/bod/BodBranchBars.vue';
import BodBranchMix from '@/components/bod/BodBranchMix.vue';
import BodBranchTable from '@/components/bod/BodBranchTable.vue';
import BodBrilliant from '@/components/bod/BodBrilliant.vue';
import BodCsStage from '@/components/bod/BodCsStage.vue';
import BodCsTable from '@/components/bod/BodCsTable.vue';
import BodFactors from '@/components/bod/BodFactors.vue';
import BodMoves from '@/components/bod/BodMoves.vue';
import BodNotes from '@/components/bod/BodNotes.vue';
import BodPeriodPicker from '@/components/bod/BodPeriodPicker.vue';
import BodRing from '@/components/bod/BodRing.vue';
import LogoutButton from '@/components/LogoutButton.vue';
import { Toaster } from '@/components/ui/sonner';
import {
    filterQuery,
    formatNumber,
    formatPercent,
    periodLabel,
    share,
    type Filters,
    type Period,
    type Report,
} from '@/lib/bod';

const props = defineProps<{
    filters: Filters;
    branchOptions: { id: number; name: string }[];
    report?: Report;
}>();
const page = usePage();
const user = computed(() => page.props.auth.user);

const TABS = [
    {
        key: 'ringkasan',
        label: 'Ringkasan',
        title: 'Ringkasan Eksekutif',
        note: 'Tahap terakhir lead dan prioritas tindak lanjut.',
    },
    {
        key: 'cabang',
        label: 'Cabang',
        title: 'Kinerja Cabang',
        note: 'Bandingkan tahap lead, kelengkapan kualifikasi, dan jadwal.',
    },
    {
        key: 'cs',
        label: 'CS',
        title: 'Kinerja CS',
        note: 'Lead, follow-up, dan jadwal per CS, untuk melihat di mana bantuan diperlukan.',
    },
    {
        key: 'hasil',
        label: 'Closing & Loss',
        title: 'Closing & Loss',
        note: 'Mengikuti tanggal hasil dicatat, termasuk lead yang sudah diarsipkan.',
    },
] as const;
type TabKey = (typeof TABS)[number]['key'];
const tabFromUrl = (): TabKey => {
    const value = new URLSearchParams(page.url.split('?')[1]).get('tab');

    return TABS.find((item) => item.key === value)?.key ?? 'ringkasan';
};
const tab = ref<TabKey>(tabFromUrl());
const currentTab = computed(
    () => TABS.find((item) => item.key === tab.value) ?? TABS[0],
);
const urlFor = (filters: Filters, key = tab.value) => {
    const query = new URLSearchParams({
        ...filterQuery(filters),
        ...(key === 'ringkasan' ? {} : { tab: key }),
    }).toString();

    return query ? `/bod?${query}` : '/bod';
};
const openTab = (key: TabKey) => {
    tab.value = key;
    router.replace({
        url: urlFor(props.filters, key),
        preserveScroll: true,
        preserveState: true,
    });
};
const onTabKey = (event: KeyboardEvent, index: number) => {
    const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
    if (!step) return;
    event.preventDefault();
    const next = TABS[(index + step + TABS.length) % TABS.length];
    openTab(next.key);
    void nextTick(() =>
        document.getElementById(`bod-tab-${next.key}`)?.focus(),
    );
};

const scope = computed(
    () => branchName.value ?? `${props.branchOptions.length} cabang`,
);
const loading = ref(false);
const failed = ref(false);
const wanted = ref<Filters>(props.filters);
const branchChoice = ref(props.filters.branch);
watch(
    () => props.filters.branch,
    (id) => (branchChoice.value = id),
);
const load = (filters: Filters) => {
    wanted.value = filters;
    const fail = () => {
        failed.value = true;
        branchChoice.value = props.filters.branch;

        return false;
    };
    router.get(
        urlFor(filters),
        {},
        {
            only: ['filters', 'report'],
            preserveScroll: true,
            preserveState: true,
            replace: true,
            onStart: () => {
                loading.value = true;
                failed.value = false;
            },
            onError: () => void fail(),
            onHttpException: fail,
            onNetworkError: fail,
            onFinish: () => (loading.value = false),
        },
    );
};
onMounted(() => {
    if (!props.report) load(props.filters);
});
const setBranch = (branch: number | null) => load({ ...props.filters, branch });
const toggleBranch = (id: number) =>
    setBranch(props.filters.branch === id ? null : id);
const setPeriod = (period: Period, from: string | null, to: string | null) =>
    load({ ...props.filters, period, from, to });

const branchName = computed(
    () =>
        props.branchOptions.find((item) => item.id === props.filters.branch)
            ?.name,
);
const exportUrl = computed(() => {
    const query = new URLSearchParams({
        ...filterQuery(props.filters),
        ...(tab.value === 'cs' ? { view: 'cs' } : {}),
    }).toString();

    return query ? `/bod/export?${query}` : '/bod/export';
});
const counts = computed(() => props.report?.selected);
const measures = computed(() => {
    const value = counts.value;

    return value
        ? [
              {
                  label: 'Tahap Closing',
                  count: value.closing,
                  hint: 'Lead yang sekarang berada di tahap Closing',
              },
              {
                  label: 'Kualifikasi lengkap',
                  count: value.complete,
                  hint: 'Kebutuhan, tanggal pakai, dan budget terisi',
              },
              {
                  label: 'Follow-up terjadwal',
                  count: value.scheduled,
                  hint: 'Termasuk jadwal yang sudah lewat',
              },
          ]
        : [];
});
const note = computed(() => props.report?.narratives[tab.value] ?? null);
const outcomeTotal = computed(() =>
    props.report
        ? props.report.outcomes.closing.total + props.report.outcomes.loss.total
        : 0,
);
// Work, moves and outcomes follow their own dates, so they can exist without new leads.
const hasCsData = computed(
    () =>
        props.report?.cs.rows.some(
            (row) =>
                row.total ||
                row.worked ||
                row.up ||
                row.down ||
                row.outcomes.closing.total ||
                row.outcomes.loss.total,
        ) ?? false,
);
const isEmpty = computed(() => {
    if (tab.value === 'hasil') return outcomeTotal.value === 0;

    return tab.value === 'cs' ? !hasCsData.value : counts.value?.total === 0;
});

// The page can stay open during a meeting, so it says when its numbers get old.
const STALE_MINUTES = 15;
const now = ref(Date.now());
useIntervalFn(() => (now.value = Date.now()), 30_000);
const age = computed(() =>
    props.report
        ? Math.floor(
              (now.value - Date.parse(props.report.generated_at)) / 60_000,
          )
        : 0,
);
const isStale = computed(() => age.value >= STALE_MINUTES);
const dataTime = computed(() =>
    props.report
        ? new Intl.DateTimeFormat('id-ID', {
              timeZone: 'Asia/Jakarta',
              day: 'numeric',
              month: 'long',
              year: 'numeric',
              hour: '2-digit',
              minute: '2-digit',
          }).format(new Date(props.report.generated_at))
        : '',
);
</script>

<template>
    <Head title="Dashboard BOD" />
    <div class="bod">
        <header class="bod-top">
            <Link href="/bod" class="bod-brand">
                <img
                    src="/brand/kotagede-jewellery.png"
                    alt="Kotagede Jewellery"
                />
                <span>Dashboard BOD</span>
            </Link>
            <div class="bod-tabs" role="tablist" aria-label="Bagian dashboard">
                <button
                    v-for="(item, index) in TABS"
                    :id="`bod-tab-${item.key}`"
                    :key="item.key"
                    type="button"
                    role="tab"
                    :aria-selected="tab === item.key"
                    aria-controls="bod-content"
                    :tabindex="tab === item.key ? 0 : -1"
                    @click="openTab(item.key)"
                    @keydown="onTabKey($event, index)"
                >
                    {{ item.label }}
                </button>
            </div>
            <div class="bod-account">
                <Link v-if="user.role === 'admin'" href="/dashboard"
                    ><ArrowLeft aria-hidden="true" /><span
                        >Lead Control</span
                    ></Link
                >
                <span v-else class="bod-user">{{ user.name }}</span>
                <LogoutButton />
            </div>
        </header>

        <main
            id="bod-content"
            role="tabpanel"
            :aria-labelledby="`bod-tab-${tab}`"
            :aria-busy="loading"
        >
            <div class="bod-stage">
                <BodBrilliant v-if="!report || tab !== 'ringkasan'" />
                <div class="bod-heading">
                    <div>
                        <h1>{{ currentTab.title }}</h1>
                        <p>{{ currentTab.note }}</p>
                    </div>
                    <div class="bod-filters">
                        <label class="bod-control">
                            <Store aria-hidden="true" />
                            <span class="sr-only">Cabang</span>
                            <select
                                v-model="branchChoice"
                                :disabled="loading"
                                @change="setBranch(branchChoice)"
                            >
                                <option :value="null">Semua cabang</option>
                                <option
                                    v-for="item in branchOptions"
                                    :key="item.id"
                                    :value="item.id"
                                >
                                    {{ item.name }}
                                </option>
                            </select>
                            <ChevronDown
                                class="bod-control-arrow"
                                aria-hidden="true"
                            />
                        </label>
                        <BodPeriodPicker
                            :filters="filters"
                            :disabled="loading"
                            @apply="setPeriod"
                        />
                        <a class="bod-export" :href="exportUrl" download
                            ><Download aria-hidden="true" />Ekspor CSV</a
                        >
                    </div>
                </div>

                <div v-if="failed" class="bod-alert" role="alert">
                    <TriangleAlert aria-hidden="true" />
                    <p>
                        <strong>Data belum berhasil dimuat.</strong>
                        {{
                            report
                                ? `Angka di bawah masih data ${dataTime} WIB untuk filter sebelumnya.`
                                : 'Periksa koneksi internet, lalu coba lagi. Jika tetap gagal, hubungi admin Lead Control.'
                        }}
                    </p>
                    <button type="button" @click="load(wanted)">
                        Coba lagi
                    </button>
                </div>

                <div
                    v-if="!report"
                    class="bod-skeleton"
                    :class="{ 'is-still': failed }"
                >
                    <span class="sr-only" role="status">{{
                        failed ? '' : 'Memuat data dashboard'
                    }}</span>
                    <i></i><i></i>
                </div>
                <div
                    v-else
                    class="bod-stage-body"
                    :class="{ 'is-loading': loading }"
                >
                    <div v-if="tab === 'ringkasan'" class="bod-overview">
                        <div class="bod-lead">
                            <p class="bod-lead-count">
                                <strong>{{
                                    formatNumber(report.selected.total)
                                }}</strong>
                                <span v-if="filters.from"
                                    >lead masuk
                                    {{
                                        periodLabel(filters.from, filters.to)
                                    }}</span
                                >
                                <span v-else>lead aktif di {{ scope }}</span>
                                <small v-if="filters.from"
                                    >dari
                                    {{ formatNumber(report.active_total) }}
                                    total lead aktif di {{ scope }}</small
                                >
                            </p>
                            <dl>
                                <div v-for="item in measures" :key="item.label">
                                    <dt>
                                        {{ item.label
                                        }}<small>{{ item.hint }}</small>
                                    </dt>
                                    <dd>
                                        <strong>{{
                                            formatNumber(item.count)
                                        }}</strong>
                                        <span>{{
                                            formatPercent(
                                                item.count,
                                                report.selected.total,
                                            )
                                        }}</span>
                                    </dd>
                                    <span class="bod-meter" aria-hidden="true"
                                        ><span
                                            :style="{
                                                width: `${share(item.count, report.selected.total)}%`,
                                            }"
                                        ></span
                                    ></span>
                                </div>
                            </dl>
                        </div>
                        <section aria-labelledby="bod-ring-title">
                            <h2 id="bod-ring-title" class="sr-only">
                                Komposisi lead
                            </h2>
                            <BodRing :counts="report.selected" />
                        </section>
                    </div>
                    <BodBranchMix
                        v-else-if="tab === 'cabang'"
                        :branches="report.branches"
                        :selected-id="filters.branch"
                    />
                    <BodCsStage
                        v-else-if="tab === 'cs'"
                        :report="report.cs"
                        :base="
                            filters.from
                                ? `lead masuk ${periodLabel(filters.from, filters.to)}`
                                : `lead aktif di ${scope}`
                        "
                    />
                    <section v-else class="bod-balance">
                        <h2 class="sr-only">Perbandingan hasil akhir</h2>
                        <p>
                            <strong>{{
                                formatNumber(report.outcomes.closing.total)
                            }}</strong>
                            <span
                                >hasil closing ·
                                {{
                                    formatPercent(
                                        report.outcomes.closing.total,
                                        outcomeTotal,
                                    )
                                }}</span
                            >
                        </p>
                        <p>
                            <strong>{{
                                formatNumber(report.outcomes.loss.total)
                            }}</strong>
                            <span
                                >hasil loss ·
                                {{
                                    formatPercent(
                                        report.outcomes.loss.total,
                                        outcomeTotal,
                                    )
                                }}</span
                            >
                        </p>
                        <div class="bod-balance-bar" aria-hidden="true">
                            <span
                                v-if="report.outcomes.closing.total"
                                class="is-closing"
                                :style="{
                                    flexGrow: report.outcomes.closing.total,
                                }"
                            ></span
                            ><span
                                v-if="report.outcomes.loss.total"
                                class="is-loss"
                                :style="{
                                    flexGrow: report.outcomes.loss.total,
                                }"
                            ></span>
                        </div>
                        <p class="bod-balance-note">
                            Persentase dari
                            {{ formatNumber(outcomeTotal) }} hasil yang dicatat.
                            Angka ini berbeda dari
                            {{ formatNumber(report.selected.closing) }} lead di
                            tahap Closing, yang mengikuti tanggal lead masuk.
                        </p>
                    </section>
                </div>
            </div>

            <div v-if="!report" class="bod-body bod-skeleton-body">
                <i></i><i></i>
            </div>
            <div v-else class="bod-body" :class="{ 'is-loading': loading }">
                <div v-if="isEmpty" class="bod-empty">
                    <h2>
                        {{
                            tab === 'hasil'
                                ? 'Belum ada hasil yang dicatat'
                                : 'Belum ada lead aktif'
                        }}
                    </h2>
                    <p>
                        {{
                            branchOptions.length
                                ? `Tidak ada data untuk ${branchName ?? 'semua cabang'}, ${periodLabel(filters.from, filters.to)}.`
                                : 'Akun ini belum diberi akses ke cabang mana pun. Hubungi admin Lead Control.'
                        }}
                    </p>
                    <button
                        v-if="
                            branchOptions.length &&
                            (filters.period !== 'all' || filters.branch)
                        "
                        type="button"
                        @click="
                            load({
                                branch: null,
                                period: 'all',
                                from: null,
                                to: null,
                            })
                        "
                    >
                        Lihat semua cabang, seluruh periode
                    </button>
                </div>

                <p
                    v-if="
                        branchName && (tab === 'ringkasan' || tab === 'cabang')
                    "
                    class="bod-chosen"
                >
                    <span
                        >Menampilkan <strong>{{ branchName }}</strong
                        >. Cabang lain tetap tampil sebagai pembanding.</span
                    >
                    <button type="button" @click="setBranch(null)">
                        <X aria-hidden="true" />Semua cabang
                    </button>
                </p>

                <div
                    v-if="tab === 'ringkasan' && report.totals.total"
                    class="bod-split"
                    :class="{ 'is-single': !note }"
                >
                    <BodBranchBars
                        :branches="report.branches"
                        :selected-id="filters.branch"
                        @select="toggleBranch"
                    />
                    <BodNotes v-if="note" :note="note" stacked />
                </div>
                <template v-if="tab === 'cabang'">
                    <BodBranchTable
                        v-if="report.totals.total"
                        :branches="report.branches"
                        :totals="report.totals"
                        :selected-id="filters.branch"
                        @select="toggleBranch"
                    />
                    <BodMoves
                        v-if="branchOptions.length"
                        :moves="report.moves"
                        :from="filters.from"
                        :selected-id="filters.branch"
                        :scope="branchName ?? 'semua cabang'"
                        @select="toggleBranch"
                    />
                    <BodNotes v-if="note" :note="note" />
                </template>
                <template v-if="tab === 'cs' && !isEmpty">
                    <BodCsTable
                        :report="report.cs"
                        :from="filters.from"
                        :moves-since="report.moves.since"
                        :is-admin="user.role === 'admin'"
                    />
                    <BodNotes v-if="note" :note="note" />
                </template>
                <template v-if="tab === 'hasil' && !isEmpty">
                    <div class="bod-pair">
                        <BodFactors
                            kind="closing"
                            :outcome="report.outcomes.closing"
                        />
                        <BodFactors
                            kind="loss"
                            :outcome="report.outcomes.loss"
                        />
                    </div>
                    <BodNotes v-if="note" :note="note" />
                </template>

                <footer class="bod-data" :class="{ 'is-stale': isStale }">
                    <p>
                        Data per {{ dataTime }} WIB
                        <template v-if="isStale"
                            >· sudah {{ age }} menit, muat ulang untuk angka
                            terbaru</template
                        >
                    </p>
                    <button
                        type="button"
                        :disabled="loading"
                        @click="load(filters)"
                    >
                        <RefreshCw
                            :class="{ 'animate-spin': loading }"
                            aria-hidden="true"
                        />{{ loading ? 'Memuat…' : 'Muat ulang' }}
                    </button>
                </footer>
            </div>
        </main>
        <Toaster position="top-right" rich-colors />
    </div>
</template>
