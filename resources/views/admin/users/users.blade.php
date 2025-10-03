@extends('admin.layouts.master')
@section('title', 'Users')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item active"><span>Users</span></li>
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
                                    <li class="breadcrumb-item active"><span class="text-secondary">Users</span></li>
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
            <form id="deleteUserForm" method="POST" action="{{ route('user.deleteUser') }}">
            @csrf
                <div class="card mb-4">                
                    <div class="card-body">  
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Users</span>
                            </div>
                            <div class="col-sm-6"></div>
                        </div>   
                        <hr/>                       
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <!--div class="col-6"></div-->
                                    <div class="col-6 lh-2">
                                        <div class="tg-text text-secondary fs-12 font-600 lh totalUsers">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalUsers }}</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group row mb-2">                                
                                            <input type="text" class="form-control text-black fs-14" id="user_search_data" name="user_search_data" placeholder="Search" />                                
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row mb-1">
                                    <div class="text-end">
                                        <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                        <span class="addAccess display-none">
                                            <a class="btn btn-success btn-sm text-white fs-13 mx-2 add_btn" href="{{ route('user.addUser') }}">                                
                                                <span class="nav-icon">
                                                    <i class="icon-md cil-user-plus"></i>
                                                </span>Add User
                                            </a>
                                        </span>

                                        <div class="spinner-border text-danger access-spinner" role="status"></div>
                                        <span class="deleteAccess display-none">
                                            <button type="submit" id="deleteSelectedUsers" class="btn btn-danger btn-sm text-white fs-13">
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
                                    <th class="table_header text-center">Photo</th>
                                    <th class="table_header font-600">Name (Role)</th>
                                    <th class="table_header font-600">Email & Contact No</th>
                                    <th class="table_header font-600">Last Login</th>
                                    <!--th class="table_header font-600">DOB</th>
                                    <th class="table_header font-600">DOJ</th-->
                                    <th class="table_header font-600">User Status</th>
                                    <th class="table_header font-600">Creation Details</th>                                    
                                    <th class="table_header font-600">Updation Details</th>
                                    <th class="table_header font-600">Action</th>
                                </tr>
                                </thead>
                                <tbody id="user-data">
                                @if(count($users)==0)
                                    <tr class="text-center fs-12">
                                        <td colspan="11" class="text-danger">No Data Available.</td>
                                    </tr>
                                @else
                                @foreach($users as $user)
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            <input class="form-check-input no-radius select-item" type="checkbox" name="user_ids[]" value="{{ Crypt::encrypt($user->user_id) }}"><label class="form-check-label" for="flexCheckDefault"></label>
                                        </td>
                                        <td class="text-center">
                                            <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('images/'.$user->user_photo) }}" alt="User Photo"><!--span class="avatar-status bg-success"></span--></div>
                                        </td>
                                        <td class="fs-12">
                                            <div class="">{{ $user->name  }}</div>
                                            <div class="text-info">{{ "( ".$user->role->role_name." )" }}</div>
                                        </td>
                                        <td class="text-nowrap fs-12">
                                        <div class="">{{ $user->email }}</div>
                                            <div class="text-secondary">
                                                <span class="nav-icon me-lg-1">
                                                    <i class="fa fa-phone"></i>
                                                </span>: {{ $user->contact_no ?? '-' }}
                                            </div>
                                        </td>
                                        <td class="fs-12">
                                            <div class="">
                                            @if(!empty($user->last_login))
                                                {{ \Carbon\Carbon::parse($user->last_login)->format('d-m-Y') }}<br/>
                                                {{ \Carbon\Carbon::parse($user->last_login)->format('H:i A') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                        </td>
                                        <!--td>
                                            <div class="small text-body-secondary fs-13">
                                            @if(!empty($user->DOB))
                                                {{ \Carbon\Carbon::parse($user->DOB)->format('d-m-Y') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small text-body-secondary fs-13">
                                            @if(!empty($user->DOJ))
                                                {{ \Carbon\Carbon::parse($user->DOJ)->format('d-m-Y') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                        </td-->
                                        <td class="text-center">                                            
                                            @if($user->user_status == 1)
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
                                            @if(!empty($user->created_on))
                                                {{ \Carbon\Carbon::parse($user->created_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                Created By : {{ $user->creator->name }}
                                            </div>
                                        </td>
                                        <td>
                                        <div class="small text-body-secondary fs-13">
                                            @if(!empty($user->updated_on))
                                                {{ \Carbon\Carbon::parse($user->updated_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                @if(!empty($user->updated_by))
                                                Updated By : {{ $user->updater->name }}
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
                                                        <a class="dropdown-item fs-12 text-white drp" href="{{ route('user.editProfile',['user_id'=> Crypt::encrypt($user->user_id) ]) }}">
                                                            <span class="nav-icon me-lg-1">
                                                                <i class="icon-md cil-pencil"></i>
                                                            </span>Edit User
                                                        </a>
                                                    </li>  
                                                </span>                                              
                                                <li><hr class="dropdown-divider"></li>                                                
                                                <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                                <span class="viewAccess display-none">
                                                    <li class="btn btn-secondary btn-sm fs-12 dropdown_li">
                                                        <a class="dropdown-item fs-12 text-white drp" href="{{ route('user.viewProfile',['user_id'=> Crypt::encrypt($user->user_id) ]) }}">
                                                            <span class="nav-icon me-lg-1">
                                                                <i class="icon-md cil-magnifying-glass"></i>
                                                            </span>View User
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
                                        <div class="pagination users" id="pagination-links">
                                            {{ $users->appends(['user_search_data' => request('user_search_data')])->links() }}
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