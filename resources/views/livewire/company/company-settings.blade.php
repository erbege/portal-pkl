<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pengaturan Perusahaan') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Flash Messages -->
            @if (session()->has('message'))
                <div
                    class="mb-4 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-xl flex items-center gap-2">
                    <x-icon name="check-circle" class="w-5 h-5" />
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div
                    class="mb-4 p-4 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-xl flex items-center gap-2">
                    <x-icon name="exclamation-circle" class="w-5 h-5" />
                    {{ session('error') }}
                </div>
            @endif

            @if($company)
                <form wire:submit="save" class="space-y-6">

                    <!-- Profile & Logo Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <x-icon name="building-office" class="w-5 h-5 text-indigo-500" />
                                Profil Umum
                            </h3>
                        </div>
                        <div class="p-6 space-y-6">
                            <!-- Logo Upload -->
                            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Logo
                                    Perusahaan</label>
                                <div class="flex items-center space-x-6">
                                    <div class="shrink-0">
                                        @if ($logo)
                                            <img class="h-24 w-24 object-contain rounded-lg border bg-white"
                                                src="{{ $logo->temporaryUrl() }}" alt="Preview Logo">
                                        @elseif ($existingLogo)
                                            <img class="h-24 w-24 object-contain rounded-lg border bg-white"
                                                src="{{ Storage::disk('s3')->temporaryUrl($existingLogo, now()->addMinutes(30)) }}"
                                                alt="Logo Perusahaan">
                                        @else
                                            <div
                                                class="h-24 w-24 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 flex items-center justify-center text-gray-400">
                                                <x-icon name="photo" class="w-8 h-8" />
                                            </div>
                                        @endif

                                        @if ($existingLogo && !$logo)
                                            <button type="button" wire:click="deleteLogo"
                                                wire:confirm="Apakah Anda yakin ingin menghapus logo ini? Tindakan ini tidak dapat dibatalkan."
                                                class="mt-2 text-xs text-red-600 hover:text-red-800 flex items-center justify-center w-full">
                                                <x-icon name="trash" class="w-4 h-4 mr-1" />
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <input type="file" wire:model="logo" accept="image/*"
                                            class="block w-full text-sm text-gray-500 dark:text-gray-400
                                                                                        file:mr-4 file:py-2 file:px-4
                                                                                        file:rounded-full file:border-0
                                                                                        file:text-sm file:font-semibold
                                                                                        file:bg-indigo-50 file:text-indigo-700
                                                                                        hover:file:bg-indigo-100
                                                                                        dark:file:bg-indigo-900/50 dark:file:text-indigo-300">
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            PNG, JPG, GIF max 2MB.
                                        </p>
                                        @error('logo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama
                                        Perusahaan</label>
                                    <input type="text" wire:model="name"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bidang
                                        Usaha</label>
                                    <input type="text" wire:model="business_field"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('business_field') <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi
                                    Singkat</label>
                                <textarea wire:model="description" rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>


                    <!-- Leader Info Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <x-icon name="user-circle" class="w-5 h-5 text-indigo-500" />
                                Informasi Pimpinan
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">Informasi ini akan digunakan sebagai penandatangan pada
                                sertifikat
                                PKL</p>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama
                                    Pimpinan</label>
                                <input type="text" wire:model="leader_name"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                    placeholder="Contoh: Budi Santoso, S.T.">
                                @error('leader_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jabatan</label>
                                <input type="text" wire:model="leader_position"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                    placeholder="Contoh: Direktur Utama">
                                @error('leader_position') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Contact Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <x-icon name="map-pin" class="w-5 h-5 text-indigo-500" />
                                Alamat & Kontak
                            </h3>
                        </div>
                        <div class="p-6 space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat
                                    Lengkap</label>
                                <textarea wire:model="address" rows="2"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                                @error('address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kota/Kabupaten</label>
                                    <input type="text" wire:model="city"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('city') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Provinsi</label>
                                    <input type="text" wire:model="province"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('province') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kode
                                        Pos</label>
                                    <input type="text" wire:model="postal_code"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('postal_code') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Telepon</label>
                                    <input type="text" wire:model="phone"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                                    <input type="email" wire:model="email"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Website</label>
                                    <input type="url" wire:model="website"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('website') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Geofence Settings Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-indigo-600 to-purple-600">
                            <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                                <x-icon name="signal" class="w-5 h-5 text-white" />
                                Pengaturan Radius Absensi
                            </h3>
                            <p class="text-indigo-100 text-sm mt-1">Atur jarak maksimal yang diizinkan untuk siswa melakukan
                                absensi</p>
                        </div>

                        <div class="p-6 space-y-6">
                            <!-- Radius Setting -->
                            <div>
                                <label for="geofence_radius"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Radius yang Diizinkan (meter)
                                </label>
                                <div class="flex items-center gap-4">
                                    <input type="range" wire:model.live="geofence_radius" min="10" max="1000" step="10"
                                        class="flex-1 h-2 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                                    <div class="flex items-center gap-2">
                                        <input type="number" wire:model.live="geofence_radius" id="geofence_radius" min="10"
                                            max="5000"
                                            class="w-24 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-center font-semibold">
                                        <span class="text-gray-500 dark:text-gray-400">m</span>
                                    </div>
                                </div>
                                @error('geofence_radius')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                    Siswa hanya dapat melakukan absensi jika berada dalam radius
                                    <strong>{{ $geofence_radius }} meter</strong> dari lokasi perusahaan.
                                </p>
                            </div>

                            <!-- Visual Indicator -->
                            <div class="flex items-center justify-center py-4">
                                <div class="relative">
                                    <div
                                        class="w-32 h-32 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center border-4 border-dashed border-indigo-300 dark:border-indigo-700">
                                        <div class="text-center">
                                            <div
                                                class="w-8 h-8 mx-auto bg-indigo-600 rounded-full flex items-center justify-center">
                                                <x-icon name="map-pin" class="w-4 h-4 text-white" />
                                            </div>
                                            <span
                                                class="text-xs text-indigo-600 dark:text-indigo-400 font-medium mt-1 block">{{ $geofence_radius }}m</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Mode Settings Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-cyan-600">
                            <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                                <x-icon name="qr-code" class="w-5 h-5 text-white" />
                                Mode Absensi
                            </h3>
                            <p class="text-blue-100 text-sm mt-1">Pilih metode absensi yang diizinkan untuk siswa PKL</p>
                        </div>

                        <div class="p-6 space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Selfie Mode -->
                                <label for="mode_selfie"
                                    class="relative flex cursor-pointer rounded-xl border p-4 transition-all
                                            {{ $attendance_mode === 'selfie' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-gray-700 hover:border-gray-300' }}">
                                    <input type="radio" wire:model.live="attendance_mode" id="mode_selfie" value="selfie"
                                        class="sr-only">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="shrink-0 p-3 rounded-lg {{ $attendance_mode === 'selfie' ? 'bg-blue-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500' }}">
                                            <x-icon name="camera" class="w-6 h-6" />
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900 dark:text-white">Foto Selfie + GPS</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Siswa mengambil foto wajah
                                                saat absensi</p>
                                        </div>
                                    </div>
                                    @if($attendance_mode === 'selfie')
                                        <div class="absolute top-2 right-2">
                                            <x-icon name="check-circle" class="w-6 h-6 text-blue-500" />
                                        </div>
                                    @endif
                                </label>

                                <!-- QR Code Mode -->
                                <label for="mode_qr"
                                    class="relative flex cursor-pointer rounded-xl border p-4 transition-all
                                            {{ $attendance_mode === 'qr_code' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-gray-700 hover:border-gray-300' }}">
                                    <input type="radio" wire:model.live="attendance_mode" id="mode_qr" value="qr_code"
                                        class="sr-only">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="shrink-0 p-3 rounded-lg {{ $attendance_mode === 'qr_code' ? 'bg-blue-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500' }}">
                                            <x-icon name="qr-code" class="w-6 h-6" />
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900 dark:text-white">Scan QR Code + GPS</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Siswa memindai QR yang
                                                ditampilkan mentor</p>
                                        </div>
                                    </div>
                                    @if($attendance_mode === 'qr_code')
                                        <div class="absolute top-2 right-2">
                                            <x-icon name="check-circle" class="w-6 h-6 text-blue-500" />
                                        </div>
                                    @endif
                                </label>
                            </div>
                            @error('attendance_mode')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Check-in/Check-out Time Settings Card -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                            <div class="px-5 py-3 bg-gradient-to-r from-green-600 to-teal-600">
                                <h3 class="text-base font-semibold text-white flex items-center gap-2">
                                    <x-icon name="clock" class="w-5 h-5 text-white" />
                                    Pengaturan Waktu Absensi
                                </h3>
                            </div>

                            <div class="p-5 space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <!-- Check-in Time -->
                                    <div>
                                        <label for="check_in_time"
                                            class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            <x-icon name="arrow-right-on-rectangle" class="w-3 h-3 inline text-green-500" />
                                            Waktu Masuk
                                        </label>
                                        <input type="time" wire:model="check_in_time" id="check_in_time"
                                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm font-semibold">
                                        @error('check_in_time')
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Check-out Time -->
                                    <div>
                                        <label for="check_out_time"
                                            class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            <x-icon name="arrow-left-on-rectangle" class="w-3 h-3 inline text-red-500" />
                                            Waktu Pulang
                                        </label>
                                        <input type="time" wire:model="check_out_time" id="check_out_time"
                                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm font-semibold">
                                        @error('check_out_time')
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Visual Schedule -->
                                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3">
                                    <p class="text-xs text-gray-600 dark:text-gray-400 text-center">
                                        <span
                                            class="font-semibold text-green-600 dark:text-green-400">{{ $check_in_time }}</span>
                                        <span class="mx-1">→</span>
                                        <span class="text-gray-500">Jam Kerja</span>
                                        <span class="mx-1">→</span>
                                        <span
                                            class="font-semibold text-red-600 dark:text-red-400">{{ $check_out_time }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Location Settings Card -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                            <div class="px-5 py-3 border-b border-gray-200 dark:border-gray-700">
                                <h3 class="text-base font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                    <x-icon name="map" class="w-5 h-5 text-gray-500" />
                                    Koordinat Lokasi Perusahaan
                                </h3>
                            </div>

                            <div class="p-5 space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <!-- Latitude -->
                                    <div>
                                        <label for="latitude"
                                            class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Latitude
                                        </label>
                                        <input type="number" wire:model="latitude" id="latitude" step="0.00000001"
                                            placeholder="-6.200000"
                                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm">
                                        @error('latitude')
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Longitude -->
                                    <div>
                                        <label for="longitude"
                                            class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Longitude
                                        </label>
                                        <input type="number" wire:model="longitude" id="longitude" step="0.00000001"
                                            placeholder="106.816666"
                                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm">
                                        @error('longitude')
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    <strong>Tip:</strong> Dapatkan koordinat dari Google Maps (klik kanan lokasi).
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="flex justify-end">
                        <x-primary-button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600">
                            <x-icon name="check" class="w-5 h-5 mr-2" />
                            Simpan Pengaturan
                        </x-primary-button>
                    </div>
                </form>
            @else
                <!-- No Company -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 text-center">
                    <x-icon name="building-office-2" class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4" />
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Perusahaan Tidak Ditemukan</h3>
                    <p class="text-gray-500 dark:text-gray-400">Data perusahaan Anda belum terdaftar dalam sistem.</p>
                </div>
            @endif
        </div>
    </div>
</div>