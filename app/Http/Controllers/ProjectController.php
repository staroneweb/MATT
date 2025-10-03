<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\Role;
use App\Models\User;
use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\RolePermission;

class ProjectController extends Controller{
    function Projects(Request $request){
        $clicked_menu = $request->input('clicked_menu');
        $clicked_submenu = $request->input('clicked_submenu');
        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];
        $query = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
        if ($clicked_submenu !== 'NULL') {
            $query->where('sub_menu_id', $clicked_submenu);
        }
        $permission = $query->first();
        if ($permission) {
            $can_add = $permission->can_add;
            $can_edit = $permission->can_edit;
            $can_delete = $permission->can_delete;
            $can_view = $permission->can_view;
        } else {
            $can_add = $can_edit = $can_delete = $can_view = false;
        }
        //$query = Project::with('client'); // last commented //
        $query = Project::with('client','creator', 'updater');
        if ($request->has('project_search_data')) {
            $search = $request->project_search_data;
            $query->where('project_name', 'like', '%' . $search . '%')->orWhere('project_desc', 'like', '%' . $search . '%')->orWhere('project_start_date', 'like', '%' . $search . '%')->orWhere('project_end_date', 'like', '%' . $search . '%')->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->project_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->project_search_data . '%');
            })->orWhereHas('client', function($q) use ($search) {
                    $q->where('client_name', 'like', '%' . $search . '%');
            });
        }
        // This part handles both the search and non-search cases
        $projects = $query->paginate(10);
        $totalProjects = $projects->total();
        if ($request->ajax()) {
            $projects->getCollection()->transform(function ($project) {
                $project->encrypted_id = Crypt::encrypt($project->project_id);
                return $project;
            });
            return response()->json([
                'projects' => $projects,
                'totalProjects' => $totalProjects,
                'pagination' => (string) $projects->appends(['project_search_data' => $request->project_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.projects.projects', compact('projects', 'totalProjects'));
    }
    function AddProject(Request $request){
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'client_id' => 'required',
                'project_name' => 'required'
            ],[
                'client_id.required' => 'Selection of client is required.',
                'project_name.required' => 'The Project Name is required.',
                //'menu_route.*.required' => 'The menu route is required.',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $project = new Project();
            $project->client_id = $request->client_id;
            $project->project_name = $request->project_name;
            $project->project_desc = $request->project_description; 
            $project->project_status = $request->has('project_status') && $request->project_status === 'on' ? 1 : 0;
            $project->project_start_date = $request->project_start_date;
            $project->project_end_date = $request->project_end_date;
            $project->created_on = now();
            $project->created_by = Auth::id();
            $project->save();
            // Redirect with a success message
            return redirect()->route('project.projects')->with('success', 'Project added successfully!');
        }
        $activeClients = Client::where('client_status', 1)->get();
        return view('admin.projects.addProjects',  compact('activeClients'));
    }
    function EditProject($project_id,Request $request){
        try {
            $decryptedId = Crypt::decrypt($project_id);  
            $projectEdit = Project::findOrFail($decryptedId);

            //$projectEdit = Project::findOrFail($project_id);
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'client_id' => 'required',
                    'project_name' => 'required'
                ],[
                    'client_id.required' => 'Selection of client is required.',
                    'project_name.required' => 'The Project Name is required.',
                    //'menu_route.*.required' => 'The menu route is required.',
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }

                $projectEdit->client_id = $request->client_id;
                $projectEdit->project_name = $request->project_name;
                $projectEdit->project_desc = $request->project_description;
                $projectEdit->project_status = $request->has('project_status') && $request->project_status === 'on' ? 1 : 0;
                $projectEdit->project_start_date = $request->project_start_date;
                $projectEdit->project_end_date = $request->project_end_date;
                $projectEdit->updated_on = now();
                $projectEdit->updated_by = Auth::id();
                $projectEdit->save();
                return redirect()->route('project.projects')->with('info', 'Project updated successfully!');
            }
            $activeClients = Client::where('client_status', 1)->get();
            return view('admin.projects.editProjects', compact('projectEdit','activeClients'));
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('project.projects')->with('error', 'Invalid Project ID');
        }
    }
    function ViewProject($project_id){
        //$projectView = Project::with(['client'])->findOrFail($project_id);
        $decryptedId = Crypt::decrypt($project_id);
        $projectView = Project::with(['client','creator', 'updater'])->findOrFail($decryptedId);
        //$projectView = Project::with(['client','creator', 'updater'])->findOrFail($project_id);
        return view('admin.projects.viewProject', compact('projectView'));
    }    
    function DeleteProject(Request $request){
        $ids = $request->input('project_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $project = Project::find($decryptedId);
                if ($project) {
                    $project->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('project.projects')->with('danger', 'Failed to delete some project(s) due to invalid data.');
            }
        } 
        return redirect()->route('project.projects')->with('danger', 'Selected project(s) deleted successfully.');
    }
    function ViewProjectAssign($user_id,$role_id){
        $user_id = Crypt::decrypt($user_id);  
        $role_id = Crypt::decrypt($role_id); 
        $userProjects = ProjectAssignment::where('project_assignment.user_id', $user_id)
        ->join('users', 'users.user_id', '=', 'project_assignment.user_id')
        ->join('roles', 'roles.role_id', '=', 'project_assignment.role_id')
        ->join('projects', 'projects.project_id', '=', 'project_assignment.project_id')
        ->join('project_modules', 'project_modules.project_module_id', '=', 'project_assignment.project_module_id')
        ->join('users as creator', 'creator.user_id', '=', 'project_assignment.created_by')
        ->select(
            'project_assignment.project_assignment_id',
            'project_assignment.project_id',
            'project_assignment.project_module_id',
            'project_assignment.role_id',
            'project_assignment.notification_seen',
            'project_assignment.notification_seen_on',
            'project_assignment.created_on as cretated_dt_tm',
            'users.name as user_name',
            'creator.name as created_by',
            'roles.role_name',
            'projects.project_name',
            'project_modules.module_name'
        )->get();

        $groupedProjects = $userProjects->groupBy('project_id');
        $getRoleName = Role::where('role_id', $role_id)->get();   
        $getUserName = User::where('user_id', $user_id)->get();
        return view('common_views.projects.viewProjAssignments', compact('userProjects','groupedProjects','getRoleName','getUserName'));
    }
}
