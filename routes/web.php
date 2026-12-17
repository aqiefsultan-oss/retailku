<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\InventoriController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\PenggunaController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

// Rute Autentikasi Login & Logout (Tanpa Proteksi)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// 1. Akses untuk Semua Peran Terautentikasi (Admin, Manager, Kasir)
Route::middleware([CheckRole::class . ':Admin,Manager,Kasir'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/pos', [PosController::class, 'index']);
    Route::post('/pos/buka-shift', [PosController::class, 'bukaShift']);
    Route::post('/pos/tutup-shift', [PosController::class, 'tutupShift']);
    Route::post('/pos/bayar', [PosController::class, 'bayar']);
});

// 2. Akses Khusus Manager & Admin
Route::middleware([CheckRole::class . ':Admin,Manager'])->group(function () {
    Route::get('/produk', [ProdukController::class, 'index']);
    Route::get('/produk/tambah', [ProdukController::class, 'create']);
    Route::post('/produk/simpan', [ProdukController::class, 'store']);
    Route::get('/supplier', [SupplierController::class, 'index']);
    Route::get('/supplier/tambah', [SupplierController::class, 'create']);
    Route::post('/supplier/simpan', [SupplierController::class, 'store']);
    Route::get('/inventori', [InventoriController::class, 'index']);
    Route::post('/inventori/penyesuaian', [InventoriController::class, 'adjust']);
    Route::get('/pengadaan', [PengadaanController::class, 'index']);
    Route::get('/pengadaan/tambah', [PengadaanController::class, 'create']);
    Route::post('/pengadaan/simpan', [PengadaanController::class, 'store']);
    Route::post('/pengadaan/terima/{id}', [PengadaanController::class, 'terima']);
    Route::get('/keuangan', [KeuanganController::class, 'index']);
});

// 3. Akses Khusus Admin Utama (Full Access & Manajemen User)
Route::middleware([CheckRole::class . ':Admin'])->group(function () {
    Route::delete('/produk/hapus/{id}', [ProdukController::class, 'destroy']);
    Route::delete('/supplier/hapus/{id}', [SupplierController::class, 'destroy']);
    Route::get('/pengguna', [PenggunaController::class, 'index']);
    Route::get('/pengguna/tambah', [PenggunaController::class, 'create']);
    Route::post('/pengguna/simpan', [PenggunaController::class, 'store']);
    Route::get('/pengguna/edit/{id}', [PenggunaController::class, 'edit']);
    Route::put('/pengguna/update/{id}', [PenggunaController::class, 'update']);
    Route::delete('/pengguna/hapus/{id}', [PenggunaController::class, 'destroy']);
});

// 4. Rute Tes & Auto-Login Khusus Kasir
Route::get('/test-login-kasir', function () {
    $user = DB::table('pengguna')->where('username', 'kasir')->first();
    
    if (!$user) {
        $lokasi = DB::table('lokasi')->first();
        $idLokasi = $lokasi ? $lokasi->id_lokasi : DB::table('lokasi')->insertGetId([
            'nama' => 'Toko Pusat Utama',
            'tipe' => 'Pusat',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $idKasir = DB::table('pengguna')->insertGetId([
            'nama' => 'Kasir Utama',
            'username' => 'kasir',
            'password' => Hash::make('password123'),
            'peran' => 'Kasir',
            'id_lokasi' => $idLokasi,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user = DB::table('pengguna')->where('id_pengguna', $idKasir)->first();
    } else {
        DB::table('pengguna')->where('id_pengguna', $user->id_pengguna)->update([
            'password' => Hash::make('password123')
        ]);
    }

    session([
        'id_pengguna' => $user->id_pengguna,
        'nama'        => $user->nama,
        'username'    => $user->username,
        'peran'       => $user->peran,
        'id_lokasi'   => $user->id_lokasi,
    ]);

    return "
        <div style='font-family:sans-serif; padding:20px; border:2px solid #10b981; border-radius:12px; max-width:600px; margin:40px auto;'>
            <h2 style='color:#065f46;'>✅ KASIR BERHASIL DI-RESET & DILOGINKAN!</h2>
            <p><b>Nama:</b> {$user->nama}</p>
            <p><b>Username:</b> {$user->username}</p>
            <p><b>Peran:</b> {$user->peran}</p>
            <p><b>Password:</b> password123</p>
            <hr>
            <a href='/dashboard' style='display:inline-block; padding:10px 20px; background:#065f46; color:#fde047; text-decoration:none; font-weight:bold; border-radius:8px;'>
                Klik di sini untuk Masuk ke Dashboard →
            </a>
        </div>
    ";
});