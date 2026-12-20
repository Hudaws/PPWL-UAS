@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-[#181C1F]">Kelola Kategori</h1>
    <p class="text-sm text-[#486284]">Setiap perubahan kategori otomatis memanggil <code class="px-1.5 py-0.5 rounded bg-[#E6F1FC] text-[#045DDA] font-semibold">Cache::forget('catalog_categories')</code>.</p>
</div>

<form method="POST" action="{{ route('post.categories.store') }}" class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm p-5 mb-6 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
    @csrf
    <div class="sm:col-span-4">
        <label class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1">Nama Kategori Baru</label>
        <input type="text" name="name" required placeholder="Mis. Game Development" class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2 text-sm">
    </div>
    <div class="sm:col-span-6">
        <label class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1">Deskripsi</label>
        <input type="text" name="description" placeholder="Deskripsi singkat kategori..." class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2 text-sm">
    </div>
    <div class="sm:col-span-2">
        <button type="submit" class="w-full px-4 py-2 rounded-xl bg-[#045DDA] text-white text-sm font-bold hover:bg-[#0773DF] cursor-pointer">Tambah</button>
    </div>
</form>

<div class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm divide-y divide-[#EDF3FA]">
    @foreach ($categories as $category)
        <div class="p-4 flex flex-col lg:flex-row lg:items-center gap-3">
            <form method="POST" action="{{ route('post.categories.update', $category) }}" class="flex-1 grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $category->name }}" required class="sm:col-span-4 rounded-xl border border-[#C8D8EC] px-3 py-2 text-sm font-semibold">
                <input type="text" name="description" value="{{ $category->description }}" class="sm:col-span-5 rounded-xl border border-[#C8D8EC] px-3 py-2 text-sm">
                <span class="sm:col-span-1 text-xs font-semibold text-[#486284] text-center">{{ $category->items_count }} item</span>
                <button type="submit" class="sm:col-span-2 px-3 py-2 rounded-xl bg-[#E6F1FC] text-[#045DDA] text-xs font-bold hover:bg-[#DCE7F5] cursor-pointer">Simpan</button>
            </form>
            <form method="POST" action="{{ route('post.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini? Semua item terkait juga ikut terhapus.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-2 rounded-xl text-red-600 text-xs font-bold hover:bg-red-50 cursor-pointer">Hapus</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
