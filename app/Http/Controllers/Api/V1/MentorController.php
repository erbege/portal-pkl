<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\UserResource;
use App\Http\Resources\Api\V1\CompanyResource;
use App\Http\Resources\Api\V1\StudentResource;
use App\Http\Resources\Api\V1\PlacementResource;
use App\Http\Resources\Api\V1\AttendanceResource;
use App\Http\Resources\Api\V1\JournalResource;
use App\Http\Resources\Api\V1\AssessmentResource;
use App\Http\Resources\Api\V1\LeaveRequestResource;
use App\Http\Resources\Api\V1\DispensationRequestResource;
use App\Models\Company;
use App\Models\Placement;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\Assessment;
use App\Models\LeaveRequest;
use App\Models\DispensationRequest;
use App\Http\Requests\Api\V1\VerifyAttendanceRequest;
use App\Http\Requests\Api\V1\FeedbackJournalRequest;
use App\Http\Requests\Api\V1\StoreAssessmentRequest;
use App\Http\Requests\Api\V1\UpdateAssessmentRequest;
use App\Http\Requests\Api\V1\ProcessLeaveRequest;
use App\Http\Requests\Api\V1\ProcessDispensationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @tags Mentor
 */
class MentorController extends Controller
{
    /**
     * Get the company associated with the logged-in user
     */
    private function getCompany(Request $request): Company
    {
        $user = $request->user();

        if ($user->company_id) {
            return Company::findOrFail($user->company_id);
        }

        return Company::where('user_id', $user->id)->firstOrFail();
    }

