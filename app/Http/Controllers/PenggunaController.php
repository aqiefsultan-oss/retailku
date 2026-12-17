<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    // 1. Tampilkan Daftar Pengguna
    public function index()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        $pengguna = DB::table('pengguna')
            ->join('lokasi', 'pengguna.id_lokasi', '=', 'lokasi.id_lokasi')
            ->select('pengguna.*', 'lokasi.nama as nama_lokasi')
            ->orderBy('pengguna.id_pengguna', 'desc')
            ->get();

        return view('pengguna.index', compact('pengguna'));
    }

    // 2. Form Tambah Pengguna Baru
    public function create()
    {
        if (!session()->has('id_pengguna')) {
            return redirect('/login');
        }

        $lokasi = DB::table('lokasi')->orderBy('nama', 'asc')->get();
        return view('pengguna.create', compact('lokasi'));
    }

    // 3. Simpan Akun Pengguna Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:pengguna,username',
            'password' => 'required|min:6',
            'peran' => 'required',
            'id_lokasi' => 'required',
        ]);

        DB::table('pengguna')->insert([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'peran' => $request->peran,
            'id_lokasi' => $request->id_lokasi,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/pengguna')->with('success', 'Akun pengguna berhasil ditambahkan!');
    }

    // 4. Hapus Akun Pengguna
    public function destroy($id)
    {
        if ($id == session('id_pengguna')) {
            return back()->withErrors(['pengguna' => 'Anda tidak dapat menghapus akun yang sedang Anda gunakan!']);
        }

        DB::table('pengguna')->where('id_pengguna', $id)->delete();
        return redirect('/pengguna')->with('success', 'Akun pengguna berhasil dihapus!');
    }
}