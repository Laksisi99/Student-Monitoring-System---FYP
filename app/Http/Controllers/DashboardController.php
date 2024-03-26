<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserChangePasswordRequest;
use App\Http\Requests\UserChnagePasswordRequest;
use App\Models\Course;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /*
    * Page Index
    */
    public function index()
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('users.view', ['id' => auth()->user()->id, 'type' => 'student']);
        } elseif (auth()->user()->hasRole('lecturer')) {
            return redirect()->route('users.view', ['id' => auth()->user()->id, 'type' => 'lecturer']);
        }

        $admin_count = User::role('admin')->count();
        $student_count = User::role('student')->count();
        $staff_count = User::role(['academic_staff', 'non_academic_staff'])->count();
        $lecturer_count = User::role('lecturer')->count();

        return view('dashboard', compact('admin_count', 'student_count', 'staff_count', 'lecturer_count'));
    }

    public function getCourseCounts()
    {
        $courseCounts = Course::select('syllabus', DB::raw('count(*) as total'))
            ->groupBy('syllabus')
            ->pluck('total', 'syllabus');

        return response()->json($courseCounts);
    }

    public function getOrganizationTypesCount(Request $request)
    {
        $typesCount = Organization::query()
            ->select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get();

        return response()->json($typesCount);
    }
    /*
    * Password Change
    */
    public function passwordChange(Request $request)
    {
        $user = Auth::user();
        return view('profile.change_password', compact('user'));
    }
    /*
    * Password Update
    */
    public function passwordUpdate(UserChangePasswordRequest  $request)
    {
        try {
            $user = Auth::user();
            $user->password = Hash::make($request->password);
            $user->is_initial_login = false;
            $user->save();

            return redirect()->route('dashboard')->with('success', 'Password updated successfully.');
        } catch (\Exception $e) {
            Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while updating the password.');
        }
    }
    /*
    * Create
    */
    public function create()
    {
    }
    /*
    * Store
    */
    public function store()
    {
    }
    /*
    * Edit
    */
    public function edit()
    {
    }
    /*
    * Update
    */
    public function update()
    {
    }
    /*
    * Delete
    */
    public function delete()
    {
    }
    /*
    * Destroy
    */
    public function destroy()
    {
    }
}
