<script setup lang="ts">
import { CalendarDays, Check, ChevronDown } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import { PERIODS, periodLabel, type Filters, type Period } from '@/lib/bod';

const props = defineProps<{ filters: Filters; disabled: boolean }>();
const emit = defineEmits<{
    apply: [period: Period, from: string | null, to: string | null];
}>();
const open = ref(false);
const from = ref('');
const to = ref('');
watch(open, (isOpen) => {
    if (isOpen) {
        from.value = props.filters.from ?? '';
        to.value = props.filters.to ?? '';
    }
});
const invalid = computed(() =>
    Boolean(from.value && to.value && from.value > to.value),
);
const apply = (period: Period) => {
    open.value = false;
    emit(
        'apply',
        period,
        period === 'custom' ? from.value : null,
        period === 'custom' ? to.value : null,
    );
};
</script>

<template>
    <Popover v-model:open="open">
        <PopoverTrigger as-child>
            <button class="bod-control" type="button" :disabled="disabled">
                <CalendarDays aria-hidden="true" />
                <span
                    ><span class="sr-only">Periode: </span
                    >{{ periodLabel(filters.from, filters.to) }}</span
                >
                <ChevronDown class="bod-control-arrow" aria-hidden="true" />
            </button>
        </PopoverTrigger>
        <PopoverContent align="end" class="bod-popover">
            <button
                v-for="item in PERIODS"
                :key="item.key"
                type="button"
                class="bod-popover-item"
                :aria-pressed="filters.period === item.key"
                @click="apply(item.key)"
            >
                {{ item.label }}
                <Check v-if="filters.period === item.key" aria-hidden="true" />
            </button>
            <form @submit.prevent="apply('custom')">
                <p>Rentang khusus</p>
                <div>
                    <label
                        >Dari<input
                            v-model="from"
                            type="date"
                            required
                            :aria-invalid="invalid"
                    /></label>
                    <label
                        >Sampai<input
                            v-model="to"
                            type="date"
                            required
                            :aria-invalid="invalid"
                    /></label>
                </div>
                <p v-if="invalid" class="bod-popover-error" role="alert">
                    Tanggal akhir harus sama dengan atau setelah tanggal mulai.
                </p>
                <button type="submit" :disabled="invalid || !from || !to">
                    Terapkan rentang
                </button>
            </form>
        </PopoverContent>
    </Popover>
</template>
