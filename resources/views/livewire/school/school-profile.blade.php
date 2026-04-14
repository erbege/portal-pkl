<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <!-- Header -->
                <div class="mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="building-office" class="w-8 h-8 text-indigo-600" />
                        Profil Sekolah
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Kelola informasi detail sekolah dan logo instansi.
                    </p>
                </div>

                @if (session()->has('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                <form wire:submit="save" class="space-y-6">
                    <!-- Logo Section -->
                    <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Logo Sekolah</label>
                        <div class="flex items-center space-x-6">
                            <div class="shrink-0">
                                @if ($logo)
                                    <img class="h-24 w-24 object-contain rounded-lg border bg-white" src="{{ $logo->temporaryUrl() }}" alt="Preview Logo">
                                @elseif ($existingLogo)
                                    <img class="h-24 w-24 object-contain rounded-lg border bg-white" src="{{ Storage::disk('s3')->temporaryUrl($existingLogo, now()->addMinutes(30)) }}" alt="Logo Sekolah">
                                @else
                                    <div class="h-24 w-24 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 flex items-center justify-center text-gray-400">
                                        <x-icon name="photo" class="w-8 h-8" />
                                    </div>
                                @endif
                                
                                @if ($existingLogo && !$logo)
                                    <button type="button" wire:click="deleteLogo" wire:confirm="Apakah Anda yakin ingin menghapus logo ini?"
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
                                    dark:file:bg-indigo-900/50 dark:file:text-indigo-300
                                    ">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    PNG, JPG, GIF up to 2MB.
                                </p>
                                @error('logo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Sekolah</label>
                                <input type="text" wire:model="name" id="name"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="npsn" class="block text-sm font-medium text-gray-700 dark:text-gray-300">NPSN</label>
                                <input type="text" wire:model="npsn" id="npsn"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('npsn') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="principal_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kepala Sekolah</label>
                                <input type="text" wire:model="principal_name" id="principal_name"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('principal_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Telepon</label>
                                <input type="text" wire:model="phone" id="phone"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                                <input type="email" wire:model="email" id="email"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="website" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Website</label>
                                <input type="url" wire:model="website" id="website"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('website') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-6">
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Lengkap</label>
                                <textarea wire:model="address" id="address" rows="4"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                                @error('address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kota/Kabupaten</label>
                                <input type="text" wire:model="city" id="city"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('city') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="province" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Provinsi</label>
                                <input type="text" wire:model="province" id="province"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('province') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kode Pos</label>
                                <input type="text" wire:model="postal_code" id="postal_code"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('postal_code') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-6 border-t border-gray-200 dark:border-gray-700">
                        <x-primary-button type="submit" wire:loading.attr="disabled">
                            <x-icon name="check" class="w-4 h-4 mr-1" />
                            {{ __('Simpan Perubahan') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
