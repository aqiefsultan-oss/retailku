<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    // 1. Tampilkan Daftar Produk
    public function index()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        $produk = DB::table('produk')->orderBy('id_produk', 'desc')->get();
        return view('produk.index', compact('produk'));
    }

    // 2. Form Tambah Produk
    public function create()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        return view('produk.create');
    }

    // 3. Simpan Produk Baru
    public function store(Request $request)
    {
        $request->validate([
            'sku' => 'required|unique:produk,sku',
            'nama' => 'required',
            'harga_ref' => 'required|numeric',
            'harga_franchise' => 'required|numeric',
            'harga_beli' => 'required|numeric',
            'stok_minimum' => 'required|integer',
        ]);

        DB::table('produk')->insert([
            'sku' => $request->sku,
            'nama' => $request->nama,
            'harga_ref' => $request->harga_ref,
            'harga_franchise' => $request->harga_franchise,
            'harga_beli' => $request->harga_beli,
            'stok_minimum' => $request->stok_minimum,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    // 4. Hapus Produk
    public function destroy($id)
    {
        DB::table('produk')->where('id_produk', $id)->delete();
        return redirect('/produk')->with('success', 'Produk berhasil dihapus!');
    }
}