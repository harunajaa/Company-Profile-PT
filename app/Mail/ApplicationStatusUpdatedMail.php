<?php

namespace App\Mail;

use App\Models\Application;
use App\Services\ApplicationStatusService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusUpdatedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Application $application;
    public bool $scheduleChanged;
    public ?string $customMessage;
    public ?array $accountCredentials;

    /**
     * Create a new message instance.
     */
    public function __construct(Application $application, bool $scheduleChanged = false, ?string $customMessage = null, ?array $accountCredentials = null)
    {
        $this->application = $application;
        $this->scheduleChanged = $scheduleChanged;
        $this->customMessage = $customMessage;
        $this->accountCredentials = $accountCredentials;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $normStatus = ApplicationStatusService::normalize($this->application->status);

        if ($normStatus === ApplicationStatusService::STATUS_INTERVIEW_SCHEDULED && $this->application->interview_at) {
            $dateStr = ApplicationStatusService::formatDate($this->application->interview_at);
            $subject = "Jadwal wawancara {$this->application->job_position} - {$dateStr}";
        } else {
            $statusLabels = [
                'submitted' => 'Berkas masuk',
                'screening' => 'Seleksi berkas',
                'screening_passed' => 'Lolos seleksi berkas',
                'interview_scheduled' => 'Tes & wawancara dijadwalkan',
                'awaiting_decision' => 'Menunggu keputusan',
                'accepted' => 'Diterima',
                'rejected' => 'Tidak lolos',
                'withdrawn' => 'Dibatalkan',
            ];
            $label = $statusLabels[$normStatus] ?? 'Pembaruan Status';
            $subject = "Status Lamaran: {$this->application->job_position} ({$label}) - PT Indostorage Solusi Teknologi";
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.application-status-updated',
            with: [
                'application' => $this->application,
                'user' => $this->application->user,
                'candidateName' => $this->application->candidate_name,
                'statusData' => ApplicationStatusService::map($this->application),
                'customMessage' => $this->customMessage,
                'accountCredentials' => $this->accountCredentials,
            ],
        );
    }
}
