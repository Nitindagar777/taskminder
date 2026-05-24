<?php

namespace App\Services;

use App\Models\ActivityLog;

class ActivityLogger
{
    /**
     * Log a user/system action.
     *
     * @param int $userId
     * @param int|null $taskId
     * @param string $action
     * @param string $description
     * @param array $metadata
     * @return ActivityLog
     */
    public static function log(string|int $userId, string|int|null $taskId, string $action, string $description, array $metadata = []): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => $userId,
            'task_id' => $taskId,
            'action' => $action,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }
}
