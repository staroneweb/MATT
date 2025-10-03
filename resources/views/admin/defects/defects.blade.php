@extends('admin.layouts.master')
@section('title', 'Defects')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><span>Defect Management</span></li>
            <li class="breadcrumb-item active"><span>Defects</span></li>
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
                                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-dark">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Defect Management</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Defects</span></li>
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
                <div class="card mb-4 white-bg {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }}">               
                    <div class="card-body">  {{--  dd($defects) --}}
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Defects</span>
                            </div>
                            <div class="col-sm-6"></div>
                        </div>   
                        <hr/>
                        <div class="row">          
                            <div class="col-md-12">
                                <div class="row px-sm-3 my-sm-2">
                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show fs-14 mb-0" role="alert">
                                            {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    @if (session('info'))
                                        <div class="alert alert-info alert-dismissible fade show fs-14 mb-0" role="alert">
                                            {{ session('info') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    @if (session('danger'))
                                        <div class="alert alert-danger alert-dismissible fade show fs-14 mb-0" role="alert">
                                            {{ session('danger') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif
                                </div>
                            </div><!-- col-md-12 -->             
                                
                            <div class="row mb-2">
                                <div class="col-sm-12">
                                    <form id="deleteDefects" method="POST" action="{{ route('defect.deldefects') }}">
                                    @csrf
                                    <nav>
                                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                            <input type="hidden" name="hidden_execution_status_pass"
                                            id="hidden_execution_status_pass" value="Pass"/>
                                            <input type="hidden" name="hidden_execution_status"
                                            id="hidden_execution_status" value="Fail"/>

                                            <button class="nav-link active fs-14" id="nav-exec_fail-tab" data-coreui-toggle="tab" data-coreui-target="#nav-execfail" type="button" role="tab" aria-controls="nav-execfail" aria-selected="false" onclick="fetchDefects('Fail')">Execution(s) - <span class="badge red-badge text-white font-500 radius-4">Fail</span></button>

                                                    
                                            <button class="nav-link fs-14" id="nav-exec_pass-tab" data-coreui-toggle="tab" data-coreui-target="#nav-execpass" type="button" role="tab" aria-controls="nav-execpass" aria-selected="true" onclick="fetchDefects('Pass')">Execution(s) - <span class="badge green-badge text-white font-500 radius-4">Pass</span></button>
                                        </div>
                                    </nav>
                                    <div class="tab-content p-1" id="nav-tabContent">
                                        <div class="tab-pane fade show active" id="nav-execfail" role="tabpanel" aria-labelledby="nav-exec_fail-tab" tabindex="0">
                                            <div class="row mb-3 mt-3">
                                                <div class="col-sm-6">
                                                    <div class="row">
                                                        <div class="col-5 lh-2">
                                                            <div class="tg-text text-secondary fs-12 font-600 lh totalDefectsFail">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalDefects }}</span></div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-group row mb-2">                                
                                                                <input type="text" class="form-control text-black fs-14" id="defect_search_data" name="defect_search_data" placeholder="Search" />                                
                                                            </div>
                                                        </div>
                                                    </div><!-- row -->
                                                </div><!-- col-sm-6 -->

                                                <div class="col-sm-6">
                                                    <div class="row mb-1">    
                                                        <div class="col-sm-7 text-end">
                                                        </div>
                                                        <div class="col-sm-5">
                                                            <div class="text-end">
                                                                <div class="spinner-border text-danger access-spinner" role="status"></div>
                                                                <span class="deleteAccess display-none">
                                                                    <button type="submit" id="deleteSelectedDrafts" class="btn btn-danger btn-sm text-white fs-13">
                                                                        <span class="nav-icon">
                                                                            <i class="icon-md cil-trash"></i>
                                                                        </span>
                                                                    </button>
                                                                </span>       
                                                            </div><!-- text-end -->                              
                                                        </div><!-- col-sm-5 -->
                                                    </div><!-- row mb-1 -->
                                                </div><!-- col-sm-6 -->
                                            </div><!-- row -->

                                            <div class="table-responsive">
                                                <table class="table border" border="1">
                                                    <thead class="fw-semibold text-nowrap fs-12">
                                                        <tr class="align-middle">
                                                            <th class="table_header text-center"></th>
                                                            <th class="table_header font-600">Testcase Number & Module</th>
                                                            <!--th class="table_header font-600" width="10%">Module</th-->
                                                            <th class="table_header font-600">Defect Code & Title</th>
                                                            <th class="table_header font-600">Defect Severity</th>
                                                            <th class="table_header font-600">Defect Priority</th>
                                                            <th class="table_header font-600">Defect Status</th>
                                                            <th class="table_header font-600">Defect Type</th>
                                                            <th class="table_header font-600">Creation Details</th>
                                                            <th class="table_header font-600">Updation Details</th>
                                                            <th class="table_header font-600" width="10%">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="defect-fail-data">
                                                        {{-- dd($defects) --}}
                                                        @if(count($defects)==0)
                                                            <tr class="text-center fs-12">
                                                                <td colspan="11" class="text-danger">No Data Available.</td>
                                                            </tr>
                                                        @else
                                                            @php
                                                                $groupedTestcases = $defects->groupBy('project_name');
                                                            @endphp
                                                            @foreach($groupedTestcases as $projectName => $projectExecutions)
                                                            <tr class="align-middle">
                                                                <td colspan="11" class="fs-14 text-uppercase p-1 green_td">
                                                                    <div class="mx-2 teal-green">
                                                                        <span>{{ $projectName }}</span>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @foreach($projectExecutions as $defect)
                                                                <!--tr class="align-middle {{ $defects->isNotEmpty() && $defect->defect_status !== null && !in_array(strtolower($defect->defect_status), ['closed']) ? '' : 'lt_green' }}"--> 
                                                                <tr class="align-middle {{ $defects->isNotEmpty() && ($defect->defect_status === '' || strtolower($defect->defect_status) === 'closed') ? 'lt_green' : '' }}">  
                                                                    @if (!empty($defect->defect_id))      
                                                                    <td class="text-center">
                                                                        <input class="form-check-input no-radius select-item" type="checkbox" name="defect_ids[]" value="{{ Crypt::encrypt($defect->defect_id) }}"><label class="form-check-label" for="flexCheckDefault"></label>
                                                                    </td>
                                                                    @else
                                                                    <td></td>
                                                                    @endif
                                                                    <td class="fs-12">
                                                                        @if (!empty($defect->defect_id))
                                                                            <a href="{{ route('defect.viewDefect', ['defect_id' => Crypt::encrypt($defect->defect_id), 'execution_id' => Crypt::encrypt($defect->execution_id)]) }}" 
                                                                            data-coreui-toggle="tooltip" 
                                                                            data-coreui-placement="top" 
                                                                            data-coreui-original-title="View Defect">
                                                                            <span class="dotted-underline">{{ $defect->testcase_number }}</span>
                                                                            </a>
                                                                        @else
                                                                            <span class="dotted-underline">{{ $defect->testcase_number }}</span>
                                                                        @endif
                                                                        <br/>
                                                                        <div class="text-secondary fs-12 float-start mt-1">Module :</div> <div class="float-start mod_name m-1 text-white radius-4 fs-10">{{ $defect->module_name }}</div>
                                                        
                                                                    </td>
                                                                    <!--td>
                                                                        <div class="float-start mod_name m-1 text-white radius-4 fs-10">{{ $defect->module_name }}</div>
                                                                    </td-->
                                                                    <td class="fs-12">
                                                                        <span class="text-success">{{ $defect->defect_Code }}</span>
                                                                        <br/>
                                                                        @if($defects->isNotEmpty() && $defect->defect_title != null)
                                                                            {{ $defect->defect_title }}
                                                                        @else
                                                                            <div class="text-center">-</div>
                                                                        @endif
                                                                    </td>
                                                                    <td class="fs-12 text-center">
                                                                        @if($defects->isNotEmpty() && $defect->defect_severity != null)
                                                                            {{ $defect->defect_severity }}
                                                                        @else
                                                                            <div class="text-center">-</div>
                                                                        @endif
                                                                    </td>
                                                                    <td class="fs-12 text-center">
                                                                        @if($defects->isNotEmpty() && $defect->defect_priority != null)
                                                                            {{ $defect->defect_priority }}
                                                                        @else
                                                                            <div class="text-center">-</div>
                                                                        @endif
                                                                    </td>
                                                                    <td class="fs-12 text-center">
                                                                        @if($defects->isNotEmpty() && $defect->defect_status != null)
                                                                            {{ $defect->defect_status }}
                                                                        @else
                                                                            <div class="text-center">-</div>
                                                                        @endif
                                                                    </td>
                                                                    <td class="fs-12 text-center">
                                                                        @if($defects->isNotEmpty() && $defect->defect_type != null)
                                                                            {{ $defect->defect_type }}
                                                                        @else
                                                                            <div class="text-center">-</div>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <div class="small text-body-secondary fs-12">
                                                                            @if($defects->isNotEmpty() &&  !empty($defect->defect_created))
                                                                                {{ \Carbon\Carbon::parse($defect->defect_created)->format('d-m-Y H:i:s') }}
                                                                            @else
                                                                                <div class="text-center">-</div>
                                                                            @endif
                                                                        </div>
                                                                        <div class="fs-12 text-nowrap">          
                                                                            @if($defects->isNotEmpty() &&  !empty($defect->def_createdby)) 
                                                                                Created By : {{ $defect->def_createdby }}
                                                                            @else
                                                                                <div class="text-center">-</div>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="small text-body-secondary fs-12">
                                                                            @if($defects->isNotEmpty() &&  !empty($defect->defect_updated))
                                                                                {{ \Carbon\Carbon::parse($defect->defect_updated)->format('d-m-Y H:i:s') }}
                                                                            @else
                                                                                <div class="text-center">-</div>
                                                                            @endif
                                                                        </div>
                                                                        <div class="fs-12 text-nowrap">          
                                                                            @if($defects->isNotEmpty() &&  !empty($defect->def_updatedby)) 
                                                                                Updated By : {{ $defect->def_updatedby }}
                                                                            @else
                                                                                <div class="text-center">-</div>
                                                                            @endif
                                                                        </div>
                                                                    </td>

                                                                    <td class="text-center">
                                                                        @if($defect->defects_count == 0)
                                                                            <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                                                            <span class="addAccess display-none">
                                                                                <a href="{{ route('defect.addDefects',['execution_id'=>Crypt::encrypt($defect->execution_id)]) }}" class="btn btn-sm add_btn fs-11 text-white custom-tooltip" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Add Defect"><i class="fa fa-plus me-1"></i>Defect</a>
                                                                            </span>
                                                                        @else
                                                                        @if($defects->isNotEmpty() && $defect->defect_status != null && ($defect->defect_status != 'Closed' && $defect->defect_status != 'closed' && $defect->defect_status != 'CLOSED') )
                                                                            <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                                            <span class="editAccess display-none">
                                                                                <a href="{{ route('defect.editDefects',['defect_id'=>Crypt::encrypt($defect->defect_id),'execution_id'=>Crypt::encrypt($defect->execution_id)]) }}" class="btn btn-sm bg-teal-green fs-10 text-white" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Edit Defect" ><i class="fa fa-pencil-square fs-14 me-1"></i>Defect</a>
                                                                            </span>                 
                                                                        @endif
                                                                        @endif
                                                                        
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>

                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="row">
                                                            <div class="col-6"></div>
                                                        </div>
                                                    </div>
                                                    <!-- pagination div here -->
                                                    <div class="col-sm-6">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="pagination defects" id="pagination-links">
                                                                {{--      {{ $defects->appends(['defect_search_data' => request('defect_search_data')])->links() }} --}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div><!-- table-responsive -->

                                            
                                        </div>

                                    
                                        <div class="tab-pane fade" id="nav-execpass" role="tabpanel" aria-labelledby="nav-exec_pass-tab" tabindex="0">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="row mb-2 mt-3">
                                                        <div class="col-5 lh-2">
                                                            <div class="tg-text text-secondary fs-12 font-600 lh totalDefectsPass">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalDefects }}</span></div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-group row mb-2">                                
                                                                <input type="text" class="form-control text-black fs-14" id="defect_search_data" name="defect_search_data" placeholder="Search" />                                
                                                            </div>
                                                        </div>
                                                    </div><!-- row -->
                                                </div><!-- col-sm-6 -->

                                                <div class="col-sm-6">
                                                    <div class="row mb-1">    
                                                        <div class="col-sm-7 text-end">
                                                        </div>
                                                        <div class="col-sm-5">
                                                            <!--div class="text-end">
                                                                <div class="spinner-border text-danger access-spinner" role="status"></div>
                                                                <span class="deleteAccess display-none">
                                                                    <button type="submit" id="deleteSelectedExecutions" class="btn btn-danger btn-sm text-white fs-13">
                                                                        <span class="nav-icon">
                                                                            <i class="icon-md cil-trash"></i>
                                                                        </span>
                                                                    </button>
                                                                </span>       
                                                            </div--><!-- text-end -->                              
                                                        </div><!-- col-sm-5 -->
                                                    </div><!-- row mb-1 -->
                                                </div><!-- col-sm-6 -->
                                            </div><!-- row -->

                                            <div class="table-responsive">
                                                <table class="table border" border="1">
                                                    <thead class="fw-semibold text-nowrap fs-12">
                                                        <tr class="align-middle">
                                                            <!--th class="table_header text-center"></th-->
                                                            <th class="table_header font-600">Testcase Number</th>
                                                            <th class="table_header font-600">Module</th>
                                                            <th class="table_header font-600">Testcase Status</th>
                                                            <th class="table_header font-600">Execution Status</th>
                                                            <th class="table_header font-600">Creation Details</th>
                                                            <th class="table_header font-600">Updation Details</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="defect-pass-data">  
                                                        @if(count($defects)==0)
                                                            <tr class="text-center fs-12">
                                                                <td colspan="7" class="text-danger">No Data Available.</td>
                                                            </tr>
                                                        @else
                                                        @php
                                                            $groupedTestcases = $defects->groupBy('project_name');
                                                        @endphp
                                                        @foreach($groupedTestcases as $projectName => $projectExecutions)
                                                            <tr class="align-middle">
                                                                <td colspan="10" class="fs-14 text-uppercase p-1 green_td">
                                                                    <div class="mx-2 teal-green">
                                                                        <span>{{ $projectName }}</span>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @foreach($projectExecutions as $defect)
                                                                <tr class="align-middle">
                                                                    <!--td></td-->
                                                                    <td class="fs-12">
                                                                        <a href="{{ route('execution.viewExecution', ['execution_id' => Crypt::encrypt($defect->execution_id),'test_case_id'=>Crypt::encrypt($defect->test_case_id)]) }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Defect"><span class="dotted-underline">{{ $defect->testcase_number }}</span></a>
                                                                    </td>
                                                                    <td>
                                                                        <div class="float-start mod_name m-1 text-white radius-4 fs-10">{{ $defect->module_name }}</div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="text-center fs-12 text-uppercase">{{ $defect->testcase_status }}</div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="text-center fs-12 text-uppercase">{{ $defect->exe_tc_status }}</div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="small text-body-secondary fs-13">
                                                                            @if(!empty($defect->exec_created))
                                                                                {{ \Carbon\Carbon::parse($defect->exec_created)->format('d-m-Y H:i:s') }}
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </div>
                                                                        <div class="fs-12 text-nowrap">
                                                                            Created By : {{ $defect->exe_createdby }}
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="small text-body-secondary fs-13">
                                                                            @if(!empty($defect->exec_updated))
                                                                                {{ \Carbon\Carbon::parse($defect->exec_updated)->format('d-m-Y H:i:s') }}
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </div>
                                                                        <div class="fs-12 text-nowrap">
                                                                            Updated By : {{ $defect->exe_updatedby }}
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>

                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="row">
                                                            <div class="col-6"></div>
                                                        </div>
                                                    </div>
                                                    <!-- pagination div here -->
                                                    <div class="col-sm-6">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="pagination defects" id="pagination-links">
                                                                 {{ $defects->appends(['defect_search_data' => request('defect_search_data')])->links() }} 
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div><!-- table-responsive -->
                                            
                                        </div>
                                    </div>
                                    </form>
                                </div>
                            </div>
                                
                                
                            </div><!-- row -->
                        </div><!-- card-body -->
                    </div><!-- card mb-4 white-bg -->                
            </div><!-- col-md-12 -->
        </div><!-- row -->
    </div><!-- container-flauid px-5 mx-3 / container-lg px-3 -->
</div><!-- body flex-grow-1 -->
@endsection