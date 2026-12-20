@extends('layouts.admin')

@section('title', 'Edit Proyek')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
    <div>
        <a href="{{ route('post.items.index') }}" class="text-xs font-bold text-[#045DDA] hover:underline">&larr; Kembali ke daftar proyek</a>
        <h1 class="text-2xl font-extrabold text-[#181C1F] mt-1">Edit Proyek: {{ $item->title }}</h1>
    </div>
    <a href="{{ route('items.show', $item->slug) }}" target="_blank" class="text-xs font-bold text-[#045DDA] hover:underline">Lihat halaman publik &rarr;</a>
</div>

<form method="POST" action="{{ route('post.items.update', $item) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm p-6 space-y-6 mb-8">
    @csrf
    @method('PUT')
    @include('catalog.admin.items._form', ['item' => $item])

    <div class="flex justify-end gap-2 pt-3 border-t border-[#EDF3FA]">
        <a href="{{ route('post.items.index') }}" class="px-4 py-2.5 rounded-xl border border-[#C8D8EC] text-sm font-semibold text-[#486284]">Kembali</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#045DDA] text-white text-sm font-bold hover:bg-[#0773DF] cursor-pointer">Perbarui Proyek</button>
    </div>
</form>

<section class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm p-6">
    <h2 class="text-lg font-extrabold text-[#181C1F] mb-1">Galeri Gambar Proyek</h2>
    <p class="text-xs text-[#486284] mb-4">Unggah satu atau beberapa gambar dokumentasi untuk ditampilkan di halaman detail publik.</p>

    <form method="POST" action="{{ route('post.items.images.store', $item) }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end mb-6">
        @csrf
        <div class="sm:col-span-5">
            <label for="images" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1">Pilih Gambar *</label>
            <input type="file" id="images" name="images[]" multiple accept="image/*" required class="w-full rounded-xl border border-[#C8D8EC] px-3 py-2 text-sm bg-white">
        </div>
        <div class="sm:col-span-5">
            <label for="caption" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1">Keterangan (opsional)</label>
            <input type="text" id="caption" name="caption" placeholder="Mis. Tampilan dashboard utama" class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm">
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-[#045DDA] text-white text-sm font-bold hover:bg-[#0773DF] cursor-pointer">Unggah</button>
        </div>
    </form>

    @if ($item->images->isEmpty())
        <p class="text-sm text-[#486284]">Belum ada gambar di galeri proyek ini.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($item->images as $image)
                <div class="rounded-2xl border border-[#DCE7F5] overflow-hidden bg-[#F9FBFE]">
                    <img src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->caption ?: $item->title }}" class="w-full aspect-[16/10] object-cover">
                    <div class="p-3 flex items-center justify-between gap-2 text-xs">
                        <span class="truncate text-[#486284] font-medium">{{ $image->caption ?: basename($image->image_path) }}</span>
                        <form method="POST" action="{{ route('post.items.images.destroy', [$item, $image]) }}" onsubmit="return confirm('Hapus gambar galeri ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
