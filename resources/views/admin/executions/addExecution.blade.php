@extends('admin.layouts.master')
@section('title', 'Add Execution')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><span>Execution Management</span></li>
            <li class="breadcrumb-item "><a href="{{ route('execution.executions') }}">Executions</a></li>
            <li class="breadcrumb-item active"><span>Add Execution</span></li>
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
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Execution Management</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('execution.executions') }}">Executions</a></li>
                                    <li class="breadcrumb-item active"><span>Add Executions</span></li>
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
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="col-sm-4">Testcase Number</span>
                                <span class="col-sm-6"><span class="small ms-1 teal-green"> - {{ $testcaseGet->testcase_number }}</span></span>
                                <span class="col-sm-2"><span class="fs-12 ms-2">[ Version : {{ $testcaseGet->testcase_version }} ]</span></span>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-end">
                                    <span class="col-sm-2">
                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Category : 
                                            <span class="badge info-bg text-white radius-4 fs-10 font-500">{{ $testcaseGet->tc_category }}</span>
                                        </span>
                                    </span>

                                    @php
                                        $priority_badge = match ($testcaseGet->tcase_priority) {
                                            'High' => 'red-badge',
                                            'Medium' => 'orange-badge',
                                            'Low' => 'green-badge',
                                        };
                                    @endphp
                                    <span class="col-sm-2">
                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Priority :
                                            <span class="badge {{ $priority_badge }} text-white radius-4 fs-10 font-500">{{ $testcaseGet->tcase_priority }}</span>
                                        </span>
                                    </span>

                                    <span class="col-sm-2">
                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Status :
                                            <span class="badge bg-secondary text-white radius-4 fs-10 font-500">{{ $testcaseGet->testcase_status }}</span>
                                        </span>
                                    </span>

                                    @if($testcaseGet->attachments_count!=0)                             
                                        <span class="col-sm-2">
                                            <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Attachment(s)" class="cursor-pointer testcase_attach-view" data-id="{{ $testcaseGet->test_case_id }}">    
                                                <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Attachment(s) :
                                                    <span class="badge tg-btn radius-4 fs-10 me-1">{{ $testcaseGet->attachments_count }} </span>
                                                </span>
                                            </a>
                                        </span>                                        
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div><!-- card-header -->

                <form method="POST" action="{{ route('execution.addExecution',['test_case_id'=>$testcaseGet->test_case_id]) }}" id="addExecutionForm" enctype="multipart/form-data">
                        @csrf
                    <div class="card-body p-2">
                        <div class="row">
                            <input type="hidden" name="test_case_id" id="test_case_id" value="{{ $testcaseGet->test_case_id }}" />
                            <div class="col-sm-6 dashed-border-right">
                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Project Name </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ $testcaseGet->project_name }}</div>
                                </div>

                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Module Name </label>
                                    <div class="col-sm-8"><span class="mod_name text-white radius-4 fs-12">{{ $testcaseGet->module_name }}</span></div>
                                </div>

                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Testcase Title </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ $testcaseGet->test_case_title }}</div>
                                </div>


                                @if($testcaseGet->test_case_desc!=null || $testcaseGet->test_case_desc!='')
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Description</label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ $testcaseGet->test_case_desc }}</div>
                                    </div>
                                @endif
                            </div><!-- col-sm-6 dashed-border-right -->

                            <div class="col-sm-6">
                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Testcase Created By </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ $testcaseGet->creator->name }}</div>
                                </div>

                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Testcase Created On </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($testcaseGet->created_on)->format('d-m-Y H:i A') }}</div>
                                </div>

                                @if($testcaseGet->updated_by!=null || $testcaseGet->updated_by!='')
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Testcase Updated By </label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ $testcaseGet->updater->name }}</div>
                                    </div>
                                @endif

                                @if($testcaseGet->updated_on!=null || $testcaseGet->updated_on!='')
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Testcase Updated On </label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($testcaseGet->updated_on)->format('d-m-Y H:i A') }}</div>
                                    </div>
                                @endif                    

                            </div><!-- col-sm-6 -->                        
                        </div><!-- row -->

                        <div class="row">
                            <div class="col-sm-6 dashed-border-right">
                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Pre-Condition </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ $testcaseGet->testcase_pre_condition }}</div>
                                </div>

                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Expected Result </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ $testcaseGet->testcase_expected_result }}</div>
                                </div>

                            {{--      @if(!empty($testcaseGet->expected_execution_date))
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Expected Execution Date</label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($testcaseGet->expected_execution_date)->format('d-m-Y') }}</div>
                                    </div>
                                @endif
                            --}}

                            @if($testcaseExpDates->isNotEmpty())
                            
                            @else
                                @if(!empty($testcaseGet->expected_execution_date))
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Expected Execution Date</label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($testcaseGet->expected_execution_date)->format('d-m-Y') }}</div>
                                    </div>
                                @endif
                            @endif
                            </div><!-- col-sm-6 dashed-border-right -->                  
                            
                            
                            <div class="col-sm-6">
                                @if($testcaseGet->testcase_post_condition!=null || $testcaseGet->testcase_post_condition!='')
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Post-Condition </label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ $testcaseGet->testcase_post_condition }}</div>
                                    </div>
                                @endif  
                                
                                @if($testcaseGet->testcase_actual_result!=null || $testcaseGet->testcase_actual_result!='')
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Actual Result </label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ $testcaseGet->testcase_actual_result }}</div>
                                    </div>
                                @endif 

                                <div class="row mb-4">
                                    <label class="col-sm-4 col-form-label fs-14" for="testcase_post_condition">Post-condition<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control fs-14" id="testcase_post_condition" name="testcase_post_condition" />
                                        <span class="text-danger fs-12" id="TestCasePostCondError">@error('testcase_post_condition'){{$message}}@enderror</span>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <label class="col-sm-4 col-form-label fs-14" for="testcase_actual_result">Actual Result<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control fs-14" id="testcase_actual_result" name="testcase_actual_result" />
                                        <span class="text-danger fs-12" id="TestCaseActualResError">@error('testcase_actual_result'){{$message}}@enderror</span>
                                    </div>
                                </div> 

                            </div><!-- col-sm-6 -->                         

                            <div class="">
                                <div class="col-sm-12 dashed-border-top">
                                    <div class="row mb-0 pt-3 pb-3">
                                        <label class="col-sm-3 fs-14">Testcase Steps and Data <span class="text-danger fs-14">*</span></label>
                                        <div class="col-sm-9 text-secondary fs-14">
                                            <textarea id="summernote" name="editordata" class="card"></textarea>
                                            <span class="text-danger fs-12" id="TestCaseStepError">@error('editordata'){{$message}}@enderror</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            
                            <div class="">
                                <div class="col-sm-12 dashed-border-top">
                                    <div class="row mb-0 pt-3 pb-3">
                                        <label class="col-sm-3 fs-14">Execution Attachment(s)</label>
                                        <div class="col-sm-9 text-secondary fs-14">
                                            <div class="dropzone" id="my-dropzone-execution-evidence"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="">
                                <div class="col-sm-12 dashed-border-top">
                                    <div class="row mb-0 pt-3 pb-3">
                                        <label class="col-sm-3 fs-14">Execution Comment(s)</label>
                                        <div class="col-sm-9 text-secondary fs-14">
                                            <input type="text" class="form-control fs-14" id="execution_comment" name="execution_comment" autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="">
                                <div class="col-sm-12 dashed-border-bottom">
                                    <div class="row mb-0 pt-3 pb-3">
                                        <label class="col-sm-3 fs-14">Execution Status<span class="text-danger fs-14">*</span></label>
                                        <div class="col-sm-9 text-secondary fs-14">
                                            <select class="form-select fs-14" name="execution_status" id="execution_status">
                                                <option value="">Select Execution Status</option>
                                                    <option value="Pass">Pass</option>
                                                    <option value="Fail">Fail</option>
                                            </select>
                                            <span class="text-danger fs-12" id="ExecutionStatusError">@error('execution_status'){{$message}}@enderror</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div><!-- row -->


                        @if($testcaseExpDates->isNotEmpty())
                            <div class="row mb-2 mt-2">
                                <label class="col-sm-12 fs-14">Expected Execution Date Log(s)</label>
                            </div>
                            <div class="table-responsive">
                                <table class="table border" border="1">
                                    <thead class="fw-semibold text-nowrap fs-11">
                                        <tr class="align-middle">
                                            <th class="table_header font-600">Dates Details</th>
                                            <th class="table_header font-600">Reason & Updation Details</th>
                                        </tr>
                                    </thead>
                                    <tbody id="">  
                                        @if(count($testcaseExpDates)==0)
                                            <tr class="text-center fs-12">
                                                <td colspan="5" class="text-danger">No Data Available.</td>
                                            </tr>
                                        @else
                                            @foreach($testcaseExpDates as $expDate)
                                            <tr class="align-middle">
                                                <td class="text-left fs-10">
                                                    <span class="text-secondary font-600">
                                                        Old Date : 
                                                    </span>
                                                    {{ \Carbon\Carbon::parse($expDate->old_date)->format('d-m-Y') }}<br/>
                                                    <span class="text-secondary font-600">
                                                        Changed Date : 
                                                    </span>
                                                    {{ \Carbon\Carbon::parse($expDate->changed_date)->format('d-m-Y') }}
                                                </td>
                                                <td class="text-left fs-10">{{ $expDate->reason }}
                                                <br/>
                                                Updated On : {{ $expDate->created_on }}<br/>
                                                Updated By : <span class="text-secondary">{{ $expDate->datechanger->name }}</span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        @endif
                        
                        @if($testcaseComments->isNotEmpty())
                            <div class="accordion mb-2 mt-2" id="accordionPanelsStayOpenExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed p-1p fs-14 text-capitalize" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseComments" aria-expanded="false" aria-controls="panelsStayOpen-collapseComments">
                                        <i class="fa fa-comments me-sm-2"></i>Comments
                                        </button>
                                    </h2>
                                    <div id="panelsStayOpen-collapseComments" class="accordion-collapse collapse show">
                                        <div class="accordion-body"> 
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <ol class="list-group list-group-numbered fs-12">
                                                        @php
                                                            $i=1;
                                                        @endphp
                                                        @foreach($testcaseComments as $comment)                                       
                                                            <li class="custom-list-item">&nbsp;                                 
                                                                <span class="me-1">{{ $i }}.</span>
                                                                @php
                                                                    $i++; // Increment inside the loop
                                                                @endphp
                                                                <sup><i class="fa fa-quote-left"></i></sup>
                                                                <span class="text-secondary fs-12 text-uppercase">{{ $comment->testcase_comment }}</span>
                                                                <sup><i class="fa fa-quote-right"></i></sup>
                                                                <div class="text-end">
                                                                    <span class="text-secondary fs-12 fst-italic">- commented by {{ $comment->commenter->name }} on {{ \Carbon\Carbon::parse($comment->comment_datetime)->format('d-m-Y H:i A') }}</span>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ol>                                                
                                                </div>   
                                                  
                                            </div>                                     
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        @else
                        <div class="accordion mb-2 mt-2" id="accordionPanelsStayOpenExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed p-1p fs-14 text-capitalize" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseComments" aria-expanded="false" aria-controls="panelsStayOpen-collapseComments">
                                        <i class="fa fa-comments me-sm-2"></i>Comments
                                        </button>
                                    </h2>
                                    <div id="panelsStayOpen-collapseComments" class="accordion-collapse collapse show">
                                        <div class="accordion-body"> 
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <span class="text-danger fs-12">No comments available.</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div id="loader" class="spinner_loader display-none text-start">
                                <span class="spinner float-start col-3"></span>
                                <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                            </div>
                            <div class="text-end">
                                <button class="btn btn-dark text-white fs-14 savebtn"  type="submit" name="save" value="save">                                
                                    <span class="nav-icon">
                                        <i class="icon-md cil-save"></i>
                                    </span>Save
                                </button>
                            </div>
                        </div>
                        
                    </div><!-- card-body p-2 -->
                </form>
                </div><!-- card mb-4 -->
            </div><!-- col-md-12 -->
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
@endsection