@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-[#181C1F]">Pesan Masuk</h1>
    <p class="text-sm text-[#486284]">Daftar pesan dari form kontak publik <code class="px-1.5 py-0.5 rounded bg-[#E6F1FC] text-[#045DDA] font-semibold">/contact</code>.</p>
</div>

<div class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm divide-y divide-[#EDF3FA]">
    @forelse ($messages as $msg)
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $msg->is_read ? '' : 'bg-[#F0F7FF]' }}">
            <div>
                <div class="flex items-center gap-2">
                    @if (! $msg->is_read)
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">Baru</span>
                    @endif
                    <a href="{{ route('post.messages.show', $msg) }}" class="font-extrabold text-sm text-[#181C1F] hover:text-[#045DDA]">
                        {{ $msg->subject }}
                    </a>
                </div>
                <div class="text-xs text-[#486284] mt-1">
                    Dari <strong>{{ $msg->name }}</strong> ({{ $msg->email }}) &middot; {{ $msg->created_at?->diffForHumans() }}
                </div>
            </div>

            <div class="flex items-center gap-3 text-xs">
                <a href="{{ route('post.messages.show', $msg) }}" class="font-bold text-[#045DDA] hover:underline">Baca</a>
                <form method="POST" action="{{ route('post.messages.destroy', $msg) }}" onsubmit="return confirm('Hapus pesan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="p-10 text-center text-sm text-[#486284]">Belum ada pesan masuk.</div>
    @endforelse
</div>

<div class="mt-5">
    {{ $messages->links() }}
</div>
@endsection
