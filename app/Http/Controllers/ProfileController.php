<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Company;
use App\Models\Placement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $profileData = $this->getProfileData($user);

        return view('profile.edit', array_merge([
            'user' => $user,
        ], $profileData));
    }

    /**
     * Get role-specific profile data
     */
    protected function getProfileData($user): array
    {
        $data = [
            'student' => null,
            'teacher' => null,
            'company' => null,
            'placement' => null,
            'canPrintCard' => false,
        ];

        // Student data
        if ($user->hasRole('student')) {
            $student = Student::with(['user', 'school', 'class', 'currentPlacement.company'])
                ->where('user_id', $user->id)
                ->first();

            $data['student'] = $student;

            if ($student) {
                // Get active or completed placement
                $placement = Placement::with(['company', 'supervisor.user'])
                    ->where('student_id', $student->id)
                    ->whereIn('status', ['active', 'completed'])
                    ->latest()
                    ->first();

                $data['placement'] = $placement;

                // Can print card if accepted or active
                $data['canPrintCard'] = in_array($student->pkl_status, ['accepted', 'active']) && $placement;
            }
        }

        // Teacher data
        if ($user->hasRole(['teacher', 'school-admin'])) {
            $teacher = Teacher::with(['user', 'school'])
                ->where('user_id', $user->id)
                ->first();

            $data['teacher'] = $teacher;
        }

        // Company data
        if ($user->hasRole(['company-admin', 'company-mentor'])) {
            $company = Company::where('user_id', $user->id)->first();

            if (!$company) {
                // Check if mentor
                $company = Company::whereHas('placements', function ($q) use ($user) {
                    $q->where('company_mentor_id', $user->id);
                })->first();
            }

            $data['company'] = $company;
        }

        return $data;
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
