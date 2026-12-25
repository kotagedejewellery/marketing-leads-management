<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ChevronDown, Ellipsis } from '@lucide/vue';
import { computed, nextTick, ref } from 'vue';
import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/components/ui/collapsible';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

type Account = {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'cs' | 'bod';
    bod_all_branches: boolean;
    bod_branch_ids: number[];
    branch_id: number | null;
    branch_name: string | null;
    active: boolean;
    awaiting_lead_count: number;
    reconcilable_lead_count: number;
    legacy_collaborator_count: number;
    source_name_aliases: string[];
};
type UnmatchedSourceName = {
    name: string;
    branch_id: number;
    branch_name: string;
    count: number;
    ambiguous: boolean;
};
type NameWithoutAccount = { id: number; name: string; branch_name: string };
const props = defineProps<{
    accounts: Account[];
    branches: { id: number; name: string }[];
    unmatched_source_names: UnmatchedSourceName[];
    names_without_account: NameWithoutAccount[];
}>();
const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'cs' as 'admin' | 'cs' | 'bod',
    bod_all_branches: true,
    bod_branch_ids: [] as number[],
    branch_id: '',
    source_name_aliases: '',
    active: true,
    release_historical_confirmed: false,
});
const editingId = ref<number | null>(null);
const accountToToggle = ref<{ account: Account; active: boolean } | null>(null);
const accountToLink = ref<Account | null>(null);
const accountToReconcile = ref<Account | null>(null);
const needsBranch = computed(() => form.role === 'cs');
const editingAccount = computed(() =>
    props.accounts.find((account) => account.id === editingId.value),
);
const needsLegacyRelease = computed(() =>
    Boolean(
        editingAccount.value?.active &&
        form.active &&
        form.role === 'cs' &&
        editingAccount.value.branch_id !== Number(form.branch_id) &&
        editingAccount.value.legacy_collaborator_count,
    ),
);
const prefillNote = ref('');
const cancel = () => {
    editingId.value = null;
    prefillNote.value = '';
    form.reset();
    form.clearErrors();
};
const edit = (account: Account) => {
    editingId.value = account.id;
    form.name = account.name;
    form.email = account.email;
    form.password = '';
    form.role = account.role;
    form.branch_id = account.branch_id ? String(account.branch_id) : '';
    form.source_name_aliases = account.source_name_aliases.join('\n');
    form.bod_all_branches = account.role !== 'bod' || account.bod_all_branches;
    form.bod_branch_ids = [...account.bod_branch_ids];
    form.active = account.active;
    form.release_historical_confirmed = false;
    form.clearErrors();
};
const save = () => {
    const options = { onSuccess: cancel };
    if (editingId.value) form.patch(`/accounts/${editingId.value}`, options);
    else form.post('/accounts', options);
};
// Source names without an account, grouped by branch with the largest share first.
const reviewOpen = ref(false);
const unmatchedGroups = computed(() => {
    const groups = new Map<
        number,
        {
            branch_id: number;
            branch_name: string;
            total: number;
            items: UnmatchedSourceName[];
        }
    >();
    for (const item of props.unmatched_source_names) {
        const group = groups.get(item.branch_id) ?? {
            branch_id: item.branch_id,
            branch_name: item.branch_name,
            total: 0,
            items: [],
        };
        group.total += item.count;
        group.items.push(item);
        groups.set(item.branch_id, group);
    }

    return [...groups.values()]
        .map((group) => ({
            ...group,
            items: [...group.items].sort((a, b) => b.count - a.count),
        }))
        .sort((a, b) => b.total - a.total);
});
const unmatchedLeadTotal = computed(() =>
    props.unmatched_source_names.reduce((sum, item) => sum + item.count, 0),
);
// Mirrors App\Support\CsName::key, which decides whether a source name belongs to an account.
const csNameKey = (name: string) => {
    const key = name.trim().toLowerCase();
    return key === 'bela' ? 'bella' : key;
};
const branchCsAccounts = (branchId: number) =>
    props.accounts.filter(
        (account) =>
            account.role === 'cs' &&
            account.active &&
            account.branch_id === branchId,
    );
