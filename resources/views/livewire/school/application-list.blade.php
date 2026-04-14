<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if($isReviewing && $selectedApplication)
            <!-- Review Detail -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="clipboard-document-list" class="w-6 h-6 text-indigo-600" />
                            Detail Pengajuan PKL
                        </h2>
                        <button wire:click="cancelReview" class="text-gray-500 hover:text-gray-700 p-2">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Student Info -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                <x-icon name="user" class="w-5 h-5 text-blue-500" />
                                Data Siswa
                            </h3>
                            <div class="space-y-2 text-sm">
                                <p><span class="text-gray-500">Nama:</span> <span
                                        class="text-gray-900 dark:text-white font-medium text-xl">{{ $selectedApplication->student->user->name }}</span>
                                </p>
                                <p><span class="text-gray-500">NIS:</span> {{ $selectedApplication->student->nis ?? '-' }}
                                </p>
                                <p><span class="text-gray-500">Kelas:</span>
                                    {{ $selectedApplication->student->class->name ?? '-' }}</p>
                                <p><span class="text-gray-500">Email:</span>
                                    {{ $selectedApplication->student->user->email }}</p>
                            </div>
                        </div>

                        <!-- Company Info -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                <x-icon name="building-office" class="w-5 h-5 text-green-500" />
                                Perusahaan Tujuan
                            </h3>
                            <div class="space-y-2 text-sm">
                                <p><span class="text-gray-500">Nama:</span> <span
                                        class="text-gray-900 dark:text-white font-medium">{{ $selectedApplication->company->name }}</span>
                                </p>
                                <p><span class="text-gray-500">Bidang:</span>
                                    {{ $selectedApplication->company->business_field }}</p>
                                <p><span class="text-gray-500">Alamat:</span> {{ $selectedApplication->company->address }},
                                    {{ $selectedApplication->company->city }}
                                </p>
                                <p><span class="text-gray-500">Kuota Tersedia:</span>
                                    {{ $selectedApplication->company->available_quota }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Application Details -->
                    <div class="space-y-4 mb-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <p class="text-sm text-gray-500 flex items-center gap-1">
                                    <x-icon name="calendar" class="w-4 h-4" />
                                    Tanggal Pengajuan
                                </p>
                                <p class="font-medium text-gray-900 dark:text-white">
                                    {{ $selectedApplication->applied_date->format('d M Y') }}
                                </p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <p class="text-sm text-gray-500 flex items-center gap-1">
                                    <x-icon name="clock" class="w-4 h-4" />
                                    Periode PKL
                                </p>
                                <p class="font-medium text-gray-900 dark:text-white">
                                    {{ $selectedApplication->start_date?->format('d M Y') ?? '-' }} -
                                    {{ $selectedApplication->end_date?->format('d M Y') ?? '-' }}
                                </p>
                            </div>
                        </div>

                        @if($selectedApplication->motivation_letter)
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Surat Motivasi</h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    {{ $selectedApplication->motivation_letter }}
                                </p>
                            </div>
                        @endif

                        @if($selectedApplication->cv_file)
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2">CV / Resume</h4>
                                <a href="{{ $selectedApplication->cv_file_url }}" target="_blank"
                                    class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 gap-1">
                                    <x-icon name="document-text" class="w-4 h-4" />
                                    Lihat CV
                                </a>
                            </div>
                        @endif
                    </div>

                    @if($selectedApplication->status === 'submitted' || $selectedApplication->status === 'school_review')
                        <!-- Review Form -->
                        <div class="border-t dark:border-gray-700 pt-6">
                            <!-- Supervisor Selection -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Guru Pembimbing <span class="text-red-500">*</span>
                                </label>
                                <select wire:model="supervisor_id"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">-- Pilih Guru Pembimbing --</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">
                                            {{ $teacher->user->name }}
                                            ({{ $teacher->active_students_count }}/{{ $teacher->max_students }} siswa)
                                        </option>
                                    @endforeach
                                </select>
                                @error('supervisor_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Catatan Review
                            </label>
                            <textarea wire:model="reviewNotes" rows="3"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Catatan atau alasan persetujuan/penolakan..."></textarea>
                            @error('reviewNotes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                            <div class="flex gap-4 mt-4">
                                <button wire:click="approveApplication"
                                    class="flex-1 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition inline-flex items-center justify-center gap-2">
                                    <x-icon name="check-circle" class="w-5 h-5" />
                                    Setujui & Teruskan ke Perusahaan
                                </button>
                                <button wire:click="rejectApplication"
                                    class="flex-1 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition inline-flex items-center justify-center gap-2">
                                    <x-icon name="x-circle" class="w-5 h-5" />
                                    Tolak
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="border-t dark:border-gray-700 pt-6">
                            <p class="text-center text-gray-500">
                                Status: <span
                                    class="font-semibold">{{ ucfirst(str_replace('_', ' ', $selectedApplication->status)) }}</span>
                            </p>
                            @if($selectedApplication->school_notes)
                                <p class="mt-2 text-center text-gray-600 italic">{{ $selectedApplication->school_notes }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @else
            <!-- Application List -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="clipboard-document-list" class="w-6 h-6 text-indigo-600" />
                            Pengajuan PKL Siswa
                        </h2>
                    </div>

                    <!-- Filters -->
                    <div class="flex flex-wrap gap-4 mb-6">
                        <div class="flex-1 min-w-64">
                            <input type="text" wire:model.live.debounce.300ms="search"
                                placeholder="Cari nama siswa atau perusahaan..."
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div>
                            <select wire:model.live="statusFilter"
                                class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Status</option>
                                <option value="draft">Draft</option>
                                <option value="submitted">Diajukan</option>
                                <option value="school_review">Sedang Direview</option>
                                <option value="school_approved">Disetujui Sekolah</option>
                                <option value="school_rejected">Ditolak Sekolah</option>
                                <option value="company_review">Review Perusahaan</option>
                                <option value="accepted">Diterima</option>
                                <option value="rejected">Ditolak Perusahaan</option>
                                <option value="cancelled">Dibatalkan</option>
                            </select>
                        </div>
                    </div>

                    @if(session()->has('success'))
                        <div
                            class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center gap-2">
                            <x-icon name="check-circle" class="w-5 h-5" />
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Applications Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Perusahaan
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($applications as $app)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $app->student->user->name }}
                                            </div>
                                            <div class="text-xs text-gray-500">{{ $app->student->class->name ?? '-' }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                            {{ $app->company->name }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $app->applied_date->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs rounded-full 
                                                                                                        {{ $app->status === 'submitted' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                                                                        {{ $app->status === 'school_approved' ? 'bg-green-100 text-green-800' : '' }}
                                                                                                        {{ $app->status === 'school_rejected' ? 'bg-red-100 text-red-800' : '' }}
                                                                                                        {{ $app->status === 'accepted' ? 'bg-blue-100 text-blue-800' : '' }}
                                                                                                    ">
                                                {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <button wire:click="startReview({{ $app->id }})"
                                                class="text-indigo-600 hover:text-indigo-900 text-sm inline-flex items-center gap-1">
                                                <x-icon name="eye" class="w-4 h-4" />
                                                {{ in_array($app->status, ['submitted', 'school_review']) ? 'Review' : 'Detail' }}
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                            Tidak ada pengajuan PKL
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">{{ $applications->links() }}</div>

                    <a href="{{ route('school.dashboard') }}"
                        class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>