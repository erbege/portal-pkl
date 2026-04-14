<div class="relative" x-data="{ open: @entangle('showDropdown') }">
    <!-- Notification Bell Button -->
    <button @click="open = !open"
        class="relative p-2 me-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 focus:outline-none transition">
        <x-icon name="bell" class="w-6 h-6" />
        @if($unreadCount > 0)
            <span
                class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-500 rounded-full">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown Panel -->
    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 mt-2 w-80 sm:w-96 bg-white dark:bg-gray-800 rounded-lg shadow-xl z-50 overflow-hidden"
        style="display: none;">

        <!-- Header -->
        <div
            class="px-4 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white flex justify-between items-center">
            <h3 class="font-semibold">Notifikasi</h3>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-xs text-indigo-100 hover:text-white">
                    Tandai semua dibaca
                </button>
            @endif
        </div>

        <!-- Notifications List -->
        <div class="max-h-96 overflow-y-auto">
            @forelse($notifications as $notification)
                <div wire:click="openNotification('{{ $notification->id }}')" class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer transition
                                        {{ !$notification->read_at ? 'bg-indigo-50 dark:bg-indigo-900/20' : '' }}">
                    <div class="flex items-start gap-3">
                        <!-- Icon -->
                        <div
                            class="flex-shrink-0 p-2 rounded-full
                                            {{ ($notification->data['color'] ?? 'gray') === 'green' ? 'bg-green-100 text-green-600' : '' }}
                                            {{ ($notification->data['color'] ?? 'gray') === 'blue' ? 'bg-blue-100 text-blue-600' : '' }}
                                            {{ ($notification->data['color'] ?? 'gray') === 'yellow' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                            {{ ($notification->data['color'] ?? 'gray') === 'red' ? 'bg-red-100 text-red-600' : '' }}
                                            {{ ($notification->data['color'] ?? 'gray') === 'purple' ? 'bg-purple-100 text-purple-600' : '' }}
                                            {{ ($notification->data['color'] ?? 'gray') === 'gray' ? 'bg-gray-100 text-gray-600' : '' }}">
                            <x-icon name="{{ $notification->data['icon'] ?? 'information-circle' }}" class="w-5 h-5" />
                        </div>
                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                {{ $notification->data['title'] ?? 'Notifikasi' }}
                            </p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-0.5 line-clamp-2">
                                {{ $notification->data['message'] ?? '' }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <!-- Unread indicator -->
                        @if(!$notification->read_at)
                            <span class="w-2 h-2 bg-indigo-600 rounded-full flex-shrink-0"></span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center">
                    <x-icon name="bell" class="w-12 h-12 text-gray-300 mx-auto mb-2" />
                    <p class="text-gray-500 text-sm">Belum ada notifikasi</p>
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        @if(count($notifications) > 0)
            <div class="px-4 py-2 bg-gray-50 dark:bg-gray-900 text-center">
                <a href="{{ route('notifications.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                    Lihat semua notifikasi
                </a>
            </div>
        @endif
    </div>
</div>