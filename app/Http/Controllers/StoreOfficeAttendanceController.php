<?php

namespace App\Http\Controllers;

use App\Models\OfficeAttendance;
use Illuminate\Http\Request;

class StoreOfficeAttendanceAction
{
    public function execute(Request $request): OfficeAttendance
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'office_id' => ['required', 'exists:offices,id'],
            'attendance_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        return OfficeAttendance::create($validated);
    }
}