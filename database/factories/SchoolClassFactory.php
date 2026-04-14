<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SchoolClass>
 */
class SchoolClassFactory extends Factory
{
    protected $model = SchoolClass::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $majors = ['RPL', 'TKJ', 'MM', 'OTKP', 'AKL', 'DKV', 'BD', 'TKR'];
        $major = fake()->randomElement($majors);
        $classNum = fake()->randomElement(['1', '2', '3']);
        $grade = fake()->randomElement(['10', '11', '12']);

        // Ambil school_id dari sekolah yang sudah ada, atau buat baru jika belum ada
        $schoolId = School::inRandomOrder()->first()?->id ?? School::factory();

        return [
            'school_id' => $schoolId,
            'name' => "{$grade} {$major} {$classNum}",
            'grade' => $grade,
            'major' => $major,
            'academic_year' => '2024/2025',
            'is_active' => true,
        ];
    }

    /**
     * Grade 12 students ready for PKL
     */
    public function grade12(): static
    {
        return $this->state(fn(array $attributes) => [
            'grade' => '12',
            'name' => '12 ' . fake()->randomElement(['RPL', 'TKJ', 'MM']) . ' ' . fake()->randomElement(['1', '2']),
        ]);
    }
}
