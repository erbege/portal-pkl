<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="#" class="flex items-center gap-2">
                        <img src="{{ asset('images/logo.png') }}" alt="Portal PKL" class="h-10">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex items-center">

                    {{-- ========== STUDENT NAVIGATION ========== --}}
                    @role('student')
                    <x-nav-link :href="route('student.dashboard')" :active="request()->routeIs('student.dashboard')">
                        <x-icon name="home" class="w-4 h-4 mr-1" />
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('student.attendance')" :active="request()->routeIs('student.attendance')">
                        <x-icon name="map-pin" class="w-4 h-4 mr-1" />
                        {{ __('Kehadiran') }}
                    </x-nav-link>
                    <x-nav-link :href="route('student.journals')" :active="request()->routeIs('student.journals*')">
                        <x-icon name="document-text" class="w-4 h-4 mr-1" />
                        {{ __('Jurnal') }}
                    </x-nav-link>
                    <x-nav-link :href="route('student.application.status')"
                        :active="request()->routeIs('student.application.*')">
                        <x-icon name="clipboard-document-list" class="w-4 h-4 mr-1" />
                        {{ __('Pengajuan') }}
                    </x-nav-link>
                    <x-nav-link :href="route('student.leave-requests')"
                        :active="request()->routeIs('student.leave-requests')">
                        <x-icon name="calendar-days" class="w-4 h-4 mr-1" />
                        {{ __('Izin') }}
                    </x-nav-link>
                    @endrole

                    {{-- ========== TEACHER NAVIGATION ========== --}}
                    @role('teacher')
                    <x-nav-link :href="route('school.dashboard')" :active="request()->routeIs('school.dashboard')">
                        <x-icon name="home" class="w-4 h-4 mr-1" />
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('school.students')" :active="request()->routeIs('school.students') && !request()->routeIs('school.students.manage')">
                        <x-icon name="users" class="w-4 h-4 mr-1" />
                        {{ __('Monitoring') }}
                    </x-nav-link>
                    <x-nav-link :href="route('school.attendance')" :active="request()->routeIs('school.attendance')">
                        <x-icon name="chart-bar" class="w-4 h-4 mr-1" />
                        {{ __('Kehadiran') }}
                    </x-nav-link>
                    <x-nav-link :href="route('school.journals')" :active="request()->routeIs('school.journals*')">
                        <x-icon name="document-text" class="w-4 h-4 mr-1" />
                        {{ __('Jurnal') }}
                    </x-nav-link>
                    <x-nav-link :href="route('school.students.manage')"
                        :active="request()->routeIs('school.students.manage')">
                        <x-icon name="user" class="w-4 h-4 mr-1" />
                        {{ __('Data Siswa') }}
                    </x-nav-link>
                    @endrole

                    {{-- ========== SCHOOL ADMIN NAVIGATION ========== --}}
                    @role('school-admin')
                    <x-nav-link :href="route('school.dashboard')" :active="request()->routeIs('school.dashboard')">
                        <x-icon name="home" class="w-4 h-4 mr-1" />
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <!-- <x-nav-link :href="route('school.applications')"
                        :active="request()->routeIs('school.applications')">
                        <x-icon name="clipboard-document-list" class="w-4 h-4 mr-1" />
                        {{ __('Pengajuan') }}
                    </x-nav-link> -->

                    <x-dropdown align="left" width="48" :active="request()->routeIs('school.applications') || request()->routeIs('school.dispensations')">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition">
                                <x-icon name="cog-6-tooth" class="w-4 h-4 mr-1" />
                                {{ __('Pengajuan') }}
                                <x-icon name="chevron-down" class="w-3 h-3 ml-1" />
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('school.applications')">
                                <x-icon name="user" class="w-4 h-4 mr-2 inline" />
                                {{ __('PKL') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('school.dispensations')">
                                <x-icon name="academic-cap" class="w-4 h-4 mr-2 inline" />
                                {{ __('Dispensasi') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>


                    <!-- <x-nav-link :href="route('school.students')" :active="request()->routeIs('school.students') && !request()->routeIs('school.students.manage')">
                        <x-icon name="users" class="w-4 h-4 mr-1" />
                        {{ __('Monitoring') }}
                    </x-nav-link> -->

                    {{-- Monitoring Dropdown --}}
                    <x-dropdown align="left" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition">
                                <x-icon name="cog-6-tooth" class="w-4 h-4 mr-1" />
                                {{ __('Monitoring') }}
                                <x-icon name="chevron-down" class="w-3 h-3 ml-1" />
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('school.students')">
                                <x-icon name="user" class="w-4 h-4 mr-2 inline" />
                                {{ __('Siswa PKL') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('school.attendance')">
                                <x-icon name="academic-cap" class="w-4 h-4 mr-2 inline" />
                                {{ __('Kehadiran') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('school.journals')">
                                <x-icon name="users" class="w-4 h-4 mr-2 inline" />
                                {{ __('Jurnal') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>




                    <!-- <x-nav-link :href="route('school.attendance')" :active="request()->routeIs('school.attendance')">
                        <x-icon name="chart-bar" class="w-4 h-4 mr-1" />
                        {{ __('Kehadiran') }}
                    </x-nav-link>
                    <x-nav-link :href="route('school.journals')" :active="request()->routeIs('school.journals*')">
                        <x-icon name="document-text" class="w-4 h-4 mr-1" />
                        {{ __('Jurnal') }}
                    </x-nav-link> -->
                    <!-- <x-nav-link :href="route('school.dispensations')"
                        :active="request()->routeIs('school.dispensations')">
                        <x-icon name="document-plus" class="w-4 h-4 mr-1" />
                        {{ __('Dispensasi') }}
                    </x-nav-link> -->

                    {{-- Data Management Dropdown --}}
                    <x-dropdown align="left" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition">
                                <x-icon name="cog-6-tooth" class="w-4 h-4 mr-1" />
                                {{ __('Master Data') }}
                                <x-icon name="chevron-down" class="w-3 h-3 ml-1" />
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('school.profile')">
                                <x-icon name="building-library" class="w-4 h-4 mr-2 inline" />
                                {{ __('Profil Sekolah') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('school.students.manage')">
                                <x-icon name="user" class="w-4 h-4 mr-2 inline" />
                                {{ __('Data Siswa') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('school.classes')">
                                <x-icon name="academic-cap" class="w-4 h-4 mr-2 inline" />
                                {{ __('Data Kelas') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('school.teachers')">
                                <x-icon name="users" class="w-4 h-4 mr-2 inline" />
                                {{ __('Data Guru') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                    @endrole

                    {{-- ========== ADMIN NAVIGATION ========== --}}
                    @role('admin')
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        <x-icon name="home" class="w-4 h-4 mr-1" />
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.schools')" :active="request()->routeIs('admin.schools')">
                        <x-icon name="building-library" class="w-4 h-4 mr-1" />
                        {{ __('Sekolah') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.companies')" :active="request()->routeIs('admin.companies')">
                        <x-icon name="building-office" class="w-4 h-4 mr-1" />
                        {{ __('Perusahaan') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                        <x-icon name="users" class="w-4 h-4 mr-1" />
                        {{ __('Pengguna') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.certificate-settings')"
                        :active="request()->routeIs('admin.certificate-settings')">
                        <x-icon name="cog" class="w-4 h-4 mr-1" />
                        {{ __('Sertifikat') }}
                    </x-nav-link>
                    @endrole

                    {{-- ========== COMPANY NAVIGATION ========== --}}
                    @role(['company-admin', 'company-mentor'])
                    <x-nav-link :href="route('company.dashboard')" :active="request()->routeIs('company.dashboard')">
                        <x-icon name="home" class="w-4 h-4 mr-1" />
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('company.applications')"
                        :active="request()->routeIs('company.applications')">
                        <x-icon name="clipboard-document-list" class="w-4 h-4 mr-1" />
                        {{ __('Lamaran') }}
                    </x-nav-link>
                    <x-nav-link :href="route('company.interns')" :active="request()->routeIs('company.interns')">
                        <x-icon name="users" class="w-4 h-4 mr-1" />
                        {{ __('Magang') }}
                    </x-nav-link>

                    {{-- Monitoring Dropdown --}}
                    <x-dropdown align="left" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition">
                                <x-icon name="eye" class="w-4 h-4 mr-1" />
                                {{ __('Monitoring') }}
                                <x-icon name="chevron-down" class="w-3 h-3 ml-1" />
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('company.attendance')">
                                <x-icon name="map-pin" class="w-4 h-4 mr-2 inline" />
                                {{ __('Kehadiran') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('company.journals')">
                                <x-icon name="document-text" class="w-4 h-4 mr-2 inline" />
                                {{ __('Jurnal') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('company.assessments')">
                                <x-icon name="chart-bar" class="w-4 h-4 mr-2 inline" />
                                {{ __('Penilaian') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('company.dispensations')">
                                <x-icon name="document-text" class="w-4 h-4 mr-2 inline" />
                                {{ __('Dispensasi') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                    @endrole

                    @role('company-admin')
                    {{-- Admin Dropdown --}}
                    <x-dropdown align="left" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition">
                                <x-icon name="cog-6-tooth" class="w-4 h-4 mr-1" />
                                {{ __('Pengaturan') }}
                                <x-icon name="chevron-down" class="w-3 h-3 ml-1" />
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('company.settings')">
                                <x-icon name="building-office-2" class="w-4 h-4 mr-2 inline" />
                                {{ __('Profil Perusahaan') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('company.mentors')">
                                <x-icon name="user-group" class="w-4 h-4 mr-2 inline" />
                                {{ __('Data Mentor') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('company.qr')">
                                <x-icon name="qr-code" class="w-4 h-4 mr-2 inline" />
                                {{ __('QR Code') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                    @endrole

                    {{-- ========== DEFAULT NAVIGATION ========== --}}
                    @unlessrole('student|teacher|school-admin|admin|company-admin|company-mentor')
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    @endunlessrole
                </div>
            </div>

            <!-- Notifications & Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 sm:gap-2">
                <!-- Chat Button -->
                <a href="{{ route('chat.index') }}"
                    class="relative p-2 text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('chat.*') ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    @php $unreadCount = auth()->user()->unreadMessagesCount(); @endphp
                    @if($unreadCount > 0)
                        <span
                            class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <!-- Theme Switcher -->
                <div x-data="{ 
                    darkMode: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
                    init() {
                        this.$watch('darkMode', val => {
                            localStorage.setItem('theme', val ? 'dark' : 'light');
                            document.documentElement.classList.toggle('dark', val);
                        });
                        document.documentElement.classList.toggle('dark', this.darkMode);
                    }
                }">
                    <button @click="darkMode = !darkMode"
                        class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                        :title="darkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'">
                        <!-- Sun Icon (shown in dark mode) -->
                        <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <!-- Moon Icon (shown in light mode) -->
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>
                </div>

                <!-- Notification Dropdown -->
                @auth
                    <livewire:notification-dropdown />
                @endauth

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-8 h-8 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white text-sm font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <div class="text-left">
                                    <div class="text-sm font-medium">{{ Auth::user()->name }}</div>
                                    <div class="text-xs text-gray-400">
                                        @if(Auth::user()->hasRole('admin'))
                                            Administrator
                                        @elseif(Auth::user()->hasRole('school-admin'))
                                            Admin Sekolah
                                        @elseif(Auth::user()->hasRole('teacher'))
                                            Guru Pembimbing
                                        @elseif(Auth::user()->hasRole('student'))
                                            Siswa
                                        @elseif(Auth::user()->hasRole('company-admin'))
                                            Admin Perusahaan
                                        @elseif(Auth::user()->hasRole('company-mentor'))
                                            Pembimbing Industri
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="ms-1">
                                <x-icon name="chevron-down" class="w-4 h-4" />
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            <x-icon name="user" class="w-4 h-4 mr-2 inline" />
                            {{ __('Profil Saya') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <x-icon name="arrow-right-on-rectangle" class="w-4 h-4 mr-2 inline" />
                                {{ __('Keluar') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            {{-- Student Mobile --}}
            @role('student')
            <x-responsive-nav-link :href="route('student.dashboard')" :active="request()->routeIs('student.dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('student.qr.scan')" :active="request()->routeIs('student.qr.scan')">
                {{ __('Scan QR') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('student.attendance')"
                :active="request()->routeIs('student.attendance')">
                {{ __('Kehadiran') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('student.journals')" :active="request()->routeIs('student.journals*')">
                {{ __('Jurnal') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('student.application.status')"
                :active="request()->routeIs('student.application.*')">
                {{ __('Pengajuan PKL') }}
            </x-responsive-nav-link>
            @endrole

            {{-- Teacher Mobile --}}
            @role('teacher')
            <x-responsive-nav-link :href="route('school.dashboard')" :active="request()->routeIs('school.dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.students')" :active="request()->routeIs('school.students')">
                {{ __('Monitoring Siswa') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.attendance')" :active="request()->routeIs('school.attendance')">
                {{ __('Kehadiran') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.journals')" :active="request()->routeIs('school.journals*')">
                {{ __('Jurnal') }}
            </x-responsive-nav-link>
            @endrole

            {{-- School Admin Mobile --}}
            @role('school-admin')
            <x-responsive-nav-link :href="route('school.dashboard')" :active="request()->routeIs('school.dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.applications')"
                :active="request()->routeIs('school.applications')">
                {{ __('Pengajuan PKL') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.dispensations')"
                :active="request()->routeIs('school.dispensations')">
                {{ __('Dispensasi') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.students')" :active="request()->routeIs('school.students')">
                {{ __('Monitoring Siswa') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.attendance')" :active="request()->routeIs('school.attendance')">
                {{ __('Kehadiran') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.journals')" :active="request()->routeIs('school.journals*')">
                {{ __('Jurnal') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.profile')" :active="request()->routeIs('school.profile')">
                {{ __('Profil Sekolah') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.students.manage')"
                :active="request()->routeIs('school.students.manage')">
                {{ __('Data Siswa') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.classes')" :active="request()->routeIs('school.classes')">
                {{ __('Data Kelas') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school.teachers')" :active="request()->routeIs('school.teachers')">
                {{ __('Data Guru') }}
            </x-responsive-nav-link>
            @endrole

            {{-- Admin Mobile --}}
            @role('admin')
            <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.schools')" :active="request()->routeIs('admin.schools')">
                {{ __('Sekolah') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.companies')" :active="request()->routeIs('admin.companies')">
                {{ __('Perusahaan') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                {{ __('Pengguna') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.certificate-settings')"
                :active="request()->routeIs('admin.certificate-settings')">
                {{ __('Sertifikat') }}
            </x-responsive-nav-link>
            @endrole

            {{-- Company Mobile --}}
            @role(['company-admin', 'company-mentor'])
            <x-responsive-nav-link :href="route('company.dashboard')" :active="request()->routeIs('company.dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('company.applications')"
                :active="request()->routeIs('company.applications')">
                {{ __('Lamaran') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('company.interns')" :active="request()->routeIs('company.interns')">
                {{ __('Magang') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('company.attendance')"
                :active="request()->routeIs('company.attendance')">
                {{ __('Kehadiran') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('company.journals')" :active="request()->routeIs('company.journals')">
                {{ __('Jurnal') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('company.assessments')"
                :active="request()->routeIs('company.assessments')">
                {{ __('Penilaian') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('company.dispensations')"
                :active="request()->routeIs('company.dispensations')">
                {{ __('Dispensasi') }}
            </x-responsive-nav-link>
            @endrole

            @role('company-admin')
            <div class="border-t border-gray-200 dark:border-gray-600 my-2"></div>

            <x-responsive-nav-link :href="route('company.qr')" :active="request()->routeIs('company.qr')">
                {{ __('QR Code') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('company.mentors')" :active="request()->routeIs('company.mentors')">
                {{ __('Data Mentor') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('company.settings')" :active="request()->routeIs('company.settings')">
                {{ __('Profil Perusahaan') }}
            </x-responsive-nav-link>
            @endrole
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profil Saya') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Keluar') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>