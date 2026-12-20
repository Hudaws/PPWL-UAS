@extends('layouts.catalog')

@section('title', 'Hubungi Kami')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
    <div class="mb-6">
        <span class="inline-flex px-3 py-1 rounded-full bg-[#E6F1FC] text-[#045DDA] text-xs font-bold mb-2">
            Form Kontak Publik (Rate Limit 3 pesan / menit)
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#181C1F]">Hubungi Tim SIPAD</h1>
        <p class="text-sm text-[#486284] mt-1">
            Punya pertanyaan mengenai proyek mahasiswa, pengajuan mitra PAD, atau kerja sama industri? Kirim pesan melalui formulir berikut.
        </p>
    </div>

    <form method="POST" action="{{ route('contact.store') }}" class="bg-white rounded-3xl border border-[#DCE7F5] shadow-sm p-6 sm:p-8 space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30 focus:border-[#0773DF]"
                    placeholder="Contoh: Budi Santoso"
                >
                @error('name')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30 focus:border-[#0773DF]"
                    placeholder="nama@domain.ac.id"
                >
                @error('email')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="subject" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Subjek</label>
            <input
                type="text"
                id="subject"
                name="subject"
                value="{{ old('subject') }}"
                required
                class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30 focus:border-[#0773DF]"
                placeholder="Contoh: Pengajuan Kolaborasi Proyek PAD"
            >
            @error('subject')
                <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="message" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Pesan</label>
            <textarea
                id="message"
                name="message"
                rows="5"
                required
                class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30 focus:border-[#0773DF]"
                placeholder="Tuliskan pesan Anda minimal 10 karakter..."
            >{{ old('message') }}</textarea>
            @error('message')
                <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('items.index') }}" class="px-4 py-2.5 rounded-xl border border-[#C8D8EC] text-sm font-semibold text-[#486284] hover:bg-[#F5F8FC]">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#045DDA] text-white text-sm font-bold hover:bg-[#0773DF] transition cursor-pointer shadow-sm">
                Kirim Pesan
            </button>
        </div>
    </form>
</div>
@endsection
