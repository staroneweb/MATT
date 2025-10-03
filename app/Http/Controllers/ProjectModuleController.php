<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\Project;
use App\Models\ProjectModule;
use App\Models\RolePermission;
use App\Models\ProjectAssignment;

class ProjectModuleController extends Controller{
    function Project_modules(Request $request){
        /*$query = ProjectModule::with('project');
        if ($request->has('project_module_search_data')) {
            $search = $request->project_module_search_data;
            $query->where('module_name', 'like', '%' . $search . '%')
                  ->orWhere('module_desc', 'like', '%' . $search . '%') 
                  ->orWhereHas('project', function($q) use ($search) {
                    $q->where('project_name', 'like', '%' . $search . '%');
                });
        }*/
        /*$query = Project::with('modules');
        if ($request->has('project_module_search_data')) {
            $search = $request->project_module_search_data;
            $query->where('project_name', 'like', '%' . $search . '%')
                  ->orWhere('project_desc', 'like', '%' . $search . '%') 
                  ->orWhereHas('modules', function($q) use ($search) {
                    $q->where('module_name', 'like', '%' . $search . '%')->orWhere('module_desc', 'like', '%' . $search . '%');
                });
        }*/

        /*$query = Project::with(['modules' => function($query) use ($request) {
            if ($request->has('project_module_search_data')) {
                $search = $request->project_module_search_data;
                $query->where('module_name', 'like', '%' . $search . '%')
                      ->orWhere('module_desc', 'like', '%' . $search . '%');
            }
        }]);
    
        if ($request->has('project_module_search_data')) {
            $search = $request->project_module_search_data;
            $query->where(function($q) use ($search) {
                $q->where('project_name', 'like', '%' . $search . '%')
                  ->orWhere('project_desc', 'like', '%' . $search . '%')
                  ->orWhereHas('modules', function($q) use ($search) {
                    $q->where('module_name', 'like', '%' . $search . '%')
                      ->orWhere('module_desc', 'like', '%' . $search . '%');
                });
            });
        }

        // This part handles both the search and non-search cases
        $project_modules = $query->paginate(5);*/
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
        $query = Project::query();
        if ($request->has('project_module_search_data')) {
            $search = $request->project_module_search_data;
    
            // Check if the search term matches any project name or description
            $query->where(function($q) use ($search) {
                $q->where('project_name', 'like', '%' . $search . '%')
                  ->orWhere('project_desc', 'like', '%' . $search . '%');
            });
    
            // Check if the search term matches any module name or description
            $query->orWhereHas('modules', function($q) use ($search) {
                $q->where('module_name', 'like', '%' . $search . '%')
                  ->orWhere('module_desc', 'like', '%' . $search . '%')->orwhereHas('creator',function ($query) use ($search){
                    $query->where('name', 'like', '%' . $search . '%');
                })->orWhereHas('updater', function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                });
            });
        }
    
        /*$project_modules = $query->with(['modules' => function($query) use ($request) {
            if ($request->has('project_module_search_data')) {
                $search = $request->project_module_search_data;
                // Only filter modules if the search term is not a project name
                if (!Project::where('project_name', 'like', '%' . $search . '%')->exists()) {
                    $query->where('module_name', 'like', '%' . $search . '%')
                          ->orWhere('module_desc', 'like', '%' . $search . '%');
                }
            }
        }])->paginate(1);*/
        /*$project_modules = $query->with(['modules' => function($query) use ($request) {
            if ($request->has('project_module_search_data')) {
                $search = $request->project_module_search_data;
                // Only filter modules if the search term is not a project name
                if (!Project::where('project_name', 'like', '%' . $search . '%')->exists()) {
                    $query->where('module_name', 'like', '%' . $search . '%')
                          ->orWhere('module_desc', 'like', '%' . $search . '%')->orwhereHas('creator',function ($query) use ($search){
                            $query->where('name', 'like', '%' . $search . '%');
                        })->orWhereHas('updater', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                }
            }
        },
        'creator', // Eager load project creator
        'updater', // Eager load project updater
        'modules.creator', // Eager load module creator
        'modules.updater'])->paginate(3);
        */

        $project_modules = $query->with(['modules' => function($query) use ($request) {
                if ($request->has('project_module_search_data')) {
                    $search = $request->project_module_search_data;
                    if (!Project::where('project_name', 'like', '%' . $search . '%')->exists()) {
                        $query->where('module_name', 'like', '%' . $search . '%')
                            ->orWhere('module_desc', 'like', '%' . $search . '%')
                            ->orWhereHas('creator', function ($query) use ($search) {
                                $query->where('name', 'like', '%' . $search . '%');
                            })
                            ->orWhereHas('updater', function ($query) use ($search) {
                                $query->where('name', 'like', '%' . $search . '%');
                            });
                    }
                }
            },
            'creator',
            'updater',
            'modules.creator',
            'modules.updater'
        ])->paginate(3);

