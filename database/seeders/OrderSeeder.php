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
 * Sample sales for the dashboard and the report: 3 orders last month and 7 this month,
 * inside the last 7 days. DatabaseSeeder runs it (not in tests).
 * On its own, after the main seeders: php artisan db:seed --class=OrderSeeder
 */
class OrderSeeder extends Seeder
{
    public function run(CheckoutService $checkout): void
    {
        $cashiers = User::orderBy('id')->get();
        $products = Product::orderBy('id')->pluck('id')->all();
        $customers = Customer::orderBy('id')->pluck('id')->all();
        $now = CarbonImmutable::now();
        $today = $now->setTime(10, 0);
        $thisMonth = $now->startOfMonth();
        $lastMonth = $thisMonth->subMonth();

        // [date, [[product index, quantity], ...]]. Days ago never go back past the 1st of this month,
        // so the sales stay in "this month" on any seed day, and nothing is later than now.
        $daysAgo = fn (int $days, int $minutes) => $today->subDays($days)->addMinutes($minutes)->max($thisMonth)->min($now);
        $sales = [
            [$lastMonth->addDays(4)->setTime(10, 0), [[0, 4], [2, 1]]],
            [$lastMonth->addDays(11)->setTime(10, 0), [[3, 2]]],
            [$lastMonth->addDays(19)->setTime(10, 0), [[0, 10]]],
            [6, [[0, 3], [3, 1]]],
            [5, [[2, 2]]],
            [3, [[0, 5], [1, 1], [2, 1]]],
            [2, [[3, 3]]],
            [1, [[0, 2], [2, 1]]],
            [0, [[1, 1]]],
            [0, [[0, 6], [3, 2]]],
        ];

        foreach ($sales as $index => [$when, $items]) {
            $cart = array_map(fn (array $item) => ['id' => $products[$item[0]], 'quantity' => $item[1]], $items);

            $order = $checkout->checkout(
                $cashiers[$index % $cashiers->count()],
                $cart,
                1_000_000,
                $customers[$index % count($customers)],
                PaymentMethod::CASH_ID,
            );

            $date = is_int($when) ? $daysAgo($when, $index * 7) : $when;
            $order->forceFill(['created_at' => $date, 'updated_at' => $date])->saveQuietly();
            $order->details()->update(['created_at' => $date, 'updated_at' => $date]);
        }
    }
}
