<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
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
const editingSource = ref<number | null>(null);
const selectSource = (source: Source) => {
    editingSource.value = editingSource.value === source.id ? null : source.id;
    replaceForm.reset();
    replaceForm.clearErrors();
};
const replace = (source: Source) =>
    replaceForm.patch(
        `/branches/${props.branchId}/monthly-sheets/${source.id}`,
        {
            preserveScroll: true,
            onSuccess: () => {
                replaceForm.reset();
                editingSource.value = null;
            },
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
const monthLabel = (month: string) =>
    new Intl.DateTimeFormat('id-ID', {
        month: 'long',
        year: 'numeric',
        timeZone: 'UTC',
    }).format(new Date(`${month}-01T00:00:00Z`));
</script>

<template>
    <details class="mt-3 text-sm">
        <summary class="cursor-pointer font-semibold text-kgj-gold-deep">
            Kelola spreadsheet ({{ sources.length }} bulan)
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
                    {{ monthLabel(source.period) }}
                    <span v-if="source.period === currentMonth()"
                        >· Bulan berjalan</span
                    >
                </p>
                <details class="text-xs text-kgj-muted">
                    <summary class="cursor-pointer">
                        Lihat ID spreadsheet
                    </summary>
                    <p class="break-all">{{ source.spreadsheet_id }}</p>
                </details>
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
                        ·
                        {{
                            new Date(source.last_attempt_at).toLocaleString(
                                'id-ID',
                                { timeZone: 'Asia/Jakarta' },
                            )
                        }}
                        WIB</span
                    >
                </p>
                <p v-if="source.last_error" class="text-xs text-kgj-rose">
                    {{ source.last_error }}
                </p>
                <button
                    class="mt-1 min-h-11 underline underline-offset-4"
                    type="button"
                    :disabled="
                        syncForm.processing || source.period > currentMonth()
                    "
                    @click="sync(source)"
                >
                    Sinkronkan {{ monthLabel(source.period) }}
                </button>
                <button
                    class="mt-1 ml-3 min-h-11 underline underline-offset-4"
                    type="button"
                    @click="emit('review', source.id)"
                >
                    Periksa {{ monthLabel(source.period) }}
                </button>
                <p
                    v-if="source.period > currentMonth()"
                    class="text-xs text-kgj-muted"
                >
                    Sinkronisasi dimulai saat bulan ini tiba.
                </p>
                <div class="mt-1">
                    <button
                        type="button"
                        class="min-h-11 underline underline-offset-4"
                        :aria-expanded="editingSource === source.id"
                        @click="selectSource(source)"
                    >
                        Ganti ID
                    </button>
                    <form
                        v-if="editingSource === source.id"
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
                </div>
            </li>
        </ul>
        <details class="mt-3">
            <summary class="cursor-pointer font-semibold text-kgj-gold-deep">
                Tambah spreadsheet bulan
            </summary>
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
    </details>
</template>
