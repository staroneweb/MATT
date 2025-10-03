@extends('admin.layouts.master')
@section('title', 'Edit User')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.users') }}">Users</a></li>
            <li class="breadcrumb-item active"><span>Edit User</span></li>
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
                        <form method="POST" action="{{ route('user.editProfile', ['user_id' => Crypt::encrypt($userEdit->user_id)]) }}" id="editUserForm" enctype="multipart/form-data">
                        @csrf
                            <input type="hidden" name="redirect_to" value="{{ $redirect_to }}">
                            <div class="row"> 
                                <div class="col-md-6">   
                                    <div class="row">                                                  
                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="role_id">Role<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-9">
                                                <select class="form-select fs-14" name="role_id">
                                                    <option value="">Select Role</option>
                                                    @foreach($activeRoles as $activerole)
                                                        <option value="{{ $activerole->role_id }}" {{ $activerole->role_id == $userEdit->role_id ? 'selected' : '' }}>{{ $activerole->role_name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger fs-12 font-500" id="RoleNameError">@error('role_id'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="name">Name<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control fs-14" id="name" name="name" value="{{ $userEdit->name }}" />
                                                <span class="text-danger fs-12 font-500" id="NameError">@error('name'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="email">Email<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-9">
                                                <input type="eamil" class="form-control fs-14" id="email" name="email" value="{{ $userEdit->email }}" />
                                                <span class="text-danger fs-12 font-500" id="EmailError">@error('email'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-from-label fs-14" for="gender">Gender<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-9">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" id="inlineRadio1" type="radio" name="gender" value="M" {{ $userEdit->gender == 'M' ? 'checked' : '' }}>
                                                    <label class="form-check-label fs-14" for="inlineRadio1">Male</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" id="inlineRadio2" type="radio" name="gender" value="F" {{ $userEdit->gender == 'F' ? 'checked' : '' }}>
                                                    <label class="form-check-label fs-14" for="inlineRadio2">Female</label>
                                                </div>
                                                <span class="text-danger fs-12 font-500" id="GenderError">@error('gender'){{$message}}@enderror</span>
                                            </div>
                                        </div>                                  

                                        <div class="mb-3 row">                                            
                                            <div class="col-sm-3">
                                                <label class="form-check-label fs-14" for="flexSwitchCheckChecked">Active User?</label>
                                            </div>
                                            <div class="col-sm-9 form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" name="user_status" {{ $userEdit->user_status ? 'checked' : '' }}>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="contact_no">Contact No</label>
                                            <div class="col-sm-9">
                                                <input type="number" class="form-control fs-14" id="contact_no" name="contact_no" value="{{ $userEdit->contact_no }}" />
                                            </div>
                                        </div>     

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="contact_no">Date Of Birth</label>
                                            <div class="col-sm-9">
                                                <input type="date" class="form-control fs-14" id="DOB" name="DOB" value="{{ $userEdit->DOB }}" />
                                            </div>
                                        </div> 

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="contact_no">Date Of Joining</label>
                                            <div class="col-sm-9">
                                                <input type="date" class="form-control fs-14" id="DOJ" name="DOJ" value="{{ $userEdit->DOJ }}" />
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-3 col-form-label fs-14" for="user_photo">User Photo</label>
                                            <div class="col-sm-9">
                                                <img src="{{ asset('images/' .$userEdit->user_photo) }}" height="100" width="100" class="box-shadow mb-2" />
                                                <input type="hidden" name="hidden_user_photo" id="hidden_user_photo" value="{{ asset('images/' .$userEdit->user_photo) }}" />
                                                <input type="file" class="form-control form-control-sm" id="user_photo" name="user_photo">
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