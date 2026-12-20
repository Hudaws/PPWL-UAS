<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin Katalog') — SIPAD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#F5F8FC] text-[#181C1F] font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="w-full lg:w-64 bg-[#045DDA] text-white shrink-0 flex flex-col">
            <div class="px-5 py-5 border-b border-white/15">
                <a href="{{ route('post.dashboard') }}" class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-white text-[#045DDA] font-extrabold flex items-center justify-center text-sm">SP</span>
                    <div class="leading-tight">
                        <div class="font-extrabold text-sm tracking-wide">SIPAD ADMIN</div>
                        <div class="text-[11px] text-blue-100">Katalog Proyek PAD</div>
                    </div>
                </a>
            </div>

            <nav class="p-3 space-y-1 flex-1 text-sm font-semibold">
                <a href="{{ route('post.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('post.dashboard') ? 'bg-white text-[#045DDA]' : 'text-blue-50 hover:bg-white/10' }}">
                    Dashboard
                </a>
                <a href="{{ route('post.items.index') }}" class="block px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('post.items.*') ? 'bg-white text-[#045DDA]' : 'text-blue-50 hover:bg-white/10' }}">
                    Proyek (Items)
                </a>
                <a href="{{ route('post.categories.index') }}" class="block px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('post.categories.*') ? 'bg-white text-[#045DDA]' : 'text-blue-50 hover:bg-white/10' }}">
                    Kategori
                </a>
                <a href="{{ route('post.tags.index') }}" class="block px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('post.tags.*') ? 'bg-white text-[#045DDA]' : 'text-blue-50 hover:bg-white/10' }}">
                    Tag Teknologi
                </a>
                <a href="{{ route('post.messages.index') }}" class="block px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('post.messages.*') ? 'bg-white text-[#045DDA]' : 'text-blue-50 hover:bg-white/10' }}">
                    Pesan Masuk
                </a>
                <div class="pt-3 mt-3 border-t border-white/15">
                    <a href="{{ route('items.index') }}" class="block px-3.5 py-2.5 rounded-xl text-blue-100 hover:bg-white/10">
                        Lihat Katalog Publik &rarr;
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-white/15 text-xs">
                <div class="font-bold truncate">{{ auth()->user()?->name }}</div>
                <div class="text-blue-100 truncate mb-3">{{ auth()->user()?->email }}</div>
                <form method="POST" action="{{ route('catalog.logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold cursor-pointer transition">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-5 sm:p-8 max-w-6xl w-full">
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 text-red-700 px-4 py-3 text-sm">
                    <div class="font-bold mb-1">Periksa kembali input Anda:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
