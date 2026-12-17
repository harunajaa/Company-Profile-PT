
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'app' => null,
    'schedule' => [],
    'userName' => '',
    'readOnly' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'app' => null,
    'schedule' => [],
    'userName' => '',
    'readOnly' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $appId = $app?->id ?? 1;
    $position = $app?->job_position ?? 'Posisi Rekrutmen';
    $stage = $schedule['stage'] ?? 'Tes & wawancara';
    $datetime = $schedule['datetime_formatted'] ?? '';
    $method = $schedule['method'] ?? 'Online';
    $location = $schedule['location'] ?? '';
    $preparation = $schedule['preparation'] ?? '';
    $picName = $schedule['pic_name'] ?? '';
    $picPhone = $schedule['pic_phone'] ?? '';
    $hrNote = $schedule['hr_note'] ?? '';
    $attStatus = $schedule['attendance_status'] ?? 'pending';
    $attBadge = $schedule['attendance_badge'] ?? [
        'label' => 'Belum dikonfirmasi',
        'class' => 'bg-amber-50 text-amber-800 border-amber-200',
    ];
    $isPast = !empty($schedule['is_past']);

    // WhatsApp / Email Link untuk Tanya HRD
    $cleanPicPhone = preg_replace('/[^0-9]/', '', preg_replace('/^0/', '62', $picPhone));
    $waText = urlencode("Halo, saya {$userName}, melamar posisi {$position}. Saya ingin bertanya tentang jadwal tes & wawancara.");
    if (!empty($cleanPicPhone)) {
        $contactUrl = "https://wa.me/{$cleanPicPhone}?text={$waText}";
        $contactIsWa = true;
    } else {
        $hrEmail = config('company.hr_email', 'hrd@indostorage.co.id');
        $contactUrl = "mailto:{$hrEmail}?subject=" . urlencode("Pertanyaan Jadwal Wawancara - {$position}") . "&body={$waText}";
        $contactIsWa = false;
    }

    // Google Calendar & .ICS
    $dtStart = $app?->interview_at ?: ($app?->interviewed_at ?? now()->setTime(14, 0));
    $dtEnd = $dtStart->copy()->addMinutes(60);
    $gCalUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE"
        . "&text=" . urlencode("Wawancara: {$position} - PT Indostorage Solusi Teknologi")
        . "&dates=" . gmdate('Ymd\THis\Z', $dtStart->timestamp) . "/" . gmdate('Ymd\THis\Z', $dtEnd->timestamp)
        . "&details=" . urlencode("Sesi {$stage} posisi {$position}.\nPIC: {$picName} ({$picPhone})\n" . ($hrNote ? "Catatan: {$hrNote}" : ""))
        . "&location=" . urlencode($location);
?>

