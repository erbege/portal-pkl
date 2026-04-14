<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\School;
use App\Models\Company;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Base validation rules
        $rules = [
            'registration_type' => ['required', 'string', 'in:school,company'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        // Add conditional validation based on registration type
        if ($request->registration_type === 'school') {
            $rules['school_name'] = ['required', 'string', 'max:255'];
            $rules['npsn'] = ['required', 'string', 'size:8', 'unique:schools,npsn'];
        } elseif ($request->registration_type === 'company') {
            $rules['company_name'] = ['required', 'string', 'max:255'];
            $rules['business_field'] = ['required', 'string', 'max:255'];
        }

        $request->validate($rules, [
            'school_name.required' => 'Nama sekolah wajib diisi.',
            'npsn.required' => 'NPSN wajib diisi.',
            'npsn.size' => 'NPSN harus terdiri dari 8 digit.',
            'npsn.unique' => 'NPSN ini sudah terdaftar.',
            'company_name.required' => 'Nama perusahaan wajib diisi.',
            'business_field.required' => 'Bidang usaha wajib diisi.',
        ]);

        $user = DB::transaction(function () use ($request) {
            // Create the user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Handle registration based on type
            if ($request->registration_type === 'school') {
                // Create school record
                $school = School::create([
                    'name' => $request->school_name,
                    'npsn' => $request->npsn,
                    'email' => $request->email,
                    'is_active' => true,
                ]);

                // Assign school-admin role and link to school
                $user->assignRole('school-admin');
                $user->school_id = $school->id;
                $user->save();

            } elseif ($request->registration_type === 'company') {
                // Create company record
                $company = Company::create([
                    'user_id' => $user->id,
                    'name' => $request->company_name,
                    'business_field' => $request->business_field,
                    'email' => $request->email,
                    'status' => 'pending',
                    'is_verified' => false,
                    'pkl_quota' => 10, // Default quota
                    'geofence_radius' => 100, // Default radius in meters
                ]);

                // Assign company-admin role and link to company
                $user->assignRole('company-admin');
                $user->company_id = $company->id;
                $user->save();
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
