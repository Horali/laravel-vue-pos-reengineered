<?php

namespace App\Http\Controllers\Api\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaction\NewTransactionRequest;
use App\Models\Order;
use App\Services\CheckoutService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(NewTransactionRequest $request, CheckoutService $checkout): JsonResponse
    {
        $order = $checkout->checkout(
            $request->user(),
            $request->validated('cart'),
            (float) $request->validated('bayar'),
            $request->validated('customer'),
            $request->validated('payment_method'),
        );

        return response()->json([
            'message' => 'Transaksi sukses!',
            'data' => $order->only(['id', 'invoice', 'total', 'total_ppn', 'bayar', 'kembalian']),
        ], 201);
    }

    /** Orders made by the logged-in cashier. */
    public function history(Request $request): LengthAwarePaginator
    {
        return $this->orders($request)
            ->whereBelongsTo($request->user(), 'cashier')
            ->paginate(10);
    }

    /** Orders of every cashier (Admin). */
    public function allHistory(Request $request): LengthAwarePaginator
    {
        return $this->orders($request)
            ->with('cashier:id,name')
            ->paginate(10);
    }

    public function invoice(string $invoice): Order
    {
        return Order::with(['details.product', 'customer', 'paymentMethod', 'cashier:id,name'])
            ->where('invoice', $invoice)
            ->firstOrFail();
    }

    /** Newest orders first, searchable by order number or invoice code. */
    private function orders(Request $request): Builder
    {
        $search = trim((string) $request->query('search', ''));
        $orderNumber = ltrim($search, '#');

        return Order::with(['details.product:id,name', 'customer:id,name'])
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                ->where('invoice', 'like', "%{$search}%")
                ->when(ctype_digit($orderNumber), fn (Builder $query) => $query->orWhere('id', (int) $orderNumber))))
            ->latest('id');
    }
}
