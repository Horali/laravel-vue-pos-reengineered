<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Cashier search: max 5 products by name or code, with their discount.
     * Half B depends on this JSON shape (see tugas.md); a test guards it.
     */
    public function search(Request $request): JsonResponse
    {
        $search = (string) $request->query('search', '');

        $products = Product::with('discount:id,product_id,amount,status')
            ->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%"))
            ->orderBy('name')
            ->limit(5)
            ->get(['id', 'name', 'code', 'price', 'ppn', 'stock', 'image_name']);

        return response()->json($products);
    }
}
