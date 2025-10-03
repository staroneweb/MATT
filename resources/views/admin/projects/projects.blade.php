@extends('admin.layouts.master')
@section('title', 'Projects')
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
            <li class="breadcrumb-item active"><span>Projects</span></li>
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
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Project Management</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Projects</span></li>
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
            <form id="deleteProjectForm" method="POST" action="{{ route('project.deleteProject') }}">
            @csrf
                <div class="card mb-4 {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }}">                
                    <div class="card-body">     
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Projects</span>
                            </div>
                            <div class="col-sm-6"></div>
                        </div>   
                        <hr/>                   
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <!--div class="col-6"></div-->
                                    <div class="col-6 lh-2">
                                        <div class="tg-text text-secondary fs-12 font-600 lh totalProjects">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalProjects }}</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group row mb-2">                                
                                            <input type="text" class="form-control text-black fs-14" id="project_search_data" name="project_search_data" placeholder="Search" />                                
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row mb-1">
                                    <div class="text-end">
                                        <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                        <span class="addAccess display-none">
                                            <a class="btn btn-success btn-sm text-white fs-13 mx-2 add_btn" href="{{ route('project.addProject') }}">                                
                                                <span class="nav-icon">
                                                    <i class="fa fa-plus"></i>
                                                </span>Add Project
                                            </a>
                                        </span>

                                        <div class="spinner-border text-danger access-spinner" role="status"></div>
                                        <span class="deleteAccess display-none">
                                            <button type="submit" id="deleteSelectedProjects" class="btn btn-danger btn-sm text-white fs-13">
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
                                    <th class="table_header font-600">Project</th>
                                    <th class="table_header font-600">Client</th>             
                                    <th class="table_header font-600">Project Status</th>
                                    <th class="table_header font-600">Creation Details</th>          
                                    <th class="table_header font-600">Updation Details</th>
                                    <th class="table_header font-600">Edit</th>
                                </tr>
                                </thead>
                                <tbody id="project-data">
                                @if(count($projects)==0)
                                    <tr class="text-center fs-12">
                                        <td colspan="7" class="text-danger">No Data Available.</td>
                                    </tr>
                                @else
                                @foreach($projects as $project)
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            <input class="form-check-input no-radius select-item" type="checkbox" name="project_ids[]" value="{{ Crypt::encrypt($project->project_id) }}"><label class="form-check-label" for="flexCheckDefault"></label>
                                        </td>
                                        <td class="fs-12">
                                            <div class="">{{ $project->project_name }}</div>
                                        </td>
                                        <td class="text-nowrap fs-12">
                                            {{ $project->client->client_name }}
                                            <div class="text-info">{{ "( ".$project->client->company_name." )" }}</div>
                                        </td>
                                        <td class="text-center">                                            
                                            @if($project->project_status == 1)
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
                                            @if(!empty($project->created_on))
                                                {{ \Carbon\Carbon::parse($project->created_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                Created By : {{ $project->creator->name }}
                                            </div>
                                        </td>
                                        <td>
                                        <div class="small text-body-secondary fs-13">
                                            @if(!empty($project->updated_on))
                                                {{ \Carbon\Carbon::parse($project->updated_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                @if(!empty($project->updated_by))
                                                Updated By : {{ $project->updater->name }}
                                                @else
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <button class="btn btn-outline-info btn-sm text-white fs-12 dropdown-toggle dropdownbtn" type="button" data-coreui-toggle="dropdown" aria-expanded="false"></button>
                                            <ul class="dropdown-menu dropdown-menu-end drp-dwn border-none">
                                                <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <li class="btn btn-info btn-sm fs-12 dropdown_li">
                                                        <a class="dropdown-item fs-12 text-white drp" href="{{ route('project.editProject',['project_id'=>Crypt::encrypt($project->project_id)]) }}">
                                                            <span class="nav-icon me-lg-1">
                                                                <i class="icon-md cil-pencil"></i>
                                                            </span>Edit Project
                                                        </a>
                                                    </li>
                                                </span>
                                                <li><hr class="dropdown-divider"></li>            
                                                
                                                <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                                <span class="viewAccess display-none">
                                                    <li class="btn btn-secondary btn-sm fs-12 dropdown_li">
                                                        <a class="dropdown-item fs-12 text-white drp" href="{{ route('project.viewProject',['project_id'=>Crypt::encrypt($project->project_id)]) }}">
                                                            <span class="nav-icon me-lg-1">
                                                                <i class="icon-md cil-magnifying-glass"></i>
                                                            </span>View Project
                                                        </a>
                                                    </li>
                                                </span>
                                            </ul>

                                        </td>
                                    </tr>                                  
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
                                        <div class="pagination projects" id="pagination-links">
                                            {{ $projects->appends(['project_search_data' => request('project_search_data')])->links() }}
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