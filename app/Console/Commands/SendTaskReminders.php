<?php

namespace App\Console\Commands;
use App\Models\Task;
use App\Notifications\TaskReminderNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Services\TwilioService;

class SendTaskReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email reminders for tasks due tomorrow';
    protected $twilio;

    public function __construct(TwilioService $twilio)
    {
        parent::__construct();
        $this->twilio = $twilio;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tomorrow = Carbon::tomorrow()->toDateString();

        $tasks = Task::where('date', $tomorrow)->with('user')->get();

        foreach ($tasks as $task) {
            if ($task->user) {
                $task->user->notify(new TaskReminderNotification($task));

                if (!empty($task->user->phone)) {
                    $message = "Reminder: '{$task->title}' on {$task->date} at {$task->time}";
                    $this->twilio->sendSms($task->user->phone, $message);
                }
            }
        }

        $this->info('Email + SMS task reminders sent.');
    }
}
