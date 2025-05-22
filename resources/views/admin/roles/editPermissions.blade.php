@extends('admin.layouts.master')
@section('title', 'Change Roles & Permissions')
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('permission.permissions') }}">Role & Permissions</a></li>
            <li class="breadcrumb-item active"><span>Add Roles & Permissions</span></li>
        </ol>
    </nav>
</div>
</header>
<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white"><strong>{{ $getRoleName->first()->role_name }}</strong><span class="small ms-1">- Permission(s)</span></div>
                    <form method="POST" action="{{ route('permission.change_permission',['role_id'=>$role_id ]) }}" id="changeRolePermissionsForm" >
                    @csrf 
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table border" border="1">
                                    <thead class="fw-semibold text-nowrap fs-12">
                                        <tr class="align-middle">
                                            <th class="table_header font-600">Menus & Submenus</th>
                                            <th class="table_header font-600 text-center">Add</th>
                                            <th class="table_header font-600 text-center">Edit</th>
                                            <th class="table_header font-600 text-center">Delete</th>
                                            <th class="table_header font-600 text-center">View</th>
                                        </tr>
                                    </thead>
                                    <tbody id="role-data">
                                        @if($getRoleName->first()->role_name=='Administrator' || $getRoleName->first()->role_name=='Admin' || $getRoleName->first()->role_name=='administrator' || $getRoleName->first()->role_name=='admin')
                                            @foreach($menuLabels as $menuLabel)
                                                <tr class="align-middle"> 
                                                    <td class="fs-14 text-uppercase p-1 lavendar_td" colspan="5">
                                                        <div class="mx-3 font-600 menulbl_clr">{{ $menuLabel->menu_label }}</div>
                                                    </td>
                                                </tr>
                                                @foreach($menuLabel->menus as $menu)
                                                    @if($menu->publish_menu)
                                                        @if($menu->submenus->isNotEmpty())
                                                            <tr class="submenu_menu_clr">              
                                                                <td class="fs-13 text-capitalize p-0 mx-2"><i class="{{ $menu->menu_icon }} mx-sm-4"></i>{{ $menu->menu_title }}</td>
                                                            
                                                                <td class="text-center p-0">-
                                                                    <!--input class="form-check-input no-radius select-item chkbox_border" type="checkbox" name="add" ><label class="form-check-label" for="flexCheckDefault"></label-->
                                                                </td>
                                                                <td class="text-center p-0">-
                                                                    <!--input class="form-check-input no-radius select-item chkbox_border" type="checkbox" name="edit" ><label class="form-check-label" for="flexCheckDefault"></label-->
                                                                </td>
                                                                <td class="text-center p-0">-
                                                                    <!--input class="form-check-input no-radius select-item chkbox_border" type="checkbox" name="delete" ><label class="form-check-label" for="flexCheckDefault"></label-->
                                                                </td>
                                                                <td class="text-center p-0">-
                                                                </td>
                                                            </tr>    
                                                                @foreach($menu->submenus as $submenu)
                                                                    @if($submenu->publish_submenu)
                                                                        <tr>    
                                                                            <td class="fs-12 text-capitalize px-5 p-0">
                                                                                <i class="{{ $submenu->sub_menu_icon }} mx-sm-4"></i>
                                                                                {{ $submenu->sub_menu_title }}            
                                                                            </td>
                                                                            <td class="text-center p-0">
                                                                                <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_add]" value="0">
                                                                                <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_add]" value="1" {{ isset($permissions['submenu_' . $submenu->sub_menu_id]) && $permissions['submenu_' . $submenu->sub_menu_id]->can_add ? 'checked' : '' }} ><label class="form-check-label"for="flexCheckDefault"></label>
                                                                                
                                                                                <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][menu_id]" value="{{ $menu->menu_id }}">
                                                                            </td>
                                                                            <td class="text-center p-0">
                                                                                <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_edit]" value="0">
                                                                                <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_edit]" value="1" {{ isset($permissions['submenu_' . $submenu->sub_menu_id]) && $permissions['submenu_' . $submenu->sub_menu_id]->can_edit ? 'checked' : '' }}><label class="form-check-label"for="flexCheckDefault"></label>
                                                                                <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][menu_id]" value="{{ $menu->menu_id }}">
                                                                            </td>
                                                                            <td class="text-center p-0">
                                                                                <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_delete]" value="0">
                                                                                <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_delete]" value="1" {{ isset($permissions['submenu_' . $submenu->sub_menu_id]) && $permissions['submenu_' . $submenu->sub_menu_id]->can_delete ? 'checked' : '' }}><label class="form-check-label"for="flexCheckDefault"></label>
                                                                                <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][menu_id]" value="{{ $menu->menu_id }}">
                                                                            </td>
                                                                            <td class="text-center p-0">
                                                                                <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_view]" value="0">
                                                                                <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_view]" value="1" {{ isset($permissions['submenu_' . $submenu->sub_menu_id]) && $permissions['submenu_' . $submenu->sub_menu_id]->can_view ? 'checked' : '' }}><label class="form-check-label"for="flexCheckDefault"></label>
                                                                                <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][menu_id]" value="{{ $menu->menu_id }}">
                                                                            </td>
                                                                        </tr>
                                                                    @else
                                                                        <!-- UNBUBLISHED SUBMENUS -->
                                                                        <tr class="no_cursor">
                                                                            <td class="fs-12 text-capitalize px-5 p-0 text-secondary">
                                                                                <i class="{{ $submenu->sub_menu_icon }} mx-sm-4"></i>
                                                                                {{ $submenu->sub_menu_title }}
                                                                                                
                                                                                <span class="badge badge-sm bg-secondary fs-10 mx-2"> unpublished</span></td>
                                                                            <td class="text-center p-0">
                                                                                <input class="form-check-input no-radius select-item" type="checkbox" disabled><label class="form-check-label" for="flexCheckDefault"></label>
                                                                            </td>
                                                                            <td class="text-center p-0">
                                                                                <input class="form-check-input no-radius select-item" type="checkbox" disabled><label class="form-check-label" for="flexCheckDefault"></label>
                                                                            </td>
                                                                            <td class="text-center p-0">
                                                                                <input class="form-check-input no-radius select-item" type="checkbox" disabled><label class="form-check-label" for="flexCheckDefault"></label>
                                                                            </td>
                                                                            <td class="text-center p-0">
                                                                                <input class="form-check-input no-radius select-item" type="checkbox" disabled><label class="form-check-label" for="flexCheckDefault"></label>
                                                                            </td>
                                                                        </tr> 
                                                                    @endif
                                                                @endforeach                                          
                                                        @else
                                                            <tr>
                                                                <td class="fs-13 text-capitalize p-0">
                                                                    <i class="{{ $menu->menu_icon }} mx-sm-4"></i>{{ $menu->menu_title }}
                                                                    @php
                                                                        $menu_title = str_replace(' ', '_', $menu->menu_title);
                                                                    @endphp
                                                                </td>
                                                                <td class="text-center p-0">
                                                                    <input type="hidden" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_add]" value="0">

                                                                    <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_add]" value="1" {{ isset($permissions['menu_' . $menu->menu_id]) && $permissions['menu_' . $menu->menu_id]->can_add ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                </td>
                                                                <td class="text-center p-0">
                                                                    <input type="hidden" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_edit]" value="0">
                                                                    <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_edit]" value="1" {{ isset($permissions['menu_' . $menu->menu_id]) && $permissions['menu_' . $menu->menu_id]->can_edit ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                </td>
                                                                <td class="text-center p-0">
                                                                    <input type="hidden" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_delete]" value="0">
                                                                    <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_delete]" value="1" {{ isset($permissions['menu_' . $menu->menu_id]) && $permissions['menu_' . $menu->menu_id]->can_delete ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                </td>
                                                                <td class="text-center p-0">
                                                                    <input type="hidden" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_view]" value="0">
                                                                    <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_view]" value="1" {{ isset($permissions['menu_' . $menu->menu_id]) && $permissions['menu_' . $menu->menu_id]->can_view ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @else
                                                        <!-- UNBUBLISHED MENUS WITHOUT ANY SUBMENU -->
                                                        <tr class="no_cursor">                             
                                                            <td class="fs-13 text-capitalize text-secondary p-0">
                                                                <i class="{{ $menu->menu_icon }} mx-sm-4"></i>
                                                                {{ $menu->menu_title }}
                                                            
                                                                <input type="hidden" name="menu_title[{{ $menu_title }}]" id="" />
                                                                <span class="badge badge-sm bg-secondary fs-10 mx-2"> unpublished</span>
                                                            </td>
                                                            <td class="text-center p-0">
                                                                <input class="form-check-input no-radius select-item" type="checkbox" disabled><label class="form-check-label" for="flexCheckDefault"></label>
                                                            </td>
                                                            <td class="text-center p-0">
                                                                <input class="form-check-input no-radius select-item" type="checkbox" disabled><label class="form-check-label" for="flexCheckDefault"></label>
                                                            </td>
                                                            <td class="text-center p-0">
                                                                <input class="form-check-input no-radius select-item" type="checkbox" disabled><label class="form-check-label" for="flexCheckDefault"></label>
                                                            </td>
                                                            <td class="text-center p-0">
                                                                <input class="form-check-input no-radius select-item" type="checkbox" disabled><label class="form-check-label" for="flexCheckDefault"></label>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        @else
                                            <!-- OTHER ROLES EXCEPT ADMINISTRATOR -->
                                            @foreach($menuLabels as $menuLabel)
                                                @php
                                                    $filteredMenus = $menuLabel->menus->filter(function ($menu) {
                                                        return $menu->only_admin_menu == 0 && $menu->publish_menu == 1;
                                                    });
                                                @endphp

                                                @if($filteredMenus->isNotEmpty())
                                                    <tr class="align-middle"> 
                                                        <td class="fs-14 text-uppercase p-1 lavendar_td" colspan="5">
                                                            <div class="mx-3 font-600 menulbl_clr">{{ $menuLabel->menu_label }}</div>
                                                        </td>
                                                    </tr>        
                                                    @foreach($filteredMenus as $menu)
                                                        @if($menu->submenus->isEmpty())
                                                            <tr>              
                                                                <td class="fs-13 text-capitalize p-0 mx-2"><i class="{{ $menu->menu_icon }} mx-sm-4"></i>{{ $menu->menu_title }}</td>
                                                                <td class="text-center p-0">
                                                                    <input type="hidden" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_add]" value="0">
                                                                    <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_add]" value="1" {{ isset($permissions['menu_' . $menu->menu_id]) && $permissions['menu_' . $menu->menu_id]->can_add ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                </td>
                                                                <td class="text-center p-0">
                                                                    <input type="hidden" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_edit]" value="0">
                                                                    <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_edit]" value="1" {{ isset($permissions['menu_' . $menu->menu_id]) && $permissions['menu_' . $menu->menu_id]->can_edit ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                </td>
                                                                <td class="text-center p-0">
                                                                    <input type="hidden" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_delete]" value="0">
                                                                    <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_delete]" value="1" {{ isset($permissions['menu_' . $menu->menu_id]) && $permissions['menu_' . $menu->menu_id]->can_delete ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                </td>
                                                                <td class="text-center p-0">
                                                                    <input type="hidden" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_view]" value="0">
                                                                    <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][menus][{{ $menu->menu_id }}][can_view]" value="1" {{ isset($permissions['menu_' . $menu->menu_id]) && $permissions['menu_' . $menu->menu_id]->can_view ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                </td>
                                                            </tr>
                                                        @else
                                                            <tr class="submenu_menu_clr">              
                                                                <td class="fs-13 text-capitalize p-0 mx-2"><i class="{{ $menu->menu_icon }} mx-sm-4"></i>{{ $menu->menu_title }}</td>
                                                                <td class="text-center p-0">-</td>
                                                                <td class="text-center p-0">-</td>
                                                                <td class="text-center p-0">-</td>
                                                                <td class="text-center p-0">-</td>
                                                            </tr>            
                                                            @foreach($menu->submenus as $submenu)
                                                                @if($submenu->only_admin_submenu == 0 && $submenu->publish_submenu == 1)
                                                                    <tr>    
                                                                        <td class="fs-12 text-capitalize px-5 p-0">
                                                                            <i class="{{ $submenu->sub_menu_icon }} mx-sm-4"></i>
                                                                            {{ $submenu->sub_menu_title }}                        
                                                                        </td>
                                                                        <td class="text-center p-0">
                                                                            <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_add]" value="0">
                                                                            <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_add]" value="1" {{ isset($permissions['submenu_' . $submenu->sub_menu_id]) && $permissions['submenu_' . $submenu->sub_menu_id]->can_add ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                            <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][menu_id]" value="{{ $menu->menu_id }}">
                                                                        </td>
                                                                        <td class="text-center p-0">
                                                                            <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_edit]" value="0">
                                                                            <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_edit]" value="1" {{ isset($permissions['submenu_' . $submenu->sub_menu_id]) && $permissions['submenu_' . $submenu->sub_menu_id]->can_edit ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                            <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][menu_id]" value="{{ $menu->menu_id }}">
                                                                        </td>
                                                                        <td class="text-center p-0">
                                                                            <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_delete]" value="0">
                                                                            <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_delete]" value="1" {{ isset($permissions['submenu_' . $submenu->sub_menu_id]) && $permissions['submenu_' . $submenu->sub_menu_id]->can_delete ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                            <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][menu_id]" value="{{ $menu->menu_id }}">
                                                                        </td>
                                                                        <td class="text-center p-0">
                                                                            <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_view]" value="0">
                                                                            <input class="form-check-input no-radius select-item" type="checkbox" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][can_view]" value="1" {{ isset($permissions['submenu_' . $submenu->sub_menu_id]) && $permissions['submenu_' . $submenu->sub_menu_id]->can_view ? 'checked' : '' }}><label class="form-check-label" for="flexCheckDefault"></label>
                                                                            <input type="hidden" name="permissions[{{ $role_id }}][submenus][{{ $submenu->sub_menu_id }}][menu_id]" value="{{ $menu->menu_id }}">
                                                                        </td>
                                                                    </tr>                        
                                                                @endif
                                                            @endforeach                
                                                        @endif        
                                                    @endforeach    
                                                @endif
                                            @endforeach
                                        @endif

                                    </tbody>
                                </table>

                                <div class="row me-0 mb-3">
                                    <div id="loader" class="spinner_loader display-none text-start mx-3">
                                        <span class="spinner float-start col-3"></span>
                                        <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                                    </div>
                                    <div class="text-end">
                                        <button class="btn btn-dark text-white fs-14 savebtn"  type="submit" name="save" value="save">                                
                                            <span class="nav-icon">
                                                <i class="icon-md cil-save"></i>
                                            </span>Save
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection