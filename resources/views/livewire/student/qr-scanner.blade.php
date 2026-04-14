<div x-data="{ 
    gettingLocation: false,
    locationAcquired: false,
    locationDenied: false,
    init() {
        if (navigator.geolocation) {
            this.gettingLocation = true;
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    @this.setLocation(position.coords.latitude, position.coords.longitude);
                    this.locationAcquired = true;
                    this.gettingLocation = false;
                },
                (error) => {
                    @this.setLocationError(error.message);
                    this.locationDenied = true;
                    this.gettingLocation = false;
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }
    }
}">
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <!-- Header -->
                    <div class="text-center mb-6">
                        <div
                            class="w-20 h-20 mx-auto rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center mb-4">
                            <x-icon name="qr-code" class="w-10 h-10 text-white" />
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Absensi QR Code</h2>
                        <p class="text-gray-500 mt-1">Scan QR Code perusahaan untuk check-in/out</p>
                    </div>

                    @if(!$placement)
                        <div class="text-center py-8">
                            <x-icon name="exclamation-triangle" class="w-16 h-16 text-yellow-500 mx-auto mb-4" />
                            <p class="text-gray-600 dark:text-gray-400">Kamu belum memiliki PKL aktif.</p>
                            <a href="{{ route('student.application.create') }}"
                                class="mt-4 inline-block text-indigo-600 hover:text-indigo-800">
                                Ajukan PKL →
                            </a>
                        </div>
                    @else
                        <!-- Location Status -->
                        <div
                            class="mb-4 p-3 rounded-lg flex items-center gap-3
                                {{ $currentLatitude && $currentLongitude ? 'bg-green-50 dark:bg-green-900/20 text-green-700' : '' }}
                                {{ $locationError ? 'bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700' : '' }}
                                {{ !$currentLatitude && !$locationError ? 'bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400' : '' }}">

                            <template x-if="gettingLocation">
                                <div class="flex items-center gap-2">
                                    <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    <span>Mendapatkan lokasi GPS...</span>
                                </div>
                            </template>

                            @if($currentLatitude && $currentLongitude)
                                <x-icon name="map-pin" class="w-5 h-5 text-green-600" />
                                <div class="flex-1">
                                    <span class="font-medium">Lokasi terdeteksi</span>
                                    @if($distanceFromCompany !== null)
                                        <span class="text-sm ml-2">({{ round($distanceFromCompany) }}m dari perusahaan)</span>
                                    @endif
                                </div>
                                @if($geofenceRequired && $placement->company->geofence_radius)
                                    @if($distanceFromCompany <= $placement->company->geofence_radius)
                                        <span class="text-xs px-2 py-1 bg-green-200 text-green-800 rounded-full">Dalam Area ✓</span>
                                    @else
                                        <span class="text-xs px-2 py-1 bg-red-200 text-red-800 rounded-full">Di Luar Area</span>
                                    @endif
                                @endif
                            @elseif($locationError)
                                <x-icon name="exclamation-triangle" class="w-5 h-5 text-yellow-600" />
                                <div class="flex-1">
                                    <span>GPS tidak tersedia</span>
                                    <button onclick="location.reload()" class="ml-2 text-sm text-indigo-600 underline">Coba
                                        lagi</button>
                                </div>
                            @else
                                <template x-if="!gettingLocation && !locationAcquired && !locationDenied">
                                    <div class="flex items-center gap-2">
                                        <x-icon name="map-pin" class="w-5 h-5" />
                                        <span>Menunggu akses lokasi...</span>
                                    </div>
                                </template>
                            @endif
                        </div>

                        <!-- Geofence Warning -->
                        @if($geofenceRequired && $placement->company->geofence_radius)
                            <div
                                class="mb-4 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg text-sm text-blue-700 flex items-start gap-2">
                                <x-icon name="information-circle" class="w-5 h-5 mt-0.5 flex-shrink-0" />
                                <div>
                                    <span class="font-medium">Geofencing Aktif:</span>
                                    Kamu harus berada dalam radius {{ $placement->company->geofence_radius }}m dari lokasi
                                    {{ $placement->company->name }} untuk absensi.
                                </div>
                            </div>
                        @endif

                        <!-- Today's Status -->
                        <div
                            class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-gray-700 dark:to-gray-700 rounded-lg p-4 mb-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Perusahaan</span>
                                <span
                                    class="font-medium text-gray-900 dark:text-white">{{ $placement->company->name }}</span>
                            </div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Tanggal</span>
                                <span
                                    class="font-medium text-gray-900 dark:text-white">{{ now()->translatedFormat('l, d F Y') }}</span>
                            </div>
                            <hr class="my-3 border-gray-200 dark:border-gray-600">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="text-center p-3 bg-white dark:bg-gray-800 rounded-lg">
                                    <p class="text-xs text-gray-500 mb-1">Check-in</p>
                                    @if($todayAttendance && $todayAttendance->check_in)
                                        <p class="text-lg font-bold text-green-600">
                                            {{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('H:i') }}</p>
                                        <span
                                            class="text-xs px-2 py-0.5 rounded-full
                                                    {{ $todayAttendance->status === 'present' ? 'bg-green-100 text-green-800' : '' }}
                                                    {{ $todayAttendance->status === 'late' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                            {{ $todayAttendance->status === 'present' ? 'Tepat Waktu' : 'Terlambat' }}
                                        </span>
                                        @if($todayAttendance->check_in_latitude)
                                            <p class="text-xs text-gray-400 mt-1">📍 GPS ✓</p>
                                        @endif
                                    @else
                                        <p class="text-lg font-bold text-gray-400">--:--</p>
                                        <span class="text-xs text-gray-400">Belum check-in</span>
                                    @endif
                                </div>
                                <div class="text-center p-3 bg-white dark:bg-gray-800 rounded-lg">
                                    <p class="text-xs text-gray-500 mb-1">Check-out</p>
                                    @if($todayAttendance && $todayAttendance->check_out)
                                        <p class="text-lg font-bold text-blue-600">
                                            {{ \Carbon\Carbon::parse($todayAttendance->check_out)->format('H:i') }}</p>
                                        <span class="text-xs text-gray-500">{{ $todayAttendance->working_hours }} jam</span>
                                        @if($todayAttendance->check_out_latitude)
                                            <p class="text-xs text-gray-400 mt-1">📍 GPS ✓</p>
                                        @endif
                                    @else
                                        <p class="text-lg font-bold text-gray-400">--:--</p>
                                        <span class="text-xs text-gray-400">Belum check-out</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Scan Result Messages -->
                        @if($scanResult)
                            <div
                                class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded flex items-center gap-2">
                                <x-icon name="check-circle" class="w-5 h-5" />
                                {{ $scanResult }}
                            </div>
                        @endif

                        @if($scanError)
                            <div
                                class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded flex items-center gap-2">
                                <x-icon name="x-circle" class="w-5 h-5" />
                                {{ $scanError }}
                            </div>
                        @endif

                        <!-- QR Scanner Section -->
                        @if(!$showScanner)
                            <div class="text-center">
                                @if(!$todayAttendance)
                                    <button wire:click="toggleScanner"
                                        class="w-full py-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 transition font-semibold text-lg">
                                        <x-icon name="qr-code" class="w-6 h-6 inline mr-2" />
                                        Scan QR untuk Check-in
                                    </button>
                                @elseif(!$todayAttendance->check_out)
                                    <button wire:click="toggleScanner"
                                        class="w-full py-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:from-blue-600 hover:to-indigo-700 transition font-semibold text-lg">
                                        <x-icon name="qr-code" class="w-6 h-6 inline mr-2" />
                                        Scan QR untuk Check-out
                                    </button>
                                @else
                                    <div class="py-8 text-center">
                                        <x-icon name="check-circle" class="w-16 h-16 text-green-500 mx-auto mb-4" />
                                        <p class="text-lg font-medium text-gray-900 dark:text-white">Absensi Hari Ini Selesai!</p>
                                        <p class="text-gray-500">Total jam kerja: {{ $todayAttendance->working_hours }} jam</p>
                                    </div>
                                @endif

                                <!-- Manual Check-in Button (Alternative) -->
                                @if(!$todayAttendance || !$todayAttendance->check_out)
                                    <button wire:click="doAttendance"
                                        class="mt-4 w-full py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                        <x-icon name="hand-raised" class="w-4 h-4 inline mr-1" />
                                        {{ !$todayAttendance ? 'Check-in Manual' : 'Check-out Manual' }}
                                    </button>
                                    <p class="text-xs text-gray-400 mt-2">
                                        Gunakan jika tidak bisa scan QR Code
                                        @if($geofenceRequired)
                                            (tetap memerlukan GPS)
                                        @endif
                                    </p>
                                @endif
                            </div>
                        @else
                            <!-- QR Scanner View -->
                            <div class="text-center">
                                <div id="qr-reader" class="mx-auto mb-4 rounded-lg overflow-hidden"
                                    style="width: 100%; max-width: 400px;"></div>

                                <button wire:click="toggleScanner"
                                    class="w-full py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition mt-4 flex items-center justify-center gap-2">
                                    <x-icon name="x-mark" class="w-5 h-5" />
                                </button>
                            </div>
                        @endif

                        <!-- History Link -->
                        <div class="mt-6 text-center">
                            <a href="{{ route('student.attendance') }}" class="text-indigo-600 hover:text-indigo-800">
                                Lihat Riwayat Kehadiran →
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($showScanner)
    @push('scripts')
        <script src="https://unpkg.com/html5-qrcode"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const html5QrCode = new Html5Qrcode("qr-reader");

                html5QrCode.start(
                    { facingMode: "environment" },
                    {
                        fps: 10,
                        qrbox: { width: 250, height: 250 }
                    },
                    (decodedText, decodedResult) => {
                        // Stop scanning
                        html5QrCode.stop().then(() => {
                            // Send to Livewire
                            @this.processQrCode(decodedText);
                        });
                    },
                    (errorMessage) => {
                        // Ignore scan errors
                    }
                ).catch((err) => {
                    console.error('Camera error:', err);
                    alert('Tidak dapat mengakses kamera. Pastikan izin kamera sudah diberikan.');
                });
            });
        </script>
    @endpush
@endif