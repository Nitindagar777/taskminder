<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Task Reminder</title>
    <style>
        body {
            background-color: #0F172A;
            color: #F8FAFC;
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            margin: 0;
            padding: 0;
            width: 100% !important;
        }
        .wrapper {
            background-color: #0F172A;
            padding: 40px 20px;
        }
        .card {
            background-color: #1E293B;
            border-radius: 12px;
            border: 1px solid #334155;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
            max-width: 580px;
            margin: 0 auto;
            overflow: hidden;
        }
        .header {
            background-color: #1e293b;
            border-bottom: 2px solid #3b82f6;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            color: #FFFFFF;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .content {
            padding: 30px;
        }
        .task-title {
            color: #FFFFFF;
            font-size: 20px;
            font-weight: 600;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .priority-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .priority-low {
            background-color: rgba(16, 185, 129, 0.2);
            color: #10B981;
        }
        .priority-medium {
            background-color: rgba(245, 158, 11, 0.2);
            color: #F59E0B;
        }
        .priority-high {
            background-color: rgba(249, 115, 22, 0.2);
            color: #F97316;
        }
        .priority-critical {
            background-color: rgba(239, 68, 68, 0.2);
            color: #EF4444;
        }
        .meta-group {
            border-top: 1px solid #334155;
            border-bottom: 1px solid #334155;
            margin: 20px 0;
            padding: 15px 0;
        }
        .meta-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .meta-row:last-child {
            margin-bottom: 0;
        }
        .meta-label {
            color: #94A3B8;
        }
        .meta-val {
            color: #E2E8F0;
            font-weight: 500;
        }
        .desc {
            color: #CBD5E1;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .action-btn {
            background-color: #3B82F6;
            border-radius: 6px;
            color: #FFFFFF !important;
            display: block;
            font-size: 16px;
            font-weight: 600;
            padding: 12px 24px;
            text-align: center;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        .footer {
            color: #64748B;
            font-size: 12px;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="header">
                <h1>Task Reminder</h1>
            </div>
            <div class="content">
                <h2 class="task-title">{{ $task->title }}</h2>
                
                @php
                    $priorityClass = match($task->priority) {
                        'low' => 'priority-low',
                        'high' => 'priority-high',
                        'critical' => 'priority-critical',
                        default => 'priority-medium',
                    };
                @endphp
                <span class="priority-badge {{ $priorityClass }}">
                    {{ $task->priority }} Priority
                </span>

                @if($task->description)
                    <p class="desc">{{ $task->description }}</p>
                @endif

                <div class="meta-group">
                    <div class="meta-row" style="display: table; width: 100%; margin-bottom: 8px;">
                        <span class="meta-label" style="display: table-cell; width: 50%; text-align: left; color: #94A3B8;">Due Date:</span>
                        <span class="meta-val" style="display: table-cell; width: 50%; text-align: right; color: #E2E8F0; font-weight: 500;">
                            {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No date' }}
                        </span>
                    </div>
                    @if($task->due_time)
                        <div class="meta-row" style="display: table; width: 100%; margin-bottom: 8px;">
                            <span class="meta-label" style="display: table-cell; width: 50%; text-align: left; color: #94A3B8;">Due Time:</span>
                            <span class="meta-val" style="display: table-cell; width: 50%; text-align: right; color: #E2E8F0; font-weight: 500;">
                                {{ \Carbon\Carbon::parse($task->due_time)->format('h:i A') }}
                            </span>
                        </div>
                    @endif
                    @if($task->category)
                        <div class="meta-row" style="display: table; width: 100%;">
                            <span class="meta-label" style="display: table-cell; width: 50%; text-align: left; color: #94A3B8;">Category:</span>
                            <span class="meta-val" style="display: table-cell; width: 50%; text-align: right; color: #E2E8F0; font-weight: 500;">
                                {{ $task->category->name }}
                            </span>
                        </div>
                    @endif
                </div>

                <a href="{{ url('/tasks/' . $task->id) }}" class="action-btn">
                    View Task Details
                </a>
            </div>
            <div class="footer">
                This is an automated notification from your Task Reminder System. 
                You can snooze or customize notifications under Settings.
            </div>
        </div>
    </div>
</body>
</html>
