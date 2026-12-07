<?php

namespace Tests\Feature\Master;

/** Validation messages are in Indonesian, with the field names the forms show. */
class ValidationMessageTest extends MasterTestCase
{
    public function test_messages_use_indonesian_text_and_field_names(): void
    {
        $this->postJson('/api/v1/product', ['price' => 'abc', 'ppn' => 150])
            ->assertUnprocessable()
            ->assertJsonPath('errors.name.0', 'Nama wajib diisi.')
            ->assertJsonPath('errors.category_id.0', 'Kategori wajib diisi.')
            ->assertJsonPath('errors.price.0', 'Harga harus berupa angka.')
            ->assertJsonPath('errors.ppn.0', 'PPN tidak boleh lebih dari 100.');
    }

    public function test_the_cashier_request_keeps_its_own_field_names(): void
    {
        $this->postJson('/api/v1/transaction/new', ['cart' => [], 'bayar' => 0])
            ->assertJsonPath('errors.cart.0', 'Daftar pembelian wajib diisi.');
    }

    public function test_a_taken_username_is_reported_in_indonesian(): void
    {
        $this->postJson('/api/v1/user', ['username' => 'admin'])
            ->assertJsonPath('errors.username.0', 'Username sudah dipakai.')
            ->assertJsonPath('errors.phone.0', 'Telepon wajib diisi.');
    }
}
