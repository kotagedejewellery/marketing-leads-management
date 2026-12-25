<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowDown, X } from '@lucide/vue';
import { computed, nextTick, ref } from 'vue';
import {
    STAGES,
    formatNumber,
    formatPercent,
    heat,
    periodLabel,
    share,
    type CsReport,
    type CsRow,
    type StageKey,
} from '@/lib/bod';

const props = defineProps<{
    report: CsReport;
    from: string | null;
    movesSince: string | null;
    isAdmin: boolean;
}>();

/** Below this many leads one lead moves the percentage by more than five points. */
const SMALL = 20;
const COLUMNS = [
    { key: 'followed', label: 'Sudah di-follow up', rate: true },
    { key: 'complete', label: 'Kualifikasi lengkap', rate: true },
    { key: 'scheduled', label: 'Terjadwal', rate: false },
    { key: 'worked', label: 'Lead dikerjakan', rate: false },
] as const;
type SortKey = 'total' | StageKey | (typeof COLUMNS)[number]['key'];
const HEADINGS: { key: SortKey; label: string }[] = [
    { key: 'total', label: 'Lead' },
    ...STAGES,
    ...COLUMNS,
];

const GROUPS: CsRow['kind'][] = ['pair', 'unlinked'];
const isGroup = (row: CsRow) => GROUPS.includes(row.kind);

const sortKey = ref<SortKey>('total');
const sorted = computed(() =>
    [...props.report.rows].sort((a, b) =>
        // Rows that do not stand for one CS always close the list.
        isGroup(a) || isGroup(b)
            ? GROUPS.indexOf(a.kind) - GROUPS.indexOf(b.kind)
            : (b[sortKey.value] ?? 0) - (a[sortKey.value] ?? 0),
    ),
);
const nameOf = (row: CsRow) =>
    row.name ??
    (row.kind === 'pair' ? 'Ditangani dua CS' : 'Belum terhubung ke CS');
const placeOf = (row: CsRow) =>
    row.kind === 'name' ? `${row.branch} · tanpa akun` : row.branch;
const isSmall = (row: CsRow) => row.total > 0 && row.total < SMALL;
const hasSmall = computed(() => props.report.rows.some(isSmall));

// Rows that hold leads of several people can outnumber every CS, so they do not set the shading.
const highest = computed(
    () =>
        Object.fromEntries(
            STAGES.map(({ key }) => [
                key,
                Math.max(
                    0,
                    ...props.report.rows.map((row) =>
                        isGroup(row) ? 0 : row[key],
                    ),
                ),
            ]),
        ) as Record<StageKey, number>,
);

const CAUSES_SHOWN = 10;
const allCauses = ref(false);
const causes = computed(() =>
    (chosen.value?.kind === 'pair' ? props.report.pairs : props.report.unlinked)
        .flatMap(({ branch, causes: list }) =>
            list.map((cause) => ({ ...cause, branch })),
        )
        .sort((a, b) => b.total - a.total),
);
const visibleCauses = computed(() =>
    allCauses.value ? causes.value : causes.value.slice(0, CAUSES_SHOWN),
);

const chosenKey = ref<string | null>(null);
const chosen = computed(() =>
    props.report.rows.find((row) => row.key === chosenKey.value),
);
const detail = ref<HTMLElement>();
const choose = async (row: CsRow) => {
    if (chosenKey.value === row.key) {
        chosenKey.value = null;

        return;
    }
    chosenKey.value = row.key;
    allCauses.value = false;
    await nextTick();
    // The list can be long, so the detail below it is brought into view.
    detail.value?.focus({ preventScroll: true });
    detail.value?.scrollIntoView({
        block: 'nearest',
        behavior: matchMedia('(prefers-reduced-motion: reduce)').matches
            ? 'auto'
            : 'smooth',
    });
};
const close = () => {
    const key = chosenKey.value;
    chosenKey.value = null;
    document.getElementById(`bod-cs-${key}`)?.focus();
};
const movesIncomplete = computed(
    () =>
        props.movesSince !== null &&
        (props.from === null || props.from < props.movesSince),
);
const OUTCOMES = [
    { key: 'closing', label: 'Closing' },
    { key: 'loss', label: 'Loss' },
] as const;
</script>

