<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Consultation;
use App\Models\Message;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman dokumentasi & laporan data.
     */
    public function index(Request $request)
    {
        $dateRange = $this->resolveDateRange($request);
        $startDate = $dateRange['start_date'];
        $endDate = $dateRange['end_date'];
        $preset = $dateRange['preset'];

        // 1. Query KPI Statistik Pelamar
        $appBase = Application::query();
        $this->filterByDate($appBase, $startDate, $endDate);
        $appStats = [
            'total' => (clone $appBase)->count(),
            'pending' => (clone $appBase)->where('status', 'Menunggu Seleksi Berkas')->count(),
            'in_process' => (clone $appBase)->whereIn('status', ['Lolos Seleksi Berkas', 'Dijadwalkan Tes', 'Dijadwalkan Wawancara'])->count(),
            'accepted' => (clone $appBase)->where('status', 'Diterima')->count(),
            'rejected' => (clone $appBase)->where('status', 'Ditolak')->count(),
        ];

        // 2. Query KPI Statistik Konsultasi
        $consBase = Consultation::query();
        $this->filterByDate($consBase, $startDate, $endDate);
        $consStats = [
            'total' => (clone $consBase)->count(),
            'pending' => (clone $consBase)->where('status', 'Pending')->count(),
            'scheduled' => (clone $consBase)->where('status', 'Scheduled')->count(),
            'completed' => (clone $consBase)->where('status', 'Completed')->count(),
            'cancelled' => (clone $consBase)->where('status', 'Cancelled')->count(),
        ];

        // 3. Query KPI Statistik Pesan Masuk
        $msgBase = Message::query();
        $this->filterByDate($msgBase, $startDate, $endDate);
        $msgStats = [
            'total' => (clone $msgBase)->count(),
            'unread' => (clone $msgBase)->where('is_read', false)->count(),
            'read' => (clone $msgBase)->where('is_read', true)->count(),
        ];

        // 4. Data Histori per Tab (dengan pencarian jika diisi)
        $search = $request->input('search');

        // Tab Pelamar
        $appQuery = Application::with('user')->orderBy('created_at', 'desc');
        $this->filterByDate($appQuery, $startDate, $endDate);
        if ($search) {
            $appQuery->where(function ($q) use ($search) {
                $q->where('job_position', 'like', "%{$search}%")
                  ->orWhere('applicant_name', 'like', "%{$search}%")
                  ->orWhere('applicant_email', 'like', "%{$search}%")
                  ->orWhere('applicant_phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }
        $applications = $appQuery->paginate(15, ['*'], 'app_page')->withQueryString();

        // Tab Konsultasi
        $consQuery = Consultation::orderBy('created_at', 'desc');
        $this->filterByDate($consQuery, $startDate, $endDate);
        if ($search) {
            $consQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }
        $consultations = $consQuery->paginate(15, ['*'], 'cons_page')->withQueryString();

        // Tab Pesan
        $msgQuery = Message::orderBy('created_at', 'desc');
        $this->filterByDate($msgQuery, $startDate, $endDate);
        if ($search) {
            $msgQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }
        $messages = $msgQuery->paginate(15, ['*'], 'msg_page')->withQueryString();

        return view('admin.reports.index', compact(
            'appStats',
            'consStats',
            'msgStats',
            'applications',
            'consultations',
            'messages',
            'startDate',
            'endDate',
            'preset',
            'search'
        ));
    }

    /**
     * Ekspor data terpilih ke format Excel (.csv dengan UTF-8 BOM).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $dateRange = $this->resolveDateRange($request);
        $startDate = $dateRange['start_date'];
        $endDate = $dateRange['end_date'];
        $type = $request->input('type', 'all');

        $timestamp = now()->format('Ymd_His');
        $filename = "Laporan_Indostorage_{$type}_{$timestamp}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($type, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            // Tulis UTF-8 BOM agar Microsoft Excel langsung membaca karakter spesial dengan benar
            fputs($file, "\xEF\xBB\xBF");

            $periodText = ($startDate && $endDate) ? "{$startDate} s/d {$endDate}" : "Semua Waktu";

            // Header informasi umum laporan
            fputcsv($file, ['PT INDOSTORAGE SOLUSI TEKNOLOGI - REKAPITULASI DOKUMENTASI']);
            fputcsv($file, ['Periode Filter:', $periodText]);
            fputcsv($file, ['Waktu Unduh:', now()->format('d/m/Y H:i:s')]);
            fputcsv($file, ['Tipe Laporan:', strtoupper($type)]);
            fputcsv($file, []); // baris kosong

            if (in_array($type, ['applications', 'all'])) {
                fputcsv($file, ['=== HISTORI PELAMAR KERJA ===']);
                fputcsv($file, ['No', 'ID', 'Nama Pelamar', 'Email', 'No Telepon', 'Posisi Dilamar', 'Status Seleksi', 'Jadwal Wawancara', 'Catatan Admin', 'Tanggal Melamar']);

                $appQuery = Application::with('user')->orderBy('created_at', 'desc');
                $this->filterByDate($appQuery, $startDate, $endDate);
                $no = 1;
                foreach ($appQuery->cursor() as $app) {
                    fputcsv($file, [
                        $no++,
                        $app->id,
                        $app->candidate_name,
                        $app->candidate_email,
                        $app->candidate_phone,
                        $app->job_position,
                        $app->status,
                        $app->interviewed_at ? $app->interviewed_at->format('d/m/Y H:i') : '-',
                        $app->notes ?? '-',
                        $app->created_at->format('d/m/Y H:i:s'),
                    ]);
                }
                fputcsv($file, []);
            }

            if (in_array($type, ['consultations', 'all'])) {
                fputcsv($file, ['=== HISTORI PERMINTAAN KONSULTASI (LEADS) ===']);
                fputcsv($file, ['No', 'ID', 'Nama Klien', 'Perusahaan', 'Email', 'No Telepon', 'Status', 'Jadwal Sesi', 'Pesan Klien', 'Catatan Admin', 'Tanggal Masuk']);

                $consQuery = Consultation::orderBy('created_at', 'desc');
                $this->filterByDate($consQuery, $startDate, $endDate);
                $no = 1;
                foreach ($consQuery->cursor() as $cons) {
                    fputcsv($file, [
                        $no++,
                        $cons->id,
                        $cons->name,
                        $cons->company ?? '-',
                        $cons->email,
                        $cons->phone,
                        $cons->status,
                        $cons->scheduled_at ? $cons->scheduled_at->format('d/m/Y H:i') : '-',
                        $cons->message ?? '-',
                        $cons->notes ?? '-',
                        $cons->created_at->format('d/m/Y H:i:s'),
                    ]);
                }
                fputcsv($file, []);
            }

            if (in_array($type, ['messages', 'all'])) {
                fputcsv($file, ['=== HISTORI PESAN MASUK (CONTACT US) ===']);
                fputcsv($file, ['No', 'ID', 'Nama Pengirim', 'Email', 'No Telepon', 'Perusahaan', 'Subjek', 'Isi Pesan', 'Status Baca', 'Tanggal Masuk']);

                $msgQuery = Message::orderBy('created_at', 'desc');
                $this->filterByDate($msgQuery, $startDate, $endDate);
                $no = 1;
                foreach ($msgQuery->cursor() as $msg) {
                    fputcsv($file, [
                        $no++,
                        $msg->id,
                        $msg->name,
                        $msg->email,
                        $msg->phone ?? '-',
                        $msg->company ?? '-',
                        $msg->subject ?? '-',
                        $msg->message,
                        $msg->is_read ? 'Sudah Dibaca' : 'Belum Dibaca',
                        $msg->created_at->format('d/m/Y H:i:s'),
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Tampilkan pratinjau cetak berstandar PDF resmi berkop surat.
     */
    public function exportPdf(Request $request)
    {
        $dateRange = $this->resolveDateRange($request);
        $startDate = $dateRange['start_date'];
        $endDate = $dateRange['end_date'];
        $type = $request->input('type', 'all');

        // Query Data untuk PDF
        $applications = collect();
        if (in_array($type, ['applications', 'all'])) {
            $appQuery = Application::with('user')->orderBy('created_at', 'desc');
            $this->filterByDate($appQuery, $startDate, $endDate);
            $applications = $appQuery->get();
        }

        $consultations = collect();
        if (in_array($type, ['consultations', 'all'])) {
            $consQuery = Consultation::orderBy('created_at', 'desc');
            $this->filterByDate($consQuery, $startDate, $endDate);
            $consultations = $consQuery->get();
        }

        $messages = collect();
        if (in_array($type, ['messages', 'all'])) {
            $msgQuery = Message::orderBy('created_at', 'desc');
            $this->filterByDate($msgQuery, $startDate, $endDate);
            $messages = $msgQuery->get();
        }

        $summary = [
            'total_applications' => $applications->count(),
            'total_consultations' => $consultations->count(),
            'total_messages' => $messages->count(),
        ];

        return view('admin.reports.print_pdf', compact(
            'type',
            'startDate',
            'endDate',
            'applications',
            'consultations',
            'messages',
            'summary'
        ));
    }

    /**
     * Tentukan rentang tanggal berdasarkan input preset atau manual.
     */
    protected function resolveDateRange(Request $request): array
    {
        $preset = $request->input('preset', 'all');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if ($preset === 'today') {
            $startDate = now()->startOfDay()->toDateString();
            $endDate = now()->endOfDay()->toDateString();
        } elseif ($preset === '7days') {
            $startDate = now()->subDays(6)->startOfDay()->toDateString();
            $endDate = now()->endOfDay()->toDateString();
        } elseif ($preset === 'this_month') {
            $startDate = now()->startOfMonth()->toDateString();
            $endDate = now()->endOfMonth()->toDateString();
        } elseif ($preset === 'this_year') {
            $startDate = now()->startOfYear()->toDateString();
            $endDate = now()->endOfYear()->toDateString();
        } elseif ($preset === 'custom' && $startDate && $endDate) {
            // Gunakan rentang manual yang diisi
        } else {
            // Default: 'all'
            $preset = 'all';
            $startDate = null;
            $endDate = null;
        }

        return [
            'preset' => $preset,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];
    }

    /**
     * Terapkan klausa filter tanggal pada query builder.
     */
    protected function filterByDate($query, $startDate, $endDate)
    {
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }
        return $query;
    }
}
