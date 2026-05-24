<x-app-layout>

    <!-- Header navigation controls -->
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('tasks.index') }}" class="text-xs text-blue-400 hover:text-blue-300 font-bold transition flex items-center gap-1.5 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Back to Task Board
            </a>
            <h1 class="text-3xl font-extrabold tracking-tight text-white Outfit">Task details</h1>
        </div>
        
        <!-- Quick Actions Panel -->
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('tasks.export-pdf', $task->id) }}" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-slate-300 text-xs font-bold rounded-xl border border-slate-800 transition flex items-center gap-1.5">
                <i class="fa-regular fa-file-pdf text-rose-500"></i> Export PDF
            </a>
            <button @click="openShareModal()" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-slate-300 text-xs font-bold rounded-xl border border-slate-800 transition flex items-center gap-1.5">
                <i class="fa-solid fa-share-nodes text-blue-400"></i> Share Task
            </button>
            <form method="POST" action="{{ route('tasks.duplicate', $task->id) }}" class="m-0">
                @csrf
                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-slate-300 text-xs font-bold rounded-xl border border-slate-800 transition flex items-center gap-1.5">
                    <i class="fa-regular fa-copy text-indigo-400"></i> Duplicate
                </button>
            </form>
            <a href="{{ route('tasks.edit', $task->id) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                <i class="fa-solid fa-pen-to-square"></i> Edit Task
            </a>
        </div>
    </div>

    <!-- MAIN SPLIT CONTENT GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="showPage()">
        
        <!-- Left 2-Columns: Main Task Details card -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Color Top Banner Card -->
            <div class="glass-card overflow-hidden">
                <!-- Color stripe banner -->
                <div class="h-4 w-full" style="background-color: {{ $task->color ?? '#3B82F6' }}"></div>
                
                <div class="p-6 md:p-8">
                    <!-- Title and Category -->
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <h2 class="text-2xl font-extrabold Outfit text-white leading-snug">{{ $task->title }}</h2>
                            <div class="flex items-center gap-2.5 mt-2 flex-wrap">
                                @if($task->category)
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-md border flex items-center gap-1" style="background-color: {{ $task->category->color }}15; color: {{ $task->category->color }}; border-color: {{ $task->category->color }}30">
                                        <i class="{{ $task->category->icon }} text-[10px]"></i>
                                        {{ $task->category->name }}
                                    </span>
                                @endif
                                <span class="text-xs font-semibold uppercase px-2.5 py-0.5 rounded-md priority-{{ $task->priority }}">
                                    {{ $task->priority }} priority
                                </span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border 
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
                    </div>

                    <!-- Description -->
                    <div class="text-slate-300 text-sm leading-relaxed mb-6 whitespace-pre-line border-t border-slate-800/60 pt-6">
                        {!! !empty($task->description) ? e($task->description) : '<span class="text-slate-500 italic">No description provided.</span>' !!}
                    </div>

                    <!-- Schedules indicators grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-800/60 pt-6 text-xs text-slate-400">
                        <div class="flex items-center gap-3 p-3 bg-slate-950/40 rounded-xl border border-slate-800/60">
                            <i class="fa-regular fa-calendar-check text-blue-500 text-lg"></i>
                            <div>
                                <div class="font-bold text-slate-300">Due Deadline</div>
                                <div class="mt-0.5">
                                    @if($task->due_date)
                                        {{ $task->due_date->format('M d, Y') }}
                                        @if($task->due_time)
                                            at {{ \Carbon\Carbon::parse($task->due_time)->format('h:i A') }}
                                        @endif
                                    @else
                                        Not scheduled
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-slate-950/40 rounded-xl border border-slate-800/60">
                            <i class="fa-regular fa-bell text-blue-500 text-lg"></i>
                            <div>
                                <div class="font-bold text-slate-300">Reminder Alarm</div>
                                <div class="mt-0.5">
                                    @if($task->reminder_at)
                                        {{ $task->reminder_at->format('M d, Y \a\t h:i A') }}
                                    @else
                                        No alert set
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-slate-950/40 rounded-xl border border-slate-800/60">
                            <i class="fa-solid fa-arrows-spin text-blue-500 text-lg"></i>
                            <div>
                                <div class="font-bold text-slate-300">Recurrence Pattern</div>
                                <div class="mt-0.5">
                                    @if($task->is_recurring && $task->recurrence_pattern)
                                        Repeat every {{ $task->recurrence_pattern['interval'] ?? 1 }} {{ $task->recurrence_pattern['frequency'] ?? 'weekly' }}
                                    @else
                                        Single One-off Task
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-slate-950/40 rounded-xl border border-slate-800/60">
                            <i class="fa-solid fa-tags text-blue-500 text-lg"></i>
                            <div>
                                <div class="font-bold text-slate-300">Tags / Labels</div>
                                <div class="mt-1 flex flex-wrap gap-1">
                                    @if($task->tags && is_array($task->tags))
                                        @foreach($task->tags as $t)
                                            <span class="bg-slate-800 text-[10px] text-slate-300 px-1.5 py-0.5 rounded">#{{ $t }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-slate-500 italic">None</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Share info panel (If shared) -->
                    @if($task->share_token)
                        <div class="mt-6 p-4 bg-violet-600/10 border border-violet-500/20 rounded-2xl flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-share-nodes text-violet-400 text-lg"></i>
                                <div>
                                    <div class="text-xs font-bold text-slate-200">Task Sharing Active</div>
                                    <div class="text-[10px] text-slate-400">Expires: {{ $task->share_expires_at ? $task->share_expires_at->diffForHumans() : 'Never' }}</div>
                                </div>
                            </div>
                            <button @click="copyShareLink('{{ url('/tasks/share/' . $task->share_token) }}')" class="px-3 py-1 bg-violet-600 hover:bg-violet-500 text-white font-bold rounded-lg text-xs transition">
                                Copy Link
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- TASK NOTES & AJAY COMMENTS BOX -->
            <div class="glass-card p-6">
                <h3 class="text-xl font-bold tracking-tight text-white flex items-center gap-2 mb-6">
                    <i class="fa-regular fa-comments text-blue-500"></i>
                    Task Notes & Updates
                </h3>

                <!-- Add Note Form -->
                <form @submit.prevent="addNote()" class="mb-6 m-0">
                    <div class="flex gap-2">
                        <input type="text" x-model="newNoteContent" placeholder="Write a status update or add a note..." required class="flex-1 glass-input text-sm">
                        <button type="submit" class="px-5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm flex items-center justify-center">
                            Add Note
                        </button>
                    </div>
                </form>

                <!-- Notes List container -->
                <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2" id="notesList">
                    @if($task->notes->isEmpty())
                        <div class="text-center py-8 text-slate-500" id="emptyNotesMsg">
                            <i class="fa-regular fa-comment-dots text-3xl mb-2 text-slate-700 block"></i>
                            <p class="text-xs">No comments or notes recorded yet.</p>
                        </div>
                    @else
                        @foreach($task->notes as $note)
                            <div class="p-4 bg-slate-900/60 border border-slate-800 rounded-2xl flex items-start justify-between gap-4" id="note-{{ $note->id }}">
                                <div class="flex items-start gap-3">
                                    <div class="h-8 w-8 rounded-lg bg-blue-600/10 border border-blue-500/20 text-blue-400 text-xs font-extrabold flex items-center justify-center flex-shrink-0">
                                        {{ strtoupper(substr($note->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-white">{{ $note->user->name }}</span>
                                            <span class="text-[10px] text-slate-500">{{ $note->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-slate-300 text-sm mt-1 leading-relaxed">{{ $note->content }}</p>
                                    </div>
                                </div>
                                @if($note->user_id === Auth::id() || $task->user_id === Auth::id())
                                    <button @click="deleteNote('{{ $note->id }}')" class="text-slate-500 hover:text-rose-400 transition" title="Delete comment">
                                        <i class="fa-regular fa-trash-can text-sm"></i>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

        </div>

        <!-- Right 1-Column: Task Activity History Feed -->
        <div class="space-y-6">
            
            <!-- Activity Timeline -->
            <div class="glass-card p-6">
                <h3 class="text-xl font-bold tracking-tight text-white flex items-center gap-2 mb-6">
                    <i class="fa-solid fa-receipt text-blue-500"></i>
                    Audit logs
                </h3>

                @if($task->activityLogs->isEmpty())
                    <div class="text-center py-8 text-slate-500 bg-slate-900/20 border border-slate-800/40 rounded-2xl">
                        <i class="fa-regular fa-folder-open text-2xl mb-2 text-slate-700 block"></i>
                        <p class="text-xs">No activity logged.</p>
                    </div>
                @else
                    <div class="relative pl-4 border-l border-slate-800 space-y-5">
                        @foreach($task->activityLogs as $log)
                            <div class="relative">
                                <!-- Marker Dot -->
                                <span class="absolute -left-[21px] top-1 h-3 w-3 rounded-full border-2 border-slate-950 bg-slate-700"></span>
                                
                                <div class="text-[10px] text-slate-500 font-medium">{{ $log->created_at->diffForHumans() }}</div>
                                <p class="text-xs text-slate-300 font-bold mt-0.5 leading-snug">{{ $log->description }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Danger Zone Actions -->
            <div class="p-6 rounded-2xl bg-rose-950/10 border border-rose-500/20">
                <h4 class="text-sm font-bold uppercase tracking-wider text-rose-400 mb-3">Danger zone</h4>
                
                @if($task->trashed())
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('tasks.restore', $task->id) }}" class="flex-1 m-0">
                            @csrf
                            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl text-xs transition">
                                Restore Task
                            </button>
                        </form>
                        <form method="POST" action="{{ route('tasks.force-delete', $task->id) }}" class="flex-1 m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-2.5 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded-xl text-xs transition" onclick="return confirm('Purge task forever?')">
                                Delete Permanently
                            </button>
                        </form>
                    </div>
                @else
                    <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2.5 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded-xl text-xs transition flex items-center justify-center gap-1.5" onclick="return confirm('Send task to trash?')">
                            <i class="fa-regular fa-trash-can"></i> Move Task to Trash Bin
                        </button>
                    </form>
                @endif
            </div>

        </div>

    </div>

    <!-- Active Sharing Modal overlay -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-show="shareModalOpen" style="display: none;" x-cloak>
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 max-w-md w-full shadow-2xl transition-all" @click.away="shareModalOpen = false">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold Outfit text-white">Generate Public Share Link</h3>
                <button type="button" @click="shareModalOpen = false" class="text-slate-400 hover:text-slate-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <p class="text-xs text-slate-400 mb-6 leading-relaxed">Create a secure public web link for viewing this task schedule sheet. You can specify link expiration boundaries.</p>

            <div class="space-y-4">
                <div>
                    <label class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5 block">Link Expiry boundary</label>
                    <select x-model="shareExpiry" class="glass-input w-full py-2.5 text-xs">
                        <option value="1hr">1 Hour</option>
                        <option value="1day">24 Hours</option>
                        <option value="7days">7 Days</option>
                        <option value="never">Unlimited (Never Expires)</option>
                    </select>
                </div>

                <button @click="generateShareLink()" class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm">
                    Generate Share Token
                </button>

                <!-- Output Box -->
                <div x-show="generatedUrl" class="mt-4 pt-4 border-t border-slate-800/80 space-y-2" style="display: none;">
                    <label class="text-[10px] uppercase font-bold text-slate-400">Share Link URL</label>
                    <div class="flex gap-1.5">
                        <input type="text" x-model="generatedUrl" readonly class="flex-1 glass-input text-xs select-all bg-slate-950">
                        <button @click="copyShareLink(generatedUrl)" class="px-3 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold rounded-xl transition">
                            Copy
                        </button>
                    </div>
                    <span class="text-[10px] text-slate-500 block">Link expires: <span class="text-blue-400" x-text="expiryText"></span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine AJAX show page controllers -->
    <script>
        function showPage() {
            return {
                newNoteContent: '',
                shareModalOpen: false,
                shareExpiry: '1day',
                generatedUrl: '',
                expiryText: '',

                openShareModal() {
                    this.generatedUrl = '';
                    this.shareModalOpen = true;
                },

                generateShareLink() {
                    axios.post('{{ route("tasks.share.generate", $task->id) }}', {
                        expiry: this.shareExpiry
                    })
                    .then(res => {
                        this.generatedUrl = res.data.share_url;
                        this.expiryText = res.data.expires_at;
                        Toastify({
                            text: "Share link generated successfully!",
                            duration: 3000,
                            style: { background: "#3B82F6" }
                        }).showToast();
                    });
                },

                copyShareLink(url) {
                    navigator.clipboard.writeText(url);
                    Toastify({
                        text: "Copied link to clipboard!",
                        duration: 3000,
                        style: { background: "#10B981" }
                    }).showToast();
                },

                addNote() {
                    axios.post('{{ route("notes.store") }}', {
                        task_id: '{{ $task->id }}',
                        content: this.newNoteContent
                    })
                    .then(res => {
                        const note = res.data.note;
                        this.newNoteContent = '';
                        
                        // Check if empty message is present and hide it
                        const emptyMsg = document.getElementById('emptyNotesMsg');
                        if (emptyMsg) emptyMsg.style.display = 'none';

                        // Prepend note to notes list
                        const list = document.getElementById('notesList');
                        const noteHtml = `
                            <div class="p-4 bg-slate-900/60 border border-slate-800 rounded-2xl flex items-start justify-between gap-4" id="note-${note.id}">
                                <div class="flex items-start gap-3">
                                    <div class="h-8 w-8 rounded-lg bg-blue-600/10 border border-blue-500/20 text-blue-400 text-xs font-extrabold flex items-center justify-center flex-shrink-0">
                                        ${note.user_name.substring(0, 2).toUpperCase()}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-white">${note.user_name}</span>
                                            <span class="text-[10px] text-slate-500">${note.created_at}</span>
                                        </div>
                                        <p class="text-slate-300 text-sm mt-1 leading-relaxed">${note.content}</p>
                                    </div>
                                </div>
                                <button onclick="deleteNoteStatic('${note.id}')" class="text-slate-500 hover:text-rose-400 transition" title="Delete comment">
                                    <i class="fa-regular fa-trash-can text-sm"></i>
                                </button>
                            </div>
                        `;
                        list.insertAdjacentHTML('afterbegin', noteHtml);

                        Toastify({
                            text: "Comment note added successfully!",
                            duration: 3000,
                            style: { background: "#10B981" }
                        }).showToast();
                    });
                },

                deleteNote(id) {
                    if (confirm('Delete this comment?')) {
                        axios.delete(`/notes/${id}`)
                        .then(() => {
                            document.getElementById(`note-${id}`).remove();
                            Toastify({
                                text: "Comment deleted.",
                                duration: 3000,
                                style: { background: "#3B82F6" }
                            }).showToast();
                        });
                    }
                }
            };
        }

        // Global callback for dynamically created comments
        function deleteNoteStatic(id) {
            if (confirm('Delete this comment?')) {
                axios.delete(`/notes/${id}`)
                .then(() => {
                    document.getElementById(`note-${id}`).remove();
                    Toastify({
                        text: "Comment deleted.",
                        duration: 3000,
                        style: { background: "#3B82F6" }
                    }).showToast();
                });
            }
        }
    </script>

</x-app-layout>
