<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

use App\Models\Testcase;
use App\Models\Execution;
use App\Models\Defect;
use App\Models\Project;
use App\Models\ProjectModule;
use App\Models\Role;

class ChartController extends Controller{
    function ProjectChart(Request $request){
        $user = Auth::user();
        $role = $user->role->role_name;
        $session_role_id = $user->role->role_id;

        $getProjMgrRoleId = Role::whereIn('role_name', ['Project Manager','project manager','project Manager','Project manager','PROJECT MANAGER'])->pluck('role_id');

        $chart_proj_id = $request->input('chart_proj_id');
        $chart_counts = Testcase::where('project_id', $chart_proj_id)
        ->leftJoin('executions', 'testcases.test_case_id', '=', 'executions.test_case_id')
        ->leftJoin('defects', 'executions.execution_id', '=', 'defects.execution_id')
        ->selectRaw('COUNT(DISTINCT testcases.test_case_id) as testcase_count')
        ->selectRaw('COUNT(DISTINCT executions.execution_id) as execution_count')
        ->selectRaw('COUNT(DISTINCT defects.defect_id) as defect_count')
        ->first();        
        if ($request->ajax()) {
            return response()->json([
                'chart_counts' => $chart_counts,
            ]);
        }
        if($session_role_id == $getProjMgrRoleId[0]){
            return view('charts.proj_manager_charts',compact('chart_counts'));
        }
        return view('charts.project_chart',compact('chart_counts'));
    }
    function ProjectModuleChart(Request $request){
        $chart_project_nm = $request->input('chart_project_nm');
        $module_counts = ProjectModule::select([
            'project_modules.project_id',
            'project_modules.project_module_id',
            'project_modules.module_name'
        ])->where('project_modules.project_id', $chart_project_nm)
        ->leftJoin('testcases', 'testcases.module_id', '=', 'project_modules.project_module_id')
        ->leftJoin('executions', 'executions.test_case_id', '=', 'testcases.test_case_id')
        ->leftJoin('defects', 'defects.execution_id', '=', 'executions.execution_id')
        ->selectRaw('COUNT(DISTINCT testcases.test_case_id) as module_testcase_count')
        ->selectRaw('COUNT(DISTINCT executions.execution_id) as module_execution_count')
        ->selectRaw('COUNT(DISTINCT defects.defect_id) as module_defect_count')
        ->groupBy('project_modules.project_id', 'project_modules.project_module_id','project_modules.module_name')
        ->get();
        //Log::info('module_counts query: ' . $module_counts->toSql());
        if ($request->ajax()) {
            return response()->json([
                'module_counts' => $module_counts,
            ]);
        }
        return view('charts.project_module',compact('module_counts'));
    }
    function Charts(){
        return view('charts.proj_manager_charts');
    }
}
