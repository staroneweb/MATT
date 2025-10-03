@extends('admin.layouts.master')
@section('title', 'Assigned Projects')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><span>Project Management</span></li>
            <li class="breadcrumb-item active"><span>Project Assignment</span></li>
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
                                    <li class="breadcrumb-item active"><span class="text-secondary">Project Assignment</span></li>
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
        <!--form id="deleteProjAssigned" method="POST" action="{{ route('projects.DelProjAssigned') }}"-->
        @csrf
        <div class="card mb-4 white-bg {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }}">                
            <div class="card-body">  
                <div class="row">
                    <div class="col-sm-6">
                        <span class="text-dark fs-16">Project Assignment</span>
                    </div>
                    <div class="col-sm-6"></div>
                </div>   
                <hr/> 
                <div class="row">
                    <div class="col-sm-6">
                        <div class="row">
                            <!--div class="col-6"></div-->
                            <div class="col-6 lh-2">
                                <div class="tg-text text-secondary fs-12 font-600 lh totalassignedProj totalUsers">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalassignedProj }}</span></div>
                            </div>
                            <div class="col-6">
                                <div class="form-group row mb-2">                                
                                    <input type="text" class="form-control text-black fs-14" id="assign_proj_search_data" name="assign_proj_search_data" placeholder="Search" />                                
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row mb-1">
                            <div class="text-end">
                                <input type="hidden" name="hidden_mode" id="hidden_mode" />
                                <span class="card white-bg box-shadow col-1 py-1 float-start mx-1 module_icon">
                                    <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Modular Project Assignment" class=" cursor-pointer text-center" onclick="setAssignmentMode('module')"><img src="{{ asset('images/icons/module.gif') }}" height="30" width="30" /></a>
                                </span>

                                <span class="card white-bg box-shadow col-1 py-1 float-start mx-1 user_icon">
                                    <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="User Project Assignment" class="cursor-pointer text-center" onclick="setAssignmentMode('user')"><img src="{{ asset('images/icons/user_assign-3.gif') }}" height="30" width="30" /></a>
                                </span>

                                <!--span class="card white-bg box-shadow col-1 py-1 float-start mx-1 project_icon">
                                    <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Summarized View" class="cursor-pointer text-center" onclick="setAssignmentMode('project')"><img src="{{ asset('images/icons/user_assign-1.gif') }}" height="30" width="30" /></a>
                                </span-->

                                <!--div class="spinner-border text-danger access-spinner" role="status"></div>
                                <span class="deleteAccess display-none">
                                    <button type="submit" id="deleteSelectedClients" class="btn btn-danger btn-sm text-white fs-13">
                                        <span class="nav-icon">
                                            <i class="icon-md cil-trash"></i>
                                        </span>
                                    </button>
                                </span-->
                            </div>
                        </div>
                    </div>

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
                    </div>
                </div>

                <div class="table-responsive moduleassigntbl {{ $assignment_mode === 'module' ? 'display-block' : 'display-none' }}">
                    <table class="table border" border="1">
                        <thead class="fw-semibold text-nowrap fs-12">
                            <tr class="align-middle">
                                <!--th class="table_header text-center"></th-->
                                <th class="table_header font-600">Module(s)</th>
                                <!--th class="table_header font-600">Assignment Details</th>                                    
                                <th class="table_header font-600">Updation Details</th-->
                                <th class="table_header font-600">Developer(s)</th>
                                <th class="table_header font-600">Tester(s)</th>
                            </tr>
                            </thead>
                            <tbody id="project-assign-data">
                            @if(!$projects || $projects->isEmpty())
                                <tr class="text-center fs-12">
                                    <td colspan="4" class="text-danger">No Data Available.</td>
                                </tr>
                            @else
                                @foreach($projects as $project)
                                    <tr class="align-middle">
                                        <td class="fs-14 text-capitalize p-1 green_td" colspan="4">
                                            <div class="mx-1 teal-green"><span class="text-blue font-500 ">Project : </span>  {{ $project->project_name }}</div>
                                        </td>
                                    </tr>
                                    @if($project->modules->isEmpty())
                                        <td class="text-center text-danger" colspan="6">
                                            <div class="mx-3 fs-12 text-capitalize">No module<span class="text-lowercase">(s) </span>found.</div>
                                        </td>
                                    @else                                      
                                        @foreach($project->modules as $module)
                                        <tr>
                                            <!--td></td-->
                                            <td class="">
                                                <div class="fs-13 text-capitalize">
                                                    {{ $module->module_name }}
                                                </div>
                                            </td>
                                            <td class="">
                                                <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                                <span class="viewAccess display-none">
                                                    <a class="btn badge-button btn-sm fs-11 font-500 view-proj-module-dev-label" data-id="{{ $project->project_id }}" data-moduleid="{{ $module->project_module_id }}" data-roleid="{{ $role_id_developer }}" data-project="{{ $project->project_name }}" data-module="{{ $module->module_name }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View & Delete Developers">                                
                                                        <span class="badge add_btn text-white me-1">{{ $module->assignments->where('role_id', $role_id_developer)->count() }} </span>Developer(s)
                                                    </a>
                                                </span>
                                                @if($module->assignments->where('role_id', $role_id_developer)->count() <= 0)                   
                                                <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
			                                    <span class="addAccess display-none">                 
                                                    <a class="btn btn-sm text-white fs-11 mx-2 add_btn assign_proj-module-dev-label" data-id="{{ $project->project_id }}" data-moduleid="{{ $module->project_module_id }}" data-project="{{ $project->project_name }}" data-module="{{ $module->module_name }}">                                
                                                        <span class="nav-icon">
                                                            <i class="fa fa-users me-sm-1"></i>
                                                        </span>Add Developer(s)
                                                    </a>
                                                </span>
                                                @else
                                                <div class="spinner-border text-warning access-spinner me-5 text-center" role="status"></div>
	                                            <span class="editAccess display-none">
                                                    <a class="btn btn-warning btn-sm text-white fs-11 mx-2 change_proj-module-dev-label" data-id="{{ $project->project_id }}" data-moduleid="{{ $module->project_module_id }}" data-project="{{ $project->project_name }}" data-module="{{ $module->module_name }}">                                
                                                        <span class="nav-icon">
                                                            <i class="fa fa-users me-sm-1"></i>
                                                        </span>Change Developer(s)
                                                    </a>
                                                </span>
                                                @endif                                               
                                            </td>

                                            <td class="">
                                                <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                                <span class="viewAccess display-none">
                                                    <a class="btn badge-button btn-sm fs-11 font-500 view-proj-module-tester-label" data-id="{{ $project->project_id }}" data-moduleid="{{ $module->project_module_id }}" data-roleid="{{ $role_id_tester }}" data-project="{{ $project->project_name }}" data-module="{{ $module->module_name }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View & Delete Testers">                
                                                        <span class="badge add_btn text-white me-1">{{ $module->assignments->where('role_id', $role_id_tester)->count() }} </span>Tester(s)
                                                    </a>
                                                </span>

                                                @if($module->assignments->where('role_id', $role_id_tester)->count() <= 0)
                                                <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
			                                    <span class="addAccess display-none">
                                                    <a class="btn btn-sm text-white fs-11 mx-2 tg-btn assign_proj-module-tester-label" data-id="{{ $project->project_id }}" data-moduleid="{{ $module->project_module_id }}" data-project="{{ $project->project_name }}" data-module="{{ $module->module_name }}">                                
                                                        <span class="nav-icon">
                                                            <i class="fa fa-user-plus me-sm-1"></i>
                                                        </span>Add Tester(s)
                                                    </a>
                                                </span>
                                                @else
                                                <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
	                                            <span class="editAccess display-none">
                                                    <a class="btn btn-secondary btn-sm text-white fs-11 mx-2 change_proj-module-tester-label" data-id="{{ $project->project_id }}" data-moduleid="{{ $module->project_module_id }}" data-project="{{ $project->project_name }}" data-module="{{ $module->module_name }}">                                
                                                        <span class="nav-icon">
                                                            <i class="fa fa-user-plus me-sm-1"></i>
                                                        </span>Change Tester(s)
                                                    </a>
                                                </span>
                                                @endif                                                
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
                                    <div class="pagination projects_assigned" id="module-pagination-links">
                                        @if ($projects && $projects->hasPages())
                                            {{ $projects->appends(['assign_proj_search_data' => request('assign_proj_search_data')])->links() }}
                                        @endif
                                    </div>                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="table-responsive userresp_tbl {{ $assignment_mode === 'user' ? 'display-block' : 'display-none' }}">
                    <table class="table border" border="1">
                        <thead class="fw-semibold text-nowrap fs-12">
                            <tr class="align-middle">
                                <th class="table_header text-center">Photo</th>
                                <th class="table_header font-600">Name (Role)</th>
                                <th class="table_header font-600">Email</th>
                                <th class="table_header font-600">Contact No</th>
                                <th class="table_header font-600">User Status</th>
                                <th class="table_header font-600">Action</th>
                            </tr>
                        </thead>
                        <tbody id="project-assign-user-data">
                            @if(!$users || $users->isEmpty())
                                <tr class="text-center fs-12">
                                    <td colspan="6" class="text-danger">No Data Available.</td>
                                </tr>
                            @else
                                @foreach($users as $user)                        

                                <tr class="align-middle {{ $user->status ? '' : 'tr_danger_cls' }}">
                                    <td class="text-center">
                                        <img class="avatar-img" src="{{ asset('images/'.$user->user_photo) }}" height="40" width="40" class="rounded-circle" alt="User Photo">
                                    </td>
                                    <td class="fs-13 text-capitalize">
                                        {{ $user->name }} ({{ $user->role->role_name ?? 'N/A' }})
                                    </td>
                                    <td class="fs-13">
                                        {{ $user->email }}
                                    </td>
                                    <td class="fs-13">
                                        {{ $user->contact_no ?? 'N/A' }}
                                    </td>
                                    <td class="fs-13">
                                        <span class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }}">
                                            {{ $user->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($user->status=='Active')
                                            <a class="btn btn-sm text-white fs-11 mx-2 tg-btn me-1" href="{{ route('projects.ProjectAssign',['user_id'=>$user->encrypted_user_id,'role_id'=>$user->encrypted_role_id]) }}">
                                                <span class="nav-icon">
                                                    <i class="fa fa-tags me-sm-1"></i>
                                                </span>Assign Project
                                            </a>

                                            <a class="btn btn-sm text-blue fs-11 btn-info me-1" href="{{ route('projects.ViewProjectAssign',['user_id'=>$user->encrypted_user_id,'role_id'=>$user->encrypted_role_id]) }}">
                                                <span class="nav-icon">
                                                    <i class="fa fa-eye me-sm-1"></i>
                                                </span>Assignment Details
                                            </a>
                                        @endif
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
                                    <div class="pagination projects_user" id="user-pagination-links">
                                        @if ($users && $users->hasPages())
                                            {{ $users->appends(['assign_proj_search_data' => request('assign_proj_search_data')])->links() }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>




                    
                <!--/div-->  <!-- table responsive class -->
            </div>
        </div>
        <!--/form-->


        <!-- Bootstrap Modal -->
        <form method="POST" action="{{ route('projects.assignProjectToUser') }}" id="assignProjDevelopersForm">
        @csrf
        <div class="modal fade" id="assignProjDevelopersModal" tabindex="-1" aria-labelledby="assignProjDevelopersLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-secondary text-white p-2">
                        <h5 class="modal-title fs-14 ms-1" id="assignProjDevelopersLabel">Project Assignment : Add Developer(s)</h5>
                        <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">     
                        <input type="hidden" name="hidd_dev_proj_id" id="hidd_dev_proj_id" /> 
                        <input type="hidden" name="hidd_dev_module_id" id="hidd_dev_module_id" /> 
                        <input type="hidden" name="hidd_dev_role_id" id="hidd_dev_role_id" value="{{ $role_id_developer }}"/> 
                        <input type="hidden" name="hidd_assign_type" id="hidd_assign_type" value="Developer" />
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Project : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary projname"></label>
                        </div> 
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Module : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary modulename"></label>
                        </div>
                        <hr/>          
                        <div id="modal_loader" class="model_loader my-2" style="display: none;"></div>          
                        <div class="mb-3 row dev_dropdown" style="display: none;">
                            <label class="col-sm-4 col-form-label fs-14" for="project_developers">Developer(s)<span class="text-danger fs-14">*</span></label>
                            <div class="col-sm-8">                                
                                <select class="form-select fs-14 select2 developers_select2" name="project_developers[]" id="project_developers" multiple="multiple" >
                                    <option value="">Select Developer(s)</option>                                           
                                </select>
                                <div class="text-danger fs-12" id="ProjectDeveloperError">@error('project_developers'){{$message}}@enderror</div>
                            </div>
                        </div> 
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
                        <div id="loader" class="spinner_loader display-none text-start">
                            <span class="spinner float-start col-3"></span>
                            <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                        </div>
                        <button class="btn btn-sm btn-dark savebtn" type="submit">Save</button>
                    </div>
                </div>
            </div>
        </div>
        </form>

        <form method="POST" action="{{ route('projects.assignProjectToUser') }}" id="assignProjTestersForm">
        @csrf
        <div class="modal fade" id="assignProjTestersModal" tabindex="-1" aria-labelledby="assignProjTestersLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-secondary text-white p-2">
                        <h5 class="modal-title fs-14 ms-1" id="assignProjTestersLabel">Project Assignment : Add Tester(s)</h5>
                        <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">  
                    <input type="hidden" name="hidd_tester_proj_id" id="hidd_tester_proj_id" /> 
                    <input type="hidden" name="hidd_tester_module_id" id="hidd_tester_module_id" />
                    <input type="hidden" name="hidd_tester_role_id" id="hidd_tester_role_id" value="{{ $role_id_tester }}"/> 
                    <input type="hidden" name="hidd_assign_type" id="hidd_assign_type" value="Tester" />    
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Project : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary projname_tester"></label>
                        </div> 
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Module : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary modulename_tester"></label>
                        </div>
                        <hr/>          
                        <div id="modal_loader_tester" class="model_loader my-2" style="display: none;"></div>          
                        <div class="mb-3 row tester_dropdown" style="display: none;">
                            <label class="col-sm-4 col-form-label fs-14" for="project_testers">Tester(s)<span class="text-danger fs-14">*</span></label>
                            <div class="col-sm-8">                                
                                <select class="form-select fs-14 select2 testers_select2" name="project_testers[]" id="project_testers" multiple="multiple" >
                                    <option value="">Select Tester(s)</option>                                           
                                </select>
                                <div class="text-danger fs-12" id="ProjectTesterError">@error('project_testers'){{$message}}@enderror</div>
                            </div>
                        </div> 
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
                        <div id="loader" class="spinner_loader display-none text-start">
                            <span class="spinner float-start col-3"></span>
                            <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                        </div>
                        <button class="btn btn-sm btn-dark savebtn" type="submit">Save</button>
                    </div>
                </div>
            </div>
        </div>
        </form>

        <!-- view developers -->
        
        <div class="modal fade" id="viewProjDevelopersModal" tabindex="-1" aria-labelledby="viewProjDevelopersLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header bg-secondary text-white p-2">
                        <h5 class="modal-title fs-14 ms-1" id="viewProjDevelopersLabel">Project Assignment : View Developer(s)</h5>
                        <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Project : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary view_dev_projname"></label>
                        </div> 
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Module : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary view_dev_modulename"></label>
                        </div>
                        <hr/>          
                        <div id="modal_loader_dev" class="model_loader my-2" style="display: none;"></div>          
                        <div class="mb-3 row dev_view" style="display: none;">
                            
                            <div class="col-sm-10">
                                <div class="succ-alert" style="display: none;">
                                    <div id="success-message" class="alert alert-pad alert-success alert-dismissible fade show fs-12 mb-2 ms-sm-1" role="alert" >
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-sm-2">
                                <div class="row mb-2">
                                    <div class="text-end">
                                        <button type="button" id="deleteSelectedAssignedDevs" class="btn btn-danger btn-sm text-white fs-13 me-1">
                                            <span class="nav-icon">
                                                <i class="icon-md cil-trash"></i>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="table-responsive px-sm-3">
                                <table class="table border" border="1">
                                    <thead class="fw-semibold text-nowrap fs-12">
                                        <tr class="align-middle">
                                            <th class="table_header"></th>
                                            <th class="table_header font-600">Developer(s)</th>
                                            <th class="table_header font-600">Assignment Details</th>
                                            <th class="table_header font-600">Updation Details</th>
                                        </tr>
                                    </thead>
                                    <tbody id="dev-data"></tbody>
                                </table>
                            </div>
                        </div> 
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-dark" type="button" data-coreui-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    

        <!-- view testers -->
        <div class="modal fade" id="viewProjTestersModal" tabindex="-1" aria-labelledby="viewProjTestersLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header bg-secondary text-white p-2">
                        <h5 class="modal-title fs-14 ms-1" id="viewProjTestersLabel">Project Assignment : View Tester(s)</h5>
                        <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Project : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary view_tester_projname"></label>
                        </div> 
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Module : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary view_tester_modulename"></label>
                        </div>
                        <hr/>          
                        <div id="modal_loader_tester_view" class="model_loader my-2" style="display: none;"></div>          
                        <div class="mb-3 row tester_view" style="display: none;">
                            <div class="col-sm-10">
                                <div class="succ-tester-alert" style="display: none;">
                                    <div id="success-tester-message" class="alert alert-pad alert-success alert-dismissible fade show fs-12 mb-2 ms-sm-1" role="alert" >
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="row mb-2">
                                    <div class="text-end">
                                        <button type="button" id="deleteSelectedAssignedTesters" class="btn btn-danger btn-sm text-white fs-13 me-1">
                                            <span class="nav-icon">
                                                <i class="icon-md cil-trash"></i>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive px-sm-3">
                                <table class="table border" border="1">
                                    <thead class="fw-semibold text-nowrap fs-12">
                                        <tr class="align-middle">
                                            <th class="table_header"></th>
                                            <th class="table_header font-600">Tester(s)</th>
                                            <th class="table_header font-600">Assignment Details</th>
                                            <th class="table_header font-600">Updation Details</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tester-data"></tbody>
                                </table>
                            </div>
                        </div> 
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-dark" type="button" data-coreui-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- change developer -->
        <form method="POST" action="{{ route('projects.assignProjectToUser') }}" id="changeProjDevelopersForm">
        @csrf
        <div class="modal fade" id="changeProjDevelopersModal" tabindex="-1" aria-labelledby="changeProjDevelopersLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-secondary text-white p-2">
                        <h5 class="modal-title fs-14 ms-1" id="changeProjDevelopersLabel">Project Assignment : Change Developer(s)</h5>
                        <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">     
                        <!--input type="hidden" name="hidd_dev_change_proj_id" id="hidd_dev_change_proj_id" /> 
                        <input type="hidden" name="hidd_dev_change_module_id" id="hidd_dev_change_module_id" /> 
                        <input type="hidden" name="hidd_dev_change_role_id" id="hidd_dev_change_role_id" value="{{ $role_id_developer }}"/--> 
                        <input type="hidden" name="hidd_dev_proj_id" id="hidd_dev_change_proj_id" /> 
                        <input type="hidden" name="hidd_dev_module_id" id="hidd_dev_change_module_id" /> 
                        <input type="hidden" name="hidd_dev_role_id" id="hidd_dev_role_id" value="{{ $role_id_developer }}"/> 
                        <input type="hidden" name="hidd_assign_type" id="hidd_assign_type" value="Developer" />
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Project : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary projname"></label>
                        </div> 
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Module : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary modulename"></label>
                        </div>
                        <hr/>          
                        <div id="modal_loader_edit_dev" class="model_loader my-2" style="display: none;"></div>        
                        <div class="mb-3 row dev_name_lbl_div" id="dev_name_lbl_div" style="display: none;">                            
                            <label class="col-sm-4 col-form-label fs-12" for="edit_project_developers text-dark">Assigned Developer(s) : </label><span class="ass_names col-sm-8 fs-12"></span>
                        </div>  
                        <div class="mb-3 row dev_dropdown_change" style="display: none;">
                            <!--label class="col-sm-4 col-form-label fs-14" for="edit_project_developers">Developer(s)<span class="text-danger fs-14">*</span></label-->
                            <label class="col-sm-4 col-form-label fs-14" for="project_developers">Developer(s)<span class="text-danger fs-14">*</span></label>
                            <div class="col-sm-8">                                
                                <!--select class="form-select fs-14 select2 change_developers_select2" name="edit_project_developers[]" id="edit_project_developers" multiple="multiple" -->
                                <select class="form-select fs-14 select2 change_developers_select2" name="project_developers[]" id="edit_project_developers" multiple="multiple" >
                                    <option value="">Select Developer(s)</option>                                           
                                </select>
                                <div class="text-danger fs-12" id="ChangeProjectDeveloperError">@error('project_developers'){{$message}}@enderror</div>
                            </div>
                        </div> 
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
                        <div id="loader" class="spinner_loader display-none text-start">
                            <span class="spinner float-start col-3"></span>
                            <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                        </div>
                        <button class="btn btn-sm btn-dark hidebtn savebtn" type="submit">Save</button>
                    </div>
                </div>
            </div>
        </div>
        </form>



        <!-- change tester -->
        <form method="POST" action="{{ route('projects.assignProjectToUser') }}" id="changeProjTestersForm">
        @csrf
        <div class="modal fade" id="changeProjTestersModal" tabindex="-1" aria-labelledby="changeProjTestersLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-secondary text-white p-2">
                        <h5 class="modal-title fs-14 ms-1" id="changeProjTestersLabel">Project Assignment : Change Tester(s)</h5>
                        <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">     
                        <input type="hidden" name="hidd_tester_proj_id" id="hidd_tester_change_proj_id" /> 
                        <input type="hidden" name="hidd_tester_module_id" id="hidd_tester_change_module_id" /> 
                        <input type="hidden" name="hidd_tester_role_id" id="hidd_tester_role_id" value="{{ $role_id_tester }}"/> 
                        <input type="hidden" name="hidd_assign_type" id="hidd_assign_type" value="Tester" />
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Project : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary projname"></label>
                        </div> 
                        <div class="row">
                            <label class="col-sm-3 col-form-label fs-14 text-blue" for="">Module : </label>
                            <label class="col-sm-9 col-form-label fs-14 text-secondary modulename"></label>
                        </div>
                        <hr/>          
                        <div id="modal_loader_edit_tester" class="model_loader my-2" style="display: none;"></div>        
                        <div class="mb-3 row tester_name_lbl_div" id="tester_name_lbl_div" style="display: none;">                            
                            <label class="col-sm-4 col-form-label fs-12" for="edit_project_testers text-dark">Assigned Tester(s) : </label><span class="ass_names_testers col-sm-8 fs-12"></span>
                        </div>  
                        <div class="mb-3 row tester_dropdown_change" style="display: none;">
                            <label class="col-sm-4 col-form-label fs-14" for="project_testers">Developer(s)<span class="text-danger fs-14">*</span></label>
                            <div class="col-sm-8">     
                                <select class="form-select fs-14 select2 change_testers_select2" name="project_testers[]" id="edit_project_testers" multiple="multiple" >
                                    <option value="">Select Tester(s)</option>                                           
                                </select>
                                <div class="text-danger fs-12" id="ChangeProjectTestersError">@error('project_testers'){{$message}}@enderror</div>
                            </div>
                        </div> 
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
                        <div id="loader" class="spinner_loader display-none text-start">
                            <span class="spinner float-start col-3"></span>
                            <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                        </div>
                        <button class="btn btn-sm btn-dark hidebtn_tester savebtn" type="submit">Save</button>
                    </div>
                </div>
            </div>
        </div>
        </form>



        </div>
      </div>
    </div>
</div>
@endsection