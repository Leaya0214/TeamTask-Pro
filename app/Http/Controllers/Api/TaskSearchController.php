<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class TaskSearchController extends Controller
{
    /**
     * Search tasks with advanced filtering.
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q' => 'nullable|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
            'status' => 'nullable|in:todo,in_progress,in_review,done',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'assigned_to' => 'nullable|exists:users,id',
            'created_by' => 'nullable|exists:users,id',
            'labels' => 'nullable|array',
            'labels.*' => 'exists:labels,id',
            'due_date_from' => 'nullable|date',
            'due_date_to' => 'nullable|date',
            'sort_by' => 'nullable|in:created_at,updated_at,due_date,priority,title',
            'sort_order' => 'nullable|in:asc,desc',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = Task::with(['project', 'assignee', 'reporter', 'labels']);

        // Text search
        if ($request->filled('q')) {
            $searchTerm = $request->q;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        // Filter by project
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by assignee
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Filter by creator
        if ($request->filled('created_by')) {
            $query->where('created_by', $request->created_by);
        }

        // Filter by labels
        if ($request->filled('labels')) {
            $query->whereHas('labels', function ($q) use ($request) {
                $q->whereIn('labels.id', $request->labels);
            });
        }

        // Filter by due date range
        if ($request->filled('due_date_from')) {
            $query->whereDate('due_date', '>=', $request->due_date_from);
        }

        if ($request->filled('due_date_to')) {
            $query->whereDate('due_date', '<=', $request->due_date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $tasks = $query->paginate(50);

        return response()->json($tasks);
    }

    /**
     * Get overdue tasks.
     */
    public function overdue()
    {
        $tasks = Task::where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now())
            ->with(['project', 'assignee', 'reporter'])
            ->orderBy('due_date')
            ->paginate(50);

        return response()->json($tasks);
    }

    /**
     * Get tasks assigned to current user.
     */
    public function myTasks()
    {
        $tasks = Task::where('assigned_to', auth()->id())
            ->with(['project', 'assignee', 'reporter', 'labels'])
            ->orderBy('due_date')
            ->paginate(50);

        return response()->json($tasks);
    }

    /**
     * Get tasks created by current user.
     */
    public function createdByMe()
    {
        $tasks = Task::where('created_by', auth()->id())
            ->with(['project', 'assignee', 'reporter', 'labels'])
            ->latest()
            ->paginate(50);

        return response()->json($tasks);
    }
}
