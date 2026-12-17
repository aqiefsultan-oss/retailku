@extends('layouts.app')

@section('title', 'Daftar Purchase Order - RetailKu')
@section('page_title', 'Pengadaan Barang (Purchase Order)')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-2xl font-bold text-gray-800">Daftar Purchase Order (PO)</h3>
            <p class="text-sm text-gray-500">Kelola pemesanan barang ke supplier dan penerimaan stok.</p>
        </div>
        <a href="{{ url('/pengadaan/tambah') }}" class="px-5 py-2.5 bg-emerald-900 hover:bg-emerald-800 text-yellow-300 font-bold rounded-xl shadow transition flex items-center gap-2 text-sm">
            <i class="fa-solid fa-cart-plus"></i>
            <span>Buat PO Baru</span>
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-emerald-900 text-yellow-300 font-bold">
                    <tr>
                        <th class="py-3.5 px-4">No PO</th>
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4">Supplier</th>
                        <th class="py-3.5 px-4">Total Nilai</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse(($pengadaan ?? $po ?? []) as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3.5 px-4 font-mono font-bold text-emerald-900">{{ $item->no_po ?? 'PO-'.$item->id_po }}</td>
                            <td class="py-3.5 px-4 text-gray-600">{{ date('d/m/Y H:i', strtotime($item->tanggal ?? $item->created_at ?? now())) }}</td>
                            <td class="py-3.5 px-4 font-semibold text-gray-800">{{ $item->nama_supplier ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-bold text-gray-900">Rp {{ number_format($item->total ?? $item->total_nilai ?? 0, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4">
                                @if(($item->status ?? '') == 'Pending')
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        Pending
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if(($item->status ?? '') == 'Pending')
                                    <form action="{{ url('/pengadaan/terima/'.$item->id_po) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Konfirmasi penerimaan barang? Stok produk akan otomatis bertambah.')" class="px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-lg transition">
                                            <i class="fa-solid fa-box-open mr-1"></i> Terima Barang
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400 font-semibold"><i class="fa-solid fa-check-circle text-emerald-600 mr-1"></i> Sudah Diterima</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-truck-ramp-box text-4xl mb-3 text-gray-300"></i>
                                <p class="font-medium">Belum ada data transaksi pengadaan barang.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection