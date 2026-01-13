<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class BulkTaskController extends Controller
{
    /**
     * Bulk update tasks.
     */
    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
            'updates' => 'required|array',
            'updates.status' => 'sometimes|in:todo,in_progress,in_review,done',
            'updates.priority' => 'sometimes|in:low,medium,high,urgent',
            'updates.assigned_to' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $tasks = Task::whereIn('id', $request->task_ids)->get();
        
        foreach ($tasks as $task) {
            $task->update($request->updates);
        }

        return response()->json([
            'message' => 'Tasks updated successfully',
            'updated_count' => $tasks->count(),
        ]);
    }

    /**
     * Bulk delete tasks.
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $count = Task::whereIn('id', $request->task_ids)->delete();

        return response()->json([
            'message' => 'Tasks deleted successfully',
            'deleted_count' => $count,
        ]);
    }

    /**
     * Bulk assign tasks.
     */
    public function bulkAssign(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
            'assigned_to' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $count = Task::whereIn('id', $request->task_ids)
            ->update(['assigned_to' => $request->assigned_to]);

        return response()->json([
            'message' => 'Tasks assigned successfully',
            'updated_count' => $count,
        ]);
    }

    /**
     * Bulk add labels to tasks.
     */
    public function bulkAddLabels(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
            'label_ids' => 'required|array',
            'label_ids.*' => 'exists:labels,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $tasks = Task::whereIn('id', $request->task_ids)->get();
        
        foreach ($tasks as $task) {
            $task->labels()->syncWithoutDetaching($request->label_ids);
        }

        return response()->json([
            'message' => 'Labels added successfully',
            'updated_count' => $tasks->count(),
        ]);
    }
}
