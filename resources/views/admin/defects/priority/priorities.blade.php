@extends('admin.layouts.master')
@section('title', 'Defect Priority')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a></li>
            <li class="breadcrumb-item"><a href="#">Defect Management</a></li>
            <li class="breadcrumb-item active"><span>Defect Priority</span></li>
        </ol>
    </nav>
</div>
</header>
<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">
            <form id="deleteDefectPriorityForm" method="POST" action="{{ route('defect.deleteDefectPriority') }}">
            @csrf
                <div class="card mb-4">                
                    <div class="card-body">         
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Defect Priority</span>
                            </div>
                            <div class="col-sm-6"></div>
                        </div>   
                        <hr/>               
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <!--div class="col-6"></div-->
                                    <div class="col-6 lh-2">
                                        <div class="tg-text text-secondary fs-12 font-600 lh totalDefectPriorities">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalDefectPriorities }}</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group row mb-2">                                
                                            <input type="text" class="form-control text-black fs-14" id="defect_priority_search_data" name="defect_priority_search_data" placeholder="Search" />                                
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row mb-1">
                                    <div class="text-end">
                                        <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                        <span class="addAccess display-none">
                                            <button class="btn btn-success btn-sm text-white fs-13 add_btn" type="button" data-coreui-toggle="modal" data-coreui-target="#labelModel_defect_priority">         
                                                <span class="nav-icon">
                                                    <i class="fa fa-plus"></i>
                                                </span>Add Defect Priority
                                            </button>
                                        </span>

                                        <div class="spinner-border text-danger access-spinner" role="status"></div>
			                            <span class="deleteAccess display-none">
                                            <button type="submit" id="deleteSelectedDefectPriority" class="btn btn-danger btn-sm text-white fs-13">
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
                                    <th class="table_header font-600">Defect Priority</th>
                                    <th class="table_header font-600">Creation Details</th>            
                                    <th class="table_header font-600">Updation Details</th>
                                    <th class="table_header font-600">Action</th>
                                </tr>
                                </thead>
                                <tbody id="def-priority-data">
                                @if(count($defect_priorities)==0)
                                    <tr class="text-center fs-12">
                                        <td colspan="5" class="text-danger">No Data Available.</td>
                                    </tr>
                                @else
                                @foreach($defect_priorities as $defect_priority)
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            <input class="form-check-input no-radius select-item" type="checkbox" name="defect_pri_ids[]" value="{{ Crypt::encrypt($defect_priority->defect_pri_id) }}"><label class="form-check-label" for="flexCheckDefault"></label>
                                        </td>                                    
                                        <td class="fs-12 text-uppercase">
                                            <div class="">{{ $defect_priority->defect_priority }}</div>
                                        </td>
                                        <td>
                                            <div class="small text-body-secondary fs-13">
                                            @if(!empty($defect_priority->created_on))
                                                {{ \Carbon\Carbon::parse($defect_priority->created_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                Created By : {{ $defect_priority->creator->name }}
                                            </div>
                                        </td>
                                        <td>
                                        <div class="small text-body-secondary fs-13">
                                            @if(!empty($defect_priority->updated_on))
                                                {{ \Carbon\Carbon::parse($defect_priority->updated_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                @if(!empty($defect_priority->updated_by))
                                                Updated By : {{ $defect_priority->updater->name }}
                                                @else
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div>
                                            <span class="editAccess display-none">
                                                <a href="#" class="btn btn-info btn-sm text-white fs-12 edit-defect-priority-label" data-id="{{ $defect_priority->defect_pri_id }}">                                
                                                    <span class="nav-icon">
                                                        <i class="icon-md cil-pencil"></i>
                                                    </span>
                                                </a>    
                                            </span>                                        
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
                                        <div class="pagination defect_priority" id="pagination-links">
                                            {{ $defect_priorities->appends(['defect_priority_search_data' => request('defect_priority_search_data')])->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <form method="POST" action="{{ route('defect.addDefectPriority') }}" id="addDefectPriorityForm" >
            @csrf 
                <div class="modal fade" id="labelModel_defect_priority" tabindex="-1" aria-labelledby="labelModel_defect_priority" aria-hidden="true" style="display: none;">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-secondary text-white p-2">
                                <h5 class="modal-title fs-16 ms-2" id="labelModel">Add Defect Priority</h5>
                                <button class="btn-close fs-12 text-white" type="button" data-coreui-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">                                                    
                                <div class="mb-3 row">
                                    <label class="col-sm-4 col-form-label fs-14" for="defect_priority">Defect Priority<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control fs-14" id="defect_priority" name="defect_priority" />
                                        <span class="text-danger fs-12" id="DefPriorityError">@error('defect_priority'){{$message}}@enderror</span>
                                    </div>
                                </div>                            
                            </div>
                            <div class="modal-footer">
                                <div class="row">
                                    <div id="loader" class="spinner_loader display-none">
                                        <span class="spinner float-start col-3"></span>
                                        <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
                                <button class="btn btn-sm btn-dark savebtn" type="submit">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>   
            
            
            <!-- Bootstrap Modal -->
            <form method="POST" id="editDefectPriorityForm">
            @csrf
            <div class="modal fade" id="editDefectPriorityModal" tabindex="-1" aria-labelledby="editDefectPriorityModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content position-relative">
                        <!-- Loader Overlay -->
                        <div class="loader-overlay display-none" id="modalLoader">
                            <div class="loader-content">
                                <span class="spinner-border load-border spinner-border-sm text-dark" role="status" aria-hidden="true"></span>
                                <span class="ms-2 text-dark fs-12">Loading data...</span>
                            </div>
                        </div>
                        <!-- Loader Overlay ends -->
                        <div class="modal-header bg-secondary text-white p-2">
                            <h5 class="modal-title fs-16 ms-2" id="editDefectPriorityModalLabel">Edit Defect Priority</h5>
                            <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">                          
                            <div class="mb-3 row">
                                <label class="col-sm-4 col-form-label fs-14" for="defect_priority_edit">Defect Priority<span class="text-danger fs-14">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control fs-14" id="defect_priority_edit" name="defect_priority_edit" />
                                    <span class="text-danger fs-12" id="DefectEditPriorityError">@error('defect_priority'){{$message}}@enderror</span>
                                </div>
                            </div> 
                        </div>
                        <div class="modal-footer">
                            <div class="row">
                                <div id="loader" class="spinner_loader display-none">
                                    <span class="spinner float-start col-3"></span>
                                    <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
                            <button class="btn btn-sm btn-dark savebtn" type="submit">Save</button>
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