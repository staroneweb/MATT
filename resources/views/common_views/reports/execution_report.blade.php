@extends('admin.layouts.master')
@section('title', 'Execution Report')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="#">Report Management</a></li>
            <li class="breadcrumb-item active"><span>Execution Report</span></li>
        </ol>
    </nav>
</div>
@endif
</header>
<div class="body flex-grow-1"> 
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
    <div class="container-flauid px-5 mx-3">
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-2 user_breadcrumbs">                
                    <div class="card-body pb-2 pt-2 px-3">   
                        <div class="row">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb my-0 fs-13">
                                    <li class="breadcrumb-item"><a href="#">Masters</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Report Management</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Execution Report</span></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'container-flauid px-5 mx-3' : 'container-lg px-3' }}">
        <div class="row">
            <div class="col-md-12">                
                <div class="card mb-1 white-bg box-shadow">               
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Execution Report</span>
                            </div>
                            <div class="col-sm-6"></div>
                        </div>   
                        <hr/>    
                        <!--form method="POST" action="{{ route('report.testcase_report') }}" id="tcaseReport"-->
                            @csrf                        
                            <div class="row mb-2">
                                <div class="col-3 col-sm-3">
                                    <div class="input-group">
                                        <div class="input-group-text fs-12 bg-gradiant text-white">From</div>
                                        <input type="date" class="form-control fs-13" id="exe_created_date_from" name="exe_created_date_from" placeholder="From" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') }}">
                                    </div>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <div class="input-group">
                                        <div class="input-group-text fs-12 bg-gradiant text-white">To</div>
                                        <input type="date" class="form-control fs-13" id="exe_created_date_to" name="exe_created_date_to" placeholder="To" value="{{ \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') }}">
                                    </div>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <select class="form-select select2 fs-12" name="execution_status" id="execution_status">
                                        <option value="">Execution Status</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                    </select>
                                </div>   
                                
                                <div class="col-1 col-sm-1">
                                    <button class="btn btn-dark btn-sm text-white fs-12 add_btn gen_rep_exec" type="submit" name="save" value="Generate Report" onclick="generateReport_executions()">Generate</button>
                                </div>

                                <div class="col-1 col-sm-1">
                                    <button class="btn btn-sm text-white tg-badge export_rep_exec {{ ($exe_reportCount > 0) ? 'display-block' : 'display-none' }}" type="button" name="export" onclick="exportReport_executions()" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Export Report"><i class="fa fa-file-excel fs-12"></i></button>
                                    <!--div class="spinner-border spinner-border-sm mt-2 export_tc_spinner" role="status"></div-->
                                </div>

                                <div class="col-2 col-sm-2 mt-1">
                                    <div class="spinner-border spinner-border-sm report_spinner_exec" role="status"><span class="visually-hidden">Loading...</span></div>
                                </div>

                            </div>
                        <!--/form--> 
                    </div><!-- card-body -->
                </div><!-- card mb-4 white-bg -->    
                
                <div class="card mb-2 white-bg box-shadow">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row mb-2">
                                    <div class="col-6 lh-2">
                                        <div class="tg-text text-secondary fs-12 font-600 lh exe_reportCount">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $exe_reportCount }}</span></div>
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="table-responsive">
                            <table class="table border" border="1">
                                <thead class="fw-semibold text-nowrap fs-12">
                                    <tr class="align-middle">
                                        <th class="table_header text-center"></th>
                                        <th class="table_header text-center" data-sort="project_name">Project
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="module_name">Module
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="testcase_number">Testcase Number
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="test_case_title">Testcase Title
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="testcase_status">Testcase Status
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="execution_status">Execution Status
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="execution_done_by">Execution Done By
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="created_on">Execution Date & Time
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="execution_report_data">
                                    @if($exe_reportCount == 0)
                                        <tr class="text-center fs-12">
                                            <td colspan="9" class="text-danger">No Data Found</td>
                                        </tr>
                                    @endif
                                    @foreach($exe_reportData as $data)
                                        <tr id="exe_row_rep_{{ $loop->index }}">
                                            <td class="text-center fs-12 tgl_btn1">
                                                <span class="toggle-btn-execution" data-toggle="extra-{{ $loop->index }}">+</span>
                                            </td>
                                            <td class="text-center fs-11">{{ $data->project_name }}</td>
                                            <td class="text-center fs-11">{{ $data->module_name }}</td>
                                            <td class="text-center fs-11">{{ $data->testcase_number }}</td>
                                            <td class="text-center fs-11">{{ $data->test_case_title }}</td>
                                            <td class="text-center fs-11">{{ $data->testcase_status }}</td>
                                            <td class="text-center fs-11 text-uppercase text-white {{ ($data->execution_status == 'PASS' || $data->execution_status == 'pass' || $data->execution_status == 'Pass') ? 'bg-success' : 'bg-danger' }}">{{ $data->execution_status }}</td>
                                            <td class="text-center fs-11">{{ $data->execution_done_by }}</td>
                                            <td class="text-center fs-11">{{ \Carbon\Carbon::parse($data->created_on)->format('d-m-Y H:i:s') }}</td>                                            
                                        </tr>
                                        <tr class="extra-info" id="extra-header-{{ $loop->index }}" style="display: none;">                                          
                                            <th class="rep_exp_header text-uppercase text-white text-center fs-10">Version</th>
                                            <th class="rep_exp_header text-uppercase text-white text-center fs-10">Category</th>
                                            <th class="rep_exp_header text-uppercase text-white text-center fs-10">Priority</th>
                                            <th class="rep_exp_header text-uppercase text-white text-center fs-10">Expected Exe. Dt</th>
                                            <th class="rep_exp_header text-uppercase text-white text-center fs-10">Pre-Condition</th>
                                            <th class="rep_exp_header text-uppercase text-white text-center fs-10">Post-Condition</th>
                                            <th class="rep_exp_header text-uppercase text-white text-center fs-10">Exe. Steps & Data</th>
                                            <th class="rep_exp_header text-uppercase text-white text-center fs-10">Expected Result</th>
                                            <th class="rep_exp_header text-uppercase text-white text-center fs-10">Actual Result</th>                    
                                        </tr>

                                        <tr class="extra-info" id="extra-data-{{ $loop->index }}" style="display: none;">
                                            <td class="text-center fs-11">{{ $data->testcase_version }}</td>
                                            <td class="text-center fs-11">{{ $data->tc_category }}</td>
                                            <td class="text-center fs-11">{{ $data->tcase_priority }}</td>
                                            <td class="text-center fs-11">{{ \Carbon\Carbon::parse($data->expected_execution_date)->format('d-m-Y') }}</td>
                                            <td class="text-center fs-11">{{ $data->testcase_pre_condition }}</td>
                                            <td class="text-center fs-11">{{ $data->testcase_post_condition }}</td>
                                            <td class="text-center fs-11">{!! $data->testcase_steps_and_data !!}</td>
                                            <td class="text-center fs-11">{{ $data->testcase_expected_result }}</td>
                                            <td class="text-center fs-11">{{ $data->testcase_actual_result }}</td>
                                        </tr>
                                        
                                    @endforeach
                                </tbody>
                            </table>
                        </div><!-- table-responsive px-sm-3 -->  
                    </div>
                </div><!-- card mb-4 white-bg -->

            </div><!-- col-md-12 -->
        </div><!-- row -->
    </div><!-- container-flauid px-5 mx-3 / container-lg px-3 -->
</div><!-- body flex-grow-1 -->
@endsection