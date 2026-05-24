<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Reminder extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'reminders';

    protected $fillable = [
        'task_id',
        'user_id',
        'remind_at',
        'channel',
        'is_sent',
        'sent_at',
        'message',
    ];

    protected $casts = [
        'remind_at' => 'datetime',
        'sent_at' => 'datetime',
        'is_sent' => 'boolean',
    ];

    /**
     * Get the task associated with the reminder.
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the user associated with the reminder.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: Unsent reminders that are due to be dispatched.
     */
    public function scopeDue($query)
    {
        return $query->where('is_sent', false)
                     ->where('remind_at', '<=', now());
    }
}
