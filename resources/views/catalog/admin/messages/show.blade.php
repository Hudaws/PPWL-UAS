@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
<div class="mb-5">
    <a href="{{ route('post.messages.index') }}" class="text-xs font-bold text-[#045DDA] hover:underline">&larr; Kembali ke kotak masuk</a>
</div>

<div class="bg-white rounded-2xl border border-[#DCE7F5] shadow-sm p-6 sm:p-8 max-w-3xl">
    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#EDF3FA]">
        <div>
            <h1 class="text-xl font-extrabold text-[#181C1F]">{{ $message->subject }}</h1>
            <div class="text-sm text-[#486284] mt-1">
                <strong>{{ $message->name }}</strong> &lt;{{ $message->email }}&gt;
            </div>
        </div>
        <span class="text-xs font-semibold text-[#486284]">{{ $message->created_at?->format('d M Y, H:i') }}</span>
    </div>

    <div class="py-6 text-sm text-[#181C1F] leading-relaxed whitespace-pre-line">{{ $message->message }}</div>

    <div class="pt-4 border-t border-[#EDF3FA] flex items-center justify-between text-xs text-[#486284]">
        <span>Status: <strong class="text-emerald-700">Sudah dibaca</strong> {{ $message->read_at ? '('.$message->read_at->format('d M Y, H:i').')' : '' }}</span>
        <form method="POST" action="{{ route('post.messages.destroy', $message) }}" onsubmit="return confirm('Hapus pesan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3 py-1.5 rounded-lg text-red-600 font-bold hover:bg-red-50 cursor-pointer">Hapus Pesan</button>
        </form>
    </div>
</div>
@endsection
