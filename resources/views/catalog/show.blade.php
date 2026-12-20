@extends('layouts.catalog')

@section('title', $item->title)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
    <a href="{{ route('items.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#045DDA] hover:underline mb-5">
        &larr; Kembali ke Katalog Proyek
    </a>

    <div class="bg-white rounded-3xl border border-[#DCE7F5] overflow-hidden shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-7 bg-[#E6F1FC] aspect-[16/10] lg:aspect-auto">
                @if ($item->thumbnail)
                    <img src="{{ asset('storage/'.$item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full min-h-64 flex items-center justify-center text-[#486284] font-semibold">
                        Belum ada gambar utama
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full bg-[#E6F1FC] text-[#045DDA] text-xs font-bold">
                        {{ $item->category->name }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-[#F2F6FB] text-[#486284] text-xs font-semibold">
                        TA {{ $item->academic_year }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#181C1F] leading-tight">
                    {{ $item->title }}
                </h1>

                <div class="mt-5 space-y-2.5 text-sm border-y border-[#EDF3FA] py-4">
                    <div class="flex justify-between gap-4">
                        <span class="text-[#486284] font-medium">Mitra / Instansi</span>
                        <span class="font-bold text-[#045DDA] text-right">{{ $item->partner_name }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-[#486284] font-medium">Tim Pengembang</span>
                        <span class="font-semibold text-[#181C1F] text-right">{{ $item->team_name ?: '-' }}</span>
                    </div>
                    @if ($item->repository_url)
                        <div class="flex justify-between gap-4">
                            <span class="text-[#486284] font-medium">Repository</span>
                            <a href="{{ $item->repository_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#045DDA] hover:underline truncate max-w-[200px]">
                                Buka Repo
                            </a>
                        </div>
                    @endif
                </div>

                <div class="mt-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#486284] mb-2">Teknologi & Tag</h2>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse ($item->tags as $tag)
                            <a href="{{ route('items.index', ['tag' => $tag->slug]) }}" class="px-2.5 py-1 rounded-lg bg-[#F2F6FB] text-[#181C1F] hover:bg-[#DCE7F5] text-xs font-semibold">
                                #{{ $tag->name }}
                            </a>
                        @empty
                            <span class="text-xs text-[#486284]">Belum ada tag.</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8 border-t border-[#EDF3FA]">
            <h2 class="text-lg font-extrabold text-[#181C1F] mb-3">Deskripsi Proyek</h2>
            <p class="text-sm sm:text-base text-[#334155] leading-relaxed whitespace-pre-line">{{ $item->description }}</p>
        </div>

        <div class="p-6 sm:p-8 border-t border-[#EDF3FA] bg-[#F9FBFE]">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-extrabold text-[#181C1F]">Galeri Dokumentasi</h2>
                <span class="text-xs font-semibold text-[#486284]">{{ $item->images->count() }} gambar</span>
            </div>

            @if ($item->images->isEmpty())
                <p class="text-sm text-[#486284]">Belum ada gambar galeri untuk proyek ini.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($item->images as $image)
                        <figure class="bg-white rounded-2xl border border-[#DCE7F5] overflow-hidden">
                            <img src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->caption ?: $item->title }}" class="w-full aspect-[16/10] object-cover">
                            @if ($image->caption)
                                <figcaption class="px-3.5 py-2.5 text-xs text-[#486284] font-medium">
                                    {{ $image->caption }}
                                </figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @if ($relatedItems->isNotEmpty())
        <section class="mt-10">
            <h2 class="text-lg font-extrabold text-[#181C1F] mb-4">Proyek Terkait di {{ $item->category->name }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @foreach ($relatedItems as $related)
                    <a href="{{ route('items.show', $related->slug) }}" class="bg-white rounded-2xl border border-[#DCE7F5] p-4 hover:shadow-md transition">
                        <div class="text-xs font-bold text-[#045DDA]">{{ $related->partner_name }}</div>
                        <div class="mt-1 font-extrabold text-sm text-[#181C1F]">{{ $related->title }}</div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
