<?php

namespace Database\Factories;

use App\Models\Journal;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Journal>
 */
class JournalFactory extends Factory
{
    protected $model = Journal::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $activities = [
            'Mempelajari framework Laravel dan membuat CRUD sederhana untuk modul inventory',
            'Melakukan analisis dan desain database untuk sistem manajemen proyek',
            'Mengembangkan RESTful API untuk aplikasi mobile dengan autentikasi JWT',
            'Melakukan unit testing dan integration testing menggunakan PHPUnit',
            'Membuat dokumentasi teknis API menggunakan Swagger/OpenAPI',
            'Meeting sprint planning dengan tim untuk sprint berikutnya',
            'Mengikuti training internal tentang best practices Git workflow',
            'Troubleshooting dan debugging issue di production server',
            'Optimasi query database untuk meningkatkan performa aplikasi',
            'Membuat mockup UI/UX untuk fitur dashboard analytics',
            'Implementasi fitur autentikasi multi-factor authentication',
            'Code review dan refactoring untuk meningkatkan kualitas kode',
            'Integrasi dengan third-party API untuk payment gateway',
            'Setup CI/CD pipeline menggunakan GitHub Actions',
            'Membuat laporan progress mingguan untuk supervisor',
        ];

        $learningOutcomes = [
            'Memahami arsitektur MVC dan prinsip-prinsip SOLID dalam pengembangan software',
            'Menguasai teknik normalisasi database dan optimasi query SQL',
            'Mampu mengimplementasikan RESTful API dengan standar industri',
            'Memahami pentingnya testing dalam siklus pengembangan software',
            'Belajar membuat dokumentasi yang baik dan mudah dipahami',
            'Memahami metodologi Agile dan Scrum dalam manajemen proyek',
            'Menguasai Git workflow termasuk branching strategy dan merge conflict resolution',
            'Mampu melakukan debugging dan root cause analysis',
            'Memahami teknik indexing dan caching untuk optimasi performa',
            'Belajar prinsip-prinsip UI/UX dan human-centered design',
        ];

        $challenges = [
            'Menghadapi kesulitan dalam memahami arsitektur kode yang sudah ada',
            'Error handling yang kompleks pada integrasi dengan external API',
            'Debugging issue yang sulit direproduksi di environment development',
            'Memahami business logic yang kompleks dari requirement client',
            'Mengatasi performance issue pada query dengan dataset besar',
        ];

        $solutions = [
            'Bertanya kepada mentor dan melakukan pair programming untuk memahami kode',
            'Mempelajari dokumentasi API dan menggunakan tool debugging seperti Postman',
            'Menambahkan logging yang lebih detail dan menggunakan profiler',
            'Melakukan klarifikasi dengan product owner dan membuat acceptance criteria yang jelas',
            'Menerapkan teknik pagination, indexing, dan query optimization',
        ];

        $status = fake()->randomElement(['draft', 'submitted', 'reviewed']);

        // Ambil placement yang aktif
        $placement = Placement::where('status', 'active')->inRandomOrder()->first()
            ?? Placement::factory()->create();

        return [
            'placement_id' => $placement->id,
            'student_id' => $placement->student_id,
            'date' => fake()->dateTimeBetween('-1 month', 'now'),
            'activities' => fake()->randomElement($activities),
            'learning_outcomes' => fake()->randomElement($learningOutcomes),
            'challenges' => fake()->randomElement($challenges),
            'solutions' => fake()->randomElement($solutions),
            'status' => $status,
            'supervisor_feedback' => $status === 'reviewed' ? fake()->randomElement([
                'Bagus! Terus pertahankan kerja yang baik.',
                'Kerja yang sangat baik, tetap semangat!',
                'Excellent progress, keep up the good work!',
                'Sudah menunjukkan improvement yang signifikan.',
            ]) : null,
            'mentor_feedback' => $status === 'reviewed' ? fake()->randomElement([
                'Great job! Your work quality is improving.',
                'Keep learning and asking questions.',
                'Nice progress, continue to explore more.',
            ]) : null,
            'reviewed_by' => null,
            'reviewed_at' => $status === 'reviewed' ? fake()->dateTimeBetween('-1 week', 'now') : null,
        ];
    }

    /**
     * Journal that has been reviewed
     */
    public function reviewed(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'reviewed',
            'supervisor_feedback' => 'Bagus! Terus pertahankan kerja yang baik.',
            'mentor_feedback' => 'Great work, keep improving!',
            'reviewed_at' => fake()->dateTimeBetween('-1 week', 'now'),
        ]);
    }
}