const accountsUsingName = (item: UnmatchedSourceName) =>
    branchCsAccounts(item.branch_id).filter((account) =>
        [account.name, ...account.source_name_aliases].some(
            (name) => csNameKey(name) === csNameKey(item.name),
        ),
    );
const focusField = (id: string) =>
    nextTick(() => document.getElementById(id)?.focus());
const addAsAlias = (account: Account, item: UnmatchedSourceName) => {
    edit(account);
    const aliases = account.source_name_aliases;
    if (!aliases.some((name) => csNameKey(name) === csNameKey(item.name))) {
        form.source_name_aliases = [...aliases, item.name].join('\n');
    }
    prefillNote.value = `“${item.name}” ditambahkan ke nama sumber ${account.name}. Pilih Simpan perubahan untuk menyimpan.`;
    focusField('account-aliases');
};
const reviewAccount = (account: Account, item: UnmatchedSourceName) => {
    edit(account);
    prefillNote.value = `“${item.name}” dipakai lebih dari satu akun di ${item.branch_name}. Hapus nama ini dari akun yang tidak sesuai.`;
    focusField('account-aliases');
};
const createFromSourceName = (item: UnmatchedSourceName) => {
    cancel();
    form.name = item.name;
    form.role = 'cs';
    form.branch_id = String(item.branch_id);
    prefillNote.value = `Akun CS baru untuk “${item.name}” di ${item.branch_name}. Lengkapi email dan kata sandi, lalu pilih Tambah akun.`;
    focusField('account-email');
};
const recordWithoutAccount = (item: UnmatchedSourceName) =>
    router.post(
        '/accounts/names-without-account',
        { branch_id: item.branch_id, name: item.name },
        { preserveScroll: true, preserveState: true },
    );
const undoWithoutAccount = (item: NameWithoutAccount) =>
    router.delete(`/accounts/names-without-account/${item.id}`, {
        preserveScroll: true,
        preserveState: true,
    });
const accountScope = (account: Account) => {
    if (account.role !== 'bod') return account.branch_name;
    if (account.bod_all_branches) return 'Semua cabang';

    return props.branches
        .filter((branch) => account.bod_branch_ids.includes(branch.id))
        .map((branch) => branch.name)
        .join(', ');
};
const setActive = (account: Account, active: boolean) => {
    accountToToggle.value = null;
    router.patch(`/accounts/${account.id}`, {
        name: account.name,
        email: account.email,
        password: '',
        role: account.role,
        branch_id: account.branch_id ? String(account.branch_id) : '',
        source_name_aliases: account.source_name_aliases.join('\n'),
        bod_all_branches: account.bod_all_branches,
        bod_branch_ids: account.bod_branch_ids,
        active,
    });
};
const linkAwaitingLeads = () => {
    if (!accountToLink.value) return;
    router.post(
        `/accounts/${accountToLink.value.id}/link-awaiting-leads`,
        {},
        {
            preserveScroll: true,
            onFinish: () => (accountToLink.value = null),
        },
    );
};
const reconcileSourceLeads = () => {
    if (!accountToReconcile.value) return;
    router.post(
        `/accounts/${accountToReconcile.value.id}/reconcile-source-leads`,
        {},
        {
            preserveScroll: true,
            onFinish: () => (accountToReconcile.value = null),
        },
    );
};
</script>

