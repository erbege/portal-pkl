<?php

namespace App\Notifications;

use App\Models\DispensationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class DispensationNotification extends Notification
{
    use Queueable;

    protected DispensationRequest $dispensation;
    protected string $recipientType; // 'company' or 'student'

    public function __construct(DispensationRequest $dispensation, string $recipientType)
    {
        $this->dispensation = $dispensation;
        $this->recipientType = $recipientType;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $dispensation = $this->dispensation;
        $studentNames = $dispensation->students->pluck('user.name')->implode(', ');
        $dateRange = $dispensation->start_date->format('d/m/Y') . ' - ' . $dispensation->end_date->format('d/m/Y');

        if ($this->recipientType === 'company') {
            return [
                'title' => 'Pengajuan Dispensasi Baru',
                'message' => "Sekolah {$dispensation->school->name} mengajukan dispensasi untuk {$dispensation->students->count()} siswa pada {$dateRange}. Alasan: {$dispensation->reason}",
                'icon' => 'document-text',
                'color' => 'yellow',
                'action_url' => route('company.dispensations'),
                'type' => 'dispensation_request',
                'dispensation_id' => $dispensation->id,
            ];
        }

        // For students
        return [
            'title' => 'Anda Termasuk dalam Dispensasi',
            'message' => "Sekolah Anda mengajukan dispensasi PKL untuk tanggal {$dateRange}. Alasan: {$dispensation->reason}",
            'icon' => 'calendar-days',
            'color' => 'blue',
            'action_url' => route('student.dashboard'),
            'type' => 'dispensation_included',
            'dispensation_id' => $dispensation->id,
        ];
    }
}
