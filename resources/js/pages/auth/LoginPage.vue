<script setup>
import { reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import AppIcon from '@/components/AppIcon.vue';
import { useAuthStore } from '@/stores/auth';
import { validationErrors } from '@/lib/http';

const auth = useAuthStore();
const router = useRouter();
const route = useRoute();

const form = reactive({ username: '', password: '' });
const errors = ref({});
const loading = ref(false);

async function submit() {
    loading.value = true;
    errors.value = {};
    try {
        await auth.login(form.username, form.password);
        // Fix: the original always went to /admin, also for a Kasir.
        router.push(route.query.redirect || auth.homePath);
    } catch (error) {
        errors.value = validationErrors(error);
        if (!Object.keys(errors.value).length) {
            errors.value = { username: 'Login gagal, coba lagi.' };
        }
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-brand-600 to-slate-900 p-4">
        <div class="card w-full max-w-sm p-8">
            <div class="mb-8 text-center">
                <span class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-brand-600 text-white"><AppIcon name="store" size="size-7" /></span>
                <h1 class="mt-4 text-2xl font-semibold text-slate-900">POS Kasir</h1>
                <p class="mt-1 text-sm text-slate-500">Masuk untuk melanjutkan</p>
            </div>

            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="label" for="username">Username</label>
                    <input id="username" v-model="form.username" class="input" autocomplete="username" autofocus required />
                    <p v-if="errors.username" class="field-error">{{ errors.username }}</p>
                </div>
                <div>
                    <label class="label" for="password">Password</label>
                    <input id="password" v-model="form.password" type="password" class="input" autocomplete="current-password" required />
                    <p v-if="errors.password" class="field-error">{{ errors.password }}</p>
                </div>
                <button type="submit" class="btn-primary w-full" :disabled="loading">
                    {{ loading ? 'Memproses...' : 'Login' }}
                </button>
            </form>
        </div>
    </div>
</template>
