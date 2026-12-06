@extends('pdf.layout')

@section('title', 'Laporan Transaksi')

@section('content')
    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Tanggal</th>
                <th>Order</th>
                <th>Kasir</th>
                <th>Customer</th>
                <th>Produk</th>
                <th class="right">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->cashier?->name ?? '-' }}</td>
                    <td>{{ $order->customer?->name ?? '-' }}</td>
                    <td>
                        <ul>
                            @foreach ($order->details as $detail)
                                <li>{{ $detail->product?->name ?? '-' }} ({{ $detail->quantity }} buah)</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="center muted">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
        @if ($orders->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="6" class="right">Total</td>
                    <td class="right">Rp {{ number_format($orders->sum('total'), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