<template>
    <Head title="Akun" />
    <section class="kgj-page">
        <p class="kgj-eyebrow">Kontrol akses</p>
        <h1 class="mt-2 text-4xl font-semibold tracking-[-.04em] sm:text-5xl">
            Akun.
        </h1>
        <p class="kgj-subtitle">
            Satu cabang dapat memiliki beberapa akun CS aktif.
        </p>
        <Collapsible
            v-if="unmatched_source_names.length || names_without_account.length"
            v-model:open="reviewOpen"
            as="section"
            class="kgj-surface mt-6 overflow-hidden"
            aria-labelledby="unmatched-names-heading"
        >
            <div
                class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5"
            >
                <div>
                    <h2 id="unmatched-names-heading" class="font-semibold">
                        Nama CS sumber perlu diperiksa
                    </h2>
                    <p class="mt-1 text-sm text-kgj-muted">
                        <strong class="text-kgj-ink tabular-nums">{{
                            unmatched_source_names.length
                        }}</strong>
                        nama ·
                        <strong class="text-kgj-ink tabular-nums">{{
                            unmatchedGroups.length
                        }}</strong>
                        cabang ·
                        <strong class="text-kgj-ink tabular-nums">{{
                            unmatchedLeadTotal.toLocaleString('id-ID')
                        }}</strong>
                        lead belum terhubung ke akun CS
                    </p>
                </div>
                <CollapsibleTrigger as-child>
                    <button class="kgj-button-secondary shrink-0" type="button">
                        {{ reviewOpen ? 'Sembunyikan' : 'Tampilkan' }}
                        <ChevronDown
                            class="size-4 transition-transform"
                            :class="{ 'rotate-180': reviewOpen }"
                            aria-hidden="true"
                        />
                    </button>
                </CollapsibleTrigger>
            </div>
            <CollapsibleContent>
                <div class="border-t border-kgj-line p-4 sm:p-5">
                    <p class="text-sm text-kgj-muted">
                        Jadikan nama sebagai alias akun CS yang sesuai, buat
                        akun baru, atau catat sebagai CS tanpa akun bila
                        orangnya sudah keluar atau pindah cabang. Penugasan yang
                        sudah ada tetap dipertahankan sampai admin
                        merekonsiliasinya.
                    </p>
                    <div
                        class="mt-4 grid gap-x-8 gap-y-6 md:grid-cols-2 xl:grid-cols-3"
                    >
                        <section
                            v-for="group in unmatchedGroups"
                            :key="group.branch_id"
                            :aria-labelledby="`unmatched-branch-${group.branch_id}`"
                        >
                            <h3
                                :id="`unmatched-branch-${group.branch_id}`"
                                class="flex items-baseline justify-between gap-3 border-b border-kgj-line pb-2 text-[11px] font-bold tracking-[0.12em] text-kgj-muted uppercase"
                            >
                                {{ group.branch_name }}
                                <span class="tabular-nums"
                                    >{{
                                        group.total.toLocaleString('id-ID')
                                    }}
                                    lead</span
                                >
                            </h3>
                            <ul class="divide-y divide-kgj-line">
                                <li
                                    v-for="item in group.items"
                                    :key="item.name"
                                    class="flex min-h-11 items-center gap-3 text-sm"
                                >
                                    <span class="min-w-0 flex-1">
                                        <strong
                                            class="block truncate font-medium"
                                            >{{ item.name }}</strong
                                        >
                                        <span
                                            v-if="item.ambiguous"
                                            class="block text-xs text-[#865124]"
                                            >Cocok dengan beberapa akun</span
                                        >
                                    </span>
                                    <span class="text-kgj-muted tabular-nums"
                                        >{{ item.count }} lead</span
                                    >
                                    <DropdownMenu>
                                        <DropdownMenuTrigger as-child>
                                            <button
                                                class="flex size-11 shrink-0 cursor-pointer items-center justify-center rounded-lg text-kgj-muted transition hover:bg-[#f3f0e8] hover:text-kgj-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-kgj-gold"
                                                type="button"
                                                :aria-label="`Tindak lanjuti nama ${item.name} di ${item.branch_name}`"
                                            >
                                                <Ellipsis
                                                    class="size-4"
                                                    aria-hidden="true"
                                                />
                                            </button>
                                        </DropdownMenuTrigger>
                                        <DropdownMenuContent
                                            align="end"
                                            class="w-64 border-kgj-line bg-kgj-paper text-kgj-ink"
                                        >
                                            <template v-if="item.ambiguous">
                                                <DropdownMenuLabel
                                                    class="text-xs font-normal text-kgj-muted"
                                                    >Periksa akun yang memakai
                                                    nama ini</DropdownMenuLabel
                                                >
                                                <DropdownMenuItem
                                                    v-for="account in accountsUsingName(
                                                        item,
                                                    )"
                                                    :key="account.id"
                                                    @select="
                                                        reviewAccount(
                                                            account,
                                                            item,
                                                        )
                                                    "
                                                    >{{
                                                        account.name
                                                    }}</DropdownMenuItem
                                                >
                                            </template>
                                            <template v-else>
                                                <DropdownMenuLabel
                                                    class="text-xs font-normal text-kgj-muted"
                                                    >Jadikan alias akun CS
                                                    {{
                                                        item.branch_name
                                                    }}</DropdownMenuLabel
                                                >
                                                <DropdownMenuItem
                                                    v-for="account in branchCsAccounts(
                                                        item.branch_id,
                                                    )"
                                                    :key="account.id"
                                                    @select="
                                                        addAsAlias(
                                                            account,
                                                            item,
                                                        )
                                                    "
                                                    >{{
                                                        account.name
                                                    }}</DropdownMenuItem
                                                >
                                                <DropdownMenuItem
                                                    v-if="
                                                        !branchCsAccounts(
                                                            item.branch_id,
                                                        ).length
                                                    "
                                                    disabled
                                                    >Belum ada akun CS aktif di
                                                    cabang ini</DropdownMenuItem
                                                >
                                            </template>
                                            <DropdownMenuSeparator />
                                            <DropdownMenuItem
                                                v-if="!item.ambiguous"
                                                @select="
                                                    recordWithoutAccount(item)
                                                "
                                                >Catat sebagai CS tanpa
                                                akun</DropdownMenuItem
                                            >
                                            <DropdownMenuItem
                                                @select="
                                                    createFromSourceName(item)
                                                "
                                                >Buat akun CS
                                                baru</DropdownMenuItem
                                            >
                                        </DropdownMenuContent>
                                    </DropdownMenu>
                                </li>
                            </ul>
                        </section>
                    </div>
                    <section
                        v-if="names_without_account.length"
                        class="mt-6 border-t border-kgj-line pt-4"
                        aria-labelledby="names-without-account-heading"
                    >
                        <h3
                            id="names-without-account-heading"
                            class="font-semibold"
                        >
                            CS tanpa akun
                        </h3>
                        <p class="mt-1 text-sm text-kgj-muted">
                            Nama ini tampil di barisnya sendiri pada Dashboard
                            BOD. Tidak ada akun login yang dibuat.
                        </p>
                        <ul
                            class="mt-2 grid gap-x-8 md:grid-cols-2 xl:grid-cols-3"
                        >
                            <li
                                v-for="item in names_without_account"
                                :key="item.id"
                                class="flex min-h-11 items-center gap-3 border-b border-kgj-line text-sm"
                            >
                                <span class="min-w-0 flex-1 truncate"
                                    ><strong class="font-medium">{{
                                        item.name
                                    }}</strong>
                                    <span class="text-kgj-muted">
                                        · {{ item.branch_name }}</span
                                    ></span
                                >
                                <button
                                    type="button"
                                    class="min-h-11 shrink-0 cursor-pointer rounded-lg px-2 font-medium text-kgj-muted transition hover:text-kgj-ink focus-visible:outline-2 focus-visible:outline-kgj-gold"
                                    :aria-label="`Batalkan catatan ${item.name} di ${item.branch_name}`"
                                    @click="undoWithoutAccount(item)"
                                >
                                    Batalkan
                                </button>
                            </li>
                        </ul>
                    </section>
                </div>
            </CollapsibleContent>
        </Collapsible>
        <form
            class="kgj-surface mt-7 grid gap-4 p-4 sm:p-5 md:grid-cols-2"
            @submit.prevent="save"
        >
            <label class="grid gap-1 text-sm font-medium"
                >Nama<input
                    id="account-name"
                    v-model="form.name"
                    class="kgj-input"
                    required
                    :aria-invalid="Boolean(form.errors.name)"
                /><span v-if="form.errors.name" class="text-[#a23e2b]">{{
                    form.errors.name
                }}</span></label
            >
            <label class="grid gap-1 text-sm font-medium"
                >Email<input
                    id="account-email"
                    v-model="form.email"
                    type="email"
                    class="kgj-input"
                    required
                    :aria-invalid="Boolean(form.errors.email)"
                /><span v-if="form.errors.email" class="text-[#a23e2b]">{{
                    form.errors.email
                }}</span></label
            >
            <label class="grid gap-1 text-sm font-medium"
                >{{ editingId ? 'Kata sandi baru (opsional)' : 'Kata sandi'
                }}<input
                    id="account-password"
                    v-model="form.password"
                    type="password"
                    minlength="12"
                    class="kgj-input"
                    :required="!editingId"
                    :aria-invalid="Boolean(form.errors.password)"
                /><span v-if="form.errors.password" class="text-[#a23e2b]">{{
                    form.errors.password
                }}</span></label
            >
            <label class="grid gap-1 text-sm font-medium"
                >Peran<select
                    id="account-role"
                    v-model="form.role"
                    class="kgj-input"
                >
                    <option value="cs">CS</option>
                    <option value="admin">Admin</option>
                    <option value="bod">BOD (lihat ringkasan)</option></select
                ><span v-if="form.errors.role" class="text-[#a23e2b]">{{
                    form.errors.role
                }}</span></label
            >
            <fieldset
                v-if="form.role === 'bod'"
                class="text-sm md:col-span-2"
                :aria-describedby="
                    form.errors.bod_branch_ids ? 'bod-scope-error' : undefined
                "
            >
                <legend class="font-medium">Cabang yang dapat dilihat</legend>
                <label class="mt-1 flex min-h-11 items-center gap-2"
                    ><input
                        v-model="form.bod_all_branches"
                        class="size-4 accent-[#8a6b2d]"
                        type="checkbox"
                    />
                    Semua cabang, termasuk cabang baru</label
                >
                <div
                    v-if="!form.bod_all_branches"
                    class="flex flex-wrap gap-x-6"
                >
                    <label
                        v-for="branch in props.branches"
                        :key="branch.id"
                        class="flex min-h-11 items-center gap-2"
                        ><input
                            v-model="form.bod_branch_ids"
                            class="size-4 accent-[#8a6b2d]"
                            type="checkbox"
                            :value="branch.id"
                        />
                        {{ branch.name }}</label
                    >
                </div>
                <p class="text-xs text-kgj-muted">
                    Akun BOD hanya membuka Dashboard BOD dan tidak dapat melihat
                    data pelanggan.
                </p>
                <span
                    v-if="form.errors.bod_branch_ids"
                    id="bod-scope-error"
                    class="text-[#a23e2b]"
                    >{{ form.errors.bod_branch_ids }}</span
                >
            </fieldset>
            <label v-if="needsBranch" class="grid gap-1 text-sm font-medium"
                >Cabang<select
                    id="account-branch"
                    v-model="form.branch_id"
                    class="kgj-input"
                    required
                    :aria-invalid="Boolean(form.errors.branch_id)"
                >
                    <option value="">Pilih cabang</option>
                    <option
                        v-for="branch in props.branches"
                        :key="branch.id"
                        :value="String(branch.id)"
                    >
                        {{ branch.name }}
                    </option></select
                ><span v-if="form.errors.branch_id" class="text-[#a23e2b]">{{
                    form.errors.branch_id
                }}</span></label
            >
            <label v-if="needsBranch" class="grid gap-1 text-sm font-medium"
                >Nama CS sumber / alias<textarea
                    id="account-aliases"
                    v-model="form.source_name_aliases"
                    class="kgj-input min-h-24"
                    placeholder="Satu nama per baris"
                ></textarea
                ><span class="text-xs font-normal text-kgj-muted"
                    >Gunakan bila nama di spreadsheet berbeda dari nama
                    akun.</span
                ><span
                    v-if="form.errors.source_name_aliases"
                    class="text-[#a23e2b]"
                    >{{ form.errors.source_name_aliases }}</span
                ></label
            >
            <label
                v-if="editingId"
                class="flex min-h-11 items-center gap-2 text-sm font-medium"
                ><input
                    v-model="form.active"
                    class="size-4 accent-[#8a6b2d]"
                    type="checkbox"
                />
                Akun aktif</label
            >
            <label
                v-if="needsLegacyRelease"
                class="flex items-start gap-2 text-sm md:col-span-2"
            >
                <input
                    v-model="form.release_historical_confirmed"
                    type="checkbox"
                    class="mt-1 size-4"
                />
                <span
                    >Saya mengakhiri
                    {{ editingAccount?.legacy_collaborator_count }} hak
                    pendamping historis saat akun pindah cabang. Riwayat tetap
                    tersimpan.
                    <span
                        v-if="form.errors.release_historical_confirmed"
                        class="block text-kgj-rose"
                        >{{ form.errors.release_historical_confirmed }}</span
                    >
                </span>
            </label>
            <p
                v-if="prefillNote"
                class="text-sm text-kgj-gold-deep md:col-span-2"
                role="status"
            >
                {{ prefillNote }}
            </p>
            <div class="flex items-end gap-2">
                <button class="kgj-button-primary" :disabled="form.processing">
                    {{
                        form.processing
                            ? 'Menyimpan…'
                            : editingId
                              ? 'Simpan perubahan'
                              : 'Tambah akun'
                    }}</button
                ><button
                    v-if="editingId || prefillNote"
                    class="kgj-button-secondary"
                    type="button"
                    @click="cancel"
                >
                    Batal
                </button>
            </div>
        </form>
        <div class="mt-6 grid gap-3 md:hidden">
            <article
                v-for="account in accounts"
                :key="account.id"
                class="kgj-surface p-4"
                :class="{ 'opacity-60': !account.active }"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold">{{ account.name }}</h2>
                        <p class="mt-1 text-sm break-all text-kgj-muted">
                            {{ account.email }}
                        </p>
                    </div>
                    <span
                        class="kgj-status"
                        :class="
                            account.active ? 'text-kgj-sage' : 'text-kgj-muted'
                        "
                        >{{ account.active ? 'Aktif' : 'Nonaktif' }}</span
                    >
                </div>
                <p class="mt-4 text-sm">
                    {{ account.role.toUpperCase() }} ·
                    {{ accountScope(account) || 'Tanpa cabang' }}
                </p>
                <p
                    v-if="account.awaiting_lead_count"
                    class="mt-2 text-sm font-semibold text-kgj-gold-deep"
                >
                    {{ account.awaiting_lead_count }} lead menunggu akun ini
                </p>
                <p
                    v-if="account.source_name_aliases.length"
                    class="mt-2 text-xs text-kgj-muted"
                >
                    Nama sumber: {{ account.source_name_aliases.join(', ') }}
                </p>
                <p
                    v-if="account.reconcilable_lead_count"
                    class="mt-2 text-sm font-semibold text-kgj-ink"
                >
                    {{ account.reconcilable_lead_count }} lead historis perlu
                    ditinjau
                </p>
                <div class="mt-4 flex gap-2">
                    <button
                        class="kgj-button-secondary flex-1"
                        type="button"
                        @click="edit(account)"
                    >
                        Ubah</button
                    ><button
                        class="kgj-button-secondary flex-1"
                        type="button"
                        @click="
                            accountToToggle = {
                                account,
                                active: !account.active,
                            }
                        "
                    >
                        {{ account.active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </div>
                <button
                    v-if="account.awaiting_lead_count"
                    class="mt-3 min-h-11 text-sm font-semibold text-kgj-gold-deep underline underline-offset-4"
                    type="button"
                    @click="accountToLink = account"
                >
                    Hubungkan lead sumber
                </button>
                <button
                    v-if="account.reconcilable_lead_count"
                    class="mt-3 min-h-11 text-sm font-semibold text-kgj-ink underline underline-offset-4"
                    type="button"
                    @click="accountToReconcile = account"
                >
                    Rekonsiliasi lead historis
                </button>
            </article>
            <p v-if="!accounts.length" class="py-10 text-center text-kgj-muted">
                Belum ada akun.
            </p>
        </div>
        <div class="kgj-table mt-6 hidden overflow-x-auto md:block">
            <table class="w-full min-w-[720px] text-sm">
                <thead>
                    <tr class="text-left">
                        <th class="p-4">Nama</th>
                        <th class="p-4">Peran</th>
                        <th class="p-4">Cabang</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="account in accounts"
                        :key="account.id"
                        :class="{ 'opacity-60': !account.active }"
                    >
                        <td class="p-4 font-semibold">
                            {{ account.name
                            }}<small class="block font-normal text-[#62665b]">{{
                                account.email
                            }}</small>
                            <small
                                v-if="account.awaiting_lead_count"
                                class="mt-1 block font-semibold text-kgj-gold-deep"
                                >{{ account.awaiting_lead_count }} lead menunggu
                                akun ini</small
                            >
                            <small
                                v-if="account.reconcilable_lead_count"
                                class="mt-1 block font-semibold text-kgj-ink"
                                >{{ account.reconcilable_lead_count }} lead
                                historis perlu ditinjau</small
                            >
                        </td>
                        <td class="p-4">{{ account.role.toUpperCase() }}</td>
                        <td class="p-4">{{ accountScope(account) || '—' }}</td>
                        <td class="p-4">
                            {{ account.active ? 'Aktif' : 'Nonaktif' }}
                        </td>
                        <td class="p-4 text-right">
                            <button
                                class="inline-flex min-h-11 items-center text-sm font-semibold text-kgj-gold-deep underline decoration-[#c4a45d] underline-offset-4"
                                type="button"
                                @click="edit(account)"
                            >
                                Ubah</button
                            ><button
                                class="ml-3 inline-flex min-h-11 items-center text-sm font-semibold underline underline-offset-4"
                                :class="
                                    account.active
                                        ? 'text-kgj-rose decoration-[#dfafa8]'
                                        : 'text-kgj-gold-deep decoration-[#c4a45d]'
                                "
                                type="button"
                                @click="
                                    accountToToggle = {
                                        account,
                                        active: !account.active,
                                    }
                                "
                            >
                                {{
                                    account.active ? 'Nonaktifkan' : 'Aktifkan'
                                }}
                            </button>
                            <button
                                v-if="account.awaiting_lead_count"
                                class="ml-3 inline-flex min-h-11 items-center text-sm font-semibold text-kgj-gold-deep underline decoration-[#c4a45d] underline-offset-4"
                                type="button"
                                @click="accountToLink = account"
                            >
                                Hubungkan lead
                            </button>
                            <button
                                v-if="account.reconcilable_lead_count"
                                class="ml-3 inline-flex min-h-11 items-center text-sm font-semibold text-kgj-ink underline underline-offset-4"
                                type="button"
                                @click="accountToReconcile = account"
                            >
                                Rekonsiliasi
                            </button>
                        </td>
                    </tr>
                    <tr v-if="!accounts.length">
                        <td colspan="5" class="p-10 text-center text-[#62665b]">
                            Belum ada akun.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Dialog
            :open="Boolean(accountToToggle)"
            @update:open="(open) => !open && (accountToToggle = null)"
        >
            <DialogContent
                ><DialogHeader
                    ><DialogTitle>{{
                        accountToToggle?.active
                            ? 'Aktifkan akun?'
                            : 'Nonaktifkan akun?'
                    }}</DialogTitle
                    ><DialogDescription>{{
                        accountToToggle?.active
                            ? `Akun ${accountToToggle?.account.name} dapat kembali masuk ke dashboard.`
                            : `Akun ${accountToToggle?.account.name} tidak dapat masuk lagi dan lead yang ditangani akan dilepas.`
                    }}</DialogDescription></DialogHeader
                ><DialogFooter
                    ><DialogClose as-child
                        ><button class="kgj-button-secondary" type="button">
                            Batalkan
                        </button></DialogClose
                    ><button
                        class="min-h-11 rounded-lg px-4 text-sm font-semibold text-white"
                        :class="
                            accountToToggle?.active
                                ? 'bg-kgj-sage hover:bg-[#3f5e4d]'
                                : 'bg-kgj-rose hover:bg-[#84362e]'
                        "
                        type="button"
                        @click="
                            accountToToggle &&
                            setActive(
                                accountToToggle.account,
                                accountToToggle.active,
                            )
                        "
                    >
                        {{
                            accountToToggle?.active
                                ? 'Aktifkan akun'
                                : 'Nonaktifkan akun'
                        }}
                    </button></DialogFooter
                ></DialogContent
            >
        </Dialog>
        <Dialog
            :open="Boolean(accountToLink)"
            @update:open="(open) => !open && (accountToLink = null)"
        >
            <DialogContent
                ><DialogHeader
                    ><DialogTitle
                        >Hubungkan lead dari Nama CS sumber?</DialogTitle
                    ><DialogDescription
                        >{{ accountToLink?.awaiting_lead_count || 0 }} lead
                        dengan Nama CS sumber yang cocok akan menjadi tanggung
                        jawab {{ accountToLink?.name }}. CS pendamping yang
                        sudah ada tidak diubah.</DialogDescription
                    ></DialogHeader
                ><DialogFooter
                    ><DialogClose as-child
                        ><button class="kgj-button-secondary" type="button">
                            Batalkan
                        </button></DialogClose
                    ><button
                        class="kgj-button-primary"
                        type="button"
                        @click="linkAwaitingLeads"
                    >
                        Hubungkan lead
                    </button></DialogFooter
                ></DialogContent
            >
        </Dialog>
        <Dialog
            :open="Boolean(accountToReconcile)"
            @update:open="(open) => !open && (accountToReconcile = null)"
        >
            <DialogContent
                ><DialogHeader
                    ><DialogTitle
                        >Rekonsiliasi lead historis dari Nama CS
                        sumber?</DialogTitle
                    ><DialogDescription
                        >{{ accountToReconcile?.reconcilable_lead_count || 0 }}
                        lead lama yang namanya cocok akan menetapkan
                        {{ accountToReconcile?.name }} sebagai CS utama. CS
                        pendamping yang ada tidak diubah.</DialogDescription
                    ></DialogHeader
                ><DialogFooter
                    ><DialogClose as-child
                        ><button class="kgj-button-secondary" type="button">
                            Batalkan
                        </button></DialogClose
                    ><button
                        class="kgj-button-primary"
                        type="button"
                        @click="reconcileSourceLeads"
                    >
                        Rekonsiliasi lead
                    </button></DialogFooter
                ></DialogContent
            >
        </Dialog>
    </section>
</template>
