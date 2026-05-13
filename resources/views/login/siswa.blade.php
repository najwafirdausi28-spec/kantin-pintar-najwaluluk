<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Siswa</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#ff7a00,#ffb347);
        }

        .container{
            width:400px;
            background:white;
            padding:40px;
            border-radius:25px;
            box-shadow:0 15px 40px rgba(0,0,0,0.15);
        }

        .logo{
            text-align:center;
            font-size:55px;
            margin-bottom:15px;
        }

        h1{
            text-align:center;
            color:#1e293b;
            margin-bottom:10px;
        }

        p{
            text-align:center;
            color:#64748b;
            margin-bottom:30px;
        }

        .input-group{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            color:#334155;
            font-weight:600;
        }

        input{
            width:100%;
            padding:14px;
            border:2px solid #e2e8f0;
            border-radius:12px;
            outline:none;
            font-size:15px;
        }

        input:focus{
            border-color:#ff7a00;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:12px;
            background:#ff7a00;
            color:white;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#e96f00;
        }

        .back{
            display:block;
            text-align:center;
            margin-top:20px;
            color:#64748b;
            text-decoration:none;
        }
    </style>
</head>
<body>

    <div class="container">

        <div class="logo">
            🍔
        </div>

        <h1>Login Siswa</h1>

        <p>Pesan makanan favoritmu dengan mudah</p>

        <form action="/login" method="POST">
            @csrf

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit">
                Masuk Sebagai Siswa
            </button>
        </form>

        <a href="/login" class="back">
            ← Kembali
        </a>

    </div>

</body>
</html>