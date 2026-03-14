<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tabungan</title>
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
            box-shadow:0 12px 24px rgba(59,130,246,0.25);
        }

        .brand-text h2{
            color:#fff;
            font-size:20px;
        }

        .brand-text p{
            color:#94a3b8;
            font-size:12px;
        }

        .menu-title{
            color:#64748b;
            font-size:12px;
            text-transform:uppercase;
            letter-spacing:1px;
            margin:18px 10px 10px;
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
            font-size:30px;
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
            box-shadow:0 14px 24px rgba(239,68,68,0.22);
        }

        .hero{
            display:grid;
            grid-template-columns:1.4fr 1fr;
            gap:20px;
            margin-bottom:24px;
        }

        .hero-card,
        .saldo-card,
        .card,
        .panel{
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:26px;
            backdrop-filter:blur(18px);
            box-shadow:0 18px 40px rgba(0,0,0,0.20);
        }

        .hero-card{
            padding:28px;
            position:relative;
            overflow:hidden;
        }

        .hero-card::after{
            content:"";
            position:absolute;
            width:220px;
            height:220px;
            right:-60px;
            top:-60px;
            border-radius:50%;
            background:radial-gradient(circle, rgba(56,189,248,0.35), transparent 70%);
        }

        .hero-card h2{
            font-size:28px;
            color:#fff;
            margin-bottom:12px;
        }

        .hero-card p{
            color:#cbd5e1;
            line-height:1.8;
            max-width:650px;
        }

        .saldo-card{
            padding:28px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .saldo-card span{
            color:#94a3b8;
            font-size:14px;
            margin-bottom:10px;
        }

        .saldo-card h3{
            color:#fff;
            font-size:34px;
            line-height:1.3;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(4, 1fr);
            gap:20px;
            margin-bottom:24px;
        }

        .card{
            padding:22px;
            position:relative;
            overflow:hidden;
        }

        .card::before{
            content:"";
            position:absolute;
            inset:0;
            background:linear-gradient(135deg, rgba(255,255,255,0.05), transparent);
        }

        .card .label{
            color:#cbd5e1;
            font-size:14px;
            margin-bottom:10px;
        }

        .card .value{
            color:#fff;
            font-size:28px;
            font-weight:800;
            margin-bottom:8px;
            position:relative;
            z-index:2;
        }

        .card .mini{
            color:#94a3b8;
            font-size:13px;
            position:relative;
            z-index:2;
        }

        .blue{ border-left:4px solid #38bdf8; }
        .purple{ border-left:4px solid #8b5cf6; }
        .green{ border-left:4px solid #22c55e; }
        .orange{ border-left:4px solid #f59e0b; }

        .grid-2{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
            margin-bottom:24px;
        }

        .panel{
            padding:24px;
        }

        .panel h3{
            color:#fff;
            margin-bottom:18px;
            font-size:18px;
        }

        .quick-menu{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:14px;
        }

        .quick-menu a{
            text-decoration:none;
            color:#fff;
            background:linear-gradient(135deg, rgba(59,130,246,0.22), rgba(99,102,241,0.22));
            border:1px solid rgba(255,255,255,0.08);
            padding:18px;
            border-radius:18px;
            font-weight:700;
            transition:0.25s;
            text-align:center;
        }

        .quick-menu a:hover{
            transform:translateY(-2px);
        }

        .info-item{
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.06);
            padding:16px;
            border-radius:18px;
            margin-bottom:12px;
        }

        .info-item strong{
            display:block;
            color:#fff;
            margin-bottom:6px;
        }

        .info-item span{
            color:#94a3b8;
            font-size:14px;
        }

        .table-panel{
            padding:24px;
        }

        .table-wrap{
            overflow-x:auto;
            border-radius:18px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        thead th{
            background:rgba(15,23,42,0.7);
            color:#fff;
            padding:15px;
            text-align:center;
            font-size:14px;
        }

        tbody td{
            padding:14px;
            text-align:center;
            color:#e2e8f0;
            background:rgba(255,255,255,0.03);
            border-bottom:1px solid rgba(255,255,255,0.06);
        }

        tbody tr:hover td{
            background:rgba(255,255,255,0.06);
        }

        .badge-setor,
        .badge-tarik{
            display:inline-block;
            padding:6px 10px;
            border-radius:999px;
            font-size:12px;
            font-weight:700;
        }

        .badge-setor{
            background:rgba(34,197,94,0.18);
            color:#86efac;
        }

        .badge-tarik{
            background:rgba(239,68,68,0.18);
            color:#fca5a5;
        }

        @media (max-width: 1100px){
            .stats{
                grid-template-columns:repeat(2,1fr);
            }

            .hero,
            .grid-2{
                grid-template-columns:1fr;
            }
        }

        @media (max-width: 850px){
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
        }

        @media (max-width: 600px){
            .stats{
                grid-template-columns:1fr;
            }

            .quick-menu{
                grid-template-columns:1fr;
            }

            .hero-card h2{
                font-size:22px;
            }

            .saldo-card h3{
                font-size:28px;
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
                <p>Dashboard keluarga</p>
            </div>
        </div>

        <div class="menu-title">Menu Utama</div>
        <a href="/dashboard" class="active">🏠 Dashboard</a>
        <a href="/laporan">📄 Laporan</a>
        <a href="/tambah-laporan">➕ Tambah Laporan</a>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>Dashboard Modern</h1>
                <p>Selamat datang kembali, {{ auth()->user()->name }}</p>
            </div>

            <div class="user-area">
                <div class="user-badge">👤 {{ auth()->user()->name }}</div>
                <form method="POST" action="/logout">
                    @csrf
                    <button class="logout-btn" type="submit">Logout</button>
                </form>
            </div>
        </div>

        <section class="hero">
            <div class="hero-card">
                <h2>Kelola Tabungan Keluarga Lebih Mudah</h2>
                <p>
                    Pantau total transaksi, total tabungan, dan aktivitas terbaru
                    dalam satu dashboard yang modern, elegan, dan nyaman digunakan
                    dari laptop maupun HP.
                </p>
            </div>

            <div class="saldo-card">
                <span>Saldo Keluarga Saat Ini</span>
                <h3>Rp {{ number_format($saldoKeluarga, 0, ',', '.') }}</h3>
            </div>
        </section>

        <section class="stats">
            <div class="card blue">
                <div class="label">Total Nasabah</div>
                <div class="value">{{ $totalNasabah }}</div>
                <div class="mini">Jumlah anggota tabungan</div>
            </div>

            <div class="card purple">
                <div class="label">Total Transaksi</div>
                <div class="value">{{ $totalTransaksi }}</div>
                <div class="mini">Transaksi tersimpan</div>
            </div>

            <div class="card green">
                <div class="label">Total Setor</div>
                <div class="value">Rp {{ number_format($totalSetor, 0, ',', '.') }}</div>
                <div class="mini">Akumulasi pemasukan</div>
            </div>

            <div class="card orange">
                <div class="label">Total Tarik</div>
                <div class="value">Rp {{ number_format($totalTarik, 0, ',', '.') }}</div>
                <div class="mini">Akumulasi pengeluaran</div>
            </div>
        </section>

        <section class="grid-2">
            <div class="panel">
                <h3>Menu Cepat</h3>
                <div class="quick-menu">
                    <a href="/dashboard">Dashboard</a>
                    <a href="/laporan">Laporan</a>
                    <a href="/tambah-laporan">Tambah Laporan</a>
                    <a href="/laporan">Lihat Data</a>
                </div>
            </div>

            <div class="panel">
                <h3>Ringkasan Sistem</h3>
                <div class="info-item">
                    <strong>User Aktif</strong>
                    <span>{{ auth()->user()->name }}</span>
                </div>
                <div class="info-item">
                    <strong>Status Aplikasi</strong>
                    <span>Berjalan normal dan siap digunakan</span>
                </div>
                <div class="info-item">
                    <strong>Mode Dashboard</strong>
                    <span>Modern glassmorphism interface</span>
                </div>
            </div>
        </section>

        <section class="panel table-panel">
            <h3>5 Transaksi Terbaru</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Setor</th>
                            <th>Tarik</th>
                            <th>Saldo</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiTerbaru as $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>Rp {{ number_format($item->setor, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->tarik, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->saldo, 0, ',', '.') }}</td>
                            <td>
                                @if($item->setor > 0)
                                    <span class="badge-setor">Setor</span>
                                @else
                                    <span class="badge-tarik">Tarik</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>