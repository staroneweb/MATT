@extends('admin.layouts.master')
@section('title', 'MATT | View Projects')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="#">Project Management</a></li>
            <li class="breadcrumb-item"><a href="{{ route('project.projects') }}">Projects</a></li>
            <li class="breadcrumb-item active"><span>View Project</span></li>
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
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Project Management</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('project.projects') }}">Projects</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">View Project</span></li>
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
                        <div class="row mb-4">
                            <div class="col-sm-12 ">
                            <div class="card userdet_card">
                                <div class="card-body pb-0 justify-content-between align-items-start">
                                <div>
                                    <table class="table">
                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr1' }} fs-16">Project Name</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr1' }} fs-16 text-center"><i class="fa fa-folder-open" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Project Name"></i></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr1_light' }}  fs-14">{{ $projectView->project_name }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr2' }} fs-16">Client Name</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr2' }} fs-16 text-center"><i class="fa fa-user" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Client Name"></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr2_light' }} fs-14">{{ $projectView->client->client_name }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr3' }} fs-16">Company Name</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr3' }} fs-16 text-center"><i class="fa fa-building" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Company Name"></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr3_light' }} fs-14">{{ $projectView->client->company_name }}
                                        </tr>

                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr4' }} fs-16">Project Description</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr4' }} fs-16 text-center"><i class="fa fa-file" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Project Description"></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr4_light' }} fs-14">{{ $projectView->project_desc ? $projectView->project_desc : '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr5' }} fs-16">Project Start Date</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr5' }} fs-16 text-center"><i class="fa fa-calendar" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Project Start Date"></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr5_light' }} fs-14">{{ $projectView->project_start_date ? \Carbon\Carbon::parse($projectView->project_start_date)->format('d-m-Y') : '-'}}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr10' }} fs-16">Project End Date</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr10' }} fs-16 text-center"><i class="fa fa-calendar" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Project End Date"></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr10_light' }} fs-14">{{ $projectView->project_end_date ? \Carbon\Carbon::parse($projectView->project_end_date)->format('d-m-Y') : '-'}}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr11' }} fs-16">Project Status</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr11' }} fs-16 text-center"><i class="fa fa-toggle-on" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Active"></i><br/><i class="fa fa-toggle-off" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Inactive"></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr11_light' }} fs-14">
                                            @if($projectView->project_status==1)
                                                Active
                                            @else
                                                Inactive
                                            @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr6' }} fs-16">Created By</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr6' }} fs-16 text-center"><i class="fa fa-user" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Created By"></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr6_light' }} fs-14">{{ $projectView->creator->name }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr7' }} fs-16">Created On</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr7' }} fs-16 text-center"><i class="fa fa-calendar-plus" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Created On"></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr7_light' }} fs-14">{{ $projectView->created_on ? \Carbon\Carbon::parse($projectView->created_on)->format('d-m-Y H:i:s') : '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr8' }}  fs-16">Updated By</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr8' }} fs-16 text-center"><i class="fa fa-pencil-square" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Updated By"></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr8_light' }} fs-14">{{ $projectView->updated_by ? $projectView->updater->name : '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr9' }} fs-16">Updated On</td>
                                            <td class="text-white {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant td_border' : 'user_clr9' }} fs-16 text-center"><i class="fa fa-calendar-check" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Updated On"></i></td>
                                            <td class="text-dark {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'light-purple blue-border-bottom' : 'user_clr9_light' }} fs-14">{{ $projectView->updated_on ? \Carbon\Carbon::parse($projectView->updated_on)->format('d-m-Y H:i:s') : '-' }}</td>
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