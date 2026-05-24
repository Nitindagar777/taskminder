<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reminder;
use App\Jobs\SendReminderEmailJob;
use App\Services\ActivityLogger;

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
    protected $description = 'Dispatch pending due reminders to users via email and browser channels';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info("Scanning database for due reminders...");

        $dueReminders = Reminder::due()->with(['user', 'task'])->get();

        if ($dueReminders->isEmpty()) {
            $this->info("No due reminders found.");
            return;
        }

        $this->info("Processing {$dueReminders->count()} due reminders...");

        foreach ($dueReminders as $reminder) {
            $channel = $reminder->channel;

            // Dispatch Email Reminder Job
            if ($channel === 'email' || $channel === 'both') {
                SendReminderEmailJob::dispatch($reminder);
                $this->info("Queued email reminder for task '{$reminder->task->title}' to user '{$reminder->user->email}'");
            }

            // Dispatch Browser Push Reminder
            if ($channel === 'browser' || $channel === 'both') {
                // To display browser push notification, we mark it sent and let the client-side fetch it.
                // If we already queued email, the email job will mark it sent.
                // If it is browser only, we mark it sent directly here.
                if ($channel === 'browser') {
                    $reminder->update([
                        'is_sent' => true,
                        'sent_at' => now(),
                    ]);

                    ActivityLogger::log(
                        $reminder->user_id,
                        $reminder->task_id,
                        'reminder_sent',
                        "Browser reminder for task '{$reminder->task->title}' was triggered.",
                        ['reminder_id' => $reminder->id]
                    );
                }
                
                $this->info("Triggered browser notification for task '{$reminder->task->title}'");
            }
        }

        $this->info("Completed sending all due reminders!");
    }
}
