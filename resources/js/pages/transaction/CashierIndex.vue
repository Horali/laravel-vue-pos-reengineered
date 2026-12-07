<script setup>
import { computed, ref, watch } from 'vue';
import AppIcon from '@/components/AppIcon.vue';
import BaseModal from '@/components/BaseModal.vue';
import PageHeader from '@/components/PageHeader.vue';
import { Swal, notifyError } from '@/lib/alert';
import { formatRupiah, imageUrl } from '@/lib/format';
import http, { validationErrors } from '@/lib/http';
import { cartTotal, lineTotal, unitPrice } from './pricing';

const WALK_IN_ID = 1;
const CASH_ID = 1;

// Product search
const search = ref('');
const results = ref([]);
// '' (nothing to show), 'empty' (no product matches) or 'error' (the request failed).
const searchStatus = ref('');
let searchTimer;

watch(search, (text) => {
    clearTimeout(searchTimer);
    searchStatus.value = '';
    if (text.trim() === '') {
        results.value = [];
        return;
    }
    searchTimer = setTimeout(async () => {
        try {
            const { data } = await http.get('product/search', { params: { search: text } });
            if (search.value !== text) return;
            results.value = data;
            searchStatus.value = data.length ? '' : 'empty';
        } catch {
            if (search.value !== text) return;
            results.value = [];
            searchStatus.value = 'error';
        }
    }, 250);
});

// Cart: each item keeps its own quantity, so removing or adding items never mixes them up.
const cart = ref([]);
const total = computed(() => cartTotal(cart.value));

function addToCart(product) {
    if (cart.value.some((item) => item.id === product.id)) {
        notifyError('Barang sudah ditambahkan.');
    } else if (product.stock < 1) {
        notifyError(`Stok ${product.name} habis.`);
    } else {
        cart.value.push({ ...product, quantity: 1 });
    }
    search.value = '';
    results.value = [];
}

function addFirstResult() {
    if (results.value.length) addToCart(results.value[0]);
}

/** Keeps the quantity between 1 and the stock; the totals follow automatically. */
function setQuantity(item, value) {
    const quantity = Math.floor(Number(value)) || 1;
    item.quantity = Math.min(Math.max(quantity, 1), item.stock);
}

/** While typing: an empty field is allowed, any number is cut to the stock at once. */
function onQuantityInput(item, input) {
    if (input.value === '') return;
    setQuantity(item, input.value);
    input.value = item.quantity;
}

function removeFromCart(index) {
    cart.value.splice(index, 1);
}

// Payment
const bayar = ref(0);
const bayarError = ref('');
const kembalian = computed(() => Math.max(Number(bayar.value) - total.value, 0));

watch([bayar, total], () => {
    if (Number(bayar.value) >= total.value) bayarError.value = '';
});

// Customer and payment method modal
const detailsOpen = ref(false);
const customers = ref([]);
const paymentMethods = ref([]);
const customer = ref(WALK_IN_ID);
const paymentMethod = ref(CASH_ID);
const processing = ref(false);
const lastOrder = ref(null);

async function openDetails() {
    if (Number(bayar.value) < total.value) {
        bayarError.value = `Minimal bayar adalah ${formatRupiah(total.value)}`;
        return;
    }
    try {
        const [customerResponse, methodResponse] = await Promise.all([http.get('customer/all'), http.get('payment-method')]);
        customers.value = customerResponse.data.data;
        paymentMethods.value = methodResponse.data.data;
        detailsOpen.value = true;
    } catch {
        notifyError('Data customer gagal dimuat.');
    }
}

async function processTransaction() {
    processing.value = true;
    try {
        const { data } = await http.post('transaction/new', {
            cart: cart.value.map(({ id, quantity }) => ({ id, quantity })),
            bayar: Number(bayar.value),
            customer: customer.value,
            payment_method: paymentMethod.value,
        });

        lastOrder.value = data.data;
        detailsOpen.value = false;
        cart.value = [];
        bayar.value = 0;
        customer.value = WALK_IN_ID;
        paymentMethod.value = CASH_ID;
        Swal.fire({ icon: 'success', title: 'Sukses!', text: 'Sukses membuat pesanan.', timer: 2000, showConfirmButton: false });
    } catch (error) {
        detailsOpen.value = false;
        const errors = validationErrors(error);
        notifyError(Object.values(errors)[0] ?? error.response?.data?.message);
    } finally {
        processing.value = false;
    }
}
</script>

