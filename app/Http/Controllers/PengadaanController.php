<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    // 1. Tampilkan Daftar Purchase Order (PO)
    public function index()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        $idLokasi = session('id_lokasi');

        $po = DB::table('po')
            ->join('supplier', 'po.id_supplier', '=', 'supplier.id_supplier')
            ->where('po.id_lokasi', $idLokasi)
            ->select('po.*', 'supplier.nama as nama_supplier')
            ->orderBy('po.id_po', 'desc')
            ->get();

        return view('pengadaan.index', compact('po'));
    }

    // 2. Form Tambah PO Baru
    public function create()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        $supplier = DB::table('supplier')->orderBy('nama', 'asc')->get();
        $produk = DB::table('produk')->orderBy('nama', 'asc')->get();

        return view('pengadaan.create', compact('supplier', 'produk'));
    }

    // 3. Simpan PO Baru
    public function store(Request $request)
    {
        $request->validate([
            'id_supplier' => 'required',
            'id_produk' => 'required',
            'qty' => 'required|numeric|min:1',
            'harga_beli' => 'required|numeric|min:0',
        ]);

        $idPengguna = session('id_pengguna');
        $idLokasi = session('id_lokasi');
        $total = $request->qty * $request->harga_beli;
        $noPo = 'PO-' . date('YmdHis');

        DB::transaction(function () use ($request, $idPengguna, $idLokasi, $total, $noPo) {
            $idPo = DB::table('po')->insertGetId([
                'no_po'       => $noPo,
                'id_supplier' => $request->id_supplier,
                'id_lokasi'   => $idLokasi ?? 1,
                'id_pembuat'  => session('id_pengguna') ?? 1,
                'tanggal'     => now(),
                'status'      => 'Pending',
                'total'       => $total,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            DB::table('item_po')->insert([
                'id_po' => $idPo,
                'id_produk' => $request->id_produk,
                'qty' => $request->qty,
                'harga_beli' => $request->harga_beli,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect('/pengadaan')->with('success', 'Purchase Order berhasil dibuat dengan status Pending!');
    }

    // 4. Proses Penerimaan Barang (Update Stok Otomatis)
    public function terima($id)
    {
        $idPengguna = session('id_pengguna');
        $idLokasi = session('id_lokasi');

        $po = DB::table('po')->where('id_po', $id)->first();
        if (!$po || $po->status == 'Diterima') {
            return back()->withErrors(['po' => 'PO tidak ditemukan atau sudah diterima.']);
        }

        $items = DB::table('item_po')->where('id_po', $id)->get();

        DB::transaction(function () use ($id, $items, $idLokasi, $idPengguna) {
            // Update status PO
            DB::table('po')->where('id_po', $id)->update([
                'status' => 'Diterima',
                'updated_at' => now(),
            ]);

            // Tambahkan stok dan catat mutasi
            foreach ($items as $item) {
                $cekStok = DB::table('stok')
                    ->where('id_produk', $item->id_produk)
                    ->where('id_lokasi', $idLokasi)
                    ->first();

                if ($cekStok) {
                    DB::table('stok')
                        ->where('id_produk', $item->id_produk)
                        ->where('id_lokasi', $idLokasi)
                        ->increment('jumlah', $item->qty);
                } else {
                    DB::table('stok')->insert([
                        'id_produk' => $item->id_produk,
                        'id_lokasi' => $idLokasi,
                        'jumlah' => $item->qty,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Catat mutasi stok
                DB::table('mutasi_stok')->insert([
                    'id_produk' => $item->id_produk,
                    'id_lokasi' => $idLokasi,
                    'jumlah' => $item->qty,
                    'jenis' => 'Masuk',
                    'ref_tipe' => 'Pengadaan PO',
                    'ref_id' => $id,
                    'id_pengguna' => $idPengguna,
                    'waktu' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect('/pengadaan')->with('success', 'Barang berhasil diterima dan stok otomatis bertambah!');
    }
}