@extends('admin.layouts.master')
@section('title', 'MATT | Board')
@section('content')
@if (($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') && ($role !== 'Developer' && $role !== 'developer' && $role !== 'DEVELOPER'))
@include('user_views.usermenu')
@endif
</header>
<div class="body flex-grow-1">
  @if ($role !== 'Developer' && $role !== 'developer' && $role !== 'DEVELOPER')  
    <div class="container-flauid px-5 mx-3">
      <div class="row">
        <div class="col-md-12">
          <div class="card mb-2 user_breadcrumbs">                
            <div class="card-body pb-2 pt-2 px-3">   
                <div class="row">
                  <nav aria-label="breadcrumb">
                      <ol class="breadcrumb my-0 fs-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-dark">Home</a></li>
                          <li class="breadcrumb-item active"><a href="#" class="text-decoration-none text-blue">Board</a></li>
                      </ol>
                  </nav>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif

  

    <div class="{{ ($role === 'Developer' || $role === 'developer' || $role === 'DEVELOPER') ? 'container-flauid mx-3' : 'container-flauid px-5 mx-3' }}">
        @if($role === 'Project Manager' || $role === 'project manager' || $role === 'PROJECT MANAGER' || $role === 'Project manager' || $role === 'project Manager')
        <div class="card mb-2">
            <div class="card-body box-shadow radius-4">
                <div class="row">
                    <div class="col-sm-3 col-3"></div>
                    <div class="col-sm-6 col-6">
                        <div class="text-center">
                            <div class="row row-cols-lg-auto align-items-center justify-content-center">
                                <i class="fa fa-calendar px-0 text-blue"></i>
                                <div class="col-12">                                    
                                    <label class="visually-hidden" for="resolve_from_date">From</label>
                                        <div class="input-group">
                                            <div class="input-group-text fs-12 bg-gradiant text-white">From</div>
                                            <input type="date" class="form-control fs-13" id="resolve_from_date" name="resolve_from_date" placeholder="From" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') }}"/>
                                        </div>
                                </div>

                                <i class="fa fa-calendar px-0 text-blue"></i>
                                <div class="col-12">
                                    <label class="visually-hidden" for="resolve_to_date">To</label>
                                    <div class="input-group">
                                        <div class="input-group-text fs-12 bg-gradiant text-white">To</div>
                                        <input type="date" class="form-control fs-13" id="resolve_to_date" name="resolve_to_date" placeholder="To" value="{{ \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') }}"/>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-sm bg-gradiant text-white fs-12" type="submit" onclick="getProjMgrDefectData()">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3 col-3">
                        <span class="card tg-badge box-shadow col-2 py-1 float-start mx-1 card_icon box-border float-end">
                            <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Excel Export" class="cursor-pointer text-center" onclick="download_pm_defects()">
                                <!--img src="/images/icons/card.gif" height="30" width="30"-->
                                <i class="fa fa-file-excel text-white"></i>
                            </a>                            
                        </span>
                        <div class="spinner-border spinner-border-sm mt-2 export_spinner" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
        @endif        

        <div class="row mb-2" id="pm_defects_data">    
                @php
                    $today = \Carbon\Carbon::now()->format('d-m-Y');
                    //echo "<pre>";print_r($defectsNotOpen);echo "</pre>";
                @endphp
                
                @foreach ($defectsNotOpen as $no_defect)
                @php
                    $strikethrough = '';
                    $red_bg = '';
                    $resolveDate = \Carbon\Carbon::parse($no_defect->resolve_by_dt)->startOfDay(); // Keep as Carbon instance
                    $formattedResolveDate = $resolveDate->format('d-m-Y'); // Formatted for display
                    if ($resolveDate->lessThan($today)) {
                        $red_bg = 'light-danger';
                    } 
                    if($close_id == $no_defect->defect_status) {
                        $strikethrough='linethrough';
                        $red_bg = '';
                    }
                    $severity_badge = match ($no_defect->def_sev) {
                      'High' => 'red-badge',
                      'Medium' => 'orange-badge',
                      'Low' => 'green-badge',
                    };
                    $badge_priority = $no_defect->priority_name === 'Critical' ? 'green-outline-badge' : 'blue-outline-badge';      
                    
                    $badge_status = match ($no_defect->def_sta) {
                      'Open' => 'bg-primary',
                      'In Progress' => 'bg-secondary',
                      'Resolved' => 'bg-info',
                      'Closed' => 'green-badge',
                    };
                    
                @endphp
                <div class="col-sm-3 col-3 mb-2">
                    <div class="card {{ $red_bg }} {{ $strikethrough }}" >
                        <!--img class="card-img-top" src="assets/img/full.jpg" alt=""-->
                        <div class="card-body box-shadow {{ $red_bg }} radius-5">
                            <h6 class="card-title">
                                @if(in_array(strtolower($no_defect->def_type), ['bug']))
                                    <i class="fa fa-bug me-2 text-danger fs-13" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $no_defect->def_type }}"></i>
                                @else
                                    <i class="fa fa-bookmark me-2 text-success fs-13" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $no_defect->def_type }}"></i>
                                @endif
                                <span class="col-1 col-sm-1 text-left fs-12 text-info">{{ $no_defect->defect_Code }}</span>

                                @if($no_defect->resolve_by_dt!=='' && $no_defect->resolve_by_dt!==NULL && $no_defect->resolve_by_dt!==null)
                                    <span class="fs-12 float-end teal-green font-600 {{ $strikethrough }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Resolve By Date"><i class="fa fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($no_defect->resolve_by_dt)->format('d-m-Y') }}</span>
                                @endif
                            </h6>
                            <p class="card-text fs-13 text-justify">{{ $no_defect->defect_desc }}</p>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item {{ $red_bg }}">
                                <span class="fs-12 text-secondary">Severity : </span>
                                <span class="badge {{ $severity_badge }} radius-4 fs-10 font-500 {{ $strikethrough }}">{{ $no_defect->def_sev }}</span>
                            </li>
                            <li class="list-group-item {{ $red_bg }}">
                                <span class="fs-12 text-secondary">Priority : </span>
                                <span class="badge {{ $badge_priority }} radius-4 fs-10 font-500 {{ $strikethrough }}">{{ $no_defect->def_pri }}</span>
                            </li>
                            <li class="list-group-item {{ $red_bg }}">
                                <span class="fs-12 text-secondary">Status : </span>
                                <span class="badge {{ $badge_status }} radius-4 fs-10 font-500 {{ $strikethrough }}">{{ $no_defect->def_sta }}</span>
                            </li>

                            <li class="list-group-item {{ $red_bg }}">
                                <span class="fs-12 text-secondary">Assignee : </span>
                                <span class="circle ms-1 float-end">
                                    <img class="avatar-img black-border round-img" src="{{ asset('images/'.$no_defect->user_photo) }}" />
                                </span>
                                <span class="text-end fs-12">{{ $no_defect->assigner_name }}</span>
                            </li>

                        </ul>
                        <div class="card-body">
                            <!--a class="card-link" href="#">Card link</a>
                            <a class="card-link" href="#">Another link</a-->
                            <div class="fs-12">
                                <span class="fs-12 text-secondary">Developer : </span>
                                <span class="">{{ $no_defect->developer_name }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach                
            </div>
    </div>      
</div><!-- body flex -->
@endsection