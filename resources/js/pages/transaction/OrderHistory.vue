<script setup>
import { onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import AppIcon from '@/components/AppIcon.vue';
import DataPagination from '@/components/DataPagination.vue';
import PageHeader from '@/components/PageHeader.vue';
import SearchInput from '@/components/SearchInput.vue';
import { notifyError } from '@/lib/alert';
import { formatDateTime, formatRupiah } from '@/lib/format';
import http from '@/lib/http';

/*
 * Order list. The cashier page "Riwayat Transaksi" shows the user's own orders;
 * the admin page "Semua Transaksi" shows every order with its cashier.
 */
const props = defineProps({
    endpoint: { type: String, required: true },
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
    showCashier: { type: Boolean, default: false },
});

const route = useRoute();
const router = useRouter();

const orders = ref([]);
const meta = ref(null);
const loading = ref(false);
const search = ref(route.query.search ?? '');
const page = ref(Number(route.query.page) || 1);

async function load() {
    loading.value = true;
    try {
        const { data } = await http.get(props.endpoint, { params: { search: search.value, page: page.value } });
        orders.value = data.data;
        meta.value = data;
    } catch {
        notifyError('Data transaksi gagal dimuat.');
    } finally {
        loading.value = false;
    }
}

// The page number and search text stay in the URL, so a reload or the back button keeps them.
watch(search, () => {
    page.value = 1;
    load();
});
watch(page, load);
// Both history pages use this component; Vue reuses it when moving from one to the other.
watch(
    () => props.endpoint,
    () => {
        orders.value = [];
        if (search.value === '' && page.value === 1) load();
        search.value = '';
        page.value = 1;
    },
);
watch([search, page], () => router.replace({ query: { ...(search.value && { search: search.value }), ...(page.value > 1 && { page: page.value }) } }));
onMounted(load);

/** "Chocolatos dan 2 lainnya" */
function productSummary(order) {
    const [first, ...rest] = order.details;
    if (!first) return '-';
    return rest.length ? `${first.product?.name} dan ${rest.length} lainnya` : first.product?.name;
}
</script>

<template>
    <PageHeader :title="title" :subtitle="subtitle" />

    <div class="card">
        <div class="border-b border-slate-200 p-4"><SearchInput :key="endpoint" v-model="search" placeholder="Cari nomor order atau invoice..." /></div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th v-if="showCashier">Kasir</th>
                        <th>Customer</th>
                        <th>Produk</th>
                        <th class="text-right">Total Harga</th>
                        <th>Tanggal</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="order in orders" :key="order.id">
                        <td class="font-medium text-slate-900">#{{ order.id }}</td>
                        <td v-if="showCashier">{{ order.cashier?.name ?? 'Dihapus' }}</td>
                        <td>{{ order.customer?.name ?? 'Dihapus' }}</td>
                        <td>{{ productSummary(order) }}</td>
                        <td class="text-right font-medium">{{ formatRupiah(order.total) }}</td>
                        <td class="text-slate-500">{{ formatDateTime(order.created_at) }}</td>
                        <td class="text-right">
                            <RouterLink :to="{ name: 'cashier.invoice', params: { invoice: order.invoice } }" class="btn-secondary px-3 py-1.5">
                                <AppIcon name="eye" /> Invoice
                            </RouterLink>
                        </td>
                    </tr>
                    <tr v-if="!orders.length">
                        <td :colspan="showCashier ? 7 : 6" class="py-10 text-center text-slate-400">{{ loading ? 'Memuat...' : 'Belum ada transaksi.' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <DataPagination :meta="meta" @change="page = $event" />
    </div>
</template>
