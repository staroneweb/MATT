@extends('admin.layouts.master')
@section('title', 'MATT | Under Construction')
@section('content')

@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active"><a href="#">Under Development</a></li>
        </ol>
    </nav>
</div>
@endif
</header>
<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">
                <div class="mb-4">                
                    <div class="card-body">                        
                        <div class="row">
                            <div class="center-content">
                                <div class="border-wrapper">
                                    <img src="{{ asset('images/page-under-construction2.jpg') }}" height="260" width="465">
                                </div>
                            </div>
                            <center><p class="text-uppercase fs-36 color-grey">Page under development</p></center>
                        </div>                        
                    </div>               
                </div>
            </div>
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection