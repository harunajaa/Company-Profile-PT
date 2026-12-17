@extends('layouts.admin')

@section('title', 'Pengaturan SMTP & Email')

@section('content')
<div class="flex-1 flex flex-col h-full overflow-hidden">

    <!-- Header -->
    <header class="px-8 py-4 border-b border-slate-700/50 bg-card shrink-0">
        <div>
            <h1 class="text-white text-2xl font-bold">Pengaturan SMTP &amp; Email</h1>
            <p class="text-slate-400 text-sm">Konfigurasi server email untuk pengiriman otomatis notifikasi jadwal konsultasi kepada klien</p>
        </div>
    </header>

    <!-- Content Body -->
    <div class="flex-1 overflow-y-auto p-8 space-y-8">

        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-5 py-4 rounded-lg flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-5 py-4 rounded-lg flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-5 py-4 rounded-lg">
                <p class="font-semibold mb-1">Terdapat kesalahan:</p>
                <ul class="list-disc list-inside text-xs space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Form: SMTP Server Configuration (8 cols) -->
            <div class="lg:col-span-8 bg-card rounded-xl border border-slate-700/50 p-6 md:p-8">
                
                <div class="flex items-center gap-3 pb-6 border-b border-slate-700/50 mb-6">
                    <div class="p-2.5 bg-blue-600/20 text-blue-400 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-white text-lg font-bold">Kredensial Server SMTP</h2>
                        <p class="text-slate-400 text-xs">Pastikan pengaturan ini sesuai dengan penyedia email Anda</p>
                    </div>
                </div>

                <form action="{{ route('admin.smtp.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Mail Mailer -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Driver Mailer</label>
                            <select name="mail_mailer" required class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm">
                                <option value="smtp" {{ $settings['mail_mailer'] === 'smtp' ? 'selected' : '' }}>SMTP (Kirim Email Sebenarnya)</option>
                                <option value="log" {{ $settings['mail_mailer'] === 'log' ? 'selected' : '' }}>Log (Simpan di storage/logs - Untuk Uji Coba Lokal)</option>
                            </select>
                            <p class="text-slate-400 text-[11px] mt-1">Pilih <strong>SMTP</strong> untuk mengirim email asli ke kotak masuk klien.</p>
                        </div>

                        <!-- Mail Host -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">SMTP Host</label>
                            <input type="text" name="mail_host" value="{{ old('mail_host', $settings['mail_host']) }}" required placeholder="Contoh: smtp.gmail.com"
                                class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm">
                            <p class="text-slate-400 text-[11px] mt-1">Gmail: <code>smtp.gmail.com</code> | Hosting: <code>mail.domain.com</code></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Mail Port -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">SMTP Port</label>
                            <input type="number" name="mail_port" value="{{ old('mail_port', $settings['mail_port']) }}" required placeholder="587 atau 465"
                                class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm">
                            <p class="text-slate-400 text-[11px] mt-1">Port TLS umum: <strong>587</strong> | Port SSL umum: <strong>465</strong></p>
                        </div>

                        <!-- Mail Encryption -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Enkripsi (Encryption)</label>
                            <select name="mail_encryption" class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm">
                                <option value="tls" {{ strtolower((string)$settings['mail_encryption']) === 'tls' ? 'selected' : '' }}>TLS (Direkomendasikan)</option>
                                <option value="ssl" {{ strtolower((string)$settings['mail_encryption']) === 'ssl' ? 'selected' : '' }}>SSL</option>
                                <option value="none" {{ in_array(strtolower((string)$settings['mail_encryption']), ['none', 'null', '']) ? 'selected' : '' }}>Tanpa Enkripsi (None)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Mail Username -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Username / Email Pengirim</label>
                            <input type="text" name="mail_username" value="{{ old('mail_username', $settings['mail_username']) }}" placeholder="alamat@gmail.com"
                                class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm">
                        </div>

                        <!-- Mail Password -->
                        <div x-data="{ show: false }">
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Password / App Password</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="mail_password" value="{{ old('mail_password', $settings['mail_password']) }}" placeholder="Password akun email atau 16-digit App Password"
                                    class="w-full bg-slate-800 text-white px-4 py-2.5 pr-10 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-white">
                                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                </button>
                            </div>
                            <p class="text-slate-400 text-[11px] mt-1">Jika memakai Gmail, gunakan <strong>Password Aplikasi (App Password)</strong> 16 digit.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-700/50">
                        <!-- From Address -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Alamat Email Pengirim (From Address)</label>
                            <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $settings['mail_from_address']) }}" required placeholder="info@indostorage.com"
                                class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm">
                            <p class="text-slate-400 text-[11px] mt-1">Email yang terlihat sebagai pengirim pada kotak masuk klien.</p>
                        </div>

                        <!-- From Name -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Pengirim (From Name)</label>
                            <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $settings['mail_from_name']) }}" required placeholder="PT Indostorage Solusi Teknologi"
                                class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm">
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Pengaturan SMTP</span>
                        </button>
                    </div>

                </form>

            </div>

            <!-- Right Column: Test Email & Panduan (4 cols) -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Test Email Card -->
                <div class="bg-card rounded-xl border border-slate-700/50 p-6">
                    <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-slate-700/50">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <h3 class="text-white text-base font-bold">Uji Coba Pengiriman Email</h3>
                    </div>

                    <p class="text-slate-400 text-xs mb-4 leading-relaxed">
                        Kirimkan satu email uji coba untuk memastikan host, port, username, dan password SMTP dapat terhubung dengan baik ke server.
                    </p>

                    <form action="{{ route('admin.smtp.test') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-slate-300 mb-1.5">Kirim Email Test ke:</label>
                            <input type="email" name="test_email" required placeholder="email.anda@gmail.com"
                                class="w-full bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-green-500 focus:ring-2 focus:ring-green-500/50 text-sm">
                        </div>

                        <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 rounded-lg transition text-sm shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span>Kirim Email Test</span>
                        </button>
                    </form>
                </div>

                <!-- Guide / Info Card -->
                <div class="bg-card rounded-xl border border-slate-700/50 p-6 text-xs text-slate-300 space-y-3">
                    <div class="flex items-center gap-2 text-yellow-400 font-bold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Panduan SMTP Gmail</span>
                    </div>
                    <p class="text-slate-400 leading-relaxed">
                        Jika menggunakan akun Gmail/Google Workspace:
                    </p>
                    <ol class="list-decimal list-inside space-y-1.5 text-slate-400 pl-1 leading-relaxed">
                        <li>Buka akun Google &rarr; tab <strong>Keamanan</strong> (Security).</li>
                        <li>Pastikan <strong>Verifikasi 2 Langkah</strong> aktif.</li>
                        <li>Cari menu <strong>Sandi Aplikasi</strong> (App Passwords).</li>
                        <li>Buat sandi aplikasi baru, salin <strong>16 karakter</strong> yang dihasilkan ke kolom Password di atas.</li>
                    </ol>
                </div>

            </div>

        </div>

    </div>

</div>
@endsection
