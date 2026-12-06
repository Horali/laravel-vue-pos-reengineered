<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

/**
 * Sample sales for the dashboard and the report: orders from last month and from the last 7 days.
 * Run after the main seeders: php artisan db:seed --class=OrderSeeder
 */
class OrderSeeder extends Seeder
{
    public function run(CheckoutService $checkout): void
    {
        $cashiers = User::orderBy('id')->get();
        $products = Product::orderBy('id')->pluck('id')->all();
        $customers = Customer::orderBy('id')->pluck('id')->all();
        $today = CarbonImmutable::now()->setTime(10, 0);

        // [days ago, [[product index, quantity], ...]]
        $sales = [
            [35, [[0, 4], [2, 1]]],
            [33, [[3, 2]]],
            [31, [[0, 10]]],
            [6, [[0, 3], [3, 1]]],
            [5, [[2, 2]]],
            [3, [[0, 5], [1, 1], [2, 1]]],
            [2, [[3, 3]]],
            [1, [[0, 2], [2, 1]]],
            [0, [[1, 1]]],
            [0, [[0, 6], [3, 2]]],
        ];

        foreach ($sales as $index => [$daysAgo, $items]) {
            $cart = array_map(fn (array $item) => ['id' => $products[$item[0]], 'quantity' => $item[1]], $items);

            $order = $checkout->checkout(
                $cashiers[$index % $cashiers->count()],
                $cart,
                1_000_000,
                $customers[$index % count($customers)],
                PaymentMethod::CASH_ID,
            );

            $date = $today->subDays($daysAgo)->addMinutes($index * 7);
            $order->forceFill(['created_at' => $date, 'updated_at' => $date])->saveQuietly();
            $order->details()->update(['created_at' => $date, 'updated_at' => $date]);
        }
    }
}
