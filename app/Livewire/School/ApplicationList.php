<?php

namespace App\Livewire\School;

use App\Models\PklApplication;
use App\Models\Placement;
use App\Models\Student;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class ApplicationList extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $selectedApplication;
    public $isReviewing = false;
    public $reviewNotes = '';

    public $supervisor_id = '';

    /**
     * Reset pagination when filter changes
     */
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function startReview($id)
    {
        $this->selectedApplication = PklApplication::with(['student.user', 'company', 'supervisor.user'])->find($id);
        $this->isReviewing = true;
        $this->reviewNotes = '';
        $this->supervisor_id = $this->selectedApplication->supervisor_id ?? '';
    }

    public function cancelReview()
    {
        $this->isReviewing = false;
        $this->selectedApplication = null;
        $this->reviewNotes = '';
        $this->supervisor_id = '';
    }

    public function approveApplication()
    {
        if (!$this->selectedApplication)
            return;

        $this->validate([
            'supervisor_id' => 'required|exists:teachers,id',
        ], [
            'supervisor_id.required' => 'Pilih guru pembimbing.',
        ]);

        $this->selectedApplication->update([
            'status' => 'school_approved',
            'school_notes' => $this->reviewNotes,
            'supervisor_id' => $this->supervisor_id,
            'reviewed_by_school' => Auth::id(),
            'school_reviewed_at' => now(),
        ]);

        // Update student status
        $this->selectedApplication->student->update(['pkl_status' => 'pending']);

        // Send notification to company
        \App\Services\NotificationService::applicationSchoolApproved(
            $this->selectedApplication->load(['student.user', 'company.user'])
        );

        session()->flash('success', 'Pengajuan PKL disetujui dan diteruskan ke perusahaan!');
        $this->cancelReview();
    }

    public function rejectApplication()
    {
        if (!$this->selectedApplication)
            return;

        $this->validate(['reviewNotes' => 'required|min:10']);

        $this->selectedApplication->update([
            'status' => 'school_rejected',
            'school_notes' => $this->reviewNotes,
            'reviewed_by_school' => Auth::id(),
            'school_reviewed_at' => now(),
        ]);

        // Send notification to student
        \App\Services\NotificationService::applicationRejected(
            $this->selectedApplication->load(['student.user', 'company']),
            'school',
            $this->reviewNotes
        );

        session()->flash('success', 'Pengajuan PKL ditolak.');
        $this->cancelReview();
    }

    public function render()
    {
        $user = Auth::user();
        $query = PklApplication::with(['student.user', 'company', 'supervisor.user']);

        // Admin sees all, school-admin sees only their school
        if ($user->hasRole('admin')) {
            // No filter - admin sees all
        } elseif ($user->hasRole('school-admin') && $user->school_id) {
            $query->whereHas('student', function ($q) use ($user) {
                $q->where('school_id', $user->school_id);
            });
        } elseif ($user->hasRole('teacher')) {
            $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();
            if ($teacher) {
                $query->whereHas('student', function ($q) use ($teacher) {
                    $q->where('school_id', $teacher->school_id);
                });
            }
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        // Search by student name or company name
        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('student.user', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                })->orWhereHas('company', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                });
            });
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get available supervisors from user's school
        $school = null;
        if ($user->hasRole('school-admin') && $user->school_id) {
            $school = \App\Models\School::find($user->school_id);
        } elseif ($user->hasRole('teacher')) {
            $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();
            $school = $teacher?->school;
        } elseif ($user->hasRole('admin')) {
            $school = \App\Models\School::first(); // Fallback for admin
        }

        $teachers = \App\Models\Teacher::with('user')
            ->where('school_id', $school?->id)
            ->where('is_supervisor', true)
            ->where('is_active', true)
            ->get();

        return view('livewire.school.application-list', [
            'applications' => $applications,
            'teachers' => $teachers,
        ])->layout('layouts.app');
    }
}
