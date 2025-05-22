<?php
namespace App\Http\Controllers;

use App\Models\ProjectAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\Role;
use App\Models\RolePermission;
use App\Models\User;

class RoleController extends Controller{
    function Roles(Request $request){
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
            //\Log::info('Permission:', $permission->toArray());
            $can_add = $permission->can_add;
            $can_edit = $permission->can_edit;
            $can_delete = $permission->can_delete;
            $can_view = $permission->can_view;
        } else {
            //\Log::info('No permission found.');
            $can_add = $can_edit = $can_delete = $can_view = false;
        }

        if ($request->has('role_search_data')) {
            /*$roles = Role::where('role_name', 'like', '%' . $request->role_search_data . '%')
            ->orwhere('role_description', 'like', '%' . $request->role_search_data . '%')
            ->orwhere('created_by', 'like', '%' . $request->role_search_data . '%')
            ->paginate(3);*/
            $roles = Role::with('creator', 'updater')->where('role_name', 'like', '%' . $request->role_search_data . '%')
            ->orwhere('role_description', 'like', '%' . $request->role_search_data . '%')
            ->orwhere('created_by', 'like', '%' . $request->role_search_data . '%')->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->role_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->role_search_data . '%');
            })->paginate(2);
        }else{
            //$roles = Role::paginate(3);
            $roles = Role::with('creator', 'updater')->paginate(2);
        }
        $totalRoles = $roles->total();
        if ($request->ajax()) {
            $roles->getCollection()->transform(function ($role) {
                $role->encrypted_id = Crypt::encrypt($role->role_id);
                return $role;
            });

            return response()->json([
                'roles' => $roles,
                'totalRoles' => $totalRoles,
                'pagination' => (string) $roles->appends(['role_search_data' => $request->role_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        //return view('admin.roles.roles', compact('roles', 'totalRoles'));
        //return view('admin.roles.roles', compact('roles', 'totalRoles', 'clicked_menu', 'clicked_submenu'));
        return view('admin.roles.roles', compact('roles', 'totalRoles'));
    }
    function AddRole(Request $request){
        if ($request->isMethod('post')) {
            //$input = $request->all();                
            //dd($input);die;
            $validator = Validator::make($request->all(), [
                'role_name' => 'required|string',
                'role_description' => 'nullable'
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $role = new Role();
            $role->role_name = $request->role_name;
            $role->role_description = $request->role_description;
            $role->role_status = $request->has('role_status') && $request->role_status === 'on' ? 1 : 0;
            $role->created_on = now();
            $role->created_by = Auth::id();
            $role->save();

            // Redirect with a success message
            //return redirect()->route('admin.roles')->with('success', 'Role added successfully!');
            //return redirect()->route('roles')->with('success', 'Role added successfully!');
            return redirect()->route('role.roles')->with('success', 'Role added successfully!');
        }
        return view('admin.roles.addRoles');
    }
    function EditRole($role_id,Request $request){        
        try {
            $roleEdit = Role::findOrFail($role_id);
            if ($request->isMethod('post')) {
                //$input = $request->all();                
                //dd($input);die;
                $validator = Validator::make($request->all(), [
                    'role_name' => 'required|string',
                    'role_description' => 'nullable'
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                $roleEdit->role_name = $request->role_name;
                $roleEdit->role_description = $request->role_description;
                $roleEdit->role_status = $request->has('role_status') && $request->role_status === 'on' ? 1 : 0;
                $roleEdit->updated_on = now();
                $roleEdit->updated_by = Auth::id();
                $roleEdit->save();
                //return redirect()->route('admin.roles')->with('info', 'Role updated successfully!');
                //return redirect()->route('roles')->with('info', 'Role updated successfully!');
                return redirect()->route('role.roles')->with('info', 'Role updated successfully!');
            }
            return view('admin.roles.editRoles', compact('roleEdit'));
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            //return redirect()->route('admin.roles')->with('error', 'Invalid Role ID');
            return redirect()->route('roles')->with('error', 'Invalid Role ID');
        }
    }
    /*function DeleteRole(Request $request){        
        $ids = $request->input('role_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);                
                $role = Role::find($decryptedId);
                if ($role) {
                    $role->delete();
                }
                $role_permission = RolePermission::find($decryptedId);
                if ($role_permission) {
                    $role_permission->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                //return redirect()->route('admin.roles')->with('danger', 'Failed to delete some role(s) due to invalid data.');
                return redirect()->route('role.roles')->with('danger', 'Failed to delete some role(s) due to invalid data.');
            }
        } 
        //return redirect()->route('admin.roles')->with('danger', 'Selected role(s) deleted successfully.');
        return redirect()->route('role.roles')->with('danger', 'Selected role(s) deleted successfully.');
    }*/
    function DeleteRole(Request $request) {        
        $ids = $request->input('role_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);                        
                // First, delete all related role_permissions records where role_id matches
                RolePermission::where('role_id', $decryptedId)->delete();                
                // Then, delete the role itself
                $role = Role::find($decryptedId);
                if ($role) {
                    $role->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('role.roles')->with('danger', 'Failed to delete some role(s) due to invalid data.');
            }
        } 
        return redirect()->route('role.roles')->with('success', 'Selected role(s) deleted successfully.');
    }
    function GetDevelopers(){
        //$developers = Role::where('role_status', 1)->where('role_name','Developer')->get();
        $developers = Role::where('role_status', 1)->where('role_name','Developer')->pluck('role_id');
        $role_id = $developers->first();
        $getUsers = User::where('role_id',$role_id)->where('user_status',1)->get();
        return response()->json($getUsers);
    }
    function GetTesters(){
        $testers = Role::where('role_status', 1)->where('role_name','Tester')->pluck('role_id');
        $role_id = $testers->first();
        $getTesterUsers = User::where('role_id',$role_id)->where('user_status',1)->get();
        return response()->json($getTesterUsers);
    }
    //function GetProjectDevelopers(Request $request){
    function GetProjectUsers(Request $request){
        $project_id = $request->input('project_id');
        $role_id = $request->input('role_id');
        $module_id = $request->input('module_id');
        //$projectDevelopers = ProjectAssignment::where('project_id',$project_id)->where('project_module_id',$module_id)->where('role_id',$role_id)->get(); // last commented //
        $projectDevelopers = ProjectAssignment::with('creator', 'updater')->where('project_id',$project_id)->where('project_module_id',$module_id)->where('role_id',$role_id)->get();
        $proj_user_ids = [];
        $DevName=[];
        foreach($projectDevelopers as $devs){
            $proj_user_ids[] = $devs['user_id'];
            $DevName[] = User::where('user_id',$devs['user_id'])->get();
        }
        $getRemainingDev = User::where('role_id',$role_id)->where('user_status',1)->whereNotIn('user_id', $proj_user_ids)->get();
        return response()->json([
            'developer_names'=>$DevName,
            'remaining_developers'=> $getRemainingDev
        ]);
    }
}
