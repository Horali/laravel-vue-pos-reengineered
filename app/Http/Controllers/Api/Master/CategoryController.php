<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\CategoryRequest;
use App\Models\Category;
use App\Support\ImageUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    private const FOLDER = 'categories';

    public function index(Request $request)
    {
        $search = (string) $request->query('search', '');
        // 10 by default, at most 100 (the product form loads all categories at once).
        $perPage = (int) $request->query('per_page', 10);

        return Category::where('name', 'like', "%{$search}%")
            ->latest('id')
            ->paginate($perPage > 0 ? min($perPage, 100) : 10);
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        $data = $request->validated();

        $category = Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'],
            'image_name' => ImageUpload::store($request->file('photo'), self::FOLDER),
        ]);

        return response()->json($category, 201);
    }

    public function show(Category $category): Category
    {
        return $category;
    }

    public function update(CategoryRequest $request, Category $category): Category
    {
        $data = $request->validated();

        $category->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'],
            'image_name' => ImageUpload::replace($request->file('photo'), self::FOLDER, $category->image_name),
        ]);

        return $category;
    }

    /** Soft delete: the image stays, so products of this category keep working. */
    public function destroy(Category $category): JsonResponse
    {
        $category->delete();

        return response()->json(['message' => 'Kategori dihapus.']);
    }
}
