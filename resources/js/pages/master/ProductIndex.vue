<script setup>
import { onMounted, ref } from 'vue';
import AppIcon from '@/components/AppIcon.vue';
import BaseModal from '@/components/BaseModal.vue';
import DataPagination from '@/components/DataPagination.vue';
import PageHeader from '@/components/PageHeader.vue';
import SearchInput from '@/components/SearchInput.vue';
import { formatRupiah, imageUrl } from '@/lib/format';
import http from '@/lib/http';
import ImageField from './ImageField.vue';
import { useResource } from './useResource';

const empty = () => ({ name: '', code: '', category_id: '', description: '', price: '', ppn: 0, stock: 0, photo: null });

const { items, meta, search, page, loading, modalOpen, editingId, form, errors, saving, openCreate, openEdit, save, remove } =
    useResource('product', 'Produk', empty);

// The category dropdown needs all categories, not only one page.
const categories = ref([]);
onMounted(async () => {
    const { data } = await http.get('category', { params: { per_page: 100 } });
    categories.value = data.data;
});
</script>

<template>
    <PageHeader title="Produk" subtitle="Barang yang dijual">
        <template #actions>
            <button class="btn-primary" @click="openCreate"><AppIcon name="plus" /> Tambah Produk</button>
        </template>
    </PageHeader>

    <div class="card">
        <div class="border-b border-slate-200 p-4"><SearchInput v-model="search" placeholder="Cari nama atau kode..." /></div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Foto</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>PPN</th><th>Stok</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    <tr v-for="item in items" :key="item.id">
                        <td><img :src="imageUrl('products', item.image_name)" alt="" class="h-12 w-12 rounded-lg object-cover" /></td>
                        <td><div class="font-medium text-slate-900">{{ item.name }}</div><div class="text-xs text-slate-500">{{ item.code }}</div></td>
                        <td>
                            {{ item.category?.name ?? '-' }}
                            <span v-if="item.category?.deleted_at" class="text-xs text-rose-600">(dihapus)</span>
                        </td>
                        <td>{{ formatRupiah(item.price) }}</td>
                        <td>{{ item.ppn }}%</td>
                        <td><span class="badge" :class="item.stock > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'">{{ item.stock }}</span></td>
                        <td class="text-right">
                            <button class="btn-secondary mr-1 px-2" title="Ubah" @click="openEdit(item.id)"><AppIcon name="edit" /></button>
                            <button class="btn-danger px-2" title="Hapus" @click="remove(item)"><AppIcon name="trash" /></button>
                        </td>
                    </tr>
                    <tr v-if="!items.length"><td colspan="7" class="py-10 text-center text-slate-400">{{ loading ? 'Memuat...' : 'Belum ada produk.' }}</td></tr>
                </tbody>
            </table>
        </div>
        <DataPagination :meta="meta" @change="page = $event" />
    </div>

    <BaseModal v-model="modalOpen" :title="editingId ? 'Ubah Produk' : 'Tambah Produk'" size="max-w-2xl">
        <form id="product-form" class="grid gap-4 sm:grid-cols-2" @submit.prevent="save">
            <div>
                <label class="label" for="product-name">Nama</label>
                <input id="product-name" v-model="form.name" class="input" />
                <p v-if="errors.name" class="field-error">{{ errors.name }}</p>
            </div>
            <div>
                <label class="label" for="product-code">Kode</label>
                <input id="product-code" v-model="form.code" class="input" />
                <p v-if="errors.code" class="field-error">{{ errors.code }}</p>
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="product-category-id">Kategori</label>
                <select id="product-category-id" v-model="form.category_id" class="input">
                    <option value="" disabled>Pilih kategori</option>
                    <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                </select>
                <p v-if="errors.category_id" class="field-error">{{ errors.category_id }}</p>
            </div>
            <div>
                <label class="label" for="product-price">Harga (Rp)</label>
                <input id="product-price" v-model="form.price" type="number" min="0" class="input" />
                <p v-if="errors.price" class="field-error">{{ errors.price }}</p>
            </div>
            <div>
                <label class="label" for="product-ppn">PPN (%)</label>
                <input id="product-ppn" v-model="form.ppn" type="number" min="0" max="100" step="0.01" class="input" />
                <p v-if="errors.ppn" class="field-error">{{ errors.ppn }}</p>
            </div>
            <div>
                <label class="label" for="product-stock">Stok</label>
                <input id="product-stock" v-model="form.stock" type="number" min="0" class="input" />
                <p v-if="errors.stock" class="field-error">{{ errors.stock }}</p>
            </div>
            <ImageField v-model="form.photo" :error="errors.photo" :required="!editingId" />
            <div class="sm:col-span-2">
                <label class="label" for="product-description">Deskripsi</label>
                <textarea id="product-description" v-model="form.description" rows="3" class="input"></textarea>
                <p v-if="errors.description" class="field-error">{{ errors.description }}</p>
            </div>
        </form>
        <template #footer>
            <button class="btn-secondary" @click="modalOpen = false">Batal</button>
            <button class="btn-primary" form="product-form" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
        </template>
    </BaseModal>
</template>
