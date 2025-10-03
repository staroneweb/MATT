@extends('admin.layouts.master')
@section('title', 'View Client')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="{{ route('client.clients') }}">Clients</a></li>
            <li class="breadcrumb-item active"><span>View Client</span></li>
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
                        <div class="row g-4 mb-4">
                            <div class="col-sm-6 col-xl-3">
                                <div class="card text-white userpic">
                                    <div class="card-body text-center p-4">
                                        <img src="{{ asset('images/' .$clientView->company_logo) }}"  width="100" class="box-shadow mb-2" />
                                        <div class="text-info fs-14">Company : {{ $clientView->company_name }}</div>    
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-9">
                            <div class="card userdet_card">
                                <div class="card-body pb-0 justify-content-between align-items-start">
                                <div>
                                    <table class="table">
                                        <!--tr>
                                            <td class="text-white user_clr1 fs-16">Company</td>
                                            <td class="text-white user_clr1 fs-16"><i class="fa fa-university" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Company" ></i></td>
                                            <td class="text-dark user_clr1_light fs-14">{{ $clientView->company_name }}</td>
                                        </tr-->

                                        <tr>
                                            <td class="text-white user_clr2 fs-16">Client Name</td>
                                            <td class="text-white user_clr2 fs-16 text-center"><i class="fa fa-user" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Client Name"></i></td>
                                            <td class="text-dark user_clr2_light fs-14">{{ $clientView->client_name }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr3 fs-16">Email</td>
                                            <td class="text-white user_clr3 fs-16 text-center"><i class="fa fa-envelope" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Email" ></i></td>
                                            <td class="text-dark user_clr3_light fs-14">{{ $clientView->email }}
                                        <tr>
                                            <td class="text-white user_clr4 fs-16">Contact No</td>
                                            <td class="text-white user_clr4 fs-16 text-center"><i class="fa fa-phone" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Contact No"></i></td>
                                            <td class="text-dark user_clr4_light fs-14">{{ $clientView->contact_no ? $clientView->contact_no : '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr5 fs-16">Client Status</td>
                                            <td class="text-white user_clr5 fs-16 text-center"><i class="fa fa-toggle-on" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Active"></i><br/><i class="fa fa-toggle-off" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Inactive"></i></td>
                                            <td class="text-dark user_clr5_light fs-14">
                                            @if($clientView->client_status==1)
                                                Active
                                            @else
                                                Inactive
                                            @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr6 fs-16">Created By</td>
                                            <td class="text-white user_clr6 fs-16 text-center"><i class="fa fa-user" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Created By"></i></td>
                                            <td class="text-dark user_clr6_light fs-14">{{ $clientView->creator->name }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr7 fs-16">Created On</td>
                                            <td class="text-white user_clr7 fs-16 text-center"><i class="fa fa-calendar-plus" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Created On"></i></td>
                                            <td class="text-dark user_clr7_light fs-14">{{ $clientView->created_on ? \Carbon\Carbon::parse($clientView->created_on)->format('d-m-Y H:i:s') : '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr8 fs-16">Updated By</td>
                                            <td class="text-white user_clr8 fs-16 text-center"><i class="fa fa-pencil-square" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Updated By"></i></td>
                                            <td class="text-dark user_clr8_light fs-14">{{ $clientView->updated_by ? $clientView->updater->name : '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td class="text-white user_clr9 fs-16">Updated On</td>
                                            <td class="text-white user_clr9 fs-16 text-center"><i class="fa fa-calendar-check" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Updated On"></i></td>
                                            <td class="text-dark user_clr9_light fs-14">{{ $clientView->updated_on ? \Carbon\Carbon::parse($clientView->updated_on)->format('d-m-Y H:i:s') : '-' }}</td>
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