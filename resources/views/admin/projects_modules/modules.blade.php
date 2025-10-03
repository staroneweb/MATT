@extends('admin.layouts.master')
@section('title', 'Project Modules')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="#">Project Management</a></li>
            <li class="breadcrumb-item active"><span>Project Modules</span></li>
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
                                    <li class="breadcrumb-item active"><span class="text-secondary">Project Modules</span></li>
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
            <form id="deleteProjectModuleForm" method="POST" action="{{ route('project_module.deleteProjectModule') }}">
            @csrf
                <div class="card mb-4 {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }}">                
                    <div class="card-body"> 
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Project Modules</span>
                            </div>
                            <div class="col-sm-6"></div>
                        </div>   
                        <hr/>                       
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <!--div class="col-6"></div-->
                                    <div class="col-6 lh-2">
                                        <div class="tg-text text-secondary fs-12 font-600 lh totalProjectModules">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalProjectModules }}</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group row mb-2">                                
                                            <input type="text" class="form-control text-black fs-14" id="project_module_search_data" name="project_module_search_data" placeholder="Search" />                                
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row mb-1">
                                    <div class="text-end">
                                        <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                        <span class="addAccess display-none">
                                            <a class="btn btn-success btn-sm text-white fs-13 mx-2 add_btn" href="{{ route('project_module.addProjectModule') }}">                                
                                                <span class="nav-icon">
                                                    <i class="fa fa-plus"></i>
                                                </span>Add Project Module
                                            </a>
                                        </span>

                                        <div class="spinner-border text-danger access-spinner" role="status"></div>
			                            <span class="deleteAccess display-none">
                                            <button type="submit" id="deleteSelectedProjectModules" class="btn btn-danger btn-sm text-white fs-13">
                                                <span class="nav-icon">
                                                    <i class="icon-md cil-trash"></i>
                                                </span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="row px-sm-2 my-sm-1">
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
                            </div>
                        </div>                        
                    </div>                        

                    <div class="table-responsive px-sm-3">
                        <table class="table border" border="1">
                            <thead class="fw-semibold text-nowrap fs-12">
                                <tr class="align-middle">
                                    <th class="table_header text-center"></th>
                                    <!--th class="table_header font-600">Project</th-->
                                    <th class="table_header font-600">Project Module</th> 
                                    <th class="table_header font-600">Module Description</th>              
                                    <th class="table_header font-600">Project Module Status</th>
                                    <th class="table_header font-600">Creation Details</th>          
                                    <th class="table_header font-600">Updation Details</th>
                                    <th class="table_header font-600">Edit</th>
                                </tr>
                                </thead>
                                <tbody id="project-module-data">
                                @if(count($project_modules)==0)
                                    <tr class="text-center fs-12">
                                        <td colspan="7" class="text-danger">No Data Available.</td>
                                    </tr>
                                @else
                                    @foreach($project_modules as $project_module)
                                        <tr class="align-middle">
                                            <td class="fs-14 text-capitalize p-1 green_td" colspan="7">
                                                <div class="mx-3 teal-green"><span class="text-blue font-500">Project : </span> {{ $project_module->project_name }}</div>
                                            </td>
                                        </tr>
                                        @if($project_module->modules->isEmpty())
                                            <tr>
                                                <td class="text-center text-danger" colspan="7">
                                                    <div class="mx-3 fs-12 text-capitalize">No module<span class="text-lowercase">(s) </span>found.</div>
                                                </td>
                                            </tr>
                                        @else
                                            @foreach($project_module->modules as $module)
                                                <tr class="align-middle">
                                                    <td class="text-center">
                                                        <input class="form-check-input no-radius select-item" type="checkbox" name="project_module_ids[]" value="{{ Crypt::encrypt($module->project_module_id) }}"><label class="form-check-label" for="flexCheckDefault"></label>
                                                    </td>
                                                    <td class="fs-12">
                                                        <div class="">{{ $module->module_name }}</div>
                                                    </td>
                                                    <td class="fs-12">
                                                        @if(!empty($module->module_desc))
                                                            <div class="">{{ $module->module_desc }}</div>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td class="text-center">                                            
                                                        @if($module->module_status == 1)
                                                            <span class="nav-icon fs-20">
                                                                <i class="icon-md cil-toggle-on text-success"></i>
                                                            </span>                                            
                                                        @else
                                                            <span class="nav-icon fs-20">
                                                                <i class="icon-md cil-toggle-off text-secondary"></i>
                                                            </span>                                                
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="small text-body-secondary fs-13">
                                                        @if(!empty($module->created_on))
                                                            {{ \Carbon\Carbon::parse($module->created_on)->format('d-m-Y H:i:s') }}
                                                        @else
                                                            -
                                                        @endif
                                                        </div>
                                                        <div class="fs-12 text-nowrap">
                                                            Created By : {{ $module->creator->name }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                    <div class="small text-body-secondary fs-13">
                                                        @if(!empty($module->updated_on))
                                                            {{ \Carbon\Carbon::parse($module->updated_on)->format('d-m-Y H:i:s') }}
                                                        @else
                                                            -
                                                        @endif
                                                        </div>
                                                        <div class="fs-12 text-nowrap">
                                                            @if(!empty($module->updated_by))
                                                            Updated By : {{ $module->updater->name }}
                                                            @else
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                    <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div>
                                                    <span class="editAccess display-none">
                                                        <a class="btn btn-info btn-sm text-white fs-12" href="{{ route('project_module.editProjectModule',['project_module_id'=>Crypt::encrypt($module->project_module_id)]) }}">
                                                            <span class="nav-icon">
                                                                <i class="icon-md cil-pencil"></i>
                                                            </span>
                                                        </a>
                                                    </span>
                                                    </td>
                                                </tr>                                  
                                            @endforeach                                
                                        @endif
                                    @endforeach
                                @endif
                            </tbody>                            
                        </table>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-6"></div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="pagination projectmodules" id="pagination-links">
                                            {{ $project_modules->appends(['project_module_search_data' => request('project_module_search_data')])->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            </div>
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection