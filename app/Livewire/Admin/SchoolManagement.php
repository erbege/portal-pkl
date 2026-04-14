<?php

namespace App\Livewire\Admin;

use App\Models\School;
use Livewire\Component;
use Livewire\WithPagination;

class SchoolManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    // Form modal
    public $showModal = false;
    public $editMode = false;
    public $selectedSchool = null;

    // Form fields
    public $name = '';
    public $npsn = '';
    public $address = '';
    public $city = '';
    public $province = '';
    public $postal_code = '';
    public $phone = '';
    public $email = '';
    public $website = '';
    public $principal_name = '';
    public $is_active = true;

    // Delete confirmation
    public $showDeleteModal = false;
    public $schoolToDelete = null;

    protected function rules()
    {
        return [
            'name' => 'required|min:3',
            'npsn' => 'nullable|string',
            'address' => 'required',
            'city' => 'required',
            'province' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'principal_name' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $school = School::find($id);
        if (!$school)
            return;

        $this->selectedSchool = $school;
        $this->editMode = true;
        $this->name = $school->name;
        $this->npsn = $school->npsn ?? '';
        $this->address = $school->address ?? '';
        $this->city = $school->city ?? '';
        $this->province = $school->province ?? '';
        $this->postal_code = $school->postal_code ?? '';
        $this->phone = $school->phone ?? '';
        $this->email = $school->email ?? '';
        $this->website = $school->website ?? '';
        $this->principal_name = $school->principal_name ?? '';
        $this->is_active = $school->is_active;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->selectedSchool = null;
        $this->name = '';
        $this->npsn = '';
        $this->address = '';
        $this->city = '';
        $this->province = '';
        $this->postal_code = '';
        $this->phone = '';
        $this->email = '';
        $this->website = '';
        $this->principal_name = '';
        $this->is_active = true;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'npsn' => $this->npsn ?: null,
            'address' => $this->address,
            'city' => $this->city,
            'province' => $this->province ?: null,
            'postal_code' => $this->postal_code ?: null,
            'phone' => $this->phone ?: null,
            'email' => $this->email ?: null,
            'website' => $this->website ?: null,
            'principal_name' => $this->principal_name ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->editMode) {
            $this->selectedSchool->update($data);
            session()->flash('success', 'Data sekolah berhasil diperbarui.');
        } else {
            School::create($data);
            session()->flash('success', 'Sekolah baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->schoolToDelete = School::withCount(['students', 'teachers', 'classes'])->find($id);
        $this->showDeleteModal = true;
    }

    public function deleteSchool()
    {
        if (!$this->schoolToDelete)
            return;

        if ($this->schoolToDelete->students_count > 0) {
            session()->flash('error', 'Tidak dapat menghapus sekolah yang masih memiliki siswa.');
            $this->showDeleteModal = false;
            return;
        }

        $schoolName = $this->schoolToDelete->name;
        $this->schoolToDelete->delete();

        session()->flash('success', "Sekolah {$schoolName} berhasil dihapus.");
        $this->showDeleteModal = false;
        $this->schoolToDelete = null;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->schoolToDelete = null;
    }

    public function toggleActive($id)
    {
        $school = School::find($id);
        if ($school) {
            $school->update(['is_active' => !$school->is_active]);
            session()->flash('success', 'Status sekolah berhasil diubah.');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = School::withCount(['students', 'teachers', 'classes'])
            ->withCount([
                'students as students_pending_count' => function ($q) {
                    $q->where('pkl_status', 'pending');
                },
                'students as students_in_progress_count' => function ($q) {
                    $q->where('pkl_status', 'in_progress');
                },
                'students as students_completed_count' => function ($q) {
                    $q->where('pkl_status', 'completed');
                },
            ]);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('npsn', 'like', "%{$this->search}%")
                    ->orWhere('city', 'like', "%{$this->search}%");
            });
        }

        if ($this->statusFilter !== '') {
            $query->where('is_active', $this->statusFilter === '1');
        }

        $schools = $query->orderBy('name')->paginate(15);

        return view('livewire.admin.school-management', [
            'schools' => $schools,
        ])->layout('layouts.app');
    }
}
