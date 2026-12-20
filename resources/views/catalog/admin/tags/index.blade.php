@extends('layouts.admin')

@section('title', 'Kelola Tag')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-[#181C1F]">Kelola Tag Teknologi</h1>
    <p class="text-sm text-[#486284]">Tag berelasi many-to-many dengan proyek melalui tabel pivot <code class="px-1.5 py-0.5 rounded bg-[#E6F1FC] text-[#045DDA] font-semibold">item_tag</code>.</p>
</div>

<form method="POST" action="{{ route('post.tags.store') }}" class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm p-5 mb-6 flex flex-col sm:flex-row gap-3">
    @csrf
    <input type="text" name="name" required placeholder="Nama tag baru (mis. Next.js)" class="flex-1 rounded-xl border border-[#C8D8EC] px-3.5 py-2 text-sm">
    <button type="submit" class="px-5 py-2 rounded-xl bg-[#045DDA] text-white text-sm font-bold hover:bg-[#0773DF] cursor-pointer">Tambah Tag</button>
</form>

<div class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm divide-y divide-[#EDF3FA]">
    @foreach ($tags as $tag)
        <div class="p-4 flex flex-col sm:flex-row sm:items-center gap-3">
            <form method="POST" action="{{ route('post.tags.update', $tag) }}" class="flex-1 flex flex-col sm:flex-row gap-2 sm:items-center">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $tag->name }}" required class="flex-1 rounded-xl border border-[#C8D8EC] px-3 py-2 text-sm font-semibold">
                <span class="text-xs font-semibold text-[#486284] w-20">{{ $tag->items_count }} proyek</span>
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#E6F1FC] text-[#045DDA] text-xs font-bold hover:bg-[#DCE7F5] cursor-pointer">Simpan</button>
            </form>
            <form method="POST" action="{{ route('post.tags.destroy', $tag) }}" onsubmit="return confirm('Hapus tag ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-2 rounded-xl text-red-600 text-xs font-bold hover:bg-red-50 cursor-pointer">Hapus</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
