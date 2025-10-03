<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

use App\Models\Testcase;
use App\Models\Testcase_category;
use App\Models\Testcase_priority;
use App\Models\Testcase_status;
use App\Models\TestcaseAttachment;
use App\Models\Role;
use App\Models\RolePermission;
use App\Models\Project;
use App\Models\ProjectModule;
use App\Models\Testcase_comment;
use App\Models\TestcaseExpDate;


class TestCaseController extends Controller{

    /* ---------------------------- T E S T C A S E  S T A T U S  ---------------------------- */
    function Testcase_status(Request $request){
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
        if ($request->has('testcase_status_search_data')) {
            $testcase_status = Testcase_status::with('creator', 'updater')->where('testcase_status', 'like', '%' . $request->testcase_status_search_data . '%')->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->testcase_status_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->testcase_status_search_data . '%');
            })->paginate(10);
        }else{
            $testcase_status = Testcase_status::with('creator', 'updater')->paginate(10);
        }
        $totalTestcaseStatus = $testcase_status->total();
        if ($request->ajax()) {
            $testcase_status->getCollection()->transform(function ($tc_status) {
                $tc_status->encrypted_id = Crypt::encrypt($tc_status->testcase_status_id);
                return $tc_status;
            });

            return response()->json([
                'testcase_status' => $testcase_status,
                'totalTestcaseStatus' => $totalTestcaseStatus,
                'pagination' => (string) $testcase_status->appends(['testcase_status_search_data' => $request->testcase_status_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.testcases.status.status', compact('testcase_status', 'totalTestcaseStatus'));
    }
    function AddTestcaseStatus(Request $request){
        $validator = Validator::make($request->all(), [
            'testcase_status' => 'required',
        ],
        [
            'testcase_status.required' => 'Testcase Status is required.'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $testcase_status = new Testcase_status();
        $testcase_status->testcase_status = $request->testcase_status;
        $testcase_status->created_on = now();
        $testcase_status->created_by = Auth::id();;
        $testcase_status->save();
        // Redirect with a success message
        return redirect()->route('testcase.testcase_status')->with('success', 'Testcase Status added successfully!');
    }
    function EditTestcaseStatus($testcase_status_id,Request $request){
        try {
            $tcStatusEdit = Testcase_status::findOrFail($testcase_status_id);
            if ($request->isMethod('post')) {
                //$input = $request->all();                
                //dd($input);die;
                $validator = Validator::make($request->all(), [
                    'testcase_status_edit' => 'required',
                ],
                [
                    'testcase_status_edit.required' => 'Testcase Status is required.'
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                $tcStatusEdit->testcase_status = $request->testcase_status_edit;                
                $tcStatusEdit->updated_on = now();
                $tcStatusEdit->updated_by = Auth::id();
                $tcStatusEdit->save();
                return response()->json(['info' => 'Testcase Status updated successfully!']);
            }
            //$exeStatusData = Testcase_status::find($exe_status_id);
            $tcStatusData = Testcase_status::select('testcase_status_id', 'testcase_status')->where('testcase_status_id', $testcase_status_id)->first();
            return response()->json($tcStatusData);
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('testcase.testcase_status')->with('error', 'Invalid Testcase Status ID');
        }
    }
    function TestcaseStatusDelete(Request $request){
        $ids = $request->input('testcase_status_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $tcaseStatus = Testcase_status::find($decryptedId);
                if ($tcaseStatus) {
                    $tcaseStatus->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('testcase.testcase_status')->with('danger', 'Failed to delete some testcase status(es) due to invalid data.');
            }
        } 
        return redirect()->route('testcase.testcase_status')->with('danger', 'Selected testcase status(es) deleted successfully.');
    }
    /* ---------------------------- T E S T C A S E  S T A T U S  E N D S ---------------------------- */
    
    /* ---------------------------- T E S T C A S E  C A T E G O R Y ---------------------------- */
    function Testcase_categories(Request $request){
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
        if ($request->has('tcase_category_search_data')) {
            /*$testcase_categories = Testcase_category::where('tc_category', 'like', '%' . $request->tcase_category_search_data . '%')->orwhere('created_by', 'like', '%' . $request->tcase_category_search_data . '%')->paginate(3);*/
            $testcase_categories = Testcase_category::with('creator', 'updater')->where('tc_category', 'like', '%' . $request->tcase_category_search_data . '%')->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->tcase_category_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->tcase_category_search_data . '%');
            })->paginate(10);
        }else{
            //$testcase_categories = Testcase_category::paginate(3);
            $testcase_categories = Testcase_category::with('creator', 'updater')->paginate(10);
        }
        $totalTcaseCategory = $testcase_categories->total();
        if ($request->ajax()) {
            $testcase_categories->getCollection()->transform(function ($testcase_category) {
                $testcase_category->encrypted_id = Crypt::encrypt($testcase_category->tc_category_id );
                return $testcase_category;
            });

            return response()->json([
                'testcase_categories' => $testcase_categories,
                'totalTcaseCategory' => $totalTcaseCategory,
                'pagination' => (string) $testcase_categories->appends(['tcase_category_search_data' => $request->tcase_category_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.testcases.category.categories', compact('testcase_categories', 'totalTcaseCategory'));
    }
    function AddTcaseCategory(Request $request){
        $validator = Validator::make($request->all(), [
            'tc_category' => 'required',
        ],
        [
            'tc_category.required' => 'Testcase Category is required.'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $testcase_category = new Testcase_category();
        $testcase_category->tc_category = $request->tc_category;
        $testcase_category->created_on = now();
        $testcase_category->created_by = Auth::id();
        $testcase_category->save();
        // Redirect with a success message
        return redirect()->route('testcase.testcase_category')->with('success', 'Testcase Category added successfully!');
    }
    function EditTcaseCategory($tc_category_id,Request $request){
        try {
            $tcasecatEdit = Testcase_category::findOrFail($tc_category_id);
            if ($request->isMethod('post')) {
                //$input = $request->all();                
                //dd($input);die;
                $validator = Validator::make($request->all(), [
                    'tc_category_name' => 'required',
                ],
                [
                    'tc_category_name.required' => 'Testcase Category is required.'
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                $tcasecatEdit->tc_category = $request->tc_category_name;                
                $tcasecatEdit->updated_on = now();
                $tcasecatEdit->updated_by = Auth::id();
                $tcasecatEdit->save();
                return response()->json(['info' => 'Testcase Category updated successfully!']);
            }
            //$tcaseCategoryData = Testcase_category::find($tc_category_id);
            $tcaseCategoryData = Testcase_category::select('tc_category_id','tc_category')->where('tc_category_id', $tc_category_id)->first();
            return response()->json($tcaseCategoryData);
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('testcase.testcase_category')->with('error', 'Invalid Testcase Category ID');
        }
    }
    function TcaseCategoryDelete(Request $request){
        $ids = $request->input('tc_category_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $tcaseCategory = Testcase_category::find($decryptedId);
                if ($tcaseCategory) {
                    $tcaseCategory->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('testcase.testcase_category')->with('danger', 'Failed to delete some testcase category(s) due to invalid data.');
            }
        } 
        return redirect()->route('testcase.testcase_category')->with('danger', 'Selected testcase category(s) deleted successfully.');
    }
    /* ---------------------------- T E S T C A S E  C A T E G O R Y  E N D S ---------------------------- */

    /* ---------------------------- T E S T C A S E  P R I O R I T Y ---------------------------- */
    function Testcase_priorities(Request $request){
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
        if ($request->has('tcase_priority_search_data')) {
            /*$testcase_priorities = Testcase_priority::where('tcase_priority', 'like', '%' . $request->tcase_priority_search_data . '%')->orwhere('created_by', 'like', '%' . $request->tcase_priority_search_data . '%')->paginate(3);*/
            $testcase_priorities = Testcase_priority::with('creator', 'updater')->where('tcase_priority', 'like', '%' . $request->tcase_priority_search_data . '%')->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->tcase_priority_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->tcase_priority_search_data . '%');
            })->paginate(5);
        }else{
            //$testcase_priorities = Testcase_priority::paginate(3);
            $testcase_priorities = Testcase_priority::with('creator', 'updater')->paginate(5);
        }
        $totalTcasePriority = $testcase_priorities->total();
        if ($request->ajax()) {
            $testcase_priorities->getCollection()->transform(function ($testcase_priority) {
                $testcase_priority->encrypted_id = Crypt::encrypt($testcase_priority->tcase_pri_id);
                return $testcase_priority;
            });

            return response()->json([
                'testcase_priorities' => $testcase_priorities,
                'totalTcasePriority' => $totalTcasePriority,
                'pagination' => (string) $testcase_priorities->appends(['tcase_priority_search_data' => $request->tcase_priority_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.testcases.priority.priorities', compact('testcase_priorities', 'totalTcasePriority'));
    }
    function AddTcasePriority(Request $request){
        $validator = Validator::make($request->all(), [
            'tcase_priority' => 'required',
        ],
        [
            'tcase_priority.required' => 'Testcase Priority is required.'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $testcase_priority = new Testcase_priority();
        $testcase_priority->tcase_priority = $request->tcase_priority;
        $testcase_priority->created_on = now();
        $testcase_priority->created_by = Auth::id();
        $testcase_priority->save();
        // Redirect with a success message
        return redirect()->route('testcase.testcase_priority')->with('success', 'Testcase Prioroty added successfully!');
    }
    function EditTcasePriority($tcase_pri_id,Request $request){
        try {
            $tcasePriorityEdit = Testcase_priority::findOrFail($tcase_pri_id);
            if ($request->isMethod('post')) {
                //$input = $request->all();                
                //dd($input);die;
                $validator = Validator::make($request->all(), [
                    'tcase_priority_edit' => 'required',
                ],
                [
                    'tcase_priority_edit.required' => 'Testcase Priority is required.'
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                $tcasePriorityEdit->tcase_priority = $request->tcase_priority_edit;                
                $tcasePriorityEdit->updated_on = now();
                $tcasePriorityEdit->updated_by = Auth::id();
                $tcasePriorityEdit->save();
                return response()->json(['info' => 'Testcase Category updated successfully!']);
            }
            //$tcasePriorityData = Testcase_priority::find($tcase_pri_id);
            $tcasePriorityData = Testcase_priority::select('tcase_pri_id', 'tcase_priority')->where('tcase_pri_id', $tcase_pri_id)->first();
            return response()->json($tcasePriorityData);
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('testcase.testcase_priority')->with('error', 'Invalid Testcase Priority ID');
        }
    }
    function TcasePriorityDelete(Request $request){
        $ids = $request->input('tcase_pri_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $tcasePriority = Testcase_priority::find($decryptedId);
                if ($tcasePriority) {
                    $tcasePriority->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('testcase.testcase_priority')->with('danger', 'Failed to delete some testcase priority(s) due to invalid data.');
            }
        } 
        return redirect()->route('testcase.testcase_priority')->with('danger', 'Selected testcase priority(s) deleted successfully.');
    }
    /* ---------------------------- T E S T C A S E  P R I O R I T Y  E N D S ---------------------------- */
    /* ---------------------------- T E S T C A S E ----------------------------- */
    function Testcases(Request $request){
        //echo "<pre>";print_r($_POST);echo "</pre>";die;
        $user = Auth::user();
        $role = $user->role->role_name;
        $clicked_menu = $request->input('clicked_menu');
        $clicked_submenu = $request->input('clicked_submenu');
        $priority = $request->input('priority');
        $search = $request->input('testcase_search_data');

        //$getTesterRoleId = Role::where('role_name',array('Tester','tester'));
        //$getTesterRoleId = Role::whereIn('role_name', ['Tester', 'tester'])->get();
        $getTesterRoleId = Role::whereIn('role_name', ['Tester', 'tester'])->pluck('role_id');

        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];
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
        //$testcasesQuery = Testcase::with('projects','project_modules','testcase_categories','testcase_priorities','	testcase_status');

        // Define role variations for Administrator and Project Manager
        $adminVariations = ['Administrator', 'administrator', 'ADMINISTRATOR', 'Admin', 'admin', 'ADMIN'];
        $pmVariations = ['Project Manager', 'Project manager', 'PROJECT MANAGER', 'project Manager', 'project manager'];
        $allowedRoles = array_merge($adminVariations, $pmVariations);

        /*if (in_array(strtolower($role), array_map('strtolower', $allowedRoles))) {
            $testcasesQuery = Testcase::query()->with(['creator', 'updater'])->select([
                'testcases.test_case_id',
                'testcases.testcase_number',
                'testcases.test_case_title',
                'testcases.test_case_desc',
                'testcases.testcase_version',
                'testcases.created_on',
                'testcases.created_by',
                'testcases.updated_on',
                'testcases.updated_by',
                'testcases.expected_execution_date',
                'projects.project_id',
                'projects.project_name',
                'project_modules.module_name',
                'testcase_categories.tc_category',
                'testcase_priorities.tcase_priority',
                'testcase_status.testcase_status',
                \DB::raw('(SELECT COUNT(*) FROM testcase_attachments WHERE testcase_attachments.test_case_id = testcases.test_case_id) as attachments_count')
            ])->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
            ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
            ->leftJoin('testcase_categories','testcase_categories.tc_category_id','=','testcases.testcase_category')
            ->leftJoin('testcase_priorities','testcase_priorities.tcase_pri_id','=','testcases.testcase_priority')
            ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','testcases.testcase_status_id');
        }else{  
             
        }*/
        $baseQuery = Testcase::query()
            ->with(['creator', 'updater'])
            ->select([
                'testcases.test_case_id',
                'testcases.testcase_number',
                'testcases.test_case_title',
                'testcases.test_case_desc',
                'testcases.testcase_version',
                'testcases.created_on',
                'testcases.created_by',
                'testcases.updated_on',
                'testcases.updated_by',
                'testcases.insert_mode',
                'testcases.expected_execution_date',
                'projects.project_id',
                'projects.project_name',
                'project_modules.module_name',
                'testcase_categories.tc_category',
                'testcase_priorities.tcase_priority',
                'testcase_status.testcase_status',
                DB::raw('(SELECT COUNT(*) FROM testcase_attachments WHERE testcase_attachments.test_case_id = testcases.test_case_id) as attachments_count')
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
            ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
            ->leftJoin('testcase_categories', 'testcase_categories.tc_category_id', '=', 'testcases.testcase_category')
            ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcases.testcase_priority')
            ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id');

        // Check if the user's role matches Administrator or Project Manager (case-insensitive)
        if (in_array(strtolower($role), array_map('strtolower', $allowedRoles))) {
            $testcasesQuery = clone $baseQuery;
        } else {
            // For other roles, apply additional filtering
            $testcasesQuery = clone $baseQuery;

            // Handle Tester role 
            if ($sess_role_id == $getTesterRoleId[0]) {
                $testcasesQuery->leftJoin('project_assignment', function ($join) use ($user, $sess_role_id) {
                    $join->on('project_assignment.project_id', '=', 'testcases.project_id')
                         ->on('project_assignment.project_module_id', '=', 'testcases.module_id')
                         ->where('project_assignment.role_id', $sess_role_id)
                         ->where('project_assignment.user_id', $user->user_id);
                })->whereNotNull('project_assignment.project_assignment_id');
            } else {
                // For other roles, restrict to testcases created by the user
                $testcasesQuery->where('testcases.created_by', $user->user_id);
            }
        }        

        // Apply project_id filter from session
        if ($session_projectId !== 'All' && !is_null($session_projectId)) {
            $testcasesQuery->where('testcases.project_id', $session_projectId);
        }

        if ($search) {
            $testcasesQuery->where(function ($query) use ($search) {
                $query->where('testcases.testcase_number', 'like', '%' . $search . '%')
                      ->orWhere('testcases.test_case_title', 'like', '%' . $search . '%')
                      ->orWhere('testcases.test_case_desc', 'like', '%' . $search . '%')
                      ->orWhere('projects.project_name', 'like', '%' . $search . '%')
                      ->orWhere('project_modules.module_name', 'like', '%' . $search . '%')
                      ->orWhere('testcase_categories.tc_category', 'like', '%' . $search . '%')
                      ->orWhere('testcase_priorities.tcase_priority', 'like', '%' . $search . '%')
                      ->orWhere('testcase_status.testcase_status', 'like', '%' . $search . '%');

            });
        }

        $testcasePriprities = Testcase_priority::get();
        $priority_arr=array();
        foreach($testcasePriprities as $priorty){
            array_push($priority_arr,$priorty->tcase_pri_id);
        }
        //echo "<pre>";print_r($priority_arr);echo "</pre>";
        if ($priority && in_array($priority, $priority_arr)) {            
            $testcasesQuery->where('testcase_priorities.tcase_pri_id', $priority);
        }
        //$testcasesQuery->orderBy('test_case_id')->orderBy('testcase_number');
        $testcasesQuery->orderBy('testcases.test_case_id')
                       ->orderBy('testcases.testcase_number');
        $totalTestcases = $testcasesQuery->count();
        $testcases = $testcasesQuery->paginate(10);    
        if ($request->ajax()) {
            $testcases->getCollection()->transform(function ($testcase) {
                $testcase->encrypted_id = Crypt::encrypt($testcase->test_case_id);
                return $testcase;
            });
            return response()->json([
                'totalTestcases' => $totalTestcases,
                'pagination' => (string) $testcases->appends(['testcase_search_data' => $request->testcase_search_data,
                'priority' => $priority, 
                'search' => $search])->links(),
                'testcases' => $testcases,
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view,
                'role' => $role,
            ]);
        }
        return view('admin.testcases.cases.testcases',compact('testcases','totalTestcases','testcasePriprities','role'));
    }
    function AddTestcase(Request $request){
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'project_id' => 'required',
                'module_id' => 'required',
                'test_case_title' => 'required',
                'testcase_version' => 'required',
                'testcase_category' => 'required',
                'testcase_priority' => 'required',
                'testcase_pre_condition' => 'required',
                'testcase_expected_result' => 'required',
                'expected_execution_date' => 'required',
                'file.*' => 'nullable|file|mimes:jpg,jpeg,png',
            ],
            [
                'project_id.required' => 'Project selection is required.',
                'module_id.required' => 'Module selection is required.',
                'test_case_title.required' => 'Testcase title is required.',
                'testcase_version.required' => 'Testcase version is required.',
                'testcase_category.required' => 'Testcase category is required.',
                'testcase_priority.required' => 'Testcase priority is required.',
                'testcase_pre_condition.required' => 'Testcase pre-condition is required.',
                'testcase_expected_result.required' => 'Testcase expected is required.',
                'expected_execution_date.required' => 'Execution Expected Date is required.',
                'file.*.mimes' => 'Only JPG, JPEG, and PNG files are allowed.',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // single file upload //
            /*if ($request->hasFile('file') && $request->file('file')->isValid()) {
                $testcaseAttachmentDir = public_path('images/testcase_attachments');
                if (!File::exists($testcaseAttachmentDir)) {
                    //\Log::info('Creating main directory: ' . $testcaseAttachmentDir);
                    File::makeDirectory($testcaseAttachmentDir, 0755, true);                
                }

                $image = $request->file('file');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move($testcaseAttachmentDir, $imageName);
                $testcase->	testcase_attachment = 'testcase_attachments/' . $imageName;
            }*/            

            $getTestcaseStatus = Testcase_status::where('testcase_status','New')->get();
            $new_status_id = $getTestcaseStatus->first()->testcase_status_id;
            // Fetch project and module names
            $project = Project::find($request->project_id);
            $module = ProjectModule::find($request->module_id);

            if (!$project || !$module) {
                return response()->json(['errors' => ['project_id' => ['Invalid project or module.']]], 422);
            }

            $projectName = $project->project_name;
            $moduleName = $module->module_name;

            // Generate project initials
            $projectInitial = '';
            if (strpos($projectName, ' ') !== false) {
                $words = explode(' ', trim($projectName));
                foreach ($words as $word) {
                    if (!empty($word)) {
                        $projectInitial .= strtoupper($word[0]);
                    }
                }
            } else {
                $projectInitial = ucfirst(strtolower($projectName));
            }

            // Generate module initials
            $moduleInitial = '';
            if (strpos($moduleName, ' ') !== false) {
                $words = explode(' ', trim($moduleName));
                foreach ($words as $word) {
                    if (!empty($word)) {
                        $moduleInitial .= strtoupper($word[0]);
                    }
                }
            } else {
                $moduleInitial = ucfirst(strtolower($moduleName));
            }

            // Generate testcase number
            $lastTestcase = Testcase::where('project_id', $request->project_id)
                ->where('module_id', $request->module_id)
                ->orderBy('testcase_number', 'desc')
                ->first();

            $number = '001'; // Default for first test case
            if ($lastTestcase && preg_match('/_(\d{3})$/', $lastTestcase->testcase_number, $matches)) {
                $lastNumber = (int)$matches[1];
                $number = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT); // Increment and pad to 3 digits
            }

            // Construct testcase_number
            $testcaseNumber = "TC_{$projectInitial}_{$moduleInitial}_{$number}";
            $testcase = new Testcase();
            $testcase->testcase_number = $testcaseNumber;
            $testcase->project_id = $request->project_id;
            $testcase->module_id = $request->module_id;
            $testcase->test_case_title = $request->test_case_title;
            $testcase->testcase_version = $request->testcase_version;
            $testcase->expected_execution_date = $request->expected_execution_date;
            $testcase->testcase_category = $request->testcase_category;
            $testcase->testcase_priority = $request->testcase_priority;
            $testcase->testcase_pre_condition = $request->testcase_pre_condition;
            $testcase->testcase_expected_result = $request->testcase_expected_result;
            $testcase->testcase_status_id = $new_status_id;
            $testcase->created_on = now();
            $testcase->created_by = Auth::id();
            $testcase->save();

            $lastInsertedId = $testcase->test_case_id;
            if ($request->filled('testcase_comment')) {                
                $testcase_comments = new Testcase_comment();
                $testcase_comments->test_case_id =  $lastInsertedId;
                $testcase_comments->testcase_comment = $request->testcase_comment;
                $testcase_comments->comment_by = Auth::id();
                $testcase_comments->comment_datetime = now();
                $testcase_comments->created_by = Auth::id();
                $testcase_comments->created_on = now();
                $testcase_comments->save();
            }
        // Process file uploads
        $uploadedPaths = [];
        if ($request->hasFile('file')) {
            $testcaseAttachmentDir = public_path('images/testcase_attachments/');
            if (!File::exists($testcaseAttachmentDir)) {
                //Log::info('Creating directory: ' . $testcaseAttachmentDir);
                File::makeDirectory($testcaseAttachmentDir, 0755, true);
            }
            try {
                foreach ($request->file('file') as $file) {
                    if ($file->isValid()) { // Add validation check
                        $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        
                        $filePath = $testcaseAttachmentDir . '/' . $imageName;
                        //Log::info('Processing file: ' . $imageName);
                        // Move the file
                        if ($file->move($testcaseAttachmentDir, $imageName)) {
                            //Log::info('File moved successfully: ' . $imageName);
                            $relativePath = 'testcase_attachments/' . $imageName;
                            $uploadedPaths[] = $relativePath;
                            // Store in testcase_attachments table
                            $testcase_attachments = new TestcaseAttachment();
                            $testcase_attachments->test_case_id = $lastInsertedId;                        
                            $testcase_attachments->testcase_attachment = 'testcase_attachments/' . $imageName;
                            $testcase_attachments->attached_by = Auth::id();
                            $testcase_attachments->attached_on = now();
                            $testcase_attachments->created_by = Auth::id();
                            $testcase_attachments->created_on = now();
                            $testcase_attachments->save();
                        } else {
                            //Log::error('Failed to move file: ' . $imageName);
                        }
                    } else {
                        //Log::error('Invalid file: ' . $file->getClientOriginalName());
                    }
                }
            } catch (\Exception $e) {
                //Log::error('File upload error: ' . $e->getMessage());
                return response()->json(['errors' => ['file' => 'Failed to move files: ' . $e->getMessage()]], 500);
            }
        }
            // Redirect with a success message
            return redirect()->route('testcase.testcases')->with('success', 'Testcase added successfully!');
        }
        $activeProjects = Project::has('modules')->where('project_status', 1)->get();
        $testcaseCategories = Testcase_category::get();
        $testcasePriprities = Testcase_priority::get();
        return view('admin.testcases.cases.addTestcase',compact('activeProjects','testcaseCategories','testcasePriprities'));
    }
    function EditTestcase($test_case_id,Request $request){
        try {
            $test_case_id = Crypt::decrypt($test_case_id);
            $testcaseEdit = Testcase::query()->with(['comments', 'attachments','commentsUpdate'])->select(['testcases.*','projects.project_id',
                'projects.project_name',
                'project_modules.module_name',
                'testcase_categories.tc_category',
                'testcase_priorities.tcase_priority',
                'testcase_status.testcase_status',    
                'testcase_comments.testcase_comment',
                'testcase_comments.comment_by as comment_by',
                'testcase_comments.comment_datetime as comment_datetime',  
                DB::raw('(SELECT COUNT(*) FROM testcase_attachments WHERE testcase_attachments.test_case_id = testcases.test_case_id) as attachments_count'),     
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
            ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
            ->leftJoin('testcase_categories','testcase_categories.tc_category_id','=','testcases.testcase_category')
            ->leftJoin('testcase_priorities','testcase_priorities.tcase_pri_id','=','testcases.testcase_priority')
            ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','testcases.testcase_status_id')
            ->leftJoin('testcase_comments','testcase_comments.test_case_id','=','testcases.test_case_id')->findOrFail($test_case_id);
            if ($request->isMethod('post')) {
                //echo "<pre>";print_r($_POST);echo "</pre>";
                $validator = Validator::make($request->all(), [
                    'test_case_title' => 'required',
                    'testcase_version' => 'required',
                    'testcase_category' => 'required',
                    'testcase_priority' => 'required',
                    'testcase_pre_condition' => 'required',
                    'testcase_expected_result' => 'required',
                    'expected_execution_date' => 'required',
                    'file.*' => 'nullable|file|mimes:jpg,jpeg,png',
                ],
                [
                    'test_case_title.required' => 'Testcase title is required.',
                    'testcase_version.required' => 'Testcase version is required.',
                    'testcase_category.required' => 'Testcase category is required.',
                    'testcase_priority.required' => 'Testcase priority is required.',
                    'testcase_pre_condition.required' => 'Testcase pre-condition is required.',
                    'testcase_expected_result.required' => 'Testcase expected is required.',
                    'expected_execution_date.required' => 'Execution Expected Date is required.',
                    'file.*.mimes' => 'Only JPG, JPEG, and PNG files are allowed.',
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
    
                $testcaseEdit->test_case_title = $request->test_case_title;
                $testcaseEdit->test_case_desc = $request->test_case_desc;
                $testcaseEdit->testcase_version = $request->testcase_version;
                $testcaseEdit->expected_execution_date = $request->expected_execution_date;
                $testcaseEdit->testcase_category = $request->testcase_category;
                $testcaseEdit->testcase_priority = $request->testcase_priority;
                $testcaseEdit->testcase_pre_condition = $request->testcase_pre_condition;
                $testcaseEdit->testcase_expected_result = $request->testcase_expected_result;
                $testcaseEdit->updated_on = now();
                $testcaseEdit->updated_by =  Auth::id();
                $testcaseEdit->save();

                if ($request->filled('testcase_comment')) {
                    $testcase_comments = new Testcase_comment();
                    $testcase_comments->test_case_id =  $test_case_id;
                    $testcase_comments->testcase_comment = $request->testcase_comment;
                    $testcase_comments->comment_by = Auth::id();
                    $testcase_comments->comment_datetime = now();
                    $testcase_comments->created_by = Auth::id();
                    $testcase_comments->created_on = now();
                    $testcase_comments->save();
                }

                $uploadedPaths = [];
                if ($request->hasFile('file')) {
                    $testcaseAttachmentDir = public_path('images/testcase_attachments/');
                    if (!File::exists($testcaseAttachmentDir)) {
                        Log::info('Creating directory: ' . $testcaseAttachmentDir);
                        File::makeDirectory($testcaseAttachmentDir, 0755, true);
                    }
                    try {
                        foreach ($request->file('file') as $file) {
                            if ($file->isValid()) { // Add validation check
                                $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                                
                                $filePath = $testcaseAttachmentDir . '/' . $imageName;
                                Log::info('Processing file: ' . $imageName);
                                // Move the file
                                if ($file->move($testcaseAttachmentDir, $imageName)) {
                                    Log::info('File moved successfully: ' . $imageName);
                                    $relativePath = 'testcase_attachments/' . $imageName;
                                    $uploadedPaths[] = $relativePath;
                                    // Store in testcase_attachments table
                                    $testcase_attachments = new TestcaseAttachment();
                                    $testcase_attachments->test_case_id = $test_case_id;                        
                                    $testcase_attachments->testcase_attachment = 'testcase_attachments/' . $imageName;
                                    $testcase_attachments->attached_by = Auth::id();
                                    $testcase_attachments->attached_on = now();
                                    $testcase_attachments->created_by = Auth::id();
                                    $testcase_attachments->created_on = now();
                                    $testcase_attachments->save();
                                } else {
                                    Log::error('Failed to move file: ' . $imageName);
                                }
                            } else {
                                Log::error('Invalid file: ' . $file->getClientOriginalName());
                            }
                        }
                    } catch (\Exception $e) {
                        Log::error('File upload error: ' . $e->getMessage());
                        return response()->json(['errors' => ['file' => 'Failed to move files: ' . $e->getMessage()]], 500);
                    }
                }
                return redirect()->route('testcase.testcases')->with('info', 'Testcase updated successfully!');
            }
            $activeProjects = Project::has('modules')->where('project_status', 1)->get();
            $testcaseCategories = Testcase_category::get();
            $testcasePriprities = Testcase_priority::get();
            return view('admin.testcases.cases.editTestcase', compact('testcaseEdit','activeProjects','testcaseCategories','testcasePriprities'));
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('testcase.testcases')->with('error', 'Invalid Testcase ID');
        }
    }
    function ViewTestcase($test_case_id){
        $test_case_id = Crypt::decrypt($test_case_id);
        $testcaseView = Testcase::query()->with('creator', 'updater','tcase_commenter')->select([
            'testcases.*',
            'projects.project_id',
            'projects.project_name',
            'project_modules.module_name',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcase_status.testcase_status',    
            'testcase_comments.testcase_comment',
            'testcase_comments.comment_by as comment_by',
            'testcase_comments.comment_datetime as comment_datetime',  
            DB::raw('(SELECT COUNT(*) FROM testcase_attachments WHERE testcase_attachments.test_case_id = testcases.test_case_id) as attachments_count'),     
        ])
        ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('testcase_categories','testcase_categories.tc_category_id','=','testcases.testcase_category')
        ->leftJoin('testcase_priorities','testcase_priorities.tcase_pri_id','=','testcases.testcase_priority')
        ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','testcases.testcase_status_id')
        ->leftJoin('testcase_comments','testcase_comments.test_case_id','=','testcases.test_case_id')
        ->findOrFail($test_case_id);
        $testcaseComments = Testcase::findOrFail($test_case_id)->comments()->with('commenter')->get();
        $testcaseExpDates = TestcaseExpDate::where('test_case_id', $test_case_id)->with('datechanger')->get();
        return view('admin.testcases.cases.viewTestcase', compact('testcaseView','testcaseComments','testcaseExpDates'));
    }
    public function TestcaseDelete(Request $request){
        $ids = $request->input('test_case_ids', []); 
        if (empty($ids)) {
            return redirect()->route('testcase.testcases')->with('danger', 'No test cases selected for deletion.');
        }
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $testcase = Testcase::find($decryptedId);
                if ($testcase) {
                    Testcase_comment::where('test_case_id', $decryptedId)->delete();
                    $attachments = TestcaseAttachment::where('test_case_id', $decryptedId)->get();
                    foreach ($attachments as $attachment) {
                        $filePath = public_path('images/' . $attachment->testcase_attachment);
                        if (file_exists($filePath)) {
                            unlink($filePath);
                        }
                        $attachment->delete();
                    }
                    $testcase->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('testcase.testcases')->with('danger', 'Failed to delete some test case(s) due to invalid data.');
            } catch (\Exception $e) {
                return redirect()->route('testcase.testcases')->with('danger', 'Failed to delete some test case(s): ' . $e->getMessage());
            }
        }
        return redirect()->route('testcase.testcases')->with('success', 'Selected test case(s) deleted successfully.');
    }
    function ViewTestcaseAttachment($test_case_id,Request $request){
        $getAttachment = TestcaseAttachment::where('test_case_id',$test_case_id)->get();
        return response()->json(['attchments'=>$getAttachment]);
    }
    function DeleteTestcaseAttachmentByID($testcase_attachment_id,Request $request){  
        $testcase_attachment_id = Crypt::decrypt($testcase_attachment_id);          
        try {
            $tcaseAttachment = TestcaseAttachment::findOrFail($testcase_attachment_id);
            $attachment = $tcaseAttachment->testcase_attachment;
            $test_case_id = $tcaseAttachment->test_case_id;
            if ($attachment) {
                $file_path = public_path('images/' . $attachment);
                if (file_exists($file_path)) {
                    unlink($file_path);
                } 
            }
            if ($tcaseAttachment) {
                $tcaseAttachment->delete();
            }
            return redirect()->route('testcase.editTestcase', ['test_case_id' => $test_case_id])->with('success', 'Attachment Deleted Successfully!');
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('testcase.editTestcase', ['test_case_id' => $test_case_id])->with('danger', 'Problem deleting attachment!');
        }        
    }
    function saveTCaseComment(Request $request){
        $tc_comment_id = $request->tc_comment_id;
        $testcase_commet = $request->testcase_commet;
        try {
            // Find the comment by tc_comment_id and update it
            $comment = Testcase_comment::findOrFail($tc_comment_id);
            $comment->testcase_comment = $testcase_commet;
            $comment->updated_by = Auth::id();
            $comment->updated_on = now();
            $comment->save();
    
            $updatedData = Testcase_comment::find($tc_comment_id);
            $updated_on = $updatedData->updated_on;
            $explode = explode(" ",$updated_on);
            $updt_date = date("d-m-Y",strtotime($explode[0]));
            $updt_time = date("h:i A",strtotime($explode[1]));
            // Return a success response
            return response()->json([
                'success' => true,
                'message' => 'Comment updated successfully',
                'update_date' => $updt_date,
                'update_time' => $updt_time,
            ]);
        } catch (\Exception $e) {
            // Return an error response
            return response()->json([
                'success' => false,
                'message' => 'Failed to update comment: ' . $e->getMessage(),
                'update_date'=>'',
                'update_time' => '',
            ], 500);
        }
    }
    function DeleteComment(Request $request){
        $tc_comment_id = $request->tc_comment_id;
        try {
            $tcase = Testcase_comment::findOrFail($tc_comment_id);
            if ($tcase) {
                $tcase->delete();
            }
            return response()->json([
                'success' => true,
                'message' => 'Comment deleted successfully',
            ]);
        }catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete comment: ' . $e->getMessage(),
            ], 500);
        }
    }
    function ChangeDate(Request $request){
        $test_case_id = $request->test_case_id;
        $expected_execution_date = $request->expected_execution_date;
        $getexpDate = Testcase::where('test_case_id',$test_case_id)->first();
        return response()->json([
            'getexpDate'=>$getexpDate
        ]);
    }
    function UpdateExpExeDate(Request $request){
        if ($request->isMethod('post')) {
            $testcaseid = $request->testcaseid;
            $getTestcase = Testcase::findOrFail($testcaseid);
            $hidden_old_date = $request->hidden_old_date;
            $changed_date = $request->changed_date;
            $reason = $request->reason;
            $validator = Validator::make($request->all(), [
                'changed_date' => 'required',
                'reason' => 'required',
            ],
            [
                'changed_date.required' => 'Expected execution date is required.',
                'reason.required' => 'Reason of changing expected execution date is required.',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $getTestcase->expected_execution_date = $changed_date;
            $getTestcase->save();

            $testcase_exp_dates = new TestcaseExpDate();
            $testcase_exp_dates->test_case_id =  $testcaseid;
            $testcase_exp_dates->old_date = $hidden_old_date;
            $testcase_exp_dates->changed_date = $changed_date;
            $testcase_exp_dates->reason = $reason;
            $testcase_exp_dates->created_by = Auth::id();
            $testcase_exp_dates->created_on = now();
            $testcase_exp_dates->save();
            //return redirect()->route('home')->with('success', 'Expected Execution Date Changed Successfully!');
            return redirect()->route('notifications')->with('success', 'Expected Execution Date Changed Successfully!');
        }
    }
    
    function SaveImportTCData(Request $request) {
        ini_set('memory_limit', '1024M'); // Temporary fix, optimize for production
        $validator = Validator::make($request->all(), [
            'importTC' => 'required|file|mimes:xls,xlsx|max:1024',
        ], [
            'importTC.required' => 'Please upload an excel file.',
            'importTC.file' => 'The uploaded file is invalid.',
            'importTC.mimes' => 'Only excel files (.xls or .xlsx) are allowed.',
            'importTC.max' => 'The file size must not exceed 1MB.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Load the Excel file
        $file = $request->file('importTC');
        $reader = IOFactory::createReaderForFile($file->getPathname());
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($file->getPathname());
        $sheet = $spreadsheet->getSheet(0);
        $data = $sheet->toArray();

        // Cache database queries
        $projects = Project::where('project_status', 1)->pluck('project_id', 'project_name')->toArray();
        $modules = ProjectModule::get()->groupBy('project_id')->map(function ($group) {
            return $group->pluck('project_module_id', 'module_name')->toArray();
        })->toArray();
        $categories = Testcase_category::pluck('tc_category_id', 'tc_category')->toArray();
        $priorities = Testcase_priority::pluck('tcase_pri_id', 'tcase_priority')->toArray();
        $new_status_id = Testcase_status::where('testcase_status', 'New')->first()->testcase_status_id;

        $nonExistingProjects = [];
        $nonExistingModules = [];
        $rowErrors = [];
        $testcasesToInsert = [];
        $commentsToInsert = [];
        $successfulRows = [];

        foreach ($data as $rowIndex => $row) {
            if ($rowIndex == 0) continue; // Skip header
            $excelRowNumber = $rowIndex + 1; // Excel row number (1-based)

            if (empty($row[0]) || empty($row[1]) ||  empty($row[2]) || empty($row[4]) || empty($row[5]) || empty($row[6]) || empty($row[7]) || empty($row[8]) || empty($row[9])) {
                $missingFields = [];
                if (empty($row[0])) $missingFields[] = 'Project Name';
                if (empty($row[1])) $missingFields[] = 'Project Module';
                if (empty($row[2])) $missingFields[] = 'Testcase Title';
                if (empty($row[4])) $missingFields[] = 'Testcase Category';
                if (empty($row[5])) $missingFields[] = 'Testcase Priority';
                if (empty($row[6])) $missingFields[] = 'Testcase Version';
                if (empty($row[7])) $missingFields[] = 'Expected Execution Date';
                if (empty($row[8])) $missingFields[] = 'Pre-Condition';
                if (empty($row[9])) $missingFields[] = 'Expected Result';
                $rowErrors[] = "Row $excelRowNumber: Missing required field(s): " . implode(', ', $missingFields);
                //Log::warning("Skipped import at row $rowIndex due to empty field", $row);
                Log::warning("Skipped row $excelRowNumber due to missing required field(s): " . implode(', ', $missingFields), $row);
                continue; // Skip this row, continue with the next
            }   

            $projectName = trim($row[0]);
            $moduleName = trim($row[1]);
            $testcaseTitle = trim($row[2]);
            $testcaseDesc = trim($row[3] ?? '');    // Optional field
            $testcaseCategory = trim($row[4]);
            $testcasePriority = trim($row[5]);
            $testcaseVersion = trim($row[6]);
            $expectedExecutionDate = trim($row[7]);
            $preCondition = trim($row[8]);
            $expectedResult = trim($row[9]);
            $comments = trim($row[10] ?? '');   // Optional field

            // Check project
            if (!isset($projects[$projectName])) {
                $nonExistingProjects[] = "Row $excelRowNumber: Project '$projectName' not found or inactive";
                Log::warning("Row $excelRowNumber: Project not found or inactive: $projectName");
                continue;
            }
            $projectId = $projects[$projectName];

            // Check module
            if (!isset($modules[$projectId][$moduleName])) {
                $nonExistingModules[] = "Row $excelRowNumber: Module '$moduleName' not found for project '$projectName'";
                Log::warning("Row $excelRowNumber: Module not found: $moduleName for project $projectName");
                continue;
            }
            $moduleId = $modules[$projectId][$moduleName];

            // Validate category
            if (!isset($categories[$testcaseCategory])) {
                $rowErrors[] = "Row $excelRowNumber: Category '$testcaseCategory' not found";
                Log::warning("Row $excelRowNumber: Category not found: $testcaseCategory");
                continue;
            }

            // Validate priority
            if (!isset($priorities[$testcasePriority])) {
                $rowErrors[] = "Row $excelRowNumber: Priority '$testcasePriority' not found";
                Log::warning("Row $excelRowNumber: Priority not found: $testcasePriority");
                continue;
            }

            // Generate project initials
            $projectInitial = '';
            if (strpos($projectName, ' ') !== false) {
                $words = explode(' ', trim($projectName));
                foreach ($words as $word) {
                    if (!empty($word)) {
                        $projectInitial .= strtoupper($word[0]);
                    }
                }
            } else {
                $projectInitial = ucfirst(strtolower($projectName));
            }

            // Generate module initials
            $moduleInitial = '';
            if (strpos($moduleName, ' ') !== false) {
                $words = explode(' ', trim($moduleName));
                foreach ($words as $word) {
                    if (!empty($word)) {
                        $moduleInitial .= strtoupper($word[0]);
                    }
                }
            } else {
                $moduleInitial = ucfirst(strtolower($moduleName));
            }

            // Generate testcase number
            $lastTestcase = Testcase::where('project_id', $projectId)
                ->where('module_id', $moduleId)
                ->orderBy('testcase_number', 'desc')
                ->first();

            $number = '001';
            if ($lastTestcase && preg_match('/_(\d{3})$/', $lastTestcase->testcase_number, $matches)) {
                $lastNumber = (int)$matches[1];
                $number = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            }
            $testcaseNumber = "TC_{$projectInitial}_{$moduleInitial}_{$number}";

            // Convert Excel date
            try {
                $date = Date::excelToDateTimeObject((float) $expectedExecutionDate);
                $formattedDate = $date->format('Y-m-d');
            } catch (\Exception $e) {
                $rowErrors[] = "Row $excelRowNumber: Invalid date format for '$expectedExecutionDate'";
                Log::warning("Row $excelRowNumber: Invalid date format: $expectedExecutionDate, Error: " . $e->getMessage());
                continue;
            }

            $testcasesToInsert[] = [
                'testcase_number' => $testcaseNumber,
                'project_id' => $projectId,
                'module_id' => $moduleId,
                'test_case_title' => $testcaseTitle,
                'test_case_desc' => $testcaseDesc,
                'testcase_version' => $testcaseVersion,
                'expected_execution_date' => $formattedDate,
                'testcase_category' => $categories[$testcaseCategory],
                'testcase_priority' => $priorities[$testcasePriority],
                'testcase_pre_condition' => $preCondition,
                'testcase_expected_result' => $expectedResult,
                'testcase_status_id' => $new_status_id,
                'insert_mode' => 'E',
                'created_on' => now(),
                'created_by' => Auth::id(),
            ];

            $successfulRows[] = $excelRowNumber;

            if ($comments) {
                $commentsToInsert[] = [
                    'test_case_id' => null, // Updated later
                    'testcase_comment' => $comments,
                    'comment_by' => Auth::id(),
                    'comment_datetime' => now(),
                    'created_by' => Auth::id(),
                    'created_on' => now(),
                ];
            }
        }   // foreach ends //

        // Insert valid test cases
        $response = ['message' => 'No test cases were imported.', 'errors' => []];
        if (!empty($testcasesToInsert)) {
            Testcase::insert($testcasesToInsert);

            // Update comments with testcase IDs
            if (!empty($commentsToInsert)) {
                $testcases = Testcase::whereIn('testcase_number', array_column($testcasesToInsert, 'testcase_number'))
                    ->pluck('test_case_id', 'testcase_number')
                    ->toArray();

                foreach ($commentsToInsert as $index => $comment) {
                    $testcaseNumber = $testcasesToInsert[$index]['testcase_number'];
                    $commentsToInsert[$index]['test_case_id'] = $testcases[$testcaseNumber] ?? null;
                }
                Testcase_comment::insert($commentsToInsert);
            }

            $response['message'] = 'Test cases imported successfully for rows: ' . implode(', ', $successfulRows);
            $response['redirect'] = route('testcase.testcases');
        }

        // Combine all errors
        $errorMessages = array_merge($nonExistingProjects, $nonExistingModules, $rowErrors);
        if (!empty($errorMessages)) {
            Log::error('Import completed with errors: ' . implode(', ', $errorMessages));
            $response['errors']['importTC'] = $errorMessages;
            $response['status'] = 'partial'; // Indicate partial success
            return response()->json($response, 200); // Use 200 to allow success with errors
        }
        return response()->json($response, 200);
    }

}
