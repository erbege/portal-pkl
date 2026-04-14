<?php

namespace App\Livewire\Company;

use App\Models\DispensationRequest;
use App\Models\Company;
use App\Notifications\DispensationApprovalNotification;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class DispensationReview extends Component
{
    use WithPagination;

    public $company;
    public $statusFilter = '';

    // Action modal
    public $showActionModal = false;
    public $selectedRequest = null;
    public $action = '';
    public $rejectionReason = '';

    // Detail modal
    public $showDetailModal = false;
    public $detailRequest = null;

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

    public function showDetail($id)
    {
        $this->detailRequest = DispensationRequest::with(['school', 'students.user', 'creator'])
            ->find($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->detailRequest = null;
    }

    public function openActionModal($id, $action)
    {
        $this->selectedRequest = DispensationRequest::with(['school', 'students.user'])
            ->find($id);
        $this->action = $action;
        $this->rejectionReason = '';
        $this->showActionModal = true;
    }

    public function closeActionModal()
    {
        $this->showActionModal = false;
        $this->selectedRequest = null;
        $this->action = '';
        $this->rejectionReason = '';
    }

    public function confirmAction()
    {
        if (!$this->selectedRequest)
            return;

        if ($this->action === 'approve') {
            $this->selectedRequest->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
            session()->flash('success', 'Dispensasi berhasil disetujui.');
        } else {
            if (empty($this->rejectionReason)) {
                $this->addError('rejectionReason', 'Alasan penolakan harus diisi.');
                return;
            }
            $this->selectedRequest->update([
                'status' => 'rejected',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'rejection_reason' => $this->rejectionReason,
            ]);
            session()->flash('success', 'Dispensasi ditolak.');
        }

        // Send notification to school and students
        $this->sendApprovalNotifications($this->selectedRequest);

        $this->closeActionModal();
    }

    protected function sendApprovalNotifications(DispensationRequest $dispensation)
    {
        $dispensation->load(['school', 'creator', 'students.user']);

        // Notify school (creator)
        if ($dispensation->creator) {
            $dispensation->creator->notify(new DispensationApprovalNotification($dispensation));
        }

        // Notify students
        foreach ($dispensation->students as $student) {
            if ($student->user) {
                $student->user->notify(new DispensationApprovalNotification($dispensation));
            }
        }
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $requests = collect([]);

        if ($this->company) {
            $query = DispensationRequest::with(['school', 'students.user', 'creator'])
                ->where('company_id', $this->company->id);

            if ($this->statusFilter) {
                $query->where('status', $this->statusFilter);
            }

            $requests = $query->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }

        return view('livewire.company.dispensation-review', [
            'requests' => $requests,
        ])->layout('layouts.app');
    }
}
