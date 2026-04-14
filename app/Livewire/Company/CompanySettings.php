<?php

namespace App\Livewire\Company;

use App\Models\Company;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Rule;

#[Layout('layouts.app')]
#[Title('Pengaturan Perusahaan')]
class CompanySettings extends Component
{
    use \Livewire\WithFileUploads; // Full path to be safe if import missing

    public ?Company $company = null;

    #[Rule('required|string|max:255')]
    public string $name = '';

    #[Rule('required|string|max:255')]
    public string $business_field = '';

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

    #[Rule('nullable|string|max:1000')]
    public string $description = '';

    #[Rule('nullable|string|max:255')]
    public string $leader_name = '';

    #[Rule('nullable|string|max:255')]
    public string $leader_position = '';

    #[Rule('nullable|image|max:2048')]
    public $logo;
    public $existingLogo;

    #[Rule('required|integer|min:10|max:5000')]
    public int $geofence_radius = 100;

    #[Rule('nullable|numeric|between:-90,90')]
    public ?float $latitude = null;

    #[Rule('nullable|numeric|between:-180,180')]
    public ?float $longitude = null;

    #[Rule('required|date_format:H:i')]
    public string $check_in_time = '08:00';

    #[Rule('required|date_format:H:i')]
    public string $check_out_time = '17:00';

    #[Rule('required|in:selfie,qr_code')]
    public string $attendance_mode = 'selfie';

    public function mount()
    {
        $user = auth()->user();

        // Get company for this user
        if ($user->company_id) {
            $this->company = Company::find($user->company_id);
        } else {
            $this->company = Company::where('user_id', $user->id)->first();
        }

        if ($this->company) {
            $this->name = $this->company->name;
            $this->business_field = $this->company->business_field ?? '';
            $this->address = $this->company->address ?? '';
            $this->city = $this->company->city ?? '';
            $this->province = $this->company->province ?? '';
            $this->postal_code = $this->company->postal_code ?? '';
            $this->phone = $this->company->phone ?? '';
            $this->email = $this->company->email ?? '';
            $this->website = $this->company->website ?? '';

            $this->description = $this->company->description ?? '';
            $this->leader_name = $this->company->leader_name ?? '';
            $this->leader_position = $this->company->leader_position ?? '';
            $this->existingLogo = $this->company->logo;

            $this->geofence_radius = $this->company->geofence_radius ?? 100;
            $this->latitude = $this->company->latitude;
            $this->longitude = $this->company->longitude;
            $this->check_in_time = $this->company->check_in_time ? substr($this->company->check_in_time, 0, 5) : '08:00';
            $this->check_out_time = $this->company->check_out_time ? substr($this->company->check_out_time, 0, 5) : '17:00';
            $this->attendance_mode = $this->company->attendance_mode ?? 'selfie';
        }
    }

    public function save()
    {
        $this->validate();

        if (!$this->company) {
            session()->flash('error', 'Perusahaan tidak ditemukan.');
            return;
        }

        $data = [
            'name' => $this->name,
            'business_field' => $this->business_field,
            'address' => $this->address,
            'city' => $this->city,
            'province' => $this->province,
            'postal_code' => $this->postal_code,
            'phone' => $this->phone,
            'email' => $this->email,
            'website' => $this->website,

            'description' => $this->description,
            'leader_name' => $this->leader_name,
            'leader_position' => $this->leader_position,
            'geofence_radius' => $this->geofence_radius,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'check_in_time' => $this->check_in_time . ':00',
            'check_out_time' => $this->check_out_time . ':00',
            'attendance_mode' => $this->attendance_mode,
        ];

        if ($this->logo) {
            $path = $this->logo->store('logos/companies', 's3');
            $data['logo'] = $path;
        }

        $this->company->update($data);

        if (isset($data['logo'])) {
            $this->existingLogo = $data['logo'];
            $this->reset('logo');
        }

        session()->flash('message', 'Profil dan pengaturan berhasil disimpan.');
    }

    public function deleteLogo()
    {
        if ($this->company && $this->company->logo) {
            \Illuminate\Support\Facades\Storage::disk('s3')->delete($this->company->logo);
            $this->company->update(['logo' => null]);
            $this->existingLogo = null;
            $this->reset('logo');
            session()->flash('message', 'Logo perusahaan berhasil dihapus.');
        }
    }

    public function render()
    {
        return view('livewire.company.company-settings');
    }
}
