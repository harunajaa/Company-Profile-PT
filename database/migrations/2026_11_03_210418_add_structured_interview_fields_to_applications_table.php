<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('interview_stage')->nullable()->after('interviewed_at');
            $table->string('interview_method')->default('Online')->after('interview_stage');
            $table->string('meeting_link')->nullable()->after('interview_method');
            $table->text('interview_location')->nullable()->after('meeting_link');
            $table->string('interview_duration')->default('45 - 60 menit')->after('interview_location');
            $table->text('interview_preparation')->nullable()->after('interview_duration');
            $table->string('pic_name')->default('Tim HRD Indostorage')->after('interview_preparation');
            $table->string('pic_phone')->default('0895321083074')->after('pic_name');
            $table->boolean('attendance_confirmed')->default(false)->after('pic_phone');
            $table->timestamp('attendance_confirmed_at')->nullable()->after('attendance_confirmed');
            $table->text('reschedule_reason')->nullable()->after('attendance_confirmed_at');
            $table->timestamp('reschedule_requested_at')->nullable()->after('reschedule_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'interview_stage',
                'interview_method',
                'meeting_link',
                'interview_location',
                'interview_duration',
                'interview_preparation',
                'pic_name',
                'pic_phone',
                'attendance_confirmed',
                'attendance_confirmed_at',
                'reschedule_reason',
                'reschedule_requested_at',
            ]);
        });
    }
};
