@extends('admin.layouts.master')
@section('title', 'Edit Role')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="{{ route('role.roles') }}">Roles</a></li>
            <li class="breadcrumb-item active"><span>Edit Role</span></li>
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
                        <div class="col-md-6">
                            <!--form method="POST" action="{{ route('role.editRole', ['role_id' => $roleEdit->role_id]) }}" id="editRoleForm" -->
                            <form method="POST" action="{{ route('role.editRole', ['role_id' => Crypt::encrypt($roleEdit->role_id) ]) }}" id="editRoleForm" >
                                @csrf                         
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label fs-14" for="role_name">Role<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control fs-14" id="role_name" name="role_name" value="{{ $roleEdit->role_name }}" />
                                        <span class="text-danger fs-12" id="RoleNameError">@error('role_name'){{$message}}@enderror</span>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label fs-14" for="role_description">Description</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control fs-14" id="role_description" name="role_description" rows="3" autocomplete="off" spellcheck="false">{{ $roleEdit->role_description }}</textarea>
                                    </div>
                                </div>

                                <div class="mb-3 row">                                    
                                    <div class="col-sm-3">
                                        <label class="form-check-label fs-14" for="flexSwitchCheckChecked">Active Role?</label>
                                    </div>
                                    <div class="col-sm-9 form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" name="role_status" {{ $roleEdit->role_status ? 'checked' : '' }}>
                                    </div>
                                </div>

                                <div class="row">
                                    <div id="loader" class="spinner_loader display-none text-start">
                                        <span class="spinner float-start col-3"></span>
                                        <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                                    </div>
                                    <div class="text-end">
                                        <button class="btn btn-dark text-white fs-14 savebtn" type="submit" name="save" value="save" value="save">                                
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
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection