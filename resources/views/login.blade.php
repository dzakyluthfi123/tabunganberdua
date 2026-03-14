<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Tabungan</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        body{
            min-height:100vh;
            background:
                radial-gradient(circle at top left, rgba(59,130,246,0.35), transparent 35%),
                radial-gradient(circle at bottom right, rgba(168,85,247,0.30), transparent 35%),
                linear-gradient(135deg, #0f172a, #111827, #1e293b);
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .login-wrapper{
            width:100%;
            max-width:420px;
        }

        .login-card{
            background: rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.12);
            box-shadow:0 25px 60px rgba(0,0,0,0.35);
            backdrop-filter:blur(20px);
            border-radius:28px;
            padding:34px;
            color:#fff;
        }

        .logo{
            width:64px;
            height:64px;
            margin:0 auto 18px;
            border-radius:20px;
            background:linear-gradient(135deg, #38bdf8, #6366f1);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:28px;
            font-weight:800;
            box-shadow:0 16px 30px rgba(56,189,248,0.25);
        }

        h1{
            text-align:center;
            font-size:28px;
            margin-bottom:8px;
        }

        .subtitle{
            text-align:center;
            color:#cbd5e1;
            margin-bottom:28px;
            line-height:1.6;
            font-size:14px;
        }

        .alert{
            background:rgba(239,68,68,0.15);
            color:#fecaca;
            border:1px solid rgba(239,68,68,0.30);
            border-radius:14px;
            padding:12px 14px;
            margin-bottom:18px;
            font-size:14px;
        }

        .form-group{
            margin-bottom:18px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-size:14px;
            color:#e2e8f0;
            font-weight:600;
        }

        input{
            width:100%;
            padding:15px 16px;
            border-radius:16px;
            border:1px solid rgba(255,255,255,0.10);
            background:rgba(255,255,255,0.08);
            color:#fff;
            outline:none;
            font-size:15px;
        }

        input::placeholder{
            color:#94a3b8;
        }

        input:focus{
            border-color:#60a5fa;
            box-shadow:0 0 0 4px rgba(96,165,250,0.15);
        }

        .btn-login{
            width:100%;
            padding:15px;
            border:none;
            border-radius:16px;
            background:linear-gradient(135deg, #3b82f6, #8b5cf6);
            color:#fff;
            font-size:15px;
            font-weight:700;
            cursor:pointer;
            transition:0.25s ease;
            box-shadow:0 14px 24px rgba(59,130,246,0.28);
        }

        .btn-login:hover{
            transform:translateY(-2px);
        }

        .hint{
            margin-top:20px;
            text-align:center;
            color:#94a3b8;
            font-size:13px;
            line-height:1.6;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="logo">T</div>
            <h1>Login Tabungan</h1>
            <p class="subtitle">Masuk ke aplikasi tabungan keluarga dengan tampilan modern dan nyaman digunakan dari HP maupun laptop.</p>

            @if(session('error'))
                <div class="alert">{{ session('error') }}</div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" placeholder="Masukkan nama login" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn-login">Masuk Sekarang</button>
            </form>

            <div class="hint">
                Login contoh: <b>Zaki</b> / <b>Zaki</b> atau <b>Dea</b> / <b>Dea</b>
            </div>
        </div>
    </div>
</body>
</html>