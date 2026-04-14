<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\StudentController;
use App\Http\Controllers\Api\V1\TeacherController;
use App\Http\Controllers\Api\V1\MentorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Mobile API routes for PKL Portal application.
| All routes are prefixed with /api/v1
|
*/

Route::prefix('v1')->group(function () {

    // Public routes
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/me', [AuthController::class, 'updateProfile']);
        Route::post('/me/fcm-token', [AuthController::class, 'updateFcmToken']);

        // Student Routes
        Route::middleware('role:student')->prefix('student')->group(function () {
            Route::get('/profile', [StudentController::class, 'profile']);
            Route::get('/placement', [StudentController::class, 'placement']);

            // Attendance
            Route::get('/attendances', [StudentController::class, 'attendances']);
            Route::get('/attendances/today', [StudentController::class, 'todayAttendance']);
            Route::post('/attendance/check-in', [StudentController::class, 'checkIn']);
            Route::post('/attendance/check-out', [StudentController::class, 'checkOut']);
            Route::post('/attendance/qr-scan', [StudentController::class, 'qrScanAttendance']);

            // Journals
            Route::get('/journals', [StudentController::class, 'journals']);
            Route::get('/journals/{id}', [StudentController::class, 'showJournal']);
            Route::post('/journals', [StudentController::class, 'storeJournal']);
            Route::put('/journals/{id}', [StudentController::class, 'updateJournal']);
            Route::delete('/journals/{id}', [StudentController::class, 'deleteJournal']);

            // Leave Requests
            Route::get('/leave-requests', [StudentController::class, 'leaveRequests']);
            Route::post('/leave-requests', [StudentController::class, 'storeLeaveRequest']);
            Route::delete('/leave-requests/{id}', [StudentController::class, 'destroyLeaveRequest']);

            // Assessments
            Route::get('/assessments', [StudentController::class, 'assessments']);
        });

        // Teacher/Supervisor Routes
        Route::middleware('role:teacher|school-admin')->prefix('teacher')->group(function () {
            Route::get('/profile', [TeacherController::class, 'profile']);
            Route::get('/students', [TeacherController::class, 'students']);
            Route::get('/students/{id}', [TeacherController::class, 'showStudent']);
            Route::get('/students/{id}/attendances', [TeacherController::class, 'studentAttendances']);
            Route::get('/students/{id}/journals', [TeacherController::class, 'studentJournals']);

            // Journal Review
            Route::put('/journals/{id}/review', [TeacherController::class, 'reviewJournal']);

            // Leave Requests (READ-ONLY - approval by company)
            Route::get('/leave-requests', [TeacherController::class, 'leaveRequests']);

            // Dispensation Requests (School creates, company approves)
            Route::get('/dispensations', [TeacherController::class, 'dispensationRequests']);
            Route::post('/dispensations', [TeacherController::class, 'storeDispensationRequest']);
            Route::delete('/dispensations/{id}', [TeacherController::class, 'destroyDispensationRequest']);
            Route::get('/dispensations/students', [TeacherController::class, 'dispensationStudents']);

            // Assessments
            Route::post('/assessments', [TeacherController::class, 'storeAssessment']);
        });

        // Company Mentor Routes
        Route::middleware('role:company-mentor|company-admin')->prefix('mentor')->group(function () {
            Route::get('/profile', [MentorController::class, 'profile']);
            Route::get('/company', [MentorController::class, 'company']);
            Route::get('/students', [MentorController::class, 'students']);
            Route::get('/students/{id}', [MentorController::class, 'showStudent']);
            Route::get('/students/{id}/attendances', [MentorController::class, 'studentAttendances']);

            // Attendance Verification
            Route::put('/attendance/{id}/verify', [MentorController::class, 'verifyAttendance']);
            Route::get('/attendance/qr-code', [MentorController::class, 'generateAttendanceQr']);

            // Journals
            Route::get('/students/{id}/journals', [MentorController::class, 'studentJournals']);
            Route::put('/journals/{id}/feedback', [MentorController::class, 'feedbackJournal']);

            // Leave Requests (Company approves)
            Route::get('/leave-requests', [MentorController::class, 'leaveRequests']);
            Route::put('/leave-requests/{id}', [MentorController::class, 'processLeaveRequest']);

            // Dispensation Requests (Company approves)
            Route::get('/dispensations', [MentorController::class, 'dispensationRequests']);
            Route::put('/dispensations/{id}', [MentorController::class, 'processDispensationRequest']);

            // Assessments
            Route::get('/students/{id}/assessments', [MentorController::class, 'studentAssessments']);
            Route::post('/assessments', [MentorController::class, 'storeAssessment']);
            Route::put('/assessments/{id}', [MentorController::class, 'updateAssessment']);
        });

        // Sync endpoints for offline support
        Route::prefix('sync')->group(function () {
            Route::get('/pending', [AuthController::class, 'getPendingSync']);
            Route::post('/upload', [AuthController::class, 'uploadSyncData']);
        });
    });
});
