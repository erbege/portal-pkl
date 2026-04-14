<?php

namespace App\Livewire\Company;

use App\Models\User;
use App\Models\Company;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MentorManagement extends Component
{
    use WithPagination;

    public $company;
    public $search = '';

    // Form modal
    public $showModal = false;
    public $editMode = false;
    public $selectedUser = null;

    // Form fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $phone = '';
    public $position = '';

    // Delete modal
    public $showDeleteModal = false;
    public $userToDelete = null;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'nullable|string',
        'position' => 'nullable|string|max:100',
    ];

    protected $messages = [
        'name.required' => 'Nama mentor harus diisi',
        'name.min' => 'Nama minimal 3 karakter',
        'email.required' => 'Email harus diisi',
        'email.email' => 'Format email tidak valid',
    ];

    public function mount()
    {
        $user = Auth::user();
        $this->company = Company::where('user_id', $user->id)->first();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $user = User::find($id);
        if (!$user)
            return;

        $this->selectedUser = $user;
        $this->editMode = true;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->position = $user->position ?? '';
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->selectedUser = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->phone = '';
        $this->position = '';
        $this->resetValidation();
    }

    public function save()
    {
        $rules = $this->rules;

        if (!$this->editMode) {
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = 'required|min:6';
        } else {
            $rules['email'] = 'required|email|unique:users,email,' . $this->selectedUser->id;
        }

        $this->validate($rules);

        if ($this->editMode) {
            // Update existing mentor
            $this->selectedUser->update([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone ?: null,
                'position' => $this->position ?: null,
            ]);

            if ($this->password) {
                $this->selectedUser->update([
                    'password' => Hash::make($this->password),
                ]);
            }

            session()->flash('success', 'Data mentor berhasil diperbarui.');
        } else {
            // Create new mentor user
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'phone' => $this->phone ?: null,
                'position' => $this->position ?: null,
                'company_id' => $this->company?->id,
            ]);

            $user->assignRole('company-mentor');

            session()->flash('success', 'Mentor baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->userToDelete = User::find($id);
        $this->showDeleteModal = true;
    }

    public function deleteUser()
    {
        if (!$this->userToDelete)
            return;

        // Check if mentor has active placements
        if ($this->userToDelete->mentorPlacements()->where('status', 'active')->exists()) {
            session()->flash('error', 'Tidak dapat menghapus mentor yang sedang membimbing siswa PKL aktif.');
            $this->showDeleteModal = false;
            return;
        }

        $userName = $this->userToDelete->name;
        $this->userToDelete->delete();

        session()->flash('success', "Mentor {$userName} berhasil dihapus.");
        $this->showDeleteModal = false;
        $this->userToDelete = null;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->userToDelete = null;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $mentors = collect([]);

        if ($this->company) {
            $query = User::role('company-mentor')
                ->where(function ($q) {
                    // Mentors linked to this company via company_id or placements
                    $q->where('company_id', $this->company->id)
                        ->orWhereHas('mentorPlacements', function ($pq) {
                        $pq->where('company_id', $this->company->id);
                    });
                });

            if ($this->search) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%");
                });
            }

            $mentors = $query->orderBy('created_at', 'desc')->paginate(10);
        }

        return view('livewire.company.mentor-management', [
            'mentors' => $mentors,
        ])->layout('layouts.app');
    }
}
