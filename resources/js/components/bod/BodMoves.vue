<script setup lang="ts">
import { ArrowDown, ArrowUp } from '@lucide/vue';
import { computed } from 'vue';
import {
    MOVE_STAGES,
    formatNumber,
    periodLabel,
    type Moves,
    type StageKey,
} from '@/lib/bod';

const props = defineProps<{
    moves: Moves;
    from: string | null;
    selectedId: number | null;
    scope: string;
}>();
defineEmits<{ select: [id: number] }>();

const hasMoves = computed(
    () => props.moves.totals.up + props.moves.totals.down > 0,
);
const highest = computed(() =>
    Math.max(
        0,
        ...Object.values(props.moves.directions).flatMap((ends) =>
            Object.values(ends ?? {}),
        ),
    ),
);
const cells = (start: StageKey, row: number) =>
    MOVE_STAGES.map((stage, column) => {
        const count = props.moves.directions[start]?.[stage.key] ?? 0;

        return {
            key: stage.key,
            count,
            same: row === column,
            up: column > row,
            style: count
                ? {
                      background: `color-mix(in srgb, var(${column > row ? '--green' : '--red'}) ${Math.round(8 + (count / highest.value) * 30)}%, white)`,
                  }
                : undefined,
        };
    });
const incomplete = computed(
    () =>
        props.moves.since !== null &&
        (props.from === null || props.from < props.moves.since),
);
</script>

<template>
    <section class="bod-panel bod-moves" aria-labelledby="bod-moves-title">
        <header class="bod-panel-head">
            <h2 id="bod-moves-title">Perpindahan tahap</h2>
            <p>
                Menurut tanggal pindah, termasuk lead yang masuk sebelum periode
                ini.
            </p>
        </header>
        <p v-if="incomplete && moves.since" class="bod-moves-since">
            Data perpindahan tersedia sejak
            {{ periodLabel(moves.since, moves.since) }}. Perpindahan sebelum
            tanggal itu tidak tercatat.
        </p>
        <p v-if="!hasMoves" class="bod-moves-none">
            Belum ada perpindahan tahap pada periode ini.
        </p>
        <template v-else>
            <div class="bod-moves-grid">
                <div>
                    <h3 id="bod-moves-branches">Per cabang</h3>
                    <div
                        class="bod-scroll"
                        tabindex="0"
                        role="region"
                        aria-labelledby="bod-moves-branches"
                    >
                        <table class="bod-table">
                            <thead>
                                <tr>
                                    <th scope="col">Cabang sumber</th>
                                    <th scope="col">Naik tahap</th>
                                    <th scope="col">Baru ditandai</th>
                                    <th scope="col">Masuk ke Hot</th>
                                    <th scope="col">Masuk ke Closing</th>
                                    <th scope="col">Turun tahap</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="branch in moves.branches"
                                    :key="branch.id ?? 'none'"
                                    :class="{
                                        'is-selected':
                                            branch.id &&
                                            branch.id === selectedId,
                                        'is-pickable': branch.id,
                                    }"
                                    @click="
                                        branch.id && $emit('select', branch.id)
                                    "
                                >
                                    <th scope="row">
                                        <button
                                            v-if="branch.id"
                                            type="button"
                                            :aria-pressed="
                                                branch.id === selectedId
                                            "
                                            :title="`Tampilkan ${branch.name}`"
                                        >
                                            {{ branch.name }}
                                        </button>
                                        <span v-else>{{ branch.name }}</span>
                                    </th>
                                    <td>
                                        <strong>{{
                                            formatNumber(branch.up)
                                        }}</strong>
                                    </td>
                                    <td>{{ formatNumber(branch.marked) }}</td>
                                    <td>{{ formatNumber(branch.hot) }}</td>
                                    <td>{{ formatNumber(branch.closing) }}</td>
                                    <td>
                                        <strong>{{
                                            formatNumber(branch.down)
                                        }}</strong>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th scope="row">Semua cabang</th>
                                    <td>{{ formatNumber(moves.totals.up) }}</td>
                                    <td>
                                        {{ formatNumber(moves.totals.marked) }}
                                    </td>
                                    <td>
                                        {{ formatNumber(moves.totals.hot) }}
                                    </td>
                                    <td>
                                        {{ formatNumber(moves.totals.closing) }}
                                    </td>
                                    <td>
                                        {{ formatNumber(moves.totals.down) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div>
                    <h3 id="bod-moves-directions">Rincian arah, {{ scope }}</h3>
                    <div
                        class="bod-scroll"
                        tabindex="0"
                        role="region"
                        aria-labelledby="bod-moves-directions"
                    >
                        <table class="bod-table">
                            <thead>
                                <tr>
                                    <th scope="col">Dari / Ke</th>
                                    <th
                                        v-for="stage in MOVE_STAGES"
                                        :key="stage.key"
                                        scope="col"
                                    >
                                        {{ stage.label }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(stage, row) in MOVE_STAGES"
                                    :key="stage.key"
                                >
                                    <th scope="row">{{ stage.label }}</th>
                                    <td
                                        v-for="cell in cells(stage.key, row)"
                                        :key="cell.key"
                                    >
                                        <span
                                            v-if="cell.same"
                                            class="bod-heat is-none"
                                            >–</span
                                        >
                                        <span
                                            v-else
                                            class="bod-heat"
                                            :class="{ 'is-none': !cell.count }"
                                            :style="cell.style"
                                            ><span
                                                class="bod-move"
                                                :class="{
                                                    'is-up':
                                                        cell.count && cell.up,
                                                    'is-down':
                                                        cell.count && !cell.up,
                                                }"
                                                ><template v-if="cell.count"
                                                    ><component
                                                        :is="
                                                            cell.up
                                                                ? ArrowUp
                                                                : ArrowDown
                                                        "
                                                        aria-hidden="true"
                                                    /><span class="sr-only">{{
                                                        cell.up
                                                            ? 'Naik'
                                                            : 'Turun'
                                                    }}</span></template
                                                ><b>{{
                                                    formatNumber(cell.count)
                                                }}</b></span
                                            ></span
                                        >
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <p class="bod-footnote">
                Baru ditandai adalah bagian dari Naik tahap: lead yang
                sebelumnya belum memiliki tahap. Satu lead bisa pindah lebih
                dari sekali, sehingga jumlah rincian arah bisa lebih besar.
            </p>
        </template>
    </section>
</template>
