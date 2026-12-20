<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Katalog Proyek PAD') — SIPAD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#F5F8FC] text-[#181C1F] font-sans antialiased flex flex-col">
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-[#DCE7F5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('items.index') }}" class="flex items-center gap-3 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-[#045DDA] text-white font-extrabold flex items-center justify-center text-sm shadow-sm">SP</span>
                <div class="leading-tight">
                    <div class="font-extrabold text-[#045DDA] text-sm tracking-wide">SIPAD KATALOG</div>
                    <div class="text-[11px] text-[#486284] font-medium">Showcase Proyek PAD TRPL UGM</div>
                </div>
            </a>

            <nav class="flex items-center gap-1 sm:gap-2 text-sm font-semibold">
                <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg text-[#486284] hover:text-[#045DDA] hover:bg-[#EFF6FF] transition">Beranda</a>
                <a href="{{ route('items.index') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('items.*') ? 'bg-[#E6F1FC] text-[#045DDA]' : 'text-[#486284] hover:text-[#045DDA] hover:bg-[#EFF6FF]' }}">Katalog</a>
                <a href="{{ route('contact.create') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('contact.*') ? 'bg-[#E6F1FC] text-[#045DDA]' : 'text-[#486284] hover:text-[#045DDA] hover:bg-[#EFF6FF]' }}">Kontak</a>
                @auth
                    <a href="{{ url('/post/dashboard') }}" class="ml-1 px-3.5 py-2 rounded-lg bg-[#045DDA] text-white hover:bg-[#0773DF] transition shadow-sm">Admin</a>
                @else
                    <a href="{{ url('/admin/login') }}" class="ml-1 px-3.5 py-2 rounded-lg bg-[#045DDA] text-white hover:bg-[#0773DF] transition shadow-sm">Login Admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5">
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5">
                <div class="rounded-xl border border-red-200 bg-red-50 text-red-700 px-4 py-3 text-sm font-medium">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-[#DCE7F5] bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#486284]">
            <span>&copy; {{ date('Y') }} SIPAD — Katalog Proyek Aplikasi Dasar (D4 TRPL Sekolah Vokasi UGM)</span>
            <div class="flex items-center gap-4">
                <a href="{{ url('/api/items') }}" class="hover:text-[#045DDA] font-medium">REST API</a>
                <a href="{{ route('contact.create') }}" class="hover:text-[#045DDA] font-medium">Hubungi Kami</a>
            </div>
        </div>
    </footer>
</body>
</html>
