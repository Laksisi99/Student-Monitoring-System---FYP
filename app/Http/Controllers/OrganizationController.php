<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrganizationStoreRequest;
use App\Models\Organization;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrganizationController extends Controller
{
    /*
    * Page Index
    */
    public function index()
    {
        $organizations = DB::table('organizations as o')
            ->leftJoin('users as u', function ($join) {
                $join->on('o.staff_id', '=', 'u.id')
                    ->whereNull('u.deleted_at');
            })
            ->whereNull('o.deleted_at')
            ->select('o.*', DB::raw('CONCAT(u.first_name, " ", u.last_name) AS staff_name'))
            ->get();

        return view('organization.index', compact('organizations'));
    }
    /*
    * Create
    */
    public function create()
    {
        $staff = User::role('non_academic_staff')->get();
        return view('organization.create', compact('staff'));
    }
    /*
    * Store
    */
    public function store(OrganizationStoreRequest $request)
    {
        try {
            $organization = new Organization();
            $organization->club_name = $request->input('club_name');
            $organization->organization_name = $request->input('organization_name');
            $organization->organization_code = $request->input('organization_code');
            $organization->type = $request->input('organization_type');
            $organization->staff_id = $request->input('non_academic_staff');
            $organization->save();
            return redirect()->route('organization.index')->with('success', 'Organization created successfully');
        } catch (\Exception $e) {
            Log::error("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return back()->with("error", "Failed to create organization");
        }
    }
    /*
    * Edit
    */
    public function edit($id)
    {
        $organization = DB::table('organizations as o')
        ->leftJoin('users as u', function ($join) {
            $join->on('o.staff_id', '=', 'u.id')
                ->whereNull('u.deleted_at');
        })
        ->whereNull('o.deleted_at')
        ->select('o.*', DB::raw('CONCAT(u.first_name, " ", u.last_name) AS staff_name'))
        ->where('o.id', $id)
        ->first();

        $staff = User::role('non_academic_staff')->get();

        $modalContent = view('organization.edit', compact('organization', 'staff'))->render();
        return response()->json(['modalContent' => $modalContent]);
    }
    /*
    * Update
    */
    public function update(Request $request, $id)
    {
        try {
            $organization = Organization::find($id);
            $organization->club_name = $request->input('club_name');
            $organization->organization_name = $request->input('organization_name');
            $organization->organization_code = $request->input('organization_code');
            $organization->type = $request->input('organization_type');
            $organization->staff_id = $request->input('non_academic_staff');
            $organization->save();
            return redirect()->route('organization.index')->with('success', 'Organization Updated successfully');
        } catch (\Exception $e) {
            Log::error("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());
            return back()->with("error", "Failed to Updated");
        }
    }
    /*
    * View
    */
    public function view($id)
    {
        $organization = DB::table('organizations as o')
        ->leftJoin('users as u', function ($join) {
            $join->on('o.staff_id', '=', 'u.id')
                ->whereNull('u.deleted_at');
        })
        ->whereNull('o.deleted_at')
        ->select('o.*', DB::raw('CONCAT(u.first_name, " ", u.last_name) AS staff_name'))
        ->where('o.id', $id)
        ->first();

        $projects = Project::where('club_id', $id)->get();
        $modalContent = view('organization.view', compact('organization', 'projects'))->render();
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
    public function destroy(Request $request, $id)
    {
        try {
            $organization = Organization::findOrFail($id);
            $organization->delete();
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
