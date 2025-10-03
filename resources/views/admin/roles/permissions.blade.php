@extends('admin.layouts.master')
@section('title', 'Roles & Permissions')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Access</a></li>
            <li class="breadcrumb-item active"><span>Roles & Permissions</span></li>
        </ol>
    </nav>
</div>
</header>
<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">
            
                <div class="card mb-4">                
                    <div class="card-body"> 
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Roles & Permissions</span>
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
                                            <input type="text" class="form-control text-black fs-14" id="role_permission_search_data" name="role_permission_search_data" placeholder="Search" />                                
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row mb-1">
                                    <div class="text-end"></div>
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
                                    <th class="table_header font-600">Role</th>
                                    <th class="table_header font-600">Role Status</th>
                                    <th class="table_header font-600">Users</th>
                                    <th class="table_header font-600">Action</th>
                                </tr>
                                </thead>
                                <tbody id="role-permission-data">
                                @if(count($roles)==0)
                                    <tr class="text-center fs-12">
                                        <td colspan="3" class="text-danger">No Data Available.</td>
                                    </tr>
                                @else
                                @foreach($roles as $role)
                                    <tr class="align-middle">
                                        <td class="fs-12">
                                            <div class="">{{ $role->role_name }}</div>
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
                                        <td class="fs-12">
                                            <span class="me-2">
                                                <span class="text-secondary">Total User(s) : </span>
                                                <span class="badge badge-sm fs-10 blue-badge ms-auto">
                                                    {{ isset($roleUserCounts[$role->role_id]) ? ($roleUserCounts[$role->role_id]->active_count + $roleUserCounts[$role->role_id]->inactive_count) : 0 }}
                                                </span>
                                            </span>

                                            <i class="fa fa-long-arrow-right me-2"></i>

                                            <span class="me-3" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Active User(s)">
                                                <i class="fa fa-users text-success me-2"></i>
                                                <span class="badge badge-sm fs-10 bg-success ms-auto">
                                                    {{ isset($roleUserCounts[$role->role_id]) ? $roleUserCounts[$role->role_id]->active_count : 0 }}
                                                </span>
                                            </span> 
                                            
                                            <span class="me-2">|</span>

                                            <span class="me-3" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Inactive User(s)">
                                                <i class="fa fa-users text-secondary me-2"></i> 
                                                <span class="badge badge-sm fs-10 bg-secondary ms-auto">
                                                    {{ isset($roleUserCounts[$role->role_id]) ? $roleUserCounts[$role->role_id]->inactive_count : 0 }}
                                                </span>
                                            </span>
                                        </td>
                                        <td>
                                        @if(isset($rolePermissions[$role->role_id]) && $rolePermissions[$role->role_id]->isNotEmpty())
                                            <div class="spinner-border text-warning access-spinner me-5 text-center" role="status"></div>
                                            <span class="editAccess display-none">
                                                <a href="{{ route('permission.change_permission', ['role_id' => Crypt::encrypt($role->role_id)]) }}" class="btn btn-warning  ms-1 btn-sm text-white fs-12" title="Change Permission(s)">
                                                    <span class="nav-icon">
                                                        <i class="fa fa-shield"></i>
                                                    </span>Change Permission(s)
                                                </a>
                                            </span>
                                        @else
                                            <div class="spinner-border text-primary access-spinner me-5" role="status"></div>
                                            <span class="addAccess display-none">
                                                <a href="{{ route('permission.role_permission', ['role_id' => Crypt::encrypt($role->role_id)]) }}" class="btn btn-primary ms-1 btn-sm text-white fs-12" title="Grant Permission(s)">
                                                    <span class="nav-icon">
                                                        <i class="fa fa-shield"></i>
                                                    </span>Grant Permission(s)
                                                </a>
                                            </span>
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
                                        <div class="pagination permissions" id="pagination-links">
                                            {{ $roles->appends(['role_permission_search_data' => request('role_permission_search_data')])->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
            </div>
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection