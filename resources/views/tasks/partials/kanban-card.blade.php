<div class="kanban-card" data-id="{{ $task->id }}">
    <div class="flex items-start justify-between gap-2 mb-2">
        <h4 class="font-bold text-slate-100 text-sm hover:text-blue-400 transition leading-tight line-clamp-2">
            <a href="{{ route('tasks.show', $task->id) }}">{{ $task->title }}</a>
        </h4>
        <span class="w-2.5 h-2.5 rounded-full flex-shrink-0 mt-1" style="background-color: {{ $task->color ?? '#3B82F6' }}" title="Color Category"></span>
    </div>

    @if($task->description)
        <p class="text-xs text-slate-400 line-clamp-2 mb-3 leading-normal">{{ $task->description }}</p>
    @endif

    <div class="flex items-center gap-2 mt-2 flex-wrap mb-3">
        <!-- Priority badge -->
        <span class="text-[9px] font-bold uppercase px-2 py-0.5 rounded border priority-{{ $task->priority }}">
            {{ $task->priority }}
        </span>

        <!-- Category label -->
        @if($task->category)
            <span class="text-[9px] font-semibold px-2 py-0.5 rounded border flex items-center gap-1" style="background-color: {{ $task->category->color }}15; color: {{ $task->category->color }}; border-color: {{ $task->category->color }}30">
                <i class="{{ $task->category->icon }} text-[9px]"></i>
                {{ $task->category->name }}
            </span>
        @endif

        <!-- Recurring task status -->
        @if($task->is_recurring)
            <span class="text-[9px] bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-1.5 py-0.5 rounded-md flex items-center gap-1" title="Recurring Task">
                <i class="fa-solid fa-arrows-spin text-[8px]"></i>
            </span>
        @endif
    </div>

    <div class="flex items-center justify-between border-t border-slate-700/50 pt-2 text-[10px] text-slate-400">
        <div class="flex items-center gap-1">
            @if($task->due_date)
                <i class="fa-regular fa-calendar-check text-blue-400"></i>
                <span class="{{ $task->isOverdue() ? 'text-rose-400 animate-pulse' : 'text-slate-300' }}">
                    {{ $task->due_date->format('M d') }}
                    @if($task->due_time)
                        at {{ \Carbon\Carbon::parse($task->due_time)->format('h:i A') }}
                    @endif
                </span>
            @else
                <span class="text-slate-600">No deadline</span>
            @endif
        </div>

        <div class="flex items-center gap-1.5">
            <a href="{{ route('tasks.show', $task->id) }}" class="p-1 hover:text-white transition" title="View Details">
                <i class="fa-regular fa-eye"></i>
            </a>
            <a href="{{ route('tasks.edit', $task->id) }}" class="p-1 hover:text-white transition" title="Edit">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
        </div>
    </div>
</div>
