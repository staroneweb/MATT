<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\Defect_priorities;
use App\Models\Defect_priority;
use App\Models\Defect_severity;
use App\Models\Defect_status;
use App\Models\Defect_type;
use App\Models\RolePermission;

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

    /* ---------------------------- D E F E C T  S E V E R I T Y  ---------------------------- */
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


    /* ---------------------------- D E F E C T  S T A T U S  ---------------------------- */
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
}
