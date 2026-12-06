<script setup>
import { onMounted, ref } from 'vue';
import PageHeader from '@/components/PageHeader.vue';
import { notifyError } from '@/lib/alert';
import { formatRupiah } from '@/lib/format';
import http from '@/lib/http';
import StatCard from './StatCard.vue';

const stats = ref(null);
const monthName = new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric' }).format(new Date());
const number = (value) => Number(value).toLocaleString('id-ID');

onMounted(async () => {
    try {
        const { data } = await http.get('admin/home');
        stats.value = data;
    } catch {
        notifyError('Data dashboard gagal dimuat.');
    }
});
</script>

<template>
    <PageHeader title="Dashboard" :subtitle="`Ringkasan penjualan ${monthName}, dibandingkan dengan bulan lalu`" />

    <div v-if="stats" class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
            label="Transaksi Bulan Ini"
            icon="cart"
            :value="number(stats.transaksi_bulan_ini)"
            :growth="stats.peningkatan_transaksi"
            :note="`Bulan lalu: ${number(stats.transaksi_bulan_lalu)}`"
        />
        <StatCard
            label="Pendapatan Bulan Ini"
            icon="archive"
            :value="formatRupiah(stats.pendapatan_bulan_ini)"
            :growth="stats.peningkatan_pendapatan"
            :note="`Bulan lalu: ${formatRupiah(stats.pendapatan_bulan_lalu)}`"
        />
        <StatCard label="Harga Rata-rata" icon="tag" :value="formatRupiah(stats.average_price)" note="Harga jual produk termasuk PPN" />
        <StatCard
            label="Produk Terjual Bulan Ini"
            icon="box"
            :value="number(stats.product_sold)"
            :growth="stats.peningkatan_product_sold"
            :note="`Bulan lalu: ${number(stats.product_sold_lastmo)}`"
        />
    </div>
    <div v-else class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <div v-for="n in 4" :key="n" class="card h-36 animate-pulse bg-slate-100" />
    </div>
</template>
