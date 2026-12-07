<script setup>
import { onMounted, ref, watch } from 'vue';
import AppIcon from '@/components/AppIcon.vue';
import BaseModal from '@/components/BaseModal.vue';
import DataPagination from '@/components/DataPagination.vue';
import PageHeader from '@/components/PageHeader.vue';
import { confirmDelete, notifyError, notifySuccess } from '@/lib/alert';
import { formatRupiah, imageUrl } from '@/lib/format';
import http, { validationErrors } from '@/lib/http';

const items = ref([]);
const meta = ref(null);
const page = ref(1);
const loading = ref(false);

const modalOpen = ref(false);
const form = ref({ product_code: '', amount: '' });
const errors = ref({});
const saving = ref(false);

// Product search list, like the original: type a name or code, then pick a product.
const suggestions = ref([]);
let searchTimer;
let pickedCode = null;
watch(
    () => form.value.product_code,
    (text) => {
        clearTimeout(searchTimer);
        if (!text || text === pickedCode) {
            suggestions.value = [];
            return;
        }
        searchTimer = setTimeout(async () => {
            try {
                const { data } = await http.get('product/search', { params: { search: text } });
                suggestions.value = data;
            } catch {
                suggestions.value = [];
            }
        }, 300);
    },
);

function pickProduct(product) {
    pickedCode = product.code;
    form.value.product_code = product.code;
    suggestions.value = [];
}

async function load() {
    loading.value = true;
    try {
        const { data } = await http.get('discount', { params: { page: page.value } });
        items.value = data.data;
        meta.value = data;
    } catch {
        notifyError('Data gagal dimuat.');
    } finally {
        loading.value = false;
    }
}
onMounted(load);

function changePage(value) {
    page.value = value;
    load();
}

function openCreate() {
    form.value = { product_code: '', amount: '' };
    suggestions.value = [];
    pickedCode = null;
    errors.value = {};
    modalOpen.value = true;
}

async function save() {
    saving.value = true;
    errors.value = {};
    try {
        await http.post('discount', form.value);
        modalOpen.value = false;
        notifySuccess('Diskon disimpan.');
        await load();
    } catch (error) {
        if (error.response?.status === 422) errors.value = validationErrors(error);
        else notifyError();
    } finally {
        saving.value = false;
    }
}

async function remove(item) {
    if (!(await confirmDelete(`Diskon ${item.product?.name}`))) return;
    try {
        await http.delete(`discount/${item.id}`);
        notifySuccess('Diskon dihapus.');
        if (items.value.length === 1 && page.value > 1) page.value--;
        await load();
    } catch {
        notifyError();
    }
}
</script>

<template>
    <PageHeader title="Diskon" subtitle="Satu produk punya satu diskon (persen)">
        <template #actions>
            <button class="btn-primary" @click="openCreate"><AppIcon name="plus" /> Tambah Diskon</button>
        </template>
    </PageHeader>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Produk</th><th>Kode</th><th>Harga</th><th>Diskon</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    <tr v-for="item in items" :key="item.id">
                        <td class="font-medium text-slate-900">{{ item.product?.name }}</td>
                        <td>{{ item.product?.code }}</td>
                        <td>{{ formatRupiah(item.product?.price) }}</td>
                        <td><span class="badge bg-amber-50 text-amber-700">{{ item.amount }}%</span></td>
                        <td class="text-right"><button class="btn-danger px-2" title="Hapus" @click="remove(item)"><AppIcon name="trash" /></button></td>
                    </tr>
                    <tr v-if="!items.length"><td colspan="5" class="py-10 text-center text-slate-400">{{ loading ? 'Memuat...' : 'Belum ada diskon.' }}</td></tr>
                </tbody>
            </table>
        </div>
        <DataPagination :meta="meta" @change="changePage" />
    </div>

    <BaseModal v-model="modalOpen" title="Tambah Diskon">
        <form id="discount-form" class="space-y-4" @submit.prevent="save">
            <div class="relative">
                <label class="label" for="discount-product-code">Nama / kode produk</label>
                <input id="discount-product-code" v-model="form.product_code" class="input" placeholder="Cari kode atau nama produk" autocomplete="off" />
                <ul v-if="suggestions.length" class="absolute z-10 mt-1 w-full overflow-hidden rounded-lg border border-slate-200 bg-white shadow-lg">
                    <li v-for="product in suggestions" :key="product.id">
                        <button type="button" class="flex w-full items-center gap-3 px-3 py-2 text-left text-sm hover:bg-slate-50" @click="pickProduct(product)">
                            <img :src="imageUrl('products', product.image_name)" alt="" class="size-8 rounded object-cover" />
                            <span><b>{{ product.code.toUpperCase() }}</b> - {{ product.name }}</span>
                        </button>
                    </li>
                </ul>
                <p v-if="errors.product_code" class="field-error">{{ errors.product_code }}</p>
            </div>
            <div>
                <label class="label" for="discount-amount">Diskon (%)</label>
                <input id="discount-amount" v-model="form.amount" type="number" min="0" max="100" step="0.01" class="input" />
                <p v-if="errors.amount" class="field-error">{{ errors.amount }}</p>
            </div>
            <p class="text-xs text-slate-500">Jika produk sudah punya diskon, nilainya diganti.</p>
        </form>
        <template #footer>
            <button class="btn-secondary" @click="modalOpen = false">Batal</button>
            <button class="btn-primary" form="discount-form" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
        </template>
    </BaseModal>
</template>
