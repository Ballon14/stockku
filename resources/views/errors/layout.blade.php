<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6366f1">
    <title>@yield('title') - {{ config('app.name', 'POS Toko Makmur') }}</title>
    <link rel="icon" href="{{ asset('icons/icon-192.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-800 bg-slate-950 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Decorative Ambient Glow Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-950 via-slate-900 to-purple-950 pointer-events-none"></div>
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600 rounded-full blur-3xl opacity-25 pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-purple-600 rounded-full blur-3xl opacity-25 pointer-events-none"></div>
    <div class="absolute inset-0 opacity-[0.04]" style="background-image: linear-gradient(to right, rgba(255,255,255,.6) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,.6) 1px, transparent 1px); background-size: 36px 36px;"></div>

    <div class="relative z-10 w-full max-w-lg bg-white/95 backdrop-blur-xl rounded-3xl p-8 sm:p-10 shadow-2xl border border-white/20 text-center animate-in fade-in zoom-in-95 duration-200">
        <!-- Logo & Brand Header -->
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-100/80 border border-slate-200/80 mb-6 text-xs font-bold text-slate-700 shadow-2xs">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="w-4 h-4 object-contain">
            <span>{{ config('app.name', 'POS Toko Makmur') }}</span>
        </div>

        <!-- Error Illustration / Icon Badge -->
        <div class="flex items-center justify-center mb-4">
            @yield('icon')
        </div>

        <!-- Status Code & Titles -->
        <h1 class="text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r @yield('code-gradient', 'from-indigo-600 to-purple-600') font-mono tracking-tight mb-2 select-none">
            @yield('code')
        </h1>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-2">
            @yield('headline')
        </h2>
        <p class="text-sm text-slate-500 leading-relaxed max-w-md mx-auto mb-8">
            @yield('message')
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <button onclick="history.back()" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-sm hover:bg-slate-50 transition-colors shadow-2xs">
                ← Kembali Sebelumnya
            </button>
            <a href="{{ url('/') }}" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold text-sm hover:from-indigo-500 hover:to-purple-500 shadow-md shadow-indigo-500/25 transition-all">
                Ke Dashboard Utama
            </a>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-100 text-[11px] text-slate-400">
            Sistem Kasir & Manajemen Toko Makmur
        </div>
    </div>
</body>
</html>
