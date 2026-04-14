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
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Comprehensive Test Seeder (Large Scale)
 * 
 * Seeder ini menggunakan factory yang sudah diperbaiki untuk membuat data
 * dalam skala besar untuk performance dan functionality testing.
 * 
 * Target Data:
 * - 1 Admin
 * - 36 Schools (dengan Kepala Sekolah)
 * - 324 Teachers (9 per sekolah)
 * - 648 Classes (18 per sekolah: 6 jurusan x 3 kelas)
 * - 6135 Students (~9-10 per kelas)
 * - 54 Companies (dengan Admin & 2 Mentor per company)
 * - PKL Applications, Placements, Attendances, Journals, Assessments
 */
class ComprehensiveTestSeeder extends Seeder
{
    // Configuration
    private int $schoolCount = 16;
    private int $companiesCount = 20;
    private int $mentorsPerCompany = 2;
    private array $majors = ['RPL', 'TKJ', 'MM', 'OTKP', 'AKL', 'DKV'];
    private array $grades = ['10', '11', '12'];

    // Dynamic ranges
    private int $minTeachersPerSchool = 5;
    private int $maxTeachersPerSchool = 11;
    private int $minClassesPerSchool = 3;
    private int $maxClassesPerSchool = 9;
    private int $minStudentsPerClass = 15;
    private int $maxStudentsPerClass = 30;

