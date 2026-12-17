<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Consultation;
use App\Models\Message;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalApps = Application::count();
        $pendingApps = Application::whereIn('status', ['submitted', 'Menunggu Seleksi Berkas'])->count();
        $inProcessApps = Application::whereIn('status', ['screening', 'screening_passed', 'interview_scheduled', 'awaiting_decision'])->count();
        $acceptedApps = Application::whereIn('status', ['accepted', 'Diterima'])->count();
        $rejectedApps = Application::whereIn('status', ['rejected', 'Ditolak'])->count();

        $totalCons = Consultation::count();
        $pendingCons = Consultation::where('status', 'Pending')->count();
        $scheduledCons = Consultation::where('status', 'Scheduled')->count();
        $completedCons = Consultation::where('status', 'Completed')->count();

        $totalMessages = Message::count();
        $unreadMessages = Message::where('is_read', false)->count();

        $urgentCount = $pendingApps + $pendingCons + $unreadMessages;

        $stats = [
            'total_applications' => $totalApps,
            'pending_applications' => $pendingApps,
            'in_process_applications' => $inProcessApps,
            'accepted' => $acceptedApps,
            'rejected' => $rejectedApps,
            'total_consultations' => $totalCons,
            'pending_consultations' => $pendingCons,
            'scheduled_consultations' => $scheduledCons,
            'completed_consultations' => $completedCons,
            'total_messages' => $totalMessages,
            'unread_messages' => $unreadMessages,
            'urgent_count' => $urgentCount,
        ];

        // Rangkuman: Perlu Ditindaklanjuti (Section 9)
        $rescheduleRequestedCount = Application::where('attendance_status', 'reschedule_requested')->count();
        $pastUnprocessedCount = Application::where('status', 'interview_scheduled')->where('interview_at', '<', now())->count();
        $screeningPassedUnscheduledCount = Application::where('status', 'screening_passed')->whereNull('interview_at')->count();
        $todayScheduledCount = Application::whereDate('interview_at', Carbon::today('Asia/Jakarta'))->count();

        $recruitmentAlerts = [
            'reschedule_requested' => $rescheduleRequestedCount,
            'past_unprocessed' => $pastUnprocessedCount,
            'screening_passed_unscheduled' => $screeningPassedUnscheduledCount,
            'today_scheduled' => $todayScheduledCount,
            'total' => $rescheduleRequestedCount + $pastUnprocessedCount + $screeningPassedUnscheduledCount + $todayScheduledCount,
        ];

        // Funnel percentage calculation
        $funnel = [
            'berkas_pct' => $totalApps > 0 ? round(($pendingApps / $totalApps) * 100) : 0,
            'process_pct' => $totalApps > 0 ? round(($inProcessApps / $totalApps) * 100) : 0,
            'accepted_pct' => $totalApps > 0 ? round(($acceptedApps / $totalApps) * 100) : 0,
            'rejected_pct' => $totalApps > 0 ? round(($rejectedApps / $totalApps) * 100) : 0,
        ];

        $recent_applications = Application::with('user')
            ->orderByRaw("CASE WHEN status = 'submitted' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recent_consultations = Consultation::orderByRaw("CASE WHEN is_read = 0 OR status = 'Pending' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recent_messages = Message::orderByRaw("CASE WHEN is_read = 0 THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recruitmentAlerts', 'funnel', 'recent_applications', 'recent_consultations', 'recent_messages'));
    }
}
