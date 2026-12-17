<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name',
        'project_title',
        'slug',
        'category',
        'description',
        'content',
        'image',
        'source_url',
        'project_date',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'project_date' => 'date',
    ];

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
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

        return asset('images/insights/big-data-ai.jpg');
    }

    public function getSourceUrlAttribute(): ?string
    {
        if (!empty($this->attributes['source_url'])) {
            return $this->attributes['source_url'];
        }

        $links = [
            'dorong-talenta-digital-siap-kerja-unm-indostorage' => 'https://news.nusamandiri.ac.id/berita/dorong-talenta-digital-siap-kerja-universitas-nusa-mandiri-teken-moa-dengan-pt-indostorage/',
            'sinergi-pendidikan-vokasi-indostorage-smkn1-cimahi' => 'https://majalahsora.com/karena-memiliki-potensi-unggul-indostorage-solusi-teknologi-lakukan-teken-dengan-smkn-1-kota-cimahi/img-20220906-wa0008/',
            'kuliah-bukan-cuma-teori-mahasiswi-unm-bangun-platform-umkm-indostorage' => 'https://news.republika.co.id/berita/t8zvg7368/kuliah-masih-cuma-teori-mahasiswi-unm-ini-sudah-bangun-platform-umkm-di-perusahaan-teknologi',
            'indostorage-raih-penghargaan-public-sector-partner-hitachi-vantara' => 'https://www.instagram.com/p/DD1OE9qyGRN/',
            'sinergi-nashta-group-cdt-hitachi-vantara-ekosistem-it' => 'https://www.instagram.com/p/DRMRp_7Edk2/',
        ];

        return $links[$this->slug] ?? null;
    }
}
