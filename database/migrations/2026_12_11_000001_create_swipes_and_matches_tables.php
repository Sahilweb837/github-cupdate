<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('swipes')) {
            Schema::create('swipes', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('swiper_id');
                $table->unsignedInteger('swipee_id');
                $table->enum('type', ['like', 'dislike', 'superlike']);
                $table->timestamp('created_at')->nullable()->useCurrent();
                $table->unique(['swiper_id', 'swipee_id'], 'unique_swipe');
                $table->index(['swipee_id', 'type'], 'idx_swipes_target_action');
                $table->foreign('swiper_id')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('swipee_id')->references('id')->on('users')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('matches')) {
            Schema::create('matches', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('user1_id');
                $table->unsignedInteger('user2_id');
                $table->timestamp('created_at')->nullable()->useCurrent();
                $table->unique(['user1_id', 'user2_id'], 'unique_match');
                $table->index('user2_id');
                $table->foreign('user1_id')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('user2_id')->references('id')->on('users')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        // Keep interaction history when rolling back this additive migration.
    }
};
