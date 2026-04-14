<?php

namespace App\Livewire\Company;

use App\Models\Company;
use App\Models\Placement;
use App\Models\Attendance;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceVerification extends Component
{
    use WithPagination;

    public $company;
    public $dateFilter;
    public $studentFilter = '';
    public $statusFilter = '';

    public function updatingStudentFilter()
    {
        $this->resetPage();
    }

    // Verification modal
    public $selectedAttendance = null;
    public $verificationNotes = '';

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

        $this->dateFilter = now()->format('Y-m-d');
    }

    public function selectAttendance($id)
    {
        $this->selectedAttendance = Attendance::with(['student.user', 'placement'])->find($id);
        $this->verificationNotes = $this->selectedAttendance->verification_notes ?? '';
    }

    public function closeModal()
    {
        $this->selectedAttendance = null;
        $this->verificationNotes = '';
    }

    public function verifyAttendance($status = null)
    {
        if (!$this->selectedAttendance)
            return;

        $updateData = [
            'verified_at' => now(),
            'verified_by' => Auth::id(),
            'verification_notes' => $this->verificationNotes,
        ];

        if ($status) {
            $updateData['status'] = $status;
        }

        $this->selectedAttendance->update($updateData);

        session()->flash('success', 'Kehadiran berhasil diverifikasi.');
        $this->closeModal();
    }

    public function markAbsent($attendanceId)
    {
        $attendance = Attendance::find($attendanceId);
        if ($attendance) {
            $attendance->update([
                'status' => 'absent',
                'verified_at' => now(),
                'verified_by' => Auth::id(),
            ]);
            session()->flash('success', 'Status diubah menjadi tidak hadir.');
        }
    }

    public function render()
    {
        $students = collect([]);
        $attendances = collect([]);

        if ($this->company) {
            $placementIds = Placement::where('company_id', $this->company->id)
                ->where('status', 'active')
                ->pluck('id');

            $query = Attendance::with(['student.user', 'placement', 'verifier'])
                ->whereIn('placement_id', $placementIds);

            if ($this->dateFilter) {
                $query->whereDate('date', $this->dateFilter);
            }

            if ($this->studentFilter) {
                $query->whereHas('student.user', function ($q) {
                    $q->where('name', 'like', '%' . $this->studentFilter . '%');
                });
            }

            if ($this->statusFilter) {
                $query->where('status', $this->statusFilter);
            }

            $attendances = $query->orderBy('date', 'desc')->orderBy('check_in', 'desc')->paginate(15);
        }

        return view('livewire.company.attendance-verification', [
            'attendances' => $attendances,
            'students' => $students,
        ])->layout('layouts.app');
    }
}
