@extends('admin.layouts.master')
@section('title', 'Notifications')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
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
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Home</a></li>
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
        <div class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'col-md-5' : 'col-md-5' }}">
            <div class="card mb-4 white-bg border-none {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }}">                
                <div class="card-header dark-header text-white fs-14"><img src="{{ asset('images/icons/bell-1.png') }}" height="20" width="20" class="me-2" />Project Assignment Notification(s) <!--span class="badge tg-badge text-white float-end radius-4 font-500 totalNotification mt-3p">Total : {{ count($proj_ass_notification) }} </span-->
                <span class="badge tg-badge text-white float-end radius-4 font-500 mt-3p cursor-pointer" onclick="showNotificationDetails()" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Reload"><i class="fa fa-refresh"></i></span>
                <span data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Notification Archives" class="float-end cursor-pointer"><img src="{{ asset('images/icons/zip-1.png') }}" height="20" width="20" class="me-2" /></span>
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
                                    <img src="{{ asset('assets/img/div-gif.gif') }}" >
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
                                    <img src="{{ asset('assets/img/div-gif.gif') }}" >
                                </div>
                            </div>
                            <div class="card-body p-0">
                                @php
                                    $notificationIndex = 0; 
                                    $isHidden = false; 
                                    $lastVisibleProject = null;
                                @endphp
                                <!-- Visible Section -->
                                <ul class="list-group fs-12 notification-list">   
                                    @foreach($grouped_notifications as $project_name => $notifications)
                                        @php
                                            $projectHeader = '<div class="p-2 light-blue-bg"><span class="mx-2 fs-13 text-blue">' . $project_name . '</span><span class="badge add_btn fs-10 float-end">' . count($notifications) . '</span></div>';
                                        @endphp                                            
                                        @foreach($notifications as $index => $notification)
                                            @php
                                                $notificationIndex++;
                                                // Check if we need to switch to hidden content
                                                if ($notificationIndex > 4 && !$isHidden) {
                                                    echo '</ul>'; // Close the visible section
                                                    $isHidden = true;
                                                    $lastVisibleProject = $project_name; // Track the last project in the visible section
                                                    echo '<ul class="list-group fs-12 notification-list hidden-notification">'; // Start the hidden section
                                                }
                                            @endphp
                                            @if(!$isHidden)
                                                @if($index === 0)
                                                    {!! $projectHeader !!}
                                                @endif
                                                <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary {{ ($role == 'Developer' || $role == 'developer' || $role == 'Tester' || $role == 'tester') ? 'pb-0' : '' }}">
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
                                            @endif
                                        @endforeach
                                    @endforeach
                                </ul>
                                <!-- Hidden Section -->
                                @if($isHidden)
                                    <ul class="list-group fs-12 notification-list hidden-notification">
                                        @php
                                            $currentIndex = 0; // To track the index across all notifications for the hidden section
                                        @endphp
                                        @foreach($grouped_notifications as $project_name => $notifications)
                                            @if($currentIndex + count($notifications) > 4) <!-- Only process projects that have notifications after the 4th -->
                                                @if($project_name === $lastVisibleProject)
                                                    <!-- For the last visible project, only show notifications after the 4th -->
                                                    @foreach($notifications as $index => $notification)
                                                        @php
                                                            $currentIndex++;
                                                        @endphp
                                                        @if($currentIndex > 4) <!-- Only render notifications after the 4th -->
                                                            <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary {{ ($role == 'Developer' || $role == 'developer' || $role == 'Tester' || $role == 'tester') ? 'pb-0' : '' }}">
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
                                                                    <div class="float-end teal-green p-1 text-white bg-dark top-radius cursor-pointer mark_as_seen"><a onclick="markAsReadNotification({{ $notification->project_assignment_id }})"><span class="p-1">Mark as seen<i class="fa fa-eye ms-2 fs-12"></i></span></a></div>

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
                                                                        <div class="float-start teal-green p-1 text-white bg-dark top-radius cursor-default"><span class="p-1">Seen at : {{ \Carbon\Carbon::parse($notification->notification_seen_on)->format('d-m-Y h:i A') }}</span>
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
                                                        @endif
                                                    @endforeach
                                                @else
                                                    <!-- For a new project, show the project header and all notifications -->
                                                    @php
                                                        $projectHeader = '<div class="p-2 light-blue-bg"><span class="mx-2 fs-13 text-blue">' . $project_name . '</span><span class="badge add_btn fs-10 float-end">' . count($notifications) . '</span></div>';
                                                    @endphp
                                                    {!! $projectHeader !!}
                                                    @foreach($notifications as $notification)
                                                        @php
                                                            $currentIndex++;
                                                        @endphp
                                                        <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary {{ ($role == 'Developer' || $role == 'developer' || $role == 'Tester' || $role == 'tester') ? 'pb-0' : '' }}">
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
                                                                <div class="float-end teal-green p-1 text-white bg-dark top-radius cursor-pointer mark_as_seen"><a onclick="markAsReadNotification({{ $notification->project_assignment_id }})"><span class="p-1">Mark as seen<i class="fa fa-eye ms-2 fs-12"></i></span></a></div>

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
                                                                    <div class="teal-green p-1 text-white bg-dark top-radius cursor-default w-55"><span class="p-1">Seen at : {{ \Carbon\Carbon::parse($notification->notification_seen_on)->format('d-m-Y h:i A') }}</span>
                                                                        <span class="float-end">
                                                                            <span class="double-tick">
                                                                                <i class="fas fa-check"></i>
                                                                                <i class="fas fa-check"></i> 
                                                                            </span>
                                                                        </span>
                                                                    </div>
                                                                @endif                      
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                @endif
                                            @else
                                                @php
                                                    $currentIndex += count($notifications); // Skip notifications that are already in the visible section
                                                @endphp
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                                @if($notificationIndex > 4)
                                    <div class="view-all-notifications text-center p-2">
                                        <a href="#" class="text-dark fs-12 toggle-notifications">
                                            View all notifications 
                                            <i class="fa fa-chevron-down animated-arrow"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>                        
                        @endif
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection