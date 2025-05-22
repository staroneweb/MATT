<div class="container-fluid lavendar_td">
<ul class="navbar-nav flex-row">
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
                    @if($filteredSubmenus->isNotEmpty())
                        <li class="nav-item dropdown" >
                            <button class="btn dropdown-toggle text-dark ghost-border" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="nav-icon mx-2 text-blue">
                                    <i class="{{ $menu->menu_icon }}"></i>
                                </span> <span class="fs-13 text-blue font-600">{{ $menu->menu_title }}!!!!</span>
                            </button>
                            <!--a class="nav-link nav-group-toggle" href="#">
                                <span class="nav-icon">
                                    <i class="{{ $menu->menu_icon }}"></i>
                                </span> <span class="fs-13">{{ $menu->menu_title }}---</span>
                            </a-->
                            <!--ul class="nav-group-items compact" style="height: 0px;"-->
                            <ul class="dropdown-menu py-lg-0 mx-5">
                                @foreach($filteredSubmenus as $submenu)
                                    @if($submenu->publish_submenu)
                                        <li>
                                            <a class="dropdown-item" href="{{ \App\Helpers\RouteHelper::getRouteUrl($submenu->sub_menu_route) }}">
                                                <span class="nav-icon mx-2 fs-12 text-blue">
                                                    <i class="{{ $submenu->sub_menu_icon }}"></i>
                                                </span><span class="fs-12 text-blue font-600"> {{ $submenu->sub_menu_title }}@@@@</span>
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </li>
                    @else                   
                        <li class="nav-item text-secondary">
                            <a class="nav-link fs-14" href="{{ \App\Helpers\RouteHelper::getRouteUrl($menu->menu_route) }}">
                                <span class="nav-icon mx-2">
                                    <i class="{{ $menu->menu_icon }}"></i>
                                    {{ $menu->menu_id }}
                                </span> {{ $menu->menu_title }}###
                            </a>
                        </li>
                    @endif
                @endif
            @endforeach
        @endif
    @endforeach
</ul>
@php //echo "<pre>";dd($rolePermissions);echo "</pre>"; @endphp
</div>