<template>
    <section class="bod-panel bod-cs" aria-labelledby="bod-cs-title">
        <header class="bod-panel-head">
            <h2 id="bod-cs-title">Lead dan pekerjaan per CS</h2>
            <p>
                Warna lebih pekat berarti jumlah lebih besar di kolom itu, bukan
                kinerja lebih baik.
            </p>
        </header>
        <div
            class="bod-scroll"
            tabindex="0"
            role="region"
            aria-labelledby="bod-cs-title"
        >
            <table class="bod-table">
                <colgroup>
                    <col class="bod-cs-name" />
                    <col />
                    <col v-for="stage in STAGES" :key="stage.key" />
                    <col span="2" class="bod-cs-rate" />
                    <col span="2" class="bod-cs-count" />
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col">CS dan cabang</th>
                        <th
                            v-for="column in HEADINGS"
                            :key="column.key"
                            scope="col"
                            :aria-sort="
                                sortKey === column.key
                                    ? 'descending'
                                    : undefined
                            "
                        >
                            <button
                                type="button"
                                :title="`Urutkan menurut jumlah ${column.label}`"
                                @click="sortKey = column.key"
                            >
                                {{ column.label
                                }}<ArrowDown
                                    :class="{
                                        'is-idle': sortKey !== column.key,
                                    }"
                                />
                            </button>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="row in sorted"
                        :key="row.key"
                        class="is-pickable"
                        :class="{ 'is-selected': row.key === chosenKey }"
                        @click="choose(row)"
                    >
                        <th scope="row">
                            <button
                                :id="`bod-cs-${row.key}`"
                                type="button"
                                :aria-pressed="row.key === chosenKey"
                            >
                                {{ nameOf(row)
                                }}<span class="bod-cs-branch">{{
                                    placeOf(row)
                                }}</span>
                            </button>
                        </th>
                        <td class="is-strong">{{ formatNumber(row.total) }}</td>
                        <td v-for="stage in STAGES" :key="stage.key">
                            <span
                                class="bod-heat"
                                :class="{
                                    'is-strong':
                                        !isGroup(row) &&
                                        row[stage.key] > 0 &&
                                        row[stage.key] === highest[stage.key],
                                }"
                                :style="
                                    isGroup(row)
                                        ? undefined
                                        : heat(
                                              stage.light,
                                              row[stage.key],
                                              highest[stage.key],
                                          )
                                "
                                >{{ formatNumber(row[stage.key]) }}</span
                            >
                        </td>
                        <td v-for="column in COLUMNS" :key="column.key">
                            <span v-if="column.rate" class="bod-rate"
                                ><strong>{{
                                    formatNumber(row[column.key] ?? 0)
                                }}</strong>
                                <small :class="{ 'is-small': isSmall(row) }"
                                    >{{
                                        formatPercent(
                                            row[column.key] ?? 0,
                                            row.total,
                                        )
                                    }}{{ isSmall(row) ? '*' : '' }}</small
                                ></span
                            >
                            <template v-else
                                >{{
                                    row[column.key] === null
                                        ? '—'
                                        : formatNumber(row[column.key] ?? 0)
                                }}<span
                                    v-if="
                                        column.key === 'scheduled' &&
                                        row.overdue
                                    "
                                    class="bod-cs-overdue"
                                    >{{
                                        formatNumber(row.overdue)
                                    }}
                                    terlewat</span
                                ></template
                            >
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row">Semua CS</th>
                        <td>{{ formatNumber(report.totals.total) }}</td>
                        <td v-for="stage in STAGES" :key="stage.key">
                            {{ formatNumber(report.totals[stage.key]) }}
                        </td>
                        <td v-for="column in COLUMNS" :key="column.key">
                            <span v-if="column.rate" class="bod-rate"
                                ><strong>{{
                                    formatNumber(report.totals[column.key])
                                }}</strong>
                                <small>{{
                                    formatPercent(
                                        report.totals[column.key],
                                        report.totals.total,
                                    )
                                }}</small></span
                            >
                            <template v-else
                                >{{ formatNumber(report.totals[column.key])
                                }}<span
                                    v-if="
                                        column.key === 'scheduled' &&
                                        report.totals.overdue
                                    "
                                    class="bod-cs-overdue"
                                    >{{
                                        formatNumber(report.totals.overdue)
                                    }}
                                    terlewat</span
                                ></template
                            >
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <p class="bod-footnote">
            Pilih nama CS untuk melihat persentase tahap, perpindahan tahap, dan
            alasan closing atau loss.
            <template v-if="hasSmall"
                >* Kurang dari {{ SMALL }} lead, sehingga persentasenya mudah
                berubah. </template
            >Lead mengikuti Nama CS di spreadsheet dan tanggal lead masuk. Lead
            dikerjakan mengikuti tanggal pembaruan dan bisa mencakup lead milik
            CS lain; lead yang dikerjakan beberapa CS dihitung sekali pada
            total.
        </p>

        <section
            v-if="chosen"
            ref="detail"
            class="bod-cs-detail"
            tabindex="-1"
            aria-labelledby="bod-cs-detail-title"
        >
            <header>
                <h3 id="bod-cs-detail-title">
                    {{ nameOf(chosen) }}
                    <small>{{ placeOf(chosen) }}</small>
                </h3>
                <button type="button" @click="close">
                    <X aria-hidden="true" />Tutup
                </button>
            </header>
            <div v-if="isGroup(chosen) && causes.length" class="bod-causes">
                <div
                    class="bod-scroll"
                    tabindex="0"
                    role="region"
                    :aria-label="
                        chosen.kind === 'pair'
                            ? 'Lead dan closing per pasangan CS'
                            : 'Penyebab lead belum terhubung ke CS'
                    "
                >
                    <table class="bod-bars">
                        <thead>
                            <tr>
                                <th scope="col">
                                    {{
                                        chosen.kind === 'pair'
                                            ? 'Pasangan CS'
                                            : 'Nama di spreadsheet'
                                    }}
                                </th>
                                <th scope="col">Cabang</th>
                                <th
                                    v-if="chosen.kind === 'unlinked'"
                                    scope="col"
                                >
                                    Penyebab
                                </th>
                                <th scope="col">Lead</th>
                                <th scope="col">Closing</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="cause in visibleCauses"
                                :key="`${cause.branch}-${cause.reason}-${cause.name}`"
                            >
                                <th scope="row">{{ cause.name ?? '—' }}</th>
                                <td>{{ cause.branch }}</td>
                                <td v-if="chosen.kind === 'unlinked'">
                                    {{ cause.label }}
                                </td>
                                <td class="is-strong">
                                    {{ formatNumber(cause.total) }}
                                </td>
                                <td>{{ formatNumber(cause.closing) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button
                    v-if="causes.length > CAUSES_SHOWN"
                    type="button"
                    :aria-expanded="allCauses"
                    @click="allCauses = !allCauses"
                >
                    {{
                        allCauses
                            ? `Tampilkan ${CAUSES_SHOWN} teratas`
                            : `Lihat semua (${formatNumber(causes.length)})`
                    }}
                </button>
                <p v-if="chosen.kind === 'pair'">
                    Kolom Nama CS di spreadsheet berisi dua nama CS. Setiap lead
                    dihitung sekali di baris ini dan tidak ditambahkan ke angka
                    masing-masing CS.
                </p>
                <p v-else>
                    Admin menghubungkan nama atau akun di menu Akun. Nama CS
                    yang kosong diisi di spreadsheet, atau lewat Isi Nama CS
                    sumber di menu Leads.
                    <Link v-if="isAdmin" href="/accounts">Buka menu Akun</Link>
                </p>
            </div>
            <div class="bod-cs-grid">
                <div>
                    <h4>Komposisi tahap</h4>
                    <ul>
                        <li v-for="stage in STAGES" :key="stage.key">
                            <span>{{ stage.label }}</span>
                            <strong>{{
                                formatNumber(chosen[stage.key])
                            }}</strong>
                            <em>{{
                                formatPercent(chosen[stage.key], chosen.total)
                            }}</em>
                            <span class="bod-track" aria-hidden="true"
                                ><span
                                    :style="{
                                        width: `${share(chosen[stage.key], chosen.total)}%`,
                                        background: stage.light,
                                    }"
                                ></span
                            ></span>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4>Perpindahan tahap</h4>
                    <ul>
                        <li>
                            <span>Naik tahap</span
                            ><strong>{{ formatNumber(chosen.up) }}</strong>
                        </li>
                        <li class="is-part">
                            <span>termasuk baru ditandai</span
                            ><strong>{{ formatNumber(chosen.marked) }}</strong>
                        </li>
                        <li>
                            <span>Turun tahap</span
                            ><strong>{{ formatNumber(chosen.down) }}</strong>
                        </li>
                    </ul>
                    <p>
                        Menurut tanggal pindah.<template
                            v-if="movesIncomplete && movesSince"
                        >
                            Tercatat sejak
                            {{ periodLabel(movesSince, movesSince) }}.</template
                        >
                    </p>
                </div>
                <div>
                    <h4>Hasil akhir dan alasan terbanyak</h4>
                    <ul>
                        <template v-for="item in OUTCOMES" :key="item.key">
                            <li>
                                <span>Hasil {{ item.label.toLowerCase() }}</span
                                ><strong>{{
                                    formatNumber(
                                        chosen.outcomes[item.key].total,
                                    )
                                }}</strong>
                            </li>
                            <li
                                v-for="factor in chosen.outcomes[
                                    item.key
                                ].factors.slice(0, 3)"
                                :key="`${item.key}-${factor.key}`"
                                class="is-part"
                            >
                                <span>{{ factor.label }}</span
                                ><strong>{{
                                    formatNumber(factor.count)
                                }}</strong>
                            </li>
                        </template>
                    </ul>
                    <p>Menurut tanggal hasil dicatat, termasuk arsip.</p>
                </div>
            </div>
        </section>
    </section>
</template>
