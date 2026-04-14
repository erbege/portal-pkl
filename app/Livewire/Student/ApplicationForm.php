<?php

namespace App\Livewire\Student;

use App\Models\Company;
use App\Models\Student;
use App\Models\PklApplication;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class ApplicationForm extends Component
{
    use WithFileUploads;

    public $student;
    public $company_id;
    public $motivation_letter;
    public $cv_file;
    public $start_date;
    public $end_date;

    public $companies = [];

    protected $rules = [
        'company_id' => 'required|exists:companies,id',
        'motivation_letter' => 'required|min:100',
        'start_date' => 'required|date|after:today',
        'end_date' => 'required|date|after:start_date',
        'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
    ];

    protected $messages = [
        'company_id.required' => 'Pilih perusahaan tujuan PKL.',
        'motivation_letter.required' => 'Tulis surat motivasi kamu.',
        'motivation_letter.min' => 'Surat motivasi minimal 100 karakter.',
        'start_date.required' => 'Pilih tanggal mulai PKL.',
        'start_date.after' => 'Tanggal mulai harus setelah hari ini.',
        'end_date.required' => 'Pilih tanggal selesai PKL.',
        'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai.',
    ];

    public function mount()
    {
        $this->student = Student::where('user_id', Auth::id())->first();

        // Redirect if student already has pending application
        if ($this->student) {
            $existingApp = PklApplication::where('student_id', $this->student->id)
                ->whereNotIn('status', ['rejected', 'school_rejected', 'cancelled'])
                ->first();

            if ($existingApp) {
                session()->flash('error', 'Kamu sudah memiliki pengajuan PKL yang aktif.');
                return redirect()->route('student.dashboard');
            }
        }

        // Get companies with available quota
        $this->companies = Company::where('status', 'active')
            ->where('is_verified', true)
            ->where('pkl_quota', '>', 0)
            ->orderBy('name')
            ->get();
    }

    public function submit()
    {
        $this->validate();

        $cvPath = null;
        if ($this->cv_file) {
            $cvPath = $this->cv_file->store('applications/cv', 's3');
        }

        $application = PklApplication::create([
            'student_id' => $this->student->id,
            'company_id' => $this->company_id,
            'applied_date' => now(),
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'motivation_letter' => $this->motivation_letter,
            'cv_file' => $cvPath,
            'status' => 'submitted',
        ]);

        // Update student status
        $this->student->update(['pkl_status' => 'pending']);

        // Send notifications to school admins
        \App\Services\NotificationService::applicationSubmitted($application->load(['student.user', 'company']));

        session()->flash('success', 'Pengajuan PKL berhasil dikirim! Tunggu persetujuan dari sekolah.');
        return redirect()->route('student.dashboard');
    }

    public function render()
    {
        return view('livewire.student.application-form')
            ->layout('layouts.app');
    }
}
