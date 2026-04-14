<?php

namespace App\Notifications;

use App\Models\PklApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationApproved extends Notification
{
    use Queueable;

    protected $application;
    protected $approvedBy;

    public function __construct(PklApplication $application, string $approvedBy = 'school')
    {
        $this->application = $application;
        $this->approvedBy = $approvedBy;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        if ($this->approvedBy === 'school') {
            return [
                'type' => 'application_school_approved',
                'title' => 'Pengajuan Disetujui Sekolah',
                'message' => 'Pengajuan PKL ' . $this->application->student->user->name . ' ke ' . $this->application->company->name . ' disetujui sekolah',
                'application_id' => $this->application->id,
                'icon' => 'check-circle',
                'color' => 'blue',
                'url' => '/company/applications',
            ];
        }

        return [
            'type' => 'application_company_approved',
            'title' => 'Diterima PKL! 🎉',
            'message' => 'Selamat! Kamu diterima PKL di ' . $this->application->company->name,
            'application_id' => $this->application->id,
            'icon' => 'check-circle',
            'color' => 'green',
            'url' => '/student/application/status',
        ];
    }
}
