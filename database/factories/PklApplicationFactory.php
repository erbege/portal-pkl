<?php

namespace Database\Factories;

use App\Models\PklApplication;
use App\Models\Student;
use App\Models\Company;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PklApplication>
 */
class PklApplicationFactory extends Factory
{
    protected $model = PklApplication::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $motivations = [
            'Saya sangat tertarik untuk mengembangkan kemampuan di bidang teknologi informasi dan ingin belajar langsung dari praktisi industri.',
            'Perusahaan ini memiliki reputasi yang baik dalam pengembangan software dan saya ingin menjadi bagian dari tim yang profesional.',
            'Saya ingin menerapkan ilmu yang telah saya pelajari di sekolah ke dalam dunia kerja yang sesungguhnya.',
            'Dengan melakukan PKL di perusahaan ini, saya berharap dapat meningkatkan skill teknis dan soft skill yang dibutuhkan di dunia kerja.',
            'Saya tertarik dengan visi misi perusahaan dan ingin berkontribusi sambil belajar dari para senior di bidang IT.',
        ];

        $status = fake()->randomElement(['submitted', 'school_review', 'company_review', 'accepted', 'rejected']);

        // Ambil data dari tabel yang sudah ada
        $student = Student::inRandomOrder()->first() ?? Student::factory()->create();
        $company = Company::inRandomOrder()->first() ?? Company::factory()->create();
        $supervisor = Teacher::where('is_supervisor', true)->inRandomOrder()->first()
            ?? Teacher::factory()->supervisor()->create();

        return [
            'student_id' => $student->id,
            'company_id' => $company->id,
            'supervisor_id' => $supervisor->id,
            'applied_date' => fake()->dateTimeBetween('-2 months', 'now'),
            'start_date' => fake()->dateTimeBetween('now', '+1 month'),
            'end_date' => fake()->dateTimeBetween('+3 months', '+4 months'),
            'motivation_letter' => fake()->randomElement($motivations),
            'status' => $status,
            'school_notes' => $status !== 'submitted' ? 'Siswa memiliki potensi yang baik untuk PKL' : null,
            'company_notes' => in_array($status, ['accepted', 'rejected']) ? 'Kandidat telah melalui proses seleksi' : null,
        ];
    }

    /**
     * Application that has been accepted
     */
    public function accepted(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'accepted',
            'school_notes' => 'Siswa direkomendasikan untuk PKL',
            'company_notes' => 'Kandidat diterima setelah proses seleksi',
        ]);
    }

    /**
     * Application still pending
     */
    public function pending(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'submitted',
            'school_notes' => null,
            'company_notes' => null,
        ]);
    }
}
