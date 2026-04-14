<?php

namespace App\Livewire\Student;

use App\Models\Student;
use App\Models\Journal;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JournalForm extends Component
{
    use WithFileUploads;

    public $student;
    public $placement;
    public $journal;
    public $isEdit = false;

    public $date;
    public $activities = '';
    public $learning_outcomes = '';
    public $challenges = '';
    public $solutions = '';
    public $attachments = [];
    public $photos = [];
    public $existingPhotos = [];

    protected $rules = [
        'date' => 'required|date',
        'activities' => 'required|min:50',
        'learning_outcomes' => 'nullable|string',
        'challenges' => 'nullable|string',
        'solutions' => 'nullable|string',
        'attachments.*' => 'nullable|file|max:5120', // 5MB max
        'photos.*' => 'nullable|image|max:5120', // 5MB max, images only
    ];

    protected $messages = [
        'activities.min' => 'Kegiatan harus diisi minimal 50 karakter.',
        'activities.required' => 'Kegiatan wajib diisi.',
        'date.required' => 'Tanggal wajib dipilih.',
        'photos.*.image' => 'File harus berupa gambar (jpg, png, gif, dll).',
        'photos.*.max' => 'Ukuran foto maksimal 5MB.',
    ];

    public function mount($id = null)
    {
        $this->student = Student::where('user_id', Auth::id())->first();

        if ($this->student) {
            $this->placement = $this->student->currentPlacement;
        }

        if ($id) {
            $this->journal = Journal::where('student_id', $this->student->id)
                ->findOrFail($id);
            $this->isEdit = true;

            $this->date = $this->journal->date->format('Y-m-d');
            $this->activities = $this->journal->activities;
            $this->learning_outcomes = $this->journal->learning_outcomes;
            $this->challenges = $this->journal->challenges;
            $this->solutions = $this->journal->solutions;
            $this->existingPhotos = $this->journal->photos ?? [];
        } else {
            $this->date = today()->format('Y-m-d');
        }
    }

    public function updatedPhotos()
    {
        $this->validateOnly('photos.*');
    }

    public function removeExistingPhoto($index)
    {
        if (isset($this->existingPhotos[$index])) {
            // Delete the file from storage
            $path = $this->existingPhotos[$index];
            if (Storage::disk('s3')->exists($path)) {
                Storage::disk('s3')->delete($path);
            }

            // Remove from array
            unset($this->existingPhotos[$index]);
            $this->existingPhotos = array_values($this->existingPhotos);

            // Update database if editing
            if ($this->isEdit && $this->journal) {
                $this->journal->update(['photos' => $this->existingPhotos]);
            }
        }
    }

    public function removeNewPhoto($index)
    {
        if (isset($this->photos[$index])) {
            unset($this->photos[$index]);
            $this->photos = array_values($this->photos);
        }
    }

    public function save()
    {
        $this->validate();

        if (!$this->placement) {
            session()->flash('error', 'Anda belum memiliki penempatan PKL aktif.');
            return;
        }

        // Check if journal already exists for this date
        $existingJournal = Journal::where('student_id', $this->student->id)
            ->where('date', $this->date)
            ->when($this->isEdit, fn($q) => $q->where('id', '!=', $this->journal->id))
            ->first();

        if ($existingJournal) {
            session()->flash('error', 'Jurnal untuk tanggal ini sudah ada.');
            return;
        }

        // Handle attachments
        $attachmentPaths = [];
        if ($this->attachments) {
            foreach ($this->attachments as $file) {
                $attachmentPaths[] = $file->store('journals/attachments', 's3');
            }
        }

        // Handle photos
        $photoPaths = $this->existingPhotos;
        if ($this->photos) {
            foreach ($this->photos as $photo) {
                $photoPaths[] = $photo->store('journals/photos', 's3');
            }
        }

        $data = [
            'placement_id' => $this->placement->id,
            'student_id' => $this->student->id,
            'date' => $this->date,
            'activities' => $this->activities,
            'learning_outcomes' => $this->learning_outcomes,
            'challenges' => $this->challenges,
            'solutions' => $this->solutions,
            'photos' => $photoPaths,
            'status' => 'submitted',
        ];

        if (!empty($attachmentPaths)) {
            $existing = $this->isEdit && $this->journal->attachments ? $this->journal->attachments : [];
            $data['attachments'] = array_merge($existing, $attachmentPaths);
        }

        if ($this->isEdit) {
            $this->journal->update($data);
            session()->flash('success', 'Jurnal berhasil diperbarui!');
        } else {
            Journal::create($data);
            session()->flash('success', 'Jurnal berhasil disimpan!');
        }

        return redirect()->route('student.journals');
    }

    public function saveDraft()
    {
        $this->validate([
            'date' => 'required|date',
            'activities' => 'required|min:10',
        ]);

        // Handle photos for draft
        $photoPaths = $this->existingPhotos;
        if ($this->photos) {
            foreach ($this->photos as $photo) {
                $photoPaths[] = $photo->store('journals/photos', 's3');
            }
        }

        $data = [
            'placement_id' => $this->placement->id,
            'student_id' => $this->student->id,
            'date' => $this->date,
            'activities' => $this->activities,
            'learning_outcomes' => $this->learning_outcomes,
            'challenges' => $this->challenges,
            'solutions' => $this->solutions,
            'photos' => $photoPaths,
            'status' => 'draft',
        ];

        if ($this->isEdit) {
            $this->journal->update($data);
        } else {
            Journal::create($data);
        }

        session()->flash('success', 'Draft berhasil disimpan!');
        return redirect()->route('student.journals');
    }

    public function render()
    {
        return view('livewire.student.journal-form')
            ->layout('layouts.app');
    }
}
