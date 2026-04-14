<?php

namespace Database\Factories;

use App\Models\Assessment;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Assessment>
 */
class AssessmentFactory extends Factory
{
    protected $model = Assessment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $strengths = [
            'Tekun, mau belajar, dan cepat beradaptasi dengan lingkungan kerja baru',
            'Memiliki kemampuan analisis yang baik dan detail-oriented',
            'Komunikatif dan mampu bekerja dalam tim dengan baik',
            'Proaktif dalam mencari solusi dan berinisiatif tinggi',
            'Menguasai teknologi yang digunakan dan cepat belajar hal baru',
            'Disiplin dalam menyelesaikan tugas sesuai deadline',
            'Memiliki kemampuan problem-solving yang baik',
        ];

        $weaknesses = [
            'Perlu meningkatkan kemampuan komunikasi dalam presentasi',
            'Masih perlu belajar time management yang lebih baik',
            'Perlu lebih berani dalam menyampaikan pendapat',
            'Kemampuan dokumentasi perlu ditingkatkan',
            'Masih memerlukan bimbingan dalam hal teknis tertentu',
        ];

        $recommendations = [
            'Terus berlatih dan jangan ragu untuk bertanya kepada senior',
            'Layak untuk dipertimbangkan sebagai karyawan magang',
            'Perlu mengikuti pelatihan lebih lanjut untuk skill tertentu',
            'Sangat direkomendasikan untuk bergabung di industri IT',
            'Perlu meningkatkan soft skill terutama komunikasi',
        ];

        // Valid enums from migration:
        // assessor_type: supervisor, mentor, school
        // assessment_type: weekly, monthly, midterm, final
        // status: draft, submitted, approved

        // Ambil placement yang aktif atau buat baru
        $placement = Placement::inRandomOrder()->first() ?? Placement::factory()->create();

        // Tentukan assessor berdasarkan type
        $assessorType = fake()->randomElement(['supervisor', 'mentor', 'school']);
        $assessor = match ($assessorType) {
            'supervisor' => Teacher::where('is_supervisor', true)->inRandomOrder()->first()?->user,
            'mentor' => User::where('company_id', $placement->company_id)->inRandomOrder()->first(),
            'school' => Teacher::inRandomOrder()->first()?->user,
            default => User::inRandomOrder()->first(),
        };

        if (!$assessor) {
            $assessor = User::factory()->create();
        }

        return [
            'placement_id' => $placement->id,
            'student_id' => $placement->student_id,
            'assessor_id' => $assessor->id,
            'assessor_type' => $assessorType,
            'assessment_type' => fake()->randomElement(['weekly', 'monthly', 'midterm', 'final']),
            'assessment_date' => fake()->dateTimeBetween('-1 month', 'now'),
            'discipline_score' => fake()->numberBetween(70, 100),
            'responsibility_score' => fake()->numberBetween(70, 100),
            'cooperation_score' => fake()->numberBetween(70, 100),
            'initiative_score' => fake()->numberBetween(65, 100),
            'attendance_score' => fake()->numberBetween(75, 100),
            'technical_skill_score' => fake()->numberBetween(65, 100),
            'communication_score' => fake()->numberBetween(65, 100),
            'problem_solving_score' => fake()->numberBetween(60, 95),
            'work_quality_score' => fake()->numberBetween(70, 100),
            'work_speed_score' => fake()->numberBetween(65, 95),
            'knowledge_score' => fake()->numberBetween(70, 100),
            'application_score' => fake()->numberBetween(65, 95),
            'strengths' => fake()->randomElement($strengths),
            'weaknesses' => fake()->randomElement($weaknesses),
            'recommendations' => fake()->randomElement($recommendations),
            'comments' => fake()->optional()->sentence(),
            'status' => fake()->randomElement(['draft', 'submitted', 'approved']),
        ];
    }

    /**
     * Midterm assessment
     */
    public function midterm(): static
    {
        return $this->state(fn(array $attributes) => [
            'assessment_type' => 'midterm',
            'assessment_date' => fake()->dateTimeBetween('-2 months', '-1 month'),
        ]);
    }

    /**
     * Final assessment
     */
    public function final(): static
    {
        return $this->state(fn(array $attributes) => [
            'assessment_type' => 'final',
            'assessment_date' => fake()->dateTimeBetween('-2 weeks', 'now'),
            'status' => 'approved',
        ]);
    }

    /**
     * Assessment by company mentor
     */
    public function byMentor(): static
    {
        return $this->state(fn(array $attributes) => [
            'assessor_type' => 'mentor',
        ]);
    }

    /**
     * Assessment by school supervisor
     */
    public function bySchool(): static
    {
        return $this->state(fn(array $attributes) => [
            'assessor_type' => 'school',
        ]);
    }

    /**
     * Assessment by supervisor
     */
    public function bySupervisor(): static
    {
        return $this->state(fn(array $attributes) => [
            'assessor_type' => 'supervisor',
        ]);
    }
}
