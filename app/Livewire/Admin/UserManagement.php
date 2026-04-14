<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\School;
use App\Models\Company;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = '';

    // Form modal
    public $showModal = false;
    public $editMode = false;
    public $selectedUser = null;

    // Form fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $phone = '';
    public $selectedRole = '';
    public $school_id = '';
    public $company_id = '';

    // Search for dropdowns
    public $schoolSearch = '';
    public $companySearch = '';

    // Delete confirmation
    public $showDeleteModal = false;
    public $userToDelete = null;

    // Allowed roles for admin to create
    protected $allowedRoles = ['admin', 'school-admin', 'company-admin'];

    protected function rules()
    {
        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'selectedRole' => 'required|in:admin,school-admin,company-admin',
        ];

        if ($this->selectedRole === 'school-admin') {
            $rules['school_id'] = 'required|exists:schools,id';
        }

        if ($this->selectedRole === 'company-admin') {
            $rules['company_id'] = 'required|exists:companies,id';
        }

        return $rules;
    }

    protected $messages = [
        'selectedRole.in' => 'Admin hanya dapat membuat user dengan role: Admin, School Admin, atau Company Admin.',
        'school_id.required' => 'Pilih sekolah untuk School Admin.',
        'company_id.required' => 'Pilih perusahaan untuk Company Admin.',
    ];

    public function updatedSelectedRole()
    {
        // Reset school/company when role changes
        $this->school_id = '';
        $this->company_id = '';
        $this->schoolSearch = '';
        $this->companySearch = '';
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
        $this->selectedRole = $user->roles->first()?->name ?? '';
        $this->school_id = $user->school_id ?? '';
        $this->company_id = $user->company_id ?? '';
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
        $this->selectedRole = '';
        $this->school_id = '';
        $this->company_id = '';
        $this->schoolSearch = '';
        $this->companySearch = '';
        $this->resetValidation();
    }

    public function save()
    {
        $rules = $this->rules();

        if (!$this->editMode) {
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = 'required|min:6';
        } else {
            $rules['email'] = 'required|email|unique:users,email,' . $this->selectedUser->id;
        }

        $this->validate($rules);

        if ($this->editMode) {
            $updateData = [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone ?: null,
            ];

            // Set school_id or company_id based on role
            if ($this->selectedRole === 'school-admin') {
                $updateData['school_id'] = $this->school_id;
                $updateData['company_id'] = null;
            } elseif ($this->selectedRole === 'company-admin') {
                $updateData['company_id'] = $this->company_id;
                $updateData['school_id'] = null;
            } else {
                $updateData['school_id'] = null;
                $updateData['company_id'] = null;
            }

            $this->selectedUser->update($updateData);

            if ($this->password) {
                $this->selectedUser->update([
                    'password' => Hash::make($this->password),
                ]);
            }

            // Update role
            $this->selectedUser->syncRoles([$this->selectedRole]);

            session()->flash('success', 'Data pengguna berhasil diperbarui.');
        } else {
            $userData = [
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'phone' => $this->phone ?: null,
            ];

            // Set school_id or company_id based on role
            if ($this->selectedRole === 'school-admin') {
                $userData['school_id'] = $this->school_id;
            } elseif ($this->selectedRole === 'company-admin') {
                $userData['company_id'] = $this->company_id;
            }

            $user = User::create($userData);
            $user->assignRole($this->selectedRole);

            session()->flash('success', 'Pengguna baru berhasil ditambahkan.');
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

        // Prevent self-delete
        if ($this->userToDelete->id === auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menghapus akun sendiri.');
            $this->showDeleteModal = false;
            return;
        }

        $userName = $this->userToDelete->name;
        $this->userToDelete->delete();

        session()->flash('success', "Pengguna {$userName} berhasil dihapus.");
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

    public function updatingRoleFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = User::with('roles');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            });
        }

        if ($this->roleFilter) {
            $query->whereHas('roles', function ($q) {
                $q->where('name', $this->roleFilter);
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        $roles = Role::all();

        // Schools for dropdown (searchable)
        $schools = School::when($this->schoolSearch, function ($q) {
            $q->where('name', 'like', "%{$this->schoolSearch}%");
        })->orderBy('name')->limit(20)->get();

        // Companies for dropdown (searchable)
        $companies = Company::when($this->companySearch, function ($q) {
            $q->where('name', 'like', "%{$this->companySearch}%");
        })->orderBy('name')->limit(20)->get();

        // Allowed roles for admin to create
        $allowedRoles = Role::whereIn('name', $this->allowedRoles)->get();

        return view('livewire.admin.user-management', [
            'users' => $users,
            'roles' => $roles,
            'schools' => $schools,
            'companies' => $companies,
            'allowedRoles' => $allowedRoles,
        ])->layout('layouts.app');
    }
}

