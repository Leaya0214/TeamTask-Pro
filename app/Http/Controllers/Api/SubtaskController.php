<?php

namespace App\Http\Controllers\Api;

use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SubtaskController extends Controller
{
    /**
     * Display subtasks for a task.
     */
    public function index(Task $task)
    {
        $subtasks = $task->subtasks()->with(['assignee', 'reporter'])->get();

        return response()->json($subtasks);
    }

    /**
     * Store a newly created subtask.
     */
    public function store(Request $request, Task $task)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'status' => 'nullable|in:todo,done',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $subtask = $task->subtasks()->create(array_merge($validator->validated(), [
            'created_by' => auth()->id(),
            'status' => $request->status ?? 'todo',
        ]));

        return response()->json($subtask->load(['assignee', 'reporter']), 201);
    }

    /**
     * Display the specified subtask.
     */
    public function show(Subtask $subtask)
    {
        return response()->json($subtask->load(['task', 'assignee', 'reporter']));
    }

    /**
     * Update the specified subtask.
     */
    public function update(Request $request, Subtask $subtask)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'status' => 'sometimes|in:todo,done',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $subtask->update($validator->validated());

        return response()->json($subtask->load(['assignee', 'reporter']));
    }

    /**
     * Remove the specified subtask.
     */
    public function destroy(Subtask $subtask)
    {
        $subtask->delete();

        return response()->json(['message' => 'Subtask deleted successfully']);
    }

    /**
     * Toggle subtask status (todo <-> done).
     */
    public function toggle(Subtask $subtask)
    {
        $newStatus = $subtask->status === 'todo' ? 'done' : 'todo';
        $subtask->update(['status' => $newStatus]);

        return response()->json($subtask);
    }
}
