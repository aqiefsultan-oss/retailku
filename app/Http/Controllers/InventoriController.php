<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoriController extends Controller
{
    // Tampilkan Daftar Stok & Riwayat Mutasi
    public function index()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        $idLokasi = session('id_lokasi');

        // Data stok produk di lokasi saat ini
        $stok = DB::table('produk')
            ->leftJoin('stok', function($join) use ($idLokasi) {
                $join->on('produk.id_produk', '=', 'stok.id_produk')
                     ->where('stok.id_lokasi', '=', $idLokasi);
            })
            ->select('produk.*', DB::raw('COALESCE(stok.jumlah, 0) as jumlah_stok'))
            ->orderBy('produk.nama', 'asc')
            ->get();

        // Riwayat 10 mutasi stok terakhir
        $mutasi = DB::table('mutasi_stok')
            ->join('produk', 'mutasi_stok.id_produk', '=', 'produk.id_produk')
            ->where('mutasi_stok.id_lokasi', $idLokasi)
            ->select('mutasi_stok.*', 'produk.nama as nama_produk', 'produk.sku')
            ->orderBy('mutasi_stok.id_mutasi', 'desc')
            ->take(10)
            ->get();

        return view('inventori.index', compact('stok', 'mutasi'));
    }

    // Proses Penyesuaian Stok / Restok Manual
    public function adjust(Request $request)
    {
        $request->validate([
            'id_produk' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'jenis' => 'required', // Masuk / Keluar
            'alasan' => 'nullable',
        ]);

        $idPengguna = session('id_pengguna');
        $idLokasi = session('id_lokasi');
        $jumlahAdjustment = (int) $request->jumlah;

        DB::transaction(function () use ($request, $idPengguna, $idLokasi, $jumlahAdjustment) {
            $cekStok = DB::table('stok')
                ->where('id_produk', $request->id_produk)
                ->where('id_lokasi', $idLokasi)
                ->first();

            if ($cekStok) {
                if ($request->jenis == 'Masuk') {
                    DB::table('stok')
                        ->where('id_produk', $request->id_produk)
                        ->where('id_lokasi', $idLokasi)
                        ->increment('jumlah', $jumlahAdjustment);
                } else {
                    DB::table('stok')
                        ->where('id_produk', $request->id_produk)
                        ->where('id_lokasi', $idLokasi)
                        ->decrement('jumlah', $jumlahAdjustment);
                }
            } else {
                DB::table('stok')->insert([
                    'id_produk' => $request->id_produk,
                    'id_lokasi' => $idLokasi,
                    'jumlah' => ($request->jenis == 'Masuk' ? $jumlahAdjustment : -$jumlahAdjustment),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Catat mutasi stok
            DB::table('mutasi_stok')->insert([
                'id_produk' => $request->id_produk,
                'id_lokasi' => $idLokasi,
                'jumlah' => ($request->jenis == 'Masuk' ? $jumlahAdjustment : -$jumlahAdjustment),
                'jenis' => $request->jenis,
                'ref_tipe' => 'Penyesuaian Manual (' . ($request->alasan ?? 'Restok/Stok Opname') . ')',
                'id_pengguna' => $idPengguna,
                'waktu' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect('/inventori')->with('success', 'Penyesuaian stok berhasil diperbarui!');
    }
}