<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\School;
use App\Models\Company;
use App\Models\Placement;
use App\Models\PklApplication;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\Assessment;
use Livewire\Component;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $stats = [];
    public $recentApplications = [];
    public $applicationStatusChart = [];
    public $monthlyAttendance = [];
    public $topCompanies = [];

    public function mount()
    {
        $this->loadStats();
        $this->loadRecentApplications();
        $this->loadChartData();
        $this->loadTopCompanies();
    }

    protected function loadStats()
    {
        $this->stats = [
            'total_users' => User::count(),
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_schools' => School::count(),
            'total_companies' => Company::count(),
            'active_placements' => Placement::where('status', 'active')->count(),
            'completed_placements' => Placement::where('status', 'completed')->count(),
            'pending_applications' => PklApplication::where('status', 'pending')->count(),
            'today_attendance' => Attendance::whereDate('date', Carbon::today())->count(),
            'total_journals' => Journal::count(),
            'pending_journals' => Journal::where('status', 'submitted')->count(),
            'total_assessments' => Assessment::count(),
        ];
    }

    protected function loadRecentApplications()
    {
        $this->recentApplications = PklApplication::with(['student.user', 'company'])
            ->orderBy('applied_date', 'desc')
            ->limit(5)
            ->get();
    }

    protected function loadChartData()
    {
        // Application status distribution
        $this->applicationStatusChart = [
            'pending' => PklApplication::where('status', 'pending')->count(),
            'school_approved' => PklApplication::where('status', 'school_approved')->count(),
            'accepted' => PklApplication::where('status', 'accepted')->count(),
            'rejected' => PklApplication::where('status', 'rejected')->count(),
        ];

        // Monthly attendance for current year
        $this->monthlyAttendance = [];
        for ($i = 1; $i <= 12; $i++) {
            $this->monthlyAttendance[] = Attendance::whereYear('date', now()->year)
                ->whereMonth('date', $i)
                ->count();
        }
    }

    protected function loadTopCompanies()
    {
        $this->topCompanies = Company::withCount('placements')
            ->orderBy('placements_count', 'desc')
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.admin.dashboard')
            ->layout('layouts.app');
    }
}
