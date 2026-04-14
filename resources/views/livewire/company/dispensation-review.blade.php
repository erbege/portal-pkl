<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="document-text" class="w-6 h-6 text-purple-600" />
                        Permintaan Dispensasi
                    </h2>
                    <select wire:model.live="statusFilter"
                        class="mt-4 sm:mt-0 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>

                @if(session()->has('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center gap-2">
                        <x-icon name="check-circle" class="w-5 h-5" />
                        {{ session('success') }}
                    </div>
                @endif

                @if($requests && $requests->count() > 0)
                    <div class="space-y-4">
                        @foreach($requests as $request)
                            <div class="border rounded-lg p-4 {{ $request->status === 'pending' ? 'border-yellow-300 bg-yellow-50 dark:bg-yellow-900/20' : 'dark:border-gray-700' }}">
                                <div class="flex flex-wrap items-start justify-between gap-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                                {{ $request->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                                   ($request->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ $request->status_text }}
                                            </span>
                                            <span class="text-gray-500 text-sm">{{ $request->created_at->diffForHumans() }}</span>
                                        </div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">{{ $request->school->name }}</h3>
                                        <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $request->reason }}</p>
                                        <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-500">
                                            <span class="inline-flex items-center gap-1">
                                                <x-icon name="calendar" class="w-4 h-4" />
                                                {{ $request->start_date->format('d/m/Y') }} - {{ $request->end_date->format('d/m/Y') }}
                                            </span>
                                            <span class="inline-flex items-center gap-1">
                                                <x-icon name="users" class="w-4 h-4" />
                                                {{ $request->students->count() }} siswa
                                            </span>
                                        </div>
                                        <div class="flex flex-wrap gap-1 mt-2">
                                            @foreach($request->students->take(5) as $student)
                                                <span class="px-2 py-0.5 bg-purple-100 text-purple-800 rounded text-xs">
                                                    {{ $student->user->name }}
                                                </span>
                                            @endforeach
                                            @if($request->students->count() > 5)
                                                <span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-xs">
                                                    +{{ $request->students->count() - 5 }} lainnya
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex gap-2">
                                        <button wire:click="showDetail({{ $request->id }})"
                                            class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">
                                            Detail
                                        </button>
                                        @if($request->status === 'pending')
                                            <button wire:click="openActionModal({{ $request->id }}, 'approve')"
                                                class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm">
                                                Setujui
                                            </button>
                                            <button wire:click="openActionModal({{ $request->id }}, 'reject')"
                                                class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">
                                                Tolak
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6">{{ $requests->links() }}</div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="document-text" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Belum ada permintaan dispensasi</p>
                    </div>
                @endif

                <a href="{{ route('company.dashboard') }}"
                    class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Detail Modal -->
        @if($showDetailModal && $detailRequest)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto py-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-lg mx-4 my-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Detail Dispensasi</h3>
                        <button wire:click="closeDetailModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Sekolah</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $detailRequest->school->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Diajukan Oleh</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $detailRequest->creator->name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tanggal</span>
                            <span class="font-medium text-gray-900 dark:text-white">
                                {{ $detailRequest->start_date->format('d/m/Y') }} - {{ $detailRequest->end_date->format('d/m/Y') }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Durasi</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $detailRequest->duration }} hari</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block mb-1">Alasan</span>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $detailRequest->reason }}</p>
                            @if($detailRequest->description)
                                <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $detailRequest->description }}</p>
                            @endif
                        </div>
                        @if($detailRequest->attachment)
                            <a href="{{ $detailRequest->attachment_url }}" target="_blank"
                                class="inline-flex items-center gap-2 text-purple-600 hover:text-purple-800">
                                <x-icon name="paper-clip" class="w-4 h-4" />
                                Lihat Surat Dispensasi
                            </a>
                        @endif
                        <div>
                            <span class="text-gray-500 block mb-2">Siswa ({{ $detailRequest->students->count() }})</span>
                            <div class="flex flex-wrap gap-2">
                                @foreach($detailRequest->students as $student)
                                    <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs">
                                        {{ $student->user->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <button wire:click="closeDetailModal"
                        class="w-full mt-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center justify-center gap-2">
                        <x-icon name="x-mark" class="w-5 h-5" />
                    </button>
                </div>
            </div>
        @endif

        <!-- Action Modal -->
        @if($showActionModal && $selectedRequest)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full mb-4
                            {{ $action === 'approve' ? 'bg-green-100' : 'bg-red-100' }}">
                            <x-icon name="{{ $action === 'approve' ? 'check' : 'x-mark' }}" 
                                class="w-6 h-6 {{ $action === 'approve' ? 'text-green-600' : 'text-red-600' }}" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                            {{ $action === 'approve' ? 'Setujui Dispensasi?' : 'Tolak Dispensasi?' }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            {{ $selectedRequest->students->count() }} siswa dari {{ $selectedRequest->school->name }}
                            untuk tanggal {{ $selectedRequest->start_date->format('d/m/Y') }} - {{ $selectedRequest->end_date->format('d/m/Y') }}
                        </p>

                        @if($action === 'reject')
                            <div class="text-left mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Alasan Penolakan *
                                </label>
                                <textarea wire:model="rejectionReason" rows="2"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Jelaskan alasan penolakan..."></textarea>
                                @error('rejectionReason') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    </div>
                    <div class="flex gap-3">
                        <button wire:click="confirmAction"
                            class="flex-1 py-2 text-white rounded-lg transition
                                {{ $action === 'approve' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700' }}">
                            {{ $action === 'approve' ? 'Ya, Setujui' : 'Ya, Tolak' }}
                        </button>
                        <button wire:click="closeActionModal"
                            class="flex-1 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
