<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Pintar</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @endif
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
            background:#f3f4f6;
            min-height:100vh;
            color:#333;
        }
        nav{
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
        nav a{text-decoration:none;color:#333;font-weight:500;transition:0.2s;}
        nav a:hover{color:#667eea;}
        nav .brand{font-weight:700;font-size:1.3rem;color:#ff7a00;}
        nav .brand span{color:#5b4bff;}
        nav button{
            background:none;border:1px solid #ddd;padding:6px 14px;
            border-radius:8px;cursor:pointer;font-weight:500;transition:0.2s;
        }
        nav button:hover{background:#fee2e2;border-color:#fca5a5;}
        .nav-links{display:flex;align-items:center;gap:1.5rem;}
        main{padding:2rem;max-width:1200px;margin:0 auto;}
        .alert{
            padding:12px 16px;border-radius:8px;margin-bottom:1rem;font-size:14px;
        }
        .alert-success{background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;}
        .alert-error{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;}
    </style>
</head>
<body>
    <nav>
        <a href="/menu" class="brand">Kantin<span>Pintar</span></a>
        <div class="nav-links">
            <a href="/cart">Keranjang</a>
            @auth
                <form action="/logout" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="/login">Login</a>
            @endauth
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
</body>
</html>
