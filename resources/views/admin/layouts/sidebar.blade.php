@if ($role === 'Administrator' || $role === 'administrator' || $role === 'Admin' || $role === 'admin')
<div class="sidebar sidebar-dark sidebar-fixed border-end sidebar-width" id="sidebar">
    <div class="sidebar-header border-bottom pb-3">
        <div class="sidebar-brand px-3">
            <!--img class="" src="{{ asset('assets/logo/logo.png') }}" height="60" width="150" -->
            <img class="" src="{{ asset('assets/logo/logo-1.png') }}" height="30" width="50" >
            <span class="text-white fs-20 va-middle ls-5"> <span class="ps-2">  MATT</span> </span>
        </div>
        <button class="btn-close d-lg-none" type="button" data-coreui-dismiss="offcanvas" data-coreui-theme="dark" aria-label="Close" onclick="coreui.Sidebar.getInstance(document.querySelector(&quot;#sidebar&quot;)).toggle()"></button>
    </div>   

    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">
        @foreach($menuLabels as $menuLabel)
            @php
                $filteredMenus = $menuLabel->menus->filter(function($menu) use ($menuPermissions, $menusWithSubmenuPermissions) {
                    return in_array($menu->menu_id, $menuPermissions) || in_array($menu->menu_id, $menusWithSubmenuPermissions);
                });
            @endphp
            @if($filteredMenus->isNotEmpty())
                <li class="nav-title mt-0">{{ $menuLabel->menu_label }}</li>
                @foreach($filteredMenus as $menu)
                    @if($menu->publish_menu)
                        @php
                            $filteredSubmenus = $menu->submenus->filter(function($submenu) use ($submenuPermissions) {
                                return true; // Allow all submenus
                                //return in_array($submenu->sub_menu_id, $submenuPermissions);
                            });
                            //dd($filteredSubmenus); // Debugging output
                        @endphp
                        @if($filteredSubmenus->isNotEmpty())
                            @if($menuLabel->menu_label !== 'masters')
                                <li class="nav-group" >
                                    <a class="nav-link nav-group-toggle menu-link" href="#">
                                        <span class="nav-icon">
                                            <i class="{{ $menu->menu_icon }}"></i>
                                        </span> <span class="fs-13">{{ $menu->menu_title }}</span>
                                    </a>
                                    <ul class="nav-group-items compact" style="height: 0px;">
                                        @foreach($filteredSubmenus as $submenu)
                                            @if($submenu->publish_submenu)
                                                <li class="nav-item ms-3">
                                                    <a class="nav-link menu-link" href="{{ \App\Helpers\RouteHelper::getRouteUrl($submenu->sub_menu_route) }}" data-menu-id="{{ $menu->menu_id }}" data-sub-menu-id="{{ $submenu->sub_menu_id }}" data-route="{{ $submenu->sub_menu_route }}" onclick="storeMenuIds(event,this)">
                                                        <span class="nav-icon fs-12">
                                                            <i class="{{ $submenu->sub_menu_icon }}"></i>
                                                        </span><span class="fs-12"> {{ $submenu->sub_menu_title }}</span>
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </li>
                            @endif
                        @else
                            @if($menuLabel->menu_label === 'masters')
                                @if($menu->menu_title === 'Master Config')
                                <li class="nav-item">
                                    <a class="nav-link menu-link fs-14" href="{{ \App\Helpers\RouteHelper::getRouteUrl($menu->menu_route) }}" data-menu-id="{{ $menu->menu_id }}" data-route="{{ $menu->menu_route }}" onclick="storeMenuIds(event,this)">
                                        <span class="nav-icon">
                                            <i class="{{ $menu->menu_icon }}"></i>
                                        </span> {{ $menu->menu_title }}
                                    </a>
                                </li>
                                @endif
                            @else
                                <li class="nav-item">
                                    <a class="nav-link menu-link fs-14" href="{{ \App\Helpers\RouteHelper::getRouteUrl($menu->menu_route) }}" data-menu-id="{{ $menu->menu_id }}" data-route="{{ $menu->menu_route }}" onclick="storeMenuIds(event,this)">
                                        <span class="nav-icon">
                                            <i class="{{ $menu->menu_icon }}"></i>
                                        </span> {{ $menu->menu_title }}
                                    </a>
                                </li>
                            @endif
                        @endif
                    @endif
                @endforeach
            @endif
        @endforeach
    </ul>    

    <!--div class="sidebar-footer border-top d-none d-md-flex">
        <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
    </div-->    
