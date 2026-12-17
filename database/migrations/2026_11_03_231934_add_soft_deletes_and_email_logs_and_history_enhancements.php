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
        // 1. Soft deletes on applications
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // 2. Enhance application_status_histories for event timeline
        Schema::table('application_status_histories', function (Blueprint $table) {
            if (!Schema::hasColumn('application_status_histories', 'action')) {
                $table->string('action', 50)->default('status_changed')->after('status');
            }
            if (!Schema::hasColumn('application_status_histories', 'actor_name')) {
                $table->string('actor_name', 150)->nullable()->after('action');
            }
            if (!Schema::hasColumn('application_status_histories', 'details')) {
                $table->text('details')->nullable()->after('actor_name');
            }
        });

        // 3. Create application_email_logs
        if (!Schema::hasTable('application_email_logs')) {
            Schema::create('application_email_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
                $table->string('recipient', 255);
                $table->string('subject', 255);
                $table->enum('status', ['sent', 'failed'])->default('sent');
                $table->text('error')->nullable();
                $table->dateTime('sent_at')->nullable();
                $table->timestamps();
            });
        }

        // 4. Seed default company settings (note templates and decision estimation)
        $defaultTemplates = json_encode([
            'Mohon hadir 10 menit sebelum sesi seleksi dimulai.',
            'Harap mempersiapkan perangkat laptop dan portofolio proyek terkini.',
            'Terima kasih telah mengikuti seluruh rangkaian tes dan wawancara.',
            'Silakan periksa tautan Google Meet atau Zoom yang telah disediakan.',
        ], JSON_UNESCAPED_UNICODE);

        if (Schema::hasTable('company_settings')) {
            DB::table('company_settings')->updateOrInsert(
                ['key' => 'note_templates'],
                ['value' => $defaultTemplates, 'created_at' => now(), 'updated_at' => now()]
            );

            DB::table('company_settings')->updateOrInsert(
                ['key' => 'decision_estimation_days'],
                ['value' => '3-5 hari kerja', 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('application_email_logs')) {
            Schema::dropIfExists('application_email_logs');
        }

        Schema::table('application_status_histories', function (Blueprint $table) {
            if (Schema::hasColumn('application_status_histories', 'details')) {
                $table->dropColumn('details');
            }
            if (Schema::hasColumn('application_status_histories', 'actor_name')) {
                $table->dropColumn('actor_name');
            }
            if (Schema::hasColumn('application_status_histories', 'action')) {
                $table->dropColumn('action');
            }
        });

        Schema::table('applications', function (Blueprint $table) {
            if (Schema::hasColumn('applications', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
