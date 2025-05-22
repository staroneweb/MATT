@extends('admin.layouts.master')
@section('title', 'MATT | Edit Project Module')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="#">Project Management</a></li>
            <li class="breadcrumb-item"><a href="{{ route('project_module.project_modules') }}">Project Modules</a></li>
            <li class="breadcrumb-item active"><span>Edit Project Module</li>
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
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Project Management</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('project_module.project_modules') }}">Project Modules</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Add Project Module</span></li>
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
                    <div class="card-body">
                        <form method="POST" action="{{ route('project_module.editProjectModule',['project_module_id' => $projectmoduleEdit->project_module_id]) }}" id="editProjectModuleForm">
                        @csrf
                            <div class="row"> 
                                <div class="col-md-6">   
                                    <div class="row">                                                  
                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="client_id">Project<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-9">
                                                <select class="form-select fs-14" name="project_id">
                                                    <option value="">Select Project</option>
                                                    @foreach($activeProjects as $activeProject)
                                                        <option value="{{ $activeProject->project_id }}" {{ $activeProject->project_id == $projectmoduleEdit->project_id ? 'selected' : '' }}>{{ $activeProject->project_name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger fs-12 font-600" id="ProjectNameError">@error('project_id'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="project_name">Module Name<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control fs-14" id="module_name" name="module_name" value="{{ $projectmoduleEdit->module_name }}" />
                                                <span class="text-danger fs-12 font-600" id="ProjectModuleNameError">@error('module_name'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="project_description">Module Description</label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control fs-14" id="module_description" name="module_description" rows="3" autocomplete="off">{{ $projectmoduleEdit->module_desc }}</textarea>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">                                            
                                            <div class="col-sm-3">
                                                <label class="form-check-label fs-14" for="flexSwitchCheckChecked">Active Module?</label>
                                            </div>
                                            <div class="col-sm-9 form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" name="module_status" {{ $projectmoduleEdit->module_status ? 'checked' : '' }}>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row"></div> 
                                </div>

                                <div class="row">
                                    <div class="text-end">
                                        <div id="loader" class="spinner_loader display-none text-start">
                                            <span class="spinner float-start col-3"></span>
                                            <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                                        </div>
                                        <button class="btn btn-dark text-white fs-14 savebtn"  type="submit" name="save" value="save">                                
                                            <span class="nav-icon">
                                                <i class="icon-md cil-save"></i>
                                            </span>Save
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>                                     
                    </div>                        
                </div>
            </div>
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection