<script setup>
import { computed } from 'vue';
import AppIcon from '@/components/AppIcon.vue';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();

const greeting = computed(() => {
    const hour = new Date().getHours();
    if (hour < 11) return 'Selamat pagi';
    if (hour < 15) return 'Selamat siang';
    if (hour < 19) return 'Selamat sore';
    return 'Selamat malam';
});

const today = new Intl.DateTimeFormat('id-ID', { dateStyle: 'full' }).format(new Date());

const shortcuts = computed(() => [
    { name: 'cashier.index', icon: 'cart', label: 'Transaksi Baru', description: 'Buka halaman kasir dan layani pembeli.' },
    { name: 'cashier.history', icon: 'clock', label: 'Riwayat Transaksi', description: 'Lihat transaksi Anda dan cetak ulang invoice.' },
    ...(auth.isAdmin ? [{ name: 'admin.dashboard', icon: 'home', label: 'Dashboard', description: 'Ringkasan penjualan bulan ini.' }] : []),
]);
</script>

<template>
    <div class="card overflow-hidden">
        <div class="bg-linear-to-br from-brand-600 to-brand-700 px-6 py-8 text-white sm:px-8">
            <p class="text-sm text-brand-100">{{ today }}</p>
            <h1 class="mt-1 text-2xl font-semibold">{{ greeting }}, {{ auth.user?.name }}!</h1>
            <p class="mt-1 text-brand-100">Anda masuk sebagai {{ auth.user?.level }}. Pilih menu untuk mulai bekerja.</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        <RouterLink
            v-for="shortcut in shortcuts"
            :key="shortcut.name"
            :to="{ name: shortcut.name }"
            class="card group flex items-start gap-4 p-5 transition hover:border-brand-500 hover:shadow-md"
        >
            <span class="flex size-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
                <AppIcon :name="shortcut.icon" />
            </span>
            <span>
                <span class="block font-semibold text-slate-900">{{ shortcut.label }}</span>
                <span class="mt-1 block text-sm text-slate-500">{{ shortcut.description }}</span>
            </span>
        </RouterLink>
    </div>
</template>
