<x-app-layout>

    <!-- Header Block -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-white Outfit">Performance Analytics</h1>
            <p class="text-slate-400 mt-1 text-sm">Review productivity curves, task volumes, priority distributions, and trends.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="glass-card px-5 py-3 flex items-center gap-4">
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Productivity Score</span>
                    <span class="text-2xl font-black Outfit text-blue-400 glow-blue">{{ $productivityScore }}%</span>
                </div>
                <div class="border-l border-slate-800 pl-4">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Trend (30d)</span>
                    <span class="text-sm font-bold flex items-center gap-1 {{ $trendDirection === 'up' ? 'text-emerald-400' : 'text-rose-400' }}">
                        @if($trendDirection === 'up')
                            <i class="fa-solid fa-circle-arrow-up"></i> +{{ $trendDiff }}%
                        @else
                            <i class="fa-solid fa-circle-arrow-down"></i> -{{ $trendDiff }}%
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Container double row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        
        <!-- Left: Line Chart (30d Completion Trend) -->
        <div class="lg:col-span-2 glass-card p-6">
            <h3 class="text-lg font-bold Outfit text-white mb-6 flex items-center gap-2">
                <i class="fa-solid fa-chart-area text-blue-500"></i>
                Completions Curve (Last 30 Days)
            </h3>
            <div class="h-[300px]">
                <canvas id="productivity30dChart"></canvas>
            </div>
        </div>

        <!-- Right: Doughnut Chart (Status Breakdown) -->
        <div class="glass-card p-6">
            <h3 class="text-lg font-bold Outfit text-white mb-6 flex items-center gap-2">
                <i class="fa-solid fa-chart-pie text-blue-500"></i>
                Task Status Breakdown
            </h3>
            <div class="h-[300px] flex items-center justify-center">
                <canvas id="statusBreakdownChart"></canvas>
            </div>
        </div>

        <!-- Bottom Left: Bar Chart (Priority Distributions) -->
        <div class="lg:col-span-2 glass-card p-6">
            <h3 class="text-lg font-bold Outfit text-white mb-6 flex items-center gap-2">
                <i class="fa-solid fa-chart-bar text-blue-500"></i>
                Volume by Priority Levels
            </h3>
            <div class="h-[280px]">
                <canvas id="priorityDistributionChart"></canvas>
            </div>
        </div>

        <!-- Bottom Right: Quick Performance Stat Card -->
        <div class="glass-card p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold Outfit text-white mb-3">Efficiency Audit</h3>
                <p class="text-slate-400 text-xs leading-relaxed">Your productivity score metrics identify completed targets relative to total tasks created. Maintaining a score above 75% secures high operational efficiency.</p>
            </div>

            <div class="mt-6 border-t border-slate-800/80 pt-4 space-y-3 text-xs">
                <div class="flex items-center justify-between text-slate-400">
                    <span>Critical Tasks Volume:</span>
                    <span class="font-bold text-rose-400">{{ $priorityCounts['critical'] }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-400">
                    <span>Active In Progress Tasks:</span>
                    <span class="font-bold text-blue-400">{{ $statusCounts['in_progress'] }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-400">
                    <span>Completed Objectives:</span>
                    <span class="font-bold text-emerald-400">{{ $statusCounts['completed'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- GITHUB STYLE CONTRIBUTION HEATMAP -->
    <div class="glass-card p-6 overflow-hidden">
        <h3 class="text-lg font-bold Outfit text-white mb-4 flex items-center gap-2">
            <i class="fa-solid fa-fire text-amber-500"></i>
            Goal Completion Heatmap
        </h3>
        <p class="text-xs text-slate-400 mb-6">Continuous task completion tracker over the past 365 days.</p>

        <div class="overflow-x-auto pb-2">
            <!-- Heatmap Grid -->
            <div class="flex gap-2 min-w-[700px] justify-center">
                
                <!-- Day label indices -->
                <div class="flex flex-col justify-between text-[10px] text-slate-600 font-semibold pr-2 select-none py-1">
                    <span>Mon</span>
                    <span>Wed</span>
                    <span>Fri</span>
                </div>

                <div class="heatmap-grid">
                    @php
                        // Construct last 365 days array starting on correct day of week
                        $startDate = \Carbon\Carbon::now()->subYear()->startOfWeek();
                        $endDate = \Carbon\Carbon::now();
                        $currentDate = $startDate->copy();
                    @endphp

                    @while($currentDate->lte($endDate))
                        @php
                            $dateStr = $currentDate->format('Y-m-d');
                            $count = $heatmapData[$dateStr] ?? 0;
                            
                            // Determine level class
                            $level = 'heatmap-level-0';
                            if ($count > 0 && $count <= 2) $level = 'heatmap-level-1';
                            elseif ($count > 2 && $count <= 4) $level = 'heatmap-level-2';
                            elseif ($count > 4 && $count <= 6) $level = 'heatmap-level-3';
                            elseif ($count > 6) $level = 'heatmap-level-4';
                        @endphp
                        
                        <div class="heatmap-day {{ $level }}" 
                             title="{{ $count }} task{{ $count != 1 ? 's' : '' }} completed on {{ $currentDate->format('M d, Y') }}">
                        </div>

                        @php
                            $currentDate->addDay();
                        @endphp
                    @endwhile
                </div>
            </div>

            <!-- Legend labels -->
            <div class="mt-4 flex items-center justify-end gap-1.5 text-[10px] text-slate-500 pr-12">
                <span>Less</span>
                <span class="h-2.5 w-2.5 rounded bg-slate-900"></span>
                <span class="h-2.5 w-2.5 rounded bg-blue-950"></span>
                <span class="h-2.5 w-2.5 rounded bg-blue-800"></span>
                <span class="h-2.5 w-2.5 rounded bg-blue-600"></span>
                <span class="h-2.5 w-2.5 rounded bg-blue-400"></span>
                <span>More</span>
            </div>
        </div>
    </div>

    <!-- Render Analytics Charts scripting -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            
            // 1. Productivity Curve Line Chart
            const prodCtx = document.getElementById('productivity30dChart').getContext('2d');
            new Chart(prodCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($lineLabels) !!},
                    datasets: [{
                        label: 'Completions',
                        data: {!! json_encode($completedPerDay) !!},
                        borderColor: '#3B82F6',
                        borderWidth: 3,
                        pointBackgroundColor: '#3B82F6',
                        tension: 0.3,
                        fill: true,
                        backgroundColor: 'rgba(59, 130, 246, 0.05)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            grid: { color: 'rgba(255,255,255,0.03)' },
                            ticks: { color: '#94A3B8', stepSize: 1 }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#94A3B8' }
                        }
                    }
                }
            });

            // 2. Status Breakdown Doughnut Chart
            const statCtx = document.getElementById('statusBreakdownChart').getContext('2d');
            new Chart(statCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'In Progress', 'Completed', 'Cancelled'],
                    datasets: [{
                        data: [
                            {{ $statusCounts['pending'] }},
                            {{ $statusCounts['in_progress'] }},
                            {{ $statusCounts['completed'] }},
                            {{ $statusCounts['cancelled'] }}
                        ],
                        backgroundColor: ['#F59E0B', '#3B82F6', '#10B981', '#64748B'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#94A3B8',
                                padding: 15,
                                font: { size: 11 }
                            }
                        }
                    },
                    cutout: '70%'
                }
            });

            // 3. Priority distribution Bar Chart
            const prioCtx = document.getElementById('priorityDistributionChart').getContext('2d');
            new Chart(prioCtx, {
                type: 'bar',
                data: {
                    labels: ['Low', 'Medium', 'High', 'Critical'],
                    datasets: [{
                        data: [
                            {{ $priorityCounts['low'] }},
                            {{ $priorityCounts['medium'] }},
                            {{ $priorityCounts['high'] }},
                            {{ $priorityCounts['critical'] }}
                        ],
                        backgroundColor: ['#10B981', '#3B82F6', '#F59E0B', '#EF4444'],
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            grid: { color: 'rgba(255,255,255,0.03)' },
                            ticks: { color: '#94A3B8', stepSize: 1 }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#94A3B8' }
                        }
                    }
                }
            });

        });
    </script>

</x-app-layout>
