<?php

namespace App\Notifications;

use App\Models\Placement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PlacementStarted extends Notification
{
    use Queueable;

    protected $placement;

    public function __construct(Placement $placement)
    {
        $this->placement = $placement;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'placement_started',
            'title' => 'PKL Dimulai! 🚀',
            'message' => 'Selamat memulai PKL di ' . $this->placement->company->name . '. Semangat!',
            'placement_id' => $this->placement->id,
            'company_name' => $this->placement->company->name,
            'icon' => 'chart-bar',
            'color' => 'green',
            'url' => '/student/dashboard',
        ];
    }
}
