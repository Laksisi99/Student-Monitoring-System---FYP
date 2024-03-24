<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CoursesController extends Controller
{
    /*
    * Page Index
    */
    public function index()
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        $courses = Course::select([
            'courses.id',
            'courses.name',
            'courses.code',
            'courses.type',
            'courses.syllabus',
            'courses.credit',
            'courses.number_of_assessment',
            DB::raw('CONCAT(owner.initials," ",owner.first_name," ",owner.last_name) AS owner_name'),
            DB::raw('CONCAT(assistant.initials," ",assistant.first_name," ",assistant.last_name) AS assistant_name')
        ])
            ->leftJoin('users as owner', function ($join) {
                $join->on('courses.owner_id', '=', 'owner.id')
                    ->whereNull('owner.deleted_at');
            })
            ->leftJoin('users as assistant', function ($join) {
                $join->on('courses.assistant_id', '=', 'assistant.id')
                    ->whereNull('assistant.deleted_at');
            })
            ->whereNull('courses.deleted_at')
            ->get();

        return view('courses.index', compact('courses'));
    }
    /*
    * Create
    */
    public function create()
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        $syllabus = Course::SYLLABUS;
        $course_types = Course::COURSE_TYPE;

        $lectures = User::role('lecturer')->get();
        $academic_staff = User::role('academic_staff')->get();
        return view('courses.create', compact('course_types', 'lectures', 'syllabus', 'academic_staff'));
    }
    /*
    * Store
    */
    public function store(StoreCourseRequest $request)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        try {
            $course = new Course();
            $course->name = $request->courses_name;
            $course->code = $request->courses_code;
            $course->type = $request->course_type;
            $course->syllabus = $request->syllabus;
            $course->credit = $request->course_credit;
            $course->number_of_assessment = $request->number_of_assessment;
            $course->owner_id = $request->course_owner;
            $course->assistant_id = $request->course_assistant;
            $course->created_by = auth()->user()->id;
            $course->updated_by = auth()->user()->id;
            $course->save();
            return redirect()->route('courses.index')->with("success", "Create Successfully");
        } catch (\Exception $e) {
            Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return back()->with("error", "Create failed");
        }
    }
    /*
    * Edit
    */
    public function edit(Request $request, $id)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        $course = Course::find($id);
        $course_types = Course::COURSE_TYPE;
        $syllabus = Course::SYLLABUS;
        $lectures = User::role('lecturer')->get();
        $academic_staff = User::role('academic_staff')->get();
        $modalContent = view('courses.edit', compact('course', 'course_types', 'lectures', 'syllabus', 'academic_staff'))->render();
        return response()->json(['modalContent' => $modalContent]);
    }
    /*
    * Update
    */
    public function update(Request $request, $id)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        try {
            $course = Course::find($id);
            $course->name = $request->courses_name;
            $course->code = $request->courses_code;
            $course->type = $request->course_type;
            $course->syllabus = $request->syllabus;
            $course->credit = $request->course_credit;
            $course->number_of_assessment = $request->number_of_assessment;
            $course->owner_id = $request->course_owner;
            $course->assistant_id = $request->course_assistant;
            $course->updated_by = auth()->user()->id;
            $course->save();
            return redirect()->route('courses.index')->with("success", "Updated Successfully");
        } catch (\Exception $e) {
            Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return back()->with("error", "Update failed");
        }

    }
    /*
    * View
    */
    public function view()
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
    public function destroy(Request $request, $id)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        try {
            $courses = Course::findOrFail($id);
            $courses->delete();
            return response()->json([
                'success' => true,
                'message' => 'Deleted Successfully.'
            ]);
        } catch (\Exception $e) {
            Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Delete Failed!'
            ], 500);
        }
    }
}
