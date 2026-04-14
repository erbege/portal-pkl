<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class NotificationList extends Component
{
    use WithPagination;

    public $filter = 'all'; // all, unread

    public function markAsRead($notificationId)
    {
        $notification = Auth::user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
        }
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
    }

    public function deleteNotification($notificationId)
    {
        Auth::user()->notifications()->where('id', $notificationId)->delete();
    }

    public function clearAll()
    {
        Auth::user()->notifications()->delete();
    }

    public function openNotification($notificationId)
    {
        $notification = Auth::user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            $url = $notification->data['url'] ?? null;

            if ($url) {
                return redirect($url);
            }
        }
    }

    public function render()
    {
        $query = Auth::user()->notifications();

        if ($this->filter === 'unread') {
            $query = Auth::user()->unreadNotifications();
        }

        $notifications = $query->latest()->paginate(20);

        return view('livewire.notification-list', [
            'notifications' => $notifications,
            'unreadCount' => Auth::user()->unreadNotifications()->count(),
        ])->layout('layouts.app');
    }
}
