<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Defect_priority;
use App\Models\Defect_severity;
use App\Models\Defect_status;
use App\Models\Defect_type;
use App\Models\Execution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Services\PDFService;

use Carbon\Carbon;

use App\Models\Testcase_category;
use App\Models\Testcase_priority;
use App\Models\Testcase_status;
use App\Models\Project;
use App\Models\Testcase;
use App\Models\Defect;
use App\Models\ExecutionAttachment;
use App\Models\ExecutionComment;
use App\Models\ProjectModule;
use App\Models\Role;
use App\Models\ProjectAssignment;
use App\Models\Testcase_comment;
use App\Models\TestcaseAttachment;
use App\Models\TestcaseExpDate;

class ReportController extends Controller{
    public function TestcaseReport(Request $request){
        $keyword = $request->keyword;
        $testcase_number = $request->testcase_number;
        $testcase_category = $request->testcase_category;
        $testcase_priority = $request->testcase_priority;
        $testcase_status = $request->testcase_status;

        $created_date_from = Carbon::now()->startOfMonth()->format('Y-m-d');
        $created_date_to = Carbon::now()->endOfMonth()->format('Y-m-d');

        if ($request->isMethod('post')) {
            $created_date_from = $request->input('created_date_from', $created_date_from);
            $created_date_to = $request->input('created_date_to', $created_date_to);
            try {
                $created_date_from = Carbon::parse($created_date_from)->startOfDay()->toDateTimeString();
                $created_date_to = Carbon::parse($created_date_to)->endOfDay()->toDateTimeString();
            } catch (\Exception $e) {
                Log::error('Invalid date format', ['created_date_from' => $created_date_from, 'created_date_to' => $created_date_to, 'error' => $e->getMessage()]);
                $created_date_from = Carbon::now()->startOfMonth()->toDateTimeString();
                $created_date_to = Carbon::now()->endOfMonth()->toDateTimeString();
            }
        }

        $reportData = Testcase::query()->select([
            'testcases.testcase_number',
            'testcases.test_case_title',
            'testcases.testcase_version',
            'testcases.expected_execution_date',
            'testcases.testcase_pre_condition',
            'testcases.testcase_steps_and_data',
            'testcases.testcase_post_condition',
            'testcases.testcase_expected_result',
            'testcases.testcase_actual_result',
            'projects.project_name',
            'project_modules.module_name',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcase_status.testcase_status',
        ])
        ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('testcase_categories', 'testcase_categories.tc_category_id', '=', 'testcases.testcase_category')
        ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcase_priority')
        ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
        ->whereBetween('testcases.created_on', [$created_date_from, $created_date_to]);

        // Keyword search
        if (!empty($keyword)) {
            $reportData->where(function ($query) use ($keyword) {
                $query->where('testcases.testcase_number', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('testcases.test_case_title', 'LIKE', '%' . $keyword . '%');
            });
        }

        // Other filters
        if (!empty($testcase_number)) {
            $reportData->where('testcases.testcase_number', $testcase_number);
        }
        if (!empty($testcase_category)) {
            $reportData->where('testcases.testcase_category', $testcase_category);
        }
        if (!empty($testcase_priority)) {
            $reportData->where('testcases.testcase_priority', $testcase_priority);
        }
        if (!empty($testcase_status)) {
            $reportData->where('testcases.testcase_status_id', $testcase_status);
        }

        // Execute the query
        $reportData = $reportData->get();
        $reportCount = $reportData->count();

        if ($request->ajax()) {
            return response()->json([
                'reportData' => $reportData,
                'reportCount' => $reportCount
            ]);
        }

        $testcaseCategories = Testcase_category::get();
        $testcasePriorities = Testcase_priority::get();
        $testcaseStatus = Testcase_status::get();
        $testcaseNumbers = Testcase::pluck('testcase_number');
        return view('common_views.reports.testcase_report', compact('testcaseCategories', 'testcasePriorities', 'testcaseStatus', 'testcaseNumbers', 'reportData', 'reportCount'));
    }    
    public function ExecutionReport(Request $request){
        $execution_status = $request->execution_status;
        $exe_created_date_from = Carbon::now('Asia/Kolkata')->startOfMonth()->format('Y-m-d');
        $exe_created_date_to = Carbon::now('Asia/Kolkata')->endOfMonth()->format('Y-m-d');

        if ($request->isMethod('post')) {
            $exe_created_date_from = $request->input('exe_created_date_from', $exe_created_date_from);
            $exe_created_date_to = $request->input('exe_created_date_to', $exe_created_date_to);
            try {
                $exe_created_date_from = Carbon::parse($exe_created_date_from, 'Asia/Kolkata')->format('Y-m-d');
                $exe_created_date_to = Carbon::parse($exe_created_date_to, 'Asia/Kolkata')->format('Y-m-d');
            } catch (\Exception $e) {
                $exe_created_date_from = Carbon::now('Asia/Kolkata')->startOfMonth()->format('Y-m-d');
                $exe_created_date_to = Carbon::now('Asia/Kolkata')->endOfMonth()->format('Y-m-d');
            }
        }
        $exe_reportData = Execution::query()->select([
            'executions.execution_id',
            'projects.project_name',
            'project_modules.module_name',
            'testcases.testcase_number',
            'testcases.test_case_title',
            'executions.execution_status',
            'exe_done_by.name as execution_done_by',
            'executions.created_on',
            'testcases.test_case_desc',            
            'testcases.testcase_version',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcase_status.testcase_status',
            'testcases.expected_execution_date',
            'testcases.testcase_pre_condition',            
            'testcases.testcase_post_condition',
            'testcases.testcase_steps_and_data',
            'testcases.testcase_expected_result',
            'testcases.testcase_actual_result',   
        ])
        ->leftJoin('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
        ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
        ->leftJoin('users as exe_done_by', 'exe_done_by.user_id', '=', 'executions.executed_by')
        ->leftJoin('testcase_categories', 'testcase_categories.tc_category_id', '=', 'testcases.testcase_category')
        ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcase_priority')
        ->whereRaw('DATE(executions.created_on) BETWEEN ? AND ?', [$exe_created_date_from, $exe_created_date_to]);
        if (!empty($execution_status)) {
            $exe_reportData->where('executions.execution_status', $execution_status);
        }
        $exe_reportData = $exe_reportData->get();
        $exe_reportCount = $exe_reportData->count();

        if ($request->ajax()) {
            return response()->json([
                'exe_reportData' => $exe_reportData,
                'exe_reportCount' => $exe_reportCount
            ]);
        }
        return view('common_views.reports.execution_report', compact('exe_reportData', 'exe_reportCount'));
    }
    function DefectReport(Request $request){        
        $keyword = $request->keyword;
        $testcase_number = $request->testcase_number;
        $defect_priority = $request->defect_priority;
        $defect_severity = $request->defect_severity;
        $defect_status = $request->defect_status;
        $defect_type = $request->defect_type;

        $defect_created_date_from = Carbon::now()->startOfMonth()->format('Y-m-d');
	    $defect_created_date_to = Carbon::now()->endOfMonth()->format('Y-m-d');

        //$defect_created_date_from = '2025-06-01';
        //$defect_created_date_to = '2025-06-26';

        if ($request->isMethod('post')) {
            $defect_created_date_from = $request->input('defect_created_date_from', $defect_created_date_from);
            $defect_created_date_to = $request->input('defect_created_date_to', $defect_created_date_to);
            try {
                $defect_created_date_from = Carbon::parse($defect_created_date_from)->startOfDay()->toDateTimeString();
                $defect_created_date_to = Carbon::parse($defect_created_date_to)->endOfDay()->toDateTimeString();
            } catch (\Exception $e) {
                Log::error('Invalid date format', ['defect_created_date_from' => $defect_created_date_from, 'defect_created_date_to' => $defect_created_date_to, 'error' => $e->getMessage()]);
                $defect_created_date_from = Carbon::now()->startOfMonth()->toDateTimeString();
                $defect_created_date_to = Carbon::now()->endOfMonth()->toDateTimeString();
            }
        }

        $Defect_reportData = Defect::query()->select([
            'projects.project_name',
		    'project_modules.module_name',
            'testcases.testcase_number',
		    'testcases.test_case_title',
            'testcases.test_case_desc',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcase_status.testcase_status',
            'testcases.testcase_version',
            'testcases.expected_execution_date',
            'testcases.testcase_pre_condition',
            'testcases.testcase_steps_and_data',
            'testcases.testcase_post_condition',
            'testcases.testcase_expected_result',
            'testcases.testcase_actual_result',
            'defects.defect_Code',
            'defects.defect_title',
            'defects.defect_desc',            
            'defect_severities.defect_severity',
            'defect_priorities.defect_priority',
            'defect_status.defect_status',
            'defect_types.defect_type',
            'executions.execution_status',
            'defects.reviewed',
            'defects.resolve_by_dt'
        ])
        ->leftJoin('executions', 'executions.execution_id', '=', 'defects.execution_id')
        ->leftJoin('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')        
        ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('defect_severities', 'defect_severities.defect_sev_id', '=', 'defects.defect_severity')
        ->leftJoin('defect_priorities', 'defect_priorities.defect_pri_id', '=', 'defects.defect_priority')
        ->leftJoin('defect_status', 'defect_status.defect_status_id', '=', 'defects.defect_status')
        ->leftJoin('defect_types', 'defect_types.defect_type_id', '=', 'defects.defect_type')
        ->leftJoin('testcase_categories', 'testcase_categories.tc_category_id', '=', 'testcases.testcase_category')
        ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcase_priority')
        ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
        ->whereRaw('DATE(defects.created_on) BETWEEN ? AND ?', [$defect_created_date_from, $defect_created_date_to]);

        // Keyword search
        if (!empty($keyword)) {
            $Defect_reportData->where(function ($query) use ($keyword) {
                $query->where('testcases.testcase_number', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('testcases.test_case_title', 'LIKE', '%' . $keyword . '%');
            });
        }
        // Other filters
        if (!empty($testcase_number)) {
            $Defect_reportData->where('testcases.testcase_number', $testcase_number);
        }
        if (!empty($defect_priority)) {
            $Defect_reportData->where('defects.defect_priority', $defect_priority);
        }
        if (!empty($defect_severity)) {
            $Defect_reportData->where('defects.defect_severity', $defect_severity);
        }
        if (!empty($defect_status)) {
            $Defect_reportData->where('defects.defect_status', $defect_status);
        }
        if (!empty($defect_type)) {
            $Defect_reportData->where('defects.defect_type', $defect_type);
        }

        // Execute the query
        $Defect_reportData = $Defect_reportData->get();
        $def_reportCount = $Defect_reportData->count();
        if ($request->ajax()) {
            return response()->json([
                'Defect_reportData' => $Defect_reportData,
                'def_reportCount' => $def_reportCount
            ]);
        }

        $defectPriority = Defect_priority::get();
        $defectSeverity = Defect_severity::get();
        $defectStatus = Defect_status::get();
        $defectType = Defect_type::get();
        $testcaseNumbers = Testcase::pluck('testcase_number');

        return view('common_views.reports.defect_report', compact('testcaseNumbers', 'defectPriority', 'defectSeverity', 'defectStatus', 'defectType', 'def_reportCount', 'Defect_reportData'));
    }
    function ClientReprot_xx(Request $request){
        $client_id = $request->client_id;//die;

        $getDeveloperRoleId = Role::whereIn('role_name', ['Developer', 'developer','DEVELOPER'])->pluck('role_id');
        $getTesterRoleId = Role::whereIn('role_name', ['Tester', 'tester', 'TESTER '])->pluck('role_id');

        $reportData = Client::query()->select([
            'clients.company_name',
            'clients.client_name',
            'clients.email',
            'clients.contact_no',
            'clients.client_status',
            'clients.company_logo'
        ])->where('clients.client_id', $client_id);

        $projData = Project::query()->select([
            'projects.project_id',
            'projects.project_name',
            'projects.project_start_date',
            'projects.project_status'
        ])->leftJoin('clients', 'clients.client_id', '=', 'projects.client_id')->where('projects.client_id', $client_id);

        $project_id = $projData->pluck('project_id')->toArray();

        $moduleData = ProjectModule::query()->select([
            'project_modules.project_module_id',
            'project_modules.module_name',
            'project_modules.module_status'
        ])->leftJoin('projects', 'projects.project_id', '=', 'project_modules.project_id')->where('project_modules.project_id', $project_id);

        $project_mod_ids = $moduleData->pluck('project_module_id')->toArray();

        // Developer assignment data
        $devassignDetails = [];
        $devassignCount = 0;

        if (!empty($project_mod_ids)) {
            $projAssignDevData = ProjectAssignment::select([
                'project_assignment.project_assignment_id',
                'project_assignment.project_id',
                'project_assignment.project_module_id',
                'users.name as dev_name'
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->leftJoin('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->whereIn('project_assignment.project_id', $project_id)
            ->whereIn('project_assignment.role_id', $getDeveloperRoleId)
            ->whereIn('project_assignment.project_module_id', $project_mod_ids)
            ->get();

            // Group developer assignments by project_module_id
            $devassignDetails = $projAssignDevData->groupBy('project_module_id')->map(function ($group) {
                return $group->pluck('dev_name')->toArray();
            })->toArray();
            $devassignCount = $projAssignDevData->count();
        }

        $testerassignDetails = [];
        $testerassignCount = 0;

        if (!empty($project_mod_ids)) {
            $projAssignTesterData = ProjectAssignment::select([
                'project_assignment.project_assignment_id',
                'project_assignment.project_id',
                'project_assignment.project_module_id',
                'users.name as tester_name'
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->leftJoin('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->whereIn('project_assignment.project_id', $project_id)
            ->whereIn('project_assignment.role_id', $getTesterRoleId)
            ->whereIn('project_assignment.project_module_id', $project_mod_ids)
            ->get();

            // Group developer assignments by project_module_id
            $testerassignDetails = $projAssignTesterData->groupBy('project_module_id')->map(function ($group) {
                return $group->pluck('tester_name')->toArray();
            })->toArray();
            $testerassignCount = $projAssignTesterData->count();
        }

        $testcaseCount = Testcase::where('project_id',$project_id)->count();
        $executionCount = Execution::where('testcases.project_id',$project_id)->leftJoin('testcases','testcases.test_case_id', '=', 'executions.test_case_id')->count();
        $defectCount = Defect::where('testcases.project_id',$project_id)->leftJoin('executions','executions.execution_id', '=', 'defects.execution_id')->leftJoin('testcases','testcases.test_case_id', '=', 'executions.test_case_id')->count();


        // Execute the query
        $reportData = $reportData->get();
        $reportCount = $reportData->count();

        $projectDetails = $projData->get();
        $projectCount = $projectDetails->count();

        $moduleDetails = $moduleData->get();
        $moduleCount = $moduleDetails->count();

        //$devassignDetails = $projAssignDevData->get();
        //$devassignCount = $devassignDetails->count();

        if ($request->ajax()) {
            return response()->json([
                'reportData' => $reportData,
                'reportCount' => $reportCount,
                'projectDetails' => $projectDetails,
                'projectCount' => $projectCount,
                'moduleDetails' => $moduleDetails,
                'moduleCount' => $moduleCount,
                'devassignDetails' => $devassignDetails,
                'devassignCount' => $devassignCount,
                'testerassignDetails' => $testerassignDetails,
                'testerassignCount' => $testerassignCount,
                'testcaseCount' => $testcaseCount,
                'executionCount' => $executionCount,
                'defectCount' => $defectCount
            ]);
        }
        $clients = Client::get();
        return view('common_views.reports.client_report', compact('clients','reportData', 'reportCount', 'projectDetails', 'projectCount', 'moduleDetails', 'moduleCount', 'devassignDetails', 'devassignCount', 'testerassignDetails', 'testerassignCount', 'testcaseCount', 'executionCount', 'defectCount'));
    }

    function ClientReprot(Request $request){
        $client_id = $request->client_id;

        $getDeveloperRoleId = Role::whereIn('role_name', ['Developer', 'developer','DEVELOPER'])->pluck('role_id');
        $getTesterRoleId = Role::whereIn('role_name', ['Tester', 'tester', 'TESTER'])->pluck('role_id');

        $reportData = Client::query()->select([
            'clients.company_name',
            'clients.client_name',
            'clients.email',
            'clients.contact_no',
            'clients.client_status',
            'clients.company_logo'
        ])->where('clients.client_id', $client_id)->get();
        $reportCount = $reportData->count();

        $projectDetails = Project::query()->select([
            'projects.project_id',
            'projects.project_name',
            'projects.project_start_date',
            'projects.project_status'
        ])->where('projects.client_id', $client_id)->get();
        $projectCount = $projectDetails->count();

        $project_ids = $projectDetails->pluck('project_id')->toArray();

        $moduleDetails = ProjectModule::query()->select([
            'project_modules.project_module_id',
            'project_modules.project_id',
            'project_modules.module_name',
            'project_modules.module_status'
        ])->whereIn('project_modules.project_id', $project_ids)->get()->groupBy('project_id');

        $moduleCounts = ProjectModule::whereIn('project_id', $project_ids)
            ->groupBy('project_id')
            ->select('project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'project_id');

        $project_module_ids = ProjectModule::whereIn('project_id', $project_ids)->pluck('project_module_id')->toArray();

        // Developer assignment data
        $devassignDetails = [];
        if (!empty($project_module_ids)) {
            $projAssignDevData = ProjectAssignment::select([
                'project_assignment.project_assignment_id',
                'project_assignment.project_id',
                'project_assignment.project_module_id',
                'users.name as dev_name'
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->leftJoin('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->whereIn('project_assignment.project_id', $project_ids)
            ->whereIn('project_assignment.role_id', $getDeveloperRoleId)
            ->whereIn('project_assignment.project_module_id', $project_module_ids)
            ->get();

            $devassignDetails = $projAssignDevData->groupBy('project_module_id')->map(function ($group) {
                return $group->pluck('dev_name')->toArray();
            })->toArray();
        }

        // Tester assignment data
        $testerassignDetails = [];
        if (!empty($project_module_ids)) {
            $projAssignTesterData = ProjectAssignment::select([
                'project_assignment.project_assignment_id',
                'project_assignment.project_id',
                'project_assignment.project_module_id',
                'users.name as tester_name'
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->leftJoin('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->whereIn('project_assignment.project_id', $project_ids)
            ->whereIn('project_assignment.role_id', $getTesterRoleId)
            ->whereIn('project_assignment.project_module_id', $project_module_ids)
            ->get();

            $testerassignDetails = $projAssignTesterData->groupBy('project_module_id')->map(function ($group) {
                return $group->pluck('tester_name')->toArray();
            })->toArray();
        }

        // Project-specific counts
        $testcaseCounts = Testcase::whereIn('project_id', $project_ids)
            ->groupBy('project_id')
            ->select('project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'project_id');

        $executionCounts = Execution::join('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
            ->whereIn('testcases.project_id', $project_ids)
            ->groupBy('testcases.project_id')
            ->select('testcases.project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'testcases.project_id');

        $defectCounts = Defect::join('executions', 'executions.execution_id', '=', 'defects.execution_id')
            ->join('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
            ->whereIn('testcases.project_id', $project_ids)
            ->groupBy('testcases.project_id')
            ->select('testcases.project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'testcases.project_id');

        if ($request->ajax()) {
            return response()->json([
                'reportData' => $reportData,
                'reportCount' => $reportCount,
                'projectDetails' => $projectDetails,
                'projectCount' => $projectCount,
                'moduleDetails' => $moduleDetails,
                'moduleCounts' => $moduleCounts,
                'devassignDetails' => $devassignDetails,
                'testerassignDetails' => $testerassignDetails,
                'testcaseCounts' => $testcaseCounts,
                'executionCounts' => $executionCounts,
                'defectCounts' => $defectCounts
            ]);
        }
        $clients = Client::where('client_status',1)->get();
        return view('common_views.reports.client_report', compact('clients','reportData', 'reportCount', 'projectDetails', 'projectCount', 'moduleDetails', 'moduleCounts', 'devassignDetails', 'testerassignDetails', 'testcaseCounts', 'executionCounts', 'defectCounts'));
    }

    function exportPDFClientRep(Request $request){
        $client_id = $request->client_id;
        $date = now()->format('d-m-Y_H-i-s');
        $getDeveloperRoleId = Role::whereIn('role_name', ['Developer', 'developer','DEVELOPER'])->pluck('role_id');
	    $getTesterRoleId = Role::whereIn('role_name', ['Tester', 'tester', 'TESTER'])->pluck('role_id');

        $reportData = Client::query()->select([
            'clients.company_name',
            'clients.client_name',
            'clients.email',
            'clients.contact_no',
            'clients.client_status',
            'clients.company_logo'
	    ])->where('clients.client_id', $client_id)->first();
        $reportCount = $reportData->count();    

        $projectDetails = Project::query()->select([
            'projects.project_id',
            'projects.project_name',
            'projects.project_start_date',
            'projects.project_status'
        ])->where('projects.client_id', $client_id)->get();
        $projectCount = $projectDetails->count();

        $project_ids = $projectDetails->pluck('project_id')->toArray();
        $moduleDetails = ProjectModule::query()->select([
            'project_modules.project_module_id',
            'project_modules.project_id',
            'project_modules.module_name',
            'project_modules.module_status'
        ])->whereIn('project_modules.project_id', $project_ids)->get()->groupBy('project_id');
        //echo "<pre>";print_r($moduleDetails);echo "</pre>";
        $moduleCounts = ProjectModule::whereIn('project_id', $project_ids)
		->groupBy('project_id')
		->select('project_id', DB::raw('count(*) as count'))
		->pluck('count', 'project_id');

        $testcaseCounts = []; 
        $executionCounts = []; 
        $defectCounts = [];

        $project_module_ids = ProjectModule::whereIn('project_id', $project_ids)->pluck('project_module_id')->toArray();

        // Project-specific counts
        $testcaseCounts = Testcase::whereIn('project_id', $project_ids)
            ->groupBy('project_id')
            ->select('project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'project_id');

        $executionCounts = Execution::join('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
            ->whereIn('testcases.project_id', $project_ids)
            ->groupBy('testcases.project_id')
            ->select('testcases.project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'testcases.project_id');

        $defectCounts = Defect::join('executions', 'executions.execution_id', '=', 'defects.execution_id')
            ->join('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
            ->whereIn('testcases.project_id', $project_ids)
            ->groupBy('testcases.project_id')
            ->select('testcases.project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'testcases.project_id');
            
        // Developer assignment data
        $devassignDetails = [];
        if (!empty($project_module_ids)) {
            $projAssignDevData = ProjectAssignment::select([
                'project_assignment.project_assignment_id',
                'project_assignment.project_id',
                'project_assignment.project_module_id',
                'users.name as dev_name'
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->leftJoin('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->whereIn('project_assignment.project_id', $project_ids)
            ->whereIn('project_assignment.role_id', $getDeveloperRoleId)
            ->whereIn('project_assignment.project_module_id', $project_module_ids)
            ->get();

            $devassignDetails = $projAssignDevData->groupBy('project_module_id')->map(function ($group) {
                return $group->pluck('dev_name')->toArray();
            })->toArray();
        }

        // Tester assignment data
        $testerassignDetails = [];
        if (!empty($project_module_ids)) {
            $projAssignTesterData = ProjectAssignment::select([
                'project_assignment.project_assignment_id',
                'project_assignment.project_id',
                'project_assignment.project_module_id',
                'users.name as tester_name'
            ])
                ->leftJoin('projects', 'projects.project_id', '=', 'project_assignment.project_id')
                ->leftJoin('roles', 'roles.role_id', '=', 'project_assignment.role_id')
                ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
                ->whereIn('project_assignment.project_id', $project_ids)
                ->whereIn('project_assignment.role_id', $getTesterRoleId)
                ->whereIn('project_assignment.project_module_id', $project_module_ids)
                ->get();

            $testerassignDetails = $projAssignTesterData->groupBy('project_module_id')->map(function ($group) {
                return $group->pluck('tester_name')->toArray();
            })->toArray();
        }

        $company_logo = $reportData->company_logo;
        //$compLogo = asset('images/' . $company_logo);
        $compLogo = public_path('images/' . $company_logo);
        if($reportData->client_status==1){
            $cli_st = 'Active';
        }else{
            $cli_st = 'Inactive';
        }
        $html='';
        if ($projectCount > 0) {
            $html.='<div style="border:2px solid #000;padding:1.5rem;font-family: Calibri, sans-serif!important;">';
            $html.='<div style="margin-bottom:0.1rem;margin-top:0.5rem;">
                        <span style="width: 8rem;">
                            <img height="120" width="165" src="'.htmlspecialchars($compLogo).'" />
                        </span>
                        <span style="width: 20rem;float:right;">
                            <h2><span style="text-transform: uppercase;text-align:center;">'. htmlspecialchars($reportData->company_name) .'</span></h2>
                        </span>
                    </div>';
            $html.='<div class="">
                        <div style="width: 100%;">
                            <div style="overflow-x: auto;" >
                                <table style="border:1px solid #dbdfe6;border-collapse: collapse;width:100%;margin-bottom:10px;" >
                                    <tr>
                                        <td style="width: 50%;padding:0.5rem;border:1px solid #dbdfe6;">
                                            <span style="font-size:13px;font-weight:600;text-transform: uppercase;">Client Name : </span>
                                            <span style="font-size:12px;font-weight:500;text-transform: uppercase;">' . htmlspecialchars($reportData->client_name) . '</span>
                                        </td>
                                        <td style="width: 50%;padding:0.5rem;border:1px solid #dbdfe6;">
                                            <span style="font-size:13px;font-weight:600;text-transform: uppercase;">Contact No : </span>
                                            <span style="font-size:12px;font-weight:500;text-transform: uppercase;">' . htmlspecialchars($reportData->contact_no) . '</span>
                                        </td>
                                    </tr>
                                    <tr>                                            
                                        <td style="width: 50%;padding:0.5rem;border:1px solid #dbdfe6;">
                                            <span style="font-size:13px;font-weight:600;text-transform: uppercase;">Email : </span>
                                            <span style="font-size:12px;font-weight:500;">' . htmlspecialchars($reportData->email) . '</span>
                                        </td>
                                        <td style="width: 50%;padding:0.5rem;border:1px solid #dbdfe6;">
                                            <span style="font-size:13px;font-weight:600;text-transform: uppercase;">Client Status : </span>
                                            <span style="font-size:12px;font-weight:500;">' . htmlspecialchars($cli_st) . '</span>
                                        </td>
                                    </tr>
                                </table>
                            </div><!-- table-responsive -->
                        </div><!-- col-12 col-sm-12 -->
                    </div><!-- row -->';

            $html.='<div class="">
                        <div style="width: 100%;">
                            <div style="border-top: 1px solid rgb(12, 39, 87);border-bottom: 1px solid rgb(12, 39, 87);background-color: lavender;padding: 0.25rem;">
                                <div style="text-transform: uppercase;text-align:center;font-size:14px;">Project Details</div>
                            </div>
                            <div style="margin-top: 0.25rem;">
                                <span style="text-transform: uppercase;font-size:12px;">Total Projects : 
                                    <span style="font-size:12px;background-color: rgb(5, 156, 123);margin-left: auto;padding:5px;border-radius:5px;color:#fff;" >
                                        ' . htmlspecialchars($projectCount) . '
                                    </span>
                                </span>
                            </div>
                        </div><!-- col-12 col-sm-12 mb-1 -->
                    </div><!-- row -->';                  
                
                    foreach($projectDetails as $project_det){
                        $proStatus='';
                        if($project_det->project_status === 1){
                            $proStatus.='<span style="font-size: 8px; letter-spacing: 1px; background-color: #1b9e3e; color: #fff; padding: 2px 5px; border-radius: 3px;">Active</span>';
                        }else{
                            $proStatus.='<span style="font-size: 8px; letter-spacing: 1px; background-color: #ff0000; color: #fff; padding: 2px 5px; border-radius: 3px;">Inactive</span>';
                        }

                        $projectModules = $moduleDetails->get($project_det->project_id, collect());
                        $thisModuleCount = $moduleCounts[$project_det->project_id] ?? 0;
                        $thisTestcaseCount = $testcaseCounts[$project_det->project_id] ?? 0;
                        $thisExecutionCount = $executionCounts[$project_det->project_id] ?? 0;
                        $thisDefectCount = $defectCounts[$project_det->project_id] ?? 0;
                         
                        $html.='<div style="width: 100%;">
                                        <div style="margin-top: 0.5rem;overflow-x: auto;">
                                            <table style="border:1px solid #dbdfe6;border-collapse: collapse;width:100%;margin-bottom:10px;padding:5px;" border="1">
                                                <tr style="font-size:13px;">
                                                    <td colspan="3" style="font-size:14px;text-transform: uppercase;padding: 0.25rem;background-color: #b6d8d0;">
                                                        <div style="margin-right: 0.5rem;margin-left: 0.5rem;color: #059C7B;">
                                                            <span style="width: 50%;padding-right: 0;padding-left: 0;text-align:left;font-size:13px;">'.htmlspecialchars($project_det->project_name).'
                                                                <span style="margin-right: 0.5rem;margin-left: 0.5rem;">'. $proStatus .'</span>
                                                            </span>
                                                            <span style="width: 50%;padding-left:12.7rem;">
                                                                <span style="font-size:12px;text-align:right;color:#000;">MODULE(s) : </span>
                                                                <span style="background-color: rgb(5, 156, 123);font-size: 10px;padding:5px;border-radius:5px;color:#fff;" >' . htmlspecialchars($thisModuleCount) . '</span>                                            
                                                            </span>

                                                        </div>
                                                    </td><!-- td -->
                                                </tr><!-- tr -->

                                                <tr>
                                                    <th style="font-size:12px;text-transform: uppercase;text-align:center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;width:30%;">Modules</th>
                                                    <th style="font-size:12px;text-transform: uppercase;text-align:center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;width:35%;">Developers</th>
                                                    <th style="font-size:12px;text-transform: uppercase;text-align:center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;width:35%;">Testers</th>
                                                </tr>';
                                    foreach($projectModules as $module_det){
                                        $developers = $devassignDetails[$module_det->project_module_id] ?? [];
                                        $developerNames = !empty($developers) ? implode(', ', $developers) : '-';
                                        $testers = $testerassignDetails[$module_det->project_module_id] ?? [];
                                        $testerNames = !empty($testers) ? implode(', ', $testers) : '-';

                                        $html.='<tr>
                                                    <td style="padding:0.5rem;font-size:13px;">'.htmlspecialchars($module_det->module_name).'</td>
                                                    <td style="padding:0.5rem;font-size:13px;">'.htmlspecialchars($developerNames).'</td>
                                                    <td style="padding:0.5rem;font-size:13px;">'.htmlspecialchars($testerNames).'</td>
                                                </tr>';
                                    }        
                                    $html.='</table><!-- table -->
                                        </div><!-- table-responsive mt-2 -->
                                </div><!-- col-12 col-sm-12 -->';


                                $html.='<div style="background-color: #e6e6fa; padding: 5px; margin-top: 5px;height:20px;">
                                            <span style="font-size: 13px; text-transform: uppercase; float: left; margin-left: 5px;">Total Testcase(s)</span>
                                            <span style="font-size: 12px; text-transform: uppercase; float: right; margin-right: 5px; color: #fff; background-color: #059c7b; padding: 2px 10px; border-radius: 3px;">' . htmlspecialchars($thisTestcaseCount) . '</span>
                                        </div>
                                        
                                        <div style="background-color: #e6e6fa; padding: 5px; margin-top: 5px;height:20px;">
                                            <span style="font-size: 13px; text-transform: uppercase; float: left; margin-left: 5px;">Total Execution(s)</span>
                                            <span style="font-size: 12px; text-transform: uppercase; float: right; margin-right: 5px; color: #fff; background-color: #059c7b; padding: 2px 10px; border-radius: 3px;">' . htmlspecialchars($thisExecutionCount) . '</span>
                                        </div>
                                        
                                        <div style="background-color: #e6e6fa; padding: 5px; margin-top: 5px;height:20px;">
                                            <span style="font-size: 13px; text-transform: uppercase; float: left; margin-left: 5px;">Total Defect(s)</span>
                                            <span style="font-size: 12px; text-transform: uppercase; float: right; margin-right: 5px; color: #fff; background-color: #059c7b; padding: 2px 10px; border-radius: 3px;">' . htmlspecialchars($thisDefectCount) . '</span>
                                        </div>
                                        <hr/>';

                                


                    } // foreach projectDetails //
            $html.='</div><!-- black-border p-2 -->';
            $pdf = PDF::loadHTML($html);
            return $pdf->download('client_report_'.$date.'.pdf');       
        }
    }
    function SummerizedReprot(Request $request){
        $client_id = $request->client_id;

        $getDeveloperRoleId = Role::whereIn('role_name', ['Developer', 'developer','DEVELOPER'])->pluck('role_id');
	    $getTesterRoleId = Role::whereIn('role_name', ['Tester', 'tester', 'TESTER'])->pluck('role_id');

        $reportData = Client::query()->select([
            'clients.company_name',
            'clients.client_name',
            'clients.email',
            'clients.contact_no',
            'clients.client_status',
            'clients.company_logo'
        ])->where('clients.client_id', $client_id)->get();
	    $reportCount = $reportData->count();

        $projectDetails = Project::query()->select([
            'projects.project_id',
            'projects.project_desc',
            'projects.project_name',
            'projects.project_start_date',
            'projects.project_end_date',
            'projects.project_status',
            'projects.created_on',
            'users.name as project_created_by'
        ])
        ->leftJoin('users', 'users.user_id', '=', 'projects.created_by')
        ->where('projects.client_id', $client_id)
        ->get();
        $projectCount = $projectDetails->count();

        $project_ids = $projectDetails->pluck('project_id')->toArray();  
        //dd($project_ids);
        $moduleDetails = ProjectModule::query()->select([
            'project_modules.project_module_id',
            'project_modules.project_id',
            'project_modules.module_name',
            'project_modules.module_status',
            'project_modules.created_on',
            'users.name as module_created_by'
        ])
        ->leftJoin('users', 'users.user_id', '=', 'project_modules.created_by')
        ->whereIn('project_modules.project_id', $project_ids)->get()->groupBy('project_id');

        //echo "<pre>";print_r($moduleDetails);echo "</pre>";
	    $moduleCounts = ProjectModule::whereIn('project_id', $project_ids)
		->groupBy('project_id')
		->select('project_id', DB::raw('count(*) as count'))
		->pluck('count', 'project_id');

        $testcaseCounts = []; 
        $executionCounts = []; 
        $defectCounts = [];

        $project_module_ids = ProjectModule::whereIn('project_id', $project_ids)->pluck('project_module_id')->toArray();

        // Developer assignment data
        $devassignDetails = [];
        if (!empty($project_module_ids)) {
            $projAssignDevData = ProjectAssignment::select([
                'project_assignment.project_assignment_id',
                'project_assignment.project_id',
                'project_assignment.project_module_id',
                'users.name as dev_name'
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->leftJoin('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->whereIn('project_assignment.project_id', $project_ids)
            ->whereIn('project_assignment.role_id', $getDeveloperRoleId)
            ->whereIn('project_assignment.project_module_id', $project_module_ids)
            ->get();

            $devassignDetails = $projAssignDevData->groupBy('project_module_id')->map(function ($group) {
                return $group->pluck('dev_name')->toArray();
            })->toArray();            
        }

        // TESTCASE DATA //
        $getTestcaseData = Testcase::query()
            ->with(['creator', 'updater'])
            ->select([
                'testcases.test_case_id',
                'testcases.testcase_number',
                'testcases.test_case_title',
                'testcases.test_case_desc',
                'testcases.testcase_version',
                'testcases.expected_execution_date',
                'testcases.testcase_pre_condition',
                'testcases.testcase_expected_result',
                'testcases.insert_mode',
                'testcase_categories.tc_category',
                'testcase_priorities.tcase_priority',
                'testcase_status.testcase_status',
                'project_modules.module_name',
                'project_modules.project_module_id',
                'project_modules.project_id',
                'users.name as tc_created_by',
                'testcases.created_on',
                'testcases.testcase_post_condition',
                'testcases.testcase_actual_result',
                'testcases.testcase_steps_and_data'
            ])
            ->leftJoin('users', 'users.user_id', '=', 'testcases.created_by')
            ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
            ->leftJoin('testcase_categories', 'testcase_categories.tc_category_id', '=', 'testcases.testcase_category')
            ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcases.testcase_priority')
            ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
            ->whereIn('project_modules.project_id', $project_ids)
            ->whereIn('project_modules.project_module_id', $project_module_ids)
            ->get()
            ->groupBy('project_modules.project_module_id');

        //$testcase_ids = $getTestcaseData->pluck('testcases.testcase_id')->toArray();  
        $testcase_ids = $getTestcaseData->flatten()->pluck('test_case_id')->toArray();

        //$tc_comments = Testcase_comment::get();
//        $tc_comments = Testcase_comment::whereIn('test_case_id', $testcase_ids)->get();
        $tc_comments = Testcase_comment::whereIn('test_case_id', $testcase_ids)->with('commenter')->get();
        $tc_ExpDates = TestcaseExpDate::whereIn('test_case_id', $testcase_ids)->with('datechanger')->get();
        $tc_attachments = TestcaseAttachment::whereIn('test_case_id', $testcase_ids)->with('creator')->get();

        // EXECUTION DATA //
        //$tc_executions = Execution::whereIn('test_case_id', $testcase_ids)->get();
        $tc_executions = Execution::query()->select([
            'executions.execution_id',
            'executions.execution_status',
            'executions.created_on',
            'users.name as executed_by',
            'testcase_status.testcase_status',
            'executions.test_case_id',
            'testcases.test_case_id'
        ])
        ->leftJoin('testcases','testcases.test_case_id','=','executions.test_case_id')
        ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','executions.testcase_status_id')
        ->leftJoin('users', 'users.user_id', '=', 'executions.executed_by')
        ->whereIn('executions.test_case_id', $testcase_ids)
        ->get();

        $execution_ids = $tc_executions->flatten()->pluck('execution_id')->toArray();
        $execution_comments = ExecutionComment::whereIn('execution_id', $execution_ids)->with('commenter')->get();
        $execution_attachments = ExecutionAttachment::whereIn('execution_id', $execution_ids)->with('creator')->get();

        // DEFECT DATA //
        $getDefectData = Defect::query()->select([
            'defects.execution_id',
            'defects.defect_Code',
            'defects.defect_title',
            'defects.defect_desc',
            'defect_severities.defect_severity',
            'defect_priorities.defect_priority',
            'defect_status.defect_status',
            'defect_types.defect_type',
            'defects.reviewed',
            'users.name as defect_reviewed_by',
            'defects.reviewed_dttm',
            'u1.name as defect_assigned_by',
            DB::raw('(SELECT GROUP_CONCAT(users.name SEPARATOR ", ") 
            FROM users 
            WHERE FIND_IN_SET(users.user_id, defects.assigned_to)) as assigned_to_names'),
            'defects.defect_assigned_dttm',
            'defects.resolve_by_dt',
            'defects.defect_inprogress_dt',
            'defects.defect_resolved_dt',
            'defects.defect_closing_date',
            'u2.name as defect_closed_by',
            'u3.name as defect_created_by',
            'defects.created_on'
        ])
        ->leftJoin('executions','executions.execution_id','=','defects.execution_id')
        ->leftJoin('defect_severities', 'defect_severities.defect_sev_id', '=','defects.defect_severity')
        ->leftJoin('defect_priorities', 'defect_priorities.defect_pri_id','=','defects.defect_priority')
        ->leftJoin('defect_status', 'defect_status.defect_status_id','=','defects.defect_status')
        ->leftJoin('defect_types', 'defect_types.defect_type_id','=','defects.defect_type')
        ->leftJoin('users', 'users.user_id','=','defects.reviewd_by')
        ->leftJoin('users as u1', 'u1.user_id','=','defects.assigned_by')
        ->leftJoin('users as u2', 'u2.user_id','=','defects.defect_closed_by')
        ->leftJoin('users as u3', 'u3.user_id','=','defects.created_by')
        ->whereIn('defects.execution_id', $execution_ids)
        ->get();



        // Tester assignment data
        $testerassignDetails = [];
        if (!empty($project_module_ids)) {
            $projAssignTesterData = ProjectAssignment::select([
                'project_assignment.project_assignment_id',
                'project_assignment.project_id',
                'project_assignment.project_module_id',
                'users.name as tester_name'
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->leftJoin('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->whereIn('project_assignment.project_id', $project_ids)
            ->whereIn('project_assignment.role_id', $getTesterRoleId)
            ->whereIn('project_assignment.project_module_id', $project_module_ids)
            ->get();

            $testerassignDetails = $projAssignTesterData->groupBy('project_module_id')->map(function ($group) {
                return $group->pluck('tester_name')->toArray();
            })->toArray();
        }

        // Project-specific counts
        $testcaseCounts = Testcase::whereIn('project_id', $project_ids)
            ->groupBy('project_id')
            ->select('project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'project_id');

        $executionCounts = Execution::join('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
            ->whereIn('testcases.project_id', $project_ids)
            ->groupBy('testcases.project_id')
            ->select('testcases.project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'testcases.project_id');

        $defectCounts = Defect::join('executions', 'executions.execution_id', '=', 'defects.execution_id')
            ->join('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
            ->whereIn('testcases.project_id', $project_ids)
            ->groupBy('testcases.project_id')
            ->select('testcases.project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'testcases.project_id');

        if ($request->ajax()) {
            return response()->json([
                'reportData' => $reportData,
                'reportCount' => $reportCount,
                'projectDetails' => $projectDetails,
                'projectCount' => $projectCount,
                'moduleDetails' => $moduleDetails,
                'moduleCounts' => $moduleCounts,
                'devassignDetails' => $devassignDetails,
			    'testerassignDetails' => $testerassignDetails,
                'testcaseCounts' => $testcaseCounts,
                'executionCounts' => $executionCounts,
                'defectCounts' => $defectCounts,
                'getTestcaseData' => $getTestcaseData,
                'testcase_ids' => $testcase_ids,
                'tc_comments' => $tc_comments,
                'tc_ExpDates' => $tc_ExpDates,
                'tc_attachments' => $tc_attachments,
                'tc_executions' => $tc_executions,
                'execution_comments' => $execution_comments,
                'execution_attachments' => $execution_attachments,
                'getDefectData' => $getDefectData
            ]);
        }
        $clients = Client::where('client_status',1)->get();
        return view('common_views.reports.summerized_report',compact('clients', 'reportData', 'projectDetails', 'projectCount', 'moduleDetails', 'moduleCounts', 'reportCount', 'devassignDetails', 'testerassignDetails', 'testcaseCounts', 'executionCounts', 'defectCounts', 'getTestcaseData', 'tc_comments', 'tc_ExpDates', 'tc_attachments', 'tc_executions', 'execution_comments', 'execution_attachments', 'getDefectData'));
    }
    function exportPDFSummerizedRep(Request $request){
        $company_name = $request->company_name;
        $date = now()->format('d-m-Y_H-i-s');
        $getDeveloperRoleId = Role::whereIn('role_name', ['Developer', 'developer','DEVELOPER'])->pluck('role_id');
        $getTesterRoleId = Role::whereIn('role_name', ['Tester', 'tester', 'TESTER'])->pluck('role_id');

        $reportData = Client::query()->select([
            'clients.company_name',
            'clients.client_name',
            'clients.email',
            'clients.contact_no',
            'clients.client_status',
            'clients.company_logo'
        ])->where('clients.client_id', $company_name)->first();
	    $reportCount = $reportData->count();
        

        $projectDetails = Project::query()->select([
            'projects.project_id',
            'projects.project_desc',
            'projects.project_name',
            'projects.project_start_date',
            'projects.project_end_date',
            'projects.project_status',
            'projects.created_on',
            'users.name as project_created_by'
        ])
        ->leftJoin('users', 'users.user_id', '=', 'projects.created_by')
        ->where('projects.client_id', $company_name)
        ->get();
        $projectCount = $projectDetails->count();
        $project_ids = $projectDetails->pluck('project_id')->toArray();  

        $moduleDetails = ProjectModule::query()->select([
            'project_modules.project_module_id',
            'project_modules.project_id',
            'project_modules.module_name',
            'project_modules.module_status',
            'project_modules.created_on',
            'users.name as module_created_by'
        ])
        ->leftJoin('users', 'users.user_id', '=', 'project_modules.created_by')
        ->whereIn('project_modules.project_id', $project_ids)->get()->groupBy('project_id');

        $moduleCounts = ProjectModule::whereIn('project_id', $project_ids)
        ->groupBy('project_id')
        ->select('project_id', DB::raw('count(*) as count'))
        ->pluck('count', 'project_id');
        
        $testcaseCounts = []; 
        $executionCounts = []; 
        $defectCounts = [];

        $project_module_ids = ProjectModule::whereIn('project_id', $project_ids)->pluck('project_module_id')->toArray();
          
        // Project-specific counts
        $testcaseCounts = Testcase::whereIn('project_id', $project_ids)
            ->groupBy('project_id')
            ->select('project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'project_id');

        $executionCounts = Execution::join('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
            ->whereIn('testcases.project_id', $project_ids)
            ->groupBy('testcases.project_id')
            ->select('testcases.project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'testcases.project_id');

        $defectCounts = Defect::join('executions', 'executions.execution_id', '=', 'defects.execution_id')
            ->join('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
            ->whereIn('testcases.project_id', $project_ids)
            ->groupBy('testcases.project_id')
            ->select('testcases.project_id', DB::raw('count(*) as count'))
            ->pluck('count', 'testcases.project_id');    
             
        // Developer assignment data
        $devassignDetails = [];
        if (!empty($project_module_ids)) {
            $projAssignDevData = ProjectAssignment::select([
                'project_assignment.project_assignment_id',
                'project_assignment.project_id',
                'project_assignment.project_module_id',
                'users.name as dev_name'
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->leftJoin('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->whereIn('project_assignment.project_id', $project_ids)
            ->whereIn('project_assignment.role_id', $getDeveloperRoleId)
            ->whereIn('project_assignment.project_module_id', $project_module_ids)
            ->get();

            $devassignDetails = $projAssignDevData->groupBy('project_module_id')->map(function ($group) {
                return $group->pluck('dev_name')->toArray();
            })->toArray();            
        }
        
        // Tester assignment data
        $testerassignDetails = [];
        if (!empty($project_module_ids)) {
            $projAssignTesterData = ProjectAssignment::select([
                'project_assignment.project_assignment_id',
                'project_assignment.project_id',
                'project_assignment.project_module_id',
                'users.name as tester_name'
            ])
            ->leftJoin('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->leftJoin('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->leftJoin('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->whereIn('project_assignment.project_id', $project_ids)
            ->whereIn('project_assignment.role_id', $getTesterRoleId)
            ->whereIn('project_assignment.project_module_id', $project_module_ids)
            ->get();

            $testerassignDetails = $projAssignTesterData->groupBy('project_module_id')->map(function ($group) {
                return $group->pluck('tester_name')->toArray();
            })->toArray();
        }
        
        // TESTCASE DATA //
	    $getTestcaseData = Testcase::query()
		    ->with(['creator', 'updater'])
		    ->select([
                'testcases.test_case_id',
                'testcases.testcase_number',
                'testcases.test_case_title',
                'testcases.test_case_desc',
                'testcases.testcase_version',
                'testcases.expected_execution_date',
                'testcases.testcase_pre_condition',
                'testcases.testcase_expected_result',
                'testcases.insert_mode',
                'testcase_categories.tc_category',
                'testcase_priorities.tcase_priority',
                'testcase_status.testcase_status',
                'project_modules.module_name',
                'project_modules.project_module_id',
                'project_modules.project_id',
                'users.name as tc_created_by',
                'testcases.created_on',
                'testcases.testcase_post_condition',
                'testcases.testcase_actual_result',
                'testcases.testcase_steps_and_data'
            ])
        ->leftJoin('users', 'users.user_id', '=', 'testcases.created_by')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('testcase_categories', 'testcase_categories.tc_category_id', '=', 'testcases.testcase_category')
        ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcases.testcase_priority')
        ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
        ->whereIn('project_modules.project_id', $project_ids)
        ->whereIn('project_modules.project_module_id', $project_module_ids)
        ->get()
        ->groupBy('project_modules.project_module_id'); 
        $testcase_ids = $getTestcaseData->flatten()->pluck('test_case_id')->toArray();

        $tc_comments = Testcase_comment::whereIn('test_case_id', $testcase_ids)->with('commenter')->get();
	    $tc_ExpDates = TestcaseExpDate::whereIn('test_case_id', $testcase_ids)->with('datechanger')->get();
	    $tc_attachments = TestcaseAttachment::whereIn('test_case_id', $testcase_ids)->with('creator')->get();

        $company_logo = $reportData->company_logo;
	    $compLogo = public_path('images/' . $company_logo);

        $html='';
        $html.='<div style="border:2px solid #000;padding:1.0rem;font-family: Calibri, sans-serif!important;">';
            $html.='<div style="margin-bottom:0.1rem;margin-top:0.5rem;">
                        <span style="width: 8rem;">
                            <img height="120" width="165" src="'.htmlspecialchars($compLogo).'" />
                        </span>
                        <span style="width: 20rem;float:right;">
                            <h2><span style="text-transform: uppercase;text-align:center;">'. htmlspecialchars($reportData->company_name) .'</span></h2>
                        </span>
                    </div>';

            $html.='<div style="margin-bottom:0.3rem;">
                        <div style="width: 50%;">
                            <h3>'.$reportData->client_name.'</h3>
                            <div style="font-size: 13px;color:#6b7785;">
                                <i class="fa fa-envelope" style="font-size: 12px;margin-right: 0.25rem;" ></i>
                                '.$reportData->email.'
                            </div>
                            <div style="font-size: 13px;color:#6b7785;">
                                <i class="fa fa-phone" style="font-size: 12px;margin-right: 0.25rem;"></i>
                                '.$reportData->contact_no.'
                            </div>
                        </div>
                        <div style="width: 50%;text-align: right;"></div>
                    </div>
                    <hr/>
                    <div style="width: 100%;margin-bottom: 0.25rem;">
                        <div style="border-top: 1px solid #0c2757;border-bottom: 1px solid #0c2757;background-color: lavender;padding: 0.25rem;">
                            <div style="font-size: 14px;text-transform: uppercase;text-align: center;">Project Details</div>
                        </div>
                        <div style="margin-top: 0.25rem;">
                            <span style="font-size: 14px;text-transform: uppercase;">
                                Total Projects : 
                                <span style="font-size: 12px;background-color:#6b7785;margin-left: auto;padding:3px;border-radius:5px;color:#fff;">
                                '.htmlspecialchars($projectCount).'
                                </span>
                            </span>
                        </div>
                    </div>';
                    
                    $i=1;
                    foreach($projectDetails as $project_det){
                        $projectModules = $moduleDetails->get($project_det->project_id, collect());
                        $thisModuleCount = $moduleCounts[$project_det->project_id] ?? 0;
                        $thisTestcaseCount = $testcaseCounts[$project_det->project_id] ?? 0;
                        $thisExecutionCount = $executionCounts[$project_det->project_id] ?? 0;
                        $thisDefectCount = $defectCounts[$project_det->project_id] ?? 0;
                        if($project_det->created_on){
                            $createdAt= Carbon::parse($project_det->created_on)->format('d-m-Y H:i:s');
                        }else{
                            $createdAt="-";
                        }
                        if(!empty($project_det->project_desc)){
                            $pro_desc = $project_det->project_desc;
                        }else{
                            $pro_desc = '';
                        }
                        if($project_det->project_end_date){
                            $project_end_date = Carbon::parse($project_det->project_end_date)->format('d-m-Y');
                        }else{
                            $project_end_date = '-';
                        }
                        if($project_det->project_start_date){
                            $project_start_date = Carbon::parse($project_det->project_start_date)->format('d-m-Y');
                        }else{
                            $project_start_date = '-';
                        }
                        $proStatus='';
                        if($project_det->project_status === 1){
                            $proStatus.='<span style="font-size: 8px; letter-spacing: 1px; background-color: #1b9e3e; color: #fff; padding: 2px 5px; border-radius: 3px;">Active</span>';
                        }else{
                            $proStatus.='<span style="font-size: 8px; letter-spacing: 1px; background-color: #ff0000; color: #fff; padding: 2px 5px; border-radius: 3px;">Inactive</span>';
                        }
                        $html.='<div style="border: 1px solid black;background-color: aliceblue;margin-bottom: 0.5rem;margin-right: 0.25rem;margin-left: 0.25rem;">
                                    <div class="">
                                        <div style="width: 100%;">
                                            <div style="border-top: 1px solid #0c2757;border-bottom: 1px solid #0c2757;background-color: #103577;padding-top: 0.25rem;padding-bottom: 0.25rem;padding-right: 0.5rem;padding-left: 0.5rem;" >
                                                <div style="font-size: 14px;color:white;text-transform: uppercase;">
                                                    <span style="margin-right: 0.25rem;">'.$i.'.</span>
                                                    <span class="">'.$project_det->project_name.'</span>
                                                    <span style="margin-right: 0.5rem;margin-left: 0.5rem;text-transform: uppercase;">'.$proStatus.'</span>  
                                                </div><!-- text-uppercase text-white fs-14 --> 
                                            </div><!-- blue-border-bottom blue-border-top px-2 py-1 details_bg -->  
                                            
                                            <div style="font-size: 13px;color:#6b7685;font-style: italic;padding-right: 0.5rem;padding-left: 0.5rem;margin-top: 0.25rem;" >
                                                '.$pro_desc.'
                                            </div>

                                            <div style="font-size: 14px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;" class="proj_start_dt">
                                                Project Start Date : '.$project_start_date.'
                                            </div>

                                            <div style="font-size: 14px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.25rem;" class="proj_end_dt">
                                                Project End Date : '.$project_end_date.'
                                            </div>

                                            <div style="font-size: 14px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.25rem;">
                                                Project Created By : '.$project_det->project_created_by.'
                                            </div>

                                            <div style="font-size: 14px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.25rem;margin-bottom: 0.25rem;">
                                                Project Creation Date & Time : '.$createdAt.'
                                            </div>

                                            <div style="border-bottom: 1px dashed #000000ff;margin-top: 0.5rem;margin-bottom: 0.5rem;margin-right: 0.5rem;margin-left: 0.5rem"></div>
                                        </div><!-- col-12 col-sm-12 -->
                                    </div><!-- row -->

                                    <div class="" style="padding-right: 0.5rem;padding-left: 0.5rem;" >
                                        <span style="text-align: left;width: 30%;">
                                            <span style="font-weight: 600;font-size: 12px;" >MODULE(s) : </span>
                                            <span style="background-color: #059c7b;font-size: 12px;padding-top:0.3rem;padding-right:0.4rem;padding-bottom:0.3rem;padding-left:0.4rem;border-radius:5px;color:#fff;">'.$thisModuleCount.'</span>
                                        </span><!-- col-6 col-sm-6 text-start -->

                                        <span style="width: 70%;padding-left:11rem;">
                                            <span style="font-size: 12px;background-color: #000;color : #fff;padding-top:0.2rem;padding-right:0.2rem;padding-bottom:0.2rem;padding-left:0.2rem;border-radius:5px;text-align: right;">
                                                '.$thisTestcaseCount.'
                                            </span>
                                            <span style="font-size: 10px;color: #6b7685;margin-right: 0.25rem;margin-left: 0.25rem;text-transform:uppercase;">Testcase(s)</span>
                                            <span style="color: #6b7685;margin-right: 0.5rem;margin-left: 0.5rem;">|</span>

                                            <span style="font-size: 12px;background-color: #000;color: #fff;margin-left: auto;padding:3px;border-radius:5px;text-align: right;">
                                                '.$thisExecutionCount.'
                                            </span>
                                            <span style="font-size: 10px;color: #6b7685;margin-right: 0.25rem;margin-left: 0.25rem;text-transform:uppercase;">Execution(s)</span>
                                            <span style="color: #6b7685;margin-right: 0.5rem;margin-left: 0.5rem;">|</span>
                                            
                                            <span style="font-size: 12px;background-color: #000;color:white;margin-left: auto;padding:3px;border-radius:5px;text-align: right;">
                                                '.$thisDefectCount.'
                                            </span>
                                            <span style="font-size: 10px;color: #6b7685;margin-right: 0.25rem;margin-left: 0.25rem;text-transform:uppercase;">Defect(s) </span>

                                        </span><!-- col-6 col-sm-6 text-end -->
                                    </div><!-- row px-2 -->

                                    <div class="row px-2" style="padding-right: 0.5rem;padding-left: 0.5rem;" >
                                        <div style="width: 100%;" class="col-12 col-sm-12">
                                            <div style="margin-top: 0.5rem;overflow-x: auto;" >
                                                <table style="border:1px solid #dbdfe6!important;border-collapse: collapse;width:100%;margin-bottom:10px;" scrollbar-width: thin;scrollbar-color: #888 #f1f1f1;padding:0.2rem;" >
                                                    <tr style="font-size:13px;">
                                                        <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Modules</th>
                                                        <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Status</th>
                                                        <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Created By</th>
                                                        <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Created On</th>
                                                        <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Developers</th>
                                                        <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Testers</th>
                                                    </tr>';
                                                    foreach($projectModules as $module_det){
                                                        if($module_det->module_status === 1){
                                                            $moduleStatus='<span style="font-size: 10px;letter-spacing: 1px;background-color:#1b9e3e;margin-left: auto;padding:3px;border-radius:5px;color:#fff;">Active</span>';
                                                        }else{
                                                            $moduleStatus='<span style="font-size: 10px;letter-spacing: 1px;background-color: #ff0000;margin-left: auto;padding:3px;border-radius:5px;color:#fff;">Inactive</span>';
                                                        }
                                                        if($module_det->created_on!=''){
                                                            $ModulecreatedAt = Carbon::parse($module_det->created_on)->format('d-m-Y H:i:s');
                                                        }else{
                                                            $ModulecreatedAt = '-';
                                                        }
                                                        $developers = $devassignDetails[$module_det->project_module_id] ?? [];
                                                        $developerNames = !empty($developers) ? implode(', ', $developers) : '-';
                                                        $testers = $testerassignDetails[$module_det->project_module_id] ?? [];
                                                        $testerNames = !empty($testers) ? implode(', ', $testers) : '-';

                                                        $html.='<tr style="background-color:white;">
                                                                    <td style="font-size:12px;padding: 0.3rem 0.3rem;border: 1px solid #dbdfe6 !important;">'.$module_det->module_name.'</td>
                                                                    <td style="font-size:12px;text-align: center;border: 1px solid #dbdfe6 !important;">'.$moduleStatus.'</td>
                                                                    <td style="font-size:12px;text-align: center;border: 1px solid #dbdfe6 !important;">'.$module_det->module_created_by.'</td>
                                                                    <td style="font-size:12px;text-align: center;border: 1px solid #dbdfe6 !important;">'.$ModulecreatedAt.'</td>
                                                                    <td style="font-size:12px;padding: 0.3rem 0.3rem;border: 1px solid #dbdfe6 !important;">'.$developerNames.'</td>
                                                                    <td style="font-size:12px;padding: 0.3rem 0.3rem;border: 1px solid #dbdfe6 !important;">'.$testerNames.'</td>
                                                                </tr>';

                                                    } // projectModules ends //
                                        $html.='</table><!-- table -->
                                            </div><!-- table-responsive mt-2 -->
                                        </div><!-- col-12 col-sm-12 -->
                                    </div><!-- row px-2 -->';

                                    $j=1;
                                    $html.='<div style="padding-right: 0.5rem;padding-left: 0.5rem;margin-top: 0.5rem;">
                                                <div style="width: 100%;">
                                                    <div style="background-color: #059c7b;color: #fff;font-weight: 600;font-size: 12px;letter-spacing: 1px;text-transform: uppercase;padding: 0.3em 1em;line-height: 1.5;width: fit-content;position: relative;display: inline-block;margin-bottom:5px;" >testcase(s)</div>
                                                </div><!-- col-12 col-sm-12 -->
                                            </div><!-- row px-2 mt-2 -->';
                                    foreach($getTestcaseData as $project_module_id => $tc_det){
                                        foreach ($tc_det as $testcase) {
                                            $test_case_id = $testcase->test_case_id;
                                            $tc_proj_id = $testcase->project_id;
                                            $priorityBadge='';
                                            switch ($testcase->tcase_priority) {
                                                case 'High':
                                                    $priorityBadge = 'background-color: #DC2626;';
                                                    break;
                                                case 'Medium':
                                                    $priorityBadge = 'background-color: #F59E0B;';
                                                    break;
                                                case 'Low':
                                                    $priorityBadge = 'background-color: #16A34A;';
                                                    break;
                                            }

                                            if($testcase->test_case_desc!=='' && $testcase->test_case_desc!==null){
                                                $desc_tc='<div class="">
                                                                <span style="text-transform: capitalize;margin-right: 0.5rem;margin-left: 0.5rem;">
                                                                    description : 
                                                                </span>
                                                                <div style="text-align: justify;color: #6b7685;text-transform: capitalize;font-style: italic;margin-right: 0.5rem;margin-left: 0.5rem;">
                                                                    '.$testcase->test_case_desc.'
                                                                </div>
                                                         </div>';
                                            }else{
                                                $desc_tc='<span style="text-transform: capitalize;margin-right: 0.5rem; 
                                                            margin-left: 0.5rem;" >description : </span>
                                                        <span style="text-transform: capitalize;margin-right: 0.5rem;margin-left: 0.5rem;">-</span>';
                                            }
                                            $xls='';
                                            if ($testcase->insert_mode === 'E') {
                                                $xls_img = public_path('images/icons/xls-file.png');
                                                $xls = '<span style="padding-bottom: 0.25rem; padding-right: 0.5rem;width: 10%;position:absolute;"><img style="padding-top:0.1rem;" src="'.$xls_img.'" height="20" width="20"  /></span>';
                                            }
                                            $tc_createdAt = Carbon::parse($testcase->created_on)->format('d-m-Y H:i:s');
                                            if($project_det->project_id === $tc_proj_id){
                                                $html.='<div style="background-color: #000;color: #fff;padding-left: 0.5rem;padding-right: 0.5rem;margin-left:0.5rem;margin-right:0.3rem;margin-top:0.5rem;height:2.0rem;margin-bottom: 0.5rem;position:relative;">
                                                            <span style="padding-bottom: 0.25rem; padding-right: 0.5rem;width: 50%;position:absolute;margin-top:0.3rem;margin-left:0.3rem;">
                                                                <span style="font-size: 12px;color: #fff;margin-top:0.5rem;padding-top:0.1rem;">
                                                                    '.$j.'.'.$testcase->testcase_number.'
                                                                </span>
                                                                <span style="font-size: 12px;color:white;margin-left: 0.1rem;margin-right:0.3rem;">[ Version : '.$testcase->testcase_version.' ]</span>
                                                                '.$xls.'
                                                            </span>

                                                            <span style="width: 50%;float:right;">
                                                                <div style="padding-top: 0.3rem;text-align: right;" >            
                                                                    <span style="font-weight: 500;background-color: #fff;color: #000;border-radius: 4px;font-size: 10px;padding:0.3rem;">Category :
                                                                        <span style="background-color: #348ee3;font-weight: 500;border-radius: 4px;font-size: 10px;color: #fff;padding:0.1rem;" >
                                                                            '.$testcase->tc_category.'
                                                                        </span>                            
                                                                    </span>

                                                                    <span style="font-weight: 500;background-color: #fff;color: #000;border-radius: 4px;font-size: 10px;padding:0.3rem;">Priority :
                                                                        <span style="font-weight: 500;border-radius: 4px;font-size:10px;color: #fff;padding:0.1rem;'.$priorityBadge.'" >
                                                                            '.$testcase->tcase_priority.'
                                                                        </span>
                                                                    </span>

                                                                    <span style="font-weight: 500;background-color: #fff;color: #000;border-radius: 4px;font-size: 10px;padding:0.3rem;">Status :
                                                                        <span style="font-weight: 500;border-radius: 4px;font-size:10px;color: #fff;padding:0.1rem;background-color: #6b7785;" >
                                                                            '.$testcase->testcase_status.'
                                                                        </span>
                                                                    </span>                                             

                                                                </div>
                                                            </span><!-- col-6 col-sm-6 px-2 py-1  -->
                                                        </div>
                                                        
                                                        <div class="">
                                                            <div style="padding-right: 1.5rem;padding-left: 0.8rem;width: 100%;">
                                                                <div style="font-size:13px;">
                                                                    <span style="margin-right: 0.5rem;margin-left: 0.5rem;text-transform: capitalize;" >title : </span>
                                                                    '.$testcase->test_case_title.'
                                                                </div>

                                                                <div style="font-size:13px;text-align: justify;margin-bottom: 0.25rem;width:94%;" >
                                                                    '.$desc_tc.'
                                                                </div>

                                                                <div style="font-size:13px;text-align: justify;width:94%;" >
                                                                    <span style="text-transform: capitalize;margin-right: 0.5rem;margin-left: 0.5rem;" >pre-condition : </span>
                                                                    <span style="text-align: justify;text-transform: capitalize;margin-right: 0.5rem;margin-left: 0.5rem;">'.$testcase->testcase_pre_condition.'</span>
                                                                </div>

                                                                <div style="font-size:13px;text-align: justify;width:94%;" >
                                                                    <span style="text-transform: capitalize;margin-right: 0.5rem;margin-left: 0.5rem;" >expected result : </span>
                                                                    <span style="text-align: justify;text-transform: capitalize;margin-right: 0.5rem;margin-left: 0.5rem;">'.$testcase->testcase_expected_result.'</span>
                                                                </div>

                                                                <div style="font-size:13px;text-align: justify;">
                                                                    <span style="text-transform: capitalize;margin-right: 0.5rem;margin-left: 0.5rem;">Testcase  Created By : </span>
                                                                    '.$testcase->tc_created_by.'
                                                                </div>

                                                                <div style="font-size:13px;text-align: justify;">
                                                                    <span style="text-transform: capitalize;margin-right: 0.5rem;margin-left: 0.5rem;">Testcase  Creation Date & Time : </span>
                                                                    '.$tc_createdAt.'
                                                                </div>

                                                            </div><!-- col-12 col-sm-12 -->
                                                        </div><!-- row -->';
                                                    $matchingComments = Testcase_comment::where('test_case_id', $test_case_id)->get();
                                                    $matchingExpDates = TestcaseExpDate::where('test_case_id', $test_case_id)->get();
                                                    $matchingAttachments = TestcaseAttachment::where('test_case_id', $test_case_id)->get();

                                                    //$matchingExecutions = Execution::where('test_case_id', $test_case_id)->get();
                                                    //$matchingExecComments = ExecutionComment::where('test_case_id', $test_case_id)->get();
                                                    //$matchingExecAttachments = ExecutionAttachment::where('test_case_id', $test_case_id)->get();

                                                    $matchingExecutions = Execution::query()->select([
                                                        'executions.execution_id',
                                                        'executions.execution_status',
                                                        'executions.created_on',
                                                        'users.name as executed_by',
                                                        'testcase_status.testcase_status',
                                                        'executions.test_case_id',
                                                        'testcases.test_case_id'
                                                    ])
                                                    ->leftJoin('testcases','testcases.test_case_id','=','executions.test_case_id')
                                                    ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','executions.testcase_status_id')
                                                    ->leftJoin('users', 'users.user_id', '=', 'executions.executed_by')
                                                    ->where('testcases.test_case_id', $test_case_id)
                                                    ->get();

                                                    $execution_ids = $matchingExecutions->flatten()->pluck('execution_id')->toArray();

                                                    $matchingExecComments = ExecutionComment::whereIn('execution_id', $execution_ids)->with('commenter')->get();
                                                    $matchingExecAttachments = ExecutionAttachment::whereIn('execution_id', $execution_ids)->with('creator')->get();

                                                    if(!empty($execution_ids)){
                                                        $getDefectData = Defect::query()->select([
                                                            'defects.execution_id',
                                                            'defects.defect_Code',
                                                            'defects.defect_title',
                                                            'defects.defect_desc',
                                                            'defect_severities.defect_severity',
                                                            'defect_priorities.defect_priority',
                                                            'defect_status.defect_status',
                                                            'defect_types.defect_type',
                                                            'defects.reviewed',
                                                            'users.name as defect_reviewed_by',
                                                            'defects.reviewed_dttm',
                                                            'u1.name as defect_assigned_by',
                                                            DB::raw('(SELECT GROUP_CONCAT(users.name SEPARATOR ", ") 
                                                            FROM users 
                                                            WHERE FIND_IN_SET(users.user_id, defects.assigned_to)) as assigned_to_names'),
                                                            'defects.defect_assigned_dttm',
                                                            'defects.resolve_by_dt',
                                                            'defects.defect_inprogress_dt',
                                                            'defects.defect_resolved_dt',
                                                            'defects.defect_closing_date',
                                                            'u2.name as defect_closed_by',
                                                            'u3.name as defect_created_by',
                                                            'defects.created_on'
                                                        ])
                                                        ->leftJoin('executions','executions.execution_id','=','defects.execution_id')
                                                        ->leftJoin('defect_severities', 'defect_severities.defect_sev_id', '=','defects.defect_severity')
                                                        ->leftJoin('defect_priorities', 'defect_priorities.defect_pri_id','=','defects.defect_priority')
                                                        ->leftJoin('defect_status', 'defect_status.defect_status_id','=','defects.defect_status')
                                                        ->leftJoin('defect_types', 'defect_types.defect_type_id','=','defects.defect_type')
                                                        ->leftJoin('users', 'users.user_id','=','defects.reviewd_by')
                                                        ->leftJoin('users as u1', 'u1.user_id','=','defects.assigned_by')
                                                        ->leftJoin('users as u2', 'u2.user_id','=','defects.defect_closed_by')
                                                        ->leftJoin('users as u3', 'u3.user_id','=','defects.created_by')
                                                        ->whereIn('defects.execution_id', $execution_ids)
                                                        ->get();
                                                    }else{
                                                        $getDefectData = collect([]);
                                                    }
                                                    
                                                    $tc_cmnt_icon = public_path('/images/icons/comments-1.png');
                                                    $tc_date_icon = public_path('/images/icons/calendar-1.png');
                                                    $tc_attach_icon = public_path('/images/icons/attachment-1.png');
                                                    $html.='<div style="width: 100%;margin-bottom: 0.1rem;margin-top: 0.8rem;margin-right: 0.25rem;margin-left: 0.5rem;" >
                                                                    <div style="font-weight: 600;font-size: 14px;letter-spacing: 1px;color: #3399ff;text-transform: uppercase;display: flex; align-items: center;">
                                                                        <img style="margin-right: 0.3rem;margin-left: 0.8rem;" src="'.$tc_cmnt_icon.'" height="25" width="25" />
                                                                        <div style="display: inline-flex; align-items: center;">
                                                                            <sup style="line-height: 1.2;">testcase comment(s) - </sup>            
                                                                            <span style="font-size: 12px;color: #6b7785;">
                                                                                <sup>('.$matchingComments->count().') Comment<small></sup><sup>(s)</sup></small> 
                                                                            </span>  
                                                                        </div>                                
                                                                    </div><!-- text-uppercase fs-14 font-600 ls-1 text-info -->                             
                                                            </div><!-- row mt-2 mb-2 mx-1 -->';
                                                    if($matchingComments->count() > 0){
                                                        $html.='<div style="margin-right: 0.5rem;margin-left: 0rem;">
                                                                    <div style="margin-bottom: 0.1rem;width: 100%;margin-right: 0.2rem;margin-left: 0rem;" >
                                                            
                                                                        <ol style="font-size: 12px;list-style-type: none;margin-left: 0rem;padding-left: 1.5rem;padding-right: 0.1rem;" >';
                                                                    $k=1;
                                                                    foreach($matchingComments as $tc_cmnt){
                                                                        if($tc_cmnt->created_on!=''){
                                                                            $tc_comment_createdAt = Carbon::parse($tc_cmnt->created_on)->format('d-m-Y h:i A');
                                                                        }else{
                                                                            $tc_comment_createdAt = '-';
                                                                        }                                                                        
	                                                                    $left_quote = public_path('images/icons/left-quote.png');
                                                                        $right_quote = public_path('images/icons/right-quote.png');

                                                                        $html.='<div style="width:100%">
                                                                                    <li style="border-width: 2px;border-style: solid;border-color: black;border-radius: 0.375rem;box-shadow: rgba(0, 0, 0, 0.3) 0px 4px 15px;font-size: 13px;margin-bottom: 0.25rem;background-color:white;padding-top:0.7rem;padding-left:0.5rem;padding-bottom:1.5rem;">
                                                                                
                                                                                    <span style="margin-right: 0.25rem;" >'.$k.'.</span>
                                                                                    
                                                                                    <sup>
                                                                                        <img style="" src="'.$left_quote.'" height="8" width="8" />
                                                                                    </sup>

                                                                                    <span style="text-transform:uppercase;font-size:12px;color: #6b7785;">
                                                                                        '.$tc_cmnt->testcase_comment.'
                                                                                    </span>

                                                                                    <sup>
                                                                                        <img style="" src="'.$right_quote.'" height="8" width="8" />
                                                                                    </sup> 
                                                                                

                                                                                    <div style="font-size: 12px;color: #6b7785;font-style: italic;padding-bottom:1.5rem;float: right;margin-right:0.5rem;">- commented by '.$tc_cmnt->commenter->name.' on '.$tc_comment_createdAt.'</div>
                                                                                    
                                                                                </li></div>';
                                                                        $k++;
                                                                    }
                                                            $html.='</ol></div></div>';
                                                    }else{
                                                        $html.='<div style="margin-right: 0.5rem;margin-left: 0rem" >
                                                                    <div style="margin-bottom: 0.1rem;width: 100%;margin-right: 0.2rem;margin-left: 0rem;" >
                                                                        <ol style="font-size: 12px;list-style-type: none;margin-left: 0rem;padding-left: 1.5rem;padding-right: 0.1rem;" >
                                                                            <sup>
                                                                                <li style="border-width: 2px;border-style: solid;border-color: black;border-radius: 0.375rem;box-shadow: rgba(0, 0, 0, 0.3) 0px 4px 15px;font-size: 13px;margin-bottom: 0.25rem;background-color:white;padding-top:0.7rem;padding-left:0.5rem;padding-bottom:0.5rem;">
                                                                                <div style="font-size: 12px;color: rgb(255, 0, 0);text-transform: capitalize;text-align: left;">no comment<small>(s)</small></div>
                                                                                </li>
                                                                            </sup>
                                                                        </ol>
                                                                    </div>
                                                                </div><!-- row mx-2 -->';
                                                    }
                                                    $html.='<div style="margin-bottom: 0.3rem;margin-top: 0.7rem;
                                                            margin-right: 0.25rem;margin-left: 1.0rem;">
                                                                <div style="width: 100%;margin-right: 0.25rem;margin-left: 0.25rem;">
                                                                    <div style="font-weight: 600;font-size: 14px;letter-spacing: 1px;color: #3399ff;text-transform: uppercase;">
                                                                        <div style="font-weight: 600;font-size: 14px;letter-spacing: 1px;color:#3399ff;text-transform: uppercase;">
                                                                            <img style="margin-right: 0.3rem;margin-top: 0.5rem;" src="'.$tc_date_icon.'" height="25" width="25" />
                                                                            <sup>Expected Execution Date(s) : </sup>';
                                                                            if($matchingExpDates->count() === 0){
                                                                                $html.='<span style="color: #000; font-size: 14px;text-align: right;"><sup>';
                                                                                    if($testcase->expected_execution_date){
                                                                                        $html.=  Carbon::parse($testcase->expected_execution_date)->format('d-m-Y');
                                                                                    }else{
                                                                                        $html.= ' NO DATE';
                                                                                    }
                                                                                $html.='</sup></span>';
                                                                            }
                                                                            $html.='<span style="font-size: 12px;color: #6b7785;"></span>';
                                                                $html.='</div>
                                                                    </div>
                                                                </div>';
                                                        if($matchingExpDates->count() > 0){
                                                            $html.='<div style="padding-right: 0.5rem;padding-left: 0.5rem;"> 
                                                                    <div style="width: 100%;" class="col-12 col-sm-12" >
                                                                        <div style="margin-top: 0.5rem;overflow-x: auto;">
                                                                            <table style="border:1px solid #dbdfe6!important;border-collapse: collapse;width:100%;margin-bottom:10px;" scrollbar-width: thin;scrollbar-color: #888 #f1f1f1;padding:0.2rem;margin-right: 0.5rem;margin-left: 0.5rem;">
                                                                                <tr>
                                                                                    <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;">sr no</th>
                                                                                    <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;">Old Date</th>
                                                                                    <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;">Changed Date</th>
                                                                                    <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;">Reason</th>
                                                                                    <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;">Date & Time</th>
                                                                                    <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;">Comment By</th>
                                                                                </tr>';
                                                                                $z=1;
                                                                                foreach($matchingExpDates as $tc_exp_dt){
                                                                                    if($tc_exp_dt->created_on!=''){
                                                                                        $cmntUpdtAt = Carbon::parse($tc_exp_dt->created_on)->format('d-m-Y H:i:s');
                                                                                    }else{
                                                                                        $cmntUpdtAt = '-';
                                                                                    } 
                                                                                    $html.='<tr style="background-color: #fff;" >
                                                                                            <td style="font-size:12px;padding: 0.3rem 0.3rem;text-align:center;border: 1px solid #dbdfe6 !important;">'.$z.'.</td>
                                                                                            <td style="font-size:12px;padding: 0.3rem 0.3rem;text-align:center;border: 1px solid #dbdfe6 !important;">'.Carbon::parse($tc_exp_dt->old_date)->format('d-m-Y').'</td>
                                                                                            <td style="font-size:12px;padding: 0.3rem 0.3rem;text-align:center;border: 1px solid #dbdfe6 !important;">'.Carbon::parse($tc_exp_dt->changed_date)->format('d-m-Y').'</td>
                                                                                            <td style="font-size:12px;padding: 0.3rem 0.3rem;border: 1px solid #dbdfe6 !important;">'.$tc_exp_dt->reason.'.</td>
                                                                                            <td style="font-size:12px;padding: 0.3rem 0.3rem;text-align:center;border: 1px solid #dbdfe6 !important;">'.$cmntUpdtAt.'</td>
                                                                                            <td style="font-size:12px;padding: 0.3rem 0.3rem;border: 1px solid #dbdfe6 !important;">'.$tc_exp_dt->datechanger->name.'</td>
                                                                                            </tr>';
                                                                                    $z++;
                                                                                } // matchingExpDates - loop //
                                                                    $html.='</table>
                                                                        </div>
                                                                    </div>
                                                                </div>';
                                                        }
                                                    $html.='<div style="width: 100%;margin-bottom: 0.1rem;margin-top: 0.8rem;margin-right: 0.25rem;" >
                                                                <div style="font-weight: 600;font-size: 14px;letter-spacing: 1px;color: #3399ff;text-transform: uppercase;display: flex; align-items: center;">
                                                                    <img style="margin-right: 0.3rem;margin-left: 0.5rem;" src="'.$tc_attach_icon.'" height="25" width="25" />
                                                                    <div style="display: inline-flex; align-items: center;">
                                                                        <sup style="line-height: 1.2;">testcase attachment(s) - </sup> 
                                                                        <span style="font-size: 12px;color: #6b7785;">
                                                                            <sup>('.$matchingAttachments->count().') Attachment<small></sup><sup>(s)</sup> </small> 
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>';

                                                    $html.='<div class="" style="padding-right: 0.5rem;padding-left: 0.5rem;" >';
                                                        if($matchingAttachments->count() > 0){
                                                    $html.='<div style="">
                                                                <div style="margin-top: 0.3rem;overflow-x: auto;" >
                                                                    <table style="border:1px solid #dbdfe6!important;border-collapse: collapse;width:100%;margin-bottom:10px;" scrollbar-width: thin;scrollbar-color: #888 #f1f1f1;padding:0.2rem;margin-right: 0.5rem;margin-left: 0.5rem;">
                                                                        <tr style="font-size:13px;">
                                                                            <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;width:10%;">Attachment</th>
                                                                            <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Attached By</th>
                                                                            <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Attachment Date & Time</th>
                                                                        </tr>';
                                                                        foreach($matchingAttachments as $tc_attach){
                                                                            $attachedPhotoPath = public_path('images/'.$tc_attach->testcase_attachment);
                                                                            if($tc_attach->attached_on){
                                                                                $attach_dt_tm = Carbon::parse($tc_attach->attached_on)->format('d-m-Y H:i:s');
                                                                            }else{
                                                                                $attach_dt_tm='-';
                                                                            }
                                                                            $html.='<tr style="background-color:white;">
                                                                                        <td style="font-size:12px;padding: 0.3rem 0.3rem;text-align: center;border: 1px solid #dbdfe6 !important;">
                                                                                            <img src="'.$attachedPhotoPath.'"  height="50" width="50" style="border-radius:4px;" />
                                                                                        </td>
                                                                                            <td style="font-size:12px;
                                                                                            padding: 0.3rem 0.3rem;text-align: center;border: 1px solid #dbdfe6 !important;">'.$tc_attach->creator->name.'</td>
                                                                                            <td style="font-size:12px;
                                                                                            padding: 0.3rem 0.3rem;text-align: center;border: 1px solid #dbdfe6 !important;">'.$attach_dt_tm.'</td>
                                                                                    </tr>';
                                                                        } // matchingAttachments - loop ends //
                                                            $html.='</table>
                                                                </div>
                                                            </div>';
                                                        }else{
                                                            //$html.='';
                                                        }
                                                    $html.='</div>';
                                                $html.='<!-- E X E C U T I O N S -->';
                                                $html.='<div style="padding-right: 0.5rem;padding-left: 0.5rem;margin-top: 0.5rem;">
                                                            <div style="width: 100%;">
                                                                <div style="background-color: #90c94b;color: #fff;font-weight: 600;font-size: 12px;letter-spacing: 1px;text-transform: uppercase;padding: 0.3em 1em;line-height: 1.5;width: fit-content;position: relative;display: inline-block;margin-bottom:5px;" >execution(s)</div>
                                                            </div><!-- col-12 col-sm-12 -->
                                                        </div><!-- row px-2 mt-2 -->';
                                                if($testcase->testcase_post_condition){
                                                    $tc_post_cond = $testcase->testcase_post_condition;
                                                }else{
                                                    $tc_post_cond = '-';
                                                }
                                                if($testcase->testcase_actual_result){
                                                    $tc_actual_res = $testcase->testcase_actual_result;
                                                }else{
                                                    $tc_actual_res = '-';
                                                }
                                                if($testcase->testcase_steps_and_data){
                                                    $tc_steps_data = $testcase->testcase_steps_and_data;
                                                }else{
                                                    $tc_steps_data = '-';
                                                }
                                                $right_arrow = public_path('/images/icons/right-arrow.png');
                                                $html.='<div style="margin-right: 0.5rem;margin-left: 0.5rem" >
                                                            <div style="width:100%;">
                                                                <div style="font-size: 14px;margin-right: 0.25rem;margin-top: 0.5rem;padding-right: 0.5rem;padding-left: 0.5rem;">
                                                                    <img src="'.$right_arrow.'"  height="10" width="10" />
                                                                    Post Condition : '.$tc_post_cond.'
                                                                </div>
                                                                <div style="font-size: 14px;margin-right: 0.25rem;margin-top: 0.5rem;padding-right: 0.5rem;padding-left: 0.5rem;">
                                                                    <img src="'.$right_arrow.'"  height="10" width="10" />
                                                                    Actual Result : '.$tc_actual_res.'
                                                                </div>
                                                                <div style="font-size: 14px;margin-right: 0.25rem;margin-top: 0.5rem;padding-right: 0.5rem;padding-left: 0.5rem;">
                                                                    <img src="'.$right_arrow.'"  height="10" width="10" />
                                                                    Steps & Data : '.$tc_steps_data.'
                                                                </div>
                                                            </div><!-- col-12 col-sm-12 -->
                                                        </div><!-- row mx-2 -->';
                                                if($matchingExecutions->count() > 0){
                                                    $html.= '<div class="" style="padding-right: 0.5rem;padding-left: 0.5rem;" >
                                                                <div style="">
                                                                    <div style="margin-top: 0.3rem;overflow-x: auto;" >
                                                                        <table style="border:1px solid #dbdfe6!important;border-collapse: collapse;width:100%;margin-bottom:10px;" scrollbar-width: thin;scrollbar-color: #888 #f1f1f1;padding:0.2rem;margin-right: 0.5rem;margin-left: 0.5rem;">
                                                                            <tr style="font-size:13px;">
                                                                                <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Execution By</th>
                                                                                <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Updated Testcase Status</th>
                                                                                <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Execution Status</th>
                                                                                <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Date & Time</th>
                                                                            </tr>';
                                                                    foreach($matchingExecutions as $tc_execute){
                                                                        $execution_id = $tc_execute->execution_id;
                                                                        if($tc_execute->created_on){
                                                                            $execDoneDate = Carbon::parse($tc_execute->created_on)->format('d-m-Y H:i:s');
                                                                        }else{
                                                                            $execDoneDate = '-';
                                                                        }
                                                                        if($tc_execute->execution_status === 'Pass'){
                                                                            $cls_txt = 'color: #18c145';
                                                                        }else{
                                                                            $cls_txt = 'color: #ff0000';
                                                                        }
                                                                        $execStatustxtClr = '';
                                                                        switch ($tc_execute->testcase_status) {
                                                                            case 'New':
                                                                                $execStatustxtClr = 'color: #5856d6';
                                                                                break;
                                                                            case 'Attempted':
                                                                                $execStatustxtClr = 'color: #f9b115';
                                                                                break;
                                                                            case 'Closed':
                                                                                $execStatustxtClr = 'color: #1b9e3e';
                                                                                break;
                                                                        }
                                                                        $html.='<tr style="background-color: #fff;" class="bg-white">
                                                                                    <td style="font-size:12px;padding: 0.3rem 0.3rem;text-align:center;border: 1px solid #dbdfe6 !important;">'.$tc_execute->executed_by.'</td>
                                                                                    <td style="font-size:12px;padding: 0.3rem 0.3rem;text-align:center; text-transform: uppercase;font-weight:600;border: 1px solid #dbdfe6 !important; '.$execStatustxtClr.'" >'.$tc_execute->testcase_status.'</td>
                                                                                    <td style="font-size:12px;padding: 0.3rem 0.3rem;text-align:center; text-transform: uppercase;font-weight:600;border: 1px solid #dbdfe6 !important; '.$cls_txt.'" >'.$tc_execute->execution_status.'</td>
                                                                                    <td style="font-size:12px;padding: 0.3rem 0.3rem;text-align:center;border: 1px solid #dbdfe6 !important;">'.$execDoneDate.'</td>
                                                                                </tr>';
                                                                    } //  matchingExecutions - loop //
                                                                $html.='</table>
                                                                    </div>
                                                                </div>
                                                            </div>';

                                                }else{
                                                    $html.='<div style="margin-right: 0.5rem;margin-left: 0.5rem;" >
                                                                <div style="width:100%;margin-bottom: 0.5rem;margin-top: 0.25rem;">
                                                                    <div style="font-size: 14px;color: rgb(255, 0, 0);text-transform: uppercase;text-align: left;margin-right: 0.5rem;margin-left: 0.3rem;">Execution Pending</div>
                                                                </div><!-- col-12 col-sm-12 mb-2 mt-1 -->
                                                            </div><!-- row mx-2 -->';                                    
                                                }
                                                $html.='<!-- execution comment icon here -->';
                                                $exe_comm_icon = public_path('/images/icons/comments-2.png');
                                                $html.='<div style="width:100%;margin-top: 0.3rem;margin-right: 0.25rem;" >                       
                                                            <div style="font-weight: 600;font-size: 14px;letter-spacing: 1px;color: #3399ff;text-transform: uppercase;display: flex; align-items: center;" >                          
                                                                <img style="margin-right: 0.3rem;margin-left: 0.5rem;" src="'.$exe_comm_icon.'" height="25" width="25" />
                                                                <div style="display: inline-flex; align-items: center;">
                                                                    <sup style="line-height: 1.2;">execution comment(s) - </sup>
                                                                    <span style="font-size:12px;color: #6b7785">
                                                                        <sup>('.$matchingExecComments->count().')      Comment<small></sup><sup>(s)</sup></small> 
                                                                    </span>
                                                                </div>
                                                            </div><!-- text-uppercase fs-14 font-600 ls-1 text-info -->                     
                                                        </div><!-- row mt-2 mb-2 mx-1 -->'; 

                                                if($matchingExecComments->count() > 0){
                                                    $html.='<div style="margin-right: 0.5rem;margin-left: 0rem;">
                                                                <div style="margin-bottom: 0.1rem;width:100%;margin-right: 0.2rem;margin-left: 0rem;">
                                                                    <ol style="font-size: 12px;list-style-type: none;margin-left: 0rem;padding-left: 0.5rem;padding-right: 0.1rem;">';
                                                                        $m=1;
                                                                        foreach($matchingExecComments as $exec_cmnt){
                                                                            if($exec_cmnt->created_on){
                                                                                $exec_comment_createdAt = Carbon::parse($exec_cmnt->created_on)->format('d-m-Y h:i A');
                                                                            }else{
                                                                                $exec_comment_createdAt = '-';
                                                                            }
                                                                            $ex_left_quote = public_path('images/icons/left-quote.png');
					                                                        $ex_right_quote = public_path('images/icons/right-quote.png');

                                                                            $html.='<div style="width:100%">
								                                                        <li style="border-width: 2px;border-style: solid;border-color: black;border-radius: 0.375rem;box-shadow: rgba(0, 0, 0, 0.3) 0px 4px 15px;font-size: 13px;margin-bottom: 0.2rem;background-color:white;padding-top:0.6rem;padding-left:0.5rem;padding-bottom:1.5rem;">                     
                                                                                            <span style="margin-right: 0.25rem;" >'.$m.'.</span>
                                    
                                                                                            <sup>
                                                                                                <img style="" src="'.$ex_left_quote.'" height="8" width="8" />
                                                                                            </sup>

                                                                                            <span style="text-transform:uppercase;font-size:12px;color: #6b7785;">'.$exec_cmnt->execution_comment.'
                                                                                            </span>

                                                                                            <sup>
                                                                                                <img style="" src="'.$ex_right_quote.'" height="8" width="8" />
                                                                                            </sup>        

                                                                                            <div style="font-size: 12px;color: #6b7785;font-style: italic;padding-bottom:1.5rem;float: right;margin-right:0.5rem;">- commented by '.$exec_cmnt->commenter->name.' on '.$exec_comment_createdAt.'</div>               
                                                                                        </li>
                                                                                    </div>';
                                                                            $m++;
                                                                        }
                                                            $html.='</ol></div></div>';
                                                }else{
                                                    $html.='<div style="margin-right: 0.5rem;margin-left: 0rem" >
                                                                <div style="margin-bottom: 0.1rem;width: 100%;margin-right: 0.2rem;margin-left: 0rem;" >
                                                                    <ol style="font-size: 12px;list-style-type: none;margin-left: 0rem;padding-left: 0.5rem;padding-right: 0.1rem;" >
                                                                        <sup>
                                                                            <li style="border-width: 2px;border-style: solid;border-color: black;border-radius: 0.375rem;box-shadow: rgba(0, 0, 0, 0.3) 0px 4px 15px;font-size: 13px;margin-bottom: 0.25rem;background-color:white;padding-top:0.7rem;padding-left:0.5rem;padding-bottom:0.5rem;">
                                                                            <div style="font-size: 12px;color: rgb(255, 0, 0);text-transform: capitalize;text-align: left;">no comment<small>(s)</small></div>
                                                                            </li>
                                                                        </sup>
                                                                    </ol>
                                                                </div>
                                                            </div><!-- row mx-2 -->';
                                                }

                                                $exe_att_icon = public_path('/images/icons/attachment-3.png');
                                                $html.='<div style="width: 100%;margin-bottom: 0.1rem;margin-top: 0.3rem;margin-right: 0.25rem;margin-left: 0.5rem;" >
                                                            
                                                                <div style="font-weight: 600;font-size: 14px;letter-spacing: 1px;color: #3399ff;text-transform: uppercase;display: flex; align-items: center;">
                                                                    <img style="margin-right: 0.3rem;margin-left: 0.3rem;" src="'.$exe_att_icon.'" height="25" width="25" />
                                                                    <div style="display: inline-flex; align-items: center;">
                                                                        <sup style="line-height: 1.2;">execution attachment(s) - </sup> 
                                                                        <span style="font-size: 12px;color: #6b7785;">
                                                                            <sup>('.$matchingExecAttachments->count().') Attachment<small></sup><sup>(s)</sup> </small> 
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                        </div>';

                                                $html.='<div style="padding-right: 0.5rem;padding-left: 0.5rem;" >';
                                                            if($matchingExecAttachments->count() > 0){
                                                                $html.='<div style="width: 100%;">
                                                                            <div style="margin-top: 0.3rem;overflow-x: auto;" >
                                                                                <table style="border:1px solid #dbdfe6!important;border-collapse: collapse;width:100%;margin-bottom:10px;" scrollbar-width: thin;scrollbar-color: #888 #f1f1f1;padding:0.2rem;margin-right: 0.5rem;margin-left: 0.5rem;">
                                                                                    <tr style="">
                                                                                        <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;width:10%;">Attachment</th>
                                                                                        <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Attached By</th>
                                                                                        <th style="font-size: 11px;text-transform: uppercase;text-align: center;background-color: #D0DFEC;padding: 0.3rem 0.3rem;">Attachment Date & Time</th>
                                                                                    </tr>';
                                                                                    foreach($matchingExecAttachments as $exct_attach){
                                                                                        $exe_attachedPhotoPath = public_path('images/'.$exct_attach->execution_attachment);
                                                                                        if($exct_attach->attached_on){
                                                                                            $exe_attach_dt_tm = Carbon::parse($exct_attach->attached_on)->format('d-m-Y H:i:s');
                                                                                        }else{
                                                                                            $exe_attach_dt_tm='-';
                                                                                        }
                                                                                        $html.='<tr style="background-color:white;">
                                                                                                    <td style="font-size:12px;padding: 0.3rem 0.3rem;text-align: center;border: 1px solid #dbdfe6 !important;">
                                                                                                        <img src="'.$exe_attachedPhotoPath.'"  height="50" width="50" style="border-radius:4px;" />
                                                                                                    </td>
                                                                                                        <td style="font-size:12px;font-size:12px;padding: 0.3rem 0.3rem;text-align: center;border: 1px solid #dbdfe6 !important;">'.$exct_attach->creator->name.'</td>
                                                                                                        <td style="font-size:12px;font-size:12px;padding: 0.3rem 0.3rem;text-align: center;border: 1px solid #dbdfe6 !important;">'.$exe_attach_dt_tm.'</td>
                                                                                                </tr>';
                                                                                    } // matchingExecAttachments - loop //

                                                                       $html.= '</table>
                                                                            </div>
                                                                        </div>';
                                                            }else{
                                                                //$html.='';
                                                            }
                                                $html.='</div>';
                                                $html.='<!-- EXECUTION ENDS -->';

                                                $html.='<!-- DEFECTS -->';

                                                $html.='<div style="padding-right: 0.5rem;padding-left: 0.5rem;margin-top: 0.5rem;">
                                                            <div style="width: 100%;">
                                                                <div style="background-color: #ffcd03;color: #fff;font-weight: 600;font-size: 12px;letter-spacing: 1px;text-transform: uppercase;padding: 0.3em 1em;line-height: 1.5;width: fit-content;position: relative;display: inline-block;margin-bottom:5px;" >defect(s)</div>
                                                            </div><!-- col-12 col-sm-12 -->
                                                        </div><!-- row px-2 mt-2 -->';

                                                if($getDefectData->count() > 0){
                                                    $html.='<div style="margin-right: 0.5rem;margin-left: 0.5rem;">';
                                                    foreach($getDefectData as $defect){
                                                        if($defect->created_on){
                                                            $defectCreatedAt = Carbon::parse($defect->created_on)->format('d-m-Y H:i:s');
                                                        }else{
                                                            $defectCreatedAt = '-';
                                                        }
                                                        if($defect->reviewed_dttm){
                                                            $reviewed_dt_Tm = Carbon::parse($defect->reviewed_dttm)->format('d-m-Y H:i:s');
                                                        }else{
                                                            $reviewed_dt_Tm = '-';
                                                        }
                                                        if($defect->defect_assigned_dttm){
                                                            $def_assigned_dttm = Carbon::parse($defect->defect_assigned_dttm)->format('d-m-Y H:i:s');
                                                        }else{
                                                            $def_assigned_dttm = '-';
                                                        }
                                                        if($defect->resolve_by_dt){
                                                            $def_resolve_by_dt = Carbon::parse($defect->resolve_by_dt)->format('d-m-Y');
                                                        }else{
                                                            $def_resolve_by_dt = '-';
                                                        }
                                                        if($defect->defect_inprogress_dt){
                                                            $def_in_progress_dt = Carbon::parse($defect->defect_inprogress_dt)->format('d-m-Y');
                                                        }else{
                                                            $def_in_progress_dt = '-';
                                                        }
                                                        if($defect->defect_resolved_dt){
                                                            $def_resolved_dt = Carbon::parse($defect->defect_resolved_dt)->format('d-m-Y');
                                                        }else{
                                                            $def_resolved_dt = '-';
                                                        }
                                                        if($defect->defect_closing_date){
                                                            $def_closing_dt = Carbon::parse($defect->defect_closing_date)->format('d-m-Y');
                                                        }else{
                                                            $def_closing_dt = '-';
                                                        }
                                                        if($defect->created_on){
                                                            $def_created_on = Carbon::parse($defect->created_on)->format('d-m-Y H:i:s');
                                                        }else{
                                                            $def_created_on = '-';
                                                        }
                                                        if($defect->defect_assigned_by){
                                                            $def_assigned_by = $defect->defect_assigned_by;
                                                        }else{
                                                            $def_assigned_by = '-';
                                                        }
                                                        if($defect->assigned_to_names){
                                                            $def_assigned_to = $defect->assigned_to_names;
                                                        }else{
                                                            $def_assigned_to = '-';
                                                        }
                                                        if($defect->defect_reviewed_by){
                                                            $det_reviewed_by = $defect->defect_reviewed_by;
                                                        }else{
                                                            $det_reviewed_by = '-';
                                                        }
                                                        if($defect->defect_closed_by){
                                                            $def_closed_by = $defect->defect_closed_by;
                                                        }else{
                                                            $def_closed_by = '-';
                                                        }
                                                        if($defect->defect_created_by){
                                                            $def_created_by = $defect->defect_created_by;
                                                        }else{
                                                            $def_created_by = '-';
                                                        }

                                                        $severityBadge = '';
                                                        switch ($defect->defect_severity) {
                                                            case 'high':
                                                                $severityBadge = 'red-badge';
                                                                break;
                                                            case 'medium':
                                                                $severityBadge = 'orange-badge';
                                                                break;
                                                            case 'low':
                                                                $severityBadge = 'green-badge';
                                                                break;
                                                        }
                                                        $def_arrow_icon = public_path('/images/icons/right.png');
                                                        $html.='<div style="padding-left: 1rem;margin-bottom: 0.5rem;">
                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;"> 
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />
                                                                        <span style="font-weight:600;">Defect Code : </span>
                                                                        '.$defect->defect_Code.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;"> 
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;">Defect Title : </span>
                                                                        '.$defect->defect_title.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;"> 
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;">Description : </span>
                                                                        '.$defect->defect_desc.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />    
                                                                        <span style="font-weight:600;"> Severity : </span>
                                                                        '.$defect->defect_severity.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />      
                                                                        <span style="font-weight:600;"> Priority : </span>
                                                                        '.$defect->defect_priority.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;"> Status : </span>
                                                                        '.$defect->defect_status.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">   
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" /> 
                                                                        <span style="font-weight:600;"> Type : </span>';
                                                                        if($defect->defect_type === 'bug'){
                                                                            $html.='<img src="" /> - <span>'.$defect->defect_type.'</span>';
                                                                        }else{
                                                                            $html.='<img src="" /> - <span>'.$defect->defect_type.'</span>';
                                                                        }                                               
                                                             $html.='</div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />    
                                                                        <span style="font-weight:600;"> Defect Reviewed ?  : </span>';
                                                                        if($defect->reviewed===1){
                                                                            $html.='Yes';
                                                                        }else{
                                                                            $html.='No';
                                                                        }
                                                            $html.='</div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;"> Defect Reviewed By : </span>
                                                                        '.$det_reviewed_by.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />    
                                                                        <span style="font-weight:600;"> Review Date & Time : </span>
                                                                        '.$reviewed_dt_Tm.'
                                                                    </div>
                                                                </div>';
                                                                
                                                        $html.='<div style="padding-left: 1rem;margin-bottom: 0.5rem;">
                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;"> Assigned by : </span>
                                                                        '.$def_assigned_by.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;"> Assigned To : </span>
                                                                        '.$def_assigned_to.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;"> Defect Assigned Date & Time : </span>
                                                                        '.$def_assigned_dttm.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;"> Defect Resolved By Date : </span>
                                                                        '.$def_resolve_by_dt.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />  
                                                                        <span style="font-weight:600;">Defect In Progress Date : </span>
                                                                        '.$def_in_progress_dt.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;">Defect Resolved Date : </span>
                                                                        '.$def_resolved_dt.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;">Defect Closing Date : </span>
                                                                        '.$def_closing_dt.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;">Defect Closed By : </span>
                                                                        '.$def_closed_by.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;">Defect Creation Date & Time : </span>
                                                                        '.$def_created_on.'
                                                                    </div>

                                                                    <div style="font-size: 13px;padding-right: 0.5rem;padding-left: 0.5rem;margin-right: 0.25rem;margin-top: 0.5rem;">
                                                                        <img src="'.$def_arrow_icon.'"  height="10" width="10" />   
                                                                        <span style="font-weight:600;">Defect Created By : </span>
                                                                        '.$def_created_by.'
                                                                    </div>

                                                                </div>';

                                                    } // $getDefectData - loop //
                                                    $html.='</div>';
                                                }else{
                                                    $html.='<div style="margin-right: 0.5rem;margin-left: 0.5rem;">
                                                                <div style="width:100%;margin-bottom: 0.5rem;margin-top: 0.25rem">
                                                                    <div style="font-size: 14px;color: #ff0000;text-transform: uppercase;text-align: left;margin-right: 0.5rem;margin-left: 0.3rem;">defect pending</div>
                                                                </div>
                                                            </div>';
                                                } // IF - $getDefectData->count() //
                                                //$html.='';

                                                $html.='</div>';
                                                $j++;
                                            } // $project_det->project_id === $tc_proj_id // 
                                        }  // $tc_det as $testcase //
                                    }  // getTestcaseData - loop //               

                    $html.='</div><!-- aliceblue  -->';
                        $html.='</hr>';
                        $i++;
                    } // projectDetails //
        $html.='</div><!-- black-border p-2 -->';

        $pdf = PDF::loadHTML($html);
        return $pdf->download('summerized_report_'.$date.'.pdf');
    }
}
