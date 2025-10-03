@extends('admin.layouts.master')
@section('title', 'View User')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.users') }}">Users</a></li>
            <li class="breadcrumb-item active"><span>View User</span></li>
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
                            <li class="breadcrumb-item active"><a href="#" class="text-decoration-none text-blue">My Profile</a></li>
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
                    <div class="card-body">
                        <div class="row g-4 mb-0">
                            <div class="col-sm-6 col-xl-3">
                                <div class="card text-white userpic">
                                    <div class="card-body text-center p-4">
                                        <img src="{{ asset('images/' .$userView->user_photo) }}"  width="100" class="box-shadow mb-2" />
                                        <div class="text-info fs-14">{{ $userView->name }}</div>
                                        <div class="text-info fs-14">{{ '('.$userView->role->role_name.')' }}</div>

                                        <hr class="hr_cls" />
                                        <div class="text-secondary fs-12">Last Login : {{ \Carbon\Carbon::parse($userView->last_login)->format('d-m-Y H:i:s') }}</div>
                                        <div class="text-secondary fs-12">
                                            @if($userView->user_status==1)
                                                <div class="row">
                                                    <div class="col-3">
                                                        <div class="row">
                                                            <div class="avatar avatar-md ava_st">
                                                                <span class="avatar-status bg-success "></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-9">
                                                        <div class="row">
                                                            <div class="text-secondary fs-12 text-start">(Active User)</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                            <div class="row">
                                                    <div class="col-3">
                                                        <div class="row">
                                                            <div class="avatar avatar-md ava_st">
                                                                <span class="avatar-status bg-danger "></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-9">
                                                        <div class="row">
                                                            <div class="text-secondary fs-12 text-start">(Inactive User)</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                        </div>                                      

                                    </div>
                                    
                                </div>

                            {{--      @if($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') --}}
                                            @if($userSession['user']->user_id === $userView->user_id)
                                                
                                                <div class="row mt-2">
                                                    <div class="col-5 col-sm-5">
                                                        <a class="btn btn-dark btn-sm text-white fs-11 add_btn" href="{{ route('user.editProfile', ['user_id' => Crypt::encrypt($userSession['user']->user_id)] ) . '?from=myprofile' }}">       
                                                          
                                                                <i class="fa fa-pencil-square me-2"></i>Edit Profile
                                                        </a>
                                                    </div>
                                                    
                                                    <div class="col-7 col-sm-7">
                                                        <a class="btn btn-secondary btn-sm text-white fs-11" href="{{ route('changePassword',['user_id'=>Crypt::encrypt($userView->user_id)]) }}">         
                                                            <i class="fa fa-lock me-2"></i>Change Password
                                                        </a>
                                                    </div>
                                                </div>
                                                    
                                            @endif
                                    {{-- @endif  --}}    
                            </div>
                            <!-- /.col-->
                            <div class="col-sm-6 col-xl-9">
                            <div class="card userdet_card">
                                <div class="card-body pb-0 justify-content-between align-items-start">
                                <div>
                                    <table class="table mb-0">
                                        <tr>
                                            <td class="text-white user_clr1 fs-16">Email</td>
                                            <td class="text-white user_clr1 fs-16 text-center"><i class="fa fa-envelope" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Email"></i></td>
                                            <td class="text-dark user_clr1_light fs-14">{{ $userView->email }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr2 fs-16">Password</td>
                                            <td class="text-white user_clr2 fs-16 text-center"><i class="fa fa-lock" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Password"></i></td>
                                            <td class="text-dark user_clr2_light fs-14">{{ $userView->dec_pwd }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr3 fs-16">Gender</td>
                                            <td class="text-white user_clr3 fs-16 text-center"><i class="fa fa-female" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Gender"></i><i class="fa fa-male"></i></td>
                                            <td class="text-dark user_clr3_light fs-14">
                                                @if($userView->gender == 'M')
                                                    Male
                                                @else
                                                    Female
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr4 fs-16">Contact No</td>
                                            <td class="text-white user_clr4 fs-16 text-center"><i class="fa fa-phone" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Contact No"></i></td>
                                            <td class="text-dark user_clr4_light fs-14">{{ $userView->contact_no ? $userView->contact_no : '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr5 fs-16">Birthdate</td>
                                            <td class="text-white user_clr5 fs-16 text-center"><i class="fa fa-birthday-cake" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Birthdate"></i></td>
                                            <td class="text-dark user_clr5_light fs-14">{{ $userView->DOB ? \Carbon\Carbon::parse($userView->DOB)->format('d-m-Y') : '-'}}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr6 fs-16">Joining Date</td>
                                            <td class="text-white user_clr6 fs-16 text-center"><i class="fa fa-calendar" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Joining Date"></i></td>
                                            <td class="text-dark user_clr6_light fs-14">{{ $userView->DOJ ? \Carbon\Carbon::parse($userView->DOJ)->format('d-m-Y') : '-'}}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr7 fs-16">Created By</td>
                                            <td class="text-white user_clr7 fs-16 text-center"><i class="fa fa-user" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Created By"></i></td>
                                            <td class="text-dark user_clr7_light fs-14">{{ $userView->creator->name }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr8 fs-16">Created On</td>
                                            <td class="text-white user_clr8 fs-16 text-center"><i class="fa fa-calendar-plus" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Created On"></i></td>
                                            <td class="text-dark user_clr8_light fs-14">{{ $userView->created_on ? \Carbon\Carbon::parse($userView->created_on)->format('d-m-Y H:i:s') : '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr9 fs-16">Updated By</td>
                                            <td class="text-white user_clr9 fs-16 text-center"><i class="fa fa-pencil-square" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Updated By"></i></td>
                                            <td class="text-dark user_clr9_light fs-14">{{ $userView->updated_by ? $userView->updater->name : '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr10 fs-16">Updated On</td>
                                            <td class="text-white user_clr10 fs-16 text-center"><i class="fa fa-calendar-check" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Updated On"></i></td>
                                            <td class="text-dark user_clr10_light fs-14">{{ $userView->updated_on ? \Carbon\Carbon::parse($userView->updated_on)->format('d-m-Y H:i:s') : '-' }}</td>
                                        </tr>
                                    </table>                                 
                                </div>                                
                            </div>
                                
                                </div>
                            </div>
                            <!-- /.col-->
                        </div>
                    </div>                        
                </div>
            </div>
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection