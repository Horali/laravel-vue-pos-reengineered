<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Turns a cashier cart into an order.
 *
 * The browser only sends product ids, quantities and the paid amount. Prices, PPN,
 * discounts and change are read and calculated here, inside one database transaction,
 * and the stock of every product in the cart goes down.
 */
class CheckoutService
{
    /**
     * @param  list<array{id: int, quantity: int}>  $cart
     */
    public function checkout(User $cashier, array $cart, float $bayar, ?int $customerId, ?int $paymentMethodId): Order
    {
        return DB::transaction(function () use ($cashier, $cart, $bayar, $customerId, $paymentMethodId) {
            $products = Product::with('discount')
                ->whereKey(array_column($cart, 'id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lines = $this->priceLines($cart, $products);
            $total = round($lines->sum('subtotal'), 2);

            if ($bayar < $total) {
                throw ValidationException::withMessages([
                    'bayar' => 'Minimal bayar adalah '.self::rupiah($total).'.',
                ]);
            }

            $order = Order::create([
                'invoice' => (string) Str::uuid(),
                'user_id' => $cashier->id,
                'customer_id' => $customerId ?? Customer::WALK_IN_ID,
                'payment_method_id' => $paymentMethodId ?? PaymentMethod::CASH_ID,
                'total' => $total,
                'total_ppn' => round($lines->sum('ppn'), 2),
                'bayar' => $bayar,
                'kembalian' => round($bayar - $total, 2),
            ]);

            foreach ($lines as $line) {
                $order->details()->create($line);
                $products[$line['product_id']]->decrement('stock', $line['quantity']);
            }

            return $order;
        });
    }

    /**
     * Unit price of a product as the cashier sells it: the active discount comes off
     * the base price first, then PPN is added on top of the discounted price.
     *
     * @return array{net: float, ppn: float, price: float}
     */
    public static function unitPrice(Product $product): array
    {
        $discount = $product->discount?->status ? $product->discount->amount : 0;
        $net = round($product->price * (1 - $discount / 100), 2);
        $ppn = round($net * $product->ppn / 100, 2);

        return ['net' => $net, 'ppn' => $ppn, 'price' => $net + $ppn];
    }

    public static function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }

    /**
     * One order_details row per cart item: unit price with PPN, and line totals for PPN and subtotal.
     *
     * @param  Collection<int, Product>  $products
     * @return Collection<int, array{product_id: int, quantity: int, price: float, ppn: float, subtotal: float}>
     */
    private function priceLines(array $cart, Collection $products): Collection
    {
        return collect($cart)->map(function (array $item) use ($products) {
            // The request checks the ids, but a product can still be deleted before the row lock.
            $product = $products[$item['id']] ?? throw ValidationException::withMessages([
                'cart' => 'Produk di keranjang sudah dihapus. Hapus dari keranjang lalu coba lagi.',
            ]);
            $quantity = (int) $item['quantity'];

            if ($quantity > $product->stock) {
                throw ValidationException::withMessages([
                    'cart' => "Stok {$product->name} tidak cukup. Sisa stok: {$product->stock}.",
                ]);
            }

            $unit = self::unitPrice($product);

            return [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $unit['price'],
                'ppn' => round($unit['ppn'] * $quantity, 2),
                'subtotal' => round($unit['price'] * $quantity, 2),
            ];
        });
    }
}