<div x-data="{
    showRescheduleModal: false,
    rescheduleReason: '',
    attStatus: '<?php echo e($attStatus); ?>',
    toggleAttendance() {
        <?php if(!$readOnly): ?>
        fetch('<?php echo e(route('pelamar.attendance.confirm', $appId)); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            this.attStatus = data.attendance_confirmed ? 'confirmed' : 'pending';
        })
        .catch(() => {
            window.location.reload();
        });
        <?php endif; ?>
    }
}" class="bg-white border border-slate-200 rounded-xl p-6 shadow-xs">

    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
        <div>
            <?php if($isPast): ?>
                <h2 class="text-base font-semibold text-slate-800">Sesi telah berlangsung</h2>
                <p class="text-xs text-slate-500 mt-0.5">Waktu pelaksanaan sesi seleksi ini telah berlalu.</p>
            <?php else: ?>
                <h2 class="text-base font-semibold text-slate-900">Jadwal Sesi Mendatang</h2>
                <p class="text-xs text-slate-600 mt-0.5">Rincian jadwal seleksi lanjutan untuk posisi <?php echo e($position); ?></p>
            <?php endif; ?>
        </div>

        
        <div>
            <?php if($isPast): ?>
                <?php if($attStatus === 'confirmed'): ?>
                    <span class="text-xs text-slate-600 font-medium">Anda mengonfirmasi hadir</span>
                <?php endif; ?>
                
            <?php else: ?>
                <template x-if="attStatus === 'confirmed'">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        <span>Dikonfirmasi</span>
                    </span>
                </template>
                <template x-if="attStatus === 'reschedule_requested'">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                        <span>Menunggu jadwal baru</span>
                    </span>
                </template>
                <template x-if="attStatus === 'pending'">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                        <span>Belum dikonfirmasi</span>
                    </span>
                </template>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-y-4 gap-x-6 py-5 border-b border-slate-100 text-sm">
        
        
        <div>
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Tahap</p>
            <p class="text-slate-900 font-medium mt-1"><?php echo e($stage); ?></p>
        </div>

        
        <?php if(!empty($datetime)): ?>
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Tanggal &amp; Waktu</p>
                <p class="text-slate-900 font-medium mt-1 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><?php echo e($datetime); ?></span>
                </p>
            </div>
        <?php endif; ?>

        
        <?php if(!empty($method)): ?>
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Metode</p>
                <p class="text-slate-900 font-medium mt-1"><?php echo e($method); ?></p>
            </div>
        <?php endif; ?>

        
        <?php if(!empty($location)): ?>
            <div class="sm:col-span-2 md:col-span-1">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">
                    <?php echo e(strtolower($method) === 'offline' ? 'Lokasi' : 'Link meeting'); ?>

                </p>
                <div class="mt-1">
                    <?php if(strtolower($method) !== 'offline' && (str_starts_with($location, 'http://') || str_starts_with($location, 'https://'))): ?>
                        <?php if($isPast): ?>
                            <p class="text-slate-700 text-xs">Sesi pertemuan online telah berakhir</p>
                        <?php elseif($readOnly): ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white bg-[#CC0000] opacity-70 rounded-md">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                <span>Buka link meeting</span>
                            </span>
                        <?php else: ?>
                            <a href="<?php echo e($location); ?>" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white bg-[#CC0000] hover:bg-[#b30000] rounded-md transition focus:outline-none focus:ring-2 focus:ring-red-500 min-h-[36px]">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                <span>Buka link meeting</span>
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-slate-800 leading-snug break-words"><?php echo e($location); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if(!empty($picName) || !empty($picPhone)): ?>
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Kontak PIC Hari H</p>
                <p class="text-slate-900 font-medium mt-1">
                    <?php echo e($picName); ?>

                    <?php if(!empty($picPhone)): ?>
                        <span class="block mt-0.5">
                            <?php if($readOnly): ?>
                                <span class="text-[#CC0000] font-semibold inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span><?php echo e($picPhone); ?></span>
                                </span>
                            <?php else: ?>
                                <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $picPhone)); ?>" class="text-[#CC0000] hover:underline font-semibold inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span><?php echo e($picPhone); ?></span>
                                </a>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

        
        <?php if(!empty($preparation)): ?>
            <div class="sm:col-span-2 md:col-span-3">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Yang perlu dibawa / disiapkan</p>
                <p class="text-slate-800 leading-relaxed mt-1 break-words"><?php echo e($preparation); ?></p>
            </div>
        <?php endif; ?>

        
        <?php if(!empty($hrNote)): ?>
            <div class="sm:col-span-2 md:col-span-3 bg-slate-50 rounded-lg p-3 border border-slate-200/80">
                <p class="text-xs font-semibold text-slate-700 uppercase tracking-wide">Catatan tambahan dari tim seleksi</p>
                <div class="text-slate-700 text-xs mt-1 leading-relaxed">
                    <?php echo linkify($hrNote); ?>

                </div>
            </div>
        <?php endif; ?>

    </div>

    
    <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        
        
        <div class="flex flex-wrap items-center gap-3">
            
            <?php if($isPast): ?>
                
                <span class="text-[14px] text-slate-800 font-normal">
                    Sesi wawancara telah selesai dilaksanakan. Menunggu hasil evaluasi tim seleksi.
                </span>
            <?php elseif($readOnly): ?>
                
                <div class="flex items-center gap-3">
                    <button type="button" disabled class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] text-sm font-medium text-white bg-[#CC0000] opacity-50 cursor-not-allowed rounded-lg">
                        <span>Saya hadir</span>
                    </button>
                    <button type="button" disabled class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] text-sm font-medium text-slate-700 bg-white border border-slate-300 opacity-50 cursor-not-allowed rounded-lg">
                        <span>Ajukan jadwal ulang</span>
                    </button>
                    <span class="text-xs text-slate-400 italic">(Mode pratinjau baca-saja)</span>
                </div>
            <?php else: ?>
                
                <template x-if="attStatus === 'reschedule_requested'">
                    <span class="text-xs text-slate-700 bg-slate-100 border border-slate-300 px-3 py-2 rounded-lg leading-relaxed">
                        Permintaan jadwal ulang terkirim. Menunggu jadwal baru dari tim rekrutmen.
                    </span>
                </template>

                
                <template x-if="attStatus === 'confirmed'">
                    <div class="flex items-center gap-4">
                        <div class="inline-flex items-center gap-2 px-3 py-2 bg-emerald-50 border border-emerald-200 rounded-lg min-h-[40px]">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-sm font-medium text-emerald-800">Kehadiran dikonfirmasi</span>
                            <button type="button" @click="toggleAttendance()" class="text-xs text-slate-500 hover:text-slate-800 underline ml-1 focus:outline-none">
                                Ubah
                            </button>
                        </div>

                        
                        <button type="button" @click="showRescheduleModal = true"
                            class="text-xs text-slate-600 hover:text-slate-900 underline font-medium min-h-[40px] focus:outline-none">
                            Ajukan jadwal ulang
                        </button>
                    </div>
                </template>

                
                <template x-if="attStatus === 'pending'">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button" @click="toggleAttendance()"
                            class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] text-sm font-medium text-white bg-[#CC0000] hover:bg-[#b30000] rounded-lg transition shadow-xs focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            <span>Saya hadir</span>
                        </button>

                        <button type="button" @click="showRescheduleModal = true"
                            class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] text-sm font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg transition focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                            <span>Ajukan jadwal ulang</span>
                        </button>
                    </div>
                </template>
            <?php endif; ?>

        </div>

        
        <div class="flex items-center gap-5 text-sm">
            
            
            <?php if(!$isPast && !$readOnly): ?>
                <div class="relative" x-data="{ calOpen: false }">
                    <button type="button" @click="calOpen = !calOpen" @click.away="calOpen = false"
                        class="text-slate-600 hover:text-slate-900 font-medium underline flex items-center gap-1 focus:outline-none min-h-[40px]">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Tambah ke kalender</span>
                    </button>
                    <div x-show="calOpen" x-cloak class="absolute right-0 bottom-full mb-2 w-48 bg-white border border-slate-200 rounded-lg shadow-lg py-1 z-20 text-xs">
                        <a href="<?php echo e($gCalUrl); ?>" target="_blank" rel="noopener noreferrer"
                            class="block px-3 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 font-medium">
                            Google Calendar
                        </a>
                        <a href="<?php echo e(route('pelamar.calendar.ics', $appId)); ?>"
                            class="block px-3 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 font-medium border-t border-slate-100">
                            Unduh File .ICS (Outlook/Apple)
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            
            <?php if(!$readOnly): ?>
                <a href="<?php echo e($contactUrl); ?>" target="_blank" rel="noopener noreferrer"
                    class="text-slate-600 hover:text-slate-900 font-medium underline flex items-center gap-1 focus:outline-none min-h-[40px]">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <span>Tanya HRD</span>
                </a>
            <?php else: ?>
                <span class="text-slate-400 font-medium flex items-center gap-1 min-h-[40px]">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <span>Tanya HRD</span>
                </span>
            <?php endif; ?>

        </div>

    </div>

    
    <?php if(!$readOnly): ?>
    <div x-show="showRescheduleModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div @click="showRescheduleModal = false" class="absolute inset-0 bg-slate-900/50 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md p-6 z-10 text-left">
            <h3 class="text-base font-semibold text-slate-900">Pengajuan Jadwal Ulang</h3>
            <p class="text-xs text-slate-600 mt-1">Sampaikan alasan dan alternatif waktu yang Anda ajukan kepada tim rekrutmen.</p>

            <form action="<?php echo e(route('pelamar.reschedule.request', $appId)); ?>" method="POST" class="mt-4 space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wide mb-1.5">
                        Alasan &amp; Usulan Waktu <span class="text-red-600">*</span>
                    </label>
                    <textarea name="reason" rows="4" required minlength="10" x-model="rescheduleReason"
                        placeholder="Contoh: Mohon izin mengajukan jadwal ulang ke hari Kamis pukul 14.00 WIB karena terdapat agenda yang bersamaan..."
                        class="w-full text-sm text-slate-900 bg-white border border-slate-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 resize-none"></textarea>
                    <p class="text-[11px] text-slate-400 mt-1">Minimal 10 karakter.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="showRescheduleModal = false"
                        class="px-4 py-2 min-h-[40px] text-sm font-medium text-slate-600 hover:text-slate-800 transition">
                        Batal
                    </button>
                    <button type="submit" :disabled="rescheduleReason.trim().length < 10"
                        class="px-4 py-2 min-h-[40px] text-sm font-medium text-white bg-[#CC0000] hover:bg-[#b30000] disabled:bg-slate-300 disabled:cursor-not-allowed rounded-lg transition focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php /**PATH D:\laragon\www\Companny-Profile\resources\views/pelamar/components/schedule-card.blade.php ENDPATH**/ ?>