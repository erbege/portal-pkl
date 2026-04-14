<?php

namespace App\Livewire\Admin;

use App\Models\Company;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class CompanyManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $verifiedFilter = '';

    // Form modal
    public $showModal = false;
    public $editMode = false;
    public $selectedCompany = null;

    // Detail modal
    public $showDetailModal = false;
    public $selectedCompanyDetail = null;
    public $companyPlacements = [];
    public $detailStatusFilter = '';
    public $detailSchoolFilter = '';
    public $detailPeriodFilter = '';
    public $detailSchools = [];
    public $detailPeriods = [];

    // Form fields
    public $name = '';
    public $business_field = '';
    public $address = '';
    public $city = '';
    public $province = '';
    public $phone = '';
    public $email = '';
    public $website = '';
    public $contact_person = '';
    public $contact_phone = '';
    public $contact_email = '';
    public $pkl_quota = 5;
    public $requirements = '';
    public $description = '';
    public $status = 'active';
    public $is_verified = false;

    // Admin account
    public $admin_name = '';
    public $admin_email = '';
    public $admin_password = '';

    // Delete confirmation
    public $showDeleteModal = false;
    public $companyToDelete = null;

    protected function rules()
    {
        return [
            'name' => 'required|min:3',
            'business_field' => 'required',
            'address' => 'required',
            'city' => 'required',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'pkl_quota' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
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
        $company = Company::with('admin')->find($id);
        if (!$company)
            return;

        $this->selectedCompany = $company;
        $this->editMode = true;
        $this->name = $company->name;
        $this->business_field = $company->business_field ?? '';
        $this->address = $company->address ?? '';
        $this->city = $company->city ?? '';
        $this->province = $company->province ?? '';
        $this->phone = $company->phone ?? '';
        $this->email = $company->email ?? '';
        $this->website = $company->website ?? '';
        $this->contact_person = $company->contact_person ?? '';
        $this->contact_phone = $company->contact_phone ?? '';
        $this->contact_email = $company->contact_email ?? '';
        $this->pkl_quota = $company->pkl_quota ?? 5;
        $this->requirements = $company->requirements ?? '';
        $this->description = $company->description ?? '';
        $this->status = $company->status ?? 'active';
        $this->is_verified = $company->is_verified;

        if ($company->admin) {
            $this->admin_name = $company->admin->name;
            $this->admin_email = $company->admin->email;
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function openDetailModal($id)
    {
        $this->selectedCompanyDetail = Company::with(['admin'])->withCount([
            'placements as active_placements_count' => function ($q) {
                $q->where('status', 'active');
            },
            'placements as completed_placements_count' => function ($q) {
                $q->where('status', 'completed');
            }
        ])->find($id);

        if ($this->selectedCompanyDetail) {
            // Reset filters
            $this->detailStatusFilter = '';
            $this->detailSchoolFilter = '';
            $this->detailPeriodFilter = '';

            // Get unique schools and periods for filter options
            $this->detailSchools = \App\Models\Placement::where('company_id', $id)
                ->join('students', 'placements.student_id', '=', 'students.id')
                ->join('schools', 'students.school_id', '=', 'schools.id')
                ->select('schools.id', 'schools.name')
                ->distinct()
                ->get();

            $this->detailPeriods = \App\Models\Placement::where('company_id', $id)
                ->selectRaw("CONCAT(DATE_FORMAT(start_date, '%Y-%m'), ' - ', DATE_FORMAT(end_date, '%Y-%m')) as period")
                ->distinct()
                ->pluck('period');

            $this->loadDetailPlacements();
            $this->showDetailModal = true;
        }
    }

    public function loadDetailPlacements()
    {
        if (!$this->selectedCompanyDetail)
            return;

        $query = \App\Models\Placement::with(['student.user', 'student.school', 'student.class', 'supervisor.user'])
            ->where('company_id', $this->selectedCompanyDetail->id)
            ->orderBy('status')
            ->orderBy('start_date', 'desc');

        // Apply filters
        if ($this->detailStatusFilter) {
            $query->where('status', $this->detailStatusFilter);
        }

        if ($this->detailSchoolFilter) {
            $query->whereHas('student', function ($q) {
                $q->where('school_id', $this->detailSchoolFilter);
            });
        }

        if ($this->detailPeriodFilter) {
            $parts = explode(' - ', $this->detailPeriodFilter);
            if (count($parts) == 2) {
                $query->whereRaw("DATE_FORMAT(start_date, '%Y-%m') = ?", [$parts[0]])
                    ->whereRaw("DATE_FORMAT(end_date, '%Y-%m') = ?", [$parts[1]]);
            }
        }

        $this->companyPlacements = $query->get();
    }

    public function updatedDetailStatusFilter()
    {
        $this->loadDetailPlacements();
    }

    public function updatedDetailSchoolFilter()
    {
        $this->loadDetailPlacements();
    }

    public function updatedDetailPeriodFilter()
    {
        $this->loadDetailPlacements();
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedCompanyDetail = null;
        $this->companyPlacements = [];
        $this->detailStatusFilter = '';
        $this->detailSchoolFilter = '';
        $this->detailPeriodFilter = '';
        $this->detailSchools = [];
        $this->detailPeriods = [];
    }

    protected function resetForm()
    {
        $this->selectedCompany = null;
        $this->name = '';
        $this->business_field = '';
        $this->address = '';
        $this->city = '';
        $this->province = '';
        $this->phone = '';
        $this->email = '';
        $this->website = '';
        $this->contact_person = '';
        $this->contact_phone = '';
        $this->contact_email = '';
        $this->pkl_quota = 5;
        $this->requirements = '';
        $this->description = '';
        $this->status = 'active';
        $this->is_verified = false;
        $this->admin_name = '';
        $this->admin_email = '';
        $this->admin_password = '';
        $this->resetValidation();
    }

    public function save()
    {
        $rules = $this->rules();

        if (!$this->editMode) {
            $rules['admin_name'] = 'required|min:3';
            $rules['admin_email'] = 'required|email|unique:users,email';
            $rules['admin_password'] = 'required|min:6';
        }

        $this->validate($rules);

        $companyData = [
            'name' => $this->name,
            'business_field' => $this->business_field,
            'address' => $this->address,
            'city' => $this->city,
            'province' => $this->province ?: null,
            'phone' => $this->phone ?: null,
            'email' => $this->email ?: null,
            'website' => $this->website ?: null,
            'contact_person' => $this->contact_person ?: null,
            'contact_phone' => $this->contact_phone ?: null,
            'contact_email' => $this->contact_email ?: null,
            'pkl_quota' => $this->pkl_quota,
            'requirements' => $this->requirements ?: null,
            'description' => $this->description ?: null,
            'status' => $this->status,
            'is_verified' => $this->is_verified,
        ];

        if ($this->editMode) {
            $this->selectedCompany->update($companyData);
            session()->flash('success', 'Data perusahaan berhasil diperbarui.');
        } else {
            // Create admin user
            $user = User::create([
                'name' => $this->admin_name,
                'email' => $this->admin_email,
                'password' => Hash::make($this->admin_password),
            ]);
            $user->assignRole('company-admin');

            $companyData['user_id'] = $user->id;
            Company::create($companyData);

            session()->flash('success', 'Perusahaan baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function toggleVerified($id)
    {
        $company = Company::find($id);
        if ($company) {
            $company->update(['is_verified' => !$company->is_verified]);
            session()->flash('success', 'Status verifikasi berhasil diubah.');
        }
    }

    public function confirmDelete($id)
    {
        $this->companyToDelete = Company::withCount([
            'placements as active_placements_count' => function ($q) {
                $q->where('status', 'active');
            }
        ])->find($id);
        $this->showDeleteModal = true;
    }

    public function deleteCompany()
    {
        if (!$this->companyToDelete)
            return;

        if ($this->companyToDelete->active_placements_count > 0) {
            session()->flash('error', 'Tidak dapat menghapus perusahaan yang masih memiliki siswa PKL aktif.');
            $this->showDeleteModal = false;
            return;
        }

        $companyName = $this->companyToDelete->name;
        $this->companyToDelete->delete();

        session()->flash('success', "Perusahaan {$companyName} berhasil dihapus.");
        $this->showDeleteModal = false;
        $this->companyToDelete = null;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->companyToDelete = null;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Company::with('admin')
            ->withCount([
                'placements as active_placements_count' => function ($q) {
                    $q->where('status', 'active');
                }
            ])
            ->withCount('applications');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('business_field', 'like', "%{$this->search}%")
                    ->orWhere('city', 'like', "%{$this->search}%");
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->verifiedFilter !== '') {
            $query->where('is_verified', $this->verifiedFilter === '1');
        }

        $companies = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('livewire.admin.company-management', [
            'companies' => $companies,
        ])->layout('layouts.app');
    }
}
