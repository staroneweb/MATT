@extends('admin.layouts.master')
@section('title', 'Notifications')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <!--li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li-->
            <li class="breadcrumb-item active"><span>Notification Center</span></li>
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
                                    <li class="breadcrumb-item active"><span class="text-secondary">Notification Center</span></li>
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
            @if($role === 'Tester' || $role === 'tester' || $role === 'TESTER' || $role === 'Developer' || $role === 'developer' || $role === 'DEVELOPER')
            <div class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'col-md-5' : 'col-md-5' }}">
                <div class="card mb-4 white-bg border-none {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }}">
                    <div class="card-header dark-header text-white fs-14">
                        <img src="{{ asset('images/icons/bell-1.png') }}" height="20" width="20" class="me-2" />Project Assignment Notification(s) <!--span class="badge tg-badge text-white float-end radius-4 font-500 totalNotification mt-3p">Total : {{ count($proj_ass_notification) }} </span-->
                        <span class="badge tg-badge text-white float-end radius-4 font-500 mt-3p cursor-pointer" onclick="showNotificationDetails()" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Reload"><i class="fa fa-refresh"></i></span>


                        <!--span data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Notification Archives" class="float-end cursor-pointer" onclick="setAssignmentMode('user')">
                            <img src="{{ asset('images/icons/zip-1.png') }}" height="20" width="20" class="me-2" />
                        </span-->
                        
                        <a href="{{ route('projects.ViewProjectAssign',['user_id'=>Crypt::encrypt($userSession['user']['user_id']),'role_id'=>Crypt::encrypt($userSession['user']['role_id'])]) }}"><span data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Notification Archives" class="float-end cursor-pointer">
                            <img src="{{ asset('images/icons/zip-1.png') }}" height="20" width="20" class="me-2" />
                        </span></a>
                        
                    </div>
                    @php
                    // echo "<pre>";print_r($proj_ass_notification);echo "</pre>";
                    $cnt = count($proj_ass_notification);
                    $grouped_notifications = $proj_ass_notification->groupBy('project_name');
                    @endphp
                    <div class="notify-data">
                        @if($cnt === 0)
                        <div class="loader-container" style="display: none;">
                            <div class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'loaderDiv_user_no_data' : 'loaderDiv_no_data' }}">
                                <img src="{{ asset('assets/img/div-gif.gif') }}">
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group fs-12">
                                <li class="list-group-item justify-content-between align-items-center text-secondary text-center border-none">No Notifications.</li>
                            </ul>
                        </div>
                        @else
                        <div class="loader-container" style="display: none;">
                            <div class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'loaderDiv_user' : 'loaderDiv' }}">
                                <img src="{{ asset('assets/img/div-gif.gif') }}">
                            </div>
                        </div>
                        <div class="card-body p-0">
                            @php
                            $notificationIndex = 0;
                            $isHidden = false;
                            @endphp
                            <!-- Visible Section -->
                            <ul class="list-group fs-12 notification-list">
                                @foreach($grouped_notifications as $project_name => $notifications)
                                @foreach($notifications as $index => $notification)
                                @php
                                $notificationIndex++;
                                // Check if we need to switch to hidden content
                                if ($notificationIndex > 4 && !$isHidden) {
                                echo '</ul>'; // Close the visible section
                            $isHidden = true;
                            echo '<ul class="list-group fs-12 notification-list hidden-notification list-style-none">'; // Start the hidden section
                                }
                                @endphp
                                @if($index === 0)
                                <div class="p-2 light-blue-bg">
                                    <span class="mx-2 fs-13 text-blue">{{ $project_name }}</span>
                                    <span class="badge add_btn fs-10 float-end">{{ count($notifications) }}</span>
                                </div>
                                @endif
                                <li class="list-group-item border-right-radius border-right-radius {{ $isHidden ? 'hidden-notification' : '' }} justify-content-between align-items-center dash-card-radius text-secondary {{ ($role == 'Developer' || $role == 'developer' || $role == 'Tester' || $role == 'tester') ? 'pb-0' : '' }}">

                                    <div>
                                        @if($role == 'Administrator' || $role == 'administrator' || $role == 'Admin' || $role == 'admin')
                                        <div class="">Assigned to : {{ $notification->name }}
                                            @if($notification->role_name == 'Tester')
                                            <span class="text-blue font-600">({{ $notification->role_name }})</span>
                                            @else
                                            <span class="teal-green font-600">({{ $notification->role_name }})</span>
                                            @endif
                                        </div>
                                        @endif
                                        <span class="">Assigned by : {{ $notification->creator->name }}</span>
                                    </div>
                                    <div class="badge skyblue-badge rounded-pill float-end font-500 fs-10">
                                        {{ $notification->module_name }}
                                    </div>
                                    <span class="float-end">Module:  </span>
                                    <div>
                                        <i class="fa fa-calendar text-warning me-1"> : </i>
                                        {{ \Carbon\Carbon::parse($notification->created_on)->format('d-m-Y') }}
                                    </div>
                                    <div>
                                        <i class="fa fa-clock text-secondary me-1"> : </i>
                                        {{ \Carbon\Carbon::parse($notification->created_on)->format('h:i A') }}
                                    </div>
                                    @if($role == 'Developer' || $role == 'developer' || $role == 'Tester' || $role == 'tester')
                                    <div class="float-end teal-green p-1 text-white bg-dark top-radius cursor-pointer mark_as_seen_{{ $notification->project_assignment_id }}"><a onclick="markAsReadNotification({{ $notification->project_assignment_id }})"><span class="p-1">Mark as seen<i class="fa fa-eye ms-2 fs-12"></i></span></a></div>

                                    <div class="float-end teal-green p-1 text-white bg-dark top-radius cursor-default marked_seen_{{ $notification->project_assignment_id }} seen_dev_test">
                                        <span class="p-1">Marked seen
                                            <div class="double-tick float-end">
                                                <i class="fas fa-check green-tick"></i>
                                                <i class="fas fa-check green-tick"></i>
                                            </div>
                                        </span>
                                    </div>

                                    @else
                                    @if($notification->notification_seen_on!=NULL)
                                    <div class="float-start teal-green p-1 text-white bg-dark top-radius cursor-pointer"><span class="p-1">Seen at : {{ \Carbon\Carbon::parse($notification->notification_seen_on)->format('d-m-Y h:i A') }}</span>
                                        <div class="float-end">
                                            <div class="double-tick">
                                                <i class="fas fa-check"></i>
                                                <i class="fas fa-check"></i>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @endif
                                </li>

                                @endforeach
                                @endforeach
                            </ul>
                            <!-- Hidden Section -->
                            @if($notificationIndex > 4)
                            <div class="view-all-notifications text-center p-2">
                                <a href="#" class="text-dark fs-12 toggle-notifications">
                                    View all notifications
                                    <i class="fa fa-chevron-down animated-arrow"></i>
                                </a>
                            </div>
                            @endif
                        </div> <!-- card-body -->
                        @endif
                    </div>
                </div>
            </div><!-- col-md-5 -->

            
            <div class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'col-7 col-sm-7' : 'col-7 col-sm-7' }}">
                <div class="card mb-4 white-bg border-none {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }} {{ !empty($getNotResolvedDefects) ? (count($getNotResolvedDefects) > 0) ? 'h-96p':'h-14p' : '' }} ">
                    <div class="card-header dark-header text-white fs-14 sticky_dark_header">
                        <img src="{{ asset('images/icons/nr-2.png') }}" height="20" width="20" class="me-2" />Not Resolved Defect(s) 
                        <span class="badge bg-secondary fs-11 mt-3p ml-62p tot_nr_defs">{{ !empty($getNotResolvedDefects) ? (count($getNotResolvedDefects)) : 0 }}</span>
                        <span class="badge text-white radius-4 float-end  font-500 mt-3p cursor-pointer" onclick="defect_showNotificationDetails()" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Reload"><i class="fa fa-refresh"></i></span>
                    </div>
                    @php
                    if(!empty($getNotResolvedDefects)){
                        $nr_def_cnt = count($getNotResolvedDefects);
                        $grouped_defectCode = $getNotResolvedDefects->groupBy('defect_Code');
                    }else{
                        $nr_def_cnt = 0;
                        $grouped_defectCode='';
                    }
		                
                    //$grouped_defectCode = $getNotResolvedDefects->groupBy('defect_Code');
                    @endphp
                    <div class="nr-def-data">
                        @if($nr_def_cnt === 0)
                            <div class="defect-loader-container" style="display: none;">
                                <div class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'loaderDiv_defects_user_data' : 'loaderDiv_defects_no_data' }}">
                                    <img src="{{ asset('assets/img/div-gif.gif') }}">
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group fs-12">
                                    <li class="list-group-item justify-content-between align-items-center text-secondary text-center border-none">No Data Found.</li>
                                </ul>
                            </div>
                        @else
                             <div class="defect-loader-container" style="display: none;">
                                <div class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'loaderDiv_user_def' : 'loaderDefectDiv' }}">
                                    <img src="{{ asset('assets/img/div-gif.gif') }}">
                                </div>
                            </div>   

                            <div class="card-body p-0">
                                @php
                                    //echo "<pre>";print_r($getNotResolvedDefects);echo "</pre>";
                                    //echo "<pre>";print_r($grouped_defectCode);echo "</pre>";
                                @endphp
                                <ul class="list-group fs-12 list-style-none">                                  
                                    @foreach($grouped_defectCode as $defect_Code => $defect_details)
                                        @php @$i=1; @endphp 
                                        @foreach($defect_details as $def_index => $def_detail)  
                                            @if($def_index === 0)
                                                <div class="px-2 py-2 light-blue-bg font-500">
                                                    <span class="mx-2 fs-13 text-blue">
                                                        <img src="{{ asset('images/icons/defect/dc-1.png') }}" class="me-1" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Code">
                                                        {{ $def_detail->defect_Code }}
                                                    </span>
                                                    @if($def_detail->repeation_time > 0)
                                                        <span class="mx-2 mt-1 fs-12 icon-wrapper position-relative float-end" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Repetition"><i class="icon icon-xs cil-loop text-secondary"></i> <span class="badge count_badge badge-sm bg-danger text-white">{{ $def_detail->repeation_time }}</span>
                                                        </span>
                                                    @endif                                                  
                                                </div>
                                                <div class="px-3 py-1 user_clr10_light">
                                                    <span class="text-secondary"><img src="{{ asset('images/icons/defect/tl-1.png') }}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Title"> : <span class="fs-11 font-500"><span class="fs-12 font-500">{{ $def_detail->defect_title }}</span></span>
                                                </div>
                                            @endif                 
                                            <li class="list-group-item border-right-radius border-right-radius justify-content-between align-items-center dash-card-radius text-secondary dashed-border-bottom pb-0">
                                                <!--div class="mb-1">
                                                    <span class="text-secondary"><img src="{{ asset('images/icons/defect/dc-1.png') }}" class="me-1" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Code"> : <span class="badge radius-4 fs-10 font-500 tg-badge text-white">{{ $def_detail->defect_Code }}</span>
                                                        @if($def_detail->repeation_time > 0)
                                                            <span class="mx-2 fs-12 icon-wrapper" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Repetition"><i class="icon icon-xs cil-loop"></i> <span class="badge count_badge badge-sm bg-danger text-white">{{ $def_detail->repeation_time }}</span>
                                                            </span>
                                                        @endif
                                                    </span>
                                                </div-->
                                                
                                                <span class="text-secondary me-1">{{ $i }}.</span>
                                                <div class="badge skyblue-badge rounded-pill float-end font-500 fs-10">
                                                    @if($i === (int)$def_detail->repeation_time)
                                                        {{ \Carbon\Carbon::parse($def_detail->resolve_by_dt)->format('d-m-Y') }}  
                                                    @else
                                                         {{ \Carbon\Carbon::parse($def_detail->old_resolve_by_dt)->format('d-m-Y') }}  
                                                    @endif                                                 
                                                </div>
                                                <span class="float-end">Resolve By Date:  </span>
                                                
                                                <!--div class="mb-1">                                            
                                                    <span class="text-secondary"><img src="{{ asset('images/icons/defect/tl-1.png') }}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Title"> : <span class="fs-11 font-500"><span class="fs-11 font-500">{{ $def_detail->defect_title }}</span></span>
                                                </div-->                                            
                                                <span class="mb-1">                                            
                                                    <span class="text-secondary"><img src="{{ asset('images/icons/defect/ed-1.png') }}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Old Resolve By Date"> : <span class="fs-11 font-500 me-2">{{ $def_detail->old_resolve_by_dt ? \Carbon\Carbon::parse($def_detail->old_resolve_by_dt)->format('d-m-Y') : 'NO DATE' }}</span></span>

                                                    <span class="text-secondary"><img src="{{ asset('images/icons/defect/ed-2.png') }}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Old Resolved Date"> : <span class="fs-11 font-500 me-2">{{ $def_detail->old_defect_resolved_dt ? \Carbon\Carbon::parse($def_detail->old_defect_resolved_dt)->format('d-m-Y') : 'NO DATE' }}</span></span>

                                                    <span class="text-secondary"><img src="{{ asset('images/icons/defect/as-1.png') }}" height="18" width="18" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Reassigned By"> : <span class="fs-11 font-500">{{ $def_detail->mark_as_unresolved_by ? $def_detail->mark_as_unresolved_by : '-' }}</span></span>
                                                </span>
                                                <!--div class="mb-1">                                            
                                                    <span class="text-secondary"><img src="{{ asset('images/icons/defect/ed-1.png') }}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Old Resolved Date"> : <span class="fs-11 font-500">{{ \Carbon\Carbon::parse($def_detail->old_defect_resolved_dt)->format('d-m-Y') }}</span></span>
                                                </div-->
                                                <!--div class="mb-1">                                            
                                                    <span class="text-secondary"><img src="{{ asset('images/icons/defect/as-1.png') }}" height="18" width="18" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Reassigned By"> : <span class="fs-11 font-500">{{ $def_detail->mark_as_unresolved_by }}</span></span>
                                                </div-->
                                                <div class="">                                            
                                                    <span class="text-secondary mx-3"><img src="{{ asset('images/icons/defect/rm-1.png') }}" height="20" width="20" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Remark"> : <span class="fs-11 font-500">{{   $def_detail->log_reason ? $def_detail->log_reason : 'NO REMARK' }}</span></span>
                                                </div>
                                                {{-- $i ."===".(int)$def_detail->repeation_time --}}
                                                @if($i === (int)$def_detail->repeation_time)
                                                    {{-- "Rendering select for defect_id: " . $def_detail->defect_id --}}
                                                    <div class="mb-1 mx-3">
                                                        <span class="text-secondary text-uppercase fs-10"> Update Status : </span>
                                                        <select class="form-select-sm fs-10 px-1" id="def_st" onchange="updateDefectStatus(this.value,{{ $def_detail->defect_id }})">
                                                            <option value="">-- SELECT --</option>
                                                            @foreach($getInprocandResolvedStatus as $def_st)                    
                                                                <option value="{{ $def_st->defect_status_id }}">           
                                                                {{ $def_st->defect_status }}                                  
                                                                </option>                    
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                @endif
                                            </li>
                                            @php @$i++; @endphp
                                        @endforeach                                           
                                    @endforeach                                
                                </ul>
                            </div>
                        @endif
                    </div><!-- nr-def-data -->
                </div>
            </div><!-- col-md-7 -->

            @endif

            @if ($role == 'Tester' || $role == 'tester' || $role == 'TESTER')                
                <div class="col-4 col-sm-4 mb-2">
                    <div class="card box-shadow">            
                        <div class="card-header dark-header text-white fs-13"><span class="mt-1">Expired Expected Execution Date</span><span class="badge lavendar_td rounded-pill radius-4 float-end fs-10 mt-1 text-dark" style="padding: 1% 2% 1% 2%;">{{ $totalExpiredTestcases }}</span></div>
                        <ul class="list-group fs-12">
                            @foreach($getExpiredExecutionDate as $expDate)
                            @php
                                $priority_badge = match ($expDate->tcase_priority) {
                                    'High' => 'red-badge',
                                    'Medium' => 'orange-badge',
                                    'Low' => 'green-badge',
                                };
                            @endphp
                            <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary">
                                <span>
                                <span><a class="dotted-underline testcase-model cursor-pointer" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Change Date" data-id="{{ $expDate->test_case_id }}" data-date="{{ $expDate->expected_execution_date }}">{{ $expDate->testcase_number }}</a></span>
                                <span class="ms-1 badge bg-teal-green rounded-pill radius-4 fs-9">
                                    {{ \Carbon\Carbon::parse($expDate->expected_execution_date)->format('d-m-Y') }}
                                </span>                      
                                <!--br/-->
                                <!--span class="fs-12">
                                    <a class="dotted-underline" href="{{ route('testcase.changeDate', ['test_case_id' => $expDate->test_case_id, 'expected_execution_date' => $expDate->expected_execution_date]) }}">Change Date</a>
                                </span-->
                                </span>                    
                                <div class="badge {{ $priority_badge }} float-end font-500 fs-10">
                                {{ $expDate->tcase_priority }}
                                </div>
                                <span class="float-end">Priority:  </span></li>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>             
            @endif
        </div><!-- row -->       
        
        
        @if($role === 'Project Manager' || $role === 'project manager' || $role === 'PROJECT MANAGER' || $role === 'Project manager' || $role === 'project Manager')
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-2 box-shadow {{ (count($pm_defects)!==0) ? 'scroll-card' : '' }}">
                    <div class="card-header bg-dark text-white sticky_dark_header">
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="col-sm-4 fs-14 text-white">Review Awaiting Defect(s)</span> : <span class="badge badge-sm tg-badge fs-10">{{ $totalDefects }}</span>
                                <span class="col-sm-6"></span>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-end">
                                    <i class="fa fa-user-times mx-2 text-danger"></i> - <span class="fs-12 text-white">No Developer Assignment Required</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="list-group fs-12">
                        @if(count($pm_defects)==0)
                            <li class="list-group-item justify-content-between align-items-center dash-card-radius text-danger text-center">No Defect(s) to review.</li>
                        @else                                        
                            @foreach($pm_defects as $defect)
                                <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary">
                                    <div class="row">
                                        <div class="col-sm-3 dashed-border-right">
                                            <a href="{{ route('defect.viewDefect', ['defect_id' => Crypt::encrypt($defect->defect_id), 'execution_id' => Crypt::encrypt($defect->execution_id)]) }}" data-coreui-toggle="tooltip"  data-coreui-placement="top"  data-coreui-original-title="{{ ($defect->reviewed==1) ? 'View Defect' : 'Click to review' }}" target="_blank">
                                                <span class="dotted-underline">{{ $defect->defect_Code }}</span>
                                            </a>
                                            <span class="ms-2 text-dark">({{ $defect->type_name }})</span>
                                            <span class="float-end">
                                                @if($defect->reviewed!=0)
                                                    <!--span class="mx-2 fs-12 horn-red">Assign Developer</span-->
                                                    @if($defect->assigned_to!='' || $defect->assigned_to!=NULL || $defect->assigned_to!=null)
                                                        <i class="fa fa-users mx-2 ls-1 teal-green" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Developer(s) Assigned"></i>
                                                    @else
                                                        @if($defect->is_bug_issue=='Y')
                                                            <a class="btn badge-button btn-sm fs-10 font-500 mx-1 view-module-dev-label" data-id="{{ $defect->defect_id }}" data-execution="{{ $defect->execution_id }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Assign Developer(s)"><i class="fa fa-plus"></i> Developer(s)</a>
                                                        @else
                                                            <i class="fa fa-user-times mx-2 text-danger" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="No Assignment Required"></i>
                                                        @endif
                                                    @endif
                                                        
                                                    

                                                        <span class="double-tick" data-coreui-toggle="tooltip"    data-coreui-placement="top"    data-coreui-html="true" data-coreui-original-title="Reviewed by {{ $defect->reviewer_name }}">
                                                            <i class="fas fa-check green-tick"></i>
                                                            <i class="fas fa-check green-tick"></i> 
                                                        </span>
                                                    </span>
                                                @else
                                                    <span ><div class="double-tick" data-coreui-toggle="tooltip"    data-coreui-placement="top"    data-coreui-html="true" data-coreui-original-title="Review Pending">
                                                        <i class="fas fa-check grey-tick"></i>
                                                        <i class="fas fa-check grey-tick"></i> 
                                                    </div></span>
                                                @endif
                                            </span>
                                        </div>                                               <div class="col-sm-2 dashed-border-right">
                                            @php
                                                $severity_badge = match ($defect->severity_name) {
                                                    'High' => 'red-badge',
                                                    'Medium' => 'orange-badge',
                                                    'Low' => 'green-badge',
                                                };
                                            @endphp
                                            <span class="text-secondary text-secondary ">
                                                Severity : 
                                                <span class="badge {{ $severity_badge }} radius-4 fs-11 font-500">
                                                    {{ $defect->severity_name }}
                                                </span>
                                            </span>
                                        </div> 
                                        <div class="col-sm-2 dashed-border-right">
                                            <span class="text-secondary text-secondary ">
                                                Priority : 
                                                @php
                                                    $badge_priority = $defect->priority_name === 'Critical' ? 'green-outline-badge' : 'blue-outline-badge';
                                                @endphp
                                                <span class="badge {{ $badge_priority }} radius-4 fs-11 font-500">
                                                    {{ $defect->priority_name }}
                                                </span>
                                            </span>
                                        </div>

                                        <div class="col-sm-2 dashed-border-right">
                                            <span class="text-secondary text-secondary ">
                                                Status :
                                                <span class="fs-11 font-500 text-dark">
                                                    {{ $defect->status_name }}
                                                </span>
                                            </span>
                                        </div>

                                        <div class="col-sm-3 text-secondary">
                                            <div class="small text-body-secondary fs-11">
                                                <i class="fa fa-clock"></i>
                                                @if(!empty($defect->created_on))
                                                    <span class="ms-1">{{ \Carbon\Carbon::parse($defect->created_on)->format('d-m-Y H:i:s') }} | By : {{ $defect->creator_name }}</span>
                                                @else
                                                    -
                                                @endif
                                            </div> 
                                        </div>

                                        <div class="col-sm-2">

                                        </div>

                                    </div>
                            @endforeach
                        @endif
                    </ul>

                </div><!-- card mb-4 -->
            </div>       
                
                
        </div> <!-- row -->


        <div class="row">
            <!--div class="col-4 col-sm-4 mb-2">
                <div class="card box-shadow">
                    <div class="card-header dark-header text-white fs-13">
                        <span class="mt-1">Expired Expected Execution Date</span>
                        <span class="badge lavendar_td rounded-pill radius-4 float-end fs-10 mt-1 text-dark" style="padding: 1% 2% 1% 2%;"></span>
                    </div>

                    <ul class="list-group fs-12">
                        @php
                            $groupedData = [];
                            foreach ($getExpiredExecutionDate as $item) {                                
                                $testcaseNumber = $item->testcase_number;
                                if (!isset($groupedData[$testcaseNumber])) {
                                    $groupedData[$testcaseNumber] = [
                                        'test_case_id' => $item->test_case_id,
                                        'expected_execution_date' => $item->expected_execution_date,
                                        'tcase_priority' => $item->tcase_priority,
                                        'names' => []
                                    ];
                                }
                                $groupedData[$testcaseNumber]['names'][] = $item->name;
                            }
                        @endphp

                        @foreach ($groupedData as $testcaseNumber => $item)
                            @php
                                // Define badge class based on priority
                                $priority_badge = match ($item['tcase_priority']) {
                                    'High' => 'red-badge',
                                    'Medium' => 'orange-badge',
                                    'Low' => 'green-badge',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary">
                                <span>
                                    

                                    <a class="dotted-underline cursor-pointer">{{ $testcaseNumber }}</a>
                                </span>                               

                                <span class="ms-1 badge bg-teal-green rounded-pill radius-4 fs-9">
                                    {{ \Carbon\Carbon::parse($item['expected_execution_date'])->format('d-m-Y') }}
                                </span>

                                

                                <div class="badge {{ $priority_badge }} float-end font-500 fs-10">
                                    {{ $item['tcase_priority'] }}
                                </div>
                                <span class="float-end">Priority:  </span></li>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div--><!-- col-4 col-sm-4 -->

            <div class="col-12 col-sm-12 mb-2">
                <div class="card box-shadow {{ (count($getResolvedDefects)!==0) ? 'scroll-card' : '' }}">
                    <div class="card-header dark-header text-white fs-13">
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="col-sm-4 fs-14 text-white">Resolved Bug(s) & Issue(s)</span>     
                                <span class="col-sm-6"></span>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-end">                             

                                    <div class="spinner-border spinner-border-sm defstatus-spinner def_spiner_status position-relative float-end lh-2 mt-1 mx-2" role="status" style="display: none;">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <span class="badge tg-badge text-white float-end radius-4 font-500 mt-2p cursor-pointer ms-2 p-1 fs-12" onclick="resolvedBugs()" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Reload"><i class="fa fa-refresh"></i></span>

                                    <span class="badge badge-sm tg-badge fs-12 text-white getResolvedDefects_cnt">{{ $getResolvedDefects->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div><!-- card-header dark-header -->
                    
                    
                    <ul class="list-group fs-12" id="res_defs_data">
                        @if(count($getResolvedDefects)==0)
                            <li class="list-group-item justify-content-between align-items-center dash-card-radius text-danger text-center">No Bug/Issue(s) Found.</li>
                        @else
                            @php
                                $i = 1; // Initialize $i outside the loop
                            @endphp
                            @foreach ($getResolvedDefects as $res_defs)
                            @php                                
                                $severity_badge = match ($res_defs->defect_severity) {
                                    'High' => 'red-badge',
                                    'Medium' => 'orange-badge',
                                    'Low' => 'green-badge',
                                };
                                $badge_priority = $res_defs->defect_priority === 'Critical' ? 'green-outline-badge' : 'blue-outline-badge';         
                            @endphp
                            
                                <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary">
                                    <div class="row">
                                        <div class="col-1 col-sm-1">
                                            @if(in_array(strtolower($res_defs->defect_type), ['bug']))
                                                <i class="fa fa-bug me-1 text-danger fs-12" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $res_defs->defect_type }}"></i>
                                            @else
                                                <i class="fa fa-bookmark me-1 text-success fs-12" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $res_defs->defect_type }}"></i>
                                            @endif
                                            <!--span class="text-info">{{ $res_defs->defect_Code }}</span-->

                                            <a href="{{ route('defect.viewDefect', ['defect_id' => Crypt::encrypt($res_defs->defect_id), 'execution_id' => Crypt::encrypt($res_defs->execution_id)]) }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Defect" target="_blank">
                                                <span class="dotted-underline text-info">{{ $res_defs->defect_Code }}</span>
                                            </a>

                                        </div>

                                        <div class="col-5 col-sm-5">
                                            <span class="text-dark"><span class="me-1">{{ $res_defs->defect_title }}</span><span class="badge {{ $severity_badge }} radius-4 fs-11 font-500"> {{ $res_defs->defect_severity }}</span></span>
                                        </div>

                                        <div class="col-1 col-sm-1">
                                            <span class="badge {{ $badge_priority }} radius-4 fs-11 font-500">{{ $res_defs->defect_priority }}</span>
                                        </div>


                                        <div class="col-2 col-sm-2 text-center">
                                            <!--span class="text-success text-uppercase fs-11 font-600">{{ $res_defs->defect_status }}</span>
                                            <br/-->
                                            <div class="spinner-border spinner-border-sm defstatus-spinner_{{ $i }} def_spin" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div> 
                                            <select class="form-select-sm fs-10 ps-0" id="def_st" onchange="updateDefectStatus_pm(this.value,{{ $res_defs->defect_id }},{{ $i }},'{{ $res_defs->defect_Code }}','{{ $res_defs->defect_title }}','{{ $res_defs->defect_severity }}','{{ $res_defs->defect_priority }}','{{ $res_defs->def_resolved_by }}')">
                                                <option selected="">Change Status</option>
                                                @foreach($def_sta_without_closing as $def_st)          
                                                    <option value="{{ $def_st->defect_status_id }}">          
                                                        {{ $def_st->defect_status }}                          
                                                    </option>                                                
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-3 col-sm-3 text-start">
                                            <span class=""><span class="text-dark font-600">Resolved By : </span>{{ $res_defs->def_resolved_by }}</span>
                                        </div>
                                    </div>                                
                                </li>
                            @php
                                $i++;
                            @endphp
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>

        </div><!-- row -->

        @endif
    </div>
