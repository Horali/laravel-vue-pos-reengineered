<?php

use App\Http\Controllers\Api\Transaction\DashboardController;
use App\Http\Controllers\Api\Transaction\PaymentMethodController;
use App\Http\Controllers\Api\Transaction\ReportController;
use App\Http\Controllers\Api\Transaction\TransactionController;
use Illuminate\Support\Facades\Route;

/*
| Half B: transactions and reports (Jason). Loaded inside /api/v1 with auth:sanctum.
|
| Cashier (Admin + Kasir):
|   GET  payment-method                    -> active payment methods
|   POST transaction/new                   -> create an order (prices from DB, stock check, DB transaction)
|   GET  transaction/history?search=       -> my orders, paginate 10
|   GET  transaction/invoice/{invoice}     -> one order with details, customer, payment method
|
| Admin only:
|   GET  transaction/history/all?search=   -> all orders with cashier
|   GET  admin/home                        -> dashboard numbers
|   GET  report                            -> report totals and 7-day chart
|   GET  report/pdf_transaction, report/pdf_products, report/pdf_users -> PDF download (stream, B-10)
*/

Route::middleware('level:Admin,Kasir')->group(function () {
    Route::get('payment-method', [PaymentMethodController::class, 'index']);

    Route::post('transaction/new', [TransactionController::class, 'store']);
    Route::get('transaction/history', [TransactionController::class, 'history']);
    Route::get('transaction/invoice/{invoice}', [TransactionController::class, 'invoice']);
});

Route::middleware('level:Admin')->group(function () {
    Route::get('transaction/history/all', [TransactionController::class, 'allHistory']);

    Route::get('admin/home', [DashboardController::class, 'index']);

    Route::get('report', [ReportController::class, 'index']);
    Route::get('report/pdf_transaction', [ReportController::class, 'transactions']);
    Route::get('report/pdf_products', [ReportController::class, 'products']);
    Route::get('report/pdf_users', [ReportController::class, 'users']);
});
