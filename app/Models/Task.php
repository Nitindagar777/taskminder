<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Task extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'tasks';

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'priority',
        'status',
        'due_date',
        'due_time',
        'reminder_at',
        'is_recurring',
        'recurrence_pattern',
        'completed_at',
        'color',
        'tags',
        'share_token',
        'share_expires_at',
    ];

    protected $casts = [
        'is_recurring' => 'boolean',
        'recurrence_pattern' => 'array',
        'tags' => 'array',
        'due_date' => 'date',
        'reminder_at' => 'datetime',
        'completed_at' => 'datetime',
        'share_expires_at' => 'datetime',
    ];

    /**
     * Get the user that owns the task.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of the task.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the reminders for the task.
     */
    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    /**
     * Get the notes for the task.
     */
    public function notes(): HasMany
    {
        return $this->hasMany(TaskNote::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get the activity logs for the task.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->orderBy('created_at', 'desc');
    }

    /**
     * Accessor to check if a task is overdue.
     */
    public function getIsOverdueAttribute(): bool
    {
        if (in_array($this->status, ['completed', 'cancelled'])) {
            return false;
        }

        if (!$this->due_date) {
            return false;
        }

        $due = Carbon::parse($this->due_date);
        if ($this->due_time) {
            $time = Carbon::parse($this->due_time);
            $due->setTime($time->hour, $time->minute, $time->second);
        } else {
            $due->endOfDay();
        }

        return $due->isPast();
    }

    public function scopeSearchTasks($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /**
     * Scope: Filter by status.
     */
    public function scopeFilterByStatus($query, ?string $status)
    {
        if (empty($status)) {
            return $query;
        }
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter by priority.
     */
    public function scopeFilterByPriority($query, ?string $priority)
    {
        if (empty($priority)) {
            return $query;
        }
        return $query->where('priority', $priority);
    }

    /**
     * Scope: Filter by category.
     */
    public function scopeFilterByCategory($query, $categoryId)
    {
        if (empty($categoryId)) {
            return $query;
        }
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope: Filter by date range (due date).
     */
    public function scopeFilterByDateRange($query, $start, $end)
    {
        if (empty($start) && empty($end)) {
            return $query;
        }

        $startDate = $start ? Carbon::parse($start)->startOfDay() : null;
        $endDate = $end ? Carbon::parse($end)->endOfDay() : null;

        if ($startDate && $endDate) {
            return $query->whereBetween('due_date', [$startDate, $endDate]);
        }

        if ($startDate) {
            return $query->where('due_date', '>=', $startDate);
        }

        return $query->where('due_date', '<=', $endDate);
    }

    /**
     * Scope: Filter by tags (tags is a JSON array).
     */
    public function scopeFilterByTags($query, $tags)
    {
        if (empty($tags)) {
            return $query;
        }

        if (is_string($tags)) {
            $tags = array_map('trim', explode(',', $tags));
        }

        return $query->where('tags', 'all', $tags);
    }

    /**
     * Scope: Sort by priority, due date, created date, title.
     */
    public function scopeSort($query, ?string $sortBy, ?string $direction = 'asc')
    {
        $direction = strtolower($direction) === 'desc' ? 'desc' : 'asc';

        switch ($sortBy) {
            case 'due_date':
                return $query->orderBy('due_date', $direction)
                             ->orderBy('due_time', $direction);
            case 'priority':
                // MongoDB does not support SQL CASE WHEN. We perform standard sorting on priority.
                return $query->orderBy('priority', $direction);
            case 'title':
                return $query->orderBy('title', $direction);
            case 'created_at':
            default:
                return $query->orderBy('created_at', $direction);
        }
    }

    /**
     * Model Event Hooks to automatically log user/system activity audits.
     */
    protected static function booted(): void
    {
        static::created(function ($task) {
            ActivityLog::create([
                'user_id' => $task->user_id,
                'task_id' => $task->id,
                'action' => 'created',
                'description' => "Task '{$task->title}' was created.",
                'metadata' => ['priority' => $task->priority, 'status' => $task->status]
            ]);
        });

        static::updating(function ($task) {
            if ($task->isDirty('status')) {
                $oldStatus = $task->getOriginal('status');
                $newStatus = $task->status;

                // Log task completion specifically
                if ($newStatus === 'completed') {
                    $task->completed_at = now();
                } else {
                    $task->completed_at = null;
                }

                ActivityLog::create([
                    'user_id' => $task->user_id,
                    'task_id' => $task->id,
                    'action' => 'status_updated',
                    'description' => "Task '{$task->title}' status updated from '{$oldStatus}' to '{$newStatus}'.",
                    'metadata' => ['old_status' => $oldStatus, 'new_status' => $newStatus]
                ]);
            }
        });

        static::updated(function ($task) {
            // General update log if status wasn't the only dirty attribute
            if (!$task->wasChanged('status') && !$task->wasChanged('completed_at')) {
                ActivityLog::create([
                    'user_id' => $task->user_id,
                    'task_id' => $task->id,
                    'action' => 'updated',
                    'description' => "Task '{$task->title}' details were updated.",
                    'metadata' => $task->getChanges()
                ]);
            }

            if ($task->wasChanged('status') && $task->status === 'completed' && $task->is_recurring) {
                // Auto-generate the next task instance
                $recurrenceService = new \App\Services\TaskRecurrenceService();
                $recurrenceService->handleCompletion($task);
            }
        });

        static::deleted(function ($task) {
            $action = $task->isForceDeleting() ? 'force_deleted' : 'deleted';
            $desc = $task->isForceDeleting() 
                ? "Task '{$task->title}' was permanently deleted."
                : "Task '{$task->title}' was moved to trash.";

            ActivityLog::create([
                'user_id' => $task->user_id,
                'task_id' => $task->isForceDeleting() ? null : $task->id,
                'action' => $action,
                'description' => $desc,
                'metadata' => []
            ]);
        });

        static::restored(function ($task) {
            ActivityLog::create([
                'user_id' => $task->user_id,
                'task_id' => $task->id,
                'action' => 'restored',
                'description' => "Task '{$task->title}' was restored from trash.",
                'metadata' => []
            ]);
        });
    }
}
