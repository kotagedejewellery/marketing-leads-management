<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { LogOut } from '@lucide/vue';
import { ref } from 'vue';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

defineOptions({ inheritAttrs: false });
const isLoggingOut = ref(false);
const isLogoutDialogOpen = ref(false);
const logout = () =>
    router.post(
        '/logout',
        {},
        {
            onStart: () => {
                isLoggingOut.value = true;
                isLogoutDialogOpen.value = false;
            },
            onFinish: () => (isLoggingOut.value = false),
        },
    );
</script>

<template>
    <Dialog v-model:open="isLogoutDialogOpen">
        <DialogTrigger as-child>
            <button
                v-bind="$attrs"
                class="inline-flex min-h-11 items-center gap-1 rounded-lg transition disabled:cursor-not-allowed disabled:opacity-60"
                type="button"
                :disabled="isLoggingOut"
            >
                <LogOut class="size-3.5" />{{
                    isLoggingOut ? 'Keluar…' : 'Keluar'
                }}
            </button>
        </DialogTrigger>
        <DialogContent :show-close-button="!isLoggingOut">
            <DialogHeader>
                <DialogTitle>Keluar dari dashboard?</DialogTitle>
                <DialogDescription>
                    Sesi Anda akan diakhiri pada perangkat ini.
                </DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <DialogClose as-child>
                    <button
                        class="kgj-button-secondary"
                        type="button"
                        :disabled="isLoggingOut"
                    >
                        Batalkan
                    </button>
                </DialogClose>
                <button
                    class="kgj-button-primary"
                    type="button"
                    :disabled="isLoggingOut"
                    @click="logout"
                >
                    {{ isLoggingOut ? 'Mengeluarkan…' : 'Ya, keluar' }}
                </button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
