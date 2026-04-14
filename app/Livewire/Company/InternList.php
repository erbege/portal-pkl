<?php

namespace App\Livewire\Company;

use App\Models\Company;
use App\Models\Placement;
use App\Models\Attendance;
use App\Models\Journal;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class InternList extends Component
{
    use WithPagination;

    public $company;
    public $search = '';
    public $statusFilter = '';

    // Detail view
    public $selectedIntern = null;
    public $internStats = [];

    // Placement management modals
    public $showExtendModal = false;
    public $showTerminateModal = false;
    public $showCompleteModal = false;

    // Form fields
    public $newEndDate;
    public $extendReason = '';
    public $terminationReason = '';
    public $completionNotes = '';
    public $finalGrade = '';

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
    }

    public function viewIntern($id)
    {
        $this->selectedIntern = Placement::with([
            'student.user',
            'student.class',
            'student.school',
            'supervisor.user',
            'attendances',
            'journals',
            'assessments'
        ])->find($id);

        if ($this->selectedIntern) {
            $this->internStats = [
                'total_days' => $this->selectedIntern->attendances->count(),
                'present' => $this->selectedIntern->attendances->where('status', 'present')->count(),
                'late' => $this->selectedIntern->attendances->where('status', 'late')->count(),
                'absent' => $this->selectedIntern->attendances->where('status', 'absent')->count(),
                'sick' => $this->selectedIntern->attendances->where('status', 'sick')->count(),
                'permission' => $this->selectedIntern->attendances->where('status', 'permission')->count(),
                'journals' => $this->selectedIntern->journals->count(),
                'journals_reviewed' => $this->selectedIntern->journals->where('status', 'reviewed')->count(),
                'working_hours' => $this->selectedIntern->attendances->sum(function ($att) {
                    if ($att->check_in && $att->check_out) {
                        return Carbon::parse($att->check_in)->diffInHours(Carbon::parse($att->check_out));
                    }
                    return 0;
                }),
            ];
            $this->newEndDate = $this->selectedIntern->end_date->format('Y-m-d');
        }
    }

    public function closeDetail()
    {
        $this->selectedIntern = null;
        $this->resetModals();
    }

    protected function resetModals()
    {
        $this->showExtendModal = false;
        $this->showTerminateModal = false;
        $this->showCompleteModal = false;
        $this->extendReason = '';
        $this->terminationReason = '';
        $this->completionNotes = '';
        $this->finalGrade = '';
    }

    // Extend placement
    public function openExtendModal()
    {
        $this->showExtendModal = true;
        $this->newEndDate = $this->selectedIntern->end_date->addMonth()->format('Y-m-d');
    }

    public function extendPlacement()
    {
        $this->validate([
            'newEndDate' => 'required|date|after:' . $this->selectedIntern->end_date->format('Y-m-d'),
            'extendReason' => 'required|min:10',
        ], [
            'newEndDate.after' => 'Tanggal baru harus setelah tanggal akhir saat ini.',
            'extendReason.required' => 'Alasan perpanjangan wajib diisi.',
        ]);

        $this->selectedIntern->update([
            'end_date' => $this->newEndDate,
            'notes' => ($this->selectedIntern->notes ?? '') . "\n[Diperpanjang " . now()->format('d/m/Y') . "] " . $this->extendReason,
        ]);

        session()->flash('success', 'Masa PKL berhasil diperpanjang hingga ' . Carbon::parse($this->newEndDate)->format('d M Y'));
        $this->resetModals();
        $this->viewIntern($this->selectedIntern->id);
    }

    // Terminate placement
    public function openTerminateModal()
    {
        $this->showTerminateModal = true;
    }

    public function terminatePlacement()
    {
        $this->validate([
            'terminationReason' => 'required|min:10',
        ], [
            'terminationReason.required' => 'Alasan pemberhentian wajib diisi.',
        ]);

        $this->selectedIntern->update([
            'status' => 'terminated',
            'actual_end_date' => now(),
            'notes' => ($this->selectedIntern->notes ?? '') . "\n[Diberhentikan " . now()->format('d/m/Y') . "] " . $this->terminationReason,
        ]);

        // Update student status
        $this->selectedIntern->student->update(['pkl_status' => 'not_applied']);

        session()->flash('success', 'PKL telah diberhentikan.');
        $this->closeDetail();
    }

    // Complete placement
    public function openCompleteModal()
    {
        $this->showCompleteModal = true;
    }

    public function completePlacement()
    {
        $this->validate([
            'completionNotes' => 'nullable|string',
        ]);

        $this->selectedIntern->update([
            'status' => 'completed',
            'actual_end_date' => now(),
            'notes' => ($this->selectedIntern->notes ?? '') . "\n[Selesai " . now()->format('d/m/Y') . "] " . ($this->completionNotes ?: 'PKL selesai dengan baik.'),
        ]);

        // Update student status
        $this->selectedIntern->student->update(['pkl_status' => 'completed']);

        session()->flash('success', 'PKL telah ditandai selesai! Siswa dapat mengunduh sertifikat.');
        $this->closeDetail();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public $schoolFilter = '';

    public function updatingSchoolFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        if (!$this->company) {
            $interns = collect([]);
        } else {
            $query = Placement::select('placements.*')
                ->join('students', 'placements.student_id', '=', 'students.id')
                ->join('schools', 'students.school_id', '=', 'schools.id')
                ->with(['student.user', 'student.class', 'supervisor.user'])
                ->where('placements.company_id', $this->company->id);

            if ($this->search) {
                $query->whereHas('student.user', function ($q) {
                    $q->where('name', 'like', "%{$this->search}%");
                });
            }

            if ($this->statusFilter) {
                $query->where('placements.status', $this->statusFilter);
            }

            if ($this->schoolFilter) {
                $query->where('students.school_id', $this->schoolFilter);
            }

            $interns = $query->orderBy('placements.start_date', 'desc')
                ->paginate(12);
        }

        // Get unique schools from company placements
        $schools = collect([]);
        if ($this->company) {
            $schoolIds = \App\Models\Placement::where('company_id', $this->company->id)
                ->join('students', 'placements.student_id', '=', 'students.id')
                ->distinct()
                ->pluck('students.school_id');

            $schools = \App\Models\School::whereIn('id', $schoolIds)
                ->orderBy('name')
                ->get();
        }

        return view('livewire.company.intern-list', [
            'interns' => $interns,
            'schools' => $schools,
        ])->layout('layouts.app');
    }
}

