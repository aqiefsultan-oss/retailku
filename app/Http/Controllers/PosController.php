<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    // Tampilkan Halaman POS Kasir
    public function index()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        $idPengguna = session('id_pengguna');
        $idLokasi = session('id_lokasi');

        // Cek apakah kasir sedang memiliki shift aktif (belum ditutup)
        $shiftAktif = DB::table('shift')
            ->where('id_pengguna', $idPengguna)
            ->whereNull('waktu_tutup')
            ->orderBy('id_shift', 'desc')
            ->first();

        // Ambil data produk beserta stok di lokasi pengguna saat ini
        $produk = DB::table('produk')
            ->leftJoin('stok', function($join) use ($idLokasi) {
                $join->on('produk.id_produk', '=', 'stok.id_produk')
                     ->where('stok.id_lokasi', '=', $idLokasi);
            })
            ->select('produk.*', DB::raw('COALESCE(stok.jumlah, 0) as sisa_stok'))
            ->get();

        return view('pos.index', compact('shiftAktif', 'produk'));
    }

    // Buka Shift Kasir Baru
    public function bukaShift(Request $request)
    {
        $request->validate([
            'kas_awal' => 'required|numeric|min:0',
        ]);

        DB::table('shift')->insert([
            'id_pengguna' => session('id_pengguna'),
            'id_lokasi' => session('id_lokasi'),
            'waktu_buka' => now(),
            'kas_awal' => $request->kas_awal,
            'kas_akhir' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/pos')->with('success', 'Shift kasir berhasil dibuka!');
    }

    // Tutup Shift Kasir
    public function tutupShift(Request $request)
    {
        $request->validate([
            'kas_akhir' => 'required|numeric|min:0',
        ]);

        DB::table('shift')
            ->where('id_shift', $request->id_shift)
            ->update([
                'waktu_tutup' => now(),
                'kas_akhir' => $request->kas_akhir,
                'updated_at' => now(),
            ]);

        return redirect('/pos')->with('success', 'Shift kasir berhasil ditutup!');
    }

    // Memproses Transaksi Penjualan / Checkout
    public function bayar(Request $request)
    {
        $request->validate([
            'items' => 'required|json',
            'metode_bayar' => 'required',
            'total' => 'required|numeric',
        ]);

        $items = json_decode($request->items, true);

        if (empty($items)) {
            return back()->withErrors(['items' => 'Keranjang belanja kosong!']);
        }

        $idPengguna = session('id_pengguna');
        $idLokasi = session('id_lokasi');

        $shiftAktif = DB::table('shift')
            ->where('id_pengguna', $idPengguna)
            ->whereNull('waktu_tutup')
            ->orderBy('id_shift', 'desc')
            ->first();

        if (!$shiftAktif) {
            return back()->withErrors(['shift' => 'Anda harus membuka shift terlebih dahulu!']);
        }

        DB::transaction(function () use ($request, $items, $idPengguna, $idLokasi, $shiftAktif) {
            $noTransaksi = 'TRX-' . date('YmdHis') . '-' . rand(10, 99);

            // 1. Simpan Transaksi Utama
            $idPenjualan = DB::table('penjualan')->insertGetId([
                'no_transaksi' => $noTransaksi,
                'id_shift' => $shiftAktif->id_shift,
                'id_pengguna' => $idPengguna,
                'id_lokasi' => $idLokasi,
                'waktu' => now(),
                'metode_bayar' => $request->metode_bayar,
                'diskon' => $request->diskon ?? 0,
                'total' => $request->total,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2. Simpan Detail Item Penjualan & Potong Stok
            foreach ($items as $item) {
                DB::table('item_penjualan')->insert([
                    'id_penjualan' => $idPenjualan,
                    'id_produk' => $item['id_produk'],
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Kurangi stok di lokasi
                DB::table('stok')
                    ->where('id_produk', $item['id_produk'])
                    ->where('id_lokasi', $idLokasi)
                    ->decrement('jumlah', $item['qty']);

                // Catat mutasi stok
                DB::table('mutasi_stok')->insert([
                    'id_produk' => $item['id_produk'],
                    'id_lokasi' => $idLokasi,
                    'jumlah' => -$item['qty'],
                    'jenis' => 'Keluar',
                    'ref_tipe' => 'Penjualan',
                    'ref_id' => $idPenjualan,
                    'id_pengguna' => $idPengguna,
                    'waktu' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect('/pos')->with('success', 'Transaksi berhasil diproses!');
    }
}