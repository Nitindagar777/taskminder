<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use App\Services\ActivityLogger;
use Carbon\Carbon;

class MarkOverdueTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:mark-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically scan tasks past their due deadlines and log overdue status alerts';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info("Scanning database for overdue tasks...");

        // Get all pending or in-progress tasks
        $tasks = Task::whereIn('status', ['pending', 'in_progress'])
            ->whereNotNull('due_date')
            ->get();

        $overdueCount = 0;

        foreach ($tasks as $task) {
            if ($task->is_overdue) {
                // Check if we have already logged an 'overdue_alert' for this task today
                $alreadyLoggedToday = $task->activityLogs()
                    ->where('action', 'overdue_alert')
                    ->where('created_at', '>=', now()->startOfDay())
                    ->exists();

                if (!$alreadyLoggedToday) {
                    ActivityLogger::log(
                        $task->user_id,
                        $task->id,
                        'overdue_alert',
                        "Task '{$task->title}' has passed its due deadline of " . ($task->due_time ? $task->due_date->format('M d, Y') . ' ' . $task->due_time : $task->due_date->format('M d, Y')) . " and is now overdue.",
                        ['due_date' => $task->due_date, 'due_time' => $task->due_time]
                    );

                    $this->info("Logged overdue alert for task: '{$task->title}'");
                    $overdueCount++;
                }
            }
        }

        $this->info("Completed scanning. Marked/logged {$overdueCount} newly overdue tasks.");
    }
}
