<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Services\ActivityLogger;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks with filters and search.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Fetch categories for filter dropdowns
        $categories = $user->categories()->get();

        // Get filter params
        $search = $request->input('search');
        $status = $request->input('status');
        $priority = $request->input('priority');
        $categoryId = $request->input('category_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $tags = $request->input('tags');
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        
        // Active view: list, kanban, calendar
        $view = $request->input('view', 'list');

        // Build main query
        $query = $user->tasks()
            ->with('category')
            ->searchTasks($search)
            ->filterByStatus($status)
            ->filterByPriority($priority)
            ->filterByCategory($categoryId)
            ->filterByDateRange($startDate, $endDate)
            ->filterByTags($tags)
            ->sort($sortBy, $sortDir);

        if ($view === 'kanban') {
            $tasks = $query->get();
            // Group tasks by status for Kanban Board
            $kanbanTasks = [
                'pending' => $tasks->where('status', 'pending')->values(),
                'in_progress' => $tasks->where('status', 'in_progress')->values(),
                'completed' => $tasks->where('status', 'completed')->values(),
                'cancelled' => $tasks->where('status', 'cancelled')->values(),
            ];
            return view('tasks.index', compact('kanbanTasks', 'categories', 'view'));
        }

        if ($view === 'calendar') {
            // Calendar View needs tasks with due dates
            $tasks = $query->whereNotNull('due_date')->get();
            
            // Format tasks as FullCalendar events
            $calendarEvents = $tasks->map(function ($task) {
                $start = $task->due_date->format('Y-m-d');
                if ($task->due_time) {
                    $start .= 'T' . $task->due_time;
                }
                
                // Assign a color based on priority
                $color = match($task->priority) {
                    'low' => '#10B981',     // emerald
                    'high' => '#F59E0B',    // amber
                    'critical' => '#EF4444', // rose
                    default => '#3B82F6',    // blue
                };

                if ($task->status === 'completed') {
                    $color = '#64748B'; // slate/gray for completed
                }

                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'start' => $start,
                    'url' => url('/tasks/' . $task->id),
                    'backgroundColor' => $color,
                    'borderColor' => $color,
                ];
            })->toArray();

            return view('tasks.index', compact('calendarEvents', 'categories', 'view'));
        }

        // Default List View
        $tasks = $query->paginate(15)->withQueryString();
        return view('tasks.index', compact('tasks', 'categories', 'view'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        $categories = Auth::user()->categories()->get();
        return view('tasks.create', compact('categories'));
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => ['nullable', Rule::exists(Category::class, 'id')],
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'due_date' => 'nullable|date',
            'due_time' => 'nullable',
            'reminder_at' => 'nullable|date',
            'color' => 'nullable|string|max:7',
            'tags' => 'nullable|string',
            'is_recurring' => 'boolean',
            'recurrence_pattern' => 'nullable|array',
        ]);

        $user = Auth::user();

        // Parse tags from comma separated string to JSON array
        $tagsJson = null;
        if ($request->filled('tags')) {
            $tagsJson = array_map('trim', explode(',', $request->input('tags')));
        }

        // Format dates correctly
        $dueDate = $request->filled('due_date') ? Carbon::parse($request->input('due_date'))->format('Y-m-d') : null;
        $dueTime = $request->filled('due_time') ? $request->input('due_time') : null;
        $reminderAt = $request->filled('reminder_at') ? Carbon::parse($request->input('reminder_at'))->format('Y-m-d H:i:s') : null;

        // Ensure category belongs to user
        if ($request->filled('category_id')) {
            $category = Category::where('id', $request->input('category_id'))->where('user_id', $user->id)->first();
            if (!$category) {
                return redirect()->back()->withErrors(['category_id' => 'Selected category is invalid.']);
            }
        }

        $task = Task::create([
            'user_id' => $user->id,
            'category_id' => $request->input('category_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'priority' => $request->input('priority'),
            'status' => $request->input('status'),
            'due_date' => $dueDate,
            'due_time' => $dueTime,
            'reminder_at' => $reminderAt,
            'is_recurring' => $request->boolean('is_recurring'),
            'recurrence_pattern' => $request->input('recurrence_pattern'),
            'color' => $request->input('color', '#3B82F6'),
            'tags' => $tagsJson,
        ]);

        // Create initial Reminder in table if reminder_at is set
        if ($reminderAt) {
            Reminder::create([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'remind_at' => $reminderAt,
                'channel' => 'both',
                'is_sent' => false,
                'message' => "Reminder: '{$task->title}' is due " . ($task->due_time ? 'at ' . $task->due_time : 'today'),
            ]);
        }

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified task details.
     */
    public function show($id)
    {
        $task = Task::with(['category', 'notes.user', 'activityLogs.user'])
            ->withTrashed()
            ->findOrFail($id);

        abort_if((string) $task->user_id !== (string) Auth::id(), 403);

        $categories = Auth::user()->categories()->get();

        // Related Tasks Suggestion (same category, active)
        $relatedTasks = Auth::user()->tasks()
            ->where('id', '!=', $task->id)
            ->where('category_id', $task->category_id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->take(3)
            ->get();

        return view('tasks.show', compact('task', 'categories', 'relatedTasks'));
    }

    /**
     * Show the form for editing the task.
     */
    public function edit(Task $task)
    {
        abort_if((string) $task->user_id !== (string) Auth::id(), 403);
        $categories = Auth::user()->categories()->get();
        return view('tasks.edit', compact('task', 'categories'));
    }

    /**
     * Update the task in storage.
     */
    public function update(Request $request, Task $task)
    {
        abort_if((string) $task->user_id !== (string) Auth::id(), 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => ['nullable', Rule::exists(Category::class, 'id')],
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'due_date' => 'nullable|date',
            'due_time' => 'nullable',
            'reminder_at' => 'nullable|date',
            'color' => 'nullable|string|max:7',
            'tags' => 'nullable|string',
            'is_recurring' => 'boolean',
            'recurrence_pattern' => 'nullable|array',
        ]);

        $tagsJson = null;
        if ($request->filled('tags')) {
            $tagsJson = array_map('trim', explode(',', $request->input('tags')));
        }

        $dueDate = $request->filled('due_date') ? Carbon::parse($request->input('due_date'))->format('Y-m-d') : null;
        $dueTime = $request->filled('due_time') ? $request->input('due_time') : null;
        $reminderAt = $request->filled('reminder_at') ? Carbon::parse($request->input('reminder_at'))->format('Y-m-d H:i:s') : null;

        // Verify category belongs to user
        if ($request->filled('category_id')) {
            $category = Category::where('id', $request->input('category_id'))->where('user_id', Auth::id())->first();
            if (!$category) {
                return redirect()->back()->withErrors(['category_id' => 'Selected category is invalid.']);
            }
        }

        $oldReminderAt = $task->reminder_at;

        $task->update([
            'category_id' => $request->input('category_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'priority' => $request->input('priority'),
            'status' => $request->input('status'),
            'due_date' => $dueDate,
            'due_time' => $dueTime,
            'reminder_at' => $reminderAt,
            'is_recurring' => $request->boolean('is_recurring'),
            'recurrence_pattern' => $request->input('recurrence_pattern'),
            'color' => $request->input('color'),
            'tags' => $tagsJson,
        ]);

        // Sync Reminder table row if reminder_at has changed
        if ($reminderAt && Carbon::parse($reminderAt)->ne(Carbon::parse($oldReminderAt))) {
            // Delete previous unsent reminders for this task
            Reminder::where('task_id', $task->id)->where('is_sent', false)->delete();

            // Create new reminder
            Reminder::create([
                'task_id' => $task->id,
                'user_id' => Auth::id(),
                'remind_at' => $reminderAt,
                'channel' => 'both',
                'is_sent' => false,
                'message' => "Reminder: '{$task->title}' is due " . ($task->due_time ? 'at ' . $task->due_time : 'today'),
            ]);
        } elseif (!$reminderAt) {
            // If user cleared the reminder, delete any unsent schedules
            Reminder::where('task_id', $task->id)->where('is_sent', false)->delete();
        }

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    /**
     * Soft delete the task.
     */
    public function destroy(Task $task)
    {
        abort_if((string) $task->user_id !== (string) Auth::id(), 403);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task moved to trash.');
    }

    /**
     * Display a listing of soft-deleted tasks (Trash).
     */
    public function trash()
    {
        $tasks = Auth::user()->tasks()->onlyTrashed()->paginate(15);
        return view('tasks.trash', compact('tasks'));
    }

    /**
     * Restore a soft-deleted task.
     */
    public function restore($id)
    {
        $task = Auth::user()->tasks()->onlyTrashed()->findOrFail($id);
        $task->restore();
        return redirect()->route('tasks.trash')->with('success', 'Task restored successfully.');
    }

    /**
     * Permanently delete a task.
     */
    public function forceDelete($id)
    {
        $task = Auth::user()->tasks()->onlyTrashed()->findOrFail($id);
        $task->forceDelete();
        return redirect()->route('tasks.trash')->with('success', 'Task permanently deleted.');
    }

    /**
     * Duplicate an existing task.
     */
    public function duplicate($id)
    {
        $original = Auth::user()->tasks()->findOrFail($id);

        $clone = $original->replicate();
        $clone->status = 'pending';
        $clone->completed_at = null;
        $clone->share_token = null;
        $clone->share_expires_at = null;
        $clone->title = 'Copy of ' . $original->title;
        $clone->save();

        ActivityLogger::log(
            Auth::id(),
            $clone->id,
            'duplicated',
            "Task '{$clone->title}' was duplicated from '{$original->title}'",
            ['original_task_id' => $original->id]
        );

        return redirect()->route('tasks.index')->with('success', 'Task duplicated successfully.');
    }

    /**
     * Perform bulk operations.
     */
    public function bulk(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => [Rule::exists(Task::class, 'id')],
            'bulk_action' => 'required|in:complete,delete,category',
            'bulk_category_id' => ['nullable', Rule::exists(Category::class, 'id')],
        ]);

        $ids = $request->input('ids');
        $action = $request->input('bulk_action');

        // Secure operation: only affect tasks owned by logged-in user
        $tasks = Auth::user()->tasks()->whereIn('id', $ids)->get();

        if ($action === 'complete') {
            foreach ($tasks as $task) {
                if ($task->status !== 'completed') {
                    $task->update(['status' => 'completed']);
                }
            }
            $message = 'Selected tasks marked as completed.';
        } elseif ($action === 'delete') {
            foreach ($tasks as $task) {
                $task->delete();
            }
            $message = 'Selected tasks moved to trash.';
        } elseif ($action === 'category') {
            $catId = $request->input('bulk_category_id');
            // Verify category belongs to user
            if ($catId) {
                $category = Category::where('id', $catId)->where('user_id', Auth::id())->first();
                if (!$category) {
                    return response()->json(['error' => 'Invalid category'], 400);
                }
            }
            
            foreach ($tasks as $task) {
                $task->update(['category_id' => $catId]);
            }
            $message = 'Selected tasks category updated.';
        }

        return redirect()->route('tasks.index')->with('success', $message);
    }

    /**
     * Update task status or order via drag-and-drop (Kanban reordering).
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'id' => ['required', Rule::exists(Task::class, 'id')],
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $task = Auth::user()->tasks()->findOrFail($request->input('id'));
        $oldStatus = $task->status;
        $newStatus = $request->input('status');

        if ($oldStatus !== $newStatus) {
            $task->update(['status' => $newStatus]);
            return response()->json([
                'success' => true,
                'message' => "Task status updated from '{$oldStatus}' to '{$newStatus}'."
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Status unchanged.']);
    }

    /**
     * Share task details publicly with security limits (expiration).
     */
    public function generateShareLink(Request $request, $id)
    {
        $task = Auth::user()->tasks()->findOrFail($id);
        
        $request->validate([
            'expiry' => 'required|in:1hr,1day,7days,never',
        ]);

        $expiryMap = [
            '1hr' => Carbon::now()->addHour(),
            '1day' => Carbon::now()->addDay(),
            '7days' => Carbon::now()->addWeek(),
            'never' => null
        ];

        $expiresAt = $expiryMap[$request->input('expiry')] ?? null;

        $token = Str::uuid()->toString();

        $task->update([
            'share_token' => $token,
            'share_expires_at' => $expiresAt,
        ]);

        ActivityLogger::log(
            Auth::id(),
            $task->id,
            'share_link_created',
            "Public share link generated for '{$task->title}' expiring: " . $request->input('expiry'),
            ['expires_at' => $expiresAt]
        );

        $shareUrl = url('/tasks/share/' . $token);

        return response()->json([
            'success' => true,
            'share_url' => $shareUrl,
            'expires_at' => $expiresAt ? $expiresAt->diffForHumans() : 'Never'
        ]);
    }

    /**
     * View shared task details publicly.
     */
    public function viewShared($token)
    {
        $task = Task::where('share_token', $token)->firstOrFail();

        // Verify if share link has expired
        if ($task->share_expires_at && Carbon::parse($task->share_expires_at)->isPast()) {
            abort(410, 'This shared task link has expired.');
        }

        return view('tasks.public', compact('task'));
    }

    /**
     * Export task details to a premium PDF.
     */
    public function exportPdf($id)
    {
        $task = Task::with(['category', 'notes.user', 'activityLogs.user'])
            ->withTrashed()
            ->findOrFail($id);

        abort_if((string) $task->user_id !== (string) Auth::id(), 403);

        // Instantiate and use Dompdf class
        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new \Dompdf\Dompdf($options);

        // Render view to HTML
        $html = view('tasks.pdf', compact('task'))->render();
        $dompdf->loadHtml($html);

        // Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render PDF
        $dompdf->render();

        $filename = "task-{$task->id}-" . \Illuminate\Support\Str::slug($task->title) . ".pdf";

        // Stream output
        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Import tasks from a CSV file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return redirect()->back()->withErrors(['csv_file' => 'Could not open CSV file.']);
        }

        // Read header row
        $header = fgetcsv($handle, 1000, ',');
        
        // Simple mapping based on columns
        // Expect headers like: title, description, priority, status, due_date, due_time, tags
        $rowCount = 0;
        $user = Auth::user();

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (empty($row) || !isset($row[0]) || trim($row[0]) === '') {
                continue;
            }

            // Combine header with row values
            $data = false;
            if ($header) {
                $data = @array_combine($header, array_pad($row, count($header), ''));
            }
            if (!$data) {
                // Fallback to indices if count doesn't match
                $data = [
                    'title' => $row[0] ?? null,
                    'description' => $row[1] ?? null,
                    'priority' => $row[2] ?? 'medium',
                    'status' => $row[3] ?? 'pending',
                    'due_date' => $row[4] ?? null,
                    'due_time' => $row[5] ?? null,
                    'tags' => $row[6] ?? null,
                ];
            }

            // Validate and standardise variables
            $title = trim($data['title'] ?? ($row[0] ?? ''));
            if (empty($title)) {
                continue;
            }

            $description = trim($data['description'] ?? ($row[1] ?? ''));
            
            $priority = strtolower(trim($data['priority'] ?? ($row[2] ?? 'medium')));
            if (!in_array($priority, ['low', 'medium', 'high', 'critical'])) {
                $priority = 'medium';
            }

            $status = strtolower(trim($data['status'] ?? ($row[3] ?? 'pending')));
            if (!in_array($status, ['pending', 'in_progress', 'completed', 'cancelled'])) {
                $status = 'pending';
            }

            // Handle date
            $dueDate = null;
            $rawDueDate = trim($data['due_date'] ?? ($row[4] ?? ''));
            if (!empty($rawDueDate)) {
                try {
                    $dueDate = Carbon::parse($rawDueDate)->format('Y-m-d');
                } catch (\Exception $e) {
                    $dueDate = null;
                }
            }

            $dueTime = trim($data['due_time'] ?? ($row[5] ?? ''));
            if (empty($dueTime)) {
                $dueTime = null;
            }

            // Handle tags
            $tags = null;
            $rawTags = trim($data['tags'] ?? ($row[6] ?? ''));
            if (!empty($rawTags)) {
                $tags = array_map('trim', explode(',', $rawTags));
            }

            Task::create([
                'user_id' => $user->id,
                'title' => $title,
                'description' => $description,
                'priority' => $priority,
                'status' => $status,
                'due_date' => $dueDate,
                'due_time' => $dueTime,
                'tags' => $tags,
                'color' => '#3B82F6',
            ]);

            $rowCount++;
        }

        fclose($handle);

        ActivityLogger::log(
            $user->id,
            null,
            'tasks_imported',
            "Imported {$rowCount} tasks from CSV file: " . $file->getClientOriginalName(),
            ['row_count' => $rowCount]
        );

        return redirect()->route('tasks.index')->with('success', "Successfully imported {$rowCount} tasks.");
    }
}
