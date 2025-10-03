@extends('admin.layouts.master')
@section('title', 'Submenus')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active"><span>Submenus</span></li>
        </ol>
    </nav>
</div>
</header>

<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">
                <form id="deleteSubMenuForm" method="POST" action="{{ route('submenu.deleteSubMenu') }}">
                    @csrf
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-6 lh-2">
                                            <div class="tg-text text-secondary fs-12 font-600 lh totalMenus">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalMenus }}</span></div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group row mb-2">
                                                <input type="text" class="form-control text-black fs-14" id="sub_menu_search_data" name="sub_menu_search_data" placeholder="Search" value="{{ request('sub_menu_search_data') }}" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="row mb-1">
                                        <div class="text-end">
                                            <button type="submit" id="deleteSelectedSubMenus" class="btn btn-danger btn-sm text-white fs-13">
                                                <span class="nav-icon">
                                                    <i class="icon-md cil-trash"></i>
                                                </span>
                                            </button>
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
                                        <th class="table_header font-600">SubMenu</th>
                                        <th class="table_header font-600">SubMenu Icon</th>
                                        <th class="table_header font-600">SubMenu Order</th>
                                        <th class="table_header font-600">SubMenu Published</th>
                                        <th class="table_header font-600">Only Admin Access</th>
                                        <th class="table_header font-600">Creation Details</th>
                                        <th class="table_header font-600">Updation Details</th>
                                        <th class="table_header font-600">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="sub-menu-data">
                                    @if($menuLabels->isEmpty())
                                        <tr class="text-center fs-12">
                                            <td colspan="9" class="text-danger">No Data Available.</td>
                                        </tr>
                                    @else
                                        @foreach($menuLabels as $menuLabel)
                                            <tr class="align-middle">
                                                <td colspan="9" class="fs-14 text-uppercase p-1 submenu_menu_clr">
                                                    <div class="mx-2 teal-green">
                                                        <span class="text-blue font-500">{{ $menuLabel->menu_label }} :</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            @foreach($menuLabel->menus as $menu)
                                                <tr class="align-middle">
                                                    <td colspan="9" class="fs-14 text-uppercase p-1 green_td">
                                                        <div class="mx-2 teal-green">
                                                            {{ $menu->menu_title }}
                                                            <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">{{ $menu->submenus->count() }}</span>
                                                            <span class="float-end text-capitalize fs-12 text-dark my-1">Submenu(s): </span>
                                                            <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>

                                                            <!--a href="{{ $menu->submenus->isEmpty() ? route('submenu.addSubMenu', ['menu_id' => Crypt::encrypt($menu->menu_id)]) : route('submenu.editSubMenu', ['menu_id' => Crypt::encrypt($menu->menu_id)]) }}" class="btn btn-sm btn-primary ms-1 text-white fs-12">
                                                                {{ $menu->submenus->isEmpty() ? 'Add Submenu' : 'Edit Submenu' }}
                                                            </a-->
                                                            @if($menu->submenus->isEmpty())
                                                                <a href="{{ route('submenu.addSubMenu', ['menu_id' => $menu->menu_id]) }}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end" title="Add SubMenu(s)">
                                                                    <span class="nav-icon">
                                                                        <i class="icon-md cil-plus"></i>
                                                                    </span>SubMenu(s)
                                                                </a>     
                                                            @else
                                                                <a href="{{ route('submenu.editSubMenu', ['menu_id' => $menu->menu_id]) }}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end" title="Edit SubMenu(s)">
                                                                    <span class="nav-icon">
                                                                        <i class="fa fa-pencil-square"></i>
                                                                    </span>SubMenu(s)
                                                                </a> 
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                                @foreach($menu->submenus as $submenu)
                                                    <tr class="align-middle">
                                                        <td class="text-center">
                                                            <input class="form-check-input no-radius select-item" type="checkbox" name="sub_menu_ids[]" value="{{ $submenu->encrypted_id }}">
                                                            <label class="form-check-label" for="flexCheckDefault"></label>
                                                        </td>
                                                        <td class="fs-12 text-capitalize">
                                                            <div>{{ $submenu->sub_menu_title }}</div>
                                                        </td>
                                                        <td class="text-nowrap fs-16 text-center text-secondary">
                                                            <i class="{{ $submenu->sub_menu_icon }}"></i>
                                                        </td>
                                                        <td class="fs-12 text-center">
                                                            {{ $submenu->sub_menu_order }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if($submenu->publish_submenu == 1)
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
                                                            @if($submenu->only_admin_submenu == 1)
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
                                                                @if(!empty($submenu->created_on))
                                                                    {{ \Carbon\Carbon::parse($submenu->created_on)->format('d-m-Y H:i:s') }}
                                                                @else
                                                                    -
                                                                @endif
                                                            </div>
                                                            <div class="fs-12 text-nowrap">
                                                                Created By: {{ $submenu->creator->name ?? '-' }}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="small text-body-secondary fs-13">
                                                                @if(!empty($submenu->updated_on))
                                                                    {{ \Carbon\Carbon::parse($submenu->updated_on)->format('d-m-Y H:i:s') }}
                                                                @else
                                                                    -
                                                                @endif
                                                            </div>
                                                            <div class="fs-12 text-nowrap">
                                                                @if(!empty($submenu->updated_by))
                                                                    Updated By: {{ $submenu->updater->name ?? '-' }}
                                                                @else
                                                                    -
                                                                @endif
                                                            </div>
                                                        </td>
                                                        <td>
                                                            {{-- <!--a href="{{ route('submenu.editSubMenu', ['sub_menu_id' => $submenu->encrypted_id]) }}" class="btn btn-sm btn-primary">Edit</a--> --}}
                                                        </td>
                                                    </tr>
                                                @endforeach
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
                                            <div class="pagination submenus" id="pagination-links">
                                                {{ $menuLabels->appends(['sub_menu_search_data' => request('sub_menu_search_data')])->links() }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection