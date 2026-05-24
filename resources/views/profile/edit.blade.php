<x-app-layout>

    <!-- Header Block -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-white Outfit">Application Settings</h1>
        <p class="text-slate-400 mt-1 text-sm">Configure personal profile preferences, notification intervals, system theme, and import task files.</p>
    </div>

    <!-- MAIN TWO-COLUMN SPLIT GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="settingsPage()">
        
        <!-- Left 2-Columns: General, Preferences & Import -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- General Info & Custom Preferences Form -->
            <div class="glass-card p-6 md:p-8">
                <h3 class="text-lg font-bold Outfit text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-user-gear text-blue-500"></i>
                    Profile & Preferences
                </h3>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6 m-0">
                    @csrf
                    @method('patch')

                    <!-- Avatar Upload & Identity -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-slate-800/60">
                        <div class="relative group">
                            <img class="h-20 w-20 rounded-2xl object-cover ring-4 ring-blue-500/20" src="{{ $user->avatar_url }}" alt="Current Avatar">
                            <label for="avatar_file" class="absolute inset-0 bg-slate-950/70 rounded-2xl flex items-center justify-center text-[10px] font-bold text-white opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                Upload
                            </label>
                            <input type="file" id="avatar_file" name="avatar" class="hidden" @change="previewAvatar">
                        </div>
                        <div class="flex-1 text-center sm:text-left">
                            <h4 class="font-bold text-white text-base">{{ $user->name }}</h4>
                            <p class="text-slate-400 text-xs mt-0.5">{{ $user->email }}</p>
                            <span class="text-[10px] text-slate-500 mt-2 block">Maximum size 2MB (JPG, PNG, GIF)</span>
                        </div>
                    </div>

                    <!-- Row 1: Name and Email -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="flex flex-col">
                            <label for="name" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Display Name</label>
                            <input type="text" id="name" name="name" required value="{{ old('name', $user->name) }}" class="glass-input text-sm">
                        </div>

                        <div class="flex flex-col">
                            <label for="email" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Email Address</label>
                            <input type="email" id="email" name="email" required value="{{ old('email', $user->email) }}" class="glass-input text-sm">
                        </div>
                    </div>

                    <!-- Row 2: Timezones & Theme Selector -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Grouped Timezone Select -->
                        <div class="flex flex-col">
                            <label for="timezone" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Your Local Timezone</label>
                            <select id="timezone" name="timezone" class="glass-input text-sm">
                                @foreach($timezones as $region => $zones)
                                    <optgroup label="{{ $region }}" class="bg-slate-900 text-slate-300">
                                        @foreach($zones as $value => $label)
                                            <option value="{{ $value }}" {{ old('timezone', $user->timezone) === $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <!-- System Theme -->
                        <div class="flex flex-col">
                            <label for="theme" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Interface Theme</label>
                            <select id="theme" name="theme" class="glass-input text-sm">
                                <option value="dark" {{ old('theme', $user->notification_preferences['theme'] ?? 'dark') === 'dark' ? 'selected' : '' }}>Premium Dark Mode</option>
                                <option value="light" {{ old('theme', $user->notification_preferences['theme'] ?? '') === 'light' ? 'selected' : '' }}>Classic Light Mode</option>
                                <option value="system" {{ old('theme', $user->notification_preferences['theme'] ?? '') === 'system' ? 'selected' : '' }}>Follow System</option>
                            </select>
                        </div>
                    </div>

                    <hr class="border-slate-800">

                    <!-- Section: Notification Channels Preferences (JSON) -->
                    <div>
                        <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-4">Notification Dispatch Configurations</h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <!-- Email Notifications toggle -->
                            <div class="flex items-center justify-between p-4 bg-slate-950/40 border border-slate-800/60 rounded-xl">
                                <div class="flex items-center gap-2.5">
                                    <i class="fa-regular fa-envelope text-blue-400 text-lg"></i>
                                    <div>
                                        <div class="text-xs font-bold text-slate-200">Email Alarms</div>
                                        <div class="text-[10px] text-slate-500 mt-0.5">Receive reminders in inbox.</div>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="email_enabled" value="1" {{ old('email_enabled', $user->notification_preferences['email'] ?? true) ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-9 h-5 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-slate-400 after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600 peer-checked:after:bg-white"></div>
                                </label>
                            </div>

                            <!-- Browser Notifications toggle -->
                            <div class="flex items-center justify-between p-4 bg-slate-950/40 border border-slate-800/60 rounded-xl">
                                <div class="flex items-center gap-2.5">
                                    <i class="fa-regular fa-bell text-blue-400 text-lg"></i>
                                    <div>
                                        <div class="text-xs font-bold text-slate-200">Web Browser Alerts</div>
                                        <div class="text-[10px] text-slate-500 mt-0.5">Polled real-time banners.</div>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="browser_enabled" value="1" {{ old('browser_enabled', $user->notification_preferences['browser'] ?? true) ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-9 h-5 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-slate-400 after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600 peer-checked:after:bg-white"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Quiet Hours -->
                    <div class="p-4 bg-slate-950/40 border border-slate-800/60 rounded-xl">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-moon text-blue-400 text-lg"></i>
                                <div>
                                    <div class="text-xs font-bold text-slate-200">Quiet Hours Mode</div>
                                    <div class="text-[10px] text-slate-500 mt-0.5">Snooze alerts automatically during quiet times.</div>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="quiet_hours" value="1" x-model="quietHours" {{ old('quiet_hours', $user->notification_preferences['quiet_hours'] ?? false) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-9 h-5 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-slate-400 after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600 peer-checked:after:bg-white"></div>
                            </label>
                        </div>

                        <!-- Quiet hours time picker range -->
                        <div class="grid grid-cols-2 gap-4 mt-4 pt-4 border-t border-slate-800/50" x-show="quietHours" x-cloak style="display: none;">
                            <div>
                                <label class="text-[10px] uppercase font-bold text-slate-500 mb-1.5 block">Quiet Hours Start</label>
                                <input type="text" id="quiet_hours_start" name="quiet_hours_start" value="{{ old('quiet_hours_start', $user->notification_preferences['quiet_hours_start'] ?? '22:00') }}" class="glass-input text-xs w-full py-2">
                            </div>
                            <div>
                                <label class="text-[10px] uppercase font-bold text-slate-500 mb-1.5 block">Quiet Hours End</label>
                                <input type="text" id="quiet_hours_end" name="quiet_hours_end" value="{{ old('quiet_hours_end', $user->notification_preferences['quiet_hours_end'] ?? '07:00') }}" class="glass-input text-xs w-full py-2">
                            </div>
                        </div>
                    </div>

                    <!-- Save Profile Actions Button -->
                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm shadow-lg shadow-blue-500/20">
                            Save Preferences
                        </button>
                    </div>

                </form>
            </div>

            <!-- BONUS FEATURE: CSV IMPORT SHEET -->
            <div class="glass-card p-6 md:p-8">
                <h3 class="text-lg font-bold Outfit text-white mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-file-csv text-blue-500"></i>
                    Spreadsheet CSV Task Import
                </h3>
                <p class="text-xs text-slate-400 mb-6 leading-relaxed">Import tasks easily by uploading a standard comma-separated spreadsheet (.csv). Ensure headers match: <strong class="text-slate-300">title, description, priority, status, due_date, due_time, tags</strong>.</p>

                <form method="POST" action="{{ route('tasks.import') }}" enctype="multipart/form-data" class="m-0 flex flex-col sm:flex-row items-center gap-3">
                    @csrf
                    <input type="file" name="csv_file" required class="flex-1 text-slate-400 text-xs block w-full file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700 cursor-pointer">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-bold rounded-xl transition">
                        Import Tasks
                    </button>
                </form>
            </div>

        </div>

        <!-- Right 1-Column: Password security and account deletion details -->
        <div class="space-y-8">
            
            <!-- Security Form (Password update) -->
            <div class="glass-card p-6">
                <h3 class="text-lg font-bold Outfit text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-blue-500"></i>
                    Password Security
                </h3>

                <form method="post" action="{{ route('password.update') }}" class="space-y-4 m-0">
                    @csrf
                    @method('put')

                    <div class="flex flex-col">
                        <label for="current_password" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required class="glass-input text-xs">
                    </div>

                    <div class="flex flex-col">
                        <label for="password" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">New Password</label>
                        <input type="password" id="password" name="password" required class="glass-input text-xs">
                    </div>

                    <div class="flex flex-col">
                        <label for="password_confirmation" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required class="glass-input text-xs">
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700/50 text-xs font-bold rounded-xl transition">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- Danger Zone account deletion -->
            <div class="p-6 rounded-2xl bg-rose-950/10 border border-rose-500/20">
                <h3 class="text-sm font-bold uppercase tracking-wider text-rose-400 mb-3">Danger zone</h3>
                <p class="text-xs text-slate-400 mb-6 leading-relaxed">Once your account is deleted, all resources and tasks will be permanently purged from the system databases. Please download backups first.</p>
                
                <form method="post" action="{{ route('profile.destroy') }}" class="m-0">
                    @csrf
                    @method('delete')
                    
                    <div class="flex flex-col gap-3">
                        <input type="password" name="password" required placeholder="Enter password to confirm..." class="glass-input text-xs w-full">
                        <button type="submit" class="w-full py-2.5 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded-xl text-xs transition" onclick="return confirm('Confirm complete account deletion?')">
                            Permanently Delete Account
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

    <!-- Alpine settings helper -->
    <script>
        function settingsPage() {
            return {
                quietHours: {{ ($user->notification_preferences['quiet_hours'] ?? false) ? 'true' : 'false' }},
                
                init() {
                    flatpickr('#quiet_hours_start', {
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: 'H:i',
                        time_24hr: true,
                        theme: 'dark'
                    });
                    flatpickr('#quiet_hours_end', {
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: 'H:i',
                        time_24hr: true,
                        theme: 'dark'
                    });
                },

                previewAvatar(event) {
                    const reader = new FileReader();
                    reader.onload = function() {
                        const img = event.target.closest('form').querySelector('img');
                        img.src = reader.result;
                    };
                    reader.readAsDataURL(event.target.files[0]);
                }
            };
        }
    </script>

</x-app-layout>
