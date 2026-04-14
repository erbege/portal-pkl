<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\TeacherResource;
use App\Http\Resources\Api\V1\StudentResource;
use App\Http\Resources\Api\V1\PlacementResource;
use App\Http\Resources\Api\V1\AttendanceResource;
use App\Http\Resources\Api\V1\JournalResource;
use App\Http\Resources\Api\V1\LeaveRequestResource;
use App\Http\Resources\Api\V1\AssessmentResource;
use App\Http\Resources\Api\V1\DispensationRequestResource;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Placement;
use App\Models\Journal;
use App\Models\LeaveRequest;
use App\Models\Assessment;
use App\Models\DispensationRequest;
use App\Http\Requests\Api\V1\ReviewJournalRequest;
use App\Http\Requests\Api\V1\StoreAssessmentRequest;
use App\Http\Requests\Api\V1\StoreDispensationRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * @tags Teacher
 */
class TeacherController extends Controller
{
    /**
     * Get the teacher associated with the logged-in user
     */
    private function getTeacher(Request $request): Teacher
    {
        return Teacher::where('user_id', $request->user()->id)
            ->with('school')
            ->firstOrFail();
    }

    /**
     * Get teacher profile
     *
     * Get the authenticated teacher's profile information including school details.
     *
     * @response 200 {
     *   "success": true,
     *   "data": {"id": 1, "name": "Budi Santoso", "nip": "1234567890", "school": {}}
     * }
     */
    public function profile(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        return response()->json([
            'success' => true,
            'data' => new TeacherResource($teacher->load(['user', 'school'])),
        ]);
    }

