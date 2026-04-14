<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Placement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentCardController extends Controller
{
    /**
     * Show printable student ID card preview
     */
    public function preview($studentId = null)
    {
        $student = $this->getStudent($studentId);

        if (!$student) {
            abort(404, 'Data siswa tidak ditemukan');
        }

        // Get active placement if any
        $placement = Placement::where('student_id', $student->id)
            ->whereIn('status', ['active', 'completed'])
            ->latest()
            ->first();

        // Generate QR code data
        $qrData = $this->generateQrData($student, $placement);
        $qrCode = base64_encode(QrCode::format('svg')->size(150)->generate($qrData));

        return view('cards.student-preview', [
            'student' => $student,
            'placement' => $placement,
            'qrCode' => $qrCode,
            'title' => 'Kartu Identitas PKL - ' . $student->user->name,
            'downloadUrl' => route('student.card.download', $student->id),
        ]);
    }

    /**
     * Download student ID card as PDF
     */
    public function download($studentId = null)
    {
        $student = $this->getStudent($studentId);

        if (!$student) {
            abort(404, 'Data siswa tidak ditemukan');
        }

        $placement = Placement::where('student_id', $student->id)
            ->whereIn('status', ['active', 'completed'])
            ->latest()
            ->first();

        $qrData = $this->generateQrData($student, $placement);
        $qrCode = base64_encode(QrCode::format('svg')->size(150)->generate($qrData));

        $pdf = Pdf::loadView('cards.student-card', [
            'student' => $student,
            'placement' => $placement,
            'qrCode' => $qrCode,
        ])->setPaper([0, 0, 243, 153], 'landscape'); // Credit card size: 85.6mm x 54mm

        $filename = 'Kartu_PKL_' . str_replace(' ', '_', $student->user->name) . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Get student data
     */
    protected function getStudent($studentId = null)
    {
        $user = Auth::user();

        if ($studentId) {
            return Student::with(['user', 'class', 'school'])->find($studentId);
        }

        // If no ID provided, get current user's student profile
        return Student::with(['user', 'class', 'school'])
            ->where('user_id', $user->id)
            ->first();
    }

    /**
     * Generate QR code data
     */
    protected function generateQrData($student, $placement = null)
    {
        $data = [
            'type' => 'PKL_STUDENT',
            'id' => $student->id,
            'nis' => $student->nis,
            'name' => $student->user->name,
            'school' => $student->school->name ?? null,
        ];

        if ($placement) {
            $data['placement_id'] = $placement->id;
            $data['company'] = $placement->company->name ?? null;
            $data['start'] = $placement->start_date?->format('Y-m-d');
            $data['end'] = $placement->end_date?->format('Y-m-d');
        }

        return json_encode($data);
    }
}
