<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use App\Models\Service;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use App\Providers\AdminUserProvider;
use App\Providers\PelamarUserProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (file_exists(app_path('Helpers/helpers.php'))) {
            require_once app_path('Helpers/helpers.php');
        }
    }

    public function boot(): void
    {
        // Custom user providers
        Auth::provider('admin', function ($app, array $config) {
            return new AdminUserProvider($app['hash'], $config['model']);
        });

        Auth::provider('pelamar', function ($app, array $config) {
            return new PelamarUserProvider($app['hash'], $config['model']);
        });

        // Custom Blade directive for clickable links
        Blade::directive('linkify', function ($expression) {
            return "<?php echo linkify($expression); ?>";
        });

        // Membagikan data $services ke semua file view (termasuk navbar di app.blade.php)
        if (Schema::hasTable('services')) {
            View::share('services', Service::where('is_active', 1)->orderBy('order', 'asc')->get());
        } else {
            View::share('services', collect());
        }

        $this->configureRateLimiters();
    }

    /**
     * Daftarkan rate limiter anti-spam untuk formulir publik dan aksi pelamar.
     */
    protected function configureRateLimiters(): void
    {
        $limiters = [
            'consultation-submit' => ['label' => 'permintaan konsultasi', 'max' => 2, 'minutes' => 10, 'byUser' => false],
            'contact-submit'      => ['label' => 'pesan kontak', 'max' => 2, 'minutes' => 10, 'byUser' => false],
            'lamar-submit'        => ['label' => 'lamaran pekerjaan', 'max' => 5, 'minutes' => 5, 'byUser' => false],
            'reschedule-submit'   => ['label' => 'pengajuan jadwal ulang', 'max' => 2, 'minutes' => 10, 'byUser' => true],
        ];

        foreach ($limiters as $name => $cfg) {
            RateLimiter::for($name, function (Request $request) use ($cfg) {
                $key = $cfg['byUser'] && $request->user()
                    ? 'user:' . $request->user()->id
                    : 'ip:' . $request->ip();

                return Limit::perMinutes($cfg['minutes'], $cfg['max'])
                    ->by($key)
                    ->response(function (Request $request, array $headers) use ($cfg) {
                        $retrySeconds = max(1, (int) ($headers['Retry-After'] ?? ($cfg['minutes'] * 60)));
                        $waitText = $retrySeconds >= 60
                            ? ceil($retrySeconds / 60) . ' menit'
                            : $retrySeconds . ' detik';

                        $message = "Batas pengiriman {$cfg['label']} tercapai (maksimal {$cfg['max']} kali per {$cfg['minutes']} menit). Silakan coba lagi dalam {$waitText}.";

                        if ($request->expectsJson()) {
                            return response()->json([
                                'success' => false,
                                'message' => $message,
                            ], 429, $headers);
                        }

                        return back()
                            ->withInput($request->except('cv', 'password'))
                            ->withErrors(['rate_limit' => $message])
                            ->with('error', $message);
                    });
            });
        }
    }
}
