<script setup>
import AppIcon from '@/components/AppIcon.vue';
import BaseModal from '@/components/BaseModal.vue';
import DataPagination from '@/components/DataPagination.vue';
import PageHeader from '@/components/PageHeader.vue';
import SearchInput from '@/components/SearchInput.vue';
import { imageUrl } from '@/lib/format';
import { useAuthStore } from '@/stores/auth';
import ImageField from './ImageField.vue';
import { useResource } from './useResource';

const auth = useAuthStore();
const empty = () => ({ name: '', username: '', email: '', phone: '', address: '', level: 'Kasir', password: '', photo: null });

// After editing your own account, the top bar shows the new name and photo at once.
const { items, meta, search, page, loading, modalOpen, editingId, form, errors, saving, openCreate, openEdit, save, remove } =
    useResource('user', 'Pengguna', empty, { afterSave: (saved) => saved.id === auth.user?.id && auth.reloadUser() });
</script>

<template>
    <PageHeader title="Pengguna" subtitle="Admin dan kasir">
        <template #actions>
            <button class="btn-primary" @click="openCreate"><AppIcon name="plus" /> Tambah Pengguna</button>
        </template>
    </PageHeader>

    <div class="card">
        <div class="border-b border-slate-200 p-4"><SearchInput v-model="search" placeholder="Cari nama, username, email..." /></div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Foto</th><th>Nama</th><th>Username</th><th>Kontak</th><th>Level</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    <tr v-for="item in items" :key="item.id">
                        <td><img :src="imageUrl('users', item.image_name)" alt="" class="h-10 w-10 rounded-full object-cover" /></td>
                        <td class="font-medium text-slate-900">{{ item.name }}</td>
                        <td>{{ item.username }}</td>
                        <td><div>{{ item.email }}</div><div class="text-xs text-slate-500">{{ item.phone }}</div></td>
                        <td>
                            <span class="badge" :class="item.level === 'Admin' ? 'bg-brand-50 text-brand-700' : 'bg-emerald-50 text-emerald-700'">{{ item.level }}</span>
                        </td>
                        <td class="text-right">
                            <button class="btn-secondary mr-1 px-2" title="Ubah" @click="openEdit(item.id)"><AppIcon name="edit" /></button>
                            <button class="btn-danger px-2" title="Hapus" @click="remove(item)"><AppIcon name="trash" /></button>
                        </td>
                    </tr>
                    <tr v-if="!items.length"><td colspan="6" class="py-10 text-center text-slate-400">{{ loading ? 'Memuat...' : 'Belum ada pengguna.' }}</td></tr>
                </tbody>
            </table>
        </div>
        <DataPagination :meta="meta" @change="page = $event" />
    </div>

    <BaseModal v-model="modalOpen" :title="editingId ? 'Ubah Pengguna' : 'Tambah Pengguna'" size="max-w-2xl">
        <form id="user-form" class="grid gap-4 sm:grid-cols-2" @submit.prevent="save">
            <div>
                <label class="label" for="user-name">Nama</label>
                <input id="user-name" v-model="form.name" class="input" />
                <p v-if="errors.name" class="field-error">{{ errors.name }}</p>
            </div>
            <div>
                <label class="label" for="user-username">Username</label>
                <input id="user-username" v-model="form.username" class="input" autocomplete="off" />
                <p v-if="errors.username" class="field-error">{{ errors.username }}</p>
            </div>
            <div>
                <label class="label" for="user-email">Email</label>
                <input id="user-email" v-model="form.email" type="email" class="input" />
                <p v-if="errors.email" class="field-error">{{ errors.email }}</p>
            </div>
            <div>
                <label class="label" for="user-phone">Telepon</label>
                <input id="user-phone" v-model="form.phone" class="input" />
                <p v-if="errors.phone" class="field-error">{{ errors.phone }}</p>
            </div>
            <div>
                <label class="label" for="user-level">Level</label>
                <select id="user-level" v-model="form.level" class="input"><option>Admin</option><option>Kasir</option></select>
                <p v-if="errors.level" class="field-error">{{ errors.level }}</p>
            </div>
            <div>
                <label class="label" for="user-password">Password <span v-if="editingId" class="font-normal text-slate-400">(kosongkan jika tidak diubah)</span></label>
                <input id="user-password" v-model="form.password" type="password" class="input" autocomplete="new-password" />
                <p v-if="errors.password" class="field-error">{{ errors.password }}</p>
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="user-address">Alamat</label>
                <textarea id="user-address" v-model="form.address" rows="2" class="input"></textarea>
                <p v-if="errors.address" class="field-error">{{ errors.address }}</p>
            </div>
            <div class="sm:col-span-2"><ImageField v-model="form.photo" :error="errors.photo" /></div>
        </form>
        <template #footer>
            <button class="btn-secondary" @click="modalOpen = false">Batal</button>
            <button class="btn-primary" form="user-form" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
        </template>
    </BaseModal>
</template>
