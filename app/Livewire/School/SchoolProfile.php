<?php

namespace App\Livewire\School;

use App\Models\School;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Rule;

#[Layout('layouts.app')]
#[Title('Profil Sekolah')]
class SchoolProfile extends Component
{
    use WithFileUploads;

    public ?School $school = null;

    #[Rule('required|string|max:255')]
    public string $name = '';

    #[Rule('nullable|string|max:50')]
    public string $npsn = '';

    #[Rule('required|string|max:500')]
    public string $address = '';

    #[Rule('required|string|max:100')]
    public string $city = '';

    #[Rule('required|string|max:100')]
    public string $province = '';

    #[Rule('nullable|string|max:10')]
    public string $postal_code = '';

    #[Rule('nullable|string|max:20')]
    public string $phone = '';

    #[Rule('nullable|email|max:255')]
    public string $email = '';

    #[Rule('nullable|url|max:255')]
    public string $website = '';

    #[Rule('nullable|string|max:255')]
    public string $principal_name = '';

    #[Rule('nullable|image|max:2048')] // 2MB Max
    public $logo;

    public $existingLogo;

    public function mount()
    {
        $user = Auth::user();
        if ($user->hasRole('school-admin')) {
            $this->school = $user->school;
        } elseif ($user->hasRole('teacher') && $user->teacher) {
            $this->school = $user->teacher->school;
        }

        if ($this->school) {
            $this->name = $this->school->name;
            $this->npsn = $this->school->npsn ?? '';
            $this->address = $this->school->address ?? '';
            $this->city = $this->school->city ?? '';
            $this->province = $this->school->province ?? '';
            $this->postal_code = $this->school->postal_code ?? '';
            $this->phone = $this->school->phone ?? '';
            $this->email = $this->school->email ?? '';
            $this->website = $this->school->website ?? '';
            $this->principal_name = $this->school->principal_name ?? '';
            $this->existingLogo = $this->school->logo;
        }
    }

    public function save()
    {
        $this->validate();

        if (!$this->school) {
            session()->flash('error', 'Data sekolah tidak ditemukan.');
            return;
        }

        $data = [
            'name' => $this->name,
            'npsn' => $this->npsn,
            'address' => $this->address,
            'city' => $this->city,
            'province' => $this->province,
            'postal_code' => $this->postal_code,
            'phone' => $this->phone,
            'email' => $this->email,
            'website' => $this->website,
            'principal_name' => $this->principal_name,
        ];

        if ($this->logo) {
            $path = $this->logo->store('logos/schools', 's3');
            $data['logo'] = $path;
        }

        $this->school->update($data);

        // Update local property to reflect new logo immediately if needed, mainly for existingLogo update
        if (isset($data['logo'])) {
            $this->existingLogo = $data['logo'];
            $this->reset('logo'); // Clear input
        }

        session()->flash('success', 'Profil sekolah berhasil diperbarui.');
    }

    public function deleteLogo()
    {
        if ($this->school && $this->school->logo) {
            \Illuminate\Support\Facades\Storage::disk('s3')->delete($this->school->logo);
            $this->school->update(['logo' => null]);
            $this->existingLogo = null;
            $this->reset('logo');
            session()->flash('success', 'Logo sekolah berhasil dihapus.');
        }
    }

    public function render()
    {
        return view('livewire.school.school-profile');
    }
}
