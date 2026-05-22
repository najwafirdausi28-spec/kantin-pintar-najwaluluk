@extends('layouts.app')

@section('content')
<style>
    .pay-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 6px 24px rgba(102,126,234,0.08);
        padding: 2rem 2.5rem;
        max-width: 700px;
        margin: 2rem auto;
    }
    .pay-title {
        font-size: 2rem;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .pay-customer {
        margin-bottom: 1rem;
        color: #334155;
        font-size: 1rem;
    }
    .pay-customer strong {
        color: #1e293b;
    }
    .pay-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1.5rem;
    }
    .pay-table th, .pay-table td {
        padding: 0.75rem 1rem;
        text-align: left;
    }
    .pay-table th {
        background: #f4f6fb;
        color: #667eea;
        font-size: 1rem;
        font-weight: 700;
        border-bottom: 2px solid #e6e6ff;
    }
    .pay-table tr {
        border-bottom: 1px solid #f0f0f0;
    }
    .pay-table td {
        font-size: 1rem;
        color: #333;
    }
    .pay-total-row td {
        font-weight: 700;
        color: #764ba2;
        background: #f8f6ff;
        border-top: 2px solid #e6e6ff;
    }
    .pay-btn {
        display: inline-block;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        padding: 12px 32px;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
        margin-top: 1.5rem;
        transition: 0.2s;
        box-shadow: 0 2px 8px rgba(102,126,234,0.12);
    }
    .pay-btn:hover {
        opacity: 0.9;
    }
</style>
<div class="pay-card">
    <div class="pay-title">💳 Pembayaran Pesanan</div>
    <div class="pay-customer">Pesanan atas nama: <strong>{{ $order->buyer_name ?? Auth::user()->name }}</strong></div>
    <table class="pay-table">
        <thead>
            <tr>
                <th>Menu</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->menu->nama_menu }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="pay-total-row">
                <td colspan="3">Total</td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
    <div style="margin-top:1.5rem;">
        <span style="font-size:1.1rem; color:#555;">Silakan lakukan pembayaran ke kasir atau metode yang tersedia.</span>
    </div>
</div>
@endsection