<template>
    <PageHeader title="Transaksi" subtitle="Cari produk dengan kode atau nama, lalu proses pembayaran" />

    <div
        v-if="lastOrder"
        class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800"
    >
        <div class="space-y-0.5">
            <p class="font-semibold">Transaksi Sukses! Order #{{ lastOrder.id }}</p>
            <p>
                Total Harga: <b>{{ formatRupiah(lastOrder.total) }}</b> · Jumlah Bayar: <b>{{ formatRupiah(lastOrder.bayar) }}</b> · Kembalian:
                <b>{{ formatRupiah(lastOrder.kembalian) }}</b>
            </p>
        </div>
        <div class="flex gap-2">
            <RouterLink :to="{ name: 'cashier.invoice', params: { invoice: lastOrder.invoice } }" class="btn-primary">
                <AppIcon name="printer" /> Lihat Invoice
            </RouterLink>
            <button class="btn-secondary px-2" title="Tutup" @click="lastOrder = null"><AppIcon name="x" /></button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <!-- Cart -->
        <div class="card min-w-0 xl:col-span-2">
            <div class="border-b border-slate-200 p-4">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400"><AppIcon name="search" /></span>
                    <input
                        v-model="search"
                        type="search"
                        class="input py-2.5 pl-10"
                        placeholder="Cari kode atau nama produk, tekan Enter untuk menambah"
                        aria-label="Cari produk"
                        autofocus
                        @keydown.enter.prevent="addFirstResult"
                    />
                    <ul v-if="results.length" class="absolute z-10 mt-2 w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                        <li v-for="product in results" :key="product.id">
                            <button
                                type="button"
                                class="flex w-full items-center gap-3 px-4 py-2.5 text-left transition hover:bg-slate-50 disabled:opacity-50"
                                :disabled="product.stock < 1"
                                @click="addToCart(product)"
                            >
                                <img :src="imageUrl('products', product.image_name)" alt="" class="size-10 rounded-lg object-cover" />
                                <span class="flex-1">
                                    <span class="block text-sm font-medium text-slate-900">
                                        <b>{{ product.code.toUpperCase() }}</b> - {{ product.name }}
                                    </span>
                                    <span class="text-xs text-slate-500">Stok {{ product.stock }}</span>
                                </span>
                                <span class="text-right text-sm">
                                    <span class="block font-medium text-slate-900">{{ formatRupiah(unitPrice(product).price) }}</span>
                                    <span v-if="unitPrice(product).discount" class="badge bg-emerald-50 text-emerald-700">Diskon {{ unitPrice(product).discount }}%</span>
                                </span>
                            </button>
                        </li>
                    </ul>
                    <p
                        v-else-if="searchStatus"
                        class="absolute z-10 mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-lg"
                        :class="searchStatus === 'error' ? 'text-rose-600' : 'text-slate-500'"
                        role="status"
                    >
                        {{ searchStatus === 'error' ? 'Pencarian gagal. Periksa koneksi lalu coba lagi.' : 'Produk tidak ditemukan.' }}
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th class="w-28">Jumlah</th>
                            <th>Sisa Stok</th>
                            <th>Harga</th>
                            <th>PPN</th>
                            <th class="text-right">Total Harga</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in cart" :key="item.id">
                            <td>{{ index + 1 }}</td>
                            <td>
                                <div class="font-medium text-slate-900">{{ item.name }}</div>
                                <div class="text-xs text-slate-500">{{ item.code.toUpperCase() }}</div>
                            </td>
                            <td>
                                <input
                                    :value="item.quantity"
                                    type="number"
                                    min="1"
                                    :max="item.stock"
                                    class="input w-20"
                                    @input="onQuantityInput(item, $event.target)"
                                    @change="setQuantity(item, $event.target.value)"
                                />
                            </td>
                            <td>{{ item.stock - item.quantity }}</td>
                            <td>
                                <div>{{ formatRupiah(unitPrice(item).net) }}</div>
                                <div v-if="unitPrice(item).discount" class="text-xs">
                                    <span class="text-slate-400 line-through">{{ formatRupiah(item.price) }}</span>
                                    <span class="ml-1 font-medium text-emerald-600">DISKON {{ unitPrice(item).discount }}%</span>
                                </div>
                            </td>
                            <td>{{ formatRupiah(unitPrice(item).ppn) }}</td>
                            <td class="text-right font-medium">{{ formatRupiah(lineTotal(item)) }}</td>
                            <td class="text-right">
                                <button class="btn-danger px-2" title="Hapus" @click="removeFromCart(index)"><AppIcon name="trash" /></button>
                            </td>
                        </tr>
                        <tr v-if="!cart.length">
                            <td colspan="8" class="py-14 text-center text-slate-400">
                                <div class="mb-2 flex justify-center text-slate-300"><AppIcon name="cart" /></div>
                                Belum ada produk di daftar pembelian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payment -->
        <div class="card h-fit p-5">
            <h2 class="font-semibold text-slate-900">Pembayaran</h2>
            <div class="mt-4 rounded-xl bg-slate-900 p-4 text-white">
                <p class="text-xs tracking-wide text-slate-400 uppercase">Total Harga</p>
                <p class="mt-1 text-3xl font-semibold">{{ formatRupiah(total) }}</p>
                <p class="mt-1 text-xs text-slate-400">{{ cart.length }} produk · termasuk PPN</p>
            </div>

            <div class="mt-4">
                <div class="flex items-center justify-between">
                    <label class="label" for="bayar">Nominal Bayar</label>
                    <button class="mb-1 text-xs font-medium text-brand-600 hover:underline" :disabled="!cart.length" @click="bayar = total">Uang pas</button>
                </div>
                <input id="bayar" v-model="bayar" type="number" min="0" class="input text-lg" :class="{ 'border-rose-400': bayarError }" :disabled="!cart.length" />
                <p v-if="bayarError" class="field-error">{{ bayarError }}</p>
            </div>

            <div class="mt-4">
                <span class="label">Kembalian</span>
                <p class="rounded-lg bg-slate-50 px-3 py-2 text-lg font-semibold text-slate-900">{{ formatRupiah(kembalian) }}</p>
            </div>

            <button class="btn-primary mt-5 w-full py-3" :disabled="!cart.length" @click="openDetails">Proses</button>
        </div>
    </div>

    <BaseModal v-model="detailsOpen" title="Isi Data">
        <form id="transaction-form" class="space-y-4" @submit.prevent="processTransaction">
            <div>
                <label class="label" for="customer">Customer</label>
                <select id="customer" v-model="customer" class="input">
                    <option v-for="item in customers" :key="item.id" :value="item.id">{{ item.name }} ({{ item.role }})</option>
                </select>
            </div>
            <div>
                <label class="label" for="payment-method">Metode Pembayaran</label>
                <select id="payment-method" v-model="paymentMethod" class="input">
                    <option v-for="method in paymentMethods" :key="method.id" :value="method.id">{{ method.name }}</option>
                </select>
            </div>
            <dl class="grid grid-cols-2 gap-2 rounded-xl bg-slate-50 p-4 text-sm">
                <dt class="text-slate-500">Total Harga</dt>
                <dd class="text-right font-medium">{{ formatRupiah(total) }}</dd>
                <dt class="text-slate-500">Jumlah Bayar</dt>
                <dd class="text-right font-medium">{{ formatRupiah(bayar) }}</dd>
                <dt class="text-slate-500">Kembalian</dt>
                <dd class="text-right font-semibold text-slate-900">{{ formatRupiah(kembalian) }}</dd>
            </dl>
        </form>
        <template #footer>
            <button class="btn-secondary" @click="detailsOpen = false">Tutup</button>
            <button class="btn-primary" form="transaction-form" :disabled="processing">{{ processing ? 'Memproses...' : 'Selesai' }}</button>
        </template>
    </BaseModal>
</template>
