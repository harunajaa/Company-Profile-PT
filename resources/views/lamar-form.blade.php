@extends('layouts.app')

@section('title', __('career.apply'))

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-20 px-6">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-xl p-8 border border-slate-200">
        
        @if(isset($user) && $user)
            <div class="mb-6 p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-sm flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-slate-800">Login sebagai: {{ $user->name }}</p>
                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>
                <a href="{{ route('pelamar.dashboard') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 underline">
                    Dashboard &rarr;
                </a>
            </div>
        @endif

        <h1 class="text-3xl font-extrabold text-slate-900 mb-2">{{ __('career.apply') }}</h1>
        <p class="text-slate-600 mb-6 text-sm">Lengkapi formulir di bawah untuk melamar posisi yang tersedia di PT Indostorage Solusi Teknologi</p>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 px-5 py-4 rounded-xl mb-6 shadow-sm">
                <div class="flex items-start gap-2.5">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="text-sm leading-relaxed">
                        <p class="font-bold text-emerald-950 mb-1">Lamaran Berhasil Dikirim</p>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="bg-red-50 border border-red-300 text-red-800 px-5 py-4 rounded-xl mb-6 shadow-sm">
                <div class="flex items-center gap-2 font-bold mb-1">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Pengajuan Lamaran Belum Dapat Diproses:</span>
                </div>
                <ul class="list-disc list-inside text-sm space-y-1 pl-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $availablePositions = $availablePositions ?? [
                'System Engineer',
                'DevOps Engineer',
                'Security Engineer',
            ];
            $isBlocked = isset($eligibility) && ($eligibility['allowed'] ?? true) === false;
            $blockReason = $eligibility['reason'] ?? null;
        @endphp

        @if($isBlocked)
            <div class="bg-amber-50 border border-amber-300 text-amber-900 p-5 rounded-xl mb-6">
                <p class="font-bold text-base mb-1">
                    @if($blockReason === 'cooldown')
                        Masa Tunggu Lamar Ulang Masih Berlangsung
                    @elseif($blockReason === 'accepted')
                        Anda Sudah Dinyatakan Diterima
                    @else
                        Anda Masih Memiliki Lamaran Aktif
                    @endif
                </p>
                <p class="text-xs text-amber-800 leading-relaxed">
                    {{ $eligibility['message'] }}
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('pelamar.dashboard') }}" class="inline-block px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-xs font-bold transition shadow">
                        Kembali ke Dashboard
                    </a>
                    <a href="{{ route('pelamar.history') }}" class="inline-block px-4 py-2 bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 rounded-lg text-xs font-bold transition">
                        Lihat Riwayat Lamaran
                    </a>
                </div>
            </div>
        @endif

        <form action="{{ route('lamar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required 
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required 
                    {{ isset($user) && $user ? 'readonly' : '' }}
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm {{ isset($user) && $user ? 'bg-slate-100 text-slate-600 cursor-not-allowed' : '' }}">
                @if(isset($user) && $user)
                    <p class="text-xs text-slate-500 mt-1">Terkunci ke akun Anda yang sedang aktif</p>
                @else
                    <p class="text-xs text-slate-500 mt-1">Akun login Portal Pelamar akan diaktifkan &amp; dikirim ke email ini setelah CV Anda lolos validasi admin.</p>
                @endif
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor WhatsApp *</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" required 
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm"
                    placeholder="08xxxxxxxxxx">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Posisi yang Dilamar *</label>
                <select name="job_position" required {{ $isBlocked ? 'disabled' : '' }}
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm @error('job_position') border-red-500 bg-red-50/40 @enderror">
                    <option value="">-- Pilih Posisi Pekerjaan --</option>
                    @foreach($availablePositions as $pos)
                        <option value="{{ $pos }}" {{ old('job_position') === $pos ? 'selected' : '' }}>
                            {{ $pos }}
                        </option>
                    @endforeach
                </select>
                @error('job_position')
                    <p class="text-xs text-red-600 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
                <p class="text-xs text-slate-500 mt-1">Setiap pelamar maksimal memiliki 1 lamaran aktif dalam satu waktu.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Upload CV (PDF) *</label>
                <input type="file" name="cv" accept=".pdf" required {{ $isBlocked ? 'disabled' : '' }}
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                <p class="text-xs text-slate-500 mt-1">Maksimal 2MB, wajib berupa berkas PDF asli yang valid (divalidasi oleh admin).</p>
            </div>

            <div class="pt-4">
                <button type="submit" {{ $isBlocked ? 'disabled' : '' }}
                    class="w-full {{ $isBlocked ? 'bg-slate-400 cursor-not-allowed' : 'bg-red-600 hover:bg-red-700 shadow-md hover:shadow-lg' }} text-white font-semibold py-3 px-6 rounded-lg transition duration-200 text-sm">
                    {{ $isBlocked ? 'Belum Dapat Mengajukan Lamaran Baru' : 'Kirim Lamaran Pekerjaan' }}
                </button>
            </div>

            @guest
                <p class="text-sm text-slate-600 text-center mt-4">
                    Sudah punya akun pelamar? <a href="{{ route('login') }}" class="text-red-600 font-semibold hover:underline">Login di sini</a>
                </p>
            @endguest
        </form>
    </div>
</div>
@endsection
