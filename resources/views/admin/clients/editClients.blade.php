@extends('admin.layouts.master')
@section('title', 'Edit Client')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="{{ route('client.clients') }}">Clients</a></li>
            <li class="breadcrumb-item active"><span>Edit Client</span></li>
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
                            <form method="POST" action="{{ route('client.editClient', ['client_id' => Crypt::encrypt($clientEdit->client_id)]) }}" id="editClientForm" enctype="multipart/form-data">
                                @csrf                         
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label fs-14" for="company_name">Company Name<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control fs-14" id="company_name" name="company_name" value="{{ $clientEdit->company_name }}" />
                                        <span class="text-danger fs-12" id="CompanyNameError">@error('company_name'){{$message}}@enderror</span>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label fs-14" for="company_logo">Company Logo</label>
                                    <div class="col-sm-9">
                                        <img src="{{ asset('images/' .$clientEdit->company_logo) }}" height="100" width="100" class="box-shadow mb-2" />
                                        <input type="hidden" name="hidden_company_logo" id="hidden_company_logo" value="{{ asset('images/' .$clientEdit->company_logo) }}" />
                                        <input type="file" class="form-control form-control-sm" id="company_logo" name="company_logo">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label fs-14" for="client_name">Client Name<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control fs-14" id="client_name" name="client_name" value="{{ $clientEdit->client_name }}" />
                                        <span class="text-danger fs-12" id="ClientNameError">@error('client_name'){{$message}}@enderror</span>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label fs-14" for="email">Email<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="email" class="form-control fs-14" id="email" name="email" value="{{ $clientEdit->email }}" />
                                        <span class="text-danger fs-12" id="ClientEmailError">@error('email'){{$message}}@enderror</span>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label fs-14" for="contact_no">Contact No<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control fs-14" id="contact_no" name="contact_no" value="{{ $clientEdit->contact_no }}" />
                                        <span class="text-danger fs-12" id="ClientContactError">@error('contact_no'){{$message}}@enderror</span>
                                    </div>
                                </div>

                                <div class="mb-3 row">                                            
                                    <div class="col-sm-3">
                                        <label class="form-check-label fs-14" for="flexSwitchCheckChecked">Active Client?</label>
                                    </div>
                                    <div class="col-sm-9 form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" name="client_status" {{ $clientEdit->client_status ? 'checked' : '' }}>
                                    </div>
                                </div>                           

                                <div class="row">
                                    <div class="text-end">
                                        <div id="loader" class="spinner_loader display-none text-start">
                                            <span class="spinner float-start col-3"></span>
                                            <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                                        </div>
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
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection