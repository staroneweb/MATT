@extends('admin.layouts.master')
@section('title', 'Executions')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><span>Execution Management</span></li>
            <li class="breadcrumb-item active"><span>Executions</span></li>
        </ol>
    </nav>
</div>
@endif
</header>
<div class="body flex-grow-1"> 
    <div class="container-flauid px-5 mx-3">
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-2 user_breadcrumbs">                
                    <div class="card-body pb-2 pt-2 px-3">   
                        <div class="row">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb my-0 fs-13">
                                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-dark">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Execution Management</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Executions</span></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-flauid px-5 mx-3">
        <div class="row">
            <div class="col-6 col-sm-6 mb-2">
                <div class="card box-shadow">
                    <div class="card-header dark-header text-white fs-15"><span class="mt-1">Execution(s) - <span class="badge red-badge text-white font-500 radius-4">Fail</span> </span><span class="badge lavendar_td rounded-pill radius-4 float-end fs-10 mt-1 text-dark" style="padding: 1% 2% 1% 2%;">{{ $failExecutionCounts }}</span></div>

                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Officiis recusandae perspiciatis libero fugit porro laudantium tenetur reiciendis, eligendi eum consequatur error iure ad iusto eaque quidem at id eius est!
                </div><!-- card box-shadow -->
            </div><!-- col-6 col-sm-6 mb-2 -->


            <div class="col-6 col-sm-6 mb-2">
                <div class="card box-shadow">
                    <div class="card-header dark-header text-white fs-15"><span class="mt-1">Execution(s) - <span class="badge green-badge text-white font-500 radius-4">Pass</span> </span><span class="badge lavendar_td rounded-pill radius-4 float-end fs-10 mt-1 text-dark" style="padding: 1% 2% 1% 2%;">{{ $passExecutionCounts }}</span></div>

                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Officiis recusandae perspiciatis libero fugit porro laudantium tenetur reiciendis, eligendi eum consequatur error iure ad iusto eaque quidem at id eius est!
                </div><!-- card box-shadow -->
            </div><!-- col-6 col-sm-6 mb-2 -->

        </div><!-- row -->
    </div><!-- container-flauid px-5 mx-3 / container-lg px-3 -->
</div><!-- body flex-grow-1 -->



@endsection