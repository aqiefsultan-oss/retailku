@extends('layouts.app')

@section('title', 'Inventori Stok - RetailKu')
@section('page_title', 'Manajemen Persediaan & Stok')

@section('content')
    <!-- Alert Success -->
    @if(session('success'))
        <div class="mb-6 bg-emerald-900 text-yellow-300 p-4 rounded-xl border border-yellow-400/30 flex items-center gap-2 text-sm">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Bagian Kiri: Tabel Stok Produk Saat Ini (2 Kolom) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-800 text-base flex items-center gap-2">
                        <i class="fa-solid fa-boxes-stacked text-emerald-800"></i>
                        <span>Stok Produk per Lokasi</span>
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-emerald-900 text-yellow-300 border-b border-emerald-800">
                                <th class="py-3 px-4 font-bold">SKU</th>
                                <th class="py-3 px-4 font-bold">Nama Produk</th>
                                <th class="py-3 px-4 font-bold">Stok Min</th>
                                <th class="py-3 px-4 font-bold">Sisa Stok</th>
                                <th class="py-3 px-4 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($stok as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-3 px-4 font-mono font-bold text-emerald-900">{{ $item->sku }}</td>
                                    <td class="py-3 px-4 font-semibold text-gray-800">{{ $item->nama }}</td>
                                    <td class="py-3 px-4 text-gray-500">{{ $item->stok_minimum }} Unit</td>
                                    <td class="py-3 px-4 font-bold text-gray-900">{{ $item->jumlah_stok }} Unit</td>
                                    <td class="py-3 px-4">
                                        @if($item->jumlah_stok <= $item->stok_minimum)
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                Stok Kritis
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                Aman
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-gray-400">Belum ada data produk tersimpan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tabel Riwayat Mutasi Stok -->
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                <h3 class="font-bold text-gray-800 text-base mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-emerald-800"></i>
                    <span>Riwayat Mutasi Stok Terbaru</span>
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700 border-b border-gray-200">
                                <th class="py-2.5 px-3 font-bold">Waktu</th>
                                <th class="py-2.5 px-3 font-bold">Produk</th>
                                <th class="py-2.5 px-3 font-bold">Jenis</th>
                                <th class="py-2.5 px-3 font-bold">Jumlah</th>
                                <th class="py-2.5 px-3 font-bold">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($mutasi as $m)
                                <tr>
                                    <td class="py-2.5 px-3 text-gray-500">{{ date('d/m/Y H:i', strtotime($m->waktu)) }}</td>
                                    <td class="py-2.5 px-3 font-bold text-gray-800">{{ $m->nama_produk }}</td>
                                    <td class="py-2.5 px-3">
                                        <span class="px-2 py-0.5 rounded font-bold {{ $m->jumlah > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                            {{ $m->jenis }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 font-bold {{ $m->jumlah > 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                        {{ $m->jumlah > 0 ? '+'.$m->jumlah : $m->jumlah }}
                                    </td>
                                    <td class="py-2.5 px-3 text-gray-500">{{ $m->ref_tipe ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-gray-400">Belum ada catatan mutasi stok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Bagian Kanan: Form Penyesuaian Stok / Restok Manual -->
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm h-fit">
            <h3 class="font-bold text-gray-800 text-base mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-emerald-800"></i>
                <span>Input Penyesuaian Stok</span>
            </h3>

            <form action="{{ url('/inventori/penyesuaian') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Pilih Produk</label>
                    <select name="id_produk" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($stok as $item)
                            <option value="{{ $item->id_produk }}">{{ $item->sku }} - {{ $item->nama }} (Sisa: {{ $item->jumlah_stok }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Jenis Penyesuaian</label>
                    <select name="jenis" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800">
                        <option value="Masuk">Masuk (Restok / Tambah)</option>
                        <option value="Keluar">Keluar (Barang Rusak / Hilang)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Jumlah Unit</label>
                    <input type="number" name="jumlah" min="1" required placeholder="0" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Catatan / Alasan</label>
                    <input type="text" name="alasan" placeholder="Contoh: Stok Opname Bulanan" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800">
                </div>

                <button type="submit" class="w-full bg-emerald-900 hover:bg-emerald-800 text-yellow-300 font-bold py-3 rounded-xl border border-yellow-400/30 shadow transition">
                    Simpan Penyesuaian
                </button>
            </form>
        </div>

    </div>
@endsection