<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kantin Pintar</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-wrapper {
            display: flex;
            gap: 2rem;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 2rem;
        }
        
        .login-card { 
            background: white; 
            padding: 3rem; 
            border-radius: 16px; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%; 
            max-width: 420px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo-text {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .logo-text span {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .subtitle {
            color: #666;
            font-size: 14px;
        }
        
        h2 { 
            text-align: center; 
            color: #1a202c; 
            margin-bottom: 0.5rem;
            font-size: 22px;
        }
        
        p { 
            text-align: center; 
            color: #718096; 
            margin-bottom: 2rem; 
            font-size: 14px;
        }
        
        .form-group { 
            margin-bottom: 1.5rem;
        }
        
        label { 
            display: block; 
            margin-bottom: 0.8rem; 
            font-size: 14px; 
            font-weight: 600; 
            color: #333;
        }
        
        input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s;
            outline: none;
        }
        
        input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        input::placeholder {
            color: #cbd5e1;
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
            margin-top: 1rem;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .error-alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 14px;
            border-left: 4px solid #dc2626;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .error-alert strong {
            font-weight: 700;
        }
        
        .info-text {
            background: #f0f9ff;
            color: #1e40af;
            padding: 1rem;
            border-radius: 8px;
            font-size: 13px;
            text-align: center;
            margin-top: 1.5rem;
            border-left: 4px solid #3b82f6;
            line-height: 1.5;
        }
        
        .divider {
            text-align: center;
            margin: 1.5rem 0;
            color: #cbd5e1;
            font-size: 12px;
        }
        
        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
            }
            
            .login-card {
                max-width: 100%;
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-text">
                    Kantin<span>Pintar</span>
                </div>
                <p class="subtitle">Sistem Pesanan Makanan Online</p>
            </div>

            @if(session()->has('loginError'))
                <div class="error-alert">
                    <span>⚠️</span>
                    <strong>{{ session('loginError') }}</strong>
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf
                <div class="form-group">
                    <label>📧 Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" required style="width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;">
                </div>
                <div class="form-group">
                    <label>🔐 Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required style="width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;">
                </div>
                <button type="submit" class="btn-login">🚀 Masuk Sekarang</button>
            </form>

            <div style="text-align: center; margin-top: 2rem;">
                <p style="color: #666; margin-bottom: 1rem;">Atau masuk sebagai:</p>
                <div style="display: flex; gap: 1rem; justify-content: center;">
                    <a href="/login-form/siswa" style="flex: 1; padding: 12px; background: #28a745; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: 0.3s;">👨‍🎓 Masuk sebagai Siswa</a>
                    <a href="/login-form/admin" style="flex: 1; padding: 12px; background: #dc3545; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: 0.3s;">👨‍💼 Masuk sebagai Admin</a>
                </div>
            </div>

            <!-- Info login dihapus, login pakai nama dan role -->
        </div>
    </div>
</body>
</html>