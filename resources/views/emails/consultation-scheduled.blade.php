<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Jadwal Konsultasi</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #334155; line-height: 1.6;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f1f5f9; padding: 30px 15px;">
        <tr>
            <td align="center">
                
                <!-- Main Container -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); border: 1px solid #e2e8f0;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #0f172a; padding: 32px 30px; text-align: center; border-bottom: 4px solid #cc0000;">
                            <h1 style="margin: 0; font-size: 20px; font-weight: 800; color: #ffffff; letter-spacing: 0.5px; text-transform: uppercase;">
                                PT Indostorage Solusi Teknologi
                            </h1>
                            <p style="margin: 6px 0 0 0; font-size: 12px; color: #94a3b8; letter-spacing: 1.5px; text-transform: uppercase;">
                                IT Infrastructure &amp; Data Storage Provider
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 36px 32px;">
                            
                            <h2 style="margin: 0 0 16px 0; font-size: 22px; font-weight: 700; color: #0f172a;">
                                Konfirmasi Jadwal Konsultasi
                            </h2>
                            
                            <p style="margin: 0 0 18px 0; font-size: 15px; color: #475569;">
                                Yth. Bapak/Ibu <strong>{{ $consultation->name }}</strong>,
                            </p>

                            <p style="margin: 0 0 24px 0; font-size: 15px; color: #475569;">
                                Terima kasih telah menghubungi kami. Kami dengan senang hati menginformasikan bahwa permohonan konsultasi Anda telah diterima dan telah dijadwalkan oleh tim konsultan kami dengan rincian sebagai berikut:
                            </p>

                            <!-- Schedule Card Box -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #cc0000; border-radius: 8px; margin-bottom: 26px;">
                                <tr>
                                    <td style="padding: 20px 22px;">
                                        
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding-bottom: 12px; font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                                    Hari &amp; Tanggal
                                                </td>
                                                <td style="padding-bottom: 12px; font-size: 15px; color: #0f172a; font-weight: 700; text-align: right;">
                                                    {{ $consultation->scheduled_at ? \Carbon\Carbon::parse($consultation->scheduled_at)->translatedFormat('l, d F Y') : '-' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 12px; font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                                    Waktu Konsultasi
                                                </td>
                                                <td style="padding-bottom: 12px; font-size: 15px; color: #cc0000; font-weight: 700; text-align: right;">
                                                    {{ $consultation->scheduled_at ? \Carbon\Carbon::parse($consultation->scheduled_at)->format('H:i') . ' WIB' : '-' }}
                                                </td>
                                            </tr>
                                            @if($consultation->company)
                                            <tr>
                                                <td style="padding-bottom: 12px; font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                                    Perusahaan / Institusi
                                                </td>
                                                <td style="padding-bottom: 12px; font-size: 14px; color: #0f172a; text-align: right;">
                                                    {{ $consultation->company }}
                                                </td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td style="padding-bottom: 12px; font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                                    Status
                                                </td>
                                                <td style="padding-bottom: 12px; font-size: 14px; color: #2563eb; font-weight: 700; text-align: right;">
                                                    Terjadwal (Scheduled)
                                                </td>
                                            </tr>
                                            @if($consultation->notes)
                                            <tr>
                                                <td colspan="2" style="padding-top: 12px; border-top: 1px dashed #cbd5e1;">
                                                    <span style="display: block; font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">Catatan dari Tim Konsultan:</span>
                                                    <div style="font-size: 14px; color: #1e293b; line-height: 1.6; font-style: italic;">
                                                        "{!! linkify($consultation->notes, 'color: #2563eb; text-decoration: underline; font-weight: 600;') !!}"
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        </table>

                                    </td>
                                </tr>
                            </table>

                            <!-- Instructions -->
                            <p style="margin: 0 0 16px 0; font-size: 14px; color: #475569;">
                                <strong>Langkah Selanjutnya:</strong> Tim konsultan kami akan menghubungi Bapak/Ibu melalui nomor telepon / WhatsApp <strong>{{ $consultation->phone }}</strong> atau membagikan link ruang pertemuan virtual (Google Meet / Zoom) sebelum jadwal berlangsung.
                            </p>

                            <p style="margin: 0 0 28px 0; font-size: 14px; color: #475569;">
                                Jika Bapak/Ibu ingin melakukan penyesuaian jadwal atau membutuhkan informasi tambahan, silakan membalas email ini secara langsung atau menghubungi tim support kami.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <p style="margin: 0; font-size: 14px; color: #64748b;">
                                            Salam hangat,<br>
                                            <strong style="color: #0f172a;">Tim Konsultan PT Indostorage Solusi Teknologi</strong>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 24px 30px; text-align: center; border-top: 1px solid #e2e8f0; font-size: 12px; color: #94a3b8;">
                            <p style="margin: 0 0 6px 0;">
                                &copy; {{ date('Y') }} PT Indostorage Solusi Teknologi. All rights reserved.
                            </p>
                            <p style="margin: 0;">
                                Email ini dikirim secara otomatis sebagai konfirmasi permohonan konsultasi yang diajukan melalui website kami.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
