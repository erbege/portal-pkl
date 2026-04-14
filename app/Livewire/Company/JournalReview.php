<?php

namespace App\Livewire\Company;

use App\Models\Company;
use App\Models\Journal;
use App\Models\Placement;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class JournalReview extends Component
{
    use WithPagination;

    public $company;
    public $statusFilter = '';
    public $studentFilter = '';

    // Review
    public $isReviewing = false;
    public $selectedJournal = null;
    public $feedback = '';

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
        $this->selectedJournal = Journal::with(['student.user', 'placement.company'])->find($id);
        $this->feedback = $this->selectedJournal->mentor_feedback ?? '';
    }

    public function cancelReview()
    {
        $this->isReviewing = false;
        $this->selectedJournal = null;
        $this->feedback = '';
    }

    public function approveJournal()
    {
        $this->selectedJournal->update([
            'mentor_feedback' => $this->feedback,
            'status' => 'reviewed',
            'reviewed_at' => now(),
            'reviewed_by' => Auth::id(),
        ]);

        session()->flash('success', 'Jurnal berhasil disetujui.');
        $this->cancelReview();
    }

    public function requestRevision()
    {
        $this->validate([
            'feedback' => 'required|min:10',
        ], [
            'feedback.required' => 'Feedback wajib diisi untuk minta revisi.',
            'feedback.min' => 'Feedback minimal 10 karakter.',
        ]);

        $this->selectedJournal->update([
            'mentor_feedback' => $this->feedback,
            'status' => 'revision_needed',
        ]);

        session()->flash('success', 'Permintaan revisi telah dikirim.');
        $this->cancelReview();
    }

    public function render()
    {
        $students = collect([]);
        $journals = collect([]);

        if ($this->company) {
            $placementIds = Placement::where('company_id', $this->company->id)
                ->where('status', 'active')
                ->pluck('id');

            $query = Journal::with(['student.user', 'placement'])
                ->whereIn('placement_id', $placementIds);

            if ($this->statusFilter) {
                $query->where('status', $this->statusFilter);
            }

            if ($this->studentFilter) {
                $query->where('student_id', $this->studentFilter);
            }

            $journals = $query->orderBy('date', 'desc')->paginate(10);

            // Get students for filter dropdown
            $students = Placement::with('student.user')
                ->where('company_id', $this->company->id)
                ->where('status', 'active')
                ->get()
                ->pluck('student');
        }

        return view('livewire.company.journal-review', [
            'journals' => $journals,
            'students' => $students,
        ])->layout('layouts.app');
    }
}
