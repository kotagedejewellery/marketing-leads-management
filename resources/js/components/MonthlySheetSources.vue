<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { jakartaMonth } from '@/lib/lead-period';

type Source = {
    id: number;
    period: string;
    spreadsheet_id: string;
    last_attempt_at: string | null;
    last_status: 'success' | 'partial' | 'failed' | null;
    last_error: string | null;
};

const props = defineProps<{ branchId: number; sources: Source[] }>();
const emit = defineEmits<{ review: [sourceId: number] }>();
const form = useForm({ period: '', spreadsheet_id: '' });
const syncForm = useForm({});
const replaceForm = useForm({ spreadsheet_id: '' });
const replace = (source: Source) =>
    replaceForm.patch(
        `/branches/${props.branchId}/monthly-sheets/${source.id}`,
        {
            preserveScroll: true,
            onSuccess: () => replaceForm.reset(),
        },
    );
const save = () =>
    form.post(`/branches/${props.branchId}/monthly-sheets`, {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
const sync = (source: Source) =>
    syncForm.post(
        `/branches/${props.branchId}/monthly-sheets/${source.id}/sync`,
        {
            preserveScroll: true,
        },
    );
const currentMonth = () => jakartaMonth(new Date());
</script>

<template>
    <details class="mt-3 text-sm">
        <summary class="cursor-pointer font-semibold text-kgj-gold-deep">
            Spreadsheet per bulan ({{ sources.length }})
        </summary>
        <p class="mt-2 text-xs text-kgj-muted">
            Daftarkan bulan berjalan agar sinkronisasi otomatis berlanjut. Bulan
            sebelumnya disinkronkan setiap hari dan dapat disinkronkan melalui
            tombol di bawah; lead tidak diarsipkan otomatis.
        </p>
        <ul v-if="sources.length" class="mt-2 space-y-2">
            <li
                v-for="source in sources"
                :key="source.id"
                class="border-b border-kgj-line pb-2"
            >
                <p class="font-semibold">
                    {{ source.period }}
                    <span v-if="source.period === currentMonth()"
                        >· Bulan berjalan</span
                    >
                </p>
                <p class="text-xs break-all text-kgj-muted">
                    {{ source.spreadsheet_id }}
                </p>
                <p class="text-xs text-kgj-muted">
                    {{
                        source.last_status === 'success'
                            ? 'Berhasil'
                            : source.last_status === 'partial'
                              ? 'Sebagian berhasil'
                              : source.last_status === 'failed'
                                ? 'Gagal'
                                : 'Belum disinkronkan'
                    }}
                    <span v-if="source.last_attempt_at">
                        · {{ source.last_attempt_at }}</span
                    >
                </p>
                <p v-if="source.last_error" class="text-xs text-kgj-rose">
                    {{ source.last_error }}
                </p>
                <button
                    class="mt-1 underline underline-offset-4"
                    type="button"
                    :disabled="
                        syncForm.processing || source.period > currentMonth()
                    "
                    @click="sync(source)"
                >
                    Sinkronkan
                </button>
                <button
                    class="mt-1 ml-3 underline underline-offset-4"
                    type="button"
                    @click="emit('review', source.id)"
                >
                    Periksa bulan ini
                </button>
                <details class="mt-1">
                    <summary
                        class="cursor-pointer underline underline-offset-4"
                    >
                        Ganti ID
                    </summary>
                    <form
                        class="mt-2 grid gap-2"
                        @submit.prevent="replace(source)"
                    >
                        <label class="grid gap-1 text-xs font-semibold"
                            >ID spreadsheet baru
                            <input
                                v-model="replaceForm.spreadsheet_id"
                                class="kgj-input"
                                maxlength="128"
                                required
                            />
                        </label>
                        <p
                            v-if="replaceForm.errors.spreadsheet_id"
                            role="alert"
                            class="text-xs text-kgj-rose"
                        >
                            {{ replaceForm.errors.spreadsheet_id }}
                        </p>
                        <button
                            class="kgj-button-secondary justify-self-start"
                            :disabled="replaceForm.processing"
                            type="submit"
                        >
                            Simpan ID
                        </button>
                    </form>
                </details>
            </li>
        </ul>
        <form class="mt-3 grid gap-2" @submit.prevent="save">
            <label class="grid gap-1 text-xs font-semibold"
                >Bulan spreadsheet<input
                    v-model="form.period"
                    type="month"
                    class="kgj-input"
                    required
            /></label>
            <label class="grid gap-1 text-xs font-semibold"
                >ID spreadsheet<input
                    v-model="form.spreadsheet_id"
                    class="kgj-input"
                    maxlength="128"
                    required
            /></label>
            <p
                v-if="form.errors.period || form.errors.spreadsheet_id"
                role="alert"
                class="text-xs text-kgj-rose"
            >
                {{ form.errors.period || form.errors.spreadsheet_id }}
            </p>
            <button
                class="kgj-button-secondary justify-self-start"
                :disabled="form.processing"
                type="submit"
            >
                {{ form.processing ? 'Memeriksa…' : 'Tambahkan bulan' }}
            </button>
        </form>
    </details>
</template>
