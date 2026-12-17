@extends('layouts.app')

@section('title', 'POS Kasir - RetailKu')
@section('page_title', 'POS / Point of Sale')

@section('content')

@if(!$shiftAktif)
    <!-- Modal / Card Buka Shift jika belum aktif -->
    <div class="max-w-md mx-auto bg-white border border-gray-200 rounded-3xl p-6 shadow-md text-center">
        <div class="w-16 h-16 bg-emerald-900 text-yellow-300 rounded-2xl mx-auto flex items-center justify-center text-2xl font-bold mb-4 border border-yellow-400/30">
            <i class="fa-solid fa-cash-register"></i>
        </div>
        <h2 class="text-xl font-bold text-gray-800 mb-1">Buka Shift Kasir</h2>
        <p class="text-sm text-gray-500 mb-6">Masukkan modal uang kas awal untuk memulai transaksi penjualan.</p>

        <form action="{{ url('/pos/buka-shift') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-left text-xs font-semibold text-gray-700 mb-1">Kas Awal (Rp)</label>
                <input type="number" name="kas_awal" required value="100000" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-800">
            </div>
            <button type="submit" class="w-full bg-emerald-900 hover:bg-emerald-800 text-yellow-300 font-bold py-3 rounded-xl border border-yellow-400/30 shadow transition">
                Mulai Shift Kasir
            </button>
        </form>
    </div>
