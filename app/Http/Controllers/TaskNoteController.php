<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskNote;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class TaskNoteController extends Controller
{
    /**
     * Store a newly created note/comment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'task_id' => ['required', Rule::exists(Task::class, 'id')],
            'content' => 'required|string',
        ]);

        $task = Auth::user()->tasks()->findOrFail($request->input('task_id'));

        $note = TaskNote::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'content' => $request->input('content'),
        ]);

        // If request is AJAX, return JSON response
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'note' => [
                    'id' => $note->id,
                    'content' => $note->content,
                    'user_name' => Auth::user()->name,
                    'created_at' => $note->created_at->diffForHumans()
                ]
            ]);
        }

        return redirect()->back()->with('success', 'Note added successfully.');
    }

    /**
     * Delete the specified note/comment.
     */
    public function destroy(Request $request, $id)
    {
        $note = TaskNote::with('task')->findOrFail($id);

        // Security check: Only the note writer or the task owner can delete the note
        abort_if((string) $note->user_id !== (string) Auth::id() && (string) $note->task->user_id !== (string) Auth::id(), 403);

        $note->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Note deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Note deleted successfully.');
    }
}
