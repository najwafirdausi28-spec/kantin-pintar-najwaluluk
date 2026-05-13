@extends('layouts.app')

@section('content')
<style>
    .cart-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 6px 24px rgba(102,126,234,0.08);
        padding: 2rem 2.5rem;
        max-width: 700px;
        margin: 2rem auto;
    }
    .cart-title {
        font-size: 2rem;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .cart-desc {
        color: #555;
        margin-bottom: 1.5rem;
    }
    .cart-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1.5rem;
    }
    .cart-table th, .cart-table td {
        padding: 0.75rem 1rem;
        text-align: left;
    }
    .cart-table th {
        background: #f4f6fb;
        color: #667eea;
        font-size: 1rem;
        font-weight: 700;
        border-bottom: 2px solid #e6e6ff;
    }
    .cart-table tr {
        border-bottom: 1px solid #f0f0f0;
    }
    .cart-table td {
        font-size: 1rem;
        color: #333;
    }
    .cart-total-row td {
        font-weight: 700;
        color: #764ba2;
        background: #f8f6ff;
        border-top: 2px solid #e6e6ff;
    }
    .btn-hapus {
        background: #ff6b6b;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 7px 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }
    .btn-hapus:hover {
        background: #ff5252;
    }
    .cart-empty {
        text-align: center;
        color: #aaa;
        font-size: 1.2rem;
        margin: 2rem 0;
    }
    .cart-confirm {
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
    .cart-confirm:hover {
        opacity: 0.9;
    }
</style>
<div class="cart-card">
    <div class="cart-title">🛒 Keranjang Saya</div>
    <div class="cart-desc">Pesanan yang kamu pilih akan tampil di sini.<br>Periksa kembali sebelum konfirmasi pesanan 🛒</div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($carts->isEmpty())
        <div class="cart-empty">Keranjang kosong.</div>
    @else
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @foreach($carts as $cart)
                @php $subtotal = $cart->menu->harga * $cart->quantity; $grandTotal += $subtotal; @endphp
                <tr>
                    <td>{{ $cart->menu->nama_menu }}</td>
                    <td>Rp {{ number_format($cart->menu->harga, 0, ',', '.') }}</td>
                    <td>{{ $cart->quantity }}</td>
                    <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('cart.destroy', $cart->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                <tr class="cart-total-row">
                    <td colspan="3">Total</td>
                    <td colspan="2">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
        <form action="{{ route('order.confirm') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="cart-confirm">Konfirmasi Pesanan & Bayar</button>
        </form>
    @endif
</div>
@endsection
