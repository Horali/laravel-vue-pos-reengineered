<?php

namespace App\Http\Controllers\Api\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\SalesStatistics;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function index(SalesStatistics $stats): JsonResponse
    {
        $thisMonth = SalesStatistics::thisMonth();

        return response()->json([
            'total' => [
                'transaction' => $stats->orderCount(),
                'transaction_thismo' => $stats->orderCount($thisMonth),
                'category' => Category::count(),
                'product' => Product::count(),
                'product_sold' => $stats->productsSold(),
                'product_sold_thismo' => $stats->productsSold($thisMonth),
                'customer' => Customer::count(),
            ],
            'transaction' => [
                'chart' => $stats->dailyOrders(7),
            ],
        ]);
    }

    public function transactions(): Response
    {
        $orders = Order::with(['details.product' => fn ($query) => $query->select('id', 'name'), 'cashier:id,name', 'customer:id,name'])
            ->latest('id')
            ->get();

        return $this->download('pdf.transactions', ['orders' => $orders], 'laporan-transaksi');
    }

    public function products(): Response
    {
        $products = Product::with(['category' => fn ($query) => $query->withTrashed()])
            ->orderBy('name')
            ->get();

        return $this->download('pdf.products', ['products' => $products], 'daftar-produk', 'landscape');
    }

    public function users(): Response
    {
        return $this->download('pdf.users', ['users' => User::orderBy('name')->get()], 'daftar-pengguna');
    }

    /** Builds the PDF in memory and sends it as a download; nothing is written to the public folder. */
    private function download(string $view, array $data, string $name, string $orientation = 'portrait'): Response
    {
        return Pdf::loadView($view, $data)
            ->setOption('isFontSubsettingEnabled', true)
            ->setPaper('a4', $orientation)
            ->download($name.'-'.now()->format('Y-m-d').'.pdf');
    }
}
