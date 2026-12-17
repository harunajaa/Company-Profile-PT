<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SmtpSettingController extends Controller
{
    /**
     * Tampilkan halaman formulir pengaturan SMTP.
     */
    public function index()
    {
        $settings = [
            'mail_mailer' => Setting::get('mail_mailer', env('MAIL_MAILER', 'smtp')),
            'mail_host' => Setting::get('mail_host', env('MAIL_HOST', 'smtp.gmail.com')),
            'mail_port' => Setting::get('mail_port', env('MAIL_PORT', '587')),
            'mail_username' => Setting::get('mail_username', env('MAIL_USERNAME', '')),
            'mail_password' => Setting::get('mail_password', env('MAIL_PASSWORD', '')),
            'mail_encryption' => Setting::get('mail_encryption', env('MAIL_ENCRYPTION', 'tls')),
            'mail_from_address' => Setting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'info@indostorage.com')),
            'mail_from_name' => Setting::get('mail_from_name', env('MAIL_FROM_NAME', config('app.name', 'PT Indostorage Solusi Teknologi'))),
        ];

        return view('admin.settings.smtp', compact('settings'));
    }

    /**
     * Simpan pembaruan pengaturan SMTP.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'mail_mailer' => 'required|string',
            'mail_host' => 'required|string',
            'mail_port' => 'required|numeric',
            'mail_username' => 'nullable|string',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        // Terapkan ke konfigurasi runtime
        Setting::applyMailConfig();

        // Perbarui file .env jika file tersebut dapat ditulisi
        $this->updateEnvFile($validated);

        return back()->with('success', 'Pengaturan SMTP berhasil disimpan dan diperbarui.');
    }

    /**
     * Uji coba kirim email untuk memvalidasi kredensial SMTP.
     */
    public function test(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        try {
            // Terapkan konfigurasi SMTP terbaru
            Setting::applyMailConfig();

            $testEmail = $request->test_email;
            $fromAddress = Setting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'info@indostorage.com'));
            $fromName = Setting::get('mail_from_name', env('MAIL_FROM_NAME', 'PT Indostorage Solusi Teknologi'));

            Mail::raw(
                "Halo,\n\nIni adalah email uji coba (test email) dari sistem PT Indostorage Solusi Teknologi.\n\nPengaturan SMTP Anda berfungsi dengan baik dan siap digunakan untuk mengirim notifikasi jadwal konsultasi kepada klien.\n\nWaktu pengiriman: " . now()->format('d M Y, H:i:s') . "\n\nSalam,\nAdmin PT Indostorage Solusi Teknologi",
                function ($message) use ($testEmail, $fromAddress, $fromName) {
                    $message->to($testEmail)
                        ->from($fromAddress, $fromName)
                        ->subject('Uji Coba Pengaturan SMTP - PT Indostorage Solusi Teknologi');
                }
            );

            return back()->with('success', "Koneksi SMTP berhasil! Email uji coba berhasil dikirim ke: {$testEmail}");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email test: ' . $e->getMessage() . '. Pastikan Host, Port, Email, dan Password/App Password sudah sesuai.');
        }
    }

    /**
     * Memperbarui variabel di file .env.
     */
    private function updateEnvFile(array $data): void
    {
        $envPath = base_path('.env');
        if (!file_exists($envPath) || !is_writable($envPath)) {
            return;
        }

        $envContent = file_get_contents($envPath);

        $envMap = [
            'mail_mailer' => 'MAIL_MAILER',
            'mail_host' => 'MAIL_HOST',
            'mail_port' => 'MAIL_PORT',
            'mail_username' => 'MAIL_USERNAME',
            'mail_password' => 'MAIL_PASSWORD',
            'mail_encryption' => 'MAIL_ENCRYPTION',
            'mail_from_address' => 'MAIL_FROM_ADDRESS',
            'mail_from_name' => 'MAIL_FROM_NAME',
        ];

        foreach ($data as $key => $value) {
            if (isset($envMap[$key])) {
                $envKey = $envMap[$key];
                // Quote values with spaces
                $formattedValue = (str_contains((string)$value, ' ') || str_contains((string)$value, '$')) ? '"' . $value . '"' : ($value ?? 'null');
                
                if (preg_match("/^{$envKey}=.*/m", $envContent)) {
                    $envContent = preg_replace("/^{$envKey}=.*/m", "{$envKey}={$formattedValue}", $envContent);
                } else {
                    $envContent .= "\n{$envKey}={$formattedValue}";
                }
            }
        }

        file_put_contents($envPath, $envContent);
    }
}
