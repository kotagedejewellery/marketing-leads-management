<script setup lang="ts">
import { computed } from 'vue';
import { formatNumber, share, type BranchCounts } from '@/lib/bod';

const props = defineProps<{
    branches: BranchCounts[];
    selectedId: number | null;
}>();
defineEmits<{ select: [id: number] }>();
const highest = computed(() =>
    Math.max(0, ...props.branches.map((branch) => branch.total)),
);
</script>

<template>
    <section class="bod-panel" aria-labelledby="bod-bars-title">
        <h2 id="bod-bars-title">Sebaran per cabang</h2>
        <table class="bod-bars">
            <thead>
                <tr>
                    <th scope="col">Cabang</th>
                    <td class="bod-bar-cell"></td>
                    <th scope="col">Lead aktif</th>
                    <th scope="col">Hot</th>
                    <th scope="col">Closing</th>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="branch in branches"
                    :key="branch.id ?? 'none'"
                    :class="{
                        'is-selected': branch.id && branch.id === selectedId,
                        'is-top': highest > 0 && branch.total === highest,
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
                    <td class="bod-bar-cell" aria-hidden="true">
                        <span class="bod-track"
                            ><span
                                :style="{
                                    width: `${share(branch.total, highest)}%`,
                                }"
                            ></span
                        ></span>
                    </td>
                    <td class="is-strong">{{ formatNumber(branch.total) }}</td>
                    <td>{{ formatNumber(branch.hot) }}</td>
                    <td>{{ formatNumber(branch.closing) }}</td>
                </tr>
            </tbody>
        </table>
    </section>
</template>
