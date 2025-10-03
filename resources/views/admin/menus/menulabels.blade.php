@extends('admin.layouts.master')
@section('title', 'MenuLabels')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Configuration</a></li>
            <li class="breadcrumb-item"><a href="#">Menu Settings</a></li>
            <li class="breadcrumb-item active"><span>MenuLabels</span></li>
        </ol>
    </nav>
</div>
</header>
<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">
            <form id="deleteMenuLabelForm" method="POST" action="{{ route('menulabel.deleteMenuLabel') }}">
            @csrf
                <div class="card mb-4">                
                    <div class="card-body">  
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="text-dark fs-16">Menu Settings</span>
                            </div>
                            <div class="col-sm-6"></div>
                        </div>   
                        <hr/>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <!--div class="col-6"></div-->
                                    <div class="col-6 lh-2">
                                        <div class="tg-text text-secondary fs-12 font-600 lh totalMenulabels">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalMenulabels }}</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group row mb-2">                                
                                            <input type="text" class="form-control text-black fs-14" id="menulabel_search_data" name="menulabel_search_data" placeholder="Search" />                                
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row mb-1">
                                    <div class="text-end">
                                        <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                        <span class="addAccess display-none">
                                            <button class="btn btn-success btn-sm text-white add_btn fs-13" type="button" data-coreui-toggle="modal" data-coreui-target="#labelModel">                      
                                                <span class="nav-icon">
                                                    <!--i class="icon-md cil-plus"></i-->
                                                    <i class="fa fa-plus"></i>
                                                </span>Add Menu Label
                                            </button>
                                        </span> 

                                        <div class="spinner-border text-danger access-spinner" role="status"></div>
                                        <span class="deleteAccess display-none">
                                            <!--a class="btn btn-primary btn-sm text-white mx-1 fs-13" href="{{ route('menu.menus') }}">                                
                                                <span class="nav-icon">
                                                    <i class="fa fa-list"></i>
                                                </span>Menus <span class="badge badge-sm fs-10 ms-2 lp-badge ms-auto">{{ $menuCount }}</span>
                                            </a-->

                                            <button type="submit" id="deleteSelectedMenusLabels" class="btn btn-danger btn-sm text-white fs-13" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Delete Menu Label">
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
                                    <th class="table_header font-600">Menu Label</th>
                                    <th class="table_header font-600">Total Menu(s)</th>
                                    <th class="table_header font-600">Creation Details</th>            
                                    <th class="table_header font-600">Updation Details</th>
                                    <th class="table_header font-600">Action</th>
                                </tr>
                                </thead>
                                <tbody id="menulbl-data">
                                @if(count($menuslabels)==0)
                                    <tr class="text-center fs-12">
                                        <td colspan="6" class="text-danger">No Data Available.</td>
                                    </tr>
                                @else
                                @foreach($menuslabels as $menulbl)
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            <input class="form-check-input no-radius select-item" type="checkbox" name="menu_label_ids[]" value="{{ Crypt::encrypt($menulbl->menu_label_id) }}"><label class="form-check-label" for="flexCheckDefault"></label>
                                        </td>                                    
                                        <td class="fs-12 text-uppercase">
                                            <div class="">{{ $menulbl->menu_label }}</div>
                                        </td>
                                        <td class="fs-12 text-center">
                                            @if(!empty($menus))
                                            <div class="">0</div> 
                                            @else
                                                <div class="">{{ $menulbl->menus_count }}</div> 
                                            @endif                
                                        </td>
                                        <td>
                                            <div class="small text-body-secondary fs-13">
                                            @if(!empty($menulbl->created_on))
                                                {{ \Carbon\Carbon::parse($menulbl->created_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                Created By : {{ $menulbl->creator->name }}
                                            </div>
                                        </td>
                                        <td>
                                        <div class="small text-body-secondary fs-13">
                                            @if(!empty($menulbl->updated_on))
                                                {{ \Carbon\Carbon::parse($menulbl->updated_on)->format('d-m-Y H:i:s') }}
                                            @else
                                                -
                                            @endif
                                            </div>
                                            <div class="fs-12 text-nowrap">
                                                @if(!empty($menulbl->updated_by))
                                                Updated By : {{ $menulbl->updater->name }}
                                                @else
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div>
                                            <span class="editAccess display-none">
                                                <a href="#" class="btn btn-info btn-sm text-white fs-12 edit-menu-label" data-id="{{ $menulbl->menu_label_id }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Edit Menu Label">                                
                                                    <span class="nav-icon">
                                                        <i class="icon-md cil-pencil"></i>
                                                    </span>
                                                </a>
                                            </span>
                                            {{--  
                                            @if ($menulbl->menus->isEmpty())
                                                <a href="{{ route('menu.addMenu', ['menu_label_id' => $menulbl->menu_label_id]) }}" class="btn btn-warning ms-1 btn-sm text-white fs-12">
                                                    <span class="nav-icon">
                                                        <!--i class="icon-md cil-plus"></i-->
                                                        <i class="fa fa-plus fs-14"></i>
                                                    </span>Add Menu (s)
                                                </a>
                                            @else
                                                <a href="{{ route('menu.editMenu', ['menu_label_id' => $menulbl->menu_label_id]) }}" class="btn btn-secondary ms-1 btn-sm text-white fs-12">
                                                    <span class="nav-icon me-1">
                                                        <i class="fa fa-pencil-square fs-16"></i>
                                                    </span>Edit Menu (s)
                                                </a>
                                            @endif
                                            --}}                                            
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
                                        <div class="pagination menuslabels" id="pagination-links">
                                            {{ $menuslabels->appends(['menulabel_search_data' => request('menulabel_search_data')])->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <form method="POST" action="{{ route('menulabel.addMenuLabel') }}" id="addMenuLabelForm" >
            @csrf 
                <div class="modal fade" id="labelModel" tabindex="-1" aria-labelledby="labelModel" aria-hidden="true" style="display: none;">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-secondary text-white p-2">
                                <h5 class="modal-title fs-16 ms-2" id="labelModel">Add Menu Label</h5>
                                <button class="btn-close fs-12 text-white" type="button" data-coreui-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">                                                    
                                <div class="mb-3 row">
                                    <label class="col-sm-4 col-form-label fs-14" for="menu_label">Menu Label<span class="text-danger fs-14">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control fs-14" id="menu_label" name="menu_label" />
                                        <span class="text-danger fs-12" id="MenuLabelNameError">@error('menu_label'){{$message}}@enderror</span>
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
            <form method="POST" id="editMenuLabelForm">
            @csrf
            <div class="modal fade" id="editMenuLabelModal" tabindex="-1" aria-labelledby="editMenuLabelModalLabel" aria-hidden="true">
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
                            <h5 class="modal-title fs-16 ms-2" id="editMenuLabelModalLabel">Edit Menu Label</h5>
                            <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">                          
                            <div class="mb-3 row">
                                <label class="col-sm-4 col-form-label fs-14" for="menuLabel">Menu Label<span class="text-danger fs-14">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control fs-14" id="menuLabel" name="MenuLabel" />
                                    <span class="text-danger fs-12" id="MenuLabelNameEditError">@error('menu_label'){{$message}}@enderror</span>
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