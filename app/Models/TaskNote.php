<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskNote extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'task_notes';

    protected $fillable = [
        'task_id',
        'user_id',
        'content',
    ];

    /**
     * Get the task that the note belongs to.
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the user who wrote the note.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
