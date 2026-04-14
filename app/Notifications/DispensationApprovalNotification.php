<?php

namespace App\Notifications;

use App\Models\DispensationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DispensationApprovalNotification extends Notification
{
    use Queueable;

    protected DispensationRequest $dispensation;

    public function __construct(DispensationRequest $dispensation)
    {
        $this->dispensation = $dispensation;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $dispensation = $this->dispensation;
        $dateRange = $dispensation->start_date->format('d/m/Y') . ' - ' . $dispensation->end_date->format('d/m/Y');
        $isApproved = $dispensation->status === 'approved';

        $title = $isApproved ? 'Dispensasi Disetujui' : 'Dispensasi Ditolak';
        $color = $isApproved ? 'green' : 'red';
        $icon = $isApproved ? 'check-circle' : 'x-circle';

        $message = $isApproved
            ? "Dispensasi untuk tanggal {$dateRange} telah disetujui oleh {$dispensation->company->name}."
            : "Dispensasi untuk tanggal {$dateRange} ditolak. Alasan: {$dispensation->rejection_reason}";

        return [
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'color' => $color,
            'action_url' => route('school.dispensations'),
            'type' => 'dispensation_approval',
            'dispensation_id' => $dispensation->id,
        ];
    }
}
