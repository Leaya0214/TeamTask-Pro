<?php

namespace App\Http\Controllers\Api;

use App\Models\TaskChecklist;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class TaskChecklistController extends Controller
{
    /**
     * Display checklists for a task.
     */
    public function index(Task $task)
    {
        $checklists = $task->checklists()->get();

        return response()->json($checklists);
    }

    /**
     * Store a newly created checklist item.
     */
    public function store(Request $request, Task $task)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'is_checked' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $checklist = $task->checklists()->create([
            'title' => $request->title,
            'is_checked' => $request->is_checked ?? false,
        ]);

        return response()->json($checklist, 201);
    }

    /**
     * Update the specified checklist item.
     */
    public function update(Request $request, TaskChecklist $checklist)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'is_checked' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $checklist->update($validator->validated());

        return response()->json($checklist);
    }

    /**
     * Remove the specified checklist item.
     */
    public function destroy(TaskChecklist $checklist)
    {
        $checklist->delete();

        return response()->json(['message' => 'Checklist item deleted successfully']);
    }

    /**
     * Toggle checklist item checked status.
     */
    public function toggle(TaskChecklist $checklist)
    {
        $checklist->update(['is_checked' => !$checklist->is_checked]);

        return response()->json($checklist);
    }
}
