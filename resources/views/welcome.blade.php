<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PortalPKL') }}</title>
    <meta name="description"
        content="Platform digital terintegrasi untuk mengelola Praktik Kerja Lapangan (PKL). Menghubungkan sekolah, siswa, dan industri.">

    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#4f46e5">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="PortalPKL">

    <!-- PWA Manifest & Icons -->
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/svg+xml" href="/icons/icon.svg">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script>
        // Apply theme immediately to prevent flash
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Scroll Animation Styles */
        .scroll-animate {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .scroll-animate.animate-in {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-animate-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .scroll-animate-left.animate-in {
            opacity: 1;
            transform: translateX(0);
        }

        .scroll-animate-right {
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .scroll-animate-right.animate-in {
            opacity: 1;
            transform: translateX(0);
        }

        .scroll-animate-scale {
            opacity: 0;
            transform: scale(0.9);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .scroll-animate-scale.animate-in {
            opacity: 1;
            transform: scale(1);
        }

        /* Stagger delays */
        .delay-100 {
            transition-delay: 0.1s;
        }

        .delay-200 {
            transition-delay: 0.2s;
        }

        .delay-300 {
            transition-delay: 0.3s;
        }

        .delay-400 {
            transition-delay: 0.4s;
        }

        .delay-500 {
            transition-delay: 0.5s;
        }
    </style>

    <script>
        // Scroll Animation Observer
        document.addEventListener('DOMContentLoaded', function () {
            const animateElements = document.querySelectorAll('.scroll-animate, .scroll-animate-left, .scroll-animate-right, .scroll-animate-scale');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            animateElements.forEach(el => observer.observe(el));
        });
    </script>
</head>

<body class="antialiased bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 transition-colors duration-300"
    x-data="{ 
          mobileMenuOpen: false, 
          scrolled: false,
          darkMode: localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
          toggleTheme() {
              this.darkMode = !this.darkMode;
              localStorage.theme = this.darkMode ? 'dark' : 'light';
              document.documentElement.classList.toggle('dark', this.darkMode);
          }
      }" x-init="$watch('darkMode', val => document.documentElement.classList.toggle('dark', val))"
    @scroll.window="scrolled = (window.pageYOffset > 50)">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 transition-all duration-300"
        :class="scrolled ? 'bg-white/95 dark:bg-gray-900/95 backdrop-blur-md shadow-lg border-b border-gray-200 dark:border-gray-800' : 'bg-transparent'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 lg:h-20 items-center">
                <!-- Logo -->
                <a href="#home" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" alt="Portal PKL" class="h-10"
                        :class="scrolled ? '' : 'brightness-0 invert'">
                </a>

                <!-- Desktop Links -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#home" class="font-medium transition-colors"
                        :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400' : 'text-white/90 hover:text-white'">Beranda</a>
                    <a href="#features" class="font-medium transition-colors"
                        :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400' : 'text-white/90 hover:text-white'">Fitur</a>
                    <a href="#stats" class="font-medium transition-colors"
                        :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400' : 'text-white/90 hover:text-white'">Statistik</a>
                    <a href="#faq" class="font-medium transition-colors"
                        :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400' : 'text-white/90 hover:text-white'">FAQ</a>

                    <!-- Theme Toggle -->
                    <button @click="toggleTheme()" class="p-2 rounded-full transition-all"
                        :class="scrolled ? 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800' : 'text-white/80 hover:text-white hover:bg-white/10'">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>

                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="font-medium transition-colors"
                            :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:text-indigo-600' : 'text-white/90 hover:text-white'">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all">
                            Daftar
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center gap-3">
                    <button @click="toggleTheme()" class="p-2 rounded-full"
                        :class="scrolled ? 'text-gray-600 dark:text-gray-400' : 'text-white'">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        :class="scrolled ? 'text-gray-600 dark:text-gray-400' : 'text-white'">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition x-cloak
            class="md:hidden bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 shadow-lg">
            <div class="px-4 py-4 space-y-2">
                <a href="#home" @click="mobileMenuOpen = false"
                    class="block px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 font-medium">Beranda</a>
                <a href="#features" @click="mobileMenuOpen = false"
                    class="block px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 font-medium">Fitur</a>
                <a href="#stats" @click="mobileMenuOpen = false"
                    class="block px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 font-medium">Statistik</a>
                <a href="#faq" @click="mobileMenuOpen = false"
                    class="block px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 font-medium">FAQ</a>
                <hr class="border-gray-200 dark:border-gray-700 my-2">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="block px-4 py-3 bg-indigo-600 text-white text-center rounded-lg font-semibold">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="block px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="block px-4 py-3 bg-indigo-600 text-white text-center rounded-lg font-semibold">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden" x-data="{
                 currentSlide: 0,
                 slides: [
                     'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format&fit=crop',
                     'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=2070&auto=format&fit=crop',
                     'https://images.unsplash.com/photo-1531482615713-2afd69097998?q=80&w=2070&auto=format&fit=crop',
                     'https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=2070&auto=format&fit=crop',
                     'https://images.unsplash.com/photo-1521737711867-e3b97375f902?q=80&w=2070&auto=format&fit=crop'
                 ],
                 init() {
                     setInterval(() => { this.currentSlide = (this.currentSlide + 1) % this.slides.length }, 5000);
                 }
             }">
        <!-- Background Image Slider -->
        <div class="absolute inset-0 z-0">
            <template x-for="(slide, index) in slides" :key="index">
                <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out"
                    :class="currentSlide === index ? 'opacity-100' : 'opacity-0'">
                    <img :src="slide" alt="Background slide" class="w-full h-full object-cover">
                </div>
            </template>
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/90 via-purple-900/80 to-gray-900/90"></div>
        </div>

        <!-- Slide Indicators -->
        <div class="absolute bottom-24 left-1/2 -translate-x-1/2 z-20 flex gap-2">
            <template x-for="(slide, index) in slides" :key="'dot-'+index">
                <button @click="currentSlide = index" class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                    :class="currentSlide === index ? 'bg-white w-8' : 'bg-white/40 hover:bg-white/60'">
                </button>
            </template>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center py-32">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full border border-white/20 mb-8">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                <span class="text-white/90 text-sm font-medium">Platform PKL Terpadu #1 di Indonesia</span>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-white mb-6 leading-tight">
                Sistem Informasi<br>
                <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                    Manajemen PKL
                </span>
            </h1>

            <p class="max-w-2xl mx-auto text-lg sm:text-xl text-gray-300 mb-10 leading-relaxed">
                Menghubungkan Sekolah, Siswa, dan Dunia Industri untuk masa depan pendidikan vokasi yang lebih baik.
                Kelola proses magang dengan mudah, transparan, dan efisien.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @guest
                    <a href="{{ route('register') }}"
                        class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold rounded-xl shadow-2xl hover:shadow-indigo-500/25 transform hover:-translate-y-1 transition-all duration-200">
                        Mulai Sekarang
                    </a>
                    <a href="#features"
                        class="px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-bold rounded-xl border border-white/30 hover:bg-white/20 transition-all duration-200">
                        Pelajari Lebih Lanjut
                    </a>
                @else
                    <a href="{{ url('/dashboard') }}"
                        class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold rounded-xl shadow-2xl transform hover:-translate-y-1 transition-all duration-200">
                        Buka Dashboard
                    </a>
                @endguest
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="relative -mt-20 z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
            class="scroll-animate-scale bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-8 lg:p-12 grid grid-cols-1 md:grid-cols-3 gap-8 border border-gray-100 dark:border-gray-700">
            <div class="scroll-animate delay-100 text-center p-6">
                <div
                    class="text-5xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-2">
                    50+</div>
                <div class="text-gray-600 dark:text-gray-400 font-medium">Sekolah Mitra</div>
            </div>
            <div
                class="scroll-animate delay-200 text-center p-6 border-y md:border-y-0 md:border-x border-gray-100 dark:border-gray-700">
                <div
                    class="text-5xl font-extrabold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-2">
                    1,200+</div>
                <div class="text-gray-600 dark:text-gray-400 font-medium">Siswa Aktif</div>
            </div>
            <div class="scroll-animate delay-300 text-center p-6">
                <div
                    class="text-5xl font-extrabold bg-gradient-to-r from-pink-600 to-rose-600 bg-clip-text text-transparent mb-2">
                    300+</div>
                <div class="text-gray-600 dark:text-gray-400 font-medium">Industri Terdaftar</div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 lg:py-32 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="scroll-animate text-center mb-16">
                <span
                    class="inline-block px-4 py-1.5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-full text-sm font-semibold mb-4">FITUR
                    UNGGULAN</span>
                <h2 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-4">
                    Solusi Lengkap untuk<br>Semua Pihak
                </h2>
                <p class="max-w-2xl mx-auto text-lg text-gray-600 dark:text-gray-400">
                    Platform terintegrasi yang memudahkan kolaborasi antar stakeholder PKL
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- School Card -->
                <div
                    class="scroll-animate-left delay-100 group bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-700">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=2064&auto=format&fit=crop"
                            alt="Sekolah"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-4">
                            <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Untuk Sekolah</h3>
                        <ul class="space-y-3 text-gray-600 dark:text-gray-300 mb-6">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Monitoring kehadiran & jurnal siswa real-time</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Manajemen administrasi & surat menyurat digital</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Evaluasi & penilaian online terstruktur</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Student Card -->
                <div
                    class="scroll-animate delay-200 group bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-700">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=2070&auto=format&fit=crop"
                            alt="Siswa"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-4">
                            <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Untuk Siswa</h3>
                        <ul class="space-y-3 text-gray-600 dark:text-gray-300 mb-6">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Isi jurnal harian & absensi via HP</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Cari lokasi magang sesuai minat</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Pantau progress & nilai secara transparan</span>
                            </li>
                        </ul>
                        <div
                            class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl">
                            <p class="text-sm text-amber-800 dark:text-amber-200">
                                <strong>Info:</strong> Akun siswa didaftarkan oleh pihak Sekolah.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Company Card -->
                <div
                    class="scroll-animate-right delay-300 group bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-700">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=2070&auto=format&fit=crop"
                            alt="Industri"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-4">
                            <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Untuk Industri</h3>
                        <ul class="space-y-3 text-gray-600 dark:text-gray-300 mb-6">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Dapatkan talenta muda potensial</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Manajemen kuota & seleksi peserta mudah</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Evaluasi kinerja peserta terintegrasi</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="cta" class="py-24 lg:py-32 bg-white dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="scroll-animate text-center mb-16">
                <span
                    class="inline-block px-4 py-1.5 bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 rounded-full text-sm font-semibold mb-4">BERGABUNG
                    SEKARANG</span>
                <h2 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-4">
                    Siap untuk Memulai?
                </h2>
                <p class="max-w-2xl mx-auto text-lg text-gray-600 dark:text-gray-400">
                    Pilih kategori Anda dan mulai perjalanan PKL yang lebih modern
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <!-- CTA for Schools -->
                <div
                    class="scroll-animate-left delay-100 relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 p-8 lg:p-10">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 class="text-2xl lg:text-3xl font-bold text-white mb-3">Untuk Sekolah</h3>
                        <p class="text-blue-100 mb-6">Kelola PKL siswa Anda dengan lebih mudah dan efisien. Daftarkan
                            sekolah Anda dan mulai kelola data siswa secara digital.</p>
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-white text-indigo-700 font-bold rounded-xl hover:bg-gray-100 transition-colors">
                            Daftarkan Sekolah
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- CTA for Companies -->
                <div
                    class="scroll-animate-right delay-200 relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-600 to-pink-600 p-8 lg:p-10">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl lg:text-3xl font-bold text-white mb-3">Untuk Perusahaan</h3>
                        <p class="text-purple-100 mb-6">Dapatkan akses ke talenta muda terbaik dari berbagai SMK.
                            Bergabung sebagai mitra industri dan temukan peserta magang berkualitas.</p>
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-white text-purple-700 font-bold rounded-xl hover:bg-gray-100 transition-colors">
                            Daftarkan Perusahaan
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-24 lg:py-32 bg-gray-50 dark:bg-gray-900 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="scroll-animate text-center mb-16">
                <span
                    class="inline-block px-4 py-1.5 bg-rose-100 dark:bg-rose-900/50 text-rose-700 dark:text-rose-300 rounded-full text-sm font-semibold mb-4">TESTIMONI</span>
                <h2 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-4">
                    Apa Kata Mereka?
                </h2>
                <p class="max-w-2xl mx-auto text-lg text-gray-600 dark:text-gray-400">
                    Cerita sukses dari sekolah, siswa, dan perusahaan yang telah menggunakan PortalPKL
                </p>
            </div>

            <!-- Testimonial Slider -->
            <div class="scroll-animate" x-data="{
                currentTestimonial: 0,
                testimonials: [
                    {
                        name: 'Budi Santoso, S.Pd.',
                        role: 'Kepala Jurusan TKJ',
                        school: 'SMK Negeri 1 Jakarta',
                        image: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=150&auto=format&fit=crop',
                        text: 'PortalPKL sangat membantu kami memantau progress siswa secara real-time. Proses administrasi yang dulunya memakan waktu berhari-hari, kini bisa selesai dalam hitungan menit.',
                        rating: 5
                    },
                    {
                        name: 'Siti Rahma',
                        role: 'Siswa Kelas XII',
                        school: 'SMK Negeri 2 Bandung',
                        image: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=150&auto=format&fit=crop',
                        text: 'Pengisian jurnal harian jadi sangat mudah lewat HP. Saya bisa fokus belajar di tempat magang tanpa khawatir ketinggalan laporan.',
                        rating: 5
                    },
                    {
                        name: 'Ahmad Wijaya',
                        role: 'HR Manager',
                        school: 'PT Teknologi Nusantara',
                        image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150&auto=format&fit=crop',
                        text: 'Sebagai mitra industri, kami sangat terbantu dengan sistem seleksi dan manajemen peserta magang. Kualitas kandidat yang masuk juga semakin baik.',
                        rating: 5
                    },
                    {
                        name: 'Dewi Kartika, M.Pd.',
                        role: 'Wakil Kepala Sekolah',
                        school: 'SMK Negeri 3 Surabaya',
                        image: 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=150&auto=format&fit=crop',
                        text: 'Dashboard analytics sangat membantu kami dalam pengambilan keputusan. Laporan komprehensif membuat evaluasi program PKL menjadi lebih objektif.',
                        rating: 5
                    },
                    {
                        name: 'Rudi Hermawan',
                        role: 'Siswa Alumni 2023',
                        school: 'SMK Negeri 4 Semarang',
                        image: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=150&auto=format&fit=crop',
                        text: 'Berkat PortalPKL, saya mendapat tempat magang impian. Setelah lulus, saya langsung diterima bekerja di perusahaan tempat saya magang!',
                        rating: 5
                    },
                    {
                        name: 'Ir. Hendra Kusuma',
                        role: 'Direktur Operasional',
                        school: 'CV Maju Bersama',
                        image: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=150&auto=format&fit=crop',
                        text: 'Platform yang sangat profesional. Integrasi dengan sistem HR kami berjalan lancar. Kami sudah merekrut 5 karyawan dari program magang ini.',
                        rating: 5
                    }
                ],
                init() {
                    setInterval(() => { this.currentTestimonial = (this.currentTestimonial + 1) % this.testimonials.length }, 6000);
                }
            }">
                <div class="relative">
                    <!-- Testimonial Cards -->
                    <div class="flex justify-center">
                        <template x-for="(testimonial, index) in testimonials" :key="index">
                            <div x-show="currentTestimonial === index"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 transform translate-x-8"
                                x-transition:enter-end="opacity-100 transform translate-x-0"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                class="w-full max-w-3xl">
                                <div
                                    class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-8 lg:p-12 border border-gray-100 dark:border-gray-700">
                                    <!-- Quote Icon -->
                                    <div class="mb-6">
                                        <svg class="w-12 h-12 text-indigo-500/20 dark:text-indigo-400/20"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                        </svg>
                                    </div>

                                    <!-- Testimonial Text -->
                                    <p class="text-xl lg:text-2xl text-gray-700 dark:text-gray-300 leading-relaxed mb-8"
                                        x-text="testimonial.text"></p>

                                    <!-- Rating Stars -->
                                    <div class="flex gap-1 mb-6">
                                        <template x-for="i in testimonial.rating" :key="'star-'+i">
                                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        </template>
                                    </div>

                                    <!-- Author Info -->
                                    <div class="flex items-center gap-4">
                                        <img :src="testimonial.image" :alt="testimonial.name"
                                            class="w-14 h-14 rounded-full object-cover ring-4 ring-indigo-100 dark:ring-indigo-900/50">
                                        <div>
                                            <h4 class="font-bold text-gray-900 dark:text-white"
                                                x-text="testimonial.name"></h4>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                <span x-text="testimonial.role"></span> - <span
                                                    x-text="testimonial.school"
                                                    class="text-indigo-600 dark:text-indigo-400"></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Navigation Dots -->
                    <div class="flex justify-center gap-2 mt-8">
                        <template x-for="(testimonial, index) in testimonials" :key="'dot-'+index">
                            <button @click="currentTestimonial = index"
                                class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                                :class="currentTestimonial === index ? 'bg-indigo-600 dark:bg-indigo-400 w-8' : 'bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-500'">
                            </button>
                        </template>
                    </div>

                    <!-- Navigation Arrows -->
                    <button
                        @click="currentTestimonial = (currentTestimonial - 1 + testimonials.length) % testimonials.length"
                        class="hidden lg:flex absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 w-12 h-12 rounded-full bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 items-center justify-center text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button @click="currentTestimonial = (currentTestimonial + 1) % testimonials.length"
                        class="hidden lg:flex absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 w-12 h-12 rounded-full bg-white dark:bg-gray-800 shadow-lg border border-gray-200 dark:border-gray-700 items-center justify-center text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-24 lg:py-32 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="scroll-animate text-center mb-16">
                <span
                    class="inline-block px-4 py-1.5 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 rounded-full text-sm font-semibold mb-4">FAQ</span>
                <h2 class="text-3xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-4">
                    Pertanyaan Umum
                </h2>
                <p class="max-w-2xl mx-auto text-lg text-gray-600 dark:text-gray-400">
                    Temukan jawaban untuk pertanyaan yang sering diajukan
                </p>
            </div>

            <div class="space-y-4" x-data="{ openFaq: null }">
                <!-- FAQ Item 1 -->
                <div
                    class="scroll-animate delay-100 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <button @click="openFaq = openFaq === 1 ? null : 1"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4">
                        <span class="font-semibold text-gray-900 dark:text-white">Apa itu PortalPKL?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform duration-300"
                            :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 1" x-collapse x-cloak class="px-6 pb-5">
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                            PortalPKL adalah platform digital terintegrasi untuk mengelola seluruh proses Praktik Kerja
                            Lapangan (PKL) atau magang. Platform ini menghubungkan sekolah, siswa, dan dunia industri
                            dalam satu ekosistem yang efisien dan transparan.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div
                    class="scroll-animate delay-200 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <button @click="openFaq = openFaq === 2 ? null : 2"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4">
                        <span class="font-semibold text-gray-900 dark:text-white">Bagaimana siswa bisa mendaftar?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform duration-300"
                            :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 2" x-collapse x-cloak class="px-6 pb-5">
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                            Siswa tidak perlu mendaftar secara mandiri. Akun siswa akan dibuat dan didaftarkan oleh
                            pihak sekolah masing-masing. Setelah terdaftar, siswa akan menerima kredensial login dari
                            sekolah untuk mengakses platform.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div
                    class="scroll-animate delay-300 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <button @click="openFaq = openFaq === 3 ? null : 3"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4">
                        <span class="font-semibold text-gray-900 dark:text-white">Apakah platform ini berbayar?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform duration-300"
                            :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 3" x-collapse x-cloak class="px-6 pb-5">
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                            PortalPKL menawarkan paket gratis dengan fitur dasar. Untuk fitur premium seperti laporan
                            analitik lanjutan, integrasi API, dan dukungan prioritas, tersedia paket berbayar dengan
                            harga yang kompetitif. Hubungi tim kami untuk informasi lebih lanjut.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div
                    class="scroll-animate delay-400 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <button @click="openFaq = openFaq === 4 ? null : 4"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4">
                        <span class="font-semibold text-gray-900 dark:text-white">Bagaimana cara perusahaan bergabung
                            sebagai mitra?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform duration-300"
                            :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 4" x-collapse x-cloak class="px-6 pb-5">
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                            Perusahaan dapat mendaftar melalui halaman registrasi dan memilih opsi
                            "Industri/Perusahaan". Setelah melengkapi profil perusahaan dan verifikasi data, perusahaan
                            dapat mulai menerima pengajuan magang dari siswa yang terdaftar dan mengelola peserta
                            magang.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div
                    class="scroll-animate delay-500 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <button @click="openFaq = openFaq === 5 ? null : 5"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4">
                        <span class="font-semibold text-gray-900 dark:text-white">Fitur apa saja yang tersedia untuk
                            sekolah?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform duration-300"
                            :class="openFaq === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 5" x-collapse x-cloak class="px-6 pb-5">
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                            Sekolah dapat mengelola data siswa, memantau kehadiran dan jurnal harian secara real-time,
                            mengelola pengajuan PKL ke industri, membuat surat-menyurat digital, memberikan penilaian,
                            dan menghasilkan laporan komprehensif tentang kegiatan PKL siswa.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div
                    class="scroll-animate delay-500 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <button @click="openFaq = openFaq === 6 ? null : 6"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4">
                        <span class="font-semibold text-gray-900 dark:text-white">Apakah data siswa aman di platform
                            ini?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform duration-300"
                            :class="openFaq === 6 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 6" x-collapse x-cloak class="px-6 pb-5">
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                            Keamanan data adalah prioritas utama kami. Platform menggunakan enkripsi SSL, penyimpanan
                            data terenkripsi, dan mengikuti standar keamanan industri. Akses data dibatasi berdasarkan
                            peran pengguna, memastikan privasi dan keamanan informasi siswa.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 dark:bg-black text-white py-16 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <span class="text-2xl font-bold">PortalPKL</span>
                    </div>
                    <p class="text-gray-400 max-w-md leading-relaxed">
                        Platform digital untuk memodernisasi pengelolaan Praktik Kerja Lapangan. Menjembatani gap antara
                        pendidikan vokasi dan kebutuhan industri.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Tautan</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="#home" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="#features" class="hover:text-white transition-colors">Fitur</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Daftar</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Kontak</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            support@pklportal.com
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            +62 812 3456 7890
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Jakarta, Indonesia
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Mobile App Download Section -->
            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="text-center mb-6">
                    <h4 class="text-lg font-semibold text-white mb-2">Download Aplikasi Mobile</h4>
                    <p class="text-gray-400 text-sm">Aplikasi mobile untuk Siswa, Guru Pembimbing, dan Mentor<br class="hidden sm:inline"> tersedia di Google Play Store dan App Store</p>
                </div>
                <div class="flex justify-center">
                    <img src="{{ asset('images/app-store-badges.png') }}" alt="Download on App Store and Google Play" class="h-24 md:h-28 object-contain">
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-500">
                <p>&copy; {{ date('Y') }} PKL Portal. Made with ❤️ by <a href="https://bege.my.id" target="_blank"
                        class="text-indigo-400 hover:text-indigo-300 transition-colors">BEGE</a>. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    @livewireScripts

    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(registration => {
                        console.log('PortalPKL SW registered:', registration.scope);
                    })
                    .catch(error => {
                        console.log('PortalPKL SW registration failed:', error);
                    });
            });
        }
    </script>
</body>

</html>