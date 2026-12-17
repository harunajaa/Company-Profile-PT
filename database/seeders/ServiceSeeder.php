<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Data Center Solution',
                'slug' => 'data-center-solution',
                'icon' => 'server',
                'short_description' => 'Solusi pembangunan dan manajemen data center yang aman dan efisien.',
                'description' => 'Kami menyediakan layanan perancangan, instalasi, dan manajemen data center end-to-end dengan standar keamanan tinggi, mencakup rack server, sistem pendingin, dan monitoring 24/7.',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Cloud Storage & Backup',
                'slug' => 'cloud-storage-backup',
                'icon' => 'cloud',
                'short_description' => 'Layanan penyimpanan cloud yang scalable dengan sistem backup otomatis.',
                'description' => 'Layanan cloud storage kami memungkinkan bisnis Anda menyimpan data secara aman dengan kapasitas yang dapat disesuaikan, dilengkapi backup otomatis dan enkripsi tingkat enterprise.',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Network Infrastructure',
                'slug' => 'network-infrastructure',
                'icon' => 'network',
                'short_description' => 'Instalasi dan pemeliharaan infrastruktur jaringan perusahaan.',
                'description' => 'Tim ahli kami merancang dan mengimplementasikan infrastruktur jaringan yang handal, mulai dari LAN, WAN, hingga konfigurasi firewall dan VPN untuk keamanan optimal.',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Cyber Security',
                'slug' => 'cyber-security',
                'icon' => 'shield',
                'short_description' => 'Perlindungan menyeluruh terhadap ancaman siber untuk data perusahaan Anda.',
                'description' => 'Kami menawarkan audit keamanan, penetration testing, dan implementasi sistem keamanan berlapis untuk melindungi aset digital perusahaan dari ancaman siber.',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'IT Consulting',
                'slug' => 'it-consulting',
                'icon' => 'chart',
                'short_description' => 'Konsultasi strategi IT untuk mendukung pertumbuhan bisnis Anda.',
                'description' => 'Layanan konsultasi kami membantu perusahaan merancang roadmap transformasi digital yang tepat sasaran, efisien secara biaya, dan sesuai kebutuhan bisnis.',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Disaster Recovery',
                'slug' => 'disaster-recovery',
                'icon' => 'refresh',
                'short_description' => 'Sistem pemulihan data cepat saat terjadi bencana atau kegagalan sistem.',
                'description' => 'Kami merancang sistem disaster recovery plan (DRP) yang memastikan bisnis Anda tetap berjalan dengan downtime minimal saat terjadi insiden tak terduga.',
                'order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
