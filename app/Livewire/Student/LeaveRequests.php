<?php

namespace App\Livewire\Student;

use App\Models\LeaveRequest;
use App\Models\Placement;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class LeaveRequests extends Component
{
    use WithPagination, WithFileUploads;

    public $student;
    public $placement;

    // Form modal
    public $showModal = false;
    public $editMode = false;
    public $selectedRequest = null;

    // Form fields
    public $start_date;
    public $end_date;
    public $type = 'personal';
    public $reason = '';
    public $attachment;

    // Delete modal
    public $showDeleteModal = false;
    public $requestToDelete = null;

    protected $rules = [
        'start_date' => 'required|date|after_or_equal:today',
        'end_date' => 'required|date|after_or_equal:start_date',
        'type' => 'required|in:sick,personal,family,other',
        'reason' => 'required|min:10',
        'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ];

    protected $messages = [
        'start_date.required' => 'Tanggal mulai harus diisi',
        'start_date.after_or_equal' => 'Tanggal mulai minimal hari ini',
        'end_date.required' => 'Tanggal selesai harus diisi',
        'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai',
        'reason.required' => 'Alasan izin harus diisi',
        'reason.min' => 'Alasan minimal 10 karakter',
    ];

    public function mount()
    {
        $user = Auth::user();
        $this->student = \App\Models\Student::where('user_id', $user->id)->first();

        if ($this->student) {
            $this->placement = Placement::where('student_id', $this->student->id)
                ->whereIn('status', ['active'])
                ->first();
        }
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $request = LeaveRequest::find($id);
        if (!$request || $request->status !== 'pending') {
            session()->flash('error', 'Pengajuan tidak dapat diedit.');
            return;
        }

        $this->selectedRequest = $request;
        $this->editMode = true;
        $this->start_date = $request->start_date->format('Y-m-d');
        $this->end_date = $request->end_date->format('Y-m-d');
        $this->type = $request->type;
        $this->reason = $request->reason;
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
        $this->start_date = '';
        $this->end_date = '';
        $this->type = 'personal';
        $this->reason = '';
        $this->attachment = null;
        $this->resetValidation();
    }

    public function save()
    {
        if (!$this->placement) {
            session()->flash('error', 'Anda belum memiliki penempatan PKL aktif.');
            return;
        }

        $this->validate();

        $attachmentPath = null;
        if ($this->attachment) {
            $attachmentPath = $this->attachment->store('leave-attachments', 's3');
        }

        if ($this->editMode && $this->selectedRequest) {
            $this->selectedRequest->update([
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'type' => $this->type,
                'reason' => $this->reason,
                'attachment' => $attachmentPath ?? $this->selectedRequest->attachment,
            ]);
            session()->flash('success', 'Pengajuan izin berhasil diperbarui.');
        } else {
            LeaveRequest::create([
                'student_id' => $this->student->id,
                'placement_id' => $this->placement->id,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'type' => $this->type,
                'reason' => $this->reason,
                'attachment' => $attachmentPath,
                'status' => 'pending',
            ]);
            session()->flash('success', 'Pengajuan izin berhasil dikirim.');
        }

        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->requestToDelete = LeaveRequest::find($id);
        if ($this->requestToDelete && $this->requestToDelete->status !== 'pending') {
            session()->flash('error', 'Hanya pengajuan pending yang dapat dihapus.');
            return;
        }
        $this->showDeleteModal = true;
    }

    public function deleteRequest()
    {
        if ($this->requestToDelete) {
            $this->requestToDelete->delete();
            session()->flash('success', 'Pengajuan izin berhasil dihapus.');
        }
        $this->showDeleteModal = false;
        $this->requestToDelete = null;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->requestToDelete = null;
    }

    public function render()
    {
        $requests = collect([]);

        if ($this->student) {
            $requests = LeaveRequest::where('student_id', $this->student->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }

        return view('livewire.student.leave-requests', [
            'requests' => $requests,
            'hasPlacement' => $this->placement !== null,
        ])->layout('layouts.app');
    }
}