</div>

<div class="modal fade" id="viewExpiredTcaseModal" tabindex="-1" aria-labelledby="viewExpiredTcaseLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content position-relative">
            <!-- Loader Overlay -->
            <div class="loader-overlay display-none" id="modalLoader">
                <div class="loader-content">
                    <span class="spinner-border load-border spinner-border-sm text-dark" role="status" aria-hidden="true"></span>
                    <span class="ms-2 text-dark fs-12">Loading data...</span>
                </div>
            </div>
            <!-- Loader Overlay ends -->
            <div class="modal-header bg-secondary text-white p-2">
                <h5 class="modal-title fs-14" id="viewExpiredTcaseLabel">Change Expected Execution Date</h5>
                <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('testcase.changeExpExecutionDate') }}" id="changeTestCaseExeDateForm">
            @csrf
              <div class="modal-body">          
                <div class="exp_date_data"></div>                          
              </div>
              <div class="modal-footer"> 
                  <div id="loader" class="spinner_loader display-none text-start">
                    <span class="spinner float-start col-3"></span>
                    <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                  </div>
                  <button class="btn btn-dark text-white fs-14 savebtn" type="submit" name="save" value="Save">Save</button> 
                  <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
              </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="viewAssignedDevelopersModal" tabindex="-1" aria-labelledby="viewProjDevelopersLabel" aria-hidden="true">
    <div class="modal-dialog ">
        <form method="POST" action="{{ route('defect.assignDefectToDev') }}" id="assignDefDevsForm">
        @csrf            
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white p-2">
                    <h5 class="modal-title fs-14 ms-1" id="viewProjDevelopersLabel">Defect Assignment : View Developer(s)</h5>
                    <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row">
                        <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Project : </label>
                        <label class="col-sm-9 col-form-label fs-14 text-secondary view_ass_dev_projname"></label>
                    </div> 
                    <div class="row">
                        <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Module : </label>
                        <label class="col-sm-9 col-form-label fs-14 text-secondary view_ass_dev_modulename"></label>
                    </div>
                    <hr/>          
                    <div id="modal_loader_dev" class="model_loader my-2" style="display: none;"></div>          
                    <div class="mb-3 row developers_list" style="display: none;">
                        
                        <div class="col-sm-10">
                            <div class="succ-alert" style="display: none;">
                                <div id="success-message" class="alert alert-pad alert-success alert-dismissible fade show fs-12 mb-2 ms-sm-1" role="alert" >
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        </div>
                    </div> 

                    <div class="row">
                        <label class="col-sm-3 col-form-label fs-12 text-blue" for="">Resolve by date  <span class="text-danger fs-14">*</span></label>
                        <label class="col-sm-9 col-form-label fs-12 text-secondary">
                            <input type="date" class="form-control fs-12" id="resolve_by_dt" name="resolve_by_dt">
                            <span class="ResolveByDtError text-danger fs-12" id="ResolveByDtError"></span>
                        </label>                        
                    </div>
                    
                </div>                
                <div class="modal-footer">
                    <div id="loader" class="spinner_loader display-none text-start">
                        <span class="spinner float-start col-3"></span>
                        <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                    </div>
                    <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
                    <button class="btn btn-sm btn-dark savebtn" type="submit" >Save</button>
                </div>            
            </div>
        </form>
    </div>
