<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     */
    public function index(Request $request)
    {
        $query = Task::with(['project', 'assignee', 'reporter']);

        // Filter by project
        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by assignee
        if ($request->has('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Filter by priority
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->orderBy('order')->paginate(50);

        return response()->json($tasks);
    }

    /**
     * Store a newly created task.
     */
    public function store(StoreTaskRequest $request)
    {
        $task = Task::create(array_merge($request->validated(), [
            'created_by' => auth()->id(),
            'status' => $request->status ?? 'todo',
            'priority' => $request->priority ?? 'medium',
        ]));

        return response()->json($task->load(['project', 'assignee', 'reporter']), 201);
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        return response()->json($task->load([
            'project',
            'assignee',
            'reporter',
            'subtasks',
            'checklists',
            'labels',
            'comments.user',
            'attachments',
        ]));
    }

    /**
     * Update the specified task.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        // Mark as completed if status changed to done
        if ($request->status === 'done' && !$task->completed_at) {
            $task->update(['completed_at' => now()]);
        }

        return response()->json($task->load(['project', 'assignee', 'reporter']));
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}
