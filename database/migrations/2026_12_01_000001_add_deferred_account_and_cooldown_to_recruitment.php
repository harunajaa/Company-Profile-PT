<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Ubah user_id menjadi nullable dan simpan snapshot data pelamar pada applications
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();

            if (!Schema::hasColumn('applications', 'applicant_name')) {
                $table->string('applicant_name')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('applications', 'applicant_email')) {
                $table->string('applicant_email')->nullable()->index()->after('applicant_name');
            }
            if (!Schema::hasColumn('applications', 'applicant_phone')) {
                $table->string('applicant_phone', 50)->nullable()->after('applicant_email');
            }

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });

        // 2. Backfill data pelamar untuk lamaran yang sudah ada agar pencarian & cooldown konsisten
        $existingApps = DB::table('applications')
            ->whereNotNull('user_id')
            ->whereNull('applicant_email')
            ->get(['id', 'user_id']);

        foreach ($existingApps as $app) {
            $user = DB::table('users')->where('id', $app->user_id)->first(['name', 'email', 'phone']);
            if ($user) {
                DB::table('applications')
                    ->where('id', $app->id)
                    ->update([
                        'applicant_name' => $user->name,
                        'applicant_email' => $user->email,
                        'applicant_phone' => $user->phone,
                    ]);
            }
        }

        // 3. Seed pengaturan masa tunggu (cooldown) lamaran ulang default 7 hari
        if (Schema::hasTable('company_settings')) {
            $exists = DB::table('company_settings')
                ->where('key', 'reapply_cooldown_days')
                ->exists();

            if (!$exists) {
                DB::table('company_settings')->insert([
                    'key' => 'reapply_cooldown_days',
                    'value' => '7',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }   
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('company_settings')) {
            DB::table('company_settings')->where('key', 'reapply_cooldown_days')->delete();
        }

        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('applications', function (Blueprint $table) {
            if (Schema::hasColumn('applications', 'applicant_phone')) {
                $table->dropColumn('applicant_phone');
            }
            if (Schema::hasColumn('applications', 'applicant_email')) {
                $table->dropIndex(['applicant_email']);
                $table->dropColumn('applicant_email');
            }
            if (Schema::hasColumn('applications', 'applicant_name')) {
                $table->dropColumn('applicant_name');
            }
        });
    }
};
