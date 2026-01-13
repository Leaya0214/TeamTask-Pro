<?php

namespace App\Http\Controllers\Api;

use App\Models\Label;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class LabelController extends Controller
{
    /**
     * Display a listing of labels.
     */
    public function index()
    {
        $labels = Label::latest()->get();

        return response()->json($labels);
    }

    /**
     * Store a newly created label.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:7',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $label = Label::create($validator->validated());

        return response()->json($label, 201);
    }

    /**
     * Display the specified label.
     */
    public function show(Label $label)
    {
        return response()->json($label->load('tasks'));
    }

    /**
     * Update the specified label.
     */
    public function update(Request $request, Label $label)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'color' => 'sometimes|string|max:7',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $label->update($validator->validated());

        return response()->json($label);
    }

    /**
     * Remove the specified label.
     */
    public function destroy(Label $label)
    {
        $label->delete();

        return response()->json(['message' => 'Label deleted successfully']);
    }

    /**
     * Attach label to a task.
     */
    public function attachToTask(Request $request, Label $label)
    {
        $validator = Validator::make($request->all(), [
            'task_id' => 'required|exists:tasks,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $task = Task::findOrFail($request->task_id);
        $task->labels()->syncWithoutDetaching([$label->id]);

        return response()->json(['message' => 'Label attached to task successfully']);
    }

    /**
     * Detach label from a task.
     */
    public function detachFromTask(Label $label, Task $task)
    {
        $task->labels()->detach($label->id);

        return response()->json(['message' => 'Label detached from task successfully']);
    }
}
