<?php

namespace App\Livewire\School;

use App\Models\Student;
use App\Models\User;
use App\Models\School;
use App\Models\SchoolClass;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StudentManagement extends Component
{
    use WithPagination, WithFileUploads;

    public $school;
    public $search = '';
    public $classFilter = '';
    public $statusFilter = '';

    // Form modal
    public $showModal = false;
    public $editMode = false;
    public $selectedStudent = null;

    // Form fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $nis = '';
    public $class_id = '';
    public $phone = '';
    public $address = '';
    public $parent_name = '';
    public $parent_phone = '';
    public $photo;
    public $existingPhoto = null;

    // Photo upload modal
    public $showPhotoModal = false;
    public $photoStudent = null;
    public $newPhoto;

    // Delete confirmation
    public $showDeleteModal = false;
    public $studentToDelete = null;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'nis' => 'required',
        'class_id' => 'required|exists:school_classes,id',
        'phone' => 'nullable|string',
        'address' => 'nullable|string',
        'parent_name' => 'nullable|string',
        'parent_phone' => 'nullable|string',
        'photo' => 'nullable|image|max:2048', // 2MB max
    ];

    public function mount()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            // Admin can see all - set to null to show all in render
            $this->school = null;
        } elseif ($user->hasRole('teacher')) {
            // Get school from teacher profile
            $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();
            $this->school = $teacher?->school;
        } elseif ($user->hasRole('school-admin')) {
            // School admin - MUST have school_id set
            if ($user->school_id) {
                $this->school = School::find($user->school_id);
            } else {
                // No school assigned - show error message, school remains null
                session()->flash('error', 'Akun Anda belum terhubung dengan sekolah. Hubungi administrator.');
                $this->school = null;
            }
        } else {
            // Other roles - no access
            $this->school = null;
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
        $student = Student::with('user')->find($id);
        if (!$student)
            return;

        $this->selectedStudent = $student;
        $this->editMode = true;
        $this->name = $student->user->name;
        $this->email = $student->user->email;
        $this->nis = $student->nis;
        $this->class_id = $student->class_id;
        $this->phone = $student->user->phone ?? '';
        $this->address = $student->address ?? '';
        $this->parent_name = $student->parent_name ?? '';
        $this->parent_phone = $student->parent_phone ?? '';
        $this->existingPhoto = $student->photo;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->selectedStudent = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->nis = '';
        $this->class_id = '';
        $this->phone = '';
        $this->address = '';
        $this->parent_name = '';
        $this->parent_phone = '';
        $this->photo = null;
        $this->existingPhoto = null;
        $this->resetValidation();
    }

    public function save()
    {
        $rules = $this->rules;

        if (!$this->editMode) {
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = 'required|min:6';
        } else {
            $rules['email'] = 'required|email|unique:users,email,' . $this->selectedStudent->user_id;
        }

        $this->validate($rules);

        // Handle photo upload
        $photoPath = null;
        if ($this->photo) {
            $photoPath = $this->photo->store('students/photos', 's3');
        }

        if ($this->editMode) {
            // Update existing student
            $this->selectedStudent->user->update([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone ?: null,
            ]);

            if ($this->password) {
                $this->selectedStudent->user->update([
                    'password' => Hash::make($this->password),
                ]);
            }

            $updateData = [
                'nis' => $this->nis,
                'class_id' => $this->class_id,
                'address' => $this->address ?: null,
                'parent_name' => $this->parent_name ?: null,
                'parent_phone' => $this->parent_phone ?: null,
            ];

            if ($photoPath) {
                // Delete old photo if exists
                if ($this->selectedStudent->photo) {
                    Storage::disk('s3')->delete($this->selectedStudent->photo);
                }
                $updateData['photo'] = $photoPath;
            }

            $this->selectedStudent->update($updateData);

            session()->flash('success', 'Data siswa berhasil diperbarui.');
        } else {
            // Create new user and student
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'phone' => $this->phone ?: null,
            ]);

            $user->assignRole('student');

            Student::create([
                'user_id' => $user->id,
                'school_id' => $this->school->id,
                'class_id' => $this->class_id,
                'nis' => $this->nis,
                'address' => $this->address ?: null,
                'parent_name' => $this->parent_name ?: null,
                'parent_phone' => $this->parent_phone ?: null,
                'pkl_status' => 'not_applied',
                'photo' => $photoPath,
            ]);

            session()->flash('success', 'Siswa baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    // Quick photo upload modal
    public function openPhotoModal($id)
    {
        $this->photoStudent = Student::with('user')->find($id);
        $this->newPhoto = null;
        $this->showPhotoModal = true;
    }

    public function closePhotoModal()
    {
        $this->showPhotoModal = false;
        $this->photoStudent = null;
        $this->newPhoto = null;
    }

    public function uploadPhoto()
    {
        $this->validate([
            'newPhoto' => 'required|image|max:2048',
        ]);

        if ($this->photoStudent && $this->newPhoto) {
            // Delete old photo if exists
            if ($this->photoStudent->photo) {
                Storage::disk('s3')->delete($this->photoStudent->photo);
            }

            $photoPath = $this->newPhoto->store('students/photos', 's3');
            $this->photoStudent->update(['photo' => $photoPath]);

            session()->flash('success', 'Foto siswa berhasil diupload.');
            $this->closePhotoModal();
        }
    }

    public function deletePhoto($id)
    {
        $student = Student::find($id);
        if ($student && $student->photo) {
            Storage::disk('s3')->delete($student->photo);
            $student->update(['photo' => null]);
            session()->flash('success', 'Foto siswa berhasil dihapus.');
        }
    }

    public function confirmDelete($id)
    {
        $this->studentToDelete = Student::with('user')->find($id);
        $this->showDeleteModal = true;
    }

    public function deleteStudent()
    {
        if (!$this->studentToDelete)
            return;

        // Check if student has active placement
        if ($this->studentToDelete->placements()->where('status', 'active')->exists()) {
            session()->flash('error', 'Tidak dapat menghapus siswa yang sedang menjalani PKL aktif.');
            $this->showDeleteModal = false;
            return;
        }

        $userName = $this->studentToDelete->user->name;

        // Delete photo if exists
        if ($this->studentToDelete->photo) {
            Storage::disk('s3')->delete($this->studentToDelete->photo);
        }

        // Delete student record
        $this->studentToDelete->delete();

        // Delete user account
        $this->studentToDelete->user->delete();

        session()->flash('success', "Siswa {$userName} berhasil dihapus.");
        $this->showDeleteModal = false;
        $this->studentToDelete = null;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->studentToDelete = null;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = Auth::user();
        $classes = collect([]);
        $students = collect([]);

        // Admin sees all, school-admin/teacher sees only their school
        $isAdmin = $user->hasRole('admin');

        if ($isAdmin) {
            // Admin sees all schools and students
            $classes = SchoolClass::orderBy('name')->get();
            $query = Student::with(['user', 'class', 'school']);
        } elseif ($user->hasRole('teacher')) {
            // Teacher - check if supervisor
            $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();
            if ($teacher && $teacher->school_id) {
                $classes = SchoolClass::where('school_id', $teacher->school_id)
                    ->orderBy('name')
                    ->get();

                if ($teacher->is_supervisor) {
                    // Supervisor sees only supervised students
                    $supervisedIds = \App\Models\Placement::where('supervisor_id', $teacher->id)
                        ->pluck('student_id');
                    $query = Student::with(['user', 'class'])
                        ->whereIn('id', $supervisedIds);
                } else {
                    // Non-supervisor teachers see all students in their school
                    $query = Student::with(['user', 'class'])
                        ->where('school_id', $teacher->school_id);
                }
            } else {
                $query = null;
            }
        } elseif ($this->school) {
            // School admin see only their school
            $classes = SchoolClass::where('school_id', $this->school->id)
                ->orderBy('name')
                ->get();

            $query = Student::with(['user', 'class'])
                ->where('school_id', $this->school->id);
        } else {
            $query = null;
        }

        if ($query) {
            if ($this->search) {
                $query->where(function ($q) {
                    $q->whereHas('user', function ($uq) {
                        $uq->where('name', 'like', "%{$this->search}%")
                            ->orWhere('email', 'like', "%{$this->search}%");
                    })
                        ->orWhere('nis', 'like', "%{$this->search}%");
                });
            }

            if ($this->classFilter) {
                $query->where('class_id', $this->classFilter);
            }

            if ($this->statusFilter) {
                $query->where('pkl_status', $this->statusFilter);
            }

            $students = $query->orderBy('created_at', 'desc')->paginate(15);
        }

        return view('livewire.school.student-management', [
            'students' => $students,
            'classes' => $classes,
            'isAdmin' => $isAdmin,
        ])->layout('layouts.app');
    }
}
