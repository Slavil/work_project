<?php

namespace App\Http\Controllers;

use App\Actions\OfficeAttendance\StoreOfficeAttendanceAction;
use App\Actions\OfficeAttendance\UpdateOfficeAttendanceAction;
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
        ])->get();
    }

    public function store(
        Request $request,
        StoreOfficeAttendanceAction $action
    ) {
        return $action->execute($request);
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
        OfficeAttendance $officeAttendance,
        UpdateOfficeAttendanceAction $action
    ) {
        return $action->execute(
            $request,
            $officeAttendance
        );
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