<?php

namespace Tests\Feature\Transaction;

use App\Models\Order;
use Database\Seeders\OrderSeeder;
use PHPUnit\Framework\Attributes\DataProvider;

class OrderSeederTest extends TransactionTestCase
{
    public function test_the_main_seeder_adds_no_orders_in_tests(): void
    {
        $this->assertSame(0, Order::count());
    }

    /** @return array<string, array{string}> */
    public static function seedDays(): array
    {
        return [
            'first of the month, early morning' => ['2026-12-01 07:30:00'],
            'second of March' => ['2026-03-02 09:00:00'],
            'middle of the month, evening' => ['2026-12-17 20:00:00'],
        ];
    }

    #[DataProvider('seedDays')]
    public function test_sales_stay_in_last_month_and_this_month_on_any_seed_day(string $now): void
    {
        $this->travelTo($now);
        $this->seed(OrderSeeder::class);

        $thisMonth = now()->startOfMonth();
        $lastMonth = $thisMonth->copy()->subMonth();

        $this->assertSame(3, Order::whereBetween('created_at', [$lastMonth, $thisMonth->copy()->subSecond()])->count());
        $this->assertSame(7, Order::whereBetween('created_at', [$thisMonth, now()])->count());
        $this->assertSame(7, Order::whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()])->count());
        $this->assertSame(0, Order::where('created_at', '>', now())->count());
    }
}
