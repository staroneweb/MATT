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
                                            <div class="tg-text text-secondary fs-12 font-600 lh totalMenus">Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">{{ $totalSubMenus }}</span></div>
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
                                <tbody id="sub-menu-data"></tbody>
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
                                            <div id="pagination-links"></div>
                                            <!--div class="pagination submenus" id="pagination-links">
                                            {{--    {{ $submenus->appends(['sub_menu_search_data' => request('sub_menu_search_data')])->links() }}  --}}
                                            </div-->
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