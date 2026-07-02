<?php

namespace App\Http\Controllers;

use App\Models\OfficeAttendance;
use Illuminate\Http\Request;

class UpdateOfficeAttendanceAction
{
    public function execute(
        Request $request,
        OfficeAttendance $officeAttendance
    ): OfficeAttendance {
        $validated = $request->validate([
            'office_id' => ['sometimes', 'exists:offices,id'],
            'attendance_date' => ['sometimes', 'date'],
            'notes' => ['nullable', 'string'],
            'status' => ['sometimes', 'string'],
        ]);

        $officeAttendance->update($validated);

        return $officeAttendance->fresh();
    }
}