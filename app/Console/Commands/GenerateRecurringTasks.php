<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use App\Services\TaskRecurrenceService;

class GenerateRecurringTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:generate-recurring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Failsafe engine to scan completed recurring tasks and auto-generate next instances';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info("Scanning completed recurring tasks for missing future instances...");

        $completedRecurring = Task::where('is_recurring', true)
            ->where('status', 'completed')
            ->get();

        $generatedCount = 0;
        $recurrenceService = new TaskRecurrenceService();

        foreach ($completedRecurring as $task) {
            // Check if a future instance of this recurring task already exists.
            // A future instance is defined as a task with the same title, same category, same user,
            // and a due_date greater than this task's due_date.
            $exists = Task::where('user_id', $task->user_id)
                ->where('title', $task->title)
                ->where('category_id', $task->category_id)
                ->where('due_date', '>', $task->due_date)
                ->exists();

            if (!$exists) {
                $this->info("Found completed recurring task with missing next instance: '{$task->title}' (Due: {$task->due_date})");
                $recurrenceService->handleCompletion($task);
                $generatedCount++;
            }
        }

        $this->info("Failsafe execution finished. Generated {$generatedCount} missing instances.");
    }
}
