<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'job_position',
        'cv_file',
        'status',
        'interview_at',
        'interviewed_at',
        'interview_method',
        'interview_location',
        'interview_preparation',
        'pic_name',
        'pic_phone',
        'hr_note',
        'notes',
        'attendance_status',
        'attendance_updated_at',
        'attendance_confirmed',
        'attendance_confirmed_at',
        'reschedule_reason',
        'reschedule_requested_at',
        'status_changed_at',
    ];

    protected $casts = [
        'interview_at' => 'datetime',
        'interviewed_at' => 'datetime',
        'attendance_updated_at' => 'datetime',
        'attendance_confirmed' => 'boolean',
        'attendance_confirmed_at' => 'datetime',
        'reschedule_requested_at' => 'datetime',
        'status_changed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCandidateNameAttribute(): string
    {
        return $this->user?->name ?: ($this->applicant_name ?: ('Pelamar #' . $this->id));
    }

    public function getCandidateEmailAttribute(): string
    {
        return $this->user?->email ?: ($this->applicant_email ?: '-');
    }

    public function getCandidatePhoneAttribute(): string
    {
        return $this->user?->phone ?: ($this->applicant_phone ?: '-');
    }

    public function getHasAccountAttribute(): bool
    {
        return !is_null($this->user_id);
    }

    public function statusHistories()
    {
        return $this->hasMany(ApplicationStatusHistory::class)->orderBy('changed_at', 'asc');
    }

    public function emailLogs()
    {
        return $this->hasMany(ApplicationEmailLog::class)->orderBy('created_at', 'desc');
    }

    /**
     * Determine if this application requires admin attention ("Butuh tindakan").
     * a. attendance_status = reschedule_requested
     * b. status = interview_scheduled but interview_at is past
     * c. status = screening_passed and no schedule set for > 3 days
     */
    public function getNeedsActionAttribute(): bool
    {
        if ($this->attendance_status === 'reschedule_requested') {
            return true;
        }

        if ($this->status === 'interview_scheduled' && $this->interview_at && $this->interview_at->isPast()) {
            return true;
        }

        if ($this->status === 'screening_passed' && !$this->interview_at) {
            $baseDate = $this->status_changed_at ?? $this->updated_at ?? $this->created_at;
            if ($baseDate && $baseDate->diffInDays(now()) >= 3) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get complete normalized presentation data based on single status.
     */
    public function getStatusDataAttribute(): array
    {
        return \App\Services\ApplicationStatusService::map($this);
    }

    /**
     * Accessor for interview_at / interviewed_at compatibility.
     */
    public function getInterviewAtAttribute($value)
    {
        if (array_key_exists('interview_at', $this->attributes) && $this->attributes['interview_at'] === null) {
            return null;
        }
        return $value ? \Carbon\Carbon::parse($value) : ($this->attributes['interviewed_at'] ?? null ? \Carbon\Carbon::parse($this->attributes['interviewed_at']) : null);
    }

    /**
     * Accessor for hr_note / notes compatibility.
     */
    public function getHrNoteAttribute($value)
    {
        return $value ?: ($this->attributes['notes'] ?? null);
    }

    /**
     * Get notes with auto-converted clickable URLs.
     */
    public function getNotesFormattedAttribute(): string
    {
        return linkify($this->hr_note ?: $this->notes);
    }

    /**
     * Accessor for full CV / Berkas URL with fallback detection.
     */
    public function getCvUrlAttribute(): ?string
    {
        if (empty($this->cv_file)) {
            return null;
        }

        if (str_starts_with($this->cv_file, 'http://') || str_starts_with($this->cv_file, 'https://')) {
            return $this->cv_file;
        }

        if (str_starts_with($this->cv_file, 'uploads/') || file_exists(public_path($this->cv_file))) {
            return asset($this->cv_file);
        }

        if (file_exists(public_path('storage/' . $this->cv_file))) {
            return asset('storage/' . $this->cv_file);
        }

        return asset($this->cv_file);
    }
}
