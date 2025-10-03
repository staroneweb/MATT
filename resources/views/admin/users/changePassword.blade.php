@extends('admin.layouts.master')
@section('title', 'Change Password')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active"><span>Change Password</span></li>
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
                            <li class="breadcrumb-item active"><a href="#" class="text-decoration-none text-blue">Change Password</a></li>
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
                <div class="mb-4">                
                    <div class="card-body">                        
                        <div class="row">
                            <div class="">
                                <div class="border-wrapper-cp bg-white mx-4">
                                    <form method="POST" action="{{ route('changePassword',['user_id'=>Crypt::encrypt($userSession['user']->user_id)] ) }}" id="changePasswordForm">
                                    @csrf
                                        @php $sess_userID = $userSession['user']->user_id; @endphp
                                        <input type="hidden" name="hidd_user_id" id="hidd_user_id" value="{{ Crypt::encrypt($sess_userID) }}" />
                                        <div class="row pt-5 pe-5 px-5">                                      
                                            <div class="mb-3 row">
                                                <label class="col-sm-3 col-form-label fs-14" for="old_password">Old Password<span class="text-danger fs-14">*</span></label>
                                                <div class="col-sm-9">
                                                    <input type="password" class="form-control fs-14" id="old_password" name="old_password" />
                                                    <div class="text-danger fs-12" id="OldPasswordError" >@error('old_password'){{$message}}@enderror</div>
                                                </div>
                                            </div>

                                            <div class="mb-3 row">
                                                <label class="col-sm-3 col-form-label fs-14" for="new_password">New Password<span class="text-danger fs-14">*</span></label>
                                                <div class="col-sm-9">
                                                    <input type="password" class="form-control fs-14" id="new_password" name="new_password" />
                                                    <div class="text-danger fs-12" id="NewPasswordError">@error('new_password'){{$message}}@enderror</div>
                                                </div>
                                            </div>

                                            <div class="mb-3 row">
                                                <label class="col-sm-3 col-form-label fs-14" for="new_password_confirmation">Confirm Password<span class="text-danger fs-14">*</span></label>
                                                <div class="col-sm-9">
                                                    <input type="password" class="form-control fs-14" id="new_password_confirmation" name="new_password_confirmation" />
                                                    <div class="text-danger fs-12" id="ConfirmPasswordError">@error('new_password_confirmation'){{$message}}@enderror</div>
                                                </div>
                                            </div>


                                        </div>

                                        <div class="row me-5 mb-1 p-4">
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
                                    </form>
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