<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('video_abuse_reports')) {
            Schema::create('video_abuse_reports', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('reporter_user_id')->nullable()->index();
                $table->string('reporter_name', 120)->default('Guest');
                $table->unsignedBigInteger('reported_user_id')->nullable()->index();
                $table->string('reported_name', 120)->default('Guest');
                $table->string('room_id', 64)->nullable()->index();
                $table->unsignedBigInteger('queue_id')->nullable();
                $table->string('reason', 160);
                $table->text('details')->nullable();
                $table->string('screenshot_path', 255)->nullable();
                $table->string('status', 32)->default('pending')->index();
                $table->text('admin_notes')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Preserve moderation audit history
    }
};
