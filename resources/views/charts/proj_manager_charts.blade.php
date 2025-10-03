@extends('admin.layouts.master')
@section('title', 'MATT | Charts')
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
                          <li class="breadcrumb-item active"><a href="#" class="text-decoration-none text-blue">Charts</a></li>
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
    @if($role === 'Project Manager' || $role === 'project manager' || $role === 'PROJECT MANAGER' || $role === 'Project manager' || $role === 'project Manager')
        <div class="row">
            <div class="col-6 col-sm-6">
                <div class="accordion mb-2 box-shadow radius-4" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed p-2 fs-14 text-capitalize" type="button" data-coreui-toggle="collapse" data-coreui-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"><i class="fa fa-pie-chart ms-1 me-2"></i> Project Chart</button>
                        </h2>
                        <div class="accordion-collapse collapse" id="collapseOne" aria-labelledby="headingOne" data-coreui-parent="#accordionExample" >
                            <div class="accordion-body position-relative">
                                <div class="loader-container-chart-pm-rep" style="display: none;">
                                    <div class="spinner-border text-white" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-3 col-sm-3"></div>
                                    <div class="col-6 col-sm-6">
                                        <select class="form-select fs-13" name="chart_project" id="chart_project" onchange="getChartProjectId(this.value)">
                                            <option value="">SELECT PROJECT</option>
                                            @foreach ($globalProjects as $project)
                                                <option value="{{ $project->project_id }}">{{ $project->project_name }}</option>
                                            @endforeach
                                        </select>                                
                                    </div>
                                    <div class="col-3 col-sm-3"></div>
                                </div>
                                <div class="row">
                                    <div class="canvas-container-pm-proj-rep">
                                        <div id="myProjectChart" style="height: 300px; width: 100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                         
                </div><!-- .accordion -->
            </div><!-- col-6 col-sm-6 -->

            <div class="col-6 col-sm-6">
                <div class="accordion mb-2 box-shadow radius-4" id="accordionExampleModule">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingProjModule">
                            <button class="accordion-button collapsed p-2 fs-14 text-capitalize" type="button" data-coreui-toggle="collapse" data-coreui-target="#collapseProjModule" aria-expanded="false" aria-controls="collapseProjModule"><i class="fa fa-pie-chart ms-1 me-2"></i> Project Module Chart</button>
                        </h2>
                        <div class="accordion-collapse collapse" id="collapseProjModule" aria-labelledby="headingProjModule" data-coreui-parent="#accordionExampleModule">
                            <div class="accordion-body position-relative">
                                <div class="loader-container-chart-pm-projmod-rep" style="display: none;">
                                    <div class="spinner-border text-white" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-3 col-sm-3"></div>
                                    <div class="col-6 col-sm-6">
                                        <select class="form-select fs-14" name="chart_project_nm" id="chart_project_nm" onchange="getChartProjectModuleId(this.value)">
                                            <option value="">SELECT PROJECT</option>
                                            @foreach ($globalProjects as $project)
                                                <option value="{{ $project->project_id }}">{{ $project->project_name }}</option>
                                            @endforeach
                                        </select>                                
                                    </div>
                                    <div class="col-3 col-sm-3"></div>
                                </div> <!-- row -->

                                <div class="row">
                                    <div class="canvas-container-pm-proj-rep">
                                        <div id="myProjectModuleChart" style="height: 300px; width: 100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                         
                </div><!-- .accordion -->
            </div><!-- col-6 col-sm-6 -->

        </div><!-- row> -->
    @endif
  </div><!-- container-flauid px-5 mx-3 OR container-lg px-3 -->

          
</div><!-- body flex -->
@endsection