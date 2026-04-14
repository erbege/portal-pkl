<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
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
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class LargeScaleDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $start = microtime(true);

        // Ensure Roles exist
        $this->call(RolePermissionSeeder::class);

        $passwordHash = Hash::make('password');

        // ========== 1. Create 16 Schools ==========
        $this->command->info('📚 Creating 16 schools...');
        $schools = School::factory()->count(16)->create();

        foreach ($schools as $i => $school) {
            $adminUser = User::create([
                'name' => 'Admin ' . $school->name,
                'email' => 'admin.sekolah_' . time() . '_' . ($i + 1) . '@pkl.test',
                'password' => $passwordHash,
                'email_verified_at' => now(),
                'school_id' => $school->id,
            ]);
            $adminUser->assignRole('school-admin');
        }

        // ========== 2. Create Classes ==========
        $this->command->info('🏫 Creating classes...');
        $allClasses = collect();
        $majors = ['RPL', 'TKJ', 'MM', 'AK', 'AP'];
        foreach ($schools as $school) {
            foreach ($majors as $major) {
                foreach (['1', '2', '3'] as $classNum) {
                    $allClasses->push(SchoolClass::factory()->create([
                        'school_id' => $school->id,
                        'name' => "XII {$major} {$classNum}",
                        'grade' => '12',
                        'major' => $major,
                    ]));
                }
            }
        }
        $this->command->info('   Created ' . $allClasses->count() . ' classes.');

        // ========== 3. Create 40 Companies with Mentors ==========
        $this->command->info('🏢 Creating 40 companies...');
        $companies = collect();
        $mentorUsers = collect();

        for ($i = 0; $i < 40; $i++) {
            $companyUser = User::create([
                'name' => $faker->company,
                'email' => 'perusahaan_' . time() . '_' . ($i + 1) . '@pkl.test',
                'password' => $passwordHash,
                'email_verified_at' => now(),
                'phone' => $faker->phoneNumber,
            ]);
            $companyUser->assignRole('company-admin');

            $company = Company::factory()->create([
                'user_id' => $companyUser->id,
                'name' => $companyUser->name,
            ]);
            $companies->push($company);

            // Create mentor for this company
            $mentorUser = User::create([
                'name' => $faker->firstName . ' ' . $faker->lastName,
                'email' => 'mentor_' . time() . '_' . ($i + 1) . '@pkl.test',
                'password' => $passwordHash,
                'email_verified_at' => now(),
                'company_id' => $company->id,
            ]);
            $mentorUser->assignRole('company-mentor');
            $mentorUsers->push($mentorUser);
        }

        // ========== 4. Create 210 Teachers ==========
        $this->command->info('👨‍🏫 Creating 210 teachers...');
        $teachers = collect();
        $teachersPerSchool = ceil(210 / 16);
        $totalTeachers = 0;

        foreach ($schools as $schoolIndex => $school) {
            for ($i = 0; $i < $teachersPerSchool && $totalTeachers < 210; $i++) {
                $tUser = User::create([
                    'name' => $faker->name,
                    'email' => 'guru_' . time() . '_' . $schoolIndex . '_' . $i . '@pkl.test',
                    'password' => $passwordHash,
                    'email_verified_at' => now(),
                ]);
                $tUser->assignRole('teacher');

                $teacher = Teacher::create([
                    'user_id' => $tUser->id,
                    'school_id' => $school->id,
                    'nip' => $faker->numerify('19##########'),
                ]);
                $teachers->push($teacher);
                $totalTeachers++;
            }
        }

        // ========== 5. Create 6200 Students ==========
        $this->command->info('🎓 Creating 6200 students...');
        $students = collect();
        $studentsPerClass = ceil(6200 / $allClasses->count());
        $totalStudents = 0;

        foreach ($allClasses as $class) {
            for ($i = 0; $i < $studentsPerClass && $totalStudents < 6200; $i++) {
                $gender = rand(0, 1) ? 'male' : 'female';
                $name = $faker->firstName($gender) . ' ' . $faker->lastName;

                $user = User::create([
                    'name' => $name,
                    'email' => 'siswa_' . time() . '_' . $class->id . '_' . $i . '@pkl.test',
                    'password' => $passwordHash,
                    'email_verified_at' => now(),
                ]);
                $user->assignRole('student');

                $student = Student::create([
                    'user_id' => $user->id,
                    'school_id' => $class->school_id,
                    'class_id' => $class->id,
                    'nis' => (string) Str::orderedUuid(),
                    'gender' => $gender,
                ]);
                $students->push($student);
                $totalStudents++;
            }

            if ($totalStudents % 500 == 0) {
                $this->command->getOutput()->write('.');
            }
        }
        $this->command->info("\n   Created $totalStudents students.");

        // ========== 6. Create PKL Applications ==========
        $this->command->info('📝 Creating PKL applications...');
        $applications = collect();
        $statuses = ['submitted', 'school_review', 'company_review', 'accepted', 'accepted', 'rejected'];

        // Take ~60% of students for applications
        $studentsForApps = $students->shuffle()->take((int) ($students->count() * 0.6));

        foreach ($studentsForApps as $index => $student) {
            $status = $statuses[$index % count($statuses)];
            $company = $companies->random();
            $teacher = $teachers->where('school_id', $student->school_id)->first() ?? $teachers->random();

            $application = PklApplication::factory()->create([
                'student_id' => $student->id,
                'company_id' => $company->id,
                'supervisor_id' => $teacher->id,
                'status' => $status,
            ]);
            $applications->push($application);

            // Update student PKL status
            if ($status === 'accepted') {
                $student->update(['pkl_status' => 'accepted']);
            } elseif ($status !== 'rejected') {
                $student->update(['pkl_status' => 'pending']);
            }
        }
        $this->command->info('   Created ' . $applications->count() . ' applications.');

        // ========== 7. Create Placements ==========
        $this->command->info('📍 Creating placements...');
        $placements = collect();
        $completedPlacements = collect();

        $acceptedApps = $applications->where('status', 'accepted')->values();
        $totalAccepted = $acceptedApps->count();

        foreach ($acceptedApps as $index => $application) {
            $mentorUser = $mentorUsers->random();
            $isCompleted = $index < ($totalAccepted * 0.4);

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
                    'start_date' => now()->subMonths(2),
                    'end_date' => now()->addMonth(),
                    'status' => 'active',
                ]);
                $placements->push($placement);
                $application->student->update(['pkl_status' => 'in_progress']);
            }
        }
        $this->command->info('   Created ' . ($placements->count() + $completedPlacements->count()) . ' placements.');

        // ========== 8. Create Attendance ==========
        $this->command->info('📋 Creating attendance records (sampling)...');
        $attendanceCount = 0;

        // For active placements - last 14 days only (to save time)
        foreach ($placements->take(50) as $placement) {
            for ($day = 14; $day >= 0; $day--) {
                $date = now()->subDays($day);
                if ($date->isWeekend())
                    continue;

                Attendance::factory()->create([
                    'placement_id' => $placement->id,
                    'student_id' => $placement->student_id,
                    'date' => $date->format('Y-m-d'),
                    'verified_by' => $day > 2 ? $placement->company_mentor_id : null,
                    'is_verified' => $day > 2,
                ]);
                $attendanceCount++;
            }
        }

        // For completed placements - sample 20 days
        foreach ($completedPlacements->take(30) as $placement) {
            $startDate = $placement->start_date;
            for ($day = 0; $day < 20; $day++) {
                $date = $startDate->copy()->addDays($day);
                if ($date->isWeekend())
                    continue;

                Attendance::factory()->present()->create([
                    'placement_id' => $placement->id,
                    'student_id' => $placement->student_id,
                    'date' => $date->format('Y-m-d'),
                    'verified_by' => $placement->company_mentor_id,
                    'is_verified' => true,
                ]);
                $attendanceCount++;
            }
        }
        $this->command->info("   Created $attendanceCount attendance records.");

        // ========== 9. Create Journals ==========
        $this->command->info('📓 Creating journal entries (sampling)...');
        $journalCount = 0;

        foreach ($placements->take(50) as $placement) {
            for ($day = 10; $day >= 0; $day--) {
                $date = now()->subDays($day);
                if ($date->isWeekend())
                    continue;

                Journal::factory()->create([
                    'placement_id' => $placement->id,
                    'student_id' => $placement->student_id,
                    'date' => $date->format('Y-m-d'),
                    'reviewed_by' => $day > 3 ? $teachers->random()->user_id : null,
                ]);
                $journalCount++;
            }
        }

        foreach ($completedPlacements->take(30) as $placement) {
            $startDate = $placement->start_date;
            for ($day = 0; $day < 15; $day++) {
                $date = $startDate->copy()->addDays($day);
                if ($date->isWeekend())
                    continue;

                Journal::factory()->reviewed()->create([
                    'placement_id' => $placement->id,
                    'student_id' => $placement->student_id,
                    'date' => $date->format('Y-m-d'),
                    'reviewed_by' => $teachers->random()->user_id,
                    'reviewed_at' => $date->copy()->addDay(),
                ]);
                $journalCount++;
            }
        }
        $this->command->info("   Created $journalCount journal entries.");

        // ========== 10. Create Assessments ==========
        $this->command->info('📊 Creating assessments...');
        $assessmentCount = 0;

        foreach ($placements->take(50) as $placement) {
            Assessment::factory()->midterm()->byMentor()->create([
                'placement_id' => $placement->id,
                'student_id' => $placement->student_id,
                'assessor_id' => $placement->company_mentor_id,
                'status' => 'approved',
            ]);
            $assessmentCount++;
        }

        foreach ($completedPlacements->take(30) as $placement) {
            $supervisorTeacher = Teacher::find($placement->supervisor_id);

            Assessment::factory()->midterm()->byMentor()->create([
                'placement_id' => $placement->id,
                'student_id' => $placement->student_id,
                'assessor_id' => $placement->company_mentor_id,
                'status' => 'approved',
            ]);

            Assessment::factory()->final()->byMentor()->create([
                'placement_id' => $placement->id,
                'student_id' => $placement->student_id,
                'assessor_id' => $placement->company_mentor_id,
                'status' => 'approved',
            ]);

            Assessment::factory()->final()->bySchool()->create([
                'placement_id' => $placement->id,
                'student_id' => $placement->student_id,
                'assessor_id' => $supervisorTeacher?->user_id ?? $placement->supervisor_id,
                'status' => 'approved',
            ]);
            $assessmentCount += 3;
        }
        $this->command->info("   Created $assessmentCount assessments.");

        // ========== Summary ==========
        $duration = round(microtime(true) - $start, 2);
        $this->command->info('');
        $this->command->info("✅ Large scale seeding completed in {$duration} seconds!");
        $this->command->info('');
        $this->command->info('📊 Data Summary:');
        $this->command->info('   - Schools: ' . School::count());
        $this->command->info('   - Classes: ' . SchoolClass::count());
        $this->command->info('   - Teachers: ' . Teacher::count());
        $this->command->info('   - Students: ' . Student::count());
        $this->command->info('   - Companies: ' . Company::count());
        $this->command->info('   - Applications: ' . PklApplication::count());
        $this->command->info('   - Placements: ' . Placement::count());
        $this->command->info('   - Attendance: ' . Attendance::count());
        $this->command->info('   - Journals: ' . Journal::count());
        $this->command->info('   - Assessments: ' . Assessment::count());
    }
}
