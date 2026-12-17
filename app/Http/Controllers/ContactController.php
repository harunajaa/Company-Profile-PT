<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Time Trap: Deteksi pengiriman bot otomatis
        if (!$request->filled('_form_time')) {
            Log::warning('Spam bot blocked on contact form (Missing _form_time) from IP: ' . $request->ip());
            return redirect()->route('contact')->with('success', 'Terima kasih! Pesan Anda telah berhasil terkirim. Tim kami akan segera menghubungi Anda.');
        }

        try {
            $renderedTime = (int) Crypt::decrypt($request->input('_form_time'));
            if ((time() - $renderedTime) < 1) {
                Log::warning('Spam bot blocked on contact form via Time Trap from IP: ' . $request->ip());
                return redirect()->route('contact')->with('success', 'Terima kasih! Pesan Anda telah berhasil terkirim. Tim kami akan segera menghubungi Anda.');
            }
        } catch (\Exception $e) {
            Log::warning('Contact form Time Trap decryption error: ' . $e->getMessage());
            return redirect()->route('contact')->withInput()->with('error', 'Terjadi kesalahan validasi keamanan formulir. Silakan coba kembali.');
        }

        try {
            $validated = $request->validate([
                'name'    => ['required', 'string', 'max:255'],
                'email'   => ['required', 'email', 'max:255'],
                'phone'   => ['nullable', 'string', 'max:20'],
                'company' => ['nullable', 'string', 'max:255'],
                'subject' => ['nullable', 'string', 'max:255'],
                'message' => ['required', 'string', 'max:5000'],
            ], [
                'name.required'    => 'Nama wajib diisi.',
                'email.required'   => 'Email wajib diisi.',
                'email.email'      => 'Format email tidak valid.',
                'message.required' => 'Pesan wajib diisi.',
            ]);

            Message::create($validated);

            return redirect()
                ->route('contact')
                ->with('success', 'Terima kasih! Pesan Anda telah berhasil terkirim. Tim kami akan segera menghubungi Anda.');

        } catch (ValidationException $e) {
            return redirect()
                ->route('contact')
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Mohon periksa kembali form yang Anda isi.');

        } catch (\Exception $e) {
            Log::error('Contact form error: ' . $e->getMessage());

            return redirect()
                ->route('contact')
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi nanti.');
        }
    }
}
