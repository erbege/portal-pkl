<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Student;
use App\Models\Placement;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class QrScanner extends Component
{
    public $student;
    public $placement;
    public $todayAttendance;
    public $showScanner = false;
    public $scanResult = null;
    public $scanError = null;
    public $locationError = null;
    public $showLocationPrompt = false;
    public $currentLatitude = null;
    public $currentLongitude = null;
    public $geofenceRequired = false;
    public $distanceFromCompany = null;

    public function mount()
    {
        $this->student = Student::where('user_id', Auth::id())->first();

        if ($this->student) {
            $this->placement = Placement::where('student_id', $this->student->id)
                ->where('status', 'active')
                ->with('company')
                ->first();

            $this->loadTodayAttendance();

            // Check if company has geofencing enabled
            if ($this->placement && $this->placement->company) {
                $company = $this->placement->company;
                $this->geofenceRequired = $company->latitude && $company->longitude && $company->geofence_radius;
            }
        }
    }

    public function loadTodayAttendance()
    {
        if ($this->placement) {
            $this->todayAttendance = Attendance::where('student_id', $this->student->id)
                ->where('placement_id', $this->placement->id)
                ->whereDate('date', Carbon::today())
                ->first();
        }
    }

    public function toggleScanner()
    {
        $this->showScanner = !$this->showScanner;
        $this->scanResult = null;
        $this->scanError = null;
        $this->locationError = null;
    }

    public function setLocation($latitude, $longitude)
    {
        $this->currentLatitude = $latitude;
        $this->currentLongitude = $longitude;
        $this->locationError = null;

        // Calculate distance if company has coordinates
        if ($this->placement && $this->placement->company) {
            $company = $this->placement->company;
            if ($company->latitude && $company->longitude) {
                $this->distanceFromCompany = $this->calculateDistance(
                    $latitude,
                    $longitude,
                    $company->latitude,
                    $company->longitude
                );
            }
        }
    }

    public function setLocationError($error)
    {
        $this->locationError = $error;
        $this->currentLatitude = null;
        $this->currentLongitude = null;
    }

    public function processQrCode($qrData)
    {
        $this->scanError = null;
        $this->scanResult = null;

        try {
            $data = json_decode(base64_decode($qrData), true);
        } catch (\Exception $e) {
            $this->scanError = 'QR Code tidak valid.';
            return;
        }

        if (!$data || !isset($data['type'])) {
            $this->scanError = 'QR Code tidak valid.';
            return;
        }

        // Verify for company station QR
        if ($data['type'] === 'company_station') {
            $expectedHash = hash('sha256', $data['company_id'] . $data['date'] . config('app.key'));
            if ($data['hash'] !== $expectedHash || $data['date'] !== now()->format('Y-m-d')) {
                $this->scanError = 'QR Code sudah kadaluarsa.';
                return;
            }

            if (!$this->placement || $this->placement->company_id != $data['company_id']) {
                $this->scanError = 'QR Code bukan untuk perusahaan tempat PKL kamu.';
                return;
            }
        }

        // Process attendance with location
        $this->doAttendanceWithLocation();
    }

    public function doAttendance()
    {
        // For manual check-in, also try to get location
        $this->doAttendanceWithLocation();
    }

    public function doAttendanceWithLocation()
    {
        if (!$this->placement) {
            $this->scanError = 'Kamu tidak memiliki PKL aktif.';
            return;
        }

        $company = $this->placement->company;

        // Validate geofence if required
        if ($this->geofenceRequired && $company->geofence_radius) {
            if (!$this->currentLatitude || !$this->currentLongitude) {
                $this->scanError = 'Lokasi GPS diperlukan. Aktifkan GPS dan izinkan akses lokasi.';
                $this->showLocationPrompt = true;
                return;
            }

            $distance = $this->calculateDistance(
                $this->currentLatitude,
                $this->currentLongitude,
                $company->latitude,
                $company->longitude
            );

            if ($distance > $company->geofence_radius) {
                $this->scanError = "Kamu berada di luar area perusahaan. Jarak: " . round($distance) . "m (maksimal: {$company->geofence_radius}m)";
                return;
            }
        }

        $today = Carbon::today();

        $attendance = Attendance::where('student_id', $this->student->id)
            ->where('placement_id', $this->placement->id)
            ->whereDate('date', $today)
            ->first();

        if (!$attendance) {
            // Check-in
            $status = $this->determineStatus(now());

            $attendanceData = [
                'student_id' => $this->student->id,
                'placement_id' => $this->placement->id,
                'date' => $today,
                'check_in' => now()->format('H:i:s'),
                'status' => $status,
                'check_in_method' => 'qr_code',
            ];

            // Add location data if available
            if ($this->currentLatitude && $this->currentLongitude) {
                $attendanceData['check_in_latitude'] = $this->currentLatitude;
                $attendanceData['check_in_longitude'] = $this->currentLongitude;
            }

            Attendance::create($attendanceData);

            $locationStatus = ($this->currentLatitude && $this->currentLongitude) ? ' (Lokasi terverifikasi ✓)' : '';
            $this->scanResult = 'Check-in berhasil pada ' . now()->format('H:i') . '!' . $locationStatus;
            $this->showScanner = false;
            $this->loadTodayAttendance();
        } elseif (!$attendance->check_out) {
            // Check-out
            $checkIn = Carbon::createFromFormat('H:i:s', $attendance->check_in);
            $checkOut = now();
            $workingHours = round($checkOut->diffInMinutes($checkIn) / 60, 2);

            $updateData = [
                'check_out' => $checkOut->format('H:i:s'),
                'check_out_method' => 'qr_code',
                'working_hours' => $workingHours,
            ];

            // Add location data if available
            if ($this->currentLatitude && $this->currentLongitude) {
                $updateData['check_out_latitude'] = $this->currentLatitude;
                $updateData['check_out_longitude'] = $this->currentLongitude;
            }

            $attendance->update($updateData);

            $locationStatus = ($this->currentLatitude && $this->currentLongitude) ? ' (Lokasi terverifikasi ✓)' : '';
            $this->scanResult = 'Check-out berhasil pada ' . now()->format('H:i') . '! Total jam kerja: ' . $workingHours . ' jam' . $locationStatus;
            $this->showScanner = false;
            $this->loadTodayAttendance();
        } else {
            $this->scanError = 'Kamu sudah check-in dan check-out hari ini.';
        }
    }

    protected function determineStatus(Carbon $time): string
    {
        $lateThreshold = Carbon::today()->setHour(8)->setMinute(30);
        return $time->gt($lateThreshold) ? 'late' : 'present';
    }

    protected function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    public function render()
    {
        return view('livewire.student.qr-scanner')->layout('layouts.app');
    }
}
