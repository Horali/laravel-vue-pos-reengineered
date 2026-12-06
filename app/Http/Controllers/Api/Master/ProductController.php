<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\ProductRequest;
use App\Models\Product;
use App\Support\ImageUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private const FOLDER = 'products';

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

    public function index(Request $request)
    {
        $search = (string) $request->query('search', '');

        return Product::with('category:id,name')
            ->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(10);
    }

    public function store(ProductRequest $request): JsonResponse
    {
        $data = $request->validated();

        $product = Product::create([
            ...$this->fields($data),
            'image_name' => ImageUpload::store($request->file('photo'), self::FOLDER),
        ]);

        return response()->json($product->load('category:id,name'), 201);
    }

    public function show(Product $product): Product
    {
        return $product->load('category:id,name');
    }

    public function update(ProductRequest $request, Product $product): Product
    {
        $product->update([
            ...$this->fields($request->validated()),
            'image_name' => ImageUpload::replace($request->file('photo'), self::FOLDER, $product->image_name),
        ]);

        return $product->load('category:id,name');
    }

    /** Soft delete: old order details still point to this product. */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json(['message' => 'Produk dihapus.']);
    }

    private function fields(array $data): array
    {
        return [
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'code' => $data['code'],
            'description' => $data['description'],
            'price' => $data['price'],
            'ppn' => $data['ppn'],
            'stock' => $data['stock'],
        ];
    }
}