    public function run(): void
    {
        // Disable query logging for performance
        DB::disableQueryLog();

        $this->command->info('🚀 Starting comprehensive test data seeding...');
        $this->command->info('   This may take a few minutes...');
        $this->command->info('');

        // ========================================
        // 1. Create Admin User
        // ========================================
        $this->command->info('👤 Creating admin user...');
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@pkl.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // ========================================
        // 2. Create Schools (with Principals)
        // ========================================
        $this->command->info("🏫 Creating {$this->schoolCount} schools with principals...");
        $schools = collect();

        for ($i = 0; $i < $this->schoolCount; $i++) {
            $school = School::factory()->create();
            $schools->push($school);
        }
        $this->command->info("   ✓ Total: {$schools->count()} schools created");

        // ========================================
        // 3. Create Classes for All Schools (3-9 per school)
        // ========================================
        $this->command->info("📚 Creating classes ({$this->minClassesPerSchool}-{$this->maxClassesPerSchool} per school)...");

        $allClasses = collect();
        $classCounter = 0;

        foreach ($schools as $school) {
            // Random number of classes per school
            $classesToCreate = fake()->numberBetween($this->minClassesPerSchool, $this->maxClassesPerSchool);

            for ($i = 0; $i < $classesToCreate; $i++) {
                $major = fake()->randomElement($this->majors);
                $grade = fake()->randomElement($this->grades);

                $allClasses->push(SchoolClass::factory()->create([
                    'school_id' => $school->id,
                    'name' => "{$grade} {$major} " . ($i + 1),
                    'grade' => $grade,
                    'major' => $major,
                ]));
                $classCounter++;
            }
        }
        $this->command->info("   ✓ Total: {$allClasses->count()} classes created");

        // ========================================
        // 4. Create Additional Teachers per School (10-20 per school)
        // ========================================
        $this->command->info("👨‍🏫 Creating teachers ({$this->minTeachersPerSchool}-{$this->maxTeachersPerSchool} per school)...");

        $teachers = collect();
        $teacherCounter = 0;

        foreach ($schools as $school) {
            // Get existing principal teacher
            $existingTeachers = Teacher::where('school_id', $school->id)->get();
            $teachers = $teachers->merge($existingTeachers);

            // Random number of additional teachers per school (minus 1 for principal)
            $teachersToCreate = fake()->numberBetween($this->minTeachersPerSchool, $this->maxTeachersPerSchool) - 1;

            for ($i = 0; $i < $teachersToCreate; $i++) {
                $teacherName = fake('id_ID')->name();
                $teacherEmail = 'guru' . fake()->unique()->numberBetween(1, 99999) . '@pkl.test';

                $teacherUser = User::factory()->create([
                    'name' => $teacherName,
                    'email' => $teacherEmail,
                    'school_id' => $school->id,
                ]);
                $teacherUser->assignRole('teacher');

                $teacher = Teacher::factory()->supervisor()->create([
                    'user_id' => $teacherUser->id,
                    'school_id' => $school->id,
                ]);
                $teachers->push($teacher);
                $teacherCounter++;
            }

            if ($teacherCounter % 50 === 0) {
                $this->command->info("   ✓ Created {$teacherCounter} teachers...");
            }
        }
        $this->command->info("   ✓ Total teachers: " . Teacher::count());

        // ========================================
        // 5. Create Companies (with Admins & Mentors)
        // ========================================
        $this->command->info("🏢 Creating {$this->companiesCount} companies...");
        $companies = collect();
        $mentorUsers = collect();

        for ($i = 0; $i < $this->companiesCount; $i++) {
            $company = Company::factory()->create();
            $companies->push($company);

            // Create mentors for each company
            for ($m = 0; $m < $this->mentorsPerCompany; $m++) {
                $mentorName = fake('id_ID')->name();
                $mentorEmail = 'mentor' . fake()->unique()->numberBetween(1, 99999) . '@pkl.test';

                $mentorUser = User::factory()->create([
                    'name' => $mentorName,
                    'email' => $mentorEmail,
                    'company_id' => $company->id,
                ]);
                $mentorUser->assignRole('company-mentor');
                $mentorUsers->push($mentorUser);
            }

            if (($i + 1) % 10 === 0) {
                $this->command->info("   ✓ Created " . ($i + 1) . " companies...");
            }
        }
        $this->command->info("   ✓ Total: {$companies->count()} companies with {$mentorUsers->count()} mentors");

        // ========================================
        // 6. Create Students (20-30 per class)
        // ========================================
        $this->command->info("🎓 Creating students ({$this->minStudentsPerClass}-{$this->maxStudentsPerClass} per class)...");

        $students = collect();
        $studentCounter = 0;

        foreach ($allClasses as $class) {
            // Random number of students per class
            $studentsToCreate = fake()->numberBetween($this->minStudentsPerClass, $this->maxStudentsPerClass);

            for ($i = 0; $i < $studentsToCreate; $i++) {
                $studentName = fake('id_ID')->name();
                $studentEmail = 'siswa' . fake()->unique()->numberBetween(1, 999999) . '@pkl.test';

                $studentUser = User::factory()->create([
                    'name' => $studentName,
                    'email' => $studentEmail,
                    'school_id' => $class->school_id,
                ]);
                $studentUser->assignRole('student');

                $student = Student::factory()->create([
                    'user_id' => $studentUser->id,
                    'school_id' => $class->school_id,
                    'class_id' => $class->id,
                ]);
                $students->push($student);
                $studentCounter++;

                if ($studentCounter % 500 === 0) {
                    $this->command->info("   ✓ Created {$studentCounter} students...");
                }
            }
        }
        $this->command->info("   ✓ Total: {$students->count()} students created");

        // ========================================
        // 7. Create PKL Applications (for grade 11 & 12 students)
        // ========================================
        $eligibleStudents = $students->filter(function ($student) {
            $class = SchoolClass::find($student->class_id);
            return $class && in_array($class->grade, ['11', '12']);
        });

        $applicationCount = min($eligibleStudents->count(), 3000); // Limit for performance
        $this->command->info("📝 Creating ~{$applicationCount} PKL applications...");

        $applications = collect();
        $statuses = ['submitted', 'school_review', 'company_review', 'accepted', 'accepted', 'accepted', 'rejected'];
        $appCounter = 0;

        foreach ($eligibleStudents->shuffle()->take($applicationCount) as $index => $student) {
            $status = $statuses[$index % count($statuses)];
            $company = $companies->random();
            $teacher = Teacher::where('school_id', $student->school_id)
                ->where('is_supervisor', true)
                ->inRandomOrder()
                ->first();

            if (!$teacher)
                continue;

            $application = PklApplication::factory()->create([
                'student_id' => $student->id,
                'company_id' => $company->id,
                'supervisor_id' => $teacher->id,
                'status' => $status,
            ]);

            $applications->push($application);
            $appCounter++;

            // Update student status
            if ($status === 'accepted') {
                $student->update(['pkl_status' => 'accepted']);
            } elseif ($status !== 'rejected') {
                $student->update(['pkl_status' => 'pending']);
            }

            if ($appCounter % 500 === 0) {
                $this->command->info("   ✓ Created {$appCounter} applications...");
            }
        }
        $this->command->info("   ✓ Total: {$applications->count()} applications created");

        // ========================================
        // 8. Create Placements for Accepted Applications
        // ========================================
        $acceptedApps = $applications->where('status', 'accepted')->values();
        $this->command->info("📍 Creating placements for {$acceptedApps->count()} accepted applications...");

        $placements = collect();
        $completedPlacements = collect();
        $pklStartDate = now()->subMonths(2);
        $pklEndDate = now()->addMonth();
        $placementCounter = 0;

        foreach ($acceptedApps as $index => $application) {
            $mentorUser = $mentorUsers->where('company_id', $application->company_id)->first()
                ?? $mentorUsers->random();

            // Make ~40% of placements completed
            $isCompleted = $index < ($acceptedApps->count() * 0.4);

            if ($isCompleted) {
                $placement = Placement::factory()->create([
                    'application_id' => $application->id,
                    'student_id' => $application->student_id,
                    'company_id' => $application->company_id,
                    'supervisor_id' => $application->supervisor_id,
                    'company_mentor_id' => $mentorUser->id,
                    'start_date' => now()->subMonths(5),
                    'end_date' => now()->subMonths(2),
                    'status' => 'completed',
                    'notes' => 'Siswa telah menyelesaikan PKL dengan baik.',
                ]);
                $completedPlacements->push($placement);
                $application->student->update(['pkl_status' => 'completed']);
            } else {
                $placement = Placement::factory()->create([
                    'application_id' => $application->id,
                    'student_id' => $application->student_id,
                    'company_id' => $application->company_id,
                    'supervisor_id' => $application->supervisor_id,
                    'company_mentor_id' => $mentorUser->id,
                    'start_date' => $pklStartDate,
                    'end_date' => $pklEndDate,
                    'status' => 'active',
                ]);
                $placements->push($placement);
                $application->student->update(['pkl_status' => 'in_progress']);
            }
            $placementCounter++;

            if ($placementCounter % 200 === 0) {
                $this->command->info("   ✓ Created {$placementCounter} placements...");
            }
        }
        $this->command->info("   ✓ Total: " . ($placements->count() + $completedPlacements->count()) . " placements");

        // ========================================
        // 9. Create Attendance Records (Limited for Performance)
        // ========================================
        $attendancePlacementsCount = min($placements->count(), 200);
        $this->command->info("📋 Creating attendance records for {$attendancePlacementsCount} active placements...");
        $attendanceCount = 0;

        foreach ($placements->take($attendancePlacementsCount) as $placement) {
            for ($day = 20; $day >= 0; $day--) {
                $date = now()->subDays($day);
                if ($date->isWeekend())
                    continue;

                Attendance::factory()->create([
                    'placement_id' => $placement->id,
                    'student_id' => $placement->student_id,
                    'date' => $date->format('Y-m-d'),
                    'verified_by' => $day > 2 ? $placement->company_mentor_id : null,
                    'verified_at' => $day > 2 ? $date->copy()->addHours(rand(17, 20)) : null,
                    'is_verified' => $day > 2,
                ]);
                $attendanceCount++;
            }
        }

        // For some completed placements
        foreach ($completedPlacements->take(100) as $placement) {
            $startDate = Carbon::parse($placement->start_date);
            $endDate = Carbon::parse($placement->end_date);
            $currentDate = $startDate->copy();

            $dayCounter = 0;
            while ($currentDate <= $endDate && $dayCounter < 45) {
                if (!$currentDate->isWeekend()) {
                    Attendance::factory()->present()->create([
                        'placement_id' => $placement->id,
                        'student_id' => $placement->student_id,
                        'date' => $currentDate->format('Y-m-d'),
                        'verified_by' => $placement->company_mentor_id,
                        'verified_at' => $currentDate->copy()->addHours(rand(17, 20)),
                        'is_verified' => true,
                    ]);
                    $attendanceCount++;
                    $dayCounter++;
                }
                $currentDate->addDay();
            }
        }
        $this->command->info("   ✓ Total: {$attendanceCount} attendance records");

        // ========================================
        // 10. Create Journal Entries (Limited for Performance)
        // ========================================
        $this->command->info("📓 Creating journal entries...");
        $journalCount = 0;

        foreach ($placements->take($attendancePlacementsCount) as $placement) {
            for ($day = 15; $day >= 0; $day--) {
                $date = now()->subDays($day);
                if ($date->isWeekend())
                    continue;

                $reviewedBy = $day > 3 ? Teacher::where('school_id', $placement->student->school_id)
                    ->inRandomOrder()->first()?->user_id : null;

                Journal::factory()->create([
                    'placement_id' => $placement->id,
                    'student_id' => $placement->student_id,
                    'date' => $date->format('Y-m-d'),
                    'reviewed_by' => $reviewedBy,
                    'status' => $reviewedBy ? 'reviewed' : fake()->randomElement(['draft', 'submitted']),
                ]);
                $journalCount++;
            }
        }

        foreach ($completedPlacements->take(100) as $placement) {
            $startDate = Carbon::parse($placement->start_date);
            $endDate = Carbon::parse($placement->end_date);
            $currentDate = $startDate->copy();

            $dayCounter = 0;
            while ($currentDate <= $endDate && $dayCounter < 30) {
                if (!$currentDate->isWeekend()) {
                    $reviewedBy = Teacher::where('school_id', $placement->student->school_id)
                        ->inRandomOrder()->first()?->user_id;

                    Journal::factory()->reviewed()->create([
                        'placement_id' => $placement->id,
                        'student_id' => $placement->student_id,
                        'date' => $currentDate->format('Y-m-d'),
                        'reviewed_by' => $reviewedBy,
                        'reviewed_at' => $currentDate->copy()->addDay(),
                    ]);
                    $journalCount++;
                    $dayCounter++;
                }
                $currentDate->addDay();
            }
        }
        $this->command->info("   ✓ Total: {$journalCount} journal entries");

        // ========================================
        // 11. Create Assessments
        // ========================================
        $this->command->info("📊 Creating assessments...");
        $assessmentCount = 0;

        // For active placements - midterm assessment
        foreach ($placements->take(500) as $placement) {
            Assessment::factory()->midterm()->byMentor()->create([
                'placement_id' => $placement->id,
                'student_id' => $placement->student_id,
                'assessor_id' => $placement->company_mentor_id,
                'status' => 'approved',
            ]);
            $assessmentCount++;
        }

        // For completed placements - full assessments
        foreach ($completedPlacements->take(200) as $placement) {
            $supervisorTeacher = Teacher::find($placement->supervisor_id);

            Assessment::factory()->midterm()->byMentor()->create([
                'placement_id' => $placement->id,
                'student_id' => $placement->student_id,
                'assessor_id' => $placement->company_mentor_id,
                'assessment_date' => Carbon::parse($placement->start_date)->addMonths(1)->addWeeks(2),
                'status' => 'approved',
            ]);
            $assessmentCount++;

            Assessment::factory()->final()->byMentor()->create([
                'placement_id' => $placement->id,
                'student_id' => $placement->student_id,
                'assessor_id' => $placement->company_mentor_id,
                'assessment_date' => Carbon::parse($placement->end_date)->subDays(3),
                'status' => 'approved',
            ]);
            $assessmentCount++;

            Assessment::factory()->final()->bySchool()->create([
                'placement_id' => $placement->id,
                'student_id' => $placement->student_id,
                'assessor_id' => $supervisorTeacher?->user_id ?? $placement->supervisor_id,
                'assessment_date' => Carbon::parse($placement->end_date),
                'status' => 'approved',
            ]);
            $assessmentCount++;
        }
        $this->command->info("   ✓ Total: {$assessmentCount} assessments");

        // ========================================
        // Summary
        // ========================================
        $this->command->info('');
        $this->command->info('✅ LARGE SCALE test data seeded successfully!');
        $this->command->info('');
        $this->command->info('📊 Data Summary:');
        $this->command->info('   - Users: ' . User::count());
        $this->command->info('   - Schools: ' . School::count());
        $this->command->info('   - Classes: ' . SchoolClass::count());
        $this->command->info('   - Teachers: ' . Teacher::count());
        $this->command->info('   - Students: ' . Student::count());
        $this->command->info('   - Companies: ' . Company::count());
        $this->command->info('   - Applications: ' . PklApplication::count());
        $this->command->info('   - Placements: ' . Placement::count());
        $this->command->info('   - Attendance Records: ' . Attendance::count());
        $this->command->info('   - Journal Entries: ' . Journal::count());
        $this->command->info('   - Assessments: ' . Assessment::count());
        $this->command->info('');
        $this->command->info('🔐 Login Credentials:');
        $this->command->info('   Admin: admin@pkl.test / password');
        $this->command->info('');
    }
}
