use App\Http\Controllers\OfficeController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\OfficeAttendanceController;
use App\Http\Controllers\ExtraWorkEntryController;

Route::apiResource('offices', OfficeController::class);
Route::apiResource('teams', TeamController::class);
Route::apiResource('office-attendances', OfficeAttendanceController::class);
Route::apiResource('extra-work-entries', ExtraWorkEntryController::class);

Route::post(
    '/teams/{team}/users',
    [TeamController::class, 'attachUser']
);

Route::delete(
    '/teams/{team}/users/{userId}',
    [TeamController::class, 'detachUser']
);

Route::patch(
    '/office-attendances/{officeAttendance}/approve',
    [OfficeAttendanceController::class, 'approve']
);

Route::patch(
    '/office-attendances/{officeAttendance}/reject',
    [OfficeAttendanceController::class, 'reject']
);

Route::patch(
    '/extra-work-entries/{extraWorkEntry}/approve',
    [ExtraWorkEntryController::class, 'approve']
);

Route::patch(
    '/extra-work-entries/{extraWorkEntry}/reject',
    [ExtraWorkEntryController::class, 'reject']
);