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
            <li class="breadcrumb-item active"><span>Notifications</span></li>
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
                                    <li class="breadcrumb-item active"><span class="text-secondary">Notifications</span></li>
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
                <div class="card-header dark-header text-white fs-14"><img src="{{ asset('images/icons/bell-1.png') }}" height="20" width="20" class="me-2" />Project Assignment Notification(s) <span class="badge tg-badge text-white float-end radius-4 font-500 totalNotification">Total : {{ count($proj_ass_notification) }} </span></div>            
                    @php
                        // echo "<pre>";print_r($proj_ass_notification);echo "</pre>";
                        $cnt = count($proj_ass_notification);
                        $grouped_notifications = $proj_ass_notification->groupBy('project_name');
                    @endphp
{{--                    @if($cnt === 0)
                            <div class="card-body p-0">
                                <ul class="list-group fs-12">                                
                                    <li class="list-group-item justify-content-between align-items-center text-secondary text-center border-none">No Notifications.</li>
                                </ul>
                            </div>                    
                        @else
                            <div class="card-body p-0">
                                <ul class="list-group fs-12">
                                    @foreach($proj_ass_notification as $notification)
                                        <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary">
                                            <div>
                                                <span class="text-dark fs-13">{{ $notification->project_name }}</span><span class="ms-2 fs-10">[Assigned by : {{ $notification->created_by  }}]</span> 
                                                @if($role == 'Administrator' || $role == 'administrator' || $role == 'Admin' || $role == 'admin')
                                                    <br/>                                       
                                                    <div class="">Assigned to : {{ 
                                                        $notification->name }} 
                                                        @if($notification->role_name=='Tester')
                                                            <span class="text-blue font-600">({{ $notification->role_name }})</span>
                                                        @else
                                                            <span class="teal-green font-600">({{ $notification->role_name }})</span>
                                                        @endif
                                                    </div>
                                                @endif                                                
                                            </div>

                                            <div class="badge skyblue-badge rounded-pill float-end font-500 fs-10">
                                                {{ $notification->module_name }}
                                            </div>
                                            <span class="float-end">Module : &nbsp;</span>         

                                            <div>
                                                <i class="fa fa-calendar text-warning"> : </i> 
                                                {{ \Carbon\Carbon::parse($notification->created_on)->format('d-m-Y') }}
                                            </div>
                                            <div>
                                                <i class="fa fa-clock text-secondary"> : </i>
                                                {{ \Carbon\Carbon::parse($notification->created_on)->format('H:i A') }}
                                            </div>
                                        </li>                  
                                    @endforeach          
                                </ul>  
                            </div>    
                        @endif       
--}}       
                        <div class="notify-data">
                            @if($cnt === 0)
                                <div class="card-body p-0">
                                    <ul class="list-group fs-12">                                
                                        <li class="list-group-item justify-content-between align-items-center text-secondary text-center border-none">No Notifications.</li>
                                    </ul>
                                </div>                    
                            @else
                                <div class="card-body p-0">
                                    <ul class="list-group fs-12">   
                                        @foreach($grouped_notifications as $project_name => $notifications)
                                            <div class="p-2 light-blue-bg"><span class="mx-2 fs-13 text-blue">{{ $project_name }} </span><span class="badge add_btn fs-10 float-end">{{ count($notifications) }}</span></div>
                                            @foreach($notifications as $notification)
                                                <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary">
                                                    <div>
                                                        @if($role == 'Administrator' || $role == 'administrator' || $role == 'Admin' || $role == 'admin')                                        
                                                            <div class="">Assigned to : {{ 
                                                                $notification->name }} 
                                                                @if($notification->role_name=='Tester')
                                                                    <span class="text-blue font-600">({{ $notification->role_name }})</span>
                                                                @else
                                                                    <span class="teal-green font-600">({{ $notification->role_name }})</span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                        <span class="">Assigned by : {{ $notification->created_by  }}</span>                                               
                                                    </div>

                                                    <div class="badge skyblue-badge rounded-pill float-end font-500 fs-10">
                                                        {{ $notification->module_name }}
                                                    </div>
                                                    <span class="float-end">Module : &nbsp;</span>         

                                                    <div>
                                                        <i class="fa fa-calendar text-warning"> : </i> 
                                                        {{ \Carbon\Carbon::parse($notification->created_on)->format('d-m-Y') }}
                                                    </div>
                                                    
                                                    <div>
                                                        <i class="fa fa-clock text-secondary"> : </i>
                                                        {{ \Carbon\Carbon::parse($notification->created_on)->format('h:i A') }}
                                                    </div>
                                                </li>
                                            @endforeach
                                        @endforeach
                                    </ul>
                                </div>                        
                            @endif
                        </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection