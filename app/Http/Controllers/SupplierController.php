<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        $supplier = DB::table('supplier')->orderBy('id_supplier', 'desc')->get();
        return view('supplier.index', compact('supplier'));
    }

    public function create()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kontak' => 'nullable',
            'alamat' => 'nullable',
        ]);

        DB::table('supplier')->insert([
            'nama' => $request->nama,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/supplier')->with('success', 'Data supplier berhasil disimpan!');
    }

    public function destroy($id)
    {
        DB::table('supplier')->where('id_supplier', $id)->delete();
        return redirect('/supplier')->with('success', 'Data supplier berhasil dihapus!');
    }
}