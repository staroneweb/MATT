<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
//use Illuminate\Database\Eloquent\Collection;

use App\Models\Defect_priorities;
use App\Models\Defect_priority;
use App\Models\Defect_severity;
use App\Models\Defect_status;
use App\Models\Defect_type;
use App\Models\Role;
use App\Models\RolePermission;
use App\Models\Testcase;
use App\Models\Defect;
use App\Models\Execution;
use App\Models\TestcaseExpDate;
use App\Models\Testcase_status;
use App\Models\Defect_notresolve_logs;
use Carbon\Carbon;

class DefectController extends Controller{
    /* ---------------------------- D E F E C T  P R I O R I T Y  ---------------------------- */
    function Defect_priorities(Request $request){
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
        if ($request->has('defect_priority_search_data')) {
            /*$defect_priorities = Defect_priority::where('defect_priority', 'like', '%' . $request->defect_priority_search_data . '%')->orwhere('created_by', 'like', '%' . $request->defect_priority_search_data . '%')->paginate(3);*/
            $defect_priorities = Defect_priority::with('creator', 'updater')->where('defect_priority', 'like', '%' . $request->defect_priority_search_data . '%')->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->defect_priority_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->defect_priority_search_data . '%');
            })->paginate(10);
        }else{
            //$defect_priorities = Defect_priority::paginate(3);
            $defect_priorities = Defect_priority::with('creator', 'updater')->paginate(10);
        }
        $totalDefectPriorities = $defect_priorities->total();
        if ($request->ajax()) {
            $defect_priorities->getCollection()->transform(function ($defect_priority) {
                $defect_priority->encrypted_id = Crypt::encrypt($defect_priority->defect_pri_id);
                return $defect_priority;
            });

            return response()->json([
                'defect_priorities' => $defect_priorities,
                'totalDefectPriorities' => $totalDefectPriorities,
                'pagination' => (string) $defect_priorities->appends(['defect_priority_search_data' => $request->defect_priority_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.defects.priority.priorities', compact('defect_priorities', 'totalDefectPriorities'));
    }
    function AddDefectPriority(Request $request){
        $validator = Validator::make($request->all(), [
            'defect_priority' => 'required',
        ],
        [
            'defect_priority.required' => 'Defect Priority is required.'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $defct_priority = new Defect_priority();
        $defct_priority->defect_priority = $request->defect_priority;
        $defct_priority->created_on = now();
        $defct_priority->created_by = Auth::id();;
        $defct_priority->save();
        // Redirect with a success message
        return redirect()->route('defect.defect_priority')->with('success', 'Defect Priority added successfully!');
    }
    function EditDefectPriority($defect_pri_id,Request $request){
        try {
            $defPriorityEdit = Defect_priority::findOrFail($defect_pri_id);
            if ($request->isMethod('post')) {
                //$input = $request->all();                
                //dd($input);die;
                $validator = Validator::make($request->all(), [
                    'defect_priority_edit' => 'required',
                ],
                [
                    'defect_priority_edit.required' => 'Defect Priority is required.'
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                $defPriorityEdit->defect_priority = $request->defect_priority_edit;                
                $defPriorityEdit->updated_on = now();
                $defPriorityEdit->updated_by = Auth::id();
                $defPriorityEdit->save();
                return response()->json(['info' => 'Defect Priority updated successfully!']);
            }
            //$defPrioData = Defect_priority::find($defect_pri_id); // commented to reduce modal open time for editing data  on 01/04/2025 by hina //
            $defPrioData = Defect_priority::select('defect_pri_id', 'defect_priority')->where('defect_pri_id', $defect_pri_id)->first();

            return response()->json($defPrioData);
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('defect.defect_priority')->with('error', 'Invalid Defect Priority ID');
        }
    }
    function DefectPriorityDelete(Request $request){
        $ids = $request->input('defect_pri_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $defPriority = Defect_priority::find($decryptedId);
                if ($defPriority) {
                    $defPriority->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('defect.defect_priority')->with('danger', 'Failed to delete some defect priority(ies) due to invalid data.');
            }
        } 
        return redirect()->route('defect.defect_priority')->with('danger', 'Selected defect priority(ies) deleted successfully.');
    }
    /* ---------------------------- D E F E C T  P R I O R I T Y  E N D S ---------------------------- */

    /* ---------------------------- D E F E C T  S E V E R I T Y ---------------------------- */
    function Defect_severities(Request $request){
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
        if ($request->has('defect_severity_search_data')) {
            /*$defect_severities = Defect_severity::where('defect_severity', 'like', '%' . $request->defect_severity_search_data . '%')->orwhere('created_by', 'like', '%' . $request->defect_severity_search_data . '%')->paginate(3);*/
            $defect_severities = Defect_severity::with('creator', 'updater')->where('defect_severity', 'like', '%' . $request->defect_severity_search_data . '%')->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->defect_severity_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->defect_severity_search_data . '%');
            })->paginate(10);
        }else{
            //$defect_severities = Defect_severity::paginate(3);
            $defect_severities = Defect_severity::with('creator', 'updater')->paginate(10);
        }
        $totalDefectSeverities = $defect_severities->total();
        if ($request->ajax()) {
            $defect_severities->getCollection()->transform(function ($defect_severity) {
                $defect_severity->encrypted_id = Crypt::encrypt($defect_severity->defect_sev_id);
                return $defect_severity;
            });

            return response()->json([
                'defect_severities' => $defect_severities,
                'totalDefectSeverities' => $totalDefectSeverities,
                'pagination' => (string) $defect_severities->appends(['defect_severity_search_data' => $request->defect_severity_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.defects.severity.severities', compact('defect_severities', 'totalDefectSeverities'));
    }

    function AddDefectSeverity(Request $request){
        $validator = Validator::make($request->all(), [
            'defect_severity' => 'required',
        ],
        [
            'defect_severity.required' => 'Defect Severity is required.'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $defct_severity = new Defect_severity();
        $defct_severity->defect_severity = $request->defect_severity;
        $defct_severity->created_on = now();
        $defct_severity->created_by = Auth::id();
        $defct_severity->save();
        // Redirect with a success message
        return redirect()->route('defect.defect_severity')->with('success', 'Defect Severity added successfully!');
    }

    function EditDefectSeverity($defect_sev_id,Request $request){
        try {
            $defSeverityEdit = Defect_severity::findOrFail($defect_sev_id);
            if ($request->isMethod('post')) {
                //$input = $request->all();                
                //dd($input);die;
                $validator = Validator::make($request->all(), [
                    'defect_severity_edit' => 'required',
                ],
                [
                    'defect_severity_edit.required' => 'Defect Severity is required.'
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                $defSeverityEdit->defect_severity = $request->defect_severity_edit;                
                $defSeverityEdit->updated_on = now();
                $defSeverityEdit->updated_by = Auth::id();
                $defSeverityEdit->save();
                return response()->json(['info' => 'Defect Severity updated successfully!']);
            }
            //$defSeverData = Defect_severity::find($defect_sev_id);
            $defSeverData = Defect_severity::select('defect_sev_id', 'defect_severity')->where('defect_sev_id', $defect_sev_id)->first();
            return response()->json($defSeverData);
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('defect.defect_severity')->with('error', 'Invalid Defect Severity ID');
        }
    }

    function DefectSeverityDelete(Request $request){
        $ids = $request->input('defect_sev_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $defSeverity = Defect_severity::find($decryptedId);
                if ($defSeverity) {
                    $defSeverity->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('defect.defect_severity')->with('danger', 'Failed to delete some defect severity(ies) due to invalid data.');
            }
        } 
        return redirect()->route('defect.defect_severity')->with('danger', 'Selected defect severity(ies) deleted successfully.');
    }    
    /* ---------------------------- D E F E C T  S E V E R I T Y  E N D S ---------------------------- */


    /* ---------------------------- D E F E C T  S T A T U S ---------------------------- */
    function Defect_status(Request $request){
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
        if ($request->has('defect_status_search_data')) {
            /*$defect_status = Defect_status::where('defect_status', 'like', '%' . $request->defect_status_search_data . '%')->orwhere('created_by', 'like', '%' . $request->defect_status_search_data . '%')->paginate(3);*/
            $defect_status = Defect_status::with('creator', 'updater')->where('defect_status', 'like', '%' . $request->defect_status_search_data . '%')->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->defect_status_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->defect_status_search_data . '%');
            })->paginate(10);
        }else{
            //$defect_status = Defect_status::paginate(3);
            $defect_status = Defect_status::with('creator', 'updater')->paginate(10);
        }
        $totalDefectStatus = $defect_status->total();
        if ($request->ajax()) {
            $defect_status->getCollection()->transform(function ($defect_satu) {
                $defect_satu->encrypted_id = Crypt::encrypt($defect_satu->defect_status_id);
                return $defect_satu;
            });

            return response()->json([
                'defect_status' => $defect_status,
                'totalDefectStatus' => $totalDefectStatus,
                'pagination' => (string) $defect_status->appends(['defect_status_search_data' => $request->defect_status_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.defects.status.status', compact('defect_status', 'totalDefectStatus'));
    }

    function AddDefectStatus(Request $request){
        $validator = Validator::make($request->all(), [
            'defect_status' => 'required',
        ],
        [
            'defect_status.required' => 'Defect Status is required.'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $defct_status = new Defect_status();
        $defct_status->defect_status = $request->defect_status;
        $defct_status->created_on = now();
        $defct_status->created_by = Auth::id();
        $defct_status->save();
        // Redirect with a success message
        return redirect()->route('defect.defect_status')->with('success', 'Defect Status added successfully!');
    }

    function EditDefectStatus($defect_status_id,Request $request){
        try {
            $defStatusEdit = Defect_status::findOrFail($defect_status_id);
            if ($request->isMethod('post')) {
                //$input = $request->all();                
                //dd($input);die;
                $validator = Validator::make($request->all(), [
                    'defect_status_edit' => 'required',
                ],
                [
                    'defect_status_edit.required' => 'Defect Status is required.'
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                $defStatusEdit->defect_status = $request->defect_status_edit;                
                $defStatusEdit->updated_on = now();
                $defStatusEdit->updated_by = Auth::id();
                $defStatusEdit->save();
                return response()->json(['info' => 'Defect Status updated successfully!']);
            }
            //$defSeverData = Defect_status::find($defect_status_id);
            $defSeverData = Defect_status::select('defect_status_id', 'defect_status')->where('defect_status_id', $defect_status_id)->first();
            return response()->json($defSeverData);
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('defect.defect_status')->with('error', 'Invalid Defect Status ID');
        }
    }

    function DefectStatusDelete(Request $request){
        $ids = $request->input('defect_status_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $defStatus = Defect_status::find($decryptedId);
                if ($defStatus) {
                    $defStatus->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('defect.defect_status')->with('danger', 'Failed to delete some defect status(es) due to invalid data.');
            }
        } 
        return redirect()->route('defect.defect_status')->with('danger', 'Selected defect status(es) deleted successfully.');
    }
    /* ---------------------------- D E F E C T  S T A T U S  E N D S ---------------------------- */
    /* ---------------------------- D E F E C T  T Y P E ----------------------------- */
    function Defect_type(Request $request){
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
        if ($request->has('defect_type_search_data')) {
            $defect_type = Defect_type::with('creator', 'updater')->where('defect_type', 'like', '%' . $request->defect_type_search_data . '%')
            ->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->defect_type_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->defect_type_search_data . '%');
            })->paginate(10);
        }else{
            $defect_type = Defect_type::with('creator', 'updater')->paginate(10);
        }
        $totalDefectTypes = $defect_type->total();
        if ($request->ajax()) {
            $defect_type->getCollection()->transform(function ($defect_satu) {
                $defect_satu->encrypted_id = Crypt::encrypt($defect_satu->defect_status_id);
                return $defect_satu;
            });

            return response()->json([
                'defect_type' => $defect_type,
                'totalDefectTypes' => $totalDefectTypes,
                'pagination' => (string) $defect_type->appends(['defect_type_search_data' => $request->defect_type_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.defects.types.type', compact('defect_type', 'totalDefectTypes'));
    }
    function AddDefectType(Request $request){
        $validator = Validator::make($request->all(), [
            'defect_type' => 'required',
        ],
        [
            'defect_type.required' => 'Defect Type is required.'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $defect_type = new Defect_type();
        $defect_type->defect_type = $request->defect_type;
        $defect_type->created_on = now();
        $defect_type->created_by = Auth::id();
        $defect_type->save();
        // Redirect with a success message
        return redirect()->route('defect.defect_type')->with('success', 'Defect Type added successfully!');
    }
    function EditDefectType($defect_type_id,Request $request){
        try {
            $defTypeEdit = Defect_type::findOrFail($defect_type_id);
            if ($request->isMethod('post')) {
                //$input = $request->all();                
                //dd($input);die;
                $validator = Validator::make($request->all(), [
                    'defect_type_edit' => 'required',
                ],
                [
                    'defect_type_edit.required' => 'Defect Type is required.'
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                $defTypeEdit->defect_type = $request->defect_type_edit;                
                $defTypeEdit->updated_on = now();
                $defTypeEdit->updated_by = Auth::id();
                $defTypeEdit->save();
                return response()->json(['info' => 'Defect Status updated successfully!']);
            }
//            $defTypeData = Defect_type::find($defect_type_id);
            $defTypeData = Defect_type::select('defect_type_id', 'defect_type')->where('defect_type_id', $defect_type_id)->first();
            return response()->json($defTypeData);
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('defect.defect_type')->with('error', 'Invalid Defect Type ID');
        }
    }
    function DefectTypeDelete(Request $request){
        $ids = $request->input('defect_type_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $defType = Defect_type::find($decryptedId);
                if ($defType) {
                    $defType->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('defect.defect_type')->with('danger', 'Failed to delete some defect type(s) due to invalid data.');
            }
        } 
        return redirect()->route('defect.defect_type')->with('danger', 'Selected defect type(s) deleted successfully.');
    }
    /* ---------------------------- D E F E C T S ----------------------------- */
    function Defects(Request $request,$hidden_execution_status='Fail'){
        //$input = $request->all();                
        //dd($input);die;
        $user = Auth::user();
	    $role = $user->role->role_name;
        $clicked_menu = $request->input('clicked_menu');
        $clicked_submenu = $request->input('clicked_submenu');
        $search = $request->input('defect_search_data');
        if($request->input('hidden_execution_status')!=''){
            $hidden_execution_status=$request->input('hidden_execution_status');
        }else{
            $hidden_execution_status = $hidden_execution_status;
        }
        //echo $hidden_execution_status;
        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];
        $sess_user_id = $userSession['user']['user_id'];
        $session_projectId = $userSession['project_id'] ?? 'All'; // Get project_id from session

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

        $adminVariations = ['Administrator', 'administrator', 'ADMINISTRATOR', 'Admin', 'admin', 'ADMIN'];
        $pmVariations = ['Project Manager', 'Project manager', 'PROJECT MANAGER', 'project Manager', 'project manager'];
        $allowedRoles = array_merge($adminVariations, $pmVariations);
        $defectCount = Defect::count();      

        if($hidden_execution_status=='Fail'){ //echo "fail query";
            $defects = Execution::query()->select([
                'testcases.test_case_id',
                'executions.execution_id',
                'executions.execution_status',                
                'testcases.testcase_number',
                'projects.project_name',
                'project_modules.module_name',
                'testcase_status.testcase_status',
                'tcs.testcase_status as exe_tc_status',
                'u1.name as exe_createdby',
                'u2.name as exe_updatedby',
                'defects.defect_id',
                'defects.defect_Code',
                'defects.defect_title',
                'defects.defect_desc',
                'defect_severities.defect_severity',
                'defect_priorities.defect_priority',
                'defect_status.defect_status',
                'defect_types.defect_type',
                'defects.created_on as defect_created',
                'defects.updated_on as defect_updated',
                'u1.name as def_createdby',
                'u2.name as def_updatedby',
                DB::raw('(SELECT COUNT(*) FROM defects WHERE defects.execution_id = executions.execution_id) as defects_count'),
            ])
            ->leftJoin('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
            ->leftJoin('defects', 'defects.execution_id','=','executions.execution_id')
            ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
            ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
            ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
            ->leftJoin('testcase_status as tcs', 'tcs.testcase_status_id', '=', 'executions.testcase_status_id')
            ->leftJoin('defect_severities', 'defect_severities.defect_sev_id', '=','defects.defect_severity')
            ->leftJoin('defect_priorities', 'defect_priorities.defect_pri_id','=','defects.defect_priority')
            ->leftJoin('defect_status', 'defect_status.defect_status_id','=','defects.defect_status')
            ->leftJoin('defect_types', 'defect_types.defect_type_id','=','defects.defect_type')            
            ->leftJoin('users as u1', 'u1.user_id', '=', 'defects.created_by')
            ->leftJoin('users as u2', 'u2.user_id', '=', 'defects.updated_by')
            ->where('executions.execution_status', 'Fail')
            ->where('testcase_status.testcase_status', 'New')
            ->distinct('testcases.test_case_id'); 
            
            if (!$allowedRoles) {
                // Apply joins and where clause only for non-allowed roles
                $defects->leftJoin('project_assignment as pa', 'pa.project_id', '=', 'testcases.project_id')
                    ->leftJoin('project_assignment as pa1', 'pa1.project_module_id', '=', 'testcases.module_id')
                    ->where('pa1.user_id', $sess_user_id);
            }

            // Apply project_id filter from session
            if ($session_projectId !== 'All' && !is_null($session_projectId)) {
                $defects->where('testcases.project_id', $session_projectId);
            }

            if ($search) {
                $defects->where(function ($query) use ($search) {
                    $query->where('testcases.testcase_number', 'like', '%' . $search . '%')
                        ->orWhere('projects.project_name', 'like', '%' . $search . '%')
                        ->orWhere('project_modules.module_name', 'like', '%' . $search . '%')
                        ->orWhere('defects.defect_Code', 'like', '%' . $search . '%')
                        ->orWhere('defect_severities.defect_severity', 'like', '%' . $search . '%')
                        ->orWhere('defect_priorities.defect_priority', 'like', '%' . $search . '%')
                        ->orWhere('defect_status.defect_status', 'like', '%' . $search . '%')
                        ->orWhere('defect_types.defect_type', 'like', '%' . $search . '%');

                });
            }

            Log::info('defects query: ' . $defects->toSql());      
        }else{  //echo "pass query";
            $defects = Execution::query()->select([
                'testcases.test_case_id',
                'executions.execution_id',
                'executions.execution_status',
                'executions.created_on as exec_created',
                'executions.updated_on as exec_updated',
                'testcases.testcase_number',
                'projects.project_name',
                'project_modules.module_name',
                'testcase_status.testcase_status',
                'tcs.testcase_status as exe_tc_status',
                'u1.name as exe_createdby',
                'u2.name as exe_updatedby',
            ])
            ->leftJoin('testcases', 'executions.test_case_id', '=', 'testcases.test_case_id')
            ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
            ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
            ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
            ->leftJoin('testcase_status as tcs', 'tcs.testcase_status_id', '=', 'executions.testcase_status_id')
            ->leftJoin('users as u1', 'u1.user_id', '=', 'executions.executed_by')
            ->leftJoin('users as u2', 'u2.user_id', '=', 'executions.updated_by')
            ->where('executions.execution_status', 'Pass')
            //->where('testcase_status.testcase_status', 'New') // uncomment this if display of data is compromised //
            ->distinct('testcases.test_case_id');
            if (!$allowedRoles) {
                // Apply joins and where clause only for non-allowed roles
                $defects->leftJoin('project_assignment as pa', 'pa.project_id', '=', 'testcases.project_id')
                    ->leftJoin('project_assignment as pa1', 'pa1.project_module_id', '=', 'testcases.module_id')
                    ->where('pa1.user_id', $sess_user_id);
            }
            // Apply project_id filter from session
            if ($session_projectId !== 'All' && !is_null($session_projectId)) {
                $defects->where('testcases.project_id', $session_projectId);
            }
            if ($search) {
                $defects->where(function ($query) use ($search) {
                    $query->where('testcases.testcase_number', 'like', '%' . $search . '%')
                        ->orWhere('projects.project_name', 'like', '%' . $search . '%')
                        ->orWhere('project_modules.module_name', 'like', '%' . $search . '%')
                        ->orWhere('testcase_status.testcase_status', 'like', '%' . $search . '%')
                        ->orWhere('executions.execution_status', 'like', '%' . $search . '%');

                });
            }
        }

        Log::info('defects query: ' . $defects->toSql());

//      $totalDefects = 0;
//      $totalDefects = $defects->total();
        $totalDefects = $defects->count();
        $defects = $defects->paginate(10);
        
        if ($request->ajax()) {
                /*$defects->getCollection()->transform(function ($defect) {
                    $defect->encrypted_id = Crypt::encrypt($defect->defect_id);
                    return $defect;
                });*/
                /*$defects->transform(function ($defect) {
                    $defect->encrypted_id = Crypt::encrypt($defect->defect_id);
                    return $defect;
                });*/
                $defects->getCollection()->transform(function ($defect) {
                    /*if (isset($defect->defect_id)) { 
                        $defect->encrypted_id = Crypt::encrypt($defect->defect_id);
                    }*/
                    if (isset($defect->defect_id)) { 
                        $defect->encrypted_defect_id = Crypt::encrypt($defect->defect_id);
                    }
                    if (isset($defect->execution_id)) { 
                        $defect->encrypted_execution_id = Crypt::encrypt($defect->execution_id);
                    }
                    if (isset($defect->test_case_id)) { 
                        $defect->encrypted_testcase_id = Crypt::encrypt($defect->test_case_id);
                    }
                    return $defect;
                });

            return response()->json([
                'defects' => $defects,
                'totalDefects' => $totalDefects,
                'pagination' => (string) $defects->appends(['defect_search_data' => $request->defect_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }        
        return view('admin.defects.defects', compact('defects', 'totalDefects','defectCount'));
    }
    function AddDefect($execution_id,Request $request){
        $execution_id = Crypt::decrypt($execution_id);
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'defect_title' => 'required',
                'defect_desc' => 'required',
                'defect_severity' => 'required',
                'defect_priority' => 'required',
                'defect_status' => 'required',
                'defect_type' => 'required',
            ],
            [
                'defect_title.required' => 'Defect title is required.',
                'defect_desc.required' => 'Defect description is required as it helps to understand the defect clearly.',
                'defect_severity.required' => 'Defect severity is required.',
                'defect_priority.required' => 'Defect priority is required.',
                'defect_status.required' => 'Defect status is required.',
                'defect_type.required' => 'Defect type is required.',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $hidden_proj_name = $request->hidden_proj_name;
            $hidden_proj_id = $request->hidden_proj_id;

            $letters = explode(' ', $hidden_proj_name);
            if (count($letters) > 1) {
                // If project name has spaces, take first letter of each letter
                $prefix = '';
                foreach ($letters as $letter) {
                    if (!empty($letter)) {
                        $prefix .= strtoupper($letter[0]);
                    }
                }
            } else {
                // If no spaces, take first and last letter
                $prefix = strtoupper($hidden_proj_name[0] . substr($hidden_proj_name, -1));
            }

            // Find the latest defect for this project
            $latestDefect = Defect::query()
                ->join('executions', 'defects.execution_id', '=', 'executions.execution_id')
                ->join('testcases', 'executions.test_case_id', '=', 'testcases.test_case_id')
                ->where('testcases.project_id', $hidden_proj_id)
                ->where('defects.defect_Code', 'like', $prefix . ' - %')
                ->orderBy('defects.defect_Code', 'desc')
                ->select('defects.defect_Code')
                ->first();

            // Extract the number or start with 0
            $number = 0;
            if ($latestDefect) {
                $parts = explode(' - ', $latestDefect->defect_Code);
                $number = (int) $parts[1];
            }

            // Increment number
            $number += 1;

            // Return formatted defect code
            $defect_code = $prefix . ' - ' . $number;

            $defect = new Defect();
            $defect->execution_id = $request->hidden_execution_id;
            $defect->defect_Code = $defect_code;
            $defect->defect_title = $request->defect_title;
            $defect->defect_desc = $request->defect_desc;
            $defect->defect_severity = $request->defect_severity;
            $defect->defect_priority = $request->defect_priority;
            $defect->defect_status = $request->defect_status;
            $defect->defect_type = $request->defect_type;
            $defect->created_on = now();
            $defect->created_by = Auth::id();
            $defect->save();
            return redirect()->route('defect.defects')->with('success', 'Defect added successfully!');
        }
        $defectSeverity = Defect_severity::get();
        $defecrPriority = Defect_priority::get();
        $defectStatus = Defect_status::get();
        $defectType = Defect_type::get();
        $execution = Execution::find($execution_id);
        
        $test_case_id = $execution->test_case_id;
        //dd($execution);
        //echo $execution_id;die;
        $executionData = Execution::query()->with(['exec_attachments','comments'])->select([
            'executions.execution_id',
            'executions.execution_time',
            'executions.execution_status',
            'executions.created_on as exe_create_dttm',
            'executions.updated_on as exe_update_dttm',
            'testcases.*',
            'testcases.testcase_number',
            'projects.project_id',
            'projects.project_name',
            'project_modules.module_name',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcase_status.testcase_status',
            'execution_attachments.execution_attachment',
            'execution_comments.execution_comment',
            'execution_comments.comment_by as comment_by',
            'execution_comments.comment_datetime as comment_datetime',
            DB::raw('(SELECT COUNT(*) FROM testcase_attachments WHERE testcase_attachments.test_case_id = testcases.test_case_id) as attachments_count'),  
            DB::raw('(SELECT name FROM users WHERE users.user_id = testcases.created_by) as tc_createdby'),  
            DB::raw('(SELECT name FROM users WHERE users.user_id = testcases.updated_by) as tc_updatedby'),
            ])
            ->leftJoin('testcases','testcases.test_case_id','=','executions.test_case_id')
            ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
            ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
            ->leftJoin('testcase_categories','testcase_categories.tc_category_id','=','testcases.testcase_category')
            ->leftJoin('testcase_priorities','testcase_priorities.tcase_pri_id','=','testcases.testcase_priority')
            ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','testcases.testcase_status_id')
            ->leftJoin('execution_attachments','execution_attachments.execution_id','=','executions.execution_id')
            ->leftJoin('execution_comments','execution_comments.execution_id','=','executions.execution_id')
            ->where('executions.execution_id',$execution_id)->first();
        //dd($executionData);
        $testcaseExpDates = TestcaseExpDate::where('test_case_id', $test_case_id)->with('datechanger')->get();
        $testcaseComments = Testcase::findOrFail($test_case_id)->comments()->with('commenter')->get();
        return view('admin.defects.addDefect',compact('defectSeverity', 'defecrPriority','defectStatus','defectType','testcaseExpDates','testcaseComments','executionData'));
    }
    function EditDefect($defect_id,$execution_id,Request $request){
        $defect_id = Crypt::decrypt($defect_id);
        $execution_id = Crypt::decrypt($execution_id);
        try {
            $defectUpdate = Defect::findOrFail($defect_id);
            $defectSeverity = Defect_severity::get();
            $defecrPriority = Defect_priority::get();
            $defectStatus = Defect_status::get();
            $defectType = Defect_type::get();
            $execution = Execution::find($execution_id);
            $test_case_id = $execution->test_case_id;
            $executionData = Execution::query()->with(['exec_attachments','comments'])->select([
                    'executions.execution_id',
                    'executions.execution_time',
                    'executions.execution_status',
                    'executions.created_on as exe_create_dttm',
                    'executions.updated_on as exe_update_dttm',
                    'testcases.*',
                    'projects.project_id',
                    'projects.project_name',
                    'project_modules.module_name',
                    'testcase_categories.tc_category',
                    'testcase_priorities.tcase_priority',
                    'testcase_status.testcase_status',
                    'execution_attachments.execution_attachment',
                    'execution_comments.execution_comment',
                    'execution_comments.comment_by as comment_by',
                    'execution_comments.comment_datetime as comment_datetime',
                    'defects.defect_Code',
                    'defects.execution_id as exe_id',
                    'defects.defect_title',
                    'defects.defect_desc',
                    'defects.defect_id',
                    'defect_severities.defect_severity',
                    'defect_priorities.defect_priority',
                    'defect_status.defect_status',
                    'defect_types.defect_type',
                    'defects.defect_severity',
                    'defects.defect_priority',
                    'defects.defect_status',
                    'defects.defect_type',
                    DB::raw('(SELECT COUNT(*) FROM testcase_attachments WHERE testcase_attachments.test_case_id = testcases.test_case_id) as attachments_count'),  
                    DB::raw('(SELECT name FROM users WHERE users.user_id = testcases.created_by) as tc_createdby'),  
                    DB::raw('(SELECT name FROM users WHERE users.user_id = testcases.updated_by) as tc_updatedby'),
                    ])
                    ->leftJoin('testcases','testcases.test_case_id','=','executions.test_case_id')
                    ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
                    ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
                    ->leftJoin('testcase_categories','testcase_categories.tc_category_id','=','testcases.testcase_category')
                    ->leftJoin('testcase_priorities','testcase_priorities.tcase_pri_id','=','testcases.testcase_priority')
                    ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','testcases.testcase_status_id')
                    ->leftJoin('execution_attachments','execution_attachments.execution_id','=','executions.execution_id')
                    ->leftJoin('execution_comments','execution_comments.execution_id','=','executions.execution_id')
                    ->leftJoin('defects','defects.execution_id','=','executions.execution_id')
                    ->leftJoin('defect_severities','defect_severities.defect_sev_id','=','defects.defect_severity')
                    ->leftJoin('defect_priorities','defect_priorities.defect_pri_id','=','defects.defect_priority')
                    ->leftJoin('defect_status','defect_status.defect_status_id','=','defects.defect_status')
                    ->leftJoin('defect_types','defect_types.defect_type_id','=','defects.defect_type') 
                    ->where('executions.execution_id',$execution_id)
                    ->where('defects.defect_id',$defect_id)->first();
            $testcaseExpDates = TestcaseExpDate::where('test_case_id', $test_case_id)->with('datechanger')->get();
            $testcaseComments = Testcase::findOrFail($test_case_id)->comments()->with('commenter')->get();
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'defect_title' => 'required',
                    'defect_severity' => 'required',
                    'defect_priority' => 'required',
                    'defect_status' => 'required',
                    'defect_type' => 'required',
                ],
                [
                    'defect_title.required' => 'Defect title is required.',
                    'defect_severity.required' => 'Defect severity is required.',
                    'defect_priority.required' => 'Defect priority is required.',
                    'defect_status.required' => 'Defect status is required.',
                    'defect_type.required' => 'Defect type is required.',
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }

                $defectUpdate->defect_title = $request->defect_title;
                $defectUpdate->defect_desc = $request->defect_desc;
                $defectUpdate->defect_severity = $request->defect_severity;
                $defectUpdate->defect_priority = $request->defect_priority;
                $defectUpdate->defect_status = $request->defect_status;
                $defectUpdate->defect_type = $request->defect_type;
                $defectUpdate->updated_on = now();
                $defectUpdate->updated_by = Auth::id();
                $defectUpdate->save();

                return redirect()->route('defect.defects')->with('info', 'Defect updated successfully!');
            }
            return view('admin.defects.editDefect',compact('executionData','testcaseExpDates','testcaseComments','defectSeverity','defecrPriority','defectStatus','defectType'));

        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('defect.defects')->with('error', 'Invalid Defect ID');
        }      
    }
    function ViewDefectDetails($defect_id,$execution_id,Request $request){
        $defect_id = Crypt::decrypt($defect_id);
        $execution_id = Crypt::decrypt($execution_id);
        $executionData = Execution::query()->with(['exec_attachments','comments'])->select([
            'executions.execution_id',
            'executions.execution_time',
            'executions.execution_status',
            'executions.created_on as exe_create_dttm',
            'executions.updated_on as exe_update_dttm',
            'testcases.*',
            'projects.project_id',
            'projects.project_name',
            'project_modules.module_name',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcase_status.testcase_status',
            'execution_attachments.execution_attachment',
            'execution_comments.execution_comment',
            'execution_comments.comment_by as comment_by',
            'execution_comments.comment_datetime as comment_datetime',
            'defects.defect_Code',
            'defects.execution_id as exe_id',
            'defects.defect_title',
            'defects.defect_desc',
            'defects.defect_id',
            'defect_severities.defect_severity as def_sev',
            'defect_priorities.defect_priority as def_pri',
            'defect_status.defect_status as def_sta',
            'defect_types.defect_type as def_type',
            'defects.defect_severity',
            'defects.defect_priority',
            'defects.defect_status',
            'defects.defect_type',
            'defects.reviewed',
            'defects.assigned_to',
            'defects.is_bug_issue',
            'defects.reviewed_dttm',
            DB::raw('(SELECT GROUP_CONCAT(users.name SEPARATOR ", ") 
                  FROM users 
                  WHERE FIND_IN_SET(users.user_id, defects.assigned_to)) as assigned_to_names'),
            'defects.created_on as def_created_on',
            'defects.updated_on as def_updated_on', 
            DB::raw('(SELECT COUNT(*) FROM testcase_attachments WHERE testcase_attachments.test_case_id = testcases.test_case_id) as attachments_count'),  
            DB::raw('(SELECT name FROM users WHERE users.user_id = testcases.created_by) as tc_createdby'),  
            DB::raw('(SELECT name FROM users WHERE users.user_id = testcases.updated_by) as tc_updatedby'),
            DB::raw('(SELECT name FROM users WHERE users.user_id = defects.reviewd_by) as def_reviewedby'),
            DB::raw('(SELECT name FROM users WHERE users.user_id = defects.created_by) as def_createdby'),
            DB::raw('(SELECT name FROM users WHERE users.user_id = defects.updated_by) as def_updatedby'),
            ])
            ->leftJoin('testcases','testcases.test_case_id','=','executions.test_case_id')
            ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
            ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
            ->leftJoin('testcase_categories','testcase_categories.tc_category_id','=','testcases.testcase_category')
            ->leftJoin('testcase_priorities','testcase_priorities.tcase_pri_id','=','testcases.testcase_priority')
            ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','testcases.testcase_status_id')
            ->leftJoin('execution_attachments','execution_attachments.execution_id','=','executions.execution_id')
            ->leftJoin('execution_comments','execution_comments.execution_id','=','executions.execution_id')
            ->leftJoin('defects','defects.execution_id','=','executions.execution_id')
            ->leftJoin('defect_severities','defect_severities.defect_sev_id','=','defects.defect_severity')
            ->leftJoin('defect_priorities','defect_priorities.defect_pri_id','=','defects.defect_priority')
            ->leftJoin('defect_status','defect_status.defect_status_id','=','defects.defect_status')
            ->leftJoin('defect_types','defect_types.defect_type_id','=','defects.defect_type') 
            ->where('executions.execution_id',$execution_id)
            ->where('defects.defect_id',$defect_id)->first();
        $defectSeverity = Defect_severity::get();
        $defecrPriority = Defect_priority::get();
        $defectStatus = Defect_status::get();
        $defectType = Defect_type::get();
        $execution = Execution::find($execution_id);
        $test_case_id = $execution->test_case_id;
        $testcaseExpDates = TestcaseExpDate::where('test_case_id', $test_case_id)->with('datechanger')->get();
        $testcaseComments = Testcase::findOrFail($test_case_id)->comments()->with('commenter')->get();
        return view('admin.defects.viewDefect',compact('executionData','defectSeverity','defecrPriority','defectStatus','defectType','testcaseExpDates','testcaseComments'));
    }
    function DefectDelete(Request $request){
        $ids = $request->input('defect_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $def = Defect::find($decryptedId);
                if ($def) {
                    $def->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('defect.defects')->with('danger', 'Failed to delete some defect(s) due to invalid data.');
            }
        } 
        return redirect()->route('defect.defects')->with('success', 'Selected defect(s) deleted successfully.');
    }
    function Defect_Assign(Request $request){         
        $user = Auth::user();
        $role = $user->role->role_name;
        $clicked_menu = $request->input('clicked_menu');
        $clicked_submenu = $request->input('clicked_submenu');
        $search = $request->input('defect_search_data');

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

        $adminVariations = ['Administrator', 'administrator', 'Admin', 'admin'];
        $pmVariations = ['Project Manager', 'Project manager', 'project Manager', 'project manager'];
        $allowedRoles = array_merge($adminVariations, $pmVariations);
        $defectCount = Defect::count(); 

//        $query = Defect::with('defect_severity','defect_priority','defect_status','defect_type','def_creator', 'def_updater');
        $query = Defect::select(
            'defects.*',
            'defect_severities.defect_severity as severity_name', // Alias the severity name
            'defect_priorities.defect_priority as priority_name',
            'defect_status.defect_status as status_name',
            'defect_types.defect_type as type_name',
            'creator.name as creator_name',
            'updater.name as updater_name',
            'reviewer.name as reviewer_name'
        )
        ->leftJoin('defect_severities', 'defects.defect_severity', '=', 'defect_severities.defect_sev_id')
        ->leftJoin('defect_priorities', 'defects.defect_priority', '=', 'defect_priorities.defect_pri_id')
        ->leftJoin('defect_status', 'defects.defect_status', '=', 'defect_status.defect_status_id')
        ->leftJoin('defect_types', 'defects.defect_type', '=', 'defect_types.defect_type_id')
        ->leftJoin('users as creator', 'defects.created_by', '=', 'creator.user_id')
        ->leftJoin('users as updater', 'defects.updated_by', '=', 'updater.user_id')
        ->leftJoin('users as reviewer', 'defects.reviewd_by', '=', 'reviewer.user_id');

        // Apply search filter if provided
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('defect_title', 'like', "%{$search}%")
                ->orWhere('defect_desc', 'like', "%{$search}%")
                ->orWhere('defect_severities.defect_severity', 'like', "%{$search}%");
            });
        }
        $pm_defects = $query->paginate(10);
        
        //Log::info($pm_defects->toArray()); // Log the data to storage/logs/laravel.log
// or
//dd($pm_defects->first()->defect_severity);

        $totalDefects = $pm_defects->total();
        if ($request->ajax()) {
            $pm_defects->getCollection()->transform(function ($pm_defect) {
                $pm_defect->encrypted_id = Crypt::encrypt($pm_defect->defect_id);
                return $pm_defect;
            });

            return response()->json([
                'pm_defects' => $pm_defects,
                'totalDefects' => $totalDefects,
                'pagination' => (string) $pm_defects->appends(['defect_search_data' => $request->defect_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.defects.defectAssign', compact('pm_defects', 'totalDefects'));
    }
    function MarkReviewedDefect($defect_id,Request $request){
        $user = Auth::user();
        $defectUpdate = Defect::findOrFail($defect_id);        
        if($request->hidden_review==0){
            $defectUpdate->reviewed = $request->hidden_review;
            $defectUpdate->reviewd_by = NULL;
            $defectUpdate->reviewed_dttm = NULL;
            $defectUpdate->assigned_to = NULL;
            $defectUpdate->assigned_by = NULL;
            $defectUpdate->is_bug_issue = $request->is_bug_issue;
        }else{
            $defectUpdate->reviewed = $request->hidden_review;
            $defectUpdate->reviewd_by = Auth::id();
            $defectUpdate->reviewed_dttm = now();
            $defectUpdate->is_bug_issue = $request->is_bug_issue;
        }        
        $defectUpdate->save();
        //return redirect()->route('defect.defect_assignment')->with('info', 'Defect reviewed successfully!');
        return redirect()->route('notifications')->with('info', 'Defect reviewed successfully!');
    }
    function DefectDeveloperAssign(Request $request){
        $defect_id = $request->defect_id;
        $execution_id = $request->execution_id;
        $getDeveloperRoleId = Role::whereIn('role_name', ['Developer', 'developer','DEVELOPER'])->pluck('role_id');
        $developer_role_id = $getDeveloperRoleId[0];
        $assignedQuery = Defect::select(
                            'defects.defect_id',
                            'executions.execution_id',
                            'projects.project_id',
                            'projects.project_name',
                            'project_modules.project_module_id',
                            'project_modules.module_name',
                            'project_assignment.user_id as developer_user_id',
                            'users.name as developer_name'
                        )
                ->join('executions', 'defects.execution_id', '=', 'executions.execution_id')
                ->join('testcases', 'executions.test_case_id', '=', 'testcases.test_case_id')
                ->join('projects', 'testcases.project_id', '=', 'projects.project_id')
                ->join('project_modules', 'testcases.module_id', '=', 'project_modules.project_module_id')
                ->join('project_assignment', function ($join) use ($developer_role_id) {
                    $join->on('projects.project_id', '=', 'project_assignment.project_id')
                        ->on('project_modules.project_module_id', '=', 'project_assignment.project_module_id')
                        ->where('project_assignment.role_id', $developer_role_id);
                })->join('users', 'project_assignment.user_id', '=', 'users.user_id')
                ->where('defects.defect_id', $defect_id)
                ->get();
        return response()->json(['data' => $assignedQuery]);
    }
    function AssignDefect(Request $request){
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'resolve_by_dt' => 'required|date|after:today',
            ], 
            [
                'resolve_by_dt.required' => 'Select a resolve by date.',
                'resolve_by_dt.date' => 'Please provide a valid date.',
                'resolve_by_dt.after' => 'The resolve by date must be a future date.',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            $def_id = $request->def_id;
            $defect_update = Defect::findOrFail($def_id);
            $devIds = $request->input('dev_ids');
            $devIdsString = count($devIds) > 1 ? implode(',', $devIds) : $devIds[0];
            $defect_update->assigned_to = $devIdsString;
            $defect_update->resolve_by_dt = $request->resolve_by_dt;
            $defect_update->assigned_by = Auth::id();
            $defect_update->defect_assigned_dttm = now();
            //$defect_update->updated_on = now();
            //$defect_update->updated_by = Auth::id();
            $defect_update->save();
            //return redirect()->route('defect.defect_assignment')->with('info', 'Defect assigned to developer successfully!');
            return redirect()->route('notifications')->with('info', 'Defect assigned to developer successfully!');
        }
        
    }
    function DefectStatusUpdate_xx(Request $request){
        //$selectedStatus = $request->selectedStatus;
        $currentStatus = $request->currentStatus;
        $getDefStatusById = Defect_status::findOrFail($currentStatus);
        $sel_defStatusTxt = $getDefStatusById->defect_status;

        $defect_id = $request->defect_id;
        $defectUpdate = Defect::findOrFail($defect_id);
        $def_execution_id = $defectUpdate->execution_id;

        
        $defectUpdate->defect_status = $currentStatus;
        $defectUpdate->updated_on = now();
        $defectUpdate->updated_by = Auth::id();
        //$defectUpdate->save();

        $getExecutionTcaseId = Execution::findOrFail($def_execution_id);
        $def_testcase_id = $getExecutionTcaseId->test_case_id;

        $getTcaseData = Testcase::findOrFail($getExecutionTcaseId->test_case_id);

        if($sel_defStatusTxt === 'In Progress' || $sel_defStatusTxt === 'in progress' || $sel_defStatusTxt === 'IN PROGRESS'){
            $defectUpdate->defect_inprogress_dt = Carbon::now()->format('Y-m-d');
        }else if($sel_defStatusTxt === 'Resolved' || $sel_defStatusTxt === 'resolved' || $sel_defStatusTxt === 'RESOLVED'){ 
            $AttemptedTcaseStatusQry = Testcase_status::whereIn('testcase_status', ['Attempted', 'attempted','ATTEMPTED'])->first();
            $attempted_status_id = $AttemptedTcaseStatusQry->testcase_status_id; 

            $getExecutionTcaseId->testcase_status_id = $attempted_status_id;
            $getExecutionTcaseId->save();            
            
            $getTcaseData->testcase_status_id = $attempted_status_id;
            $getTcaseData->save();

            $defectUpdate->defect_resolved_dt = Carbon::now()->format('Y-m-d');

        }else if($sel_defStatusTxt === 'Closed' || $sel_defStatusTxt === 'closed' || $sel_defStatusTxt === 'CLOSED'){
            $ClosedTcaseStatusQry = Testcase_status::whereIn('testcase_status', ['Closed', 'closed','CLOSED'])->first();
            $closed_status_id = $ClosedTcaseStatusQry->testcase_status_id; 

            $getTcaseData->testcase_status_id = $closed_status_id;
            $getTcaseData->save();

            $defectUpdate->defect_closing_date = Carbon::now()->format('Y-m-d');
        }
        $defectUpdate->save();
        return redirect()->route('home')->with('info', 'Status Updated successfully!');;
    }

    public function DefectStatusUpdate(Request $request){
        $currentStatus = $request->currentStatus;
        $getDefStatusById = Defect_status::findOrFail($currentStatus);
        $sel_defStatusTxt = $getDefStatusById->defect_status;

        $defect_id = $request->defect_id;
        $defectUpdate = Defect::findOrFail($defect_id);
        $def_execution_id = $defectUpdate->execution_id;

//        $old_defect_status = $defectUpdate->defect_status; 

        $defectUpdate->defect_status = $currentStatus;
        $defectUpdate->updated_on = now();
        $defectUpdate->updated_by = Auth::id();

        $getExecutionTcaseId = Execution::findOrFail($def_execution_id);
        $def_testcase_id = $getExecutionTcaseId->test_case_id;

        $getTcaseData = Testcase::findOrFail($getExecutionTcaseId->test_case_id);

        if (strtolower($sel_defStatusTxt) === 'in progress') {
            $defectUpdate->defect_inprogress_dt = Carbon::now()->format('Y-m-d');
        } elseif (strtolower($sel_defStatusTxt) === 'resolved') {
            $AttemptedTcaseStatusQry = Testcase_status::whereIn('testcase_status', ['Attempted', 'attempted', 'ATTEMPTED'])->first();
            $attempted_status_id = $AttemptedTcaseStatusQry->testcase_status_id;

            $getExecutionTcaseId->testcase_status_id = $attempted_status_id;
            $getExecutionTcaseId->save();

            $getTcaseData->testcase_status_id = $attempted_status_id;
            $getTcaseData->save();

            $defectUpdate->defect_resolved_dt = Carbon::now()->format('Y-m-d');
        }else if(strtolower($sel_defStatusTxt) === 'closed'){
            $ClosedTcaseStatusQry = Testcase_status::whereIn('testcase_status', ['Closed', 'closed','CLOSED'])->first();
            $closed_status_id = $ClosedTcaseStatusQry->testcase_status_id; 

            $getTcaseData->testcase_status_id = $closed_status_id;
            $getTcaseData->save();

            $defectUpdate->defect_closing_date = Carbon::now()->format('Y-m-d');
        }/* else if(strtolower($sel_defStatusTxt) === 'not resolved'){
            $defect_nt_res_log = new Defect_notresolve_logs();
            $defect_nt_res_log->defect_id = $defect_id;
            $defect_nt_res_log->old_defect_status = $old_defect_status;
            $defect_nt_res_log->old_resolve_by_dt = $defectUpdate->resolve_by_dt;
            $defect_nt_res_log->old_defect_inprogress_dt = $defectUpdate->defect_inprogress_dt;
            $defect_nt_res_log->old_defect_resolved_dt = $defectUpdate->defect_resolved_dt;
            $defect_nt_res_log->mark_as_unresolved_by = Auth::id();
            $defect_nt_res_log->created_at = now();
            $defect_nt_res_log->updated_at = now();
            $defect_nt_res_log->save();

            $defectUpdate->resolve_by_dt = NULL;
            $defectUpdate->defect_inprogress_dt = NULL;
            $defectUpdate->defect_resolved_dt = NULL;
            $defectUpdate->defect_closing_date = NULL;

            $def_repeation_time='';
            $repeation_time = $defectUpdate->repeation_time;
            if($repeation_time===NULL){
                $def_repeation_time=1;
            }else{
                $def_repeation_time+=(int)$repeation_time;
            }
            $defectUpdate->repeation_time = $def_repeation_time;
        } */
        $defectUpdate->save();
        // Return JSON response instead of redirect
        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully!',
        ]);
    }
    function NotResolvedDefect(Request $request){
        if ($request->isMethod('post')) {
            $defect_id = $request->hidd_defect_id;
            $currentStatus = $request->hidd_current_status;
            $defect_resolve_by_date = $request->defect_resolve_by_date;
            $defect_not_resolved_reason = $request->defect_not_resolved_reason;

            $validator = Validator::make($request->all(), [
                'defect_resolve_by_date' => 'required',
                'defect_not_resolved_reason' => 'required'
            ], 
            [
                'defect_resolve_by_date.required' => 'Select a resolve by date.',
                'defect_not_resolved_reason.required' => 'Provide a reason for not resolved defect.'
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            $defectEdit = Defect::findOrFail($defect_id);      

            //$getDefStatusById = Defect_status::findOrFail($currentStatus);
	        //$sel_defStatusTxt = $getDefStatusById->defect_status;

            //if(strtolower($sel_defStatusTxt) === 'not resolved'){
                $defect_nt_res_log = new Defect_notresolve_logs();
                $defect_nt_res_log->defect_id = $defect_id;
                $defect_nt_res_log->old_defect_status = $defectEdit->defect_status;
                $defect_nt_res_log->old_resolve_by_dt = $defectEdit->resolve_by_dt;
                $defect_nt_res_log->old_defect_inprogress_dt = $defectEdit->defect_inprogress_dt;
                $defect_nt_res_log->old_defect_resolved_dt = $defectEdit->defect_resolved_dt;
                $defect_nt_res_log->mark_as_unresolved_by = Auth::id();
                $defect_nt_res_log->defect_not_resolved_reason = $defect_not_resolved_reason;
                $defect_nt_res_log->created_at = now();
                $defect_nt_res_log->updated_at = now();
                $defect_nt_res_log->save();

                $defectEdit->resolve_by_dt = NULL;
                $defectEdit->defect_inprogress_dt = NULL;
                $defectEdit->defect_resolved_dt = NULL;
                $defectEdit->defect_closing_date = NULL;

                $def_repeation_time='';
                $repeation_time = $defectEdit->repeation_time;
                if($repeation_time===NULL){
                    $def_repeation_time=1;
                }else{
                    $last_rep_time = $defectEdit->repeation_time;
                    //$def_repeation_time+=(int)$repeation_time;
                    $def_repeation_time=$last_rep_time + 1;
                }
                
            //}            
            $defectEdit->repeation_time = $def_repeation_time;
            $defectEdit->resolve_by_dt = $defect_resolve_by_date;
            //$defectEdit->defect_not_resolved_reason = $defect_not_resolved_reason;
            $defectEdit->defect_status = $currentStatus;
            $defectEdit->updated_on = now();
            $defectEdit->updated_by = Auth::id();
            $defectEdit->save();

            // Return JSON response instead of redirect
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
            ]);
        }
    }
    function NotResolvedDefectList(){
        $user = Auth::user();
        $role = $user->role->role_name;
        $session_role_id = $user->role->role_id;
        $sess_user_id = $user->user_id;
        $getDeveloperId = Role::whereIn('role_name', ['Developer','developer','DEVLOPER'])->pluck('role_id');

        if($session_role_id == $getDeveloperId[0]){
            $getnotresstatusID = Defect_status::whereIn('defect_status', ['Not Resolved','not resolved','NOT RESOLVED'])->first();
            $nr_def_st_id=$getnotresstatusID->defect_status_id;
            $getNotResolvedDefects = Defect::select([
                'defects.*',
                'defect_notresolve_logs.old_resolve_by_dt',
                'users.name as mark_as_unresolved_by',
                'defect_notresolve_logs.old_defect_resolved_dt',
                'defect_notresolve_logs.defect_not_resolved_reason as log_reason'
            ])
            ->leftJoin('defect_notresolve_logs as defect_notresolve_logs', 'defect_notresolve_logs.defect_id', '=', 'defects.defect_id')
            ->leftJoin('users as users', 'users.user_id', '=', 'defect_notresolve_logs.mark_as_unresolved_by')
            ->where('defect_status', $nr_def_st_id)->whereRaw('CONCAT(",", assigned_to, ",") LIKE ?', ['%,' . $sess_user_id . ',%'])->get();

//            $getInprocandResolvedStatus = Defect_status::whereIn('defect_status', ['In Progress','in progress','In progress','IN PROGRESS','Resolved', 'resolved', 'RESOLVED'])->get();
            $getInprocandResolvedStatus = Defect_status::whereIn('defect_status', ['In Progress','in progress','In progress','IN PROGRESS'])->get();
        }
        $cnt_getNotResolvedDefects = count($getNotResolvedDefects);
        return response()->json(['getNotResolvedDefects'=>$getNotResolvedDefects,'cnt_getNotResolvedDefects'=>$cnt_getNotResolvedDefects,'role'=>$role,'getInprocandResolvedStatus'=>$getInprocandResolvedStatus]);
    }
    /* ---------------------------- D E F E C T S   E N D S ----------------------------- */
}
