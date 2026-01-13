<?php

namespace App\Http\Controllers\Api;

use App\Models\Workspace;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class WorkspaceController extends Controller
{
    /**
     * Display a listing of workspaces.
     */
    public function index()
    {
        $workspaces = Workspace::with('creator')->latest()->paginate(20);

        return response()->json($workspaces);
    }

    /**
     * Store a newly created workspace.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $workspace = Workspace::create(array_merge($validator->validated(), [
            'created_by' => auth()->id(),
        ]));

        return response()->json($workspace->load('creator'), 201);
    }

    /**
     * Display the specified workspace.
     */
    public function show(Workspace $workspace)
    {
        return response()->json($workspace->load(['creator', 'teams']));
    }

    /**
     * Update the specified workspace.
     */
    public function update(Request $request, Workspace $workspace)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $workspace->update($validator->validated());

        return response()->json($workspace->load('creator'));
    }

    /**
     * Remove the specified workspace.
     */
    public function destroy(Workspace $workspace)
    {
        $workspace->delete();

        return response()->json(['message' => 'Workspace deleted successfully']);
    }
}
