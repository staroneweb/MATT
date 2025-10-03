@extends('admin.layouts.master')
@section('title', 'Master Config')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb my-0 fs-14">
      <li class="breadcrumb-item"><a href="#">Masters</a>
      </li>
      <li class="breadcrumb-item active"><span>Master Config</span>
      </li>
    </ol>
  </nav>
</div>
@endif
</header>
<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">           
                <div class="mb-4">                
                    <div class="card-body">                       
                        <div class="row">        
                            <div class="col-lg-12">
                                {{-- $menuLabels --}}
                            @php   
                                $menuTitles = [];
                                $meniIcons = [];
                                $menuRoutes = [];
                                $menuID = [];
                                $submenuID = [];
                            @endphp 
                            @foreach($menuLabels as $menuLabel)
                                @php
                                    $filteredMenus = $menuLabel->menus->filter(function($menu) use ($menuPermissions, $menusWithSubmenuPermissions) {
                                        return in_array($menu->menu_id, $menuPermissions) || in_array($menu->menu_id, $menusWithSubmenuPermissions);
                                    });
                                @endphp

                                @if($filteredMenus->isNotEmpty())     
                                    @foreach($filteredMenus as $menu)
                                        @if($menu->publish_menu)
                                            @php
                                                $filteredSubmenus = $menu->submenus->filter(function($submenu) use ($submenuPermissions) {
                                                    return in_array($submenu->sub_menu_id, $submenuPermissions);
                                                });
                                            @endphp

                                            @if($filteredSubmenus->isEmpty())
                                                @if($menuLabel->menu_label === 'masters' && $menu->menu_title !== 'Master Config')
                                                    @php
                                                        $menuTitles[] = $menu->menu_title; 
                                                        $meniIcons[] = $menu->menu_icon; 
                                                        $menuRoutes[] = $menu->menu_route;
                                                        $menuID[] = $menu->menu_id;         
                                                    @endphp
                                                @endif                
                                            @endif	
                                        @endif	
                                    @endforeach 	
                                @endif	
                            @endforeach
                            @if(!empty($menuTitles))
                                <div class="accordion mb-2 mx-2" id="accordionPanelsStayOpenExample">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed p-1p fs-14 text-capitalize" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseMasters" aria-expanded="false" aria-controls="panelsStayOpen-collapseMasters">
                                            <i class="fa fa-folder-open me-sm-2"></i>Masters
                                            </button>
                                        </h2>
                                        <div id="panelsStayOpen-collapseMasters" class="accordion-collapse collapse">
                                            <div class="accordion-body row">
                                                @for ($i = 0; $i < count($menuTitles); $i++) 
                                                    <div class="col-6 col-sm-4 col-xl-2">
                                                        <a href="{{ \App\Helpers\RouteHelper::getRouteUrl($menuRoutes[$i]) }}" class="text-decoration-none menu-link" target="_blank" data-menu-id="{{ $menuID[$i] }}" data-route="{{ $menuRoutes[$i] }}" onclick="storeMenuIds(event,this)">
                                                        <div class="card card-box">
                                                            <div class="card-body text-center">
                                                                <div class="text-body-secondary small text-uppercase fw-semibold"><i class="{{ $meniIcons[$i] }} fs-20"></i></div>
                                                                <div class="fs-13 py-3 text-secondary">{{ $menuTitles[$i]; }}</div>                               
                                                            </div>
                                                        </div>
                                                        </a>
                                                    </div>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            @foreach($menuLabels as $menuLabel)
                                @php
                                    $filteredMenus = $menuLabel->menus->filter(function($menu) use ($menuPermissions, $menusWithSubmenuPermissions) {
                                        return in_array($menu->menu_id, $menuPermissions) || in_array($menu->menu_id, $menusWithSubmenuPermissions);
                                    });
                                @endphp
                                @if($filteredMenus->isNotEmpty())     
                                @php
                                    $menuTitles = [];
                                @endphp                                   
                                @foreach($filteredMenus as $menu)
                                    @if($menu->publish_menu)
                                        @php
                                            $filteredSubmenus = $menu->submenus->filter(function($submenu) use ($submenuPermissions) {
                                                return in_array($submenu->sub_menu_id, $submenuPermissions);
                                            });
                                        @endphp
                                        @if($filteredSubmenus->isNotEmpty())    
                                            @if($menuLabel->menu_label === 'masters')
                                                <div class="accordion mb-2 mx-2" id="accordionPanelsStayOpenExample">
                                                    <div class="accordion-item">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button collapsed p-1p fs-14" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse{{ $menu->menu_id }}" aria-expanded="false" aria-controls="panelsStayOpen-collapse{{ $menu->menu_id }}">
                                                                <i class="{{ $menu->menu_icon }} me-sm-2"></i>{{ $menu->menu_title }}
                                                            </button>
                                                        </h2>
                                                        <div id="panelsStayOpen-collapse{{ $menu->menu_id }}" class="accordion-collapse collapse">
                                                        <div class="accordion-body row">
                                                            @foreach($filteredSubmenus as $submenu)
                                                                
                                                                @if($submenu->publish_submenu)
                                                                    <div class="col-6 col-sm-4 col-xl-2">
                                                                        <a href="{{ \App\Helpers\RouteHelper::getRouteUrl($submenu->sub_menu_route) }}" class="text-decoration-none menu-link" target="_blank" data-menu-id="{{ $menu->menu_id }}" data-sub-menu-id="{{ $submenu->sub_menu_id }}" data-route="{{ $submenu->sub_menu_route }}" onclick="storeMenuIds(event,this)">
                                                                            <div class="card card-box">
                                                                                <div class="card-body text-center">
                                                                                <div class="text-body-secondary small text-uppercase fw-semibold">
                                                                                    <i class="{{ $submenu->sub_menu_icon }} fs-20"></i>
                                                                                </div>
                                                                                <div class="fs-13 py-3 text-secondary">
                                                                                    {{          
                                                                                        $submenu->sub_menu_title
                                                                                    }}
                                                                                </div>           
                                                                            </div> 
                                                                        </a>                    
                                                                    </div>                          
                                                                </div>
                                                            @endif
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                                </div>                                        
                                            @endif
                                        @endif	
                                    @endif	
                                @endforeach 	
                                @endif	
                            @endforeach                     
                            </div>
                        </div>                        
                    </div>                  
                </div>                     
            </div>
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection