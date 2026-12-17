@php
    use App\Services\ApplicationStatusService;

    // Gabungkan riwayat status dan log email ke dalam satu linimasa terurut kronologis
    $timeline = collect();

    foreach ($histories as $h) {
        $timeline->push([
            'timestamp' => $h->changed_at ?? $h->created_at,
            'actor' => $h->actor_name ?: 'Sistem',
            'type' => 'history',
            'action' => $h->action,
            'status' => $h->status,
            'details' => $h->details ?: 'Status diubah ke ' . $h->status,
            'email_log' => null,
        ]);
    }

    foreach ($emailLogs as $email) {
        $timeline->push([
            'timestamp' => $email->sent_at ?? $email->created_at,
            'actor' => 'Sistem Notifikasi',
            'type' => 'email',
            'action' => 'email_' . $email->status,
            'status' => null,
            'details' => "Email ke {$email->recipient}: {$email->subject}" . ($email->status === 'failed' ? " (Gagal: {$email->error})" : " (Berhasil terkirim)"),
            'email_log' => $email,
        ]);
    }

    $sortedTimeline = $timeline->sortByDesc('timestamp');
@endphp

<div class="space-y-4">
    <div class="pb-3 border-b border-slate-700/60 flex items-center justify-between">
        <div>
            <h3 class="text-white font-semibold text-base">Riwayat &amp; Log Peristiwa</h3>
            <p class="text-xs text-slate-400 mt-0.5">{{ $application->job_position }} · {{ $application->candidate_name }}</p>
        </div>
        <span class="text-xs text-slate-400 bg-slate-800 px-2.5 py-1 rounded border border-slate-700">
            {{ $sortedTimeline->count() }} catatan
        </span>
    </div>

    @if($sortedTimeline->isEmpty())
        <div class="py-8 text-center text-slate-500 text-sm">
            Belum ada riwayat aktivitas untuk lamaran ini.
        </div>
    @else
        <div class="space-y-4 max-h-[70vh] overflow-y-auto pr-1">
            @foreach($sortedTimeline as $item)
                @php
                    $isEmail = ($item['type'] === 'email');
                    $isFailedEmail = ($isEmail && $item['email_log']?->status === 'failed');
                    $isReschedule = in_array($item['action'], ['reschedule_requested', 'reschedule_rejected_keep_schedule']);
                    $isAttendance = str_contains($item['action'], 'attendance');
                @endphp
                <div class="p-3.5 rounded-lg border {{ $isFailedEmail ? 'bg-red-950/20 border-red-800/40' : ($isReschedule ? 'bg-amber-950/20 border-amber-800/40' : 'bg-slate-800/50 border-slate-700/60') }} space-y-2">
                    
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-slate-300">{{ $item['actor'] }}</span>
                            @if($isEmail)
                                @if($isFailedEmail)
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-red-900/40 text-red-400 border border-red-700/50">Email gagal</span>
                                @else
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-900/40 text-emerald-400 border border-emerald-700/50">Email terkirim</span>
                                @endif
                            @elseif($isReschedule)
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-900/40 text-amber-400 border border-amber-700/50">Jadwal ulang</span>
                            @elseif($isAttendance)
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-blue-900/40 text-blue-400 border border-blue-700/50">Kehadiran</span>
                            @endif
                        </div>
                        <span class="text-slate-400 text-[11px]" title="{{ $item['timestamp'] ? ApplicationStatusService::formatDateTime($item['timestamp']) : '-' }}">
                            {{ $item['timestamp'] ? ApplicationStatusService::formatRelative($item['timestamp']) : '-' }}
                        </span>
                    </div>

                    <p class="text-xs text-slate-200 leading-relaxed">
                        {{ $item['details'] }}
                    </p>

                    @if($isFailedEmail && $item['email_log'])
                        <div class="pt-2 flex items-center justify-between border-t border-red-800/30">
                            <span class="text-[11px] text-red-400">Pemberitahuan belum diterima</span>
                            <form action="{{ route('admin.applications.email.resend', $item['email_log']->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="px-2.5 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-[11px] font-semibold transition">
                                    Kirim ulang
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            @endforeach
        </div>
    @endif
</div>
