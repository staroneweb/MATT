@extends('admin.layouts.master')
@section('title', 'View Execution')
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
            <li class="breadcrumb-item "><a href="{{ route('execution.executions') }}">Executions</a></li>
            <li class="breadcrumb-item active"><span>View Execution</span></li>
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
                                    <li class="breadcrumb-item active"><span>View Executions</span></li>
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
                            <div class="col-sm-7">
                                <span class="col-sm-4">Execution Details For Testcase Number</span>
                                <span class="col-sm-6"><span class="small ms-1 teal-green"> - {{ $executionData->testcase_number }}</span></span>
                                <span class="col-sm-2"><span class="fs-12 ms-2">[ Version : {{ $executionData->testcase_version }} ]</span></span>
                            </div>
                            <div class="col-sm-5">
                                <div class="text-end">
                                    
                                </div>
                            </div>
                        </div>
                    </div><!-- card-header -->
                {{-- dd($executionData); --}}
                <form method="POST" action="{{ route('execution.editExecution',['execution_id'=>$executionData->execution_id,'test_case_id'=>$executionData->test_case_id]) }}" id="editExecutionForm" enctype="multipart/form-data">
                @csrf
                    <div class="card-body p-2">                            
                        <div class="border-start border-start-3 border-start-blue px-3 mb-3 dashed-border-bottom-grey dashed-border-right-grey dashed-border-top-grey bg-light-blue">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="fs-18 text-blue py-1">Testcase Details</div> 
                                </div>

                                <div class="col-sm-6 lh-2">
                                    <div class="text-end">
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

                                        @if($executionData->attachments_count!=0)                             
                                            <span class="col-sm-2">
                                                <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Attachment(s)" class="cursor-pointer testcase_attach-view" data-id="{{ $executionData->test_case_id }}">    
                                                    <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Attachment(s) :
                                                        <span class="badge tg-btn radius-4 fs-10 me-1">{{ $executionData->attachments_count }} </span>
                                                    </span>
                                                </a>
                                            </span>                                        
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>      
                        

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

                            </div><!-- col-sm-6 --> 
                            
                            
                        </div><!-- row -->

                        <div class="row">
                            
                            <div class="col-sm-6 dashed-border-right">
                                {{--
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Pre-Condition </label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ $executionData->testcase_pre_condition }}</div>
                                    </div>
                                -- }}

                                {{--  
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Expected Result </label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ $executionData->testcase_expected_result }}</div>
                                    </div>
                                --}}
                            {{--      @if(!empty($executionData->expected_execution_date))
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Expected Execution Date</label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($executionData->expected_execution_date)->format('d-m-Y') }}</div>
                                    </div>
                                @endif
                            --}}

              {{--              @if($testcaseExpDates->isNotEmpty())
                            
                            @else
                                @if(!empty($executionData->expected_execution_date))
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Expected Execution Date</label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($executionData->expected_execution_date)->format('d-m-Y') }}</div>
                                    </div>
                                @endif
                            @endif --}}  
                            </div><!-- col-sm-6 dashed-border-right -->                  
                            
                            
                            <div class="col-sm-6 ps-4">

                                <!--div class="row mb-4">
                                    <label class="col-sm-4 col-form-label fs-14" for="testcase_post_condition">Post-condition<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control fs-14" id="testcase_post_condition" name="testcase_post_condition" value="{{ $executionData->testcase_post_condition }}" />
                                        <span class="text-danger fs-12" id="TestCasePostCondError">@error('testcase_post_condition'){{$message}}@enderror</span>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <label class="col-sm-4 col-form-label fs-14" for="testcase_actual_result">Actual Result<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control fs-14" id="testcase_actual_result" name="testcase_actual_result" value="{{ $executionData->testcase_actual_result }}" />
                                        <span class="text-danger fs-12" id="TestCaseActualResError">@error('testcase_actual_result'){{$message}}@enderror</span>
                                    </div>
                                </div--> 

                            </div><!-- col-sm-6 --> 

                            
                            <div class="">                          
                                <div class="border-start border-start-3 border-start-secondary px-3 mb-3 dashed-border-bottom-grey dashed-border-right-grey bg-light-grey dashed-border-top-grey mt-2">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="fs-18 text-secondary py-1">Execution Details</div>
                                        </div>
                                    
                                        <div class="col-sm-6 lh-2">
                                            <div class="text-end">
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
	                                    </div>
                                    </div><!-- row -->
                                </div>

                                    <div class="row mb-4 ps-2">
                                        <label class="col-sm-3 col-form-label fs-14" for="testcase_post_condition">Post-condition<span class="text-danger fs-14">*</span></label>
                                        <label class="col-sm-9 col-form-label">
                                            {{ $executionData->testcase_post_condition }}
                                        </label>
                                    </div>
                                    

                                    <div class="row mb-4 ps-2">
                                        <label class="col-sm-3 col-form-label fs-14" for="testcase_actual_result">Actual Result<span class="text-danger fs-14">*</span></label>
                                        <label class="col-sm-9 col-form-label">
                                            {{ $executionData->testcase_actual_result }}"
                                        </label>
                                    </div>

                                    <div class="row mb-0 pt-3 pb-3 ps-2">
                                        <label class="col-sm-3 fs-14">Testcase Steps and Data <span class="text-danger fs-14">*</span></label>
                                        <div class="col-sm-9 text-secondary fs-14">
                                            <div class="col-sm-8 text-secondary fs-14">{!! $executionData->testcase_steps_and_data !!}</div>
                                        </div>
                                    </div>
                                    </div>


                                    @if ($executionData->exec_attachments->isNotEmpty())
                                        <div class="">
                                            <div class="col-sm-12 ">
                                                <div class="row mb-3 ps-2">
                                                    <label class="col-sm-4 col-form-label fs-14" for="dropzone">Execution Attachment(s)</label>    
                                                    <div class="row row-cols-md-3 g-2 ps-2">               
                                                        @foreach ($executionData->exec_attachments as $exe_attachment)
                                                        <div class="col"> 
                                                            <div class="card ">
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
                                            </div>
                                        </div>
                                    @else
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <span class="text-danger fs-12">No execution attachments available.</span>
                                            </div>
                                        </div>                                
                                    @endif

                                </div>
                            </div>
                            
                            
                            

                            <!--div class="">
                                <div class="col-sm-12 dashed-border-top">
                                    <div class="row mb-0 pt-3 pb-3">
                                        <label class="col-sm-3 fs-14">Execution Attachment(s)</label>
                                        <div class="col-sm-9 text-secondary fs-14">
                                            <div class="dropzone" id="my-dropzone-execution-evidence"></div>
                                        </div>
                                    </div>
                                </div>
                            </div-->

                            @if ($executionData->comments->isNotEmpty())
                                <div class="">
                                    <div class="col-sm-12 dashed-border-bottom ps-4">
                                        <div class="mb-3 row">
                                            <label class="col-sm-2 col-form-label fs-14" >Execution Comment(s)</label>    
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