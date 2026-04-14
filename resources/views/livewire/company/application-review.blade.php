<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if($isReviewing && $selectedApplication)
            <!-- Review Modal -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="clipboard-document-list" class="w-6 h-6 text-yellow-600" />
                            Review Lamaran PKL
                        </h2>
                        <button wire:click="cancelReview" class="text-gray-500 hover:text-gray-700 p-2">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <!-- Student Info -->
                    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 rounded-lg p-6 text-white mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-full overflow-hidden bg-white/20 shrink-0">
                                @if($selectedApplication->student->photo)
                                    <img src="{{ $selectedApplication->student->photo_url }}" alt="{{ $selectedApplication->student->user->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-2xl font-bold">
                                        {{ strtoupper(substr($selectedApplication->student->user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h3 class="text-xl font-bold">{{ $selectedApplication->student->user->name }}</h3>
                                <p class="text-blue-200">{{ $selectedApplication->student->class->name ?? '-' }} |
                                    {{ $selectedApplication->student->school->name ?? '-' }}</p>
                                <p class="text-blue-200">{{ $selectedApplication->student->user->email }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Application Details -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                <x-icon name="calendar" class="w-5 h-5 text-indigo-500" />
                                Detail Lamaran
                            </h4>
                            <div class="space-y-2 text-sm">
                                <p><span class="text-gray-500">Tanggal Daftar:</span> <span
                                        class="font-medium text-gray-900 dark:text-white">{{ $selectedApplication->applied_date->format('d M Y') }}</span>
                                </p>
                                <p><span class="text-gray-500">Periode PKL:</span>
                                    {{ $selectedApplication->start_date?->format('d M Y') ?? '-' }} -
                                    {{ $selectedApplication->end_date?->format('d M Y') ?? '-' }}</p>
                                <p><span class="text-gray-500">Guru Pembimbing:</span>
                                    {{ $selectedApplication->supervisor->user->name ?? 'Belum ditentukan' }}</p>
                                <p><span class="text-gray-500">Status Sekolah:</span>
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-800">
                                        Disetujui Sekolah
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Contact -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                <x-icon name="user" class="w-5 h-5 text-green-500" />
                                Kontak
                            </h4>
                            <div class="space-y-2 text-sm">
                                <p><span class="text-gray-500">Email:</span>
                                    {{ $selectedApplication->student->user->email }}</p>
                                <p><span class="text-gray-500">Telepon:</span>
                                    {{ $selectedApplication->student->user->phone ?? '-' }}</p>
                                <p><span class="text-gray-500">Alamat:</span>
                                    {{ $selectedApplication->student->address ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Motivation Letter -->
                    @if($selectedApplication->motivation_letter)
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Surat Motivasi</h4>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-gray-700 dark:text-gray-300">
                                {{ $selectedApplication->motivation_letter }}
                            </div>
                        </div>
                    @endif

                    <!-- CV -->
                    @if($selectedApplication->cv_file)
                        <div class="mb-6">
                            <a href="{{ $selectedApplication->cv_file_url }}" target="_blank"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                                <x-icon name="document-text" class="w-4 h-4" />
                                Lihat CV / Resume
                            </a>
                        </div>
                    @endif

                    @if($selectedApplication->status === 'school_approved')
                        <!-- Review Form -->
                        <div class="border-t dark:border-gray-700 pt-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Catatan (Opsional)
                            </label>
                            <textarea wire:model="reviewNotes" rows="3"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Catatan untuk siswa..."></textarea>

                            <div class="flex gap-4 mt-4">
                                <button wire:click="acceptApplication"
                                    class="flex-1 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition inline-flex items-center justify-center gap-2"
                                    wire:loading.attr="disabled">
                                    <x-icon name="check-circle" class="w-5 h-5" />
                                    Terima Magang
                                </button>
                                <button wire:click="rejectApplication"
                                    class="flex-1 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition inline-flex items-center justify-center gap-2"
                                    wire:loading.attr="disabled">
                                    <x-icon name="x-circle" class="w-5 h-5" />
                                    Tolak
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="border-t dark:border-gray-700 pt-6 text-center">
                            <p class="text-gray-500">Status:
                                <span
                                    class="font-semibold {{ $selectedApplication->status === 'accepted' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $selectedApplication->status === 'accepted' ? 'Diterima' : 'Ditolak' }}
                                </span>
                            </p>
                            @if($selectedApplication->company_notes)
                                <p class="mt-2 text-gray-600 italic">{{ $selectedApplication->company_notes }}</p>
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
                            <x-icon name="clipboard-document-list" class="w-6 h-6 text-yellow-600" />
                            Lamaran PKL Masuk
                        </h2>
                        <div class="flex flex-col sm:flex-row gap-4 mt-4 sm:mt-0 w-full sm:w-auto">
                            <select wire:model.live="schoolFilter"
                                class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white w-full sm:w-auto">
                                <option value="">Semua Sekolah</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}">{{ $school->name }}</option>
                                @endforeach
                            </select>
                            
                            <input type="date" wire:model.live="dateFilter"
                                class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white w-full sm:w-auto">

                            <select wire:model.live="statusFilter"
                                class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white w-full sm:w-auto">
                                <option value="">Semua Status</option>
                                <option value="school_approved">Menunggu Review</option>
                                <option value="accepted">Diterima</option>
                                <option value="rejected">Ditolak</option>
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

                    @if($applications && $applications->count() > 0)
                        <div class="space-y-4">
                            @foreach($applications as $app)

                                <div class="border-l-4 {{ 
                                            $app->status === 'accepted' ? 'border-green-500' :
                                            ($app->status === 'rejected' ? 'border-red-500' : 'border-yellow-500') 
                                        }} bg-gray-50 dark:bg-gray-700 rounded-r-lg p-4 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <div class="flex justify-between items-start">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-200 shrink-0">
                                                @if($app->student->photo)
                                                    <img src="{{ $app->student->photo_url }}" alt="{{ $app->student->user->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold">
                                                        {{ strtoupper(substr($app->student->user->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900 dark:text-white">
                                                    {{ $app->student->user->name }}</h4>
                                                <p class="text-sm text-gray-500">{{ $app->student->class->name ?? '-' }} | Daftar:
                                                    {{ $app->applied_date->format('d M Y') }}</p>
                                                <p class="text-sm text-gray-500">Periode:
                                                    {{ $app->start_date?->format('d M') ?? '-' }} -
                                                    {{ $app->end_date?->format('d M Y') ?? '-' }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="px-2 py-1 text-xs rounded-full {{ 
                                                            $app->status === 'accepted' ? 'bg-green-100 text-green-800' :
                                                            ($app->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') 
                                                        }}">
                                                {{ $app->status === 'accepted' ? 'Diterima' :
                                                    ($app->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                                            </span>
                                            <button wire:click="startReview({{ $app->id }})"
                                                class="px-4 py-2 {{ $app->status === 'school_approved' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg text-sm hover:opacity-90 inline-flex items-center gap-1">
                                                <x-icon name="eye" class="w-4 h-4" />
                                                {{ $app->status === 'school_approved' ? 'Review' : 'Detail' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">{{ $applications->links() }}</div>
                    @else
                        <div class="text-center py-12">
                            <x-icon name="clipboard-document-list" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                            <p class="text-gray-500">Tidak ada lamaran</p>
                        </div>
                    @endif

                    <a href="{{ route('company.dashboard') }}"
                        class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>