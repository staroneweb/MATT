<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\Project;
use App\Models\ProjectModule;
use App\Models\ProjectAssignment;
use App\Models\Role;
use App\Models\User;
use App\Models\RolePermission;

class ProjectAssignmentController extends Controller{
    function ListAssignedProject(Request $request){
        $clicked_menu = $request->input('clicked_menu');        
        $clicked_submenu = $request->input('clicked_submenu');
        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];
        $assignment_mode = $request->input('assignment_mode', 'module'); // Default to 'module'
//        $assignment_mode = $request->input('assignment_mode');
        $search = $request->assign_proj_search_data;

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
        $developer_role_id = Role::where('role_name','Developer')->pluck('role_id');
        $role_id_developer = $developer_role_id->first();
        $tester_role_id = Role::where('role_name','Tester')->pluck('role_id');
        $role_id_tester = $tester_role_id->first();

        $projects = null;
        $users = null;
        $totalassignedProj = 0;
        $totalUsers = 0;
        
        if ($assignment_mode === 'module') {
            $projects = Project::where('project_status', 1)
            ->when($search, function ($query, $search) {
                $query->where('project_name', 'like', "%{$search}%")
                    ->orWhereHas('modules', function ($query) use ($search) {
                        $query->where('module_name', 'like', "%{$search}%");
                    });
            })
            ->with(['modules' => function ($query) use ($role_id_developer, $role_id_tester, $search) {
                $query->where('module_status', 1)
                    ->when($search, function ($query, $search) {
                        // Only apply module name search if the search term is not a project name
                        if (!Project::where('project_name', 'like', "%{$search}%")->exists()) {
                            $query->where('module_name', 'like', "%{$search}%");
                        }
                    })
                    ->with(['assignments' => function ($query) use ($role_id_developer, $role_id_tester) {
                        $query->whereIn('role_id', [$role_id_developer, $role_id_tester])->with('user');
                    }]);
            }]);
            $projects = $projects->paginate(5);
            $totalassignedProj = $projects->total();
            if ($request->ajax()) {
                $projects->getCollection()->transform(function ($project) {
                    $project->encrypted_id = Crypt::encrypt($project->project_assignment_id);
                    return $project;
                });
                return response()->json([
                    'assignment_mode' => 'module',
                    'projects' => $projects,
                    'totalassignedProj' => $totalassignedProj,
                    //'pagination' => (string) $projects->appends(['assign_proj_search_data' => $request->assign_proj_search_data])->links(),
                    'pagination' => (string) $projects->appends(['assign_proj_search_data' => $search, 'assignment_mode' => 'module'])->links(),
                    'role_id_developer' => $role_id_developer,
                    'role_id_tester' => $role_id_tester,
                    'clicked_menu' => $clicked_menu,
                    'clicked_submenu' => $clicked_submenu,
                    'can_add' => $can_add,
                    'can_edit' => $can_edit,
                    'can_delete' => $can_delete,
                    'can_view' => $can_view
                ]);
            }
        }else {
            // User-based logic
            /*$users = User::whereIn('role_id', [$developer_role_id, $tester_role_id])
                ->when($search, function ($query, $search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('contact_no', 'like', "%{$search}%");
                })
                ->with('role') // Assuming a relationship exists to fetch role details
                ->paginate(3); */
            $users = User::whereIn('role_id', [$role_id_developer, $role_id_tester])  
                ->when($search, function ($query, $search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('contact_no', 'like', "%{$search}%");
                })->with('role')->paginate(3);
            $totalUsers = $users->total();

            $users->getCollection()->transform(function ($user) {
                $user->encrypted_user_id = Crypt::encrypt($user->user_id);
                $user->encrypted_role_id = Crypt::encrypt($user->role_id);
                return $user;
            });

            if ($request->ajax()) {
                
                return response()->json([
                    'assignment_mode' => 'user',
                    'users' => $users,
                    'totalUsers' => $totalUsers,
                    'pagination' => (string) $users->appends(['assign_proj_search_data' => $search, 'assignment_mode' => 'user'])->links(),
                    //'role_id_developer' => $developer_role_id,
                    //'role_id_tester' => $tester_role_id,
                    'role_id_developer' => $role_id_developer,
                    'role_id_tester' => $role_id_tester,
                    'clicked_menu' => $clicked_menu,
                    'clicked_submenu' => $clicked_submenu,
                    'can_add' => $can_add,
                    'can_edit' => $can_edit,
                    'can_delete' => $can_delete,
                    'can_view' => $can_view
                ]);
            }
        }
        //return view('common_views.projects.assign_projects', compact('projects','role_id_developer','role_id_tester','totalassignedProj'));
        return view('common_views.projects.assign_projects', compact('projects','users','role_id_developer','role_id_tester','totalassignedProj','totalUsers','assignment_mode'));
    }
    function AssigneProject(Request $request){
        if ($request->isMethod('post')) {
            //echo "<pre>";print_r($request->all());echo "</pre>";die;
            /*$validator = Validator::make($request->all(), [
                'project_developers.*' => 'required',
            ], [
                'project_developers.*.required' => 'Select Developer(s).'
            ]);*/
            $hidd_assign_type = $request->hidd_assign_type;
            if($hidd_assign_type==='Developer'){
                $validator = Validator::make($request->all(), [
                    'project_developers' => 'required|min:1', 
                    'project_developers.*' => 'required',
                ], [
                    'project_developers.required' => 'Please select at least one developer.',
                    'project_developers.min' => 'Please select at least one developer.',
                    'project_developers.*.required' => 'Each selected developer must be valid.'
                ]);
                if ($validator->fails()) {
                    return response()->json([
                        'errors' => [
                            'project_developers' => $validator->errors()->first('project_developers') 
                                ? [$validator->errors()->first('project_developers')] 
                                : $validator->errors()->get('project_developers.*'),
                        ]
                    ], 422);
                } 
            }else{
                $validator = Validator::make($request->all(), [
                    'project_testers'  => 'required|min:1',
                    'project_testers.*' => 'required',
                ], [
                    'project_testers.required' => 'Please select at least one tester.',
                    'project_testers.min' => 'Please select at least one tester.',
                    'project_testers.*.required' => 'Each selected tester must be valid.'
                ]);
                if ($validator->fails()) {                    
                    return response()->json([
                        'errors' => [
                            'project_testers' => $validator->errors()->first('project_testers') 
                                ? [$validator->errors()->first('project_testers')] 
                                : $validator->errors()->get('project_testers.*'),
                        ]
                    ], 422);
                } 
            }
            /*$validator = Validator::make($request->all(), [
                'project_developers' => 'required|min:1', // Ensure the field is present, is an array, and has at least one element
                'project_developers.*' => 'required', // Ensure each element in the array is non-empty
                'project_testers'  => 'required|min:1',
                'project_testers.*' => 'required',
            ], [
                'project_developers.required' => 'Please select at least one developer.',
                'project_developers.min' => 'Please select at least one developer.',
                'project_developers.*.required' => 'Each selected developer must be valid.',
                'project_testers.required' => 'Please select at least one tester.',
                'project_testers.min' => 'Please select at least one tester.',
                'project_testers.*.required' => 'Each selected tester must be valid.'
            ]);
            if ($validator->fails()) {
                //$errors = $validator->errors();
                //$formattedErrors = [];
                //if ($errors->has('project_developers.*')) {
                //    $formattedErrors['project_developers'] = ['Select Developer(s).'];
                //}
                //return response()->json(['errors' => $formattedErrors], 422);
                return response()->json([
                    'errors' => [
                        'project_developers' => $validator->errors()->first('project_developers') 
                            ? [$validator->errors()->first('project_developers')] 
                            : $validator->errors()->get('project_developers.*'),
                        'project_testers' => $validator->errors()->first('project_testers') 
                            ? [$validator->errors()->first('project_testers')] 
                            : $validator->errors()->get('project_testers.*'),
                    ]
                ], 422);
            }     */    

            if($hidd_assign_type==='Developer'){
                $project_developers = $request->project_developers;
                $hidd_dev_proj_id = $request->hidd_dev_proj_id;
                $hidd_dev_module_id = $request->hidd_dev_module_id;
                if($project_developers!=null){
                    foreach ($project_developers as $key => $value) {
                        $project_assignment = new ProjectAssignment();
                        $project_assignment->project_id = $hidd_dev_proj_id;
                        $project_assignment->project_module_id = $hidd_dev_module_id;
                        $project_assignment->role_id = $request->hidd_dev_role_id;
                        $project_assignment->user_id = $project_developers[$key];
                        $project_assignment->created_on = now();
                        $project_assignment->created_by = Auth::id();
                        $project_assignment->save();
                    }
                }                
            }else{
                // assignment to TESTER //
                $project_testers = $request->project_testers;
                $hidd_tester_proj_id = $request->hidd_tester_proj_id;
                $hidd_tester_module_id = $request->hidd_tester_module_id;
                if($project_testers!=null){
                    foreach ($project_testers as $key => $value) {
                        $project_assignment = new ProjectAssignment();
                        $project_assignment->project_id = $hidd_tester_proj_id;
                        $project_assignment->project_module_id = $hidd_tester_module_id;
                        $project_assignment->role_id = $request->hidd_tester_role_id;
                        $project_assignment->user_id = $project_testers[$key];
                        $project_assignment->created_on = now();
                        $project_assignment->created_by = Auth::id();
                        $project_assignment->save();
                    }
                }                
            }
            
            // Redirect with a success message
            if($hidd_assign_type==='Developer'){
                $success_msg = 'Project assigned to developer(s) successfully!';
            }else{
                $success_msg = 'Project assigned to tester(s) successfully!';
            }
            return redirect()->route('projects.assignProject')->with('success', $success_msg);
        }
    }
    function GetassignedUsers(Request $request){
        $project_id = $request->project_id;
        $module_id = $request->module_id;
        $roleid = $request->roleid;
        //$devs = ProjectAssignment::where('project_id',$project_id)->where('project_module_id',$module_id)->where('role_id',$roleid)->with('user')->get(); // last commented //
        $devs = ProjectAssignment::with('creator', 'updater')->where('project_id',$project_id)->where('project_module_id',$module_id)->where('role_id',$roleid)->with('user')->get();
        $count = $devs->count();
        //return response()->json($devs);
        if ($request->ajax()) {
            $devs->transform(function ($dev) {
                $dev->encrypted_id = Crypt::encrypt($dev->project_assignment_id);
                $dev->user_id = Crypt::encrypt($dev->user_id);
                return $dev;
            });
        }
        return response()->json(['data' => $devs, 'count' => $count]);
    }
    function DelAssignedUsers(Request $request){        
        $ids = $request->input('ids');
        $projIds = $request->input('projIds');        
        $moduleIds = $request->input('moduleIds');
        $roleId = $request->input('roleId');
        $hidd_assign_type = $request->input('hidd_assign_type');
        $decryptedIds = array_map(function($id) {
            return Crypt::decrypt($id);
        }, $ids);
        if (!is_array($decryptedIds) || is_null($projIds) || is_null($moduleIds) || is_null($roleId)) {
            return response()->json(['error' => 'Invalid input data.'], 400);
        }
        try {
            $deleted = ProjectAssignment::whereIn('user_id', $decryptedIds)
                ->where('project_id', $projIds)
                ->where('project_module_id', $moduleIds)
                ->where('role_id', $roleId)
                ->delete();   
            if ($deleted) {
                if($hidd_assign_type==='Developer'){
                    return response()->json(['success' => 'Developers deleted successfully.']);
                }else{
                    return response()->json(['success' => 'Testers deleted successfully.']);
                }
                
            } else {
                if($hidd_assign_type==='Developer'){
                    return response()->json(['error' => 'No developers found to delete.'], 404);
                }else{
                    return response()->json(['error' => 'No testers found to delete.'], 404);
                }
            }
        } catch (\Exception $e) {
            //\Log::error('Error deleting developers: ' . $e->getMessage());
            if($hidd_assign_type==='Developer'){
                return response()->json(['error' => 'An error occurred while deleting the developers.'], 500);
            }else{
                return response()->json(['error' => 'An error occurred while deleting the testers.'], 500);
            }
        }
    }
    function ChangedAssignedUsers(){
        
    }
    function Project_Assign($user_id,$role_id,Request $request){
        $user_id = Crypt::decrypt($user_id);
        $role_id = Crypt::decrypt($role_id); 
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'project_id' => 'required',
                'project_module_id' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            $project_id = $request->input('project_id');
            $moduleIds = $request->input('project_module_id', []);
            if (in_array('All', $moduleIds)) {
                //$modules = ProjectModule::where('project_id', $project_id)->get();
                $assignedModuleIds = ProjectAssignment::where('project_id', $project_id)
                    ->where('user_id', $user_id)
                    ->where('role_id', $role_id)
                    ->pluck('project_module_id')
                    ->toArray();

                // Fetch only unassigned modules from project_modules
                $modules = ProjectModule::where('project_id', $project_id)
                    ->whereNotIn('project_module_id', $assignedModuleIds) // Exclude assigned modules
                    ->get();
                foreach ($modules as $module) {
                    $project_assignment = new ProjectAssignment();
                    $project_assignment->project_id = $request->project_id;
                    $project_assignment->project_module_id = $module->project_module_id;
                    $project_assignment->role_id = $role_id;
                    $project_assignment->user_id = $user_id;
                    $project_assignment->created_on = now();
					$project_assignment->created_by = Auth::id();
					$project_assignment->save();
                }
            } else {
                $moduleCount = count($moduleIds);
                foreach ($moduleIds as $moduleId) {
                    $project_assignment = new ProjectAssignment();
                    $project_assignment->project_id = $request->project_id;
                    $project_assignment->project_module_id = $moduleId;
                    $project_assignment->role_id = $role_id;
                    $project_assignment->user_id = $user_id;
                    $project_assignment->created_on = now();
					$project_assignment->created_by = Auth::id();
					$project_assignment->save();
                }
            }
            return redirect()->route('projects.assignProject')->with('success', 'Project Assigned to user successfully!');          
        }
        $activeProjects = Project::where('project_status', 1)->get();
        $getRoleName = Role::where('role_id', $role_id)->get();   
        $getUserName = User::where('user_id', $user_id)->get();
        return view('common_views.projects.add_assign_projects',  compact('activeProjects','user_id','role_id','getRoleName','getUserName'));
    }
    function DeleteAssignedProject(Request $request){

    }
}
