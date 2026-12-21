<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('chat_requests')) {
            return;
        }

        Schema::table('chat_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('chat_requests', 'sender_name')) {
                $table->string('sender_name', 100)->nullable();
            }
            if (! Schema::hasColumn('chat_requests', 'sender_avatar')) {
                $table->string('sender_avatar', 255)->nullable();
            }
            if (! Schema::hasColumn('chat_requests', 'message')) {
                $table->string('message', 255)->nullable();
            }
        });
    }

    public function down(): void
    {
        // Preserve existing connection requests during rollback.
    }
};
