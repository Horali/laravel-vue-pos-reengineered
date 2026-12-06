<?php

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
    //
});

Route::middleware('level:Admin')->group(function () {
    //
});
