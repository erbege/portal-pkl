<?php

namespace Database\Factories;

use App\Models\School;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\School>
 */
class SchoolFactory extends Factory
{
    protected $model = School::class;

    /**
     * Menghasilkan email dari nama (tanpa gelar, spasi/koma jadi titik)
     */
    protected function generateEmailFromName(string $name, string $domain = 'pkl.test'): string
    {
        // Hapus gelar di depan (Drs., Dr., H., Hj., Ir., dll)
        $cleanName = preg_replace('/^(Drs\.|Dr\.|H\.|Hj\.|Ir\.|Prof\.?)\s*/i', '', $name);

        // Hapus gelar di belakang (M.Pd, M.M, S.Pd, S.Kom, dll)
        $cleanName = preg_replace('/,?\s*(M\.Pd|M\.M|S\.Pd|S\.Kom|M\.Kom|S\.T|M\.T|Ph\.D|M\.Si|S\.I\.Kom|S\.E|M\.E)$/i', '', $cleanName);

        // Hapus karakter khusus, ganti spasi dan koma dengan titik
        $cleanName = preg_replace('/[^a-zA-Z\s]/', '', $cleanName);
        $cleanName = strtolower(trim($cleanName));
        $cleanName = preg_replace('/\s+/', '.', $cleanName);

        // Tambahkan angka unik dan huruf untuk menghindari duplikasi
        $uniqueSuffix = fake()->numberBetween(1, 999999) . fake()->randomLetter() . fake()->randomLetter();

        return $cleanName . $uniqueSuffix . '@' . $domain;
    }

