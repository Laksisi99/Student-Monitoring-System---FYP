<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNonAcademicProject;
use App\Imports\UsersImport;
use App\Models\Organization;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class ProjectsController extends Controller
{
    /*
    * Page Index
    */
    public function index()
    {
        $projects = DB::table('projects as p')
            ->leftJoin('organizations as o', function ($join) {
                $join->on('p.club_id', '=', 'o.id')
                    ->whereNull('o.deleted_at');
            })
            ->leftJoin('users as chairman', function ($join) {
                $join->on('p.chairman_id', '=', 'chairman.id')
                    ->whereNull('chairman.deleted_at');
            })
            ->leftJoin('users as vice_chairman', function ($join) {
                $join->on('p.vice_chairman_id', '=', 'vice_chairman.id')
                    ->whereNull('vice_chairman.deleted_at');
            })
            ->leftJoin('users as secretary', function ($join) {
                $join->on('p.secretary', '=', 'secretary.id')
                    ->whereNull('secretary.deleted_at');
            })
            ->whereNull('p.deleted_at')
            ->select(
                'p.*',
                'o.club_name',
                DB::raw('CONCAT(chairman.first_name, " ", chairman.last_name) AS chairman_name'),
                DB::raw('CONCAT(vice_chairman.first_name, " ", vice_chairman.last_name) AS vice_chairman_name'),
                DB::raw('CONCAT(secretary.first_name, " ", secretary.last_name) AS secretary_name')
            )
            ->get();
        return view('projects.index', compact('projects'));
    }
    /*
    * Create
    */
    public function create()
    {
        $clubs = Organization::all();
        $users = User::role('student')->get();
        return view('projects.create', compact('clubs', 'users'));
    }
    /*
    * Store
    */
    public function store(StoreNonAcademicProject $request)
    {
        try {
            $project = new Project();
            $project->project_name = $request->project_name;
            $project->club_id = $request->project_club;
            $project->chairman_id = $request->project_chairman;
            $project->vice_chairman_id = $request->project_vice_chairman;
            $project->secretary = $request->project_secretary;
            $project->remarks = $request->remarks;
            $project->save();

            $file = $request->file('users');
            $import = new UsersImport();
            $data = Excel::toArray($import, $file);
            $sheet_data = array_slice($data[0], 1);

            foreach ($sheet_data as $data) {
                $user = User::where('email', $data[0])->first();
                if ($user) {
                    $project_members = new ProjectMember();
                    $project_members->user_id = $user->id;
                    $project_members->project_id = $project->id;
                    $project_members->user_designation = $data[1];
                    $project_members->save();
                }
            }
            return redirect()->route('projects.index')->with('success', 'Project Created Successfully');
        } catch (\Exception $e) {
            Log::error("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return back()->with("error", "Created Failed");
        }
    }
    /*
    * Edit
    */
    public function edit()
    {
        //return view('projects.edit');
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
    public function view($id)
    {
        $project = DB::table('projects as p')
            ->leftJoin('organizations as o', function ($join) {
                $join->on('p.club_id', '=', 'o.id')
                    ->whereNull('o.deleted_at');
            })
            ->leftJoin('users as chairman', function ($join) {
                $join->on('p.chairman_id', '=', 'chairman.id')
                    ->whereNull('chairman.deleted_at');
            })
            ->leftJoin('users as vice_chairman', function ($join) {
                $join->on('p.vice_chairman_id', '=', 'vice_chairman.id')
                    ->whereNull('vice_chairman.deleted_at');
            })
            ->leftJoin('users as secretary', function ($join) {
                $join->on('p.secretary', '=', 'secretary.id')
                    ->whereNull('secretary.deleted_at');
            })
            ->whereNull('p.deleted_at')
            ->select(
                'p.*',
                'o.club_name',
                DB::raw('CONCAT(chairman.first_name, " ", chairman.last_name) AS chairman_name'),
                DB::raw('CONCAT(vice_chairman.first_name, " ", vice_chairman.last_name) AS vice_chairman_name'),
                DB::raw('CONCAT(secretary.first_name, " ", secretary.last_name) AS secretary_name')
            )
            ->where('p.id', $id)
            ->first();

            $project_members = ProjectMember::where('project_id', $id)->get();

            foreach($project_members as $project_member){
                $user = User::find($project_member->user_id);
                $project_member->member_name = $user->first_name.' '.$user->last_name;
                $project_member->member_email = $user->email;
            }

            Log::info($project_members);

        $modalContent = view('projects.view', compact('project', 'project_members'))->render();
        return response()->json(['modalContent' => $modalContent]);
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
    public function destroy($id)
    {
        try {
            $project = Project::findOrFail($id);
            $project->delete();
            ProjectMember::where('project_id', $id)->delete();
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
