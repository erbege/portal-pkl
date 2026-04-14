<?php

namespace App\Livewire\Student;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\Journal;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public $student;
    public $placement;
    public $todayAttendance;
    public $recentJournals;
    public $attendanceStats;
    public $journalStats;

    public function mount()
    {
        $this->student = Student::where('user_id', Auth::id())->first();

        if ($this->student) {
            $this->placement = $this->student->currentPlacement;

            if ($this->placement) {
                $this->todayAttendance = Attendance::where('student_id', $this->student->id)
                    ->where('date', today())
                    ->first();

                $this->recentJournals = Journal::where('student_id', $this->student->id)
                    ->orderBy('date', 'desc')
                    ->limit(5)
                    ->get();

                // Attendance statistics
                $this->attendanceStats = [
                    'present' => Attendance::where('student_id', $this->student->id)
                        ->where('status', 'present')
                        ->count(),
                    'late' => Attendance::where('student_id', $this->student->id)
                        ->where('status', 'late')
                        ->count(),
                    'absent' => Attendance::where('student_id', $this->student->id)
                        ->where('status', 'absent')
                        ->count(),
                    'permission' => Attendance::where('student_id', $this->student->id)
                        ->whereIn('status', ['sick', 'permission'])
                        ->count(),
                ];

                // Journal statistics  
                $this->journalStats = [
                    'total' => Journal::where('student_id', $this->student->id)->count(),
                    'pending' => Journal::where('student_id', $this->student->id)
                        ->where('status', 'submitted')
                        ->count(),
                    'reviewed' => Journal::where('student_id', $this->student->id)
                        ->where('status', 'reviewed')
                        ->count(),
                ];
            }
        }
    }

    public function render()
    {
        return view('livewire.student.dashboard')
            ->layout('layouts.app');
    }
}
