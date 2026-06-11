<?php

namespace App\Http\Controllers;

use App\Models\OfficeAttendance;
use Illuminate\Http\Request;

class OfficeAttendanceController extends Controller
{
    public function index()
    {
        return OfficeAttendance::with([
            'user',
            'office',
            'reviewer'
        ])->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'office_id' => ['required', 'exists:offices,id'],
            'attendance_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        return OfficeAttendance::create($validated);
    }

    public function show(OfficeAttendance $officeAttendance)
    {
        return $officeAttendance->load([
            'user',
            'office',
            'reviewer'
        ]);
    }

    public function update(
        Request $request,
        OfficeAttendance $officeAttendance
    ) {
        $validated = $request->validate([
            'office_id' => ['sometimes', 'exists:offices,id'],
            'attendance_date' => ['sometimes', 'date'],
            'notes' => ['nullable', 'string'],
            'status' => ['sometimes', 'string'],
        ]);

        $officeAttendance->update($validated);

        return $officeAttendance->fresh();
    }

    public function destroy(
        OfficeAttendance $officeAttendance
    ) {
        $officeAttendance->delete();

        return response()->noContent();
    }

    public function approve(
        OfficeAttendance $officeAttendance
    ) {
        $officeAttendance->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return $officeAttendance->fresh();
    }

    public function reject(
        OfficeAttendance $officeAttendance
    ) {
        $officeAttendance->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return $officeAttendance->fresh();
    }
}