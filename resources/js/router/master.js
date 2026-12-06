/*
 * Half A: master data (Faiz).
 * Replace PagePlaceholder with your real page, for example:
 *   component: () => import('@/pages/master/CategoryIndex.vue'),
 * meta.menu puts the page in the sidebar. meta.levels says who can open it.
 */
const PagePlaceholder = () => import('@/pages/PagePlaceholder.vue');
const ADMIN = ['Admin'];

export default [
    {
        path: 'admin/category',
        name: 'category.index',
        component: PagePlaceholder,
        meta: { title: 'Kategori', levels: ADMIN, owner: 'Half A', menu: { section: 'Admin', label: 'Kategori', icon: 'tag', order: 30 } },
    },
    {
        path: 'admin/users',
        name: 'user.index',
        component: PagePlaceholder,
        meta: { title: 'Pengguna', levels: ADMIN, owner: 'Half A', menu: { section: 'Admin', label: 'Pengguna', icon: 'user', order: 40 } },
    },
    {
        path: 'admin/customer',
        name: 'customer.index',
        component: PagePlaceholder,
        meta: { title: 'Customer', levels: ADMIN, owner: 'Half A', menu: { section: 'Admin', label: 'Customer', icon: 'users', order: 50 } },
    },
    {
        path: 'admin/product',
        name: 'product.index',
        component: PagePlaceholder,
        meta: { title: 'Produk', levels: ADMIN, owner: 'Half A', menu: { section: 'Admin', label: 'Produk', icon: 'box', order: 60 } },
    },
    {
        path: 'admin/discount',
        name: 'discount.index',
        component: PagePlaceholder,
        meta: { title: 'Diskon', levels: ADMIN, owner: 'Half A', menu: { section: 'Admin', label: 'Diskon', icon: 'percent', order: 70 } },
    },
];
