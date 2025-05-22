<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

// models //
use App\Models\Menulabel;
use App\Models\Role;
use App\Models\User;
use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectModule;
use App\Models\Testcase;
use App\Models\Testcase_category;
use App\Models\Testcase_priority;
//use App\Models\Execution_status;
use App\Models\Testcase_status;
use App\Models\Defect_priority;
use App\Models\Defect_severity;
use App\Models\Defect_status;
use App\Models\RolePermission;
use App\Models\ProjectAssignment;

class CommonViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register(){
        //
    }
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(){
        // Fetch all data for select inputs
        $menuLabelsAll  = Menulabel::all();
        $menuEditCount = 0;
        $submenuEditCount = 0;
        $role_count = Role::count();
        $user_count = User::count();
        $client_count = Client::count();
        $project_count = Project::count();
        $project_module_count = ProjectModule::count();
        $testcase_count = Testcase::count();        
        $testcase_category_count = Testcase_category::count();
        $testcase_priority_count = Testcase_priority::count();
        //$execution_status_count = Execution_status::count();
        $testcase_status_count = Testcase_status::count();
        $defect_priority_count = Defect_priority::count();
        $defect_severity_count = Defect_severity::count();
        $defect_status_count = Defect_status::count();

        // Fetch session //
        View::composer('*', function ($view) {
            $view->with('userSession', session('userSession'));
            $user = Auth::user();
            if ($user) { 
                $role = $user->role->role_name;
                $session_role_id = $user->role->role_id;
                $sess_user_id = $user->user_id;
                // Fetch projects based on the user's role
                if ($role === 'Administrator') {
                    $globalProjects = Project::all();

                    $proj_ass_notification = ProjectAssignment::query()->where('notification_seen',0)->join('users', 'users.user_id', '=', 'project_assignment.user_id')->join('roles', 'roles.role_id', '=', 'project_assignment.role_id')->join('projects', 'projects.project_id', '=', 'project_assignment.project_id')->join('project_modules', 'project_modules.project_module_id', '=', 'project_assignment.project_module_id')
                    ->select(
                        'project_assignment.*',
                        'users.name as name',
                        'roles.role_name as role_name',
                        'projects.project_name as project_name',
                        'project_modules.module_name as module_name'
                    )->get();
                } else {
                    //$projects = Project::where('assigned_to', $user->id)->get();
                    $globalProjects = Project::all();

                    $proj_ass_notification = ProjectAssignment::query()->where('project_assignment.role_id', $session_role_id)->where('project_assignment.user_id', $sess_user_id)->where('notification_seen',0)->join('users', 'users.user_id', '=', 'project_assignment.user_id')->join('roles', 'roles.role_id', '=', 'project_assignment.role_id')->join('projects', 'projects.project_id', '=', 'project_assignment.project_id')->join('project_modules', 'project_modules.project_module_id', '=', 'project_assignment.project_module_id')
                    ->select(
                        'project_assignment.*',
                        'users.name as name',
                        'roles.role_name as role_name',
                        'projects.project_name as project_name',
                        'project_modules.module_name as module_name'
                    )->get();
                }
                $rolePermissions = RolePermission::where('role_id', $session_role_id)->get();
                session(['user_rolePermissions' => $rolePermissions]);
                $menuPermissions = $rolePermissions->whereNull('sub_menu_id')->pluck('menu_id')->toArray();
                //$submenuPermissions = $rolePermissions->whereNotNull('sub_menu_id')->pluck('sub_menu_id')->toArray();
                //$submenuPermissions = $rolePermissions->whereNotNull('sub_menu_id')->pluck('menu_id')->toArray();
                $menusWithSubmenuPermissions = $rolePermissions->whereNotNull('sub_menu_id')->pluck('menu_id')->toArray();
                $submenuPermissions = $rolePermissions->whereNotNull('sub_menu_id')->pluck('sub_menu_id')->toArray();
                //$view->with('role', $role)->with('projects', $projects);
                // Share rolePermissions with all views
                View::share('rolePermissions', $rolePermissions);
                $view->with('role', $role)
                    ->with('globalProjects', $globalProjects)
                    ->with('menuPermissions', $menuPermissions)
                    ->with('menusWithSubmenuPermissions', $menusWithSubmenuPermissions)
                    ->with('submenuPermissions', $submenuPermissions);
                    // for notification //          
                $view->with('proj_ass_notification', $proj_ass_notification);                
            } else { 
                //$view->with('role', null)->with('projects', collect());
                $view->with('role', null)
                    ->with('globalProjects', collect())
                    ->with('menuPermissions', [])
                    ->with('menusWithSubmenuPermissions', [])
                    ->with('submenuPermissions', []);                    
                //$view->with('proj_ass_notification', []);
            }
        });

        // Fetch hierarchical data
        $menuLabels = Menulabel::with(['menus.submenus'])->get();  // for sidebar //
        // Share the data with all views
        View::share('menuLabelsAll', $menuLabelsAll);
        View::share('menuEditCount', $menuEditCount);
        View::share('submenuEditCount', $submenuEditCount);
        View::share('menuLabels', $menuLabels); // for sidebar //
        View::share('role_count', $role_count);
        View::share('user_count', $user_count);
        View::share('client_count', $client_count);
        View::share('project_count', $project_count);
        View::share('testcase_count', $testcase_count);
        View::share('project_module_count', $project_module_count);
        View::share('testcase_category_count' ,$testcase_category_count);
        View::share('testcase_priority_count', $testcase_priority_count);
        //View::share('execution_status_count', $execution_status_count);
        View::share('testcase_status_count', $testcase_status_count);
        View::share('defect_priority_count', $defect_priority_count);
        View::share('defect_severity_count', $defect_severity_count);
        View::share('defect_status_count', $defect_status_count);        
    }
}