</div>




<div class="modal fade" id="viewModalNotResolvedDefect" tabindex="-1" aria-labelledby="viewNotResolvedDefectLabel" aria-hidden="true">
    <div class="modal-dialog ">
        <form method="POST" action="{{ route('defect.notResolvedDefect') }}" id="NotresolvedDefectForm">
        @csrf 
             <div class="modal-content">
                <div class="modal-header bg-secondary text-white p-2">
                    <h5 class="modal-title fs-14 ms-1" id="viewProjDevelopersLabel">Not Resolved Defect</h5>
                    <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="hidd_defect_id" id="hidd_defect_id" />
                    <input type="hidden" name="hidd_current_status" id="hidd_current_status" />
                    <div class="row">
                        <label class="col-sm-4 col-form-label fs-12 text-blue" for="">Defect Code : </label>
                        <label class="col-sm-8 view_def_code"></label>
                    </div> 
                    <div class="row">
                        <label class="col-sm-4 col-form-label fs-12 text-blue" for="">Defect Title : </label>
                        <label class="col-sm-8 view_def_title"></label>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label fs-12 text-blue" for="">Defect Severity : </label>
                        <label class="col-sm-8 view_def_severity"></label>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label fs-12 text-blue" for="">Defect Priority : </label>
                        <label class="col-sm-8 view_def_priority"></label>
                    </div>
                    <div class="row">
                        <label class="col-sm-4 col-form-label fs-12 text-blue" for="">Defect Resolved By : </label>
                        <label class="col-sm-8 view_def_res_by"></label>
                    </div>
                    <hr/> 
                    <div class="row">
                        <label class="col-sm-4 col-form-label fs-12 text-blue" for="">Resolve by date  <span class="text-danger fs-14">*</span></label>
                        <span class="col-sm-8">
                            <input type="date" class="form-control fs-12" id="defect_resolve_by_date" name="defect_resolve_by_date" />
                            <span class="DefResolveByDtError text-danger fs-12" id="DefResolveByDtError"></span>
                        </span>                        
                    </div>

                    <div class="row">
                        <label class="col-sm-4 col-form-label fs-12 text-blue" for="">Reason  <span class="text-danger fs-14">*</span></label>
                        <label class="col-sm-8">
                            <textarea class="form-control fs-14" name="defect_not_resolved_reason" id="defect_not_resolved_reason" rows="6"></textarea>
                            <span class="DefReasonError text-danger fs-12" id="DefReasonError"></span>
                        </label>                        
                    </div>
                </div>
                <div class="modal-footer">
                    <div id="loader" class="spinner_loader display-none text-start">
                        <span class="spinner float-start col-3"></span>
                        <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                    </div>
                    <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
                    <button class="btn btn-sm btn-dark savebtn" type="submit" >Save</button>
                </div>  
             </div><!-- modal-content -->                  
        </form>
    </div>
</div>
@endsection