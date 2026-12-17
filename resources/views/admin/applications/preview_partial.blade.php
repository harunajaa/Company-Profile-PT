{{-- Partial preview yang merender ulang komponen persis portal kandidat --}}
<div class="space-y-6 text-slate-900 bg-slate-50 p-6 rounded-xl border border-slate-200">
    
    {{-- Header Pratinjau --}}
    <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1 pb-2 border-b border-slate-200">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-slate-200 text-slate-700 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Pratinjau Tampilan Portal Pelamar</span>
            </div>
            <h2 class="text-xl font-bold text-slate-900">
                {{ $user?->name ?? $application->candidate_name }}
            </h2>
            <p class="text-xs text-slate-600 mt-0.5">
                {{ $user?->email ?? $application->candidate_email }}
            </p>
        </div>
        <div class="text-xs text-slate-500 font-medium">
            PT Indostorage Solusi Teknologi
        </div>
    </div>

    {{-- 1. Baris Ringkasan Dinamis --}}
    @include('pelamar.components.summary-line', [
        'summaryText' => $statusData['summary_text']
    ])

    {{-- Kondisi Khusus: DITERIMA --}}
    @if($statusData['is_accepted'])
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 text-slate-800">
            <h3 class="text-lg font-semibold text-emerald-950">
                Anda diterima sebagai {{ $statusData['position'] }}
            </h3>
            <p class="text-sm text-slate-700 mt-1">
                Selamat, Anda telah berhasil menyelesaikan seluruh rangkaian seleksi dengan hasil memenuhi kualifikasi.
            </p>
        </div>
    @endif

    {{-- Kondisi Khusus: TIDAK LOLOS --}}
    @if($statusData['is_rejected'])
        <div class="bg-slate-100 border border-slate-200 rounded-xl p-6 text-slate-700">
            <p class="text-sm leading-relaxed text-slate-800 font-normal">
                Terima kasih telah mengikuti proses seleksi. Saat ini kami belum dapat melanjutkan lamaran Anda untuk posisi ini.
            </p>
        </div>
    @endif

    {{-- 2. Kartu Jadwal (Hanya jika status interview_scheduled) --}}
    @if($statusData['show_schedule_card'])
        @include('pelamar.components.schedule-card', [
            'app' => $application,
            'schedule' => $statusData['schedule'],
            'userName' => $user?->name ?? $application->candidate_name,
            'readOnly' => true,
        ])
    @endif

    {{-- 3. Kartu Berkas & Stepper Visual --}}
    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-xs space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">
                    {{ $application->job_position }}
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    Diajukan pada {{ $statusData['created_at_formatted'] }}
                </p>
            </div>
            @if($application->cv_file)
                <a href="{{ $application->cv_url }}" target="_blank"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-md transition min-h-[36px]">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Unduh CV</span>
                </a>
            @endif
        </div>

        {{-- Visual Stepper --}}
        <div>
            @include('pelamar.components.application-stepper', [
                'stepper' => $statusData['stepper']
            ])
        </div>

        {{-- Catatan HRD di bawah stepper (jika tidak ada kartu jadwal) --}}
        @if($statusData['show_note_below_stepper'])
            @include('pelamar.components.hr-note', [
                'note' => $statusData['hr_note']
            ])
        @endif
    </div>

</div>
