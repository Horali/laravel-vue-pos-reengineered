<?php

namespace Tests\Feature\Transaction;

use App\Models\Customer;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Services\CheckoutService;
use Illuminate\Validation\ValidationException;

class CheckoutTest extends TransactionTestCase
{
    private function cart(array $items): array
    {
        return collect($items)->map(fn (int $quantity, string $code) => ['id' => $this->product($code)->id, 'quantity' => $quantity])->values()->all();
    }

    public function test_stock_goes_down_for_every_item_in_the_cart(): void
    {
        $this->actingAsKasir()
            ->postJson('/api/v1/transaction/new', ['cart' => $this->cart(['CHO1' => 3, 'NIN1' => 2, 'TAB1' => 1]), 'bayar' => 100000])
            ->assertCreated();

        $this->assertSame(152, $this->product('CHO1')->stock);
        $this->assertSame(38, $this->product('NIN1')->stock);
        $this->assertSame(29, $this->product('TAB1')->stock);
    }

    public function test_prices_come_from_the_database_not_from_the_browser(): void
    {
        $cart = $this->cart(['CHO1' => 3, 'NIN1' => 2]);
        $cart[0] += ['price' => 1, 'realPrice' => 1, 'ppn' => 0];

        $response = $this->actingAsKasir()
            ->postJson('/api/v1/transaction/new', ['cart' => $cart, 'bayar' => 60000, 'kembalian' => 999999])
            ->assertCreated()
            ->assertJsonPath('data.total', 56440)
            ->assertJsonPath('data.kembalian', 3560);

        $order = Order::where('invoice', $response->json('data.invoice'))->firstOrFail();
        $this->assertSame(56440.0, $order->total);
        $this->assertSame(60000.0, $order->bayar);
        $this->assertSame(3560.0, $order->kembalian);
    }

    public function test_ppn_and_subtotal_are_multiplied_by_quantity(): void
    {
        $order = $this->order(['CHO1' => 3, 'NIN1' => 2]);

        $this->assertSame(5240.0, $order->total_ppn);
        $this->assertDatabaseHas('order_details', ['order_id' => $order->id, 'product_id' => $this->product('CHO1')->id, 'quantity' => 3, 'price' => 480, 'ppn' => 240, 'subtotal' => 1440]);
        $this->assertDatabaseHas('order_details', ['order_id' => $order->id, 'product_id' => $this->product('NIN1')->id, 'quantity' => 2, 'price' => 27500, 'ppn' => 5000, 'subtotal' => 55000]);
    }

    public function test_only_an_active_discount_is_applied(): void
    {
        $this->product('CHO1')->discount->update(['status' => false]);

        $order = $this->order(['CHO1' => 1]);

        $this->assertSame(600.0, $order->total);
    }

    public function test_customer_and_payment_method_default_to_walk_in_and_cash(): void
    {
        $response = $this->actingAsKasir()
            ->postJson('/api/v1/transaction/new', ['cart' => $this->cart(['TAB1' => 1]), 'bayar' => 20000, 'customer' => null, 'payment_method' => ''])
            ->assertCreated();

        $order = Order::where('invoice', $response->json('data.invoice'))->firstOrFail();
        $this->assertSame(Customer::WALK_IN_ID, $order->customer_id);
        $this->assertSame(PaymentMethod::CASH_ID, $order->payment_method_id);
        $this->assertSame($this->user('kasir')->id, $order->user_id);
    }

    public function test_the_chosen_customer_is_saved(): void
    {
        $customer = Customer::where('name', 'Abid Fakhri')->firstOrFail();

        $response = $this->actingAsKasir()
            ->postJson('/api/v1/transaction/new', ['cart' => $this->cart(['TAB1' => 1]), 'bayar' => 20000, 'customer' => $customer->id])
            ->assertCreated();

        $this->assertSame($customer->id, Order::where('invoice', $response->json('data.invoice'))->value('customer_id'));
    }

    public function test_a_quantity_above_stock_is_rejected_and_nothing_is_saved(): void
    {
        $this->actingAsKasir()
            ->postJson('/api/v1/transaction/new', ['cart' => $this->cart(['CHO1' => 2, 'TAB1' => 31]), 'bayar' => 10_000_000])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cart');

        $this->assertSame(0, Order::count());
        $this->assertSame(155, $this->product('CHO1')->stock);
        $this->assertSame(30, $this->product('TAB1')->stock);
    }

    public function test_paying_less_than_the_total_is_rejected(): void
    {
        $this->actingAsKasir()
            ->postJson('/api/v1/transaction/new', ['cart' => $this->cart(['NIN1' => 1]), 'bayar' => 27499])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('bayar');

        $this->assertSame(0, Order::count());
        $this->assertSame(40, $this->product('NIN1')->stock);
    }

    public function test_an_empty_cart_a_duplicate_product_and_a_deleted_product_are_rejected(): void
    {
        $this->actingAsKasir()->postJson('/api/v1/transaction/new', ['cart' => [], 'bayar' => 0])
            ->assertJsonValidationErrors('cart');

        $id = $this->product('TAB1')->id;
        $this->postJson('/api/v1/transaction/new', ['cart' => [['id' => $id, 'quantity' => 1], ['id' => $id, 'quantity' => 1]], 'bayar' => 50000])
            ->assertJsonValidationErrors('cart.1.id');

        $this->product('TAB1')->delete();
        $this->postJson('/api/v1/transaction/new', ['cart' => [['id' => $id, 'quantity' => 1]], 'bayar' => 50000])
            ->assertJsonValidationErrors('cart.0.id');

        $this->postJson('/api/v1/transaction/new', ['cart' => $this->cart(['NIN1' => 0]), 'bayar' => 50000])
            ->assertJsonValidationErrors('cart.0.quantity');
    }

    public function test_a_product_deleted_after_validation_is_rejected_and_nothing_is_saved(): void
    {
        $cart = $this->cart(['NIN1' => 1, 'TAB1' => 1]);
        $this->product('TAB1')->delete();

        try {
            app(CheckoutService::class)->checkout($this->user('kasir'), $cart, 100_000, null, null);
            $this->fail('The checkout did not stop.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('cart', $exception->errors());
        }

        $this->assertSame(0, Order::count());
        $this->assertSame(40, $this->product('NIN1')->stock);
    }

    public function test_a_guest_cannot_check_out(): void
    {
        $this->postJson('/api/v1/transaction/new', ['cart' => $this->cart(['TAB1' => 1]), 'bayar' => 20000])->assertUnauthorized();
    }

    public function test_payment_methods_lists_only_active_methods(): void
    {
        PaymentMethod::create(['name' => 'Kartu Lama', 'description' => 'Tidak dipakai', 'is_active' => false]);

        $this->actingAsKasir()
            ->getJson('/api/v1/payment-method')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Uang Cash');
    }
}
