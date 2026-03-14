<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Laporan</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Inter','Segoe UI',sans-serif;
        }

        body{
            min-height:100vh;
            background:
                radial-gradient(circle at top left, rgba(59,130,246,0.25), transparent 30%),
                radial-gradient(circle at bottom right, rgba(168,85,247,0.22), transparent 30%),
                linear-gradient(135deg, #0f172a, #111827, #1e293b);
            color:#e2e8f0;
        }

        .layout{
            display:flex;
            min-height:100vh;
        }

        .sidebar{
            width:270px;
            background:rgba(15,23,42,0.75);
            backdrop-filter:blur(18px);
            border-right:1px solid rgba(255,255,255,0.08);
            padding:24px 18px;
            position:fixed;
            top:0;
            left:0;
            bottom:0;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:28px;
        }

        .brand-icon{
            width:46px;
            height:46px;
            border-radius:16px;
            background:linear-gradient(135deg, #38bdf8, #6366f1);
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:800;
            color:#fff;
        }

        .brand-text h2{
            color:#fff;
            font-size:20px;
        }

        .brand-text p{
            color:#94a3b8;
            font-size:12px;
        }

        .sidebar a{
            display:block;
            text-decoration:none;
            color:#cbd5e1;
            padding:14px 16px;
            border-radius:16px;
            margin-bottom:10px;
            transition:0.25s;
            font-weight:600;
        }

        .sidebar a:hover,
        .sidebar a.active{
            background:linear-gradient(135deg, rgba(59,130,246,0.22), rgba(99,102,241,0.20));
            color:#fff;
            transform:translateX(4px);
        }

        .main{
            margin-left:270px;
            width:calc(100% - 270px);
            padding:28px;
        }

        .topbar{
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:26px;
            backdrop-filter:blur(18px);
            box-shadow:0 18px 40px rgba(0,0,0,0.22);
            padding:22px 24px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:18px;
            margin-bottom:24px;
        }

        .topbar h1{
            color:#fff;
            font-size:28px;
            margin-bottom:6px;
        }

        .topbar p{
            color:#94a3b8;
            font-size:14px;
        }

        .user-area{
            display:flex;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
        }

        .user-badge{
            background:rgba(255,255,255,0.10);
            border:1px solid rgba(255,255,255,0.08);
            padding:10px 16px;
            border-radius:999px;
            color:#fff;
            font-weight:700;
        }

        .logout-btn{
            border:none;
            padding:11px 18px;
            border-radius:14px;
            background:linear-gradient(135deg, #ef4444, #dc2626);
            color:#fff;
            font-weight:700;
            cursor:pointer;
        }

        .form-card{
            max-width:760px;
            margin:auto;
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:28px;
            backdrop-filter:blur(18px);
            box-shadow:0 18px 40px rgba(0,0,0,0.22);
            padding:30px;
        }

        .form-card h2{
            color:#fff;
            font-size:28px;
            margin-bottom:10px;
        }

        .form-card p{
            color:#cbd5e1;
            margin-bottom:22px;
            line-height:1.7;
        }

        .alert-success{
            background:rgba(34,197,94,0.15);
            color:#bbf7d0;
            border:1px solid rgba(34,197,94,0.30);
            border-radius:16px;
            padding:14px 16px;
            margin-bottom:18px;
        }

        .alert-error{
            background:rgba(239,68,68,0.15);
            color:#fecaca;
            border:1px solid rgba(239,68,68,0.30);
            border-radius:16px;
            padding:14px 16px;
            margin-bottom:18px;
        }

        .info-box{
            background:rgba(59,130,246,0.15);
            color:#dbeafe;
            border:1px solid rgba(59,130,246,0.30);
            border-radius:18px;
            padding:16px;
            line-height:1.7;
            margin-bottom:22px;
        }

        .form-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:18px;
        }

        .form-group{
            margin-bottom:18px;
        }

        .full{
            grid-column:1 / -1;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-size:14px;
            color:#e2e8f0;
            font-weight:600;
        }

        input, select{
            width:100%;
            padding:15px 16px;
            border-radius:16px;
            border:1px solid rgba(255,255,255,0.10);
            background:rgba(255,255,255,0.08);
            color:#fff;
            outline:none;
            font-size:15px;
        }

        select option{
            color:#000;
        }

        input::placeholder{
            color:#94a3b8;
        }

        input:focus, select:focus{
            border-color:#60a5fa;
            box-shadow:0 0 0 4px rgba(96,165,250,0.15);
        }

        .btn-submit{
            width:100%;
            padding:16px;
            border:none;
            border-radius:16px;
            background:linear-gradient(135deg, #3b82f6, #8b5cf6);
            color:#fff;
            font-weight:800;
            font-size:15px;
            cursor:pointer;
            box-shadow:0 14px 24px rgba(59,130,246,0.25);
        }

        .btn-submit:hover{
            transform:translateY(-2px);
        }

        .back-link{
            display:inline-block;
            margin-top:18px;
            text-decoration:none;
            color:#93c5fd;
            font-weight:700;
        }

        @media (max-width: 900px){
            .layout{
                flex-direction:column;
            }

            .sidebar{
                position:relative;
                width:100%;
                height:auto;
            }

            .main{
                margin-left:0;
                width:100%;
                padding:18px;
            }

            .topbar{
                flex-direction:column;
                align-items:flex-start;
            }

            .form-grid{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">T</div>
            <div class="brand-text">
                <h2>Tabungan App</h2>
                <p>Input transaksi</p>
            </div>
        </div>

        <a href="/dashboard">🏠 Dashboard</a>
        <a href="/laporan">📄 Laporan</a>
        <a href="/tambah-laporan" class="active">➕ Tambah Laporan</a>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>Tambah Laporan Tabungan</h1>
                <p>Tambahkan transaksi setor atau tarik dengan tampilan modern dan responsif</p>
            </div>

            <div class="user-area">
                <div class="user-badge">👤 {{ auth()->user()->name }}</div>
                <form method="POST" action="/logout">
                    @csrf
                    <button class="logout-btn" type="submit">Logout</button>
                </form>
            </div>
        </div>

        <div class="form-card">
            <h2>Form Transaksi</h2>
            <p>Tambahkan transaksi untuk Zaki atau Dea. Keduanya tetap bisa melihat tabungan bersama.</p>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    <ul style="padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li style="margin-bottom:6px;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="info-box">
                Pilih nama nasabah yang ingin ditambahkan transaksinya, lalu isi tanggal, jenis transaksi, dan nominal.
            </div>

            <form method="POST" action="/tambah-laporan">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label>Pilih Nasabah</label>
                        <select name="nasabah_id" required>
                            <option value="">-- Pilih Nasabah --</option>
                            @foreach($nasabahList as $nasabah)
                                <option value="{{ $nasabah->id }}">{{ $nasabah->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Transaksi</label>
                        <select name="jenis" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="setor">Setor</option>
                            <option value="tarik">Tarik</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nominal</label>
                        <input type="number" name="nominal" placeholder="Contoh: 100000" required>
                    </div>

                    <div class="form-group full">
                        <button type="submit" class="btn-submit">Simpan Laporan Sekarang</button>
                    </div>
                </div>
            </form>

            <a href="/laporan" class="back-link">← Kembali ke halaman laporan</a>
        </div>
    </main>
</div>
</body>
</html>