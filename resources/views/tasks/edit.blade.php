<x-app-layout>

    <!-- Header block -->
    <div class="mb-8">
        <a href="{{ route('tasks.index') }}" class="text-xs text-blue-400 hover:text-blue-300 font-bold transition flex items-center gap-1.5 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Back to Task Board
        </a>
        <h1 class="text-3xl font-extrabold tracking-tight text-white Outfit">Edit Task Details</h1>
        <p class="text-slate-400 mt-1 text-sm">Modify scheduling parameters, snooze reminders, or adjust repeat timelines.</p>
    </div>

    <!-- Main Edit Form Grid -->
    <div class="max-w-4xl glass-card p-6 md:p-8" x-data="taskForm()">
        <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-6 m-0">
            @csrf
            @method('PUT')

            <!-- Section 1: Core Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="md:col-span-2 flex flex-col">
                    <label for="title" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Task Title <span class="text-rose-500">*</span></label>
                    <input type="text" id="title" name="title" required value="{{ old('title', $task->title) }}" placeholder="e.g., Run security vulnerability compliance audit" class="glass-input @error('title') border-rose-500 @enderror">
                    @error('title')
                        <span class="text-xs text-rose-400 mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2 flex flex-col">
                    <label for="description" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Detailed Description</label>
                    <textarea id="description" name="description" rows="4" placeholder="Outline specific task components, notes or helpful links..." class="glass-input">{{ old('description', $task->description) }}</textarea>
                </div>
            </div>

            <hr class="border-slate-800">

            <!-- Section 2: Metadata and Schedules -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Category Select -->
                <div class="flex flex-col">
                    <label for="category_id" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Organize Category</label>
                    <select id="category_id" name="category_id" class="glass-input">
                        <option value="">No Category Assigned</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $task->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Color Swatch -->
                <div class="flex flex-col">
                    <label class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Task Banner Color</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="color" x-model="selectedColor" class="h-10 w-12 rounded-lg bg-slate-900 border border-slate-700/50 cursor-pointer p-0.5">
                        <div class="grid grid-cols-5 gap-1.5">
                            <template x-for="c in swatches" :key="c">
                                <button type="button" @click="selectedColor = c" :style="'background-color: ' + c" class="h-6 w-6 rounded-full border border-slate-950 hover:scale-110 active:scale-95 transition"></button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Priority -->
                <div class="flex flex-col">
                    <label for="priority" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Priority Level</label>
                    <select id="priority" name="priority" class="glass-input">
                        <option value="low" {{ old('priority', $task->priority) === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority', $task->priority) === 'high' ? 'selected' : '' }}>High</option>
                        <option value="critical" {{ old('priority', $task->priority) === 'critical' ? 'selected' : '' }}>Critical</option>
                    </select>
                </div>

                <!-- Status -->
                <div class="flex flex-col">
                    <label for="status" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Task Status</label>
                    <select id="status" name="status" class="glass-input">
                        <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>Pending / Backlog</option>
                        <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status', $task->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <!-- Due Date (Flatpickr) -->
                <div class="flex flex-col">
                    <label for="due_date" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Target Due Date</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-regular fa-calendar"></i>
                        </span>
                        <input type="text" id="due_date" name="due_date" value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}" placeholder="Select due date..." class="w-full pl-10 glass-input">
                    </div>
                </div>

                <!-- Due Time (Flatpickr) -->
                <div class="flex flex-col">
                    <label for="due_time" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Target Due Time</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-regular fa-clock"></i>
                        </span>
                        <input type="text" id="due_time" name="due_time" value="{{ old('due_time', $task->due_time) }}" placeholder="Select target time..." class="w-full pl-10 glass-input">
                    </div>
                </div>

                <!-- Reminder Dispatch Date/Time -->
                <div class="flex flex-col">
                    <label for="reminder_at" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Set Dispatch Reminder</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-regular fa-bell"></i>
                        </span>
                        <input type="text" id="reminder_at" name="reminder_at" value="{{ old('reminder_at', $task->reminder_at ? $task->reminder_at->format('Y-m-d H:i:s') : '') }}" placeholder="Choose alert time..." class="w-full pl-10 glass-input">
                    </div>
                </div>

                <!-- Tags Input -->
                <div class="flex flex-col">
                    <label for="tags" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Tags / Labels</label>
                    <input type="text" id="tags" name="tags" value="{{ old('tags', $task->tags ? implode(', ', $task->tags) : '') }}" placeholder="Comma separated: marketing, backend, critical" class="glass-input">
                </div>
            </div>

            <hr class="border-slate-800">

            <!-- Section 3: Recurrence Controls -->
            <div class="p-5 rounded-2xl bg-slate-900/40 border border-slate-800">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-arrows-spin text-blue-500 text-lg"></i>
                        <div>
                            <h4 class="font-bold text-white text-sm">Recurrence Scheduler</h4>
                            <p class="text-[11px] text-slate-400">Automatically recreate this task upon completion.</p>
                        </div>
                    </div>
                    <!-- Switch check -->
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_recurring" value="1" x-model="isRecurring" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-slate-400 after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 peer-checked:after:bg-white"></div>
                    </label>
                </div>

                <!-- Dynamic Recurring Options -->
                <div x-show="isRecurring" class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 pt-4 border-t border-slate-800/60" x-cloak style="display: none;">
                    <div>
                        <label class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5 block">Frequency Interval</label>
                        <select name="recurrence_pattern[frequency]" class="glass-input w-full py-2 text-xs">
                            <option value="daily" {{ ($task->recurrence_pattern['frequency'] ?? '') === 'daily' ? 'selected' : '' }}>Daily</option>
                            <option value="weekly" {{ ($task->recurrence_pattern['frequency'] ?? 'weekly') === 'weekly' ? 'selected' : '' }}>Weekly</option>
                            <option value="monthly" {{ ($task->recurrence_pattern['frequency'] ?? '') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5 block">Repeat Interval</label>
                        <select name="recurrence_pattern[interval]" class="glass-input w-full py-2 text-xs">
                            <option value="1" {{ ($task->recurrence_pattern['interval'] ?? '1') == '1' ? 'selected' : '' }}>Every 1 Period</option>
                            <option value="2" {{ ($task->recurrence_pattern['interval'] ?? '') == '2' ? 'selected' : '' }}>Every 2 Periods</option>
                            <option value="3" {{ ($task->recurrence_pattern['interval'] ?? '') == '3' ? 'selected' : '' }}>Every 3 Periods</option>
                            <option value="4" {{ ($task->recurrence_pattern['interval'] ?? '') == '4' ? 'selected' : '' }}>Every 4 Periods</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('tasks.index') }}" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl transition text-sm border border-slate-700/50">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm shadow-lg shadow-blue-500/20">
                    Update Task Details
                </button>
            </div>

        </form>
    </div>

    <!-- Alpine dynamic form logic -->
    <script>
        function taskForm() {
            return {
                isRecurring: {{ $task->is_recurring ? 'true' : 'false' }},
                selectedColor: '{{ $task->color ?? "#3B82F6" }}',
                swatches: [
                    '#3B82F6', // Blue
                    '#10B981', // Emerald
                    '#F59E0B', // Amber
                    '#EF4444', // Rose
                    '#8B5CF6', // Purple
                ],
                init() {
                    flatpickr('#due_date', {
                        dateFormat: 'Y-m-d',
                        theme: 'dark'
                    });
                    flatpickr('#due_time', {
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: 'H:i:s',
                        time_24hr: true,
                        theme: 'dark'
                    });
                    flatpickr('#reminder_at', {
                        enableTime: true,
                        dateFormat: 'Y-m-d H:i:s',
                        theme: 'dark'
                    });
                }
            };
        }
    </script>

</x-app-layout>
