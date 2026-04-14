<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Company;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\PklApplication;
use App\Models\Placement;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\Assessment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class CompletedPklStudentSeeder extends Seeder
{
    protected $unsplashPhotos = [
        // Office & Work Activities
        'https://images.unsplash.com/photo-1497366216548-37526070297c?w=800',
        'https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=800',
        'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=800',
        'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800',
        'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800',
        'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800',
        'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800',
        'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=800',
        'https://images.unsplash.com/photo-1531498860502-7c67cf02f657?w=800',
        'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800',
        // Computer & Coding
        'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800',
        'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800',
        'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800',
        'https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=800',
        'https://images.unsplash.com/photo-1487058792275-0ad4aaf24ca7?w=800',
        // Meeting & Discussion
        'https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?w=800',
        'https://images.unsplash.com/photo-1573497491765-dccce02b29df?w=800',
        'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=800',
    ];

    protected $activitiesTemplates = [
        'Mengikuti briefing pagi dan mendiskusikan target harian dengan tim.',
        'Melakukan development fitur baru pada modul dashboard aplikasi.',
        'Mengikuti training internal tentang best practices pengembangan software.',
        'Melakukan debugging dan testing pada fitur yang telah dikembangkan.',
        'Mengikuti daily standup meeting bersama tim development.',
        'Melakukan code review untuk pull request dari tim.',
        'Mengimplementasikan API endpoint untuk integrasi data.',
        'Membuat dokumentasi teknis untuk fitur yang telah selesai.',
        'Melakukan pair programming dengan senior developer.',
        'Mengikuti workshop UI/UX design untuk improve tampilan aplikasi.',
        'Melakukan optimization database query untuk performa aplikasi.',
        'Mempresentasikan progress mingguan kepada project manager.',
        'Mengikuti mentoring session dengan supervisor.',
        'Melakukan integration testing dengan tim QA.',
        'Membantu tim dalam persiapan deployment ke production.',
    ];

    protected $learningOutcomes = [
        'Memahami alur development dengan metodologi Agile.',
        'Belajar teknik debugging yang efektif.',
        'Memahami pentingnya clean code dan code review.',
        'Mempelajari best practices dalam menulis dokumentasi.',
        'Memahami konsep CI/CD dalam deployment.',
        'Belajar cara berkomunikasi efektif dalam tim.',
        'Memahami arsitektur microservices.',
        'Mempelajari teknik optimasi database.',
        'Belajar cara mengelola project dengan git workflow.',
        'Memahami pentingnya unit testing dalam development.',
    ];

    protected $challenges = [
        'Kesulitan memahami codebase yang sudah ada.',
        'Menghadapi bug yang sulit di-trace penyebabnya.',
        'Deadline yang ketat untuk fitur baru.',
        'Kesulitan dalam integrasi dengan third-party API.',
        'Performa aplikasi yang perlu dioptimasi.',
    ];

    protected $solutions = [
        'Bertanya kepada senior developer dan membaca dokumentasi.',
        'Menggunakan debugging tools dan mencoba step-by-step.',
        'Membagi task menjadi bagian-bagian kecil dan prioritas.',
        'Membaca dokumentasi API dengan teliti dan mencoba di sandbox.',
        'Melakukan profiling dan query optimization.',
    ];

    public function run(): void
    {
        $this->command->info('🎓 Creating completed PKL student with full data...');

        // First, check if required data exists
        $school = School::first();
        $class = SchoolClass::first();
        $company = Company::first();
        $teacher = Teacher::first();
        $mentor = User::role('company-mentor')->first();

        if (!$school || !$class || !$company || !$teacher) {
            $this->command->error('❌ Required data not found. Please run DemoDataSeeder first.');
            return;
        }

        // Create the student user
        $studentUser = User::create([
            'name' => 'Ahmad Fauzi Rahman',
            'email' => 'ahmad.fauzi@pkl.test',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
        ]);
        $studentUser->assignRole('student');

        // Download and save student photo from Unsplash
        $studentPhotoPath = $this->downloadAndSaveImage(
            'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400',
            'students/photos'
        );

        // Create student record
        $student = Student::create([
            'user_id' => $studentUser->id,
            'school_id' => $school->id,
            'class_id' => $class->id,
            'nis' => '2024001001',
            'nisn' => '0012345678',
            'gender' => 'male',
            'birth_date' => Carbon::parse('2007-05-15'),
            'birth_place' => 'Jakarta',
            'address' => 'Jl. Merdeka No. 123, Kelurahan Sukamaju, Kecamatan Cilandak, Jakarta Selatan 12345',
            'parent_name' => 'Bapak Rahman',
            'parent_phone' => '081987654321',
            'skills' => ['PHP', 'Laravel', 'JavaScript', 'Vue.js', 'MySQL', 'Git'],
            'pkl_status' => 'completed',
            'photo' => $studentPhotoPath,
        ]);

        $this->command->info('   ✓ Student created: ' . $studentUser->name);

        // Calculate PKL period (3 months, completed)
        $pklStartDate = Carbon::now()->subMonths(4)->startOfMonth();
        $pklEndDate = $pklStartDate->copy()->addMonths(3)->endOfMonth();

        // Create PKL Application
        $application = PklApplication::create([
            'student_id' => $student->id,
            'company_id' => $company->id,
            'supervisor_id' => $teacher->id,
            'applied_date' => $pklStartDate->copy()->subWeeks(3),
            'start_date' => $pklStartDate,
            'end_date' => $pklEndDate,
            'motivation_letter' => 'Saya sangat tertarik untuk mengikuti program PKL di ' . $company->name .
                ' karena ingin mengembangkan kemampuan programming saya terutama dalam pengembangan web application. ' .
                'Saya yakin pengalaman ini akan sangat bermanfaat untuk karir saya di masa depan.',
            'status' => 'accepted',
            'school_notes' => 'Siswa memiliki prestasi akademik yang baik dan aktif dalam kegiatan ekstrakurikuler.',
            'company_notes' => 'Diterima untuk posisi Junior Developer intern.',
            'reviewed_by_school' => $teacher->user_id,
            'reviewed_by_company' => $company->user_id,
            'school_reviewed_at' => $pklStartDate->copy()->subWeeks(2),
            'company_reviewed_at' => $pklStartDate->copy()->subWeek(),
        ]);

        $this->command->info('   ✓ PKL Application created');

        // Create Placement
        $placement = Placement::create([
            'application_id' => $application->id,
            'student_id' => $student->id,
            'company_id' => $company->id,
            'supervisor_id' => $teacher->id,
            'company_mentor_id' => $mentor?->id ?? $company->user_id,
            'start_date' => $pklStartDate,
            'end_date' => $pklEndDate,
            'department' => 'IT Development',
            'job_description' => 'Membantu tim development dalam pengembangan web application menggunakan Laravel dan Vue.js.',
            'status' => 'completed',
            'notes' => 'Siswa telah menyelesaikan PKL dengan sangat baik. Menunjukkan dedikasi tinggi dan kemampuan belajar yang cepat.',
        ]);

        $this->command->info('   ✓ Placement created (3 months duration)');

        // Create attendance records for all working days
        $this->command->info('   📋 Creating attendance records...');
        $attendanceCount = 0;
        $currentDate = $pklStartDate->copy();
        $latCoordinate = $company->latitude ?? -6.2088;
        $lngCoordinate = $company->longitude ?? 106.8456;

        while ($currentDate <= $pklEndDate) {
            // Skip weekends
            if (!$currentDate->isWeekend()) {
                // Download attendance photo (use rotating images)
                $photoIndex = $attendanceCount % 5;
                $checkInPhotoPath = $this->downloadAndSaveImage(
                    $this->unsplashPhotos[$photoIndex],
                    'attendance/check-in'
                );
                $checkOutPhotoPath = $this->downloadAndSaveImage(
                    $this->unsplashPhotos[$photoIndex + 5],
                    'attendance/check-out'
                );

                // Random status (mostly present, rarely late or sick)
                $statusRand = rand(1, 100);
                if ($statusRand <= 5) {
                    $status = 'sick';
                    $checkIn = null;
                    $checkOut = null;
                } elseif ($statusRand <= 10) {
                    $status = 'late';
                    $checkIn = $currentDate->copy()->setTime(rand(8, 9), rand(30, 59));
                    $checkOut = $currentDate->copy()->setTime(rand(17, 18), rand(0, 30));
                } else {
                    $status = 'present';
                    $checkIn = $currentDate->copy()->setTime(rand(7, 7), rand(45, 59));
                    $checkOut = $currentDate->copy()->setTime(rand(17, 18), rand(0, 30));
                }

                Attendance::create([
                    'placement_id' => $placement->id,
                    'student_id' => $student->id,
                    'date' => $currentDate->format('Y-m-d'),
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'check_in_latitude' => $status !== 'sick' ? $latCoordinate + (rand(-10, 10) / 100000) : null,
                    'check_in_longitude' => $status !== 'sick' ? $lngCoordinate + (rand(-10, 10) / 100000) : null,
                    'check_out_latitude' => $status !== 'sick' ? $latCoordinate + (rand(-10, 10) / 100000) : null,
                    'check_out_longitude' => $status !== 'sick' ? $lngCoordinate + (rand(-10, 10) / 100000) : null,
                    'check_in_photo' => $status !== 'sick' ? $checkInPhotoPath : null,
                    'check_out_photo' => $status !== 'sick' ? $checkOutPhotoPath : null,
                    'status' => $status,
                    'notes' => $status === 'sick' ? 'Izin sakit - demam' : null,
                    'is_verified' => true,
                    'verified_by' => $mentor?->id ?? $company->user_id,
                    'verified_at' => $currentDate->copy()->addDay(),
                ]);

                $attendanceCount++;
            }
            $currentDate->addDay();
        }

        $this->command->info("   ✓ Created {$attendanceCount} attendance records");

        // Create journal entries for all working days
        $this->command->info('   📓 Creating journal entries with photos...');
        $journalCount = 0;
        $currentDate = $pklStartDate->copy();
        $photoIndex = 0;

        while ($currentDate <= $pklEndDate) {
            // Skip weekends
            if (!$currentDate->isWeekend()) {
                // Download journal photos (2 photos per journal)
                $journalPhotos = [];
                for ($i = 0; $i < 2; $i++) {
                    $journalPhotoPath = $this->downloadAndSaveImage(
                        $this->unsplashPhotos[($photoIndex + $i) % count($this->unsplashPhotos)],
                        'journals/photos'
                    );
                    if ($journalPhotoPath) {
                        $journalPhotos[] = $journalPhotoPath;
                    }
                }
                $photoIndex += 2;

                Journal::create([
                    'placement_id' => $placement->id,
                    'student_id' => $student->id,
                    'date' => $currentDate->format('Y-m-d'),
                    'activities' => $this->activitiesTemplates[$journalCount % count($this->activitiesTemplates)] .
                        ' Hari ini fokus pada pengembangan fitur ' . ['user management', 'reporting', 'dashboard', 'API integration', 'notification system'][$journalCount % 5] . '.',
                    'learning_outcomes' => $this->learningOutcomes[$journalCount % count($this->learningOutcomes)],
                    'challenges' => $journalCount % 3 === 0 ? $this->challenges[$journalCount % count($this->challenges)] : null,
                    'solutions' => $journalCount % 3 === 0 ? $this->solutions[$journalCount % count($this->solutions)] : null,
                    'photos' => !empty($journalPhotos) ? $journalPhotos : null,
                    'attachments' => null,
                    'status' => 'reviewed',
                    'supervisor_feedback' => 'Bagus, terus tingkatkan!',
                    'mentor_feedback' => 'Progress sangat baik. Keep up the good work!',
                    'reviewed_by' => $teacher->user_id,
                    'reviewed_at' => $currentDate->copy()->addDay(),
                ]);

                $journalCount++;
            }
            $currentDate->addDay();
        }

        $this->command->info("   ✓ Created {$journalCount} journal entries");

        // Create assessments
        $this->command->info('   📊 Creating assessments...');

        // Midterm assessment by mentor
        Assessment::create([
            'placement_id' => $placement->id,
            'student_id' => $student->id,
            'assessor_id' => $mentor?->id ?? $company->user_id,
            'assessor_type' => 'mentor',
            'assessment_type' => 'midterm',
            'assessment_date' => $pklStartDate->copy()->addMonths(1)->addWeeks(2),
            'discipline_score' => 88,
            'responsibility_score' => 90,
            'cooperation_score' => 92,
            'initiative_score' => 85,
            'attendance_score' => 95,
            'technical_skill_score' => 82,
            'communication_score' => 88,
            'problem_solving_score' => 80,
            'work_quality_score' => 85,
            'work_speed_score' => 78,
            'knowledge_score' => 85,
            'application_score' => 82,
            'strengths' => 'Siswa memiliki kemampuan adaptasi yang baik, rajin, dan cepat memahami instruksi. Sangat proaktif dalam bertanya.',
            'weaknesses' => 'Perlu meningkatkan kecepatan kerja dan kemampuan problem solving secara mandiri.',
            'recommendations' => 'Terus berlatih coding dan perbanyak project untuk meningkatkan skill.',
            'comments' => 'Secara keseluruhan, siswa menunjukkan potensi yang sangat baik.',
            'status' => 'approved',
        ]);

        // Final assessment by mentor
        Assessment::create([
            'placement_id' => $placement->id,
            'student_id' => $student->id,
            'assessor_id' => $mentor?->id ?? $company->user_id,
            'assessor_type' => 'mentor',
            'assessment_type' => 'final',
            'assessment_date' => $pklEndDate->copy()->subDays(3),
            'discipline_score' => 92,
            'responsibility_score' => 94,
            'cooperation_score' => 95,
            'initiative_score' => 90,
            'attendance_score' => 96,
            'technical_skill_score' => 88,
            'communication_score' => 92,
            'problem_solving_score' => 86,
            'work_quality_score' => 90,
            'work_speed_score' => 85,
            'knowledge_score' => 90,
            'application_score' => 88,
            'strengths' => 'Siswa berkembang pesat selama masa PKL. Mampu bekerja mandiri dan menghasilkan output berkualitas.',
            'weaknesses' => 'Masih perlu meningkatkan kemampuan presentasi.',
            'recommendations' => 'Sangat direkomendasikan untuk melanjutkan karir di bidang IT Development.',
            'comments' => 'Siswa telah menyelesaikan PKL dengan sangat memuaskan. Siap untuk masuk dunia kerja.',
            'status' => 'approved',
        ]);

        // Final assessment by school supervisor
        Assessment::create([
            'placement_id' => $placement->id,
            'student_id' => $student->id,
            'assessor_id' => $teacher->user_id,
            'assessor_type' => 'school',
            'assessment_type' => 'final',
            'assessment_date' => $pklEndDate,
            'discipline_score' => 90,
            'responsibility_score' => 92,
            'cooperation_score' => 93,
            'initiative_score' => 88,
            'attendance_score' => 94,
            'technical_skill_score' => 86,
            'communication_score' => 90,
            'problem_solving_score' => 85,
            'work_quality_score' => 88,
            'work_speed_score' => 84,
            'knowledge_score' => 88,
            'application_score' => 86,
            'strengths' => 'Siswa rajin mengisi jurnal, aktif berkonsultasi, dan menunjukkan perkembangan signifikan.',
            'weaknesses' => 'Perlu meningkatkan kemampuan dokumentasi teknis.',
            'recommendations' => 'Siswa layak mendapat nilai A untuk PKL.',
            'comments' => 'Secara keseluruhan, siswa berhasil menyelesaikan PKL dengan sangat baik. Selamat!',
            'status' => 'approved',
        ]);

        $this->command->info('   ✓ Created 3 assessments (1 midterm, 2 final)');

        $this->command->info('');
        $this->command->info('✅ Completed PKL student seeded successfully!');
        $this->command->info('');
        $this->command->info('📊 Data Summary:');
        $this->command->info('   - Student: Ahmad Fauzi Rahman (ahmad.fauzi@pkl.test)');
        $this->command->info('   - PKL Duration: ' . $pklStartDate->format('d M Y') . ' - ' . $pklEndDate->format('d M Y'));
        $this->command->info("   - Attendance Records: {$attendanceCount}");
        $this->command->info("   - Journal Entries: {$journalCount} (with photos)");
        $this->command->info('   - Assessments: 3 (midterm + 2 final)');
        $this->command->info('');
        $this->command->info('🔐 Login: ahmad.fauzi@pkl.test / password');
    }

    /**
     * Download image from URL and save to S3
     */
    protected function downloadAndSaveImage(string $url, string $folder): ?string
    {
        try {
            $response = Http::timeout(10)->get($url);

            if ($response->successful()) {
                $extension = 'jpg';
                $filename = uniqid() . '_' . time() . '.' . $extension;
                $path = $folder . '/' . $filename;

                Storage::disk('s3')->put($path, $response->body());

                return $path;
            }
        } catch (\Exception $e) {
            // Silently fail - return null if download fails
        }

        return null;
    }
}
