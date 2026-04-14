<?php

namespace App\Livewire\School;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Placement;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceReport extends Component
{
    use WithPagination;

    public $teacher;
    public $dateFrom;
    public $dateTo;
    public $statusFilter = '';
    public $studentFilter = '';
    public $stats = [];

    public function mount()
    {
        $this->teacher = Teacher::where('user_id', Auth::id())->first();
        $this->dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = Carbon::now()->format('Y-m-d');
    }

    public function updatingDateFrom()
    {
        $this->resetPage();
    }

    public function calculateStats()
    {
        $user = Auth::user();

        $query = Attendance::whereBetween('date', [$this->dateFrom, $this->dateTo]);

        if ($user->hasRole('teacher') && $this->teacher) {
            $supervisedIds = Placement::where('supervisor_id', $this->teacher->id)->pluck('student_id');
            $query->whereIn('student_id', $supervisedIds);
        }

        $attendances = $query->get();

        $this->stats = [
            'total' => $attendances->count(),
            'present' => $attendances->where('status', 'present')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
            'permission' => $attendances->whereIn('status', ['sick', 'permission'])->count(),
        ];
    }

    public function render()
    {
        $this->calculateStats();

        $user = Auth::user();

        $query = Attendance::with(['student.user', 'placement.company'])
            ->whereBetween('date', [$this->dateFrom, $this->dateTo]);

        // Admin sees all, others are filtered
        if ($user->hasRole('admin')) {
            // No filter for admin - sees all attendance
        } elseif ($user->hasRole('teacher') && $this->teacher) {
            $supervisedIds = Placement::where('supervisor_id', $this->teacher->id)->pluck('student_id');
            $query->whereIn('student_id', $supervisedIds);
        } elseif ($user->hasRole('school-admin') && $user->school_id) {
            // Filter by school for school-admin
            $query->whereHas('student', function ($q) use ($user) {
                $q->where('school_id', $user->school_id);
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->studentFilter) {
            $query->where('student_id', $this->studentFilter);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(20);

        // Get students for filter dropdown
        $studentsQuery = Student::with('user')->whereHas('currentPlacement');
        if ($user->hasRole('admin')) {
            // Admin sees all students
        } elseif ($user->hasRole('teacher') && $this->teacher) {
            $supervisedIds = Placement::where('supervisor_id', $this->teacher->id)->pluck('student_id');
            $studentsQuery->whereIn('id', $supervisedIds);
        } elseif ($user->hasRole('school-admin') && $user->school_id) {
            $studentsQuery->where('school_id', $user->school_id);
        }
        $students = $studentsQuery->get();

        return view('livewire.school.attendance-report', [
            'attendances' => $attendances,
            'students' => $students,
        ])->layout('layouts.app');
    }
}
