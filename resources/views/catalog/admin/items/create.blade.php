@extends('layouts.admin')

@section('title', 'Tambah Proyek')

@section('content')
<div class="mb-6">
    <a href="{{ route('post.items.index') }}" class="text-xs font-bold text-[#045DDA] hover:underline">&larr; Kembali ke daftar proyek</a>
    <h1 class="text-2xl font-extrabold text-[#181C1F] mt-1">Tambah Proyek Baru</h1>
</div>

<form method="POST" action="{{ route('post.items.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm p-6 space-y-6">
    @csrf
    @include('catalog.admin.items._form', ['item' => null])

    <div class="flex justify-end gap-2 pt-3 border-t border-[#EDF3FA]">
        <a href="{{ route('post.items.index') }}" class="px-4 py-2.5 rounded-xl border border-[#C8D8EC] text-sm font-semibold text-[#486284]">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#045DDA] text-white text-sm font-bold hover:bg-[#0773DF] cursor-pointer">Simpan Proyek</button>
    </div>
</form>
@endsection
