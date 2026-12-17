@extends('layouts.admin')

@section('title', 'Pengaturan Rekrutmen')

@section('content')
<div class="flex-1 flex flex-col h-full overflow-hidden" x-data="{
    templates: {{ json_encode($settings['note_templates']) }},
    picName: @js($settings['default_pic_name']),
    picPhone: @js($settings['default_pic_phone']),
    estimationDays: @js($settings['decision_estimation_days']),
    addTemplate() {
        this.templates.push('');
        this.$nextTick(() => {
            const inputs = document.querySelectorAll('.template-input');
            if (inputs.length > 0) {
                inputs[inputs.length - 1].focus();
            }
        });
    },
    removeTemplate(index) {
        if (this.templates.length <= 1) {
            alert('Minimal harus ada satu template catatan.');
            return;
        }
        this.templates.splice(index, 1);
    }
}">

    <!-- Top Header -->
    <header class="px-8 py-5 border-b border-slate-700/60 bg-card shrink-0">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('admin.applications.index') }}" class="text-xs font-medium text-slate-400 hover:text-blue-400 transition flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>Kembali ke Kelola Lamaran</span>
                    </a>
                    <span class="text-slate-600">/</span>
                    <span class="text-xs text-slate-400 font-medium">Pengaturan</span>
                </div>
                <h1 class="text-white text-2xl font-bold tracking-tight flex items-center gap-2.5">
                    <span class="p-1.5 rounded-lg bg-blue-600/20 text-blue-400 border border-blue-500/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    </span>
                    <span>Pengaturan Rekrutmen</span>
                </h1>
                <p class="text-slate-400 text-xs mt-1">Konfigurasi data standar PIC, pesan persiapan seleksi, estimasi pengumuman, dan template catatan cepat</p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.applications.index') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-lg text-xs font-semibold border border-slate-700 transition">
                    Batal
                </a>
                <button type="button" @click="$refs.settingsForm.submit()"
                    class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold transition flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Scrollable Content -->
    <div class="flex-1 overflow-y-auto p-8 max-w-5xl mx-auto w-full space-y-6">
        
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 px-5 py-3.5 rounded-xl flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-5 py-4 rounded-xl text-xs space-y-2">
                <p class="font-semibold text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Penyimpanan gagal, silakan periksa isian form:</span>
                </p>
                <ul class="list-disc list-inside space-y-1 pl-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form x-ref="settingsForm" action="{{ route('admin.recruitment_settings.update') }}" method="POST" class="space-y-6">
            @csrf

            <!-- 1. Card: Kontak & Penanggung Jawab (PIC) -->
            <div class="bg-card rounded-xl border border-slate-700/60 overflow-hidden shadow-sm">
                <div class="px-6 py-4 border-b border-slate-700/60 bg-slate-800/40 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-md bg-blue-500/10 text-blue-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-white font-semibold text-sm">Kontak &amp; Penanggung Jawab (PIC)</h2>
                            <p class="text-slate-400 text-xs">Data kontak resmi yang akan otomatis diisikan pada form jadwal wawancara</p>
                        </div>
                    </div>
                    <span class="text-[11px] font-medium text-slate-400 bg-slate-800 px-2.5 py-1 rounded border border-slate-700">
                        Otomatis terisi di modal admin
                    </span>
                </div>

                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        
                        <!-- Nama PIC -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wide mb-1.5">
                                Default Nama PIC <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="default_pic_name" x-model="picName" value="{{ old('default_pic_name', $settings['default_pic_name']) }}" required
                                placeholder="Contoh: Tim Rekrutmen PT Indostorage Solusi Teknologi"
                                class="w-full bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition">
                            <p class="text-[11px] text-slate-400 mt-1">Nama staf atau nama tim yang menjadi kontak utama sesi seleksi.</p>
                        </div>

                        <!-- No. Telepon PIC -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wide mb-1.5">
                                Default Nomor Telepon PIC <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="default_pic_phone" x-model="picPhone" value="{{ old('default_pic_phone', $settings['default_pic_phone']) }}" required
                                placeholder="0895321083074"
                                class="w-full bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition">
                            <p class="text-[11px] text-slate-400 mt-1">Gunakan nomor aktif untuk integrasi tombol WhatsApp "Tanya HRD" di portal kandidat.</p>
                        </div>

                    </div>

                    <!-- Email HRD Fallback -->
                    <div class="pt-2 border-t border-slate-700/50">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wide mb-1.5">
                            Email HRD (Cadangan Tombol Tanya HRD) <span class="text-red-400">*</span>
                        </label>
                        <input type="email" name="hr_email" value="{{ old('hr_email', $settings['hr_email']) }}" required
                            placeholder="hrd@indostorage.co.id"
                            class="w-full max-w-md bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition">
                        <p class="text-[11px] text-slate-400 mt-1">Jika sewaktu-waktu nomor telepon PIC tidak diisi, tautan tanya HRD di portal pelamar otomatis beralih ke email ini.</p>
                    </div>

                    <!-- Pratinjau Interaktif Mini -->
                    <div class="p-3.5 bg-slate-800/60 rounded-lg border border-slate-700/60 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2 text-slate-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>Pratinjau tampilan ke kandidat:</span>
                            <strong class="text-white" x-text="picName || 'Tim Rekrutmen'"></strong>
                            <span class="text-slate-400 font-mono" x-text="'(' + (picPhone || '-') + ')'"></span>
                        </div>
                        <span class="text-[11px] text-blue-400 font-medium">WhatsApp Link Aktif</span>
                    </div>

                </div>
            </div>

            <!-- 2. Card: Informasi Seleksi & Estimasi Keputusan -->
            <div class="bg-card rounded-xl border border-slate-700/60 overflow-hidden shadow-sm">
                <div class="px-6 py-4 border-b border-slate-700/60 bg-slate-800/40 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-md bg-purple-500/10 text-purple-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <div>
                            <h2 class="text-white font-semibold text-sm">Informasi Seleksi &amp; Estimasi Keputusan</h2>
                            <p class="text-slate-400 text-xs">Instruksi bawaan untuk peserta seleksi dan parameter durasi evaluasi</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    
                    <!-- Teks Persiapan Bawaan -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wide mb-1.5">
                            Teks Yang Perlu Dibawa / Disiapkan <span class="text-red-400">*</span>
                        </label>
                        <textarea name="default_preparation" rows="3" required
                            class="w-full bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition resize-none">{{ old('default_preparation', $settings['default_preparation']) }}</textarea>
                        <p class="text-[11px] text-slate-400 mt-1">Muncul otomatis di kartu jadwal seleksi pelamar saat jadwal dibuat.</p>
                    </div>

                    <!-- Estimasi Hasil Keputusan -->
                    <div class="pt-2 border-t border-slate-700/50">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wide mb-1.5">
                            Estimasi Hasil Keputusan Akhir <span class="text-red-400">*</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="text" name="decision_estimation_days" x-model="estimationDays" value="{{ old('decision_estimation_days', $settings['decision_estimation_days']) }}" required
                                placeholder="3-5 hari kerja"
                                class="w-full max-w-xs bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition">
                            <span class="text-xs text-slate-400">Contoh: <code class="text-slate-300 bg-slate-800 px-1.5 py-0.5 rounded">3-5 hari kerja</code></span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Teks ini langsung dipakai pada **Baris Ringkasan** dan **Tahap 4 (Hasil Akhir)** di visual stepper portal kandidat.</p>
                    </div>

                    <!-- Masa Tunggu Lamaran Ulang (Cooldown Penolakan) -->
                    <div class="pt-4 border-t border-slate-700/50">
                        <label for="reapply_cooldown_days" class="block text-xs font-semibold text-slate-300 uppercase tracking-wide mb-1.5">
                            Masa Tunggu Lamar Ulang Setelah Ditolak (Hari) <span class="text-red-400">*</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="number" id="reapply_cooldown_days" name="reapply_cooldown_days" min="0" max="365"
                                value="{{ old('reapply_cooldown_days', $settings['reapply_cooldown_days']) }}" required
                                class="w-36 bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition">
                            <span class="text-xs text-slate-400">Hari kalender (default: <code class="text-slate-300 bg-slate-800 px-1.5 py-0.5 rounded">7</code> hari, isi <code class="text-slate-300 bg-slate-800 px-1.5 py-0.5 rounded">0</code> untuk tanpa masa tunggu)</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Pelamar yang berstatus <strong>Tidak lolos</strong> harus menunggu durasi hari ini sebelum dapat mengajukan lamaran baru.</p>
                    </div>

                </div>
            </div>

            <!-- 3. Card: Template Catatan Cepat untuk Pelamar -->
            <div class="bg-card rounded-xl border border-slate-700/60 overflow-hidden shadow-sm">
                <div class="px-6 py-4 border-b border-slate-700/60 bg-slate-800/40 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-md bg-amber-500/10 text-amber-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-white font-semibold text-sm">Daftar Template Catatan untuk Pelamar</h2>
                            <p class="text-slate-400 text-xs">Pilihan catatan siap pakai yang muncul pada dropdown "Pakai template" di modal kelola</p>
                        </div>
                    </div>

                    <button type="button" @click="addTemplate()"
                        class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold transition flex items-center gap-1.5 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah template</span>
                    </button>
                </div>

                <div class="p-6 space-y-3">
                    <template x-for="(tmpl, idx) in templates" :key="idx">
                        <div class="flex items-center gap-3 p-2 bg-slate-800/50 rounded-lg border border-slate-700/70 hover:border-slate-600 transition">
                            <span class="w-6 h-6 rounded-full bg-slate-700 text-slate-300 font-semibold text-xs flex items-center justify-center shrink-0" x-text="idx + 1"></span>
                            
                            <input type="text" :name="'note_templates[' + idx + ']'" x-model="templates[idx]" required
                                placeholder="Tuliskan isi template instruksi atau catatan singkat..."
                                class="template-input flex-1 bg-slate-800 text-white px-3 py-2 rounded-md border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition">
                            
                            <button type="button" @click="removeTemplate(idx)"
                                class="p-2 text-slate-400 hover:text-red-400 hover:bg-red-950/30 rounded-md transition" title="Hapus template">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </template>

                    <p class="text-[11px] text-slate-400 pt-1">
                        Memilih template di modal kelola akan otomatis mengisi textarea tanpa menimpa format yang sudah ada.
                    </p>
                </div>
            </div>

            <!-- Bottom Floating/Fixed Bar -->
            <div class="pt-4 flex items-center justify-between border-t border-slate-700/60">
                <a href="{{ route('admin.applications.index') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-200 transition">
                    Batalkan dan kembali
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold transition flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Pengaturan Rekrutmen</span>
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
