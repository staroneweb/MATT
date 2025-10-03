@extends('admin.layouts.master')
@section('title', 'Summerized Report')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="#">Report Management</a></li>
            <li class="breadcrumb-item active"><span>Summerized Report</span></li>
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
                                    <li class="breadcrumb-item"><a href="#">Masters</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Report Management</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Summerized Report</span></li>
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
                <div class="card mb-1 white-bg box-shadow">               
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Summerized Report</span>
                            </div>
                            <div class="col-sm-6"></div>
                        </div>   
                        <hr/>    
                                   
                        @csrf   
                        <div class="row mb-2">            
                            <div class="col-4 col-sm-4"></div>   
                            <div class="col-4 col-sm-4">
                                <select class="form-select select2 fs-12" name="company_name" id="company_name">
                                    <option value="">Select Company</option>
                                    @foreach($clients as $comp)
                                        <option value="{{ $comp->client_id }}">{{ $comp->company_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-2 col-sm-2">
                                <button class="btn btn-dark btn-sm text-white fs-12 add_btn gen_rep_summerized" type="submit" name="save" value="Generate Report" onclick="generateReport_summerized()">Generate</button>

                                <div class="spinner-border spinner-border-sm summerized_report_spinner" role="status"><span class="visually-hidden">Loading...</span></div>
                            </div> 
                            
                            <div class="col-2 col-sm-2 text-end ">
                                <a class="btn btn-danger btn-sm text-white fs-18 summerized-pdf-button display-none" onclick="generateSummerizedReportPDF()" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Download PDF"><i class="fa fa-file-pdf"></i></a>
                            </div>
                        </div><!-- row mb-2 -->
                        
                    </div><!-- card-body -->
                </div><!-- card mb-4 white-bg -->    
                
                <div class="card mb-2 white-bg box-shadow">
                    <div class="card-body summerized_rep_data_div">                        
                    </div><!-- card-body -->
                </div><!-- card mb-4 white-bg -->

            </div><!-- col-md-12 -->
        </div><!-- row -->
    </div><!-- container-flauid px-5 mx-3 / container-lg px-3 -->
</div><!-- body flex-grow-1 -->
@endsection