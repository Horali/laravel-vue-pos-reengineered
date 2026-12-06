/*
 * Half A: master data (Faiz).
 * meta.menu puts the page in the sidebar. meta.levels says who can open it.
 */
const ADMIN = ['Admin'];

export default [
    {
        path: 'admin/category',
        name: 'category.index',
        component: () => import('@/pages/master/CategoryIndex.vue'),
        meta: { title: 'Kategori', levels: ADMIN, owner: 'Half A', menu: { section: 'Admin', label: 'Kategori', icon: 'tag', order: 30 } },
    },
    {
        path: 'admin/users',
        name: 'user.index',
        component: () => import('@/pages/master/UserIndex.vue'),
        meta: { title: 'Pengguna', levels: ADMIN, owner: 'Half A', menu: { section: 'Admin', label: 'Pengguna', icon: 'user', order: 40 } },
    },
    {
        path: 'admin/customer',
        name: 'customer.index',
        component: () => import('@/pages/master/CustomerIndex.vue'),
        meta: { title: 'Customer', levels: ADMIN, owner: 'Half A', menu: { section: 'Admin', label: 'Customer', icon: 'users', order: 50 } },
    },
    {
        path: 'admin/product',
        name: 'product.index',
        component: () => import('@/pages/master/ProductIndex.vue'),
        meta: { title: 'Produk', levels: ADMIN, owner: 'Half A', menu: { section: 'Admin', label: 'Produk', icon: 'box', order: 60 } },
    },
    {
        path: 'admin/discount',
        name: 'discount.index',
        component: () => import('@/pages/master/DiscountIndex.vue'),
        meta: { title: 'Diskon', levels: ADMIN, owner: 'Half A', menu: { section: 'Admin', label: 'Diskon', icon: 'percent', order: 70 } },
    },
];
