@extends('layouts.app')

@section('title', 'Buat PO Baru - RetailKu')
@section('page_title', 'Buat Purchase Order Baru')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div class="mb-6 border-b border-gray-100 pb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-800">Formulir Purchase Order</h2>
            <a href="{{ url('/pengadaan') }}" class="text-sm font-semibold text-emerald-800 hover:underline">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-xl text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/pengadaan/simpan') }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Supplier</label>
                <select name="id_supplier" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800 text-sm">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($supplier as $s)
                        <option value="{{ $s->id_supplier }}">{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Produk Barang</label>
                <select name="id_produk" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800 text-sm">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($produk as $p)
                        <option value="{{ $p->id_produk }}">{{ $p->sku }} - {{ $p->nama }} (Harga Beli: Rp {{ number_format($p->harga_beli, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Unit (Qty)</label>
                    <input type="number" name="qty" min="1" value="10" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Beli Per Unit (Rp)</label>
                    <input type="number" name="harga_beli" min="0" required placeholder="0" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800 text-sm">
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-gray-100">
                <a href="{{ url('/pengadaan') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-xl text-sm hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-emerald-900 hover:bg-emerald-800 text-yellow-300 font-bold rounded-xl text-sm border border-yellow-400/30 transition shadow">
                    <i class="fa-solid fa-save"></i> Simpan & Terbitkan PO
                </button>
            </div>
        </form>
    </div>
@endsection