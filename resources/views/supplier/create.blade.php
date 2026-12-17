@extends('layouts.app')

@section('title', 'Tambah Supplier - RetailKu')
@section('page_title', 'Tambah Supplier Baru')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div class="mb-6 border-b border-gray-100 pb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-800">Formulir Data Supplier</h2>
            <a href="{{ url('/supplier') }}" class="text-sm font-semibold text-emerald-800 hover:underline">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-xl text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/supplier/simpan') }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Supplier / PT</label>
                <input type="text" name="nama" required placeholder="Contoh: PT Sumber Pangan Utama" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Kontak / Telepon</label>
                <input type="text" name="kontak" placeholder="081234567890" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Kantor / Gudang</label>
                <textarea name="alamat" rows="3" placeholder="Masukkan alamat lengkap" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm"></textarea>
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-gray-100">
                <a href="{{ url('/supplier') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-xl text-sm hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-emerald-900 hover:bg-emerald-800 text-yellow-300 font-bold rounded-xl text-sm border border-yellow-400/30 transition shadow">
                    <i class="fa-solid fa-save"></i> Simpan Supplier
                </button>
            </div>
        </form>
    </div>
@endsection