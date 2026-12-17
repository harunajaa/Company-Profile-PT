<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use Illuminate\Http\Request;

class RecruitmentSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'default_pic_name' => CompanySetting::get('default_pic_name', config('company.default_pic_name')),
            'default_pic_phone' => CompanySetting::get('default_pic_phone', config('company.default_pic_phone')),
            'default_preparation' => CompanySetting::get('default_preparation', config('company.default_preparation')),
            'decision_estimation_days' => CompanySetting::get('decision_estimation_days', '3-5 hari kerja'),
            'reapply_cooldown_days' => (int) CompanySetting::get('reapply_cooldown_days', '7'),
            'hr_email' => CompanySetting::get('hr_email', config('company.hr_email', 'hrd@indostorage.co.id')),
            'note_templates' => json_decode(CompanySetting::get('note_templates', '[]'), true) ?: [
                'Mohon hadir 10 menit sebelum sesi seleksi dimulai.',
                'Harap mempersiapkan perangkat laptop dan portofolio proyek terkini.',
                'Terima kasih telah mengikuti seluruh rangkaian tes dan wawancara.',
                'Silakan periksa tautan Google Meet atau Zoom yang telah disediakan.',
            ],
        ];

        return view('admin.settings.recruitment', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'default_pic_name' => 'required|string|max:255',
            'default_pic_phone' => ['required', 'regex:/^[0-9+\s\-]+$/'],
            'default_preparation' => 'required|string|max:1000',
            'decision_estimation_days' => 'required|string|max:100',
            'reapply_cooldown_days' => 'required|integer|min:0|max:365',
            'hr_email' => 'required|email|max:255',
            'note_templates' => 'nullable|array',
            'note_templates.*' => 'nullable|string|max:500',
        ], [
            'default_pic_name.required' => 'Nama PIC wajib diisi.',
            'default_pic_phone.required' => 'Nomor telepon PIC wajib diisi.',
            'default_pic_phone.regex' => 'Format nomor telepon PIC tidak valid.',
            'default_preparation.required' => 'Teks yang perlu disiapkan wajib diisi.',
            'decision_estimation_days.required' => 'Estimasi hasil keputusan wajib diisi.',
            'reapply_cooldown_days.required' => 'Masa tunggu lamar ulang wajib diisi.',
            'reapply_cooldown_days.integer' => 'Masa tunggu harus berupa angka bulat.',
            'reapply_cooldown_days.min' => 'Masa tunggu minimal 0 hari.',
            'reapply_cooldown_days.max' => 'Masa tunggu maksimal 365 hari.',
            'hr_email.required' => 'Email HRD wajib diisi.',
            'hr_email.email' => 'Format email HRD tidak valid.',
        ]);

        CompanySetting::set('default_pic_name', $validated['default_pic_name']);
        CompanySetting::set('default_pic_phone', $validated['default_pic_phone']);
        CompanySetting::set('default_preparation', $validated['default_preparation']);
        CompanySetting::set('decision_estimation_days', $validated['decision_estimation_days']);
        CompanySetting::set('reapply_cooldown_days', (string) $validated['reapply_cooldown_days']);
        CompanySetting::set('hr_email', $validated['hr_email']);

        // Filter empty template strings
        $templates = array_values(array_filter(array_map('trim', $request->input('note_templates', []))));
        CompanySetting::set('note_templates', json_encode($templates, JSON_UNESCAPED_UNICODE));

        return back()->with('success', 'Pengaturan rekrutmen berhasil disimpan.');
    }
}
