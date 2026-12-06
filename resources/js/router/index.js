import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import AppLayout from '@/layouts/AppLayout.vue';
import masterRoutes from './master';
import transactionRoutes from './transaction';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/login',
            name: 'login',
            component: () => import('@/pages/auth/LoginPage.vue'),
            meta: { guest: true, title: 'Login' },
        },
        {
            path: '/',
            component: AppLayout,
            meta: { requiresAuth: true },
            children: [...transactionRoutes, ...masterRoutes],
        },
        { path: '/:pathMatch(.*)*', redirect: '/' },
    ],
});

router.beforeEach(async (to) => {
    const auth = useAuthStore();

    if (auth.isLoggedIn && !auth.user) {
        try {
            await auth.fetchUser();
        } catch {
            return { name: 'login' };
        }
    }

    if (to.meta.guest) {
        return auth.isLoggedIn ? auth.homePath : true;
    }

    if (to.matched.some((record) => record.meta.requiresAuth) && !auth.isLoggedIn) {
        return { name: 'login', query: { redirect: to.fullPath } };
    }

    // A Kasir who opens an Admin page goes back to the cashier page.
    if (!auth.hasLevel(to.meta.levels)) {
        return auth.homePath;
    }

    return true;
});

router.afterEach((to) => {
    document.title = to.meta.title ? `${to.meta.title} | POS` : 'POS';
});

/** Sidebar entries built from meta.menu of every route, grouped by section. */
export function menuSections(levelCheck) {
    const children = router.options.routes.find((route) => route.path === '/').children;
    const sections = {};
    children
        .filter((route) => route.meta?.menu && levelCheck(route.meta.levels))
        .sort((a, b) => a.meta.menu.order - b.meta.menu.order)
        .forEach((route) => {
            const { section } = route.meta.menu;
            (sections[section] ??= []).push({ name: route.name, ...route.meta.menu });
        });
    return ['Kasir', 'Admin'].filter((section) => sections[section]).map((section) => ({ section, items: sections[section] }));
}

export default router;
