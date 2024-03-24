<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsersStoreRequest;
use App\Http\Requests\UsersUpdateRequest;
use App\Imports\UsersImport;
use App\Jobs\SendResetUserPassword;
use App\Jobs\SendUserInitialEmail;
use App\Mail\SendInitialEmail;
use App\Mail\SendResetUserPasswordMail;
use App\Models\AssessmentResult;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use Phpml\Classification\KNearestNeighbors;
use Phpml\Classification\Linear\LogisticRegression;
use Phpml\CrossValidation\StratifiedRandomSplit;
use Phpml\Dataset\CsvDataset;
use Phpml\Classification\SVC;
use Phpml\SupportVectorMachine\Kernel;

class UsersController extends Controller
{
    /*
    * Page Index
    */
    public function index(Request $request, $type)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        if ($type == 'students') {
            $users = User::role('student')->get();
        } elseif ($type == 'lectures') {
            $users = User::role('lecturer')->get();
        } elseif ($type == 'academic_staff') {
            $users = User::role('academic_staff')->get();
        } elseif ($type == 'non_academic_staff') {
            $users = User::role('non_academic_staff')->get();
        } elseif ($type == 'admins') {
            $users = User::role('admin')->get();
        }

        return view('users.index', compact('type', 'users'));
    }
    /*
    * Create
    */
    public function create(Request $request, $type)
    {
        return view('users.create', compact('type'));
    }
    /*
    * Store
    */
    public function store(UsersStoreRequest $request, $type)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        try {
            //dd($request);
            $file = $request->file('users');

            $import = new UsersImport();

            $data = Excel::toArray($import, $file);
            $sheet_data = array_slice($data[0], 1);

            foreach ($sheet_data as $data) {

                $user = new User();
                $password = time() . uniqid();
                $user->email = $data[0];
                $user->register_number = $data[1];
                $user->prefix = $data[2];
                $user->initials = $data[3];
                $user->first_name = $data[4];
                $user->last_name = $data[5];
                $user->phone_number = $data[6];
                $user->nic = $data[7];
                $user->address = $data[8];
                $user->batch_code = $data[9];
                $user->is_initial_login = true;
                $user->password = $password;
                $user->created_by = auth()->user()->id;
                $user->updated_by = auth()->user()->id;
                $user->save();

                dispatch(new SendUserInitialEmail($user, $password));

                if ($type == 'students') {
                    $user->assignRole('student');
                } elseif ($type == 'lectures') {
                    $user->assignRole('lecturer');
                } elseif ($type == 'academic_staff') {
                    $user->assignRole('academic_staff');
                } elseif ($type == 'non_academic_staff') {
                    $user->assignRole('non_academic_staff');
                } elseif ($type == 'admins') {
                    $user->assignRole('admin');
                }
            }

            return back()->with("success", "Upload Successfully");
        } catch (\Exception $e) {
            Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return back()->with("error", "Upload failed");
        }
    }
    /*
    * View
    */
    public function view(Request $request, $type, $id)
    {
        $user = User::find($id);

        $projects = DB::table('project_members as pm')
            ->where('pm.user_id',  $id)
            ->whereNull('pm.deleted_at')
            ->leftJoin('projects as p', function ($join) {
                $join->on('pm.project_id', '=', 'p.id')
                    ->whereNull('p.deleted_at');
            })
            ->leftJoin('organizations as o', function ($join) {
                $join->on('p.club_id', '=', 'o.id')
                    ->whereNull('o.deleted_at');
            })
            ->groupBy('p.id', 'p.project_name', 'o.club_name', 'o.organization_name')
            ->select('p.id', 'p.project_name', 'o.club_name', 'o.organization_name')
            ->get();

        if ($user->hasRole('lecturer')) {
            $courses = Course::where('owner_id', $id)->get();
            return view('users.view', compact('type', 'user', 'courses'));
        } else {
            $results = AssessmentResult::select([
                'courses.id as course_id',
                'courses.code as course_code',
                'courses.code as course_code',
                'courses.number_of_assessment',
                'courses.name as course_name',
                'courses.syllabus as course_syllabus',
                DB::raw('COUNT(CASE WHEN assessments.assessment_type = "assessments" THEN 1 END) AS count_assessments'),
                DB::raw(
                    'SUM(CASE
                                WHEN assessments.assessment_type = "assessments" THEN 0.25 * assessments_results.result
                                WHEN assessments.assessment_type = "mid_exam" THEN 0.25 * assessments_results.result
                                WHEN assessments.assessment_type = "end_exam" THEN 0.5 * assessments_results.result
                                ELSE assessments_results.result
                            END) AS course_result'
                ),
                'assessments.semester'
            ])
                ->leftJoin('assessments', function ($join) {
                    $join->on('assessments_results.assessment_id', '=', 'assessments.id')
                        ->whereNull('assessments.deleted_at');
                })
                ->leftJoin('courses', function ($join) {
                    $join->on('assessments.course_id', '=', 'courses.id')
                        ->whereNull('courses.deleted_at');
                })
                ->where('assessments_results.user_id', $id)
                ->groupBy('courses.id', 'courses.code', 'courses.name', 'courses.number_of_assessment', 'courses.syllabus', 'assessments.semester')
                ->get();

            if ($results->count() > 0) {

                $courseTypes = ['software_engineering', 'cyber_security', 'data_science', 'cloud_computing'];
                $degreePredictions = [];


                foreach ($courseTypes as $type) {
                    $degreePredictions[$type] = 0;
                }

                foreach ($results as $result) {

                    if ($result->course_result > 100) {
                        $result->course_result = 100;
                    }

                    $totalAssessments = $result->number_of_assessment;

                    $completedAssessments = $result->count_assessments;

                    $completionPercentage = ($completedAssessments / $totalAssessments) * 100;

                    $userResult = intval($result->course_result);

                    $completed_percentage = $completionPercentage;
                    $result_value = $userResult;

                    // Load your dataset
                    $results_dataset = new CsvDataset(public_path('data/results_dataset.csv'), 2, true);

                    // Extract samples and labels from the dataset
                    $samples = $results_dataset->getSamples();
                    $labels = $results_dataset->getTargets();

                    // Initialize the KNeighbors classifier
                    // The parameter is 'k', the number of neighbors to consider. Adjust this number based on your dataset and needs
                    $classifier = new KNearestNeighbors($k = 3);

                    // Train the classifier with your dataset
                    $classifier->train($samples, $labels);

                    // Make a prediction for a new data point
                    $result->prediction_label = $classifier->predict([$completed_percentage, $result_value]);

                    $result->prediction_label =  AssessmentResult::predictionLabel($result->prediction_label);

                    $grade_info = AssessmentResult::calculateGrade($result->course_result);
                    $result->course_result = $grade_info['grade'];
                    $result->grade_points = $grade_info['grade_points'] ?: 0;

                    $course_type = $result->course_syllabus;
                    $grade_points = $result->grade_points;

                    $threshold = 3.5;

                    if ($grade_points >= $threshold) {
                        $degreePredictions[$course_type]++;
                    }
                }

                $totalCourses = count($results);
                foreach ($courseTypes as $type) {
                    // Calculate the percentage
                    $percentage = ($degreePredictions[$type] / $totalCourses) * 100;
                    $formattedPercentage = number_format($percentage, 2);
                    $degreePredictions[$type] = $formattedPercentage;
                }

                // Use LogisticRegression instead of SVC

                $degree_dataset = new CsvDataset(public_path('data/degree_dataset.csv'), 4, true);

                $samples = $degree_dataset->getSamples();
                $labels = $degree_dataset->getTargets();

                $classifier = new LogisticRegression();

                // Train the classifier with the dataset
                $classifier->train($samples, $labels);

                // Your loop for assigning percentages to each field of study remains the same
                foreach ($degreePredictions as $type => $percentage) {
                    if ($type == 'software_engineering') {
                        $software_engineering = $percentage;
                    } elseif ($type == 'cyber_security') {
                        $cyber_security = $percentage;
                    } elseif ($type == 'data_science') {
                        $data_science = $percentage;
                    } elseif ($type == 'cloud_computing') {
                        $cloud_computing = $percentage;
                    }
                }

                // Make a prediction using the logistic regression classifier
                $degree_prediction = $classifier->predict([$software_engineering, $cyber_security, $data_science, $cloud_computing]);


                $semesters = DB::table('assessments as a')
                ->leftJoin('assessments_results as ar', function ($join) {
                    $join->on('a.id', '=', 'ar.assessment_id')
                        ->whereNull('ar.deleted_at');
                })
                ->where('ar.user_id', $id)
                ->whereNull('a.deleted_at')
                ->groupBy('a.semester')
                ->pluck('a.semester');
                $final_result=[];
                foreach ($semesters as $semester) {
                    $final_result[$semester] = $results->filter(function ($result) use ($semester) {
                        return $result->semester == $semester;
                    });
                }

                $gradeCounts = [
                    'A+' => 0,
                    'A' => 0,
                    'A-' => 0,
                    'B+' => 0,
                    'B' => 0,
                    'B-' => 0,
                    'C+' => 0,
                    'C' => 0,
                    'C-' => 0,
                    'D+' => 0,
                    'D' => 0,
                    'E' => 0,
                    'Invalid' => 0,
                ];

                foreach ($semesters as $semester) {
                    foreach ($final_result[$semester] as $result) {
                        $grade = $result->course_result;
                        $gradeCounts[$grade]++;
                    }
                }

                $semester_results_dataset = new CsvDataset(public_path('data/semester_results_dataset.csv'), 13, true);
                $samples = $semester_results_dataset->getSamples();
                $labels = $semester_results_dataset->getTargets();


                // The number of neighbors needs to be determined based on your dataset and goals. For this example, let's assume 5 neighbors.
                $neighbors = 5;
                $classifier = new KNearestNeighbors($neighbors);

                $classifier->train($samples, $labels);

                $semester_prediction = $classifier->predict([
                    $result->semester, // Assuming you're including the semester as a feature
                    $gradeCounts['A+'], $gradeCounts['A'], $gradeCounts['A-'],
                    $gradeCounts['B+'], $gradeCounts['B'], $gradeCounts['B-'],
                    $gradeCounts['C+'], $gradeCounts['C'], $gradeCounts['C-'],
                    $gradeCounts['D+'], $gradeCounts['D'],
                    $gradeCounts['Invalid']
                ]);

                // Convert the prediction to a label as before
                $semester_prediction =  AssessmentResult::predictionLabel($semester_prediction);


                return view('users.view', compact('type', 'user', 'results', 'degreePredictions', 'degree_prediction', 'projects', 'semesters', 'final_result', 'semester_prediction'));
            }

            return view('users.view', compact('type', 'user', 'projects'));
        }
    }

    public function getCourseStudents(Request $request, $type, $id)
    {
        $students = DB::table('assessments as a')
            ->select('u.id', DB::raw('CONCAT(u.first_name, " ", u.last_name) AS user_name'), 'u.email', 'a.course_id')
            ->leftJoin('assessments_results as ar', function ($join) {
                $join->on('a.id', '=', 'ar.assessment_id')
                    ->whereNull('ar.deleted_at');
            })
            ->leftJoin('users as u', function ($join) {
                $join->on('u.id', '=', 'ar.user_id')
                    ->whereNull('u.deleted_at');
            })
            ->where('a.course_id', $id)
            ->groupBy('u.id', 'user_name', 'u.email', 'a.course_id')
            ->get();


        $modalContent = view('users.course_students', compact('type', 'students'))->render();
        return response()->json(['modalContent' => $modalContent]);
    }
    /*
    * Results View
    */
    public function resultView(Request $request, $type, $id, $course_id)
    {
        $results = AssessmentResult::select([
            'courses.id as course_id',
            'courses.code as course_code',
            'courses.name as course_name',
            'assessments.assessment_type',
            'assessments.semester',
        ])
            ->addSelect(DB::raw('SUM(assessments_results.result) as course_result'))
            ->leftJoin('assessments', function ($join) {
                $join->on('assessments_results.assessment_id', '=', 'assessments.id')
                    ->whereNull('assessments.deleted_at');
            })
            ->leftJoin('courses', function ($join) {
                $join->on('assessments.course_id', '=', 'courses.id')
                    ->whereNull('courses.deleted_at');
            })
            ->where('assessments_results.user_id', $id)
            ->where('assessments.course_id', $course_id)
            ->groupBy('assessments.id', 'courses.id', 'courses.code', 'courses.name', 'assessments.assessment_type', 'assessments.semester')
            ->get();


        foreach ($results as $result) {
            $grade_info = AssessmentResult::calculateGrade($result->course_result);
            $result->marks = $result->course_result;
            $result->course_result = $grade_info['grade'];
            $result->grade_points = $grade_info['grade_points'];
        }

        $gradeCounts = [
            'A+' => 0,
            'A' => 0,
            'A-' => 0,
            'B+' => 0,
            'B' => 0,
            'B-' => 0,
            'C+' => 0,
            'C' => 0,
            'C-' => 0,
            'D+' => 0,
            'D' => 0,
            'E' => 0,
            'Invalid' => 0,
        ];


        $semester_count = 1;
        foreach ($results as $result) {
            if ($result->semester > 1) {
                $semester_count++;
            }
            $grade = $result->course_result;

            $gradeCounts[$grade]++;
        }

        $semester_results_dataset = new CsvDataset(public_path('data/semester_results_dataset.csv'), 13, true);

        $samples = $semester_results_dataset->getSamples();
        $labels = $semester_results_dataset->getTargets();

        $classifier = new SVC(Kernel::LINEAR);
        $classifier->train($samples, $labels);

        $semester_prediction = $classifier->predict([$semester_count, $gradeCounts['A+'], $gradeCounts['A'], $gradeCounts['A-'], $gradeCounts['B+'], $gradeCounts['B'], $gradeCounts['B-'], $gradeCounts['C+'], $gradeCounts['C'], $gradeCounts['C-'], $gradeCounts['D+'], $gradeCounts['D'], $gradeCounts['E'], $gradeCounts['Invalid']]);

        $semester_prediction =  AssessmentResult::predictionLabel($semester_prediction);


        /* $gradeCounts = [
            'A+' => 0,
            'A' => 0,
            'A-' => 0,
            'B+' => 0,
            'B' => 0,
            'B-' => 0,
            'C+' => 0,
            'C' => 0,
            'C-' => 0,
            'D+' => 0,
            'D' => 0,
            'E' => 0,
            'Invalid' => 0,
        ];

        // Assume $results is an array of objects with semester and course_result properties
        $semester_count = 1;
        foreach ($results as $result) {
            if ($result->semester > 1) {
                $semester_count++;
            }
            $grade = $result->course_result;
            $gradeCounts[$grade]++;
        }

        // Load the dataset for training the model
        $semester_results_dataset = new CsvDataset(public_path('data/semester_results_dataset.csv'), 13, true);
        $samples = $semester_results_dataset->getSamples();
        $labels = $semester_results_dataset->getTargets();

        // Use LogisticRegression for the classifier
        $classifier = new LogisticRegression();

        // Train the classifier with the samples and labels from the dataset
        $classifier->train($samples, $labels);

        // Prepare the array of inputs for prediction
        $inputFeatures = array_merge([$semester_count], array_values($gradeCounts));

        // Make a prediction using the trained logistic regression model
        $semester_prediction = $classifier->predict($inputFeatures);

        // Convert the prediction to a readable label if necessary
        $semester_prediction_label = AssessmentResult::predictionLabel($semester_prediction); */

        $course_detail = Course::find($course_id);

        $modalContent = view('users.show_result', compact('results', 'course_detail', 'semester_prediction'))->render();
        return response()->json(['modalContent' => $modalContent]);
    }
    /*
    * Edit
    */
    public function edit(Request $request, $type, $id)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        $user = User::find($id);
        $prefix = User::PREFIX;
        $modalContent = view('users.edit', compact('user', 'prefix', 'type'))->render();
        return response()->json(['modalContent' => $modalContent]);
    }
    /*
    * Update
    */
    public function update(UsersUpdateRequest $request, $type, $id)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        try {
            $user = User::find($id);
            $user->email = $request->input('email');
            $user->register_number = $request->input('register_number');
            $user->prefix = $request->input('prefix');
            $user->initials = $request->input('initials');
            $user->first_name = $request->input('first_name');
            $user->last_name = $request->input('last_name');
            $user->phone_number = $request->input('mobile_number');
            $user->nic = $request->input('identity_no');
            $user->address = $request->input('address');
            $user->batch_code = $request->input('batch_code');
            $user->created_by = auth()->user()->id;
            $user->updated_by = auth()->user()->id;
            $user->save();

            return back()->with("success", "Updated Successfully");
        } catch (\Exception $e) {
            Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return back()->with("error", "Update failed");
        }
    }
    /*
    * Delete
    */
    public function delete(Request $request, $type, $id)
    {
    }
    /*
    * Destroy
    */
    public function destroy(Request $request, $type, $id)
    {
        if (auth()->user()->hasRole('student')) {
            return redirect()->route('errors.access_denied');
        }
        try {
            $user = User::findOrFail($id);
            $user->delete();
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
    /*
    * Send Initial User Store
    */
    public static function sendUserInitialEmail($user, $password)
    {
        $user->password2 = $password;
        Mail::to($user->email)->send(new SendInitialEmail($user));
    }

    /*
    * Send Reset Password
    */
    public static function sendResetPassword($user, $password)
    {
        $user->password2 = $password;
        Mail::to($user->email)->send(new SendResetUserPasswordMail($user));
    }

    /*
    * Reset Password
    */
    public function resetPassword(Request $request, $type, $id)
    {
        if ($request->reset) {
            $user = User::find($id);
            $password = time() . uniqid();
            $user->password = $password;
            $user->is_initial_login = true;
            $user->save();

            dispatch(new SendResetUserPassword($user, $password));

            return back()->with("success", "Password Reset Successfully");
        }
    }
}
