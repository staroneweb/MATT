@extends('admin.layouts.master')
@section('title', 'MATT | Edit Project')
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
            <li class="breadcrumb-item"><a href="{{ route('project.projects') }}">Projects</a></li>
            <li class="breadcrumb-item active"><span>Edit Project</li>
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
                                    <li class="breadcrumb-item"><a href="{{ route('project.projects') }}">Projects</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Edit Project</span></li>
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
                    <div class="card-body white-bg {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }}">
                        <form method="POST" action="{{ route('project.editProject', ['project_id' => $projectEdit->project_id]) }}" id="editProjectForm">
                        @csrf
                            <div class="row"> 
                                <div class="col-md-6">   
                                    <div class="row">                                                  
                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="client_id">Client<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-9">
                                                <select class="form-select fs-14" name="client_id">
                                                    <option value="">Select Client</option>
                                                    @foreach($activeClients as $activeclient)
                                                        <option value="{{ $activeclient->client_id }}" {{ $activeclient->client_id == $projectEdit->client_id ? 'selected' : '' }}>{{ $activeclient->client_name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger fs-12 font-600" id="ClientNameError">@error('client_id'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="project_name">Project Name<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control fs-14" id="project_name" name="project_name" value="{{ $projectEdit->project_name }}" />
                                                <span class="text-danger fs-12 font-600" id="ProjectNameError">@error('project_name'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="project_description">Project Description</label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control fs-14" id="project_description" name="project_description" rows="3" autocomplete="off">{{ $projectEdit->project_desc }}</textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">   

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="project_start_date">Project Start Date</label>
                                            <div class="col-sm-9">
                                                <input type="date" class="form-control fs-14" id="project_start_date" name="project_start_date" value="{{ $projectEdit->project_start_date }}" />
                                            </div>
                                        </div> 

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="project_end_date">Project End Date</label>
                                            <div class="col-sm-9">
                                                <input type="date" class="form-control fs-14" id="project_end_date" name="project_end_date" value="{{ $projectEdit->project_end_date }}" />
                                            </div>
                                        </div>                                                               

                                        <div class="mb-3 row">                                            
                                            <div class="col-sm-3">
                                                <label class="form-check-label fs-14" for="flexSwitchCheckChecked">Active Project?</label>
                                            </div>
                                            <div class="col-sm-9 form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" name="project_status" {{ $projectEdit->project_status ? 'checked' : '' }}>
                                            </div>
                                        </div>

                                    </div> 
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