@extends('layouts.app')

@section('title', 'Tambah Produk - RetailKu')
@section('page_title', 'Tambah Produk Baru')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div class="mb-6 border-b border-gray-100 pb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-800">Formulir Data Produk</h2>
            <a href="{{ url('/produk') }}" class="text-sm font-semibold text-emerald-800 hover:underline">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-xl text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/produk/simpan') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kode SKU</label>
                    <input type="text" name="sku" required placeholder="Contoh: PRD-001" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" name="nama" required placeholder="Masukkan nama barang" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Beli (Modal)</label>
                    <input type="number" name="harga_beli" required placeholder="0" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Jual / Referensi</label>
                    <input type="number" name="harga_ref" required placeholder="0" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Franchise</label>
                    <input type="number" name="harga_franchise" required placeholder="0" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Stok Minimum Alert</label>
                    <input type="number" name="stok_minimum" required value="5" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-gray-100">
                <a href="{{ url('/produk') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-xl text-sm hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-emerald-900 hover:bg-emerald-800 text-yellow-300 font-bold rounded-xl text-sm border border-yellow-400/30 transition shadow">
                    <i class="fa-solid fa-save"></i> Simpan Produk
                </button>
            </div>
        </form>
    </div>
@endsection