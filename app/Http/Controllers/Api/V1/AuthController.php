<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\UserResource;
use App\Http\Resources\Api\V1\StudentResource;
use App\Http\Resources\Api\V1\TeacherResource;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * @tags Authentication
 */
class AuthController extends Controller
{
    /**
     * Login user and create token
     *
     * Authenticate a user with email and password. Returns a Bearer token for API access.
     * This endpoint is public and does not require authentication.
     *
     * @unauthenticated
     *
     * @bodyParam email string required The user's email address. Example: siswa@pkl.test
     * @bodyParam password string required The user's password. Example: password
     * @bodyParam device_name string The device name for token identification. Example: mobile-app
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Login berhasil",
     *   "data": {
     *     "user": {"id": 1, "name": "Ahmad Fauzi", "email": "siswa@pkl.test"},
     *     "role": "student",
     *     "role_data": {},
     *     "token": "1|abc123..."
     *   }
     * }
     * @response 422 {
     *   "message": "The given data was invalid.",
     *   "errors": {"email": ["Kredensial yang diberikan salah."]}
     * }
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'nullable|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Kredensial yang diberikan salah.'],
            ]);
        }

        // Determine user role and get related data
        $role = $this->getUserRole($user);
        $roleData = $this->getRoleData($user, $role);

        // Create token with abilities based on role
        $token = $user->createToken(
            $request->device_name ?? 'mobile-app',
            [$role]
        )->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'user' => new UserResource($user),
                'role' => $role,
                'role_data' => $roleData,
                'token' => $token,
            ],
        ]);
    }

    /**
     * Logout user
     *
     * Revoke the current access token and logout the user.
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Logout berhasil"
     * }
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil',
        ]);
    }

    /**
     * Get current user
     *
     * Get the currently authenticated user's profile with role information.
     *
     * @response 200 {
     *   "success": true,
     *   "data": {
     *     "user": {"id": 1, "name": "Ahmad Fauzi", "email": "siswa@pkl.test"},
     *     "role": "student",
     *     "role_data": {}
     *   }
     * }
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $role = $this->getUserRole($user);
        $roleData = $this->getRoleData($user, $role);

        return response()->json([
            'success' => true,
            'data' => [
                'user' => new UserResource($user),
                'role' => $role,
                'role_data' => $roleData,
            ],
        ]);
    }

    /**
     * Update user profile
     *
     * Update the authenticated user's profile information including name, phone, and avatar.
     *
     * @bodyParam name string The user's full name. Example: Ahmad Fauzi
     * @bodyParam phone string The user's phone number. Example: 08123456789
     * @bodyParam avatar file The user's avatar image (max 2MB).
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Profil berhasil diperbarui",
     *   "data": {"id": 1, "name": "Ahmad Fauzi", "email": "siswa@pkl.test"}
     * }
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|nullable|string|max:20',
            'avatar' => 'sometimes|nullable|image|max:2048',
        ]);

        if ($request->has('name')) {
            $user->name = $request->name;
        }

        if ($request->has('phone')) {
            $user->phone = $request->phone;
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 's3');
            $user->avatar = $path;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => new UserResource($user),
        ]);
    }

    /**
     * Update FCM token
     *
     * Update the Firebase Cloud Messaging token for push notifications.
     *
     * @bodyParam fcm_token string required The FCM device token. Example: fMI...xyz
     *
     * @response 200 {
     *   "success": true,
     *   "message": "FCM token berhasil diperbarui"
     * }
     */
    public function updateFcmToken(Request $request): JsonResponse
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user = $request->user();
        $user->fcm_token = $request->fcm_token;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'FCM token berhasil diperbarui',
        ]);
    }

    /**
     * Forgot password
     *
     * Send a password reset link to the user's email address.
     * This endpoint is public and does not require authentication.
     *
     * @unauthenticated
     *
     * @bodyParam email string required The user's registered email address. Example: siswa@pkl.test
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Link reset password telah dikirim ke email Anda"
     * }
     * @response 422 {
     *   "message": "The given data was invalid.",
     *   "errors": {"email": ["The selected email is invalid."]}
     * }
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Trigger password reset email
        \Illuminate\Support\Facades\Password::sendResetLink(
            $request->only('email')
        );

        return response()->json([
            'success' => true,
            'message' => 'Link reset password telah dikirim ke email Anda',
        ]);
    }

    /**
     * Get pending sync data
     *
     * Get data that needs to be synced for offline support. Returns updated records since last sync.
     *
     * @queryParam last_sync string The ISO8601 timestamp of the last sync. Example: 2024-01-01T00:00:00Z
     *
     * @response 200 {
     *   "success": true,
     *   "data": {
     *     "placement": {},
     *     "attendances": [],
     *     "journals": []
     *   },
     *   "synced_at": "2024-01-05T12:00:00+00:00"
     * }
     */
    public function getPendingSync(Request $request): JsonResponse
    {
        $user = $request->user();
        $lastSync = $request->query('last_sync');
        $role = $this->getUserRole($user);

        $data = [];

        // Get updated data since last sync based on role
        if ($role === 'student') {
            $student = Student::where('user_id', $user->id)->first();
            if ($student) {
                $query = $lastSync ? ['updated_at', '>', $lastSync] : [];

                $data['placement'] = $student->currentPlacement;
                $data['attendances'] = $student->attendances()
                    ->when($lastSync, fn($q) => $q->where('updated_at', '>', $lastSync))
                    ->get();
                $data['journals'] = $student->journals()
                    ->when($lastSync, fn($q) => $q->where('updated_at', '>', $lastSync))
                    ->get();
            }
        }

        return response()->json([
            'success' => true,
            'data' => $data,
            'synced_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * Upload sync data
     *
     * Upload offline data to be synced with the server.
     *
     * @bodyParam type string required The type of data to sync. Must be 'attendance' or 'journal'. Example: attendance
     * @bodyParam data array required The data to be synced.
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Data berhasil disinkronkan"
     * }
     */
    public function uploadSyncData(Request $request): JsonResponse
    {
        $request->validate([
            'type' => 'required|in:attendance,journal',
            'data' => 'required|array',
        ]);

        // Process offline data upload
        // This would handle attendance and journal entries created offline

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disinkronkan',
        ]);
    }

    /**
     * Get user's primary role
     */
    private function getUserRole(User $user): string
    {
        if ($user->hasRole('student')) {
            return 'student';
        } elseif ($user->hasRole('teacher')) {
            return 'teacher';
        } elseif ($user->hasRole('company-mentor') || $user->hasRole('company-admin')) {
            return 'mentor';
        } elseif ($user->hasRole('school-admin')) {
            return 'school-admin';
        }

        return 'user';
    }

    /**
     * Get role-specific data
     */
    private function getRoleData(User $user, string $role): ?array
    {
        switch ($role) {
            case 'student':
                $student = Student::with(['school', 'class', 'currentPlacement.company'])
                    ->where('user_id', $user->id)->first();
                return $student ? (new StudentResource($student))->toArray(request()) : null;

            case 'teacher':
                $teacher = Teacher::with('school')
                    ->where('user_id', $user->id)->first();
                return $teacher ? (new TeacherResource($teacher))->toArray(request()) : null;

            case 'mentor':
                return [
                    'company_id' => $user->company_id,
                    'company' => $user->company,
                ];

            default:
                return null;
        }
    }
}