@else
    <!-- Layout Kasir Interaktif -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Bagian Kiri: Katalog Produk (2 Kolom) -->
        <div class="lg:col-span-2 space-y-4">
            <!-- Alert Notifikasi -->
            @if(session('success'))
                <div class="bg-emerald-900 text-yellow-300 p-4 rounded-xl border border-yellow-400/30 flex items-center gap-2 text-sm">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 text-red-700 p-4 rounded-xl border border-red-200 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Header Info Shift & Pencarian -->
            <div class="bg-white p-4 rounded-2xl border border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 bg-emerald-900 text-yellow-300 font-bold rounded-lg text-xs border border-yellow-400/20">
                        Shift #{{ $shiftAktif->id_shift }}
                    </span>
                    <span class="text-xs text-gray-500">
                        Buka: <b>{{ date('H:i', strtotime($shiftAktif->waktu_buka)) }}</b> | Kas Awal: <b>Rp {{ number_format($shiftAktif->kas_awal, 0, ',', '.') }}</b>
                    </span>
                </div>
                
                <form action="{{ url('/pos/tutup-shift') }}" method="POST" onsubmit="return confirm('Tutup shift kasir sekarang?');" class="flex gap-2">
                    @csrf
                    <input type="hidden" name="id_shift" value="{{ $shiftAktif->id_shift }}">
                    <input type="hidden" name="kas_akhir" value="{{ $shiftAktif->kas_awal }}">
                    <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-bold transition">
                        <i class="fa-solid fa-power-off"></i> Tutup Shift
                    </button>
                </form>
            </div>

            <!-- Grid Kartu Produk -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @forelse($produk as $item)
                    <div onclick="tambahItem({{ $item->id_produk }}, '{{ $item->nama }}', {{ $item->harga_ref }}, {{ $item->sisa_stok }})" 
                         class="bg-white border border-gray-200 hover:border-emerald-600 rounded-2xl p-4 cursor-pointer transition shadow-sm hover:shadow-md flex flex-col justify-between">
                        <div>
                            <span class="text-xs font-mono font-bold text-emerald-900">{{ $item->sku }}</span>
                            <h4 class="font-bold text-gray-800 text-sm mt-1 line-clamp-2">{{ $item->nama }}</h4>
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-2">
                            <span class="text-xs font-bold text-gray-900">Rp {{ number_format($item->harga_ref, 0, ',', '.') }}</span>
                            <span class="text-xs font-bold px-2 py-0.5 rounded {{ $item->sisa_stok > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                {{ $item->sisa_stok }} Unit
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white p-8 text-center text-gray-400 rounded-2xl border border-gray-200">
                        Belum ada produk siap jual. Silakan tambah data produk dan stok terlebih dahulu.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Bagian Kanan: Keranjang Belanja & Pembayaran -->
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm flex flex-col justify-between h-[calc(100vh-140px)] sticky top-6">
            <div>
                <h3 class="font-bold text-gray-800 mb-4 pb-2 border-b border-gray-100 flex items-center justify-between">
                    <span>Keranjang Belanja</span>
                    <button onclick="kosongkanKeranjang()" class="text-xs text-red-500 hover:underline">Kosongkan</button>
                </h3>

                <!-- Daftar Item Keranjang -->
                <div id="keranjang-list" class="space-y-3 overflow-y-auto max-h-[300px] pr-1">
                    <p class="text-xs text-gray-400 text-center py-6">Klik produk di samping untuk menambah ke keranjang.</p>
                </div>
            </div>

            <!-- Ringkasan Total & Form Bayar -->
            <div class="border-t border-gray-100 pt-4 mt-4 space-y-4">
                <div class="flex justify-between items-center text-lg font-bold">
                    <span class="text-gray-700">Total Bayar:</span>
                    <span id="display-total" class="text-emerald-900 text-xl">Rp 0</span>
                </div>

                <form action="{{ url('/pos/bayar') }}" method="POST" id="form-bayar">
                    @csrf
                    <input type="hidden" name="items" id="input-items">
                    <input type="hidden" name="total" id="input-total" value="0">

                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Metode Pembayaran</label>
                        <select name="metode_bayar" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none">
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS">QRIS / Digital</option>
                            <option value="Transfer">Transfer Bank</option>
                        </select>
                    </div>

                    <button type="submit" id="btn-bayar" disabled class="w-full bg-emerald-900 opacity-50 cursor-not-allowed text-yellow-300 font-bold py-3 rounded-xl border border-yellow-400/30 transition shadow">
                        Proses Pembayaran
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- Script Pengelolaan Keranjang Belanja (Vanilla JS) -->
    <script>
        let keranjang = [];

        function tambahItem(id, nama, harga, sisaStok) {
            if (sisaStok <= 0) {
                alert('Stok produk ini habis!');
                return;
            }

            let index = keranjang.findIndex(item => item.id_produk === id);
            if (index !== -1) {
                if (keranjang[index].qty + 1 > sisaStok) {
                    alert('Jumlah melebihi stok yang tersedia!');
                    return;
                }
                keranjang[index].qty++;
            } else {
                keranjang.push({ id_produk: id, nama: nama, harga: harga, qty: 1 });
            }
            renderKeranjang();
        }

        function ubahQty(id, delta) {
            let index = keranjang.findIndex(item => item.id_produk === id);
            if (index !== -1) {
                keranjang[index].qty += delta;
                if (keranjang[index].qty <= 0) {
                    keranjang.splice(index, 1);
                }
            }
            renderKeranjang();
        }

        function kosongkanKeranjang() {
            keranjang = [];
            renderKeranjang();
        }

        function renderKeranjang() {
            let container = document.getElementById('keranjang-list');
            let total = 0;

            if (keranjang.length === 0) {
                container.innerHTML = '<p class="text-xs text-gray-400 text-center py-6">Klik produk di samping untuk menambah ke keranjang.</p>';
                document.getElementById('display-total').innerText = 'Rp 0';
                document.getElementById('input-total').value = 0;
                document.getElementById('input-items').value = '';
                document.getElementById('btn-bayar').disabled = true;
                document.getElementById('btn-bayar').classList.add('opacity-50', 'cursor-not-allowed');
                return;
            }

            let html = '';
            keranjang.forEach(item => {
                let subtotal = item.harga * item.qty;
                total += subtotal;
                html += `
                    <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded-xl border border-gray-100 text-xs">
                        <div class="flex-1 pr-2">
                            <div class="font-bold text-gray-800">${item.nama}</div>
                            <div class="text-gray-500">Rp ${item.harga.toLocaleString('id-ID')}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick="ubahQty(${item.id_produk}, -1)" class="w-6 h-6 bg-white border border-gray-300 rounded text-gray-600 font-bold">-</button>
                            <span class="font-bold text-gray-800">${item.qty}</span>
                            <button onclick="ubahQty(${item.id_produk}, 1)" class="w-6 h-6 bg-white border border-gray-300 rounded text-gray-600 font-bold">+</button>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            document.getElementById('display-total').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('input-total').value = total;
            document.getElementById('input-items').value = JSON.stringify(keranjang);
            document.getElementById('btn-bayar').disabled = false;
            document.getElementById('btn-bayar').classList.remove('opacity-50', 'cursor-not-allowed');
        }
    </script>
@endif

@endsection