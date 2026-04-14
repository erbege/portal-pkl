<?php

namespace Database\Factories;

use App\Models\Placement;
use App\Models\PklApplication;
use App\Models\Student;
use App\Models\Company;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Placement>
 */
class PlacementFactory extends Factory
{
    protected $model = Placement::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $departments = [
            'IT Development',
            'Network Operations',
            'Digital Marketing',
            'Data Analytics',
            'Technical Support',
            'Quality Assurance',
            'UI/UX Design',
            'Mobile Development',
            'DevOps',
            'System Administration',
        ];

        $jobDescriptions = [
            'Membantu tim dalam pengembangan dan maintenance aplikasi web menggunakan framework modern.',
            'Mengelola dan memonitor infrastruktur jaringan perusahaan.',
            'Membuat konten marketing dan mengelola social media perusahaan.',
            'Menganalisis data dan membuat laporan untuk mendukung keputusan bisnis.',
            'Memberikan dukungan teknis kepada pengguna internal dan eksternal.',
            'Melakukan testing dan quality assurance untuk produk software.',
            'Mendesain user interface dan user experience untuk aplikasi.',
            'Mengembangkan aplikasi mobile untuk platform Android dan iOS.',
        ];

        // Ambil data dari tabel yang sudah ada
        $student = Student::inRandomOrder()->first() ?? Student::factory()->create();
        $company = Company::inRandomOrder()->first() ?? Company::factory()->create();
        $supervisor = Teacher::where('is_supervisor', true)->inRandomOrder()->first()
            ?? Teacher::factory()->supervisor()->create();

        // Ambil mentor dari company
        $mentor = User::where('company_id', $company->id)->inRandomOrder()->first()
            ?? $company->user;

        // Cek apakah ada application untuk student ini
        $application = PklApplication::where('student_id', $student->id)
            ->where('status', 'accepted')
            ->first();

        return [
            'application_id' => $application?->id,
            'student_id' => $student->id,
            'company_id' => $company->id,
            'supervisor_id' => $supervisor->id,
            'company_mentor_id' => $mentor?->id,
            'start_date' => fake()->dateTimeBetween('-2 months', '-1 month'),
            'end_date' => fake()->dateTimeBetween('+1 month', '+2 months'),
            'department' => fake()->randomElement($departments),
            'job_description' => fake()->randomElement($jobDescriptions),
            'status' => 'active',
            'notes' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Placement that has been completed
     */
    public function completed(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'completed',
            'start_date' => fake()->dateTimeBetween('-4 months', '-3 months'),
            'end_date' => fake()->dateTimeBetween('-1 month', 'now'),
        ]);
    }
}
