<?php

namespace App\Livewire\School;

use App\Models\DispensationRequest;
use App\Models\Student;
use App\Models\Company;
use App\Models\School;
use App\Models\Teacher;
use App\Notifications\DispensationNotification;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class DispensationManagement extends Component
{
    use WithPagination, WithFileUploads;

    public $school;
    public $search = '';
    public $statusFilter = '';

    // Form modal
    public $showModal = false;
    public $editMode = false;
    public $selectedRequest = null;

    // Form fields
    public $company_id = '';
    public $start_date = '';
    public $end_date = '';
    public $reason = '';
    public $description = '';
    public $attachment;
    public $selectedStudentIds = [];

    // Available options
    public $companies = [];
    public $availableStudents = [];

    // Detail modal
    public $showDetailModal = false;
    public $detailRequest = null;

    // Cancel confirmation modal
    public $showCancelModal = false;
    public $cancelRequestId = null;

    // Access control
    public $canManage = false;

    protected $rules = [
        'company_id' => 'required|exists:companies,id',
        'start_date' => 'required|date|after_or_equal:today',
        'end_date' => 'required|date|after_or_equal:start_date',
        'reason' => 'required|min:5|max:255',
        'description' => 'nullable|string',
        'selectedStudentIds' => 'required|array|min:1',
        'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ];

    protected $messages = [
        'company_id.required' => 'Perusahaan harus dipilih',
        'start_date.required' => 'Tanggal mulai harus diisi',
        'end_date.required' => 'Tanggal selesai harus diisi',
        'reason.required' => 'Alasan dispensasi harus diisi',
        'selectedStudentIds.required' => 'Pilih minimal 1 siswa',
        'selectedStudentIds.min' => 'Pilih minimal 1 siswa',
    ];

    public function mount()
    {
        $user = Auth::user();

        if ($user->hasRole('teacher')) {
            $teacher = Teacher::where('user_id', $user->id)->first();
            $this->school = $teacher?->school;
            // Teachers can only view, not manage
            $this->canManage = false;
        } elseif ($user->hasRole('school-admin') && $user->school_id) {
            $this->school = School::find($user->school_id);
            // School admin can manage dispensations
            $this->canManage = true;
        } elseif ($user->hasRole('admin')) {
            // Admin can select any school - default to first
            $this->school = School::first();
            $this->canManage = true;
        }

        if ($this->canManage) {
            $this->loadCompanies();
        }
    }

    protected function loadCompanies()
    {
        if (!$this->school)
            return;

        // Get companies that have students from this school (regardless of active status for now to debug)
        $this->companies = Company::whereHas('placements', function ($q) {
            $q->whereHas('student', function ($sq) {
                $sq->where('school_id', $this->school->id);
            });
        })->get();
    }

    public function updatedCompanyId($value)
    {
        $this->loadStudentsForCompany();
    }

    protected function loadStudentsForCompany()
    {
        if (!$this->company_id || !$this->school) {
            $this->availableStudents = [];
            return;
        }

        // Get students from this school at selected company (regardless of active status)
        $this->availableStudents = Student::with(['user', 'class']) // Load class relationship
            ->where('school_id', $this->school->id)
            ->whereHas('placements', function ($q) { // Changed currentPlacement to placements
                $q->where('company_id', $this->company_id);
                //->where('status', 'active'); // Relaxed constraint
            })
            ->get();
    }

    public function openCreateModal()
    {
        if (!$this->canManage) {
            return;
        }

        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->selectedRequest = null;
        $this->company_id = '';
        $this->start_date = '';
        $this->end_date = '';
        $this->reason = '';
        $this->description = '';
        $this->attachment = null;
        $this->selectedStudentIds = [];
        $this->availableStudents = [];
        $this->resetValidation();
    }

    public function save()
    {
        if (!$this->canManage) {
            return;
        }

        $this->validate();

        $attachmentPath = null;
        if ($this->attachment) {
            $attachmentPath = $this->attachment->store('dispensation-attachments', 's3');
        }

        $dispensation = DispensationRequest::create([
            'school_id' => $this->school->id,
            'company_id' => $this->company_id,
            'created_by' => Auth::id(),
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'reason' => $this->reason,
            'description' => $this->description,
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);

        // Attach students
        $dispensation->students()->attach($this->selectedStudentIds);

        // Send notifications
        $this->sendNotifications($dispensation);

        session()->flash('success', 'Pengajuan dispensasi berhasil dikirim.');
        $this->closeModal();
    }

    protected function sendNotifications(DispensationRequest $dispensation)
    {
        $dispensation->load(['school', 'company', 'students.user', 'creator']);

        // Notify company admin
        $company = $dispensation->company;
        if ($company->user) {
            $company->user->notify(new DispensationNotification($dispensation, 'company'));
        }

        // Notify students
        foreach ($dispensation->students as $student) {
            if ($student->user) {
                $student->user->notify(new DispensationNotification($dispensation, 'student'));
            }
        }
    }

    public function showDetail($id)
    {
        $this->detailRequest = DispensationRequest::with(['school', 'company', 'students.user', 'creator', 'approver'])
            ->find($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->detailRequest = null;
    }

    public function confirmCancel($id)
    {
        if (!$this->canManage) {
            return;
        }

        $this->cancelRequestId = $id;
        $this->showCancelModal = true;
    }

    public function closeCancelModal()
    {
        $this->showCancelModal = false;
        $this->cancelRequestId = null;
    }

    public function cancelRequest()
    {
        if (!$this->canManage) {
            session()->flash('error', 'Anda tidak memiliki izin untuk membatalkan pengajuan.');
            return;
        }

        $request = DispensationRequest::where('school_id', $this->school->id)
            ->where('id', $this->cancelRequestId)
            ->where('status', 'pending')
            ->first();

        if (!$request) {
            session()->flash('error', 'Pengajuan tidak ditemukan atau sudah diproses.');
            $this->closeCancelModal();
            return;
        }

        $request->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => Auth::id(),
        ]);

        session()->flash('success', 'Pengajuan dispensasi berhasil dibatalkan.');
        $this->closeCancelModal();
        $this->closeDetailModal();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $requests = collect([]);

        if ($this->school) {
            $query = DispensationRequest::with(['company', 'students.user', 'creator'])
                ->where('school_id', $this->school->id);

            if ($this->statusFilter) {
                $query->where('status', $this->statusFilter);
            }

            if ($this->search) {
                $query->where(function ($q) {
                    $q->where('reason', 'like', "%{$this->search}%")
                        ->orWhereHas('company', function ($cq) {
                            $cq->where('name', 'like', "%{$this->search}%");
                        });
                });
            }

            $requests = $query->orderBy('created_at', 'desc')->paginate(10);
        }

        return view('livewire.school.dispensation-management', [
            'requests' => $requests,
        ])->layout('layouts.app');
    }
}
