<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\ApplicationEmailLog;
use App\Models\CompanySetting;
use App\Models\User;
use App\Services\ApplicationStatusService;
use App\Mail\ApplicationStatusUpdatedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'all');

        // Query dasar dengan relasi
        $query = Application::with(['user', 'statusHistories', 'emailLogs']);

        // 1. Tab Cepat: Semua (n) · Butuh tindakan (n) · Jadwal hari ini (n)
        if ($tab === 'needs_action') {
            $query->where(function ($q) {
                $q->where('attendance_status', 'reschedule_requested')
                  ->orWhere(function ($sub) {
                      $sub->where('status', 'interview_scheduled')
                          ->where('interview_at', '<', now());
                  })
                  ->orWhere(function ($sub) {
                      $sub->where('status', 'screening_passed')
                          ->whereNull('interview_at')
                          ->whereRaw('DATEDIFF(NOW(), COALESCE(status_changed_at, updated_at, created_at)) >= 3');
                  });
            });
        } elseif ($tab === 'today') {
            $query->whereDate('interview_at', Carbon::today('Asia/Jakarta'));
        }

        // 2. Filter Status (8 status baku)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 3. Filter Kehadiran (Belum dikonfirmasi, Dikonfirmasi, Minta jadwal ulang)
        if ($request->filled('attendance_status')) {
            $query->where('attendance_status', $request->attendance_status);
        }

        // 4. Filter Jadwal (Hari ini, 7 hari ke depan, Sudah lewat belum diproses)
        if ($request->filled('schedule_filter')) {
            $nowJkt = Carbon::now('Asia/Jakarta');
            if ($request->schedule_filter === 'today') {
                $query->whereDate('interview_at', Carbon::today('Asia/Jakarta'));
            } elseif ($request->schedule_filter === 'next_7_days') {
                $query->whereBetween('interview_at', [
                    $nowJkt->copy()->startOfDay(),
                    $nowJkt->copy()->addDays(7)->endOfDay()
                ]);
            } elseif ($request->schedule_filter === 'past_unprocessed') {
                $query->where('status', 'interview_scheduled')
                      ->where('interview_at', '<', now());
            }
        }

        // 5. Pencarian Nama atau Email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('applicant_name', 'like', "%{$search}%")
                  ->orWhere('applicant_email', 'like', "%{$search}%")
                  ->orWhere('applicant_phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // 6. Urutan default: lamaran yang butuh tindakan di atas, lalu yang terbaru diperbarui
        $query->orderByRaw("
            CASE 
                WHEN attendance_status = 'reschedule_requested' 
                     OR (status = 'interview_scheduled' AND interview_at < NOW())
                     OR (status = 'screening_passed' AND interview_at IS NULL AND DATEDIFF(NOW(), COALESCE(status_changed_at, updated_at, created_at)) >= 3)
                THEN 1 ELSE 0 
            END DESC, updated_at DESC
        ");

        $applications = $query->paginate(20)->withQueryString();

        // Hitungan untuk tab cepat
        $allCount = Application::count();
        $needsActionCount = Application::where(function ($q) {
            $q->where('attendance_status', 'reschedule_requested')
              ->orWhere(function ($sub) {
                  $sub->where('status', 'interview_scheduled')
                      ->where('interview_at', '<', now());
              })
              ->orWhere(function ($sub) {
                  $sub->where('status', 'screening_passed')
                      ->whereNull('interview_at')
                      ->whereRaw('DATEDIFF(NOW(), COALESCE(status_changed_at, updated_at, created_at)) >= 3');
              });
        })->count();
        $todayCount = Application::whereDate('interview_at', Carbon::today('Asia/Jakarta'))->count();

        // Pengaturan default perusahaan
        $defaults = [
            'pic_name' => CompanySetting::get('default_pic_name', config('company.default_pic_name')),
            'pic_phone' => CompanySetting::get('default_pic_phone', config('company.default_pic_phone')),
            'preparation' => CompanySetting::get('default_preparation', config('company.default_preparation')),
            'estimation_days' => CompanySetting::get('decision_estimation_days', '3-5 hari kerja'),
            'hr_email' => CompanySetting::get('hr_email', config('company.hr_email', 'hrd@indostorage.co.id')),
        ];

        // Template catatan untuk dropdown "Pakai template"
        $noteTemplates = json_decode(CompanySetting::get('note_templates', '[]'), true) ?: [
            'Mohon hadir 10 menit sebelum sesi seleksi dimulai.',
            'Harap mempersiapkan perangkat laptop dan portofolio proyek terkini.',
            'Terima kasih telah mengikuti seluruh rangkaian tes dan wawancara.',
            'Silakan periksa tautan Google Meet atau Zoom yang telah disediakan.',
        ];

        return view('admin.applications.index', compact(
            'applications',
            'tab',
            'allCount',
            'needsActionCount',
            'todayCount',
            'defaults',
            'noteTemplates'
        ));
    }

    public function update(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        $adminName = auth()->guard('admin')->user()?->name ?? 'Admin';

        // Penanganan Jadwal Ulang: Aksi "Tetap pada jadwal lama"
        if ($request->input('action') === 'keep_schedule') {
            $request->validate([
                'keep_schedule_message' => 'required|string|min:5|max:1000',
            ], [
                'keep_schedule_message.required' => 'Pesan penjelasan ke pelamar wajib diisi.',
                'keep_schedule_message.min' => 'Pesan penjelasan minimal 5 karakter.',
            ]);

            $reasonCopy = $application->reschedule_reason;
            $message = $request->input('keep_schedule_message');

            $application->update([
                'attendance_status' => 'pending',
                'attendance_updated_at' => now(),
                'reschedule_reason' => null,
            ]);

            // Catat ke riwayat
            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'status' => $application->status,
                'action' => 'reschedule_rejected_keep_schedule',
                'actor_name' => "Admin ({$adminName})",
                'details' => "Admin memutuskan tetap pada jadwal lama. Alasan pelamar sebelumnya: '{$reasonCopy}'. Pesan admin: '{$message}'.",
                'changed_at' => now(),
            ]);

            // Kirim email penjelasan jika checkbox aktif
            $sendEmail = $request->boolean('send_email', true);
            $recipientEmail = $application->user?->email ?: $application->applicant_email;
            if ($sendEmail && !empty($recipientEmail)) {
                try {
                    Mail::to($recipientEmail)->send(
                        new ApplicationStatusUpdatedMail($application, false, "Terkait permohonan jadwal ulang Anda: {$message}. Sesi wawancara tetap dilaksanakan sesuai jadwal semula.")
                    );

                    ApplicationEmailLog::create([
                        'application_id' => $application->id,
                        'recipient' => $recipientEmail,
                        'subject' => "Informasi Jadwal Wawancara - {$application->job_position}",
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);
                } catch (\Throwable $e) {
                    ApplicationEmailLog::create([
                        'application_id' => $application->id,
                        'recipient' => $recipientEmail,
                        'subject' => "Informasi Jadwal Wawancara - {$application->job_position}",
                        'status' => 'failed',
                        'error' => $e->getMessage(),
                        'sent_at' => null,
                    ]);
                    Log::error("Gagal mengirim email penolakan reschedule #{$application->id}: " . $e->getMessage());
                }
            }

            return back()->with('success', 'Permintaan jadwal ulang ditanggapi. Pelamar telah diinformasikan untuk tetap pada jadwal lama.');
        }

        // Pembaruan Status & Jadwal Biasa
        $oldStatus = ApplicationStatusService::normalize($application->status);
        $oldInterviewAt = $application->interview_at ? $application->interview_at->format('Y-m-d H:i') : null;
        $oldLocation = $application->interview_location;
        $oldMethod = $application->interview_method;
        $oldRescheduleReason = $application->reschedule_reason;

        $rules = [
            'status' => 'required|in:submitted,screening,screening_passed,interview_scheduled,awaiting_decision,accepted,rejected,withdrawn',
            'hr_note' => 'nullable|string',
        ];

        $messages = [
            'status.required' => 'Status lamaran wajib dipilih.',
            'status.in' => 'Pilihan status tidak valid.',
            'interview_at.required' => 'Tanggal dan jam wawancara wajib diisi.',
            'interview_method.required' => 'Metode wawancara (Online/Offline) wajib dipilih.',
            'interview_method.in' => 'Metode wawancara harus berupa Online atau Offline.',
            'interview_location.required' => 'Link meeting atau alamat lokasi wajib diisi.',
            'interview_location.url' => 'Link meeting harus berupa URL yang valid (diawali http:// atau https://).',
            'pic_phone.regex' => 'Nomor telepon PIC hanya boleh berisi angka, tanda +, spasi, dan tanda strip.',
        ];

        if ($request->status === 'interview_scheduled') {
            $rules['interview_at'] = [
                'required',
                'date',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (Carbon::parse($value, 'Asia/Jakarta')->lt(Carbon::now('Asia/Jakarta')->startOfMinute())) {
                        $fail('Tanggal dan jam wawancara tidak boleh di masa lalu (minimal waktu saat ini WIB).');
                    }
                },
            ];
            $rules['interview_method'] = 'required|in:online,offline,Online,Offline';

            if (strtolower($request->interview_method) === 'online') {
                $rules['interview_location'] = 'required|url';
            } else {
                $rules['interview_location'] = 'required|string|max:1000';
            }

            $rules['interview_preparation'] = 'nullable|string|max:1000';
            $rules['pic_name'] = 'nullable|string|max:255';
            $rules['pic_phone'] = ['nullable', 'regex:/^[0-9+\s\-]+$/'];
        }

        $validated = $request->validate($rules, $messages);

        $statusChanged = ($oldStatus !== $validated['status']);
        $newInterviewAt = isset($validated['interview_at']) ? Carbon::parse($validated['interview_at'])->format('Y-m-d H:i') : null;
        $newLocation = $validated['interview_location'] ?? null;
        $newMethod = isset($validated['interview_method']) ? ucfirst(strtolower($validated['interview_method'])) : null;

        $scheduleChanged = ($oldInterviewAt !== $newInterviewAt || $oldLocation !== $newLocation || $oldMethod !== $newMethod);

        $updateData = [
            'status' => $validated['status'],
            'hr_note' => $validated['hr_note'] ?? null,
            'notes' => $validated['hr_note'] ?? null,
        ];

        if ($statusChanged) {
            $updateData['status_changed_at'] = now();
        }

        // Validasi CV oleh admin -> aktivasi akun Portal Pelamar hanya ketika lolos dari 'submitted'
        $accountCredentials = null;
        $activationNotice = null;
        $activationResult = $this->activateAccountIfValidated($application, $validated['status'], $adminName);
        if (!empty($activationResult['error'])) {
            return back()->with('error', $activationResult['error']);
        }
        if (!empty($activationResult['user_id'])) {
            $updateData['user_id'] = $activationResult['user_id'];
            $accountCredentials = $activationResult['credentials'];
            $activationNotice = $activationResult['notice'];
        }

        if ($validated['status'] === 'interview_scheduled') {
            $updateData['interview_at'] = $validated['interview_at'];
            $updateData['interviewed_at'] = $validated['interview_at'];
            $updateData['interview_method'] = $newMethod;
            $updateData['interview_location'] = $validated['interview_location'];
            $updateData['interview_preparation'] = $validated['interview_preparation'] ?? CompanySetting::get('default_preparation');
            $updateData['pic_name'] = $validated['pic_name'] ?? CompanySetting::get('default_pic_name');
            $updateData['pic_phone'] = $validated['pic_phone'] ?? CompanySetting::get('default_pic_phone');

            // Setelah admin menyimpan jadwal baru: attendance_status kembali ke pending dan reschedule_reason dikosongkan
            if ($scheduleChanged || $application->attendance_status === 'reschedule_requested') {
                $updateData['attendance_status'] = 'pending';
                $updateData['attendance_updated_at'] = now();
                $updateData['reschedule_reason'] = null;
            }
        }

        $application->update($updateData);
        $application->refresh();
        $application->load('user');

        // Catat riwayat aktivasi akun bila baru dibuat/ditautkan
        if (!empty($activationResult['history_details'])) {
            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'status' => $validated['status'],
                'action' => 'account_activated',
                'actor_name' => "Admin ({$adminName})",
                'details' => $activationResult['history_details'],
                'changed_at' => now(),
            ]);
        }

        // Catat riwayat
        $actionName = $statusChanged ? 'status_changed' : ($scheduleChanged ? 'schedule_updated' : 'data_updated');
        $detailsText = '';
        if ($statusChanged) {
            $detailsText .= "Status diubah dari '{$oldStatus}' menjadi '{$validated['status']}'. ";
        }
        if ($scheduleChanged) {
            $detailsText .= "Jadwal diperbarui menjadi " . ($newInterviewAt ? Carbon::parse($newInterviewAt)->format('d M Y H:i') : '-') . " ({$newMethod}). ";
        }
        if (!empty($oldRescheduleReason)) {
            $detailsText .= "Jadwal baru ditetapkan atas permintaan pelamar sebelumnya: '{$oldRescheduleReason}'.";
        }

        ApplicationStatusHistory::create([
            'application_id' => $application->id,
            'status' => $validated['status'],
            'action' => $actionName,
            'actor_name' => "Admin ({$adminName})",
            'details' => trim($detailsText) ?: 'Pembaruan data lamaran.',
            'changed_at' => now(),
        ]);

        // Kirim email notifikasi jika checkbox aktif
        $sendEmail = $request->boolean('send_email', true);
        $recipientEmail = $application->user?->email ?: $application->applicant_email;
        if ($sendEmail && ($statusChanged || $scheduleChanged) && !empty($recipientEmail)) {
            try {
                Mail::to($recipientEmail)->send(new ApplicationStatusUpdatedMail($application, $scheduleChanged, null, $accountCredentials));

                ApplicationEmailLog::create([
                    'application_id' => $application->id,
                    'recipient' => $recipientEmail,
                    'subject' => "Pembaruan Status Lamaran - {$application->job_position}",
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            } catch (\Throwable $e) {
                ApplicationEmailLog::create([
                    'application_id' => $application->id,
                    'recipient' => $recipientEmail,
                    'subject' => "Pembaruan Status Lamaran - {$application->job_position}",
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                    'sent_at' => null,
                ]);
                Log::error("Gagal mengirim email status pelamar #{$application->id}: " . $e->getMessage());
            }
        }

        $successMessage = 'Status lamaran dan data seleksi berhasil disimpan.';
        if ($activationNotice) {
            $successMessage .= ' ' . $activationNotice;
        }

        return back()->with('success', $successMessage);
    }

    /**
     * Activate or link a candidate User account once admin validates the CV beyond 'submitted'.
     */
    private function activateAccountIfValidated(Application $application, string $targetStatus, string $adminName): array
    {
        $approvalStatuses = [
            'screening',
            'screening_passed',
            'interview_scheduled',
            'awaiting_decision',
            'accepted',
        ];

        if ($application->user_id !== null || !in_array($targetStatus, $approvalStatuses, true)) {
            return [];
        }

        $email = strtolower(trim((string) $application->applicant_email));
        if ($email === '') {
            return ['error' => 'Email kandidat tidak tersedia untuk membuat akun Portal Pelamar.'];
        }

        $existingUser = User::whereRaw('LOWER(email) = ?', [$email])->first();
        if ($existingUser) {
            if ($existingUser->is_admin) {
                return ['error' => 'Tidak dapat mengaktifkan akun pelamar karena email tersebut terdaftar sebagai administrator.'];
            }

            Application::withTrashed()
                ->whereNull('user_id')
                ->where('id', '!=', $application->id)
                ->whereRaw('LOWER(applicant_email) = ?', [$email])
                ->update(['user_id' => $existingUser->id]);

            return [
                'user_id' => $existingUser->id,
                'credentials' => ['email' => $existingUser->email, 'password' => null, 'is_new' => false],
                'notice' => "CV lolos validasi dan lamaran ditautkan ke akun Portal Pelamar {$existingUser->email}.",
                'history_details' => "CV divalidasi oleh Admin ({$adminName}) dan lamaran ditautkan ke akun {$existingUser->email}.",
            ];
        }

        $cleanPhone = preg_replace('/\D/', '', (string) $application->applicant_phone);
        $plainPassword = strlen($cleanPhone) >= 6 ? substr($cleanPhone, 0, 6) : '123456';

        $newUser = new User([
            'name' => $application->applicant_name ?: 'Pelamar',
            'email' => $email,
            'phone' => $application->applicant_phone,
            'password' => $plainPassword,
        ]);
        $newUser->is_admin = false;
        $newUser->save();

        // Tautkan juga riwayat lamaran lama dengan email yang sama (misal pernah ditolak sebelumnya)
        Application::withTrashed()
            ->whereNull('user_id')
            ->where('id', '!=', $application->id)
            ->whereRaw('LOWER(applicant_email) = ?', [$email])
            ->update(['user_id' => $newUser->id]);

        return [
            'user_id' => $newUser->id,
            'credentials' => ['email' => $newUser->email, 'password' => $plainPassword, 'is_new' => true],
            'notice' => "Akun Portal Pelamar otomatis dibuat untuk {$newUser->email} (Password awal: {$plainPassword}).",
            'history_details' => "CV lolos validasi awal oleh Admin ({$adminName}). Akun Portal Pelamar dibuat otomatis untuk {$newUser->email}.",
        ];
    }

    public function destroy($id)
    {
        $application = Application::findOrFail($id);
        $adminName = auth()->guard('admin')->user()?->name ?? 'Admin';

        // Catat riwayat sebelum soft delete
        ApplicationStatusHistory::create([
            'application_id' => $application->id,
            'status' => $application->status,
            'action' => 'deleted',
            'actor_name' => "Admin ({$adminName})",
            'details' => "Lamaran posisi {$application->job_position} dihapus dari daftar aktif (soft delete).",
            'changed_at' => now(),
        ]);

        $application->delete();

        return back()->with('success', 'Lamaran berhasil dihapus.');
    }

    /**
     * Lihat Sebagai Pelamar (Render identik dengan komponen portal)
     */
    public function preview($id, Request $request)
    {
        $application = Application::withTrashed()->with(['user', 'statusHistories'])->findOrFail($id);
        $statusData = ApplicationStatusService::map($application);
        $user = $application->user;

        if ($request->query('partial') || $request->ajax()) {
            return view('admin.applications.preview_partial', compact('application', 'statusData', 'user'));
        }

        return view('admin.applications.preview', compact('application', 'statusData', 'user'));
    }

    /**
     * Data Riwayat untuk Drawer Riwayat
     */
    public function history($id)
    {
        $application = Application::withTrashed()->with(['user'])->findOrFail($id);
        
        $histories = ApplicationStatusHistory::where('application_id', $id)
            ->orderBy('changed_at', 'desc')
            ->get();

        $emailLogs = ApplicationEmailLog::where('application_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.applications.history_partial', compact('application', 'histories', 'emailLogs'));
    }

    /**
     * Kirim ulang email yang gagal
     */
    public function resendEmail($logId)
    {
        $emailLog = ApplicationEmailLog::with(['application.user'])->findOrFail($logId);
        $application = $emailLog->application;

        if (!$application || !$emailLog->recipient) {
            return back()->with('error', 'Data lamaran atau penerima email tidak ditemukan.');
        }

        try {
            Mail::to($emailLog->recipient)->send(new ApplicationStatusUpdatedMail($application, true));
            
            $emailLog->update([
                'status' => 'sent',
                'error' => null,
                'sent_at' => now(),
            ]);

            return back()->with('success', "Email berhasil dikirim ulang ke {$emailLog->recipient}.");
        } catch (\Throwable $e) {
            $emailLog->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', "Gagal mengirim ulang email: " . $e->getMessage());
        }
    }
}
