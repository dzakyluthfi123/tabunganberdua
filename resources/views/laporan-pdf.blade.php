<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tabungan Keluarga</title>
    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }

        h2, h3, p{
            text-align: center;
            margin: 0 0 10px 0;
        }

        .section{
            margin-top: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td{
            border: 1px solid #333;
        }

        th, td{
            padding: 8px;
            text-align: center;
        }

        th{
            background: #e5e7eb;
        }

        .summary-box{
            margin-bottom: 10px;
            padding: 8px;
            border: 1px solid #333;
        }
    </style>
</head>
<body>
    <h2>Laporan Tabungan Keluarga</h2>
    <p>Tanggal Cetak: {{ $waktuCetak }}</p>

    <div class="section">
        <h3>Ringkasan Per Orang</h3>
        @foreach($ringkasan as $item)
            <div class="summary-box">
                <strong>{{ $item->nama }}</strong><br>
                Total Setor: Rp {{ number_format($item->total_setor, 0, ',', '.') }}<br>
                Total Tarik: Rp {{ number_format($item->total_tarik, 0, ',', '.') }}<br>
                Saldo Akhir: Rp {{ number_format($item->saldo_akhir, 0, ',', '.') }}
            </div>
        @endforeach
    </div>

    <div class="section">
        <h3>Ringkasan Keluarga</h3>
        <table>
            <tr>
                <th>Total Setor</th>
                <th>Total Tarik</th>
                <th>Saldo Akhir</th>
            </tr>
            <tr>
                <td>Rp {{ number_format($ringkasan->sum('total_setor'), 0, ',', '.') }}</td>
                <td>Rp {{ number_format($ringkasan->sum('total_tarik'), 0, ',', '.') }}</td>
                <td>Rp {{ number_format($ringkasan->sum('saldo_akhir'), 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>Detail Transaksi</h3>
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
                @foreach($data as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>Rp {{ number_format($item->setor, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->tarik, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->saldo, 0, ',', '.') }}</td>
                    <td>{{ $item->setor > 0 ? 'Setor' : 'Tarik' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>