@extends('layouts.app')

@section('title', 'Dashboard - RetailKu')
@section('page_title', 'Ringkasan Operasional')

@section('content')
    <!-- Banner Welcome Emerald -->
    <div class="bg-emerald-900 rounded-3xl p-6 text-white shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border border-emerald-800">
        <div>
            <h1 class="text-2xl font-bold text-yellow-300">Selamat Datang Kembali, {{ session('nama') }}! 👋</h1>
            <p class="text-emerald-100 text-sm mt-1">Berikut adalah ringkasan performa penjualan dan persediaan RetailKu hari ini.</p>
        </div>
        <a href="#" class="px-5 py-2.5 bg-emerald-800 hover:bg-emerald-700 text-yellow-300 font-bold text-sm rounded-xl shadow transition shrink-0 flex items-center gap-2 border border-yellow-400/30">
            <i class="fa-solid fa-cash-register"></i>
            <span>Buka POS Kasir</span>
        </a>
    </div>

    <!-- Summary Stat Cards Dinamis -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Total Penjualan -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm hover:border-emerald-600 transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Penjualan</span>
                <div class="w-10 h-10 bg-emerald-900 text-yellow-300 rounded-xl flex items-center justify-center font-bold">
                    <i class="fa-solid fa-rupiah-sign"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
            <div class="text-xs text-emerald-800 font-bold mt-2 flex items-center gap-1">
                <i class="fa-solid fa-arrow-up"></i>
                <span>Hari ini</span>
            </div>
        </div>

        <!-- Card 2: Total Transaksi -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm hover:border-emerald-600 transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Transaksi</span>
                <div class="w-10 h-10 bg-emerald-900 text-yellow-300 rounded-xl flex items-center justify-center font-bold">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $totalTransaksi }}</div>
            <div class="text-xs text-gray-500 font-medium mt-2">Struk terproses</div>
        </div>

        <!-- Card 3: Stok Kritis -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm hover:border-emerald-600 transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Stok Kritis</span>
                <div class="w-10 h-10 bg-emerald-900 text-yellow-300 rounded-xl flex items-center justify-center font-bold">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $stokKritis }} Item</div>
            <div class="text-xs text-amber-600 font-bold mt-2">Perlu Restok</div>
        </div>

        <!-- Card 4: Lokasi Usaha -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm hover:border-emerald-600 transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Lokasi Usaha</span>
                <div class="w-10 h-10 bg-emerald-900 text-yellow-300 rounded-xl flex items-center justify-center font-bold">
                    <i class="fa-solid fa-store"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $totalLokasi }} Cabang</div>
            <div class="text-xs text-gray-500 font-medium mt-2">Status Aktif</div>
        </div>
    </div>

    <!-- Informasi Modul & Sesi Pengguna -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-list-check text-emerald-800"></i>
                <span>Modul Selanjutnya</span>
            </h3>
            <div class="space-y-3">
                <div class="p-4 bg-emerald-900 text-white rounded-xl flex items-center justify-between border border-emerald-800">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-800 text-yellow-300 flex items-center justify-center font-bold text-sm border border-yellow-400/30">3</div>
                        <div>
                            <div class="text-sm font-bold text-yellow-300">Modul Master Data</div>
                            <div class="text-xs text-emerald-100">Kelola data produk, supplier, dan harga barang[cite: 3].</div>
                        </div>
                    </div>
                    <span class="text-xs bg-emerald-800 text-yellow-300 font-bold px-2.5 py-1 rounded-lg border border-yellow-400/30">Siap Dikembangkan</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-id-badge text-emerald-800"></i>
                <span>Sesi Pengguna</span>
            </h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Nama Lengkap</span>
                    <span class="font-bold text-gray-800">{{ session('nama') }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Peran / Role</span>
                    <span class="font-bold text-emerald-800">{{ session('peran') }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">ID Lokasi</span>
                    <span class="font-bold text-gray-800">#{{ session('id_lokasi') }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection