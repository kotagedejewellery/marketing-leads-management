<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import BodBrilliant from '@/components/bod/BodBrilliant.vue';
import {
    STAGES,
    formatNumber,
    formatPercent,
    share,
    type Counts,
    type StageKey,
} from '@/lib/bod';

const props = defineProps<{ counts: Counts }>();
const picked = ref<StageKey | null>(null);
const hovered = ref<StageKey | null>(null);
watch(
    () => props.counts,
    () => (picked.value = null),
);

const segments = computed(() => {
    let start = 0;

    return STAGES.map((stage) => {
        const size = share(props.counts[stage.key], props.counts.total);
        const segment = {
            ...stage,
            count: props.counts[stage.key],
            start,
            size,
        };
        start += size;

        return segment;
    });
});
const largest = computed(() =>
    segments.value.reduce((top, item) => (item.count > top.count ? item : top)),
);
const active = computed(
    () =>
        segments.value.find(
            (item) => item.key === (hovered.value ?? picked.value),
        ) ?? largest.value,
);
const toggle = (key: StageKey) =>
    (picked.value = picked.value === key ? null : key);

// Geometry, in a 400 × 400 box. The facets are drawn at fixed angles over the
// colours, so the pattern never changes how large a segment looks.
const CENTER = 200;
const OUTER = 158;
const INNER = 106;
const MIDDLE = (OUTER + INNER) / 2;
const point = (radius: number, turn: number) => {
    const angle = turn * 2 * Math.PI - Math.PI / 2;

    return [
        CENTER + radius * Math.cos(angle),
        CENTER + radius * Math.sin(angle),
    ];
};
const polygon = (...points: number[][]) =>
    points.map(([x, y]) => `${x.toFixed(2)},${y.toFixed(2)}`).join(' ');
const FACETS = 40;
const facets = Array.from({ length: FACETS }, (_, index) => {
    const at = (offset: number) => (index + offset) / FACETS;

    return {
        crown: polygon(
            point(OUTER, at(0)),
            point(OUTER, at(1)),
            point(MIDDLE + 4, at(0.5)),
        ),
        left: polygon(
            point(OUTER, at(0)),
            point(MIDDLE + 4, at(0.5)),
            point(INNER, at(0)),
        ),
        base: polygon(
            point(INNER, at(0)),
            point(MIDDLE + 4, at(0.5)),
            point(INNER, at(1)),
        ),
    };
});
const TICKS = 120;
const ticks = Array.from({ length: TICKS }, (_, index) => {
    const long = index % 10 === 0;
    const [x1, y1] = point(168, index / TICKS);
    const [x2, y2] = point(long ? 182 : 175, index / TICKS);

    return { x1, y1, x2, y2, at: (index / TICKS) * 100 };
});
const isLit = (at: number) =>
    props.counts.total > 0 &&
    at >= active.value.start &&
    at <= active.value.start + active.value.size;
const marker = computed(() =>
    point(190, (active.value.start + active.value.size / 2) / 100),
);
const separators = computed(() =>
    segments.value
        .filter((item) => item.size > 0 && item.size < 100)
        .map((item) => ({
            key: item.key,
            from: point(INNER - 1, item.start / 100),
            to: point(OUTER + 1, item.start / 100),
        })),
);

const segmentAt = (event: MouseEvent): StageKey | null => {
    const box = (event.currentTarget as SVGElement).getBoundingClientRect();
    const x = ((event.clientX - box.left) / box.width) * 400 - CENTER;
    const y = ((event.clientY - box.top) / box.height) * 400 - CENTER;
    const radius = Math.hypot(x, y);
    if (radius < INNER - 6 || radius > 184) return null;
    const turn = ((Math.atan2(y, x) / (2 * Math.PI) + 1.25) % 1) * 100;

    return (
        segments.value.find(
            (item) =>
                item.size > 0 &&
                turn >= item.start &&
                turn < item.start + item.size,
        )?.key ?? null
    );
};
const pickAt = (event: MouseEvent) => {
    const key = segmentAt(event);
    if (key) toggle(key);
};
</script>

