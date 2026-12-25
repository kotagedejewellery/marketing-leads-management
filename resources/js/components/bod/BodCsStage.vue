<script setup lang="ts">
import { computed } from 'vue';
import { formatNumber, formatPercent, share, type CsReport } from '@/lib/bod';

const props = defineProps<{ report: CsReport; base: string }>();
const measures = computed(() => {
    const { totals, accounts, active_accounts: active } = props.report;
    const waiting = totals.total - totals.followed;

    return [
        {
            label: 'Belum di-follow up',
            hint: 'Belum ada pekerjaan yang dicatat CS',
            count: formatNumber(waiting),
            note: formatPercent(waiting, totals.total),
            width: share(waiting, totals.total),
        },
        {
            label: 'Jadwal terlewat',
            hint: 'Tanggal follow-up berikutnya sudah lewat',
            count: formatNumber(totals.overdue),
            note: formatPercent(totals.overdue, totals.total),
            width: share(totals.overdue, totals.total),
        },
        {
            label: 'CS yang mencatat pekerjaan',
            hint: 'Menurut tanggal pembaruan pada periode ini',
            count: formatNumber(active),
            note: `dari ${formatNumber(accounts)}`,
            width: share(active, accounts),
        },
    ];
});
</script>

<template>
    <div class="bod-overview bod-cs-stage">
        <p class="bod-lead-count">
            <strong>{{ formatNumber(report.totals.followed) }}</strong>
            <span
                >lead sudah di-follow up ·
                {{
                    formatPercent(report.totals.followed, report.totals.total)
                }}</span
            >
            <small
                >dari {{ formatNumber(report.totals.total) }} {{ base }}</small
            >
        </p>
        <div class="bod-lead">
            <dl>
                <div v-for="item in measures" :key="item.label">
                    <dt>
                        {{ item.label }}<small>{{ item.hint }}</small>
                    </dt>
                    <dd>
                        <strong>{{ item.count }}</strong>
                        <span>{{ item.note }}</span>
                    </dd>
                    <span class="bod-meter" aria-hidden="true"
                        ><span :style="{ width: `${item.width}%` }"></span
                    ></span>
                </div>
            </dl>
        </div>
    </div>
</template>