</div>
@endif


<div class="wrapper d-flex flex-column min-vh-100 {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'home-bg' : '' }}">
    <header class="header header-sticky p-0 {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'mb-2' : 'mb-3' }}">
        <div class="container-fluid border-bottom {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'bg-gradiant' : 'px-4  top-header' }}">
            <button class="header-toggler {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'pe-2' : '' }}" type="button" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" style="margin-inline-start: -14px;">
                
                    @if ($role === 'Administrator' || $role === 'administrator' || $role === 'Admin' || $role === 'admin')
                        <span class="icon">
                            <i class="icon icon-md cil-menu"></i>
                        </span>
                    @else
                        <!--img class="default-cursor" src="{{ asset('assets/logo/logo-icon.png') }}" height="40" width="50" alt="MATT"-->
                        <img class="default-cursor pb-1 ml-12px" src="{{ asset('assets/logo/logo-1.png') }}" height="25" width="35" alt="MATT">
                    @endif
                
            </button>

            <ul class="header-nav d-none d-lg-flex fs-14">                
                @if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
                    <li><div class="py-2"><a href="{{ route('home') }}"><i class="fa fa-home text-white"></i></a></div></li>
                @endif
                <li class="nav-item">                    
                    <label class="col-form-label fs-14 {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'text-white' : 'text-dark' }} font-600 mx-3" for="session_project">Project</label>                    
                </li>
                <li class="nav-item">            
                    <div class="mb-0">                        
                        <div class="">
                            <select class="form-select fs-14 session_project_select" name="session_project" onchange="ProjectInSession(this.value)" id="selectedProject">
                                <option value="">Select</option>
                                @if ($role === 'Administrator' || $role === 'administrator' || $role === 'Admin' || $role === 'admin')
                                    @foreach ($globalProjects as $project)
                                        <option value="{{ $project->project_id }}">{{ $project->project_name }}</option>
                                    @endforeach
                                @else
                                    <!--option value="0">Hello</option-->
                                    @foreach ($globalProjects as $project)
                                        <option value="{{ $project->project_id }}">{{ $project->project_name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </li>
                <li class="nav-item mx-2">
                    <div id="loader" class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'loader1' : 'loader' }}" style="display: none;"></div>
                </li>
            </ul>

            <ul class="header-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('notifications') }}">
                        <span class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'text-white' : 'text-secondary' }} float-start">
                            <i class="icon-md cil-bell"></i>                             
                            <!--span class="notify_dot">
                                <i class="fa fa-circle {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'notification_dot_user' : 'notification_dot' }}"></i>
                            </span-->   
                            {{-- @if(count($proj_ass_notification)>0) --}}
                            <!--span class="notify_dot notification_dot">
                                <span class="badge proj_notify_badge">{{ count($proj_ass_notification) }}</span>
                            </span-->
                            {{-- @endif --}}

                            
                            <span class="notify_dot notification_dot">
                                <span class="badge proj_notify_badge">@if(count($proj_ass_notification)>0){{ count($proj_ass_notification) }}@endif</span>
                            </span>
                            

                        </span>
                        <div class="fs-11 float-end ps-2 {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'text-white' : 'text-dark' }}">Notification Center</div>
                    </a>
                </li>

                <!--li class="nav-item">
                    <a class="nav-link" href="#">
                        <span class="icon {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'text-white' : 'text-secondary' }}">
                            <i class="icon icon-md cil-list-rich"></i>
                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <span class="icon {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'text-white' : 'text-secondary' }}">
                            <i class="icon icon-md cil-envelope-open"></i>
                        </span>
                    </a>
                </li-->
            </ul>

            <ul class="header-nav">
                <li class="nav-item py-2">
                    <div class="vr h-100 mx-2 {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'text-white' : 'text-body' }} text-opacity-75"></div>
                </li>
                <li class="nav-item dropdown">
                @if (isset($userSession) && isset($userSession['user']))
                    <a class="nav-link py-2 pe-0" data-coreui-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                        <div class="avatar avatar-sm me-2">
                            <img class="avatar-img" src="{{ asset('images/'.$userSession['user']->user_photo) }}" alt="">                
                        </div>
                        <span class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'text-white' : 'text-blue' }} fs-12 font-500 text-capitalize">{{ $userSession['user']->name }} ({{ $role }})</span>
                    </a>
                @endif
                    <!--button class="btn btn-link nav-link py-2 px-2 d-flex align-items-center" type="button" aria-expanded="false" data-coreui-toggle="dropdown">
                        <span class="icon ">
                            <i class="icon icon-md cil-sun"></i>
                        </span>
                    </button-->

                    <ul class="dropdown-menu dropdown-menu-end" style="--cui-dropdown-min-width: 8rem;">
                        <li>
                            <button class="dropdown-item d-flex align-items-center" type="button" data-coreui-theme-value="light">
                                <span class="icon me-3">
                                    <i class="icon icon-md cil-sun"></i>
                                </span>Light
                            </button>
                        </li>

                        <li>
                            <button class="dropdown-item d-flex align-items-center" type="button" data-coreui-theme-value="dark">
                                <span class="icon me-3">
                                    <i class="icon icon-md cil-moon"></i>
                                </span>Dark
                            </button>
                        </li>

                        <li>
                            <button class="dropdown-item d-flex align-items-center active" type="button" data-coreui-theme-value="auto">
                                <span class="icon me-3">
                                    <i class="icon icon-md cil-contrast"></i>
                                </span>Auto
                            </button>
                        </li>
                    </ul>
                </li>

                <li class="nav-item py-2">
                    <div class="vr h-100 mx-2 {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'text-white' : 'text-body' }} text-opacity-75"></div>
                </li>

                <li class="nav-item dropdown">
                    <!--a class="nav-link py-0 pe-0" data-coreui-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                        <div class="avatar avatar-sm">
                            <img class="avatar-img" src="{{ asset('assets/img/avatars/8.jpg') }}" alt="user@email.com">
                        </div>
                    </a-->

                    <a class="nav-link" href="{{ route('logout') }}" title="Logout">
                        <span class="icon ">
                            <i class="fa fa-power-off text-danger"></i>
                        </span>
                    </a>

                    <div class="dropdown-menu dropdown-menu-end pt-0">
                        <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2">Account</div>
                        <a class="dropdown-item" href="#">
                            <span class="icon me-2">
                                <i class="icon icon-sm cil-bell"></i>
                            </span>Updates<span class="badge badge-sm bg-info ms-2">42</span>
                        </a>
                        
                        <a class="dropdown-item" href="#">
                            <span class="icon me-2">
                                <i class="icon icon-sm cil-envelope-open"></i>
                            </span>Messages<span class="badge badge-sm bg-success ms-2">42</span>
                        </a>
                        
                        <a class="dropdown-item" href="#"> 
                            <span class="icon me-2">
                                <i class="icon icon-sm cil-task"></i>
                            </span>Tasks<span class="badge badge-sm bg-danger ms-2">42</span>
                        </a>
                        
                        <a class="dropdown-item" href="#">
                            <span class="icon me-2">
                                <i class="icon icon-sm cil-comment-square"></i>
                            </span>Comments<span class="badge badge-sm bg-warning ms-2">42</span>
                        </a>

                        <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold my-2">
                            <div class="fw-semibold">Settings</div>
                        </div>

                        <a class="dropdown-item" href="#"> 
                            <span class="icon me-2">
                                <i class="icon icon-sm cil-user"></i>
                            </span>Profile
                        </a>
                        <a class="dropdown-item" href="#">
                            <span class="icon me-2">
                                <i class="icon icon-sm cil-settings"></i>
                            </span>Settings
                        </a>
                    
                        <a class="dropdown-item" href="#">
                            <span class="icon me-2">
                                <i class="icon icon-sm cil-credit-card"></i>
                            </span>Payments<span class="badge badge-sm bg-secondary ms-2">42</span>
                        </a>
                    
                        <a class="dropdown-item" href="#">
                            <span class="icon me-2">
                                <i class="icon icon-sm cil-file"></i>
                            </span>Projects<span class="badge badge-sm bg-primary ms-2">42</span>
                        </a>

                        <div class="dropdown-divider"></div>
                        
                        <a class="dropdown-item" href="#">
                            <span class="icon me-2">
                                <i class="icon icon-sm cil-lock-locked"></i>
                            </span>Lock Account
                        </a>
                        
                        <a class="dropdown-item" href="#">
                            <span class="icon me-2">
                                <i class="icon icon-sm cil-account-logout"></i>
                            </span>Logout
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    