<template>
    <div class="bod-ring">
        <!-- The legend buttons beside the ring are the keyboard and screen reader path. -->
        <div class="bod-ring-figure" aria-hidden="true">
            <BodBrilliant />
            <svg
                class="bod-ring-chart"
                viewBox="0 0 400 400"
                :class="{ 'is-pointing': hovered }"
                @click="pickAt"
                @pointermove="hovered = segmentAt($event)"
                @pointerleave="hovered = null"
            >
                <line
                    v-for="(tick, index) in ticks"
                    :key="index"
                    class="bod-ring-tick"
                    :class="{ 'is-lit': isLit(tick.at) }"
                    :x1="tick.x1"
                    :y1="tick.y1"
                    :x2="tick.x2"
                    :y2="tick.y2"
                />
                <circle
                    class="bod-ring-track"
                    :cx="CENTER"
                    :cy="CENTER"
                    :r="MIDDLE"
                    :stroke-width="OUTER - INNER"
                />
                <circle
                    v-for="item in segments"
                    :key="item.key"
                    class="bod-ring-segment"
                    :class="{ 'is-quiet': picked && active.key !== item.key }"
                    :cx="CENTER"
                    :cy="CENTER"
                    :r="MIDDLE"
                    :stroke="item.dark"
                    :stroke-width="item.size ? OUTER - INNER : 0"
                    pathLength="100"
                    :stroke-dasharray="`${item.size} ${100 - item.size}`"
                    :stroke-dashoffset="-item.start"
                    :transform="`rotate(-90 ${CENTER} ${CENTER})`"
                />
                <g v-if="counts.total" class="bod-ring-facets">
                    <template v-for="(facet, index) in facets" :key="index">
                        <polygon
                            :points="facet.crown"
                            fill="#fff"
                            opacity=".17"
                        />
                        <polygon
                            :points="facet.left"
                            fill="#fff"
                            opacity=".06"
                        />
                        <polygon
                            :points="facet.base"
                            fill="#08110f"
                            opacity=".2"
                        />
                    </template>
                </g>
                <line
                    v-for="item in separators"
                    :key="item.key"
                    class="bod-ring-separator"
                    :x1="item.from[0]"
                    :y1="item.from[1]"
                    :x2="item.to[0]"
                    :y2="item.to[1]"
                />
                <circle
                    class="bod-ring-line"
                    :cx="CENTER"
                    :cy="CENTER"
                    r="98"
                />
                <rect
                    v-if="counts.total"
                    class="bod-ring-marker"
                    :x="marker[0] - 4"
                    :y="marker[1] - 4"
                    width="8"
                    height="8"
                    :transform="`rotate(45 ${marker[0]} ${marker[1]})`"
                />
            </svg>
            <div class="bod-ring-center">
                <template v-if="counts.total">
                    <strong>{{
                        formatPercent(active.count, counts.total)
                    }}</strong>
                    <span>{{ active.label }}</span>
                    <small>{{ formatNumber(active.count) }} lead</small>
                </template>
                <span v-else>Belum ada lead</span>
            </div>
        </div>
        <ul class="bod-legend" aria-label="Komposisi lead per tahap">
            <li v-for="item in segments" :key="item.key">
                <button
                    type="button"
                    :aria-pressed="picked === item.key"
                    :class="{
                        'is-active': counts.total && active.key === item.key,
                    }"
                    :disabled="!counts.total"
                    @click="toggle(item.key)"
                    @pointerenter="hovered = item.key"
                    @pointerleave="hovered = null"
                >
                    <i :style="{ background: item.dark }"></i>
                    <span>{{ item.label }}</span>
                    <strong>{{ formatNumber(item.count) }}</strong>
                    <em>{{ formatPercent(item.count, counts.total) }}</em>
                </button>
            </li>
        </ul>
    </div>
</template>
