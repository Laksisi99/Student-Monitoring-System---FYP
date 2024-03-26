<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssessmentResultRequest;
use App\Imports\AssessmentResultImport;
use App\Models\Assessment;
use App\Models\AssessmentResult;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class AssessmentController extends Controller
{
    /*
    * Page Index
    */
    public function index()
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        $assessments = Assessment::select([
            'assessments.id',
            'courses.name AS course_name',
            'courses.code AS course_code',
            'assessments.assessment_type',
            'assessments.semester',
            'assessments.status',
            'assessments.batch_code'
        ])
            ->leftJoin('courses', function ($join) {
                $join->on('assessments.course_id', '=', 'courses.id')
                    ->whereNull('courses.deleted_at');
            })
            ->get();

        return view('assessments.index', compact('assessments'));
    }
    /*
    * Create
    */
    public function create()
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        $batches = User::select('batch_code')
            ->WhereNotNull('batch_code')
            ->groupBy('batch_code')
            ->get();
        $assessment_type = Assessment::ASSESSMENT_TYPE;

        $courses = Course::all();
        return view('assessments.create', compact('courses', 'batches', 'assessment_type'));
    }
    /*
    * Store
    */
    public function store(Request $request)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        try {
            $assessment = new Assessment();
            $assessment->course_id = $request->input('course_name');
            $assessment->batch_code = $request->input('batch_code');
            $assessment->assessment_type = $request->input('assessment_type');
            $assessment->semester = $request->input('semester');
            $assessment->status = "pending";
            $assessment->created_by = auth()->user()->id;
            $assessment->updated_by = auth()->user()->id;
            $assessment->save();

            $users = User::where('batch_code',  $request->input('batch_code'))->get();

            foreach ($users as $user) {
                $assessment_result = new AssessmentResult();
                $assessment_result->assessment_id = $assessment->id;
                $assessment_result->user_id = $user->id;
                $assessment_result->save();
            }
            return redirect()->route('assessments.index')->with("success", "Assessment Successfully");
        } catch (\Exception $e) {
            Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return back()->with("error", "Created failed");
        }
    }
    /*
    * Store Results
    */
    public function resultStore(AssessmentResultRequest $request, $id)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        try {
            $file = $request->file('result');
            $import = new AssessmentResultImport();
            $data = Excel::toArray($import, $file);
            $sheet_data = array_slice($data[0], 1);

            foreach ($sheet_data as $data) {
                if ($user = User::where('email', $data[0])->first()) {
                    $assessmentResult = AssessmentResult::where('assessment_id', $id)
                        ->where('user_id', $user->id)
                        ->first();
                    if ($assessmentResult) {
                        $assessmentResult->result = $data[1];
                        $assessmentResult->save();
                    }
                }
            }
            $assessment = Assessment::findOrFail($id);
            $assessment->status = 'finalized';
            $assessment->save();

            return back()->with("success", "Upload Successfully");
        } catch (\Exception $e) {
            Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return back()->with("error", "Upload failed");
        }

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
    * View
    */
    public function view(Request $request, $id)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        $assessment = Assessment::select([
            'assessments.id',
            'courses.name AS course_name',
            'courses.code AS course_code',
            'assessments.assessment_type',
            'assessments.status',
            'assessments.batch_code'
        ])
            ->leftJoin('courses', function ($join) {
                $join->on('assessments.course_id', '=', 'courses.id')
                    ->whereNull('courses.deleted_at');
            })
            ->where('assessments.id', $id)
            ->first();

        $assessment_results = AssessmentResult::select([
            'users.avatar',
            'users.register_number',
            DB::raw('CONCAT(users.initials," ",users.first_name," ",users.last_name) AS user_name'),
            'users.batch_code',
            'users.email as user_email',
            'assessments_results.result'
        ])
            ->leftJoin('users', function ($join) {
                $join->on('assessments_results.user_id', '=', 'users.id')
                    ->whereNull('users.deleted_at');
            })
            ->leftJoin('assessments', function ($join) {
                $join->on('assessments_results.assessment_id', '=', 'assessments.id')
                    ->whereNull('assessments.deleted_at');
            })
            ->where('assessments.id', $id)
            ->get();

        return view('assessments.view', compact('assessment', 'assessment_results'));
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
            $assessment = Assessment::findOrFail($id);
            $assessment->delete();
            AssessmentResult::where('assessment_id', $id)->delete();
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
