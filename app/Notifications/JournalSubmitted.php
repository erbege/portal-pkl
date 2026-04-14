<?php

namespace App\Notifications;

use App\Models\Journal;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class JournalSubmitted extends Notification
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
        return [
            'type' => 'journal_submitted',
            'title' => 'Jurnal Baru',
            'message' => $this->journal->student->user->name . ' mengirim jurnal PKL tanggal ' . $this->journal->date->format('d M Y'),
            'journal_id' => $this->journal->id,
            'student_name' => $this->journal->student->user->name,
            'icon' => 'document-text',
            'color' => 'purple',
            'url' => '/school/journals',
        ];
    }
}
