
@extends('admin.layouts.master')
@section('title', 'Clients')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item active"><span>Clients</span></li>
        </ol>
    </nav>
</div>
</header>
<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">
            <form id="deleteCLientForm" method="POST" action="{{ route('client.deleteClient') }}">
            @csrf
                <div class="card mb-4">                
                    <div class="card-body">    
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Clients</span>
                            </div>
                            <div class="col-sm-6"></div>
                        </div>   
                        <hr/>                     
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <!--div class="col-6"></div-->
                                    <div class="col-6 lh-2">
                                        <div class="tg-text text-secondary fs-12 font-600 lh totalClients">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalClients }}</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group row mb-2">                                
                                            <input type="text" class="form-control text-black fs-14" id="client_search_data" name="client_search_data" placeholder="Search" />                                
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row mb-1">
                                    <div class="text-end">
                                        <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                        <span class="addAccess display-none">
                                            <a class="btn btn-success btn-sm text-white fs-13 mx-2 add_btn" href="{{ route('client.addClient') }}">                                
                                                <span class="nav-icon">
                                                    <i class="fa fa-plus"></i>
                                                </span>Add Client
                                            </a>
                                        </span>

                                        <div class="spinner-border text-danger access-spinner" role="status"></div>
                                        <span class="deleteAccess display-none">
                                            <button type="submit" id="deleteSelectedClients" class="btn btn-danger btn-sm text-white fs-13">
                                                <span class="nav-icon">
                                                    <i class="icon-md cil-trash"></i>
                                                </span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="row px-sm-2 my-sm-1">
                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show fs-14 mb-0" role="alert">
                                            {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    @if (session('info'))
                                        <div class="alert alert-info alert-dismissible fade show fs-14 mb-0" role="alert">
                                            {{ session('info') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    @if (session('danger'))
                                        <div class="alert alert-danger alert-dismissible fade show fs-14 mb-0" role="alert">
                                            {{ session('danger') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>                        
                    </div>                        

                    <div class="table-responsive px-sm-3">
                        <table class="table border" border="1">
                            <thead class="fw-semibold text-nowrap fs-12">
                                <tr class="align-middle">
                                    <th class="table_header text-center"></th>
                                    <th class="table_header font-600">Company Name</th>
                                    <th class="table_header font-600">Company Logo</th>
                                    <th class="table_header font-600">Client Name</th>
                                    <th class="table_header font-600">Contact No</th>
                                    <th class="table_header font-600">Client Status</th>
                                    <th class="table_header font-600">Creation Details</th>                                    
                                    <th class="table_header font-600">Updation Details</th>
                                    <th class="table_header font-600">Action</th>
                                </tr>
                                </thead>
                                <tbody id="client-data">
                                @if(count($clients)==0)
                                    <tr class="text-center fs-12">
                                        <td colspan="8" class="text-danger">No Data Available.</td>
                                    </tr>
                                @else
                                @foreach($clients as $client)
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            <input class="form-check-input no-radius select-item" type="checkbox" name="client_ids[]" value="{{ Crypt::encrypt($client->client_id) }}"><label class="form-check-label" for="flexCheckDefault"></label>
                                        </td>
                                        <td class="fs-12">
                                            <div class="">{{ $client->company_name }}</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('images/'.$client->company_logo) }}" alt="Client Photo"></div>
                                        </td>
                                        <td class="text-nowrap fs-12">
                                            {{ $client->client_name }}
                                        </td>

                                        <td class="text-nowrap fs-12">
                                            {{ $client->contact_no }}
                                        </td>

                                        <td class="text-center">                                            
                                            @if($client->client_status == 1)
                                                <span class="nav-icon fs-20">
                                                    <i class="icon-md cil-toggle-on text-success"></i>
                                                </span>                                            
                                            @else
                                                <span class="nav-icon fs-20">
                                                    <i class="icon-md cil-toggle-off text-secondary"></i>
                                                </span>                                                
                                            @endif
                                        </td>
                                        <td>
                                            <div class="small text-body-secondary fs-13">
                                            @if(!empty($client->created_on))
                                                {{ \Carbon\Carbon::parse($client->created_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                Created By : {{ $client->creator->name }}
                                            </div>
                                        </td>
                                        <td>
                                        <div class="small text-body-secondary fs-13">
                                            @if(!empty($client->updated_on))
                                                {{ \Carbon\Carbon::parse($client->updated_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                @if(!empty($client->updated_by))
                                                Updated By : {{ $client->updater->name }}
                                                @else
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <button class="btn btn-outline-info btn-sm text-white fs-12 dropdown-toggle dropdownbtn" type="button" data-coreui-toggle="dropdown" aria-expanded="false"></button>
                                            <ul class="dropdown-menu dropdown-menu-end drp-dwn border-none">
                                                <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <li class="btn btn-info btn-sm fs-12 dropdown_li">
                                                        <a class="dropdown-item fs-12 text-white drp" href="{{ route('client.editClient',['client_id'=> Crypt::encrypt($client->client_id)]) }}">
                                                            <span class="nav-icon me-lg-1">
                                                                <i class="icon-md cil-pencil"></i>
                                                            </span>Edit Client
                                                        </a>
                                                    </li>
                                                </span>
                                                <li><hr class="dropdown-divider"></li>

                                                <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                                <span class="viewAccess display-none">
                                                    <li class="btn btn-secondary btn-sm fs-12 dropdown_li">
                                                        <a class="dropdown-item fs-12 text-white drp" href="{{ route('client.viewClient',['client_id'=> Crypt::encrypt($client->client_id)]) }}">
                                                            <span class="nav-icon me-lg-1">
                                                                <i class="icon-md cil-magnifying-glass"></i>
                                                            </span>View Client
                                                        </a>
                                                    </li>
                                                </span>
                                            </ul>
                                        </td>
                                    </tr>                                  
                                @endforeach                                
                                @endif
                            </tbody>                            
                        </table>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-6"></div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="pagination clients" id="pagination-links">
                                            {{ $clients->appends(['client_search_data' => request('client_search_data')])->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            </div>
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection