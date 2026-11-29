<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('contact_messages')) {
            Schema::create('contact_messages', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('email', 255);
                $table->string('subject', 180);
                $table->string('category', 80)->default('General Support');
                $table->text('message');
                $table->string('status', 32)->default('new');
                $table->string('ip_address', 64)->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        // Preserve submitted support inquiries
    }
};
