@extends('pdf.layout')

@section('title', 'Daftar Produk')

@section('content')
    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th class="right">Harga</th>
                <th class="right">PPN</th>
                <th>Kategori</th>
                <th class="right">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->name }}</td>
                    <td class="right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="right">{{ (float) $product->ppn }}%</td>
                    <td>{{ $product->category?->name ?? '-' }}</td>
                    <td class="right">{{ $product->stock }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="center muted">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
