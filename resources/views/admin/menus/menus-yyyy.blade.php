@extends('admin.layouts.master')
@section('title', 'Menus')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="#">Menu Settings</a></li>
            <li class="breadcrumb-item active"><span>Menus</span></li>
        </ol>
    </nav>
</div>
</header>
<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">
            <form id="deleteMenuForm" method="POST" action="{{ route('menu.deleteMenu') }}">
            @csrf
                <div class="card mb-4">                
                    <div class="card-body">                        
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <!--div class="col-6"></div-->
                                    <div class="col-6 lh-2">
                                        <div class="tg-text text-secondary fs-12 font-600 lh totalMenus">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalMenus }}</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group row mb-2">                                
                                            <input type="text" class="form-control text-black fs-14" id="menu_search_data" name="menu_search_data" placeholder="Search" />                                
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row mb-1">
                                    <div class="text-end">
                                        <!--a class="btn btn-primary btn-sm text-white fs-13 mx-1" href="{{ route('submenu.submenus') }}">                                
                                            <span class="nav-icon">
                                                <i class="fa fa-list-ol"></i>
                                            </span>Submenus <span class="badge badge-sm fs-10 ms-2 lp-badge ms-auto">{{ $submenuCount }}</span>
                                        </a-->
                                        <div class="spinner-border text-danger access-spinner" role="status"></div>
                                        <span class="deleteAccess display-none">
                                            <button type="submit" id="deleteSelectedMenus" class="btn btn-danger btn-sm text-white fs-13">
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
                                    <!--th class="table_header font-600">Menu Label</th-->
                                    <th class="table_header font-600">Menu</th>
                                    <th class="table_header font-600">Menu Icon</th>
                                    <th class="table_header font-600">Menu Order</th>
                                    <th class="table_header font-600">Menu Published</th>
                                    <th class="table_header font-600">Only Admin Access</th>
                                    <th class="table_header font-600">Creation Details</th>                                    
                                    <th class="table_header font-600">Updation Details</th>
                                    <!--th class="table_header font-600">Action</th-->
                                </tr>
                                </thead>
                                <tbody id="menu-data">

                                @if($menuLabels->isEmpty())
                                    <tr class="text-center fs-12">
                                        <td colspan="8" class="text-danger">No Data Available.</td>
                                    </tr>
                                @else
                                        @foreach($menuLabels as $menuLabel)
                                            @php
                                                $menucounts = $menuLabel->menus->count();
                                            @endphp
                                            <tr class="align-middle">
                                                <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                                    <div class="mx-2 teal-green">
                                                        <span class="align-middle">{{ $menuLabel->menu_label }}</span>
                                                        <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">
                                                            {{ $menucounts }}
                                                        </span>
                                                        <span class="float-end text-capitalize fs-12 text-dark my-1">
                                                            Menu<span class="text-lowercase"> (s) : </span>
                                                        </span>

                                                        <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>

                                                        @if($menucounts == 0)
                                                        <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                                        <span class="addAccess display-none">
                                                            <a href="{{ route('menu.addMenu', ['menu_label_id' => $menuLabel->menu_label_id]) }}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                                    <span class="nav-icon me-1">
                                                                        <i class="fa fa-plus fs-14"></i>
                                                                    </span>Add Menu (s)
                                                                </a>
                                                        </span>
                                                        @else
                                                        <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                        <span class="editAccess display-none">
                                                            <a href="{{ route('menu.editMenu', ['menu_label_id' => $menuLabel->menu_label_id]) }}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                                <span class="nav-icon me-1">
                                                                    <i class="fa fa-pencil-square fs-14"></i>
                                                                </span>Edit Menu (s)
                                                            </a>
                                                        </span>
                                                        @endif
                                                        
                                                    </div>
                                                </td>
                                            </tr>
                                            @foreach($menuLabel->menus as $menu)
                                                <tr class="align-middle">
                                                    <td class="text-center">
                                                        <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="{{ Crypt::encrypt($menu->menu_id) }}">
                                                        <label class="form-check-label" for="flexCheckDefault"></label>
                                                    </td>
                                                    <td class="fs-12">
                                                        <div class="">{{ $menu->menu_title }}</div>
                                                    </td>
                                                    <td class="text-nowrap fs-16 text-center text-secondary">
                                                        <i class="{{ $menu->menu_icon }}"></i>
                                                    </td>
                                                    <td class="fs-12 text-center">
                                                        {{ $menu->menu_order }}
                                                    </td>
                                                    <td class="text-center">
                                                        @if($menu->publish_menu == 1)
                                                            <span class="nav-icon fs-20">
                                                                <i class="fa fa-check text-success"></i>
                                                            </span>
                                                        @else
                                                            <span class="nav-icon fs-20">
                                                                <i class="fa fa-times text-danger"></i>
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if($menu->only_admin_menu == 1)
                                                            <span class="nav-icon fs-20">
                                                                <i class="fa fa-check text-success"></i>
                                                            </span>
                                                        @else
                                                            <span class="nav-icon fs-20">
                                                                <i class="fa fa-times text-danger"></i>
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="small text-body-secondary fs-13">
                                                            @if(!empty($menu->created_on))
                                                                {{ \Carbon\Carbon::parse($menu->created_on)->format('d-m-Y H:i:s') }}
                                                            @else
                                                                -
                                                            @endif
                                                        </div>
                                                        <div class="fs-12 text-nowrap">
                                                            Created By : {{ $menu->created_by }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="small text-body-secondary fs-13">
                                                            @if(!empty($menu->updated_on))
                                                                {{ \Carbon\Carbon::parse($menu->updated_on)->format('d-m-Y H:i:s') }}
                                                            @else
                                                                -
                                                            @endif
                                                        </div>
                                                        <div class="fs-12 text-nowrap">
                                                            @if(!empty($menu->updated_by))
                                                                Updated By : {{ $menu->updated_by }}
                                                            @else
                                                            @endif
                                                        </div>
                                                    </td>
                                                    {{-- <td>
                                                          
                                                        @if($menu->submenus->isEmpty())
                                                            <a href="{{ route('submenu.addSubMenu', ['menu_id' => $menu->menu_id]) }}" class="btn btn-warning ms-1 btn-sm text-white fs-12" title="Add SubMenu(s)">
                                                                <span class="nav-icon">
                                                                    <i class="icon-md cil-plus"></i>
                                                                </span>SubMenu(s)
                                                            </a>
                                                        @else
                                                            <a href="{{ route('submenu.editSubMenu', ['menu_id' => $menu->menu_id]) }}" class="btn btn-secondary ms-1 btn-sm text-white fs-12" title="Edit SubMenu(s)">
                                                                <span class="nav-icon me-1">
                                                                    <i class="fa fa-pencil-square fs-16"></i>
                                                                </span>SubMenu(s)
                                                            </a>
                                                        @endif
                                                        
                                                    </td> --}}
                                                </tr>
                                        @endforeach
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
                                        <div class="pagination menus" id="pagination-links">
                                           {{ $menuLabels->appends(['menu_search_data' => request('menu_search_data')])->links() }}                              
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