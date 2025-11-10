<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Task;

class TaskReminderNotification extends Notification
{
    use Queueable;

    public $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('⏰ Task Reminder: ' . $this->task->title)
            ->greeting('Hi ' . $notifiable->name)
            ->line('This is a reminder for your upcoming task:')
            ->line('📝 ' . $this->task->title)
            ->line('📅 Date: ' . $this->task->date)
            ->line('⏰ Time: ' . \Carbon\Carbon::parse($this->task->time)->format('h:i A'))
            ->action('View Tasks', url('/dashboard'))
            ->line('Stay productive with TaskNest!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
