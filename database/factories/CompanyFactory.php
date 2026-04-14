<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    protected $model = Company::class;

    /**
     * Menghasilkan email dari nama (tanpa spasi, lowercase)
     */
    protected function generateEmailFromName(string $name, string $domain = 'pkl.test'): string
    {
        $cleanName = strtolower(preg_replace('/[^a-zA-Z\s]/', '', $name));
        $cleanName = preg_replace('/\s+/', '.', trim($cleanName));
        // Use larger range and add random letters to ensure uniqueness
        $uniqueSuffix = fake()->numberBetween(1, 999999) . fake()->randomLetter() . fake()->randomLetter();

        return $cleanName . $uniqueSuffix . '@' . $domain;
    }

    /**
     * Menghasilkan email perusahaan dari nama perusahaan
     */
    protected function generateCompanyEmail(string $companyName): string
    {
        // Hapus prefix (PT, CV) dan karakter khusus
        $cleanName = preg_replace('/^(PT|CV)\s+/i', '', $companyName);
        $cleanName = strtolower(preg_replace('/[^a-z0-9]/i', '', $cleanName));

        return $cleanName . '@gmail.com';
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Company $company) {
            // Nama admin perusahaan
            $adminName = fake('id_ID')->name();

            // Generate email dari nama admin
            $userEmail = $this->generateEmailFromName($adminName);

            // Buat User untuk Company Admin
            $user = User::factory()->create([
                'name' => $adminName,
                'email' => $userEmail,
                'company_id' => $company->id,
            ]);

            // Assign role company-admin ke user (insert ke model_has_roles)
            $user->assignRole('company-admin');

            // Update company dengan user_id dan contact_person
            $company->update([
                'user_id' => $user->id,
                'contact_person' => $adminName,
                'contact_email' => $userEmail,
            ]);
        });
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $businessFields = [
            'Information Technology',
            'Software Development',
            'Digital Marketing',
            'Network & Infrastructure',
            'Web Development',
            'Mobile Development',
            'Data Science',
            'Cloud Computing',
            'Cyber Security',
            'Multimedia Production',
            'Game Development',
            'E-Commerce',
            'Fintech',
            'EdTech',
        ];

        $companyPrefixes = ['PT', 'CV', 'PT', 'CV'];
        $companyNames = [
            'Teknologi',
            'Digital',
            'Inovasi',
            'Solusi',
            'Kreasi',
            'Nusantara',
            'Indonesia',
            'Global',
            'Prima',
            'Karya',
        ];
        $companySuffixes = [
            'Indonesia',
            'Nusantara',
            'Utama',
            'Sejahtera',
            'Mandiri',
            'Pratama',
            'Jaya',
            'Solutions',
            'Tech',
            'Systems',
        ];

        $prefix = fake()->randomElement($companyPrefixes);
        $name = fake()->randomElement($companyNames);
        $suffix = fake()->randomElement($companySuffixes);
        $companyName = "{$prefix} {$name} {$suffix}";

        $cities = ['Bandung', 'Tangerang', 'Bekasi', 'Depok', 'Majalengka', 'Cirebon', 'Kuningan', 'Sumedang', 'Subang', 'Indramayu'];
        $city = fake()->randomElement($cities);

        // Koordinat area Majalengka
        $lat = fake()->latitude(-6.90, -6.70);
        $lng = fake()->longitude(108.10, 108.40);

        return [
            'name' => $companyName,
            'business_field' => fake()->randomElement($businessFields),
            'address' => fake('id_ID')->streetAddress() . ', ' . $city,
            'city' => $city,
            'province' => 'Jawa Barat',
            'postal_code' => '4531' . fake()->numberBetween(1, 9),
            'phone' => '0233-' . fake()->numerify('######'),
            'email' => $this->generateCompanyEmail($companyName),
            'website' => 'https://www.' . strtolower(preg_replace('/[^a-z0-9]/i', '', $companyName)) . '.co.id',
            'pkl_quota' => fake()->numberBetween(3, 15),
            'description' => fake('id_ID')->paragraph(2),
            'requirements' => 'Menguasai bahasa pemrograman, disiplin, komunikatif, mampu bekerja dalam tim',
            'leader_name' => fake('id_ID')->name(),
            'leader_position' => fake()->randomElement(['Direktur Utama', 'Direktur', 'CEO', 'Managing Director', 'Pemilik']),
            'latitude' => $lat,
            'longitude' => $lng,
            'geofence_radius' => fake()->randomElement([100, 150, 200, 250]),
            'status' => 'active',
            'is_verified' => true,
        ];
    }

    /**
     * Company that is not yet verified
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_verified' => false,
            'status' => 'pending',
        ]);
    }
}
