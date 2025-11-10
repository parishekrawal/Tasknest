<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use Carbon\Carbon;

class GenerateRecurringTasks extends Command
{
    protected $signature = 'tasks:generate-recurring';
    protected $description = 'Generate recurring tasks based on their recurrence type';

    public function handle()
    {
        $today = Carbon::today();

        $tasks = Task::where('date', $today->toDateString())
            ->where('recurring', true) 
            ->whereIn('recurrence_type', ['daily', 'weekly', 'monthly', 'yearly'])
            ->get();

        foreach ($tasks as $task) {
            $nextDate = $this->getNextDate($task);
            
            $exists = Task::where('user_id', $task->user_id)
                ->where('title', $task->title)
                ->where('date', $nextDate)
                ->where('time', $task->time)
                ->exists();

            if (!$exists && $nextDate) {
                Task::create([
                    'user_id' => $task->user_id,
                    'title' => $task->title,
                    'notes' => $task->notes,
                    'category' => $task->category,
                    'date' => $nextDate,
                    'time' => $task->time,
                    'recurrence_type' => $task->recurrence_type,
                    'recurrence_interval' => $task->recurrence_interval,
                    'recurring' => true,
                    'status' => 'pending',
                    'priority' => $task->priority,
                ]);
            }
        }

        $this->info('Recurring tasks generated successfully!');
    }

    private function getNextDate(Task $task)
    {
        $current = Carbon::parse($task->date);

        return match ($task->recurrence_type) {
            'daily' => $current->addDay()->toDateString(),
            'weekly' => $current->addWeek()->toDateString(),
            'monthly' => $current->addMonth()->toDateString(),
            'yearly' => $current->addYear()->toDateString(),
            default => null,
        };
    }
}
