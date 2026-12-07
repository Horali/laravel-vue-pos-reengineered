import { defineStore } from 'pinia';
import http, { TOKEN_KEY } from '@/lib/http';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        token: localStorage.getItem(TOKEN_KEY),
        user: null,
    }),

    getters: {
        isLoggedIn: (state) => Boolean(state.token),
        isAdmin: (state) => state.user?.level === 'Admin',
        /** The first page after login: Admin -> dashboard, Kasir -> cashier page. */
        homePath: (state) => (state.user?.level === 'Admin' ? '/admin' : '/transaksi'),
    },

    actions: {
        async login(username, password) {
            const { data } = await http.post('/auth/login', { username, password });
            this.token = data.access_token;
            this.user = data.user;
            localStorage.setItem(TOKEN_KEY, data.access_token);
        },

        async fetchUser() {
            if (!this.token || this.user) return;
            const { data } = await http.get('/auth/user');
            this.user = data.data;
        },

        /** Loads the user again, for example after the user edited their own account. */
        async reloadUser() {
            const { data } = await http.get('/auth/user');
            this.user = data.data;
        },

        hasLevel(levels) {
            return !levels || levels.includes(this.user?.level);
        },

        async logout() {
            try {
                await http.post('/auth/logout');
            } finally {
                this.token = null;
                this.user = null;
                localStorage.removeItem(TOKEN_KEY);
            }
        },
    },
});
