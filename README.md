# 🚀 Portal PKL (Praktik Kerja Lapangan)

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![Livewire 3](https://img.shields.io/badge/Livewire-3.x-4e56a6?style=flat-square&logo=livewire)](https://livewire.laravel.com)
[![Docker Support](https://img.shields.io/badge/Docker-Ready-2496ED?style=flat-square&logo=docker)](https://www.docker.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=flat-square)](https://opensource.org/licenses/MIT)

**Portal PKL** adalah platform manajemen Praktik Kerja Lapangan (PKL) modern yang dirancang untuk mengotomatisasi dan menyederhanakan alur kerja antara Siswa, Sekolah, dan Perusahaan mitra.

---

## 🌟 Fitur Utama

### 🎓 Bagi Siswa
- **Manajemen Pengajuan**: Ajukan PKL ke perusahaan mitra dengan mudah dan pantau statusnya secara real-time.
- **Absensi Geolocation**: Catat kehadiran masuk dan pulang berbasis lokasi (Maps API integration).
- **Jurnal Harian**: Dokumentasikan aktivitas harian selama PKL dengan lampiran foto/file.
- **Izin & Dispensasi**: Ajukan permohonan izin atau dispensasi langsung melalui sistem.
- **Pesan Internal**: Berkomunikasi langsung dengan guru pembimbing atau supervisor perusahaan.

### 🏫 Bagi Sekolah (Guru/Admin)
- **Verifikasi & Validasi**: Kelola dan tinjau seluruh pengajuan PKL siswa.
- **Penempatan (Placement)**: Atur penempatan siswa ke perusahaan dan tunjuk guru pembimbing.
- **Monitoring Real-time**: Pantau kehadiran dan progres jurnal harian siswa secara langsung.
- **Manajemen Penilaian**: Berikan penilaian akhir (Assessment) berdasarkan kriteria yang ditentukan.
- **E-Certificate**: Kelola template dan terbitkan sertifikat PKL secara digital.

### 🏢 Bagi Perusahaan
- **Approval Pengajuan**: Terima atau tolak calon peserta PKL berdasarkan profil siswa.
- **Supervisi**: Pantau aktivitas jurnal dan absensi siswa yang ditempatkan di perusahaan.
- **Feedback & Penilaian**: Berikan masukan dan nilai industri langsung kepada siswa.

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: [Laravel 12](https://laravel.com) (PHP 8.3)
- **Frontend**: [Livewire 3](https://livewire.laravel.com), [Blade](https://laravel.com/docs/blade), [Tailwind CSS](https://tailwindcss.com)
- **Database**: [MariaDB 10.11](https://mariadb.org) & [Redis](https://redis.io)
- **Tools**: 
  - [Spatie Permission](https://spatie.be/docs/laravel-permission) (Role & Permissions)
  - [DomPDF](https://github.com/barryvdh/laravel-dompdf) (Laporan PDF)
  - [Scramble](https://scramble.dedoc.co) (API Documentation)
  - [Simple QrCode](https://github.com/simplesoftwareio/simple-qrcode)

---

## 📦 Instalasi dan Menjalankan

Pilih salah satu metode di bawah ini:

### Metode A: Menggunakan Docker (Direkomendasikan) 🐋

Pastikan Anda sudah menginstal **Docker** dan **Docker Compose**.

1. **Clone repositori dan masuk ke folder:**
   ```bash
   git clone <repository-url>
   cd portal-pkl
   ```

2. **Siapkan file `.env`:**
   ```bash
   cp .env.example .env
   ```

3. **Jalankan Docker Compose:**
   ```bash
   docker-compose up -d --build
   ```

4. **Akses Aplikasi:**
   - **Aplikasi**: [http://localhost:8000](http://localhost:8000)
   - **phpMyAdmin**: [http://localhost:8089](http://localhost:8089)

### Metode B: Instalasi Lokal (Manual) 💻

1. **Instal dependensi Composer & NPM:**
   ```bash
   composer install
   npm install && npm run build
   ```

2. **Konfigurasi Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Migrasi Database:**
   *(Pastikan database sudah dibuat di MySQL/MariaDB)*
   ```bash
   php artisan migrate --seed
   ```

4. **Jalankan Server:**
   ```bash
   php artisan serve
   ```

---

## 📂 Struktur Direktori

```text
app/
├── Http/         # Kontroler dan Middleware
├── Livewire/     # Logika Komponen Interaktif
├── Models/       # Model Database (User, Student, Company, etc.)
├── Notifications/# Sistem Notifikasi Laravel
└── Services/     # Logika Bisnis Tambahan
docker/           # Konfigurasi Nginx, PHP, dan Scripts
public/           # Aset Statis
resources/
└── views/        # Blade Templates & Livewire Views
```

---

## 📜 Lisensi

Proyek ini dilisensikan di bawah **MIT License**. Lihat file [LICENSE](LICENSE) untuk informasi lebih lanjut.

---

## 🤝 Kontribusi

Kontribusi selalu terbuka! Silakan lakukan *fork* dan kirimkan *pull request* Anda.

1. Fork Proyek
2. Buat Branch Fitur (`git checkout -b fitur/FiturHebat`)
3. Commit Perubahan (`git commit -m 'Tambah FiturHebat'`)
4. Push ke Branch (`git push origin fitur/FiturHebat`)
5. Buka Pull Request
