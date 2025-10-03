@extends('admin.layouts.master')
@section('title', 'Defect Report')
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
            <li class="breadcrumb-item active"><span>Defect Report</span></li>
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
                                    <li class="breadcrumb-item active"><span class="text-secondary">Defect Report</span></li>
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
                                <span class="text-dark fs-16">Defect Report</span>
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
                                        <input type="date" class="form-control fs-13" id="defect_created_date_from" name="defect_created_date_from" placeholder="From" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') }}">
                                    </div>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <div class="input-group">
                                        <div class="input-group-text fs-12 bg-gradiant text-white">To</div>
                                        <input type="date" class="form-control fs-13" id="defect_created_date_to" name="defect_created_date_to" placeholder="To" value="{{ \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') }}">
                                    </div>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <input type="text" class="form-control fs-12" id="keyword" name="keyword" placeholder="Keyword"/>
                                </div>

                                <div class="col-2 col-sm-2">
                                    <select class="form-select select2 fs-12" name="testcase_number" id="testcase_number">
                                        <option value="">Testcase Number</option>
                                        @foreach($testcaseNumbers as $tcase_number)
                                            <option value="{{ $tcase_number }}">{{ $tcase_number }}</option>
                                        @endforeach
                                    </select>
                                </div>      
                                
                                <div class="col-1 col-sm-1 mt-1">
                                    <button class="btn btn-sm text-white tg-badge export_rep_def {{ ($def_reportCount > 0) ? 'display-block' : 'display-none' }}" type="button" name="export" onclick="exportReport_defects()" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Export Report"><i class="fa fa-file-excel fs-12"></i></button>
                                    <!--div class="spinner-border spinner-border-sm mt-2 export_tc_spinner" role="status"></div-->
                                </div>
                            </div>

                            <div class="row">                                
                                <div class="col-3 col-sm-3">
                                    <select class="form-select select2 fs-12" name="defect_priority" id="defect_priority">
                                        <option value="">Priority</option>
                                        @foreach($defectPriority as $defect_priority)
                                            <option value="{{ $defect_priority->defect_pri_id }}">{{ $defect_priority->defect_priority }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <select class="form-select select2 fs-12" name="defect_severity" id="defect_severity">
                                        <option value="">Severity</option>
                                        @foreach($defectSeverity as $def_severity)
                                            <option value="{{ $def_severity->defect_sev_id }}">{{ $def_severity->defect_severity }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <select class="form-select select2 fs-12" name="defect_status" id="defect_status">
                                        <option value="">Status</option>
                                        @foreach($defectStatus as $defect_status)
                                            <option value="{{ $defect_status->defect_status_id }}">{{ $defect_status->defect_status }}</option>
                                        @endforeach
                                    </select>
                                </div> 
                                
                                <div class="col-2 col-sm-2">
                                    <select class="form-select select2 fs-12" name="defect_type" id="defect_type">
                                        <option value="">Type</option>
                                        @foreach($defectType as $defect_type)
                                            <option value="{{ $defect_type->defect_type_id }}">{{ $defect_type->defect_type }}</option>
                                        @endforeach
                                    </select>
                                </div> 

                                <div class="col-1 col-sm-1">
                                    <button class="btn btn-dark btn-sm text-white fs-12 add_btn gen_rep_def" type="submit" name="save" value="Generate Report" onclick="generateReport_defects()">Generate</button>
                                </div>                                

                                <div class="col-2 col-sm-2 mt-1">
                                    <div class="spinner-border spinner-border-sm report_spinner_defect" role="status"><span class="visually-hidden">Loading...</span></div>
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
                                        <div class="tg-text text-secondary fs-12 font-600 lh def_reportCount">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $def_reportCount }}</span></div>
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
                                        <th class="table_header text-center" data-sort="defect_Code">Defect Code
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="defect_title">Defect Title
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="defect_severity">Def.Severity
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="defect_priority">Def.Priority
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="defect_status">Def.Status
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="defect_type">Def.Type
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>                                        
                                    </tr>
                                </thead>
                                <tbody id="defect_report_data"> 
                                    @if($def_reportCount == 0)
                                        <tr class="text-center fs-12">
                                            <td colspan="11" class="text-danger">No Data Found</td>
                                        </tr>
                                    @endif                                   
                                    @foreach($Defect_reportData as $data)
                                        @php
                                            $defect_status_text = match ($data->defect_status) {
                                                'Open' => 'text-primary',
                                                'In Progress' => 'text-warning',
                                                'Resolved' => 'text-success',
                                                'Closed'  => 'text-danger',
                                                'Not resolved' => 'text-secondary'
                                            };
                                        @endphp
                                        <tr id="row_rep_{{ $loop->index }}">
                                            <td class="text-center fs-12 tgl_btn2">
                                                <span class="toggle-btn-defects" data-toggle="extra-{{ $loop->index }}">+</span>
                                            </td>
                                            <td class="text-center fs-12">{{ $data->project_name }}</td>
                                            <td class="text-center fs-12">{{ $data->module_name }}</td>
                                            <td class="text-center fs-12">{{ $data->testcase_number }}</td>
                                            <td class="text-center fs-12">{{ $data->test_case_title }}</td>
                                            <td class="text-center fs-12">{{ $data->defect_Code }}</td>
                                            <td class="text-center fs-12">{{ $data->defect_title }}</td>
                                            <td class="text-center fs-12">{{ $data->defect_severity }}</td>
                                            <td class="text-center fs-12">{{ $data->defect_priority }}</td>
                                            <td class="text-center fs-12 text-uppercase font-600 {{ $defect_status_text }}">{{ $data->defect_status }}</td>
                                            <td class="text-center fs-12">{{ $data->defect_type }}</td>                                            
                                        </tr>
                                        <tr class="extra-info" id="extra-{{ $loop->index }}" style="display: none;">
                                            <td colspan="11" class="text-center fs-12">
                                                <strong>Testcase Description:</strong> {{ $data->test_case_desc }}<br>
                                                <strong>Testcase Category:</strong> {{ $data->tc_category }}<br>
                                                <strong>Testcase Priority:</strong> {{ $data->tcase_priority }}<br>
                                                <strong>Testcase Status:</strong> {{ $data->testcase_status }}<br>
                                                <strong>Testcase Version:</strong> {{ $data->testcase_version }}<br>
                                                <strong>Expected Execution Date:</strong> {{ \Carbon\Carbon::parse($data->expected_execution_date)->format('d-m-Y') }}<br>
                                                <strong>Pre-Condition:</strong> {{ $data->testcase_pre_condition }}<br>
                                                <strong>Steps & Data:</strong> {!! $data->testcase_steps_and_data !!}<br>
                                                <strong>Post-Condition:</strong> {{ $data->testcase_post_condition }}<br>
                                                <strong>Expected Result:</strong> {{ $data->testcase_expected_result }}<br>
                                                <strong>Actual Result:</strong> {{ $data->testcase_actual_result }}<br>
                                                <strong>Execution Status:</strong> {{ $data->execution_status }}<br>
                                                <strong>Defect Description:</strong> {{ $data->defect_desc }}<br><strong>Defect Reviewed or not ?:</strong> {{ ($data->reviewed===1) ? 'Yes' : 'No' }}<br>
                                                <strong>Defect Resolve By Date:</strong> {{ \Carbon\Carbon::parse($data->resolve_by_dt)->format('d-m-Y') }}<br>
                                            </td>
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