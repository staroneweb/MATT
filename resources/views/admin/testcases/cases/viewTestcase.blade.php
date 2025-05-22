@extends('admin.layouts.master')
@section('title', 'Testcases')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><span>Testcase Management</span></li>
            <li class="breadcrumb-item "><a href="{{ route('testcase.testcases') }}">Testcases</a></li>
            <li class="breadcrumb-item active"><span>View Testcases</span></li>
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
                                    <li class="breadcrumb-item"><a href="{{ route('testcase.testcases') }}">Testcases</a></li>
                                    <li class="breadcrumb-item active"><span>View Testcases</span></li>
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
                                <span class="col-sm-6"><span class="small ms-1 teal-green"> - {{ $testcaseView->testcase_number }}</span></span>
                                <span class="col-sm-2"><span class="fs-12 ms-2">[ Version : {{ $testcaseView->testcase_version }} ]</span></span>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-end">
                                    <span class="col-sm-2">
                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Category : 
                                            <span class="badge info-bg text-white radius-4 fs-10 font-500">{{ $testcaseView->tc_category }}</span>
                                        </span>
                                    </span>

                                    @php
                                        $priority_badge = match ($testcaseView->tcase_priority) {
                                            'High' => 'red-badge',
                                            'Medium' => 'orange-badge',
                                            'Low' => 'green-badge',
                                        };
                                    @endphp
                                    <span class="col-sm-2">
                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Priority :
                                            <span class="badge {{ $priority_badge }} text-white radius-4 fs-10 font-500">{{ $testcaseView->tcase_priority }}</span>
                                        </span>
                                    </span>

                                    <span class="col-sm-2">
                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Status :
                                            <span class="badge bg-secondary text-white radius-4 fs-10 font-500">{{ $testcaseView->testcase_status }}</span>
                                        </span>
                                    </span>
                                    @if($testcaseView->attachments_count!=0)                             
                                        <span class="col-sm-2">
                                        <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Attachment(s)" class="cursor-pointer testcase_attach-view" data-id="{{ $testcaseView->test_case_id }}">    
                                            <span class="badge radius-4 fs-10 font-500 text-dark white-bg">Attachment(s) :
                                                    <span class="badge tg-btn radius-4 fs-10 me-1">{{ $testcaseView->attachments_count }} </span>
                                                </span>
                                            </span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!--span>Testcase Number </span>
                        <span class="small ms-1 teal-green"> - {{ $testcaseView->testcase_number }}</span>
                        <span class="fs-12 ms-2">[ Version : {{ $testcaseView->testcase_version }} ]</span-->
                    </div>
                    <div class="card-body p-2">
                        <div class="row">
                            
                            <div class="col-sm-6 dashed-border-right">
                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Project Name </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ $testcaseView->project_name }}</div>
                                </div>

                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Module Name </label>
                                    <div class="col-sm-8"><span class="mod_name text-white radius-4 fs-12">{{ $testcaseView->module_name }}</span></div>
                                </div>

                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Testcase Title </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ $testcaseView->test_case_title }}</div>
                                </div>


                                @if($testcaseView->test_case_desc!=null || $testcaseView->test_case_desc!='')
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Description</label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ $testcaseView->test_case_desc }}</div>
                                    </div>
                                @endif
                            </div><!-- col-sm-6 dashed-border-right -->

                            <div class="col-sm-6">
                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Testcase Created By </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ $testcaseView->creator->name }}</div>
                                </div>

                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Testcase Created On </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($testcaseView->created_on)->format('d-m-Y H:i A') }}</div>
                                </div>

                                @if($testcaseView->updated_by!=null || $testcaseView->updated_by!='')
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Testcase Updated By </label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ $testcaseView->updater->name }}</div>
                                    </div>
                                @endif

                                @if($testcaseView->updated_on!=null || $testcaseView->updated_on!='')
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Testcase Updated On </label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($testcaseView->updated_on)->format('d-m-Y H:i A') }}</div>
                                    </div>
                                @endif
                            </div><!-- col-sm-6 -->                            
                        </div><!-- row -->

                        <div class="row">
                            <div class="col-sm-6 dashed-border-right">
                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Pre-Condition </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ $testcaseView->testcase_pre_condition }}</div>
                                </div>

                                <div class="row mb-4">
                                    <label class="col-sm-4 fs-14">Expected Result </label>
                                    <div class="col-sm-8 text-secondary fs-14">{{ $testcaseView->testcase_expected_result }}</div>
                                </div>

                            {{--  @if(!empty($testcaseView->expected_execution_date))
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Expected Execution Date</label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($testcaseView->expected_execution_date)->format('d-m-Y') }}</div>
                                    </div>
                                @endif
                            --}}

                            @if($testcaseExpDates->isNotEmpty())
                            <div class="row mb-2 dashed-border-top dashed-border-bottom">
                                <label class="col-sm-12 fs-14 bg-secondary text-white">Expected Execution Date Log(s)</label>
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
                                                    Updated On : {{ \Carbon\Carbon::parse($expDate->created_on)->format('d-m-Y H:i A') }}<br/>
                                                    Updated By : <span class="text-secondary">{{ $expDate->datechanger->name }}</span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                @if(!empty($testcaseView->expected_execution_date))
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Expected Execution Date</label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ \Carbon\Carbon::parse($testcaseView->expected_execution_date)->format('d-m-Y') }}</div>
                                    </div>
                                @endif
                            @endif
                            </div><!-- col-sm-6 dashed-border-right -->

                            <div class="col-sm-6">
                                @if($testcaseView->testcase_post_condition!=null || $testcaseView->testcase_post_condition!='')
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Post-Condition </label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ $testcaseView->testcase_post_condition }}</div>
                                    </div>
                                @endif  
                                
                                @if($testcaseView->testcase_actual_result!=null || $testcaseView->testcase_actual_result!='')
                                    <div class="row mb-4">
                                        <label class="col-sm-4 fs-14">Actual Result </label>
                                        <div class="col-sm-8 text-secondary fs-14">{{ $testcaseView->testcase_actual_result }}</div>
                                    </div>
                                @endif 
                            </div><!-- col-sm-6 -->
                        </div><!-- row -->

                        @if($testcaseView->testcatestcase_steps_and_datase_actual_result!=null || $testcaseView->testcase_steps_and_data!='')
                            <div class="row">
                                <div class="col-sm-12 dashed-border-top dashed-border-bottom">
                                    <div class="row mb-4 pt-3 pb-3">
                                        <label class="col-sm-4 fs-14">Testcase Steps and Data </label>
                                        <div class="col-sm-8 text-secondary fs-14">
                                            {!! $testcaseView->testcase_steps_and_data !!}
                                        </div>
                                    </div>
                                </div>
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

                    </div><!-- card-body -->
                </div>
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