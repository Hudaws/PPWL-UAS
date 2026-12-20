@extends('layouts.catalog')

@section('title', 'Katalog Proyek PAD')

@section('content')
<section class="bg-gradient-to-br from-[#045DDA] to-[#0773DF] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 text-xs font-semibold tracking-wide mb-3">
            Etalase Karya Mahasiswa D4 TRPL SV UGM
        </span>
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">Katalog Proyek Aplikasi Dasar</h1>
        <p class="mt-2 text-sm sm:text-base text-blue-100 max-w-2xl">
            Jelajahi hasil kolaborasi tim mahasiswa bersama mitra industri dan kampus. Gunakan pencarian, filter kategori, filter tag teknologi, serta pengurutan.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 -mt-6">
    <form method="GET" action="{{ route('items.index') }}" class="bg-white rounded-2xl shadow-sm border border-[#DCE7F5] p-4 sm:p-5 grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
        <div class="md:col-span-4">
            <label for="search" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Cari Proyek / Mitra</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ $filters['search'] }}"
                placeholder="Mis. kopi, inventaris, TRPL..."
                class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30 focus:border-[#0773DF]"
            >
        </div>

        <div class="md:col-span-3">
            <label for="category" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Kategori</label>
            <select
                id="category"
                name="category"
                class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30 focus:border-[#0773DF]"
            >
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>
                        {{ $category->name }} ({{ $category->items_count ?? 0 }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label for="tag" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Tag Teknologi</label>
            <select
                id="tag"
                name="tag"
                class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30 focus:border-[#0773DF]"
            >
                <option value="">Semua Tag</option>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->slug }}" @selected($filters['tag'] === $tag->slug)>
                        {{ $tag->name }} ({{ $tag->items_count ?? 0 }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label for="sort" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Urutkan</label>
            <select
                id="sort"
                name="sort"
                class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30 focus:border-[#0773DF]"
            >
                <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
                <option value="oldest" @selected($filters['sort'] === 'oldest')>Terlama</option>
                <option value="title" @selected($filters['sort'] === 'title')>Judul (A–Z)</option>
                <option value="title_desc" @selected($filters['sort'] === 'title_desc')>Judul (Z–A)</option>
                <option value="partner" @selected($filters['sort'] === 'partner')>Mitra (A–Z)</option>
            </select>
        </div>

        <div class="md:col-span-1 flex gap-2">
            <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-[#045DDA] text-white text-sm font-bold hover:bg-[#0773DF] transition cursor-pointer">
                Cari
            </button>
        </div>
    </form>

    @if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['tag'] !== '' || $filters['sort'] !== 'latest')
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-[#486284]">
            <span>
                Menampilkan <strong>{{ $items->total() }}</strong> proyek sesuai filter aktif.
            </span>
            <a href="{{ route('items.index') }}" class="font-semibold text-[#045DDA] hover:underline">Reset filter</a>
        </div>
    @endif
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 mt-8">
    @if ($items->isEmpty())
        <div class="bg-white rounded-2xl border border-[#DCE7F5] p-12 text-center">
            <h2 class="text-lg font-bold text-[#181C1F]">Tidak ada proyek yang cocok</h2>
            <p class="text-sm text-[#486284] mt-1">Coba ubah kata kunci pencarian atau hapus filter kategori/tag.</p>
            <a href="{{ route('items.index') }}" class="inline-block mt-4 px-4 py-2 rounded-xl bg-[#045DDA] text-white text-sm font-semibold">Lihat Semua Proyek</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($items as $item)
                <article class="bg-white rounded-2xl border border-[#DCE7F5] overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <a href="{{ route('items.show', $item->slug) }}" class="block aspect-[16/10] bg-[#E6F1FC] overflow-hidden">
                        @if ($item->thumbnail)
                            <img src="{{ asset('storage/'.$item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-full object-cover hover:scale-[1.02] transition">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-[#486284] text-sm font-semibold">
                                Tidak ada thumbnail
                            </div>
                        @endif
                    </a>

                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 text-xs mb-2">
                            <span class="px-2.5 py-1 rounded-full bg-[#E6F1FC] text-[#045DDA] font-bold">
                                {{ $item->category->name }}
                            </span>
                            <span class="text-[#486284] font-medium">{{ $item->academic_year }}</span>
                        </div>

                        <h2 class="text-base font-extrabold text-[#181C1F] leading-snug">
                            <a href="{{ route('items.show', $item->slug) }}" class="hover:text-[#045DDA] transition">
                                {{ $item->title }}
                            </a>
                        </h2>

                        <p class="mt-2 text-xs font-semibold text-[#045DDA]">
                            Mitra: {{ $item->partner_name }}
                        </p>

                        <p class="mt-2 text-sm text-[#486284] line-clamp-2">
                            {{ $item->summary ?: \Illuminate\Support\Str::limit($item->description, 110) }}
                        </p>

                        <div class="mt-4 pt-3 border-t border-[#EDF3FA] flex flex-wrap gap-1.5 mt-auto">
                            @foreach ($item->tags as $tag)
                                <a href="{{ route('items.index', array_merge($filters, ['tag' => $tag->slug, 'page' => 1])) }}" class="px-2 py-0.5 rounded-md bg-[#F2F6FB] text-[#486284] hover:bg-[#DCE7F5] text-[11px] font-semibold">
                                    #{{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $items->links() }}
        </div>
    @endif
</section>
@endsection
