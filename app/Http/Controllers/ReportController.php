<?php

namespace App\Http\Controllers;

use App\Models\Placement;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\Assessment;
use App\Models\Company;
use App\Models\CertificateSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Preview Student PKL Summary Report (HTML)
     */
    public function previewStudentPkl($placementId)
    {
        $data = $this->getStudentPklData($placementId);

        return view('reports.preview.student-pkl', array_merge($data, [
            'title' => 'Laporan PKL - ' . $data['placement']->student->user->name,
            'downloadUrl' => route('reports.pkl', $placementId),
        ]));
    }

    /**
     * Generate Student PKL Summary Report (PDF)
     */
    public function studentPklReport($placementId)
    {
        $data = $this->getStudentPklData($placementId);

        $pdf = Pdf::loadView('reports.student-pkl', $data)->setPaper('a4', 'portrait');
        $filename = 'Laporan_PKL_' . str_replace(' ', '_', $data['placement']->student->user->name) . '_' . now()->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Get Student PKL data (shared by preview and download)
     */
    protected function getStudentPklData($placementId)
    {
        $placement = Placement::with([
            'student.user',
            'student.class',
            'student.school',
            'company',
            'supervisor.user',
            'attendances',
            'journals',
            'assessments'
        ])->findOrFail($placementId);

        $attendanceStats = [
            'total' => $placement->attendances->count(),
            'present' => $placement->attendances->where('status', 'present')->count(),
            'late' => $placement->attendances->where('status', 'late')->count(),
            'absent' => $placement->attendances->where('status', 'absent')->count(),
            'sick' => $placement->attendances->where('status', 'sick')->count(),
            'permission' => $placement->attendances->where('status', 'permission')->count(),
        ];

        $journalStats = [
            'total' => $placement->journals->count(),
            'reviewed' => $placement->journals->where('status', 'reviewed')->count(),
        ];

        $companyAssessment = $placement->assessments->firstWhere('assessor_type', 'mentor');

        return [
            'placement' => $placement,
            'attendanceStats' => $attendanceStats,
            'journalStats' => $journalStats,
            'assessment' => $companyAssessment,
        ];
    }

    /**
     * Preview Attendance Report (HTML)
     */
    public function previewAttendance(Request $request)
    {
        $data = $this->getAttendanceData($request);

        return view('reports.preview.attendance', array_merge($data, [
            'title' => 'Laporan Kehadiran',
            'downloadUrl' => route('reports.attendance', $request->query()),
        ]));
    }

    /**
     * Generate Attendance Report (PDF)
     */
    public function attendanceReport(Request $request)
    {
        $data = $this->getAttendanceData($request);

        $pdf = Pdf::loadView('reports.attendance', $data)->setPaper('a4', 'portrait');
        $filename = 'Laporan_Kehadiran_' . $data['dateFrom']->format('Ymd') . '_' . $data['dateTo']->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Get Attendance data (shared by preview and download)
     */
    protected function getAttendanceData(Request $request)
    {
        $user = Auth::user();
        $dateFrom = $request->get('from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('to', Carbon::now()->format('Y-m-d'));
        $placementId = $request->get('placement_id');

        $query = Attendance::with(['student.user', 'placement.company'])
            ->whereBetween('date', [$dateFrom, $dateTo]);

        if ($placementId) {
            $query->where('placement_id', $placementId);
        }

        // Scope based on role
        if ($user->hasRole('company-admin') || $user->hasRole('company-mentor')) {
            $company = Company::where('user_id', $user->id)->first();
            if ($company) {
                $placementIds = Placement::where('company_id', $company->id)->pluck('id');
                $query->whereIn('placement_id', $placementIds);
            }
        }

        $attendances = $query->orderBy('date', 'desc')->get();

        $stats = [
            'total' => $attendances->count(),
            'present' => $attendances->where('status', 'present')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
            'sick' => $attendances->where('status', 'sick')->count(),
            'permission' => $attendances->where('status', 'permission')->count(),
        ];

        return [
            'attendances' => $attendances,
            'stats' => $stats,
            'dateFrom' => Carbon::parse($dateFrom),
            'dateTo' => Carbon::parse($dateTo),
        ];
    }

    /**
     * Preview Assessment Report (HTML)
     */
    public function previewAssessment($placementId)
    {
        $data = $this->getAssessmentData($placementId);

        return view('reports.preview.assessment', array_merge($data, [
            'title' => 'Penilaian PKL - ' . $data['placement']->student->user->name,
            'downloadUrl' => route('reports.assessment', $placementId),
        ]));
    }

    /**
     * Generate Assessment Report (PDF)
     */
    public function assessmentReport($placementId)
    {
        $data = $this->getAssessmentData($placementId);

        $pdf = Pdf::loadView('reports.assessment', $data)->setPaper('a4', 'portrait');
        $filename = 'Penilaian_PKL_' . str_replace(' ', '_', $data['placement']->student->user->name) . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Get Assessment data (shared by preview and download)
     */
    protected function getAssessmentData($placementId)
    {
        $placement = Placement::with([
            'student.user',
            'student.class',
            'student.school',
            'company',
            'supervisor.user',
            'assessments.assessor'
        ])->findOrFail($placementId);

        $companyAssessment = $placement->assessments->firstWhere('assessor_type', 'mentor');
        $schoolAssessment = $placement->assessments->firstWhere('assessor_type', 'school');

        return [
            'placement' => $placement,
            'companyAssessment' => $companyAssessment,
            'schoolAssessment' => $schoolAssessment,
            'certSettings' => CertificateSetting::getSettings(),
        ];
    }

    /**
     * Generate Certificate (PDF) - redirects to CertificateController
     */
    public function certificate($placementId)
    {
        return redirect()->route('certificate.download', $placementId);
    }

    /**
     * Preview Journal Report (HTML)
     */
    public function previewJournal(Request $request, $placementId)
    {
        $data = $this->getJournalData($placementId);

        // Get print date from request or default to today
        $printDate = $request->get('date', now()->format('Y-m-d'));
        $data['printDate'] = Carbon::parse($printDate);

        return view('reports.preview.journal', array_merge($data, [
            'title' => 'Jurnal PKL - ' . $data['placement']->student->user->name,
            'downloadUrl' => route('reports.journal', ['placementId' => $placementId, 'date' => $printDate]),
        ]));
    }

    /**
     * Generate Journal Report (PDF)
     */
    public function journalReport(Request $request, $placementId)
    {
        $data = $this->getJournalData($placementId);

        // Get print date from request or default to today
        $printDate = $request->get('date', now()->format('Y-m-d'));
        $data['printDate'] = Carbon::parse($printDate);

        $pdf = Pdf::loadView('reports.journal', $data)->setPaper('a4', 'portrait');
        $filename = 'Jurnal_PKL_' . str_replace(' ', '_', $data['placement']->student->user->name) . '_' . now()->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Get Journal data (shared by preview and download)
     */
    protected function getJournalData($placementId)
    {
        $placement = Placement::with([
            'student.user',
            'student.class',
            'student.school',
            'company',
            'supervisor.user',
            'journals' => function ($query) {
                $query->orderBy('date', 'asc');
            }
        ])->findOrFail($placementId);

        // Only allow access for completed PKL (check placement status)
        if ($placement->status !== 'completed') {
            abort(403, 'Jurnal hanya dapat dicetak setelah PKL selesai.');
        }

        $journals = $placement->journals;

        $journalStats = [
            'total' => $journals->count(),
            'reviewed' => $journals->where('status', 'reviewed')->count(),
            'submitted' => $journals->where('status', 'submitted')->count(),
            'draft' => $journals->where('status', 'draft')->count(),
        ];

        return [
            'placement' => $placement,
            'journals' => $journals,
            'journalStats' => $journalStats,
            'certSettings' => CertificateSetting::getSettings(),
        ];
    }
}
