<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import AppIcon from '@/components/AppIcon.vue';
import PageHeader from '@/components/PageHeader.vue';
import { formatDateTime, formatRupiah } from '@/lib/format';
import http from '@/lib/http';

const route = useRoute();
const order = ref(null);
const notFound = ref(false);

onMounted(async () => {
    try {
        const { data } = await http.get(`transaction/invoice/${route.params.invoice}`);
        order.value = data;
    } catch {
        notFound.value = true;
    }
});

// order_details.price is the unit price with PPN; ppn and subtotal are line totals.
const lines = computed(() =>
    order.value.details.map((detail) => ({
        id: detail.id,
        name: detail.product?.name ?? '-',
        quantity: detail.quantity,
        unitPrice: detail.price - detail.ppn / detail.quantity,
        total: detail.subtotal - detail.ppn,
    })),
);
const subtotal = computed(() => order.value.total - order.value.total_ppn);

function print() {
    window.print();
}
</script>

<template>
    <PageHeader title="Invoice" class="print:hidden">
        <template #actions>
            <button v-if="order" class="btn-primary" @click="print"><AppIcon name="printer" /> Print</button>
        </template>
    </PageHeader>

    <div v-if="notFound" class="card p-10 text-center text-slate-500">Invoice tidak ditemukan.</div>
    <div v-else-if="!order" class="card p-10 text-center text-slate-400">Memuat...</div>

    <div v-else id="invoice" class="card mx-auto max-w-3xl p-5 sm:p-8">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-6">
            <div class="flex items-center gap-3">
                <span class="flex size-10 items-center justify-center rounded-xl bg-brand-600 text-white"><AppIcon name="store" size="size-6" /></span>
                <div>
                    <p class="text-lg font-semibold text-slate-900">POS Kasir</p>
                    <p class="text-xs text-slate-500">Invoice {{ order.invoice }}</p>
                </div>
            </div>
            <p class="text-right text-lg font-semibold text-slate-900">Order #{{ order.id }}</p>
        </div>

        <div class="grid gap-6 py-6 text-sm sm:grid-cols-2">
            <address class="not-italic">
                <p class="mb-1 font-semibold text-slate-900">Ditagihkan Kepada</p>
                <p>{{ order.customer?.name }}</p>
                <p class="text-slate-500">{{ order.customer?.alamat }}</p>
                <p class="text-slate-500">{{ order.customer?.kota }}, {{ order.customer?.provinsi }}</p>
            </address>
            <address class="not-italic sm:text-right">
                <p class="mb-1 font-semibold text-slate-900">Dikirim Kepada</p>
                <p>{{ order.customer?.name }}</p>
                <p class="text-slate-500">{{ order.customer?.alamat }}</p>
                <p class="text-slate-500">{{ order.customer?.kota }}, {{ order.customer?.provinsi }}</p>
            </address>
            <div>
                <p class="mb-1 font-semibold text-slate-900">Metode Pembayaran</p>
                <p>{{ order.payment_method?.name }}</p>
            </div>
            <div class="sm:text-right">
                <p class="mb-1 font-semibold text-slate-900">Tanggal Pesanan</p>
                <p>{{ formatDateTime(order.created_at) }}</p>
                <p class="text-slate-500">Kasir: {{ order.cashier?.name ?? '-' }}</p>
            </div>
        </div>

        <h2 class="mb-3 font-semibold text-slate-900">Ringkasan Pesanan</h2>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th class="text-right">Harga</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="line in lines" :key="line.id">
                        <td>{{ line.name }}</td>
                        <td class="text-right">{{ formatRupiah(line.unitPrice) }}</td>
                        <td class="text-center">{{ line.quantity }}</td>
                        <td class="text-right">{{ formatRupiah(line.total) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <dl class="ml-auto mt-4 grid max-w-xs grid-cols-2 gap-y-2 text-sm">
            <dt class="text-slate-500">Subtotal</dt>
            <dd class="text-right">{{ formatRupiah(subtotal) }}</dd>
            <dt class="text-slate-500">PPN</dt>
            <dd class="text-right">{{ formatRupiah(order.total_ppn) }}</dd>
            <dt class="border-t border-slate-200 pt-2 font-semibold text-slate-900">Total</dt>
            <dd class="border-t border-slate-200 pt-2 text-right text-lg font-semibold text-slate-900">{{ formatRupiah(order.total) }}</dd>
            <dt class="text-slate-500">Bayar</dt>
            <dd class="text-right">{{ formatRupiah(order.bayar) }}</dd>
            <dt class="text-slate-500">Kembalian</dt>
            <dd class="text-right">{{ formatRupiah(order.kembalian) }}</dd>
        </dl>
    </div>
</template>

<style>
/* Print only the invoice, without the sidebar and the top bar. */
@media print {
    body * {
        visibility: hidden;
    }
    #invoice,
    #invoice * {
        visibility: visible;
    }
    #invoice {
        position: absolute;
        inset: 0 0 auto 0;
        max-width: none;
        border: 0;
        box-shadow: none;
    }
}
</style>
