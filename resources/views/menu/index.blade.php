<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Pintar</title>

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
            background:#f3f4f6;
        }

        .container{
            width:390px;
            background:white;
            border-radius:35px;
            padding:40px 30px;
            box-shadow:0 15px 40px rgba(0,0,0,0.1);
        }

        .logo{
            width:90px;
            height:90px;
            background:#ff7a00;
            border-radius:25px;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:0 auto 25px;
            font-size:40px;
            color:white;
            box-shadow:0 10px 25px rgba(255,122,0,0.3);
        }

        h1{
            text-align:center;
            font-size:42px;
            font-weight:bold;
            color:#1e293b;
        }

        h1 span{
            color:#ff7a00;
        }

        .subtitle{
            text-align:center;
            color:#94a3b8;
            margin-top:8px;
            margin-bottom:35px;
            font-size:15px;
        }

        .card{
            background:#f8fafc;
            border-radius:22px;
            padding:22px;
            display:flex;
            align-items:center;
            gap:18px;
            margin-bottom:18px;
            text-decoration:none;
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-3px);
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

        .icon{
            width:55px;
            height:55px;
            border-radius:18px;
            display:flex;
            justify-content:center;
            align-items:center;
            color:white;
            font-size:24px;
            font-weight:bold;
        }

        .orange{
            background:#ff7a00;
        }

        .purple{
            background:#5b4bff;
        }

        .text h2{
            color:#1e293b;
            font-size:18px;
            margin-bottom:4px;
        }

        .text p{
            color:#94a3b8;
            font-size:14px;
        }
    </style>
</head>
<body>

    <div class="container">

        <div class="logo">
            🍴
        </div>

        <h1>KANTIN<span>PINTAR</span></h1>

        <div class="subtitle">
            Sistem Pemesanan & Monitoring Kantin
        </div>

        <a href="/login-form/siswa" class="card">
            <div class="icon orange">
                👤
            </div>

            <div class="text">
                <h2>Masuk Siswa</h2>
                <p>Pesan makanan favoritmu</p>
            </div>
        </a>

        <a href="/login-form/admin" class="card">
            <div class="icon purple">
                🛡️
            </div>

            <div class="text">
                <h2>Masuk Admin</h2>
                <p>Kelola stok & riwayat siswa</p>
            </div>
        </a>

    </div>

</body>
</html>