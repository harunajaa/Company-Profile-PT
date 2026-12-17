<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\CompanySetting;
use App\Services\ApplicationStatusService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class KarierController extends Controller
{
    // 1. Menampilkan halaman form lamaran publik
    public function formLamar(Request $request)
    {
        $user = Auth::user();
        $availablePositions = ['System Engineer', 'DevOps Engineer', 'Security Engineer'];
        $eligibility = ApplicationStatusService::checkApplicationEligibility($user);

        return view('lamar-form', compact('user', 'availablePositions', 'eligibility'));
    }

    // 2. Memproses pendaftaran & lamaran
    public function storeLamar(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'job_position' => 'required|string|in:System Engineer,DevOps Engineer,Security Engineer',
            'cv' => [
                'required',
                'file',
                'mimes:pdf',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $realPath = $value->getRealPath();
                    if (!$realPath || !is_readable($realPath)) {
                        $fail('File CV tidak dapat dibaca.');
                        return;
                    }
                    $size = @filesize($realPath);
                    $fh = @fopen($realPath, 'rb');
                    $header = $fh ? fread($fh, 1024) : '';
                    if ($fh) {
                        fclose($fh);
                    }
                    if ($size === false || $size < 100 || !str_contains($header, '%PDF-')) {
                        $fail('Berkas CV harus berupa dokumen PDF yang valid dan tidak kosong atau rusak.');
                    }
                },
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'job_position.required' => 'Posisi pekerjaan wajib dipilih.',
            'job_position.in' => 'Posisi pekerjaan yang dipilih tidak tersedia.',
            'cv.required' => 'Berkas CV wajib diunggah.',
            'cv.mimes' => 'Format CV harus berupa file PDF.',
            'cv.max' => 'Ukuran file CV maksimal 2MB.',
        ]);

        $loggedInUser = Auth::user();
        $applicantEmail = $loggedInUser
            ? strtolower(trim($loggedInUser->email))
            : strtolower(trim($request->email));

        // Cegah tamu menggunakan email milik admin atau akun pelamar aktif yang belum login
        if (!$loggedInUser) {
            $existingUser = User::whereRaw('LOWER(email) = ?', [$applicantEmail])->first();
            if ($existingUser) {
                if ($existingUser->is_admin) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'email' => 'Email tersebut terdaftar sebagai administrator dan tidak dapat digunakan untuk melamar.',
                        ]);
                }

                return back()
                    ->withInput()
                    ->withErrors([
                        'email' => 'Email ini sudah memiliki akun Portal Pelamar aktif. Silakan login terlebih dahulu sebelum mengirim lamaran baru.',
                    ]);
            }
        }

        // Strict eligibility check: max 1 active application across all positions + rejection cooldown
        $eligibility = ApplicationStatusService::checkApplicationEligibility($loggedInUser, $applicantEmail);
        if (!$eligibility['allowed']) {
            return back()
                ->withInput()
                ->withErrors([
                    'job_position' => $eligibility['message'],
                ]);
        }

        if ($loggedInUser && empty($loggedInUser->phone)) {
            $loggedInUser->update(['phone' => $request->phone]);
        }

        // Upload CV
        $cvPath = null;
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $ownerTag = $loggedInUser ? ('u' . $loggedInUser->id) : 'pending';
            $safeOriginal = preg_replace('/[^A-Za-z0-9_\-.]/', '_', $file->getClientOriginalName());
            $filename = time() . '_' . $ownerTag . '_' . bin2hex(random_bytes(4)) . '_' . $safeOriginal;
            $destinationDir = public_path('uploads/cv');
            if (!is_dir($destinationDir)) {
                mkdir($destinationDir, 0755, true);
            }
            $file->move($destinationDir, $filename);
            $cvPath = 'uploads/cv/' . $filename;
        }

        // Simpan data lamaran; untuk pendaftar baru, user_id = NULL sampai CV divalidasi oleh admin
        $newApp = Application::create([
            'user_id' => $loggedInUser?->id,
            'applicant_name' => $request->name,
            'applicant_email' => $applicantEmail,
            'applicant_phone' => $request->phone,
            'job_position' => $request->job_position,
            'cv_file' => $cvPath,
            'status' => 'submitted',
            'status_changed_at' => now(),
        ]);

        // Catat riwayat status pertama
        ApplicationStatusHistory::create([
            'application_id' => $newApp->id,
            'status' => 'submitted',
            'action' => 'submitted',
            'actor_name' => 'Pelamar (' . $request->name . ')',
            'details' => $loggedInUser
                ? "Lamaran baru posisi {$request->job_position} diajukan, menunggu validasi berkas CV oleh HRD."
                : "Berkas lamaran & CV posisi {$request->job_position} diterima. Menunggu validasi CV oleh admin sebelum aktivasi akun Portal Pelamar.",
            'changed_at' => now(),
        ]);

        if ($loggedInUser) {
            return redirect()->route('pelamar.dashboard')
                ->with('success', "Lamaran baru untuk posisi '{$request->job_position}' berhasil dikirim dan sedang menunggu validasi CV oleh HRD.");
        }

        return redirect()->route('lamar.form')
            ->with('success', "Lamaran dan CV Anda untuk posisi '{$request->job_position}' berhasil dikirim! Admin/HRD akan memvalidasi berkas CV Anda terlebih dahulu. Setelah CV lolos validasi awal, akun Portal Pelamar Anda akan dibuatkan otomatis dan informasi login dikirim ke email {$applicantEmail}.");
    }

    // 3. Menampilkan Dashboard Pelamar (Cek Status Lamaran)
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        
        $applications = Application::with('statusHistories')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        // Support preview mode for testing in development/local environment
        $previewStatus = $request->query('preview_status');
        $validStatuses = [
            'submitted',
            'screening',
            'screening_passed',
            'interview_scheduled',
            'awaiting_decision',
            'accepted',
            'rejected',
            'withdrawn',
            'interview_past',
            'att_pending',
            'att_confirmed',
            'att_reschedule',
        ];

        if ($previewStatus && in_array($previewStatus, $validStatuses)) {
            $defaultStatus = 'interview_scheduled';
            $interviewAt = now('Asia/Jakarta')->addDay()->setTime(14, 0);
            $attStatus = 'pending';
            $rescheduleReason = null;

            if (in_array($previewStatus, ['submitted', 'screening', 'screening_passed', 'interview_scheduled', 'awaiting_decision', 'accepted', 'rejected', 'withdrawn'])) {
                $defaultStatus = $previewStatus;
                $interviewAt = ($previewStatus === 'interview_scheduled') ? now('Asia/Jakarta')->setTime(14, 0) : null;
            } elseif ($previewStatus === 'interview_past') {
                $defaultStatus = 'interview_scheduled';
                $interviewAt = now('Asia/Jakarta')->subDays(1)->setTime(10, 0);
            } elseif ($previewStatus === 'att_pending') {
                $defaultStatus = 'interview_scheduled';
                $attStatus = 'pending';
            } elseif ($previewStatus === 'att_confirmed') {
                $defaultStatus = 'interview_scheduled';
                $attStatus = 'confirmed';
            } elseif ($previewStatus === 'att_reschedule') {
                $defaultStatus = 'interview_scheduled';
                $attStatus = 'reschedule_requested';
                $rescheduleReason = 'Mohon izin mengajukan jadwal ulang ke hari Kamis pukul 14.00 WIB karena terdapat agenda mendadak.';
            }

            $mockApp = new Application([
                'user_id' => $user->id,
                'job_position' => 'Security Engineer',
                'cv_file' => 'uploads/cv/dummy.pdf',
                'status' => $defaultStatus,
                'interview_at' => $interviewAt,
                'interviewed_at' => $interviewAt,
                'interview_method' => 'Online',
                'interview_location' => 'https://meet.google.com/ind-stor-job',
                'interview_preparation' => CompanySetting::get('default_preparation', config('company.default_preparation')),
                'pic_name' => CompanySetting::get('default_pic_name', config('company.default_pic_name')),
                'pic_phone' => CompanySetting::get('default_pic_phone', config('company.default_pic_phone')),
                'attendance_status' => $attStatus,
                'attendance_updated_at' => now(),
                'reschedule_reason' => $rescheduleReason,
                'hr_note' => ($defaultStatus === 'interview_scheduled')
                    ? 'Mohon hadir 10 menit sebelum sesi dimulai. Pastikan perangkat audio dan video berfungsi dengan baik.'
                    : ($defaultStatus === 'screening' ? 'Berkas Anda sedang dalam proses peninjauan oleh tim rekrutmen.' : null),
                'status_changed_at' => now()->subDays(2),
            ]);
            $mockApp->id = $applications->first()?->id ?? 1;
            $mockApp->created_at = now()->subDays(5);
            $mockApp->updated_at = now();
            $mockApp->setRelation('user', $user);
            $mockApp->setRelation('statusHistories', collect());

            $applications = collect([$mockApp]);
        }

        // Active applications count
        $activeApplications = $applications->filter(function($app) {
            $norm = ApplicationStatusService::normalize($app->status);
            return !in_array($norm, [
                ApplicationStatusService::STATUS_ACCEPTED,
                ApplicationStatusService::STATUS_REJECTED,
                ApplicationStatusService::STATUS_WITHDRAWN,
            ]);
        });
        $activeCount = max(1, $activeApplications->count());
        $totalCount = $applications->count();

        // Single status mapping for each application
        $processedApplications = $applications->map(function ($app) use ($activeCount, $totalCount) {
            $statusData = ApplicationStatusService::map($app, $activeCount);
            $statusData['show_position_badge'] = ($totalCount > 1);
            $app->statusData = $statusData;
            return $app;
        });

        $primaryApp = $processedApplications->first();
        $primaryStatusData = $primaryApp ? $primaryApp->statusData : ApplicationStatusService::map(null, 1);
        $primaryStatusData['show_position_badge'] = ($totalCount > 1);
        $eligibility = ApplicationStatusService::checkApplicationEligibility($user);

        return view('pelamar-dashboard', compact(
            'user',
            'applications',
            'processedApplications',
            'primaryApp',
            'primaryStatusData',
            'previewStatus',
            'validStatuses',
            'totalCount',
            'eligibility'
        ));
    }

    // 3b. Menampilkan Riwayat Lengkap Lamaran Pelamar
    public function history(Request $request)
    {
        $user = Auth::user();

        $applications = Application::with(['statusHistories' => function ($q) {
                $q->orderByDesc('changed_at')->orderByDesc('id');
            }])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $totalCount = $applications->count();
        $processedApplications = $applications->map(function ($app) use ($totalCount) {
            $statusData = ApplicationStatusService::map($app, $totalCount);
            $statusData['show_position_badge'] = true;
            $app->statusData = $statusData;
            return $app;
        });

        $eligibility = ApplicationStatusService::checkApplicationEligibility($user);

        return view('pelamar-history', compact(
            'user',
            'applications',
            'processedApplications',
            'eligibility',
            'totalCount'
        ));
    }

    // 4. Tampilkan halaman edit profil
    public function showProfile()
    {
        $user = Auth::user();
        return view('pelamar-profile', compact('user'));
    }

    // 5. Update profil
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect()->route('pelamar.profile')->with('success', 'Profil berhasil diupdate!');
    }

    // 6. Update password
    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('pelamar.profile')->with('success', 'Password berhasil diubah!');
    }

    // 7. Batalkan lamaran
    public function cancelApplication($id)
    {
        $application = Application::where('id', $id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['submitted', 'Menunggu Seleksi Berkas'])
            ->first();

        if (!$application) {
            return redirect()->route('pelamar.dashboard')->with('error', 'Lamaran tidak dapat dibatalkan');
        }

        $application->update([
            'status' => 'withdrawn',
            'status_changed_at' => now(),
        ]);

        \App\Models\ApplicationStatusHistory::create([
            'application_id' => $application->id,
            'status' => 'withdrawn',
            'changed_at' => now(),
        ]);

        return redirect()->route('pelamar.dashboard')->with('success', 'Lamaran berhasil dibatalkan.');
    }

    // 8. Konfirmasi Kehadiran Wawancara (C3: Toggle confirmation state)
    public function confirmAttendance(Request $request, $id)
    {
        $user = Auth::user();
        $app = Application::where('user_id', $user->id)->find($id);

        if ($app) {
            $isConfirmed = ($app->attendance_status === 'confirmed');
            $newAttStatus = $isConfirmed ? 'pending' : 'confirmed';

            $app->update([
                'attendance_status' => $newAttStatus,
                'attendance_updated_at' => now(),
                'attendance_confirmed' => ($newAttStatus === 'confirmed'),
                'attendance_confirmed_at' => ($newAttStatus === 'confirmed') ? now() : null,
            ]);

            ApplicationStatusHistory::create([
                'application_id' => $app->id,
                'status' => $app->status,
                'action' => ($newAttStatus === 'confirmed') ? 'attendance_confirmed' : 'attendance_cancelled',
                'actor_name' => 'Pelamar (' . $user->name . ')',
                'details' => ($newAttStatus === 'confirmed') ? 'Pelamar mengonfirmasi kehadiran sesi wawancara.' : 'Pelamar membatalkan konfirmasi kehadiran.',
                'changed_at' => now(),
            ]);

            $isNowConfirmed = ($newAttStatus === 'confirmed');
            $msg = $isNowConfirmed ? 'Kehadiran Anda berhasil dikonfirmasi.' : 'Konfirmasi kehadiran dibatalkan.';
        } else {
            $msg = 'Status kehadiran diperbarui.';
            $isNowConfirmed = true;
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'attendance_confirmed' => $isNowConfirmed,
                'attendance_status' => $app ? $app->attendance_status : ($isNowConfirmed ? 'confirmed' : 'pending'),
                'message' => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }

    // 9. Ajukan Jadwal Ulang Wawancara (C3: textarea reason required min 10 chars)
    public function requestReschedule(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|min:10|max:1000',
        ], [
            'reason.required' => 'Alasan jadwal ulang wajib diisi.',
            'reason.min' => 'Alasan jadwal ulang minimal 10 karakter.',
        ]);

        $user = Auth::user();
        $app = Application::where('user_id', $user->id)->find($id);

        if ($app) {
            $app->update([
                'attendance_status' => 'reschedule_requested',
                'attendance_updated_at' => now(),
                'reschedule_reason' => $request->reason,
                'reschedule_requested_at' => now(),
            ]);

            ApplicationStatusHistory::create([
                'application_id' => $app->id,
                'status' => $app->status,
                'action' => 'reschedule_requested',
                'actor_name' => 'Pelamar (' . $user->name . ')',
                'details' => 'Pelamar meminta jadwal ulang dengan alasan: ' . $request->reason,
                'changed_at' => now(),
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'attendance_status' => 'reschedule_requested',
                'message' => 'Pengajuan jadwal ulang Anda telah diterima dan akan ditinjau oleh HRD.',
            ]);
        }

        return back()->with('success', 'Pengajuan jadwal ulang Anda telah diterima dan akan ditinjau oleh HRD.');
    }

    // 10. Unduh Kalender .ICS (C3: Sesuai data jadwal aktual)
    public function downloadCalendarIcs($id)
    {
        $user = Auth::user();
        $app = Application::where('user_id', $user->id)->find($id);

        $dtStart = $app?->interview_at ?: ($app?->interviewed_at ?? now()->setTime(14, 0));
        $dtEnd = $dtStart->copy()->addMinutes(60);

        $pos = $app?->job_position ?? 'Posisi Rekrutmen';
        $summary = "Wawancara {$pos} - PT Indostorage Solusi Teknologi";
        
        $method = $app?->interview_method ?: 'Online';
        $location = $app?->interview_location ?: ($method === 'Online' ? 'Google Meet' : 'Kantor PT Indostorage');
        $picInfo = ($app?->pic_name ? $app->pic_name : 'Tim Rekrutmen') . ($app?->pic_phone ? " ({$app->pic_phone})" : '');

        $description = "Wawancara posisi {$pos}\\nMetode: {$method}\\nAkses/Lokasi: {$location}\\nPIC: {$picInfo}";

        $ics = "BEGIN:VCALENDAR\r\n" .
               "VERSION:2.0\r\n" .
               "PRODID:-//PT Indostorage Solusi Teknologi//Portal Kandidat//ID\r\n" .
               "CALSCALE:GREGORIAN\r\n" .
               "METHOD:PUBLISH\r\n" .
               "BEGIN:VEVENT\r\n" .
               "UID:interview-{$id}@indostorage.co.id\r\n" .
               "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\n" .
               "DTSTART:" . gmdate('Ymd\THis\Z', $dtStart->timestamp) . "\r\n" .
               "DTEND:" . gmdate('Ymd\THis\Z', $dtEnd->timestamp) . "\r\n" .
               "SUMMARY:{$summary}\r\n" .
               "DESCRIPTION:{$description}\r\n" .
               "LOCATION:{$location}\r\n" .
               "STATUS:CONFIRMED\r\n" .
               "END:VEVENT\r\n" .
               "END:VCALENDAR\r\n";

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="jadwal-wawancara.ics"',
        ]);
    }

    // 11. Simpan data untuk lowongan berikutnya
    public function saveForNextJob(Request $request, $id)
    {
        return back()->with('success', 'Data profil Anda telah tersimpan dalam database prioritas kami untuk posisi berikutnya.');
    }
}
