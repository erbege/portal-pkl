<?php

namespace App\Notifications;

use App\Models\Journal;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class JournalReviewed extends Notification
{
    use Queueable;

    protected $journal;

    public function __construct(Journal $journal)
    {
        $this->journal = $journal;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $status = $this->journal->status === 'approved' ? 'disetujui' : 'perlu revisi';
        $color = $this->journal->status === 'approved' ? 'green' : 'yellow';

        return [
            'type' => 'journal_reviewed',
            'title' => 'Jurnal Direview',
            'message' => 'Jurnal tanggal ' . $this->journal->date->format('d M Y') . ' telah ' . $status,
            'journal_id' => $this->journal->id,
            'status' => $this->journal->status,
            'icon' => 'document-text',
            'color' => $color,
            'url' => '/student/journals',
        ];
    }
}
