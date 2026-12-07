<script setup>
import AppIcon from '@/components/AppIcon.vue';
import BaseModal from '@/components/BaseModal.vue';
import DataPagination from '@/components/DataPagination.vue';
import PageHeader from '@/components/PageHeader.vue';
import SearchInput from '@/components/SearchInput.vue';
import { imageUrl } from '@/lib/format';
import ImageField from './ImageField.vue';
import { useResource } from './useResource';

const ROLES = ['Walk-in', 'Eceran', 'Retail', 'Dropshipper'];
const empty = () => ({ name: '', email: '', phone: '', role: 'Eceran', alamat: '', kota: '', provinsi: '', photo: null });

const { items, meta, search, page, loading, modalOpen, editingId, form, errors, saving, openCreate, openEdit, save, remove } =
    useResource('customer', 'Customer', empty);
</script>

<template>
    <PageHeader title="Customer" subtitle="Pelanggan toko">
        <template #actions>
            <button class="btn-primary" @click="openCreate"><AppIcon name="plus" /> Tambah Customer</button>
        </template>
    </PageHeader>

    <div class="card">
        <div class="border-b border-slate-200 p-4"><SearchInput v-model="search" placeholder="Cari nama atau email..." /></div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Foto</th><th>Nama</th><th>Kontak</th><th>Role</th><th>Kota</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    <tr v-for="item in items" :key="item.id">
                        <td><img :src="imageUrl('customers', item.image_name)" alt="" class="h-10 w-10 rounded-full object-cover" /></td>
                        <td class="font-medium text-slate-900">{{ item.name }}</td>
                        <td><div>{{ item.email }}</div><div class="text-xs text-slate-500">{{ item.phone }}</div></td>
                        <td><span class="badge bg-brand-50 text-brand-700">{{ item.role }}</span></td>
                        <td>{{ item.kota }}, {{ item.provinsi }}</td>
                        <td class="text-right">
                            <button class="btn-secondary mr-1 px-2" title="Ubah" @click="openEdit(item.id)"><AppIcon name="edit" /></button>
                            <button class="btn-danger px-2" title="Hapus" @click="remove(item)"><AppIcon name="trash" /></button>
                        </td>
                    </tr>
                    <tr v-if="!items.length"><td colspan="6" class="py-10 text-center text-slate-400">{{ loading ? 'Memuat...' : 'Belum ada customer.' }}</td></tr>
                </tbody>
            </table>
        </div>
        <DataPagination :meta="meta" @change="page = $event" />
    </div>

    <BaseModal v-model="modalOpen" :title="editingId ? 'Ubah Customer' : 'Tambah Customer'" size="max-w-2xl">
        <form id="customer-form" class="grid gap-4 sm:grid-cols-2" @submit.prevent="save">
            <div>
                <label class="label" for="customer-name">Nama</label>
                <input id="customer-name" v-model="form.name" class="input" />
                <p v-if="errors.name" class="field-error">{{ errors.name }}</p>
            </div>
            <div>
                <label class="label" for="customer-email">Email</label>
                <input id="customer-email" v-model="form.email" type="email" class="input" />
                <p v-if="errors.email" class="field-error">{{ errors.email }}</p>
            </div>
            <div>
                <label class="label" for="customer-phone">Telepon</label>
                <input id="customer-phone" v-model="form.phone" class="input" />
                <p v-if="errors.phone" class="field-error">{{ errors.phone }}</p>
            </div>
            <div>
                <label class="label" for="customer-role">Role</label>
                <select id="customer-role" v-model="form.role" class="input"><option v-for="role in ROLES" :key="role">{{ role }}</option></select>
                <p v-if="errors.role" class="field-error">{{ errors.role }}</p>
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="customer-alamat">Alamat</label>
                <textarea id="customer-alamat" v-model="form.alamat" rows="2" class="input"></textarea>
                <p v-if="errors.alamat" class="field-error">{{ errors.alamat }}</p>
            </div>
            <div>
                <label class="label" for="customer-kota">Kota</label>
                <input id="customer-kota" v-model="form.kota" class="input" />
                <p v-if="errors.kota" class="field-error">{{ errors.kota }}</p>
            </div>
            <div>
                <label class="label" for="customer-provinsi">Provinsi</label>
                <input id="customer-provinsi" v-model="form.provinsi" class="input" />
                <p v-if="errors.provinsi" class="field-error">{{ errors.provinsi }}</p>
            </div>
            <div class="sm:col-span-2"><ImageField v-model="form.photo" :error="errors.photo" /></div>
        </form>
        <template #footer>
            <button class="btn-secondary" @click="modalOpen = false">Batal</button>
            <button class="btn-primary" form="customer-form" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
        </template>
    </BaseModal>
</template>
