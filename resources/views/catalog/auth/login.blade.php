@extends('layouts.catalog')

@section('title', 'Login Admin Katalog')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-3xl border border-[#DCE7F5] shadow-sm p-7 sm:p-8">
        <div class="text-center mb-6">
            <span class="inline-flex w-12 h-12 rounded-2xl bg-[#E6F1FC] text-[#045DDA] font-extrabold items-center justify-center text-lg mb-3">SP</span>
            <h1 class="text-2xl font-extrabold text-[#181C1F]">Login Admin Katalog</h1>
            <p class="text-sm text-[#486284] mt-1">Masuk untuk mengelola proyek, kategori, tag, galeri, dan pesan kontak.</p>
        </div>

        <form method="POST" action="{{ route('catalog.login.attempt') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Email Admin / Dosen</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="admin.sipad@mail.ugm.ac.id"
                    class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30 focus:border-[#0773DF]"
                >
                @error('email')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="Masukkan password"
                    class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30 focus:border-[#0773DF]"
                >
                @error('password')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-xs text-[#486284] font-medium">
                <input type="checkbox" name="remember" value="1" class="rounded border-[#C8D8EC]">
                Ingat sesi saya
            </label>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#045DDA] text-white font-bold text-sm hover:bg-[#0773DF] transition cursor-pointer shadow-sm">
                Masuk ke Panel Admin
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-[#EDF3FA] text-center text-xs text-[#486284]">
            Akun admin contoh tersedia di <code class="px-1.5 py-0.5 rounded bg-[#F2F6FB] font-semibold">README.md</code>.
        </div>
    </div>
</div>
@endsection
