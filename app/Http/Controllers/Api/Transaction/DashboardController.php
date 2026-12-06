<?php

namespace App\Http\Controllers\Api\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\SalesStatistics;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /** Admin dashboard: this month compared with last month. Growth values are percentages. */
    public function index(SalesStatistics $stats): JsonResponse
    {
        $thisMonth = SalesStatistics::thisMonth();
        $lastMonth = SalesStatistics::lastMonth();

        $orders = [$stats->orderCount($thisMonth), $stats->orderCount($lastMonth)];
        $revenue = [$stats->revenue($thisMonth), $stats->revenue($lastMonth)];
        $sold = [$stats->productsSold($thisMonth), $stats->productsSold($lastMonth)];

        return response()->json([
            'transaksi_bulan_ini' => $orders[0],
            'transaksi_bulan_lalu' => $orders[1],
            'peningkatan_transaksi' => SalesStatistics::growth(...$orders),
            'pendapatan_bulan_ini' => $revenue[0],
            'pendapatan_bulan_lalu' => $revenue[1],
            'peningkatan_pendapatan' => SalesStatistics::growth(...$revenue),
            'product_sold' => $sold[0],
            'product_sold_lastmo' => $sold[1],
            'peningkatan_product_sold' => SalesStatistics::growth(...$sold),
            'average_price' => round((float) Product::avg(DB::raw('price + price * ppn / 100')), 2),
        ]);
    }
}
