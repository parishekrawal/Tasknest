<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserActivityLog;
use App\Models\User;
use Carbon\Carbon;

class AnalyzeUserHabits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'analyze:habits';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Analyze user activity to generate smart reminders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::all();

        foreach ($users as $user) {
            $logs = UserActivityLog::where('user_id', $user->id)->get();

            if ($logs->isEmpty()) continue;
            
            $hours = $logs->map(function ($log) {
                return Carbon::parse($log->created_at)->hour;
            });

            $mostCommonHour = $hours->countBy()->sortDesc()->keys()->first();

            if ($mostCommonHour < 12) {
                $timeOfDay = 'morning';
            } elseif ($mostCommonHour < 18) {
                $timeOfDay = 'afternoon';
            } else {
                $timeOfDay = 'evening';
            }

            cache(["habit_{$user->id}" => $timeOfDay], now()->addDay());

            $this->info("User {$user->id} works mostly in the {$timeOfDay}");
        }
    }
}
