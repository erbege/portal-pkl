<?php

namespace App\Livewire\Company;

use App\Models\Company;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrDisplay extends Component
{
    public $company;
    public $expiresAt;

    public function mount()
    {
        $user = Auth::user();
        $this->company = Company::where('user_id', $user->id)->first();

        if (!$this->company && $user->hasRole('company-mentor')) {
            if ($user->company_id) {
                $this->company = Company::find($user->company_id);
            }
            if (!$this->company) {
                $this->company = Company::whereHas('placements', function ($q) use ($user) {
                    $q->where('company_mentor_id', $user->id);
                })->first();
            }
        }

        $this->expiresAt = now()->endOfDay()->format('H:i');
    }

    public function getQrCodeProperty()
    {
        if (!$this->company) {
            return null;
        }

        $token = base64_encode(json_encode([
            'company_id' => $this->company->id,
            'date' => now()->format('Y-m-d'),
            'type' => 'company_station',
            'hash' => hash('sha256', $this->company->id . now()->format('Y-m-d') . config('app.key'))
        ]));

        $url = route('qr.scan', ['token' => $token]);

        return QrCode::format('svg')
            ->size(300)
            ->margin(2)
            ->generate($url);
    }

    public function render()
    {
        return view('livewire.company.qr-display', [
            'qrCode' => $this->qrCode,
        ])->layout('layouts.app');
    }
}
