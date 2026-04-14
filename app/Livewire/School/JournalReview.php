<?php

namespace App\Livewire\School;

use App\Models\Journal;
use App\Models\Teacher;
use App\Models\Placement;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class JournalReview extends Component
{
    use WithPagination;

    public $teacher;
    public $journal;
    public $isReviewing = false;
    public $feedback = '';
    public $statusFilter = 'submitted';

    protected $rules = [
        'feedback' => 'required|min:10',
    ];

    public function mount($id = null)
    {
        $this->teacher = Teacher::where('user_id', Auth::id())->first();

        if ($id) {
            $this->startReview($id);
        }
    }

    public function startReview($id)
    {
        $this->journal = Journal::with(['student.user', 'placement.company'])->find($id);
        $this->isReviewing = true;
        $this->feedback = '';
    }

    public function cancelReview()
    {
        $this->isReviewing = false;
        $this->journal = null;
        $this->feedback = '';
    }

    public function approveJournal()
    {
        $this->validate();

        $this->journal->update([
            'status' => 'reviewed',
            'supervisor_feedback' => $this->feedback,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        session()->flash('success', 'Jurnal berhasil disetujui!');
        $this->cancelReview();
    }

    public function requestRevision()
    {
        $this->validate();

        $this->journal->update([
            'status' => 'revision_needed',
            'supervisor_feedback' => $this->feedback,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        session()->flash('success', 'Permintaan revisi berhasil dikirim!');
        $this->cancelReview();
    }

    public function render()
    {
        $user = Auth::user();

        $query = Journal::with(['student.user', 'placement.company']);

        // Admin sees all, others are filtered
        if ($user->hasRole('admin')) {
            // No filter for admin - sees all journals
        } elseif ($user->hasRole('teacher') && $this->teacher) {
            // Filter by supervisor for teachers
            $supervisedIds = Placement::where('supervisor_id', $this->teacher->id)
                ->pluck('student_id');
            $query->whereIn('student_id', $supervisedIds);
        } elseif ($user->hasRole('school-admin') && $user->school_id) {
            // Filter by school for school-admin
            $query->whereHas('student', function ($q) use ($user) {
                $q->where('school_id', $user->school_id);
            });
        }

        // Status filter
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $journals = $query->orderBy('date', 'desc')->paginate(15);

        return view('livewire.school.journal-review', [
            'journals' => $journals,
        ])->layout('layouts.app');
    }
}
