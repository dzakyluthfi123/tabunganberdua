<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Tabungan</title>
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

        .alert-success{
            background:rgba(34,197,94,0.15);
            color:#bbf7d0;
            border:1px solid rgba(34,197,94,0.30);
            border-radius:16px;
            padding:14px 16px;
            margin-bottom:16px;
        }

        .alert-error{
            background:rgba(239,68,68,0.15);
            color:#fecaca;
            border:1px solid rgba(239,68,68,0.30);
            border-radius:16px;
            padding:14px 16px;
            margin-bottom:16px;
        }

        .summary-grid{
            display:grid;
            grid-template-columns:repeat(2, 1fr);
            gap:20px;
            margin-bottom:24px;
        }

        .panel{
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:26px;
            backdrop-filter:blur(18px);
            box-shadow:0 18px 40px rgba(0,0,0,0.20);
            padding:24px;
        }

        .panel h3{
            color:#fff;
            margin-bottom:18px;
            font-size:18px;
        }

        .summary-card{
            padding:18px;
            border-radius:18px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.06);
            margin-bottom:14px;
        }

        .summary-card:last-child{
            margin-bottom:0;
        }

        .summary-card h4{
            color:#fff;
            margin-bottom:10px;
        }

        .summary-card p{
            color:#cbd5e1;
            margin-bottom:6px;
            line-height:1.7;
        }

        .cetak-info{
            margin-top:10px;
            color:#94a3b8;
            font-size:13px;
        }

        .actions{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
            margin-bottom:20px;
        }

        .actions-right{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .btn-add,
        .btn-print,
        .btn-pdf{
            text-decoration:none;
            color:#fff;
            padding:12px 18px;
            border-radius:14px;
            font-weight:700;
            border:none;
            cursor:pointer;
        }

        .btn-add{
            background:linear-gradient(135deg, #3b82f6, #8b5cf6);
            box-shadow:0 14px 24px rgba(59,130,246,0.25);
        }

        .btn-print{
            background:linear-gradient(135deg, #10b981, #059669);
        }

        .btn-pdf{
            background:linear-gradient(135deg, #f59e0b, #f97316);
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

        .btn-edit{
            display:inline-block;
            text-decoration:none;
            padding:8px 12px;
            border-radius:10px;
            background:linear-gradient(135deg, #f59e0b, #f97316);
            color:#fff;
            font-size:12px;
            font-weight:700;
            margin-right:6px;
        }

        .btn-delete{
            border:none;
            padding:8px 12px;
            border-radius:10px;
            background:linear-gradient(135deg, #ef4444, #dc2626);
            color:#fff;
            font-size:12px;
            font-weight:700;
            cursor:pointer;
        }

        .action-inline{
            display:inline;
        }

        @media print{
            .sidebar,
            .topbar,
            .actions,
            .logout-btn,
            .btn-edit,
            .btn-delete{
                display:none !important;
            }

            body{
                background:#fff !important;
                color:#000 !important;
            }

            .main{
                margin-left:0 !important;
                width:100% !important;
                padding:0 !important;
            }

            .panel,
            .summary-card{
                background:#fff !important;
                color:#000 !important;
                box-shadow:none !important;
                border:1px solid #ccc !important;
            }

            .summary-card p,
            .cetak-info{
                color:#000 !important;
            }

            table thead th{
                background:#eee !important;
                color:#000 !important;
            }

            tbody td{
                background:#fff !important;
                color:#000 !important;
                border-bottom:1px solid #ccc !important;
            }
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

            .summary-grid{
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
                <p>Laporan keluarga</p>
            </div>
        </div>

        <a href="/dashboard">🏠 Dashboard</a>
        <a href="/laporan" class="active">📄 Laporan</a>
        <a href="/tambah-laporan">➕ Tambah Laporan</a>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>Laporan Tabungan</h1>
                <p>Ringkasan dan detail seluruh transaksi tabungan keluarga</p>
            </div>

            <div class="user-area">
                <div class="user-badge">👤 {{ auth()->user()->name }}</div>
                <form method="POST" action="/logout">
                    @csrf
                    <button class="logout-btn" type="submit">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <div class="actions">
            <a href="/tambah-laporan" class="btn-add">+ Tambah Laporan</a>

            <div class="actions-right">
                <button onclick="window.print()" class="btn-print">Print</button>
                <a href="/laporan/pdf" class="btn-pdf">Download PDF</a>
            </div>
        </div>

        <section class="summary-grid">
            <div class="panel">
                <h3>Ringkasan Per Orang</h3>
                @foreach($ringkasan as $item)
                    <div class="summary-card">
                        <h4>{{ $item->nama }}</h4>
                        <p>Total Setor: <b>Rp {{ number_format($item->total_setor, 0, ',', '.') }}</b></p>
                        <p>Total Tarik: <b>Rp {{ number_format($item->total_tarik, 0, ',', '.') }}</b></p>
                        <p>Saldo Akhir: <b>Rp {{ number_format($item->saldo_akhir, 0, ',', '.') }}</b></p>
                    </div>
                @endforeach
            </div>

            <div class="panel">
                <h3>Ringkasan Keluarga</h3>
                <div class="summary-card">
                    <h4>Total Keluarga</h4>
                    <p>Total Setor: <b>Rp {{ number_format($ringkasan->sum('total_setor'), 0, ',', '.') }}</b></p>
                    <p>Total Tarik: <b>Rp {{ number_format($ringkasan->sum('total_tarik'), 0, ',', '.') }}</b></p>
                    <p>Saldo Akhir: <b>Rp {{ number_format($ringkasan->sum('saldo_akhir'), 0, ',', '.') }}</b></p>
                </div>
                <div class="cetak-info">
                    Tanggal Cetak: {{ $waktuCetak }}
                </div>
            </div>
        </section>

        <section class="panel">
            <h3>Detail Transaksi</h3>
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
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
                            <td>
                                <a href="/laporan/{{ $item->id }}/edit" class="btn-edit">Edit</a>

                                <form action="/laporan/{{ $item->id }}/hapus" method="POST" class="action-inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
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