<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeuanganController extends Controller
{
    public function index()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        $idLokasi = session('id_lokasi');

        // 1. Total Pendapatan Penjualan (POS)
        $totalPendapatan = DB::table('penjualan')
            ->where('id_lokasi', $idLokasi)
            ->sum('total');

        // 2. Total Pengeluaran Pengadaan (PO yang Diterima)
        $totalPengeluaran = DB::table('po')
            ->where('id_lokasi', $idLokasi)
            ->where('status', 'Diterima')
            ->sum('total');

        // 3. Estimasi Laba Kotor
        $labaKotor = $totalPendapatan - $totalPengeluaran;

        // 4. Riwayat Penjualan Terbaru
        $penjualanTerbaru = DB::table('penjualan')
            ->join('pengguna', 'penjualan.id_pengguna', '=', 'pengguna.id_pengguna')
            ->where('penjualan.id_lokasi', $idLokasi)
            ->select('penjualan.*', 'pengguna.nama as nama_kasir')
            ->orderBy('penjualan.id_penjualan', 'desc')
            ->take(10)
            ->get();

        return view('keuangan.index', compact('totalPendapatan', 'totalPengeluaran', 'labaKotor', 'penjualanTerbaru'));
    }
}