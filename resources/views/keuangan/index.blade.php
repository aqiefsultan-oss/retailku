@extends('layouts.app')

@section('title', 'Laporan Keuangan - RetailKu')
@section('page_title', 'Ringkasan Keuangan & Laba Rugi')

@section('content')
    <!-- Action Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Ringkasan Keuangan Cabang</h1>
            <p class="text-sm text-gray-500">Pantau arus kas masuk, pengeluaran belanja, dan estimasi keuntungan secara real-time.</p>
        </div>
    </div>

    <!-- Summary Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
        <!-- Card Pendapatan -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Pendapatan (POS)</span>
                <div class="w-10 h-10 bg-emerald-900 text-yellow-300 rounded-xl flex items-center justify-center font-bold">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div class="text-xs text-emerald-800 font-bold mt-2">Pemasukan Kasir</div>
        </div>

        <!-- Card Pengeluaran -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Belanja Barang (PO)</span>
                <div class="w-10 h-10 bg-emerald-900 text-yellow-300 rounded-xl flex items-center justify-center font-bold">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            <div class="text-xs text-red-600 font-bold mt-2">Modal Pengadaan</div>
        </div>

        <!-- Card Estimasi Laba -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Estimasi Laba Kotor</span>
                <div class="w-10 h-10 bg-emerald-900 text-yellow-300 rounded-xl flex items-center justify-center font-bold">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
            <div class="text-2xl font-bold {{ $labaKotor >= 0 ? 'text-emerald-900' : 'text-red-600' }}">
                Rp {{ number_format($labaKotor, 0, ',', '.') }}
            </div>
            <div class="text-xs font-bold mt-2 {{ $labaKotor >= 0 ? 'text-emerald-800' : 'text-red-600' }}">
                {{ $labaKotor >= 0 ? 'Surplus Operasional' : 'Defisit' }}
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Pemasukan Transaksi Kasir -->
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <h3 class="font-bold text-gray-800 text-base mb-4 flex items-center gap-2">
            <i class="fa-solid fa-receipt text-emerald-800"></i>
            <span>Transaksi Penjualan Terbaru</span>
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-emerald-900 text-yellow-300 border-b border-emerald-800">
                        <th class="py-3 px-4 font-bold">No Transaksi</th>
                        <th class="py-3 px-4 font-bold">Waktu</th>
                        <th class="py-3 px-4 font-bold">Kasir</th>
                        <th class="py-3 px-4 font-bold">Metode Bayar</th>
                        <th class="py-3 px-4 font-bold">Total Nilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($penjualanTerbaru as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-mono font-bold text-emerald-900">{{ $p->no_transaksi }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ date('d/m/Y H:i', strtotime($p->waktu)) }}</td>
                            <td class="py-3 px-4 font-semibold text-gray-800">{{ $p->nama_kasir }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    {{ $p->metode_bayar }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-bold text-gray-900">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-file-invoice-dollar text-4xl mb-2 block"></i>
                                Belum ada catatan transaksi masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection