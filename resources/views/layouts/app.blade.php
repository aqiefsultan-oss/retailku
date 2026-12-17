<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RetailKu')</title>
    <!-- Font & Icon CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white flex min-h-screen text-slate-800">

    <!-- Sidebar Emerald -->
    <aside class="w-64 bg-emerald-900 text-white flex flex-col justify-between hidden md:flex shrink-0 border-r border-emerald-950">
        <div>
            <!-- Branding Header -->
            <div class="h-20 flex items-center px-6 border-b border-emerald-800 gap-3 bg-emerald-950">
                <div class="w-10 h-10 bg-emerald-800 rounded-xl flex items-center justify-center text-yellow-300 font-bold text-xl border border-yellow-400/30">
                    <i class="fa-solid fa-store"></i>
                </div>
                <span class="text-xl font-bold tracking-tight text-white">Retail<span class="text-yellow-400">Ku</span></span>
            </div>

            <!-- Navigation Links Berbasis Peran (RBAC Frontend) -->
            <nav class="p-4 space-y-1 text-sm font-medium">
                
                <!-- 1. Akses Semua Peran (Kasir, Manager, Admin) -->
                <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-emerald-800 text-yellow-300 font-bold rounded-xl border border-yellow-400/20 shadow-md">
                    <i class="fa-solid fa-chart-pie text-lg w-5"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ url('/pos') }}" class="flex items-center gap-3 px-4 py-3 text-emerald-100 hover:bg-emerald-800 hover:text-yellow-300 rounded-xl transition">
                    <i class="fa-solid fa-cash-register text-lg w-5"></i>
                    <span>POS / Kasir</span>
                </a>

                <!-- 2. Akses Khusus Manager & Admin Utama -->
                @if(in_array(session('peran'), ['Admin', 'Manager']))
                    <a href="{{ url('/produk') }}" class="flex items-center gap-3 px-4 py-3 text-emerald-100 hover:bg-emerald-800 hover:text-yellow-300 rounded-xl transition">
                        <i class="fa-solid fa-box text-lg w-5"></i>
                        <span>Master Produk</span>
                    </a>

                    <a href="{{ url('/supplier') }}" class="flex items-center gap-3 px-4 py-3 text-emerald-100 hover:bg-emerald-800 hover:text-yellow-300 rounded-xl transition">
                        <i class="fa-solid fa-truck-field text-lg w-5"></i>
                        <span>Master Supplier</span>
                    </a>

                    <a href="{{ url('/inventori') }}" class="flex items-center gap-3 px-4 py-3 text-emerald-100 hover:bg-emerald-800 hover:text-yellow-300 rounded-xl transition">
                        <i class="fa-solid fa-warehouse text-lg w-5"></i>
                        <span>Inventori</span>
                    </a>

                    <a href="{{ url('/pengadaan') }}" class="flex items-center gap-3 px-4 py-3 text-emerald-100 hover:bg-emerald-800 hover:text-yellow-300 rounded-xl transition">
                        <i class="fa-solid fa-truck-ramp-box text-lg w-5"></i>
                        <span>Pengadaan</span>
                    </a>

                    <a href="{{ url('/keuangan') }}" class="flex items-center gap-3 px-4 py-3 text-emerald-100 hover:bg-emerald-800 hover:text-yellow-300 rounded-xl transition">
                        <i class="fa-solid fa-wallet text-lg w-5"></i>
                        <span>Keuangan</span>
                    </a>
                @endif

                <!-- 3. Akses Khusus Admin Utama -->
                @if(session('peran') == 'Admin')
                    <a href="{{ url('/pengguna') }}" class="flex items-center gap-3 px-4 py-3 text-emerald-100 hover:bg-emerald-800 hover:text-yellow-300 rounded-xl transition">
                        <i class="fa-solid fa-users text-lg w-5"></i>
                        <span>Pengguna</span>
                    </a>
                @endif

            </nav>
        </div>

        <!-- Sidebar Footer / Logout -->
        <div class="p-4 border-t border-emerald-800 bg-emerald-950">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-900 hover:bg-red-600/30 text-yellow-300 hover:text-red-300 rounded-xl transition text-sm font-semibold border border-emerald-800">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Area Utama Berlatar Belakang Putih -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-white">
        
        <!-- Header Atas -->
        <header class="h-20 bg-white border-b border-gray-200 px-6 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">@yield('page_title', 'Ringkasan Operasional')</h2>
            
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-bold text-gray-800">{{ session('nama') }}</div>
                    <div class="text-xs text-emerald-800 font-bold">{{ session('peran') }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-900 text-yellow-300 flex items-center justify-center font-bold shadow">
                    <i class="fa-solid fa-user-gear"></i>
                </div>
            </div>
        </header>

        <!-- Konten Halaman Dinamis -->
        <main class="flex-1 overflow-y-auto p-6 space-y-6 bg-white">
            @yield('content')
        </main>
    </div>

</body>
</html>
