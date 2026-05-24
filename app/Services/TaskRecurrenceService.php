<?php

namespace App\Services;

use App\Models\Task;
use App\Models\Reminder;
use Carbon\Carbon;

class TaskRecurrenceService
{
    /**
     * Handle the completion of a recurring task by spawning its next instance.
     *
     * @param Task $task
     * @return Task|null The newly created task instance, or null if not recurring.
     */
    public function handleCompletion(Task $task): ?Task
    {
        if (!$task->is_recurring || !$task->due_date) {
            return null;
        }

        $pattern = $task->recurrence_pattern;
        if (empty($pattern)) {
            return null;
        }

        $frequency = strtolower($pattern['frequency'] ?? 'daily');
        $interval = (int) ($pattern['interval'] ?? 1);
        if ($interval < 1) {
            $interval = 1;
        }

        $currentDueDate = Carbon::parse($task->due_date);
        $nextDueDate = clone $currentDueDate;

        switch ($frequency) {
            case 'weekly':
                $nextDueDate->addWeeks($interval);
                break;
            case 'monthly':
                $nextDueDate->addMonths($interval);
                break;
            case 'custom':
                // Check unit (days/weeks/months) in custom
                $unit = strtolower($pattern['unit'] ?? 'days');
                if ($unit === 'weeks') {
                    $nextDueDate->addWeeks($interval);
                } elseif ($unit === 'months') {
                    $nextDueDate->addMonths($interval);
                } else {
                    $nextDueDate->addDays($interval);
                }
                break;
            case 'daily':
            default:
                $nextDueDate->addDays($interval);
                break;
        }

        // Calculate next reminder time if it was set relative to the due date/time
        $nextReminderAt = null;
        if ($task->reminder_at) {
            $due = Carbon::parse($task->due_date);
            if ($task->due_time) {
                $time = Carbon::parse($task->due_time);
                $due->setTime($time->hour, $time->minute, $time->second);
            } else {
                $due->endOfDay();
            }

            $reminder = Carbon::parse($task->reminder_at);
            // Calculate how many minutes before the due date/time the original reminder was set
            $diffInMinutes = $due->diffInMinutes($reminder, false); // negative means before due

            // Build new due date time
            $newDue = clone $nextDueDate;
            if ($task->due_time) {
                $time = Carbon::parse($task->due_time);
                $newDue->setTime($time->hour, $time->minute, $time->second);
            } else {
                $newDue->endOfDay();
            }

            $nextReminderAt = $newDue->addMinutes($diffInMinutes);
        }

        // Spawn the next task instance
        $nextTask = Task::create([
            'user_id' => $task->user_id,
            'category_id' => $task->category_id,
            'title' => $task->title,
            'description' => $task->description,
            'priority' => $task->priority,
            'status' => 'pending',
            'due_date' => $nextDueDate->format('Y-m-d'),
            'due_time' => $task->due_time,
            'reminder_at' => $nextReminderAt ? $nextReminderAt->format('Y-m-d H:i:s') : null,
            'is_recurring' => true,
            'recurrence_pattern' => $pattern,
            'color' => $task->color,
            'tags' => $task->tags,
        ]);

        // Copy any active reminder preferences to the reminders table
        if ($nextReminderAt) {
            Reminder::create([
                'task_id' => $nextTask->id,
                'user_id' => $task->user_id,
                'remind_at' => $nextReminderAt,
                'channel' => 'both', // fallback to both channel
                'is_sent' => false,
                'message' => "Reminder: '{$nextTask->title}' is due at " . ($nextTask->due_time ? $nextDueDate->format('M d, Y') . ' ' . $task->due_time : $nextDueDate->format('M d, Y')),
            ]);
        }

        // Log the auto-generation activity
        ActivityLogger::log(
            $task->user_id,
            $nextTask->id,
            'recurring_generated',
            "Recurring task '{$nextTask->title}' was auto-generated for " . $nextDueDate->format('M d, Y') . " (frequency: {$frequency}).",
            ['parent_task_id' => $task->id]
        );

        return $nextTask;
    }
}