    /**
     * Menghasilkan email sekolah dari nama sekolah
     */
    protected function generateSchoolEmail(string $schoolName): string
    {
        // Ganti 'Negeri' dengan 'N', hapus spasi, pertahankan SMK
        $cleanName = str_replace(['Negeri ', ' '], ['N', ''], $schoolName);
        $cleanName = strtolower($cleanName);
        $cleanName = preg_replace('/[^a-z0-9]/', '', $cleanName);

        return $cleanName . '@gmail.com';
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (School $school) {
            // Buat nama kepala sekolah (nama asli tanpa format gelar dulu)
            $baseName = fake('id_ID')->name();
            $principalName = fake()->randomElement(['Drs. ', 'Dr. ', 'H. ', 'Hj. ']) . $baseName . ', ' . fake()->randomElement(['M.Pd', 'M.M', 'S.Pd, M.M']);

            // Generate email dari nama asli (tanpa gelar)
            $userEmail = $this->generateEmailFromName($baseName);

            $user = User::factory()->create([
                'name' => $principalName,
                'email' => $userEmail,
                'school_id' => $school->id,
            ]);

            // Assign role school-admin ke user (insert ke model_has_roles)
            $user->assignRole('school-admin');

            // Buat Teacher sebagai Kepala Sekolah
            Teacher::factory()->create([
                'user_id' => $user->id,
                'school_id' => $school->id,
                'position' => 'Kepala Sekolah',
                'is_supervisor' => false,
            ]);

            // Update nama kepala sekolah di School
            $school->update([
                'principal_name' => $principalName,
            ]);
        });
    }

    /**
     * Daftar kecamatan di Kabupaten Majalengka
     */
    protected array $districts = [
        'Argapura',
        'Banjaran',
        'Bantarujeg',
        'Cigasong',
        'Cikijing',
        'Cingambul',
        'Dawuan',
        'Jatitujuh',
        'Jatiwangi',
        'Kadipaten',
        'Kasokandel',
        'Kertajati',
        'Lemahsugih',
        'Leuwimunding',
        'Ligung',
        'Maja',
        'Majalengka',
        'Malausma',
        'Palasah',
        'Panyingkiran',
        'Rajagaluh',
        'Sindangwangi',
        'Sindang',
        'Sukahaji',
        'Sumberjaya',
        'Talaga',
    ];

    /**
     * Daftar template SMK di Kabupaten Majalengka
     */
    protected array $schoolTemplates = [
        // SMK Negeri - nomor akan diganti dengan angka unik
        ['template' => 'SMK Negeri {num} Majalengka', 'type' => 'negeri', 'district' => 'Majalengka'],
        ['template' => 'SMK Negeri {num} Kadipaten', 'type' => 'negeri', 'district' => 'Kadipaten'],
        ['template' => 'SMK Negeri {num} Jatiwangi', 'type' => 'negeri', 'district' => 'Jatiwangi'],
        ['template' => 'SMK Negeri {num} Talaga', 'type' => 'negeri', 'district' => 'Talaga'],
        ['template' => 'SMK Negeri {num} Cikijing', 'type' => 'negeri', 'district' => 'Cikijing'],
        ['template' => 'SMK Negeri {num} Rajagaluh', 'type' => 'negeri', 'district' => 'Rajagaluh'],
        ['template' => 'SMK Negeri {num} Bantarujeg', 'type' => 'negeri', 'district' => 'Bantarujeg'],
        ['template' => 'SMK Negeri {num} Kertajati', 'type' => 'negeri', 'district' => 'Kertajati'],
        ['template' => 'SMK Negeri {num} Ligung', 'type' => 'negeri', 'district' => 'Ligung'],
        // SMK Swasta - nomor akan ditambahkan di akhir
        ['template' => 'SMK PGRI {num} Majalengka', 'type' => 'swasta', 'district' => 'Majalengka'],
        ['template' => 'SMK Muhammadiyah {num} Majalengka', 'type' => 'swasta', 'district' => 'Majalengka'],
        ['template' => 'SMK Al-Huda {num} Jatiwangi', 'type' => 'swasta', 'district' => 'Jatiwangi'],
        ['template' => 'SMK YPM {num} Kadipaten', 'type' => 'swasta', 'district' => 'Kadipaten'],
        ['template' => 'SMK Bina Mandiri {num} Dawuan', 'type' => 'swasta', 'district' => 'Dawuan'],
        ['template' => 'SMK Merdeka {num} Cigasong', 'type' => 'swasta', 'district' => 'Cigasong'],
        ['template' => 'SMK Nurul Hikmah {num} Maja', 'type' => 'swasta', 'district' => 'Maja'],
        ['template' => 'SMK Al-Ikhlas {num} Argapura', 'type' => 'swasta', 'district' => 'Argapura'],
        ['template' => 'SMK Budi Luhur {num} Sukahaji', 'type' => 'swasta', 'district' => 'Sukahaji'],
        ['template' => 'SMK Karya Bhakti {num} Palasah', 'type' => 'swasta', 'district' => 'Palasah'],
        ['template' => 'SMK IT Daarut Tauhid {num} Leuwimunding', 'type' => 'swasta', 'district' => 'Leuwimunding'],
        ['template' => 'SMK Walisongo {num} Sumberjaya', 'type' => 'swasta', 'district' => 'Sumberjaya'],
        ['template' => 'SMK Cendekia {num} Panyingkiran', 'type' => 'swasta', 'district' => 'Panyingkiran'],
        ['template' => 'SMK Telkom {num} Sindangwangi', 'type' => 'swasta', 'district' => 'Sindangwangi'],
        ['template' => 'SMK Taruna {num} Jatitujuh', 'type' => 'swasta', 'district' => 'Jatitujuh'],
    ];

    /**
     * Generate unique school name from template
     */
    protected function generateUniqueSchoolName(array $template): string
    {
        // Use a larger range to avoid collisions when creating many schools
        $uniqueNum = fake()->numberBetween(1, 999);
        $baseName = str_replace('{num}', $uniqueNum, $template['template']);

        // Add random suffix if needed to ensure uniqueness
        if (\App\Models\School::where('name', $baseName)->exists()) {
            $baseName = str_replace('{num}', $uniqueNum . fake()->randomLetter(), $template['template']);
        }

        return $baseName;
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $template = fake()->randomElement($this->schoolTemplates);
        $district = $template['district'];
        $schoolName = $this->generateUniqueSchoolName($template);

        $streetNames = [
            'Jl. Raya ' . $district,
            'Jl. Siliwangi',
            'Jl. Ahmad Yani',
            'Jl. Sudirman',
            'Jl. Pahlawan',
            'Jl. Merdeka',
            'Jl. Pendidikan',
            'Jl. Pemuda',
        ];

        return [
            'name' => $schoolName,
            'npsn' => fake()->unique()->numerify('20######'),
            'address' => fake()->randomElement($streetNames) . ' No. ' . fake()->numberBetween(1, 150) . ', Kec. ' . $district,
            'city' => 'Majalengka',
            'province' => 'Jawa Barat',
            'postal_code' => '4531' . fake()->numberBetween(1, 9),
            'phone' => '0233-' . fake()->numerify('######'),
            'email' => $this->generateSchoolEmail($schoolName),
            'is_active' => true,
        ];
    }

    /**
     * State untuk sekolah negeri saja
     */
    public function negeri(): static
    {
        $negeriTemplates = array_filter($this->schoolTemplates, fn($s) => $s['type'] === 'negeri');

        return $this->state(function (array $attributes) use ($negeriTemplates) {
            $template = fake()->randomElement($negeriTemplates);
            $schoolName = $this->generateUniqueSchoolName($template);
            return [
                'name' => $schoolName,
                'email' => $this->generateSchoolEmail($schoolName),
            ];
        });
    }

    /**
     * State untuk sekolah swasta saja
     */
    public function swasta(): static
    {
        $swastaTemplates = array_filter($this->schoolTemplates, fn($s) => $s['type'] === 'swasta');

        return $this->state(function (array $attributes) use ($swastaTemplates) {
            $template = fake()->randomElement($swastaTemplates);
            $schoolName = $this->generateUniqueSchoolName($template);
            return [
                'name' => $schoolName,
                'email' => $this->generateSchoolEmail($schoolName),
            ];
        });
    }

    /**
     * State untuk sekolah di kecamatan tertentu
     */
    public function inDistrict(string $district): static
    {
        $districtTemplates = array_filter($this->schoolTemplates, fn($s) => $s['district'] === $district);

        return $this->state(function (array $attributes) use ($district, $districtTemplates) {
            if (empty($districtTemplates)) {
                // Jika tidak ada template di kecamatan tersebut, buat nama generik
                $uniqueNum = fake()->numberBetween(1, 999);
                $schoolName = 'SMK ' . $uniqueNum . ' ' . $district;
                return [
                    'name' => $schoolName,
                    'address' => 'Jl. Raya ' . $district . ' No. ' . fake()->numberBetween(1, 100),
                    'email' => $this->generateSchoolEmail($schoolName),
                ];
            }

            $template = fake()->randomElement($districtTemplates);
            $schoolName = $this->generateUniqueSchoolName($template);
            return [
                'name' => $schoolName,
                'address' => 'Jl. Raya ' . $district . ' No. ' . fake()->numberBetween(1, 100) . ', Kec. ' . $district,
                'email' => $this->generateSchoolEmail($schoolName),
            ];
        });
    }
}
