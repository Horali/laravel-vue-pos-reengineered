/*
 * Half B: transactions and reports (Jason).
 * Replace PagePlaceholder with your real page, for example:
 *   component: () => import('@/pages/transaction/CashierIndex.vue'),
 * meta.menu puts the page in the sidebar. meta.levels says who can open it.
 */
const PagePlaceholder = () => import('@/pages/PagePlaceholder.vue');
const CASHIER = ['Admin', 'Kasir'];
const ADMIN = ['Admin'];

export default [
    {
        path: '',
        name: 'home',
        component: PagePlaceholder,
        meta: { title: 'Beranda', levels: CASHIER, owner: 'Half B' },
    },
    {
        path: 'transaksi',
        name: 'cashier.index',
        component: PagePlaceholder,
        meta: { title: 'Transaksi', levels: CASHIER, owner: 'Half B', menu: { section: 'Kasir', label: 'Transaksi', icon: 'cart', order: 10 } },
    },
    {
        path: 'transaksi/riwayat',
        name: 'cashier.history',
        component: PagePlaceholder,
        meta: { title: 'Riwayat Transaksi', levels: CASHIER, owner: 'Half B', menu: { section: 'Kasir', label: 'Riwayat Transaksi', icon: 'clock', order: 20 } },
    },
    {
        path: 'transaksi/invoice/:invoice',
        name: 'cashier.invoice',
        component: PagePlaceholder,
        meta: { title: 'Invoice', levels: CASHIER, owner: 'Half B' },
    },
    {
        path: 'admin',
        name: 'admin.dashboard',
        component: PagePlaceholder,
        meta: { title: 'Dashboard', levels: ADMIN, owner: 'Half B', menu: { section: 'Admin', label: 'Dashboard', icon: 'home', order: 10 } },
    },
    {
        path: 'admin/transaksi',
        name: 'transaction.index',
        component: PagePlaceholder,
        meta: { title: 'Semua Transaksi', levels: ADMIN, owner: 'Half B', menu: { section: 'Admin', label: 'Semua Transaksi', icon: 'archive', order: 20 } },
    },
    {
        path: 'admin/report',
        name: 'report.index',
        component: PagePlaceholder,
        meta: { title: 'Laporan', levels: ADMIN, owner: 'Half B', menu: { section: 'Admin', label: 'Laporan', icon: 'chart', order: 80 } },
    },
];
