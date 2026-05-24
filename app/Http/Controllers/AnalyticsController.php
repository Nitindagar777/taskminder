<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    /**
     * Display the user analytics page with charts data.
     */
    public function index()
    {
        $user = Auth::user();

        // 1. Productivity Score & Trend (Last 30 days vs Previous 30 days)
        $completedLast30 = $user->tasks()
            ->where('status', 'completed')
            ->where('completed_at', '>=', Carbon::now()->subDays(30))
            ->count();

        $totalLast30 = $user->tasks()
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->count();

        $productivityScore = $totalLast30 > 0 ? round(($completedLast30 / $totalLast30) * 100) : 0;

        // Calculate Trend (Previous 30 days: Day -60 to Day -30)
        $completedPrev30 = $user->tasks()
            ->where('status', 'completed')
            ->whereBetween('completed_at', [Carbon::now()->subDays(60), Carbon::now()->subDays(30)])
            ->count();

        $totalPrev30 = $user->tasks()
            ->whereBetween('created_at', [Carbon::now()->subDays(60), Carbon::now()->subDays(30)])
            ->count();

        $prevProductivityScore = $totalPrev30 > 0 ? round(($completedPrev30 / $totalPrev30) * 100) : 0;
        
        $trendDirection = $productivityScore >= $prevProductivityScore ? 'up' : 'down';
        $trendDiff = abs($productivityScore - $prevProductivityScore);

        // 2. Line Chart: Tasks completed per day (last 30 days)
        $completedPerDay = [];
        $lineLabels = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $lineLabels[] = $date->format('M d');
            
            $completedPerDay[] = $user->tasks()
                ->where('status', 'completed')
                ->whereDate('completed_at', $date)
                ->count();
        }

        // 3. Bar Chart: Tasks by priority distribution
        $priorityCounts = [
            'low' => $user->tasks()->where('priority', 'low')->count(),
            'medium' => $user->tasks()->where('priority', 'medium')->count(),
            'high' => $user->tasks()->where('priority', 'high')->count(),
            'critical' => $user->tasks()->where('priority', 'critical')->count(),
        ];

        // 4. Doughnut Chart: Status breakdown
        $statusCounts = [
            'pending' => $user->tasks()->where('status', 'pending')->count(),
            'in_progress' => $user->tasks()->where('status', 'in_progress')->count(),
            'completed' => $user->tasks()->where('status', 'completed')->count(),
            'cancelled' => $user->tasks()->where('status', 'cancelled')->count(),
        ];

        // 5. GitHub-style contribution graph (last 365 days completion heatmap)
        // We will output a key-value mapping of 'YYYY-MM-DD' => completion_count
        $heatmapRaw = $user->tasks()
            ->where('status', 'completed')
            ->where('completed_at', '>=', Carbon::now()->subYear())
            ->get();

        $heatmapData = [];
        foreach ($heatmapRaw as $entry) {
            if ($entry->completed_at) {
                $date = Carbon::parse($entry->completed_at)->format('Y-m-d');
                if (!isset($heatmapData[$date])) {
                    $heatmapData[$date] = 0;
                }
                $heatmapData[$date]++;
            }
        }

        return view('analytics.index', compact(
            'productivityScore',
            'trendDirection',
            'trendDiff',
            'completedPerDay',
            'lineLabels',
            'priorityCounts',
            'statusCounts',
            'heatmapData'
        ));
    }
}
