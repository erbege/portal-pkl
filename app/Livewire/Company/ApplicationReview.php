<?php

namespace App\Livewire\Company;

use App\Models\Company;
use App\Models\PklApplication;
use App\Models\Placement;
use App\Models\Teacher;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class ApplicationReview extends Component
{
    use WithPagination;

    public $company;
    public $statusFilter = '';

    // Review modal
    public $isReviewing = false;
    public $selectedApplication = null;
    public $reviewNotes = '';
    public $assignedMentorId = null;

    public function mount()
    {
        $user = Auth::user();
        $this->company = Company::where('user_id', $user->id)->first();

        if (!$this->company && $user->hasRole('company-mentor')) {
            if ($user->company_id) {
                $this->company = Company::find($user->company_id);
            }
            if (!$this->company) {
                $this->company = Company::whereHas('placements', function ($q) use ($user) {
                    $q->where('company_mentor_id', $user->id);
                })->first();
            }
        }
    }

    public function startReview($id)
    {
        $this->isReviewing = true;
        $this->selectedApplication = PklApplication::with([
            'student.user',
            'student.class',
            'student.school',
            'supervisor.user'
        ])->find($id);
        $this->reviewNotes = '';
        $this->assignedMentorId = null;
    }

    public function cancelReview()
    {
        $this->isReviewing = false;
        $this->selectedApplication = null;
    }

    public function acceptApplication()
    {
        if (!$this->selectedApplication)
            return;

        // Update application status
        $this->selectedApplication->update([
            'status' => 'accepted',
            'company_notes' => $this->reviewNotes,
            'company_reviewed_at' => now(),
            'company_reviewed_by' => Auth::id(),
        ]);

        // Create placement
        $placement = Placement::create([
            'application_id' => $this->selectedApplication->id,
            'student_id' => $this->selectedApplication->student_id,
            'company_id' => $this->company->id,
            'supervisor_id' => $this->selectedApplication->supervisor_id,
            'company_mentor_id' => $this->assignedMentorId ?? Auth::id(),
            'start_date' => $this->selectedApplication->start_date,
            'end_date' => $this->selectedApplication->end_date,
            'status' => 'active',
        ]);

        // Update student status
        $this->selectedApplication->student->update(['pkl_status' => 'in_progress']);

        // Send notification to student
        \App\Services\NotificationService::applicationCompanyApproved(
            $this->selectedApplication->load(['student.user', 'company'])
        );
        \App\Services\NotificationService::placementStarted(
            $placement->load(['student.user', 'company'])
        );

        session()->flash('success', 'Lamaran diterima! Siswa telah terdaftar sebagai peserta magang.');
        $this->cancelReview();
    }

    public function rejectApplication()
    {
        if (!$this->selectedApplication)
            return;

        $this->selectedApplication->update([
            'status' => 'rejected',
            'company_notes' => $this->reviewNotes ?: 'Ditolak oleh perusahaan.',
            'company_reviewed_at' => now(),
            'company_reviewed_by' => Auth::id(),
        ]);

        // Update student status back to not applied
        $this->selectedApplication->student->update(['pkl_status' => 'not_applied']);

        // Send notification to student
        \App\Services\NotificationService::applicationRejected(
            $this->selectedApplication->load(['student.user', 'company']),
            'company',
            $this->reviewNotes ?: 'Ditolak oleh perusahaan.'
        );

        session()->flash('success', 'Lamaran telah ditolak.');
        $this->cancelReview();
    }

    public $schoolFilter = '';
    public $dateFilter = '';

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingSchoolFilter()
    {
        $this->resetPage();
    }

    public function updatingDateFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        if (!$this->company) {
            $applications = collect([]);
        } else {
            $query = PklApplication::select('pkl_applications.*')
                ->join('students', 'pkl_applications.student_id', '=', 'students.id')
                ->join('schools', 'students.school_id', '=', 'schools.id')
                ->with(['student.user', 'student.class', 'student.school', 'supervisor.user'])
                ->where('pkl_applications.company_id', $this->company->id);

            if ($this->statusFilter) {
                $query->where('pkl_applications.status', $this->statusFilter);
            } else {
                // Default: show only pending (school_approved), accepted, rejected
                $query->whereIn('pkl_applications.status', ['school_approved', 'accepted', 'rejected']);
            }

            if ($this->schoolFilter) {
                $query->where('students.school_id', $this->schoolFilter);
            }

            if ($this->dateFilter) {
                $query->whereDate('pkl_applications.applied_date', $this->dateFilter);
            }

            $applications = $query->orderBy('pkl_applications.applied_date', 'desc')
                ->paginate(10);
        }

        // Get unique schools from company applications
        $schools = collect([]);
        if ($this->company) {
            $schoolIds = \App\Models\PklApplication::where('company_id', $this->company->id)
                ->join('students', 'pkl_applications.student_id', '=', 'students.id')
                ->distinct()
                ->pluck('students.school_id');

            $schools = \App\Models\School::whereIn('id', $schoolIds)
                ->orderBy('name')
                ->get();
        }

        return view('livewire.company.application-review', [
            'applications' => $applications,
            'schools' => $schools,
        ])->layout('layouts.app');
    }
}
