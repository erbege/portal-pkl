<?php

namespace App\Livewire\Company;

use App\Models\Company;
use App\Models\Placement;
use App\Models\PklApplication;
use App\Models\Attendance;
use App\Models\Assessment;
use App\Models\Journal;
use App\Models\DispensationRequest;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $company;
    public $stats = [];
    public $pendingApplications = [];
    public $activeInterns = [];
    public $todayAttendance = [];
    public $pendingJournals = [];
    public $weeklyAttendance = [];
    public $internProgress = [];

    // New analytics data
    public $monthlyTrends = [];
    public $attendanceDistribution = [];
    public $assessmentScores = [];
    public $journalStats = [];

    public function mount()
    {
        $user = Auth::user();
        $this->company = Company::where('user_id', $user->id)->first();

        if (!$this->company && $user->hasRole('company-mentor')) {
            // First check company_id on user (set when mentor is created)
            if ($user->company_id) {
                $this->company = Company::find($user->company_id);
            }
            // Fallback to placements if company_id not set
            if (!$this->company) {
                $this->company = Company::whereHas('placements', function ($q) use ($user) {
                    $q->where('company_mentor_id', $user->id);
                })->first();
            }
        }

        if ($this->company) {
            $this->loadStats();
            $this->loadPendingApplications();
            $this->loadActiveInterns();
            $this->loadTodayAttendance();
            $this->loadPendingJournals();
            $this->loadWeeklyAttendance();
            $this->loadInternProgress();

            // Load new analytics
            $this->loadMonthlyTrends();
            $this->loadAttendanceDistribution();
            $this->loadAssessmentScores();
            $this->loadJournalStats();
        }
    }

    protected function loadStats()
    {
        $this->stats = [
            'total_quota' => $this->company->pkl_quota,
            'available_quota' => $this->company->available_quota,
            'active_interns' => Placement::where('company_id', $this->company->id)
                ->where('status', 'active')
                ->count(),
            'pending_applications' => PklApplication::where('company_id', $this->company->id)
                ->where('status', 'school_approved')
                ->count(),
            'completed_interns' => Placement::where('company_id', $this->company->id)
                ->where('status', 'completed')
                ->count(),
            'pending_dispensations' => DispensationRequest::where('company_id', $this->company->id)
                ->where('status', 'pending')
                ->count(),
            'today_present' => 0,
            'pending_journals' => 0,
        ];
    }

    protected function loadPendingApplications()
    {
        $this->pendingApplications = PklApplication::with(['student.user', 'student.class'])
            ->where('company_id', $this->company->id)
            ->where('status', 'school_approved')
            ->orderBy('applied_date')
            ->limit(5)
            ->get();
    }

    protected function loadActiveInterns()
    {
        $this->activeInterns = Placement::with(['student.user', 'supervisor.user'])
            ->where('company_id', $this->company->id)
            ->where('status', 'active')
            ->get();
    }

    protected function loadTodayAttendance()
    {
        $placementIds = Placement::where('company_id', $this->company->id)
            ->where('status', 'active')
            ->pluck('id');

        $this->todayAttendance = Attendance::with(['student.user'])
            ->whereIn('placement_id', $placementIds)
            ->whereDate('date', Carbon::today())
            ->get();

        $this->stats['today_present'] = $this->todayAttendance->where('status', 'present')->count();
    }

    protected function loadPendingJournals()
    {
        $placementIds = Placement::where('company_id', $this->company->id)
            ->where('status', 'active')
            ->pluck('id');

        $this->pendingJournals = Journal::with(['student.user'])
            ->whereIn('placement_id', $placementIds)
            ->where('status', 'submitted')
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        $this->stats['pending_journals'] = $this->pendingJournals->count();
    }

    protected function loadWeeklyAttendance()
    {
        $placementIds = Placement::where('company_id', $this->company->id)
            ->where('status', 'active')
            ->pluck('id');

        $this->weeklyAttendance = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayAttendance = Attendance::whereIn('placement_id', $placementIds)
                ->whereDate('date', $date)
                ->get();

            $this->weeklyAttendance[] = [
                'day' => $date->translatedFormat('D'),
                'date' => $date->format('d/m'),
                'present' => $dayAttendance->where('status', 'present')->count(),
                'late' => $dayAttendance->where('status', 'late')->count(),
                'absent' => $dayAttendance->whereIn('status', ['absent', 'sick', 'permission'])->count(),
            ];
        }
    }

    protected function loadInternProgress()
    {
        $this->internProgress = Placement::with(['student.user'])
            ->where('company_id', $this->company->id)
            ->where('status', 'active')
            ->get()
            ->map(function ($p) {
                return [
                    'name' => $p->student->user->name ?? 'Unknown',
                    'progress' => $p->progress_percentage,
                    'remaining' => $p->remaining_days,
                ];
            });
    }

    // NEW: Monthly attendance trends (last 4 weeks)
    protected function loadMonthlyTrends()
    {
        $placementIds = Placement::where('company_id', $this->company->id)
            ->whereIn('status', ['active', 'completed'])
            ->pluck('id');

        $this->monthlyTrends = [];
        for ($i = 3; $i >= 0; $i--) {
            $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
            $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();

            $weekAttendance = Attendance::whereIn('placement_id', $placementIds)
                ->whereBetween('date', [$startOfWeek, $endOfWeek])
                ->get();

            $total = $weekAttendance->count();
            $present = $weekAttendance->where('status', 'present')->count();
            $rate = $total > 0 ? round(($present / $total) * 100) : 0;

            $this->monthlyTrends[] = [
                'week' => 'Minggu ' . ($startOfWeek->weekOfMonth),
                'label' => $startOfWeek->format('d/m') . '-' . $endOfWeek->format('d/m'),
                'total' => $total,
                'present' => $present,
                'rate' => $rate,
            ];
        }
    }

    // NEW: Overall attendance distribution (pie/donut chart data)
    protected function loadAttendanceDistribution()
    {
        $placementIds = Placement::where('company_id', $this->company->id)
            ->whereIn('status', ['active', 'completed'])
            ->pluck('id');

        // Get attendance for current month
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $allAttendance = Attendance::whereIn('placement_id', $placementIds)
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->get();

        $this->attendanceDistribution = [
            'present' => $allAttendance->where('status', 'present')->count(),
            'late' => $allAttendance->where('status', 'late')->count(),
            'absent' => $allAttendance->where('status', 'absent')->count(),
            'sick' => $allAttendance->where('status', 'sick')->count(),
            'permission' => $allAttendance->where('status', 'permission')->count(),
        ];
    }

    // NEW: Assessment scores for completed placements
    protected function loadAssessmentScores()
    {
        $placementIds = Placement::where('company_id', $this->company->id)
            ->whereIn('status', ['active', 'completed'])
            ->pluck('id');

        $assessments = Assessment::whereIn('placement_id', $placementIds)
            ->where('assessor_type', 'mentor')
            ->get();

        $this->assessmentScores = [
            'count' => $assessments->count(),
            'grades' => [
                'A' => $assessments->where('grade', 'A')->count(),
                'B' => $assessments->where('grade', 'B')->count(),
                'C' => $assessments->where('grade', 'C')->count(),
                'D' => $assessments->where('grade', 'D')->count(),
                'E' => $assessments->where('grade', 'E')->count(),
            ],
            'averages' => [
                'attitude' => round($assessments->avg(function ($a) {
                    return ($a->discipline_score + $a->responsibility_score + $a->cooperation_score + $a->initiative_score + $a->attendance_score) / 5;
                }) ?? 0),
                'skill' => round($assessments->avg(function ($a) {
                    return ($a->technical_skill_score + $a->communication_score + $a->problem_solving_score + $a->work_quality_score + $a->work_speed_score) / 5;
                }) ?? 0),
                'knowledge' => round($assessments->avg(function ($a) {
                    return ($a->knowledge_score + $a->application_score) / 2;
                }) ?? 0),
            ],
        ];
    }

    // NEW: Journal statistics
    protected function loadJournalStats()
    {
        $placementIds = Placement::where('company_id', $this->company->id)
            ->whereIn('status', ['active', 'completed'])
            ->pluck('id');

        $journals = Journal::whereIn('placement_id', $placementIds)->get();

        $this->journalStats = [
            'total' => $journals->count(),
            'draft' => $journals->where('status', 'draft')->count(),
            'submitted' => $journals->where('status', 'submitted')->count(),
            'reviewed' => $journals->where('status', 'reviewed')->count(),
            'revision' => $journals->where('status', 'revision')->count(),
        ];
    }

    public function render()
    {
        return view('livewire.company.dashboard')
            ->layout('layouts.app');
    }
}
