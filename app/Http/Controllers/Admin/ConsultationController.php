<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ConsultationScheduledMail;
use App\Models\Consultation;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ConsultationController extends Controller
{
    public function index()
    {
        $consultations = Consultation::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.consultations.index', compact('consultations'));
    }

    public function update(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);

        $oldScheduledIso = $consultation->scheduled_at
            ? $consultation->scheduled_at->copy()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i')
            : null;
        $newScheduledRaw = $request->input('scheduled_at');
        $newScheduledIso = $newScheduledRaw ? Carbon::parse($newScheduledRaw, 'Asia/Jakarta')->format('Y-m-d\TH:i') : null;

        $request->validate([
            'status' => 'required|in:Pending,Scheduled,Completed,Cancelled',
            'scheduled_at' => [
                $request->status === 'Scheduled' ? 'required' : 'nullable',
                'date',
                function (string $attribute, mixed $value, \Closure $fail) use ($request, $oldScheduledIso, $newScheduledIso) {
                    $isScheduling = ($request->status === 'Scheduled');
                    $dateModified = ($newScheduledIso !== $oldScheduledIso);
                    if (($isScheduling || $dateModified) && Carbon::parse($value, 'Asia/Jakarta')->lt(Carbon::now('Asia/Jakarta')->startOfMinute())) {
                        $fail('Jadwal tanggal dan waktu konsultasi harus ke depan (tidak boleh memilih waktu yang sudah lewat).');
                    }
                },
            ],
            'notes' => 'nullable|string',
        ], [
            'status.required' => 'Status konsultasi wajib dipilih.',
            'status.in' => 'Status konsultasi tidak valid.',
            'scheduled_at.required' => 'Jadwal tanggal dan waktu konsultasi wajib diisi saat status Scheduled.',
            'scheduled_at.date' => 'Format tanggal dan waktu konsultasi tidak valid.',
        ]);

        $consultation->update([
            'status' => $request->status,
            'scheduled_at' => $request->scheduled_at,
            'notes' => $request->notes,
            'is_read' => true,
        ]);

        $emailSent = false;
        $emailError = null;

        // Kirim email otomatis jika status 'Scheduled', ada alamat email, dan checkbox send_email aktif (atau default aktif)
        $shouldSendEmail = $request->boolean('send_email', true);

        if ($request->status === 'Scheduled' && !empty($consultation->email) && $shouldSendEmail) {
            try {
                // Terapkan pengaturan SMTP terbaru dari database / .env
                Setting::applyMailConfig();

                Mail::to($consultation->email)->send(new ConsultationScheduledMail($consultation));
                $emailSent = true;
            } catch (\Exception $e) {
                $emailError = $e->getMessage();
            }
        }

        if ($emailSent) {
            return back()->with('success', "Konsultasi berhasil diupdate dan email konfirmasi jadwal resmi telah terkirim ke: {$consultation->email}");
        }

        if ($emailError) {
            return back()->with('warning', "Konsultasi berhasil diupdate, tetapi pengiriman email gagal: {$emailError}. Silakan periksa kredensial di menu Pengaturan SMTP.");
        }

        return back()->with('success', 'Konsultasi berhasil diupdate.');
    }

    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->delete();
        return back()->with('success', 'Konsultasi berhasil dihapus.');
    }
}
