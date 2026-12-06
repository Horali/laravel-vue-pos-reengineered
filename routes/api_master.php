<?php

use App\Http\Controllers\Api\Master\CustomerController;
use App\Http\Controllers\Api\Master\ProductController;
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
    //
});
