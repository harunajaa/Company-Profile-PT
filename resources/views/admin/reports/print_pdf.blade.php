<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Resmi - PT Indostorage Solusi Teknologi</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 30px;
            font-size: 12px;
        }

        .paper {
            background: #ffffff;
            max-width: 1050px;
            margin: 0 auto;
            padding: 40px 50px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            border-radius: 4px;
        }

        /* Top Action Bar for screen only */
        .no-print {
            max-width: 1050px;
            margin: 0 auto 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #1e293b;
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .btn-print {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-print:hover { background: #1d4ed8; }

        .btn-close {
            background: #475569;
            color: #ffffff;
        }
        .btn-close:hover { background: #334155; }

        /* Letterhead / Kop Surat */
        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px double #0f172a;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }

        .kop-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .kop-logo-box {
            width: 48px;
            height: 48px;
            background: #1e3a8a;
            color: #ffffff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }

        .kop-title h1 {
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -0.5px;
            text-transform: uppercase;
        }

        .kop-title p {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }

        .kop-contact {
            text-align: right;
            font-size: 11px;
            color: #475569;
            line-height: 1.5;
        }

        /* Document Meta */
        .doc-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .doc-header h2 {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .doc-header .badge-period {
            display: inline-block;
            background: #e2e8f0;
            color: #334155;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Metadata summary grid */
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 24px;
            font-size: 11px;
        }

        .meta-item .label {
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .meta-item .value {
            font-weight: 700;
            color: #0f172a;
            margin-top: 2px;
        }

        /* Section & Tables */
        .section-title {
            font-size: 13px;
            font-weight: 800;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #93c5fd;
            padding-bottom: 4px;
            margin-top: 24px;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }

        th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.3px;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }

        td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            vertical-align: top;
        }

        tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .status-pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-yellow { background: #fef3c7; color: #92400e; }
        .status-blue { background: #dbeafe; color: #1e40af; }
        .status-green { background: #d1fae5; color: #065f46; }
        .status-red { background: #fee2e2; color: #991b1b; }

        /* Signature block */
        .signature-block {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 20px;
            page-break-inside: avoid;
        }

        .signature-col {
            width: 240px;
            text-align: center;
        }

        .signature-line {
            margin-top: 60px;
            border-bottom: 1px solid #0f172a;
            padding-bottom: 2px;
            font-weight: bold;
        }

        /* Print Media Styles */
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .paper {
                box-shadow: none;
                padding: 10px 20px;
                max-width: 100%;
            }
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- Floating Top Bar (Screen Only) -->
    <div class="no-print">
        <div>
            <strong>Pratinjau Cetak / Ekspor PDF</strong>
            <span style="font-size: 11px; color: #94a3b8; margin-left: 10px;">Gunakan tombol di samping untuk mencetak atau menyimpan dokumen sebagai PDF.</span>
        </div>
        <div style="display: flex; gap: 10px;">
            <button onclick="window.print()" class="btn btn-print">
                🖨️ Cetak / Simpan sebagai PDF
            </button>
            <button onclick="window.close()" class="btn btn-close">
                Tutup
            </button>
        </div>
    </div>

    <!-- Paper Container -->
    <div class="paper">
        
        <!-- Kop Surat Resmi -->
        <div class="kop-surat">
            <div class="kop-logo">
                <div class="kop-logo-box">IS</div>
                <div class="kop-title">
                    <h1>PT Indostorage Solusi Teknologi</h1>
                    <p>Enterprise IT Solutions &bull; Data Management &bull; Cloud Infrastructure</p>
                </div>
            </div>
            <div class="kop-contact">
                <strong>Kantor Pusat</strong><br>
                Jl. Terusan Hang Tuah No. 34, Jakarta Selatan<br>
                Email: info@indostorage.com | Telp: +62 21 8901 2345
            </div>
        </div>

        <!-- Document Header -->
        <div class="doc-header">
            <h2>REKAPITULASI DOKUMENTASI &amp; LAPORAN OPERASIONAL</h2>
            <div class="badge-period">
                Periode Data: 
                <strong>
                    @if($startDate && $endDate)
                        {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
                    @else
                        Semua Periode (Keseluruhan Data)
                    @endif
                </strong>
            </div>
        </div>

        <!-- Metadata Summary Box -->
        <div class="meta-grid">
            <div class="meta-item">
                <div class="label">Kategori Dokumen</div>
                <div class="value">{{ strtoupper($type === 'all' ? 'Laporan Lengkap (Semua)' : $type) }}</div>
            </div>
            <div class="meta-item">
                <div class="label">Total Pelamar</div>
                <div class="value">{{ $summary['total_applications'] }} Berkas</div>
            </div>
            <div class="meta-item">
                <div class="label">Total Konsultasi</div>
                <div class="value">{{ $summary['total_consultations'] }} Leads</div>
            </div>
            <div class="meta-item">
                <div class="label">Total Pesan Masuk</div>
                <div class="value">{{ $summary['total_messages'] }} Pesan</div>
            </div>
        </div>

        <!-- 1. Bagian Pelamar Kerja -->
        @if(in_array($type, ['applications', 'all']))
            <div class="section-title">1. Dokumentasi &amp; Histori Pelamar Kerja</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 30px;">No</th>
                        <th>Nama Pelamar</th>
                        <th>Kontak (Email / Telp)</th>
                        <th>Posisi Dilamar</th>
                        <th>Status Seleksi</th>
                        <th>Wawancara</th>
                        <th>Tgl Melamar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $index => $app)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td><strong>{{ $app->candidate_name }}</strong></td>
                            <td>{{ $app->candidate_email }}<br><small style="color: #64748b;">{{ $app->candidate_phone }}</small></td>
                            <td>{{ $app->job_position }}</td>
                            <td>
                                <span class="status-pill 
                                    {{ $app->status === 'Menunggu Seleksi Berkas' ? 'status-yellow' : '' }}
                                    {{ in_array($app->status, ['Lolos Seleksi Berkas', 'Dijadwalkan Tes', 'Dijadwalkan Wawancara']) ? 'status-blue' : '' }}
                                    {{ $app->status === 'Diterima' ? 'status-green' : '' }}
                                    {{ $app->status === 'Ditolak' ? 'status-red' : '' }}">
                                    {{ $app->status }}
                                </span>
                            </td>
                            <td>{{ $app->interviewed_at ? $app->interviewed_at->format('d/m/Y H:i') : '-' }}</td>
                            <td>{{ $app->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: #94a3b8; padding: 20px;">
                                Tidak ada data pelamar pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        <!-- 2. Bagian Konsultasi -->
        @if(in_array($type, ['consultations', 'all']))
            <div class="section-title">2. Dokumentasi &amp; Histori Permintaan Konsultasi</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 30px;">No</th>
                        <th>Nama Klien</th>
                        <th>Perusahaan</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th>Jadwal Sesi</th>
                        <th>Tgl Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($consultations as $index => $cons)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td><strong>{{ $cons->name }}</strong></td>
                            <td>{{ $cons->company ?? '-' }}</td>
                            <td>{{ $cons->email }}<br><small style="color: #64748b;">{{ $cons->phone }}</small></td>
                            <td>
                                <span class="status-pill 
                                    {{ $cons->status === 'Pending' ? 'status-yellow' : '' }}
                                    {{ $cons->status === 'Scheduled' ? 'status-blue' : '' }}
                                    {{ $cons->status === 'Completed' ? 'status-green' : '' }}
                                    {{ $cons->status === 'Cancelled' ? 'status-red' : '' }}">
                                    {{ $cons->status }}
                                </span>
                            </td>
                            <td>{{ $cons->scheduled_at ? $cons->scheduled_at->format('d/m/Y H:i') : '-' }}</td>
                            <td>{{ $cons->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: #94a3b8; padding: 20px;">
                                Tidak ada data permintaan konsultasi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        <!-- 3. Bagian Pesan Masuk -->
        @if(in_array($type, ['messages', 'all']))
            <div class="section-title">3. Dokumentasi &amp; Histori Pesan Masuk (Contact Us)</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 30px;">No</th>
                        <th>Pengirim</th>
                        <th>Kontak</th>
                        <th>Subjek / Topik</th>
                        <th>Ringkasan Pesan</th>
                        <th>Status</th>
                        <th>Tgl Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $index => $msg)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td><strong>{{ $msg->name }}</strong></td>
                            <td>{{ $msg->email }}</td>
                            <td>{{ $msg->subject ?? '-' }}</td>
                            <td style="max-width: 250px;">{{ \Illuminate\Support\Str::limit($msg->message, 120) }}</td>
                            <td>
                                <span class="status-pill {{ $msg->is_read ? 'status-green' : 'status-yellow' }}">
                                    {{ $msg->is_read ? 'Terbaca' : 'Baru' }}
                                </span>
                            </td>
                            <td>{{ $msg->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: #94a3b8; padding: 20px;">
                                Tidak ada pesan masuk pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        <!-- Sign-off Formal Footer -->
        <div class="signature-block">
            <div class="signature-col">
                <p>Dicetak Oleh Operator:</p>
                <div class="signature-line">
                    {{ auth()->guard('admin')->user()?->name ?? 'Admin Sistem' }}
                </div>
                <small style="color: #64748b;">Waktu: {{ now()->format('d/m/Y H:i:s') }}</small>
            </div>

            <div class="signature-col">
                <p>Mengetahui &amp; Menyetujui:</p>
                <div class="signature-line">
                    Pimpinan / Management
                </div>
                <small style="color: #64748b;">PT Indostorage Solusi Teknologi</small>
            </div>
        </div>

    </div>

</body>
</html>
