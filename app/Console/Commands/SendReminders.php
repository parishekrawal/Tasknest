<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reminder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminders to users at their scheduled time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        $reminders = Reminder::where('is_sent', false)
            ->where('remind_at', '<=', $now)
            ->get();

        foreach ($reminders as $reminder) {
            Log::info("Reminder for User {$reminder->user_id}: {$reminder->message}");

            $reminder->update(['is_sent' => true]);
        }

        $this->info("Reminders checked at " . $now);
    }
}
