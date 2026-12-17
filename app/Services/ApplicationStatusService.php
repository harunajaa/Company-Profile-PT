<?php

namespace App\Services;

use App\Models\Application;
use App\Models\CompanySetting;
use App\Models\User;
use Carbon\Carbon;

class ApplicationStatusService
{
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_SCREENING = 'screening';
    public const STATUS_SCREENING_PASSED = 'screening_passed';
    public const STATUS_INTERVIEW_SCHEDULED = 'interview_scheduled';
    public const STATUS_AWAITING_DECISION = 'awaiting_decision';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_WITHDRAWN = 'withdrawn';

    /**
     * Normalize any status string into one of the 8 canonical status keys.
     */
    public static function normalize(?string $rawStatus): string
    {
        if (!$rawStatus) {
            return self::STATUS_SUBMITTED;
        }

        $clean = strtolower(trim($rawStatus));

        return match ($clean) {
            'submitted', 'menunggu seleksi berkas', 'menunggu berkas', 'pending', 'baru' => self::STATUS_SUBMITTED,
            'screening', 'seleksi berkas', 'seleksi' => self::STATUS_SCREENING,
            'screening_passed', 'lolos seleksi berkas', 'lolos berkas' => self::STATUS_SCREENING_PASSED,
            'interview_scheduled', 'dijadwalkan wawancara', 'dijadwalkan tes', 'interview', 'tes' => self::STATUS_INTERVIEW_SCHEDULED,
            'awaiting_decision', 'menunggu keputusan', 'tes selesai' => self::STATUS_AWAITING_DECISION,
            'accepted', 'diterima' => self::STATUS_ACCEPTED,
            'rejected', 'ditolak', 'tidak lolos' => self::STATUS_REJECTED,
            'withdrawn', 'dibatalkan' => self::STATUS_WITHDRAWN,
            default => self::STATUS_SUBMITTED,
        };
    }

    /**
     * Format a date into Indonesian standard "21 Okt 2026"
     */
    public static function formatDate(?Carbon $date): string
    {
        if (!$date) {
            return '';
        }

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        return $date->format('j') . ' ' . ($months[(int)$date->format('n')] ?? $date->format('M')) . ' ' . $date->format('Y');
    }

    /**
     * Format time into "14.00 WIB"
     */
    public static function formatTime(?Carbon $date): string
    {
        if (!$date) {
            return '';
        }

        return $date->format('H.i') . ' WIB';
    }

    /**
     * Format date and time into Indonesian standard "21 Okt 2026, 14.00 WIB"
     */
    public static function formatDateTime(?Carbon $date): string
    {
        if (!$date) {
            return '-';
        }

        $dateJkt = $date->copy()->setTimezone('Asia/Jakarta');
        return self::formatDate($dateJkt) . ', ' . self::formatTime($dateJkt);
    }

    /**
     * Format relative time strictly in clean Indonesian e.g. "2 jam lalu", "Baru saja"
     */
    public static function formatRelative(?Carbon $date): string
    {
        if (!$date) {
            return '-';
        }

        $now = Carbon::now('Asia/Jakarta');
        $dateJkt = $date->copy()->setTimezone('Asia/Jakarta');

        $diffSec = $now->diffInSeconds($dateJkt, true);
        if ($diffSec < 60) {
            return 'Baru saja';
        }
        $diffMin = (int)($diffSec / 60);
        if ($diffMin < 60) {
            return $diffMin . ' menit lalu';
        }
        $diffHour = (int)($diffMin / 60);
        if ($diffHour < 24) {
            return $diffHour . ' jam lalu';
        }
        $diffDay = (int)($diffHour / 24);
        if ($diffDay < 30) {
            return $diffDay . ' hari lalu';
        }
        $diffMonth = (int)($diffDay / 30);
        if ($diffMonth < 12) {
            return $diffMonth . ' bulan lalu';
        }
        return (int)($diffMonth / 12) . ' tahun lalu';
    }

