<?php

namespace App\Livewire\School;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Placement;
use App\Models\Attendance;
use App\Models\Journal;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class StudentMonitor extends Component
{
    use WithPagination;

    public $teacher;
    public $search = '';
    public $statusFilter = '';
    public $classFilter = '';

    // Detail view properties
    public $selectedStudent = null;
    public $studentId = null;
    public $attendanceStats = [];
    public $recentJournals = [];
    public $recentAttendance = [];

    public function mount($id = null)
    {
        $this->teacher = Teacher::where('user_id', Auth::id())->first();

        if ($id) {
            $this->viewStudent($id);
        }
    }

    public function viewStudent($id)
    {
        $this->studentId = $id;
        $this->selectedStudent = Student::with([
            'user',
            'class',
            'school',
            'currentPlacement.company',
            'currentPlacement.supervisor.user'
        ])->find($id);

        if ($this->selectedStudent && $this->selectedStudent->currentPlacement) {
            $placementId = $this->selectedStudent->currentPlacement->id;

            // Attendance stats
            $attendances = Attendance::where('placement_id', $placementId)->get();
            $this->attendanceStats = [
                'total' => $attendances->count(),
                'present' => $attendances->where('status', 'present')->count(),
                'late' => $attendances->where('status', 'late')->count(),
                'absent' => $attendances->where('status', 'absent')->count(),
            ];

            // Recent attendance
            $this->recentAttendance = Attendance::where('placement_id', $placementId)
                ->orderBy('date', 'desc')
                ->limit(7)
                ->get();

            // Recent journals
            $this->recentJournals = Journal::where('placement_id', $placementId)
                ->orderBy('date', 'desc')
                ->limit(5)
                ->get();
        }
    }

    public function closeDetail()
    {
        $this->selectedStudent = null;
        $this->studentId = null;
        return redirect()->route('school.students');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = Auth::user();

        $query = Student::with(['user', 'class', 'currentPlacement.company', 'latestPlacement.company'])
            ->whereHas('user');

        // Filter by school for school-admin and teacher
        if ($user->hasRole('school-admin')) {
            if ($user->school_id) {
                $query->where('school_id', $user->school_id);
            } else {
                // No school assigned - show nothing
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->hasRole('teacher')) {
            if ($this->teacher && $this->teacher->school_id) {
                // If teacher is supervisor, show only supervised students
                if ($this->teacher->is_supervisor) {
                    $supervisedIds = Placement::where('supervisor_id', $this->teacher->id)
                        ->pluck('student_id');
                    $query->whereIn('id', $supervisedIds);
                } else {
                    // Non-supervisor teachers see all students in their school
                    $query->where('school_id', $this->teacher->school_id);
                }
            } else {
                // No school assigned - show nothing
                $query->whereRaw('1 = 0');
            }
        }
        // Admin sees all - no filter

        $canDownloadCertificate = true;
        if ($user->hasRole('teacher')) {
            $canDownloadCertificate = $this->teacher && $this->teacher->is_supervisor;
        }

        // Search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('user', function ($uq) {
                    $uq->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%");
                })->orWhere('nis', 'like', "%{$this->search}%");
            });
        }

        // Status filter
        if ($this->statusFilter) {
            $query->where('pkl_status', $this->statusFilter);
        }

        // Class filter
        if ($this->classFilter) {
            $query->where('class_id', $this->classFilter);
        }

        $students = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get classes - filtered by school for school-admin/teacher
        if ($user->hasRole('school-admin') && $user->school_id) {
            $classes = \App\Models\SchoolClass::where('school_id', $user->school_id)
                ->where('is_active', true)->get();
        } elseif ($user->hasRole('teacher') && $this->teacher) {
            $classes = \App\Models\SchoolClass::where('school_id', $this->teacher->school_id)
                ->where('is_active', true)->get();
        } else {
            $classes = \App\Models\SchoolClass::where('is_active', true)->get();
        }

        return view('livewire.school.student-monitor', [
            'students' => $students,
            'classes' => $classes,
            'canDownloadCertificate' => $canDownloadCertificate,
        ])->layout('layouts.app');
    }
}
