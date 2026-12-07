/*
 * Half B: transactions and reports (Jason).
 * meta.menu puts the page in the sidebar. meta.levels says who can open it.
 */
const OrderHistory = () => import('@/pages/transaction/OrderHistory.vue');
const CASHIER = ['Admin', 'Kasir'];
const ADMIN = ['Admin'];

export default [
    {
        path: '',
        name: 'home',
        component: () => import('@/pages/transaction/CashierHome.vue'),
        meta: { title: 'Beranda', levels: CASHIER, owner: 'Half B', menu: { section: 'Kasir', label: 'Beranda', icon: 'home', order: 5 } },
    },
    {
        path: 'transaksi',
        name: 'cashier.index',
        component: () => import('@/pages/transaction/CashierIndex.vue'),
        meta: { title: 'Transaksi', levels: CASHIER, owner: 'Half B', menu: { section: 'Kasir', label: 'Transaksi', icon: 'cart', order: 10 } },
    },
    {
        path: 'transaksi/riwayat',
        name: 'cashier.history',
        component: OrderHistory,
        props: { endpoint: 'transaction/history', title: 'Riwayat Transaksi', subtitle: 'Transaksi yang Anda buat' },
        meta: { title: 'Riwayat Transaksi', levels: CASHIER, owner: 'Half B', menu: { section: 'Kasir', label: 'Riwayat Transaksi', icon: 'clock', order: 20 } },
    },
    {
        path: 'transaksi/invoice/:invoice',
        name: 'cashier.invoice',
        component: () => import('@/pages/transaction/InvoicePage.vue'),
        meta: { title: 'Invoice', levels: CASHIER, owner: 'Half B' },
    },
    {
        path: 'admin',
        name: 'admin.dashboard',
        component: () => import('@/pages/transaction/DashboardPage.vue'),
        meta: { title: 'Dashboard', levels: ADMIN, owner: 'Half B', menu: { section: 'Admin', label: 'Dashboard', icon: 'grid', order: 10 } },
    },
    {
        path: 'admin/transaksi',
        name: 'transaction.index',
        component: OrderHistory,
        props: { endpoint: 'transaction/history/all', title: 'Semua Transaksi', subtitle: 'Transaksi dari semua kasir', showCashier: true },
        meta: { title: 'Semua Transaksi', levels: ADMIN, owner: 'Half B', menu: { section: 'Admin', label: 'Semua Transaksi', icon: 'archive', order: 20 } },
    },
    {
        path: 'admin/report',
        name: 'report.index',
        component: () => import('@/pages/transaction/ReportPage.vue'),
        meta: { title: 'Laporan', levels: ADMIN, owner: 'Half B', menu: { section: 'Admin', label: 'Laporan', icon: 'chart', order: 80 } },
    },
];
