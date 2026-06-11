<?php

namespace App\Http\Controllers;

use App\Models\ExtraWorkEntry;
use Illuminate\Http\Request;

class ExtraWorkEntryController extends Controller
{
    public function index()
    {
        return ExtraWorkEntry::with('user')
            ->latest()
            ->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'work_date' => ['required', 'date'],
            'hours' => ['required', 'numeric', 'min:0.25'],
            'description' => ['nullable', 'string'],
        ]);

        return ExtraWorkEntry::create($validated);
    }

    public function show(
        ExtraWorkEntry $extraWorkEntry
    ) {
        return $extraWorkEntry->load('user');
    }

    public function update(
        Request $request,
        ExtraWorkEntry $extraWorkEntry
    ) {
        $validated = $request->validate([
            'work_date' => ['sometimes', 'date'],
            'hours' => ['sometimes', 'numeric'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'string'],
        ]);

        $extraWorkEntry->update($validated);

        return $extraWorkEntry->fresh();
    }

    public function destroy(
        ExtraWorkEntry $extraWorkEntry
    ) {
        $extraWorkEntry->delete();

        return response()->noContent();
    }

    public function approve(
        ExtraWorkEntry $extraWorkEntry
    ) {
        $extraWorkEntry->update([
            'status' => 'approved',
        ]);

        return $extraWorkEntry->fresh();
    }

    public function reject(
        ExtraWorkEntry $extraWorkEntry
    ) {
        $extraWorkEntry->update([
            'status' => 'rejected',
        ]);

        return $extraWorkEntry->fresh();
    }
}