        $totalProjectModules = $project_modules->total();
        if ($request->ajax()) {
            /*$project_modules->getCollection()->transform(function ($project_module) {
                $project_module->encrypted_id = Crypt::encrypt($project_module->project_module_id);
                return $project_module;
            });*/
            $project_modules->getCollection()->transform(function ($project_module) {
                $project_module->encrypted_id = Crypt::encrypt($project_module->project_id); 
                $project_module->modules->transform(function ($module) {
                    $module->encrypted_id = Crypt::encrypt($module->project_module_id);
                    return $module;
                });
                return $project_module;
            });
            return response()->json([
                'project_modules' => $project_modules,
                'totalProjectModules' => $totalProjectModules,
                'pagination' => (string) $project_modules->appends(['project_module_search_data' => $request->project_module_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.projects_modules.modules', compact('project_modules', 'totalProjectModules'));
    }
    function AddProjectModule(Request $request){
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'project_id' => 'required',
                'module_name' => 'required'
            ],[
                'project_id.required' => 'Selection of project is required.',
                'module_name.required' => 'The Project Module Name is required.',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $project_module = new ProjectModule();
            $project_module->project_id = $request->project_id;
            $project_module->module_name = $request->module_name;
            $project_module->module_desc = $request->module_description; 
            $project_module->module_status = $request->has('module_status') && $request->module_status === 'on' ? 1 : 0;
            $project_module->created_on = now();
            $project_module->created_by = Auth::id();
            $project_module->save();
            // Redirect with a success message
            return redirect()->route('project_module.project_modules')->with('success', 'Project Module added successfully!');
        }
        $activeProjects = Project::where('project_status', 1)->get();
        return view('admin.projects_modules.addProjectModules',  compact('activeProjects'));
    }
    function EditProjectModule($project_module_id,Request $request){
        try {
            $decryptedId = Crypt::decrypt($project_module_id);  
            $projectmoduleEdit = ProjectModule::findOrFail($decryptedId);
            //$projectmoduleEdit = ProjectModule::findOrFail($project_module_id);
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'project_id' => 'required',
                    'module_name' => 'required'
                ],[
                    'project_id.required' => 'Selection of project is required.',
                    'module_name.required' => 'The Project Module Name is required.',
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }

                $projectmoduleEdit->project_id = $request->project_id;
                $projectmoduleEdit->module_name = $request->module_name;
                $projectmoduleEdit->module_desc = $request->module_description;
                $projectmoduleEdit->module_status = $request->has('module_status') && $request->module_status === 'on' ? 1 : 0;
                $projectmoduleEdit->updated_on = now();
                $projectmoduleEdit->updated_by = Auth::id();
                $projectmoduleEdit->save();
                return redirect()->route('project_module.project_modules')->with('info', 'Project Module updated successfully!');
            }
            $activeProjects = Project::where('project_status', 1)->get();
            return view('admin.projects_modules.editProjectModules', compact('projectmoduleEdit','activeProjects'));
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('project_module.project_modules')->with('error', 'Invalid Project Module ID');
        }
    }
    function DeleteProjectModule(Request $request){
        $ids = $request->input('project_module_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $projectModule = ProjectModule::find($decryptedId);
                if ($projectModule) {
                    $projectModule->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('project_module.project_modules')->with('danger', 'Failed to delete some project module(s) due to invalid data.');
            }
        } 
        return redirect()->route('project_module.project_modules')->with('danger', 'Selected project module(s) deleted successfully.');
    }
    function getProjectModules(Request $request){
        $userSession = session('userSession');
        $role_name = $userSession['role_name'];
        $projectID = $request->projectID; 
        $userID = Auth::id();

        if($role_name == 'Administrator' || $role_name === 'administrator' || $role_name == 'ADMINISTRATOR' || $role_name === 'Admin' || $role_name === 'admin' || $role_name == 'ADMIN' || $role_name === 'Project Manager' || $role_name === 'Project manager' || $role_name === 'project manager' || $role_name === 'PROJECT MANAGER' || $role_name === 'project Manager'){
            $activeProjectModules = ProjectModule::where('module_status', 1)->where('project_id', $projectID)
                ->whereIn('project_module_id', function ($query) use ($userID) {
                $query->select('project_module_id')
                        ->from('project_assignment');
            })->get();   
        }else{
            $activeProjectModules = ProjectModule::where('module_status', 1)->where('project_id', $projectID)
                ->whereIn('project_module_id', function ($query) use ($userID) {
                $query->select('project_module_id')
                        ->from('project_assignment')
                        ->where('user_id', $userID);
            })->get();            
        }
        return response()->json([
            'response'=>$activeProjectModules
        ]);
        
        /*$activeProjectModules = ProjectModule::where('module_status', 1)->where('project_id', $projectID)
            ->whereIn('project_module_id', function ($query) use ($userID) {
            $query->select('project_module_id')
                    ->from('project_assignment')
                    ->where('user_id', $userID);
        })->get();

        return response()->json([
            'response'=>$activeProjectModules
        ]);*/
    }
    /*function getModulesassigned(Request $request){
        $projectID = $request->projectID; 
        $activeProjectModules = ProjectModule::where('module_status', 1)->where('project_id', $projectID)->get();
        return response()->json([
            'response'=>$activeProjectModules
        ]);
    }*/
    function getModulesassigned(Request $request){
        $projectID = $request->projectID; 
        $user_id = $request->user_id;
        $role_id = $request->role_id;

        $activeProjectModules = ProjectModule::where('module_status', 1)->where('project_id', $projectID)->get();

        $assignedModuleIds = ProjectAssignment::where('project_id', $projectID)
            ->where('user_id', $user_id)
            ->where('role_id', $role_id)
            ->pluck('project_module_id')
            ->toArray();

        $assignedModules = $activeProjectModules->filter(function ($module) use ($assignedModuleIds) {
            return in_array($module->project_module_id, $assignedModuleIds);
        })->values();

        $unassignedModules = $activeProjectModules->filter(function ($module) use ($assignedModuleIds) {
            return !in_array($module->project_module_id, $assignedModuleIds);
        })->values();

        return response()->json([
            'assigned' => $assignedModules,   // Already assigned modules
            'unassigned' => $unassignedModules, // Available modules for assignment
            'total_modules' => count($activeProjectModules)
        ]);
    }
}
