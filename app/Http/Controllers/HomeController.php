<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;
use App\Models\Role;
use App\Models\Testcase;
use App\Models\Defect;
use App\Models\Defect_status;
use App\Models\Defect_type;
use App\Models\Execution;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\User;

class HomeController extends Controller{
    function index(Request $request){
        $user = Auth::user();
        $role = $user->role->role_name;
        $userSession = session('userSession');
        $session_user_id = $userSession['user']['user_id'];

        $resolve_from_date = $request->input('resolve_from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $resolve_to_date = $request->input('resolve_to_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        try {
            $resolve_from_date = Carbon::parse($resolve_from_date)->startOfDay()->format('Y-m-d');
            $resolve_to_date = Carbon::parse($resolve_to_date)->endOfDay()->format('Y-m-d');
        } catch (\Exception $e) {
            Log::error('Invalid date format', ['resolve_from_date' => $resolve_from_date, 'resolve_to_date' => $resolve_to_date, 'error' => $e->getMessage()]);
            $resolve_from_date = Carbon::now()->startOfMonth()->format('Y-m-d');
            $resolve_to_date = Carbon::now()->endOfMonth()->format('Y-m-d');
        }
        //echo $resolve_from_date;echo "<br/>";
        //echo $resolve_to_date;echo "<br/>";

        /*if(!empty($userSession['project_id'])){
            $session_project_id = $userSession['project_id'];
        }else{
            $session_project_id = 'All';
        }*/
        $session_project_id = isset($userSession['project_id']) ? $userSession['project_id'] : 'All';
        $sess_role_id = isset($userSession['user']['role_id']) ? $userSession['user']['role_id'] : null;
//        $sess_role_id = $userSession['user']['role_id'];      

        $getDeveloperRoleId = Role::whereIn('role_name', ['Developer', 'developer','DEVELOPER'])->pluck('role_id');

        $getTesterRoleId = Role::whereIn('role_name', ['Tester', 'tester', 'TESTER '])->pluck('role_id');

        $getProjMgrRoleId = Role::whereIn('role_name', ['Project Manager', 'project manager','PROJECT MANAGER'])->pluck('role_id');

        $today=date("Y-m-d");
        $query = Testcase::query()->select(['testcases.test_case_id','testcases.testcase_number','testcases.expected_execution_date','testcase_priorities.tcase_priority'])
        ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcases.testcase_priority')
        ->where('expected_execution_date', '<', $today)
        ->where('expected_execution_date', '!=', '');
        
        if($sess_role_id == $getTesterRoleId[0]){
            $query->leftJoin('project_assignment', function ($join) use ($user, $sess_role_id) {
                $join->on('project_assignment.project_id', '=', 'testcases.project_id')
                     ->on('project_assignment.project_module_id', '=', 'testcases.module_id')
                     ->where('project_assignment.role_id', $sess_role_id)
                     ->where('project_assignment.user_id', $user->user_id);
            })->whereNotNull('project_assignment.project_assignment_id');
        }
        
        $getNotResolvedDefectStatusId = Defect_status::whereIn('defect_status', ['Not Resolved', 'not resolved', 'NOT RESOLVED'])->pluck('defect_status_id');
        $not_resolved_status_id = $getNotResolvedDefectStatusId[0];

        // Build defect query
        $defectQuery = Defect::select([
            'defects.defect_id',
            'defects.defect_Code',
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
            'defects.assigned_by',
            'defects.resolve_by_dt',
            'assigner.name as assigner_name',
            'testcases.project_id',
            'assigner.user_photo',
        ])
        ->leftJoin('defect_severities', 'defect_severities.defect_sev_id', '=', 'defects.defect_severity')
        ->leftJoin('defect_priorities', 'defect_priorities.defect_pri_id', '=', 'defects.defect_priority')
        ->leftJoin('defect_status', 'defect_status.defect_status_id', '=', 'defects.defect_status')
        ->leftJoin('defect_types', 'defect_types.defect_type_id', '=', 'defects.defect_type')
        ->leftJoin('executions', 'defects.execution_id', '=', 'executions.execution_id')
        ->leftJoin('testcases', 'executions.test_case_id', '=', 'testcases.test_case_id')
        ->leftJoin('users as assigner', 'defects.assigned_by', '=', 'assigner.user_id')
        ->where('defect_status.defect_status_id','!=',$not_resolved_status_id)
        ->whereBetween('defects.resolve_by_dt', [$resolve_from_date, $resolve_to_date]);

        // Filter by assigned_to containing session_user_id
        /*$defectQuery->where(function ($query) use ($session_user_id) {
            $query->where('defects.assigned_to', (string)$session_user_id) // Cast to string for consistency
                ->orWhere('defects.assigned_to', 'LIKE', (string)$session_user_id . ',%')
                ->orWhere('defects.assigned_to', 'LIKE', '%,' . (string)$session_user_id . ',%')
                ->orWhere('defects.assigned_to', 'LIKE', '%,' . (string)$session_user_id);
        });*/
        $defectQuery->where(function ($query) use ($session_user_id) {
            $query->where('defects.assigned_to', (string)$session_user_id);;
        });

        // Filter by project_id if not 'All', allowing NULL project_id
        if ($session_project_id !== 'All') {
            $defectQuery->where(function ($query) use ($session_project_id) {
                $query->where('testcases.project_id', $session_project_id)
                    ->orWhereNull('testcases.project_id');
            });
        }
        $defects = $defectQuery->get()->groupBy('defect_status');

       //Log::info('defectQuery query = : ' . $defectQuery->toSql());
        $assignedProjQuery = ProjectAssignment::select([
            'project_assignment.user_id',
            'users.name',
            'users.user_photo'
        ])
        ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
        ->join('projects', 'project_assignment.project_id', '=', 'projects.project_id')
        ->where('project_assignment.project_id', $session_project_id)
        ->where('project_assignment.role_id', $getDeveloperRoleId[0])
        ->where('project_assignment.user_id','!=',$session_user_id)
        ->groupBy('project_assignment.user_id', 'users.name', 'project_assignment.project_id', 'project_assignment.role_id','users.user_photo')
        ->get();

        // Debug SQL (uncomment to inspect)
        //dd($defectQuery->toSql(), $defectQuery->getBindings());
/*        if($sess_role_id === $getDeveloperRoleId[0]){
            $def_sta_without_closing = Defect_status::whereNotIn('defect_status', ['Closed', 'closed', 'CLOSED'])->get();
        }else if($sess_role_id === $getProjMgrRoleId[0]){
            $defect_status = Defect_status::get();
        }
*/
        $def_sta_without_closing = Defect_status::whereNotIn('defect_status', ['Closed', 'closed', 'CLOSED','Not Resolved', 'not resolved', 'NOT RESOLVED'])->get();
        $defect_status = Defect_status::get();

        $dev_def_status = Defect_status::whereNotIn('defect_status', ['Not Resolved', 'not resolved', 'NOT RESOLVED'])->get();
        $defect_types = Defect_type::get();
        $getExpiredExecutionDate = $query->get();
        $totalExpiredTestcases = $getExpiredExecutionDate->count();

        $getClosedDefectStatusId = Defect_status::whereIn('defect_status', ['Closed', 'closed', 'CLOSED'])->pluck('defect_status_id');
        $close_id = $getClosedDefectStatusId[0];

        

        // counts boxes code //
        $assignedSessionUserProjects = ProjectAssignment::where('user_id', $session_user_id)
        ->distinct('project_id')
        ->count('project_id');

        $testcaseCount = Testcase::select('testcases.test_case_id')
        ->leftJoin('projects as p', 'p.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_assignment as pa', 'pa.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_assignment as pa1', function ($join) {
            $join->on('pa1.project_module_id', '=', 'testcases.module_id');
        })->where('pa1.user_id', $session_user_id)
        ->distinct()->count('testcases.test_case_id');


        $executionCount = Execution::select('executions.execution_id')
        ->leftJoin('testcases as tc', 'tc.test_case_id', '=', 'executions.test_case_id')
        ->leftJoin('defects as d', 'd.execution_id', '=', 'executions.execution_id')
        ->leftJoin('projects as p', 'p.project_id', '=', 'tc.project_id')
        ->leftJoin('project_assignment as pa', 'pa.project_id', '=', 'tc.project_id')
        ->leftJoin('project_assignment as pa1', 'pa1.project_module_id', '=', 'tc.module_id')
        ->where('pa1.user_id', $session_user_id)
        ->distinct()
        ->count('executions.execution_id');

        $executionPassCount = Execution::select('executions.execution_id')
        ->leftJoin('testcases as tc', 'tc.test_case_id', '=', 'executions.test_case_id')
        ->leftJoin('defects as d', 'd.execution_id', '=', 'executions.execution_id')
        ->leftJoin('projects as p', 'p.project_id', '=', 'tc.project_id')
        ->leftJoin('project_assignment as pa', 'pa.project_id', '=', 'tc.project_id')
        ->leftJoin('project_assignment as pa1', 'pa1.project_module_id', '=', 'tc.module_id')
        ->where('pa1.user_id', $session_user_id)
        ->where('executions.execution_status', 'Pass')
        ->distinct()
        ->count('executions.execution_id');

        $executionFailCount = Execution::select('executions.execution_id')
        ->leftJoin('testcases as tc', 'tc.test_case_id', '=', 'executions.test_case_id')
        ->leftJoin('defects as d', 'd.execution_id', '=', 'executions.execution_id')
        ->leftJoin('projects as p', 'p.project_id', '=', 'tc.project_id')
        ->leftJoin('project_assignment as pa', 'pa.project_id', '=', 'tc.project_id')
        ->leftJoin('project_assignment as pa1', 'pa1.project_module_id', '=', 'tc.module_id')
        ->where('pa1.user_id', $session_user_id)
        ->where('executions.execution_status', 'Fail')
        ->distinct()
        ->count('executions.execution_id');

        $defectcount = Defect::select('defects.defect_id')
            ->leftJoin('executions as ex', 'ex.execution_id', '=', 'defects.execution_id')
            ->leftJoin('testcases', 'ex.test_case_id', '=', 'testcases.test_case_id')
            ->leftJoin('project_assignment as p1', 'p1.project_id', '=', 'testcases.project_id')
            ->leftJoin('project_assignment as p2', 'p2.project_module_id', '=', 'testcases.module_id')
            ->where('p2.user_id', $session_user_id)
            ->whereBetween('defects.resolve_by_dt', [$resolve_from_date, $resolve_to_date])
            ->distinct()
            ->count('defects.defect_id');

        //Log::info('tc query: ' . $testcaseCount->toSql());
        // counts boxes code ends //

        $closedDefectsCount = Defect::join('defect_status', 'defect_status.defect_status_id', '=', 'defects.defect_status')->where('defect_status.defect_status', 'Closed')->count();

        $closed_inprogress_from_date = $request->input('closed_inprogress_from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $closed_inprogress_to_date = $request->input('closed_inprogress_to_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        try {
            $closed_inprogress_from_date = Carbon::parse($closed_inprogress_from_date)->startOfDay()->format('Y-m-d');
            $closed_inprogress_to_date = Carbon::parse($closed_inprogress_to_date)->endOfDay()->format('Y-m-d');
        } catch (\Exception $e) {
            Log::error('Invalid date format', ['closed_inprogress_from_date' => $closed_inprogress_from_date, 'closed_inprogress_to_date' => $closed_inprogress_to_date, 'error' => $e->getMessage()]);
            $closed_inprogress_from_date = Carbon::now()->startOfMonth()->format('Y-m-d');
            $closed_inprogress_to_date = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $getResolvedInprocessBugsIssue = Defect::query()->select([
            'defects.defect_id',
            'defects.defect_Code',
            'defects.defect_title',
            'defect_severities.defect_severity',
            'defect_priorities.defect_priority',
            'defect_status.defect_status',
            'defect_types.defect_type',
            'creator.name as working_developer',
            'defects.execution_id'
        ])
        ->leftJoin('defect_severities as defect_severities', 'defect_severities.defect_sev_id', '=', 'defects.defect_severity')
        ->leftJoin('defect_priorities as defect_priorities', 'defect_priorities.defect_pri_id', '=', 'defects.defect_priority')
        ->leftJoin('defect_status as defect_status', 'defect_status.defect_status_id', '=', 'defects.defect_status')
        ->leftJoin('users as creator', 'defects.assigned_to', '=', 'creator.user_id')
        ->leftJoin('defect_types as defect_types', 'defect_types.defect_type_id', '=', 'defects.defect_type')
        ->whereIn('defect_status.defect_status', ['In Progress', 'Closed', 'Not resolved'])
        ->where(function ($query) use ($closed_inprogress_from_date, $closed_inprogress_to_date) {
            $query->whereBetween('defects.defect_inprogress_dt', [$closed_inprogress_from_date, $closed_inprogress_to_date])
                ->orWhereBetween('defects.defect_closing_date', [$closed_inprogress_from_date, $closed_inprogress_to_date]);
        })->get();
        
        if ($request->ajax()) {
            $getResolvedInprocessBugsIssue->transform(function ($resbugs) {
                $resbugs->encrypted_defect_id = Crypt::encrypt($resbugs->defect_id);
                $resbugs->encrypted_execution_id = Crypt::encrypt($resbugs->execution_id);
                return $resbugs;
            });
            return response()->json([
                'getExpiredExecutionDate'=>$getExpiredExecutionDate,
                'totalExpiredTestcases'=>$totalExpiredTestcases,
                'assignedSessionUserProjects'=>$assignedSessionUserProjects,
                'testcaseCount'=>$testcaseCount,
                'executionCount'=>$executionCount,
                'executionPassCount'=>$executionPassCount,
                'executionFailCount'=>$executionFailCount,
                'defectcount'=>$defectcount,
                'role' => $role,
                'defect_status' => $defect_status,
                'def_sta_without_closing' => $def_sta_without_closing,
                'defect_types' => $defect_types,
                'defects' => $defects,
                'resolve_from_date'=>$resolve_from_date,
                'resolve_to_date'=>$resolve_to_date,
                'close_id'=>$close_id,
                'getResolvedInprocessBugsIssue'=>$getResolvedInprocessBugsIssue,
                'closedDefectsCount'=>$closedDefectsCount,
                'dev_def_status'=>$dev_def_status,
                'not_resolved_status_id'=>$not_resolved_status_id
            ]);        
        }
        return view('user_views.home',compact('getExpiredExecutionDate','totalExpiredTestcases','role','defect_status','def_sta_without_closing','defect_types','defects','assignedProjQuery','assignedSessionUserProjects','testcaseCount','executionCount','executionPassCount','executionFailCount','defectcount','resolve_from_date','resolve_to_date','close_id','getResolvedInprocessBugsIssue','closedDefectsCount','dev_def_status','not_resolved_status_id'));
    }
    function Board(Request $request){
        $user = Auth::user();
        $role = $user->role->role_name;
        $session_role_id = $user->role->role_id;
        $sess_user_id = $user->user_id;

        $getProjMgrRoleId = Role::whereIn('role_name', ['Project Manager','project manager','project Manager','Project manager','PROJECT MANAGER'])->pluck('role_id');

        $resolve_from_date = $request->input('resolve_from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $resolve_to_date = $request->input('resolve_to_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        try {
            $resolve_from_date = Carbon::parse($resolve_from_date)->startOfDay()->format('Y-m-d');
            $resolve_to_date = Carbon::parse($resolve_to_date)->endOfDay()->format('Y-m-d');
        } catch (\Exception $e) {
            Log::error('Invalid date format', ['resolve_from_date' => $resolve_from_date, 'resolve_to_date' => $resolve_to_date, 'error' => $e->getMessage()]);
            $resolve_from_date = Carbon::now()->startOfMonth()->format('Y-m-d');
            $resolve_to_date = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        if($session_role_id == $getProjMgrRoleId[0]){        
            $queryProjMgr = Defect::select(
                'defects.*',
                'creator.name as creator_name',
                'updater.name as updater_name',
                'reviewer.name as reviewer_name',
                'defect_severities.defect_severity as def_sev',
                'defect_priorities.defect_priority as def_pri',
                'defect_status.defect_status as def_sta',
                'defect_types.defect_type as def_type',
                'assigner.name as assigner_name',
                'assigner.user_photo'
            )
            ->leftJoin('defect_severities', 'defects.defect_severity', '=', 'defect_severities.defect_sev_id')
            ->leftJoin('defect_priorities', 'defects.defect_priority', '=', 'defect_priorities.defect_pri_id')
            ->leftJoin('defect_status', 'defects.defect_status', '=', 'defect_status.defect_status_id')
            ->leftJoin('defect_types', 'defects.defect_type', '=', 'defect_types.defect_type_id')
            ->leftJoin('executions', 'defects.execution_id', '=', 'executions.execution_id')
	        ->leftJoin('testcases', 'executions.test_case_id', '=', 'testcases.test_case_id')
            ->leftJoin('users as creator', 'defects.created_by', '=', 'creator.user_id')
            ->leftJoin('users as updater', 'defects.updated_by', '=', 'updater.user_id')
            ->leftJoin('users as reviewer', 'defects.reviewd_by', '=', 'reviewer.user_id')
            ->leftJoin('users as assigner', 'defects.assigned_by', '=', 'assigner.user_id')
            /*->whereNotIn('defect_status.defect_status', ['Open', 'open', 'OPEN'])*/
            ->whereNotIn('defect_status.defect_status', ['Open', 'open', 'OPEN','Not Resolved', 'not resolved', 'NOT RESOLVED'])
            ->whereBetween('defects.resolve_by_dt', [$resolve_from_date, $resolve_to_date]);

            $defectsNotOpen = $queryProjMgr->get();

            $defectsNotOpen->each(function ($defect) {
                $assignedIds = explode(',', $defect->assigned_to);
                $assignedNames = User::whereIn('user_id', $assignedIds)->pluck('name')->implode(', ');
                $defect->developer_name = $assignedNames ?: 'None'; // Attach names or 'None' if empty
            });

            //Log::info('defectsNotOpen query ===> : ' . $queryProjMgr->toSql());

            $getClosedDefectStatusId = Defect_status::whereIn('defect_status', ['Closed', 'closed', 'CLOSED'])->pluck('defect_status_id');
            $close_id = $getClosedDefectStatusId[0];
        }

        $defect_status = Defect_status::whereNotIn('defect_status', ['Open', 'open', 'OPEN'])->get();
        $defect_types = Defect_type::get();

        if ($request->ajax()) {
            /*$defectsNotOpen->getCollection()->transform(function ($defectsNot_open) {
                $defectsNot_open->encrypted_id = Crypt::encrypt($defectsNot_open->defect_id);
                return $defectsNot_open;
            });*/
        
            if($session_role_id == $getProjMgrRoleId[0]){
                return response()->json([
                    //'getExpiredExecutionDate'=>$getExpiredExecutionDate,
                    //'totalExpiredTestcases'=>$totalExpiredTestcases,
                    'defectsNotOpen' => $defectsNotOpen,
                    //'totalDefectsNotOpen' => $totalDefectsNotOpen,
                    'defect_status' => $defect_status,
                    'defect_types' => $defect_types,
                    'close_id'=>$close_id
                ]);  
            }else{

            }
        }
        if($session_role_id == $getProjMgrRoleId[0]){
            return view('user_views.board',compact('defectsNotOpen','close_id','defect_status'));
        }else{
            
        }
    }
    function projMgrDefects(){

    }
}
