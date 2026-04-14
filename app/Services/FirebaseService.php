<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    protected string $serverKey;
    protected string $projectId;

    public function __construct()
    {
        $this->serverKey = config('services.firebase.server_key', '');
        $this->projectId = config('services.firebase.project_id', '');
    }

    /**
     * Send push notification to a single user
     */
    public function sendToUser(User $user, string $title, string $body, array $data = []): bool
    {
        if (!$user->fcm_token) {
            return false;
        }

        return $this->send($user->fcm_token, $title, $body, $data);
    }

    /**
     * Send push notification to multiple users
     */
    public function sendToUsers(array $users, string $title, string $body, array $data = []): int
    {
        $sent = 0;

        foreach ($users as $user) {
            if ($user->fcm_token && $this->send($user->fcm_token, $title, $body, $data)) {
                $sent++;
            }
        }

        return $sent;
    }

    /**
     * Send push notification to a topic
     */
    public function sendToTopic(string $topic, string $title, string $body, array $data = []): bool
    {
        return $this->send("/topics/{$topic}", $title, $body, $data);
    }

    /**
     * Send push notification
     */
    protected function send(string $to, string $title, string $body, array $data = []): bool
    {
        if (empty($this->serverKey)) {
            Log::warning('Firebase server key not configured');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $this->serverKey,
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', [
                        'to' => $to,
                        'notification' => [
                            'title' => $title,
                            'body' => $body,
                            'sound' => 'default',
                            'badge' => 1,
                        ],
                        'data' => array_merge($data, [
                            'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                        ]),
                        'priority' => 'high',
                    ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('Firebase notification failed', [
                'response' => $response->json(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('Firebase notification error', [
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Subscribe user to a topic
     */
    public function subscribeToTopic(string $token, string $topic): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $this->serverKey,
                'Content-Type' => 'application/json',
            ])->post("https://iid.googleapis.com/iid/v1/{$token}/rel/topics/{$topic}");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Firebase subscribe error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Unsubscribe user from a topic
     */
    public function unsubscribeFromTopic(string $token, string $topic): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $this->serverKey,
                'Content-Type' => 'application/json',
            ])->delete("https://iid.googleapis.com/iid/v1/{$token}/rel/topics/{$topic}");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Firebase unsubscribe error', ['error' => $e->getMessage()]);
            return false;
        }
    }
}
