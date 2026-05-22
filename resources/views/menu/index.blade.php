<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Kantin Pintar</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            background:#f3f4f6;
            min-height:100vh;
        }

        .navbar{
            background:#fff;
            padding:1rem 2rem;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
            position:sticky;
            top:0;
            z-index:100;
        }

        .navbar-brand{
            font-weight:700;
            font-size:1.3rem;
            color:#ff7a00;
            text-decoration:none;
        }

        .navbar-brand span{
            color:#5b4bff;
        }

        .navbar-links{
            display:flex;
            align-items:center;
            gap:1.5rem;
        }

        .navbar-links a{
            text-decoration:none;
            color:#333;
            font-weight:500;
            transition:0.2s;
        }

        .navbar-links a:hover{
            color:#ff7a00;
        }

        .navbar-links .cart-badge{
            background:#ff7a00;
            color:#fff;
            border-radius:50%;
            padding:2px 8px;
            font-size:12px;
            margin-left:4px;
        }

        .btn-logout{
            background:none;
            border:1px solid #ddd;
            padding:6px 14px;
            border-radius:8px;
            cursor:pointer;
            font-weight:500;
            transition:0.2s;
        }

        .btn-logout:hover{
            background:#fee2e2;
            border-color:#fca5a5;
        }

        .container{
            max-width:1200px;
            margin:0 auto;
            padding:2rem;
        }

        .header-section{
            margin-bottom:2rem;
        }

        .header-section h1{
            font-size:2rem;
            color:#1e293b;
        }

        .header-section p{
            color:#64748b;
            margin-top:0.25rem;
        }

        .category-tabs{
            display:flex;
            gap:0.75rem;
            margin-bottom:2rem;
            flex-wrap:wrap;
        }

        .category-tab{
            padding:8px 20px;
            border-radius:20px;
            border:2px solid #e2e8f0;
            background:#fff;
            cursor:pointer;
            font-weight:600;
            font-size:14px;
            transition:0.2s;
            color:#475569;
        }

        .category-tab:hover{
            border-color:#ff7a00;
            color:#ff7a00;
        }

        .category-tab.active{
            background:#ff7a00;
            color:#fff;
            border-color:#ff7a00;
        }

        .menu-grid{
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
            gap:1.5rem;
        }

        .menu-card{
            background:#fff;
            border-radius:16px;
            overflow:hidden;
            box-shadow:0 4px 16px rgba(0,0,0,0.06);
            transition:0.3s;
        }

        .menu-card:hover{
            transform:translateY(-4px);
            box-shadow:0 8px 30px rgba(0,0,0,0.1);
        }

        .menu-image{
            width:100%;
            height:200px;
            object-fit:cover;
            background:#f1f5f9;
        }

        .menu-image-placeholder{
            width:100%;
            height:200px;
            background:linear-gradient(135deg,#667eea,#764ba2);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:48px;
            color:rgba(255,255,255,0.6);
        }

        .menu-body{
            padding:1.25rem;
        }

        .menu-category{
            font-size:12px;
            font-weight:600;
            color:#ff7a00;
            text-transform:uppercase;
            letter-spacing:0.5px;
        }

        .menu-name{
            font-size:1.1rem;
            font-weight:700;
            color:#1e293b;
            margin:0.25rem 0 0.5rem;
        }

        .menu-desc{
            font-size:0.85rem;
            color:#64748b;
            line-height:1.4;
            margin-bottom:0.75rem;
            display:-webkit-box;
            -webkit-line-clamp:2;
            -webkit-box-orient:vertical;
            overflow:hidden;
        }

        .menu-footer{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding-top:0.75rem;
            border-top:1px solid #f1f5f9;
        }

        .menu-price{
            font-size:1.2rem;
            font-weight:700;
            color:#5b4bff;
        }

        .menu-actions{
            display:flex;
            gap:0.5rem;
        }

        .btn-add-cart{
            background:linear-gradient(135deg,#667eea,#764ba2);
            color:#fff;
            border:none;
            padding:8px 16px;
            border-radius:8px;
            font-weight:600;
            font-size:13px;
            cursor:pointer;
            transition:0.2s;
        }

        .btn-add-cart:hover{
            opacity:0.9;
            transform:translateY(-1px);
        }

        .btn-edit{
            background:#f0f9ff;
            color:#2563eb;
            border:1px solid #bfdbfe;
            padding:7px 14px;
            border-radius:8px;
            font-weight:600;
            font-size:13px;
            text-decoration:none;
            transition:0.2s;
        }

        .btn-edit:hover{
            background:#dbeafe;
        }

        .btn-delete{
            background:#fef2f2;
            color:#dc2626;
            border:1px solid #fecaca;
            padding:7px 14px;
            border-radius:8px;
            font-weight:600;
            font-size:13px;
            cursor:pointer;
            transition:0.2s;
        }

        .btn-delete:hover{
            background:#fee2e2;
        }

        .alert{
            padding:12px 16px;
            border-radius:8px;
            margin-bottom:1rem;
            font-size:14px;
        }

        .alert-success{
            background:#f0fdf4;
            color:#166534;
            border:1px solid #bbf7d0;
        }

        .alert-error{
            background:#fef2f2;
            color:#991b1b;
            border:1px solid #fecaca;
        }

        .login-prompt{
            text-align:center;
            padding:2rem;
            background:#f8fafc;
            border-radius:16px;
            margin-top:1rem;
        }

        .login-prompt a{
            color:#667eea;
            font-weight:600;
        }

        .cart-sidebar{
            background:#fff;
            border-radius:16px;
            padding:1.25rem;
            box-shadow:0 4px 16px rgba(0,0,0,0.06);
            margin-bottom:2rem;
        }

        .cart-sidebar h3{
            font-size:1.1rem;
            color:#1e293b;
            margin-bottom:0.75rem;
        }

        .admin-notification{
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:16px;
            padding:1.25rem;
            box-shadow:0 4px 16px rgba(0,0,0,0.04);
            margin-bottom:1.5rem;
        }

        .notif-header{
            display:flex;
            flex-wrap:wrap;
            justify-content:space-between;
            align-items:center;
            gap:0.75rem;
            margin-bottom:1rem;
        }

        .notif-header strong{
            font-size:1rem;
            color:#1e293b;
        }

        .notif-count{
            background:#fef3c7;
            color:#92400e;
            padding:6px 12px;
            border-radius:9999px;
            font-size:0.9rem;
            font-weight:600;
        }

        .notif-list{
            list-style:none;
            padding-left:0;
            margin:0;
            display:grid;
            gap:0.75rem;
            max-height:420px;
            overflow-y:auto;
            padding-right:0.25rem;
        }

        .notif-list li{
            padding:0;
            margin:0;
            list-style:none;
        }

        .notif-item{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:1rem;
            background:#f8fafc;
            border:1px solid #e2e8f0;
            border-radius:14px;
            padding:1rem 1.1rem;
            transition:transform 0.2s ease, box-shadow 0.2s ease;
        }

        .notif-item:hover{
            transform:translateY(-1px);
            box-shadow:0 14px 32px rgba(102,126,234,0.08);
        }

        .notif-item-title{
            font-size:0.95rem;
            font-weight:700;
            color:#0f172a;
            margin-bottom:0.25rem;
        }

        .notif-item-text{
            display:flex;
            flex-wrap:wrap;
            align-items:center;
            gap:0.65rem;
            color:#475569;
            font-size:0.92rem;
        }

        .notif-status{
            display:inline-flex;
            align-items:center;
            gap:0.35rem;
            border-radius:9999px;
            padding:0.3rem 0.75rem;
            font-size:0.8rem;
            font-weight:700;
        }

        .notif-status.paid{
            background:#dcfce7;
            color:#166534;
        }

        .notif-status.pending{
            background:#fee2e2;
            color:#b91c1c;
        }

        .notif-controls{
            display:flex;
            align-items:center;
            gap:0.75rem;
            flex-wrap:wrap;
        }

        .notif-item-amount{
            background:#eef2ff;
            color:#4338ca;
            border-radius:9999px;
            padding:0.45rem 0.9rem;
            font-size:0.9rem;
            font-weight:700;
            white-space:nowrap;
        }

        .notif-paid-btn,
        .notif-delete-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:38px;
            height:38px;
            border-radius:9999px;
            border:1px solid transparent;
            background:#fff;
            font-size:1rem;
            cursor:pointer;
            transition:all 0.2s ease;
        }

        .notif-paid-btn{
            color:#16a34a;
        }

        .notif-paid-btn:hover{
            background:#dcfce7;
            border-color:#bbf7d0;
        }

        .notif-delete-btn{
            color:#ef4444;
        }

        .notif-delete-btn:hover{
            background:#fee2e2;
            border-color:#fecaca;
        }

        .notif-empty{
            color:#475569;
            font-size:0.95rem;
        }

        .cart-item{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0.5rem 0;
            border-bottom:1px solid #f1f5f9;
            font-size:14px;
        }

        .cart-item:last-child{
            border-bottom:none;
        }

        .cart-item-name{
            font-weight:600;
            color:#333;
        }

        .cart-item-qty{
            color:#64748b;
        }

        .cart-total{
            display:flex;
            justify-content:space-between;
            padding-top:0.75rem;
            font-weight:700;
            font-size:1rem;
            color:#5b4bff;
        }

        .btn-cart-confirm{
            display:block;
            width:100%;
            background:linear-gradient(135deg,#667eea,#764ba2);
            color:#fff;
            border:none;
            padding:10px;
            border-radius:8px;
            font-weight:600;
            cursor:pointer;
            margin-top:0.75rem;
            text-align:center;
            text-decoration:none;
            transition:0.2s;
        }

        .btn-cart-confirm:hover{
            opacity:0.9;
        }

        .empty-state{
            text-align:center;
            padding:3rem 1rem;
            color:#94a3b8;
        }

        .empty-state .icon{
            font-size:48px;
            margin-bottom:1rem;
        }

        @media(max-width:640px){
            .container{padding:1rem;}
            .menu-grid{grid-template-columns:1fr;}
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="/menu" class="navbar-brand">Kantin<span>Pintar</span></a>
        <div class="navbar-links">
            @auth
                <a href="/cart">Keranjang
                    @if(count($cartItems) > 0)
                        <span class="cart-badge">{{ count($cartItems) }}</span>
                    @endif
                </a>
                @if(Auth::user()->role === 'admin')
                    <a href="/menu/create" style="color:#ff7a00;">+ Tambah Menu</a>
                @endif
                <form action="/logout" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            @else
                <a href="/login">Login</a>
            @endauth
        </div>
    </nav>

    <div class="container">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="header-section">
            <h1>Menu Kantin</h1>
            <p>Pilih makanan atau minuman favoritmu</p>
        </div>

        @php
            $kategoris = $menus->pluck('kategori')->unique();
            $selected = request('kategori', 'all');
        @endphp

        <div class="category-tabs">
            <a href="?kategori=all" class="category-tab {{ $selected === 'all' ? 'active' : '' }}">Semua</a>
            @foreach($kategoris as $k)
                <a href="?kategori={{ urlencode($k) }}" class="category-tab {{ $selected === $k ? 'active' : '' }}">{{ $k }}</a>
            @endforeach
        </div>

        @php
            $filtered = $selected === 'all' ? $menus : $menus->where('kategori', $selected);
        @endphp

        @auth
            @if(Auth::user()->role === 'admin')
                <div class="admin-notification">
                    <div class="notif-header">
                        <strong>Notifikasi Pesanan Masuk</strong>
                        <span class="notif-count">{{ $pendingOrdersCount }} pesanan baru</span>
                    </div>
                    @if($adminOrders->isNotEmpty())
                        <ul class="notif-list">
                            @foreach($adminOrders as $order)
                                <li>
                                    <div class="notif-item">
                                        <div>
                                            <div class="notif-item-title">Pesanan #{{ $order->id }}</div>
                                            <div class="notif-item-text">
                                                <span>dari {{ $order->buyer_name ?? $order->user?->name ?? 'Customer' }}</span>
                                                <span class="notif-status {{ $order->status === 'paid' ? 'paid' : 'pending' }}">
                                                    {!! $order->status === 'paid' ? '&#10003; Sudah Bayar' : '&#10007; Belum Bayar' !!}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="notif-controls">
                                            <span class="notif-item-amount">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                            @if($order->status !== 'paid')
                                            <form action="{{ route('order.markPaid', $order->id) }}" method="POST" class="notif-paid-form">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="notif-paid-btn" title="Tandai sudah bayar">✔</button>
                                            </form>
                                            @endif
                                            <form action="{{ route('order.destroy', $order->id) }}" method="POST" class="notif-delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="notif-delete-btn" onclick="return confirm('Hapus pesanan #{{ $order->id }}?')">🗑️</button>
                                            </form>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="notif-empty">Belum ada pesanan masuk.</div>
                    @endif
                </div>
            @endif

            @if(count($cartItems) > 0)
                <div class="cart-sidebar">
                    <h3>Pesanan Saya</h3>
                    <form action="/cart" method="GET" class="cart-name-form">
                        <label for="buyer_name">Nama Pembeli</label>
                        <input type="text" id="buyer_name" name="buyer_name" value="{{ old('buyer_name', request('buyer_name', Auth::user()->name)) }}" placeholder="Masukkan nama pembeli" required>
                        @error('buyer_name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                        @php $grandTotal = 0; @endphp
                        @foreach($cartItems as $item)
                        @php $subtotal = $item->menu->harga * $item->quantity; $grandTotal += $subtotal; @endphp
                        <div class="cart-item">
                            <div>
                                <span class="cart-item-name">{{ $item->menu->nama_menu }}</span>
                                <span class="cart-item-qty"> x{{ $item->quantity }}</span>
                            </div>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="cart-total">
                        <span>Total</span>
                        <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>
                    <button type="submit" class="btn-cart-confirm">Lihat Keranjang & Konfirmasi</button>
                    </form>
                </div>
            @endif
        @endauth

        @if($filtered->isEmpty())
            <div class="empty-state">
                <div class="icon">🍽️</div>
                <p>Tidak ada menu untuk kategori ini.</p>
            </div>
        @else
            <div class="menu-grid">
                @foreach($filtered as $menu)
                    <div class="menu-card">
                        @if($menu->gambar && file_exists(public_path($menu->gambar)))
                            <img src="/{{ $menu->gambar }}" alt="{{ $menu->nama_menu }}" class="menu-image">
                        @else
                            <div class="menu-image-placeholder">🍽️</div>
                        @endif
                        <div class="menu-body">
                            <div class="menu-category">{{ $menu->kategori }}</div>
                            <div class="menu-name">{{ $menu->nama_menu }}</div>
                            @if($menu->deskripsi)
                                <div class="menu-desc">{{ $menu->deskripsi }}</div>
                            @endif
                            <div class="menu-footer">
                                <div class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                                <div class="menu-actions">
                                    @auth
                                        @if(Auth::user()->role === 'admin')
                                            <a href="/menu/edit/{{ $menu->id }}" class="btn-edit">Edit</a>
                                            <form action="/menu/delete/{{ $menu->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus {{ $menu->nama_menu }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete">Hapus</button>
                                            </form>
                                        @else
                                            <form action="{{ route('cart.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn-add-cart">+ Keranjang</button>
                                            </form>
                                        @endif
                                    @else
                                        <a href="/login" class="btn-add-cart" style="text-decoration:none;">Login untuk Pesan</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>

</body>
</html>