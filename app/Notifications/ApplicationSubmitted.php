<?php

namespace App\Notifications;

use App\Models\PklApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class ApplicationSubmitted extends Notification
{
    use Queueable;

    protected $application;

    public function __construct(PklApplication $application)
    {
        $this->application = $application;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'application_submitted',
            'title' => 'Pengajuan PKL Baru',
            'message' => $this->application->student->user->name . ' mengajukan PKL ke ' . $this->application->company->name,
            'application_id' => $this->application->id,
            'student_name' => $this->application->student->user->name,
            'company_name' => $this->application->company->name,
            'icon' => 'clipboard-document-list',
            'color' => 'yellow',
            'url' => '/school/applications',
        ];
    }
}
