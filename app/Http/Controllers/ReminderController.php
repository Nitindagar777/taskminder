<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Services\ActivityLogger;

class ReminderController extends Controller
{
    /**
     * Display a listing of upcoming and past reminders.
     */
    public function index()
    {
        $user = Auth::user();

        $upcomingReminders = $user->reminders()
            ->with('task')
            ->where('is_sent', false)
            ->where('remind_at', '>', Carbon::now())
            ->orderBy('remind_at', 'asc')
            ->paginate(10, ['*'], 'upcoming');

        $pastReminders = $user->reminders()
            ->with('task')
            ->where('is_sent', true)
            ->orderBy('sent_at', 'desc')
            ->paginate(10, ['*'], 'past');

        return view('reminders.index', compact('upcomingReminders', 'pastReminders'));
    }

    /**
     * Snooze an active reminder.
     */
    public function snooze(Request $request, $id)
    {
        $reminder = Auth::user()->reminders()->findOrFail($id);

        $request->validate([
            'snooze_time' => 'required|in:5min,15min,1hr,1day',
        ]);

        $timeString = $request->input('snooze_time');

        try {
            $newTime = match ($timeString) {
                '5min' => Carbon::now()->addMinutes(5),
                '15min' => Carbon::now()->addMinutes(15),
                '1hr' => Carbon::now()->addHour(),
                '1day' => Carbon::now()->addDay(),
                default => Carbon::now()->addMinutes(5),
            };

            // Reset status to unsent and set new dispatch time
            $reminder->update([
                'remind_at' => $newTime,
                'is_sent' => false,
                'sent_at' => null,
            ]);

            // Also update task-level reminder_at field to keep it synchronized!
            if ($reminder->task) {
                $reminder->task->update([
                    'reminder_at' => $newTime,
                ]);
            }

            ActivityLogger::log(
                Auth::id(),
                $reminder->task_id,
                'reminder_snoozed',
                "Reminder for task '{$reminder->task->title}' was snoozed for {$timeString} (New due: " . $newTime->format('M d, h:i A') . ")",
                ['snooze_duration' => $timeString, 'new_remind_at' => $newTime]
            );

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Reminder snoozed for {$timeString} successfully.",
                    'new_time' => $newTime->diffForHumans()
                ]);
            }

            return redirect()->back()->with('success', "Reminder snoozed successfully.");

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to snooze reminder. Please try again.',
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to snooze reminder. Please try again.');
        }
    }

    /**
     * Dismiss/Acknowledge a browser reminder (marks it sent).
     */
    public function dismiss(Request $request, $id)
    {
        $reminder = Auth::user()->reminders()->findOrFail($id);

        $reminder->update([
            'is_sent' => true,
            'sent_at' => now(),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back();
    }

    /**
     * Poll endpoint to fetch due browser notifications in real-time.
     */
    public function getPending()
    {
        // Query unsent reminders where channel includes 'browser' and remind_at is due
        $reminders = Auth::user()->reminders()
            ->with('task')
            ->where('is_sent', false)
            ->whereIn('channel', ['browser', 'both'])
            ->where('remind_at', '<=', now())
            ->get();

        // Format for browser display
        $formatted = $reminders->map(function ($reminder) {
            return [
                'id' => $reminder->id,
                'task_id' => $reminder->task_id,
                'title' => $reminder->task->title,
                'priority' => $reminder->task->priority,
                'message' => $reminder->message ?? "Task '{$reminder->task->title}' is due!",
                'due_date' => $reminder->task->due_date ? $reminder->task->due_date->format('M d, Y') : null,
                'due_time' => $reminder->task->due_time,
            ];
        });

        return response()->json($formatted);
    }
}
