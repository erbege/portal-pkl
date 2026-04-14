<?php

namespace Database\Factories;

use App\Models\Teacher;
use App\Models\User;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Mata Pelajaran Umum SMA/SMK
        $subjectsUmum = [
            'Pendidikan Agama Islam',
            'Pendidikan Agama Kristen',
            'Pendidikan Pancasila',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'Matematika',
            'Sejarah Indonesia',
            'Seni Budaya',
            'Pendidikan Jasmani',
            'Prakarya dan Kewirausahaan',
        ];

        // Mata Pelajaran Peminatan IPA
        $subjectsIPA = [
            'Fisika',
            'Kimia',
            'Biologi',
            'Matematika Peminatan',
        ];

        // Mata Pelajaran Peminatan IPS
        $subjectsIPS = [
            'Geografi',
            'Sosiologi',
            'Ekonomi',
            'Sejarah Peminatan',
        ];

        // Mata Pelajaran Kejuruan SMK - Teknik Komputer & Jaringan
        $subjectsTKJ = [
            'Komputer dan Jaringan Dasar',
            'Pemrograman Dasar',
            'Sistem Komputer',
            'Jaringan Komputer',
            'Administrasi Infrastruktur Jaringan',
            'Administrasi Sistem Jaringan',
            'Teknologi Layanan Jaringan',
            'Keamanan Jaringan',
        ];

        // Mata Pelajaran Kejuruan SMK - Rekayasa Perangkat Lunak
        $subjectsRPL = [
            'Pemrograman Web',
            'Pemrograman Berorientasi Objek',
            'Basis Data',
            'Pemrograman Web dan Perangkat Bergerak',
            'Pemodelan Perangkat Lunak',
            'Produk Kreatif dan Kewirausahaan',
        ];

        // Mata Pelajaran Kejuruan SMK - Multimedia
        $subjectsMM = [
            'Desain Grafis Percetakan',
            'Desain Media Interaktif',
            'Teknik Animasi 2D dan 3D',
            'Teknik Pengolahan Audio Video',
            'Fotografi dan Videografi',
        ];

        // Mata Pelajaran Kejuruan SMK - Akuntansi
        $subjectsAKL = [
            'Akuntansi Dasar',
            'Perbankan Dasar',
            'Praktikum Akuntansi Perusahaan Jasa',
            'Praktikum Akuntansi Perusahaan Dagang',
            'Komputer Akuntansi',
            'Administrasi Pajak',
        ];

        // Mata Pelajaran Kejuruan SMK - OTKP
        $subjectsOTKP = [
            'Teknologi Perkantoran',
            'Korespondensi',
            'Kearsipan',
            'Administrasi Kepegawaian',
            'Administrasi Keuangan',
            'Administrasi Sarana dan Prasarana',
            'Administrasi Humas dan Keprotokolan',
        ];

        // Gabungkan semua mata pelajaran
        $allSubjects = array_merge(
            $subjectsUmum,
            $subjectsIPA,
            $subjectsIPS,
            $subjectsTKJ,
            $subjectsRPL,
            $subjectsMM,
            $subjectsAKL,
            $subjectsOTKP
        );

        $positions = ['Guru Mata Pelajaran', 'Guru Kelas', 'Kepala Jurusan', 'Wakil Kepala Sekolah', 'Koordinator PKL'];

        // Ambil school_id dari sekolah yang sudah ada, atau buat baru jika belum ada
        $schoolId = School::inRandomOrder()->first()?->id ?? School::factory();

        return [
            'user_id' => User::factory(),
            'school_id' => $schoolId,
            'nip' => fake()->unique()->numerify('19################'),
            'position' => fake()->randomElement($positions),
            'subject' => fake()->randomElement($allSubjects),
            'gender' => fake()->randomElement(['male', 'female']),
            'is_supervisor' => fake()->boolean(70), // 70% are supervisors
            'max_students' => fake()->numberBetween(5, 20),
            'is_active' => true,
        ];
    }

    /**
     * Teacher who can supervise PKL students
     */
    public function supervisor(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_supervisor' => true,
            'max_students' => fake()->numberBetween(10, 20),
        ]);
    }
}
