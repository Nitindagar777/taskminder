<x-app-layout>
    
    <!-- Header Block -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-white Outfit">Dashboard</h1>
            <p class="text-slate-400 mt-1 text-sm">Real-time task reminders and performance analytics monitor.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs bg-slate-900 border border-slate-800 rounded-xl px-4 py-2 text-slate-400 font-medium flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-ping"></span>
                System Online
            </span>
            <a href="{{ route('tasks.create') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm flex items-center gap-2 shadow-lg shadow-blue-500/20">
                <i class="fa-solid fa-plus text-xs"></i>
                Create Task
            </a>
        </div>
    </div>

    <!-- Stats Grid Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Tasks -->
        <div class="glass-card p-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Tasks</span>
                <h3 class="text-4xl font-extrabold mt-2 text-white Outfit tracking-tight glow-blue" x-text="'{{ $totalTasks }}'">0</h3>
            </div>
            <div class="p-3 bg-blue-600/10 rounded-2xl border border-blue-500/20 text-blue-400 shadow-inner">
                <i class="fa-solid fa-list-check text-2xl"></i>
            </div>
        </div>

        <!-- Completed Today -->
        <div class="glass-card p-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Completed Today</span>
                <h3 class="text-4xl font-extrabold mt-2 text-white Outfit tracking-tight text-glow-emerald" x-text="'{{ $completedToday }}'">0</h3>
            </div>
            <div class="p-3 bg-emerald-500/10 rounded-2xl border border-emerald-500/20 text-emerald-400 shadow-inner">
                <i class="fa-regular fa-circle-check text-2xl"></i>
            </div>
        </div>

        <!-- Overdue Tasks -->
        <div class="glass-card p-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Overdue Reminders</span>
                <h3 class="text-4xl font-extrabold mt-2 text-white Outfit tracking-tight text-rose-400" x-text="'{{ $overdue }}'">0</h3>
            </div>
            <div class="p-3 bg-rose-500/10 rounded-2xl border border-rose-500/20 text-rose-400 shadow-inner">
                <i class="fa-solid fa-circle-exclamation text-2xl"></i>
            </div>
        </div>

        <!-- Upcoming (7 Days) -->
        <div class="glass-card p-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Next 7 Days</span>
                <h3 class="text-4xl font-extrabold mt-2 text-white Outfit tracking-tight text-purple-400" x-text="'{{ $upcoming7Days }}'">0</h3>
            </div>
            <div class="p-3 bg-purple-500/10 rounded-2xl border border-purple-500/20 text-purple-400 shadow-inner">
                <i class="fa-regular fa-calendar-days text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Double Column Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left 2-Columns Span: Focus Tasks and Progress Charts -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Today's Focus View -->
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold tracking-tight text-white flex items-center gap-2">
                        <i class="fa-solid fa-bullseye text-blue-500"></i>
                        Today's Focus
                    </h3>
                    <span class="text-xs font-medium text-slate-400">Top 5 Priority Items due today</span>
                </div>

                @if($todaysFocus->isEmpty())
                    <div class="text-center py-8 text-slate-500 bg-slate-900/20 border border-slate-800/40 rounded-2xl">
                        <i class="fa-regular fa-face-smile text-3xl mb-3 text-slate-600 block"></i>
                        <p class="text-sm">All clear! No tasks due today. Enjoy your day!</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($todaysFocus as $task)
                            <div class="flex items-center justify-between p-4 bg-slate-900/60 border border-slate-800 rounded-2xl hover:border-slate-700 transition">
                                <div class="flex items-center gap-3">
                                    <form method="POST" action="{{ route('tasks.update', $task) }}" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="title" value="{{ $task->title }}">
                                        <input type="hidden" name="priority" value="{{ $task->priority }}">
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="text-slate-500 hover:text-emerald-500 transition-colors text-xl">
                                            <i class="fa-regular fa-circle-check"></i>
                                        </button>
                                    </form>

                                    <div>
                                        <a href="{{ route('tasks.show', $task->id) }}" class="font-bold text-slate-100 hover:text-blue-400 transition text-sm sm:text-base leading-snug block">
                                            {{ $task->title }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-1.5 flex-wrap">
                                            <!-- Category badge -->
                                            @if($task->category)
                                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md border flex items-center gap-1" style="background-color: {{ $task->category->color }}15; color: {{ $task->category->color }}; border-color: {{ $task->category->color }}30">
                                                    <i class="{{ $task->category->icon }} text-[9px]"></i>
                                                    {{ $task->category->name }}
                                                </span>
                                            @endif
                                            
                                            <!-- Priority -->
                                            <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded-md priority-{{ $task->priority }}">
                                                {{ $task->priority }}
                                            </span>

                                            <!-- Time indicator -->
                                            @if($task->due_time)
                                                <span class="text-[10px] text-slate-400 font-medium">
                                                    <i class="fa-regular fa-clock mr-1"></i>
                                                    {{ \Carbon\Carbon::parse($task->due_time)->format('h:i A') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('tasks.show', $task->id) }}" class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition" title="View details">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Weekly Completions Performance Trend -->
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold tracking-tight text-white flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-blue-500"></i>
                        Weekly Tasks Analytics
                    </h3>
                    <span class="text-xs text-slate-400">Total completed per day (Last 7 Days)</span>
                </div>
                <div class="w-full h-[280px]">
                    <canvas id="weeklyCompletionsChart"></canvas>
                </div>
            </div>

        </div>

        <!-- Right Side: Reminders and Log history feeds -->
        <div class="space-y-8">
            
            <!-- Upcoming Reminders Timeline -->
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold tracking-tight text-white flex items-center gap-2">
                        <i class="fa-regular fa-bell text-blue-500"></i>
                        Upcoming Alerts
                    </h3>
                    <span class="text-xs text-slate-400">Next 5 Dispatch Schedules</span>
                </div>

                @if($upcomingReminders->isEmpty())
                    <div class="text-center py-6 text-slate-500 bg-slate-900/20 border border-slate-800/40 rounded-2xl">
                        <i class="fa-regular fa-bell-slash text-2xl mb-2 text-slate-600 block"></i>
                        <p class="text-xs">No pending notification alarms scheduled.</p>
                    </div>
                @else
                    <div class="relative pl-4 border-l border-slate-800 space-y-5">
                        @foreach($upcomingReminders as $reminder)
                            <div class="relative">
                                <!-- Marker dot -->
                                <span class="absolute -left-[21px] top-1.5 h-3.5 w-3.5 rounded-full border-2 border-slate-950 bg-blue-500 ring-2 ring-blue-500/20 shadow"></span>
                                
                                <div class="text-xs font-semibold text-blue-400">
                                    {{ $reminder->remind_at->diffForHumans() }}
                                </div>
                                <a href="{{ route('tasks.show', $reminder->task_id) }}" class="font-bold text-sm text-slate-100 hover:text-blue-400 transition mt-1 block">
                                    {{ $reminder->task->title }}
                                </a>
                                <p class="text-xs text-slate-400 mt-0.5 line-clamp-1">
                                    {{ $reminder->message }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Activity Logs Audit Trail Feed -->
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold tracking-tight text-white flex items-center gap-2">
                        <i class="fa-solid fa-receipt text-blue-500"></i>
                        Activity Stream
                    </h3>
                    <span class="text-xs text-slate-400">Security history audits</span>
                </div>

                @if($recentActivities->isEmpty())
                    <div class="text-center py-6 text-slate-500 bg-slate-900/20 border border-slate-800/40 rounded-2xl">
                        <i class="fa-regular fa-folder-open text-2xl mb-2 text-slate-600 block"></i>
                        <p class="text-xs">No security log actions recorded yet.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($recentActivities as $log)
                            <div class="flex items-start gap-3 text-xs leading-normal">
                                <div class="p-1.5 rounded-lg bg-slate-800 text-slate-400 border border-slate-700/50 mt-0.5">
                                    @switch($log->action)
                                        @case('created')
                                            <i class="fa-solid fa-plus text-emerald-400 text-[10px]"></i>
                                            @break
                                        @case('completed')
                                            <i class="fa-solid fa-check text-emerald-400 text-[10px]"></i>
                                            @break
                                        @case('updated')
                                            <i class="fa-solid fa-pen text-blue-400 text-[10px]"></i>
                                            @break
                                        @case('deleted')
                                            <i class="fa-solid fa-trash text-rose-400 text-[10px]"></i>
                                            @break
                                        @default
                                            <i class="fa-solid fa-gear text-slate-400 text-[10px]"></i>
                                    @endswitch
                                </div>
                                <div class="flex-1">
                                    <div class="text-slate-300 font-medium">
                                        {{ $log->description }}
                                    </div>
                                    <div class="text-[10px] text-slate-500 mt-0.5">
                                        {{ $log->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

    </div>

    <!-- Render Dashboard charts script block -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('weeklyCompletionsChart').getContext('2d');
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($daysLabels) !!},
                    datasets: [{
                        label: 'Tasks Completed',
                        data: {!! json_encode($completionRateData) !!},
                        borderColor: '#3B82F6',
                        borderWidth: 3,
                        pointBackgroundColor: '#3B82F6',
                        pointHoverRadius: 7,
                        tension: 0.35,
                        fill: true,
                        backgroundColor: 'rgba(59, 130, 246, 0.05)',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            grid: { color: 'rgba(255,255,255,0.03)' },
                            ticks: { 
                                color: '#94A3B8',
                                stepSize: 1
                            }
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