    /**
     * Format schedule relative text: {Hari ini|Besok|DD MMM}, {HH.mm} WIB
     */
    public static function formatScheduleText(?Carbon $scheduleDate): string
    {
        if (!$scheduleDate) {
            return '';
        }

        $now = Carbon::now('Asia/Jakarta');
        $dateJkt = $scheduleDate->copy()->setTimezone('Asia/Jakarta');
        $timeStr = self::formatTime($dateJkt);

        if ($dateJkt->isSameDay($now)) {
            return 'Hari ini, ' . $timeStr;
        }

        if ($dateJkt->isSameDay($now->copy()->addDay())) {
            return 'Besok, ' . $timeStr;
        }

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];
        $dateStr = $dateJkt->format('j') . ' ' . ($months[(int)$dateJkt->format('n')] ?? $dateJkt->format('M'));

        return $dateStr . ', ' . $timeStr;
    }

    /**
     * Get badge representation for any status. Supports light mode and dark mode.
     */
    public static function statusBadge(string $rawStatus, bool $isDark = false): array
    {
        $status = self::normalize($rawStatus);

        if ($isDark) {
            return match ($status) {
                self::STATUS_SUBMITTED => [
                    'label' => 'Berkas masuk',
                    'class' => 'bg-slate-800 text-slate-300 border border-slate-600',
                ],
                self::STATUS_SCREENING => [
                    'label' => 'Seleksi berkas',
                    'class' => 'bg-blue-950/60 text-blue-300 border border-blue-700/50',
                ],
                self::STATUS_SCREENING_PASSED => [
                    'label' => 'Lolos seleksi berkas',
                    'class' => 'bg-emerald-950/60 text-emerald-300 border border-emerald-700/50',
                ],
                self::STATUS_INTERVIEW_SCHEDULED => [
                    'label' => 'Tes & wawancara dijadwalkan',
                    'class' => 'bg-purple-950/60 text-purple-300 border border-purple-700/50',
                ],
                self::STATUS_AWAITING_DECISION => [
                    'label' => 'Menunggu keputusan',
                    'class' => 'bg-amber-950/60 text-amber-300 border border-amber-700/50',
                ],
                self::STATUS_ACCEPTED => [
                    'label' => 'Diterima',
                    'class' => 'bg-emerald-900/60 text-emerald-200 border border-emerald-500/50',
                ],
                self::STATUS_REJECTED => [
                    'label' => 'Tidak lolos',
                    'class' => 'bg-slate-800 text-slate-400 border border-slate-700',
                ],
                self::STATUS_WITHDRAWN => [
                    'label' => 'Dibatalkan',
                    'class' => 'bg-slate-800 text-slate-500 border border-slate-700',
                ],
            };
        }

        return match ($status) {
            self::STATUS_SUBMITTED => [
                'label' => 'Berkas masuk',
                'class' => 'bg-slate-100 text-slate-800 border-slate-300',
            ],
            self::STATUS_SCREENING => [
                'label' => 'Seleksi berkas',
                'class' => 'bg-blue-50 text-blue-800 border-blue-200',
            ],
            self::STATUS_SCREENING_PASSED => [
                'label' => 'Lolos seleksi berkas',
                'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            ],
            self::STATUS_INTERVIEW_SCHEDULED => [
                'label' => 'Tes & wawancara dijadwalkan',
                'class' => 'bg-purple-50 text-purple-800 border-purple-200',
            ],
            self::STATUS_AWAITING_DECISION => [
                'label' => 'Menunggu keputusan',
                'class' => 'bg-amber-50 text-amber-900 border-amber-300',
            ],
            self::STATUS_ACCEPTED => [
                'label' => 'Diterima',
                'class' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
            ],
            self::STATUS_REJECTED => [
                'label' => 'Tidak lolos',
                'class' => 'bg-slate-100 text-slate-700 border-slate-300',
            ],
            self::STATUS_WITHDRAWN => [
                'label' => 'Dibatalkan',
                'class' => 'bg-slate-100 text-slate-600 border-slate-200',
            ],
        };
    }

    /**
     * Single status mapping function.
     * Takes an application and returns all normalized presentation data.
     */
    public static function map(?Application $app, int $activeCount = 1, ?string $overrideStatus = null): array
    {
        $rawStatus = $overrideStatus ?? ($app?->status ?? self::STATUS_SUBMITTED);
        $status = self::normalize($rawStatus);

        $now = Carbon::now('Asia/Jakarta');

        $position = $app?->job_position ?? 'Posisi yang Dilamar';
        $createdAt = $app?->created_at ? Carbon::parse($app->created_at)->setTimezone('Asia/Jakarta') : $now->copy()->subDays(5);
        
        // Tanggal jadwal seleksi
        $rawInterviewAt = $app?->interview_at ?: ($app?->interviewed_at ?? null);
        $interviewAt = $rawInterviewAt ? Carbon::parse($rawInterviewAt)->setTimezone('Asia/Jakarta') : null;
        $isInterviewPast = $interviewAt ? $interviewAt->lt($now) : false;

        $statusChangedAt = $app?->status_changed_at 
            ? Carbon::parse($app->status_changed_at)->setTimezone('Asia/Jakarta') 
            : ($app?->updated_at ? Carbon::parse($app->updated_at)->setTimezone('Asia/Jakarta') : $createdAt);

        // Riwayat status dari database jika ada
        $histories = [];
        if ($app && $app->relationLoaded('statusHistories')) {
            foreach ($app->statusHistories as $h) {
                $histories[$h->status] = Carbon::parse($h->changed_at)->setTimezone('Asia/Jakarta');
            }
        }

        $scheduleText = ($interviewAt && !$isInterviewPast) ? self::formatScheduleText($interviewAt) : '';

        // 1. Badge definition (digunakan jika pelamar memiliki >1 lamaran)
        $badge = self::statusBadge($status, false);

        // 2. Summary text (Baris ringkasan di bawah sapaan)
        $estimationDays = \App\Models\CompanySetting::get('decision_estimation_days', '3-5 hari kerja');

        if ($activeCount > 1 && !in_array($status, [self::STATUS_ACCEPTED, self::STATUS_REJECTED, self::STATUS_WITHDRAWN])) {
            $summaryText = "Lamaran aktif: {$activeCount}";
            if ($scheduleText !== '') {
                $summaryText .= " · Jadwal terdekat: {$scheduleText}";
            }
        } else {
            $summaryText = match ($status) {
                self::STATUS_SUBMITTED => "Lamaran aktif: 1 · Berkas masuk · Menunggu review HRD",
                self::STATUS_SCREENING => "Lamaran aktif: 1 · Seleksi berkas · Estimasi hasil {$estimationDays}",
                self::STATUS_SCREENING_PASSED => "Lamaran aktif: 1 · Lolos seleksi berkas · Jadwal tes akan dikirim lewat email",
                self::STATUS_INTERVIEW_SCHEDULED => ($scheduleText !== '')
                    ? "Lamaran aktif: 1 · Tes & Wawancara · Jadwal terdekat: {$scheduleText}"
                    : "Lamaran aktif: 1 · Tes & Wawancara",
                self::STATUS_AWAITING_DECISION => "Lamaran aktif: 1 · Tes selesai · Hasil akhir estimasi {$estimationDays}",
                self::STATUS_ACCEPTED => "Anda diterima sebagai {$position}",
                self::STATUS_REJECTED => "Proses seleksi untuk posisi {$position} telah selesai",
                self::STATUS_WITHDRAWN => "Lamaran dibatalkan pada " . self::formatDate($statusChangedAt),
            };
        }

        // 3. Stepper (4 steps)
        // Ambil tanggal riwayat jika ada
        $dateStep1 = isset($histories['submitted']) ? self::formatDate($histories['submitted']) : self::formatDate($createdAt);
        $dateStep2 = isset($histories['screening_passed']) 
            ? self::formatDate($histories['screening_passed']) 
            : (isset($histories['screening']) ? self::formatDate($histories['screening']) : self::formatDate($createdAt->copy()->addDays(2)));
        $dateStep3 = $interviewAt ? self::formatDate($interviewAt) : (isset($histories['interview_scheduled']) ? self::formatDate($histories['interview_scheduled']) : '');

        $stepper = [
            1 => [
                'name' => 'Berkas Masuk',
                'state' => 'completed',
                'subtext' => $dateStep1,
            ],
            2 => [
                'name' => 'Seleksi Berkas',
                'state' => 'upcoming',
                'subtext' => '',
            ],
            3 => [
                'name' => 'Tes & Wawancara',
                'state' => 'upcoming',
                'subtext' => '',
            ],
            4 => [
                'name' => 'Keputusan Akhir',
                'state' => 'upcoming',
                'subtext' => "Estimasi {$estimationDays}", // Sub-teks abu-abu selalu ada sebelum diputuskan
            ],
        ];

        switch ($status) {
            case self::STATUS_SUBMITTED:
                $stepper[1]['state'] = 'completed';
                $stepper[1]['subtext'] = $dateStep1;
                $stepper[2]['state'] = 'upcoming';
                $stepper[3]['state'] = 'upcoming';
                $stepper[4]['state'] = 'upcoming';
                $stepper[4]['subtext'] = "Estimasi {$estimationDays}";
                break;

            case self::STATUS_SCREENING:
                $stepper[1]['state'] = 'completed';
                $stepper[2]['state'] = 'active';
                $stepper[2]['subtext'] = "Estimasi {$estimationDays}";
                $stepper[3]['state'] = 'upcoming';
                $stepper[4]['state'] = 'upcoming';
                $stepper[4]['subtext'] = "Estimasi {$estimationDays}";
                break;

            case self::STATUS_SCREENING_PASSED:
                $stepper[1]['state'] = 'completed';
                $stepper[2]['state'] = 'completed';
                $stepper[2]['subtext'] = 'Lolos · ' . $dateStep2;
                $stepper[3]['state'] = 'upcoming';
                $stepper[4]['state'] = 'upcoming';
                $stepper[4]['subtext'] = "Estimasi {$estimationDays}";
                break;

            case self::STATUS_INTERVIEW_SCHEDULED:
                $stepper[1]['state'] = 'completed';
                $stepper[2]['state'] = 'completed';
                $stepper[2]['subtext'] = 'Lolos · ' . $dateStep2;
                $stepper[3]['state'] = 'active';
                $stepper[3]['subtext'] = $interviewAt ? self::formatScheduleText($interviewAt) : 'Dijadwalkan';
                $stepper[4]['state'] = 'upcoming';
                $stepper[4]['subtext'] = "Estimasi {$estimationDays}";
                break;

            case self::STATUS_AWAITING_DECISION:
                $stepper[1]['state'] = 'completed';
                $stepper[2]['state'] = 'completed';
                $stepper[2]['subtext'] = 'Lolos · ' . $dateStep2;
                $stepper[3]['state'] = 'completed';
                $stepper[3]['subtext'] = 'Selesai';
                $stepper[4]['state'] = 'active';
                $stepper[4]['subtext'] = "Estimasi {$estimationDays}";
                break;

            case self::STATUS_ACCEPTED:
                $stepper[1]['state'] = 'completed';
                $stepper[2]['state'] = 'completed';
                $stepper[2]['subtext'] = 'Lolos · ' . $dateStep2;
                $stepper[3]['state'] = 'completed';
                $stepper[3]['subtext'] = 'Selesai';
                $stepper[4]['state'] = 'completed';
                $stepper[4]['subtext'] = 'Diterima';
                break;

            case self::STATUS_REJECTED:
                if ($interviewAt) {
                    $stepper[1]['state'] = 'completed';
                    $stepper[2]['state'] = 'completed';
                    $stepper[2]['subtext'] = 'Lolos · ' . $dateStep2;
                    $stepper[3]['state'] = 'completed';
                    $stepper[3]['subtext'] = 'Selesai';
                    $stepper[4]['state'] = 'upcoming';
                    $stepper[4]['subtext'] = 'Selesai';
                } else {
                    $stepper[1]['state'] = 'completed';
                    $stepper[2]['state'] = 'completed';
                    $stepper[2]['subtext'] = 'Selesai';
                    $stepper[3]['state'] = 'upcoming';
                    $stepper[4]['state'] = 'upcoming';
                    $stepper[4]['subtext'] = 'Selesai';
                }
                break;

            case self::STATUS_WITHDRAWN:
                $stepper[1]['state'] = 'completed';
                $stepper[2]['state'] = 'upcoming';
                $stepper[3]['state'] = 'upcoming';
                $stepper[4]['state'] = 'upcoming';
                $stepper[4]['subtext'] = 'Dibatalkan';
                break;
        }

        // 4. Structured schedule data (Semua berasal dari database)
        $attStatus = $app?->attendance_status ?? 'pending';
        $attBadge = match ($attStatus) {
            'confirmed' => [
                'label' => 'Dikonfirmasi',
                'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            ],
            'reschedule_requested' => [
                'label' => 'Menunggu jadwal baru',
                'class' => 'bg-slate-100 text-slate-700 border-slate-300',
            ],
            default => [
                'label' => 'Belum dikonfirmasi',
                'class' => 'bg-amber-50 text-amber-800 border-amber-200',
            ],
        };

        $hrNote = !empty($app?->hr_note) ? trim($app->hr_note) : (!empty($app?->notes) ? trim($app->notes) : null);

        $schedule = [
            'stage' => 'Tes & wawancara', // Tahap diturunkan dari status
            'datetime_formatted' => $interviewAt ? self::formatScheduleText($interviewAt) : '',
            'method' => ucfirst(strtolower($app?->interview_method ?: 'Online')),
            'location' => $app?->interview_location ?: '',
            'preparation' => $app?->interview_preparation ?: '',
            'pic_name' => $app?->pic_name ?: '',
            'pic_phone' => $app?->pic_phone ?: '',
            'hr_note' => $hrNote,
            'attendance_status' => $attStatus,
            'attendance_badge' => $attBadge,
            'reschedule_reason' => $app?->reschedule_reason ?: '',
            'is_past' => $isInterviewPast,
        ];

        $showScheduleCard = ($status === self::STATUS_INTERVIEW_SCHEDULED && $interviewAt !== null);

        return [
            'status' => $status,
            'raw_status' => $rawStatus,
            'position' => $position,
            'badge' => $badge,
            'summary_text' => $summaryText,
            'stepper' => $stepper,
            'show_schedule_card' => $showScheduleCard,
            'schedule' => $schedule,
            'is_accepted' => ($status === self::STATUS_ACCEPTED),
            'is_rejected' => ($status === self::STATUS_REJECTED),
            'is_withdrawn' => ($status === self::STATUS_WITHDRAWN),
            'created_at_formatted' => self::formatDate($createdAt),
            'status_changed_at' => $statusChangedAt,
            'status_changed_at_formatted' => self::formatDate($statusChangedAt) . ', ' . self::formatTime($statusChangedAt),
            'hr_note' => $hrNote,
            'show_note_below_stepper' => (!$showScheduleCard && !empty($hrNote)),
        ];
    }

    /**
     * Canonical list of statuses considered still active / in progress.
     */
    public static function activeStatuses(): array
    {
        return [
            self::STATUS_SUBMITTED,
            self::STATUS_SCREENING,
            self::STATUS_SCREENING_PASSED,
            self::STATUS_INTERVIEW_SCHEDULED,
            self::STATUS_AWAITING_DECISION,
        ];
    }

    /**
     * Configured rejection cooldown duration in days (default: 7).
     */
    public static function getCooldownDays(): int
    {
        return max(0, (int) CompanySetting::get('reapply_cooldown_days', '7'));
    }

    /**
     * Check whether an applicant (by authenticated User and/or email) is eligible to submit a new application.
     * Rules: strict 1 active application total across all positions, block if already accepted,
     * and enforce configurable cooldown after rejection.
     */
    public static function checkApplicationEligibility(?User $user, ?string $email = null): array
    {
        $cooldownDays = self::getCooldownDays();
        $emailLower = $email ? strtolower(trim($email)) : ($user?->email ? strtolower(trim($user->email)) : null);

        if (!$user && !$emailLower) {
            return [
                'allowed' => true,
                'reason' => null,
                'blocking_application' => null,
                'eligible_at' => null,
                'eligible_at_formatted' => null,
                'cooldown_days' => $cooldownDays,
                'remaining_days' => 0,
                'message' => null,
            ];
        }

        $apps = Application::with('user')
            ->where(function ($q) use ($user, $emailLower) {
                if ($user) {
                    $q->where('user_id', $user->id);
                }
                if ($emailLower) {
                    $method = $user ? 'orWhere' : 'where';
                    $q->{$method}(function ($sub) use ($emailLower) {
                        $sub->whereRaw('LOWER(applicant_email) = ?', [$emailLower])
                            ->orWhereHas('user', function ($uq) use ($emailLower) {
                                $uq->whereRaw('LOWER(email) = ?', [$emailLower]);
                            });
                    });
                }
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $acceptedApp = $apps->first(fn ($a) => self::normalize($a->status) === self::STATUS_ACCEPTED);
        if ($acceptedApp) {
            return [
                'allowed' => false,
                'reason' => 'accepted',
                'blocking_application' => $acceptedApp,
                'eligible_at' => null,
                'eligible_at_formatted' => null,
                'cooldown_days' => $cooldownDays,
                'remaining_days' => 0,
                'message' => "Anda sudah dinyatakan diterima untuk posisi {$acceptedApp->job_position}.",
            ];
        }

        $activeStatuses = self::activeStatuses();
        $activeApp = $apps->first(fn ($a) => in_array(self::normalize($a->status), $activeStatuses, true));
        if ($activeApp) {
            $isPendingCvValidation = (self::normalize($activeApp->status) === self::STATUS_SUBMITTED && $activeApp->user_id === null);
            $msg = $isPendingCvValidation
                ? "Anda masih memiliki lamaran aktif untuk posisi {$activeApp->job_position} yang sedang menunggu validasi CV oleh HRD. Anda hanya dapat melamar lagi setelah proses lamaran tersebut selesai."
                : "Anda masih memiliki lamaran aktif untuk posisi {$activeApp->job_position}. Pelamar hanya diperbolehkan memiliki 1 lamaran aktif dalam satu waktu.";

            return [
                'allowed' => false,
                'reason' => 'active',
                'blocking_application' => $activeApp,
                'eligible_at' => null,
                'eligible_at_formatted' => null,
                'cooldown_days' => $cooldownDays,
                'remaining_days' => 0,
                'message' => $msg,
            ];
        }

        $latestRejected = $apps->first(fn ($a) => self::normalize($a->status) === self::STATUS_REJECTED);
        if ($latestRejected && $cooldownDays > 0) {
            $rejectedAt = Carbon::parse($latestRejected->status_changed_at ?? $latestRejected->updated_at ?? $latestRejected->created_at)
                ->setTimezone('Asia/Jakarta');
            $eligibleAt = $rejectedAt->copy()->addDays($cooldownDays);
            $now = Carbon::now('Asia/Jakarta');

            if ($now->lt($eligibleAt)) {
                $remainingSeconds = abs($now->diffInSeconds($eligibleAt));
                $remainingDays = max(1, (int) ceil($remainingSeconds / 86400));
                $eligibleAtFormatted = self::formatDateTime($eligibleAt);

                return [
                    'allowed' => false,
                    'reason' => 'cooldown',
                    'blocking_application' => $latestRejected,
                    'eligible_at' => $eligibleAt,
                    'eligible_at_formatted' => $eligibleAtFormatted,
                    'cooldown_days' => $cooldownDays,
                    'remaining_days' => $remainingDays,
                    'message' => "Lamaran Anda sebelumnya ({$latestRejected->job_position}) belum lolos seleksi. Masa tunggu (cooldown) selama {$cooldownDays} hari masih berlaku — Anda dapat melamar kembali pada {$eligibleAtFormatted} ({$remainingDays} hari lagi).",
                ];
            }
        }

        return [
            'allowed' => true,
            'reason' => null,
            'blocking_application' => null,
            'eligible_at' => null,
            'eligible_at_formatted' => null,
            'cooldown_days' => $cooldownDays,
            'remaining_days' => 0,
            'message' => null,
        ];
    }
}
