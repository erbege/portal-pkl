<?php

namespace App\Http\Controllers;

use App\Models\Placement;
use App\Models\Company;
use App\Models\Assessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class CertificateController extends Controller
{
    public function generate(Placement $placement)
    {
        // Check authorization
        $user = Auth::user();
        $canGenerate = false;

        // Student can generate their own certificate
        if ($user->hasRole('student') && $placement->student->user_id === $user->id) {
            $canGenerate = true;
        }

        // School admin can generate for their students
        if ($user->hasRole(['school-admin', 'teacher'])) {
            $school = $user->school ?? $user->teacher?->school;
            if ($school && $placement->student->school_id === $school->id) {
                $canGenerate = true;
            }
        }

        // Company can generate for their interns
        if ($user->hasRole(['company-admin', 'company-mentor'])) {
            // Company admin: company is linked via user_id
            $company = Company::where('user_id', $user->id)->first();

            // Company mentor: find company through placements they mentor
            if (!$company) {
                $company = Company::whereHas('placements', function ($q) use ($user) {
                    $q->where('company_mentor_id', $user->id);
                })->first();
            }

            if ($company && $placement->company_id === $company->id) {
                $canGenerate = true;
            }
        }

        // Admin can generate for anyone
        if ($user->hasRole('admin')) {
            $canGenerate = true;
        }

        if (!$canGenerate) {
            abort(403, 'Unauthorized');
        }

        // Check if placement is completed or near completion
        if (!in_array($placement->status, ['completed', 'active'])) {
            return back()->with('error', 'Sertifikat hanya dapat digenerate untuk PKL yang aktif atau selesai.');
        }

        $data = $this->prepareCertificateData($placement);

        $pdf = Pdf::loadView('certificates.completion', $data);
        $pdf->setPaper('a4', 'landscape');

        $filename = 'Sertifikat_PKL_' . str_replace(' ', '_', $placement->student->user->name) . '.pdf';

        return $pdf->download($filename);
    }

    public function preview(Placement $placement)
    {
        // Same authorization as generate
        $user = Auth::user();

        $data = $this->prepareCertificateData($placement);

        $pdf = Pdf::loadView('certificates.completion', $data);
        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('preview_sertifikat.pdf');
    }

    /**
     * HTML Preview for certificate (browser view before print)
     */
    public function htmlPreview(Placement $placement)
    {
        $user = Auth::user();

        $data = $this->prepareCertificateData($placement);

        return view('certificates.preview', $data);
    }

    /**
     * Prepare all data needed for certificate
     */
    protected function prepareCertificateData(Placement $placement): array
    {
        // Load relationships
        $placement->load(['student.user', 'student.class', 'student.school', 'company', 'assessments', 'supervisor.user']);

        // Get all assessments
        $assessments = $placement->assessments()->with('assessor')->get();

        // Get mentor assessment (primary)
        $mentorAssessment = $assessments->where('assessor_type', 'mentor')->first();

        // Get school assessment if exists
        $schoolAssessment = $assessments->where('assessor_type', 'school')->first();

        // Calculate completion data
        $startDate = Carbon::parse($placement->start_date);
        $endDate = $placement->status === 'completed'
            ? Carbon::parse($placement->end_date)
            : Carbon::now();
        $durationDays = $startDate->diffInDays($endDate);
        $durationWeeks = ceil($durationDays / 7);
        $durationMonths = $startDate->diffInMonths($endDate);

        // Generate certificate number
        $certificateNumber = $this->generateCertificateNumber($placement);

        // Calculate scores from mentor assessment
        $scores = [];
        $avgScore = 0;

        if ($mentorAssessment) {
            $scores = [
                'Kedisiplinan' => $mentorAssessment->discipline_score ?? 0,
                'Kerjasama' => $mentorAssessment->cooperation_score ?? 0,
                'Tanggung Jawab' => $mentorAssessment->responsibility_score ?? 0,
                'Komunikasi' => $mentorAssessment->communication_score ?? 0,
                'Keahlian Teknis' => $mentorAssessment->technical_score ?? 0,
                'Inisiatif' => $mentorAssessment->initiative_score ?? 0,
            ];

            $avgScore = $mentorAssessment->total_score ?? collect($scores)->avg();
        }

        // Calculate grade letter
        $grade = $this->calculateGrade($avgScore);
        $predikat = $this->calculatePredikat($avgScore);

        // Get mentor info
        $mentor = null;
        if ($placement->company_mentor_id) {
            $mentor = \App\Models\User::find($placement->company_mentor_id);
        }

        // Get certificate settings
        $certSettings = \App\Models\CertificateSetting::getSettings();

        // Get logo paths
        $companyLogoPath = null;
        $schoolLogoPath = null;

        if ($certSettings->show_company_logo && $placement->company->logo) {
            $companyLogoPath = storage_path('app/public/' . $placement->company->logo);
            if (!file_exists($companyLogoPath)) {
                $companyLogoPath = null;
            }
        }

        if ($certSettings->show_school_logo && $placement->student->school && $placement->student->school->logo) {
            $schoolLogoPath = storage_path('app/public/' . $placement->student->school->logo);
            if (!file_exists($schoolLogoPath)) {
                $schoolLogoPath = null;
            }
        }

        return [
            'placement' => $placement,
            'student' => $placement->student,
            'company' => $placement->company,
            'school' => $placement->student->school,
            'supervisor' => $placement->supervisor,
            'mentor' => $mentor,
            'assessments' => $assessments,
            'mentorAssessment' => $mentorAssessment,
            'schoolAssessment' => $schoolAssessment,
            'certificateNumber' => $certificateNumber,
            'startDate' => $startDate->translatedFormat('d F Y'),
            'endDate' => $endDate->translatedFormat('d F Y'),
            'durationDays' => $durationDays,
            'durationWeeks' => $durationWeeks,
            'durationMonths' => $durationMonths,
            'issueDate' => Carbon::now()->translatedFormat('d F Y'),
            'issueCity' => $placement->company->city ?? 'Jakarta',
            'grade' => $grade,
            'predikat' => $predikat,
            'avgScore' => round($avgScore, 1),
            'scores' => $scores,
            // Certificate Settings
            'certSettings' => $certSettings,
            'companyLogoPath' => $companyLogoPath,
            'schoolLogoPath' => $schoolLogoPath,
            'primaryColor' => $certSettings->primary_color,
            'secondaryColor' => $certSettings->secondary_color,
        ];
    }

    protected function generateCertificateNumber(Placement $placement): string
    {
        $year = Carbon::now()->format('Y');
        $month = Carbon::now()->format('m');
        $sequence = str_pad($placement->id, 4, '0', STR_PAD_LEFT);

        return "{$sequence}/INT/PKL/{$month}/{$year}";
    }

    protected function calculateGrade(float $score): string
    {
        if ($score >= 90)
            return 'A';
        if ($score >= 85)
            return 'A-';
        if ($score >= 80)
            return 'B+';
        if ($score >= 75)
            return 'B';
        if ($score >= 70)
            return 'B-';
        if ($score >= 65)
            return 'C+';
        if ($score >= 60)
            return 'C';
        if ($score >= 55)
            return 'D';
        return 'E';
    }

    protected function calculatePredikat(float $score): string
    {
        if ($score >= 90)
            return 'SANGAT BAIK';
        if ($score >= 80)
            return 'BAIK';
        if ($score >= 70)
            return 'CUKUP';
        if ($score >= 60)
            return 'KURANG';
        return 'SANGAT KURANG';
    }
}
