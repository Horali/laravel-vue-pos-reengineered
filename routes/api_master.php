<?php

use App\Http\Controllers\Api\Master\CategoryController;
use App\Http\Controllers\Api\Master\CustomerController;
use App\Http\Controllers\Api\Master\DiscountController;
use App\Http\Controllers\Api\Master\ProductController;
use App\Http\Controllers\Api\Master\UserController;
use Illuminate\Support\Facades\Route;

/*
| Half A: master data (Faiz). Loaded inside /api/v1 with auth:sanctum.
|
| Used by the cashier too (Admin + Kasir):
|   GET  product/search?search=   -> max 5 products with "discount" (frozen shape, see tugas.md)
|   GET  customer/all             -> all customers ordered by name
|
| Admin only:
|   category  : index (search + paginate 10), store, show, update, destroy
|   product   : index (search name OR code), store, show, update, destroy
|   user      : index, store, show, update, destroy
|   customer  : index, store, show, update, destroy
|   discount  : index, store, destroy
*/

Route::middleware('level:Admin,Kasir')->group(function () {
    Route::get('product/search', [ProductController::class, 'search']);
    Route::get('customer/all', [CustomerController::class, 'all']);
});

Route::middleware('level:Admin')->group(function () {
    // Update uses POST (not PUT) because PHP cannot read multipart form data on PUT (photo upload).
    foreach (['category' => CategoryController::class, 'product' => ProductController::class, 'user' => UserController::class, 'customer' => CustomerController::class] as $name => $controller) {
        Route::get($name, [$controller, 'index']);
        Route::post($name, [$controller, 'store']);
        Route::get("{$name}/{{$name}}", [$controller, 'show'])->whereNumber($name);
        Route::post("{$name}/{{$name}}", [$controller, 'update'])->whereNumber($name);
        Route::delete("{$name}/{{$name}}", [$controller, 'destroy'])->whereNumber($name);
    }

    Route::get('discount', [DiscountController::class, 'index']);
    Route::post('discount', [DiscountController::class, 'store']);
    Route::delete('discount/{discount}', [DiscountController::class, 'destroy']);
});
