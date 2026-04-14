<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Placement;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class QrAttendanceController extends Controller
{
    /**
     * Generate QR code for company check-in station
     */
    public function generateCompanyQr($companyId)
    {
        $token = base64_encode(json_encode([
            'company_id' => $companyId,
            'date' => now()->format('Y-m-d'),
            'type' => 'company_station',
            'hash' => hash('sha256', $companyId . now()->format('Y-m-d') . config('app.key'))
        ]));

        $qrCode = QrCode::format('svg')
            ->size(300)
            ->generate(route('qr.scan', ['token' => $token]));

        return response($qrCode)->header('Content-Type', 'image/svg+xml');
    }

    /**
     * Generate QR code for student attendance card
     */
    public function generateStudentQr($studentId)
    {
        $student = Student::findOrFail($studentId);

        $token = base64_encode(json_encode([
            'student_id' => $student->id,
            'type' => 'student_card',
            'hash' => hash('sha256', $student->id . $student->nis . config('app.key'))
        ]));

        $qrCode = QrCode::format('svg')
            ->size(250)
            ->generate(route('qr.verify-student', ['token' => $token]));

        return response($qrCode)->header('Content-Type', 'image/svg+xml');
    }

    /**
     * Process QR scan for attendance
     */
    public function scan(Request $request)
    {
        $token = $request->get('token');

        try {
            $data = json_decode(base64_decode($token), true);
        } catch (\Exception $e) {
            return redirect()->route('student.dashboard')
                ->with('error', 'QR Code tidak valid.');
        }

        if (!$data || !isset($data['type'])) {
            return redirect()->route('student.dashboard')
                ->with('error', 'QR Code tidak valid.');
        }

        // Verify hash
        if ($data['type'] === 'company_station') {
            $expectedHash = hash('sha256', $data['company_id'] . $data['date'] . config('app.key'));
            if ($data['hash'] !== $expectedHash || $data['date'] !== now()->format('Y-m-d')) {
                return redirect()->route('student.dashboard')
                    ->with('error', 'QR Code sudah kadaluarsa. Minta QR baru dari perusahaan.');
            }
        }

        // Get current student
        $user = Auth::user();
        if (!$user || !$user->hasRole('student')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login sebagai siswa.');
        }

        $student = Student::where('user_id', $user->id)->first();
        if (!$student) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Data siswa tidak ditemukan.');
        }

        // Get active placement
        $placement = Placement::where('student_id', $student->id)
            ->where('status', 'active')
            ->first();

        if (!$placement) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Kamu tidak memiliki PKL aktif.');
        }

        // Check if company matches
        if ($data['type'] === 'company_station' && $placement->company_id != $data['company_id']) {
            return redirect()->route('student.dashboard')
                ->with('error', 'QR Code bukan untuk perusahaan tempat PKL kamu.');
        }

        // Process attendance
        return $this->processAttendance($student, $placement);
    }

    /**
     * Process check-in or check-out
     */
    protected function processAttendance(Student $student, Placement $placement)
    {
        $today = Carbon::today();

        $attendance = Attendance::where('student_id', $student->id)
            ->where('placement_id', $placement->id)
            ->whereDate('date', $today)
            ->first();

        if (!$attendance) {
            // Check-in
            $attendance = Attendance::create([
                'student_id' => $student->id,
                'placement_id' => $placement->id,
                'date' => $today,
                'check_in' => now()->format('H:i:s'),
                'status' => $this->determineStatus(now()),
                'check_in_method' => 'qr_code',
            ]);

            return redirect()->route('student.attendance')
                ->with('success', 'Check-in berhasil pada ' . now()->format('H:i') . '!');
        } elseif (!$attendance->check_out) {
            // Check-out
            $attendance->update([
                'check_out' => now()->format('H:i:s'),
                'check_out_method' => 'qr_code',
                'working_hours' => $this->calculateWorkingHours($attendance->check_in, now()->format('H:i:s')),
            ]);

            return redirect()->route('student.attendance')
                ->with('success', 'Check-out berhasil pada ' . now()->format('H:i') . '!');
        } else {
            return redirect()->route('student.attendance')
                ->with('info', 'Kamu sudah check-in dan check-out hari ini.');
        }
    }

    /**
     * Determine attendance status based on time
     */
    protected function determineStatus(Carbon $time): string
    {
        $workStart = Carbon::today()->setHour(8)->setMinute(0);
        $lateThreshold = Carbon::today()->setHour(8)->setMinute(30);

        if ($time->lte($workStart)) {
            return 'present';
        } elseif ($time->lte($lateThreshold)) {
            return 'present';
        } else {
            return 'late';
        }
    }

    /**
     * Calculate working hours
     */
    protected function calculateWorkingHours(string $checkIn, string $checkOut): float
    {
        $start = Carbon::createFromFormat('H:i:s', $checkIn);
        $end = Carbon::createFromFormat('H:i:s', $checkOut);

        return round($end->diffInMinutes($start) / 60, 2);
    }
}
