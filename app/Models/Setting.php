<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting by key with an optional default.
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting !== null ? $setting->value : $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Apply SMTP settings dynamically to Laravel's runtime mail configuration.
     */
    public static function applyMailConfig(): void
    {
        $mailer = static::get('mail_mailer', env('MAIL_MAILER', 'smtp'));
        $host = static::get('mail_host', env('MAIL_HOST', 'smtp.gmail.com'));
        $port = static::get('mail_port', env('MAIL_PORT', 587));
        $username = static::get('mail_username', env('MAIL_USERNAME'));
        $password = static::get('mail_password', env('MAIL_PASSWORD'));
        $encryption = static::get('mail_encryption', env('MAIL_ENCRYPTION', 'tls'));
        $fromAddress = static::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'info@indostorage.com'));
        $fromName = static::get('mail_from_name', env('MAIL_FROM_NAME', config('app.name', 'PT Indostorage Solusi Teknologi')));

        // If encryption is set to 'none' or 'null', pass null
        if (in_array(strtolower((string)$encryption), ['none', 'null', ''])) {
            $encryption = null;
        }

        config([
            'mail.default' => $mailer ?: 'smtp',
            'mail.mailers.smtp.host' => $host,
            'mail.mailers.smtp.port' => (int) $port,
            'mail.mailers.smtp.encryption' => $encryption,
            'mail.mailers.smtp.username' => $username,
            'mail.mailers.smtp.password' => $password,
            'mail.from.address' => $fromAddress,
            'mail.from.name' => $fromName,
        ]);
    }
}
