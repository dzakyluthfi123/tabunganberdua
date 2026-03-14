<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'name' => ['required'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/dashboard');
    }

    return back()->with('error', 'Nama atau password salah');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        $totalNasabah = DB::table('nasabah')->count();
        $totalTransaksi = DB::table('tabungan')->count();
        $totalSetor = DB::table('tabungan')->sum('setor');
        $totalTarik = DB::table('tabungan')->sum('tarik');

        $saldoKeluarga = DB::table('tabungan as t1')
            ->join(
                DB::raw('(SELECT nasabah_id, MAX(id) as last_id FROM tabungan GROUP BY nasabah_id) as t2'),
                't1.id',
                '=',
                't2.last_id'
            )
            ->sum('t1.saldo');

        $saldoKeluarga = $saldoKeluarga ?? 0;

        $transaksiTerbaru = DB::table('tabungan')
            ->join('nasabah', 'tabungan.nasabah_id', '=', 'nasabah.id')
            ->select(
                'tabungan.id',
                'nasabah.nama',
                'tabungan.tanggal',
                'tabungan.setor',
                'tabungan.tarik',
                'tabungan.saldo'
            )
            ->orderBy('tabungan.id', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalNasabah',
            'totalTransaksi',
            'totalSetor',
            'totalTarik',
            'saldoKeluarga',
            'transaksiTerbaru'
        ));
    });

    Route::get('/laporan', function () {
        $data = DB::table('tabungan')
            ->join('nasabah', 'tabungan.nasabah_id', '=', 'nasabah.id')
            ->select(
                'tabungan.id',
                'tabungan.nasabah_id',
                'nasabah.nama',
                'tabungan.tanggal',
                'tabungan.setor',
                'tabungan.tarik',
                'tabungan.saldo'
            )
            ->orderBy('tabungan.id', 'desc')
            ->get();

        $ringkasan = DB::table('tabungan')
            ->join('nasabah', 'tabungan.nasabah_id', '=', 'nasabah.id')
            ->select(
                'nasabah.id',
                'nasabah.nama',
                DB::raw('SUM(tabungan.setor) as total_setor'),
                DB::raw('SUM(tabungan.tarik) as total_tarik'),
                DB::raw('MAX(tabungan.id) as last_tabungan_id')
            )
            ->groupBy('nasabah.id', 'nasabah.nama')
            ->get()
            ->map(function ($item) {
                $saldoAkhir = DB::table('tabungan')
                    ->where('id', $item->last_tabungan_id)
                    ->value('saldo');

                $item->saldo_akhir = $saldoAkhir ?? 0;
                return $item;
            });

        $waktuCetak = Carbon::now('Asia/Jakarta')->format('d-m-Y H:i') . ' WIB';

        return view('laporan', compact('data', 'ringkasan', 'waktuCetak'));
    });

    Route::get('/laporan/pdf', function () {
        $data = DB::table('tabungan')
            ->join('nasabah', 'tabungan.nasabah_id', '=', 'nasabah.id')
            ->select(
                'tabungan.id',
                'tabungan.nasabah_id',
                'nasabah.nama',
                'tabungan.tanggal',
                'tabungan.setor',
                'tabungan.tarik',
                'tabungan.saldo'
            )
            ->orderBy('tabungan.id', 'desc')
            ->get();

        $ringkasan = DB::table('tabungan')
            ->join('nasabah', 'tabungan.nasabah_id', '=', 'nasabah.id')
            ->select(
                'nasabah.id',
                'nasabah.nama',
                DB::raw('SUM(tabungan.setor) as total_setor'),
                DB::raw('SUM(tabungan.tarik) as total_tarik'),
                DB::raw('MAX(tabungan.id) as last_tabungan_id')
            )
            ->groupBy('nasabah.id', 'nasabah.nama')
            ->get()
            ->map(function ($item) {
                $saldoAkhir = DB::table('tabungan')
                    ->where('id', $item->last_tabungan_id)
                    ->value('saldo');

                $item->saldo_akhir = $saldoAkhir ?? 0;
                return $item;
            });

        $waktuCetak = Carbon::now('Asia/Jakarta')->format('d-m-Y H:i') . ' WIB';

        $pdf = Pdf::loadView('laporan-pdf', compact('data', 'ringkasan', 'waktuCetak'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-tabungan-keluarga.pdf');
    });

    Route::get('/tambah-laporan', function () {
        $nasabahList = DB::table('nasabah')->orderBy('nama')->get();
        return view('tambah-laporan', compact('nasabahList'));
    });

    Route::post('/tambah-laporan', function (Request $request) {
        $request->validate([
            'nasabah_id' => 'required|exists:nasabah,id',
            'tanggal' => 'required|date',
            'jenis' => 'required|in:setor,tarik',
            'nominal' => 'required|numeric|min:1',
        ]);

        $nasabah = DB::table('nasabah')->where('id', $request->nasabah_id)->first();

        if (!$nasabah) {
            return back()->with('error', 'Nasabah tidak ditemukan.');
        }

        $saldoTerakhir = DB::table('tabungan')
            ->where('nasabah_id', $nasabah->id)
            ->orderBy('id', 'desc')
            ->value('saldo');

        $saldoTerakhir = $saldoTerakhir ?? 0;
        $nominal = (int) $request->nominal;

        if ($request->jenis === 'setor') {
            $setor = $nominal;
            $tarik = 0;
            $saldoBaru = $saldoTerakhir + $nominal;
        } else {
            if ($nominal > $saldoTerakhir) {
                return back()->with('error', 'Saldo tidak cukup untuk penarikan.');
            }

            $setor = 0;
            $tarik = $nominal;
            $saldoBaru = $saldoTerakhir - $nominal;
        }

        DB::table('tabungan')->insert([
            'nasabah_id' => $nasabah->id,
            'tanggal' => $request->tanggal,
            'setor' => $setor,
            'tarik' => $tarik,
            'saldo' => $saldoBaru,
        ]);

        hitungUlangSaldoNasabah($nasabah->id);

        return redirect('/laporan')->with('success', 'Laporan tabungan berhasil ditambahkan.');
    });

    Route::get('/laporan/{id}/edit', function ($id) {
        $laporan = DB::table('tabungan')
            ->join('nasabah', 'tabungan.nasabah_id', '=', 'nasabah.id')
            ->select(
                'tabungan.id',
                'tabungan.nasabah_id',
                'nasabah.nama',
                'tabungan.tanggal',
                'tabungan.setor',
                'tabungan.tarik',
                'tabungan.saldo'
            )
            ->where('tabungan.id', $id)
            ->first();

        if (!$laporan) {
            return redirect('/laporan')->with('error', 'Data transaksi tidak ditemukan.');
        }

        $nasabahList = DB::table('nasabah')->orderBy('nama')->get();

        return view('edit-laporan', compact('laporan', 'nasabahList'));
    });

    Route::post('/laporan/{id}/edit', function (Request $request, $id) {
        $request->validate([
            'nasabah_id' => 'required|exists:nasabah,id',
            'tanggal' => 'required|date',
            'jenis' => 'required|in:setor,tarik',
            'nominal' => 'required|numeric|min:1',
        ]);

        $laporan = DB::table('tabungan')->where('id', $id)->first();

        if (!$laporan) {
            return redirect('/laporan')->with('error', 'Data transaksi tidak ditemukan.');
        }

        $nasabahBaruId = (int) $request->nasabah_id;
        $nasabahLamaId = (int) $laporan->nasabah_id;
        $nominal = (int) $request->nominal;

        if ($request->jenis === 'setor') {
            $setor = $nominal;
            $tarik = 0;
        } else {
            $setor = 0;
            $tarik = $nominal;
        }

        DB::table('tabungan')
            ->where('id', $id)
            ->update([
                'nasabah_id' => $nasabahBaruId,
                'tanggal' => $request->tanggal,
                'setor' => $setor,
                'tarik' => $tarik,
                'saldo' => 0,
            ]);

        hitungUlangSaldoNasabah($nasabahLamaId);
        hitungUlangSaldoNasabah($nasabahBaruId);

        return redirect('/laporan')->with('success', 'Transaksi berhasil diperbarui.');
    });

    Route::post('/laporan/{id}/hapus', function ($id) {
        $laporan = DB::table('tabungan')->where('id', $id)->first();

        if (!$laporan) {
            return redirect('/laporan')->with('error', 'Data transaksi tidak ditemukan.');
        }

        $nasabahId = $laporan->nasabah_id;

        DB::table('tabungan')->where('id', $id)->delete();

        hitungUlangSaldoNasabah($nasabahId);

        return redirect('/laporan')->with('success', 'Transaksi berhasil dihapus.');
    });
});

function hitungUlangSaldoNasabah($nasabahId)
{
    $transaksi = DB::table('tabungan')
        ->where('nasabah_id', $nasabahId)
        ->orderBy('tanggal')
        ->orderBy('id')
        ->get();

    $saldo = 0;

    foreach ($transaksi as $item) {
        $saldo += (int) $item->setor;
        $saldo -= (int) $item->tarik;

        DB::table('tabungan')
            ->where('id', $item->id)
            ->update([
                'saldo' => $saldo
            ]);
    }
}