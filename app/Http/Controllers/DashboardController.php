<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Proteksi Sesi Login
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        $idLokasi = session('id_lokasi');

        // 1. Total Penjualan Hari Ini
        $totalPenjualan = DB::table('penjualan')
            ->where('id_lokasi', $idLokasi)
            ->whereDate('waktu', today())
            ->sum('total');

        // 2. Total Transaksi Hari Ini
        $totalTransaksi = DB::table('penjualan')
            ->where('id_lokasi', $idLokasi)
            ->whereDate('waktu', today())
            ->count();

        // 3. Jumlah Produk Stok Kritis (Stok <= Stok Minimum)
        $stokKritis = DB::table('stok')
            ->join('produk', 'stok.id_produk', '=', 'produk.id_produk')
            ->where('stok.id_lokasi', $idLokasi)
            ->whereColumn('stok.jumlah', '<=', 'produk.stok_minimum')
            ->count();

        // 4. Total Lokasi Usaha
        $totalLokasi = DB::table('lokasi')->count();

        return view('dashboard', compact('totalPenjualan', 'totalTransaksi', 'stokKritis', 'totalLokasi'));
    }
}