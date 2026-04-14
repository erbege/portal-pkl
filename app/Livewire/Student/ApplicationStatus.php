<?php

namespace App\Livewire\Student;

use App\Models\Student;
use App\Models\PklApplication;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ApplicationStatus extends Component
{
    public $student;
    public $application;

    public function mount()
    {
        $this->student = Student::where('user_id', Auth::id())->first();

        if ($this->student) {
            $this->application = PklApplication::with(['company', 'supervisor.user'])
                ->where('student_id', $this->student->id)
                ->whereNotIn('status', ['cancelled'])
                ->latest()
                ->first();
        }
    }

    public function cancelApplication()
    {
        if (!$this->application || !in_array($this->application->status, ['submitted', 'school_approved'])) {
            session()->flash('error', 'Tidak dapat membatalkan pengajuan ini.');
            return;
        }

        $this->application->update([
            'status' => 'cancelled',
        ]);

        $this->student->update(['pkl_status' => 'not_applied']);

        session()->flash('success', 'Pengajuan PKL berhasil dibatalkan.');
        return redirect()->route('student.dashboard');
    }

    public function getStatusSteps()
    {
        $steps = [
            ['key' => 'submitted', 'label' => 'Diajukan', 'description' => 'Menunggu persetujuan sekolah'],
            ['key' => 'school_approved', 'label' => 'Disetujui Sekolah', 'description' => 'Menunggu konfirmasi perusahaan'],
            ['key' => 'company_approved', 'label' => 'Diterima Perusahaan', 'description' => 'PKL siap dimulai'],
            ['key' => 'active', 'label' => 'PKL Aktif', 'description' => 'Sedang menjalankan PKL'],
        ];

        return $steps;
    }

    public function getCurrentStep()
    {
        if (!$this->application)
            return -1;

        $statusOrder = ['submitted', 'school_approved', 'company_approved', 'active'];
        return array_search($this->application->status, $statusOrder);
    }

    public function render()
    {
        return view('livewire.student.application-status', [
            'statusSteps' => $this->getStatusSteps(),
            'currentStep' => $this->getCurrentStep(),
        ])->layout('layouts.app');
    }
}
