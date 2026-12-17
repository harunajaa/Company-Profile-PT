@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
<header class="px-8 py-4 border-b border-slate-700/50 bg-card flex justify-between items-center">
    <div>
        <h1 class="text-white text-2xl font-bold">Detail Pesan</h1>
    </div>
    <a href="{{ route('admin.messages.index') }}" class="text-slate-400 hover:text-white">
        ← Kembali
    </a>
</header>

<div class="flex-1 overflow-y-auto p-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-card rounded-lg border border-slate-700/50 p-8">
            <div class="mb-6 pb-6 border-b border-slate-700/50">
                <h2 class="text-2xl font-bold text-white mb-4">{{ $message->name }}</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-slate-400">Email:</span>
                        <span class="text-white ml-2">{{ $message->email }}</span>
                    </div>
                    @if($message->phone)
                        <div>
                            <span class="text-slate-400">Phone:</span>
                            <span class="text-white ml-2">{{ $message->phone }}</span>
                        </div>
                    @endif
                    @if($message->company)
                        <div>
                            <span class="text-slate-400">Company:</span>
                            <span class="text-white ml-2">{{ $message->company }}</span>
                        </div>
                    @endif
                    <div>
                        <span class="text-slate-400">Tanggal:</span>
                        <span class="text-white ml-2">{{ $message->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>

            @if($message->subject)
                <div class="mb-6">
                    <h3 class="text-slate-400 text-sm mb-2">Subject</h3>
                    <p class="text-white font-semibold">{{ $message->subject }}</p>
                </div>
            @endif

            <div>
                <h3 class="text-slate-400 text-sm mb-2">Pesan</h3>
                <div class="bg-slate-800/50 p-4 rounded-lg">
                    <p class="text-slate-200 leading-relaxed whitespace-pre-wrap">{{ $message->message }}</p>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <a href="mailto:{{ $message->email }}" 
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                    Reply via Email
                </a>
                <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Yakin hapus pesan?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                        Hapus Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
