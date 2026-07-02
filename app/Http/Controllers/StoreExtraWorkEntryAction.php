<?php

namespace App\Http\Controllers;

use App\Models\ExtraWorkEntry;
use Illuminate\Http\Request;

class StoreExtraWorkEntryAction
{
    public function execute(
        Request $request
    ): ExtraWorkEntry {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'work_date' => ['required', 'date'],
            'hours' => ['required', 'numeric', 'min:0.25'],
            'description' => ['nullable', 'string'],
        ]);

        return ExtraWorkEntry::create($validated);
    }
}