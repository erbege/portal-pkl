<div class="py-6" wire:poll.3s>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-200 dark:border-gray-700"
            style="height: calc(100vh - 180px);">
            <div class="flex h-full">
                <!-- Sidebar - Conversation List -->
                <div
                    class="w-full md:w-1/3 lg:w-1/4 border-r border-gray-200 dark:border-gray-700 flex flex-col {{ $selectedConversationId ? 'hidden md:flex' : '' }}">
                    <!-- Header -->
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Chat</h2>
                            <button wire:click="$set('newChatUserId', 0)"
                                class="p-2 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/50 rounded-full transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>

                        <!-- New Chat Modal -->
                        @if($newChatUserId !== null)
                            <div class="mb-4 p-3 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Mulai chat
                                    baru dengan:</label>
                                <select wire:model="newChatUserId" wire:change="startNewChat($event.target.value)"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                                    <option value="">Pilih pengguna...</option>
                                    @foreach($this->availableUsers as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                <button wire:click="$set('newChatUserId', null)"
                                    class="mt-2 text-sm text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                                    Batal
                                </button>
                            </div>
                        @endif

                        <!-- Search -->
                        <div class="relative">
                            <input type="text" wire:model.live.debounce.300ms="searchQuery" placeholder="Cari chat..."
                                class="w-full pl-10 pr-4 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-indigo-500">
                            <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Conversation List -->
                    <div class="flex-1 overflow-y-auto">
                        @forelse($this->conversations as $conv)
                            @php
                                $otherUser = $conv->otherParticipant(auth()->user());
                                $unread = $conv->unreadCount(auth()->user());
                            @endphp
                            <button wire:click="selectConversation({{ $conv->id }})"
                                class="w-full p-4 flex items-center gap-3 hover:bg-gray-50 dark:hover:bg-gray-700 transition {{ $selectedConversationId === $conv->id ? 'bg-indigo-50 dark:bg-indigo-900/30 border-l-4 border-indigo-600' : '' }}">
                                <!-- Avatar -->
                                <div class="relative flex-shrink-0">
                                    <div
                                        class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                        {{ $otherUser ? strtoupper(substr($otherUser->name, 0, 1)) : '?' }}
                                    </div>
                                    @if($unread > 0)
                                        <span
                                            class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center">
                                            {{ $unread > 9 ? '9+' : $unread }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Info -->
                                <div class="flex-1 min-w-0 text-left">
                                    <div class="flex items-center justify-between">
                                        <h3 class="font-semibold text-gray-900 dark:text-white truncate">
                                            {{ $otherUser?->name ?? 'Unknown' }}
                                        </h3>
                                        @if($conv->latestMessage)
                                            <span class="text-xs text-gray-500 dark:text-gray-400 flex-shrink-0">
                                                {{ $conv->latestMessage->created_at->diffForHumans(null, true) }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                        @if($conv->latestMessage)
                                            @if($conv->latestMessage->sender_id === auth()->id())
                                                <span class="text-gray-400">Anda:</span>
                                            @endif
                                            {{ Str::limit($conv->latestMessage->body, 30) }}
                                        @else
                                            <span class="italic">Belum ada pesan</span>
                                        @endif
                                    </p>
                                </div>
                            </button>
                        @empty
                            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <p class="font-medium">Belum ada percakapan</p>
                                <p class="text-sm mt-1">Mulai chat baru dengan menekan tombol +</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Main Chat Area -->
                <div class="flex-1 flex flex-col {{ !$selectedConversationId ? 'hidden md:flex' : '' }}">
                    @if($this->selectedConversation)
                        @php $otherUser = $this->selectedConversation->otherParticipant(auth()->user()); @endphp

                        <!-- Chat Header -->
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center gap-3">
                            <button wire:click="$set('selectedConversationId', null)"
                                class="md:hidden p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                {{ $otherUser ? strtoupper(substr($otherUser->name, 0, 1)) : '?' }}
                            </div>
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 dark:text-white">{{ $otherUser?->name ?? 'Unknown' }}</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $otherUser?->email }}</p>
                            </div>
                            
                            <!-- Admin: Delete Conversation Button -->
                            @if($this->isAdmin)
                                <button wire:click="deleteConversation({{ $this->selectedConversation->id }})"
                                        wire:confirm="Yakin ingin menghapus seluruh percakapan ini? Semua pesan akan dihapus."
                                        class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-full transition"
                                        title="Hapus percakapan (Admin)">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            @endif
                        </div>

                        <!-- Messages -->
                        <div class="flex-1 overflow-y-auto p-4 space-y-4" id="messagesContainer">
                            @foreach($this->messages as $message)
                                @php 
                                    $isMine = $message->sender_id === auth()->id(); 
                                    $canDelete = $isMine || $this->isAdmin;
                                @endphp
                                <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }} group">
                                    <div class="max-w-[75%] {{ $isMine ? 'order-2' : '' }} relative">
                                        <!-- Delete button (visible on hover) -->
                                        @if($canDelete)
                                            <button wire:click="deleteMessage({{ $message->id }})"
                                                    wire:confirm="Yakin ingin menghapus pesan ini?"
                                                    class="absolute {{ $isMine ? 'left-0 -translate-x-full mr-2' : 'right-0 translate-x-full ml-2' }} top-1/2 -translate-y-1/2 p-1.5 rounded-full bg-red-100 dark:bg-red-900/50 text-red-600 dark:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-200 dark:hover:bg-red-900"
                                                    title="Hapus pesan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        @endif
                                        
                                        <div class="{{ $isMine ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' }} rounded-2xl px-4 py-2 {{ $isMine ? 'rounded-br-none' : 'rounded-bl-none' }}">
                                            <p class="text-sm whitespace-pre-wrap">{{ $message->body }}</p>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 {{ $isMine ? 'text-right' : '' }}">
                                            {{ $message->created_at->format('H:i') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Message Input -->
                        <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                            <form wire:submit="sendMessage" class="flex items-center gap-3">
                                <input type="text" wire:model="newMessage" placeholder="Ketik pesan..." autocomplete="off"
                                    class="flex-1 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-4 py-3 focus:ring-2 focus:ring-indigo-500">
                                <button type="submit"
                                    class="p-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="flex-1 flex items-center justify-center">
                            <div class="text-center text-gray-500 dark:text-gray-400">
                                <svg class="w-24 h-24 mx-auto mb-6 text-gray-300 dark:text-gray-600" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <h3 class="text-xl font-semibold text-gray-700 dark:text-gray-300 mb-2">Pilih Percakapan
                                </h3>
                                <p>Pilih chat dari daftar di sebelah kiri untuk memulai</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    // Auto-scroll to bottom when new messages arrive
    $wire.on('messageSent', () => {
        const container = document.getElementById('messagesContainer');
        if (container) {
            setTimeout(() => {
                container.scrollTop = container.scrollHeight;
            }, 100);
        }
    });
 // Initial scroll to bottom
    const container = document.getElementById('messagesContainer');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
</script>
@endscript