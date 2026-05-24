<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Antigravity Tasks') }}</title>

    <!-- PWA Settings -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#000000">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <!-- Google Font Import (Fredoka Playful Font) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS / JS Imports -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FontAwesome & Third-Party UI Assets -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <!-- Third-Party Library Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
</head>
<body class="h-full bg-black text-slate-100 font-sans selection:bg-blue-600 selection:text-white" x-data="globalApp()">
    
    <div class="flex h-full overflow-hidden">
        
        <!-- Sidebar Navigation -->
        <aside class="hidden md:flex md:flex-shrink-0 bg-[#08080a] border-r border-slate-800/80 w-64 flex-col transition-all duration-300">
            <div class="flex flex-col flex-1 min-h-0">
                <!-- Branding logo -->
                <div class="flex items-center justify-between h-16 px-6 bg-[#08080a] border-b border-slate-800/80">
                    <a href="/" class="flex items-center gap-2">
                        <i class="fa-solid fa-bell-concierge text-blue-500 text-2xl glow-blue"></i>
                        <span class="text-xl font-bold tracking-tight text-white Outfit">TaskMinder</span>
                    </a>
                </div>

                <!-- Navigation items -->
                <div class="flex-1 flex flex-col justify-between overflow-y-auto px-4 py-6">
                    <nav class="space-y-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl group transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                            <i class="fa-solid fa-chart-line w-6 text-lg"></i>
                            Dashboard
                        </a>

                        <a href="{{ route('tasks.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl group transition-all duration-150 {{ request()->routeIs('tasks.index') || request()->routeIs('tasks.show') || request()->routeIs('tasks.create') || request()->routeIs('tasks.edit') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                            <i class="fa-solid fa-list-check w-6 text-lg"></i>
                            My Tasks
                        </a>

                        <a href="{{ route('categories.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl group transition-all duration-150 {{ request()->routeIs('categories.index') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                            <i class="fa-solid fa-folder-open w-6 text-lg"></i>
                            Categories
                        </a>

                        <a href="{{ route('reminders.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl group transition-all duration-150 {{ request()->routeIs('reminders.index') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                            <i class="fa-solid fa-bell w-6 text-lg"></i>
                            Reminders
                        </a>

                        <a href="{{ route('analytics.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl group transition-all duration-150 {{ request()->routeIs('analytics.index') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                            <i class="fa-solid fa-chart-pie w-6 text-lg"></i>
                            Analytics
                        </a>

                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl group transition-all duration-150 {{ request()->routeIs('profile.edit') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                            <i class="fa-solid fa-sliders w-6 text-lg"></i>
                            Settings
                        </a>

                        <a href="{{ route('tasks.trash') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl group transition-all duration-150 {{ request()->routeIs('tasks.trash') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                            <i class="fa-solid fa-trash-can w-6 text-lg"></i>
                            Trash Bin
                        </a>
                    </nav>

                    <!-- Pomodoro Quick Widget -->
                    <div class="mt-6 p-4 rounded-2xl bg-slate-800/40 border border-slate-700/30 flex flex-col items-center">
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Focus Session</div>
                        
                        <div class="relative w-24 h-24 flex items-center justify-center">
                            <svg class="pomodoro-circle-svg w-full h-full" viewBox="0 0 100 100">
                                <circle class="pomodoro-progress-bg" stroke-width="6" fill="transparent" r="45" cx="50" cy="50"></circle>
                                <circle class="pomodoro-progress-bar" stroke-width="6" fill="transparent" r="45" cx="50" cy="50" :stroke-dashoffset="dashOffset"></circle>
                            </svg>
                            <span class="absolute text-lg font-bold Outfit text-white" x-text="timeLabel">25:00</span>
                        </div>
                        
                        <div class="flex gap-2 mt-3">
                            <button @click="toggleTimer" class="px-3 py-1 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold rounded-lg transition" x-text="timerRunning ? 'Pause' : 'Start'">Start</button>
                            <button @click="resetTimer" class="px-3 py-1 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-semibold rounded-lg transition">Reset</button>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Screen Container -->
        <div class="flex flex-col w-0 flex-1 overflow-hidden">
            
            <!-- Navbar Header -->
            <header class="relative z-10 flex-shrink-0 flex h-16 bg-slate-900/60 border-b border-slate-800 backdrop-blur-md">
                <!-- Mobile burger toggle -->
                <button type="button" @click="mobileMenuOpen = true" class="px-4 border-r border-slate-800 text-slate-400 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500 md:hidden">
                    <span class="sr-only">Open sidebar</span>
                    <i class="fa-solid fa-bars-staggered text-xl"></i>
                </button>

                <div class="flex-1 px-4 flex justify-between">
                    <!-- Search placeholder or greeting -->
                    <div class="flex-1 flex items-center">
                        <h2 class="text-lg font-semibold Outfit text-slate-200 hidden sm:block">
                            Welcome back, <span class="text-blue-400 font-bold">{{ Auth::user()->name }}</span>!
                        </h2>
                    </div>

                    <!-- User Actions dropdown & Profile -->
                    <div class="ml-4 flex items-center md:ml-6 gap-4">
                        <!-- Quick status alert icons -->
                        <div class="relative">
                            <a href="{{ route('reminders.index') }}" class="p-1 rounded-full text-slate-400 hover:text-slate-100 transition-colors">
                                <i class="fa-regular fa-bell text-xl"></i>
                                <span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full bg-blue-500 ring-2 ring-slate-900" x-show="pendingAlertsCount > 0"></span>
                            </a>
                        </div>

                        <!-- User Profile menu -->
                        <div class="flex items-center gap-3">
                            <img class="h-9 w-9 rounded-xl object-cover ring-2 ring-blue-500/20" src="{{ Auth::user()->avatar_url }}" alt="Profile avatar">
                            <div class="hidden lg:flex flex-col text-left">
                                <span class="text-sm font-semibold text-white leading-tight">{{ Auth::user()->name }}</span>
                                <span class="text-xs text-slate-400 leading-none">Task Planner</span>
                            </div>

                            <!-- Logout Action -->
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="p-1 text-slate-400 hover:text-rose-400 transition-colors" title="Log out">
                                    <i class="fa-solid fa-power-off text-lg"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Main Content Slot -->
            <main class="flex-1 relative overflow-y-auto focus:outline-none bg-black p-6 md:p-8">
                <!-- Global messages toast notifications -->
                @if (session('success'))
                    <script>
                        window.addEventListener('DOMContentLoaded', () => {
                            Toastify({
                                text: "{{ session('success') }}",
                                duration: 4000,
                                gravity: "top",
                                position: "right",
                                style: {
                                    background: "linear-gradient(to right, #10B981, #059669)",
                                    borderRadius: "12px",
                                    boxShadow: "0 10px 15px -3px rgba(16, 185, 129, 0.2)"
                                }
                            }).showToast();
                        });
                    </script>
                @endif

                @if (session('error'))
                    <script>
                        window.addEventListener('DOMContentLoaded', () => {
                            Toastify({
                                text: "{{ session('error') }}",
                                duration: 5000,
                                gravity: "top",
                                position: "right",
                                style: {
                                    background: "linear-gradient(to right, #EF4444, #DC2626)",
                                    borderRadius: "12px",
                                    boxShadow: "0 10px 15px -3px rgba(239, 68, 68, 0.2)"
                                }
                            }).showToast();
                        });
                    </script>
                @endif

                <!-- Yield contents -->
                {{ $slot }}
            </main>
        </div>

        <!-- Mobile Menu Overlay -->
        <div class="fixed inset-0 z-40 flex md:hidden" x-show="mobileMenuOpen" style="display: none;">
            <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>
            
            <div class="relative flex-1 flex flex-col max-w-xs w-full bg-slate-900 border-r border-slate-800 transition transform duration-300">
                <div class="absolute top-0 right-0 -mr-12 pt-2">
                    <button type="button" @click="mobileMenuOpen = false" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                        <i class="fa-solid fa-xmark text-white text-xl"></i>
                    </button>
                </div>

                <div class="flex-shrink-0 flex items-center px-6 h-16 bg-slate-900 border-b border-slate-800">
                    <a href="/" class="flex items-center gap-2">
                        <i class="fa-solid fa-bell-concierge text-blue-500 text-xl glow-blue"></i>
                        <span class="text-xl font-bold tracking-tight text-white Outfit">TaskMinder</span>
                    </a>
                </div>
                
                <div class="flex-1 h-0 overflow-y-auto px-4 py-6">
                    <nav class="space-y-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl text-slate-400 hover:bg-slate-800 hover:text-slate-100">
                            <i class="fa-solid fa-chart-line w-6 text-lg"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('tasks.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl text-slate-400 hover:bg-slate-800 hover:text-slate-100">
                            <i class="fa-solid fa-list-check w-6 text-lg"></i>
                            My Tasks
                        </a>
                        <a href="{{ route('categories.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl text-slate-400 hover:bg-slate-800 hover:text-slate-100">
                            <i class="fa-solid fa-folder-open w-6 text-lg"></i>
                            Categories
                        </a>
                        <a href="{{ route('reminders.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl text-slate-400 hover:bg-slate-800 hover:text-slate-100">
                            <i class="fa-solid fa-bell w-6 text-lg"></i>
                            Reminders
                        </a>
                        <a href="{{ route('analytics.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl text-slate-400 hover:bg-slate-800 hover:text-slate-100">
                            <i class="fa-solid fa-chart-pie w-6 text-lg"></i>
                            Analytics
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl text-slate-400 hover:bg-slate-800 hover:text-slate-100">
                            <i class="fa-solid fa-sliders w-6 text-lg"></i>
                            Settings
                        </a>
                    </nav>
                </div>
            </div>
        </div>

    </div>

    <!-- Active Reminder Modal overlay -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-show="activeReminderModal" style="display: none;" x-cloak>
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 max-w-md w-full shadow-2xl glow-border-blue transition-all" @click.away="activeReminderModal = false">
            <div class="flex items-center gap-3 text-amber-500 mb-4 animate-bounce">
                <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                <h3 class="text-xl font-bold Outfit text-white">Reminder Alert!</h3>
            </div>
            
            <div class="text-slate-300 text-sm mb-6" x-text="currentReminderText"></div>

            <div class="flex flex-col gap-2">
                <div class="text-xs text-slate-400 font-semibold mb-1">Choose Snooze Duration:</div>
                <div class="grid grid-cols-4 gap-2 mb-4">
                    <button @click="snoozeTime = '5min'" :class="snoozeTime === '5min' ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-300'" class="py-2 text-xs font-semibold rounded-xl border border-slate-700 transition">5m</button>
                    <button @click="snoozeTime = '15min'" :class="snoozeTime === '15min' ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-300'" class="py-2 text-xs font-semibold rounded-xl border border-slate-700 transition">15m</button>
                    <button @click="snoozeTime = '1hr'" :class="snoozeTime === '1hr' ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-300'" class="py-2 text-xs font-semibold rounded-xl border border-slate-700 transition">1h</button>
                    <button @click="snoozeTime = '1day'" :class="snoozeTime === '1day' ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-300'" class="py-2 text-xs font-semibold rounded-xl border border-slate-700 transition">1d</button>
                </div>

                <div class="flex gap-3">
                    <button @click="performSnooze()" class="flex-1 py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm">Snooze</button>
                    <button @click="performDismiss()" class="flex-1 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 font-bold rounded-xl transition text-sm">Acknowledge</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine App Logic -->
    <script>
        function globalApp() {
            return {
                mobileMenuOpen: false,
                pendingAlertsCount: 0,
                activeReminderModal: false,
                currentReminderText: '',
                currentReminderId: null,
                snoozeTime: '5min',
                handledReminderIds: [],
                isProcessingSnooze: false,
                isProcessingDismiss: false,
                
                // Pomodoro state
                timerRunning: false,
                minutes: 25,
                seconds: 0,
                totalSeconds: 1500, // 25 minutes
                remainingSeconds: 1500,
                timerInterval: null,

                init() {
                    // Check browser notification permission
                    if (Notification.permission === 'default') {
                        Notification.requestPermission();
                    }

                    // Poll reminders immediately and every 30 seconds
                    this.pollReminders();
                    setInterval(() => this.pollReminders(), 30000);
                },

                // Pomodoro focus actions
                get timeLabel() {
                    let m = String(this.minutes).padStart(2, '0');
                    let s = String(this.seconds).padStart(2, '0');
                    return `${m}:${s}`;
                },
                get dashOffset() {
                    let percentage = (this.remainingSeconds / this.totalSeconds);
                    return 283 - (283 * percentage);
                },
                toggleTimer() {
                    if (this.timerRunning) {
                        clearInterval(this.timerInterval);
                        this.timerRunning = false;
                    } else {
                        this.timerRunning = true;
                        this.timerInterval = setInterval(() => {
                            if (this.remainingSeconds > 0) {
                                this.remainingSeconds--;
                                this.minutes = Math.floor(this.remainingSeconds / 60);
                                this.seconds = this.remainingSeconds % 60;
                            } else {
                                clearInterval(this.timerInterval);
                                this.timerRunning = false;
                                this.triggerPomodoroAlert();
                            }
                        }, 1000);
                    }
                },
                resetTimer() {
                    clearInterval(this.timerInterval);
                    this.timerRunning = false;
                    this.totalSeconds = 1500;
                    this.remainingSeconds = 1500;
                    this.minutes = 25;
                    this.seconds = 0;
                },
                triggerPomodoroAlert() {
                    Toastify({
                        text: "🔔 Great job! Your Pomodoro Session has completed! Time to take a break.",
                        duration: 8000,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: "#8B5CF6",
                            borderRadius: "12px",
                            boxShadow: "0 10px 15px -3px rgba(139, 92, 246, 0.2)"
                        }
                    }).showToast();

                    if (Notification.permission === 'granted') {
                        new Notification("Focus session complete!", {
                            body: "Take a break, stretch, and relax.",
                            icon: "/icons/icon-192x192.png"
                        });
                    }
                },

                // Real-time Reminders Polling
                pollReminders() {
                    fetch('{{ route("reminders.pending") }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data && data.length > 0) {
                                this.pendingAlertsCount = data.length;
                                
                                // Don't re-show modal if already open or being processed
                                if (this.activeReminderModal) return;

                                // Find the first reminder that hasn't been handled yet
                                let unhandled = data.find(r => !this.handledReminderIds.includes(r.id || r._id));
                                if (!unhandled) return;

                                let reminderId = unhandled.id || unhandled._id;
                                this.currentReminderId = reminderId;
                                this.currentReminderText = unhandled.message;
                                this.snoozeTime = '5min';
                                this.activeReminderModal = true;

                                // Browser Notification
                                if (Notification.permission === 'granted') {
                                    new Notification("Task Reminder Alert!", {
                                        body: unhandled.message,
                                        icon: "/icons/icon-192x192.png"
                                    });
                                }
                            } else {
                                this.pendingAlertsCount = 0;
                                // Clear handled IDs when there are no more pending reminders
                                this.handledReminderIds = [];
                            }
                        })
                        .catch(err => {
                            console.error('Failed to poll reminders:', err);
                        });
                },

                performSnooze() {
                    if (this.isProcessingSnooze || !this.currentReminderId) return;
                    this.isProcessingSnooze = true;

                    fetch(`/reminders/${this.currentReminderId}/snooze`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ snooze_time: this.snoozeTime })
                    })
                    .then(res => {
                        if (!res.ok) throw new Error(`HTTP ${res.status}`);
                        return res.json();
                    })
                    .then(data => {
                        this.activeReminderModal = false;
                        this.isProcessingSnooze = false;
                        this.snoozeTime = '5min';
                        this.pollReminders();
                        Toastify({
                            text: data.message || "Reminder snoozed successfully!",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            style: { background: "linear-gradient(to right, #3B82F6, #2563EB)", borderRadius: "12px" }
                        }).showToast();
                    })
                    .catch(err => {
                        this.isProcessingSnooze = false;
                        console.error('Snooze failed:', err);
                        Toastify({
                            text: "Failed to snooze reminder. Please try again.",
                            duration: 4000,
                            gravity: "top",
                            position: "right",
                            style: { background: "linear-gradient(to right, #EF4444, #DC2626)", borderRadius: "12px" }
                        }).showToast();
                    });
                },

                performDismiss() {
                    if (this.isProcessingDismiss || !this.currentReminderId) return;
                    this.isProcessingDismiss = true;

                    // Track this reminder as handled so polling doesn't re-show it
                    this.handledReminderIds.push(this.currentReminderId);

                    fetch(`/reminders/${this.currentReminderId}/dismiss`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => {
                        if (!res.ok) throw new Error(`HTTP ${res.status}`);
                        return res.json();
                    })
                    .then(data => {
                        this.activeReminderModal = false;
                        this.isProcessingDismiss = false;
                        this.pollReminders();
                        Toastify({
                            text: "Reminder acknowledged.",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            style: { background: "linear-gradient(to right, #10B981, #059669)", borderRadius: "12px" }
                        }).showToast();
                    })
                    .catch(err => {
                        this.isProcessingDismiss = false;
                        console.error('Dismiss failed:', err);
                        Toastify({
                            text: "Failed to dismiss reminder. Please try again.",
                            duration: 4000,
                            gravity: "top",
                            position: "right",
                            style: { background: "linear-gradient(to right, #EF4444, #DC2626)", borderRadius: "12px" }
                        }).showToast();
                    });
                }
            };
        }

        // PWA Service Worker Registration
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js').then(function(registration) {
                    console.log('ServiceWorker registration successful with scope: ', registration.scope);
                    
                    // Force checking for updates on every page load
                    registration.update();
                }, function(err) {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });

            // Reload the page automatically when a new service worker takes control
            let refreshing = false;
            navigator.serviceWorker.addEventListener('controllerchange', function() {
                if (!refreshing) {
                    refreshing = true;
                    window.location.reload();
                }
            });
        }
    </script>
</body>
</html>
