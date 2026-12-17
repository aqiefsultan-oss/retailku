@extends('layouts.app')

@section('title', 'Manajemen Pengguna - RetailKu')
@section('page_title', 'Manajemen Pengguna & Hak Akses')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Akun Pengguna</h1>
            <p class="text-sm text-gray-500">Kelola akun staf, peran (role), dan penugasan lokasi cabang.</p>
        </div>
        <a href="{{ url('/pengguna/tambah') }}" class="px-5 py-2.5 bg-emerald-900 hover:bg-emerald-800 text-yellow-300 font-bold text-sm rounded-xl shadow border border-yellow-400/30 transition flex items-center gap-2">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah Pengguna Baru</span>
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-900 text-yellow-300 p-4 rounded-xl border border-yellow-400/30 flex items-center gap-2 text-sm">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 bg-red-50 text-red-700 p-4 rounded-xl border border-red-200 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-emerald-900 text-yellow-300 border-b border-emerald-800">
                        <th class="py-3.5 px-4 font-bold">No</th>
                        <th class="py-3.5 px-4 font-bold">Nama Lengkap</th>
                        <th class="py-3.5 px-4 font-bold">Username</th>
                        <th class="py-3.5 px-4 font-bold">Peran (Role)</th>
                        <th class="py-3.5 px-4 font-bold">Lokasi Penugasan</th>
                        <th class="py-3.5 px-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengguna as $index => $user)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3.5 px-4 text-gray-500">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-bold text-gray-800">{{ $user->nama }}</td>
                            <td class="py-3.5 px-4 font-mono font-bold text-emerald-900">{{ $user->username }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $user->peran == 'Admin' ? 'bg-purple-100 text-purple-800 border border-purple-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                                    {{ $user->peran }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-gray-600 font-semibold">{{ $user->nama_lokasi }}</td>
                            <td class="py-3.5 px-4 text-center">
                                @if($user->id_pengguna != session('id_pengguna'))
                                    <form action="{{ url('/pengguna/hapus/'.$user->id_pengguna) }}" method="POST" onsubmit="return confirm('Hapus akun pengguna ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-bold transition">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-emerald-800 font-bold bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-200">Sesi Aktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-users text-4xl mb-2 block"></i>
                                Belum ada data pengguna tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection