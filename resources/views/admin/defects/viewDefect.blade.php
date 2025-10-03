@extends('admin.layouts.master')
@section('title', 'View Defect')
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
            <li class="breadcrumb-item "><a href="{{ route('defect.defects') }}">Defects</a></li>
            <li class="breadcrumb-item active"><span>View Defect</span></li>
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
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Defect Management</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('defect.defects') }}">Defects</a></li>
                                    <li class="breadcrumb-item active"><span>View Defects</span></li>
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
                            {{--  dd($executionData)  --}}
                            <div class="col-sm-6">
                                <span class="col-sm-4">Testcase Number</span>
                                <span class="col-sm-6"><span class="small ms-1 teal-green"> - {{ $executionData->testcase_number }}</span></span>
                                <span class="col-sm-2"><span class="fs-12 ms-2">[ Version : {{ $executionData->testcase_version }} ]</span></span>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-end">                                    
                                {{-- @if (url()->previous() === route('defect.defect_assignment')) --}}    
                                    @if (url()->previous() === route('notifications'))
                                        <form method="POST" action="{{ route('defect.markreviewedDefect',['defect_id'=>$executionData->defect_id]) }}" id="markDefectForm" >
                                            @csrf
                                            <input type="hidden" name="hidden_reviewed" id="hidden_reviewed" value="{{ $executionData->reviewed }}" />
                                            @if($executionData->reviewed==0)
                                            <span class="teal-green fs-13">Is this actually {{ $executionData->def_type == 'Bug' ? 'a' : 'an' }} {{ $executionData->def_type }} ? </span>
                                            <div class="radioMsgError display-none fs-12 float-start mt-1 text-danger msg-blink" id="radioMsgError"></div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input fs-12 mt-2" id="inlineRadio1" type="radio" name="is_bug_issue" value="Y">
                                                <label class="form-check-label fs-12" for="inlineRadio1">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input fs-12 mt-2" id="inlineRadio2" type="radio" name="is_bug_issue" value="N">
                                                <label class="form-check-label fs-12" for="inlineRadio2">No</label>
                                            </div>
                                            @endif
                                            @if($executionData->reviewed==1)
                                                <input type="hidden" name="hidden_review" id="hidden_review" value="0" />
                                                <button class="btn tg-badge btn-sm text-white fs-12" type="submit" name="save" value="save" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Click to mark as not reviewed">
                                                <i class="fa fa-check fs-12 mx-1"></i>Reviewed</button>
                                            @else
                                                <input type="hidden" name="hidden_review" id="hidden_review" value="1" />
                                                <button class="btn light-purple btn-sm text-dark fs-12 td_border" type="submit" name="save" value="save" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Click to mark as reviewed">
                                                <i class="fa fa-check fs-12 mx-1"></i>Not reviewed</button>
                                            @endif
                                        </form>

                                        <!--span class="col-sm-3">
                                            <label class="fs-14" for="flexSwitchCheckChecked">Mark Reviewed</label>
                                        </span>
                                        <span class="col-sm-9 form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" name="reviewed">
                                        </span-->
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div><!-- card-header -->

                <form method="POST" action="{{ route('defect.addDefects',['execution_id'=>$executionData->execution_id]) }}" id="addDefectForm" >
                @csrf
                    <input type="hidden" name="hidden_execution_id" id="hidden_execution_id" value="{{ $executionData->execution_id }}" />
                    <div class="card-body p-2">
                        <div class="row">
                            <input type="hidden" name="test_case_id" id="test_case_id" />
                            <div class="col-sm-12">
                                <div class="accordion" id="accordionExample">
                                    <div class="accordion-item mb-2 radius-4">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button collapsed p-1p fs-14 col-sm-2" type="button" data-coreui-toggle="collapse" data-coreui-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">Testcase Details
                                                <span class="text-end col-sm-10 mx-2">
                                                    <span class="col-sm-2">
                                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Category : 
                                                            <span class="badge info-bg text-white radius-4 fs-10 font-500">{{ $executionData->tc_category }}</span>
                                                        </span>
                                                    </span>

                                                    @php
                                                        $priority_badge = match ($executionData->tcase_priority) {
                                                            'High' => 'red-badge',
                                                            'Medium' => 'orange-badge',
                                                            'Low' => 'green-badge',
                                                        };
                                                    @endphp
                                                    <span class="col-sm-2">
                                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Priority :
                                                            <span class="badge {{ $priority_badge }} text-white radius-4 fs-10 font-500">{{ $executionData->tcase_priority }}</span>
                                                        </span>
                                                    </span>

                                                    <span class="col-sm-2">
                                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Status :
                                                            <span class="badge bg-secondary text-white radius-4 fs-10 font-500">{{ $executionData->testcase_status }}</span>
                                                        </span>
                                                    </span>

                                                    @if($executionData->attachments_count!=0)                <span class="col-sm-2">
                                                            <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Attachment(s)" class="cursor-pointer testcase_attach-view" data-id="{{ $executionData->test_case_id }}">    
                                                                <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Attachment(s) :
                                                                    <span class="badge tg-btn radius-4 fs-10 me-1">{{ $executionData->attachments_count }} </span>
                                                                </span>
                                                            </a>
                                                        </span>                           
                                                    @endif
                                                </span>
                                            </button>
                                        </h2>                                        

                                        <div class="accordion-collapse collapse" id="collapseOne" aria-labelledby="headingOne" data-coreui-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <div class="row dashed-border-bottom">
                                                    <input type="hidden" name="test_case_id" id="test_case_id" value="{{ $executionData->test_case_id }}" />
                                                    <div class="col-sm-6 dashed-border-right ps-4">
                                                        <div class="row mb-4">
                                                            <label class="col-sm-4 col-form-label fs-14">Project </label>
                                                            <div class="col-sm-8 text-secondary fs-14 mt-1"><span class="mod_name text-white radius-4 fs-12">{{ $executionData->project_name }}</span></div>
                                                        </div>

                                                        <div class="row mb-4">
                                                            <label class="col-sm-4 fs-14">Project Module </label>
                                                            <div class="col-sm-8"><span class="mod_name text-white radius-4 fs-12">{{ $executionData->module_name }}</span></div>
                                                        </div>

                                                        <div class="row mb-4">
                                                            <label class="col-sm-4 fs-14">Testcase Title </label>
                                                            <div class="col-sm-8 text-secondary fs-14">{{ $executionData->test_case_title }}</div>
                                                        </div>

                                                        <div class="row mb-4"></div>

                                                        <div class="row mb-4">
                                                            <label class="col-sm-4 fs-14">Pre-Condition </label>
                                                            <div class="col-sm-8 text-secondary fs-14">{{ $executionData->testcase_pre_condition }}</div>
                                                        </div>

                                                        @if($testcaseExpDates->isNotEmpty())
                                                            <div class="row mb-2 mt-2">
                                                                <label class="col-sm-12 fs-14 teal-green"><u>Expected Execution Date Log(s)</u></label>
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
                                                        @else
                                                            @if(!empty($executionData->expected_execution_date))
                                                                <div class="row mb-4">
                                                                    <label class="col-sm-4 fs-14">Expected Execution Date</label>
                                                                    <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($executionData->expected_execution_date)->format('d-m-Y') }}</div>
                                                                </div>
                                                            @endif    
                                                        @endif
                                                        

                                                        @if($executionData->test_case_desc!=null || $executionData->test_case_desc!='')
                                                            <div class="row mb-4">
                                                                <label class="col-sm-4 fs-14">Description</label>
                                                                <div class="col-sm-8 text-secondary fs-14">{{ $executionData->test_case_desc }}</div>
                                                            </div>
                                                        @endif
                                                    </div><!-- col-sm-6 dashed-border-right -->

                                                    <div class="col-sm-6">
                                                        <div class="row mb-4">
                                                            <label class="col-sm-4 fs-14">Testcase Created By </label>
                                                            <div class="col-sm-8 text-secondary fs-14">{{ $executionData->tc_createdby }}</div>
                                                        </div>

                                                        <div class="row mb-4">
                                                            <label class="col-sm-4 fs-14">Testcase Created On </label>
                                                            <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($executionData->created_on)->format('d-m-Y H:i A') }}</div>
                                                        </div>

                                                        @if($executionData->updated_by!=null || $executionData->updated_by!='')
                                                            <div class="row mb-4">
                                                                <label class="col-sm-4 fs-14">Testcase Updated By </label>
                                                                <div class="col-sm-8 text-secondary fs-14">{{ $executionData->tc_updatedby }}</div>
                                                            </div>
                                                        @endif

                                                        @if($executionData->updated_on!=null || $executionData->updated_on!='')
                                                            <div class="row mb-4">
                                                                <label class="col-sm-4 fs-14">Testcase Updated On </label>
                                                                <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($executionData->updated_on)->format('d-m-Y H:i A') }}</div>
                                                            </div>
                                                        @endif   
                                                        
                                                        <div class="row mb-4">
                                                            <label class="col-sm-4 fs-14">Expected Result </label>
                                                            <div class="col-sm-8 text-secondary fs-14">{{ $executionData->testcase_expected_result }}</div>
                                                        </div>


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
                                                                                    <li class="custom-list-item">&nbsp;<span class="me-1">{{ $i }}.</span>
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

                                                    </div><!-- col-sm-6 -->                       
                                                </div><!-- row -->
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Execution Details -->
                                    <div class="accordion-item mb-2 radius-4">
                                        <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed p-1p fs-14 col-sm-2" type="button" data-coreui-toggle="collapse" data-coreui-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Execution Details
                                            <div class="text-end col-sm-10">
                                                <span class="col-sm-2">
                                                    <span class="badge radius-4 fs-10 font-500 text-dark white-bg">
                                                        <span class="text-dark">Executed on : </span>
                                                        <i class="fa fa-clock text-secondary"></i> : 
                                                        <span class="badge bg-teal-green rounded-pill radius-4 fs-10 font-500 me-2">{{ \Carbon\Carbon::parse($executionData->exe_create_dttm)->format('d-m-Y') }}</span>

                                                        <i class="fa fa-calendar text-secondary"></i> : 
                                                        <span class="badge info-bg text-white radius-4 fs-10 font-500">{{ \Carbon\Carbon::parse($executionData->exe_create_dttm)->format('H:i A') }}</span>
                                                    </span>

                                                    @php
                                                        $exe_st_badge = match ($executionData->execution_status) {
                                                            'Fail' => 'red-badge',
                                                            'Pass' => 'green-badge'
                                                        };
                                                    @endphp                                                    
                                                    <span class="badge radius-4 fs-10 font-500 text-dark white-bg">
                                                        <span class="text-dark">Execution Status : </span>
                                                            <span class="badge {{ $exe_st_badge }} rounded-pill radius-4 fs-10 font-500 me-2">{{ $executionData->execution_status }}
                                                            </span>
                                                    </span>                                            
                                                </span>                                              
                                            </div>
                                        </button>
                                        </h2>
                                        <div class="accordion-collapse collapse" id="collapseTwo" aria-labelledby="headingTwo" data-coreui-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <div class="dashed-border-bottom">
                                                    <div class="row mb-2 ps-2">
                                                        <label class="col-sm-3 col-form-label fs-14" for="testcase_post_condition">Post-condition</label>
                                                        <label class="col-sm-9 col-form-label fs-14">
                                                            {{ $executionData->testcase_post_condition }}
                                                        </label>
                                                    </div>
                                                    

                                                    <div class="row mb-2 ps-2">
                                                        <label class="col-sm-3 col-form-label fs-14" for="testcase_actual_result">Actual Result</label>
                                                        <label class="col-sm-9 col-form-label fs-14">
                                                            {{ $executionData->testcase_actual_result }}"
                                                        </label>
                                                    </div>

                                                    <div class="row mb-0 pt-3 pb-3 ps-2">
                                                        <label class="col-sm-3 fs-14">Testcase Steps and Data </label>
                                                        <div class="col-sm-9 text-secondary fs-14">
                                                            <div class="col-sm-8 text-secondary fs-14">{!! $executionData->testcase_steps_and_data !!}</div>
                                                        </div>
                                                    </div>   
                                                    
                                                    @if ($executionData->exec_attachments->isNotEmpty())
                                                        
                                                        <div class="row mb-3 ps-2">
                                                            <label class="col-sm-4 col-form-label fs-14" >Execution Attachment(s)</label>    
                                                            <div class="row row-cols-md-3 g-2 ps-0 pe-0 ">               
                                                                @foreach ($executionData->exec_attachments as $exe_attachment)
                                                                <div class="col"> 
                                                                    <div class="card">
                                                                        <input type="hidden" name="hidden_exec_attachments[]" id="hidden_exec_attachments" value="{{ asset('images/'.$exe_attachment->execution_attachment) }}" />
                                                                        @php
                                                                            $width = ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 350 : 305;
                                                                        @endphp
                                                                        <img src="{{ asset('images/'.$exe_attachment->execution_attachment) }}" height="180" width="{{ $width }}"
                                                                            class="card-img-top"/>
                                                                        <div class="card-footer card_footer">
                                                                            <div class="row">
                                                                                <div class="col-9">
                                                                                    <small class="text-body-secondary fs-12">
                                                                                        {{ basename($exe_attachment->execution_attachment);
                                                                                        }}
                                                                                    </small>
                                                                                </div>
                                                                            </div>                           
                                                                        </div>
                                                                    </div>  
                                                                </div>
                                                                @endforeach                                            
                                                            </div>
                                                        </div>
                                                        
                                                    @else
                                                        <div class="row">
                                                            <div class="col-sm-12">
                                                                <span class="text-danger fs-12">No execution attachments available.</span>
                                                            </div>
                                                        </div>                                
                                                    @endif


                                                    @if ($executionData->comments->isNotEmpty())
                                                    <div class="">
                                                        <div class="col-sm-12 ps-3">
                                                            <div class="mb-3 row">
                                                                <label class="col-sm-4 col-form-label fs-14" >Execution Comment(s)</label>    
                                                                <div class="row">  
                                                                    <div class="col-sm-12">
                                                                        <ol class="list-group list-group-numbered fs-12">
                                                                            @php
                                                                                $i=1;
                                                                            @endphp 
                                                                            @foreach ($executionData->comments as $comment)
                                                                                <li class="custom-list-item">&nbsp;
                                                                                    <span class="me-1">{{ $i }}.</span>
                                                                                        @php
                                                                                            $i++; 
                                                                                        @endphp
                                                                                    <sup><i class="fa fa-quote-left"></i></sup>
                                                                                    <span class="text-secondary fs-12 text-uppercase" id="old_exec_comment_{{ $comment->execution_comment_id }}">{{ $comment->execution_comment }}</span>
                                                                                    <sup><i class="fa fa-quote-right"></i></sup>
                                                                                    @if($comment->comment_by == Auth::id())

                                                                                        <div id="form_loader" class="spinner-border spinner-border-sm ms-4 form_loader_{{ $comment->execution_comment_id }}" role="status" style="display: none;"></div>
                                                                                        
                                                                                        <br/>
                                                                                        
                                                                                        <div class="row">
                                                                                            <div class="col-sm-6 text-success comment_Exec_response_{{ $comment->execution_comment_id }}"></div>
                                                                                        </div>

                                                                                        <div class="display-none comment_exec_txtbox_{{ $comment->execution_comment_id }}" id="comment_exec_txtbox_{{ $comment->execution_comment_id }}">
                                                                                            <div class="row">
                                                                                                <div class="col-sm-5 mt-2">
                                                                                                    <input type="text" name="execution_commet" id="execution_commet_{{ $comment->execution_comment_id }}" value="{{ $comment->execution_comment }}" class="form-control form-control-sm" />    
                                                                                                </div>
                                                                                                <div class="col-sm-1 mt-2">
                                                                                                    <button type="button" class="btn btn-secondary btn-sm fs-12" onclick="saveExecComment({{ $comment->execution_comment_id }})">Save</button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    @endif
                                                                                    <div class="text-end">
                                                                                        <span class="text-secondary fs-12 fst-italic">- commented by {{ $comment->commenter->name }} on {{ \Carbon\Carbon::parse($comment->comment_datetime)->format('d-m-Y H:i A') }}</span>
                                                                                    </div>
                                                                                    @if($comment->updated_by!=NULL or $comment->updated_by!='')
                                                                                        <div class="text-end">
                                                                                            <span class="text-secondary fs-12 fst-italic">- comment updated by {{ $comment->exec_comment_updater->name }} on <span id="updt_exec_cmnt_dt_{{ $comment->tc_comment_id }}">{{ \Carbon\Carbon::parse($comment->updated_on)->format('d-m-Y H:i A') }}</span></span>
                                                                                        </div>
                                                                                    @endif
                                                                                </li>
                                                                            @endforeach
                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="row dashed-border-top ps-4 mx-2">
                                                        <label class="col-sm-4 col-form-label fs-14" >Execution Comment(s)</label> 
                                                        <div class="col-sm-12 mb-3">
                                                            <span class="text-danger fs-12">No execution comment(s) available.</span>
                                                        </div>
                                                    </div>                                                
                                                @endif 
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <!-- Defect Details -->
                                    <div class="accordion-item mb-2 radius-4">
                                        <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed p-1p fs-14 col-sm-2" type="button" data-coreui-toggle="collapse" data-coreui-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Defect Details
                                            <div class="text-end col-sm-10">
                                                <span class="col-sm-2">
                                                    <span class="badge radius-4 fs-10 font-500 text-dark white-bg">
                                                        <span class="text-dark">Severity : </span>
                                                        @php
                                                            $def_sev_badge = match ($executionData->def_sev) {
                                                                'High' => 'red-badge',
                                                                'Medium' => 'orange-badge',
                                                                'Low' => 'green-badge'
                                                            };
                                                        @endphp
                                                        <span class="badge {{ $def_sev_badge }} rounded-pill radius-4 fs-10 font-500 me-2">{{ $executionData->def_sev }}</span>
                                                    </span>

                                                    <span class="badge radius-4 fs-10 font-500 text-dark white-bg">
                                                        <span class="text-dark">Priority : </span>
                                                        <span class="badge info-bg rounded-pill radius-4 fs-10 font-500 me-2">{{ $executionData->def_pri }}</span>
                                                    </span>                                                       
                                                    <span class="badge radius-4 fs-10 font-500 text-dark white-bg">
                                                        <span class="text-dark">Status : </span>
                                                        <span class="badge bg-secondary rounded-pill radius-4 fs-10 font-500 me-2">{{ $executionData->def_sta }}</span>    
                                                    </span>   
                                                    
                                                    <span class="badge radius-4 fs-10 font-500 text-dark white-bg">
                                                        <span class="text-dark">Type : </span>
                                                        <span class="badge bg-teal-green rounded-pill radius-4 fs-10 font-500 me-2">{{ $executionData->def_type }}</span>    
                                                    </span>
                                                </span>                                              
                                            </div>
                                        </button>
                                        </h2>
                                        <div class="accordion-collapse collapse show" id="collapseThree" aria-labelledby="headingThree" data-coreui-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <div class="row dashed-border-bottom">
                                                    <div class="col-sm-6 dashed-border-right">

                                                        <div class="row mb-2 ps-2">
                                                            <label class="col-sm-4 col-form-label fs-14" for="testcase_post_condition">Defect Code</label>
                                                            <label class="col-sm-8 col-form-label fs-14">
                                                                {{ $executionData->defect_Code }}
                                                            </label>
                                                        </div>

                                                        <div class="row mb-2 ps-2">
                                                            <label class="col-sm-4 col-form-label fs-14" for="testcase_post_condition">Defect Title</label>
                                                            <label class="col-sm-8 col-form-label fs-14">
                                                                {{ $executionData->defect_title }}
                                                            </label>
                                                        </div>

                                                        <div class="row mb-2 ps-2">
                                                            <label class="col-sm-4 col-form-label fs-14" for="defect_desc">Defect Description</label>                                          
                                                            <label class="col-sm-8 col-form-label fs-14">
                                                                @if($executionData->defect_desc!='')
                                                                {{ $executionData->defect_desc }}
                                                                @else
                                                                -
                                                                @endif
                                                            </label>
                                                        </div>
                                                        @if($executionData->is_bug_issue==='N')
                                                        <div class="row mb-2 ps-2">
                                                            <label class="col-sm-12 col-form-label fs-13 text-danger" >This {{ $executionData->def_type }} do not required any further actions and developer assignment.</label> 
                                                        </div>
                                                        @endif

                                                        @if($executionData->assigned_to!='' || $executionData->assigned_to!=NULL || $executionData->assigned_to!=null)
                                                            <div class="row mb-2 ps-2">
                                                            @php
                                                                $explode_dev_names = explode(",",$executionData->assigned_to_names);
                                                            @endphp
                                                            <div class="table-responsive">
                                                                <table class="table border" border="1">
                                                                    <thead class="fw-semibold text-nowrap fs-12">
                                                                        <tr class="align-middle">
                                                                            <th class="table_header font-600">Assigned Developer(s)</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($explode_dev_names as $devs)                        
                                                                        <tr class="align-middle">
                                                                            <td>
                                                                                <div class="fs-12 text-uppercase">
                                                                                    {{ $devs }}
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        @endforeach 
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <!--h6 class="teal-green fs-12 text-uppercase">Assigned Developer(s)</h6>
                                                            
                                                            
                                                            @foreach($explode_dev_names as $devs)
                                                                <div class="col-sm-8 col-form-label fs-14">{{ $devs }}</div>
                                                            @endforeach                        
                                                            </div-->
                                                            </div>
                                                        @endif
                                                    </div>    
                                                    

                                                    <div class="col-sm-6">
                                                        <div class="mb-2 row">
                                                            <label class="col-sm-4 col-form-label fs-14" for="defect_severity">Defect Reviewed ?</label>
                                                             <label class="col-sm-8 col-form-label fs-14">
                                                                @if($executionData->reviewed == 1)
                                                                    {{ "Yes" }}
                                                                @else
                                                                    {{ "No" }}
                                                                @endif
                                                            </label>
                                                        </div>

                                                        @if($executionData->reviewed == 1)
                                                            <div class="mb-2 row">
                                                                <label class="col-sm-4 col-form-label fs-14" for="defect_severity">Defect reviewed by</label>
                                                                <label class="col-sm-8 col-form-label fs-14">
                                                                    {{ $executionData->def_reviewedby }}
                                                                </label>
                                                            </div>
                                                        @endif

                                                        @if(!empty($executionData->reviewed_dttm))
                                                            <div class="mb-2 row">
                                                                <label class="col-sm-4 col-form-label fs-14" for="defect_severity">Defect Reviewed on</label>
                                                                <label class="col-sm-8 col-form-label fs-14">
                                                                    {{ \Carbon\Carbon::parse($executionData->reviewed_dttm)->format('d-m-Y H:i:s') }}
                                                                </label>
                                                            </div>
                                                        @endif

                                                        @if(!empty($executionData->def_created_on))
                                                            <div class="mb-2 row">
                                                                <label class="col-sm-4 col-form-label fs-14" for="defect_severity">Defect created on</label>
                                                                <label class="col-sm-8 col-form-label fs-14">
                                                                    {{ \Carbon\Carbon::parse($executionData->def_created_on)->format('d-m-Y H:i:s') }}
                                                                </label>
                                                            </div>
                                                        @endif

                                                        @if(!empty($executionData->def_createdby))
                                                            <div class="mb-2 row">
                                                                <label class="col-sm-4 col-form-label fs-14" for="defect_severity">Defect created by</label>
                                                                <label class="col-sm-8 col-form-label fs-14">
                                                                    {{ $executionData->def_createdby }}
                                                                </label>
                                                            </div>
                                                        @endif

                                                        @if(!empty($executionData->def_updated_on))
                                                            <div class="mb-2 row">
                                                                <label class="col-sm-4 col-form-label fs-14" for="defect_severity">Defect updated on</label>
                                                                <label class="col-sm-8 col-form-label fs-14">
                                                                    {{ \Carbon\Carbon::parse($executionData->def_updated_on)->format('d-m-Y H:i:s') }}
                                                                </label>
                                                            </div>
                                                        @endif

                                                        @if(!empty($executionData->def_updatedby))
                                                            <div class="mb-2 row">
                                                                <label class="col-sm-4 col-form-label fs-14" for="defect_severity">Defect updated by</label>
                                                                <label class="col-sm-8 col-form-label fs-14">
                                                                    {{ $executionData->def_updatedby }}
                                                                </label>
                                                            </div>
                                                        @endif


                                                    </div><!-- col-sm-6 -->
                                                </div>                                     
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>                      
                        </div><!-- row -->               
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