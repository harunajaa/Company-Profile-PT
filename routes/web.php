<?php

use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\ConsultationController as AdminConsultationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SmtpSettingController;
use App\Http\Controllers\Admin\RecruitmentSettingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\KarierController;

// Menampilkan form lamaran
Route::get('/lamar', [KarierController::class, 'formLamar'])->name('lamar.form');

// Memproses form lamaran (saat tombol kirim ditekan)
Route::post('/lamar/proses', [KarierController::class, 'storeLamar'])
    ->middleware('throttle:lamar-submit')
    ->name('lamar.store');

// Dashboard pelamar (wajib login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard-pelamar', [KarierController::class, 'dashboard'])->name('pelamar.dashboard');
    Route::get('/pelamar/riwayat', [KarierController::class, 'history'])->name('pelamar.history');
    Route::get('/pelamar/profile', [KarierController::class, 'showProfile'])->name('pelamar.profile');
    Route::put('/pelamar/profile', [KarierController::class, 'updateProfile'])->name('pelamar.profile.update');
    Route::put('/pelamar/password', [KarierController::class, 'updatePassword'])->name('pelamar.password.update');
    Route::delete('/application/{id}/cancel', [KarierController::class, 'cancelApplication'])->name('application.cancel');
    
    // Fitur Jadwal & Aksi Pelamar
    Route::post('/pelamar/aplikasi/{id}/konfirmasi-kehadiran', [KarierController::class, 'confirmAttendance'])->name('pelamar.attendance.confirm');
    Route::post('/pelamar/aplikasi/{id}/ajukan-reschedule', [KarierController::class, 'requestReschedule'])
        ->middleware('throttle:reschedule-submit')
        ->name('pelamar.reschedule.request');
    Route::get('/pelamar/aplikasi/{id}/calendar-ics', [KarierController::class, 'downloadCalendarIcs'])->name('pelamar.calendar.ics');
    Route::post('/pelamar/aplikasi/{id}/simpan-data-berikutnya', [KarierController::class, 'saveForNextJob'])->name('pelamar.save_for_next');
});


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', function (Illuminate\Http\Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about-us', [PageController::class, 'about'])->name('about');

Route::get('/services', function () {
    return redirect('/#services');
})->name('services');
Route::get('/services/{service:slug}', [PageController::class, 'serviceDetail'])->name('services.detail');

Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/{portfolio:slug}', [PageController::class, 'portfolioDetail'])->name('portfolio.detail');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact-submit')
    ->name('contact.store');

// Consultation form submit
Route::post('/consultation', [ConsultationController::class, 'store'])
    ->middleware('throttle:consultation-submit')
    ->name('consultation.store');

Route::get('/rekruitmen', function () {
    // Tambahkan 'pages.' sebelum nama file view
    return view('pages.rekruitmen'); 
})->name('rekruitmen');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);

// Admin login routes (separate from pelamar)
Route::get('/admin/login', [AdminLoginController::class, 'show'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'authenticate']);
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// Admin routes
Route::prefix('admin')->middleware(['auth:admin', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // Applications
    Route::get('/applications', [AdminApplicationController::class, 'index'])->name('admin.applications.index');
    Route::get('/applications/{id}/preview', [AdminApplicationController::class, 'preview'])->name('admin.applications.preview');
    Route::get('/applications/{id}/history', [AdminApplicationController::class, 'history'])->name('admin.applications.history');
    Route::post('/applications/emails/{logId}/resend', [AdminApplicationController::class, 'resendEmail'])->name('admin.applications.email.resend');
    Route::put('/applications/{id}', [AdminApplicationController::class, 'update'])->name('admin.applications.update');
    Route::delete('/applications/{id}', [AdminApplicationController::class, 'destroy'])->name('admin.applications.destroy');

    // Recruitment Settings
    Route::get('/recruitment-settings', [RecruitmentSettingController::class, 'index'])->name('admin.recruitment_settings.index');
    Route::post('/recruitment-settings', [RecruitmentSettingController::class, 'update'])->name('admin.recruitment_settings.update');
    
    // Consultations
    Route::get('/consultations', [AdminConsultationController::class, 'index'])->name('admin.consultations.index');
    Route::put('/consultations/{id}', [AdminConsultationController::class, 'update'])->name('admin.consultations.update');
    Route::delete('/consultations/{id}', [AdminConsultationController::class, 'destroy'])->name('admin.consultations.destroy');
    
    // Messages
    Route::get('/messages', [AdminMessageController::class, 'index'])->name('admin.messages.index');
    Route::get('/messages/{id}', [AdminMessageController::class, 'show'])->name('admin.messages.show');
    Route::delete('/messages/{id}', [AdminMessageController::class, 'destroy'])->name('admin.messages.destroy');

    // SMTP Settings
    Route::get('/smtp-settings', [SmtpSettingController::class, 'index'])->name('admin.smtp.index');
    Route::put('/smtp-settings', [SmtpSettingController::class, 'update'])->name('admin.smtp.update');
    Route::post('/smtp-settings/test', [SmtpSettingController::class, 'test'])->name('admin.smtp.test');

    // Reports & Documentation
    Route::get('/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/reports/export/excel', [AdminReportController::class, 'exportExcel'])->name('admin.reports.export.excel');
    Route::get('/reports/export/pdf', [AdminReportController::class, 'exportPdf'])->name('admin.reports.export.pdf');
});