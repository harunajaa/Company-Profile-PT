<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Perbarui skema tabel applications
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'interview_at')) {
                $table->dateTime('interview_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('applications', 'hr_note')) {
                $table->text('hr_note')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('applications', 'attendance_status')) {
                $table->enum('attendance_status', ['pending', 'confirmed', 'reschedule_requested'])
                    ->default('pending')
                    ->after('pic_phone');
            }
            if (!Schema::hasColumn('applications', 'attendance_updated_at')) {
                $table->dateTime('attendance_updated_at')->nullable()->after('attendance_status');
            }
            if (!Schema::hasColumn('applications', 'status_changed_at')) {
                $table->dateTime('status_changed_at')->nullable()->after('reschedule_reason');
            }
        });

        // Pastikan kolom method, location, preparation, pic_name, pic_phone ada
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'interview_method')) {
                $table->string('interview_method', 20)->nullable()->after('interview_at');
            }
            if (!Schema::hasColumn('applications', 'interview_location')) {
                $table->text('interview_location')->nullable()->after('interview_method');
            }
            if (!Schema::hasColumn('applications', 'interview_preparation')) {
                $table->text('interview_preparation')->nullable()->after('interview_location');
            }
            if (!Schema::hasColumn('applications', 'pic_name')) {
                $table->string('pic_name')->nullable()->after('interview_preparation');
            }
            if (!Schema::hasColumn('applications', 'pic_phone')) {
                $table->string('pic_phone')->nullable()->after('pic_name');
            }
            if (!Schema::hasColumn('applications', 'reschedule_reason')) {
                $table->text('reschedule_reason')->nullable()->after('attendance_updated_at');
            }
        });

        // 2. Buat tabel company_settings untuk pengaturan default perusahaan
        if (!Schema::hasTable('company_settings')) {
            Schema::create('company_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });

            // Seed default settings
            DB::table('company_settings')->insert([
                [
                    'key' => 'default_pic_name',
                    'value' => 'Tim Rekrutmen PT Indostorage Solusi Teknologi',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'default_pic_phone',
                    'value' => '0895321083074',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'default_preparation',
                    'value' => 'Membawa kartu identitas resmi (KTP), laptop dengan koneksi internet stabil, dan berkas portofolio terkini.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'hr_email',
                    'value' => 'hrd@indostorage.co.id',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // 3. Buat tabel application_status_histories untuk mencatat tanggal perubahan status
        if (!Schema::hasTable('application_status_histories')) {
            Schema::create('application_status_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
                $table->string('status', 50);
                $table->dateTime('changed_at');
                $table->timestamps();
            });
        }

        // 4. Migrasi data lama ke 8 status canonical dan sinkronisasi kolom
        $existingApps = DB::table('applications')->get();
        foreach ($existingApps as $app) {
            $oldStatus = trim(strtolower($app->status ?? ''));
            $newStatus = match ($oldStatus) {
                'submitted', 'menunggu seleksi berkas', 'menunggu berkas', 'pending', 'baru' => 'submitted',
                'screening', 'seleksi berkas', 'seleksi' => 'screening',
                'screening_passed', 'lolos seleksi berkas', 'lolos berkas' => 'screening_passed',
                'interview_scheduled', 'dijadwalkan wawancara', 'dijadwalkan tes', 'interview', 'tes' => 'interview_scheduled',
                'awaiting_decision', 'menunggu keputusan', 'tes selesai' => 'awaiting_decision',
                'accepted', 'diterima' => 'accepted',
                'rejected', 'ditolak', 'tidak lolos' => 'rejected',
                'withdrawn', 'dibatalkan' => 'withdrawn',
                default => 'submitted',
            };

            // Tentukan status_changed_at
            $statusChangedAt = $app->updated_at ?? $app->created_at ?? now();

            // Salin interviewed_at ke interview_at jika kosong
            $interviewAt = $app->interview_at ?? $app->interviewed_at ?? null;

            // Salin notes ke hr_note jika kosong
            $hrNote = $app->hr_note ?? $app->notes ?? null;

            // Tentukan attendance_status dari attendance_confirmed
            $attStatus = 'pending';
            if (isset($app->attendance_confirmed) && $app->attendance_confirmed) {
                $attStatus = 'confirmed';
            } elseif (!empty($app->reschedule_reason)) {
                $attStatus = 'reschedule_requested';
            }

            // Update record aplikasi
            DB::table('applications')->where('id', $app->id)->update([
                'status' => $newStatus,
                'interview_at' => $interviewAt,
                'hr_note' => $hrNote,
                'attendance_status' => $attStatus,
                'attendance_updated_at' => $app->attendance_confirmed_at ?? null,
                'status_changed_at' => $statusChangedAt,
            ]);

            // Buat history status jika belum ada
            $historyExists = DB::table('application_status_histories')
                ->where('application_id', $app->id)
                ->where('status', $newStatus)
                ->exists();

            if (!$historyExists) {
                // Selalu catat submitted pada created_at
                DB::table('application_status_histories')->insert([
                    'application_id' => $app->id,
                    'status' => 'submitted',
                    'changed_at' => $app->created_at ?? now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Jika status saat ini bukan submitted, catat juga status sekarang
                if ($newStatus !== 'submitted') {
                    DB::table('application_status_histories')->insert([
                        'application_id' => $app->id,
                        'status' => $newStatus,
                        'changed_at' => $statusChangedAt,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // 5. Hapus kolom interview_stage dan interview_duration jika ada
        Schema::table('applications', function (Blueprint $table) {
            $dropCols = [];
            if (Schema::hasColumn('applications', 'interview_stage')) {
                $dropCols[] = 'interview_stage';
            }
            if (Schema::hasColumn('applications', 'interview_duration')) {
                $dropCols[] = 'interview_duration';
            }
            if (!empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_status_histories');
        Schema::dropIfExists('company_settings');

        Schema::table('applications', function (Blueprint $table) {
            $dropCols = [];
            foreach (['interview_at', 'hr_note', 'attendance_status', 'attendance_updated_at', 'status_changed_at'] as $col) {
                if (Schema::hasColumn('applications', $col)) {
                    $dropCols[] = $col;
                }
            }
            if (!empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }
};
