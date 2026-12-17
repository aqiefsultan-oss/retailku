@extends('layouts.app')

@section('title', 'Tambah Pengguna - RetailKu')
@section('page_title', 'Tambah Akun Pengguna Baru')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div class="mb-6 border-b border-gray-100 pb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-800">Formulir Pendaftaran Akun</h2>
            <a href="{{ url('/pengguna') }}" class="text-sm font-semibold text-emerald-800 hover:underline">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-xl text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/pengguna/simpan') }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap Staf</label>
                <input type="text" name="nama" required placeholder="Contoh: Budi Santoso" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Username Login</label>
                    <input type="text" name="username" required placeholder="budi_kasir" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Peran / Role</label>
                    <select name="peran" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800 text-sm">
                        <option value="Kasir">Kasir</option>
                        <option value="Admin">Admin</option>
                        <option value="Manager">Manager Cabang</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Lokasi Penugasan</label>
                    <select name="id_lokasi" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-800 text-sm">
                        @foreach($lokasi as $l)
                            <option value="{{ $l->id_lokasi }}">{{ $l->nama }} ({{ $l->tipe }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-gray-100">
                <a href="{{ url('/pengguna') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-xl text-sm hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-emerald-900 hover:bg-emerald-800 text-yellow-300 font-bold rounded-xl text-sm border border-yellow-400/30 transition shadow">
                    <i class="fa-solid fa-user-check"></i> Simpan Akun Pengguna
                </button>
            </div>
        </form>
    </div>
@endsection