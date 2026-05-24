<?php

namespace App\Jobs;

use App\Models\Reminder;
use App\Mail\TaskReminderMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Services\ActivityLogger;

class SendReminderEmailJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $reminder;

    /**
     * Create a new job instance.
     */
    public function __construct(Reminder $reminder)
    {
        $this->reminder = $reminder;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Reload to prevent stale data
        $reminder = Reminder::with(['user', 'task'])->find($this->reminder->id);

        if (!$reminder || $reminder->is_sent) {
            return;
        }

        // Send email
        Mail::to($reminder->user->email)->send(new TaskReminderMail($reminder->task));

        // Mark reminder as sent
        $reminder->update([
            'is_sent' => true,
            'sent_at' => now(),
        ]);

        // Log the sent activity
        ActivityLogger::log(
            $reminder->user_id,
            $reminder->task_id,
            'reminder_sent',
            "Email reminder for task '{$reminder->task->title}' was successfully dispatched.",
            ['reminder_id' => $reminder->id]
        );
    }
}
