<script setup lang="ts">
import { ArrowDown, X } from '@lucide/vue';
import { computed, nextTick, ref } from 'vue';
import {
    STAGES,
    formatNumber,
    formatPercent,
    periodLabel,
    share,
    type CsReport,
    type CsRow,
} from '@/lib/bod';

const props = defineProps<{
    report: CsReport;
    from: string | null;
    movesSince: string | null;
}>();

/** Below this many leads one lead moves the percentage by more than five points. */
const SMALL = 20;
const COLUMNS = [
    { key: 'total', label: 'Lead', rate: false },
    { key: 'followed', label: 'Sudah di-follow up', rate: true },
    { key: 'complete', label: 'Kualifikasi lengkap', rate: true },
    { key: 'hot', label: 'Hot', rate: false },
    { key: 'closing', label: 'Closing', rate: true },
    { key: 'overdue', label: 'Jadwal terlewat', rate: false },
    { key: 'worked', label: 'Lead dikerjakan', rate: false },
] as const;
type SortKey = (typeof COLUMNS)[number]['key'];

const sortKey = ref<SortKey>('total');
const sorted = computed(() =>
    [...props.report.rows].sort((a, b) =>
        // Leads without a linked CS always close the list.
        a.id === null || b.id === null
            ? Number(a.id === null) - Number(b.id === null)
            : (b[sortKey.value] ?? 0) - (a[sortKey.value] ?? 0),
    ),
);
const rowKey = (row: CsRow) => row.id ?? `tanpa-${row.branch}`;
const nameOf = (row: CsRow) => row.name ?? 'Nama CS belum terhubung';
const isSmall = (row: CsRow) => row.total > 0 && row.total < SMALL;
const hasSmall = computed(() => props.report.rows.some(isSmall));

const chosenKey = ref<string | number | null>(null);
const chosen = computed(() =>
    props.report.rows.find((row) => rowKey(row) === chosenKey.value),
);
const detail = ref<HTMLElement>();
const choose = async (row: CsRow) => {
    if (chosenKey.value === rowKey(row)) {
        chosenKey.value = null;

        return;
    }
    chosenKey.value = rowKey(row);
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
            <p>Pilih nama CS untuk melihat rinciannya.</p>
        </header>
        <div
            class="bod-scroll"
            tabindex="0"
            role="region"
            aria-labelledby="bod-cs-title"
        >
            <table class="bod-table">
                <thead>
                    <tr>
                        <th scope="col">CS dan cabang</th>
                        <th
                            v-for="column in COLUMNS"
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
                        :key="rowKey(row)"
                        class="is-pickable"
                        :class="{ 'is-selected': rowKey(row) === chosenKey }"
                        @click="choose(row)"
                    >
                        <th scope="row">
                            <button
                                :id="`bod-cs-${rowKey(row)}`"
                                type="button"
                                :aria-pressed="rowKey(row) === chosenKey"
                            >
                                {{ nameOf(row)
                                }}<span class="bod-cs-branch">{{
                                    row.branch
                                }}</span>
                            </button>
                        </th>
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
                            <span
                                v-else
                                :class="{ 'is-strong': column.key === 'total' }"
                                >{{
                                    row[column.key] === null
                                        ? '—'
                                        : formatNumber(row[column.key] ?? 0)
                                }}</span
                            >
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row">Semua CS</th>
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
                            <template v-else>{{
                                formatNumber(report.totals[column.key])
                            }}</template>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <p class="bod-footnote">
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
                    <small>{{ chosen.branch }}</small>
                </h3>
                <button type="button" @click="close">
                    <X aria-hidden="true" />Tutup
                </button>
            </header>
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
