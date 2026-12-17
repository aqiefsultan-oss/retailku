@extends('layouts.app')

@section('title', 'Master Data Supplier - RetailKu')
@section('page_title', 'Master Data Supplier')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Supplier</h1>
            <p class="text-sm text-gray-500">Kelola informasi mitra pemasok barang retail.</p>
        </div>
        <a href="{{ url('/supplier/tambah') }}" class="px-5 py-2.5 bg-emerald-900 hover:bg-emerald-800 text-yellow-300 font-bold text-sm rounded-xl shadow border border-yellow-400/30 transition flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Supplier Baru</span>
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-900 text-yellow-300 p-4 rounded-xl border border-yellow-400/30 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-emerald-900 text-yellow-300 border-b border-emerald-800">
                        <th class="py-3.5 px-4 font-bold">No</th>
                        <th class="py-3.5 px-4 font-bold">Nama Supplier</th>
                        <th class="py-3.5 px-4 font-bold">Kontak / HP</th>
                        <th class="py-3.5 px-4 font-bold">Alamat</th>
                        <th class="py-3.5 px-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($supplier as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3.5 px-4 text-gray-500">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-bold text-gray-800">{{ $item->nama }}</td>
                            <td class="py-3.5 px-4 text-gray-600">{{ $item->kontak ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-gray-600">{{ $item->alamat ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <form action="{{ url('/supplier/hapus/'.$item->id_supplier) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus supplier ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-bold transition">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-truck-field text-4xl mb-2 block"></i>
                                Belum ada data supplier tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection