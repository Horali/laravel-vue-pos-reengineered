<?php

namespace Tests\Feature\Transaction;

class HistoryTest extends TransactionTestCase
{
    public function test_history_shows_only_the_orders_of_the_logged_in_cashier(): void
    {
        $mine = $this->order(['TAB1' => 1], 'kasir');
        $this->order(['NIN1' => 1], 'admin');

        $this->actingAsKasir()
            ->getJson('/api/v1/transaction/history')
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.invoice', $mine->invoice)
            ->assertJsonPath('data.0.customer.name', 'Walk-in Customer')
            ->assertJsonPath('data.0.details.0.product.name', 'Tabel Periodik');
    }

    public function test_history_is_paginated_newest_first_and_searchable(): void
    {
        foreach (range(1, 11) as $i) {
            $last = $this->order(['CHO1' => 1]);
        }

        $this->actingAsKasir()->getJson('/api/v1/transaction/history')
            ->assertJsonPath('total', 11)
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('data.0.id', $last->id);

        $this->getJson('/api/v1/transaction/history?search=%23'.$last->id)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.id', $last->id);

        $this->getJson('/api/v1/transaction/history?search='.substr($last->invoice, 0, 8))
            ->assertJsonPath('data.0.invoice', $last->invoice);
    }

    public function test_admin_sees_every_order_with_its_cashier(): void
    {
        $this->order(['TAB1' => 1], 'kasir');
        $this->order(['NIN1' => 1], 'admin');

        $this->actingAsAdmin()
            ->getJson('/api/v1/transaction/history/all')
            ->assertOk()
            ->assertJsonPath('total', 2)
            ->assertJsonPath('data.0.cashier.name', 'Admin')
            ->assertJsonPath('data.1.cashier.name', 'Kasir');
    }

    public function test_kasir_cannot_see_all_orders(): void
    {
        $this->actingAsKasir()->getJson('/api/v1/transaction/history/all')->assertForbidden();
    }

    public function test_invoice_returns_the_order_with_details_customer_and_payment_method(): void
    {
        $order = $this->order(['CHO1' => 2, 'NIN1' => 1]);

        $this->actingAsKasir()
            ->getJson("/api/v1/transaction/invoice/{$order->invoice}")
            ->assertOk()
            ->assertJsonPath('id', $order->id)
            ->assertJsonCount(2, 'details')
            ->assertJsonPath('details.0.product.name', 'Chocolatos')
            ->assertJsonPath('customer.name', 'Walk-in Customer')
            ->assertJsonPath('payment_method.name', 'Uang Cash')
            ->assertJsonPath('cashier.name', 'Kasir');
    }

    public function test_invoice_still_shows_a_product_that_was_deleted_later(): void
    {
        $order = $this->order(['NIN1' => 1]);
        $this->product('NIN1')->delete();

        $this->actingAsKasir()
            ->getJson("/api/v1/transaction/invoice/{$order->invoice}")
            ->assertJsonPath('details.0.product.name', 'Nina Ricci');
    }

    public function test_an_unknown_invoice_returns_404(): void
    {
        $this->actingAsKasir()->getJson('/api/v1/transaction/invoice/does-not-exist')->assertNotFound();
    }
}
