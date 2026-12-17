<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RetailKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white min-h-screen flex items-center justify-center p-4">

    <!-- Card Login Emerald -->
    <div class="w-full max-w-md bg-emerald-900 rounded-3xl shadow-2xl overflow-hidden p-8 border border-emerald-800 text-white">
        
        <!-- Header & Branding -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-800 text-yellow-300 rounded-2xl mb-4 shadow-lg border border-yellow-400/30">
                <i class="fa-solid fa-store text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-white tracking-tight">Retail<span class="text-yellow-400">Ku</span></h1>
            <p class="text-sm text-emerald-200 mt-1">Sistem Manajemen Retail & Kasir</p>
        </div>

        <!-- Alert Notification Error -->
        @if($errors->any())
            <div class="mb-6 bg-red-900/80 border-l-4 border-yellow-400 p-4 rounded-xl flex items-start gap-3 text-white">
                <i class="fa-solid fa-circle-exclamation text-yellow-300 text-lg mt-0.5"></i>
                <div class="text-sm">
                    {{ $errors->first() }}
                </div>
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ url('/login') }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-yellow-300 mb-2">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-emerald-300">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" 
                           name="username" 
                           required 
                           placeholder="Masukkan username Anda"
                           class="w-full pl-10 pr-4 py-3 bg-emerald-950/70 border border-emerald-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400 text-white placeholder-emerald-400 text-sm transition-all">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-300 mb-2">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-emerald-300">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" 
                           name="password" 
                           required 
                           placeholder="••••••••"
                           class="w-full pl-10 pr-4 py-3 bg-emerald-950/70 border border-emerald-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400 text-white placeholder-emerald-400 text-sm transition-all">
                </div>
            </div>

            <button type="submit" 
                    class="w-full bg-emerald-800 hover:bg-emerald-700 text-yellow-300 font-bold py-3.5 px-4 rounded-xl shadow-lg border border-yellow-400/30 transition-all flex items-center justify-center gap-2 mt-2">
                <span>Masuk ke Sistem</span>
                <i class="fa-solid fa-arrow-right text-sm"></i>
            </button>
        </form>

        <div class="mt-8 text-center border-t border-emerald-800 pt-6">
            <p class="text-xs text-emerald-300">&copy; {{ date('Y') }} RetailKu App. All rights reserved.</p>
        </div>
    </div>

</body>
</html>