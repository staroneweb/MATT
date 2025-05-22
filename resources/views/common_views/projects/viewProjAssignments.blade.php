@extends('admin.layouts.master')
@section('title', 'Assignment Details')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb my-0 fs-14">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a>
        <li class="breadcrumb-item"><span>Project Management</span></li>
        <li class="breadcrumb-item"><a href="{{ route('projects.assignProject') }}">Project Assignment</a></li>
        <li class="breadcrumb-item active"><span>Assignment Details</span></li>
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
                                    <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}" class="text-decoration-none text-dark">Master Config</a></li>
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Project Management</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('projects.assignProject') }}">Project Assignment</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">View Assignment Details</span></li>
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
                    <div class="card-header bg-dark text-white">Project Assignment Details : {{ $getUserName->first()->name }} - <span class="teal-green ms-1">{{ "(".$getRoleName->first()->role_name.")" }}</span><span class="small ms-1"></span></div>
          
                    <div class="card-body">                        
                        <div class="row">        
                            <div class="col-lg-12">
                                <div class="accordion mb-2" id="accordionPanelsStayOpenExample">
                                    <div class="accordion-item border-none">
                                    @if($groupedProjects->isEmpty())
                                        <div class="text-danger text-center fs-12">No Data Available.</div>
                                    @else                                    
                                        @php
                                            $j=0                                                
                                        @endphp
                                        @foreach ($groupedProjects as $projectId => $assignments)
                                            <h2 class="accordion-header {{ ($j !== 0) ? 'mt-2' : '' }}">
                                                <button class="accordion-button collapsed p-1p fs-14 text-capitalize" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse{{ $projectId }}" aria-expanded="false" aria-controls="panelsStayOpen-collapse{{ $projectId }}"><!--i class="icon icon-md cil-pin rotate-270 text-danger me-2"></i-->
                                                <img src="{{ asset('images/icons/push-pin.png') }}" height="20" width="20" class="me-2"/>{{ $assignments->first()->project_name }}
                                                </button>
                                            </h2>

                                            <div id="panelsStayOpen-collapse{{ $projectId }}" class="accordion-collapse collapse box-shadow">
                                                <div class="accordion-body row"> 
                                                    @foreach ($assignments as $assignment)
                                                    <div class="col-xl-3">
                                                        <div class="card text-dark mb-2 fs-12">
                                                        <div class="card-header powderblue-header  position-relative"><i class="fa fa-paperclip paper-clip"></i> <span class="text-capitalize mx-2 text-blue font-600 float-start" >module : </span><span class="text-capitalize badge add_btn radius-4 fs-10 {{ ($assignment->notification_seen==0) ? 'float-end' : '' }}"> {{ $assignment->module_name }}</span>
                                                            @if($assignment->notification_seen==1)
                                                                <span ><div class="double-tick float-end" data-coreui-toggle="tooltip"    data-coreui-placement="top"    data-coreui-html="true" data-coreui-original-title="Seen by <br/>{{ $getRoleName->first()->role_name }} on {{ \Carbon\Carbon::parse($assignment->notification_seen_on)->format('d-m-Y H:i A') }}">
                                                                    <!--i class="fas fa-check green-tick"></i>
                                                                    <i class="fas fa-check green-tick"></i--> 
                                                                    <i class="fa fa-eye text-success"></i>
                                                                </div></span>
                                                            @endif
                                                        </div>
                                                        <div class="card-body">
                                                            <!--h5 class="card-title">Dark card title</h5-->
                                                            <div class="card-title text-uppercase">Assigned by {{ $assignment->created_by }}</div>
                                                            <div class="card-text">
                                                                <!--div>Assigned by {{ $assignment->created_by }}</div-->
                                                                <div><i class="fa fa-calendar-check me-2 text-muted" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Assignment Date"></i> : &nbsp; {{ \Carbon\Carbon::parse($assignment->cretated_dt_tm)->format('d-m-Y') }}</div>
                                                                <div><i class="fa fa-clock me-2 text-muted" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Assignment Time"></i> : &nbsp; {{ \Carbon\Carbon::parse($assignment->cretated_dt_tm)->format('H:i A') }}</div>
                                                                <!--p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p-->
                                                            </div>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                    
                                                </div>
                                            </div>
                                        @php
                                            $j++
                                        @endphp
                                        @endforeach
                                    @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>       
</div>
@endsection