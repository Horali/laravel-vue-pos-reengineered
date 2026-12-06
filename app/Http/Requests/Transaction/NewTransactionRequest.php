<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The cashier sends only what the cashier chooses: products, quantities, the paid amount,
 * the customer and the payment method. Everything with a price is calculated on the server.
 */
class NewTransactionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'cart' => ['required', 'array', 'min:1'],
            'cart.*.id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'cart.*.quantity' => ['required', 'integer', 'min:1'],
            'bayar' => ['required', 'numeric', 'min:0'],
            'customer' => ['nullable', 'integer', Rule::exists('customers', 'id')->whereNull('deleted_at')],
            'payment_method' => ['nullable', 'integer', Rule::exists('payment_methods', 'id')->whereNull('deleted_at')->where('is_active', true)],
        ];
    }

    public function attributes(): array
    {
        return [
            'cart' => 'daftar pembelian',
            'cart.*.id' => 'produk',
            'cart.*.quantity' => 'jumlah',
            'bayar' => 'nominal bayar',
            'customer' => 'customer',
            'payment_method' => 'metode pembayaran',
        ];
    }
}
