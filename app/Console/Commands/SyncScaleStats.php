<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SyncScaleStats extends Command
{
    protected $signature = 'cupdate:sync-scale-stats {--prune-days=30 : Days of visitor logs to retain}';

    protected $description = 'Aggregate city_member_stats, mark stale user_presence offline, and prune old visitor logs';

    public function handle(): int
    {
        $now = now();
        $staleCutoff = $now->copy()->subMinutes(10);

        if (Schema::hasTable('user_presence')) {
            DB::table('user_presence')
                ->where('is_online', true)
                ->where('last_active_at', '<', $staleCutoff)
                ->update(['is_online' => false, 'in_video_queue' => false]);
        }

        if (Schema::hasTable('users') && Schema::hasTable('city_member_stats')) {
            $rows = DB::table('users')
                ->selectRaw('city, MAX(state) as state, COUNT(*) as total_members, SUM(CASE WHEN is_online = 1 OR last_active >= ? THEN 1 ELSE 0 END) as online_members', [$staleCutoff])
                ->where('status', 'active')
                ->where('profile_visible', true)
                ->where('is_admin', false)
                ->where('email', 'not like', '%@cupdate.in')
                ->whereNotNull('city')
                ->where('city', '!=', '')
                ->groupBy('city')
                ->get();

            foreach ($rows as $row) {
                DB::table('city_member_stats')->updateOrInsert(
                    ['city' => (string) $row->city],
                    [
                        'state' => (string) ($row->state ?? ''),
                        'total_members' => (int) $row->total_members,
                        'online_members' => (int) $row->online_members,
                        'updated_at' => $now,
                    ]
                );
            }
        }

        $pruneDays = max(1, (int) $this->option('prune-days'));
        if (Schema::hasTable('visitor_logs')) {
            DB::table('visitor_logs')
                ->where('created_at', '<', $now->copy()->subDays($pruneDays))
                ->delete();
        }

        $this->info('Synced city_member_stats, user_presence, and pruned old visitor_logs.');

        return self::SUCCESS;
    }
}
