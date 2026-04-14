<?php

namespace App\Livewire\School;

use App\Models\Teacher;
use App\Models\User;
use App\Models\School;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TeacherManagement extends Component
{
    use WithPagination;

    public $school;
    public $search = '';
    public $supervisorFilter = '';

    // Form modal
    public $showModal = false;
    public $editMode = false;
    public $selectedTeacher = null;

    // Form fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $nip = '';
    public $position = '';
    public $subject = '';
    public $gender = '';
    public $phone = '';
    public $is_supervisor = false;
    public $max_students = 10;
    public $is_active = true;

    // Delete confirmation
    public $showDeleteModal = false;
    public $teacherToDelete = null;

    protected function rules()
    {
        return [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'nip' => 'nullable|string',
            'position' => 'nullable|string',
            'subject' => 'nullable|string',
            'gender' => 'nullable|in:male,female',
            'phone' => 'nullable|string',
            'is_supervisor' => 'boolean',
            'max_students' => 'nullable|integer|min:1|max:50',
            'is_active' => 'boolean',
        ];
    }

    public function mount()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        // Get school based on user role
        if ($user->hasRole('school-admin') && $user->school_id) {
            $this->school = School::find($user->school_id);
        } else {
            $this->school = School::first(); // Fallback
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
        $teacher = Teacher::with('user')->find($id);
        if (!$teacher)
            return;

        $this->selectedTeacher = $teacher;
        $this->editMode = true;
        $this->name = $teacher->user->name;
        $this->email = $teacher->user->email;
        $this->nip = $teacher->nip ?? '';
        $this->position = $teacher->position ?? '';
        $this->subject = $teacher->subject ?? '';
        $this->gender = $teacher->gender ?? '';
        $this->phone = $teacher->phone ?? '';
        $this->is_supervisor = $teacher->is_supervisor;
        $this->max_students = $teacher->max_students ?? 10;
        $this->is_active = $teacher->is_active;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->selectedTeacher = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->nip = '';
        $this->position = '';
        $this->subject = '';
        $this->gender = '';
        $this->phone = '';
        $this->is_supervisor = false;
        $this->max_students = 10;
        $this->is_active = true;
        $this->resetValidation();
    }

    public function save()
    {
        $rules = $this->rules();

        if (!$this->editMode) {
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = 'required|min:6';
        } else {
            $rules['email'] = 'required|email|unique:users,email,' . $this->selectedTeacher->user_id;
        }

        $this->validate($rules);

        if ($this->editMode) {
            // Update existing teacher
            $this->selectedTeacher->user->update([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone ?: null,
            ]);

            if ($this->password) {
                $this->selectedTeacher->user->update([
                    'password' => Hash::make($this->password),
                ]);
            }

            $this->selectedTeacher->update([
                'nip' => $this->nip ?: null,
                'position' => $this->position ?: null,
                'subject' => $this->subject ?: null,
                'gender' => $this->gender ?: null,
                'phone' => $this->phone ?: null,
                'is_supervisor' => $this->is_supervisor,
                'max_students' => $this->is_supervisor ? $this->max_students : null,
                'is_active' => $this->is_active,
            ]);

            session()->flash('success', 'Data guru berhasil diperbarui.');
        } else {
            // Create new user and teacher
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'phone' => $this->phone ?: null,
            ]);

            $user->assignRole('teacher');

            Teacher::create([
                'user_id' => $user->id,
                'school_id' => $this->school->id,
                'nip' => $this->nip ?: null,
                'position' => $this->position ?: null,
                'subject' => $this->subject ?: null,
                'gender' => $this->gender ?: null,
                'phone' => $this->phone ?: null,
                'is_supervisor' => $this->is_supervisor,
                'max_students' => $this->is_supervisor ? $this->max_students : null,
                'is_active' => $this->is_active,
            ]);

            session()->flash('success', 'Guru baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->teacherToDelete = Teacher::with('user')
            ->withCount([
                'placements as active_placements_count' => function ($q) {
                    $q->where('status', 'active');
                }
            ])
            ->find($id);
        $this->showDeleteModal = true;
    }

    public function deleteTeacher()
    {
        if (!$this->teacherToDelete)
            return;

        // Check if teacher has active supervision
        if ($this->teacherToDelete->active_placements_count > 0) {
            session()->flash('error', 'Tidak dapat menghapus guru yang masih membimbing siswa PKL aktif.');
            $this->showDeleteModal = false;
            return;
        }

        $userName = $this->teacherToDelete->user->name;

        // Delete teacher record
        $this->teacherToDelete->delete();

        // Delete user account
        $this->teacherToDelete->user->delete();

        session()->flash('success', "Guru {$userName} berhasil dihapus.");
        $this->showDeleteModal = false;
        $this->teacherToDelete = null;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->teacherToDelete = null;
    }

    public function toggleSupervisor($id)
    {
        $teacher = Teacher::find($id);
        if ($teacher) {
            $teacher->update([
                'is_supervisor' => !$teacher->is_supervisor,
                'max_students' => !$teacher->is_supervisor ? 10 : $teacher->max_students,
            ]);
            session()->flash('success', 'Status pembimbing berhasil diubah.');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $teachers = collect([]);

        if ($this->school) {
            $query = Teacher::with(['user', 'school'])
                ->withCount([
                    'placements as active_placements_count' => function ($q) {
                        $q->where('status', 'active');
                    }
                ])
                ->withCount('homeroomClasses')
                ->where('school_id', $this->school->id);

            if ($this->search) {
                $query->where(function ($q) {
                    $q->whereHas('user', function ($uq) {
                        $uq->where('name', 'like', "%{$this->search}%")
                            ->orWhere('email', 'like', "%{$this->search}%");
                    })
                        ->orWhere('nip', 'like', "%{$this->search}%");
                });
            }

            if ($this->supervisorFilter !== '') {
                $query->where('is_supervisor', $this->supervisorFilter === '1');
            }

            $teachers = $query->orderBy('created_at', 'desc')->paginate(15);
        }

        return view('livewire.school.teacher-management', [
            'teachers' => $teachers,
        ])->layout('layouts.app');
    }
}
