<?php

namespace App\Livewire\School;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\School;
use App\Models\Placement;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\PklApplication;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $teacher;
    public $school;
    public $stats = [];
    public $recentApplications;
    public $todayAbsences;
    public $pendingJournals;
    public $pklStatusChart = [];
    public $weeklyAttendance = [];

    public function mount()
    {
        $user = Auth::user();

        // Get teacher profile if exists
        $this->teacher = Teacher::where('user_id', $user->id)->first();

        // Get school based on user role
        if ($user->hasRole('school-admin') && $user->school_id) {
            $this->school = School::find($user->school_id);
        } elseif ($user->hasRole('teacher') && $this->teacher) {
            $this->school = $this->teacher->school;
        } else {
            $this->school = School::first(); // Fallback for admin
        }

        // Get statistics
        if ($user->hasRole('school-admin')) {
            $schoolId = $this->school?->id;

            $this->stats = [
                'total_students' => Student::where('school_id', $schoolId)->count(),
                'total_teachers' => Teacher::where('school_id', $schoolId)->count(),
                'active_placements' => Placement::whereHas('student', function ($q) use ($schoolId) {
                    $q->where('school_id', $schoolId);
                })->where('status', 'active')->count(),
                'pending_applications' => PklApplication::whereIn('status', ['submitted', 'school_review'])->count(),
                'pending_journals' => Journal::where('status', 'submitted')->count(),
                'completed_placements' => Placement::whereHas('student', function ($q) use ($schoolId) {
                    $q->where('school_id', $schoolId);
                })->where('status', 'completed')->count(),
            ];

            // PKL Status Distribution
            $students = Student::where('school_id', $schoolId)->get();
            $this->pklStatusChart = [
                'not_applied' => $students->where('pkl_status', 'not_applied')->count(),
                'pending' => $students->where('pkl_status', 'pending')->count(),
                'in_progress' => $students->where('pkl_status', 'in_progress')->count(),
                'completed' => $students->where('pkl_status', 'completed')->count(),
            ];

            // Weekly attendance for current week
            $this->weeklyAttendance = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $this->weeklyAttendance[] = [
                    'day' => $date->translatedFormat('D'),
                    'present' => Attendance::whereDate('date', $date)->where('status', 'present')->count(),
                    'late' => Attendance::whereDate('date', $date)->where('status', 'late')->count(),
                    'absent' => Attendance::whereDate('date', $date)->whereIn('status', ['absent', 'sick', 'permission'])->count(),
                ];
            }

            $this->recentApplications = PklApplication::with(['student.user', 'company'])
                ->whereIn('status', ['submitted', 'school_review'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $this->todayAbsences = Attendance::with(['student.user'])
                ->where('date', today())
                ->whereIn('status', ['absent', 'sick', 'permission'])
                ->limit(10)
                ->get();

            $this->pendingJournals = Journal::with(['student.user'])
                ->where('status', 'submitted')
                ->orderBy('date', 'desc')
                ->limit(5)
                ->get();
        } else {
            // Teacher sees only supervised students
            $supervisedIds = $this->teacher
                ? Placement::where('supervisor_id', $this->teacher->id)
                    ->where('status', 'active')
                    ->pluck('student_id')
                : collect();

            $this->stats = [
                'supervised_students' => $supervisedIds->count(),
                'pending_journals' => Journal::whereIn('student_id', $supervisedIds)
                    ->where('status', 'submitted')
                    ->count(),
                'today_attendance' => Attendance::whereIn('student_id', $supervisedIds)
                    ->where('date', today())
                    ->where('check_in', '!=', null)
                    ->count(),
            ];

            $this->pendingJournals = Journal::with(['student.user'])
                ->whereIn('student_id', $supervisedIds)
                ->where('status', 'submitted')
                ->orderBy('date', 'desc')
                ->limit(5)
                ->get();
        }
    }

    public function render()
    {
        return view('livewire.school.dashboard')
            ->layout('layouts.app');
    }
}
