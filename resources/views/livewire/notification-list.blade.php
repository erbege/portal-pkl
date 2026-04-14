<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="chat-bubble-left" class="w-6 h-6 text-indigo-600" />
                        Notifikasi
                        @if($unreadCount > 0)
                            <span
                                class="ml-2 px-2 py-1 bg-red-500 text-white text-xs rounded-full">{{ $unreadCount }}</span>
                        @endif
                    </h2>
                    <div class="flex gap-2 mt-4 sm:mt-0">
                        <select wire:model.live="filter"
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm">
                            <option value="all">Semua</option>
                            <option value="unread">Belum Dibaca</option>
                        </select>
                        @if($unreadCount > 0)
                            <button wire:click="markAllAsRead"
                                class="px-3 py-2 bg-indigo-100 text-indigo-700 rounded-lg text-sm hover:bg-indigo-200 transition">
                                Tandai Semua Dibaca
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Notifications List -->
                <div class="space-y-3">
                    @forelse($notifications as $notification)
                        <div class="flex items-start gap-4 p-4 rounded-lg border transition hover:shadow-md cursor-pointer
                                {{ !$notification->read_at ? 'bg-indigo-50 dark:bg-indigo-900/20 border-indigo-200 dark:border-indigo-800' : 'bg-white dark:bg-gray-700 border-gray-200 dark:border-gray-600' }}"
                            wire:click="openNotification('{{ $notification->id }}')">

                            <!-- Icon -->
                            <div
                                class="flex-shrink-0 p-3 rounded-full
                                    {{ ($notification->data['color'] ?? 'gray') === 'green' ? 'bg-green-100 text-green-600' : '' }}
                                    {{ ($notification->data['color'] ?? 'gray') === 'blue' ? 'bg-blue-100 text-blue-600' : '' }}
                                    {{ ($notification->data['color'] ?? 'gray') === 'yellow' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                    {{ ($notification->data['color'] ?? 'gray') === 'red' ? 'bg-red-100 text-red-600' : '' }}
                                    {{ ($notification->data['color'] ?? 'gray') === 'purple' ? 'bg-purple-100 text-purple-600' : '' }}
                                    {{ ($notification->data['color'] ?? 'gray') === 'gray' ? 'bg-gray-100 text-gray-600' : '' }}">
                                <x-icon name="{{ $notification->data['icon'] ?? 'information-circle' }}" class="w-6 h-6" />
                            </div>

                            <!-- Content -->
                            <div class="flex-1">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900 dark:text-white">
                                            {{ $notification->data['title'] ?? 'Notifikasi' }}
                                            @if(!$notification->read_at)
                                                <span class="ml-2 inline-flex w-2 h-2 bg-indigo-600 rounded-full"></span>
                                            @endif
                                        </h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                            {{ $notification->data['message'] ?? '' }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-2">
                                            {{ $notification->created_at->diffForHumans() }} •
                                            {{ $notification->created_at->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                    <button wire:click.stop="deleteNotification('{{ $notification->id }}')"
                                        class="p-2 text-gray-400 hover:text-red-500 transition">
                                        <x-icon name="trash" class="w-4 h-4" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <x-icon name="chat-bubble-left" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                            <p class="text-gray-500">
                                @if($filter === 'unread')
                                    Tidak ada notifikasi yang belum dibaca
                                @else
                                    Belum ada notifikasi
                                @endif
                            </p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($notifications->hasPages())
                    <div class="mt-6">
                        {{ $notifications->links() }}
                    </div>
                @endif

                <!-- Clear All Button -->
                @if(count($notifications) > 0)
                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700 text-center">
                        <button wire:click="clearAll"
                            wire:confirm="Hapus semua notifikasi? Tindakan ini tidak dapat dibatalkan."
                            class="text-sm text-red-600 hover:text-red-800">
                            Hapus Semua Notifikasi
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>