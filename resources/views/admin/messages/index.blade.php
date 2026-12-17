@extends('layouts.admin')

@section('title', 'Kelola Pesan')

@section('content')
<header class="px-8 py-4 border-b border-slate-700/50 bg-card">
    <div>
        <h1 class="text-white text-2xl font-bold">Kelola Pesan</h1>
        <p class="text-slate-400 text-sm">Pesan dari halaman Contact Us</p>
    </div>
</header>

<div class="flex-1 overflow-y-auto p-8">
    
    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-card rounded-lg border border-slate-700/50">
        <div class="divide-y divide-slate-700/50">
            @forelse($messages as $msg)
                <div class="p-6 hover:bg-slate-800/30 transition {{ !$msg->is_read ? 'bg-blue-500/5' : '' }}">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-1">
                                <h3 class="text-white font-semibold">{{ $msg->name }}</h3>
                                @if(!$msg->is_read)
                                    <span class="px-2 py-0.5 bg-blue-500/20 text-blue-400 text-xs rounded">Unread</span>
                                @endif
                            </div>
                            <div class="flex gap-4 text-sm text-slate-400">
                                <span>{{ $msg->email }}</span>
                                @if($msg->phone)
                                    <span>{{ $msg->phone }}</span>
                                @endif
                                @if($msg->company)
                                    <span>{{ $msg->company }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.messages.show', $msg->id) }}" 
                                class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition">
                                Lihat
                            </a>
                            <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Yakin hapus pesan?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-sm rounded transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    @if($msg->subject)
                        <p class="text-slate-300 text-sm font-medium mb-2">{{ $msg->subject }}</p>
                    @endif
                    <p class="text-slate-400 text-sm line-clamp-2">{{ $msg->message }}</p>
                    <p class="text-slate-500 text-xs mt-2">{{ $msg->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <div class="p-12 text-center text-slate-500">Tidak ada pesan</div>
            @endforelse
        </div>

        <div class="px-6 py-4 border-t border-slate-700/50">
            {{ $messages->links() }}
        </div>
    </div>
</div>
@endsection
