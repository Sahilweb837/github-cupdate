<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hot presence table: separates frequent online/heartbeat writes from the main users table
        if (! Schema::hasTable('user_presence')) {
            Schema::create('user_presence', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->primary();
                $table->string('city', 100)->default('');
                $table->string('state', 100)->default('');
                $table->boolean('is_online')->default(false);
                $table->boolean('in_video_queue')->default(false);
                $table->timestamp('last_active_at')->nullable();

                $table->index(['is_online', 'city', 'last_active_at'], 'idx_presence_online_city');
                $table->index(['is_online', 'state', 'last_active_at'], 'idx_presence_online_state');
                $table->index(['last_active_at'], 'idx_presence_last_active');
            });
        }

        // Pre-aggregated city counters: O(1) city counts instead of COUNT(*) scans at 10L+ users
        if (! Schema::hasTable('city_member_stats')) {
            Schema::create('city_member_stats', function (Blueprint $table) {
                $table->id();
                $table->string('city', 100)->unique();
                $table->string('state', 100)->default('');
                $table->unsignedInteger('total_members')->default(0);
                $table->unsignedInteger('online_members')->default(0);
                $table->timestamp('updated_at')->nullable();

                $table->index(['state', 'online_members'], 'idx_city_stats_state_online');
                $table->index(['total_members'], 'idx_city_stats_total');
            });
        }

        // High-scale composite indexes across core tables
        $this->addIndexSafe('users', ['status', 'profile_visible', 'is_admin', 'last_active'], 'idx_users_active_feed');
        $this->addIndexSafe('users', ['city', 'status', 'profile_visible', 'is_online', 'last_active'], 'idx_users_city_discover');
        $this->addIndexSafe('swipes', ['swiper_id', 'target_id'], 'idx_swipes_pair');
        $this->addIndexSafe('swipes', ['target_id', 'action'], 'idx_swipes_target_action');
        $this->addIndexSafe('user_notifications', ['user_id', 'is_read', 'created_at'], 'idx_notifications_unread');
        $this->addIndexSafe('coffee_dates', ['recipient_id', 'status', 'scheduled_at'], 'idx_coffee_dates_recipient');
        $this->addIndexSafe('visitor_logs', ['city', 'created_at'], 'idx_visitor_logs_city_date');
        $this->addIndexSafe('video_queue', ['status', 'region', 'created_at'], 'idx_video_queue_match');
    }

    public function down(): void
    {
        Schema::dropIfExists('city_member_stats');
        Schema::dropIfExists('user_presence');
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function addIndexSafe(string $table, array $columns, string $indexName): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }
        foreach ($columns as $col) {
            if (! Schema::hasColumn($table, $col)) {
                return;
            }
        }

        try {
            Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
                $blueprint->index($columns, $indexName);
            });
        } catch (Throwable) {
            // Index already exists
        }
    }
};
