<?php

namespace App\Livewire\Student;

use App\Models\Student;
use App\Models\Attendance;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class AttendanceCheck extends Component
{
    use WithFileUploads;

    public $student;
    public $placement;
    public $todayAttendance;
    public $photo;
    public $notes = '';
    public $latitude;
    public $longitude;
    public $locationError = '';
    public $isWithinGeofence = true;

    public function mount()
    {
        $this->student = Student::where('user_id', Auth::id())->first();

        if ($this->student) {
            $this->placement = $this->student->currentPlacement;

            if ($this->placement) {
                $this->todayAttendance = Attendance::where('student_id', $this->student->id)
                    ->where('date', today())
                    ->first();
            }
        }
    }

    public function setLocation($lat, $lng)
    {
        $this->latitude = $lat;
        $this->longitude = $lng;

        if ($this->placement && $this->placement->company) {
            $this->isWithinGeofence = $this->placement->company->isWithinGeofence($lat, $lng);
        }
    }

    public function checkIn()
    {
        if (!$this->placement) {
            session()->flash('error', 'Anda belum memiliki penempatan PKL aktif.');
            return;
        }

        if ($this->todayAttendance) {
            session()->flash('error', 'Anda sudah melakukan check-in hari ini.');
            return;
        }

        $photoPath = null;
        if ($this->photo) {
            $photoPath = $this->photo->store('attendances', 's3');
        }

        $status = 'present';
        $checkInTime = now();

        // Consider late if after 08:30
        if ($checkInTime->hour >= 8 && $checkInTime->minute > 30) {
            $status = 'late';
        }

        $this->todayAttendance = Attendance::create([
            'placement_id' => $this->placement->id,
            'student_id' => $this->student->id,
            'date' => today(),
            'check_in' => $checkInTime->format('H:i:s'),
            'check_in_latitude' => $this->latitude,
            'check_in_longitude' => $this->longitude,
            'check_in_photo' => $photoPath,
            'status' => $status,
            'notes' => $this->notes,
        ]);

        $this->reset(['photo', 'notes']);
        session()->flash('success', 'Check-in berhasil! Selamat bekerja! 🎉');
    }

    public function checkOut()
    {
        if (!$this->todayAttendance) {
            session()->flash('error', 'Anda belum melakukan check-in hari ini.');
            return;
        }

        if ($this->todayAttendance->check_out) {
            session()->flash('error', 'Anda sudah melakukan check-out hari ini.');
            return;
        }

        $photoPath = null;
        if ($this->photo) {
            $photoPath = $this->photo->store('attendances', 's3');
        }

        $this->todayAttendance->update([
            'check_out' => now()->format('H:i:s'),
            'check_out_latitude' => $this->latitude,
            'check_out_longitude' => $this->longitude,
            'check_out_photo' => $photoPath,
        ]);

        $this->todayAttendance->refresh();
        $this->reset(['photo', 'notes']);
        session()->flash('success', 'Check-out berhasil! Sampai jumpa besok! 👋');
    }

    public function render()
    {
        return view('livewire.student.attendance-check')
            ->layout('layouts.app');
    }
}
