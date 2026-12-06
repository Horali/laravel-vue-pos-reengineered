<?php

namespace App\Http\Controllers\Api\Transaction;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\JsonResponse;

class PaymentMethodController extends Controller
{
    /** Payment methods the cashier can choose. */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => PaymentMethod::where('is_active', true)->orderBy('id')->get(),
        ]);
    }
}
