@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-7">
    <div>
        <h1 class="text-2xl font-extrabold text-[#181C1F]">Dashboard Katalog SIPAD</h1>
        <p class="text-sm text-[#486284]">Ringkasan data proyek, taksonomi, dan pesan pengunjung.</p>
    </div>
    <a href="{{ route('post.items.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#045DDA] text-white text-sm font-bold hover:bg-[#0773DF] transition shadow-sm">
        + Tambah Proyek
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-[#DCE7F5] p-5 shadow-sm">
        <div class="text-xs font-bold uppercase tracking-wider text-[#486284]">Total Item</div>
        <div class="text-3xl font-extrabold text-[#045DDA] mt-2">{{ $totalItems }}</div>
        <a href="{{ route('post.items.index') }}" class="inline-block mt-3 text-xs font-semibold text-[#0773DF] hover:underline">Kelola proyek &rarr;</a>
    </div>

    <div class="bg-white rounded-2xl border border-[#DCE7F5] p-5 shadow-sm">
        <div class="text-xs font-bold uppercase tracking-wider text-[#486284]">Total Kategori</div>
        <div class="text-3xl font-extrabold text-[#045DDA] mt-2">{{ $totalCategories }}</div>
        <a href="{{ route('post.categories.index') }}" class="inline-block mt-3 text-xs font-semibold text-[#0773DF] hover:underline">Kelola kategori &rarr;</a>
    </div>

    <div class="bg-white rounded-2xl border border-[#DCE7F5] p-5 shadow-sm">
        <div class="text-xs font-bold uppercase tracking-wider text-[#486284]">Total Tag</div>
        <div class="text-3xl font-extrabold text-[#045DDA] mt-2">{{ $totalTags }}</div>
        <a href="{{ route('post.tags.index') }}" class="inline-block mt-3 text-xs font-semibold text-[#0773DF] hover:underline">Kelola tag &rarr;</a>
    </div>

    <div class="bg-white rounded-2xl border border-[#DCE7F5] p-5 shadow-sm">
        <div class="text-xs font-bold uppercase tracking-wider text-[#486284]">Pesan Belum Dibaca</div>
        <div class="text-3xl font-extrabold {{ $unreadMessages > 0 ? 'text-amber-600' : 'text-emerald-600' }} mt-2">{{ $unreadMessages }}</div>
        <a href="{{ route('post.messages.index') }}" class="inline-block mt-3 text-xs font-semibold text-[#0773DF] hover:underline">Buka kotak masuk &rarr;</a>
    </div>
</div>

<div class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-[#EDF3FA] flex items-center justify-between">
        <h2 class="text-base font-extrabold text-[#181C1F]">Item Terbaru</h2>
        <a href="{{ route('post.items.index') }}" class="text-xs font-bold text-[#045DDA] hover:underline">Lihat semua</a>
    </div>

    <div class="divide-y divide-[#EDF3FA]">
        @forelse ($latestItems as $item)
            <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <div class="font-bold text-sm text-[#181C1F]">{{ $item->title }}</div>
                    <div class="text-xs text-[#486284] mt-0.5">
                        {{ $item->category->name }} &middot; Mitra: <span class="font-semibold text-[#045DDA]">{{ $item->partner_name }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <a href="{{ route('items.show', $item->slug) }}" class="font-semibold text-[#486284] hover:text-[#045DDA]">Publik</a>
                    <a href="{{ route('post.items.edit', $item) }}" class="font-bold text-[#045DDA] hover:underline">Edit</a>
                </div>
            </div>
        @empty
            <div class="px-6 py-8 text-center text-sm text-[#486284]">Belum ada proyek tersimpan.</div>
        @endforelse
    </div>
</div>
@endsection
