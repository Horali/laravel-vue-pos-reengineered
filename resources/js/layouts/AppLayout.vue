<script setup>
import { computed, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import { menuSections } from '@/router';
import { imageUrl } from '@/lib/format';
import AppIcon from '@/components/AppIcon.vue';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

const sidebarOpen = ref(false);
const sections = computed(() => menuSections((levels) => auth.hasLevel(levels)));

// Close the mobile sidebar after each page change.
watch(() => route.fullPath, () => (sidebarOpen.value = false));

async function logout() {
    await auth.logout();
    router.push({ name: 'login' });
}
</script>

<template>
    <div class="min-h-screen lg:pl-64">
        <!-- Sidebar -->
        <div v-if="sidebarOpen" class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden" @click="sidebarOpen = false" />
        <aside
            class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-slate-900 text-slate-300 transition-transform lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <RouterLink :to="auth.homePath" class="flex h-16 items-center gap-3 px-6">
                <span class="flex size-9 items-center justify-center rounded-xl bg-brand-600 text-white"><AppIcon name="store" /></span>
                <span class="text-lg font-semibold text-white">POS Kasir</span>
            </RouterLink>

            <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-4">
                <div v-for="group in sections" :key="group.section">
                    <p class="px-3 pb-2 text-xs font-semibold tracking-wider text-slate-500 uppercase">{{ group.section }}</p>
                    <RouterLink
                        v-for="item in group.items"
                        :key="item.name"
                        :to="{ name: item.name }"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-slate-800 hover:text-white"
                        exact-active-class="bg-brand-600 text-white hover:bg-brand-600"
                    >
                        <AppIcon :name="item.icon" />
                        {{ item.label }}
                    </RouterLink>
                </div>
            </nav>
        </aside>

        <!-- Topbar -->
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6">
            <div class="flex items-center gap-3">
                <button class="text-slate-500 lg:hidden" @click="sidebarOpen = true"><AppIcon name="menu" /></button>
                <span class="font-medium text-slate-700">{{ route.meta.title }}</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-medium text-slate-800">{{ auth.user?.name }}</p>
                    <p class="text-xs text-slate-500">{{ auth.user?.level }}</p>
                </div>
                <img :src="imageUrl('users', auth.user?.image_name)" alt="" class="size-9 rounded-full border border-slate-200 object-cover" />
                <button class="btn-secondary px-3" title="Logout" @click="logout"><AppIcon name="logout" /></button>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8">
            <RouterView />
        </main>
    </div>
</template>
