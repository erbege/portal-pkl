<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <x-icon name="clipboard-document-list" class="w-6 h-6 text-indigo-600" />
                    Status Pengajuan PKL
                </h2>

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

                @if(!$application)
                    <div class="text-center py-12">
                        <x-icon name="clipboard-document-list" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500 mb-4">Belum ada pengajuan PKL</p>
                        <a href="{{ route('student.application.create') }}" 
                            class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition">
                            <x-icon name="plus" class="w-5 h-5" />
                            Ajukan PKL Sekarang
                        </a>
                    </div>
                @else
                    <!-- Application Info -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-lg bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-xl">
                                {{ strtoupper(substr($application->company->name, 0, 2)) }}
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $application->company->name }}</h3>
                                <p class="text-gray-600 dark:text-gray-400">{{ $application->company->business_field }}</p>
                                <p class="text-sm text-gray-500 flex items-center gap-1 mt-1">
                                    <x-icon name="map-pin" class="w-3 h-3" />
                                    {{ $application->company->address }}, {{ $application->company->city }}
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mt-4 pt-4 border-t border-gray-200 dark:border-gray-600">
                            <div>
                                <span class="text-sm text-gray-500">Tanggal Mulai</span>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($application->start_date)->format('d M Y') }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Tanggal Selesai</span>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($application->end_date)->format('d M Y') }}</p>
                            </div>
                        </div>
                        @if($application->supervisor)
                            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-600">
                                <span class="text-sm text-gray-500">Guru Pembimbing</span>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $application->supervisor->user->name }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Status Timeline -->
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-4">Progress Pengajuan</h4>
                        
                        @if(in_array($application->status, ['rejected', 'school_rejected', 'company_rejected']))
                            <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-4">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-red-100 rounded-full">
                                        <x-icon name="x-circle" class="w-6 h-6 text-red-600" />
                                    </div>
                                    <div>
                                        <h5 class="font-semibold text-red-800 dark:text-red-200">Pengajuan Ditolak</h5>
                                        <p class="text-sm text-red-600 dark:text-red-300">
                                            @if($application->status === 'school_rejected')
                                                Ditolak oleh sekolah
                                            @else
                                                Ditolak oleh perusahaan
                                            @endif
                                        </p>
                                        @if($application->rejection_reason)
                                            <p class="text-sm text-gray-600 mt-2">Alasan: {{ $application->rejection_reason }}</p>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ route('student.application.create') }}" 
                                    class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                    <x-icon name="arrow-path" class="w-4 h-4" />
                                    Ajukan Ulang
                                </a>
                            </div>
                        @else
                            <div class="relative">
                                @foreach($statusSteps as $index => $step)
                                    <div class="flex items-start gap-4 {{ $index < count($statusSteps) - 1 ? 'pb-8' : '' }}">
                                        <!-- Step indicator -->
                                        <div class="relative">
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center 
                                                {{ $index <= $currentStep ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-500' }}">
                                                @if($index < $currentStep)
                                                    <x-icon name="check" class="w-5 h-5" />
                                                @elseif($index == $currentStep)
                                                    <div class="w-3 h-3 bg-white rounded-full animate-pulse"></div>
                                                @else
                                                    <span class="text-sm font-semibold">{{ $index + 1 }}</span>
                                                @endif
                                            </div>
                                            @if($index < count($statusSteps) - 1)
                                                <div class="absolute top-10 left-1/2 -translate-x-1/2 w-0.5 h-8 
                                                    {{ $index < $currentStep ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                                            @endif
                                        </div>
                                        <!-- Step content -->
                                        <div class="flex-1 pt-1">
                                            <h5 class="font-semibold {{ $index <= $currentStep ? 'text-gray-900 dark:text-white' : 'text-gray-400' }}">
                                                {{ $step['label'] }}
                                            </h5>
                                            <p class="text-sm {{ $index <= $currentStep ? 'text-gray-600 dark:text-gray-400' : 'text-gray-400' }}">
                                                {{ $step['description'] }}
                                            </p>
                                            @if($index == $currentStep && $application->updated_at)
                                                <p class="text-xs text-indigo-600 mt-1">
                                                    {{ $application->updated_at->diffForHumans() }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    @if(in_array($application->status, ['submitted', 'school_approved']))
                        <div class="border-t pt-6">
                            <button wire:click="cancelApplication" 
                                wire:confirm="Apakah Anda yakin ingin membatalkan pengajuan ini?"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition">
                                <x-icon name="x-mark" class="w-4 h-4" />
                                Batalkan Pengajuan
                            </button>
                        </div>
                    @endif
                @endif

                <a href="{{ route('student.dashboard') }}" 
                    class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
