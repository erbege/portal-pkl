<?php

namespace App\Livewire\Student;

use App\Models\Student;
use App\Models\Journal;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class JournalList extends Component
{
    use WithPagination;

    public $student;
    public $placement;
    public $statusFilter = '';
    public $search = '';

    // Print modal
    public $showPrintModal = false;
    public $printDate;

    public function mount()
    {
        $this->student = Student::where('user_id', Auth::id())->first();

        if ($this->student) {
            // Use latestPlacement to include completed placements (currentPlacement only returns active)
            $this->placement = $this->student->latestPlacement;
        }

        $this->printDate = now()->format('Y-m-d');
    }

    public function openPrintModal()
    {
        $this->printDate = now()->format('Y-m-d');
        $this->showPrintModal = true;
    }

    public function closePrintModal()
    {
        $this->showPrintModal = false;
    }

    public function getPrintUrl()
    {
        if ($this->placement) {
            return route('reports.preview.journal', ['placementId' => $this->placement->id, 'date' => $this->printDate]);
        }
        return '#';
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function deleteJournal($id)
    {
        $journal = Journal::where('student_id', $this->student->id)
            ->where('status', 'draft')
            ->find($id);

        if ($journal) {
            $journal->delete();
            session()->flash('success', 'Draft jurnal berhasil dihapus.');
        }
    }

    public function render()
    {
        $journals = collect();

        if ($this->student) {
            $query = Journal::where('student_id', $this->student->id)
                ->orderBy('date', 'desc');

            if ($this->statusFilter) {
                $query->where('status', $this->statusFilter);
            }

            if ($this->search) {
                $query->where('activities', 'like', "%{$this->search}%");
            }

            $journals = $query->paginate(10);
        }

        return view('livewire.student.journal-list', [
            'journals' => $journals
        ])->layout('layouts.app');
    }
}
