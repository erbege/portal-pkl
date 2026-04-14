<?php

namespace App\Livewire\School;

use App\Models\SchoolClass;
use App\Models\School;
use App\Models\Teacher;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class ClassManagement extends Component
{
    use WithPagination;

    public $school;
    public $search = '';
    public $gradeFilter = '';

    // Form modal
    public $showModal = false;
    public $editMode = false;
    public $selectedClass = null;

    // Form fields
    public $name = '';
    public $grade = '';
    public $major = '';
    public $academic_year = '';
    public $homeroom_teacher_id = '';
    public $is_active = true;

    // Delete confirmation
    public $showDeleteModal = false;
    public $classToDelete = null;

    protected function rules()
    {
        return [
            'name' => 'required|min:2',
            'grade' => 'required',
            'major' => 'nullable|string',
            'academic_year' => 'required',
            'homeroom_teacher_id' => 'nullable|exists:teachers,id',
            'is_active' => 'boolean',
        ];
    }

    public function mount()
    {
        $user = Auth::user();

        // Get school based on user role
        if ($user->hasRole('school-admin') && $user->school_id) {
            $this->school = School::find($user->school_id);
        } else {
            $this->school = School::first(); // Fallback
        }

        // Default academic year
        $currentYear = now()->year;
        $this->academic_year = $currentYear . '/' . ($currentYear + 1);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $class = SchoolClass::find($id);
        if (!$class)
            return;

        $this->selectedClass = $class;
        $this->editMode = true;
        $this->name = $class->name;
        $this->grade = $class->grade;
        $this->major = $class->major ?? '';
        $this->academic_year = $class->academic_year;
        $this->homeroom_teacher_id = $class->homeroom_teacher_id ?? '';
        $this->is_active = $class->is_active;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->selectedClass = null;
        $this->name = '';
        $this->grade = '';
        $this->major = '';
        $currentYear = now()->year;
        $this->academic_year = $currentYear . '/' . ($currentYear + 1);
        $this->homeroom_teacher_id = '';
        $this->is_active = true;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();

        $data = [
            'school_id' => $this->school->id,
            'name' => $this->name,
            'grade' => $this->grade,
            'major' => $this->major ?: null,
            'academic_year' => $this->academic_year,
            'homeroom_teacher_id' => $this->homeroom_teacher_id ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->editMode) {
            $this->selectedClass->update($data);
            session()->flash('success', 'Data kelas berhasil diperbarui.');
        } else {
            SchoolClass::create($data);
            session()->flash('success', 'Kelas baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->classToDelete = SchoolClass::withCount('students')->find($id);
        $this->showDeleteModal = true;
    }

    public function deleteClass()
    {
        if (!$this->classToDelete)
            return;

        // Check if class has students
        if ($this->classToDelete->students_count > 0) {
            session()->flash('error', 'Tidak dapat menghapus kelas yang masih memiliki siswa. Pindahkan siswa terlebih dahulu.');
            $this->showDeleteModal = false;
            return;
        }

        $className = $this->classToDelete->name;
        $this->classToDelete->delete();

        session()->flash('success', "Kelas {$className} berhasil dihapus.");
        $this->showDeleteModal = false;
        $this->classToDelete = null;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->classToDelete = null;
    }

    public function toggleActive($id)
    {
        $class = SchoolClass::find($id);
        if ($class) {
            $class->update(['is_active' => !$class->is_active]);
            session()->flash('success', 'Status kelas berhasil diubah.');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $teachers = collect([]);
        $classes = collect([]);

        if ($this->school) {
            // Get teachers for dropdown
            $teachers = Teacher::with('user')
                ->where('school_id', $this->school->id)
                ->get();

            $query = SchoolClass::with(['homeroomTeacher', 'school'])
                ->withCount('students')
                ->where('school_id', $this->school->id);

            if ($this->search) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('major', 'like', "%{$this->search}%");
                });
            }

            if ($this->gradeFilter) {
                $query->where('grade', $this->gradeFilter);
            }

            $classes = $query->orderBy('grade')->orderBy('name')->paginate(15);
        }

        // Get unique grades for filter
        $grades = SchoolClass::where('school_id', $this->school?->id)
            ->distinct()
            ->pluck('grade')
            ->sort()
            ->values();

        return view('livewire.school.class-management', [
            'classes' => $classes,
            'teachers' => $teachers,
            'grades' => $grades,
        ])->layout('layouts.app');
    }
}