    /**
     * Get mentor profile
     *
     * Get the authenticated mentor's profile information.
     *
     * @response 200 {
     *   "success": true,
     *   "data": {"id": 1, "name": "Budi Mentor", "company_id": 1}
     * }
     */
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => new UserResource($user),
        ]);
    }

    /**
     * Get company details
     *
     * Get the company details associated with the mentor.
     *
     * @response 200 {
     *   "success": true,
     *   "data": {"id": 1, "name": "PT. Teknologi Maju", "address": "Jl. Sudirman No. 1"}
     * }
     */
    public function company(Request $request): JsonResponse
    {
        $company = $this->getCompany($request);

        return response()->json([
            'success' => true,
            'data' => new CompanyResource($company),
        ]);
    }

    /**
     * Get students at this company
     *
     * Get paginated list of students currently placed at the mentor's company.
     *
     * @queryParam status string Filter by placement status. Example: active
     *
     * @response 200 {
     *   "success": true,
     *   "data": [],
     *   "meta": {"current_page": 1, "last_page": 1, "total": 0}
     * }
     */
    public function students(Request $request): JsonResponse
    {
        $company = $this->getCompany($request);

        $placements = Placement::where('company_id', $company->id)
            ->with(['student.user', 'supervisor.user'])
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
            ->orderBy('start_date', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => PlacementResource::collection($placements),
            'meta' => [
                'current_page' => $placements->currentPage(),
                'last_page' => $placements->lastPage(),
                'total' => $placements->total(),
            ],
        ]);
    }

    /**
     * Get single student details
     *
     * Get details of a specific student placed at the company.
     *
     * @response 200 {
     *   "success": true,
     *   "data": {"id": 1, "student": {}, "supervisor": {}, "mentor": {}}
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
    public function showStudent(Request $request, $id): JsonResponse
    {
        $company = $this->getCompany($request);

        $placement = Placement::where('company_id', $company->id)
            ->where('student_id', $id)
            ->with(['student.user', 'supervisor.user', 'mentor'])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => new PlacementResource($placement),
        ]);
    }

    /**
     * Get student attendances
     *
     * Get paginated attendance history for a specific student at the company.
     *
     * @queryParam month integer Filter by month (1-12). Example: 1
     * @queryParam year integer Filter by year. Example: 2024
     *
     * @response 200 {
     *   "success": true,
     *   "data": [],
     *   "meta": {"current_page": 1, "last_page": 1, "total": 0}
     * }
     */
    public function studentAttendances(Request $request, $id): JsonResponse
    {
        $company = $this->getCompany($request);

        $placement = Placement::where('company_id', $company->id)
            ->where('student_id', $id)
            ->firstOrFail();

        $attendances = $placement->attendances()
            ->when($request->month, fn($q, $month) => $q->whereMonth('date', $month))
            ->when($request->year, fn($q, $year) => $q->whereYear('date', $year))
            ->orderBy('date', 'desc')
            ->paginate(30);

        return response()->json([
            'success' => true,
            'data' => AttendanceResource::collection($attendances),
            'meta' => [
                'current_page' => $attendances->currentPage(),
                'last_page' => $attendances->lastPage(),
                'total' => $attendances->total(),
            ],
        ]);
    }

    /**
     * Verify attendance
     *
     * Verify a student's attendance record.
     *
     * @bodyParam is_verified boolean required Verification status (true/false). Example: true
     * @bodyParam notes string Optional notes. Example: OK
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Absensi berhasil diverifikasi",
     *   "data": {}
     * }
     */
    public function verifyAttendance(VerifyAttendanceRequest $request, $id): JsonResponse
    {
        // Validation handled by FormRequest

        $company = $this->getCompany($request);

        $attendance = Attendance::whereHas('placement', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })
            ->findOrFail($id);

        $attendance->update([
            'is_verified' => $request->is_verified,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'notes' => $request->notes ?? $attendance->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil diverifikasi',
            'data' => new AttendanceResource($attendance),
        ]);
    }

    /**
     * Generate QR code
     *
     * Generate a QR code token for students to scan for attendance. Valid for the current day.
     *
     * @response 200 {
     *   "success": true,
     *   "data": {
     *     "qr_token": "base64token...",
     *     "company_name": "PT. Teknologi Maju",
     *     "date": "2024-01-05",
     *     "expires_at": "2024-01-05T23:59:59+07:00"
     *   }
     * }
     * @response 400 {
     *   "success": false,
     *   "message": "Perusahaan tidak menggunakan mode absensi QR Code. Ubah di pengaturan perusahaan."
     * }
     */
    public function generateAttendanceQr(Request $request): JsonResponse
    {
        $company = $this->getCompany($request);

        // Check if company uses QR mode
        if ($company->attendance_mode !== 'qr_code') {
            return response()->json([
                'success' => false,
                'message' => 'Perusahaan tidak menggunakan mode absensi QR Code. Ubah di pengaturan perusahaan.',
            ], 400);
        }

        // Generate QR token
        $token = base64_encode(json_encode([
            'company_id' => $company->id,
            'date' => now()->format('Y-m-d'),
            'type' => 'company_station',
            'hash' => hash('sha256', $company->id . now()->format('Y-m-d') . config('app.key')),
        ]));

        return response()->json([
            'success' => true,
            'data' => [
                'qr_token' => $token,
                'company_name' => $company->name,
                'date' => now()->format('Y-m-d'),
                'expires_at' => now()->endOfDay()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Get student journals
     *
     * Get paginated journals for a specific student.
     *
     * @queryParam status string Filter by status. Example: submitted
     *
     * @response 200 {
     *   "success": true,
     *   "data": [],
     *   "meta": {"current_page": 1, "last_page": 1, "total": 0}
     * }
     */
    public function studentJournals(Request $request, $id): JsonResponse
    {
        $company = $this->getCompany($request);

        $placement = Placement::where('company_id', $company->id)
            ->where('student_id', $id)
            ->firstOrFail();

        $journals = $placement->journals()
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
            ->orderBy('date', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => JournalResource::collection($journals),
            'meta' => [
                'current_page' => $journals->currentPage(),
                'last_page' => $journals->lastPage(),
                'total' => $journals->total(),
            ],
        ]);
    }

    /**
     * Give journal feedback
     *
     * Provide feedback on a student's journal entry.
     *
     * @bodyParam feedback string required Feedback content (max 1000 chars). Example: Bagus sekali
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Feedback berhasil diberikan",
     *   "data": {}
     * }
     */
    public function feedbackJournal(FeedbackJournalRequest $request, $id): JsonResponse
    {
        // Validation handled by FormRequest

        $company = $this->getCompany($request);

        $journal = Journal::whereHas('placement', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })
            ->findOrFail($id);

        $journal->update([
            'mentor_feedback' => $request->feedback,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Feedback berhasil diberikan',
            'data' => new JournalResource($journal),
        ]);
    }

    /**
     * Get student assessments
     *
     * Get all assessments for a specific student.
     *
     * @response 200 {
     *   "success": true,
     *   "data": []
     * }
     */
    public function studentAssessments(Request $request, $id): JsonResponse
    {
        $company = $this->getCompany($request);

        $placement = Placement::where('company_id', $company->id)
            ->where('student_id', $id)
            ->firstOrFail();

        $assessments = $placement->assessments()
            ->with('assessor')
            ->orderBy('assessment_date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => AssessmentResource::collection($assessments),
        ]);
    }

    /**
     * Create assessment
     *
     * Create a performance assessment for a student as a mentor.
     *
     * @bodyParam student_id integer required Student ID. Example: 1
     * @bodyParam assessment_type string required Type: midterm or final. Example: midterm
     * @bodyParam discipline_score number required Score 0-100. Example: 85
     * @bodyParam responsibility_score number required Score 0-100. Example: 80
     * @bodyParam cooperation_score number required Score 0-100. Example: 90
     * @bodyParam initiative_score number required Score 0-100. Example: 85
     * @bodyParam attendance_score number required Score 0-100. Example: 100
     * @bodyParam technical_skill_score number required Score 0-100. Example: 75
     * @bodyParam communication_score number required Score 0-100. Example: 80
     * @bodyParam problem_solving_score number required Score 0-100. Example: 80
     * @bodyParam work_quality_score number required Score 0-100. Example: 85
     * @bodyParam work_speed_score number required Score 0-100. Example: 80
     * @bodyParam knowledge_score number required Score 0-100. Example: 80
     * @bodyParam application_score number required Score 0-100. Example: 85
     * @bodyParam strengths string Optional strengths.
     * @bodyParam weaknesses string Optional weaknesses.
     * @bodyParam recommendations string Optional recommendations.
     * @bodyParam comments string Optional comments.
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Penilaian berhasil disimpan",
     *   "data": {}
     * }
     */
    public function storeAssessment(StoreAssessmentRequest $request): JsonResponse
    {
        // Validation handled by FormRequest

        $company = $this->getCompany($request);

        $placement = Placement::where('company_id', $company->id)
            ->where('student_id', $request->student_id)
            ->where('status', 'active')
            ->firstOrFail();

        $assessment = Assessment::create([
            'placement_id' => $placement->id,
            'student_id' => $request->student_id,
            'assessor_id' => $request->user()->id,
            'assessor_type' => 'mentor',
            'assessment_type' => $request->assessment_type,
            'assessment_date' => now(),
            'discipline_score' => $request->discipline_score,
            'responsibility_score' => $request->responsibility_score,
            'cooperation_score' => $request->cooperation_score,
            'initiative_score' => $request->initiative_score,
            'attendance_score' => $request->attendance_score,
            'technical_skill_score' => $request->technical_skill_score,
            'communication_score' => $request->communication_score,
            'problem_solving_score' => $request->problem_solving_score,
            'work_quality_score' => $request->work_quality_score,
            'work_speed_score' => $request->work_speed_score,
            'knowledge_score' => $request->knowledge_score,
            'application_score' => $request->application_score,
            'strengths' => $request->strengths,
            'weaknesses' => $request->weaknesses,
            'recommendations' => $request->recommendations,
            'comments' => $request->comments,
            'status' => 'completed',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Penilaian berhasil disimpan',
            'data' => new AssessmentResource($assessment),
        ], 201);
    }

    /**
     * Update assessment
     *
     * Update an existing assessment.
     *
     * @bodyParam discipline_score number Optional Score 0-100.
     * @bodyParam responsibility_score number Optional Score 0-100.
     * @bodyParam cooperation_score number Optional Score 0-100.
     * @bodyParam initiative_score number Optional Score 0-100.
     * @bodyParam attendance_score number Optional Score 0-100.
     * @bodyParam technical_skill_score number Optional Score 0-100.
     * @bodyParam communication_score number Optional Score 0-100.
     * @bodyParam problem_solving_score number Optional Score 0-100.
     * @bodyParam work_quality_score number Optional Score 0-100.
     * @bodyParam work_speed_score number Optional Score 0-100.
     * @bodyParam knowledge_score number Optional Score 0-100.
     * @bodyParam application_score number Optional Score 0-100.
     * @bodyParam strengths string Optional strengths.
     * @bodyParam weaknesses string Optional weaknesses.
     * @bodyParam recommendations string Optional recommendations.
     * @bodyParam comments string Optional comments.
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Penilaian berhasil diperbarui",
     *   "data": {}
     * }
     */
    public function updateAssessment(UpdateAssessmentRequest $request, $id): JsonResponse
    {
        // Validation handled by FormRequest

        $company = $this->getCompany($request);

        $assessment = Assessment::where('assessor_id', $request->user()->id)
            ->whereHas('placement', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
            ->findOrFail($id);

        $assessment->update($request->only([
            'discipline_score',
            'responsibility_score',
            'cooperation_score',
            'initiative_score',
            'attendance_score',
            'technical_skill_score',
            'communication_score',
            'problem_solving_score',
            'work_quality_score',
            'work_speed_score',
            'knowledge_score',
            'application_score',
            'strengths',
            'weaknesses',
            'recommendations',
            'comments',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Penilaian berhasil diperbarui',
            'data' => new AssessmentResource($assessment),
        ]);
    }

    /**
     * Get leave requests
     *
     * Get paginated leave requests from students at the company.
     *
     * @queryParam status string Filter by status (pending, approved, rejected). Example: pending
     *
     * @response 200 {
     *   "success": true,
     *   "data": [],
     *   "meta": {"current_page": 1, "last_page": 1, "total": 0}
     * }
     */
    public function leaveRequests(Request $request): JsonResponse
    {
        $company = $this->getCompany($request);

        $leaveRequests = LeaveRequest::whereHas('placement', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })
            ->with(['student.user', 'placement.supervisor.user', 'approver'])
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => LeaveRequestResource::collection($leaveRequests),
            'meta' => [
                'current_page' => $leaveRequests->currentPage(),
                'last_page' => $leaveRequests->lastPage(),
                'total' => $leaveRequests->total(),
            ],
        ]);
    }

    /**
     * Process leave request
     *
     * Approve or reject a student's leave request.
     *
     * @bodyParam status string required Status: approved or rejected. Example: approved
     * @bodyParam rejection_reason string Required if rejected. Reason for rejection.
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Pengajuan izin disetujui",
     *   "data": {}
     * }
     */
    public function processLeaveRequest(ProcessLeaveRequest $request, $id): JsonResponse
    {
        // Validation handled by FormRequest

        $company = $this->getCompany($request);

        $leaveRequest = LeaveRequest::whereHas('placement', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })
            ->where('status', 'pending')
            ->findOrFail($id);

        $leaveRequest->update([
            'status' => $request->status,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return response()->json([
            'success' => true,
            'message' => $request->status === 'approved'
                ? 'Pengajuan izin disetujui'
                : 'Pengajuan izin ditolak',
            'data' => new LeaveRequestResource($leaveRequest),
        ]);
    }

    /**
     * Get dispensation requests
     *
     * Get paginated dispensation requests sent to this company.
     *
     * @queryParam status string Filter by status (pending, approved, rejected). Example: pending
     *
     * @response 200 {
     *   "success": true,
     *   "data": [],
     *   "meta": {"current_page": 1, "last_page": 1, "total": 0}
     * }
     */
    public function dispensationRequests(Request $request): JsonResponse
    {
        $company = $this->getCompany($request);

        $dispensations = DispensationRequest::where('company_id', $company->id)
            ->with(['students.user', 'school', 'creator', 'approver'])
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => DispensationRequestResource::collection($dispensations),
            'meta' => [
                'current_page' => $dispensations->currentPage(),
                'last_page' => $dispensations->lastPage(),
                'total' => $dispensations->total(),
            ],
        ]);
    }

    /**
     * Process dispensation request
     *
     * Approve or reject a dispensation request from a school.
     *
     * @bodyParam status string required Status: approved or rejected. Example: approved
     * @bodyParam rejection_reason string Required if rejected. Reason for rejection.
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Pengajuan dispensasi disetujui",
     *   "data": {}
     * }
     */
    public function processDispensationRequest(ProcessDispensationRequest $request, $id): JsonResponse
    {
        // Validation handled by FormRequest

        $company = $this->getCompany($request);

        $dispensation = DispensationRequest::where('company_id', $company->id)
            ->where('status', 'pending')
            ->findOrFail($id);

        $dispensation->update([
            'status' => $request->status,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return response()->json([
            'success' => true,
            'message' => $request->status === 'approved'
                ? 'Pengajuan dispensasi disetujui'
                : 'Pengajuan dispensasi ditolak',
            'data' => new DispensationRequestResource($dispensation->load(['students.user', 'school'])),
        ]);
    }
}
