<script setup lang="ts">
import { ChevronDown } from '@lucide/vue';
import { computed, ref } from 'vue';
import { formatNumber, formatPercent, share, type Outcome } from '@/lib/bod';

const props = defineProps<{ kind: 'closing' | 'loss'; outcome: Outcome }>();
const expanded = ref(false);
const recorded = computed(
    () => props.outcome.factors.filter((factor) => factor.count > 0).length,
);
const visible = computed(() =>
    expanded.value
        ? props.outcome.factors
        : props.outcome.factors
              .filter((factor) => factor.count > 0)
              .slice(0, 5),
);
const title = computed(() =>
    props.kind === 'closing' ? 'Faktor closing' : 'Faktor loss',
);
</script>

<template>
    <section
        class="bod-panel bod-factors"
        :class="`is-${kind}`"
        :aria-labelledby="`bod-factors-${kind}`"
    >
        <header class="bod-panel-head">
            <h2 :id="`bod-factors-${kind}`">{{ title }}</h2>
            <p>
                Persentase dari
                {{ formatNumber(outcome.total) }}
                {{ kind === 'closing' ? 'hasil closing' : 'hasil loss' }}
            </p>
        </header>
        <p v-if="!outcome.total" class="bod-empty-line">
            Belum ada {{ kind === 'closing' ? 'hasil closing' : 'hasil loss' }}
            yang dicatat pada filter ini.
        </p>
        <ol v-else :id="`bod-factor-list-${kind}`">
            <li v-for="factor in visible" :key="factor.key">
                <span>{{ factor.label }}</span>
                <strong>{{ formatNumber(factor.count) }}</strong>
                <em>{{ formatPercent(factor.count, outcome.total) }}</em>
                <span class="bod-track" aria-hidden="true"
                    ><span
                        :style="{
                            width: `${share(factor.count, outcome.total)}%`,
                        }"
                    ></span
                ></span>
            </li>
        </ol>
        <footer v-if="outcome.total">
            <button
                type="button"
                :aria-expanded="expanded"
                :aria-controls="`bod-factor-list-${kind}`"
                @click="expanded = !expanded"
            >
                {{ expanded ? 'Tampilkan lima teratas' : 'Lihat semua alasan'
                }}<ChevronDown :class="{ 'rotate-180': expanded }" />
            </button>
            <span>{{ recorded }} alasan tercatat</span>
        </footer>
    </section>
</template>
