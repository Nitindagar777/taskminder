<x-app-layout>

    <!-- Header Block -->
    <div class="mb-8">
        <a href="{{ route('tasks.index') }}" class="text-xs text-blue-400 hover:text-blue-300 font-bold transition flex items-center gap-1.5 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Back to Task Board
        </a>
        <h1 class="text-3xl font-extrabold tracking-tight text-white Outfit">Trash Bin</h1>
        <p class="text-slate-400 mt-1 text-sm">Recover soft-deleted items or purge items from the database permanently.</p>
    </div>

    <!-- Trash Table Card -->
    <div class="glass-card overflow-hidden">
        @if($tasks->isEmpty())
            <div class="text-center py-12 text-slate-500 bg-slate-900/10 border border-slate-800/40 rounded-2xl">
                <i class="fa-regular fa-trash-can text-4xl mb-3 text-slate-700 block"></i>
                <p class="text-sm">Your Trash Bin is clean. No deleted items found!</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-800 text-left">
                    <thead class="bg-slate-900/50">
                        <tr>
                            <th scope="col" class="py-4 px-6 text-xs font-bold uppercase tracking-wider text-slate-400">Task Title</th>
                            <th scope="col" class="py-4 px-3 text-xs font-bold uppercase tracking-wider text-slate-400 w-32">Priority</th>
                            <th scope="col" class="py-4 px-3 text-xs font-bold uppercase tracking-wider text-slate-400 w-44">Deleted At</th>
                            <th scope="col" class="py-4 px-6 text-xs font-bold uppercase tracking-wider text-slate-400 w-48 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($tasks as $task)
                            <tr class="hover:bg-slate-900/35 transition duration-150">
                                <td class="py-4 px-6">
                                    <div class="flex items-start gap-3">
                                        <span class="w-1 h-8 rounded-full flex-shrink-0 mt-0.5" style="background-color: {{ $task->color ?? '#64748B' }}"></span>
                                        <div>
                                            <div class="font-bold text-slate-100 text-sm sm:text-base leading-tight">{{ $task->title }}</div>
                                            <p class="text-xs text-slate-400 line-clamp-1 mt-1">{{ $task->description ?? 'No description.' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-3">
                                    <span class="text-xs font-semibold uppercase px-2.5 py-1 rounded-full priority-{{ $task->priority }}">
                                        {{ $task->priority }}
                                    </span>
                                </td>
                                <td class="py-4 px-3 text-sm text-slate-400">
                                    {{ $task->deleted_at->format('M d, Y') }}
                                    <div class="text-xs mt-0.5 text-slate-500">{{ $task->deleted_at->diffForHumans() }}</div>
                                </td>
                                <td class="py-4 px-6 text-right text-sm font-medium flex justify-end gap-2 items-center">
                                    <!-- Restore Action -->
                                    <form method="POST" action="{{ route('tasks.restore', $task->id) }}" class="inline-block m-0">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-600/10 hover:bg-emerald-600/20 text-emerald-400 border border-emerald-500/20 text-xs font-bold rounded-xl transition flex items-center gap-1">
                                            <i class="fa-solid fa-arrow-rotate-left"></i> Restore
                                        </button>
                                    </form>

                                    <!-- Force Delete Action -->
                                    <form method="POST" action="{{ route('tasks.force-delete', $task->id) }}" class="inline-block m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-rose-600/10 hover:bg-rose-600/20 text-rose-400 border border-rose-500/20 text-xs font-bold rounded-xl transition flex items-center gap-1" onclick="return confirm('Purge task forever? This cannot be undone.')">
                                            <i class="fa-regular fa-trash-can"></i> Purge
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

</x-app-layout>
