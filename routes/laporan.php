<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/laporan', function () {
    $data = DB::table('tabungan')
        ->join('nasabah', 'tabungan.nasabah_id', '=', 'nasabah.id')
        ->select(
            'nasabah.id as nasabah_id',
            'nasabah.nama',
            'tabungan.tanggal',
            'tabungan.setor',
            'tabungan.tarik',
            'tabungan.saldo'
        )
        ->orderBy('nasabah.id')
        ->orderBy('tabungan.tanggal')
        ->get();

    $ringkasan = DB::table('tabungan')
        ->join('nasabah', 'tabungan.nasabah_id', '=', 'nasabah.id')
        ->select(
            'nasabah.nama',
            DB::raw('SUM(tabungan.setor) as total_setor'),
            DB::raw('SUM(tabungan.tarik) as total_tarik'),
            DB::raw('MAX(tabungan.saldo) as saldo_akhir')
        )
        ->groupBy('nasabah.nama')
        ->get();

    return view('laporan', compact('data', 'ringkasan'));
});
