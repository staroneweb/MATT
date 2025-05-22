<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Role;
use App\Models\Testcase;

class HomeController extends Controller{
    function index(Request $request){
        $user = Auth::user();
        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];
        // get tester role id //
        $getTesterRoleId = Role::whereIn('role_name', ['Tester', 'tester'])->pluck('role_id');
        $today=date("Y-m-d");
//        $query = Testcase::where('expected_execution_date', '<', $today)->where('expected_execution_date', '!=', '');
        $query = Testcase::query()->select(['testcases.test_case_id','testcases.testcase_number','testcases.expected_execution_date','testcase_priorities.tcase_priority'])->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcases.testcase_priority')->where('expected_execution_date', '<', $today)->where('expected_execution_date', '!=', '');
        if($sess_role_id == $getTesterRoleId[0]){
            $query->leftJoin('project_assignment', function ($join) use ($user, $sess_role_id) {
                $join->on('project_assignment.project_id', '=', 'testcases.project_id')
                     ->on('project_assignment.project_module_id', '=', 'testcases.module_id')
                     ->where('project_assignment.role_id', $sess_role_id)
                     ->where('project_assignment.user_id', $user->user_id);
            })->whereNotNull('project_assignment.project_assignment_id');
        }
        $getExpiredExecutionDate = $query->get();
        $totalExpiredTestcases = $getExpiredExecutionDate->count();
        if ($request->ajax()) {
            return response()->json([
                'getExpiredExecutionDate'=>$getExpiredExecutionDate,
                'totalExpiredTestcases'=>$totalExpiredTestcases,
            ]);        
        }
        return view('user_views.home',compact('getExpiredExecutionDate','totalExpiredTestcases'));
    }
}
