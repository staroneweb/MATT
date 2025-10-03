<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use App\Models\RolePermission;
use App\Models\Defect;
use App\Models\User;

class DashboardController extends Controller
{
    function Dashboard(Request $request){
        $clicked_menu = $request->input('clicked_menu');
        $clicked_submenu = $request->input('clicked_submenu');
        $userSession = session('userSession');
        $session_project_id = isset($userSession['project_id']) ? $userSession['project_id'] : 'All';
        // Check if userSession and user role_id exist
        $sess_role_id = isset($userSession['user']['role_id']) ? $userSession['user']['role_id'] : null;
        //$sess_role_id = $userSession['user']['role_id'];
        $query = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
        $role_name = $userSession['role_name'];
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
        //echo $session_project_id;die;
        if($session_project_id=='All'){
            $defectQuery = Defect::select([
            'defects.defect_id',
            'defects.defect_title',
            'defects.defect_desc',
            'defect_severities.defect_severity as def_sev',
            'defect_priorities.defect_priority as def_pri',
            'defect_status.defect_status as def_sta',
            'defect_types.defect_type as def_type',
            'defects.defect_severity',
            'defects.defect_priority',
            'defects.defect_status',
            'defects.defect_type',
            'defects.reviewed',
            'defects.is_bug_issue',
            ])
            ->leftJoin('defect_severities','defect_severities.defect_sev_id','=','defects.defect_severity')
            ->leftJoin('defect_priorities','defect_priorities.defect_pri_id','=','defects.defect_priority')
            ->leftJoin('defect_status','defect_status.defect_status_id','=','defects.defect_status')
            ->leftJoin('defect_types','defect_types.defect_type_id','=','defects.defect_type')
            ->get();
        }else{
            // query with where clause for selected project_id //
        }

        if($role_name == 'Administrator' || $role_name === 'administrator' || $role_name == 'ADMINISTRATOR' || $role_name === 'Admin' || $role_name === 'admin' || $role_name == 'ADMIN'){
            //$online_users = User::where('login_status',1)->get();
            $online_users = User::where('login_status',1)->with('role')->get();
        }else{
            $online_users = '';
        }
        if ($request->ajax()) {
            return response()->json([
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view,
                'online_users' => $online_users
            ]);
        }
        return view('admin.dashboard');
    }
}
