<x-app-layout>

    <!-- Header Block -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-white Outfit">Task Board</h1>
            <p class="text-slate-400 mt-1 text-sm">Organize, filter, track progress, and coordinate schedule.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('tasks.create') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm flex items-center gap-2 shadow-lg shadow-blue-500/20">
                <i class="fa-solid fa-plus text-xs"></i>
                New Task
            </a>
        </div>
    </div>

    <!-- Active View Selector & Filters Header -->
    <div class="glass-card p-5 mb-8">
        <form method="GET" action="{{ route('tasks.index') }}" class="m-0 space-y-4">
            <!-- Top Controls: Search and View Tabs -->
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                
                <!-- View Tabs Switcher -->
                <div class="flex bg-slate-950 p-1.5 rounded-xl border border-slate-800 self-start">
                    <button type="submit" name="view" value="list" class="px-4 py-2 text-xs font-semibold rounded-lg transition-all {{ $view === 'list' ? 'bg-blue-600 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}">
                        <i class="fa-solid fa-list mr-1"></i> List View
                    </button>
                    <button type="submit" name="view" value="kanban" class="px-4 py-2 text-xs font-semibold rounded-lg transition-all {{ $view === 'kanban' ? 'bg-blue-600 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}">
                        <i class="fa-solid fa-table-columns mr-1"></i> Kanban Board
                    </button>
                    <button type="submit" name="view" value="calendar" class="px-4 py-2 text-xs font-semibold rounded-lg transition-all {{ $view === 'calendar' ? 'bg-blue-600 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}">
                        <i class="fa-regular fa-calendar-days mr-1"></i> Calendar Grid
                    </button>
                </div>

                <!-- Search Input -->
                <div class="relative flex-1 max-w-md">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, tags or description..." class="w-full pl-10 glass-input text-sm">
                </div>
            </div>

            <!-- Filters Grid (Only show filters if not calendar view or keep it for filtering) -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <!-- Status -->
                <div class="flex flex-col">
                    <label class="text-[10px] uppercase font-bold text-slate-500 mb-1">Status</label>
                    <select name="status" class="glass-input py-2 text-xs">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <!-- Priority -->
                <div class="flex flex-col">
                    <label class="text-[10px] uppercase font-bold text-slate-500 mb-1">Priority</label>
                    <select name="priority" class="glass-input py-2 text-xs">
                        <option value="">All Priorities</option>
                        <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                        <option value="critical" {{ request('priority') === 'critical' ? 'selected' : '' }}>Critical</option>
                    </select>
                </div>

                <!-- Category -->
                <div class="flex flex-col">
                    <label class="text-[10px] uppercase font-bold text-slate-500 mb-1">Category</label>
                    <select name="category_id" class="glass-input py-2 text-xs">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Start Date -->
                <div class="flex flex-col">
                    <label class="text-[10px] uppercase font-bold text-slate-500 mb-1">Due From</label>
                    <input type="text" name="start_date" id="start_date_picker" value="{{ request('start_date') }}" class="glass-input py-2 text-xs" placeholder="YYYY-MM-DD">
                </div>

                <!-- End Date -->
                <div class="flex flex-col">
                    <label class="text-[10px] uppercase font-bold text-slate-500 mb-1">Due To</label>
                    <input type="text" name="end_date" id="end_date_picker" value="{{ request('end_date') }}" class="glass-input py-2 text-xs" placeholder="YYYY-MM-DD">
                </div>

                <!-- Tags Filter -->
                <div class="flex flex-col">
                    <label class="text-[10px] uppercase font-bold text-slate-500 mb-1">Tags</label>
                    <input type="text" name="tags" value="{{ request('tags') }}" placeholder="Tag1, Tag2" class="glass-input py-2 text-xs">
                </div>
            </div>

            <!-- Row 3: Submit Buttons -->
            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('tasks.index', ['view' => $view]) }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl text-xs transition border border-slate-700/50">
                    Clear Filters
                </a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl text-xs transition shadow-md shadow-blue-600/10">
                    Apply Filter Parameters
                </button>
            </div>
        </form>
    </div>

    <!-- MAIN VIEW RENDERS -->

    @if($view === 'list')
        
        <!-- BULK OPERATIONS PANEL -->
        <form method="POST" action="{{ route('tasks.bulk') }}" class="m-0" id="bulkForm">
            @csrf
            <div class="mb-4 p-3 bg-slate-900/60 border border-slate-800 rounded-xl flex items-center justify-between gap-4 hidden" id="bulkActionPanel">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-blue-400 font-semibold px-2 py-0.5 rounded bg-blue-500/10 border border-blue-500/20" id="selectedCountText">0 selected</span>
                </div>
                <div class="flex items-center gap-2">
                    <select name="bulk_action" id="bulkActionSelect" class="glass-input py-1 px-3 text-xs" required>
                        <option value="">Choose Bulk Action...</option>
                        <option value="complete">Mark Completed</option>
                        <option value="delete">Move to Trash</option>
                        <option value="category">Change Category</option>
                    </select>

                    <select name="bulk_category_id" id="bulkCategorySelect" class="glass-input py-1 px-3 text-xs hidden">
                        <option value="">Select Category...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-xl transition">
                        Run Action
                    </button>
                </div>
            </div>

            <!-- List View Table Grid -->
            <div class="glass-card overflow-hidden">
                @if($tasks->isEmpty())
                    <div class="text-center py-12 text-slate-500 bg-slate-900/10 border border-slate-800/40 rounded-2xl">
                        <i class="fa-regular fa-folder-open text-4xl mb-3 text-slate-700 block"></i>
                        <p class="text-sm">No tasks found matching your active filter credentials.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-800 text-left">
                            <thead class="bg-slate-900/50">
                                <tr>
                                    <th scope="col" class="w-12 py-4 px-6">
                                        <input type="checkbox" id="selectAllCheckbox" class="rounded border-slate-700 bg-slate-950 text-blue-600 focus:ring-blue-500/30">
                                    </th>
                                    <th scope="col" class="py-4 px-3 text-xs font-bold uppercase tracking-wider text-slate-400">Task Detail</th>
                                    <th scope="col" class="py-4 px-3 text-xs font-bold uppercase tracking-wider text-slate-400 w-32">Status</th>
                                    <th scope="col" class="py-4 px-3 text-xs font-bold uppercase tracking-wider text-slate-400 w-32">Priority</th>
                                    <th scope="col" class="py-4 px-3 text-xs font-bold uppercase tracking-wider text-slate-400 w-44">Due Date</th>
                                    <th scope="col" class="py-4 px-6 text-xs font-bold uppercase tracking-wider text-slate-400 w-48 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/60 bg-transparent">
                                @foreach($tasks as $task)
                                    <tr class="hover:bg-slate-900/35 transition duration-150">
                                        <td class="py-4 px-6">
                                            <input type="checkbox" name="ids[]" value="{{ $task->id }}" class="task-checkbox rounded border-slate-700 bg-slate-950 text-blue-600 focus:ring-blue-500/30">
                                        </td>
                                        <td class="py-4 px-3">
                                            <div class="flex items-start gap-3">
                                                <!-- Side color block -->
                                                <span class="w-1 h-8 rounded-full flex-shrink-0 mt-0.5" style="background-color: {{ $task->color ?? '#3B82F6' }}"></span>
                                                
                                                <div>
                                                    <a href="{{ route('tasks.show', $task->id) }}" class="font-bold text-slate-100 hover:text-blue-400 transition text-sm sm:text-base leading-tight block">
                                                        {{ $task->title }}
                                                    </a>
                                                    <p class="text-xs text-slate-400 line-clamp-1 mt-1">{{ $task->description ?? 'No description.' }}</p>
                                                    <div class="flex items-center gap-2 mt-2 flex-wrap">
                                                        <!-- Category -->
                                                        @if($task->category)
                                                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md border flex items-center gap-1" style="background-color: {{ $task->category->color }}15; color: {{ $task->category->color }}; border-color: {{ $task->category->color }}30">
                                                                <i class="{{ $task->category->icon }} text-[9px]"></i>
                                                                {{ $task->category->name }}
                                                            </span>
                                                        @endif

                                                        <!-- Recurring -->
                                                        @if($task->is_recurring)
                                                            <span class="text-[10px] bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-2 py-0.5 rounded-md flex items-center gap-1" title="Recurring Task">
                                                                <i class="fa-solid fa-arrows-spin text-[9px]"></i>
                                                                Recurring
                                                            </span>
                                                        @endif

                                                        <!-- Shared -->
                                                        @if($task->share_token)
                                                            <span class="text-[10px] bg-violet-500/10 text-violet-400 border border-violet-500/20 px-2 py-0.5 rounded-md flex items-center gap-1" title="Shared Task">
                                                                <i class="fa-solid fa-share-nodes text-[9px]"></i>
                                                                Shared Link
                                                            </span>
                                                        @endif

                                                        <!-- Tags -->
                                                        @if($task->tags && is_array($task->tags))
                                                            @foreach($task->tags as $t)
                                                                <span class="text-[9px] bg-slate-800 text-slate-300 px-1.5 py-0.5 rounded">#{{ $t }}</span>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-3">
                                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full border 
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
                                        </td>
                                        <td class="py-4 px-3">
                                            <span class="text-xs font-semibold uppercase px-2.5 py-1 rounded-full priority-{{ $task->priority }}">
                                                {{ $task->priority }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-3 text-sm">
                                            @if($task->due_date)
                                                <div class="font-medium text-slate-200">
                                                    {{ $task->due_date->format('M d, Y') }}
                                                </div>
                                                @if($task->due_time)
                                                    <div class="text-xs text-slate-400 mt-0.5">
                                                        <i class="fa-regular fa-clock mr-1"></i>
                                                        {{ \Carbon\Carbon::parse($task->due_time)->format('h:i A') }}
                                                    </div>
                                                @endif
                                            @else
                                                <span class="text-slate-500">No deadline</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6 text-right text-sm font-medium space-x-1.5 flex justify-end items-center h-full">
                                            <a href="{{ route('tasks.show', $task->id) }}" class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition" title="View details">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>
                                            <a href="{{ route('tasks.edit', $task->id) }}" class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition" title="Edit task">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <form method="POST" action="{{ route('tasks.duplicate', $task->id) }}" class="inline-block m-0">
                                                @csrf
                                                <button type="submit" class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition" title="Duplicate Task">
                                                    <i class="fa-regular fa-copy"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" class="inline-block m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-rose-950/20 rounded-xl transition" title="Move to Trash" onclick="return confirm('Move this task to trash?')">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Paginate links -->
            @if($tasks instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="mt-6">
                    {{ $tasks->links() }}
                </div>
            @endif
        </form>

    @elseif($view === 'kanban')
        
        <!-- Kanban Board view grids -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Pending -->
            <div>
                <div class="flex items-center justify-between mb-3 px-2">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-amber-400 flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        Pending
                    </h3>
                    <span class="text-xs text-slate-500 font-bold" x-text="'{{ count($kanbanTasks['pending']) }}'">0</span>
                </div>
                <div id="column-pending" data-status="pending" class="kanban-column">
                    @foreach($kanbanTasks['pending'] as $task)
                        @include('tasks.partials.kanban-card', ['task' => $task])
                    @endforeach
                </div>
            </div>

            <!-- In Progress -->
            <div>
                <div class="flex items-center justify-between mb-3 px-2">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-blue-400 flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-blue-400"></span>
                        In Progress
                    </h3>
                    <span class="text-xs text-slate-500 font-bold" x-text="'{{ count($kanbanTasks['in_progress']) }}'">0</span>
                </div>
                <div id="column-in-progress" data-status="in_progress" class="kanban-column">
                    @foreach($kanbanTasks['in_progress'] as $task)
                        @include('tasks.partials.kanban-card', ['task' => $task])
                    @endforeach
                </div>
            </div>

            <!-- Completed -->
            <div>
                <div class="flex items-center justify-between mb-3 px-2">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-emerald-400 flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Completed
                    </h3>
                    <span class="text-xs text-slate-500 font-bold" x-text="'{{ count($kanbanTasks['completed']) }}'">0</span>
                </div>
                <div id="column-completed" data-status="completed" class="kanban-column">
                    @foreach($kanbanTasks['completed'] as $task)
                        @include('tasks.partials.kanban-card', ['task' => $task])
                    @endforeach
                </div>
            </div>

            <!-- Cancelled -->
            <div>
                <div class="flex items-center justify-between mb-3 px-2">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                        Cancelled
                    </h3>
                    <span class="text-xs text-slate-500 font-bold" x-text="'{{ count($kanbanTasks['cancelled']) }}'">0</span>
                </div>
                <div id="column-cancelled" data-status="cancelled" class="kanban-column">
                    @foreach($kanbanTasks['cancelled'] as $task)
                        @include('tasks.partials.kanban-card', ['task' => $task])
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sortable JS logic -->
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const columns = ['column-pending', 'column-in-progress', 'column-completed', 'column-cancelled'];
                
                columns.forEach(colId => {
                    const el = document.getElementById(colId);
                    new Sortable(el, {
                        group: 'kanban',
                        animation: 150,
                        ghostClass: 'opacity-40',
                        onEnd: function (evt) {
                            const taskId = evt.item.getAttribute('data-id');
                            const targetStatus = evt.to.getAttribute('data-status');
                            
                            // Trigger Axios post reorder status update
                            axios.post('{{ route("tasks.reorder") }}', {
                                id: taskId,
                                status: targetStatus
                            })
                            .then(res => {
                                Toastify({
                                    text: res.data.message || "Task reordered successfully!",
                                    duration: 3000,
                                    gravity: "top",
                                    position: "right",
                                    style: { background: "#3B82F6" }
                                }).showToast();
                            })
                            .catch(err => {
                                Toastify({
                                    text: "Error reordering status coordinates.",
                                    duration: 4000,
                                    style: { background: "#EF4444" }
                                }).showToast();
                            });
                        }
                    });
                });
            });
        </script>

    @elseif($view === 'calendar')
        
        <!-- Calendar Grid view -->
        <div class="glass-card p-6">
            <div id="calendar" class="w-full min-h-[600px] text-slate-200"></div>
        </div>

        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const calendarEl = document.getElementById('calendar');
                const calendar = new FullCalendar.Calendar(calendarEl, {
                    themeSystem: 'standard',
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    events: {!! json_encode($calendarEvents ?? []) !!},
                    eventClick: function(info) {
                        if (info.event.url) {
                            info.jsEvent.preventDefault();
                            window.location.href = info.event.url;
                        }
                    },
                    eventTimeFormat: {
                        hour: 'numeric',
                        minute: '2-digit',
                        meridiem: 'short'
                    }
                });
                calendar.render();
            });
        </script>

    @endif

    <!-- Flatpickr Setup scripts -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            flatpickr('#start_date_picker', {
                dateFormat: 'Y-m-d',
                theme: 'dark'
            });
            flatpickr('#end_date_picker', {
                dateFormat: 'Y-m-d',
                theme: 'dark'
            });

            // Handle bulk operations selects
            const checkboxes = document.querySelectorAll('.task-checkbox');
            const selectAll = document.getElementById('selectAllCheckbox');
            const bulkPanel = document.getElementById('bulkActionPanel');
            const selectedText = document.getElementById('selectedCountText');
            const bulkAction = document.getElementById('bulkActionSelect');
            const bulkCategory = document.getElementById('bulkCategorySelect');

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    checkboxes.forEach(cb => cb.checked = selectAll.checked);
                    toggleBulkPanel();
                });
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', toggleBulkPanel);
            });

            function toggleBulkPanel() {
                const checked = document.querySelectorAll('.task-checkbox:checked');
                if (checked.length > 0) {
                    bulkPanel.classList.remove('hidden');
                    selectedText.innerText = `${checked.length} selected`;
                } else {
                    bulkPanel.classList.add('hidden');
                }
            }

            if (bulkAction) {
                bulkAction.addEventListener('change', function() {
                    if (bulkAction.value === 'category') {
                        bulkCategory.classList.remove('hidden');
                        bulkCategory.required = true;
                    } else {
                        bulkCategory.classList.add('hidden');
                        bulkCategory.required = false;
                    }
                });
            }
        });
    </script>

</x-app-layout>
