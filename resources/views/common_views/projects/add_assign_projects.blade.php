@extends('admin.layouts.master')
@section('title', 'Assign Project')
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
            <li class="breadcrumb-item active"><span>Assign Project</span></li>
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
                                    <li class="breadcrumb-item"><a href="{{ route('projects.assignProject') }}">Project Assignment</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Assign Project</span></li>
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
                <div class="card-header bg-dark text-white">Project Assignment to {{ $getUserName->first()->name }} - <span class="teal-green ms-1">{{ "(".$getRoleName->first()->role_name.")" }}</span><span class="small ms-1"></span></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('projects.ProjectAssign', ['user_id' => Crypt::encrypt($user_id),'role_id' => Crypt::encrypt($role_id)]) }}" id="assignProjectForm">
                        @csrf
                            <div class="row"> 
                                <div class="col-md-6">   
                                    <div class="row">                                                  
                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="project_id">Project<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-7">
                                                <select class="form-select fs-14" name="project_id" onchange="getModules_with_Assigned(this.value,'{{ $user_id }}', '{{ $role_id }}')">
                                                    <option value="">Select Project</option>
                                                    @foreach($activeProjects as $activeProject)
                                                        <option value="{{ $activeProject->project_id }}">{{ $activeProject->project_name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger fs-12" id="ProjectNameError">@error('project_id'){{$message}}@enderror</span>
                                            </div>
                                            <div class="col-sm-2">
                                                <div id="form_loader" class="form_loader" style="display: none;"></div>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="project_module_id">Project Module<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                <!--div id="form_loader" class="form_loader" style="display: none;"></div-->
                                                <!--select class="form-select fs-14" name="project_module_id" id="project_module_id">
                                                    <option value="">Select Project Module</option>                                           
                                                </select-->
                                                <div class="project_module_id" id="project_module_id"></div>      
                                                <br/><br/>                                          
                                                <div class="text-danger fs-12" id="ProjectModuleError">@error('project_module_id'){{$message}}@enderror</div>
                                            </div>
                                        </div>                                  
                                    </div>
                                </div>                               

                                <div class="row">
                                    <div id="loader" class="spinner_loader display-none text-start">
                                        <span class="spinner float-start col-3"></span>
                                        <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                                    </div>
                                    <div class="text-end">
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