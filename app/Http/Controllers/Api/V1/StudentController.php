<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\StudentResource;
use App\Http\Resources\Api\V1\PlacementResource;
use App\Http\Resources\Api\V1\AttendanceResource;
use App\Http\Resources\Api\V1\JournalResource;
use App\Http\Resources\Api\V1\AssessmentResource;
use App\Http\Resources\Api\V1\LeaveRequestResource;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\LeaveRequest;
use App\Http\Requests\Api\V1\CheckInRequest;
use App\Http\Requests\Api\V1\CheckOutRequest;
use App\Http\Requests\Api\V1\QrScanAttendanceRequest;
use App\Http\Requests\Api\V1\StoreJournalRequest;
use App\Http\Requests\Api\V1\UpdateJournalRequest;
use App\Http\Requests\Api\V1\StoreLeaveRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

/**
 * @tags Student
 */
class StudentController extends Controller
{
    /**
     * Get the student associated with the logged-in user
     */
    private function getStudent(Request $request): Student
    {
        return Student::where('user_id', $request->user()->id)
            ->with(['school', 'class', 'currentPlacement.company'])
            ->firstOrFail();
    }

    /**
     * Get student profile
     *
     * Get the authenticated student's profile information including school and class details.
     *
     * @response 200 {
     *   "success": true,
     *   "data": {"id": 1, "name": "Ahmad Fauzi", "nisn": "1234567890", "school": {}, "class": {}}
     * }
     */
    public function profile(Request $request): JsonResponse
    {
        $student = $this->getStudent($request);

        return response()->json([
            'success' => true,
            'data' => new StudentResource($student->load(['user', 'school', 'class'])),
        ]);
    }

