<script setup lang="ts">
// Line drawing of a round brilliant seen from above, set behind the green stage.
const brilliant = (() => {
    const at = (radius: number, step: number) => {
        const angle = (step * Math.PI) / 8;

        return `${(300 + radius * Math.cos(angle)).toFixed(1)} ${(300 + radius * Math.sin(angle)).toFixed(1)}`;
    };
    let path = '';
    for (let index = 0; index < 8; index++) {
        const table = index * 2 + 1;
        const star = index * 2;
        path += `M${at(158, table)}L${at(158, table + 2)}`;
        path += `M${at(212, star)}L${at(158, table)}L${at(212, star + 2)}`;
        path += `M${at(298, table - 2)}L${at(212, star)}L${at(298, table)}`;
        path += `M${at(212, star)}L${at(298, star)}`;
    }

    return path;
})();
</script>

<template>
    <svg class="bod-brilliant" viewBox="0 0 600 600" aria-hidden="true">
        <circle cx="300" cy="300" r="298" />
        <path :d="brilliant" />
    </svg>
</template>
