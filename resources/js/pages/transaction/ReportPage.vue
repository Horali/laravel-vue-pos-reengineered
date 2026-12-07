<script setup>
import { computed, onMounted, ref } from 'vue';
import AppIcon from '@/components/AppIcon.vue';
import PageHeader from '@/components/PageHeader.vue';
import { notifyError } from '@/lib/alert';
import http from '@/lib/http';
import BarChart from './BarChart.vue';

const report = ref(null);
const downloading = ref('');

const dayLabel = new Intl.DateTimeFormat('id-ID', { weekday: 'short', day: 'numeric' });

const totals = computed(() => {
    const total = report.value?.total ?? {};
    return [
        { label: 'Total Produk', value: total.product },
        { label: 'Total Kategori Produk', value: total.category },
        { label: 'Total Transaksi Bulan Ini', value: total.transaction_thismo },
        { label: 'Total Keseluruhan Transaksi', value: total.transaction },
        { label: 'Total Produk Terjual', value: total.product_sold },
        { label: 'Total Produk Terjual (Bulan Ini)', value: total.product_sold_thismo },
        { label: 'Total Customer', value: total.customer },
    ];
});

const chartPoints = computed(() =>
    (report.value?.transaction.chart ?? []).map((day) => ({ label: dayLabel.format(new Date(`${day.y}T00:00:00`)), value: day.a })),
);

const documents = [
    { key: 'transaction', label: 'Laporan Transaksi', description: 'Semua transaksi dengan kasir, customer dan produk' },
    { key: 'products', label: 'Daftar Produk', description: 'Kode, harga, PPN, kategori dan stok' },
    { key: 'users', label: 'Daftar Pengguna', description: 'Admin dan kasir beserta kontaknya' },
];

onMounted(async () => {
    try {
        const { data } = await http.get('report');
        report.value = data;
    } catch {
        notifyError('Data laporan gagal dimuat.');
    }
});

/** The PDF needs the login token, so it is fetched as a file and then saved by the browser. */
async function downloadPdf(key) {
    downloading.value = key;
    try {
        const response = await http.get(`report/pdf_${key}`, { responseType: 'blob' });
        const name = response.headers['content-disposition']?.match(/filename="?([^";]+)"?/)?.[1] ?? `${key}.pdf`;
        const url = URL.createObjectURL(response.data);
        const link = Object.assign(document.createElement('a'), { href: url, download: name, hidden: true });
        document.body.append(link);
        link.click();
        link.remove();
        // Some browsers start the download after click() returns, so the URL stays valid a little longer.
        setTimeout(() => URL.revokeObjectURL(url), 10_000);
    } catch {
        notifyError('PDF gagal dibuat.');
    } finally {
        downloading.value = '';
    }
}
</script>

<template>
    <PageHeader title="Laporan" subtitle="Ringkasan data toko dan dokumen PDF" />

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="card xl:col-span-1">
            <h2 class="border-b border-slate-200 px-5 py-4 font-semibold text-slate-900">Ringkasan</h2>
            <dl class="divide-y divide-slate-100">
                <div v-for="item in totals" :key="item.label" class="flex items-center justify-between px-5 py-3 text-sm">
                    <dt class="text-slate-500">{{ item.label }}</dt>
                    <dd class="font-semibold text-slate-900">{{ item.value ?? '…' }}</dd>
                </div>
            </dl>
        </div>

        <div class="card p-5 xl:col-span-2">
            <h2 class="font-semibold text-slate-900">Laporan Transaksi</h2>
            <p class="mb-6 text-sm text-slate-500">Jumlah transaksi per hari, 7 hari terakhir</p>
            <BarChart v-if="report" :points="chartPoints" value-label="Jumlah Penjualan:" />
            <div v-else class="h-72 animate-pulse rounded-xl bg-slate-100" />
        </div>
    </div>

    <div class="card mt-6">
        <h2 class="border-b border-slate-200 px-5 py-4 font-semibold text-slate-900">Unduh Laporan</h2>
        <ul class="divide-y divide-slate-100">
            <li v-for="(doc, index) in documents" :key="doc.key" class="flex flex-wrap items-center justify-between gap-4 px-5 py-4">
                <div class="flex items-center gap-4">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-slate-100 text-sm font-semibold text-slate-600">{{ index + 1 }}</span>
                    <div>
                        <p class="font-medium text-slate-900">{{ doc.label }}</p>
                        <p class="text-sm text-slate-500">{{ doc.description }}</p>
                    </div>
                </div>
                <button class="btn-primary" :disabled="downloading !== ''" @click="downloadPdf(doc.key)">
                    <AppIcon name="download" /> {{ downloading === doc.key ? 'Membuat PDF...' : 'PDF' }}
                </button>
            </li>
        </ul>
    </div>
</template>