    /**
     * Get supervised students
     *
     * Get paginated list of students supervised by the teacher, with optional status filtering.
     *
     * @queryParam status string Filter by placement status (active, completed). Example: active
     *
     * @response 200 {
     *   "success": true,
     *   "data": [],
     *   "meta": {"current_page": 1, "last_page": 1, "total": 0}
     * }
     */
    public function students(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        $placements = Placement::where('supervisor_id', $teacher->id)
            ->with(['student.user', 'company'])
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
     * Get detailed information about a specific student's placement supervised by the teacher.
     *
     * @response 200 {
     *   "success": true,
     *   "data": {"id": 1, "student": {}, "company": {}, "mentor": {}}
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
    public function showStudent(Request $request, $id): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        $placement = Placement::where('supervisor_id', $teacher->id)
            ->where('student_id', $id)
            ->with(['student.user', 'company', 'mentor'])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => new PlacementResource($placement),
        ]);
    }

    /**
     * Get student attendances
     *
     * Get paginated attendance history for a specific student.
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
        $teacher = $this->getTeacher($request);

        // Verify teacher supervises this student
        $placement = Placement::where('supervisor_id', $teacher->id)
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
     * Get student journals
     *
     * Get paginated journals for a specific student.
     *
     * @queryParam status string Filter by status (draft, submitted, approved, rejected). Example: submitted
     *
     * @response 200 {
     *   "success": true,
     *   "data": [],
     *   "meta": {"current_page": 1, "last_page": 1, "total": 0}
     * }
     */
    public function studentJournals(Request $request, $id): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        // Verify teacher supervises this student
        $placement = Placement::where('supervisor_id', $teacher->id)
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
     * Review journal
     *
     * Review and provide feedback for a student's journal entry.
     *
     * @bodyParam status string required Review status: approved or rejected. Example: approved
     * @bodyParam feedback string Optional feedback/comment. Example: Jurnal sudah baik, lanjutkan.
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Jurnal berhasil direview",
     *   "data": {}
     * }
     */
    public function reviewJournal(ReviewJournalRequest $request, $id): JsonResponse
    {
        // Validation handled by FormRequest

        $teacher = $this->getTeacher($request);

        // Find journal and verify teacher is supervisor
        $journal = Journal::with('placement')
            ->whereHas('placement', function ($q) use ($teacher) {
                $q->where('supervisor_id', $teacher->id);
            })
            ->findOrFail($id);

        $journal->update([
            'status' => $request->status,
            'supervisor_feedback' => $request->feedback,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Jurnal berhasil direview',
            'data' => new JournalResource($journal),
        ]);
    }

    /**
     * Get leave requests
     *
     * Get paginated leave requests from supervised students (Read Only).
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
        $teacher = $this->getTeacher($request);

        $leaveRequests = LeaveRequest::whereHas('placement', function ($q) use ($teacher) {
            $q->where('supervisor_id', $teacher->id);
        })
            ->with(['student.user', 'placement.company', 'approver'])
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
     * Create assessment
     *
     * Create a performance assessment for a student (midterm or final).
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

        $teacher = $this->getTeacher($request);

        // Verify teacher supervises this student
        $placement = Placement::where('supervisor_id', $teacher->id)
            ->where('student_id', $request->student_id)
            ->where('status', 'active')
            ->firstOrFail();

        $assessment = Assessment::create([
            'placement_id' => $placement->id,
            'student_id' => $request->student_id,
            'assessor_id' => $request->user()->id,
            'assessor_type' => 'teacher',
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
     * Get dispensation requests
     *
     * Get paginated list of dispensation requests created by the school.
     *
     * @queryParam status string Filter by status. Example: pending
     *
     * @response 200 {
     *   "success": true,
     *   "data": [],
     *   "meta": {"current_page": 1, "last_page": 1, "total": 0}
     * }
     */
    public function dispensationRequests(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        $dispensations = DispensationRequest::where('school_id', $teacher->school_id)
            ->with(['students.user', 'company', 'creator', 'approver'])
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
     * Create dispensation request
     *
     * Create a new dispensation request for students to be sent to a company.
     *
     * @bodyParam company_id integer required Company ID. Example: 1
     * @bodyParam student_ids integer[] required Array of student IDs. Example: [1, 2]
     * @bodyParam start_date string required Start date. Example: 2024-01-20
     * @bodyParam end_date string required End date. Example: 2024-01-22
     * @bodyParam reason string required Reason for dispensation. Example: Kegiatan Sekolah
     * @bodyParam description string Optional detailed description.
     * @bodyParam attachment file Optional supporting document (max 5MB, PDF/Image).
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Pengajuan dispensasi berhasil dikirim ke perusahaan",
     *   "data": {}
     * }
     */
    public function storeDispensationRequest(StoreDispensationRequest $request): JsonResponse
    {
        // Validation handled by FormRequest

        $teacher = $this->getTeacher($request);

        // Upload attachment to S3
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('dispensations', 's3');
        }

        $dispensation = DispensationRequest::create([
            'school_id' => $teacher->school_id,
            'company_id' => $request->company_id,
            'created_by' => $request->user()->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'description' => $request->description,
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);

        // Attach students
        $dispensation->students()->attach($request->student_ids);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan dispensasi berhasil dikirim ke perusahaan',
            'data' => new DispensationRequestResource($dispensation->load(['students.user', 'company'])),
        ], 201);
    }

    /**
     * Get dispensation eligible students
     *
     * Get list of students eligible for dispensation at a specific company (must have active placement).
     *
     * @queryParam company_id integer required Company ID to filter students. Example: 1
     *
     * @response 200 {
     *   "success": true,
     *   "data": []
     * }
     */
    public function dispensationStudents(Request $request): JsonResponse
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
        ]);

        $teacher = $this->getTeacher($request);

        // Get students from this school with active placement at specified company
        $placements = Placement::where('company_id', $request->company_id)
            ->where('status', 'active')
            ->whereHas('student', function ($q) use ($teacher) {
                $q->where('school_id', $teacher->school_id);
            })
            ->with('student.user')
            ->get();

        return response()->json([
            'success' => true,
            'data' => PlacementResource::collection($placements),
        ]);
    }
    /**
     * Delete dispensation request
     *
     * Cancel a pending dispensation request. Only pending requests can be deleted.
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Pengajuan dispensasi berhasil dibatalkan"
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
    public function destroyDispensationRequest(Request $request, $id): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        $dispensation = DispensationRequest::where('school_id', $teacher->school_id)
            ->where('status', 'pending')
            ->findOrFail($id);

        // Detach students first
        $dispensation->students()->detach();

        $dispensation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan dispensasi berhasil dibatalkan',
        ]);
    }
}
