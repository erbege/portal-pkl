<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use App\Models\School;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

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
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Student $student) {
            // Assign role student ke user
            if ($student->user) {
                $student->user->assignRole('student');
            }
        });
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $skills = [
            ['PHP', 'Laravel', 'MySQL'],
            ['JavaScript', 'React', 'Node.js'],
            ['Python', 'Django', 'PostgreSQL'],
            ['Java', 'Spring Boot', 'Oracle'],
            ['HTML/CSS', 'Bootstrap', 'Tailwind'],
            ['Flutter', 'Dart', 'Firebase'],
            ['Vue.js', 'Nuxt.js', 'MongoDB'],
            ['Network Administration', 'Cisco', 'MikroTik'],
            ['Adobe Photoshop', 'Illustrator', 'Premiere Pro'],
            ['UI/UX Design', 'Figma', 'Adobe XD'],
        ];

        // Kota-kota di sekitar Majalengka
        $cities = ['Majalengka', 'Cirebon', 'Kuningan', 'Sumedang', 'Indramayu', 'Subang', 'Bandung', 'Kadipaten', 'Jatiwangi', 'Talaga'];

        // Ambil school yang sudah ada atau buat baru
        $school = School::inRandomOrder()->first() ?? School::factory()->create();

        // Ambil class dari school yang sama, atau buat baru jika belum ada
        $schoolClass = SchoolClass::where('school_id', $school->id)->inRandomOrder()->first()
            ?? SchoolClass::factory()->create(['school_id' => $school->id]);

        // Buat nama siswa
        $studentName = fake('id_ID')->name();
        $userEmail = $this->generateEmailFromName($studentName);

        // Buat User untuk Student
        $user = User::factory()->create([
            'name' => $studentName,
            'email' => $userEmail,
            'school_id' => $school->id,
        ]);

        return [
            'user_id' => $user->id,
            'school_id' => $school->id,
            'class_id' => $schoolClass->id,
            'nis' => fake()->unique()->numerify('2024####'),
            'nisn' => fake()->unique()->numerify('00########'),
            'gender' => fake()->randomElement(['male', 'female']),
            'birth_date' => fake()->dateTimeBetween('-18 years', '-16 years'),
            'birth_place' => fake()->randomElement($cities),
            'address' => fake('id_ID')->address(),
            'parent_name' => fake('id_ID')->name(),
            'parent_phone' => '08' . fake()->numerify('##########'),
            'skills' => fake()->randomElement($skills),
            'pkl_status' => 'not_applied',
        ];
    }

    /**
     * Student who has applied for PKL
     */
    public function applied(): static
    {
        return $this->state(fn(array $attributes) => [
            'pkl_status' => 'pending',
        ]);
    }

    /**
     * Student currently doing PKL
     */
    public function inProgress(): static
    {
        return $this->state(fn(array $attributes) => [
            'pkl_status' => 'in_progress',
        ]);
    }

    /**
     * Student who has completed PKL
     */
    public function completed(): static
    {
        return $this->state(fn(array $attributes) => [
            'pkl_status' => 'completed',
        ]);
    }
}
