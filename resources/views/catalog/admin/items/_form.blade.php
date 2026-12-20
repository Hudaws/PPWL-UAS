<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <label for="title" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Judul Proyek *</label>
        <input type="text" id="title" name="title" value="{{ old('title', $item->title ?? '') }}" class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label for="category_id" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Kategori *</label>
        <select id="category_id" name="category_id" class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm bg-white">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $item->category_id ?? 0) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="partner_name" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Mitra / Instansi (Field Khusus Domain) *</label>
        <input type="text" id="partner_name" name="partner_name" value="{{ old('partner_name', $item->partner_name ?? '') }}" placeholder="Contoh: TRPL SV UGM / UMKM Kopi Merapi" class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label for="academic_year" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Tahun Ajaran *</label>
        <input type="text" id="academic_year" name="academic_year" value="{{ old('academic_year', $item->academic_year ?? '2026/2027') }}" class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label for="team_name" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Nama Tim</label>
        <input type="text" id="team_name" name="team_name" value="{{ old('team_name', $item->team_name ?? '') }}" class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm">
    </div>

    <div class="sm:col-span-2">
        <label for="summary" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Ringkasan Singkat</label>
        <input type="text" id="summary" name="summary" value="{{ old('summary', $item->summary ?? '') }}" class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm">
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Deskripsi Lengkap *</label>
        <textarea id="description" name="description" rows="4" class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm">{{ old('description', $item->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="repository_url" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">URL Repository</label>
        <input type="url" id="repository_url" name="repository_url" value="{{ old('repository_url', $item->repository_url ?? '') }}" placeholder="https://github.com/..." class="w-full rounded-xl border border-[#C8D8EC] px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label for="thumbnail" class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-1.5">Thumbnail (jpg/png/webp, maks 2 MB)</label>
        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="w-full rounded-xl border border-[#C8D8EC] bg-white px-3 py-2 text-sm">
        @if (!empty($item?->thumbnail))
            <div class="mt-2 flex items-center gap-3 text-xs text-[#486284]">
                <img src="{{ asset('storage/'.$item->thumbnail) }}" alt="Thumbnail" class="w-20 h-12 rounded-lg object-cover border border-[#DCE7F5]">
                <span class="truncate">{{ $item->thumbnail }}</span>
            </div>
        @endif
    </div>

    <div class="sm:col-span-2">
        <span class="block text-xs font-bold text-[#486284] uppercase tracking-wider mb-2">Tag Teknologi</span>
        @php
            $selectedTags = collect(old('tags', isset($item) ? $item->tags->pluck('id')->all() : []))->map(fn ($id) => (int) $id)->all();
        @endphp
        <div class="flex flex-wrap gap-2">
            @foreach ($tags as $tag)
                <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#C8D8EC] bg-[#F9FBFE] text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags, true))>
                    <span>{{ $tag->name }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="sm:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm font-semibold text-[#181C1F]">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked((bool) old('is_published', $item->is_published ?? true))>
            Tampilkan di katalog publik
        </label>
    </div>
</div>
