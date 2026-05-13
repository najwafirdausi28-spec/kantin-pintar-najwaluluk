<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Pintar</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <nav style="background:#f8f9fa;padding:1rem 2rem;display:flex;justify-content:space-between;align-items:center;">
        <a href="/menu" style="font-weight:bold;font-size:1.2rem;">KantinPintar</a>
        <div>
            <a href="/cart" style="margin-right:1rem;">Keranjang</a>
            @auth
                <span>{{ Auth::user()->name }}</span>
                <form action="/logout" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="/login">Login</a>
            @endauth
        </div>
    </nav>
    <main style="padding:2rem;">
        @yield('content')
    </main>
</body>
</html>
