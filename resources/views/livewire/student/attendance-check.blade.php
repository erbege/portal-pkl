<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h2
                    class="text-2xl font-bold text-gray-900 dark:text-white text-center mb-6 flex items-center justify-center gap-2">
                    <x-icon name="map-pin" class="w-6 h-6 text-indigo-600" />
                    Absensi PKL
                </h2>

                @if(!$placement)
                    <div class="text-center py-8">
                        <x-icon name="no-symbol" class="w-16 h-16 text-gray-400 mx-auto mb-4" />
                        <p class="text-gray-600 dark:text-gray-400">Anda belum memiliki penempatan PKL aktif.</p>
                        <a href="{{ route('student.dashboard') }}"
                            class="mt-4 inline-flex items-center text-indigo-600 hover:text-indigo-800">
                            <x-icon name="arrow-left" class="w-4 h-4 mr-1" />
                            Kembali ke Dashboard
                        </a>
                    </div>
                @else
                    <!-- Company Info -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900 rounded-full flex items-center justify-center">
                                <x-icon name="building-office" class="w-6 h-6 text-indigo-600 dark:text-indigo-400" />
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">{{ $placement->company->name }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $placement->company->address }}</p>
                            </div>
                        </div>
                    </div>

                    @if(session()->has('success'))
                        <div
                            class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center gap-2">
                            <x-icon name="check-circle" class="w-5 h-5" />
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session()->has('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded flex items-center gap-2">
                            <x-icon name="x-circle" class="w-5 h-5" />
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Today's Status -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Check-in</p>
                            <p
                                class="text-xl font-bold {{ $todayAttendance && $todayAttendance->check_in ? 'text-green-600' : 'text-gray-400' }}">
                                {{ $todayAttendance && $todayAttendance->check_in ? \Carbon\Carbon::parse($todayAttendance->check_in)->format('H:i') : '--:--' }}
                            </p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Check-out</p>
                            <p
                                class="text-xl font-bold {{ $todayAttendance && $todayAttendance->check_out ? 'text-green-600' : 'text-gray-400' }}">
                                {{ $todayAttendance && $todayAttendance->check_out ? \Carbon\Carbon::parse($todayAttendance->check_out)->format('H:i') : '--:--' }}
                            </p>
                        </div>
                    </div>

                    <!-- Geofence Warning -->
                    @if(!$isWithinGeofence)
                        <div
                            class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 rounded flex items-center gap-2">
                            <x-icon name="exclamation-triangle" class="w-5 h-5" />
                            Anda berada di luar area kantor. Pastikan Anda berada di lokasi PKL.
                        </div>
                    @endif

                    <!-- Location Status -->
                    <div class="mb-6" x-data="{ 
                            getting: false, 
                            error: null,
                            lat: @entangle('latitude'),
                            lng: @entangle('longitude')
                        }">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Lokasi Anda</label>
                        <div class="flex items-center gap-2 mb-2">
                            <button type="button" @click="getting = true; error = null; navigator.geolocation.getCurrentPosition(
                                        (pos) => { lat = pos.coords.latitude; lng = pos.coords.longitude; getting = false; $wire.setLocation(lat, lng); },
                                        (err) => { error = err.message; getting = false; },
                                        { enableHighAccuracy: true }
                                    )"
                                class="flex items-center gap-2 px-4 py-2 bg-gray-200 dark:bg-gray-600 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 transition"
                                :disabled="getting">
                                <x-icon name="map-pin" class="w-4 h-4" />
                                <span x-show="!getting">Dapatkan Lokasi</span>
                                <span x-show="getting">Mendapatkan lokasi...</span>
                            </button>
                            <span x-show="lat && lng" class="text-green-600 text-sm flex items-center gap-1">
                                <x-icon name="check" class="w-4 h-4" /> Lokasi didapat
                            </span>
                        </div>
                        <p x-show="error" class="text-red-500 text-sm" x-text="error"></p>
                        <p x-show="lat && lng" class="text-gray-500 text-sm">
                            Koordinat: <span x-text="lat?.toFixed(6)"></span>, <span x-text="lng?.toFixed(6)"></span>
                        </p>
                    </div>

                    <!-- Photo Upload -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Selfie
                            (Opsional)</label>
                        <input type="file" wire:model="photo" accept="image/*" capture="user"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @if($photo)
                            <img src="{{ $photo->temporaryUrl() }}" class="mt-2 w-32 h-32 object-cover rounded-lg">
                        @endif
                        @error('photo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Notes -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Catatan
                            (Opsional)</label>
                        <textarea wire:model="notes" rows="2"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Catatan tambahan..."></textarea>
                    </div>

                    <!-- Action Buttons -->
                    @if(!$todayAttendance)
                        <button wire:click="checkIn"
                            class="w-full py-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg font-bold text-lg hover:from-green-600 hover:to-green-700 transition disabled:opacity-50 inline-flex items-center justify-center gap-2"
                            :disabled="!$wire.latitude || !$wire.longitude" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="checkIn">
                                <x-icon name="check-circle" class="w-5 h-5" />
                            </span>
                            <span wire:loading.remove wire:target="checkIn">CHECK-IN</span>
                            <span wire:loading wire:target="checkIn">Memproses...</span>
                        </button>
                    @elseif(!$todayAttendance->check_out)
                        <button wire:click="checkOut"
                            class="w-full py-4 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg font-bold text-lg hover:from-red-600 hover:to-red-700 transition disabled:opacity-50 inline-flex items-center justify-center gap-2"
                            :disabled="!$wire.latitude || !$wire.longitude" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="checkOut">
                                <x-icon name="arrow-right-on-rectangle" class="w-5 h-5" />
                            </span>
                            <span wire:loading.remove wire:target="checkOut">CHECK-OUT</span>
                            <span wire:loading wire:target="checkOut">Memproses...</span>
                        </button>
                    @else
                        <div class="text-center py-4">
                            <x-icon name="check-circle" class="w-12 h-12 text-green-500 mx-auto mb-3" />
                            <p class="text-green-600 font-semibold">Absensi hari ini sudah lengkap!</p>
                            <p class="text-gray-500 text-sm mt-1">
                                Jam kerja: {{ $todayAttendance->working_hours }} jam
                            </p>
                        </div>
                    @endif

                    <a href="{{ route('student.dashboard') }}"
                        class="block text-center mt-4 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        Kembali ke Dashboard
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>