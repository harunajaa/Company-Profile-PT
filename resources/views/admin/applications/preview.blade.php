@extends('layouts.admin')

@section('title', 'Lihat Sebagai Pelamar - ' . ($user?->name ?? $application->candidate_name))

@section('content')
<div class="flex-1 flex flex-col h-full overflow-hidden">
    <header class="px-8 py-4 border-b border-slate-700/50 bg-card flex items-center justify-between">
        <div>
            <h1 class="text-white text-2xl font-bold">Pratinjau Pelamar</h1>
            <p class="text-slate-400 text-sm">Menampilkan visual antarmuka tepat seperti yang dilihat oleh pelamar</p>
        </div>
        <a href="{{ route('admin.applications.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white text-xs font-semibold rounded-lg transition">
            Kembali ke kelola lamaran
        </a>
    </header>

    <div class="flex-1 overflow-y-auto p-8 max-w-5xl mx-auto w-full">
        @include('admin.applications.preview_partial', [
            'application' => $application,
            'statusData' => $statusData,
            'user' => $user
        ])
    </div>
</div>
@endsection
