<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Placement;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\School;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ExportController extends Controller
{
    /**
     * Export students data to CSV
     */
    public function students(Request $request)
    {
        $user = Auth::user();
        $school = School::first(); // In real app, filter by user's school

        $students = Student::with(['user', 'class', 'school'])
            ->where('school_id', $school?->id)
            ->get();

        $headers = ['No', 'Nama', 'NIS', 'Kelas', 'Jurusan', 'JK', 'Status PKL', 'Email', 'No HP'];
        $rows = [];

        foreach ($students as $index => $student) {
            $rows[] = [
                $index + 1,
                $student->user->name,
                $student->nis ?? '-',
                $student->class?->name ?? '-',
                $student->class?->major ?? '-',
                $student->gender === 'male' ? 'L' : 'P',
                ucfirst(str_replace('_', ' ', $student->pkl_status)),
                $student->user->email,
                $student->phone ?? '-',
            ];
        }

        return $this->exportCsv('data_siswa', $headers, $rows);
    }

    /**
     * Export teachers data to CSV
     */
    public function teachers(Request $request)
    {
        $school = School::first();

        $teachers = Teacher::with(['user', 'school'])
            ->where('school_id', $school?->id)
            ->get();

        $headers = ['No', 'Nama', 'NIP', 'Jabatan', 'Mata Pelajaran', 'Email', 'Pembimbing', 'Siswa Aktif'];
        $rows = [];

        foreach ($teachers as $index => $teacher) {
            $rows[] = [
                $index + 1,
                $teacher->user->name,
                $teacher->nip ?? '-',
                $teacher->position ?? '-',
                $teacher->subject ?? '-',
                $teacher->user->email,
                $teacher->is_supervisor ? 'Ya' : 'Tidak',
                $teacher->active_students_count ?? 0,
            ];
        }

        return $this->exportCsv('data_guru', $headers, $rows);
    }

    /**
     * Export attendance data to CSV
     */
    public function attendance(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $format = $request->get('format', 'csv');

        $attendances = Attendance::with(['student.user', 'placement.company'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get();

        if ($format === 'pdf') {
            return $this->attendancePdf($attendances, $startDate, $endDate);
        }

        $headers = ['No', 'Tanggal', 'Nama Siswa', 'Perusahaan', 'Check-in', 'Check-out', 'Status', 'Jam Kerja'];
        $rows = [];

        foreach ($attendances as $index => $att) {
            $rows[] = [
                $index + 1,
                $att->date->format('d/m/Y'),
                $att->student->user->name ?? '-',
                $att->placement?->company->name ?? '-',
                $att->check_in ?? '-',
                $att->check_out ?? '-',
                ucfirst($att->status),
                $att->working_hours ?? '-',
            ];
        }

        return $this->exportCsv("kehadiran_{$startDate}_{$endDate}", $headers, $rows);
    }

    /**
     * Export attendance to PDF
     */
    protected function attendancePdf($attendances, $startDate, $endDate)
    {
        $stats = [
            'total' => $attendances->count(),
            'present' => $attendances->where('status', 'present')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
            'sick' => $attendances->where('status', 'sick')->count(),
            'permission' => $attendances->where('status', 'permission')->count(),
        ];

        $pdf = Pdf::loadView('exports.attendance-pdf', [
            'attendances' => $attendances,
            'stats' => $stats,
            'startDate' => Carbon::parse($startDate),
            'endDate' => Carbon::parse($endDate),
        ])->setPaper('a4', 'portrait');

        return $pdf->download("kehadiran_{$startDate}_{$endDate}.pdf");
    }

    /**
     * Export journals data to CSV
     */
    public function journals(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $format = $request->get('format', 'csv');
        $placementId = $request->get('placement_id');

        $query = Journal::with(['student.user', 'placement.company'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc');

        if ($placementId) {
            $query->where('placement_id', $placementId);
        }

        $journals = $query->get();

        if ($format === 'pdf') {
            return $this->journalsPdf($journals, $startDate, $endDate);
        }

        $headers = ['No', 'Tanggal', 'Nama Siswa', 'Perusahaan', 'Judul', 'Kegiatan', 'Durasi (Jam)', 'Status'];
        $rows = [];

        foreach ($journals as $index => $journal) {
            $rows[] = [
                $index + 1,
                $journal->date->format('d/m/Y'),
                $journal->student->user->name ?? '-',
                $journal->placement?->company->name ?? '-',
                $journal->title ?? '-',
                substr($journal->activities ?? '-', 0, 100) . '...',
                $journal->duration ?? '-',
                ucfirst($journal->status),
            ];
        }

        return $this->exportCsv("jurnal_{$startDate}_{$endDate}", $headers, $rows);
    }

    /**
     * Export journals to PDF
     */
    protected function journalsPdf($journals, $startDate, $endDate)
    {
        $stats = [
            'total' => $journals->count(),
            'draft' => $journals->where('status', 'draft')->count(),
            'submitted' => $journals->where('status', 'submitted')->count(),
            'reviewed' => $journals->where('status', 'reviewed')->count(),
            'revision' => $journals->where('status', 'revision')->count(),
        ];

        $pdf = Pdf::loadView('exports.journals-pdf', [
            'journals' => $journals,
            'stats' => $stats,
            'startDate' => Carbon::parse($startDate),
            'endDate' => Carbon::parse($endDate),
        ])->setPaper('a4', 'portrait');

        return $pdf->download("jurnal_{$startDate}_{$endDate}.pdf");
    }

    /**
     * Export individual student journal to PDF
     */
    public function studentJournals(Request $request, $placementId)
    {
        $placement = Placement::with(['student.user', 'student.school', 'company', 'journals'])
            ->findOrFail($placementId);

        $journals = $placement->journals()->orderBy('date')->get();

        $stats = [
            'total' => $journals->count(),
            'draft' => $journals->where('status', 'draft')->count(),
            'submitted' => $journals->where('status', 'submitted')->count(),
            'reviewed' => $journals->where('status', 'reviewed')->count(),
        ];

        $pdf = Pdf::loadView('exports.student-journals-pdf', [
            'placement' => $placement,
            'journals' => $journals,
            'stats' => $stats,
        ])->setPaper('a4', 'portrait');

        $filename = 'Jurnal_PKL_' . str_replace(' ', '_', $placement->student->user->name) . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Export placements data to CSV
     */
    public function placements(Request $request)
    {
        $placements = Placement::with(['student.user', 'company', 'supervisor.user'])
            ->orderBy('start_date', 'desc')
            ->get();

        $headers = ['No', 'Nama Siswa', 'Perusahaan', 'Pembimbing', 'Mulai', 'Selesai', 'Status', 'Progress'];
        $rows = [];

        foreach ($placements as $index => $placement) {
            $rows[] = [
                $index + 1,
                $placement->student->user->name ?? '-',
                $placement->company->name ?? '-',
                $placement->supervisor?->user->name ?? '-',
                $placement->start_date->format('d/m/Y'),
                $placement->end_date->format('d/m/Y'),
                ucfirst($placement->status),
                $placement->progress_percentage . '%',
            ];
        }

        return $this->exportCsv('data_penempatan', $headers, $rows);
    }

    /**
     * Export companies data to CSV
     */
    public function companies(Request $request)
    {
        $companies = Company::withCount([
            'placements as active_placements_count' => function ($q) {
                $q->where('status', 'active');
            }
        ])->get();

        $headers = ['No', 'Nama', 'Bidang', 'Kota', 'Kuota PKL', 'Siswa Aktif', 'Terverifikasi', 'Status'];
        $rows = [];

        foreach ($companies as $index => $company) {
            $rows[] = [
                $index + 1,
                $company->name,
                $company->business_field ?? '-',
                $company->city ?? '-',
                $company->pkl_quota,
                $company->active_placements_count,
                $company->is_verified ? 'Ya' : 'Tidak',
                ucfirst($company->status),
            ];
        }

        return $this->exportCsv('data_perusahaan', $headers, $rows);
    }

    /**
     * Helper to generate CSV response
     */
    private function exportCsv($filename, $headers, $rows)
    {
        $filename = $filename . '_' . now()->format('Ymd_His') . '.csv';

        $callback = function () use ($headers, $rows) {
            $file = fopen('php://output', 'w');

            // Add BOM for Excel UTF-8 compatibility
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Write headers
            fputcsv($file, $headers);

            // Write rows
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
