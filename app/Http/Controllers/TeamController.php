<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        return Team::with('users')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        return Team::create($validated);
    }

    public function show(Team $team)
    {
        return $team->load('users');
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $team->update($validated);

        return $team->fresh();
    }

    public function destroy(Team $team)
    {
        $team->delete();

        return response()->noContent();
    }

    public function attachUser(Request $request, Team $team)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $team->users()->syncWithoutDetaching([
            $request->user_id
        ]);

        return response()->json([
            'message' => 'User attached.'
        ]);
    }

    public function detachUser(Team $team, int $userId)
    {
        $team->users()->detach($userId);

        return response()->json([
            'message' => 'User detached.'
        ]);
    }
}