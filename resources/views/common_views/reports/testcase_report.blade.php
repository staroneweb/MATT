@extends('admin.layouts.master')
@section('title', 'Testcase Report')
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
            <li class="breadcrumb-item active"><span>Testcase Report</span></li>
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
                                    <li class="breadcrumb-item active"><span class="text-secondary">Testcase Report</span></li>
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
                                <span class="text-dark fs-16">Testcase Report</span>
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
                                        <input type="date" class="form-control fs-13" id="created_date_from" name="created_date_from" placeholder="From" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') }}">
                                    </div>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <div class="input-group">
                                        <div class="input-group-text fs-12 bg-gradiant text-white">To</div>
                                        <input type="date" class="form-control fs-13" id="created_date_to" name="created_date_to" placeholder="To" value="{{ \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') }}">
                                    </div>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <input type="text" class="form-control fs-12" id="keyword" name="keyword" placeholder="Keyword"/>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <select class="form-select select2 fs-12" name="testcase_number" id="testcase_number">
                                        <option value="">Testcase Number</option>
                                        @foreach($testcaseNumbers as $tcase_number)
                                            <option value="{{ $tcase_number }}">{{ $tcase_number }}</option>
                                        @endforeach
                                    </select>
                                </div>                                
                            </div>

                            <div class="row">                                
                                <div class="col-3 col-sm-3">
                                    <select class="form-select select2 fs-12" name="testcase_category" id="testcase_category">
                                        <option value="">Category</option>
                                        @foreach($testcaseCategories as $tcase_category)
                                            <option value="{{ $tcase_category->tc_category_id }}">{{ $tcase_category->tc_category }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <select class="form-select select2 fs-12" name="testcase_priority" id="testcase_priority">
                                        <option value="">Priority</option>
                                        @foreach($testcasePriorities as $tcase_priority)
                                            <option value="{{ $tcase_priority->tcase_pri_id }}">{{ $tcase_priority->tcase_priority }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-3 col-sm-3">
                                    <select class="form-select select2 fs-12" name="testcase_status" id="testcase_status">
                                        <option value="">Status</option>
                                        @foreach($testcaseStatus as $tcase_status)
                                            <option value="{{ $tcase_status->testcase_status_id }}">{{ $tcase_status->testcase_status }}</option>
                                        @endforeach
                                    </select>
                                </div>                                                               

                                <div class="col-1 col-sm-1">
                                    <button class="btn btn-dark btn-sm text-white fs-12 add_btn gen_rep" type="submit" name="save" value="Generate Report" onclick="generateReport_testcases()">Generate</button>
                                </div>

                                <div class="col-1 col-sm-1">
                                    <button class="btn btn-sm text-white tg-badge export_rep {{ ($reportCount > 0) ? 'display-block' : 'display-none' }}" type="button" name="export" onclick="exportReport_testcases()" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Export Report"><i class="fa fa-file-excel fs-12"></i></button>
                                    <!--div class="spinner-border spinner-border-sm mt-2 export_tc_spinner" role="status"></div-->
                                </div>

                                <div class="col-2 col-sm-2 mt-1">
                                    <div class="spinner-border spinner-border-sm report_spinner" role="status"><span class="visually-hidden">Loading...</span></div>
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
                                        <div class="tg-text text-secondary fs-12 font-600 lh reportCount">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $reportCount }}</span></div>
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
                                        <th class="table_header text-center" data-sort="testcase_version">Testcase Version
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="tc_category">Category
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="tcase_priority">Priority
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>
                                        <th class="table_header text-center" data-sort="testcase_status">Status
                                            <span class="sort-icons">
                                                <span class="sort-asc">↑</span>
                                                <span class="sort-desc">↓</span>
                                            </span>
                                        </th>                                        
                                    </tr>
                                </thead>
                                <tbody id="tcase_report_data"> 
                                    @if($reportCount == 0)
                                        <tr class="text-center fs-12">
                                            <td colspan="9" class="text-danger">No Data Found</td>
                                        </tr>
                                    @endif                                   
                                    @foreach($reportData as $data)
                                        @php
                                            $tcase_status_text = match ($data->testcase_status) {
                                                'New' => 'text-primary',
                                                'Attempted' => 'text-warning',
                                                'Closed' => 'text-danger',
                                            };
                                        @endphp
                                        <tr id="tc_row_rep_{{ $loop->index }}">
                                            <td class="text-center fs-12 tgl_btn">
                                                <span class="toggle-btn" data-toggle="extra-{{ $loop->index }}">+</span>
                                            </td>
                                            <td class="text-center fs-12">{{ $data->project_name }}</td>
                                            <td class="text-center fs-12">{{ $data->module_name }}</td>
                                            <td class="text-center fs-12">{{ $data->testcase_number }}</td>
                                            <td class="text-center fs-12">{{ $data->test_case_title }}</td>
                                            <td class="text-center fs-12">{{ $data->testcase_version }}</td>
                                            <td class="text-center fs-12">{{ $data->tc_category }}</td>
                                            <td class="text-center fs-12">{{ $data->tcase_priority }}</td>
                                            <td class="text-center fs-12 text-uppercase font-600 {{ $tcase_status_text }}">{{ $data->testcase_status }}</td>                                            
                                        </tr>
                                        <tr class="extra-info" id="extra-{{ $loop->index }}" style="display: none;">
                                            <td colspan="9" class="text-center fs-12">
                                                <strong>Expected Execution Date:</strong> {{ \Carbon\Carbon::parse($data->expected_execution_date)->format('d-m-Y') }}<br>
                                                <strong>Pre-Condition:</strong> {{ $data->testcase_pre_condition }}<br>
                                                <strong>Steps & Data:</strong> {!! $data->testcase_steps_and_data !!}<br>
                                                <strong>Post-Condition:</strong> {{ $data->testcase_post_condition }}<br>
                                                <strong>Expected Result:</strong> {{ $data->testcase_expected_result }}<br>
                                                <strong>Actual Result:</strong> {{ $data->testcase_actual_result }}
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