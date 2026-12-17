<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'message',
        'status',
        'scheduled_at',
        'notes',
        'is_read',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'is_read' => 'boolean',
    ];

    /**
     * Get notes with auto-converted clickable URLs.
     */
    public function getNotesFormattedAttribute(): string
    {
        return linkify($this->notes);
    }
}
