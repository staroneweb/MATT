@extends('admin.layouts.master')
@section('title', 'Roles')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item active"><span>Roles</span></li>
        </ol>
    </nav>
</div>
</header>
<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">
            <form id="deleteRoleForm" method="POST" action="{{ route('role.deleteRole') }}">
            @csrf
                <div class="card mb-4">                
                    <div class="card-body">                           
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Roles</span>
                            </div>
                            <div class="col-sm-6"></div>
                        </div>   
                        <hr/>                      
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <!--div class="col-6"></div-->
                                    <div class="col-6 lh-2">
                                        <div class="tg-text text-secondary fs-12 font-600 lh totalRoles">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalRoles }}</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group row mb-2">                                
                                            <input type="text" class="form-control text-black fs-14" id="role_search_data" name="role_search_data" placeholder="Search" />                                
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row mb-1">
                                    <div class="text-end">
                                        <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                        <span class="addAccess display-none">
                                            <a class="btn btn-success btn-sm text-white fs-13 mx-2 add_btn" href="{{ route('role.addRole') }}">                                
                                                <span class="nav-icon">
                                                    <i class="fa fa-plus"></i>
                                                </span>Add Role
                                            </a>                                            
                                        </span>  
                                        <div class="spinner-border text-danger access-spinner" role="status"></div>
                                        <span class="deleteAccess display-none">
                                            <button type="submit" id="deleteSelectedRoles" class="btn btn-danger btn-sm text-white fs-13">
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
                                    <th class="table_header font-600">Role</th>
                                    <th class="table_header font-600">Role Description</th>
                                    <th class="table_header font-600">Role Status</th>
                                    <th class="table_header font-600">Creation Details</th>                                    
                                    <th class="table_header font-600">Updation Details</th>
                                    <th class="table_header font-600">Edit</th>
                                </tr>
                                </thead>
                                <tbody id="role-data">
                                @if(count($roles)==0)
                                    <tr class="text-center fs-12">
                                        <td colspan="7" class="text-danger">No Data Available.</td>
                                    </tr>
                                @else
                                @foreach($roles as $role)
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            <input class="form-check-input no-radius select-item" type="checkbox" name="role_ids[]" value="{{ Crypt::encrypt($role->role_id) }}"><label class="form-check-label" for="flexCheckDefault"></label>
                                        </td>
                                        <td class="fs-12">
                                            <div class="">{{ $role->role_name }}</div>
                                        </td>
                                        <td class="text-nowrap fs-12">
                                            {{ $role->role_description }}
                                        </td>
                                        <td class="text-center">                                            
                                            @if($role->role_status == 1)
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
                                            @if(!empty($role->created_on))
                                                {{ \Carbon\Carbon::parse($role->created_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                Created By : {{ $role->creator->name }}
                                            </div>
                                        </td>
                                        <td>
                                        <div class="small text-body-secondary fs-13">
                                            @if(!empty($role->updated_on))
                                                {{ \Carbon\Carbon::parse($role->updated_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                @if(!empty($role->updated_by))
                                                Updated By : {{ $role->updater->name }}
                                                @else
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                        <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div>
                                            <span class="editAccess display-none">
                                                <!--a href="{{ route('role.editRole',['role_id'=> $role->role_id ]) }}" class="btn btn-info btn-sm text-white fs-12"-->  
                                                <a href="{{ route('role.editRole',['role_id'=> Crypt::encrypt($role->role_id) ]) }}" class="btn btn-info btn-sm text-white fs-12">                              
                                                    <span class="nav-icon">
                                                        <i class="icon-md cil-pencil"></i>
                                                    </span>
                                                </a>
                                            </span>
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
                                        <div class="pagination roles" id="pagination-links">
                                            {{ $roles->appends(['role_search_data' => request('role_search_data')])->links() }}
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
