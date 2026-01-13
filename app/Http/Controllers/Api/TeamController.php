<?php

namespace App\Http\Controllers\Api;

use App\Models\Team;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class TeamController extends Controller
{
    /**
     * Display a listing of teams.
     */
    public function index(Request $request)
    {
        $query = Team::with(['workspace', 'members']);

        // Filter by workspace
        if ($request->has('workspace_id')) {
            $query->where('workspace_id', $request->workspace_id);
        }

        $teams = $query->latest()->paginate(20);

        return response()->json($teams);
    }

    /**
     * Store a newly created team.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workspace_id' => 'nullable|exists:workspaces,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $team = Team::create($validator->validated());

        // Add creator as team lead
        $team->members()->attach(auth()->id(), [
            'role' => 'lead',
            'joined_at' => now(),
        ]);

        return response()->json($team->load(['workspace', 'members']), 201);
    }

    /**
     * Display the specified team.
     */
    public function show(Team $team)
    {
        return response()->json($team->load([
            'workspace',
            'members',
            'projects.tasks',
        ]));
    }

    /**
     * Update the specified team.
     */
    public function update(Request $request, Team $team)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $team->update($validator->validated());

        return response()->json($team->load(['workspace', 'members']));
    }

    /**
     * Remove the specified team.
     */
    public function destroy(Team $team)
    {
        $team->delete();

        return response()->json(['message' => 'Team deleted successfully']);
    }

    /**
     * Add a member to the team.
     */
    public function addMember(Request $request, Team $team)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:lead,member',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $team->members()->attach($request->user_id, [
            'role' => $request->role,
            'joined_at' => now(),
        ]);

        return response()->json($team->load('members'));
    }

    /**
     * Remove a member from the team.
     */
    public function removeMember(Team $team, $userId)
    {
        $team->members()->detach($userId);

        return response()->json(['message' => 'Member removed successfully']);
    }
}
