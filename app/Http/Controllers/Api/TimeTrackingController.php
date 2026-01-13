<?php

namespace App\Http\Controllers\Api;

use App\Models\TimeTracking;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class TimeTrackingController extends Controller
{
    /**
     * Display time tracking entries.
     */
    public function index(Request $request)
    {
        $query = TimeTracking::with(['task', 'user']);

        // Filter by task
        if ($request->has('task_id')) {
            $query->where('task_id', $request->task_id);
        }

        // Filter by user
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->has('from_date')) {
            $query->whereDate('logged_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('logged_date', '<=', $request->to_date);
        }

        $entries = $query->latest('logged_date')->paginate(50);

        return response()->json($entries);
    }

    /**
     * Store a new time tracking entry.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'task_id' => 'required|exists:tasks,id',
            'spent_hours' => 'required|numeric|min:0.1|max:24',
            'description' => 'nullable|string|max:500',
            'logged_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $entry = TimeTracking::create([
            'task_id' => $request->task_id,
            'user_id' => auth()->id(),
            'spent_hours' => $request->spent_hours,
            'description' => $request->description,
            'logged_date' => $request->logged_date,
        ]);

        return response()->json($entry->load(['task', 'user']), 201);
    }

    /**
     * Update time tracking entry.
     */
    public function update(Request $request, TimeTracking $timeTracking)
    {
        // Only allow the creator to update
        if ($timeTracking->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'spent_hours' => 'sometimes|numeric|min:0.1|max:24',
            'description' => 'nullable|string|max:500',
            'logged_date' => 'sometimes|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $timeTracking->update($validator->validated());

        return response()->json($timeTracking->load(['task', 'user']));
    }

    /**
     * Delete time tracking entry.
     */
    public function destroy(TimeTracking $timeTracking)
    {
        // Only allow the creator to delete
        if ($timeTracking->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $timeTracking->delete();

        return response()->json(['message' => 'Time entry deleted successfully']);
    }

    /**
     * Get time tracking summary for a task.
     */
    public function taskSummary(Task $task)
    {
        $summary = [
            'task_id' => $task->id,
            'task_title' => $task->title,
            'total_hours' => $task->timeTracking()->sum('spent_hours'),
            'entries_count' => $task->timeTracking()->count(),
            'by_user' => $task->timeTracking()
                ->selectRaw('user_id, SUM(spent_hours) as total_hours')
                ->groupBy('user_id')
                ->with('user:id,name')
                ->get(),
        ];

        return response()->json($summary);
    }
}
