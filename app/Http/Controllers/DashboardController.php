<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Reminder;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the user's dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        \Illuminate\Support\Facades\Log::info('Dashboard Controller Diagnostic', [
            'logged_in_user_id' => $user ? $user->id : null,
            'logged_in_user_email' => $user ? $user->email : null,
            'db_connection' => config('database.default'),
            'db_database' => config('database.connections.mongodb.database'),
            'tasks_count_relation' => $user ? $user->tasks()->count() : 0,
            'all_users_count' => \App\Models\User::count(),
            'all_users' => \App\Models\User::pluck('email', 'id')->toArray(),
        ]);

        // 1. Stats Cards
        $totalTasks = $user->tasks()->count();
        
        $completedToday = $user->tasks()
            ->where('status', 'completed')
            ->whereDate('completed_at', Carbon::today())
            ->count();

        $overdue = $user->tasks()
            ->whereIn('status', ['pending', 'in_progress'])
            ->where(function($q) {
                $q->where('due_date', '<', Carbon::today())
                  ->orWhere(function($sq) {
                      $sq->whereDate('due_date', Carbon::today())
                         ->whereNotNull('due_time')
                         ->where('due_time', '<', Carbon::now()->toTimeString());
                  });
            })->count();

        $upcoming7Days = $user->tasks()
            ->whereIn('status', ['pending', 'in_progress'])
            ->whereBetween('due_date', [Carbon::today(), Carbon::today()->addDays(7)])
            ->count();

        // 2. Today's Focus (top 5 tasks due today, ordered by priority critical -> high -> medium -> low)
        $todaysFocus = $user->tasks()
            ->with('category')
            ->whereIn('status', ['pending', 'in_progress'])
            ->whereDate('due_date', Carbon::today())
            ->orderBy('priority', 'asc')
            ->orderBy('due_time', 'asc')
            ->take(5)
            ->get();

        // 3. Upcoming Reminders Timeline (next 5 reminders)
        $upcomingReminders = $user->reminders()
            ->with('task')
            ->where('is_sent', false)
            ->where('remind_at', '>', Carbon::now())
            ->orderBy('remind_at', 'asc')
            ->take(5)
            ->get();

        // 4. Recent Activity Feed (next 5 activity logs)
        $recentActivities = $user->activityLogs()
            ->with('task')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // 5. Weekly Completion Rate (Last 7 days, for Chart.js)
        $completionRateData = [];
        $daysLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $daysLabels[] = $date->format('D');
            
            $completed = $user->tasks()
                ->where('status', 'completed')
                ->whereDate('completed_at', $date)
                ->count();
                
            $totalOnDay = $user->tasks()
                ->whereDate('created_at', '<=', $date->endOfDay())
                ->where(function($q) use ($date) {
                    $q->whereNull('completed_at')
                      ->orWhereDate('completed_at', '>=', $date->startOfDay());
                })->count();

            $rate = $totalOnDay > 0 ? round(($completed / $totalOnDay) * 100) : 0;
            $completionRateData[] = $completed; // We'll plot absolute completed tasks or percentages
        }

        return view('dashboard', compact(
            'totalTasks',
            'completedToday',
            'overdue',
            'upcoming7Days',
            'todaysFocus',
            'upcomingReminders',
            'recentActivities',
            'completionRateData',
            'daysLabels'
        ));
    }
}
