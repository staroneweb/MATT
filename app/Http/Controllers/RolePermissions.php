<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Role;
use App\Models\RolePermission;
use App\Models\Menu;
use App\Models\Menulabel;

class RolePermissions extends Controller{
    function RolePermissions(Request $request){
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
        if ($request->has('role_permission_search_data')) {
            $roles = Role::where('role_name', 'like', '%' . $request->role_permission_search_data . '%')->paginate(10);
        }else{
            $roles = Role::paginate(10);
        }
        $totalRoles = $roles->total();

        // Fetch role permissions and group by role_id
        $rolePermissions = RolePermission::all()->groupBy('role_id');

        $roleUserCounts = DB::table('users')
        ->select('role_id', DB::raw('SUM(CASE WHEN user_status = 1 THEN 1 ELSE 0 END) as active_count'), DB::raw('SUM(CASE WHEN user_status = 0 THEN 1 ELSE 0 END) as inactive_count'))
        ->groupBy('role_id')
        ->get()
        ->keyBy('role_id');

        if ($request->ajax()) {
            $roles->getCollection()->transform(function ($role) {
                $role->encrypted_id = Crypt::encrypt($role->role_id);
                return $role;
            });

            return response()->json([
                'roles' => $roles,
                'totalRoles' => $totalRoles,
                'roleUserCounts' => $roleUserCounts,
                'rolePermissions' => $rolePermissions, // Include rolePermissions in the response
                'pagination' => (string) $roles->appends(['role_permission_search_data' => $request->role_permission_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.roles.permissions', compact('roles', 'totalRoles', 'rolePermissions', 'roleUserCounts'));
    }
    public function Permissions($role_id, Request $request){
        $role_id = Crypt::decrypt($role_id);
        if ($request->isMethod('post')) {
            $permissions = $request->input('permissions');
            foreach ($permissions as $roleId => $entities) {
                foreach ($entities as $entityType => $entityPermissions) {
                    foreach ($entityPermissions as $entityId => $permission) {
                        $data = [
                            'role_id' => $roleId,
                            'can_add' => isset($permission['can_add']),
                            'can_edit' => isset($permission['can_edit']),
                            'can_delete' => isset($permission['can_delete']),
                            'can_view' => isset($permission['can_view']),
                            'created_on' => now(),
                            'created_by' => Auth::id(),
                            'updated_on' => now(),
                            'updated_by' => Auth::id(),
                        ];

                        if ($entityType == 'menus') {
                            $data['menu_id'] = $entityId;
                            $data['sub_menu_id'] = null; // Set to null when not applicable
                        } else {
                            $data['sub_menu_id'] = $entityId;
                            //$data['menu_id'] = null; // Set to null when not applicable
                            $data['menu_id'] = $permission['menu_id'];
                        }

                        RolePermission::updateOrCreate(
                            [
                                'role_id' => $roleId,
                                $entityType == 'menus' ? 'menu_id' : 'sub_menu_id' => $entityId,
                            ],
                            $data
                        );
                    }
                }
            }
            return redirect()->route('permission.permissions')->with('success', 'Role Permission added successfully!');
        }
        $getRoleName = Role::where('role_id', $role_id)->get();        
        return view('admin.roles.addPermissions', compact('getRoleName', 'role_id'));
    }    
    public function ChangePermissions($role_id, Request $request) {
        $role_id = Crypt::decrypt($role_id);
        if ($request->isMethod('post')) {
            $permissions = $request->input('permissions', []);            
            // Save permissions to the database
            foreach ($permissions as $roleId => $entities) {
                foreach ($entities as $entityType => $entityPermissions) {
                    foreach ($entityPermissions as $entityId => $permission) {
                        $data = [
                            'role_id' => $roleId,
                            'can_add' => $request->input("permissions.$roleId.$entityType.$entityId.can_add", 0),
                            'can_edit' => $request->input("permissions.$roleId.$entityType.$entityId.can_edit", 0),
                            'can_delete' => $request->input("permissions.$roleId.$entityType.$entityId.can_delete", 0),
                            'can_view' => $request->input("permissions.$roleId.$entityType.$entityId.can_view", 0),
                            'created_on' => now(),
                            'created_by' => Auth::id(),
                            'updated_on' => now(),
                            'updated_by' => Auth::id(),
                            'menu_id' => $entityType == 'menus' ? $entityId : $permission['menu_id'],
                            'sub_menu_id' => $entityType == 'menus' ? null : $entityId
                        ];       
                        RolePermission::updateOrCreate([
                            'role_id' => $roleId,
                            $entityType == 'menus' ? 'menu_id' : 'sub_menu_id' => $entityId,
                        ], $data);
                    }
                }
            }    
            return redirect()->route('permission.permissions')->with('success', 'Role Permission added successfully!');
        }    
        $role = Role::findOrFail($role_id);
        $permissions = RolePermission::where('role_id', $role_id)->get()->mapWithKeys(function ($item) {
            $keys = [];
            if ($item->menu_id) {
                $keys['menu_' . $item->menu_id] = $item;
            }
            if ($item->sub_menu_id) {
                $keys['submenu_' . $item->sub_menu_id] = $item;
            }
            return $keys;
        });
        $getRoleName = Role::where('role_id', $role_id)->get();
        return view('admin.roles.editPermissions', compact('getRoleName', 'role', 'permissions', 'role_id'));
    }
}
