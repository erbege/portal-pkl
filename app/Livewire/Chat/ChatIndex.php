<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Chat')]
class ChatIndex extends Component
{
    public ?int $selectedConversationId = null;
    public string $searchQuery = '';
    public string $newMessage = '';
    public ?int $newChatUserId = null;

    protected $listeners = ['conversationSelected'];

    public function mount(?int $conversation = null)
    {
        $this->selectedConversationId = $conversation;
    }

    public function getConversationsProperty()
    {
        return auth()->user()->conversations()
            ->with(['participants', 'latestMessage.sender'])
            ->get()
            ->sortByDesc(fn($c) => $c->latestMessage?->created_at ?? $c->created_at);
    }

    public function getSelectedConversationProperty()
    {
        if (!$this->selectedConversationId) {
            return null;
        }

        return Conversation::with(['participants', 'messages.sender'])
            ->find($this->selectedConversationId);
    }

    public function getMessagesProperty()
    {
        if (!$this->selectedConversation) {
            return collect();
        }

        return $this->selectedConversation->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getAvailableUsersProperty()
    {
        // Get users that current user can chat with (excluding self)
        return User::where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();
    }

    public function selectConversation(int $conversationId)
    {
        $this->selectedConversationId = $conversationId;
        $this->markAsRead();
    }

    public function startNewChat(int $userId)
    {
        $otherUser = User::find($userId);
        if (!$otherUser) {
            return;
        }

        $conversation = auth()->user()->startConversationWith($otherUser);
        $this->selectedConversationId = $conversation->id;
        $this->newChatUserId = null;
    }

    public function sendMessage()
    {
        if (empty(trim($this->newMessage)) || !$this->selectedConversation) {
            return;
        }

        $this->selectedConversation->messages()->create([
            'sender_id' => auth()->id(),
            'body' => $this->newMessage,
        ]);

        $this->newMessage = '';
        $this->markAsRead();
    }

    public function markAsRead()
    {
        if ($this->selectedConversation) {
            $this->selectedConversation->markAsReadFor(auth()->user());
        }
    }

    /**
     * Delete a single message
     * Regular users can only delete their own messages
     * Admins can delete any message
     */
    public function deleteMessage(int $messageId)
    {
        $message = \App\Models\Message::find($messageId);

        if (!$message) {
            return;
        }

        // Check if user is admin or message owner
        $isAdmin = auth()->user()->hasRole('admin');
        $isOwner = $message->sender_id === auth()->id();

        if ($isAdmin || $isOwner) {
            $message->delete();
            session()->flash('message', 'Pesan berhasil dihapus.');
        }
    }

    /**
     * Delete entire conversation (Admin only)
     */
    public function deleteConversation(int $conversationId)
    {
        // Only admins can delete entire conversations
        if (!auth()->user()->hasRole('admin')) {
            session()->flash('error', 'Anda tidak memiliki akses untuk menghapus percakapan.');
            return;
        }

        $conversation = Conversation::find($conversationId);

        if ($conversation) {
            // Delete all messages first
            $conversation->messages()->delete();
            // Delete the conversation
            $conversation->delete();

            // Reset selected conversation if it was deleted
            if ($this->selectedConversationId === $conversationId) {
                $this->selectedConversationId = null;
            }

            session()->flash('message', 'Percakapan berhasil dihapus.');
        }
    }

    /**
     * Check if current user is admin
     */
    public function getIsAdminProperty(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public function render()
    {
        return view('livewire.chat.chat-index');
    }
}
