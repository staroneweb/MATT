<div class="container-fluid lavendar_td px-4">
<ul class="navbar-nav flex-row mx-2">
    @foreach($menuLabels as $menuLabel)
        @php
            $filteredMenus = $menuLabel->menus->filter(function($menu) use ($rolePermissions) {
                $permissions = $rolePermissions->where('menu_id', $menu->menu_id)->first();
                return $permissions && ($permissions->can_add || $permissions->can_edit || $permissions->can_delete || $permissions->can_view);
            });
        @endphp
        @if($filteredMenus->isNotEmpty())
            @foreach($filteredMenus as $menu)
                @if($menu->publish_menu)
                    @php
                        $filteredSubmenus = $menu->submenus->filter(function($submenu) use ($rolePermissions) {
                            $permissions = $rolePermissions->where('sub_menu_id', $submenu->sub_menu_id)->first();
                            return $permissions && ($permissions->can_add || $permissions->can_edit || $permissions->can_delete || $permissions->can_view);
                        });
                    @endphp
                    @if($filteredSubmenus->isNotEmpty())
                        <li class="nav-item dropdown">
                            <button class="btn dropdown-toggle text-dark ghost-border" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="nav-icon ms-4 me-2 text-blue">
                                    <i class="{{ $menu->menu_icon }}"></i>
                                </span> <span class="fs-13 text-blue">{{ $menu->menu_title }}</span>
                            </button>
                            <ul class="dropdown-menu py-lg-0 mx-5">
                                @foreach($filteredSubmenus as $submenu)
                                    @if($submenu->publish_submenu)
                                        <li>
                                            <a class="dropdown-item" href="{{ \App\Helpers\RouteHelper::getRouteUrl($submenu->sub_menu_route) }}" data-menu-id="{{ $menu->menu_id }}" data-sub-menu-id="{{ $submenu->sub_menu_id }}" data-route="{{ $submenu->sub_menu_route }}" onclick="storeMenuIds(event,this)">
                                                <span class="nav-icon mx-2 fs-12 text-blue">
                                                    <i class="{{ $submenu->sub_menu_icon }}"></i>
                                                </span><span class="fs-12 text-blue">{{ $submenu->sub_menu_title }}</span>
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li class="nav-item text-secondary">
                            <a class="nav-link fs-14" href="{{ \App\Helpers\RouteHelper::getRouteUrl($menu->menu_route) }}" data-menu-id="{{ $menu->menu_id }}" data-route="{{ $menu->menu_route }}" onclick="storeMenuIds(event,this)">
                                <span class="nav-icon mx-2 text-blue ml-35px">
                                    <i class="{{ $menu->menu_icon }}"></i>
                                </span> <span class="fs-13 text-blue">{{ $menu->menu_title }}</span>
                            </a>
                        </li>
                    @endif
                @endif
            @endforeach
        @endif
    @endforeach
</ul>
</div>
