<x-app-layout>

    <!-- Header Block -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-white Outfit">Notification Reminders</h1>
        <p class="text-slate-400 mt-1 text-sm">Monitor upcoming dispatched reminders, snooze alerts, or review dispatched history logs.</p>
    </div>

    <!-- Page Container with Alpine scope -->
    <div x-data="remindersPage()">

        <!-- DOUBLE TAB LAYOUT CONTAINER -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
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

        </div>{{-- End grid --}}

        <!-- SNOOZE MODAL POPUP (outside grid, inside x-data scope) -->
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-show="snoozeOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;" x-cloak>
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 max-w-md w-full shadow-2xl transition-all" @click.away="snoozeOpen = false" x-transition:enter="transition ease-out duration-200 delay-75" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold Outfit text-white flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-blue-400"></i>
                        Snooze Reminder
                    </h3>
                    <button type="button" @click="snoozeOpen = false" class="text-slate-400 hover:text-slate-100 transition">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <p class="text-xs text-slate-400 mb-6 leading-relaxed">Adjust alarm schedule for: <span class="text-blue-400 font-bold" x-text="snoozeTaskTitle"></span></p>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 block">Choose Snooze Duration</label>
                        <div class="grid grid-cols-4 gap-2">
                            <button type="button" @click="snoozeSelectedTime = '5min'" :class="snoozeSelectedTime === '5min' ? 'bg-blue-600 text-white border-blue-500' : 'bg-slate-800 text-slate-300 border-slate-700'" class="py-2.5 text-xs font-semibold rounded-xl border transition hover:border-blue-500/50">5 Min</button>
                            <button type="button" @click="snoozeSelectedTime = '15min'" :class="snoozeSelectedTime === '15min' ? 'bg-blue-600 text-white border-blue-500' : 'bg-slate-800 text-slate-300 border-slate-700'" class="py-2.5 text-xs font-semibold rounded-xl border transition hover:border-blue-500/50">15 Min</button>
                            <button type="button" @click="snoozeSelectedTime = '1hr'" :class="snoozeSelectedTime === '1hr' ? 'bg-blue-600 text-white border-blue-500' : 'bg-slate-800 text-slate-300 border-slate-700'" class="py-2.5 text-xs font-semibold rounded-xl border transition hover:border-blue-500/50">1 Hour</button>
                            <button type="button" @click="snoozeSelectedTime = '1day'" :class="snoozeSelectedTime === '1day' ? 'bg-blue-600 text-white border-blue-500' : 'bg-slate-800 text-slate-300 border-slate-700'" class="py-2.5 text-xs font-semibold rounded-xl border transition hover:border-blue-500/50">24 Hrs</button>
                        </div>
                    </div>

                    <button type="button" @click="submitSnooze()" :disabled="isSubmitting" class="w-full py-3 bg-blue-600 hover:bg-blue-500 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold rounded-xl transition text-sm shadow-lg shadow-blue-500/20 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-spinner fa-spin text-xs" x-show="isSubmitting" style="display:none;"></i>
                        <span x-text="isSubmitting ? 'Snoozing...' : 'Confirm Snooze Time'"></span>
                    </button>
                </div>
            </div>
        </div>

    </div>{{-- End x-data scope --}}

    <!-- Alpine Snooze handler -->
    <script>
        function remindersPage() {
            return {
                snoozeOpen: false,
                snoozeTaskTitle: '',
                snoozeReminderId: null,
                snoozeSelectedTime: '5min',
                isSubmitting: false,
                
                triggerSnoozeModal(id, title) {
                    this.snoozeTaskTitle = title;
                    this.snoozeReminderId = id;
                    this.snoozeSelectedTime = '5min';
                    this.isSubmitting = false;
                    this.snoozeOpen = true;
                },

                submitSnooze() {
                    if (this.isSubmitting || !this.snoozeReminderId) return;
                    this.isSubmitting = true;

                    fetch(`/reminders/${this.snoozeReminderId}/snooze`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ snooze_time: this.snoozeSelectedTime })
                    })
                    .then(res => {
                        if (!res.ok) throw new Error(`HTTP ${res.status}`);
                        return res.json();
                    })
                    .then(data => {
                        this.snoozeOpen = false;
                        this.isSubmitting = false;
                        Toastify({
                            text: data.message || "Reminder snoozed successfully!",
                            duration: 3500,
                            gravity: "top",
                            position: "right",
                            style: {
                                background: "linear-gradient(to right, #3B82F6, #2563EB)",
                                borderRadius: "12px",
                                boxShadow: "0 10px 15px -3px rgba(59, 130, 246, 0.2)"
                            }
                        }).showToast();

                        // Reload the page to reflect the updated reminder times
                        setTimeout(() => window.location.reload(), 800);
                    })
                    .catch(err => {
                        this.isSubmitting = false;
                        console.error('Snooze failed:', err);
                        Toastify({
                            text: "Failed to snooze reminder. Please try again.",
                            duration: 4000,
                            gravity: "top",
                            position: "right",
                            style: {
                                background: "linear-gradient(to right, #EF4444, #DC2626)",
                                borderRadius: "12px",
                                boxShadow: "0 10px 15px -3px rgba(239, 68, 68, 0.2)"
                            }
                        }).showToast();
                    });
                }
            };
        }
    </script>

</x-app-layout>
