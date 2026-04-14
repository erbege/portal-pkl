<?php

namespace App\Notifications;

use App\Models\PklApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationRejected extends Notification
{
    use Queueable;

    protected $application;
    protected $rejectedBy;
    protected $reason;

    public function __construct(PklApplication $application, string $rejectedBy = 'school', string $reason = '')
    {
        $this->application = $application;
        $this->rejectedBy = $rejectedBy;
        $this->reason = $reason;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $source = $this->rejectedBy === 'school' ? 'sekolah' : 'perusahaan';

        return [
            'type' => 'application_rejected',
            'title' => 'Pengajuan Ditolak',
            'message' => 'Pengajuan PKL ke ' . $this->application->company->name . ' ditolak oleh ' . $source,
            'reason' => $this->reason,
            'application_id' => $this->application->id,
            'icon' => 'x-circle',
            'color' => 'red',
            'url' => '/student/application/status',
        ];
    }
}
