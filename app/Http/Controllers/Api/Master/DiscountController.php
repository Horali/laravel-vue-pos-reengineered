<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\DiscountRequest;
use App\Models\Discount;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class DiscountController extends Controller
{
    public function index()
    {
        return Discount::with('product:id,name,code,price')->latest('id')->paginate(10);
    }

    /** One discount per product: a second one for the same product updates the first (A-9). */
    public function store(DiscountRequest $request): JsonResponse
    {
        $product = Product::where('code', $request->validated('product_code'))->firstOrFail();

        $discount = Discount::updateOrCreate(
            ['product_id' => $product->id],
            ['amount' => $request->validated('amount'), 'status' => true],
        );

        return response()->json($discount->load('product:id,name,code,price'), $discount->wasRecentlyCreated ? 201 : 200);
    }

    public function destroy(Discount $discount): JsonResponse
    {
        $discount->delete();

        return response()->json(['message' => 'Diskon dihapus.']);
    }
}
