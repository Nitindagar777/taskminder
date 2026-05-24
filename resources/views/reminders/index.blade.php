<x-app-layout>

    <!-- Header Block -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-white Outfit">Notification Reminders</h1>
        <p class="text-slate-400 mt-1 text-sm">Monitor upcoming dispatched reminders, snooze alerts, or review dispatched history logs.</p>
    </div>

    <!-- DOUBLE TAB LAYOUT CONTAINER -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="remindersPage()">
        
        <!-- Left: Upcoming Alarm Schedules (2 Columns Span) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold Outfit text-white flex items-center gap-2">
                        <i class="fa-regular fa-bell text-blue-500"></i>
                        Upcoming Schedules
                    </h3>
                    <span class="text-xs text-slate-500 font-semibold uppercase">Pending Dispatch Alerts</span>
                </div>

                @if($upcomingReminders->isEmpty())
                    <div class="text-center py-12 text-slate-500 bg-slate-900/10 border border-slate-800/40 rounded-2xl">
                        <i class="fa-regular fa-bell-slash text-4xl mb-3 text-slate-700 block"></i>
                        <p class="text-sm">No upcoming reminders scheduled. Add alarms in task details!</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($upcomingReminders as $reminder)
                            <div class="p-4 bg-slate-900/60 border border-slate-800 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex items-start gap-3">
                                    <div class="p-3 bg-blue-600/10 border border-blue-500/20 text-blue-400 rounded-xl flex-shrink-0 mt-0.5">
                                        <i class="fa-regular fa-clock text-lg"></i>
                                    </div>
                                    <div>
                                        <a href="{{ route('tasks.show', $reminder->task_id) }}" class="font-bold text-slate-100 hover:text-blue-400 transition text-sm sm:text-base leading-snug block">
                                            {{ $reminder->task->title }}
                                        </a>
                                        <p class="text-xs text-slate-400 mt-1">{{ $reminder->message }}</p>
                                        
                                        <div class="flex items-center gap-2 mt-2">
                                            <span class="text-[10px] text-blue-400 font-semibold px-2 py-0.5 rounded bg-blue-500/10 border border-blue-500/20">
                                                <i class="fa-regular fa-bell mr-1"></i> Triggering in: {{ $reminder->remind_at->diffForHumans() }}
                                            </span>
                                            <span class="text-[10px] text-slate-400">
                                                {{ $reminder->remind_at->format('M d, h:i A') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quick Snooze Actions -->
                                <div class="flex items-center gap-1.5 self-end sm:self-center">
                                    <button @click="triggerSnoozeModal('{{ $reminder->id }}', '{{ addslashes($reminder->task->title) }}')" class="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-bold rounded-xl transition flex items-center gap-1">
                                        <i class="fa-solid fa-clock-rotate-left text-[10px] text-blue-400"></i> Snooze
                                    </button>
                                    <form method="POST" action="{{ route('reminders.dismiss', $reminder->id) }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-xl transition">
                                            Dismiss
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $upcomingReminders->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Dispatch History Logs Timeline (1 Column Span) -->
        <div class="space-y-6">
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold Outfit text-white flex items-center gap-2">
                        <i class="fa-solid fa-receipt text-blue-500"></i>
                        Dispatch History
                    </h3>
                    <span class="text-xs text-slate-500 font-semibold uppercase">Sent Logs</span>
                </div>

                @if($pastReminders->isEmpty())
                    <div class="text-center py-8 text-slate-500 bg-slate-900/10 border border-slate-800/40 rounded-2xl">
                        <i class="fa-regular fa-bell-slash text-2xl mb-2 text-slate-700 block"></i>
                        <p class="text-xs">No sent logs recorded.</p>
                    </div>
                @else
                    <div class="relative pl-4 border-l border-slate-800 space-y-5">
                        @foreach($pastReminders as $reminder)
                            <div class="relative">
                                <!-- Marker Dot -->
                                <span class="absolute -left-[21px] top-1.5 h-3.5 w-3.5 rounded-full border-2 border-slate-950 bg-slate-800"></span>
                                
                                <div class="text-[10px] text-slate-500 font-medium">Sent: {{ $reminder->sent_at ? $reminder->sent_at->diffForHumans() : $reminder->updated_at->diffForHumans() }}</div>
                                <a href="{{ route('tasks.show', $reminder->task_id) }}" class="font-bold text-xs text-slate-200 hover:text-blue-400 transition mt-1 block">
                                    {{ $reminder->task->title }}
                                </a>
                                <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-2">{{ $reminder->message }}</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $pastReminders->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- SNOOZE MODAL POPUP -->
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-show="snoozeOpen" style="display: none;" x-cloak>
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 max-w-md w-full shadow-2xl transition-all" @click.away="snoozeOpen = false">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold Outfit text-white">Snooze Reminder</h3>
                    <button type="button" @click="snoozeOpen = false" class="text-slate-400 hover:text-slate-100">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <p class="text-xs text-slate-400 mb-6 leading-relaxed">Adjust alarm schedule for: <span class="text-blue-400 font-bold" x-text="snoozeTaskTitle"></span></p>

                <form method="POST" :action="snoozeActionUrl" class="space-y-4 m-0">
                    @csrf
                    <div>
                        <label class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 block">Choose Snooze Duration</label>
                        <select name="snooze_time" class="glass-input w-full py-2.5 text-xs">
                            <option value="5min" selected>5 Minutes</option>
                            <option value="15min">15 Minutes</option>
                            <option value="1hr">1 Hour</option>
                            <option value="1day">24 Hours</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm shadow-lg shadow-blue-500/20">
                        Confirm Snooze Time
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- Alpine Snooze Tab handler -->
    <script>
        function remindersPage() {
            return {
                snoozeOpen: false,
                snoozeTaskTitle: '',
                snoozeActionUrl: '',
                
                triggerSnoozeModal(id, title) {
                    this.snoozeTaskTitle = title;
                    this.snoozeActionUrl = `/reminders/${id}/snooze`;
                    this.snoozeOpen = true;
                }
            };
        }
    </script>

</x-app-layout>
