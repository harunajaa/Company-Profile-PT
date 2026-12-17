<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Status Lamaran</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.6;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f1f5f9; padding: 30px 15px;">
        <tr>
            <td align="center">
                
                <!-- Main Container -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #0f172a; padding: 28px 30px; text-align: left; border-bottom: 3px solid #cc0000;">
                            <h1 style="margin: 0; font-size: 18px; font-weight: 700; color: #ffffff; letter-spacing: 0.5px;">
                                PT Indostorage Solusi Teknologi
                            </h1>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #94a3b8;">
                                Sistem Rekrutmen &amp; Seleksi Kandidat
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px 30px;">
                            
                            <p style="margin: 0 0 16px 0; font-size: 15px; color: #334155;">
                                Yth. <strong>{{ $user?->name ?? ($candidateName ?? $application->candidate_name) }}</strong>,
                            </p>

                            <p style="margin: 0 0 20px 0; font-size: 14px; color: #334155;">
                                Berikut adalah pembaruan status berkas lamaran kerja Anda untuk posisi <strong>{{ $application->job_position }}</strong>:
                            </p>

                            <!-- Status Box -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase;">
                                                    Posisi yang Dilamar
                                                </td>
                                                <td style="font-size: 14px; color: #0f172a; font-weight: 600; text-align: right;">
                                                    {{ $application->job_position }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-top: 10px; font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase;">
                                                    Status Terkini
                                                </td>
                                                <td style="padding-top: 10px; font-size: 14px; color: #cc0000; font-weight: 700; text-align: right;">
                                                    {{ $statusData['badge']['label'] }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            @php
                                $normStatus = $statusData['status'];
                                $interviewAt = $application->interview_at;
                            @endphp

                            <!-- Rincian Jadwal (Hanya jika status interview_scheduled) -->
                            @if($normStatus === 'interview_scheduled' && $interviewAt)
                                <div style="margin-bottom: 24px;">
                                    <h2 style="margin: 0 0 12px 0; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px;">
                                        Rincian Jadwal Sesi Seleksi
                                    </h2>

                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size: 14px;">
                                        <tr>
                                            <td style="padding: 6px 0; width: 140px; color: #64748b; vertical-align: top;">Waktu Pelaksanaan</td>
                                            <td style="padding: 6px 0; font-weight: 600; color: #0f172a;">
                                                {{ \App\Services\ApplicationStatusService::formatDate($interviewAt) }}, {{ \App\Services\ApplicationStatusService::formatTime($interviewAt) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Metode</td>
                                            <td style="padding: 6px 0; color: #0f172a;">
                                                {{ ucfirst($application->interview_method ?: 'Online') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 6px 0; color: #64748b; vertical-align: top;">
                                                {{ strtolower($application->interview_method) === 'offline' ? 'Alamat Lokasi' : 'Akses Pertemuan' }}
                                            </td>
                                            <td style="padding: 6px 0; color: #0f172a;">
                                                {{ $application->interview_location ?: 'Akan diinformasikan oleh tim rekrutmen' }}
                                            </td>
                                        </tr>
                                        @if($application->interview_preparation)
                                            <tr>
                                                <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Persiapan</td>
                                                <td style="padding: 6px 0; color: #334155;">
                                                    {{ $application->interview_preparation }}
                                                </td>
                                            </tr>
                                        @endif
                                        @if($application->pic_name || $application->pic_phone)
                                            <tr>
                                                <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Kontak PIC Hari H</td>
                                                <td style="padding: 6px 0; color: #0f172a;">
                                                    {{ $application->pic_name }} ({{ $application->pic_phone }})
                                                </td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            @endif

                            <!-- Catatan HRD jika ada -->
                            @if(!empty($accountCredentials) && !empty($accountCredentials['is_new']) && !empty($accountCredentials['password']))
                                <div style="background-color: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #059669; padding: 14px 16px; margin-bottom: 24px; border-radius: 6px; font-size: 13px; color: #065f46;">
                                    <strong style="color: #064e3b; display: block; margin-bottom: 6px;">Akun Portal Pelamar Anda Telah Diaktifkan</strong>
                                    <p style="margin: 0 0 8px 0;">Berkas CV Anda telah lolos validasi awal. Silakan login ke Portal Pelamar menggunakan akun berikut (segera ganti kata sandi Anda setelah masuk):</p>
                                    <p style="margin: 2px 0;"><strong>Email:</strong> {{ $accountCredentials['email'] }}</p>
                                    <p style="margin: 2px 0;"><strong>Password Sementara:</strong> <code style="background: #d1fae5; padding: 2px 6px; border-radius: 4px; font-weight: 700;">{{ $accountCredentials['password'] }}</code></p>
                                </div>
                            @endif

                            @if(!empty($customMessage))
                                <div style="background-color: #f8fafc; border-left: 3px solid #cc0000; padding: 12px 16px; margin-bottom: 24px; font-size: 13px; color: #334155;">
                                    <strong style="color: #0f172a; display: block; margin-bottom: 4px;">Pesan Khusus dari Tim Rekrutmen:</strong>
                                    {{ $customMessage }}
                                </div>
                            @endif

                            @if(!empty($application->hr_note))
                                <div style="background-color: #f8fafc; border-left: 3px solid #64748b; padding: 12px 16px; margin-bottom: 24px; font-size: 13px; color: #334155;">
                                    <strong style="color: #0f172a; display: block; margin-bottom: 4px;">Catatan dari Tim Rekrutmen:</strong>
                                    {{ $application->hr_note }}
                                </div>
                            @endif

                            <!-- Tombol Aksi Tunggal -->
                            <div style="margin: 28px 0 20px 0; text-align: left;">
                                <a href="{{ route('pelamar.dashboard') }}" target="_blank" rel="noopener noreferrer"
                                    style="display: inline-block; background-color: #cc0000; color: #ffffff; text-decoration: none; padding: 11px 22px; font-size: 14px; font-weight: 600; border-radius: 6px;">
                                    Buka portal kandidat
                                </a>
                            </div>

                            <p style="margin: 24px 0 0 0; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 16px;">
                                Mohon segera mengakses portal kandidat untuk mengonfirmasi kehadiran atau memantau tahapan seleksi Anda.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px 30px; text-align: center; border-top: 1px solid #e2e8f0; font-size: 12px; color: #94a3b8;">
                            &copy; {{ date('Y') }} PT Indostorage Solusi Teknologi. Seluruh hak cipta dilindungi.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
