<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Task Details Sheet - #{{ $task->id }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #334155;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #ffffff;
        }

        .header-stripe {
            height: 8px;
            width: 100%;
            margin-bottom: 25px;
        }

        .header {
            margin-bottom: 30px;
        }

        .task-title {
            font-size: 24px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 10px 0;
        }

        .badge-row {
            margin-bottom: 20px;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 4px;
            margin-right: 8px;
        }

        .badge-status {
            background-color: #3b82f6;
            color: #ffffff;
        }

        .badge-priority {
            background-color: #f59e0b;
            color: #ffffff;
        }

        .badge-category {
            background-color: #e2e8f0;
            color: #334155;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .meta-table th, .meta-table td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .meta-table th {
            font-weight: bold;
            color: #64748b;
            width: 30%;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 6px;
            margin: 30px 0 15px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .description {
            font-size: 14px;
            color: #475569;
            background-color: #f8fafc;
            padding: 15px;
            border-left: 4px solid #cbd5e1;
            border-radius: 4px;
            margin-bottom: 30px;
        }

        .note-card {
            padding: 12px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            margin-bottom: 12px;
        }

        .note-header {
            font-size: 11px;
            font-weight: bold;
            color: #64748b;
            margin-bottom: 6px;
        }

        .note-content {
            font-size: 13px;
            color: #334155;
        }

        .log-item {
            font-size: 12px;
            color: #475569;
            margin-bottom: 8px;
            padding-left: 15px;
            position: relative;
        }

        .footer {
            margin-top: 50px;
            font-size: 11px;
            text-align: center;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }
    </style>
</head>
<body>

    <!-- Priority Color Band -->
    <div class="header-stripe" style="background-color: {{ $task->color ?? '#3b82f6' }}"></div>

    <!-- Header Block -->
    <div class="header">
        <h1 class="task-title">{{ $task->title }}</h1>
        <div class="badge-row">
            <span class="badge badge-status">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
            <span class="badge badge-priority" style="background-color: @switch($task->priority) @case('low') #10b981 @break @case('high') #f59e0b @break @case('critical') #ef4444 @break @default #3b82f6 @endswitch">{{ $task->priority }} Priority</span>
            @if($task->category)
                <span class="badge badge-category">{{ $task->category->name }}</span>
            @endif
        </div>
    </div>

    <!-- Task Information Grid -->
    <table class="meta-table">
        <tr>
            <th>Due Deadline</th>
            <td>{{ $task->due_date ? $task->due_date->format('M d, Y') . ($task->due_time ? ' at ' . $task->due_time : '') : 'Not scheduled' }}</td>
        </tr>
        <tr>
            <th>Reminder Alert</th>
            <td>{{ $task->reminder_at ? $task->reminder_at->format('M d, Y \a\t h:i A') : 'No alarm configured' }}</td>
        </tr>
        <tr>
            <th>Recurrence Interval</th>
            <td>{{ $task->is_recurring ? 'Repeats ' . ($task->recurrence_pattern['frequency'] ?? 'weekly') : 'One-off Task' }}</td>
        </tr>
        <tr>
            <th>Tags / Labels</th>
            <td>{{ $task->tags ? implode(', ', $task->tags) : 'None assigned' }}</td>
        </tr>
        <tr>
            <th>Completed At</th>
            <td>{{ $task->completed_at ? $task->completed_at->format('M d, Y \a\t h:i A') : 'Active / Uncompleted' }}</td>
        </tr>
    </table>

    <!-- Description -->
    <div class="section-title">Detailed Description</div>
    <div class="description">
        {!! !empty($task->description) ? nl2br(e($task->description)) : '<em>No detailed description.</em>' !!}
    </div>

    <!-- Notes section -->
    <div class="section-title">Task Comments & Status Notes</div>
    @if($task->notes->isEmpty())
        <p style="font-size: 13px; color: #94a3b8; font-style: italic;">No comments recorded for this task targets.</p>
    @else
        @foreach($task->notes as $note)
            <div class="note-card">
                <div class="note-header">{{ $note->user->name }} &bull; {{ $note->created_at->format('M d, Y \a\t h:i A') }}</div>
                <div class="note-content">{{ $note->content }}</div>
            </div>
        @endforeach
    @endif

    <!-- Log section -->
    <div class="section-title">Security & Audit History Trails</div>
    @if($task->activityLogs->isEmpty())
        <p style="font-size: 13px; color: #94a3b8; font-style: italic;">No activity logs recorded.</p>
    @else
        @foreach($task->activityLogs as $log)
            <div class="log-item">
                <strong>[{{ $log->created_at->format('Y-m-d H:i') }}]</strong>: {{ $log->description }}
            </div>
        @endforeach
    @endif

    <!-- Footer block -->
    <div class="footer">
        Generated automatically by Antigravity Task Reminder System on {{ date('Y-m-d H:i:s') }}. All rights reserved.
    </div>

</body>
</html>