    /**
     * Get current placement
     *
     * Get the student's current PKL placement details including company and supervisor information.
     *
     * @response 200 {
     *   "success": true,
     *   "data": {"id": 1, "company": {}, "supervisor": {}, "start_date": "2024-01-01"}
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Anda belum memiliki penempatan PKL aktif"
     * }
     */
    public function placement(Request $request): JsonResponse
    {
        $student = $this->getStudent($request);
        $placement = $student->currentPlacement;

        if (!$placement) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki penempatan PKL aktif',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new PlacementResource($placement->load(['company', 'supervisor.user', 'mentor'])),
        ]);
    }

    /**
     * Get attendance history
     *
     * Get paginated list of the student's attendance records with optional month/year filtering.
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
    public function attendances(Request $request): JsonResponse
    {
        $student = $this->getStudent($request);

        $attendances = Attendance::where('student_id', $student->id)
            ->when($request->month, function ($query, $month) {
                $query->whereMonth('date', $month);
            })
            ->when($request->year, function ($query, $year) {
                $query->whereYear('date', $year);
            })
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
     * Get today's attendance
     *
     * Get the student's attendance status for today, including check-in/check-out availability.
     *
     * @response 200 {
     *   "success": true,
     *   "data": null,
     *   "can_check_in": true,
     *   "can_check_out": false
     * }
     */
    public function todayAttendance(Request $request): JsonResponse
    {
        $student = $this->getStudent($request);

        $attendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        return response()->json([
            'success' => true,
            'data' => $attendance ? new AttendanceResource($attendance) : null,
            'can_check_in' => !$attendance || !$attendance->check_in,
            'can_check_out' => $attendance && $attendance->check_in && !$attendance->check_out,
        ]);
    }

    /**
     * Check in
     *
     * Record the student's check-in with GPS location and selfie photo.
     *
     * @bodyParam latitude number required GPS latitude coordinate. Example: -6.200000
     * @bodyParam longitude number required GPS longitude coordinate. Example: 106.816666
     * @bodyParam photo file required Selfie photo (max 5MB).
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Check-in berhasil",
     *   "data": {}
     * }
     * @response 400 {
     *   "success": false,
     *   "message": "Anda sudah melakukan check-in hari ini"
     * }
     */
    public function checkIn(CheckInRequest $request): JsonResponse
    {
        // Validation handled by FormRequest

        $student = $this->getStudent($request);
        $placement = $student->currentPlacement;

        if (!$placement) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki penempatan PKL aktif',
            ], 400);
        }

        // Check if already checked in today
        $existingAttendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        if ($existingAttendance && $existingAttendance->check_in) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan check-in hari ini',
            ], 400);
        }

        // Upload photo to S3
        $photoPath = $request->file('photo')->store('attendances/check-in', 's3');

        // Create or update attendance
        $attendance = $existingAttendance ?? new Attendance([
            'placement_id' => $placement->id,
            'student_id' => $student->id,
            'date' => today(),
        ]);

        $attendance->check_in = now();
        $attendance->check_in_latitude = $request->latitude;
        $attendance->check_in_longitude = $request->longitude;
        $attendance->check_in_photo = $photoPath;
        $attendance->status = 'present';

        // Check if within geofence
        if (!$attendance->isWithinGeofence()) {
            $attendance->notes = 'Check-in dilakukan di luar area perusahaan';
        }

        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Check-in berhasil',
            'data' => new AttendanceResource($attendance),
        ]);
    }

    /**
     * Check out
     *
     * Record the student's check-out with GPS location and selfie photo.
     *
     * @bodyParam latitude number required GPS latitude coordinate. Example: -6.200000
     * @bodyParam longitude number required GPS longitude coordinate. Example: 106.816666
     * @bodyParam photo file required Selfie photo (max 5MB).
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Check-out berhasil",
     *   "data": {}
     * }
     * @response 400 {
     *   "success": false,
     *   "message": "Anda belum melakukan check-in hari ini"
     * }
     */
    public function checkOut(CheckOutRequest $request): JsonResponse
    {
        // Validation handled by FormRequest

        $student = $this->getStudent($request);

        $attendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        if (!$attendance || !$attendance->check_in) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum melakukan check-in hari ini',
            ], 400);
        }

        if ($attendance->check_out) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan check-out hari ini',
            ], 400);
        }

        // Upload photo to S3
        $photoPath = $request->file('photo')->store('attendances/check-out', 's3');

        $attendance->check_out = now();
        $attendance->check_out_latitude = $request->latitude;
        $attendance->check_out_longitude = $request->longitude;
        $attendance->check_out_photo = $photoPath;
        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Check-out berhasil',
            'data' => new AttendanceResource($attendance),
        ]);
    }

    /**
     * QR scan attendance
     *
     * Record attendance by scanning company QR code. Automatically determines check-in or check-out based on current state.
     *
     * @bodyParam qr_token string required The QR code token from company attendance station. Example: base64encodedtoken
     * @bodyParam latitude number GPS latitude coordinate. Example: -6.200000
     * @bodyParam longitude number GPS longitude coordinate. Example: 106.816666
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Check-in berhasil",
     *   "action": "check-in",
     *   "data": {}
     * }
     * @response 400 {
     *   "success": false,
     *   "message": "QR Code tidak valid"
     * }
     */
    public function qrScanAttendance(QrScanAttendanceRequest $request): JsonResponse
    {
        // Validation handled by FormRequest

        // Decode QR token
        try {
            $data = json_decode(base64_decode($request->qr_token), true);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid',
            ], 400);
        }

        if (!$data || !isset($data['type']) || $data['type'] !== 'company_station') {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid',
            ], 400);
        }

        // Verify hash and date
        $expectedHash = hash('sha256', $data['company_id'] . $data['date'] . config('app.key'));
        if ($data['hash'] !== $expectedHash || $data['date'] !== now()->format('Y-m-d')) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code sudah kadaluarsa',
            ], 400);
        }

        $student = $this->getStudent($request);
        $placement = $student->currentPlacement;

        if (!$placement) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki penempatan PKL aktif',
            ], 400);
        }

        // Check if company matches
        if ($placement->company_id != $data['company_id']) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code bukan untuk perusahaan tempat PKL Anda',
            ], 400);
        }

        // Check if company uses QR mode
        if ($placement->company->attendance_mode !== 'qr_code') {
            return response()->json([
                'success' => false,
                'message' => 'Perusahaan tidak menggunakan mode absensi QR Code',
            ], 400);
        }

        // Check existing attendance
        $attendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        $action = null;

        if (!$attendance) {
            // Check-in
            $attendance = new Attendance([
                'placement_id' => $placement->id,
                'student_id' => $student->id,
                'date' => today(),
            ]);

            $attendance->check_in = now();
            $attendance->check_in_latitude = $request->latitude;
            $attendance->check_in_longitude = $request->longitude;
            $attendance->status = 'present';

            // Check if within geofence
            if ($request->latitude && $request->longitude && !$placement->company->isWithinGeofence($request->latitude, $request->longitude)) {
                $attendance->notes = 'Check-in dilakukan di luar area perusahaan';
            }

            $attendance->save();
            $action = 'check-in';
            $message = 'Check-in berhasil';
        } elseif (!$attendance->check_out) {
            // Check-out
            $attendance->check_out = now();
            $attendance->check_out_latitude = $request->latitude;
            $attendance->check_out_longitude = $request->longitude;
            $attendance->save();
            $action = 'check-out';
            $message = 'Check-out berhasil';
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah check-in dan check-out hari ini',
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'action' => $action,
            'data' => new AttendanceResource($attendance),
        ]);
    }

    /**
     * Get journals
     *
     * Get paginated list of the student's daily journals with optional status filtering.
     *
     * @queryParam status string Filter by status (draft, submitted, approved, rejected). Example: submitted
     *
     * @response 200 {
     *   "success": true,
     *   "data": [],
     *   "meta": {"current_page": 1, "last_page": 1, "total": 0}
     * }
     */
    public function journals(Request $request): JsonResponse
    {
        $student = $this->getStudent($request);

        $journals = Journal::where('student_id', $student->id)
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
     * Show journal
     *
     * Get a specific journal entry by ID.
     *
     * @response 200 {
     *   "success": true,
     *   "data": {"id": 1, "date": "2024-01-05", "activities": "..."}
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
    public function showJournal(Request $request, $id): JsonResponse
    {
        $student = $this->getStudent($request);

        $journal = Journal::where('student_id', $student->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new JournalResource($journal),
        ]);
    }

    /**
     * Create journal
     *
     * Create a new daily journal entry with activities and optional photos.
     *
     * @bodyParam date string required Journal date in Y-m-d format. Example: 2024-01-05
     * @bodyParam activities string required Description of daily activities. Example: Mempelajari Laravel Framework
     * @bodyParam learning_outcomes string Learning outcomes from the day. Example: Memahami konsep MVC
     * @bodyParam challenges string Challenges faced. Example: Debugging error pada controller
     * @bodyParam solutions string Solutions applied. Example: Membaca dokumentasi dan bertanya mentor
     * @bodyParam photos file[] Activity photos (max 5MB each).
     * @bodyParam status string Journal status: draft or submitted. Example: draft
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Jurnal berhasil disimpan",
     *   "data": {}
     * }
     */
    public function storeJournal(StoreJournalRequest $request): JsonResponse
    {
        // Validation handled by FormRequest

        $student = $this->getStudent($request);
        $placement = $student->currentPlacement;

        if (!$placement) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki penempatan PKL aktif',
            ], 400);
        }

        // Upload photos to S3
        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photoPaths[] = $photo->store('journals', 's3');
            }
        }

        $journal = Journal::create([
            'placement_id' => $placement->id,
            'student_id' => $student->id,
            'date' => $request->date,
            'activities' => $request->activities,
            'learning_outcomes' => $request->learning_outcomes,
            'challenges' => $request->challenges,
            'solutions' => $request->solutions,
            'photos' => $photoPaths,
            'status' => $request->status ?? 'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Jurnal berhasil disimpan',
            'data' => new JournalResource($journal),
        ], 201);
    }

    /**
     * Update journal
     *
     * Update an existing journal entry. Only draft or submitted journals can be updated.
     *
     * @bodyParam activities string Description of daily activities. Example: Mempelajari Laravel Framework
     * @bodyParam learning_outcomes string Learning outcomes from the day.
     * @bodyParam challenges string Challenges faced.
     * @bodyParam solutions string Solutions applied.
     * @bodyParam status string Journal status: draft or submitted. Example: submitted
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Jurnal berhasil diperbarui",
     *   "data": {}
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
    public function updateJournal(UpdateJournalRequest $request, $id): JsonResponse
    {
        $student = $this->getStudent($request);

        $journal = Journal::where('student_id', $student->id)
            ->where('status', '!=', 'approved')
            ->findOrFail($id);

        // Validation handled by FormRequest
        $journal->update($request->only([
            'activities',
            'learning_outcomes',
            'challenges',
            'solutions',
            'status'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Jurnal berhasil diperbarui',
            'data' => new JournalResource($journal),
        ]);
    }

    /**
     * Delete journal
     *
     * Delete a draft journal entry. Only journals with 'draft' status can be deleted.
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Jurnal berhasil dihapus"
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
    public function deleteJournal(Request $request, $id): JsonResponse
    {
        $student = $this->getStudent($request);

        $journal = Journal::where('student_id', $student->id)
            ->where('status', 'draft')
            ->findOrFail($id);

        $journal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jurnal berhasil dihapus',
        ]);
    }

    /**
     * Get assessments
     *
     * Get all assessments received by the student from teachers and mentors.
     *
     * @response 200 {
     *   "success": true,
     *   "data": []
     * }
     */
    public function assessments(Request $request): JsonResponse
    {
        $student = $this->getStudent($request);

        $assessments = $student->assessments()
            ->with('assessor')
            ->orderBy('assessment_date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => AssessmentResource::collection($assessments),
        ]);
    }

    /**
     * Get leave requests
     *
     * Get paginated list of the student's leave requests with approval status.
     *
     * @response 200 {
     *   "success": true,
     *   "data": [],
     *   "meta": {"current_page": 1, "last_page": 1, "total": 0}
     * }
     */
    public function leaveRequests(Request $request): JsonResponse
    {
        $student = $this->getStudent($request);

        $leaveRequests = LeaveRequest::where('student_id', $student->id)
            ->with('approver')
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
     * Create leave request
     *
     * Submit a new leave request for approval by the company.
     *
     * @bodyParam start_date string required Start date of leave in Y-m-d format. Example: 2024-01-10
     * @bodyParam end_date string required End date of leave in Y-m-d format. Example: 2024-01-12
     * @bodyParam type string required Leave type: sick, personal, family, or other. Example: sick
     * @bodyParam reason string required Reason for leave (max 500 chars). Example: Sakit demam
     * @bodyParam attachment file Supporting document (max 5MB).
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Pengajuan izin berhasil dikirim",
     *   "data": {}
     * }
     */
    public function storeLeaveRequest(StoreLeaveRequest $request): JsonResponse
    {
        // Validation handled by FormRequest

        $student = $this->getStudent($request);
        $placement = $student->currentPlacement;

        if (!$placement) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki penempatan PKL aktif',
            ], 400);
        }

        // Upload attachment to S3
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave-requests', 's3');
        }

        $leaveRequest = LeaveRequest::create([
            'student_id' => $student->id,
            'placement_id' => $placement->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'type' => $request->type,
            'reason' => $request->reason,
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan izin berhasil dikirim',
            'data' => new LeaveRequestResource($leaveRequest),
        ], 201);
    }

    /**
     * Delete leave request
     *
     * Cancel a pending leave request. Only pending requests can be deleted.
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Pengajuan izin berhasil dibatalkan"
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
    public function destroyLeaveRequest(Request $request, $id): JsonResponse
    {
        $student = $this->getStudent($request);

        $leaveRequest = LeaveRequest::where('student_id', $student->id)
            ->where('status', 'pending')
            ->findOrFail($id);

        $leaveRequest->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan izin berhasil dibatalkan',
        ]);
    }
}
