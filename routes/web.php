<?php

use App\Http\Controllers\ProfileController;
use App\Livewire\Student\Dashboard as StudentDashboard;
use App\Livewire\Student\AttendanceCheck;
use App\Livewire\Student\JournalList;
use App\Livewire\Student\JournalForm;
use App\Livewire\School\Dashboard as SchoolDashboard;
use App\Livewire\School\StudentMonitor;
use App\Livewire\School\JournalReview;
use App\Livewire\School\AttendanceReport;
use App\Livewire\School\ApplicationList;
use Illuminate\Support\Facades\Route;

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage linked successsfully.';
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/notifications', \App\Livewire\NotificationList::class)->name('notifications.index');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', StudentDashboard::class)->name('dashboard');
    Route::get('/attendance', AttendanceCheck::class)->name('attendance');
    Route::get('/journals', JournalList::class)->name('journals');
    Route::get('/journals/create', JournalForm::class)->name('journals.create');
    Route::get('/journals/{id}/edit', JournalForm::class)->name('journals.edit');
    Route::get('/application/create', \App\Livewire\Student\ApplicationForm::class)->name('application.create');
    Route::get('/application/status', \App\Livewire\Student\ApplicationStatus::class)->name('application.status');
    Route::get('/qr-scan', \App\Livewire\Student\QrScanner::class)->name('qr.scan');
    Route::get('/leave-requests', \App\Livewire\Student\LeaveRequests::class)->name('leave-requests');

    // Student ID Card
    Route::get('/card', [\App\Http\Controllers\StudentCardController::class, 'preview'])->name('card');
    Route::get('/card/download', [\App\Http\Controllers\StudentCardController::class, 'download'])->name('card.download');
});

// School Routes (School Admin & Teachers)
Route::middleware(['auth', 'role:school-admin|teacher'])->prefix('school')->name('school.')->group(function () {
    Route::get('/dashboard', SchoolDashboard::class)->name('dashboard');
    Route::get('/profile', \App\Livewire\School\SchoolProfile::class)->name('profile');
    Route::get('/students', StudentMonitor::class)->name('students');
    Route::get('/students/{id}', StudentMonitor::class)->name('students.detail');
    Route::get('/students-manage', \App\Livewire\School\StudentManagement::class)->name('students.manage');
    Route::get('/journals', JournalReview::class)->name('journals');
    Route::get('/journals/{id}/review', JournalReview::class)->name('journals.review');
    Route::get('/attendance', AttendanceReport::class)->name('attendance');
    Route::get('/applications', ApplicationList::class)->name('applications');
    Route::get('/dispensations', \App\Livewire\School\DispensationManagement::class)->name('dispensations');
});

// Teacher Dashboard (same as school, just different entry point)
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', SchoolDashboard::class)->name('dashboard');
});

// School Admin Only Routes
Route::middleware(['auth', 'role:school-admin'])->prefix('school')->name('school.')->group(function () {
    Route::get('/classes', \App\Livewire\School\ClassManagement::class)->name('classes');
    Route::get('/teachers', \App\Livewire\School\TeacherManagement::class)->name('teachers');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('/companies', \App\Livewire\Admin\CompanyManagement::class)->name('companies');
    Route::get('/schools', \App\Livewire\Admin\SchoolManagement::class)->name('schools');
    Route::get('/users', \App\Livewire\Admin\UserManagement::class)->name('users');
    Route::get('/certificate-settings', \App\Livewire\Admin\CertificateSettings::class)->name('certificate-settings');
});

// Company Routes
Route::middleware(['auth', 'role:company-admin|company-mentor'])->prefix('company')->name('company.')->group(function () {
    Route::get('/dashboard', \App\Livewire\Company\Dashboard::class)->name('dashboard');
    Route::get('/interns', \App\Livewire\Company\InternList::class)->name('interns');
    Route::get('/applications', \App\Livewire\Company\ApplicationReview::class)->name('applications');
    Route::get('/journals', \App\Livewire\Company\JournalReview::class)->name('journals');
    Route::get('/assessments', \App\Livewire\Company\AssessmentList::class)->name('assessments');
    Route::get('/attendance', \App\Livewire\Company\AttendanceVerification::class)->name('attendance');
    Route::get('/qr-code', \App\Livewire\Company\QrDisplay::class)->name('qr');
    Route::get('/dispensations', \App\Livewire\Company\DispensationReview::class)->name('dispensations');
});

