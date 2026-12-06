<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    /** All customers for the cashier dropdown, ordered by name. */
    public function all(): JsonResponse
    {
        return response()->json(['data' => Customer::orderBy('name')->get()]);
    }
}
