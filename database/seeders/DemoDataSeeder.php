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
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Starting demo data seeding...');

        // Create Admin
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@pkl.test',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        // // Create Schools using Factory
        // $this->command->info('📚 Creating schools...');
        // $schools = School::factory()->count(3)->create();

        // // Create School Admins
        // foreach ($schools as $i => $school) {
        //     $schoolAdminUser = User::factory()->create([
        //         'name' => 'Admin ' . $school->name,
        //         'email' => 'sekolah' . ($i + 1) . '@pkl.test',
        //         'password' => Hash::make('password'),
        //     ]);
        //     $schoolAdminUser->assignRole('school-admin');
        // }

        // // Create Classes for each school using Factory
        // $this->command->info('🏫 Creating classes...');
        // $allClasses = collect();
        // $majors = ['RPL', 'TKJ', 'MM'];
        // foreach ($schools as $school) {
        //     foreach ($majors as $major) {
        //         foreach (['1', '2'] as $classNum) {
        //             $allClasses->push(SchoolClass::factory()->create([
        //                 'school_id' => $school->id,
        //                 'name' => "XII {$major} {$classNum}",
        //                 'grade' => '12',
        //                 'major' => $major,
        //             ]));
        //         }
        //     }
        // }

        // // Create Teachers using Factory
        // $this->command->info('👨‍🏫 Creating teachers...');
        // $teachers = collect();
        // foreach ($schools as $schoolIndex => $school) {
        //     for ($i = 0; $i < 3; $i++) {
        //         $teacherUser = User::factory()->create([
        //             'email' => 'guru' . (($schoolIndex * 3) + $i + 1) . '@pkl.test',
        //             'password' => Hash::make('password'),
        //         ]);
        //         $teacherUser->assignRole('teacher');

        //         $teachers->push(Teacher::factory()->supervisor()->create([
        //             'user_id' => $teacherUser->id,
        //             'school_id' => $school->id,
        //         ]));
        //     }
        // }

        // // Create Students using Factory
        // $this->command->info('🎓 Creating students...');
        // $students = collect();
        // foreach ($allClasses as $classIndex => $class) {
        //     for ($i = 0; $i < 5; $i++) {
        //         $studentUser = User::factory()->create([
        //             'email' => 'siswa' . (($classIndex * 5) + $i + 1) . '@pkl.test',
        //             'password' => Hash::make('password'),
        //         ]);
        //         $studentUser->assignRole('student');

        //         $students->push(Student::factory()->create([
        //             'user_id' => $studentUser->id,
        //             'school_id' => $class->school_id,
        //             'class_id' => $class->id,
        //         ]));
        //     }
        // }

        // // Create Companies using Factory
        // $this->command->info('🏢 Creating companies...');
        // $companies = collect();
        // $mentorUsers = collect();
        // for ($i = 0; $i < 10; $i++) {
        //     $companyUser = User::factory()->create([
        //         'email' => 'perusahaan' . ($i + 1) . '@pkl.test',
        //         'password' => Hash::make('password'),
        //     ]);
        //     $companyUser->assignRole('company-admin');

        //     // Create mentor user
        //     $mentorUser = User::factory()->create([
        //         'email' => 'mentor' . ($i + 1) . '@pkl.test',
        //         'password' => Hash::make('password'),
        //         'company_id' => null, // Will be updated after company creation
        //     ]);
        //     $mentorUser->assignRole('company-mentor');
        //     $mentorUsers->push($mentorUser);

        //     $company = Company::factory()->create([
        //         'user_id' => $companyUser->id,
        //     ]);
        //     $companies->push($company);

        //     // Update mentor with company_id
        //     $mentorUser->update(['company_id' => $company->id]);
        // }

        // // Create PKL Applications
        // $this->command->info('📝 Creating PKL applications...');
        // $applications = collect();
        // $statuses = ['submitted', 'school_review', 'company_review', 'accepted', 'accepted', 'rejected'];

        // foreach ($students->shuffle()->take(60) as $index => $student) {
        //     $status = $statuses[$index % count($statuses)];
        //     $company = $companies->random();
        //     $teacher = $teachers->where('school_id', $student->school_id)->random();

        //     $application = PklApplication::factory()->create([
        //         'student_id' => $student->id,
        //         'company_id' => $company->id,
        //         'supervisor_id' => $teacher->id,
        //         'status' => $status,
        //     ]);

        //     $applications->push($application);

        //     // Update student status
        //     if ($status === 'accepted') {
        //         $student->update(['pkl_status' => 'accepted']);
        //     } elseif ($status !== 'rejected') {
        //         $student->update(['pkl_status' => 'pending']);
        //     }
        // }

        // // Create Placements for accepted applications
        // $this->command->info('📍 Creating placements...');
        // $placements = collect();
        // $completedPlacements = collect();
        // $pklStartDate = now()->subMonths(2);
        // $pklEndDate = now()->addMonth();

        // $acceptedApps = $applications->where('status', 'accepted')->values();
        // $totalAccepted = $acceptedApps->count();

        // foreach ($acceptedApps as $index => $application) {
        //     $mentorUser = $mentorUsers->random();

        //     // Make ~40% of placements completed (finished internship)
        //     $isCompleted = $index < ($totalAccepted * 0.4);

        //     if ($isCompleted) {
        //         // Completed placement - internship finished
        //         $completedStartDate = now()->subMonths(5);
        //         $completedEndDate = now()->subMonths(2);

        //         $placement = Placement::factory()->create([
        //             'application_id' => $application->id,
        //             'student_id' => $application->student_id,
        //             'company_id' => $application->company_id,
        //             'supervisor_id' => $application->supervisor_id,
        //             'company_mentor_id' => $mentorUser->id,
        //             'start_date' => $completedStartDate,
        //             'end_date' => $completedEndDate,
        //             'status' => 'completed',
        //             'notes' => 'Siswa telah menyelesaikan PKL dengan baik.',
        //         ]);

        //         $completedPlacements->push($placement);

        //         // Update student status to completed
        //         $application->student->update(['pkl_status' => 'completed']);
        //     } else {
        //         // Active placement - currently ongoing
        //         $placement = Placement::factory()->create([
        //             'application_id' => $application->id,
        //             'student_id' => $application->student_id,
        //             'company_id' => $application->company_id,
        //             'supervisor_id' => $application->supervisor_id,
        //             'company_mentor_id' => $mentorUser->id,
        //             'start_date' => $pklStartDate,
        //             'end_date' => $pklEndDate,
        //             'status' => 'active',
        //         ]);

        //         $placements->push($placement);

        //         // Update student status
        //         $application->student->update(['pkl_status' => 'in_progress']);
        //     }
        // }

        // // Create Attendance records using Factory
        // $this->command->info('📋 Creating attendance records...');
        
        // // For active placements (recent dates)
        // foreach ($placements as $placement) {
        //     for ($day = 30; $day >= 0; $day--) {
        //         $date = now()->subDays($day);

        //         // Skip weekends
        //         if ($date->isWeekend()) {
        //             continue;
        //         }

        //         Attendance::factory()->create([
        //             'placement_id' => $placement->id,
        //             'student_id' => $placement->student_id,
        //             'date' => $date->format('Y-m-d'),
        //             'verified_by' => $day > 2 ? $placement->company_mentor_id : null,
        //             'verified_at' => $day > 2 ? $date->copy()->addHours(rand(17, 20)) : null,
        //             'is_verified' => $day > 2,
        //         ]);
        //     }
        // }

        // // For completed placements (historical dates - full 3 months)
        // foreach ($completedPlacements as $placement) {
        //     $startDate = $placement->start_date;
        //     $endDate = $placement->end_date;
        //     $currentDate = $startDate->copy();

        //     while ($currentDate <= $endDate) {
        //         // Skip weekends
        //         if (!$currentDate->isWeekend()) {
        //             Attendance::factory()->present()->create([
        //                 'placement_id' => $placement->id,
        //                 'student_id' => $placement->student_id,
        //                 'date' => $currentDate->format('Y-m-d'),
        //                 'verified_by' => $placement->company_mentor_id,
        //                 'verified_at' => $currentDate->copy()->addHours(rand(17, 20)),
        //                 'is_verified' => true,
        //             ]);
        //         }
        //         $currentDate->addDay();
        //     }
        // }

        // // Create Journal entries using Factory
        // $this->command->info('📓 Creating journal entries...');
        
        // // For active placements
        // foreach ($placements as $placement) {
        //     for ($day = 20; $day >= 0; $day--) {
        //         $date = now()->subDays($day);

        //         // Skip weekends
        //         if ($date->isWeekend()) {
        //             continue;
        //         }

        //         Journal::factory()->create([
        //             'placement_id' => $placement->id,
        //             'student_id' => $placement->student_id,
        //             'date' => $date->format('Y-m-d'),
        //             'reviewed_by' => $day > 3 ? $teachers->random()->user_id : null,
        //         ]);
        //     }
        // }

        // // For completed placements (historical full journal)
        // foreach ($completedPlacements as $placement) {
        //     $startDate = $placement->start_date;
        //     $endDate = $placement->end_date;
        //     $currentDate = $startDate->copy();

        //     while ($currentDate <= $endDate) {
        //         // Skip weekends
        //         if (!$currentDate->isWeekend()) {
        //             Journal::factory()->reviewed()->create([
        //                 'placement_id' => $placement->id,
        //                 'student_id' => $placement->student_id,
        //                 'date' => $currentDate->format('Y-m-d'),
        //                 'reviewed_by' => $teachers->random()->user_id,
        //                 'reviewed_at' => $currentDate->copy()->addDay(),
        //             ]);
        //         }
        //         $currentDate->addDay();
        //     }
        // }

        // // Create Assessments using Factory
        // $this->command->info('📊 Creating assessments...');
        
        // // For active placements (midterm only, some have final)
        // foreach ($placements as $placement) {
        //     // Mid-term assessment by mentor
        //     Assessment::factory()->midterm()->byMentor()->create([
        //         'placement_id' => $placement->id,
        //         'student_id' => $placement->student_id,
        //         'assessor_id' => $placement->company_mentor_id,
        //         'status' => 'approved',
        //     ]);

        //     // Some students also have final assessment
        //     if (fake()->boolean(50)) {
        //         $supervisorTeacher = Teacher::find($placement->supervisor_id);
        //         Assessment::factory()->final()->bySchool()->create([
        //             'placement_id' => $placement->id,
        //             'student_id' => $placement->student_id,
        //             'assessor_id' => $supervisorTeacher?->user_id ?? $placement->supervisor_id,
        //             'status' => 'approved',
        //         ]);
        //     }
        // }

        // // For completed placements (always have both midterm and final assessments)
        // foreach ($completedPlacements as $placement) {
        //     $supervisorTeacher = Teacher::find($placement->supervisor_id);

        //     // Mid-term assessment by mentor
        //     Assessment::factory()->midterm()->byMentor()->create([
        //         'placement_id' => $placement->id,
        //         'student_id' => $placement->student_id,
        //         'assessor_id' => $placement->company_mentor_id,
        //         'assessment_date' => $placement->start_date->copy()->addMonths(1)->addWeeks(2),
        //         'status' => 'approved',
        //     ]);

        //     // Final assessment by mentor
        //     Assessment::factory()->final()->byMentor()->create([
        //         'placement_id' => $placement->id,
        //         'student_id' => $placement->student_id,
        //         'assessor_id' => $placement->company_mentor_id,
        //         'assessment_date' => $placement->end_date->copy()->subDays(3),
        //         'status' => 'approved',
        //     ]);

        //     // Final assessment by school supervisor
        //     Assessment::factory()->final()->bySchool()->create([
        //         'placement_id' => $placement->id,
        //         'student_id' => $placement->student_id,
        //         'assessor_id' => $supervisorTeacher?->user_id ?? $placement->supervisor_id,
        //         'assessment_date' => $placement->end_date,
        //         'status' => 'approved',
        //     ]);
        // }

        $this->command->info('');
        $this->command->info('✅ Demo data seeded successfully!');
        $this->command->info('');
        $this->command->info('📊 Data Summary:');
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
        $this->command->info('🔐 Login credentials:');
        $this->command->info('   Admin:     admin@pkl.test / password');
        $this->command->info('   School 1:  sekolah1@pkl.test / password');
        $this->command->info('   Teacher 1: guru1@pkl.test / password');
        $this->command->info('   Student 1: siswa1@pkl.test / password');
        $this->command->info('   Company 1: perusahaan1@pkl.test / password');
        $this->command->info('   Mentor 1:  mentor1@pkl.test / password');
    }
}
