<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shared Task: {{ $task->title }}</title>
    <!-- CSS imports -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body, .Outfit {
            font-family: 'Fredoka', sans-serif !important;
        }
    </style>
</head>
<body class="h-full bg-black text-slate-100 flex items-center justify-center p-4 sm:p-6">

    <div class="max-w-2xl w-full glass-card overflow-hidden shadow-2xl relative">
        <!-- Colored top band -->
        <div class="h-3 w-full" style="background-color: {{ $task->color ?? '#3B82F6' }}"></div>

        <div class="p-6 sm:p-8">
            <!-- Branding Header -->
            <div class="flex items-center gap-2 mb-6 border-b border-slate-800/80 pb-4">
                <i class="fa-solid fa-bell-concierge text-blue-500 text-2xl glow-blue"></i>
                <span class="text-lg font-bold tracking-tight text-white Outfit">TaskMinder Shared Hub</span>
            </div>

            <!-- Task Title and priority -->
            <div class="mb-6">
                <h1 class="text-2xl sm:text-3xl font-extrabold Outfit text-white leading-tight mb-3">{{ $task->title }}</h1>
                
                <div class="flex items-center gap-2 flex-wrap text-xs">
                    @if($task->category)
                        <span class="font-semibold px-2.5 py-0.5 rounded-md border flex items-center gap-1" style="background-color: {{ $task->category->color }}15; color: {{ $task->category->color }}; border-color: {{ $task->category->color }}30">
                            <i class="{{ $task->category->icon }} text-[10px]"></i>
                            {{ $task->category->name }}
                        </span>
                    @endif
                    <span class="font-semibold uppercase px-2.5 py-0.5 rounded-md priority-{{ $task->priority }}">
                        {{ $task->priority }} priority
                    </span>
                    <span class="font-semibold px-2.5 py-0.5 rounded-full border 
                        @switch($task->status)
                            @case('completed')
                                bg-emerald-500/10 text-emerald-400 border-emerald-500/20
                                @break
                            @case('in_progress')
                                bg-blue-500/10 text-blue-400 border-blue-500/20
                                @break
                            @case('cancelled')
                                bg-slate-700/10 text-slate-400 border-slate-700/20
                                @break
                            @default
                                bg-amber-500/10 text-amber-400 border-amber-500/20
                        @endswitch">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                </div>
            </div>

            <!-- Task Description -->
            <div class="text-slate-300 text-sm leading-relaxed mb-6 bg-slate-900/40 border border-slate-800 p-4 sm:p-5 rounded-2xl whitespace-pre-line">
                {!! !empty($task->description) ? e($task->description) : '<span class="text-slate-500 italic">No description details.</span>' !!}
            </div>

            <!-- Meta details grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-slate-400 border-t border-slate-800/80 pt-6">
                <div class="flex items-center gap-3">
                    <i class="fa-regular fa-calendar-check text-blue-500 text-lg"></i>
                    <div>
                        <div class="font-bold text-slate-300">Due Date</div>
                        <div class="mt-0.5">
                            @if($task->due_date)
                                {{ $task->due_date->format('M d, Y') }}
                                @if($task->due_time)
                                    at {{ \Carbon\Carbon::parse($task->due_time)->format('h:i A') }}
                                @endif
                            @else
                                No deadline
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-arrows-spin text-blue-500 text-lg"></i>
                    <div>
                        <div class="font-bold text-slate-300">Recurrence Interval</div>
                        <div class="mt-0.5">
                            @if($task->is_recurring && $task->recurrence_pattern)
                                Every {{ $task->recurrence_pattern['interval'] ?? 1 }} {{ $task->recurrence_pattern['frequency'] ?? 'weekly' }}
                            @else
                                One-off Target Task
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Countdown Timer Block (If expiry exists) -->
            @if($task->share_expires_at)
                <div class="mt-8 p-4 bg-slate-900/70 border border-slate-800 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-slate-200">Share Expiration Clock</div>
                        <div class="text-[10px] text-slate-500 mt-0.5">Link expires: {{ $task->share_expires_at->format('M d, Y \a\t h:i A') }}</div>
                    </div>
                    <div class="text-lg font-bold Outfit text-blue-400 font-mono tracking-wider bg-slate-950 px-4 py-2 border border-slate-800 rounded-xl" id="countdownClock">
                        Calculating...
                    </div>
                </div>

                <script>
                    const expiryTime = new Date('{{ $task->share_expires_at->toIso8601String() }}').getTime();
                    
                    const interval = setInterval(function() {
                        const now = new Date().getTime();
                        const distance = expiryTime - now;

                        if (distance < 0) {
                            clearInterval(interval);
                            document.getElementById("countdownClock").innerHTML = "LINK EXPIRED";
                            document.getElementById("countdownClock").classList.add("text-rose-400");
                            return;
                        }

                        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                        let timeString = '';
                        if (days > 0) timeString += `${days}d `;
                        timeString += `${String(hours).padStart(2, '0')}h : ${String(minutes).padStart(2, '0')}m : ${String(seconds).padStart(2, '0')}s`;

                        document.getElementById("countdownClock").innerHTML = timeString;
                    }, 1000);
                </script>
            @endif

            <!-- Footer Branding -->
            <div class="mt-8 text-center text-[10px] text-slate-600 border-t border-slate-800/60 pt-4">
                Powered by TaskMinder &copy; 2026. Keep track of goals and secure your objectives.
            </div>
        </div>
    </div>

</body>
</html>
