<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class ConsultationController extends Controller
{
    public function store(Request $request)
    {
        // 1. Time Trap: Deteksi apakah form dikirim oleh bot secara instan
        if (!$request->filled('_form_time')) {
            Log::warning('Spam bot blocked (Missing _form_time) from IP: ' . $request->ip());
            return back()->with('success', 'Terima kasih! Permintaan konsultasi Anda telah dikirim.');
        }

        try {
            $renderedTime = (int) Crypt::decrypt($request->input('_form_time'));
            $timeElapsed = time() - $renderedTime;

            // Jika dikirim kurang dari 1 detik (indikasi bot otomatis)
            if ($timeElapsed < 1) {
                Log::warning("Spam bot blocked via Time Trap ({$timeElapsed}s) from IP: " . $request->ip());
                // Kembalikan respons sukses palsu agar bot tidak memicu percobaan ulang
                return back()->with('success', 'Terima kasih! Permintaan konsultasi Anda telah dikirim.');
            }
        } catch (\Exception $e) {
            Log::warning('Time Trap decryption error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan validasi keamanan formulir. Silakan coba kembali.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'company' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        Consultation::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'company' => $request->company,
            'message' => $request->message,
            'status' => 'Pending',
        ]);

        return back()->with('success', 'Terima kasih! Permintaan konsultasi Anda telah dikirim.');
    }
}
