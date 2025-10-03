@extends('admin.layouts.master')
@section('title', 'Testcases')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><span>Testcase Management</span></li>
            <li class="breadcrumb-item active"><span>Testcases</span></li>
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
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Testcase Management</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Testcases</span></li>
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
        <form id="deleteTestcases" method="POST" action="{{ route('testcases.DelTestcases') }}">
        @csrf
        <div class="card mb-4 white-bg {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }}">                
            <div class="card-body">  
                <div class="row">
                    <div class="col-sm-6">
                        <span class="text-dark fs-16">Testcases</span>
                    </div>
                    <div class="col-sm-6"></div>
                </div>   
                <hr/> 
                <div class="row">
                    <div class="col-sm-6">
                        <div class="row">
                            <!--div class="col-6"></div-->
                            <div class="col-4 lh-2">
                                <div class="tg-text text-secondary fs-12 font-600 lh totalTestcases">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalTestcases }}</span></div>
                            </div>
                            <div class="col-6">
                                <div class="form-group row mb-2">                                
                                    <input type="text" class="form-control text-black fs-14" id="testcase_search_data" name="testcase_search_data" placeholder="Search" />                                
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row mb-1">
                            <div class="col-sm-6 text-end">
                                <div class="btn-group" role="group">                                    
                                    @foreach($testcasePriprities as $priorities)
                                        @php
                                            $priority_badge = match ($priorities->tcase_priority) {
                                                'High' => 'light-red-badge',
                                                'Medium' => 'light-orange-badge',
                                                'Low' => 'light-green-badge',
                                            };
                                            if($priorities->tcase_priority=='High'){
                                                $bg_id="red-id";
                                            }else if($priorities->tcase_priority=="Medium"){
                                                $bg_id="orange-id";
                                            }else if($priorities->tcase_priority=='Low'){
                                                $bg_id="green-id";
                                            }
                                        @endphp                                    
                                        <button class="btn {{ $priority_badge }} text-white fs-12" type="button" id="{{ $bg_id }}" onclick="filterByPriority('{{  $priorities->tcase_pri_id }}',this)">{{ $priorities->tcase_priority }}</button>
                                    @endforeach
                                    <button class="btn darkgrey text-white fs-12" type="button" id="all" onclick="filterByPriority('all',this)">All</button>
                                </div>
                                <div class="filter_loader spinner-border spinner-border-sm ms-2" role="status" style="display: none;"></div>
                            </div>
                            
                            <div class="col-sm-6 ps-0">
                                <div class="text-end">
                                <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                    <span class="addAccess display-none">
                                        <a class="btn btn-success btn-sm text-white fs-13 mx-0 add_btn" href="{{ route('testcase.addTestcase') }}">                                
                                            <span class="nav-icon">
                                                <i class="fa fa-plus"></i>
                                            </span>Add Testcase
                                        </a>                                            
                                    </span> 
                                    <div class="spinner-border text-danger access-spinner" role="status"></div>
                                    <span class="deleteAccess display-none">
                                        <button type="submit" id="deleteSelectedTestcases" class="btn btn-danger btn-sm text-white fs-13">
                                            <span class="nav-icon">
                                                <i class="icon-md cil-trash"></i>
                                            </span>
                                        </button>
                                    </span>

                                    <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                    <span class="addAccess display-none">
                                        <!--button type="button" id="download_format" class="btn btn-primary btn-sm text-white fs-13" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Download Testcase Excel Format" onclick="DownloadFormat()">
                                            <span class="nav-icon">
                                                <i class="fa fa-download"></i>
                                            </span>
                                        </button-->

                                        <a href="{{ asset('excel_formats/Testcase_format.xlsx') }}" 
                                        class="btn btn-primary btn-sm text-white fs-13" 
                                        data-coreui-toggle="tooltip" 
                                        data-coreui-placement="top" 
                                        data-coreui-original-title="Download Testcase Excel Format" 
                                        download>
                                            <span class="nav-icon">
                                                <i class="fa fa-download"></i>
                                            </span>
                                        </a>

                                        <a data-coreui-toggle="tooltip" id="import" data-coreui-placement="top" data-coreui-original-title="Import Testcase" class="cursor-pointer testcase_import_view btn tg-badge btn-sm text-white fs-13" >
                                            <i class="fa fa-upload clip-cls text-white" ></i>
                                        </a>

                                        <a data-coreui-toggle="tooltip" id="import" data-coreui-placement="top" data-coreui-original-title="Export All Testcase" class="cursor-pointer btn btn-secondary btn-sm text-white fs-13" onclick="downloadTestcases()">
                                            <i class="fa fa-file-excel text-white"></i>
                                        </a>
                                        <div class="spinner-border spinner-border-sm mt-2 export_spinner_tc" role="status"></div>

                                        
                                        <!--button type="button"  class="" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="">
                                            <span class="nav-icon">
                                                <i class="fa fa-upload"></i>
                                            </span>
                                        </button-->
                                    </span>

                                </div>
                            </div>
                        </div>
                    </div>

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
                    </div>
                </div>

                <!--span class="text-danger fs-12" id="TCImportError">@error('tc_import'){{$message}}@enderror</span-->

                <div class="table-responsive">
                    <table class="table border" border="1">
                        <thead class="fw-semibold text-nowrap fs-12">
                            <tr class="align-middle">
                                <th class="table_header text-center"></th>
                                <th class="table_header font-600">Testcase Number & Module</th>
                                <th class="table_header font-600">Testcase Title & Version</th>
                                <th class="table_header font-600">Testcase Category</th>
                                <th class="table_header font-600">Testcase Priority</th>
                                <th class="table_header font-600">Testcase Status</th>
                                <th class="table_header font-600">Creation Details</th>
                                <th class="table_header font-600">Updation Details</th>
                                <th class="table_header font-600">Action</th>
                            </tr>
                            </thead>
                            <tbody id="testcase-data">  
                                @if(count($testcases)==0)
                                    <tr class="text-center fs-12">
                                        <td colspan="5" class="text-danger">No Data Available.</td>
                                    </tr>
                                @else
                                    @php
                                        $groupedTestcases = $testcases->groupBy('project_name');
                                    @endphp
                                    
                                    @foreach($groupedTestcases as $projectName => $projectTestcases)
                                        <tr class="align-middle">
                                            <td colspan="9" class="fs-14 text-uppercase p-1 green_td">
                                                <div class="mx-2 teal-green">
                                                    <span>{{ $projectName }}</span>
                                                </div>
                                            </td>
                                        </tr>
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
                                            

                                            <!--tr class="align-middle {{ ($role === 'Project Manager' || $role === 'Project manager' || $role === 'project Manager' || $role === 'project manager') ? $tr_cls : '' }}"-->
                                            <tr class="align-middle {{ ($role !== 'Developer' || $role !== 'developer') ? $tr_cls : '' }}">
                                                <td class="text-center">
                                                    <input class="form-check-input no-radius select-item" type="checkbox" name="test_case_ids[]" value="{{ Crypt::encrypt($t_case->test_case_id) }}"><label class="form-check-label" for="flexCheckDefault"></label><br/>
                                                    @if($t_case->insert_mode == 'E')
                                                        <img class="" src="{{ asset('images/icons/xls-file.png') }}" height="20" width="20" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Excel import data" />
                                                    @endif
                                                </td>
                                                <td class="fs-12">
                                                    <a href="{{ route('testcase.viewTestcase',['test_case_id'=>Crypt::encrypt($t_case->test_case_id)]) }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Testcase"><span class="dotted-underline">{{ $t_case->testcase_number }}</span></a>
                                                    @if($role !== 'Developer' || $role !== 'developer' ) 
                                                        @if($date2 != '' && $date2 != null)
                                                            @if($date1 > $date2)
                                                                <i class="fa fa-bullhorn horn-red fs-12 ms-1" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Action Required By Tester :  Change expected execution date for this testcase."></i>
                                                            @endif
                                                        @endif        
                                                    @endif
                                                    <br/>
                                                    <div class="text-secondary fs-12 float-start mt-1">Module :</div> <div class="float-start mod_name m-1 text-white radius-4 fs-10">{{ $t_case->module_name }}</div>
                                                    <div class="mt-2">
                                                        @if ($t_case->attachments_count != 0)
                                                            <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="({{ $t_case->attachments_count }}) Attachments" class="cursor-pointer testcase_attach-view" data-id="{{ $t_case->test_case_id }}"><i class="fa fa-paperclip me-2 ms-1 fs-14 clip-cls" style="font-size: 16px;"></i></a>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="fs-13 text-dark">
                                                    {{ $t_case->test_case_title }}<br/>
                                                    <span class="text-secondary fs-12">Version :</span> <span class="text-info font-600">{{ $t_case->testcase_version }}</span>
                                                </td>
                                                <td class="fs-12">
                                                    {{ $t_case->tc_category }}
                                                </td>
                                                <td class="fs-13 text-center">
                                                    @php
                                                        $priority_badge = match ($t_case->tcase_priority) {
                                                            'High' => 'red-badge',
                                                            'Medium' => 'orange-badge',
                                                            'Low' => 'green-badge',
                                                        };
                                                    @endphp
                                                    <span class="badge radius-4 {{ $priority_badge }}">{{ $t_case->tcase_priority }}</span>
                                                </td>
                                                <td class="fs-12 text-center">
                                                    {{ $t_case->testcase_status }}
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
                                                        Created By : {{ $t_case->creator->name }}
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
                                                        @if(!empty($t_case->updated_by))
                                                        Updated By : {{ $t_case->updater->name }}
                                                        @else
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    @if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin' && $role !== 'ADMINISTRATOR' && $role !== 'ADMIN')
                                                        @if($t_case->testcase_status!=='Closed' &&$t_case->testcase_status!=='closed' && $t_case->testcase_status!=='CLOSED')
                                                            <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div>
                                                            <span class="editAccess display-none">
                                                                <a href="{{ route('testcase.editTestcase',['test_case_id'=>Crypt::encrypt($t_case->test_case_id)]) }}" class="btn btn-info btn-sm text-white fs-12">                                
                                                                    <span class="nav-icon">
                                                                        <i class="icon-md cil-pencil"></i>
                                                                    </span>
                                                                </a>     
                                                            </span> 
                                                        @endif
                                                    @else
                                                        <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div>
                                                        <span class="editAccess display-none">
                                                            <a href="{{ route('testcase.editTestcase',['test_case_id'=>Crypt::encrypt($t_case->test_case_id)]) }}" class="btn btn-info btn-sm text-white fs-12">                                
                                                                <span class="nav-icon">
                                                                    <i class="icon-md cil-pencil"></i>
                                                                </span>
                                                            </a>     
                                                        </span>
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
                                    <div class="pagination testcases" id="pagination-links">
                                    {{ $testcases->appends(['testcase_search_data' => request('testcase_search_data')])->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>     
    </div>
</div>
</div>
</div>


<div class="modal fade" id="viewAttachmentModal" tabindex="-1" aria-labelledby="viewAttachmentLabel" aria-hidden="true">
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
                <h5 class="modal-title fs-14" id="viewAttachmentLabel">Testcase Attachment(s)</h5>
                <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body"> 
                <div class="attach_files"></div>                 
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="viewTCImportModal" tabindex="-1" aria-labelledby="viewTCImportModalLabel" aria-hidden="true">
    <form method="POST" id="TcImportForm" action="{{ route('testcase.importData') }}">
    @csrf
        <div class="modal-dialog modal-lg">
            <div class="modal-content position-relative">
                <!-- Loader Overlay -->
                <div class="loader-overlay display-none" id="modalLoaderTC">
                    <div class="loader-content">
                        <span class="spinner-border load-border spinner-border-sm text-dark" role="status" aria-hidden="true"></span>
                        <span class="ms-2 text-dark fs-12">Saving Data...</span>
                    </div>
                </div>
                <!-- Loader Overlay ends -->
                <div class="modal-header bg-dark text-white p-2">
                    <h5 class="modal-title fs-14" id="viewTCImportModalLabel">Import Testcase Data</h5>
                    <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"> 
                    <div class="">
                        <div class="mb-3">
                            <label class="form-label fs-12" for="formFileSm">Upload Excel File<span class="text-danger fs-14">*</span></label>
                            <input class="form-control form-control-sm" name="importTC" id="formFileSm" type="file">
                            <span class="text-danger fs-12" id="TCImportError">@error('tc_import'){{$message}}@enderror</span>
                        </div>
                    </div>                 
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div id="loader" class="spinner_loader display-none">
                            <span class="spinner float-start col-3"></span>
                            <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
                    <button class="btn btn-sm btn-dark savebtn" type="submit">Save</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection