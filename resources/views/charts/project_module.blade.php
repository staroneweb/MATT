@extends('admin.layouts.master')
@section('title', 'Project Module Chart')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="#">Charts</a></li>
            <li class="breadcrumb-item active"><span>Project Module Chart</span></li>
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
                                    <li class="breadcrumb-item"><a href="#">Masters</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Charts</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Project Module Chart</span></li>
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
                <div class="card mb-1 white-bg box-shadow">     
                    <div class="loader-container-chart radius-4" style="display: none;">                        
                        <div class="spinner-border text-white" role="status"><span class="visually-hidden">Loading...</span></div>                        
                    </div>                               
                    <div class="card-body">                        
                        <div class="row">
                            <div class="col-4 col-sm-4"></div>
                            <div class="col-4 col-sm-4">
                                <select class="form-select fs-14" name="chart_project_nm" id="chart_project_nm" onchange="getChartProjectModuleId(this.value)">
                                    <option value="">SELECT PROJECT</option>
                                    @foreach ($globalProjects as $project)
                                        <option value="{{ $project->project_id }}">{{ $project->project_name }}</option>
                                    @endforeach
                                </select>                                
                            </div>
                            <div class="col-4 col-sm-4">
                                <!--select class="form-select fs-14" name="report_type" id="report_type" onchange="getChartProjectId(this.value)">
                                    <option value="">REPORT TYPE</option>                         
                                        <option value="Testcase">Testcase Report</option>
                                        <option value="Execution">Execution Report</option>    
                                        <option value="Defect">Defect Report</option>                
                                </select-->                                
                            </div>
                        </div>           
                        <div class="row mt-4">
                            <div class="col-2 col-sm-2"></div>
                            <div class="col-8 col-sm-8 text-center">
                                <div class="canvas-container">
                                    <!--canvas id="myProjectModuleChart"></canvas-->
                                    <div id="myProjectModuleChart"></div>
                                </div>
                            </div>
                            <div class="col-2 col-sm-2"></div>
                        </div>                             
                    </div><!-- card-body -->
                </div><!-- card mb-4 white-bg -->
            </div><!-- col-md-12 -->
        </div><!-- row -->
    </div><!-- container-flauid px-5 mx-3 / container-lg px-3 -->
</div><!-- body flex-grow-1 -->
@endsection