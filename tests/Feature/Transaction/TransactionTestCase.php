<?php

namespace Tests\Feature\Transaction;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use Carbon\CarbonInterface;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Base class for Half B: seeded data, helpers to log in and to create orders on a given date.
 *
 * Seeded prices (unit price with discount and PPN):
 *   CHO1 Chocolatos      500, 20% discount, 20% PPN -> 480
 *   NIN1 Nina Ricci    25000, no discount, 10% PPN -> 27500
 *   TAB1 Tabel Periodik 15000, no discount, 10% PPN -> 16500
 */
abstract class TransactionTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    protected function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    protected function actingAsAdmin(): static
    {
        return $this->actingAs($this->user('admin'), 'sanctum');
    }

    protected function actingAsKasir(): static
    {
        return $this->actingAs($this->user('kasir'), 'sanctum');
    }

    protected function product(string $code): Product
    {
        return Product::where('code', $code)->firstOrFail();
    }

    /** @param  array<string, int>  $items  product code => quantity */
    protected function order(array $items, string $cashier = 'kasir', ?CarbonInterface $at = null): Order
    {
        $cart = collect($items)->map(fn (int $quantity, string $code) => ['id' => $this->product($code)->id, 'quantity' => $quantity])->values()->all();

        $order = app(CheckoutService::class)->checkout($this->user($cashier), $cart, 10_000_000, null, null);

        if ($at !== null) {
            $order->forceFill(['created_at' => $at, 'updated_at' => $at])->saveQuietly();
            $order->details()->update(['created_at' => $at, 'updated_at' => $at]);
        }

        return $order;
    }
}
