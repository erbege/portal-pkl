# Portal PKL

Aplikasi manajemen Praktik Kerja Lapangan (PKL) berbasis Laravel untuk memfasilitasi pengajuan, persetujuan, penempatan, jurnal harian, absensi, dan pelaporan bagi siswa, sekolah, perusahaan, dan admin.

## Deskripsi Proyek

Portal PKL ini dirancang untuk mengelola seluruh alur PKL secara terintegrasi. Sistem mendukung beberapa peran pengguna dengan fitur khusus masing-masing:

- Siswa: ajukan PKL, lihat status pengajuan, absensi lokasi, tambah jurnal harian, dan cetak laporan PKL.
- Sekolah: meninjau pengajuan PKL siswa, menyetujui atau menolak, serta mengelola dispensation dan sertifikat.
- Perusahaan: menerima atau menolak pengajuan, memantau penempatan siswa, dan memeriksa jurnal serta absensi.
- Admin: kelola pengguna, sekolah, perusahaan, kelas, pengajuan, penempatan, dan setelan sistem.

## Fitur Utama

- Pengajuan dan status aplikasi PKL
- Persetujuan bertingkat oleh sekolah dan perusahaan
- Penempatan siswa ke perusahaan dan supervisor
- Pencatatan jurnal aktivitas PKL
- Absensi berbasis lokasi untuk siswa
- Notifikasi internal untuk perubahan status dan persetujuan
- Ekspor laporan PKL dalam format PDF
- Pengaturan hak akses menggunakan peran dan izin

## Teknologi

- Laravel 12
- Livewire 3
- Blade templates
- Spatie Permission untuk manajemen role/permission
- Dompdf untuk pembuatan laporan PDF
- Simple QrCode untuk fitur QR jika diperlukan

## Instalasi

1. Salin file konfigurasi lingkungan:

```bash
cp .env.example .env
```

2. Instal dependensi Composer:

```bash
composer install
```

3. Buat aplikasi key:

```bash
php artisan key:generate
```

4. Jalankan migrasi database:

```bash
php artisan migrate
```

5. Instal dependensi frontend:

```bash
npm install
```

6. Bangun aset frontend:

```bash
npm run build
```

7. Jalankan server lokal:

```bash
php artisan serve
```

## Lisensi

Proyek ini menggunakan lisensi MIT.
