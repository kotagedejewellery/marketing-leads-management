<script setup lang="ts">
import {
    STAGES,
    formatNumber,
    formatPercent,
    share,
    type BranchCounts,
} from '@/lib/bod';

defineProps<{ branches: BranchCounts[]; selectedId: number | null }>();
</script>

<template>
    <section class="bod-mix" aria-labelledby="bod-mix-title">
        <header>
            <h2 id="bod-mix-title">Komposisi tahap tiap cabang</h2>
            <ul aria-hidden="true">
                <li v-for="stage in STAGES" :key="stage.key">
                    <i :style="{ background: stage.dark }"></i>{{ stage.label }}
                </li>
            </ul>
        </header>
        <ul class="bod-mix-rows">
            <li
                v-for="branch in branches"
                :key="branch.id ?? 'none'"
                :class="{ 'is-quiet': selectedId && branch.id !== selectedId }"
            >
                <span class="bod-mix-name">{{ branch.name }}</span>
                <span
                    class="bod-mix-bar"
                    role="img"
                    :aria-label="
                        STAGES.map(
                            (stage) =>
                                `${stage.label} ${formatPercent(branch[stage.key], branch.total)}`,
                        ).join(', ')
                    "
                >
                    <template v-for="stage in STAGES" :key="stage.key">
                        <span
                            v-if="branch[stage.key]"
                            :style="{
                                flexGrow: branch[stage.key],
                                background: stage.dark,
                            }"
                            :title="`${stage.label}: ${formatNumber(branch[stage.key])} lead (${formatPercent(branch[stage.key], branch.total)})`"
                            ><b
                                v-if="
                                    share(branch[stage.key], branch.total) >= 7
                                "
                                >{{
                                    formatPercent(
                                        branch[stage.key],
                                        branch.total,
                                    )
                                }}</b
                            ></span
                        >
                    </template>
                </span>
            </li>
        </ul>
    </section>
</template>
