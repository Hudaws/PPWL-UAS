@extends('layouts.admin')

@section('title', 'Kelola Proyek (Items)')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#181C1F]">Kelola Proyek (Items)</h1>
        <p class="text-sm text-[#486284]">Tambah, edit thumbnail &amp; galeri, serta hapus proyek katalog.</p>
    </div>
    <a href="{{ route('post.items.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#045DDA] text-white text-sm font-bold hover:bg-[#0773DF] transition">
        + Tambah Proyek
    </a>
</div>

<form method="GET" action="{{ route('post.items.index') }}" class="mb-4 flex gap-2">
    <input
        type="text"
        name="search"
        value="{{ $search }}"
        placeholder="Cari judul atau mitra..."
        class="w-full max-w-sm rounded-xl border border-[#C8D8EC] bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0773DF]/30"
    >
    <button type="submit" class="px-4 py-2 rounded-xl bg-[#E6F1FC] text-[#045DDA] text-sm font-bold hover:bg-[#DCE7F5] cursor-pointer">Cari</button>
</form>

<div class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-[#F5F8FC] text-[#486284] text-xs uppercase tracking-wider">
            <tr>
                <th class="px-4 py-3">Proyek</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Mitra</th>
                <th class="px-4 py-3">Galeri</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#EDF3FA]">
            @forelse ($items as $item)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if ($item->thumbnail)
                                <img src="{{ asset('storage/'.$item->thumbnail) }}" alt="{{ $item->title }}" class="w-14 h-10 rounded-lg object-cover border border-[#DCE7F5] shrink-0">
                            @else
                                <div class="w-14 h-10 rounded-lg bg-[#E6F1FC] flex items-center justify-center text-[10px] font-bold text-[#486284] shrink-0">N/A</div>
                            @endif
                            <div>
                                <div class="font-bold text-[#181C1F]">{{ $item->title }}</div>
                                <div class="text-xs text-[#486284]">{{ $item->academic_year }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 font-medium text-[#486284]">{{ $item->category->name }}</td>
                    <td class="px-4 py-3 font-semibold text-[#045DDA]">{{ $item->partner_name }}</td>
                    <td class="px-4 py-3 text-[#486284]">{{ $item->images_count }} foto</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $item->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $item->is_published ? 'Publik' : 'Draft' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('post.items.edit', $item) }}" class="text-[#045DDA] font-bold hover:underline mr-3">Edit</a>
                        <form method="POST" action="{{ route('post.items.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus proyek ini beserta gambarnya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-[#486284]">Tidak ada data proyek.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">
    {{ $items->links() }}
</div>
@endsection
