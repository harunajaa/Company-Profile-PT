<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ServiceDetail;
class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'icon',
        'short_description',
        'description',
        'image',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return (str_starts_with($this->image, 'http') || str_starts_with($this->image, 'images/'))
                ? asset($this->image)
                : asset('storage/' . $this->image);
        }

        $fallbacks = [
            'it-infrastructure' => 'images/services/it-infrastructure.jpg',
            'data-ai' => 'images/services/data-ai.jpg',
            'devsecops' => 'images/services/devsecops.jpg',
            'software-development' => 'images/services/software-development.jpg',
            'cybersecurity' => 'images/services/cybersecurity.jpg',
        ];

        return asset($fallbacks[$this->slug] ?? 'images/services/it-infrastructure.jpg');
    }

    public function details()
    {
        return $this->hasMany(ServiceDetail::class, 'service_id', 'id');
    }
}