// Company Admin Only Routes
Route::middleware(['auth', 'role:company-admin'])->prefix('company')->name('company.')->group(function () {
    Route::get('/mentors', \App\Livewire\Company\MentorManagement::class)->name('mentors');
    Route::get('/settings', \App\Livewire\Company\CompanySettings::class)->name('settings');
});

// QR Scan Route (Public for redirects)
Route::get('/qr/scan', [\App\Http\Controllers\QrAttendanceController::class, 'scan'])->name('qr.scan')->middleware('auth');

// Certificate Routes
Route::middleware(['auth'])->prefix('certificate')->name('certificate.')->group(function () {
    Route::get('/download/{placement}', [\App\Http\Controllers\CertificateController::class, 'generate'])->name('download');
    Route::get('/preview/{placement}', [\App\Http\Controllers\CertificateController::class, 'preview'])->name('preview');
    Route::get('/html-preview/{placement}', [\App\Http\Controllers\CertificateController::class, 'htmlPreview'])->name('html-preview');
});

// Report Routes
Route::middleware(['auth'])->prefix('reports')->name('reports.')->group(function () {
    // PDF Downloads
    Route::get('/pkl/{placementId}', [\App\Http\Controllers\ReportController::class, 'studentPklReport'])->name('pkl');
    Route::get('/attendance', [\App\Http\Controllers\ReportController::class, 'attendanceReport'])->name('attendance');
    Route::get('/assessment/{placementId}', [\App\Http\Controllers\ReportController::class, 'assessmentReport'])->name('assessment');
    Route::get('/certificate/{placementId}', [\App\Http\Controllers\ReportController::class, 'certificate'])->name('certificate');
    Route::get('/journal/{placementId}', [\App\Http\Controllers\ReportController::class, 'journalReport'])->name('journal');

    // Printable Previews
    Route::get('/preview/pkl/{placementId}', [\App\Http\Controllers\ReportController::class, 'previewStudentPkl'])->name('preview.pkl');
    Route::get('/preview/attendance', [\App\Http\Controllers\ReportController::class, 'previewAttendance'])->name('preview.attendance');
    Route::get('/preview/assessment/{placementId}', [\App\Http\Controllers\ReportController::class, 'previewAssessment'])->name('preview.assessment');
    Route::get('/preview/journal/{placementId}', [\App\Http\Controllers\ReportController::class, 'previewJournal'])->name('preview.journal');
});

// Export Routes (CSV/PDF)
Route::middleware(['auth'])->prefix('export')->name('export.')->group(function () {
    Route::get('/students', [\App\Http\Controllers\ExportController::class, 'students'])->name('students');
    Route::get('/teachers', [\App\Http\Controllers\ExportController::class, 'teachers'])->name('teachers');
    Route::get('/attendance', [\App\Http\Controllers\ExportController::class, 'attendance'])->name('attendance');
    Route::get('/placements', [\App\Http\Controllers\ExportController::class, 'placements'])->name('placements');
    Route::get('/companies', [\App\Http\Controllers\ExportController::class, 'companies'])->name('companies');
    Route::get('/journals', [\App\Http\Controllers\ExportController::class, 'journals'])->name('journals');
    Route::get('/student-journals/{placement}', [\App\Http\Controllers\ExportController::class, 'studentJournals'])->name('student-journals');
});

// Chat Routes
Route::middleware(['auth'])->prefix('chat')->name('chat.')->group(function () {
    Route::get('/', \App\Livewire\Chat\ChatIndex::class)->name('index');
    Route::get('/{conversation}', \App\Livewire\Chat\ChatIndex::class)->name('show');
});

require __DIR__ . '/auth.php';
