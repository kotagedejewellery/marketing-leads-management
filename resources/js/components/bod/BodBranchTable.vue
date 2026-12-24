<script setup lang="ts">
import { ArrowDown } from '@lucide/vue';
import { computed, ref } from 'vue';
import {
    STAGES,
    formatNumber,
    formatPercent,
    type BranchCounts,
    type Counts,
    type StageKey,
} from '@/lib/bod';

const props = defineProps<{
    branches: BranchCounts[];
    totals: Counts;
    selectedId: number | null;
}>();
defineEmits<{ select: [id: number] }>();

type SortKey = 'total' | 'hot' | 'closing';
const sortKey = ref<SortKey>('total');
const sorted = computed(() =>
    [...props.branches].sort((a, b) =>
        // Leads without a source branch always close the list.
        a.id === null || b.id === null
            ? Number(a.id === null) - Number(b.id === null)
            : b[sortKey.value] - a[sortKey.value],
    ),
);
const isSortable = (key: StageKey): key is 'hot' | 'closing' =>
    key === 'hot' || key === 'closing';
const highest = computed(
    () =>
        Object.fromEntries(
            STAGES.map(({ key }) => [
                key,
                Math.max(0, ...props.branches.map((branch) => branch[key])),
            ]),
        ) as Record<StageKey, number>,
);
const heat = (color: string, value: number, key: StageKey) => ({
    background: highest.value[key]
        ? `color-mix(in srgb, ${color} ${Math.round(6 + (value / highest.value[key]) * 44)}%, white)`
        : undefined,
});
</script>

<template>
    <section class="bod-panel" aria-labelledby="bod-table-title">
        <header class="bod-panel-head">
            <h2 id="bod-table-title">Tahap dan kesiapan per cabang</h2>
            <p>Warna lebih pekat berarti jumlah lebih besar di kolom itu.</p>
        </header>
        <div
            class="bod-scroll"
            tabindex="0"
            role="region"
            aria-labelledby="bod-table-title"
        >
            <table class="bod-table">
                <colgroup>
                    <col class="bod-col-name" />
                    <col />
                    <col v-for="stage in STAGES" :key="stage.key" />
                    <col span="2" class="bod-col-rate" />
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col">Cabang sumber</th>
                        <th
                            scope="col"
                            :aria-sort="
                                sortKey === 'total' ? 'descending' : undefined
                            "
                        >
                            <button type="button" @click="sortKey = 'total'">
                                Aktif<ArrowDown v-if="sortKey === 'total'" />
                            </button>
                        </th>
                        <th
                            v-for="stage in STAGES"
                            :key="stage.key"
                            scope="col"
                            :aria-sort="
                                sortKey === stage.key ? 'descending' : undefined
                            "
                        >
                            <button
                                v-if="isSortable(stage.key)"
                                type="button"
                                :title="`Urutkan menurut ${stage.label}`"
                                @click="
                                    isSortable(stage.key) &&
                                    (sortKey = stage.key)
                                "
                            >
                                {{ stage.label
                                }}<ArrowDown
                                    :class="{
                                        'is-idle': sortKey !== stage.key,
                                    }"
                                />
                            </button>
                            <template v-else>{{ stage.label }}</template>
                        </th>
                        <th scope="col">Kualifikasi lengkap</th>
                        <th scope="col">Terjadwal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="branch in sorted"
                        :key="branch.id ?? 'none'"
                        :class="{
                            'is-selected':
                                branch.id && branch.id === selectedId,
                            'is-pickable': branch.id,
                        }"
                        @click="branch.id && $emit('select', branch.id)"
                    >
                        <th scope="row">
                            <button
                                v-if="branch.id"
                                type="button"
                                :aria-pressed="branch.id === selectedId"
                                :title="`Tampilkan ${branch.name}`"
                            >
                                {{ branch.name }}
                            </button>
                            <span v-else>{{ branch.name }}</span>
                        </th>
                        <td class="is-strong">
                            {{ formatNumber(branch.total) }}
                        </td>
                        <td v-for="stage in STAGES" :key="stage.key">
                            <span
                                class="bod-heat"
                                :class="{
                                    'is-strong':
                                        branch[stage.key] > 0 &&
                                        branch[stage.key] ===
                                            highest[stage.key],
                                }"
                                :style="
                                    heat(
                                        stage.light,
                                        branch[stage.key],
                                        stage.key,
                                    )
                                "
                                >{{ formatNumber(branch[stage.key]) }}</span
                            >
                        </td>
                        <td>
                            <span class="bod-rate"
                                ><strong>{{
                                    formatNumber(branch.complete)
                                }}</strong>
                                <small>{{
                                    formatPercent(branch.complete, branch.total)
                                }}</small></span
                            >
                        </td>
                        <td>
                            <span class="bod-rate"
                                ><strong>{{
                                    formatNumber(branch.scheduled)
                                }}</strong>
                                <small>{{
                                    formatPercent(
                                        branch.scheduled,
                                        branch.total,
                                    )
                                }}</small></span
                            >
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row">Semua cabang</th>
                        <td>{{ formatNumber(totals.total) }}</td>
                        <td v-for="stage in STAGES" :key="stage.key">
                            {{ formatNumber(totals[stage.key]) }}
                        </td>
                        <td>
                            <span class="bod-rate"
                                ><strong>{{
                                    formatNumber(totals.complete)
                                }}</strong>
                                <small>{{
                                    formatPercent(totals.complete, totals.total)
                                }}</small></span
                            >
                        </td>
                        <td>
                            <span class="bod-rate"
                                ><strong>{{
                                    formatNumber(totals.scheduled)
                                }}</strong>
                                <small>{{
                                    formatPercent(
                                        totals.scheduled,
                                        totals.total,
                                    )
                                }}</small></span
                            >
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <p class="bod-footnote">
            Persentase memakai lead aktif tiap cabang. Terjadwal termasuk jadwal
            yang sudah lewat.
        </p>
    </section>
</template>
