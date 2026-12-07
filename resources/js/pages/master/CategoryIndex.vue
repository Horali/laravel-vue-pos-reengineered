<script setup>
import AppIcon from '@/components/AppIcon.vue';
import BaseModal from '@/components/BaseModal.vue';
import DataPagination from '@/components/DataPagination.vue';
import PageHeader from '@/components/PageHeader.vue';
import SearchInput from '@/components/SearchInput.vue';
import { imageUrl } from '@/lib/format';
import ImageField from './ImageField.vue';
import { useResource } from './useResource';

const { items, meta, search, page, loading, modalOpen, editingId, form, errors, saving, openCreate, openEdit, save, remove } =
    useResource('category', 'Kategori', () => ({ name: '', description: '', photo: null }));
</script>

<template>
    <PageHeader title="Kategori" subtitle="Kelompok produk toko">
        <template #actions>
            <button class="btn-primary" @click="openCreate"><AppIcon name="plus" /> Tambah Kategori</button>
        </template>
    </PageHeader>

    <div class="card">
        <div class="border-b border-slate-200 p-4"><SearchInput v-model="search" placeholder="Cari kategori..." /></div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Foto</th><th>Nama</th><th>Deskripsi</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    <tr v-for="item in items" :key="item.id">
                        <td><img :src="imageUrl('categories', item.image_name)" alt="" class="h-12 w-12 rounded-lg object-cover" /></td>
                        <td class="font-medium text-slate-900">{{ item.name }}</td>
                        <td class="max-w-md truncate text-slate-500">{{ item.description }}</td>
                        <td class="text-right">
                            <button class="btn-secondary mr-1 px-2" title="Ubah" @click="openEdit(item.id)"><AppIcon name="edit" /></button>
                            <button class="btn-danger px-2" title="Hapus" @click="remove(item)"><AppIcon name="trash" /></button>
                        </td>
                    </tr>
                    <tr v-if="!items.length"><td colspan="4" class="py-10 text-center text-slate-400">{{ loading ? 'Memuat...' : 'Belum ada kategori.' }}</td></tr>
                </tbody>
            </table>
        </div>
        <DataPagination :meta="meta" @change="page = $event" />
    </div>

    <BaseModal v-model="modalOpen" :title="editingId ? 'Ubah Kategori' : 'Tambah Kategori'">
        <form id="category-form" class="space-y-4" @submit.prevent="save">
            <div>
                <label class="label" for="category-name">Nama</label>
                <input id="category-name" v-model="form.name" class="input" />
                <p v-if="errors.name" class="field-error">{{ errors.name }}</p>
            </div>
            <div>
                <label class="label" for="category-description">Deskripsi</label>
                <textarea id="category-description" v-model="form.description" rows="3" class="input"></textarea>
                <p v-if="errors.description" class="field-error">{{ errors.description }}</p>
            </div>
            <ImageField v-model="form.photo" :error="errors.photo" :required="!editingId" />
        </form>
        <template #footer>
            <button class="btn-secondary" @click="modalOpen = false">Batal</button>
            <button class="btn-primary" form="category-form" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
        </template>
    </BaseModal>
</template>
