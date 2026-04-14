<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="building-office" class="w-6 h-6 text-cyan-600" />
                        Manajemen Perusahaan
                    </h2>
                    <button wire:click="openCreateModal" 
                        class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700 transition">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Perusahaan
                    </button>
                </div>

                @if(session()->has('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center gap-2">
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

                <!-- Filters -->
                <div class="flex flex-wrap gap-4 mb-6">
                    <div class="flex-1 min-w-64">
                        <input type="text" wire:model.live.debounce.300ms="search" 
                            placeholder="Cari nama, bidang usaha, atau kota..."
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <select wire:model.live="statusFilter" 
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Status</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                    <div>
                        <select wire:model.live="verifiedFilter" 
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Verifikasi</option>
                            <option value="1">Terverifikasi</option>
                            <option value="0">Belum Verifikasi</option>
                        </select>
                    </div>
                </div>

                <!-- Companies Table -->
                @if($companies && $companies->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Perusahaan</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Lokasi</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Kuota PKL</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Siswa Aktif</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Verifikasi</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($companies as $company)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-3">
                                                <div class="w-12 h-12 rounded-lg bg-gradient-to-r from-cyan-500 to-blue-500 flex items-center justify-center text-white font-bold text-lg">
                                                    {{ strtoupper(substr($company->name, 0, 2)) }}
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-900 dark:text-white">{{ $company->name }}</p>
                                                    <p class="text-sm text-gray-500">{{ $company->business_field }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <p class="text-gray-900 dark:text-white">{{ $company->city }}</p>
                                            @if($company->province)
                                                <p class="text-sm text-gray-500">{{ $company->province }}</p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                                {{ $company->pkl_quota }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2 py-1 rounded-full text-sm font-semibold 
                                                {{ $company->active_placements_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                                {{ $company->active_placements_count }}/{{ $company->pkl_quota }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button wire:click="toggleVerified({{ $company->id }})" 
                                                class="px-3 py-1 rounded-full text-xs font-semibold transition 
                                                {{ $company->is_verified ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' }}">
                                                {{ $company->is_verified ? '✓ Terverifikasi' : 'Belum Verifikasi' }}
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button wire:click="openDetailModal({{ $company->id }})" 
                                                    class="p-2 text-cyan-600 hover:bg-cyan-100 rounded-lg transition" title="Lihat Detail">
                                                    <x-icon name="eye" class="w-4 h-4" />
                                                </button>
                                                <button wire:click="openEditModal({{ $company->id }})" 
                                                    class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition" title="Edit">
                                                    <x-icon name="pencil" class="w-4 h-4" />
                                                </button>
                                                <button wire:click="confirmDelete({{ $company->id }})" 
                                                    class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition" title="Hapus">
                                                    <x-icon name="trash" class="w-4 h-4" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">{{ $companies->links() }}</div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="building-office" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Belum ada data perusahaan</p>
                        <button wire:click="openCreateModal" class="mt-4 text-indigo-600 hover:text-indigo-800">
                            + Tambah perusahaan pertama
                        </button>
                    </div>
                @endif

                <a href="{{ route('admin.dashboard') }}" class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        @if($showModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto py-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-3xl mx-4 my-auto max-h-screen overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="{{ $editMode ? 'pencil' : 'plus' }}" class="w-5 h-5 text-cyan-600" />
                            {{ $editMode ? 'Edit Data Perusahaan' : 'Tambah Perusahaan Baru' }}
                        </h3>
                        <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <form wire:submit="save">
                        <!-- Admin Account (only for new) -->
                        @if(!$editMode)
                            <div class="mb-6 p-4 bg-cyan-50 dark:bg-cyan-900/20 rounded-lg">
                                <h4 class="font-semibold text-cyan-800 dark:text-cyan-200 mb-3">Akun Admin Perusahaan</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Admin *</label>
                                        <input type="text" wire:model="admin_name" 
                                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                        @error('admin_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Admin *</label>
                                        <input type="email" wire:model="admin_email" 
                                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                        @error('admin_email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password *</label>
                                        <input type="password" wire:model="admin_password" 
                                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                        @error('admin_password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Name -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Perusahaan *</label>
                                <input type="text" wire:model="name" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="PT Example Indonesia">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Business Field -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bidang Usaha *</label>
                                <input type="text" wire:model="business_field" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Teknologi Informasi">
                                @error('business_field') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- PKL Quota -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kuota PKL *</label>
                                <input type="number" wire:model="pkl_quota" min="1" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                @error('pkl_quota') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Address -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alamat *</label>
                                <textarea wire:model="address" rows="2" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Alamat lengkap perusahaan"></textarea>
                                @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- City -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kota *</label>
                                <input type="text" wire:model="city" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Jakarta">
                                @error('city') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Province -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Provinsi</label>
                                <input type="text" wire:model="province" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="DKI Jakarta">
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telepon</label>
                                <input type="text" wire:model="phone" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="021-12345678">
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Perusahaan</label>
                                <input type="email" wire:model="email" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="info@company.com">
                            </div>

                            <!-- Contact Person -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Kontak</label>
                                <input type="text" wire:model="contact_person" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Nama HRD">
                            </div>

                            <!-- Contact Phone -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No. HP Kontak</label>
                                <input type="text" wire:model="contact_phone" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="081234567890">
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi</label>
                                <textarea wire:model="description" rows="2" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Deskripsi singkat perusahaan"></textarea>
                            </div>

                            <!-- Status & Verified -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                                <select wire:model="status" 
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Nonaktif</option>
                                </select>
                            </div>

                            <div class="flex items-center">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" wire:model="is_verified" 
                                        class="rounded border-gray-300 text-cyan-600 focus:ring-cyan-500">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Terverifikasi</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="submit" class="flex-1 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700 transition inline-flex items-center justify-center gap-2">
                                <x-icon name="check" class="w-4 h-4" />
                                {{ $editMode ? 'Update Perusahaan' : 'Simpan Perusahaan' }}
                            </button>
                            <button type="button" wire:click="closeModal" class="flex-1 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- Delete Confirmation Modal -->
        @if($showDeleteModal && $companyToDelete)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <x-icon name="exclamation-triangle" class="w-6 h-6 text-red-600" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Hapus Perusahaan</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-2">
                            Apakah Anda yakin ingin menghapus perusahaan <strong>{{ $companyToDelete->name }}</strong>?
                        </p>
                        @if($companyToDelete->active_placements_count > 0)
                            <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-3 mb-4">
                                <p class="text-red-800 dark:text-red-200 text-sm">
                                    ⚠️ Perusahaan ini masih memiliki {{ $companyToDelete->active_placements_count }} siswa PKL aktif.
                                </p>
                            </div>
                        @endif
                    </div>
                    <div class="flex gap-3">
                        <button wire:click="deleteCompany" 
                            class="flex-1 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition {{ $companyToDelete->active_placements_count > 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                            {{ $companyToDelete->active_placements_count > 0 ? 'disabled' : '' }}>
                            Ya, Hapus
                        </button>
                        <button wire:click="cancelDelete" class="flex-1 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Detail Company Modal -->
        @if($showDetailModal && $selectedCompanyDetail)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto py-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-4xl mx-4 my-auto max-h-screen overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="building-office" class="w-5 h-5 text-cyan-600" />
                            Detail Perusahaan
                        </h3>
                        <button wire:click="closeDetailModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <!-- Company Info -->
                    <div class="bg-gradient-to-r from-cyan-50 to-blue-50 dark:from-cyan-900/20 dark:to-blue-900/20 rounded-lg p-4 mb-6">
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-lg bg-gradient-to-r from-cyan-500 to-blue-500 flex items-center justify-center text-white font-bold text-2xl flex-shrink-0">
                                {{ strtoupper(substr($selectedCompanyDetail->name, 0, 2)) }}
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white">{{ $selectedCompanyDetail->name }}</h4>
                                <p class="text-gray-600 dark:text-gray-400">{{ $selectedCompanyDetail->business_field }}</p>
                                <p class="text-sm text-gray-500">{{ $selectedCompanyDetail->address }}, {{ $selectedCompanyDetail->city }}</p>
                            </div>
                            <div class="text-right">
                                <div class="flex gap-2">
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                        {{ $selectedCompanyDetail->active_placements_count }} Aktif
                                    </span>
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                        {{ $selectedCompanyDetail->completed_placements_count }} Selesai
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Kuota: {{ $selectedCompanyDetail->pkl_quota }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- Filters -->
                    <div class="flex flex-wrap gap-3 mb-4 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Status PKL</label>
                            <select wire:model.live="detailStatusFilter" 
                                class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="completed">Selesai</option>
                                <option value="cancelled">Dibatalkan</option>
                            </select>
                        </div>
                        <div class="flex-1 min-w-[180px]">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Sekolah</label>
                            <select wire:model.live="detailSchoolFilter" 
                                class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Sekolah</option>
                                @foreach($detailSchools as $school)
                                    <option value="{{ $school->id }}">{{ $school->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1 min-w-[180px]">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Periode</label>
                            <select wire:model.live="detailPeriodFilter" 
                                class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Periode</option>
                                @foreach($detailPeriods as $period)
                                    <option value="{{ $period }}">{{ $period }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Students List -->
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                        <x-icon name="academic-cap" class="w-5 h-5 text-cyan-600" />
                        Daftar Siswa PKL
                        <span class="text-sm font-normal text-gray-500">({{ count($companyPlacements) }} siswa)</span>
                    </h4>

                    @if(count($companyPlacements) > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-700">
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Nama Siswa</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Sekolah</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Kelas</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Pembimbing</th>
                                        <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Periode</th>
                                        <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                    @foreach($companyPlacements as $placement)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                            <td class="px-3 py-2">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold">
                                                        {{ strtoupper(substr($placement->student->user->name ?? 'N', 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <p class="font-medium text-gray-900 dark:text-white">{{ $placement->student->user->name ?? '-' }}</p>
                                                        <p class="text-xs text-gray-500">{{ $placement->student->nis ?? '-' }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-2 text-gray-700 dark:text-gray-300">
                                                {{ $placement->student->school->name ?? '-' }}
                                            </td>
                                            <td class="px-3 py-2 text-gray-700 dark:text-gray-300">
                                                {{ $placement->student->class->name ?? '-' }}
                                            </td>
                                            <td class="px-3 py-2 text-gray-700 dark:text-gray-300">
                                                {{ $placement->supervisor->user->name ?? '-' }}
                                            </td>
                                            <td class="px-3 py-2 text-center text-xs">
                                                <span class="text-gray-600 dark:text-gray-400">
                                                    {{ \Carbon\Carbon::parse($placement->start_date)->format('d/m/Y') }} - 
                                                    {{ \Carbon\Carbon::parse($placement->end_date)->format('d/m/Y') }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-2 text-center">
                                                @if($placement->status === 'active')
                                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                                        Aktif
                                                    </span>
                                                @elseif($placement->status === 'completed')
                                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                                        Selesai
                                                    </span>
                                                @else
                                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-semibold">
                                                        {{ ucfirst($placement->status) }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <x-icon name="user-group" class="w-12 h-12 text-gray-300 mx-auto mb-2" />
                            <p class="text-gray-500">Belum ada siswa PKL di perusahaan ini</p>
                        </div>
                    @endif

                    <div class="flex justify-end mt-6">
                        <button wire:click="closeDetailModal" class="w-10 h-10 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center transition">
                            <x-icon name="x-mark" class="w-6 h-6" />
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
