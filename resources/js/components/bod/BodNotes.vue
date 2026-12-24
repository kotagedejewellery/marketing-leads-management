<script setup lang="ts">
import type { Note } from '@/lib/bod';

defineProps<{ note: Note; stacked?: boolean }>();
</script>

<template>
    <section
        class="bod-notes"
        :class="{ 'is-stacked': stacked }"
        aria-label="Catatan untuk direksi"
    >
        <div>
            <h2>Analisa</h2>
            <p>{{ note.analisa }}</p>
        </div>
        <div>
            <h2>Kesimpulan</h2>
            <p>{{ note.kesimpulan }}</p>
        </div>
        <div class="bod-notes-action">
            <h2>Rekomendasi</h2>
            <p>{{ note.rekomendasi }}</p>
        </div>
    </section>
</template>
