<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Valid enum values: present, late, absent, sick, permission, holiday
        $status = fake()->randomElement(['present', 'present', 'present', 'present', 'late', 'sick', 'permission']);

        $checkInHour = $status === 'late' ? fake()->numberBetween(8, 10) : fake()->numberBetween(7, 8);
        $checkInMinute = fake()->numberBetween(0, 59);
        $checkOutHour = fake()->numberBetween(16, 17);
        $checkOutMinute = fake()->numberBetween(0, 59);

        // Ambil placement yang aktif
        $placement = Placement::where('status', 'active')->inRandomOrder()->first()
            ?? Placement::factory()->create();

        // Koordinat area Majalengka
        $baseLat = -6.836;
        $baseLng = 108.228;
        $latVariance = fake()->randomFloat(5, -0.0005, 0.0005);
        $lngVariance = fake()->randomFloat(5, -0.0005, 0.0005);

        $hasCheckedIn = in_array($status, ['present', 'late']);

        return [
            'placement_id' => $placement->id,
            'student_id' => $placement->student_id,
            'date' => fake()->dateTimeBetween('-1 month', 'now'),
            'check_in' => $hasCheckedIn ? Carbon::createFromTime($checkInHour, $checkInMinute, 0)->format('H:i:s') : null,
            'check_out' => $hasCheckedIn ? Carbon::createFromTime($checkOutHour, $checkOutMinute, 0)->format('H:i:s') : null,
            'check_in_latitude' => $hasCheckedIn ? $baseLat + $latVariance : null,
            'check_in_longitude' => $hasCheckedIn ? $baseLng + $lngVariance : null,
            'check_out_latitude' => $hasCheckedIn ? $baseLat + $latVariance : null,
            'check_out_longitude' => $hasCheckedIn ? $baseLng + $lngVariance : null,
            'status' => $status,
            'notes' => $status === 'sick' ? 'Sakit, izin via WA dengan bukti surat dokter' : ($status === 'permission' ? 'Izin keperluan keluarga' : null),
            'is_verified' => fake()->boolean(80),
            'verified_by' => null,
            'verified_at' => null,
        ];
    }

    /**
     * Present attendance
     */
    public function present(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'present',
            'check_in' => Carbon::createFromTime(7, fake()->numberBetween(30, 59), 0)->format('H:i:s'),
            'check_out' => Carbon::createFromTime(16, fake()->numberBetween(0, 30), 0)->format('H:i:s'),
        ]);
    }

    /**
     * Late attendance
     */
    public function late(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'late',
            'check_in' => Carbon::createFromTime(fake()->numberBetween(8, 9), fake()->numberBetween(0, 59), 0)->format('H:i:s'),
            'check_out' => Carbon::createFromTime(16, fake()->numberBetween(0, 59), 0)->format('H:i:s'),
        ]);
    }

    /**
     * Sick leave
     */
    public function sick(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'sick',
            'check_in' => null,
            'check_out' => null,
            'notes' => 'Sakit, izin dengan surat dokter',
        ]);
    }
}
