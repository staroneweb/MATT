@extends('admin.layouts.master')
@section('title', 'Executions')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><span>Execution Management</span></li>
            <li class="breadcrumb-item active"><span>Executions</span></li>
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
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Execution Management</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Executions</span></li>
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
                <form id="deleteExecutions" method="POST" action="{{ route('execution.DelExecutions') }}">
                @csrf
                    <div class="card mb-4 white-bg {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }}">
                            <div class="card-body">  
                                <div class="row">
                                <div class="col-sm-6">
                                    <span class="text-dark fs-16">Executions</span>
                                </div>
                                <div class="col-sm-6"></div>
                            </div>   
                            <hr/>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-5 lh-2">
                                            <div class="tg-text text-secondary fs-12 font-600 lh totalExecutions">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalExecutions }}</span></div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group row mb-2">                                
                                                <input type="text" class="form-control text-black fs-14" id="execution_search_data" name="execution_search_data" placeholder="Search" />                                
                                            </div>
                                        </div>
                                    </div><!-- row -->
                                </div><!-- col-sm-6 -->

                                <div class="col-sm-6">
                                    <div class="row mb-1">    
                                        <div class="col-sm-7 text-end">
                                            <div class="btn-group" role="group">                                    
                                                @foreach($testcaseStatus as $t_status)
                                                    @php
                                                        $status_badge = match ($t_status->testcase_status) {
                                                            'New' => 'light-new-badge',
                                                            'Attempted' => 'light-attempt-badge',
                                                            'Closed' => 'light-close-badge',
                                                        };
                                                        if($t_status->testcase_status=='New'){
                                                            $bg_id="new-id";
                                                        }else if($t_status->testcase_status=="Attempted"){
                                                            $bg_id="attempt-id";
                                                        }else if($t_status->testcase_status=='Closed'){
                                                            $bg_id="close-id";
                                                        }
                                                    @endphp                                    
                                                    <button class="btn {{ $status_badge }} text-white fs-12" type="button" id="{{ $bg_id }}" onclick="filterByTstatus({{  $t_status->testcase_status_id }},this)">{{ $t_status->testcase_status }}</button>
                                                @endforeach
                                                <button class="btn allstatus text-white fs-12" type="button" id="all_status" onclick="filterByTstatus('all',this)">All</button>
                                            </div>
                                        
                                            <div class="filter_loader spinner-border spinner-border-sm ms-2" role="status" style="display: none;"></div>
                                        </div>
                                            <!--div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                            <span class="addAccess display-none">
                                                <a class="btn btn-success btn-sm text-white fs-13 mx-2 add_btn" href="{{ route('testcase.addTestcase') }}">                                
                                                    <span class="nav-icon">
                                                        <i class="fa fa-plus"></i>
                                                    </span>Add Testcase
                                                </a>                                            
                                            </span--> 
                                        <div class="col-sm-5">
                                            <div class="text-end">
                                                <div class="spinner-border text-danger access-spinner" role="status"></div>
                                                <span class="deleteAccess display-none">
                                                    <button type="submit" id="deleteSelectedExecutions" class="btn btn-danger btn-sm text-white fs-13">
                                                        <span class="nav-icon">
                                                            <i class="icon-md cil-trash"></i>
                                                        </span>
                                                    </button>
                                                </span>       
                                            </div><!-- text-end -->                              
                                        </div><!-- col-sm-5 -->
                                    </div><!-- row mb-1 -->
                                </div><!-- col-sm-6 -->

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

                                <div class="table-responsive">
                                    <table class="table border" border="1">
                                        <thead class="fw-semibold text-nowrap fs-12">
                                            <tr class="align-middle">
                                                <th class="table_header text-center"></th>
                                                <th class="table_header font-600">Testcase Number (Version) & Module</th>
                                                <!--th class="table_header font-600">Testcase Title & Version</th-->
                                                <th class="table_header font-600">Testcase Category & Priority</th>
                                                <!--th class="table_header font-600">Testcase Priority</th-->
                                                <th class="table_header font-600">Testcase Status</th>
                                                <th class="table_header font-600">Execution Status</th>
                                                <th class="table_header font-600">Creation Details</th>
                                                <th class="table_header font-600">Updation Details</th>
                                                <th class="table_header font-600">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="execution-data">
                                        @if(count($executions)==0)
                                            <tr class="text-center fs-12">
                                                <td colspan="10" class="text-danger">No Data Available.</td>
                                            </tr>
                                        @else                                                        
                                            @php
                                                $groupedTestcases = $executions->groupBy('project_name');
                                            @endphp 
                                            @foreach($groupedTestcases as $projectName => $projectTestcases)
                                                <tr class="align-middle">
                                                    <td colspan="10" class="fs-14 text-uppercase p-1 green_td">
                                                        <div class="mx-2 teal-green">
                                                            <span>{{ $projectName }}</span>
                                                        </div>
                                                    </td>
                                                </tr>
{{-- dd($projectTestcases); --}}
                                                @foreach($projectTestcases as $t_case)
                                                    @php
                                                      $today = \Carbon\Carbon::now()->toDateString();
                                                        $exp_exec_date = $t_case->expected_execution_date;

                                                        $date1 = strtotime($today);
                                                        $date2 = strtotime($exp_exec_date);

                                                        $tr_cls = ''; // Initialize the variable
                                                        $icon_cls = '';
                                                    @endphp
                                                    
                                                    @if($date2 != '' && $date2 != null)
                                                        @if($date1 > $date2)
                                                            @php $tr_cls = 'user_clr1_light'; @endphp
                                                        @endif
                                                    @endif


                                                    <!--tr class="align-middle {{ ($role !== 'Developer' || $role !== 'developer') ? $tr_cls : '' }} {{ (($t_case->exe_tc_status=='Closed' &&$t_case->exe_tc_status=='closed' && $t_case->exe_tc_status=='CLOSED') && ($t_case->execution_status=='PASS' && $t_case->execution_status=='Pass' && $t_case->execution_status=='pass')) ? 'beige_bg' : '' }}"-->
                                                    <tr class="align-middle {{ $role !== 'Developer' && $role !== 'developer' ? $tr_cls : '' }} {{ strtolower($t_case->exe_tc_status) === 'closed' && strtolower($t_case->execution_status) === 'pass' ? 'beige_bg' : '' }}">
                                                        @if ($t_case->execution_attachment_count != 0)
                                                            <td class="text-center">
                                                                <input class="form-check-input no-radius select-item" type="checkbox" name="execution_ids[]" value="{{ Crypt::encrypt($t_case->execution_id) }}"><label class="form-check-label" for="flexCheckDefault"></label>
                                                            </td>
                                                        @else
                                                            <td></td>
                                                        @endif

                                                        <td class="fs-12">                    
                                                            @if (!empty($t_case->execution_id))
                                                                <a href="{{ route('execution.viewExecution', ['execution_id' => Crypt::encrypt($t_case->execution_id),'test_case_id'=>Crypt::encrypt($t_case->test_case_id)]) }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Execution"><span class="dotted-underline">{{ $t_case->testcase_number }}</span></a>
                                                            @else
                                                                <span class="dotted-underline">{{ $t_case->testcase_number }}</span>
                                                            @endif

                                                            <span class="text-dark font-600">({{ $t_case->testcase_version }})</span>
                                                            {{-- @if($role !== 'Developer' || $role !== 'developer' ) 
                                                                @if($date2 != '' && $date2 != null)
                                                                    @if($date1 > $date2)
                                                                        <i class="fa fa-bullhorn horn-red fs-12 ms-1" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Action Required By Tester :  Change expected execution date for this testcase."></i>
                                                                    @endif
                                                                @endif        
                                                            @endif  --}}
                                                            <br/>
                                                            <div class="text-secondary fs-12 float-start mt-1">Module :</div> <div class="float-start mod_name m-1 text-white radius-4 fs-10">{{ $t_case->module_name }}</div>
                                                            <div class="mt-2">
                                                                @if ($t_case->execution_attachment_count != 0) 
                                                                    <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="({{ $t_case->execution_attachment_count }}) Execution Attachments" class="cursor-pointer execution_attach-view" data-id="{{ $t_case->execution_id }}"><i class="fa fa-paperclip me-2 ms-1 fs-14 clip-cls" style="font-size: 16px;"></i></a>
                                                                @endif
                                                            </div>
                                                        </td>
                                                        <!--td>
                                                            <div class="float-start mod_name m-1 text-white radius-4 fs-10">{{ $t_case->module_name }}</div>
                                                        </td-->
                                                        <!--td class="fs-12 text-dark">
                                                            {{ $t_case->test_case_title }}<br/>
                                                            <span class="text-secondary fs-12">Version :</span> <span class="text-info font-600">{{ $t_case->testcase_version }}</span>
                                                        </td-->
                                                        <!--td class="fs-12">
                                                            <span class="text-info font-600">{{ $t_case->testcase_version }}</span>
                                                        </td-->
                                                        <td class="fs-12">
                                                            <span class="text-secondary fs-12 mt-1">Category :</span> {{ $t_case->tc_category }}
                                                            <br/>
                                                            @php
                                                                $priority_badge = match ($t_case->tcase_priority) {
                                                                    'High' => 'red-badge',
                                                                    'Medium' => 'orange-badge',
                                                                    'Low' => 'green-badge',
                                                                };
                                                            @endphp
                                                            <span class="text-secondary fs-12 mt-1">Priority : </span><div class="fs-10 badge radius-4 {{ $priority_badge }}">{{ $t_case->tcase_priority }}</div>
                                                        </td>
                                                        <td class="fs-12 text-center text-uppercase">
                                                            {{-- $t_case->exe_tc_status --}}
                                                            {{-- $t_case->testcase_status --}}
                                                            @if($t_case->execution_count == 0)
                                                                {{ $t_case->testcase_status }}
                                                            @else
                                                                {{ $t_case->exe_tc_status }}
                                                            @endif
                                                        </td>
                                                        <td class="fs-12 {{ ($t_case->execution_status=='Pass') ? 'pass-green' : 'text-danger' }} text-center font-600 text-uppercase">
                                                            {{ $t_case->execution_status }}
                                                        </td>
                                                        <td>
                                                            <div class="small text-body-secondary fs-13">
                                                                @if(!empty($t_case->created_on))
                                                                    {{ \Carbon\Carbon::parse($t_case->created_on)->format('d-m-Y H:i:s') }}
                                                                @else
                                                                    -
                                                                @endif
                                                            </div>
                                                            <div class="fs-12 text-nowrap">
                                                                Created By : {{ $t_case->exe_createdby }}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="small text-body-secondary fs-13">
                                                                @if(!empty($t_case->updated_on))
                                                                    {{ \Carbon\Carbon::parse($t_case->updated_on)->format('d-m-Y H:i:s') }}
                                                                @else
                                                                    -
                                                                @endif
                                                            </div>
                                                            <div class="fs-12 text-nowrap">
                                                                @if(!empty($t_case->exe_updatedby))
                                                                Updated By : {{ $t_case->exe_updatedby }}
                                                                @else
                                                                @endif
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            @if($t_case->execution_count == 0)
                                                                <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                                                <span class="addAccess display-none">
                                                                    <a href="{{ route('execution.addExecution',['test_case_id'=>Crypt::encrypt($t_case->test_case_id)]) }}" class="btn btn-sm add_btn fs-10 text-white custom-tooltip" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Add Execution"><i class="fa fa-plus me-1"></i>Execution</a>
                                                                </span>
                                                            @else
                                                                @if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
                                                                    @if(($t_case->exe_tc_status!=='Closed' &&$t_case->exe_tc_status!=='closed' && $t_case->exe_tc_status!=='CLOSED') && ($t_case->execution_status!=='PASS' &&$t_case->execution_status!=='Pass' && $t_case->execution_status!=='pass'))
                                                                        <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                                        <span class="editAccess display-none">
                                                                            <a href="{{ route('execution.editExecution',['execution_id'=>Crypt::encrypt($t_case->execution_id),'test_case_id'=>Crypt::encrypt($t_case->test_case_id)]) }}" class="btn btn-sm bg-teal-green fs-10 text-white" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Edit Execution"><i class="fa fa-pencil-square fs-14 me-1"></i>Execution</a>
                                                                        </span>
                                                                    @endif
                                                                @else
                                                                    <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                                    <span class="editAccess display-none">
                                                                        <a href="{{ route('execution.editExecution',['execution_id'=>Crypt::encrypt($t_case->execution_id),'test_case_id'=>Crypt::encrypt($t_case->test_case_id)]) }}" class="btn btn-sm bg-teal-green fs-10 text-white" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Edit Execution" ><i class="fa fa-pencil-square fs-14 me-1"></i>Execution</a>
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
                                                    <div class="pagination executions" id="pagination-links">
                                                    {{ $executions->appends(['execution_search_data' => request('execution_search_data')])->links() }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div><!-- table-responsive -->
                            </div><!-- row -->
                        </div><!-- card-body -->
                    </div><!-- card mb-4 white-bg -->
                </form>
            </div><!-- col-md-12 -->
        </div><!-- row -->
    </div><!-- container-flauid px-5 mx-3 / container-lg px-3 -->
</div><!-- body flex-grow-1 -->


<div class="modal fade" id="viewExecutionAttachmentModal" tabindex="-1" aria-labelledby="viewExecutionAttachmentLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content position-relative">
            <!-- Loader Overlay -->
            <div class="loader-overlay display-none" id="modalLoader">
                <div class="loader-content">
                    <span class="spinner-border load-border spinner-border-sm text-dark" role="status" aria-hidden="true"></span>
                    <span class="ms-2 text-dark fs-12">Loading Attachment(s)...</span>
                </div>
            </div>
            <!-- Loader Overlay ends -->
            <div class="modal-header bg-secondary text-white p-2">
                <h5 class="modal-title fs-14" id="viewAttachmentLabel">Execution Attachment(s)</h5>
                <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body"> 
                <div class="execution_attach_files"></div>                 
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection