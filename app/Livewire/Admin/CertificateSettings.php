<?php

namespace App\Livewire\Admin;

use App\Models\CertificateSetting;
use Livewire\Component;

class CertificateSettings extends Component
{
    public bool $showCompanyLogo = true;
    public bool $showSchoolLogo = true;
    public string $certificateTitle = 'SERTIFIKAT';
    public ?string $certificateFooterText = '';
    public string $primaryColor = '#2b7a78';
    public string $secondaryColor = '#3aa8a5';

    public function mount()
    {
        $settings = CertificateSetting::getSettings();

        $this->showCompanyLogo = $settings->show_company_logo;
        $this->showSchoolLogo = $settings->show_school_logo;
        $this->certificateTitle = $settings->certificate_title;
        $this->certificateFooterText = $settings->certificate_footer_text ?? '';
        $this->primaryColor = $settings->primary_color;
        $this->secondaryColor = $settings->secondary_color;
    }

    public function save()
    {
        $this->validate([
            'certificateTitle' => 'required|string|max:100',
            'primaryColor' => 'required|string|max:7',
            'secondaryColor' => 'required|string|max:7',
        ]);

        $settings = CertificateSetting::getSettings();
        $settings->update([
            'show_company_logo' => $this->showCompanyLogo,
            'show_school_logo' => $this->showSchoolLogo,
            'certificate_title' => $this->certificateTitle,
            'certificate_footer_text' => $this->certificateFooterText,
            'primary_color' => $this->primaryColor,
            'secondary_color' => $this->secondaryColor,
        ]);

        session()->flash('success', 'Pengaturan sertifikat berhasil disimpan!');
    }

    public function render()
    {
        return view('livewire.admin.certificate-settings')
            ->layout('layouts.app');
    }
}
