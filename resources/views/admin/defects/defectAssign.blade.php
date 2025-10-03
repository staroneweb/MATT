@extends('admin.layouts.master')
@section('title', 'Defect Assignement')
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
            <li class="breadcrumb-item active"><span>Defect Assignment</span></li>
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
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Defect Management</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Defect Assignment</span></li>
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
                    <div class="card-body">  {{--  dd($defects) --}}
                        <div class="row">          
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
                        </div>          
                                
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card mb-4">
                                    <div class="card-header bg-dark text-white">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <span class="col-sm-4 fs-14 teal-green">Review Awaiting Defect(s)</span>
                                                <span class="col-sm-6"></span>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-end">
                                                    <i class="fa fa-user-times mx-2 text-warning"></i> - <span class="fs-12 text-info">No Developer Assignment Required</span>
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
                                                            <a href="{{ route('defect.viewDefect', ['defect_id' => $defect->defect_id, 'execution_id' => $defect->execution_id]) }}" data-coreui-toggle="tooltip"  data-coreui-placement="top"  data-coreui-original-title="{{ ($defect->reviewed==1) ? 'View Defect' : 'Click to review' }}">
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
                                                                            <i class="fa fa-user-times mx-1 text-warning" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="No Assignment Required"></i>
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
                        </div>
                                
                                
                    </div><!-- card-body -->
                </div><!-- card mb-4 white-bg -->                
            </div><!-- col-md-12 -->
        </div><!-- row -->
    </div><!-- container-flauid px-5 mx-3 / container-lg px-3 -->
</div><!-- body flex-grow-1 -->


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
                    <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
                    <button class="btn btn-sm btn-dark savebtn" type="submit" name="save" value="save">Save</button>
                </div>            
            </div>
        </form>
    </div>
</div>
@endsection