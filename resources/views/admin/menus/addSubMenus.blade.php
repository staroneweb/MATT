@extends('admin.layouts.master')
@if ($mode === 'edit')  
    @php $sub_menu_mode = 'Edit Submenu'; @endphp
@else
    @php $sub_menu_mode = 'Add Submenu'; @endphp
@endif
@section('title', $sub_menu_mode)
@section('content')
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Configuration</a></li>
            <li class="breadcrumb-item"><a href="#">Menu Settings</a></li>
            <li class="breadcrumb-item"><a href="{{ route('submenu.submenus') }}">Submenus</a></li>
            <li class="breadcrumb-item active"><span>{{ $sub_menu_mode }}</span></li>
        </ol>
    </nav>
</div>
</header>
<div class="body flex-grow-1">
    <div class="container-lg px-3">
        <div class="row">
            <div class="col-md-12">
                @if ($mode === 'edit')
                    <form id="editSubMenuForm" method="POST" action="{{ route('submenu.editSubMenu',['menu_id'=>Crypt::encrypt($menu_id)]) }}">
                @else
                    <form id="addSubMenuForm" method="POST" action="{{ route('submenu.addSubMenu',['menu_id'=>Crypt::encrypt($menu_id)]) }}">
                @endif                
                @csrf
                <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-4">
                                <div class="card-header menu-card-header text-white fs-14"><span class="text-uppercase">{{ $getMenuName->first()->menu_title }}</span> 
                                - @if ($mode === 'add') Add Submenu(s) @else Edit Submenu(s) @endif</div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="text-danger fs-12">NOTE : Reorder the submenu items by clicking and dragging the cursor.</div>
                                            </div>
                                            <div class="col-6 text-end">
                                                <a class="btn add_menu_btn btn-sm text-white fs-12" onclick="addNewRow_Submenu('{{$mode}}')">                     
                                                    <span class="nav-icon">
                                                        <i class="icon-md cil-plus"></i>
                                                    </span>Add Submenu Row
                                                </a>

                                                <button type="button" id="" class="btn btn-danger btn-sm text-white fs-12 delete-submenu-row" onclick="delSubMenuRow()">
                                                    <span class="nav-icon">
                                                        <i class="icon-md cil-trash"></i>
                                                    </span>
                                                </button>
                                            </div>                                            
                                        </div>
                                        <hr/>
                                        <div class="row">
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

                                                <div class="row my-sm-1">
                                                    <div class="text-danger fs-12" id="SubMenuTitleError">@error('sub_menu_title'){{$message}}@enderror</div>
                                                    <div class="text-danger fs-12" id="SubMenuIconError"></i>@error('sub_menu_icon'){{$message}}@enderror</div>
                                                </div>
                                            </div>
                                        </div>

                                        <ul id="sortable_submenu" class="w-100 tab_logic">
                                        @if ($mode === 'add')
                                            <div class="" id='addr0'>
                                                <li class="row ui-state-default move-cursor m-0 mb-2 flex_nowrap radius-5" >
                                                    <div class="col-1">
                                                        <input class="form-check-input no-radius select-item" type="checkbox" name="delSubMenu"><label class="form-check-label"></label>
                                                        <span class="position fs-14 p-0">1</span>
                                                        <input type="hidden" name="sub_menu_old_order[]" id="sub_menu_old_order_0" value="1"/>
                                                        <input type="hidden" name="sub_menu_order[]" id="sub_menu_order_0" value="1"/>
                                                        <input type="hidden" name="sub_menu_sequence[0]" class="sub_menu_sequence" value="1" />
                                                    </div>

                                                    <div class="col-3">
                                                        <input type="text" class="form-control fs-14" id="sub_menu_title_0" name="sub_menu_title[0]" placeholder="Submenu Title" />
                                                    </div>

                                                    <div class="col-2">
                                                        <select class="form-select select2" name="sub_menu_icon[0]" id="sub_menu_icon_0">
                                                            <option value="" style="text-transform: capitalize!important;">Select Icon</option>
                                                            <option value="fa fa-glass">&#xf000; &nbsp;&nbsp;&nbsp; fa-glass</option>                                
                                                            <option value="fa fa-music">&#xf001; &nbsp;&nbsp;&nbsp; fa-music</option>
                                                            <option value="fa fa-search">&#xf002; &nbsp;&nbsp;&nbsp; fa-search</option>
                                                            <option value="fa fa-envelope">&#xf003; &nbsp;&nbsp;&nbsp; fa-envelope</option>
                                                            <option value="fa fa-heart">&#xf004; &nbsp;&nbsp;&nbsp; fa-heart</option>
                                                            <option value="fa fa-star">&#xf005; &nbsp;&nbsp;&nbsp; fa-star</option>
                                                            <option value="fa fa-user">&#xf007; &nbsp;&nbsp;&nbsp; fa-user</option>
                                                            <option value="fa fa-film">&#xf008; &nbsp;&nbsp;&nbsp; fa-film</option>
                                                            <option value="fa fa-th-large">&#xf009; &nbsp;&nbsp;&nbsp; fa-th-large</option>


                                                            <option value="fa fa-th">&#xf00a; &nbsp;&nbsp;&nbsp; fa-th</option>   
                                                            <option value="fa fa-th-list">&#xf00b; &nbsp;&nbsp;&nbsp; fa-th-list</option>
                                                            <option value="fa fa-check">&#xf00c; &nbsp;&nbsp;&nbsp; fa-check</option>
                                                            <option value="fa fa-times">&#xf00d; &nbsp;&nbsp;&nbsp; fa-times</option>
                                                            <option value="fa fa-search-plus">&#xf00e; &nbsp;&nbsp;&nbsp; fa-search-plus</option>
                                                            <option value="fa fa-search-minus">&#xf010; &nbsp;&nbsp;&nbsp; fa-search-minus</option>
                                                            <option value="fa fa-power-off">&#xf011; &nbsp;&nbsp;&nbsp; fa-power-off</option>
                                                            <option value="fa fa-signal">&#xf012; &nbsp;&nbsp;&nbsp; fa-signal</option>
                                                            <option value="fa fa-cog">&#xf013; &nbsp;&nbsp;&nbsp; fa-cog</option>

                                                            <option value="fa fa-home">&#xf015; &nbsp;&nbsp;&nbsp; fa-home</option>   
                                                            <option value="fa fa-file">&#xf016; &nbsp;&nbsp;&nbsp; fa-file</option>
                                                            <option value="fa fa-clock">&#xf017; &nbsp;&nbsp;&nbsp; fa-clock</option>
                                                            <option value="fa fa-road">&#xf018; &nbsp;&nbsp;&nbsp; fa-road</option>
                                                            <option value="fa fa-download">&#xf019; &nbsp;&nbsp;&nbsp; fa-download</option>
                                                            <option value="fa fa-arrow-circle-o-down">&#xf01a; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-down</option>
                                                            <option value="fa fa-arrow-circle-o-up">&#xf01b; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-up</option>
                                                            <option value="fa fa-inbox">&#xf01c; &nbsp;&nbsp;&nbsp; fa-inbox</option>
                                                            <option value="fa fa-play-circle">&#xf01d; &nbsp;&nbsp;&nbsp; fa-play-circle</option>
                                                            <option value="fa fa-repeat">&#xf01e; &nbsp;&nbsp;&nbsp; fa-repeat</option>
                                                            
                                                            <option value="fa fa-refresh">&#xf021; &nbsp;&nbsp;&nbsp; fa-refresh</option>   
                                                            <option value="fa fa-list-alt">&#xf022; &nbsp;&nbsp;&nbsp; fa-list-alt</option>
                                                            <option value="fa fa-lock">&#xf023; &nbsp;&nbsp;&nbsp; fa-lock</option>
                                                            <option value="fa fa-flag">&#xf024; &nbsp;&nbsp;&nbsp; fa-flag</option>
                                                            <option value="fa fa-headphones">&#xf025; &nbsp;&nbsp;&nbsp; fa-headphones</option>
                                                            <option value="fa fa-volume-off">&#xf026; &nbsp;&nbsp;&nbsp; fa-volume-off</option>
                                                            <option value="fa fa-volume-down">&#xf027; &nbsp;&nbsp;&nbsp; fa-volume-down</option>
                                                            <option value="fa fa-volume-up">&#xf028; &nbsp;&nbsp;&nbsp; fa-volume-up</option>
                                                            <option value="fa fa-qrcode">&#xf029; &nbsp;&nbsp;&nbsp; fa-qrcode</option>
                                                            <option value="fa fa-barcode">&#xf02a; &nbsp;&nbsp;&nbsp; fa-barcode</option>


                                                            <option value="fa fa-tag">&#xf02b; &nbsp;&nbsp;&nbsp; fa-tag</option>   
                                                            <option value="fa fa-tags">&#xf02c; &nbsp;&nbsp;&nbsp; fa-tags</option>
                                                            <option value="fa fa-book">&#xf02d; &nbsp;&nbsp;&nbsp; fa-book</option>
                                                            <option value="fa fa-bookmark">&#xf02e; &nbsp;&nbsp;&nbsp; fa-bookmark</option>
                                                            <option value="fa fa-print">&#xf02f; &nbsp;&nbsp;&nbsp; fa-print</option>
                                                            <option value="fa fa-camera">&#xf030; &nbsp;&nbsp;&nbsp; fa-camera</option>
                                                            <option value="fa fa-font">&#xf031; &nbsp;&nbsp;&nbsp; fa-font</option>
                                                            <option value="fa fa-bold">&#xf032; &nbsp;&nbsp;&nbsp; fa-bold</option>
                                                            <option value="fa fa-italic">&#xf033; &nbsp;&nbsp;&nbsp; fa-italic</option>
                                                            <option value="fa fa-text-height">&#xf034; &nbsp;&nbsp;&nbsp; fa-text-height</option>
                                                            
                                                            <option value="fa fa-text-width">&#xf035; &nbsp;&nbsp;&nbsp; fa-text-width</option>   
                                                            <option value="fa fa-align-left">&#xf036; &nbsp;&nbsp;&nbsp; fa-align-left</option>
                                                            <option value="fa fa-align-center">&#xf037; &nbsp;&nbsp;&nbsp; fa-align-center</option>
                                                            <option value="fa fa-align-right">&#xf038; &nbsp;&nbsp;&nbsp; fa-align-right</option>
                                                            <option value="fa fa-align-justify">&#xf039; &nbsp;&nbsp;&nbsp; fa-align-justify</option>
                                                            <option value="fa fa-list">&#xf03a; &nbsp;&nbsp;&nbsp; fa-list</option>
                                                            <option value="fa fa-outdent">&#xf03b; &nbsp;&nbsp;&nbsp; fa-outdent</option>
                                                            <option value="fa fa-indent">&#xf03c; &nbsp;&nbsp;&nbsp; fa-indent</option>
                                                            <option value="fa fa-video-camera">&#xf03d; &nbsp;&nbsp;&nbsp; fa-video-camera</option>
                                                            <option value="fa fa-picture">&#xf03e; &nbsp;&nbsp;&nbsp; fa-picture</option>

                                                            <option value="fa fa-pencil">&#xf040; &nbsp;&nbsp;&nbsp; fa-pencil</option>   
                                                            <option value="fa fa-map-marker">&#xf041; &nbsp;&nbsp;&nbsp; fa-map-marker</option>
                                                            <option value="fa fa-adjust">&#xf042; &nbsp;&nbsp;&nbsp; fa-adjust</option>
                                                            <option value="fa fa-tint">&#xf043; &nbsp;&nbsp;&nbsp; fa-tint</option>
                                                            <option value="fa fa-pencil-square">&#xf044; &nbsp;&nbsp;&nbsp; fa-pencil-square</option>
                                                            <option value="fa fa-share-square">&#xf045; &nbsp;&nbsp;&nbsp; fa-share-square</option>
                                                            <option value="fa fa-check-square">&#xf046; &nbsp;&nbsp;&nbsp; fa-check-square</option>
                                                            <option value="fa fa-arrows">&#xf047; &nbsp;&nbsp;&nbsp; fa-arrows</option>
                                                            <option value="fa fa-step-backward">&#xf048; &nbsp;&nbsp;&nbsp; fa-step-backward</option>
                                                            <option value="fa fa-fast-backward">&#xf049; &nbsp;&nbsp;&nbsp; fa-fast-backward</option>

                                                            <option value="fa fa-backward">&#xf04a; &nbsp;&nbsp;&nbsp; fa-backward</option>   
                                                            <option value="fa fa-play">&#xf04b; &nbsp;&nbsp;&nbsp; fa-play</option>
                                                            <option value="fa fa-pause">&#xf04c; &nbsp;&nbsp;&nbsp; fa-pause</option>
                                                            <option value="fa fa-stop">&#xf04d; &nbsp;&nbsp;&nbsp; fa-stop</option>
                                                            <option value="fa fa-forward">&#xf04e; &nbsp;&nbsp;&nbsp; fa-forward</option>
                                                            <option value="fa fa-fast-forward">&#xf050; &nbsp;&nbsp;&nbsp; fa-fast-forward</option>
                                                            <option value="fa fa-step-forward">&#xf051; &nbsp;&nbsp;&nbsp; fa-step-forward</option>
                                                            <option value="fa fa-eject">&#xf052; &nbsp;&nbsp;&nbsp; fa-eject</option>
                                                            <option value="fa fa-chevron-left">&#xf053; &nbsp;&nbsp;&nbsp; fa-chevron-left</option>
                                                            <option value="fa fa-chevron-right">&#xf054; &nbsp;&nbsp;&nbsp; fa-chevron-right</option>

                                                            <option value="fa fa-plus-circle">&#xf055; &nbsp;&nbsp;&nbsp; fa-plus-circle</option>   
                                                            <option value="fa fa-minus-circle">&#xf056; &nbsp;&nbsp;&nbsp; fa-minus-circle</option>
                                                            <option value="fa fa-times-circle">&#xf057; &nbsp;&nbsp;&nbsp; fa-times-circle</option>
                                                            <option value="fa fa-check-circle">&#xf058; &nbsp;&nbsp;&nbsp; fa-check-circle</option>
                                                            <option value="fa fa-question-circle">&#xf059; &nbsp;&nbsp;&nbsp; fa-question-circle</option>
                                                            <option value="fa fa-info-circle">&#xf05a; &nbsp;&nbsp;&nbsp; fa-info-circle</option>
                                                            <option value="fa fa-crosshairs">&#xf05b; &nbsp;&nbsp;&nbsp; fa-crosshairs</option>
                                                            <option value="fa fa-times-circle">&#xf05c; &nbsp;&nbsp;&nbsp; fa-times-circle</option>
                                                            <option value="fa fa-check-circle">&#xf05d; &nbsp;&nbsp;&nbsp; fa-check-circle</option>
                                                            <option value="fa fa-ban">&#xf05e; &nbsp;&nbsp;&nbsp; fa-ban</option>

                                                            <option value="fa fa-arrow-left">&#xf060; &nbsp;&nbsp;&nbsp; fa-arrow-left</option>   
                                                            <option value="fa fa-arrow-right">&#xf061; &nbsp;&nbsp;&nbsp; fa-arrow-right</option>
                                                            <option value="fa fa-arrow-up">&#xf062; &nbsp;&nbsp;&nbsp; fa-arrow-up</option>
                                                            <option value="fa fa-arrow-down">&#xf063; &nbsp;&nbsp;&nbsp; fa-arrow-down</option>
                                                            <option value="fa fa-share">&#xf064; &nbsp;&nbsp;&nbsp; fa-share</option>
                                                            <option value="fa fa-expand">&#xf065; &nbsp;&nbsp;&nbsp; fa-expand</option>
                                                            <option value="fa fa-compress">&#xf066; &nbsp;&nbsp;&nbsp; fa-compress</option>
                                                            <option value="fa fa-plus">&#xf067; &nbsp;&nbsp;&nbsp; fa-plus</option>
                                                            <option value="fa fa-minus">&#xf068; &nbsp;&nbsp;&nbsp; fa-minus</option>
                                                            <option value="fa fa-asterisk">&#xf069; &nbsp;&nbsp;&nbsp; fa-asterisk</option>

                                                            <option value="fa fa-exclamation-circle">&#xf06a; &nbsp;&nbsp;&nbsp; fa-exclamation-circle</option>   
                                                            <option value="fa fa-gift">&#xf06b; &nbsp;&nbsp;&nbsp; fa-gift</option>
                                                            <option value="fa fa-leaf">&#xf06c; &nbsp;&nbsp;&nbsp; fa-leaf</option>
                                                            <option value="fa fa-fire">&#xf06d; &nbsp;&nbsp;&nbsp; fa-fire</option>
                                                            <option value="fa fa-eye">&#xf06e; &nbsp;&nbsp;&nbsp; fa-eye</option>
                                                            <option value="fa fa-eye-slash">&#xf070; &nbsp;&nbsp;&nbsp; fa-eye-slash</option>
                                                            <option value="fa fa-exclamation-triangle">&#xf071; &nbsp;&nbsp;&nbsp; fa-exclamation-triangle</option>
                                                            <option value="fa fa-plane">&#xf072; &nbsp;&nbsp;&nbsp; fa-plane</option>
                                                            <option value="fa fa-calendar">&#xf073; &nbsp;&nbsp;&nbsp; fa-calendar</option>
                                                            <option value="fa fa-random">&#xf074; &nbsp;&nbsp;&nbsp; fa-random</option>

                                                            <option value="fa fa-comment">&#xf075; &nbsp;&nbsp;&nbsp; fa-comment</option>   
                                                            <option value="fa fa-magnet">&#xf076; &nbsp;&nbsp;&nbsp; fa-magnet</option>
                                                            <option value="fa fa-chevron-up">&#xf077; &nbsp;&nbsp;&nbsp; fa-chevron-up</option>
                                                            <option value="fa fa-chevron-down">&#xf078; &nbsp;&nbsp;&nbsp; fa-chevron-down</option>
                                                            <option value="fa fa-retweet">&#xf079; &nbsp;&nbsp;&nbsp; fa-retweet</option>
                                                            <option value="fa fa-shopping-cart">&#xf07a; &nbsp;&nbsp;&nbsp; fa-shopping-cart</option>
                                                            <option value="fa fa-folder">&#xf07b; &nbsp;&nbsp;&nbsp; fa-folder</option>
                                                            <option value="fa fa-folder-open">&#xf07c; &nbsp;&nbsp;&nbsp; fa-folder-open</option>
                                                            <option value="fa fa-arrows-v">&#xf07d; &nbsp;&nbsp;&nbsp; fa-arrows-v</option>
                                                            <option value="fa fa-arrows-h">&#xf07e; &nbsp;&nbsp;&nbsp; fa-arrows-h</option>

                                                            <option value="fa fa-bar-chart">&#xf080; &nbsp;&nbsp;&nbsp; fa-bar-chart</option>   
                                                            <option value="fa fa-twitter-square">&#xf081; &nbsp;&nbsp;&nbsp; fa-twitter-square</option>
                                                            <option value="fa fa-facebook-square">&#xf082; &nbsp;&nbsp;&nbsp; fa-facebook-square</option>
                                                            <option value="fa fa-camera-retro">&#xf083; &nbsp;&nbsp;&nbsp; fa-camera-retro</option>
                                                            <option value="fa fa-key">&#xf084; &nbsp;&nbsp;&nbsp; fa-key</option>
                                                            <option value="fa fa-cogs">&#xf085; &nbsp;&nbsp;&nbsp; fa-cogs</option>
                                                            <option value="fa fa-comments">&#xf086; &nbsp;&nbsp;&nbsp;fa-comments </option>
                                                            <option value="fa fa-thumbs-o-up">&#xf087; &nbsp;&nbsp;&nbsp; fa-thumbs-o-up</option>
                                                            <option value="fa fa-thumbs-o-down">&#xf088; &nbsp;&nbsp;&nbsp; fa-thumbs-o-down</option>
                                                            <option value="fa fa-star-half">&#xf089; &nbsp;&nbsp;&nbsp; fa-star-half</option>

                                                            <option value="fa fa-heart">&#xf08a; &nbsp;&nbsp;&nbsp; fa-heart</option>   
                                                            <option value="fa fa-sign-out">&#xf08b; &nbsp;&nbsp;&nbsp; fa-sign-out</option>
                                                            <option value="fa fa-linkedin-square">&#xf08c; &nbsp;&nbsp;&nbsp; fa-linkedin-square</option>
                                                            <option value="fa fa-thumb-tack">&#xf08d; &nbsp;&nbsp;&nbsp; fa-thumb-tack</option>
                                                            <option value="fa fa-external-link">&#xf08e; &nbsp;&nbsp;&nbsp; fa-external-link</option>
                                                            <option value="fa fa-sign-in">&#xf090; &nbsp;&nbsp;&nbsp; fa-sign-in</option>
                                                            <option value="fa fa-trophy">&#xf091; &nbsp;&nbsp;&nbsp; fa-trophy</option>
                                                            <option value="fa fa-github-square">&#xf092; &nbsp;&nbsp;&nbsp; fa-github-square</option>
                                                            <option value="fa fa-upload">&#xf093; &nbsp;&nbsp;&nbsp; fa-upload</option>
                                                            <option value="fa fa-lemon">&#xf094; &nbsp;&nbsp;&nbsp; fa-lemon</option>

                                                            <option value="fa fa-phone">&#xf095; &nbsp;&nbsp;&nbsp; fa-phone</option>   
                                                            <option value="fa fa-square">&#xf096; &nbsp;&nbsp;&nbsp; fa-square</option>
                                                            <option value="fa fa-bookmark">&#xf097; &nbsp;&nbsp;&nbsp; fa-bookmark</option>
                                                            <option value="fa fa-phone-square">&#xf098; &nbsp;&nbsp;&nbsp; fa-phone-square</option>
                                                            <option value="fa fa-twitter">&#xf099; &nbsp;&nbsp;&nbsp; fa-twitter</option>
                                                            <option value="fa fa-facebook">&#xf09a; &nbsp;&nbsp;&nbsp; fa-facebook</option>
                                                            <option value="fa fa-github">&#xf09b; &nbsp;&nbsp;&nbsp; fa-github</option>
                                                            <option value="fa fa-unlock">&#xf09c; &nbsp;&nbsp;&nbsp; fa-unlock</option>
                                                            <option value="fa fa-credit-card">&#xf09d; &nbsp;&nbsp;&nbsp; fa-credit-card</option>
                                                            <option value="fa fa-rss">&#xf09e; &nbsp;&nbsp;&nbsp; fa-rss</option>

                                                            <option value="fa fa-hdd">&#xf0a0; &nbsp;&nbsp;&nbsp; fa-hdd</option>   
                                                            <option value="fa fa-bullhorn">&#xf0a1; &nbsp;&nbsp;&nbsp; fa-bullhorn</option>
                                                            <option value="fa fa-bell">&#xf0f3; &nbsp;&nbsp;&nbsp; fa-bell</option>
                                                            <option value="fa fa-certificate">&#xf0a3; &nbsp;&nbsp;&nbsp; fa-certificate</option>
                                                            <option value="fa fa-hand-o-right">&#xf0a4; &nbsp;&nbsp;&nbsp; fa-hand-o-right</option>
                                                            <option value="fa fa-hand-o-left">&#xf0a5; &nbsp;&nbsp;&nbsp; fa-hand-o-left</option>
                                                            <option value="fa fa-hand-o-up">&#xf0a6; &nbsp;&nbsp;&nbsp; fa-hand-o-up</option>
                                                            <option value="fa fa-hand-o-down">&#xf0a7; &nbsp;&nbsp;&nbsp; fa-hand-o-down</option>
                                                            <option value="fa fa-arrow-circle-left">&#xf0a8; &nbsp;&nbsp;&nbsp; fa-arrow-circle-left</option>
                                                            <option value="fa fa-arrow-circle-right">&#xf0a9; &nbsp;&nbsp;&nbsp; fa-arrow-circle-right</option>

                                                            <option value="fa fa-arrow-circle-up">&#xf0aa; &nbsp;&nbsp;&nbsp; fa-arrow-circle-up</option>   
                                                            <option value="fa fa-arrow-circle-down">&#xf0ab; &nbsp;&nbsp;&nbsp; fa-arrow-circle-down</option>
                                                            <option value="fa fa-globe">&#xf0ac; &nbsp;&nbsp;&nbsp; fa-globe</option>
                                                            <option value="fa fa-wrench">&#xf0ad; &nbsp;&nbsp;&nbsp; fa-wrench</option>
                                                            <option value="fa fa-tasks">&#xf0ae; &nbsp;&nbsp;&nbsp; fa-tasks</option>
                                                            <option value="fa fa-filter">&#xf0b0; &nbsp;&nbsp;&nbsp; fa-filter</option>
                                                            <option value="fa fa-briefcase">&#xf0b1; &nbsp;&nbsp;&nbsp;fa-briefcase </option>
                                                            <option value="fa fa-arrows-alt">&#xf0b2; &nbsp;&nbsp;&nbsp; fa-arrows-alt</option>
                                                            <option value="fa fa-users">&#xf0c0; &nbsp;&nbsp;&nbsp; fa-users</option>
                                                            <option value="fa fa-link">&#xf0c1; &nbsp;&nbsp;&nbsp; fa-link</option>

                                                            <option value="fa fa-cloud">&#xf0c2; &nbsp;&nbsp;&nbsp; fa-cloud</option>   
                                                            <option value="fa fa-flask">&#xf0c3; &nbsp;&nbsp;&nbsp; fa-flask</option>
                                                            <option value="fa fa-scissors">&#xf0c4; &nbsp;&nbsp;&nbsp; fa-scissors</option>
                                                            <option value="fa fa-files">&#xf0c5; &nbsp;&nbsp;&nbsp; fa-files</option>
                                                            <option value="fa fa-paperclip">&#xf0c6; &nbsp;&nbsp;&nbsp; fa-paperclip</option>
                                                            <option value="fa fa-floppy">&#xf0c7; &nbsp;&nbsp;&nbsp; fa-floppy</option>
                                                            <option value="fa fa-square">&#xf0c8; &nbsp;&nbsp;&nbsp; fa-square</option>
                                                            <option value="fa fa-bars">&#xf0c9; &nbsp;&nbsp;&nbsp; fa-bars</option>
                                                            <option value="fa fa-list-ul">&#xf0ca; &nbsp;&nbsp;&nbsp; fa-list-ul</option>
                                                            <option value="fa fa-list-ol">&#xf0cb; &nbsp;&nbsp;&nbsp; fa-list-ol</option>


                                                            <option value="fa fa-strikethrough">&#xf0cc; &nbsp;&nbsp;&nbsp; fa-strikethrough</option>   
                                                            <option value="fa fa-underline">&#xf0cd; &nbsp;&nbsp;&nbsp; fa-underline</option>
                                                            <option value="fa fa-table">&#xf0ce; &nbsp;&nbsp;&nbsp; fa-table</option>
                                                            <option value="fa fa-magic">&#xf0d0; &nbsp;&nbsp;&nbsp; fa-magic</option>
                                                            <option value="fa fa-truck">&#xf0d1; &nbsp;&nbsp;&nbsp; fa-truck</option>
                                                            <option value="fa fa-pinterest">&#xf0d2; &nbsp;&nbsp;&nbsp;fa-pinterest </option>
                                                            <option value="fa fa-pinterest-square">&#xf0d3; &nbsp;&nbsp;&nbsp; fa-pinterest-square</option>
                                                            <option value="fa fa-google-plus-square">&#xf0d4; &nbsp;&nbsp;&nbsp; fa-google-plus-square</option>
                                                            <option value="fa fa-google-plus">&#xf0d5; &nbsp;&nbsp;&nbsp; fa-google-plus</option>
                                                            <option value="fa fa-money">&#xf0d6; &nbsp;&nbsp;&nbsp; fa-money</option>

                                                            <option value="fa fa-caret-down">&#xf0d7; &nbsp;&nbsp;&nbsp; fa-caret-down</option>   
                                                            <option value="fa fa-caret-up">&#xf0d8; &nbsp;&nbsp;&nbsp; fa-caret-up</option>
                                                            <option value="fa fa-caret-left">&#xf0d9; &nbsp;&nbsp;&nbsp; fa-caret-left</option>
                                                            <option value="fa fa-caret-right">&#xf0da; &nbsp;&nbsp;&nbsp; fa-caret-right</option>
                                                            <option value="fa fa-columns">&#xf0db; &nbsp;&nbsp;&nbsp; fa-columns</option>
                                                            <option value="fa fa-sort">&#xf0dc; &nbsp;&nbsp;&nbsp; fa-sort</option>
                                                            <option value="fa fa-sort-desc">&#xf0dd; &nbsp;&nbsp;&nbsp; fa-sort-desc</option>
                                                            <option value="fa fa-sort-asc">&#xf0de; &nbsp;&nbsp;&nbsp; fa-sort-asc</option>
                                                            <option value="fa fa-envelope">&#xf0e0; &nbsp;&nbsp;&nbsp; fa-envelope</option>
                                                            <option value="fa fa-linkedin">&#xf0e1; &nbsp;&nbsp;&nbsp; fa-linkedin</option>

                                                            <option value="fa fa-undo">&#xf0e2; &nbsp;&nbsp;&nbsp; fa-undo</option>   
                                                            <option value="fa fa-gavel">&#xf0e3; &nbsp;&nbsp;&nbsp; fa-gavel</option>
                                                            <option value="fa fa-tachometer">&#xf0e4; &nbsp;&nbsp;&nbsp; fa-tachometer</option>
                                                            <option value="fa fa-comment">&#xf0e5; &nbsp;&nbsp;&nbsp;fa-comment-o </option>
                                                            <option value="fa fa-comments">&#xf0e6; &nbsp;&nbsp;&nbsp; fa-comments</option>
                                                            <option value="fa fa-bolt">&#xf0e7; &nbsp;&nbsp;&nbsp; fa-bolt</option>
                                                            <option value="fa fa-sitemap">&#xf0e8; &nbsp;&nbsp;&nbsp; fa-sitemap</option>
                                                            <option value="fa fa-umbrella">&#xf0e9; &nbsp;&nbsp;&nbsp; fa-umbrella</option>
                                                            <option value="fa fa-clipboard">&#xf0ea; &nbsp;&nbsp;&nbsp; fa-clipboard</option>
                                                            <option value="fa fa-lightbulb">&#xf0eb; &nbsp;&nbsp;&nbsp; fa-lightbulb</option>


                                                            <option value="fa fa-exchange">&#xf0ec; &nbsp;&nbsp;&nbsp; fa-exchange</option>   
                                                            <option value="fa fa-cloud-download">&#xf0ed; &nbsp;&nbsp;&nbsp; fa-cloud-download</option>
                                                            <option value="fa fa-cloud-upload">&#xf0ee; &nbsp;&nbsp;&nbsp; fa-cloud-upload</option>
                                                            <option value="fa fa-user-md">&#xf0f0; &nbsp;&nbsp;&nbsp; fa-user-md</option>
                                                            <option value="fa fa-stethoscope">&#xf0f1; &nbsp;&nbsp;&nbsp; fa-stethoscope</option>
                                                            <option value="fa fa-suitcase">&#xf0f2; &nbsp;&nbsp;&nbsp; fa-suitcase</option>
                                                            <option value="fa fa-bell">&#xf0a2; &nbsp;&nbsp;&nbsp; fa-bell</option>
                                                            <option value="fa fa-coffee">&#xf0f4; &nbsp;&nbsp;&nbsp; fa-coffee</option>
                                                            <option value="fa fa-cutlery">&#xf0f5; &nbsp;&nbsp;&nbsp; fa-cutlery</option>
                                                            <option value="fa fa-file-text">&#xf0f6; &nbsp;&nbsp;&nbsp; fa-file-text</option>

                                                            <option value="fa fa-building">&#xf0f7; &nbsp;&nbsp;&nbsp; fa-building</option>   
                                                            <option value="fa fa-hospital">&#xf0f8; &nbsp;&nbsp;&nbsp; fa-hospital</option>
                                                            <option value="fa fa-ambulance">&#xf0f9; &nbsp;&nbsp;&nbsp; fa-ambulance</option>
                                                            <option value="fa fa-medkit">&#xf0fa; &nbsp;&nbsp;&nbsp; fa-medkit</option>
                                                            <option value="fa fa-fighter-jet">&#xf0fb; &nbsp;&nbsp;&nbsp; fa-fighter-jet</option>
                                                            <option value="fa fa-beer">&#xf0fc; &nbsp;&nbsp;&nbsp; fa-beer</option>
                                                            <option value="fa fa-h-square">&#xf0fd; &nbsp;&nbsp;&nbsp; fa-h-square</option>
                                                            <option value="fa fa-plus-square">&#xf0fe; &nbsp;&nbsp;&nbsp; fa-plus-square</option>
                                                            <option value="fa fa-angle-double-left">&#xf100; &nbsp;&nbsp;&nbsp; fa-angle-double-left</option>
                                                            <option value="fa fa-angle-double-right">&#xf101; &nbsp;&nbsp;&nbsp; fa-angle-double-right</option>

                                                            <option value="fa fa-angle-double-up">&#xf102; &nbsp;&nbsp;&nbsp; fa-angle-double-up</option>   
                                                            <option value="fa fa-angle-double-down">&#xf103; &nbsp;&nbsp;&nbsp; fa-angle-double-down</option>
                                                            <option value="fa fa-angle-left">&#xf104; &nbsp;&nbsp;&nbsp; fa-angle-left</option>
                                                            <option value="fa fa-angle-right">&#xf105; &nbsp;&nbsp;&nbsp; fa-angle-right</option>
                                                            <option value="fa fa-angle-up">&#xf106; &nbsp;&nbsp;&nbsp; fa-angle-up</option>
                                                            <option value="fa fa-angle-down">&#xf107; &nbsp;&nbsp;&nbsp; fa-angle-down</option>
                                                            <option value="fa fa-desktop">&#xf108; &nbsp;&nbsp;&nbsp; fa-desktop</option>
                                                            <option value="fa fa-laptop">&#xf109; &nbsp;&nbsp;&nbsp; fa-laptop</option>
                                                            <option value="fa fa-tablet">&#xf10a; &nbsp;&nbsp;&nbsp; fa-tablet</option>
                                                            <option value="fa fa-mobile">&#xf10b; &nbsp;&nbsp;&nbsp; fa-mobile</option>

                                                            <option value="fa fa-circle">&#xf10c; &nbsp;&nbsp;&nbsp;fa-circle-o </option>   
                                                            <option value="fa fa-quote-left">&#xf10d; &nbsp;&nbsp;&nbsp; fa-quote-left</option>
                                                            <option value="fa fa-quote-right">&#xf10e; &nbsp;&nbsp;&nbsp; fa-quote-right</option>
                                                            <option value="fa fa-spinner">&#xf110; &nbsp;&nbsp;&nbsp; fa-spinner</option>
                                                            <option value="fa fa-circle">&#xf111; &nbsp;&nbsp;&nbsp; fa-circle</option>
                                                            <option value="fa fa-reply">&#xf112; &nbsp;&nbsp;&nbsp; fa-reply</option>
                                                            <option value="fa fa-github-alt">&#xf113; &nbsp;&nbsp;&nbsp; fa-github-alt</option>
                                                            <option value="fa fa-folder">&#xf114; &nbsp;&nbsp;&nbsp; fa-folder</option>
                                                            <option value="fa fa-folder-open">&#xf115; &nbsp;&nbsp;&nbsp; fa-folder-open</option>
                                                            <option value="fa fa-smile">&#xf118; &nbsp;&nbsp;&nbsp; fa-smile</option>

                                                            <option value="fa fa-frown">&#xf119; &nbsp;&nbsp;&nbsp; fa-frown</option>   
                                                            <option value="fa fa-meh">&#xf11a; &nbsp;&nbsp;&nbsp; fa-meh</option>
                                                            <option value="fa fa-gamepad">&#xf11b; &nbsp;&nbsp;&nbsp; fa-gamepad</option>
                                                            <option value="fa fa-keyboard">&#xf11c; &nbsp;&nbsp;&nbsp; fa-keyboard</option>
                                                            <option value="fa fa-flag">&#xf11d; &nbsp;&nbsp;&nbsp; fa-flag</option>
                                                            <option value="fa fa-flag-checkered">&#xf11e; &nbsp;&nbsp;&nbsp; fa-flag-checkered</option>
                                                            <option value="fa fa-terminal">&#xf120; &nbsp;&nbsp;&nbsp; fa-terminal</option>
                                                            <option value="fa fa-code">&#xf121; &nbsp;&nbsp;&nbsp; fa-code</option>
                                                            <option value="fa fa-reply-all">&#xf122; &nbsp;&nbsp;&nbsp; fa-reply-all</option>

                                                            <option value="fa fa-location-arrow">&#xf124; &nbsp;&nbsp;&nbsp; fa-location-arrow</option>   
                                                            <option value="fa fa-crop">&#xf125; &nbsp;&nbsp;&nbsp; fa-crop</option>
                                                            <option value="fa fa-code-fork">&#xf126; &nbsp;&nbsp;&nbsp; fa-code-fork</option>
                                                            <option value="fa fa-chain-broken">&#xf127; &nbsp;&nbsp;&nbsp; fa-chain-broken</option>
                                                            <option value="fa fa-question">&#xf128; &nbsp;&nbsp;&nbsp; fa-question</option>
                                                            <option value="fa fa-info">&#xf129; &nbsp;&nbsp;&nbsp; fa-info</option>
                                                            <option value="fa fa-exclamation">&#xf12a; &nbsp;&nbsp;&nbsp; fa-exclamation</option>
                                                            <option value="fa fa-superscript">&#xf12b; &nbsp;&nbsp;&nbsp; fa-superscript</option>
                                                            <option value="fa fa-subscript">&#xf12c; &nbsp;&nbsp;&nbsp; fa-subscript</option>
                                                            <option value="fa fa-eraser">&#xf12d; &nbsp;&nbsp;&nbsp; fa-eraser</option>

                                                            <option value="fa fa-puzzle-piece">&#xf12e; &nbsp;&nbsp;&nbsp; fa-puzzle-piece</option>   
                                                            <option value="fa fa-microphone">&#xf130; &nbsp;&nbsp;&nbsp; fa-microphone</option>
                                                            <option value="fa fa-microphone-slash">&#xf131; &nbsp;&nbsp;&nbsp; fa-microphone-slash</option>
                                                            <option value="fa fa-shield">&#xf132; &nbsp;&nbsp;&nbsp; fa-shield</option>
                                                            <option value="fa fa-calendar">&#xf133; &nbsp;&nbsp;&nbsp; fa-calendar</option>
                                                            <option value="fa fa-fire-extinguisher">&#xf134; &nbsp;&nbsp;&nbsp; fa-fire-extinguisher</option>
                                                            <option value="fa fa-rocket">&#xf135; &nbsp;&nbsp;&nbsp; fa-rocket</option>
                                                            <option value="fa fa-maxcdn">&#xf136; &nbsp;&nbsp;&nbsp; fa-maxcdn</option>
                                                            <option value="fa fa-chevron-circle-left">&#xf137; &nbsp;&nbsp;&nbsp; fa-chevron-circle-left</option>
                                                            <option value="fa fa-chevron-circle-right">&#xf138; &nbsp;&nbsp;&nbsp; fa-chevron-circle-right</option>

                                                            <option value="fa fa-chevron-circle-up">&#xf139; &nbsp;&nbsp;&nbsp; fa-chevron-circle-up</option>   
                                                            <option value="fa fa-chevron-circle-down">&#xf13a; &nbsp;&nbsp;&nbsp; fa-chevron-circle-down</option>
                                                            <option value="fa fa-html5">&#xf13b; &nbsp;&nbsp;&nbsp; fa-html5</option>
                                                            <option value="fa fa-css3">&#xf13c; &nbsp;&nbsp;&nbsp; fa-css3</option>
                                                            <option value="fa fa-anchor">&#xf13d; &nbsp;&nbsp;&nbsp; fa-anchor</option>
                                                            <option value="fa fa-unlock-alt">&#xf13e; &nbsp;&nbsp;&nbsp; fa-unlock-alt</option>
                                                            <option value="fa fa-bullseye">&#xf140; &nbsp;&nbsp;&nbsp; fa-bullseye</option>
                                                            <option value="fa fa-ellipsis-h">&#xf141; &nbsp;&nbsp;&nbsp; fa-ellipsis-h</option>
                                                            <option value="fa fa-ellipsis-v">&#xf142; &nbsp;&nbsp;&nbsp; fa-ellipsis-v</option>
                                                            <option value="fa fa-rss-square">&#xf143; &nbsp;&nbsp;&nbsp; fa-rss-square</option>

                                                            <option value="fa fa-play-circle">&#xf144; &nbsp;&nbsp;&nbsp; fa-play-circle</option>   
                                                            <option value="fa fa-ticket">&#xf145; &nbsp;&nbsp;&nbsp; fa-ticket</option>
                                                            <option value="fa fa-minus-square">&#xf146; &nbsp;&nbsp;&nbsp; fa-minus-square</option>
                                                            <option value="fa fa-level-up">&#xf148; &nbsp;&nbsp;&nbsp; fa-level-up</option>
                                                            <option value="fa fa-level-down">&#xf149; &nbsp;&nbsp;&nbsp; fa-level-down</option>
                                                            <option value="fa fa-check-square">&#xf14a; &nbsp;&nbsp;&nbsp; fa-check-square</option>
                                                            <option value="fa fa-pencil-square">&#xf14b; &nbsp;&nbsp;&nbsp; fa-pencil-square</option>
                                                            <option value="fa fa-external-link-square">&#xf14c; &nbsp;&nbsp;&nbsp; fa-external-link-square</option>
                                                            <option value="fa fa-share-square">&#xf14d; &nbsp;&nbsp;&nbsp; fa-share-square</option>

                                                            <option value="fa fa-compass">&#xf14e; &nbsp;&nbsp;&nbsp; fa-compass</option>   
                                                            <option value="fa fa-caret-square-o-down">&#xf150; &nbsp;&nbsp;&nbsp; fa-caret-square-o-down</option>
                                                            <option value="fa fa-caret-square-o-up">&#xf151; &nbsp;&nbsp;&nbsp; fa-caret-square-o-up</option>
                                                            <option value="fa fa-caret-square-o-right">&#xf152; &nbsp;&nbsp;&nbsp; fa-caret-square-o-right</option>
                                                            <option value="fa fa-eur">&#xf153; &nbsp;&nbsp;&nbsp; fa-eur</option>
                                                            <option value="fa fa-gbp">&#xf154; &nbsp;&nbsp;&nbsp; fa-gbp</option>
                                                            <option value="fa fa-usd">&#xf155; &nbsp;&nbsp;&nbsp; fa-usd</option>
                                                            <option value="fa fa-inr">&#xf156; &nbsp;&nbsp;&nbsp; fa-inr</option>
                                                            <option value="fa fa-jpy">&#xf157; &nbsp;&nbsp;&nbsp; fa-jpy</option>
                                                            <option value="fa fa-rub">&#xf158; &nbsp;&nbsp;&nbsp; fa-rub</option>

                                                            <option value="fa fa-krw">&#xf159; &nbsp;&nbsp;&nbsp; fa-krw</option>   
                                                            <option value="fa fa-btc">&#xf15a; &nbsp;&nbsp;&nbsp; fa-btc</option>
                                                            <option value="fa fa-file">&#xf15b; &nbsp;&nbsp;&nbsp; fa-file</option>
                                                            <option value="fa fa-file-text">&#xf15c; &nbsp;&nbsp;&nbsp; fa-file-text</option>
                                                            <option value="fa fa-sort-alpha-asc">&#xf15d; &nbsp;&nbsp;&nbsp; fa-sort-alpha-asc</option>
                                                            <option value="fa fa-sort-alpha-desc">&#xf15e; &nbsp;&nbsp;&nbsp; fa-sort-alpha-desc</option>
                                                            <option value="fa fa-sort-amount-asc">&#xf160; &nbsp;&nbsp;&nbsp; fa-sort-amount-asc</option>
                                                            <option value="fa fa-sort-amount-desc">&#xf161; &nbsp;&nbsp;&nbsp; fa-sort-amount-desc</option>
                                                            <option value="fa fa-sort-numeric-asc">&#xf162; &nbsp;&nbsp;&nbsp; fa-sort-numeric-asc</option>
                                                            <option value="fa fa-sort-numeric-desc">&#xf163; &nbsp;&nbsp;&nbsp; fa-sort-numeric-desc</option>

                                                            <option value="fa fa-thumbs-up">&#xf164; &nbsp;&nbsp;&nbsp; fa-thumbs-up</option>   
                                                            <option value="fa fa-thumbs-down">&#xf165; &nbsp;&nbsp;&nbsp; fa-thumbs-down</option>
                                                            <option value="fa fa-youtube-square">&#xf166; &nbsp;&nbsp;&nbsp; fa-youtube-square</option>
                                                            <option value="fa fa-youtube">&#xf167; &nbsp;&nbsp;&nbsp; fa-youtube</option>
                                                            <option value="fa fa-xing">&#xf168; &nbsp;&nbsp;&nbsp; fa-xing</option>
                                                            <option value="fa fa-xing-square">&#xf169; &nbsp;&nbsp;&nbsp; fa-xing-square</option>
                                                            <option value="fa fa-youtube-play">&#xf16a; &nbsp;&nbsp;&nbsp; fa-youtube-play</option>
                                                            <option value="fa fa-dropbox">&#xf16b; &nbsp;&nbsp;&nbsp; fa-dropbox</option>
                                                            <option value="fa fa-stack-overflow">&#xf16c; &nbsp;&nbsp;&nbsp; fa-stack-overflow</option>
                                                            <option value="fa fa-instagram">&#xf16d; &nbsp;&nbsp;&nbsp; fa-instagram</option>

                                                            <option value="fa fa-flickr">&#xf16e; &nbsp;&nbsp;&nbsp; fa-flickr</option>   
                                                            <option value="fa fa-adn">&#xf170; &nbsp;&nbsp;&nbsp; fa-adn</option>
                                                            <option value="fa fa-bitbucket">&#xf171; &nbsp;&nbsp;&nbsp; fa-bitbucket</option>
                                                            <option value="fa fa-bitbucket-square">&#xf172; &nbsp;&nbsp;&nbsp; fa-bitbucket-square</option>
                                                            <option value="fa fa-tumblr">&#xf173; &nbsp;&nbsp;&nbsp; fa-tumblr</option>
                                                            <option value="fa fa-tumblr-square">&#xf174; &nbsp;&nbsp;&nbsp; fa-tumblr-square</option>
                                                            <option value="fa fa-long-arrow-down">&#xf175; &nbsp;&nbsp;&nbsp; fa-long-arrow-down</option>
                                                            <option value="fa fa-long-arrow-up">&#xf176; &nbsp;&nbsp;&nbsp; fa-long-arrow-up</option>
                                                            <option value="fa fa-long-arrow-left">&#xf177; &nbsp;&nbsp;&nbsp; fa-long-arrow-left</option>
                                                            <option value="fa fa-long-arrow-right">&#xf178; &nbsp;&nbsp;&nbsp; fa-long-arrow-right</option>

                                                            <option value="fa fa-apple">&#xf179; &nbsp;&nbsp;&nbsp; fa-apple</option>   
                                                            <option value="fa fa-windows">&#xf17a; &nbsp;&nbsp;&nbsp; fa-windows</option>
                                                            <option value="fa fa-android">&#xf17b; &nbsp;&nbsp;&nbsp; fa-android</option>
                                                            <option value="fa fa-linux">&#xf17c; &nbsp;&nbsp;&nbsp; fa-linux</option>
                                                            <option value="fa fa-dribbble">&#xf17d; &nbsp;&nbsp;&nbsp; fa-dribbble</option>
                                                            <option value="fa fa-skype">&#xf17e; &nbsp;&nbsp;&nbsp; fa-skype</option>
                                                            <option value="fa fa-foursquare">&#xf180; &nbsp;&nbsp;&nbsp; fa-foursquare</option>
                                                            <option value="fa fa-trello">&#xf181; &nbsp;&nbsp;&nbsp; fa-trello</option>
                                                            <option value="fa fa-female">&#xf182; &nbsp;&nbsp;&nbsp; fa-female</option>
                                                            <option value="fa fa-male">&#xf183; &nbsp;&nbsp;&nbsp; fa-male</option>

                                                            <option value="fa fa-gratipay">&#xf184; &nbsp;&nbsp;&nbsp; fa-gratipay</option>   
                                                            <option value="fa fa-sun">&#xf185; &nbsp;&nbsp;&nbsp; fa-sun</option>
                                                            <option value="fa fa-moo">&#xf186; &nbsp;&nbsp;&nbsp; fa-moon</option>
                                                            <option value="fa fa-archive">&#xf187; &nbsp;&nbsp;&nbsp; fa-archive</option>
                                                            <option value="fa fa-bug">&#xf188; &nbsp;&nbsp;&nbsp; fa-bug</option>
                                                            <option value="fa fa-vk">&#xf189; &nbsp;&nbsp;&nbsp; fa-vk</option>
                                                            <option value="fa fa-weibo">&#xf18a; &nbsp;&nbsp;&nbsp; fa-weibo</option>
                                                            <option value="fa fa-renren">&#xf18b; &nbsp;&nbsp;&nbsp; fa-renren</option>
                                                            <option value="fa fa-pagelines">&#xf18c; &nbsp;&nbsp;&nbsp; fa-pagelines</option>
                                                            <option value="fa fa-stack-exchange">&#xf18d; &nbsp;&nbsp;&nbsp; fa-stack-exchange</option>

                                                            <option value="fa fa-arrow-circle-o-right">&#xf18e; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-right</option>   
                                                            <option value="fa fa-arrow-circle-o-left">&#xf190; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-left</option>
                                                            <option value="fa fa-caret-square-o-left">&#xf191; &nbsp;&nbsp;&nbsp; fa-caret-square-o-left</option>
                                                            <option value="fa fa-dot-circle">&#xf192; &nbsp;&nbsp;&nbsp; fa-dot-circle</option>
                                                            <option value="fa fa-wheelchair">&#xf193; &nbsp;&nbsp;&nbsp; fa-wheelchair</option>
                                                            <option value="fa fa-vimeo-square">&#xf194; &nbsp;&nbsp;&nbsp; fa-vimeo-square</option>
                                                            <option value="fa fa-try">&#xf195; &nbsp;&nbsp;&nbsp; fa-try</option>
                                                            <option value="fa fa-space-shuttle">&#xf197; &nbsp;&nbsp;&nbsp; fa-space-shuttle</option>
                                                            <option value="fa fa-slack">&#xf198; &nbsp;&nbsp;&nbsp; fa-slack</option>

                                                            <option value="fa fa-envelope-square">&#xf199; &nbsp;&nbsp;&nbsp; fa-envelope-square</option>   
                                                            <option value="fa fa-wordpress">&#xf19a; &nbsp;&nbsp;&nbsp; fa-wordpress</option>
                                                            <option value="fa fa-openid">&#xf19b; &nbsp;&nbsp;&nbsp; fa-openid</option>
                                                            <option value="fa fa-university">&#xf19c; &nbsp;&nbsp;&nbsp; fa-university</option>
                                                            <option value="fa fa-graduation-cap">&#xf19d; &nbsp;&nbsp;&nbsp; fa-graduation-cap</option>
                                                            <option value="fa fa-yahoo">&#xf19e; &nbsp;&nbsp;&nbsp; fa-yahoo</option>
                                                            <option value="fa fa-google">&#xf1a0; &nbsp;&nbsp;&nbsp; fa-google</option>
                                                            <option value="fa fa-reddit">&#xf1a1; &nbsp;&nbsp;&nbsp; fa-reddit</option>
                                                            <option value="fa fa-reddit-square">&#xf1a2; &nbsp;&nbsp;&nbsp; fa-reddit-square</option>
                                                            <option value="fa fa-stumbleupon-circle">&#xf1a3; &nbsp;&nbsp;&nbsp; fa-stumbleupon-circle</option>

                                                            <option value="fa fa-stumbleupon">&#xf1a4; &nbsp;&nbsp;&nbsp; fa-stumbleupon</option>   
                                                            <option value="fa fa-delicious">&#xf1a5; &nbsp;&nbsp;&nbsp; fa-delicious</option>
                                                            <option value="fa fa-digg">&#xf1a6; &nbsp;&nbsp;&nbsp; fa-digg</option>
                                                            <option value="fa fa-pied-piper-pp">&#xf1a7; &nbsp;&nbsp;&nbsp; fa-pied-piper-pp</option>
                                                            <option value="fa fa-pied-piper-alt">&#xf1a8; &nbsp;&nbsp;&nbsp; fa-pied-piper-alt</option>
                                                            <option value="fa fa-drupal">&#xf1a9; &nbsp;&nbsp;&nbsp; fa-drupal</option>
                                                            <option value="fa fa-joomla">&#xf1aa; &nbsp;&nbsp;&nbsp; fa-joomla</option>
                                                            <option value="fa fa-language">&#xf1ab; &nbsp;&nbsp;&nbsp; fa-language</option>
                                                            <option value="fa fa-fax">&#xf1ac; &nbsp;&nbsp;&nbsp; fa-fax</option>
                                                            <option value="fa fa-building">&#xf1ad; &nbsp;&nbsp;&nbsp; fa-building</option>

                                                            <option value="fa fa-child">&#xf1ae; &nbsp;&nbsp;&nbsp; fa-child</option>   
                                                            <option value="fa fa-paw">&#xf1b0; &nbsp;&nbsp;&nbsp; fa-paw</option>
                                                            <option value="fa fa-spoon">&#xf1b1; &nbsp;&nbsp;&nbsp; fa-spoon</option>
                                                            <option value="fa fa-cube">&#xf1b2; &nbsp;&nbsp;&nbsp; fa-cube</option>
                                                            <option value="fa fa-cubes">&#xf1b3; &nbsp;&nbsp;&nbsp; fa-cubes</option>
                                                            <option value="fa fa-behance">&#xf1b4; &nbsp;&nbsp;&nbsp; fa-behance</option>
                                                            <option value="fa fa-behance-square">&#xf1b5; &nbsp;&nbsp;&nbsp; fa-behance-square</option>
                                                            <option value="fa fa-steam">&#xf1b6; &nbsp;&nbsp;&nbsp; fa-steam</option>
                                                            <option value="fa fa-steam-square">&#xf1b7; &nbsp;&nbsp;&nbsp; fa-steam-square</option>
                                                            <option value="fa fa-recycle">&#xf1b8; &nbsp;&nbsp;&nbsp; fa-recycle</option>

                                                            <option value="fa fa-car">&#xf1b9; &nbsp;&nbsp;&nbsp; fa-car</option>   
                                                            <option value="fa fa-taxi">&#xf1ba; &nbsp;&nbsp;&nbsp; fa-taxi</option>
                                                            <option value="fa fa-tree">&#xf1bb; &nbsp;&nbsp;&nbsp; fa-tree</option>
                                                            <option value="fa fa-spotify">&#xf1bc; &nbsp;&nbsp;&nbsp; fa-spotify</option>
                                                            <option value="fa fa-deviantart">&#xf1bd; &nbsp;&nbsp;&nbsp; fa-deviantart</option>
                                                            <option value="fa fa-soundcloud">&#xf1be; &nbsp;&nbsp;&nbsp; fa-soundcloud</option>
                                                            <option value="fa fa-database">&#xf1c0; &nbsp;&nbsp;&nbsp; fa-database</option>
                                                            <option value="fa fa-file-pdf">&#xf1c1; &nbsp;&nbsp;&nbsp; fa-file-pdf</option>
                                                            <option value="fa fa-file-word">&#xf1c2; &nbsp;&nbsp;&nbsp; fa-file-word</option>
                                                            <option value="fa fa-file-excel">&#xf1c3; &nbsp;&nbsp;&nbsp; fa-file-excel</option>

                                                            <option value="fa fa-file-powerpoint">&#xf1c4; &nbsp;&nbsp;&nbsp; fa-file-powerpoint</option>   
                                                            <option value="fa fa-file-image">&#xf1c5; &nbsp;&nbsp;&nbsp; fa-file-image</option>
                                                            <option value="fa fa-file-archive">&#xf1c6; &nbsp;&nbsp;&nbsp; fa-file-archive</option>
                                                            <option value="fa fa-file-audio">&#xf1c7; &nbsp;&nbsp;&nbsp; fa-file-audio</option>
                                                            <option value="fa fa-file-video">&#xf1c8; &nbsp;&nbsp;&nbsp; fa-file-video</option>
                                                            <option value="fa fa-file-code">&#xf1c9; &nbsp;&nbsp;&nbsp; fa-file-code</option>
                                                            <option value="fa fa-vine">&#xf1ca; &nbsp;&nbsp;&nbsp; fa-vine</option>
                                                            <option value="fa fa-codepen">&#xf1cb; &nbsp;&nbsp;&nbsp; fa-codepen</option>
                                                            <option value="fa fa-jsfiddle">&#xf1cc; &nbsp;&nbsp;&nbsp; fa-jsfiddle</option>
                                                            <option value="fa fa-life-ring">&#xf1cd; &nbsp;&nbsp;&nbsp; fa-life-ring</option>

                                                            <option value="fa fa-circle-o-notch">&#xf1ce; &nbsp;&nbsp;&nbsp; fa-circle-o-notch</option>   
                                                            <option value="fa fa-rebel">&#xf1d0; &nbsp;&nbsp;&nbsp; fa-rebel</option>
                                                            <option value="fa fa-empire">&#xf1d1; &nbsp;&nbsp;&nbsp; fa-empire</option>
                                                            <option value="fa fa-git-square">&#xf1d2; &nbsp;&nbsp;&nbsp; fa-git-square</option>
                                                            <option value="fa fa-git">&#xf1d3; &nbsp;&nbsp;&nbsp; fa-git</option>
                                                            <option value="fa fa-hacker-news">&#xf1d4; &nbsp;&nbsp;&nbsp; fa-hacker-news</option>
                                                            <option value="fa fa-tencent-weibo">&#xf1d5; &nbsp;&nbsp;&nbsp; fa-tencent-weibo</option>
                                                            <option value="fa fa-qq">&#xf1d6; &nbsp;&nbsp;&nbsp; fa-qq</option>
                                                            <option value="fa fa-weixin">&#xf1d7; &nbsp;&nbsp;&nbsp; fa-weixin</option>
                                                            <option value="fa fa-paper-plane">&#xf1d8; &nbsp;&nbsp;&nbsp; fa-paper-plane</option>

                                                              
                                                            <option value="fa fa-history">&#xf1da; &nbsp;&nbsp;&nbsp; fa-history</option>
                                                            <option value="fa fa-circle-thin">&#xf1db; &nbsp;&nbsp;&nbsp; fa-circle-thin</option>
                                                            <option value="fa fa-header">&#xf1dc; &nbsp;&nbsp;&nbsp; fa-header</option>
                                                            <option value="fa fa-paragraph">&#xf1dd; &nbsp;&nbsp;&nbsp; fa-paragraph</option>
                                                            <option value="fa fa-sliders">&#xf1de; &nbsp;&nbsp;&nbsp; fa-sliders</option>
                                                            <option value="fa fa-share-alt">&#xf1e0; &nbsp;&nbsp;&nbsp; fa-share-alt</option>
                                                            <option value="fa fa-share-alt-square">&#xf1e1; &nbsp;&nbsp;&nbsp; fa-share-alt-square</option>
                                                            <option value="fa fa-bomb">&#xf1e2; &nbsp;&nbsp;&nbsp; fa-bomb</option>
                                                            <option value="fa fa-futbol">&#xf1e3; &nbsp;&nbsp;&nbsp; fa-futbol</option>

                                                            <option value="fa fa-tty">&#xf1e4; &nbsp;&nbsp;&nbsp; fa-tty</option>   
                                                            <option value="fa fa-binoculars">&#xf1e5; &nbsp;&nbsp;&nbsp; fa-binoculars</option>
                                                            <option value="fa fa-plug">&#xf1e6; &nbsp;&nbsp;&nbsp; fa-plug</option>
                                                            <option value="fa fa-slideshare">&#xf1e7; &nbsp;&nbsp;&nbsp; fa-slideshare</option>
                                                            <option value="fa fa-twitch">&#xf1e8; &nbsp;&nbsp;&nbsp; fa-twitch</option>
                                                            <option value="fa fa-yelp">&#xf1e9; &nbsp;&nbsp;&nbsp; fa-yelp</option>
                                                            <option value="fa fa-newspaper">&#xf1ea; &nbsp;&nbsp;&nbsp; fa-newspaper</option>
                                                            <option value="fa fa-wifi">&#xf1eb; &nbsp;&nbsp;&nbsp; fa-wifi</option>
                                                            <option value="fa fa-calculator">&#xf1ec; &nbsp;&nbsp;&nbsp; fa-calculator</option>
                                                            <option value="fa fa-paypal">&#xf1ed; &nbsp;&nbsp;&nbsp; fa-paypal</option>

                                                            <option value="fa fa-google-wallet">&#xf1ee; &nbsp;&nbsp;&nbsp; fa-google-wallet</option>   
                                                            <option value="fa fa-cc-visa">&#xf1f0; &nbsp;&nbsp;&nbsp; fa-cc-visa</option>
                                                            <option value="fa fa-cc-mastercard">&#xf1f1; &nbsp;&nbsp;&nbsp; fa-cc-mastercard</option>
                                                            <option value="fa fa-cc-discover">&#xf1f2; &nbsp;&nbsp;&nbsp; fa-cc-discover</option>
                                                            <option value="fa fa-cc-amex">&#xf1f3; &nbsp;&nbsp;&nbsp; fa-cc-amex</option>
                                                            <option value="fa fa-cc-paypal">&#xf1f4; &nbsp;&nbsp;&nbsp; fa-cc-paypal</option>
                                                            <option value="fa fa-cc-stripe">&#xf1f5; &nbsp;&nbsp;&nbsp; fa-cc-stripe</option>
                                                            <option value="fa fa-bell-slash">&#xf1f6; &nbsp;&nbsp;&nbsp; fa-bell-slash</option>
                                                            <option value="fa fa-trash">&#xf1f8; &nbsp;&nbsp;&nbsp; fa-trash</option>

                                                            <option value="fa fa-copyright">&#xf1f9; &nbsp;&nbsp;&nbsp; fa-copyright</option>   
                                                            <option value="fa fa-at">&#xf1fa; &nbsp;&nbsp;&nbsp; fa-at</option>
                                                            <option value="fa fa-eyedropper">&#xf1fb; &nbsp;&nbsp;&nbsp; fa-eyedropper</option>
                                                            <option value="fa fa-paint-brush">&#xf1fc; &nbsp;&nbsp;&nbsp; fa-paint-brush</option>
                                                            <option value="fa fa-birthday-cake">&#xf1fd; &nbsp;&nbsp;&nbsp; fa-birthday-cake</option>
                                                            <option value="fa fa-area-chart">&#xf1fe; &nbsp;&nbsp;&nbsp; fa-area-chart</option>
                                                            <option value="fa fa-pie-chart">&#xf200; &nbsp;&nbsp;&nbsp; fa-pie-chart</option>
                                                            <option value="fa fa-line-chart">&#xf201; &nbsp;&nbsp;&nbsp; fa-line-chart</option>
                                                            <option value="fa fa-lastfm">&#xf202; &nbsp;&nbsp;&nbsp; fa-lastfm</option>
                                                            <option value="fa fa-lastfm-square">&#xf203; &nbsp;&nbsp;&nbsp; fa-lastfm-square</option>

                                                            <option value="fa fa-toggle-off">&#xf204; &nbsp;&nbsp;&nbsp; fa-toggle-off</option>   
                                                            <option value="fa fa-toggle-on">&#xf205; &nbsp;&nbsp;&nbsp; fa-toggle-on</option>
                                                            <option value="fa fa-bicycle">&#xf206; &nbsp;&nbsp;&nbsp; fa-bicycle</option>
                                                            <option value="fa fa-bus">&#xf207; &nbsp;&nbsp;&nbsp; fa-bus</option>
                                                            <option value="fa fa-ioxhost">&#xf208; &nbsp;&nbsp;&nbsp; fa-ioxhost</option>
                                                            <option value="fa fa-angellist">&#xf209; &nbsp;&nbsp;&nbsp; fa-angellist</option>
                                                            <option value="fa fa-cc">&#xf20a; &nbsp;&nbsp;&nbsp; fa-cc</option>
                                                            <option value="fa fa-ils">&#xf20b; &nbsp;&nbsp;&nbsp; fa-ils</option>
                                                            <option value="fa fa-meanpath">&#xf20c; &nbsp;&nbsp;&nbsp; fa-meanpath</option>
                                                            <option value="fa fa-buysellads">&#xf20d; &nbsp;&nbsp;&nbsp; fa-buysellads</option>

                                                            <option value="fa fa-connectdevelop">&#xf20e; &nbsp;&nbsp;&nbsp; fa-connectdevelop</option>   
                                                            <option value="fa fa-dashcube">&#xf210; &nbsp;&nbsp;&nbsp; fa-dashcube</option>
                                                            <option value="fa fa-forumbee">&#xf211; &nbsp;&nbsp;&nbsp; fa-forumbee</option>
                                                            <option value="fa fa-leanpub">&#xf212; &nbsp;&nbsp;&nbsp; fa-leanpub</option>
                                                            <option value="fa fa-sellsy">&#xf213; &nbsp;&nbsp;&nbsp; fa-sellsy</option>
                                                            <option value="fa fa-shirtsinbulk">&#xf214; &nbsp;&nbsp;&nbsp; fa-shirtsinbulk</option>
                                                            <option value="fa fa-simplybuilt">&#xf215; &nbsp;&nbsp;&nbsp; fa-simplybuilt</option>
                                                            <option value="fa fa-skyatlas">&#xf216; &nbsp;&nbsp;&nbsp; fa-skyatlas</option>
                                                            <option value="fa fa-cart-plus">&#xf217; &nbsp;&nbsp;&nbsp; fa-cart-plus</option>
                                                            <option value="fa fa-cart-arrow-down">&#xf218; &nbsp;&nbsp;&nbsp; fa-cart-arrow-down</option>

                                                            <option value="fa fa-diamond">&#xf219; &nbsp;&nbsp;&nbsp; fa-diamond</option>   
                                                            <option value="fa fa-ship">&#xf21a; &nbsp;&nbsp;&nbsp; fa-ship</option>
                                                            <option value="fa fa-user-secret">&#xf21b; &nbsp;&nbsp;&nbsp; fa-user-secret</option>
                                                            <option value="fa fa-motorcycle">&#xf21c; &nbsp;&nbsp;&nbsp; fa-motorcycle</option>
                                                            <option value="fa fa-street-view">&#xf21d; &nbsp;&nbsp;&nbsp; fa-street-view</option>
                                                            <option value="fa fa-heartbeat">&#xf21e; &nbsp;&nbsp;&nbsp; fa-heartbeat</option>
                                                            <option value="fa fa-venus">&#xf221; &nbsp;&nbsp;&nbsp; fa-venus</option>
                                                            <option value="fa fa-mars">&#xf222; &nbsp;&nbsp;&nbsp; fa-mars</option>
                                                            <option value="fa fa-mercury">&#xf223; &nbsp;&nbsp;&nbsp; fa-mercury</option>
                                                            <option value="fa fa-transgender">&#xf224; &nbsp;&nbsp;&nbsp; fa-transgender</option>

                                                            <option value="fa fa-transgender-alt">&#xf225; &nbsp;&nbsp;&nbsp; fa-transgender-alt</option>   
                                                            <option value="fa fa-venus-double">&#xf226; &nbsp;&nbsp;&nbsp; fa-venus-double</option>
                                                            <option value="fa fa-mars-double">&#xf227; &nbsp;&nbsp;&nbsp; fa-mars-double</option>
                                                            <option value="fa fa-venus-mars">&#xf228; &nbsp;&nbsp;&nbsp; fa-venus-mars</option>
                                                            <option value="fa fa-mars-stroke">&#xf229; &nbsp;&nbsp;&nbsp; fa-mars-stroke</option>
                                                            <option value="fa fa-mars-stroke-v">&#xf22a; &nbsp;&nbsp;&nbsp; fa-mars-stroke-v</option>
                                                            <option value="fa fa-mars-stroke-h">&#xf22b; &nbsp;&nbsp;&nbsp; fa-mars-stroke-h</option>
                                                            <option value="fa fa-neuter">&#xf22c; &nbsp;&nbsp;&nbsp; fa-neuter</option>
                                                            <option value="fa fa-genderless">&#xf22d; &nbsp;&nbsp;&nbsp; fa-genderless</option>
                                                            <option value="fa fa-facebook-official">&#xf230; &nbsp;&nbsp;&nbsp; fa-facebook-official</option>

                                                            <option value="fa fa-pinterest-p">&#xf231; &nbsp;&nbsp;&nbsp; fa-pinterest-p</option>   
                                                            <option value="fa fa-whatsapp">&#xf232; &nbsp;&nbsp;&nbsp; fa-whatsapp</option>
                                                            <option value="fa fa-server">&#xf233; &nbsp;&nbsp;&nbsp; fa-server/option>
                                                            <option value="fa fa-user-plus">&#xf234; &nbsp;&nbsp;&nbsp; fa-user-plus</option>
                                                            <option value="fa fa-user-times">&#xf235; &nbsp;&nbsp;&nbsp; fa-user-times</option>
                                                            <option value="fa fa-bed">&#xf236; &nbsp;&nbsp;&nbsp; fa-bed</option>
                                                            <option value="fa fa-viacoin">&#xf237; &nbsp;&nbsp;&nbsp; fa-viacoin</option>
                                                            <option value="fa fa-train">&#xf238; &nbsp;&nbsp;&nbsp; fa-train</option>
                                                            <option value="fa fa-subway">&#xf239; &nbsp;&nbsp;&nbsp; fa-subway</option>
                                                            <option value="fa fa-medium">&#xf23a; &nbsp;&nbsp;&nbsp; fa-medium</option>

                                                            <option value="fa fa-y-combinator">&#xf23b; &nbsp;&nbsp;&nbsp; fa-y-combinator</option>   
                                                            <option value="fa fa-optin-monster">&#xf23c; &nbsp;&nbsp;&nbsp; fa-optin-monster</option>
                                                            <option value="fa fa-opencart">&#xf23d; &nbsp;&nbsp;&nbsp; fa-opencart</option>
                                                            <option value="fa fa-expeditedssl">&#xf23e; &nbsp;&nbsp;&nbsp; fa-expeditedssl</option>
                                                            <option value="fa fa-battery-full">&#xf240; &nbsp;&nbsp;&nbsp; fa-battery-full</option>
                                                            <option value="fa fa-battery-three-quarters">&#xf241; &nbsp;&nbsp;&nbsp; fa-battery-three-quarters</option>
                                                            <option value="fa fa-battery-half">&#xf242; &nbsp;&nbsp;&nbsp; fa-battery-half</option>
                                                            <option value="fa fa-battery-quarter">&#xf243; &nbsp;&nbsp;&nbsp; fa-battery-quarter</option>
                                                            <option value="fa fa-battery-empty">&#xf244; &nbsp;&nbsp;&nbsp; fa-battery-empty</option>
                                                            <option value="fa fa-mouse-pointer">&#xf245; &nbsp;&nbsp;&nbsp; fa-mouse-pointer</option>

                                                            <option value="fa fa-i-cursor">&#xf246; &nbsp;&nbsp;&nbsp; fa-i-cursor</option>   
                                                            <option value="fa fa-object-group">&#xf247; &nbsp;&nbsp;&nbsp; fa-object-group</option>
                                                            <option value="fa fa-object-ungroup">&#xf248; &nbsp;&nbsp;&nbsp; fa-object-ungroup</option>
                                                            <option value="fa fa-sticky-note">&#xf249; &nbsp;&nbsp;&nbsp; fa-sticky-note</option>
                                                            <option value="fa fa-cc-jcb">&#xf24b; &nbsp;&nbsp;&nbsp; fa-cc-jcb</option>
                                                            <option value="fa fa-cc-diners-club">&#xf24c; &nbsp;&nbsp;&nbsp; fa-cc-diners-club</option>
                                                            <option value="fa fa-clone">&#xf24d; &nbsp;&nbsp;&nbsp; fa-clone</option>
                                                            <option value="fa fa-balance-scale">&#xf24e; &nbsp;&nbsp;&nbsp; fa-balance-scale</option>
                                                            <option value="fa fa-hourglass">&#xf250; &nbsp;&nbsp;&nbsp; fa-hourglass</option>

                                                            <option value="fa fa-hourglass-start">&#xf251; &nbsp;&nbsp;&nbsp; fa-hourglass-start</option>   
                                                            <option value="fa fa-hourglass-half">&#xf252; &nbsp;&nbsp;&nbsp; fa-hourglass-half</option>
                                                            <option value="fa fa-hourglass-end">&#xf253; &nbsp;&nbsp;&nbsp; fa-hourglass-end</option>
                                                            <option value="fa fa-hourglass">&#xf254; &nbsp;&nbsp;&nbsp; fa-hourglass</option>
                                                            <option value="fa fa-hand-rock">&#xf255; &nbsp;&nbsp;&nbsp; fa-hand-rock</option>
                                                            <option value="fa fa-hand-paper">&#xf256; &nbsp;&nbsp;&nbsp; fa-hand-paper</option>
                                                            <option value="fa fa-hand-scissors">&#xf257; &nbsp;&nbsp;&nbsp; fa-hand-scissors</option>
                                                            <option value="fa fa-hand-lizard">&#xf258; &nbsp;&nbsp;&nbsp; fa-hand-lizard</option>
                                                            <option value="fa fa-hand-spock">&#xf259; &nbsp;&nbsp;&nbsp; fa-hand-spock</option>
                                                            <option value="fa fa-hand-pointer">&#xf25a; &nbsp;&nbsp;&nbsp; fa-hand-pointer</option>

                                                            <option value="fa fa-hand-peace">&#xf25b; &nbsp;&nbsp;&nbsp; fa-hand-peace</option>   
                                                            <option value="fa fa-trademark">&#xf25c; &nbsp;&nbsp;&nbsp; fa-trademark</option>
                                                            <option value="fa fa-registered">&#xf25d; &nbsp;&nbsp;&nbsp; fa-registered</option>
                                                            <option value="fa fa-creative-commons">&#xf25e; &nbsp;&nbsp;&nbsp; fa-creative-commons</option>
                                                            <option value="fa fa-gg">&#xf260; &nbsp;&nbsp;&nbsp; fa-gg</option>
                                                            <option value="fa fa-gg-circle">&#xf261; &nbsp;&nbsp;&nbsp; fa-gg-circle</option>
                                                            <option value="fa fa-tripadvisor">&#xf262; &nbsp;&nbsp;&nbsp; fa-tripadvisor</option>
                                                            <option value="fa fa-odnoklassniki">&#xf263; &nbsp;&nbsp;&nbsp; fa-odnoklassniki</option>
                                                            <option value="fa fa-odnoklassniki-square">&#xf264; &nbsp;&nbsp;&nbsp; fa-odnoklassniki-square</option>
                                                            <option value="fa fa-get-pocket">&#xf265; &nbsp;&nbsp;&nbsp; fa-get-pocket</option>

                                                            <option value="fa fa-wikipedia-w">&#xf266; &nbsp;&nbsp;&nbsp; fa-wikipedia-w</option>   
                                                            <option value="fa fa-safari">&#xf267; &nbsp;&nbsp;&nbsp; fa-safari</option>
                                                            <option value="fa fa-chrome">&#xf268; &nbsp;&nbsp;&nbsp; fa-chrome</option>
                                                            <option value="fa fa-firefox">&#xf269; &nbsp;&nbsp;&nbsp; fa-firefox</option>
                                                            <option value="fa fa-opera">&#xf26a; &nbsp;&nbsp;&nbsp; fa-opera</option>
                                                            <option value="fa fa-internet-explorer">&#xf26b; &nbsp;&nbsp;&nbsp; fa-internet-explorer</option>
                                                            <option value="fa fa-television">&#xf26c; &nbsp;&nbsp;&nbsp; fa-television</option>
                                                            <option value="fa fa-contao">&#xf26d; &nbsp;&nbsp;&nbsp; fa-contao</option>
                                                            <option value="fa fa-500px">&#xf26e; &nbsp;&nbsp;&nbsp; fa-500px</option>
                                                            <option value="fa fa-amazon">&#xf270; &nbsp;&nbsp;&nbsp; fa-amazon</option>

                                                            <option value="fa fa-calendar-plus">&#xf271; &nbsp;&nbsp;&nbsp; fa-calendar-plus</option>   
                                                            <option value="fa fa-calendar-minus">&#xf272; &nbsp;&nbsp;&nbsp; fa-calendar-minus</option>
                                                            <option value="fa fa-calendar-times">&#xf273; &nbsp;&nbsp;&nbsp; fa-calendar-times</option>
                                                            <option value="fa fa-calendar-check">&#xf274; &nbsp;&nbsp;&nbsp; fa-calendar-check</option>
                                                            <option value="fa fa-industry">&#xf275; &nbsp;&nbsp;&nbsp; fa-industry</option>
                                                            <option value="fa fa-map-pin">&#xf276; &nbsp;&nbsp;&nbsp; fa-map-pin</option>
                                                            <option value="fa fa-map-signs">&#xf277; &nbsp;&nbsp;&nbsp; fa-map-signs</option>
                                                            <option value="fa fa-map">&#xf279; &nbsp;&nbsp;&nbsp; fa-map</option>
                                                            <option value="fa fa-commenting">&#xf27a; &nbsp;&nbsp;&nbsp; fa-commenting</option>
                                                            
                                                            <option value="fa fa-houzz">&#xf27c; &nbsp;&nbsp;&nbsp; fa-houzz</option>
                                                            <option value="fa fa-vimeo">&#xf27d; &nbsp;&nbsp;&nbsp; fa-vimeo</option>
                                                            <option value="fa fa-black-tie">&#xf27e; &nbsp;&nbsp;&nbsp; fa-black-tie</option>
                                                            <option value="fa fa-fonticons">&#xf280; &nbsp;&nbsp;&nbsp; fa-fonticons</option>
                                                            <option value="fa fa-reddit-alien">&#xf281; &nbsp;&nbsp;&nbsp; fa-reddit-alien</option>
                                                            <option value="fa fa-edge">&#xf282; &nbsp;&nbsp;&nbsp; fa-edge</option>
                                                            <option value="fa fa-credit-card-alt">&#xf283; &nbsp;&nbsp;&nbsp; fa-credit-card-alt</option>
                                                            <option value="fa fa-codiepie">&#xf284; &nbsp;&nbsp;&nbsp; fa-codiepie</option>
                                                            <option value="fa fa-modx">&#xf285; &nbsp;&nbsp;&nbsp; fa-modx</option>

                                                            <option value="fa fa-fort-awesome">&#xf286; &nbsp;&nbsp;&nbsp; fa-fort-awesome</option>
                                                            <option value="fa fa-usb">&#xf287; &nbsp;&nbsp;&nbsp; fa-usb</option>
                                                            <option value="fa fa-product-hunt">&#xf288; &nbsp;&nbsp;&nbsp; fa-product-hunt</option>
                                                            <option value="fa fa-mixcloud">&#xf289; &nbsp;&nbsp;&nbsp; fa-mixcloud</option>
                                                            <option value="fa fa-scribd">&#xf28a; &nbsp;&nbsp;&nbsp; fa-scribd</option>
                                                            <option value="fa fa-pause-circle">&#xf28b; &nbsp;&nbsp;&nbsp; fa-pause-circle</option>
                                                            <option value="fa fa-stop-circle">&#xf28d; &nbsp;&nbsp;&nbsp; fa-stop-circle</option>
                                                            <option value="fa fa-shopping-bag">&#xf290; &nbsp;&nbsp;&nbsp; fa-shopping-bag</option>

                                                            <option value="fa fa-shopping-basket">&#xf291; &nbsp;&nbsp;&nbsp; fa-shopping-basket</option>
                                                            <option value="fa fa-hashtag">&#xf292; &nbsp;&nbsp;&nbsp; fa-hashtag</option>
                                                            <option value="fa fa-bluetooth">&#xf293; &nbsp;&nbsp;&nbsp; fa-bluetooth</option>
                                                            <option value="fa fa-bluetooth-b">&#xf294; &nbsp;&nbsp;&nbsp; fa-bluetooth-b</option>
                                                            <option value="fa fa-percent">&#xf295; &nbsp;&nbsp;&nbsp; fa-percent</option>
                                                            <option value="fa fa-gitlab">&#xf296; &nbsp;&nbsp;&nbsp; fa-gitlab</option>
                                                            <option value="fa fa-wpbeginner">&#xf297; &nbsp;&nbsp;&nbsp; fa-wpbeginner</option>
                                                            <option value="fa fa-wpforms">&#xf298; &nbsp;&nbsp;&nbsp; fa-wpforms</option>
                                                            <option value="fa fa-envira">&#xf299; &nbsp;&nbsp;&nbsp; fa-envira</option>
                                                            <option value="fa fa-universal-access">&#xf29a; &nbsp;&nbsp;&nbsp; fa-universal-access</option>

                                                            <option value="fa fa-wheelchair-alt">&#xf29b; &nbsp;&nbsp;&nbsp; fa-wheelchair-alt</option>
                                                            <option value="fa fa-question-circle">&#xf29c; &nbsp;&nbsp;&nbsp; fa-question-circle</option>
                                                            <option value="fa fa-blind">&#xf29d; &nbsp;&nbsp;&nbsp; fa-blind</option>
                                                            <option value="fa fa-audio-description">&#xf29e; &nbsp;&nbsp;&nbsp; fa-audio-description</option>
                                                            <option value="fa fa-volume-control-phone">&#xf2a0; &nbsp;&nbsp;&nbsp; fa-volume-control-phone</option>
                                                            <option value="fa fa-braille">&#xf2a1; &nbsp;&nbsp;&nbsp; fa-braille</option>
                                                            <option value="fa fa-assistive-listening-systems">&#xf2a2; &nbsp;&nbsp;&nbsp; fa-assistive-listening-systems</option>
                                                            <option value="fa fa-american-sign-language-interpreting">&#xf2a3; &nbsp;&nbsp;&nbsp; fa-american-sign-language-interpreting</option>
                                                            <option value="fa fa-deaf">&#xf2a4; &nbsp;&nbsp;&nbsp; fa-deaf</option>
                                                            <option value="fa fa-glide">&#xf2a5; &nbsp;&nbsp;&nbsp; fa-glide</option>

                                                            <option value="fa fa-glide-g">&#xf2a6; &nbsp;&nbsp;&nbsp; fa-glide-g</option>
                                                            <option value="fa fa-sign-language">&#xf2a7; &nbsp;&nbsp;&nbsp; fa-sign-language</option>
                                                            <option value="fa fa-low-vision">&#xf2a8; &nbsp;&nbsp;&nbsp; fa-low-vision</option>
                                                            <option value="fa fa-viadeo">&#xf2a9; &nbsp;&nbsp;&nbsp; fa-viadeo</option>
                                                            <option value="fa fa-viadeo-square">&#xf2aa; &nbsp;&nbsp;&nbsp; fa-viadeo-square</option>
                                                            <option value="fa fa-snapchat">&#xf2ab; &nbsp;&nbsp;&nbsp; fa-snapchat</option>
                                                            <option value="fa fa-snapchat-ghost">&#xf2ac; &nbsp;&nbsp;&nbsp; fa-snapchat-ghost</option>
                                                            <option value="fa fa-snapchat-square">&#xf2ad; &nbsp;&nbsp;&nbsp; fa-snapchat-square</option>
                                                            <option value="fa fa-pied-piper">&#xf2ae; &nbsp;&nbsp;&nbsp; fa-pied-piper</option>
                                                            <option value="fa fa-first-order">&#xf2b0; &nbsp;&nbsp;&nbsp; fa-first-order</option>

                                                            <option value="fa fa-yoast">&#xf2b1; &nbsp;&nbsp;&nbsp; fa-yoast</option>
                                                            <option value="fa fa-themeisle">&#xf2b2; &nbsp;&nbsp;&nbsp; fa-themeisle</option>
                                                            <option value="fa fa-google-plus-official">&#xf2b3; &nbsp;&nbsp;&nbsp; fa-google-plus-official</option>
                                                            <option value="fa fa-font-awesome">&#xf2b4; &nbsp;&nbsp;&nbsp; fa-font-awesome</option>
                                                            <option value="fa fa-handshake">&#xf2b5; &nbsp;&nbsp;&nbsp; fa-handshake</option>
                                                            <option value="fa fa-envelope-open">&#xf2b6; &nbsp;&nbsp;&nbsp; fa-envelope-open</option>
                                                            <option value="fa fa-linode">&#xf2b8; &nbsp;&nbsp;&nbsp; fa-linode</option>
                                                            <option value="fa fa-address-book">&#xf2b9; &nbsp;&nbsp;&nbsp; fa-address-book</option>

                                                            <option value="fa fa-address-card">&#xf2bb; &nbsp;&nbsp;&nbsp; fa-address-card</option>
                                                            <option value="fa fa-user-circle">&#xf2bd; &nbsp;&nbsp;&nbsp; fa-user-circle</option>
                                                            <option value="fa fa-id-badge">&#xf2c1; &nbsp;&nbsp;&nbsp; fa-id-badge</option>
                                                            <option value="fa fa-id-card">&#xf2c2; &nbsp;&nbsp;&nbsp; fa-id-card</option>
                                                            <option value="fa fa-quora">&#xf2c4; &nbsp;&nbsp;&nbsp; fa-quora</option>
                                                            <option value="fa fa-free-code-camp">&#xf2c5; &nbsp;&nbsp;&nbsp; fa-free-code-camp</option>

                                                            <option value="fa fa-telegram">&#xf2c6; &nbsp;&nbsp;&nbsp; fa-telegram</option>
                                                            <option value="fa fa-thermometer-full">&#xf2c7; &nbsp;&nbsp;&nbsp; fa-thermometer-full</option>
                                                            <option value="fa fa-thermometer-three-quarters">&#xf2c8; &nbsp;&nbsp;&nbsp; fa-thermometer-three-quarters</option>
                                                            <option value="fa fa-thermometer-half">&#xf2c9; &nbsp;&nbsp;&nbsp; fa-thermometer-half</option>
                                                            <option value="fa fa-thermometer-quarter">&#xf2ca; &nbsp;&nbsp;&nbsp; fa-thermometer-quarter</option>
                                                            <option value="fa fa-thermometer-empty">&#xf2cb; &nbsp;&nbsp;&nbsp; fa-thermometer-empty</option>
                                                            <option value="fa fa-shower">&#xf2cc; &nbsp;&nbsp;&nbsp; fa-shower</option>
                                                            <option value="fa fa-bath">&#xf2cd; &nbsp;&nbsp;&nbsp; fa-bath</option>
                                                            <option value="fa fa-podcast">&#xf2ce; &nbsp;&nbsp;&nbsp; fa-podcast</option>
                                                            <option value="fa fa-window-maximize">&#xf2d0; &nbsp;&nbsp;&nbsp; fa-window-maximize</option>

                                                            <option value="fa fa-window-minimize">&#xf2d1; &nbsp;&nbsp;&nbsp; fa-window-minimize</option>
                                                            <option value="fa fa-window-restore">&#xf2d2; &nbsp;&nbsp;&nbsp; fa-window-restore</option>
                                                            <option value="fa fa-window-close">&#xf2d3; &nbsp;&nbsp;&nbsp; fa-window-close</option>
                                                            <option value="fa fa-bandcamp">&#xf2d5; &nbsp;&nbsp;&nbsp; fa-bandcamp</option>
                                                            <option value="fa fa-grav">&#xf2d6; &nbsp;&nbsp;&nbsp; fa-grav</option>
                                                            <option value="fa fa-etsy">&#xf2d7; &nbsp;&nbsp;&nbsp; fa-etsy</option>
                                                            <option value="fa fa-imdb">&#xf2d8; &nbsp;&nbsp;&nbsp; fa-imdb</option>
                                                            <option value="fa fa-ravelry">&#xf2d9; &nbsp;&nbsp;&nbsp; fa-ravelry</option>
                                                            <option value="fa fa-eercast">&#xf2da; &nbsp;&nbsp;&nbsp; fa-eercast</option>

                                                            <option value="fa fa-microchip">&#xf2db; &nbsp;&nbsp;&nbsp; fa-microchip</option>
                                                            <option value="fa fa-snowflake">&#xf2dc; &nbsp;&nbsp;&nbsp; fa-snowflake</option>
                                                            <option value="fa fa-superpowers">&#xf2dd; &nbsp;&nbsp;&nbsp; fa-superpowers</option>
                                                            <option value="fa fa-wpexplorer">&#xf2de; &nbsp;&nbsp;&nbsp; fa-wpexplorer</option>
                                                            <option value="fa fa-meetup">&#xf2e0; &nbsp;&nbsp;&nbsp; fa-meetup</option>

                                                        </select>                                        
                                                    </div>

                                                    <div class="col-2 ms-3">
                                                        <input type="text" class="form-control fs-14" id="sub_menu_route_0" name="sub_menu_route[0]" placeholder="Submenu Route" />
                                                    </div>

                                                    <div class="col-2 ms-1 mt-1 px-2">
                                                        <div class="form-check-label fs-12 float-start w-85">Publish Submenu</div>
                                                        <div class="mb-0 mh-0"> 
                                                            <div class="form-check form-check-inline fs-12 rdo-align">
                                                                <input class="form-check-input" id="inlineRadio_0" type="radio" name="submenu_publish[0]" value="1" checked>
                                                                <label class="form-check-label" for="inlineRadio_0">Yes</label>
                                                            </div>

                                                            <div class="form-check form-check-inline fs-12 rdo-align">
                                                                <input class="form-check-input" id="inlineRadio_0" type="radio" name="submenu_publish[0]" value="0">
                                                                <label class="form-check-label" for="inlineRadio_0">No</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-2 ms-0 mt-1 px-2">
                                                        <div class="form-check-label fs-12 float-start w-75">Only Admin <br/>Access</div>
                                                        <div class="mb-0"> 
                                                        <div class="form-check form-check-inline fs-12 rdo-align">
                                                                <input class="form-check-input" id="inlineRadio_0" type="radio" name="admin_submenu[0]" value="1">
                                                                <label class="form-check-label" for="inlineRadio_0">Yes</label>
                                                            </div>

                                                            <div class="form-check form-check-inline fs-12 rdo-align">
                                                                <input class="form-check-input" id="inlineRadio_0" type="radio" name="admin_submenu[0]" value="0" checked>
                                                                <label class="form-check-label" for="inlineRadio_0">No</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!--div class="col-1 text-center pe-md-5">          
                                                        <button type="button" id='delete_row_0' class="btn btn-danger btn-sm text-white no-radius">
                                                            <span class="nav-icon">
                                                                <i class="icon-md cil-trash"></i>
                                                            </span>
                                                        </button>
                                                    </div-->

                                                </li>
                                            </div>
                                            <div class="ui-sortable-handle" id='addr1'></div>
                                        @else
                                            @php
                                                $a = 0;
                                                $z = 1;
                                            @endphp
                                            @foreach ($submenuEdit as $submenu)
                                                <div class="" id='addr{{ $a }}'>
                                                    <li class="row ui-state-default move-cursor m-0 mb-2 flex_nowrap radius-5">
                                                        <div class="col-1">
                                                            <input class="form-check-input no-radius select-item" type="checkbox" name="delSubMenu" data-sub-menu-id="{{ $submenu->sub_menu_id }}"><label class="form-check-label"></label>
                                                            <span class="position fs-14 p-0">{{ $z }}</span>
                                                            <input type="hidden" name="sub_menu_old_order[]" id="sub_menu_old_order_{{ $a }}" value="{{ $z }}"/>
                                                            <input type="hidden" name="sub_menu_order[]" id="sub_menu_order_{{ $a }}" value="{{ $z }}"/>
                                                            <input type="hidden" name="sub_menu_sequence[{{ $a }}]" class="sub_menu_sequence" value="{{ $z }}" />
                                                        </div>

                                                        <div class="col-3">
                                                            <input type="text" class="form-control fs-14" id="sub_menu_title_{{ $a }}" name="sub_menu_title[{{ $a }}]" placeholder="Submenu Title" value="{{ $submenu->sub_menu_title }}" />
                                                        </div>

                                                        <div class="col-2">
                                                            <select class="form-select select2" name="sub_menu_icon[{{ $a }}]" id="sub_menu_icon_{{ $a }}">
                                                                <option value="" style="text-transform: capitalize!important;">Select Icon</option>
                                                                <option value="fa fa-glass" {{ $submenu->sub_menu_icon == 'fa fa-glass' ? 'selected' : '' }} >&#xf000; &nbsp;&nbsp;&nbsp; fa-glass</option>                                
                                                                <option value="fa fa-music" {{ $submenu->sub_menu_icon == 'fa fa-music' ? 'selected' : '' }} >&#xf001; &nbsp;&nbsp;&nbsp; fa-music</option>
                                                                <option value="fa fa-search" {{ $submenu->sub_menu_icon == 'fa fa-search' ? 'selected' : '' }} >&#xf002; &nbsp;&nbsp;&nbsp; fa-search</option>
                                                                <option value="fa fa-envelope" {{ $submenu->sub_menu_icon == 'fa fa-envelope' ? 'selected' : '' }} >&#xf003; &nbsp;&nbsp;&nbsp; fa-envelope</option>
                                                                <option value="fa fa-heart" {{ $submenu->sub_menu_icon == 'fa fa-heart' ? 'selected' : '' }} >&#xf004; &nbsp;&nbsp;&nbsp; fa-heart</option>
                                                                <option value="fa fa-star" {{ $submenu->sub_menu_icon == 'fa fa-star' ? 'selected' : '' }} >&#xf005; &nbsp;&nbsp;&nbsp; fa-star</option>
                                                                <option value="fa fa-user" {{ $submenu->sub_menu_icon == 'fa fa-user' ? 'selected' : '' }} >&#xf007; &nbsp;&nbsp;&nbsp; fa-user</option>
                                                                <option value="fa fa-film" {{ $submenu->sub_menu_icon == 'fa fa-film' ? 'selected' : '' }} >&#xf008; &nbsp;&nbsp;&nbsp; fa-film</option>
                                                                <option value="fa fa-th-large" {{ $submenu->sub_menu_icon == 'fa fa-th-large' ? 'selected' : '' }} >&#xf009; &nbsp;&nbsp;&nbsp; fa-th-large</option>


                                                                <option value="fa fa-th" {{ $submenu->sub_menu_icon == 'fa fa-th' ? 'selected' : '' }} >&#xf00a; &nbsp;&nbsp;&nbsp; fa-th</option>   
                                                                <option value="fa fa-th-list" {{ $submenu->sub_menu_icon == 'fa fa-th-list' ? 'selected' : '' }} >&#xf00b; &nbsp;&nbsp;&nbsp; fa-th-list</option>
                                                                <option value="fa fa-check" {{ $submenu->sub_menu_icon == 'fa fa-check' ? 'selected' : '' }} >&#xf00c; &nbsp;&nbsp;&nbsp; fa-check</option>
                                                                <option value="fa fa-times" {{ $submenu->sub_menu_icon == 'fa fa-times' ? 'selected' : '' }} >&#xf00d; &nbsp;&nbsp;&nbsp; fa-times</option>
                                                                <option value="fa fa-search-plus" {{ $submenu->sub_menu_icon == 'fa fa-search-plus' ? 'selected' : '' }} >&#xf00e; &nbsp;&nbsp;&nbsp; fa-search-plus</option>
                                                                <option value="fa fa-search-minus" {{ $submenu->sub_menu_icon == 'fa fa-search-minus' ? 'selected' : '' }} >&#xf010; &nbsp;&nbsp;&nbsp; fa-search-minus</option>
                                                                <option value="fa fa-power-off" {{ $submenu->sub_menu_icon == 'fa fa-power-off' ? 'selected' : '' }} >&#xf011; &nbsp;&nbsp;&nbsp; fa-power-off</option>
                                                                <option value="fa fa-signal" {{ $submenu->sub_menu_icon == 'fa fa-signal' ? 'selected' : '' }} >&#xf012; &nbsp;&nbsp;&nbsp; fa-signal</option>
                                                                <option value="fa fa-cog" {{ $submenu->sub_menu_icon == 'fa fa-cog' ? 'selected' : '' }} >&#xf013; &nbsp;&nbsp;&nbsp; fa-cog</option>

                                                                <option value="fa fa-home" {{ $submenu->sub_menu_icon == 'fa fa-home' ? 'selected' : '' }} >&#xf015; &nbsp;&nbsp;&nbsp; fa-home</option>   
                                                                <option value="fa fa-file" {{ $submenu->sub_menu_icon == 'fa fa-file' ? 'selected' : '' }} >&#xf016; &nbsp;&nbsp;&nbsp; fa-file</option>
                                                                <option value="fa fa-clock" {{ $submenu->sub_menu_icon == 'fa fa-clock' ? 'selected' : '' }} >&#xf017; &nbsp;&nbsp;&nbsp; fa-clock</option>
                                                                <option value="fa fa-road" {{ $submenu->sub_menu_icon == 'fa fa-road' ? 'selected' : '' }} >&#xf018; &nbsp;&nbsp;&nbsp; fa-road</option>
                                                                <option value="fa fa-download" {{ $submenu->sub_menu_icon == 'fa fa-download' ? 'selected' : '' }} >&#xf019; &nbsp;&nbsp;&nbsp; fa-download</option>
                                                                <option value="fa fa-arrow-circle-o-down" {{ $submenu->sub_menu_icon == 'fa fa-arrow-circle-o-down' ? 'selected' : '' }} >&#xf01a; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-down</option>
                                                                <option value="fa fa-arrow-circle-o-up" {{ $submenu->sub_menu_icon == 'fa fa-arrow-circle-o-up' ? 'selected' : '' }} >&#xf01b; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-up</option>
                                                                <option value="fa fa-inbox" {{ $submenu->sub_menu_icon == 'fa fa-inbox' ? 'selected' : '' }} >&#xf01c; &nbsp;&nbsp;&nbsp; fa-inbox</option>
                                                                <option value="fa fa-play-circle" {{ $submenu->sub_menu_icon == 'fa fa-play-circle' ? 'selected' : '' }} >&#xf01d; &nbsp;&nbsp;&nbsp; fa-play-circle</option>
                                                                <option value="fa fa-repeat" {{ $submenu->sub_menu_icon == 'fa fa-repeat' ? 'selected' : '' }} >&#xf01e; &nbsp;&nbsp;&nbsp; fa-repeat</option>

                                                                <option value="fa fa-refresh" {{ $submenu->sub_menu_icon == 'fa fa-refresh' ? 'selected' : '' }} >&#xf021; &nbsp;&nbsp;&nbsp; fa-refresh</option>   
                                                                <option value="fa fa-list-alt" {{ $submenu->sub_menu_icon == 'fa fa-list-alt' ? 'selected' : '' }} >&#xf022; &nbsp;&nbsp;&nbsp; fa-list-alt</option>
                                                                <option value="fa fa-lock" {{ $submenu->sub_menu_icon == 'fa fa-lock' ? 'selected' : '' }} >&#xf023; &nbsp;&nbsp;&nbsp; fa-lock</option>
                                                                <option value="fa fa-flag" {{ $submenu->sub_menu_icon == 'fa fa-flag' ? 'selected' : '' }} >&#xf024; &nbsp;&nbsp;&nbsp; fa-flag</option>
                                                                <option value="fa fa-headphones" {{ $submenu->sub_menu_icon == 'fa fa-headphones' ? 'selected' : '' }} >&#xf025; &nbsp;&nbsp;&nbsp; fa-headphones</option>
                                                                <option value="fa fa-volume-off" {{ $submenu->sub_menu_icon == 'fa fa-volume-off' ? 'selected' : '' }} >&#xf026; &nbsp;&nbsp;&nbsp; fa-volume-off</option>
                                                                <option value="fa fa-volume-down" {{ $submenu->sub_menu_icon == 'fa fa-volume-down' ? 'selected' : '' }} >&#xf027; &nbsp;&nbsp;&nbsp; fa-volume-down</option>
                                                                <option value="fa fa-volume-up" {{ $submenu->sub_menu_icon == 'fa fa-volume-up' ? 'selected' : '' }} >&#xf028; &nbsp;&nbsp;&nbsp; fa-volume-up</option>
                                                                <option value="fa fa-qrcode" {{ $submenu->sub_menu_icon == 'fa fa-qrcode' ? 'selected' : '' }} >&#xf029; &nbsp;&nbsp;&nbsp; fa-qrcode</option>
                                                                <option value="fa fa-barcode" {{ $submenu->sub_menu_icon == 'fa fa-barcode' ? 'selected' : '' }} >&#xf02a; &nbsp;&nbsp;&nbsp; fa-barcode</option>


                                                                <option value="fa fa-tag" {{ $submenu->sub_menu_icon == 'fa fa-tag' ? 'selected' : '' }} >&#xf02b; &nbsp;&nbsp;&nbsp; fa-tag</option>   
                                                                <option value="fa fa-tags" {{ $submenu->sub_menu_icon == 'fa fa-tags' ? 'selected' : '' }} >&#xf02c; &nbsp;&nbsp;&nbsp; fa-tags</option>
                                                                <option value="fa fa-book" {{ $submenu->sub_menu_icon == 'fa fa-book' ? 'selected' : '' }} >&#xf02d; &nbsp;&nbsp;&nbsp; fa-book</option>
                                                                <option value="fa fa-bookmark" {{ $submenu->sub_menu_icon == 'fa fa-bookmark' ? 'selected' : '' }} >&#xf02e; &nbsp;&nbsp;&nbsp; fa-bookmark</option>
                                                                <option value="fa fa-print" {{ $submenu->sub_menu_icon == 'fa fa-print' ? 'selected' : '' }} >&#xf02f; &nbsp;&nbsp;&nbsp; fa-print</option>
                                                                <option value="fa fa-camera" {{ $submenu->sub_menu_icon == 'fa fa-camera' ? 'selected' : '' }} >&#xf030; &nbsp;&nbsp;&nbsp; fa-camera</option>
                                                                <option value="fa fa-font" {{ $submenu->sub_menu_icon == 'fa fa-font' ? 'selected' : '' }} >&#xf031; &nbsp;&nbsp;&nbsp; fa-font</option>
                                                                <option value="fa fa-bold" {{ $submenu->sub_menu_icon == 'fa fa-bold' ? 'selected' : '' }} >&#xf032; &nbsp;&nbsp;&nbsp; fa-bold</option>
                                                                <option value="fa fa-italic" {{ $submenu->sub_menu_icon == 'fa fa-italic' ? 'selected' : '' }} >&#xf033; &nbsp;&nbsp;&nbsp; fa-italic</option>
                                                                <option value="fa fa-text-height" {{ $submenu->sub_menu_icon == 'fa fa-text-height' ? 'selected' : '' }} >&#xf034; &nbsp;&nbsp;&nbsp; fa-text-height</option>

                                                                <option value="fa fa-text-width" {{ $submenu->sub_menu_icon == 'fa fa-text-width' ? 'selected' : '' }} >&#xf035; &nbsp;&nbsp;&nbsp; fa-text-width</option>   
                                                                <option value="fa fa-align-left" {{ $submenu->sub_menu_icon == 'fa fa-align-left' ? 'selected' : '' }} >&#xf036; &nbsp;&nbsp;&nbsp; fa-align-left</option>
                                                                <option value="fa fa-align-center" {{ $submenu->sub_menu_icon == 'fa fa-align-center' ? 'selected' : '' }} >&#xf037; &nbsp;&nbsp;&nbsp; fa-align-center</option>
                                                                <option value="fa fa-align-right" {{ $submenu->sub_menu_icon == 'fa fa-align-right' ? 'selected' : '' }} >&#xf038; &nbsp;&nbsp;&nbsp; fa-align-right</option>
                                                                <option value="fa fa-align-justify" {{ $submenu->sub_menu_icon == 'fa fa-align-justify' ? 'selected' : '' }} >&#xf039; &nbsp;&nbsp;&nbsp; fa-align-justify</option>
                                                                <option value="fa fa-list" {{ $submenu->sub_menu_icon == 'fa fa-list' ? 'selected' : '' }} >&#xf03a; &nbsp;&nbsp;&nbsp; fa-list</option>
                                                                <option value="fa fa-outdent" {{ $submenu->sub_menu_icon == 'fa fa-outdent' ? 'selected' : '' }} >&#xf03b; &nbsp;&nbsp;&nbsp; fa-outdent</option>
                                                                <option value="fa fa-indent" {{ $submenu->sub_menu_icon == 'fa fa-indent' ? 'selected' : '' }} >&#xf03c; &nbsp;&nbsp;&nbsp; fa-indent</option>
                                                                <option value="fa fa-video-camera" {{ $submenu->sub_menu_icon == 'fa fa-video-camera' ? 'selected' : '' }} >&#xf03d; &nbsp;&nbsp;&nbsp; fa-video-camera</option>
                                                                <option value="fa fa-picture" {{ $submenu->sub_menu_icon == 'fa fa-picture' ? 'selected' : '' }} >&#xf03e; &nbsp;&nbsp;&nbsp; fa-picture</option>

                                                                <option value="fa fa-pencil" {{ $submenu->sub_menu_icon == 'fa fa-pencil' ? 'selected' : '' }} >&#xf040; &nbsp;&nbsp;&nbsp; fa-pencil</option>   
                                                                <option value="fa fa-map-marker" {{ $submenu->sub_menu_icon == 'fa fa-map-marker' ? 'selected' : '' }} >&#xf041; &nbsp;&nbsp;&nbsp; fa-map-marker</option>
                                                                <option value="fa fa-adjust" {{ $submenu->sub_menu_icon == 'fa fa-adjust' ? 'selected' : '' }} >&#xf042; &nbsp;&nbsp;&nbsp; fa-adjust</option>
                                                                <option value="fa fa-tint" {{ $submenu->sub_menu_icon == 'fa fa-tint' ? 'selected' : '' }} >&#xf043; &nbsp;&nbsp;&nbsp; fa-tint</option>
                                                                <option value="fa fa-pencil-square" {{ $submenu->sub_menu_icon == 'fa fa-pencil-square' ? 'selected' : '' }} >&#xf044; &nbsp;&nbsp;&nbsp; fa-pencil-square</option>
                                                                <option value="fa fa-share-square" {{ $submenu->sub_menu_icon == 'fa fa-share-square' ? 'selected' : '' }} >&#xf045; &nbsp;&nbsp;&nbsp; fa-share-square</option>
                                                                <option value="fa fa-check-square" {{ $submenu->sub_menu_icon == 'fa fa-check-square' ? 'selected' : '' }} >&#xf046; &nbsp;&nbsp;&nbsp; fa-check-square</option>
                                                                <option value="fa fa-arrows" {{ $submenu->sub_menu_icon == 'fa fa-arrows' ? 'selected' : '' }} >&#xf047; &nbsp;&nbsp;&nbsp; fa-arrows</option>
                                                                <option value="fa fa-step-backward" {{ $submenu->sub_menu_icon == 'fa fa-step-backward' ? 'selected' : '' }} >&#xf048; &nbsp;&nbsp;&nbsp; fa-step-backward</option>
                                                                <option value="fa fa-fast-backward" {{ $submenu->sub_menu_icon == 'fa fa-fast-backward' ? 'selected' : '' }} >&#xf049; &nbsp;&nbsp;&nbsp; fa-fast-backward</option>

                                                                <option value="fa fa-backward" {{ $submenu->sub_menu_icon == 'fa fa-backward' ? 'selected' : '' }} >&#xf04a; &nbsp;&nbsp;&nbsp; fa-backward</option>   
                                                                <option value="fa fa-play" {{ $submenu->sub_menu_icon == 'fa fa-play' ? 'selected' : '' }} >&#xf04b; &nbsp;&nbsp;&nbsp; fa-play</option>
                                                                <option value="fa fa-pause" {{ $submenu->sub_menu_icon == 'fa fa-pause' ? 'selected' : '' }} >&#xf04c; &nbsp;&nbsp;&nbsp; fa-pause</option>
                                                                <option value="fa fa-stop" {{ $submenu->sub_menu_icon == 'fa fa-stop' ? 'selected' : '' }} >&#xf04d; &nbsp;&nbsp;&nbsp; fa-stop</option>
                                                                <option value="fa fa-forward" {{ $submenu->sub_menu_icon == 'fa fa-forward' ? 'selected' : '' }} >&#xf04e; &nbsp;&nbsp;&nbsp; fa-forward</option>
                                                                <option value="fa fa-fast-forward" {{ $submenu->sub_menu_icon == 'fa fa-fast-forward' ? 'selected' : '' }} >&#xf050; &nbsp;&nbsp;&nbsp; fa-fast-forward</option>
                                                                <option value="fa fa-step-forward" {{ $submenu->sub_menu_icon == 'fa fa-step-forward' ? 'selected' : '' }} >&#xf051; &nbsp;&nbsp;&nbsp; fa-step-forward</option>
                                                                <option value="fa fa-eject" {{ $submenu->sub_menu_icon == 'fa fa-eject' ? 'selected' : '' }} >&#xf052; &nbsp;&nbsp;&nbsp; fa-eject</option>
                                                                <option value="fa fa-chevron-left" {{ $submenu->sub_menu_icon == 'fa fa-chevron-left' ? 'selected' : '' }} >&#xf053; &nbsp;&nbsp;&nbsp; fa-chevron-left</option>
                                                                <option value="fa fa-chevron-right" {{ $submenu->sub_menu_icon == 'fa fa-chevron-right' ? 'selected' : '' }} >&#xf054; &nbsp;&nbsp;&nbsp; fa-chevron-right</option>

                                                                <option value="fa fa-plus-circle" {{ $submenu->sub_menu_icon == 'fa fa-plus-circle' ? 'selected' : '' }} >&#xf055; &nbsp;&nbsp;&nbsp; fa-plus-circle</option>   
                                                                <option value="fa fa-minus-circle" {{ $submenu->sub_menu_icon == 'fa fa-minus-circle' ? 'selected' : '' }} >&#xf056; &nbsp;&nbsp;&nbsp; fa-minus-circle</option>
                                                                <option value="fa fa-times-circle" {{ $submenu->sub_menu_icon == 'fa fa-times-circle' ? 'selected' : '' }} >&#xf057; &nbsp;&nbsp;&nbsp; fa-times-circle</option>
                                                                <option value="fa fa-check-circle" {{ $submenu->sub_menu_icon == 'fa fa-check-circle' ? 'selected' : '' }} >&#xf058; &nbsp;&nbsp;&nbsp; fa-check-circle</option>
                                                                <option value="fa fa-question-circle" {{ $submenu->sub_menu_icon == 'fa fa-question-circle' ? 'selected' : '' }} >&#xf059; &nbsp;&nbsp;&nbsp; fa-question-circle</option>
                                                                <option value="fa fa-info-circle" {{ $submenu->sub_menu_icon == 'fa fa-info-circle' ? 'selected' : '' }} >&#xf05a; &nbsp;&nbsp;&nbsp; fa-info-circle</option>
                                                                <option value="fa fa-crosshairs" {{ $submenu->sub_menu_icon == 'fa fa-crosshairs' ? 'selected' : '' }} >&#xf05b; &nbsp;&nbsp;&nbsp; fa-crosshairs</option>
                                                                <option value="fa fa-times-circle" {{ $submenu->sub_menu_icon == 'fa fa-times-circle' ? 'selected' : '' }} >&#xf05c; &nbsp;&nbsp;&nbsp; fa-times-circle</option>
                                                                <option value="fa fa-check-circle" {{ $submenu->sub_menu_icon == 'fa fa-check-circle' ? 'selected' : '' }} >&#xf05d; &nbsp;&nbsp;&nbsp; fa-check-circle</option>
                                                                <option value="fa fa-ban" {{ $submenu->sub_menu_icon == 'fa fa-ban' ? 'selected' : '' }} >&#xf05e; &nbsp;&nbsp;&nbsp; fa-ban</option>

                                                                <option value="fa fa-arrow-left" {{ $submenu->sub_menu_icon == 'fa fa-arrow-left' ? 'selected' : '' }} >&#xf060; &nbsp;&nbsp;&nbsp; fa-arrow-left</option>   
                                                                <option value="fa fa-arrow-right" {{ $submenu->sub_menu_icon == 'fa fa-arrow-right' ? 'selected' : '' }} >&#xf061; &nbsp;&nbsp;&nbsp; fa-arrow-right</option>
                                                                <option value="fa fa-arrow-up" {{ $submenu->sub_menu_icon == 'fa fa-arrow-up' ? 'selected' : '' }} >&#xf062; &nbsp;&nbsp;&nbsp; fa-arrow-up</option>
                                                                <option value="fa fa-arrow-down" {{ $submenu->sub_menu_icon == 'fa fa-arrow-down' ? 'selected' : '' }} >&#xf063; &nbsp;&nbsp;&nbsp; fa-arrow-down</option>
                                                                <option value="fa fa-share" {{ $submenu->sub_menu_icon == 'fa fa-share' ? 'selected' : '' }} >&#xf064; &nbsp;&nbsp;&nbsp; fa-share</option>
                                                                <option value="fa fa-expand" {{ $submenu->sub_menu_icon == 'fa fa-expand' ? 'selected' : '' }} >&#xf065; &nbsp;&nbsp;&nbsp; fa-expand</option>
                                                                <option value="fa fa-compress" {{ $submenu->sub_menu_icon == 'fa fa-compress' ? 'selected' : '' }} >&#xf066; &nbsp;&nbsp;&nbsp; fa-compress</option>
                                                                <option value="fa fa-plus" {{ $submenu->sub_menu_icon == 'fa fa-plus' ? 'selected' : '' }} >&#xf067; &nbsp;&nbsp;&nbsp; fa-plus</option>
                                                                <option value="fa fa-minus" {{ $submenu->sub_menu_icon == 'fa fa-minus' ? 'selected' : '' }} >&#xf068; &nbsp;&nbsp;&nbsp; fa-minus</option>
                                                                <option value="fa fa-asterisk" {{ $submenu->sub_menu_icon == 'fa fa-asterisk' ? 'selected' : '' }} >&#xf069; &nbsp;&nbsp;&nbsp; fa-asterisk</option>

                                                                <option value="fa fa-exclamation-circle" {{ $submenu->sub_menu_icon == 'fa fa-exclamation-circle' ? 'selected' : '' }} >&#xf06a; &nbsp;&nbsp;&nbsp; fa-exclamation-circle</option>   
                                                                <option value="fa fa-gift" {{ $submenu->sub_menu_icon == 'fa fa-gift' ? 'selected' : '' }} >&#xf06b; &nbsp;&nbsp;&nbsp; fa-gift</option>
                                                                <option value="fa fa-leaf" {{ $submenu->sub_menu_icon == 'fa fa-leaf' ? 'selected' : '' }} >&#xf06c; &nbsp;&nbsp;&nbsp; fa-leaf</option>
                                                                <option value="fa fa-fire" {{ $submenu->sub_menu_icon == 'fa fa-fire' ? 'selected' : '' }} >&#xf06d; &nbsp;&nbsp;&nbsp; fa-fire</option>
                                                                <option value="fa fa-eye" {{ $submenu->sub_menu_icon == 'fa fa-eye' ? 'selected' : '' }} >&#xf06e; &nbsp;&nbsp;&nbsp; fa-eye</option>
                                                                <option value="fa fa-eye-slash" {{ $submenu->sub_menu_icon == 'fa fa-eye-slash' ? 'selected' : '' }} >&#xf070; &nbsp;&nbsp;&nbsp; fa-eye-slash</option>
                                                                <option value="fa fa-exclamation-triangle" {{ $submenu->sub_menu_icon == 'fa fa-exclamation-triangle' ? 'selected' : '' }} >&#xf071; &nbsp;&nbsp;&nbsp; fa-exclamation-triangle</option>
                                                                <option value="fa fa-plane" {{ $submenu->sub_menu_icon == 'fa fa-plane' ? 'selected' : '' }} >&#xf072; &nbsp;&nbsp;&nbsp; fa-plane</option>
                                                                <option value="fa fa-calendar" {{ $submenu->sub_menu_icon == 'fa fa-calendar' ? 'selected' : '' }} >&#xf073; &nbsp;&nbsp;&nbsp; fa-calendar</option>
                                                                <option value="fa fa-random" {{ $submenu->sub_menu_icon == 'fa fa-random' ? 'selected' : '' }} >&#xf074; &nbsp;&nbsp;&nbsp; fa-random</option>

                                                                <option value="fa fa-comment" {{ $submenu->sub_menu_icon == 'fa fa-comment' ? 'selected' : '' }} >&#xf075; &nbsp;&nbsp;&nbsp; fa-comment</option>   
                                                                <option value="fa fa-magnet" {{ $submenu->sub_menu_icon == 'fa fa-magnet' ? 'selected' : '' }} >&#xf076; &nbsp;&nbsp;&nbsp; fa-magnet</option>
                                                                <option value="fa fa-chevron-up" {{ $submenu->sub_menu_icon == 'fa fa-chevron-up' ? 'selected' : '' }} >&#xf077; &nbsp;&nbsp;&nbsp; fa-chevron-up</option>
                                                                <option value="fa fa-chevron-down" {{ $submenu->sub_menu_icon == 'fa fa-chevron-down' ? 'selected' : '' }} >&#xf078; &nbsp;&nbsp;&nbsp; fa-chevron-down</option>
                                                                <option value="fa fa-retweet" {{ $submenu->sub_menu_icon == 'fa fa-retweet' ? 'selected' : '' }} >&#xf079; &nbsp;&nbsp;&nbsp; fa-retweet</option>
                                                                <option value="fa fa-shopping-cart" {{ $submenu->sub_menu_icon == 'fa fa-shopping-cart' ? 'selected' : '' }} >&#xf07a; &nbsp;&nbsp;&nbsp; fa-shopping-cart</option>
                                                                <option value="fa fa-folder" {{ $submenu->sub_menu_icon == 'fa fa-folder' ? 'selected' : '' }} >&#xf07b; &nbsp;&nbsp;&nbsp; fa-folder</option>
                                                                <option value="fa fa-folder-open" {{ $submenu->sub_menu_icon == 'fa fa-folder-open' ? 'selected' : '' }} >&#xf07c; &nbsp;&nbsp;&nbsp; fa-folder-open</option>
                                                                <option value="fa fa-arrows-v" {{ $submenu->sub_menu_icon == 'fa fa-arrows-v' ? 'selected' : '' }} >&#xf07d; &nbsp;&nbsp;&nbsp; fa-arrows-v</option>
                                                                <option value="fa fa-arrows-h" {{ $submenu->sub_menu_icon == 'fa fa-arrows-h' ? 'selected' : '' }} >&#xf07e; &nbsp;&nbsp;&nbsp; fa-arrows-h</option>

                                                                <option value="fa fa-bar-chart" {{ $submenu->sub_menu_icon == 'fa fa-bar-chart' ? 'selected' : '' }} >&#xf080; &nbsp;&nbsp;&nbsp; fa-bar-chart</option>   
                                                                <option value="fa fa-twitter-square" {{ $submenu->sub_menu_icon == 'fa fa-twitter-square' ? 'selected' : '' }} >&#xf081; &nbsp;&nbsp;&nbsp; fa-twitter-square</option>
                                                                <option value="fa fa-facebook-square" {{ $submenu->sub_menu_icon == 'fa fa-facebook-square' ? 'selected' : '' }} >&#xf082; &nbsp;&nbsp;&nbsp; fa-facebook-square</option>
                                                                <option value="fa fa-camera-retro" {{ $submenu->sub_menu_icon == 'fa fa-camera-retro' ? 'selected' : '' }} >&#xf083; &nbsp;&nbsp;&nbsp; fa-camera-retro</option>
                                                                <option value="fa fa-key" {{ $submenu->sub_menu_icon == 'fa fa-key' ? 'selected' : '' }} >&#xf084; &nbsp;&nbsp;&nbsp; fa-key</option>
                                                                <option value="fa fa-cogs" {{ $submenu->sub_menu_icon == 'fa fa-cogs' ? 'selected' : '' }} >&#xf085; &nbsp;&nbsp;&nbsp; fa-cogs</option>
                                                                <option value="fa fa-comments" {{ $submenu->sub_menu_icon == 'fa fa-comments' ? 'selected' : '' }} >&#xf086; &nbsp;&nbsp;&nbsp;fa-comments </option>
                                                                <option value="fa fa-thumbs-o-up" {{ $submenu->sub_menu_icon == 'fa fa-thumbs-o-up' ? 'selected' : '' }} >&#xf087; &nbsp;&nbsp;&nbsp; fa-thumbs-o-up</option>
                                                                <option value="fa fa-thumbs-o-down" {{ $submenu->sub_menu_icon == 'fa fa-thumbs-o-down' ? 'selected' : '' }} >&#xf088; &nbsp;&nbsp;&nbsp; fa-thumbs-o-down</option>
                                                                <option value="fa fa-star-half" {{ $submenu->sub_menu_icon == 'fa fa-star-half' ? 'selected' : '' }} >&#xf089; &nbsp;&nbsp;&nbsp; fa-star-half</option>

                                                                <option value="fa fa-heart" {{ $submenu->sub_menu_icon == 'fa fa-heart' ? 'selected' : '' }} >&#xf08a; &nbsp;&nbsp;&nbsp; fa-heart</option>   
                                                                <option value="fa fa-sign-out" {{ $submenu->sub_menu_icon == 'fa fa-sign-out' ? 'selected' : '' }} >&#xf08b; &nbsp;&nbsp;&nbsp; fa-sign-out</option>
                                                                <option value="fa fa-linkedin-square" {{ $submenu->sub_menu_icon == 'fa fa-linkedin-square' ? 'selected' : '' }} >&#xf08c; &nbsp;&nbsp;&nbsp; fa-linkedin-square</option>
                                                                <option value="fa fa-thumb-tack" {{ $submenu->sub_menu_icon == 'fa fa-thumb-tack' ? 'selected' : '' }} >&#xf08d; &nbsp;&nbsp;&nbsp; fa-thumb-tack</option>
                                                                <option value="fa fa-external-link" {{ $submenu->sub_menu_icon == 'fa fa-external-link' ? 'selected' : '' }} >&#xf08e; &nbsp;&nbsp;&nbsp; fa-external-link</option>
                                                                <option value="fa fa-sign-in" {{ $submenu->sub_menu_icon == 'fa fa-sign-in' ? 'selected' : '' }} >&#xf090; &nbsp;&nbsp;&nbsp; fa-sign-in</option>
                                                                <option value="fa fa-trophy" {{ $submenu->sub_menu_icon == 'fa fa-trophy' ? 'selected' : '' }} >&#xf091; &nbsp;&nbsp;&nbsp; fa-trophy</option>
                                                                <option value="fa fa-github-square" {{ $submenu->sub_menu_icon == 'fa fa-github-square' ? 'selected' : '' }} >&#xf092; &nbsp;&nbsp;&nbsp; fa-github-square</option>
                                                                <option value="fa fa-upload" {{ $submenu->sub_menu_icon == 'fa fa-upload' ? 'selected' : '' }} >&#xf093; &nbsp;&nbsp;&nbsp; fa-upload</option>
                                                                <option value="fa fa-lemon" {{ $submenu->sub_menu_icon == 'fa fa-lemon' ? 'selected' : '' }} >&#xf094; &nbsp;&nbsp;&nbsp; fa-lemon</option>

                                                                <option value="fa fa-phone" {{ $submenu->sub_menu_icon == 'fa fa-phone' ? 'selected' : '' }} >&#xf095; &nbsp;&nbsp;&nbsp; fa-phone</option>   
                                                                <option value="fa fa-square" {{ $submenu->sub_menu_icon == 'fa fa-square' ? 'selected' : '' }} >&#xf096; &nbsp;&nbsp;&nbsp; fa-square</option>
                                                                <option value="fa fa-bookmark" {{ $submenu->sub_menu_icon == 'fa fa-bookmark' ? 'selected' : '' }} >&#xf097; &nbsp;&nbsp;&nbsp; fa-bookmark</option>
                                                                <option value="fa fa-phone-square" {{ $submenu->sub_menu_icon == 'fa fa-phone-square' ? 'selected' : '' }} >&#xf098; &nbsp;&nbsp;&nbsp; fa-phone-square</option>
                                                                <option value="fa fa-twitter" {{ $submenu->sub_menu_icon == 'fa fa-twitter' ? 'selected' : '' }} >&#xf099; &nbsp;&nbsp;&nbsp; fa-twitter</option>
                                                                <option value="fa fa-facebook" {{ $submenu->sub_menu_icon == 'fa fa-facebook' ? 'selected' : '' }} >&#xf09a; &nbsp;&nbsp;&nbsp; fa-facebook</option>
                                                                <option value="fa fa-github" {{ $submenu->sub_menu_icon == 'fa fa-github' ? 'selected' : '' }} >&#xf09b; &nbsp;&nbsp;&nbsp; fa-github</option>
                                                                <option value="fa fa-unlock" {{ $submenu->sub_menu_icon == 'fa fa-unlock' ? 'selected' : '' }} >&#xf09c; &nbsp;&nbsp;&nbsp; fa-unlock</option>
                                                                <option value="fa fa-credit-card" {{ $submenu->sub_menu_icon == 'fa fa-credit-card' ? 'selected' : '' }} >&#xf09d; &nbsp;&nbsp;&nbsp; fa-credit-card</option>
                                                                <option value="fa fa-rss" {{ $submenu->sub_menu_icon == 'fa fa-rss' ? 'selected' : '' }} >&#xf09e; &nbsp;&nbsp;&nbsp; fa-rss</option>

                                                                <option value="fa fa-hdd" {{ $submenu->sub_menu_icon == 'fa fa-hdd' ? 'selected' : '' }} >&#xf0a0; &nbsp;&nbsp;&nbsp; fa-hdd</option>   
                                                                <option value="fa fa-bullhorn" {{ $submenu->sub_menu_icon == 'fa fa-bullhorn' ? 'selected' : '' }} >&#xf0a1; &nbsp;&nbsp;&nbsp; fa-bullhorn</option>
                                                                <option value="fa fa-bell" {{ $submenu->sub_menu_icon == 'fa fa-bell' ? 'selected' : '' }} >&#xf0f3; &nbsp;&nbsp;&nbsp; fa-bell</option>
                                                                <option value="fa fa-certificate" {{ $submenu->sub_menu_icon == 'fa fa-certificate' ? 'selected' : '' }} >&#xf0a3; &nbsp;&nbsp;&nbsp; fa-certificate</option>
                                                                <option value="fa fa-hand-o-right" {{ $submenu->sub_menu_icon == 'fa fa-hand-o-right' ? 'selected' : '' }} >&#xf0a4; &nbsp;&nbsp;&nbsp; fa-hand-o-right</option>
                                                                <option value="fa fa-hand-o-left" {{ $submenu->sub_menu_icon == 'fa fa-hand-o-left' ? 'selected' : '' }} >&#xf0a5; &nbsp;&nbsp;&nbsp; fa-hand-o-left</option>
                                                                <option value="fa fa-hand-o-up" {{ $submenu->sub_menu_icon == 'fa fa-hand-o-up' ? 'selected' : '' }} >&#xf0a6; &nbsp;&nbsp;&nbsp; fa-hand-o-up</option>
                                                                <option value="fa fa-hand-o-down" {{ $submenu->sub_menu_icon == 'fa fa-hand-o-down' ? 'selected' : '' }} >&#xf0a7; &nbsp;&nbsp;&nbsp; fa-hand-o-down</option>
                                                                <option value="fa fa-arrow-circle-left" {{ $submenu->sub_menu_icon == 'fa fa-arrow-circle-left' ? 'selected' : '' }} >&#xf0a8; &nbsp;&nbsp;&nbsp; fa-arrow-circle-left</option>
                                                                <option value="fa fa-arrow-circle-right" {{ $submenu->sub_menu_icon == 'fa fa-arrow-circle-right' ? 'selected' : '' }} >&#xf0a9; &nbsp;&nbsp;&nbsp; fa-arrow-circle-right</option>

                                                                <option value="fa fa-arrow-circle-up" {{ $submenu->sub_menu_icon == 'fa fa-arrow-circle-up' ? 'selected' : '' }} >&#xf0aa; &nbsp;&nbsp;&nbsp; fa-arrow-circle-up</option>   
                                                                <option value="fa fa-arrow-circle-down" {{ $submenu->sub_menu_icon == 'fa fa-arrow-circle-down' ? 'selected' : '' }} >&#xf0ab; &nbsp;&nbsp;&nbsp; fa-arrow-circle-down</option>
                                                                <option value="fa fa-globe" {{ $submenu->sub_menu_icon == 'fa fa-globe' ? 'selected' : '' }} >&#xf0ac; &nbsp;&nbsp;&nbsp; fa-globe</option>
                                                                <option value="fa fa-wrench" {{ $submenu->sub_menu_icon == 'fa fa-wrench' ? 'selected' : '' }} >&#xf0ad; &nbsp;&nbsp;&nbsp; fa-wrench</option>
                                                                <option value="fa fa-tasks" {{ $submenu->sub_menu_icon == 'fa fa-tasks' ? 'selected' : '' }} >&#xf0ae; &nbsp;&nbsp;&nbsp; fa-tasks</option>
                                                                <option value="fa fa-filter" {{ $submenu->sub_menu_icon == 'fa fa-filter' ? 'selected' : '' }} >&#xf0b0; &nbsp;&nbsp;&nbsp; fa-filter</option>
                                                                <option value="fa fa-briefcase" {{ $submenu->sub_menu_icon == 'fa fa-briefcase' ? 'selected' : '' }} >&#xf0b1; &nbsp;&nbsp;&nbsp;fa-briefcase </option>
                                                                <option value="fa fa-arrows-alt" {{ $submenu->sub_menu_icon == 'fa fa-arrows-alt' ? 'selected' : '' }} >&#xf0b2; &nbsp;&nbsp;&nbsp; fa-arrows-alt</option>
                                                                <option value="fa fa-users" {{ $submenu->sub_menu_icon == 'fa fa-users' ? 'selected' : '' }} >&#xf0c0; &nbsp;&nbsp;&nbsp; fa-users</option>
                                                                <option value="fa fa-link" {{ $submenu->sub_menu_icon == 'fa fa-link' ? 'selected' : '' }} >&#xf0c1; &nbsp;&nbsp;&nbsp; fa-link</option>

                                                                <option value="fa fa-cloud" {{ $submenu->sub_menu_icon == 'fa fa-cloud' ? 'selected' : '' }} >&#xf0c2; &nbsp;&nbsp;&nbsp; fa-cloud</option>   
                                                                <option value="fa fa-flask" {{ $submenu->sub_menu_icon == 'fa fa-flask' ? 'selected' : '' }} >&#xf0c3; &nbsp;&nbsp;&nbsp; fa-flask</option>
                                                                <option value="fa fa-scissors" {{ $submenu->sub_menu_icon == 'fa fa-scissors' ? 'selected' : '' }} >&#xf0c4; &nbsp;&nbsp;&nbsp; fa-scissors</option>
                                                                <option value="fa fa-files" {{ $submenu->sub_menu_icon == 'fa fa-files' ? 'selected' : '' }} >&#xf0c5; &nbsp;&nbsp;&nbsp; fa-files</option>
                                                                <option value="fa fa-paperclip" {{ $submenu->sub_menu_icon == 'fa fa-paperclip' ? 'selected' : '' }} >&#xf0c6; &nbsp;&nbsp;&nbsp; fa-paperclip</option>
                                                                <option value="fa fa-floppy" {{ $submenu->sub_menu_icon == 'fa fa-floppy' ? 'selected' : '' }} >&#xf0c7; &nbsp;&nbsp;&nbsp; fa-floppy</option>
                                                                <option value="fa fa-square" {{ $submenu->sub_menu_icon == 'fa fa-square' ? 'selected' : '' }} >&#xf0c8; &nbsp;&nbsp;&nbsp; fa-square</option>
                                                                <option value="fa fa-bars" {{ $submenu->sub_menu_icon == 'fa fa-bars' ? 'selected' : '' }} >&#xf0c9; &nbsp;&nbsp;&nbsp; fa-bars</option>
                                                                <option value="fa fa-list-ul" {{ $submenu->sub_menu_icon == 'fa fa-list-ul' ? 'selected' : '' }} >&#xf0ca; &nbsp;&nbsp;&nbsp; fa-list-ul</option>
                                                                <option value="fa fa-list-ol" {{ $submenu->sub_menu_icon == 'fa fa-list-ol' ? 'selected' : '' }} >&#xf0cb; &nbsp;&nbsp;&nbsp; fa-list-ol</option>


                                                                <option value="fa fa-strikethrough" {{ $submenu->sub_menu_icon == 'fa fa-strikethrough' ? 'selected' : '' }} >&#xf0cc; &nbsp;&nbsp;&nbsp; fa-strikethrough</option>   
                                                                <option value="fa fa-underline" {{ $submenu->sub_menu_icon == 'fa fa-underline' ? 'selected' : '' }} >&#xf0cd; &nbsp;&nbsp;&nbsp; fa-underline</option>
                                                                <option value="fa fa-table" {{ $submenu->sub_menu_icon == 'fa fa-table' ? 'selected' : '' }} >&#xf0ce; &nbsp;&nbsp;&nbsp; fa-table</option>
                                                                <option value="fa fa-magic" {{ $submenu->sub_menu_icon == 'fa fa-magic' ? 'selected' : '' }} >&#xf0d0; &nbsp;&nbsp;&nbsp; fa-magic</option>
                                                                <option value="fa fa-truck" {{ $submenu->sub_menu_icon == 'fa fa-truck' ? 'selected' : '' }} >&#xf0d1; &nbsp;&nbsp;&nbsp; fa-truck</option>
                                                                <option value="fa fa-pinterest" {{ $submenu->sub_menu_icon == 'fa fa-pinterest' ? 'selected' : '' }} >&#xf0d2; &nbsp;&nbsp;&nbsp;fa-pinterest </option>
                                                                <option value="fa fa-pinterest-square" {{ $submenu->sub_menu_icon == 'fa fa-pinterest-square' ? 'selected' : '' }} >&#xf0d3; &nbsp;&nbsp;&nbsp; fa-pinterest-square</option>
                                                                <option value="fa fa-google-plus-square" {{ $submenu->sub_menu_icon == 'fa fa-google-plus-square' ? 'selected' : '' }} >&#xf0d4; &nbsp;&nbsp;&nbsp; fa-google-plus-square</option>
                                                                <option value="fa fa-google-plus" {{ $submenu->sub_menu_icon == 'fa fa-google-plus' ? 'selected' : '' }} >&#xf0d5; &nbsp;&nbsp;&nbsp; fa-google-plus</option>
                                                                <option value="fa fa-money" {{ $submenu->sub_menu_icon == 'fa fa-money' ? 'selected' : '' }} >&#xf0d6; &nbsp;&nbsp;&nbsp; fa-money</option>

                                                                <option value="fa fa-caret-down" {{ $submenu->sub_menu_icon == 'fa fa-caret-down' ? 'selected' : '' }} >&#xf0d7; &nbsp;&nbsp;&nbsp; fa-caret-down</option>   
                                                                <option value="fa fa-caret-up" {{ $submenu->sub_menu_icon == 'fa fa-caret-up' ? 'selected' : '' }} >&#xf0d8; &nbsp;&nbsp;&nbsp; fa-caret-up</option>
                                                                <option value="fa fa-caret-left" {{ $submenu->sub_menu_icon == 'fa fa-caret-left' ? 'selected' : '' }} >&#xf0d9; &nbsp;&nbsp;&nbsp; fa-caret-left</option>
                                                                <option value="fa fa-caret-right" {{ $submenu->sub_menu_icon == 'fa fa-caret-right' ? 'selected' : '' }} >&#xf0da; &nbsp;&nbsp;&nbsp; fa-caret-right</option>
                                                                <option value="fa fa-columns" {{ $submenu->sub_menu_icon == 'fa fa-columns' ? 'selected' : '' }} >&#xf0db; &nbsp;&nbsp;&nbsp; fa-columns</option>
                                                                <option value="fa fa-sort" {{ $submenu->sub_menu_icon == 'fa fa-sort' ? 'selected' : '' }} >&#xf0dc; &nbsp;&nbsp;&nbsp; fa-sort</option>
                                                                <option value="fa fa-sort-desc" {{ $submenu->sub_menu_icon == 'fa fa-sort-desc' ? 'selected' : '' }} >&#xf0dd; &nbsp;&nbsp;&nbsp; fa-sort-desc</option>
                                                                <option value="fa fa-sort-asc" {{ $submenu->sub_menu_icon == 'fa fa-sort-asc' ? 'selected' : '' }} >&#xf0de; &nbsp;&nbsp;&nbsp; fa-sort-asc</option>
                                                                <option value="fa fa-envelope" {{ $submenu->sub_menu_icon == 'fa fa-envelope' ? 'selected' : '' }} >&#xf0e0; &nbsp;&nbsp;&nbsp; fa-envelope</option>
                                                                <option value="fa fa-linkedin" {{ $submenu->sub_menu_icon == 'fa fa-linkedin' ? 'selected' : '' }} >&#xf0e1; &nbsp;&nbsp;&nbsp; fa-linkedin</option>

                                                                <option value="fa fa-undo" {{ $submenu->sub_menu_icon == 'fa fa-undo' ? 'selected' : '' }} >&#xf0e2; &nbsp;&nbsp;&nbsp; fa-undo</option>   
                                                                <option value="fa fa-gavel" {{ $submenu->sub_menu_icon == 'fa fa-gavel' ? 'selected' : '' }} >&#xf0e3; &nbsp;&nbsp;&nbsp; fa-gavel</option>
                                                                <option value="fa fa-tachometer" {{ $submenu->sub_menu_icon == 'fa fa-tachometer' ? 'selected' : '' }}>&#xf0e4; &nbsp;&nbsp;&nbsp; fa-tachometer</option>
                                                                <option value="fa fa-comment" {{ $submenu->sub_menu_icon == 'fa fa-comment' ? 'selected' : '' }} >&#xf0e5; &nbsp;&nbsp;&nbsp;fa-comment-o </option>
                                                                <option value="fa fa-comments" {{ $submenu->sub_menu_icon == 'fa fa-comments' ? 'selected' : '' }} >&#xf0e6; &nbsp;&nbsp;&nbsp; fa-comments</option>
                                                                <option value="fa fa-bolt" {{ $submenu->sub_menu_icon == 'fa fa-bolt' ? 'selected' : '' }} >&#xf0e7; &nbsp;&nbsp;&nbsp; fa-bolt</option>
                                                                <option value="fa fa-sitemap" {{ $submenu->sub_menu_icon == 'fa fa-sitemap' ? 'selected' : '' }} >&#xf0e8; &nbsp;&nbsp;&nbsp; fa-sitemap</option>
                                                                <option value="fa fa-umbrella" {{ $submenu->sub_menu_icon == 'fa fa-umbrella' ? 'selected' : '' }} >&#xf0e9; &nbsp;&nbsp;&nbsp; fa-umbrella</option>
                                                                <option value="fa fa-clipboard" {{ $submenu->sub_menu_icon == 'fa fa-clipboard' ? 'selected' : '' }} >&#xf0ea; &nbsp;&nbsp;&nbsp; fa-clipboard</option>
                                                                <option value="fa fa-lightbulb" {{ $submenu->sub_menu_icon == 'fa fa-lightbulb' ? 'selected' : '' }} >&#xf0eb; &nbsp;&nbsp;&nbsp; fa-lightbulb</option>


                                                                <option value="fa fa-exchange" {{ $submenu->sub_menu_icon == 'fa fa-exchange' ? 'selected' : '' }} >&#xf0ec; &nbsp;&nbsp;&nbsp; fa-exchange</option>   
                                                                <option value="fa fa-cloud-download" {{ $submenu->sub_menu_icon == 'fa fa-cloud-download' ? 'selected' : '' }} >&#xf0ed; &nbsp;&nbsp;&nbsp; fa-cloud-download</option>
                                                                <option value="fa fa-cloud-upload" {{ $submenu->sub_menu_icon == 'fa fa-cloud-upload' ? 'selected' : '' }} >&#xf0ee; &nbsp;&nbsp;&nbsp; fa-cloud-upload</option>
                                                                <option value="fa fa-user-md" {{ $submenu->sub_menu_icon == 'fa fa-user-md' ? 'selected' : '' }} >&#xf0f0; &nbsp;&nbsp;&nbsp; fa-user-md</option>
                                                                <option value="fa fa-stethoscope" {{ $submenu->sub_menu_icon == 'fa fa-stethoscope' ? 'selected' : '' }} >&#xf0f1; &nbsp;&nbsp;&nbsp; fa-stethoscope</option>
                                                                <option value="fa fa-suitcase" {{ $submenu->sub_menu_icon == 'fa fa-suitcase' ? 'selected' : '' }} >&#xf0f2; &nbsp;&nbsp;&nbsp; fa-suitcase</option>
                                                                <option value="fa fa-bell" {{ $submenu->sub_menu_icon == 'fa fa-bell' ? 'selected' : '' }} >&#xf0a2; &nbsp;&nbsp;&nbsp; fa-bell</option>
                                                                <option value="fa fa-coffee" {{ $submenu->sub_menu_icon == 'fa fa-coffee' ? 'selected' : '' }} >&#xf0f4; &nbsp;&nbsp;&nbsp; fa-coffee</option>
                                                                <option value="fa fa-cutlery" {{ $submenu->sub_menu_icon == 'fa fa-cutlery' ? 'selected' : '' }} >&#xf0f5; &nbsp;&nbsp;&nbsp; fa-cutlery</option>
                                                                <option value="fa fa-file-text" {{ $submenu->sub_menu_icon == 'fa fa-file-text' ? 'selected' : '' }} >&#xf0f6; &nbsp;&nbsp;&nbsp; fa-file-text</option>

                                                                <option value="fa fa-building" {{ $submenu->sub_menu_icon == 'fa fa-building' ? 'selected' : '' }} >&#xf0f7; &nbsp;&nbsp;&nbsp; fa-building</option>   
                                                                <option value="fa fa-hospital" {{ $submenu->sub_menu_icon == 'fa fa-hospital' ? 'selected' : '' }} >&#xf0f8; &nbsp;&nbsp;&nbsp; fa-hospital</option>
                                                                <option value="fa fa-ambulance" {{ $submenu->sub_menu_icon == 'fa fa-ambulance' ? 'selected' : '' }} >&#xf0f9; &nbsp;&nbsp;&nbsp; fa-ambulance</option>
                                                                <option value="fa fa-medkit" {{ $submenu->sub_menu_icon == 'fa fa-medkit' ? 'selected' : '' }} >&#xf0fa; &nbsp;&nbsp;&nbsp; fa-medkit</option>
                                                                <option value="fa fa-fighter-jet" {{ $submenu->sub_menu_icon == 'fa fa-fighter-jet' ? 'selected' : '' }} >&#xf0fb; &nbsp;&nbsp;&nbsp; fa-fighter-jet</option>
                                                                <option value="fa fa-beer" {{ $submenu->sub_menu_icon == 'fa fa-beer' ? 'selected' : '' }} >&#xf0fc; &nbsp;&nbsp;&nbsp; fa-beer</option>
                                                                <option value="fa fa-h-square" {{ $submenu->sub_menu_icon == 'fa fa-h-square' ? 'selected' : '' }} >&#xf0fd; &nbsp;&nbsp;&nbsp; fa-h-square</option>
                                                                <option value="fa fa-plus-square" {{ $submenu->sub_menu_icon == 'fa fa-plus-square' ? 'selected' : '' }} >&#xf0fe; &nbsp;&nbsp;&nbsp; fa-plus-square</option>
                                                                <option value="fa fa-angle-double-left" {{ $submenu->sub_menu_icon == 'fa fa-angle-double-left' ? 'selected' : '' }} >&#xf100; &nbsp;&nbsp;&nbsp; fa-angle-double-left</option>
                                                                <option value="fa fa-angle-double-right" {{ $submenu->sub_menu_icon == 'fa fa-angle-double-right' ? 'selected' : '' }} >&#xf101; &nbsp;&nbsp;&nbsp; fa-angle-double-right</option>

                                                                <option value="fa fa-angle-double-up" {{ $submenu->sub_menu_icon == 'fa fa-angle-double-up' ? 'selected' : '' }} >&#xf102; &nbsp;&nbsp;&nbsp; fa-angle-double-up</option>   
                                                                <option value="fa fa-angle-double-down" {{ $submenu->sub_menu_icon == 'fa fa-angle-double-down' ? 'selected' : '' }} >&#xf103; &nbsp;&nbsp;&nbsp; fa-angle-double-down</option>
                                                                <option value="fa fa-angle-left" {{ $submenu->sub_menu_icon == 'fa fa-angle-left' ? 'selected' : '' }} >&#xf104; &nbsp;&nbsp;&nbsp; fa-angle-left</option>
                                                                <option value="fa fa-angle-right" {{ $submenu->sub_menu_icon == 'fa fa-angle-right' ? 'selected' : '' }} >&#xf105; &nbsp;&nbsp;&nbsp; fa-angle-right</option>
                                                                <option value="fa fa-angle-up" {{ $submenu->sub_menu_icon == 'fa fa-angle-up' ? 'selected' : '' }} >&#xf106; &nbsp;&nbsp;&nbsp; fa-angle-up</option>
                                                                <option value="fa fa-angle-down" {{ $submenu->sub_menu_icon == 'fa fa-angle-down' ? 'selected' : '' }} >&#xf107; &nbsp;&nbsp;&nbsp; fa-angle-down</option>
                                                                <option value="fa fa-desktop" {{ $submenu->sub_menu_icon == 'fa fa-desktop' ? 'selected' : '' }} >&#xf108; &nbsp;&nbsp;&nbsp; fa-desktop</option>
                                                                <option value="fa fa-laptop" {{ $submenu->sub_menu_icon == 'fa fa-laptop' ? 'selected' : '' }} >&#xf109; &nbsp;&nbsp;&nbsp; fa-laptop</option>
                                                                <option value="fa fa-tablet" {{ $submenu->sub_menu_icon == 'fa fa-tablet' ? 'selected' : '' }} >&#xf10a; &nbsp;&nbsp;&nbsp; fa-tablet</option>
                                                                <option value="fa fa-mobile" {{ $submenu->sub_menu_icon == 'fa fa-mobile' ? 'selected' : '' }} >&#xf10b; &nbsp;&nbsp;&nbsp; fa-mobile</option>

                                                                <option value="fa fa-circle" {{ $submenu->sub_menu_icon == 'fa fa-circle' ? 'selected' : '' }} >&#xf10c; &nbsp;&nbsp;&nbsp;fa-circle-o </option>   
                                                                <option value="fa fa-quote-left" {{ $submenu->sub_menu_icon == 'fa fa-quote-left' ? 'selected' : '' }} >&#xf10d; &nbsp;&nbsp;&nbsp; fa-quote-left</option>
                                                                <option value="fa fa-quote-right" {{ $submenu->sub_menu_icon == 'fa fa-quote-right' ? 'selected' : '' }} >&#xf10e; &nbsp;&nbsp;&nbsp; fa-quote-right</option>
                                                                <option value="fa fa-spinner" {{ $submenu->sub_menu_icon == 'fa fa-spinner' ? 'selected' : '' }} >&#xf110; &nbsp;&nbsp;&nbsp; fa-spinner</option>
                                                                <option value="fa fa-circle" {{ $submenu->sub_menu_icon == 'fa fa-circle' ? 'selected' : '' }} >&#xf111; &nbsp;&nbsp;&nbsp; fa-circle</option>
                                                                <option value="fa fa-reply" {{ $submenu->sub_menu_icon == 'fa fa-reply' ? 'selected' : '' }} >&#xf112; &nbsp;&nbsp;&nbsp; fa-reply</option>
                                                                <option value="fa fa-github-alt" {{ $submenu->sub_menu_icon == 'fa fa-github-alt' ? 'selected' : '' }} >&#xf113; &nbsp;&nbsp;&nbsp; fa-github-alt</option>
                                                                <option value="fa fa-folder" {{ $submenu->sub_menu_icon == 'fa fa-folder' ? 'selected' : '' }} >&#xf114; &nbsp;&nbsp;&nbsp; fa-folder</option>
                                                                <option value="fa fa-folder-open" {{ $submenu->sub_menu_icon == 'fa fa-folder-open' ? 'selected' : '' }} >&#xf115; &nbsp;&nbsp;&nbsp; fa-folder-open</option>
                                                                <option value="fa fa-smile" {{ $submenu->sub_menu_icon == 'fa fa-smile' ? 'selected' : '' }} >&#xf118; &nbsp;&nbsp;&nbsp; fa-smile</option>

                                                                <option value="fa fa-frown" {{ $submenu->sub_menu_icon == 'fa fa-frown' ? 'selected' : '' }} >&#xf119; &nbsp;&nbsp;&nbsp; fa-frown</option>   
                                                                <option value="fa fa-meh" {{ $submenu->sub_menu_icon == 'fa fa-meh' ? 'selected' : '' }} >&#xf11a; &nbsp;&nbsp;&nbsp; fa-meh</option>
                                                                <option value="fa fa-gamepad" {{ $submenu->sub_menu_icon == 'fa fa-gamepad' ? 'selected' : '' }} >&#xf11b; &nbsp;&nbsp;&nbsp; fa-gamepad</option>
                                                                <option value="fa fa-keyboard" {{ $submenu->sub_menu_icon == 'fa fa-keyboard' ? 'selected' : '' }} >&#xf11c; &nbsp;&nbsp;&nbsp; fa-keyboard</option>
                                                                <option value="fa fa-flag" {{ $submenu->sub_menu_icon == 'fa fa-flag' ? 'selected' : '' }} >&#xf11d; &nbsp;&nbsp;&nbsp; fa-flag</option>
                                                                <option value="fa fa-flag-checkered" {{ $submenu->sub_menu_icon == 'fa fa-flag-checkered' ? 'selected' : '' }} >&#xf11e; &nbsp;&nbsp;&nbsp; fa-flag-checkered</option>
                                                                <option value="fa fa-terminal" {{ $submenu->sub_menu_icon == 'fa fa-terminal' ? 'selected' : '' }} >&#xf120; &nbsp;&nbsp;&nbsp; fa-terminal</option>
                                                                <option value="fa fa-code" {{ $submenu->sub_menu_icon == 'fa fa-code' ? 'selected' : '' }} >&#xf121; &nbsp;&nbsp;&nbsp; fa-code</option>
                                                                <option value="fa fa-reply-all" {{ $submenu->sub_menu_icon == 'fa fa-reply-all' ? 'selected' : '' }} >&#xf122; &nbsp;&nbsp;&nbsp; fa-reply-all</option>

                                                                <option value="fa fa-location-arrow" {{ $submenu->sub_menu_icon == 'fa fa-location-arrow' ? 'selected' : '' }} >&#xf124; &nbsp;&nbsp;&nbsp; fa-location-arrow</option>   
                                                                <option value="fa fa-crop" {{ $submenu->sub_menu_icon == 'fa fa-crop' ? 'selected' : '' }} >&#xf125; &nbsp;&nbsp;&nbsp; fa-crop</option>
                                                                <option value="fa fa-code-fork" {{ $submenu->sub_menu_icon == 'fa fa-code-fork' ? 'selected' : '' }} >&#xf126; &nbsp;&nbsp;&nbsp; fa-code-fork</option>
                                                                <option value="fa fa-chain-broken" {{ $submenu->sub_menu_icon == 'fa fa-chain-broken' ? 'selected' : '' }} >&#xf127; &nbsp;&nbsp;&nbsp; fa-chain-broken</option>
                                                                <option value="fa fa-question" {{ $submenu->sub_menu_icon == 'fa fa-question' ? 'selected' : '' }} >&#xf128; &nbsp;&nbsp;&nbsp; fa-question</option>
                                                                <option value="fa fa-info" {{ $submenu->sub_menu_icon == 'fa fa-info' ? 'selected' : '' }} >&#xf129; &nbsp;&nbsp;&nbsp; fa-info</option>
                                                                <option value="fa fa-exclamation" {{ $submenu->sub_menu_icon == 'fa fa-exclamation' ? 'selected' : '' }} >&#xf12a; &nbsp;&nbsp;&nbsp; fa-exclamation</option>
                                                                <option value="fa fa-superscript" {{ $submenu->sub_menu_icon == 'fa fa-superscript' ? 'selected' : '' }} >&#xf12b; &nbsp;&nbsp;&nbsp; fa-superscript</option>
                                                                <option value="fa fa-subscript" {{ $submenu->sub_menu_icon == 'fa fa-subscript' ? 'selected' : '' }} >&#xf12c; &nbsp;&nbsp;&nbsp; fa-subscript</option>
                                                                <option value="fa fa-eraser" {{ $submenu->sub_menu_icon == 'fa fa-eraser' ? 'selected' : '' }} >&#xf12d; &nbsp;&nbsp;&nbsp; fa-eraser</option>

                                                                <option value="fa fa-puzzle-piece" {{ $submenu->sub_menu_icon == 'fa fa-puzzle-piece' ? 'selected' : '' }} >&#xf12e; &nbsp;&nbsp;&nbsp; fa-puzzle-piece</option>   
                                                                <option value="fa fa-microphone" {{ $submenu->sub_menu_icon == 'fa fa-microphone' ? 'selected' : '' }} >&#xf130; &nbsp;&nbsp;&nbsp; fa-microphone</option>
                                                                <option value="fa fa-microphone-slash" {{ $submenu->sub_menu_icon == 'fa fa-microphone-slash' ? 'selected' : '' }} >&#xf131; &nbsp;&nbsp;&nbsp; fa-microphone-slash</option>
                                                                <option value="fa fa-shield" {{ $submenu->sub_menu_icon == 'fa fa-shield' ? 'selected' : '' }} >&#xf132; &nbsp;&nbsp;&nbsp; fa-shield</option>
                                                                <option value="fa fa-calendar" {{ $submenu->sub_menu_icon == 'fa fa-calendar' ? 'selected' : '' }} >&#xf133; &nbsp;&nbsp;&nbsp; fa-calendar</option>
                                                                <option value="fa fa-fire-extinguisher" {{ $submenu->sub_menu_icon == 'fa fa-fire-extinguisher' ? 'selected' : '' }} >&#xf134; &nbsp;&nbsp;&nbsp; fa-fire-extinguisher</option>
                                                                <option value="fa fa-rocket" {{ $submenu->sub_menu_icon == 'fa fa-rocket' ? 'selected' : '' }} >&#xf135; &nbsp;&nbsp;&nbsp; fa-rocket</option>
                                                                <option value="fa fa-maxcdn" {{ $submenu->sub_menu_icon == 'fa fa-maxcdn' ? 'selected' : '' }} >&#xf136; &nbsp;&nbsp;&nbsp; fa-maxcdn</option>
                                                                <option value="fa fa-chevron-circle-left" {{ $submenu->sub_menu_icon == 'fa fa-chevron-circle-left' ? 'selected' : '' }} >&#xf137; &nbsp;&nbsp;&nbsp; fa-chevron-circle-left</option>
                                                                <option value="fa fa-chevron-circle-right" {{ $submenu->sub_menu_icon == 'fa fa-chevron-circle-right' ? 'selected' : '' }} >&#xf138; &nbsp;&nbsp;&nbsp; fa-chevron-circle-right</option>

                                                                <option value="fa fa-chevron-circle-up" {{ $submenu->sub_menu_icon == 'fa fa-chevron-circle-up' ? 'selected' : '' }} >&#xf139; &nbsp;&nbsp;&nbsp; fa-chevron-circle-up</option>   
                                                                <option value="fa fa-chevron-circle-down" {{ $submenu->sub_menu_icon == 'fa fa-chevron-circle-down' ? 'selected' : '' }} >&#xf13a; &nbsp;&nbsp;&nbsp; fa-chevron-circle-down</option>
                                                                <option value="fa fa-html5" {{ $submenu->sub_menu_icon == 'fa fa-html5' ? 'selected' : '' }} >&#xf13b; &nbsp;&nbsp;&nbsp; fa-html5</option>
                                                                <option value="fa fa-css3" {{ $submenu->sub_menu_icon == 'fa fa-css3' ? 'selected' : '' }} >&#xf13c; &nbsp;&nbsp;&nbsp; fa-css3</option>
                                                                <option value="fa fa-anchor" {{ $submenu->sub_menu_icon == 'fa fa-anchor' ? 'selected' : '' }} >&#xf13d; &nbsp;&nbsp;&nbsp; fa-anchor</option>
                                                                <option value="fa fa-unlock-alt" {{ $submenu->sub_menu_icon == 'fa fa-unlock-alt' ? 'selected' : '' }} >&#xf13e; &nbsp;&nbsp;&nbsp; fa-unlock-alt</option>
                                                                <option value="fa fa-bullseye" {{ $submenu->sub_menu_icon == 'fa fa-bullseye' ? 'selected' : '' }} >&#xf140; &nbsp;&nbsp;&nbsp; fa-bullseye</option>
                                                                <option value="fa fa-ellipsis-h" {{ $submenu->sub_menu_icon == 'fa fa-ellipsis-h' ? 'selected' : '' }} >&#xf141; &nbsp;&nbsp;&nbsp; fa-ellipsis-h</option>
                                                                <option value="fa fa-ellipsis-v" {{ $submenu->sub_menu_icon == 'fa fa-ellipsis-v' ? 'selected' : '' }} >&#xf142; &nbsp;&nbsp;&nbsp; fa-ellipsis-v</option>
                                                                <option value="fa fa-rss-square" {{ $submenu->sub_menu_icon == 'fa fa-rss-square' ? 'selected' : '' }} >&#xf143; &nbsp;&nbsp;&nbsp; fa-rss-square</option>

                                                                <option value="fa fa-play-circle" {{ $submenu->sub_menu_icon == 'fa fa-play-circle' ? 'selected' : '' }} >&#xf144; &nbsp;&nbsp;&nbsp; fa-play-circle</option>   
                                                                <option value="fa fa-ticket" {{ $submenu->sub_menu_icon == 'fa fa-ticket' ? 'selected' : '' }} >&#xf145; &nbsp;&nbsp;&nbsp; fa-ticket</option>
                                                                <option value="fa fa-minus-square" {{ $submenu->sub_menu_icon == 'fa fa-minus-square' ? 'selected' : '' }} >&#xf146; &nbsp;&nbsp;&nbsp; fa-minus-square</option>
                                                                <option value="fa fa-level-up" {{ $submenu->sub_menu_icon == 'fa fa-level-up' ? 'selected' : '' }} >&#xf148; &nbsp;&nbsp;&nbsp; fa-level-up</option>
                                                                <option value="fa fa-level-down" {{ $submenu->sub_menu_icon == 'fa fa-level-down' ? 'selected' : '' }} >&#xf149; &nbsp;&nbsp;&nbsp; fa-level-down</option>
                                                                <option value="fa fa-check-square" {{ $submenu->sub_menu_icon == 'fa fa-check-square' ? 'selected' : '' }} >&#xf14a; &nbsp;&nbsp;&nbsp; fa-check-square</option>
                                                                <option value="fa fa-pencil-square" {{ $submenu->sub_menu_icon == 'fa fa-pencil-square' ? 'selected' : '' }} >&#xf14b; &nbsp;&nbsp;&nbsp; fa-pencil-square</option>
                                                                <option value="fa fa-external-link-square" {{ $submenu->sub_menu_icon == 'fa fa-external-link-square' ? 'selected' : '' }} >&#xf14c; &nbsp;&nbsp;&nbsp; fa-external-link-square</option>
                                                                <option value="fa fa-share-square" {{ $submenu->sub_menu_icon == 'fa fa-share-square' ? 'selected' : '' }} >&#xf14d; &nbsp;&nbsp;&nbsp; fa-share-square</option>

                                                                <option value="fa fa-compass" {{ $submenu->sub_menu_icon == 'fa fa-compass' ? 'selected' : '' }} >&#xf14e; &nbsp;&nbsp;&nbsp; fa-compass</option>   
                                                                <option value="fa fa-caret-square-o-down" {{ $submenu->sub_menu_icon == 'fa fa-caret-square-o-down' ? 'selected' : '' }} >&#xf150; &nbsp;&nbsp;&nbsp; fa-caret-square-o-down</option>
                                                                <option value="fa fa-caret-square-o-up" {{ $submenu->sub_menu_icon == 'fa fa-caret-square-o-up' ? 'selected' : '' }} >&#xf151; &nbsp;&nbsp;&nbsp; fa-caret-square-o-up</option>
                                                                <option value="fa fa-caret-square-o-right" {{ $submenu->sub_menu_icon == 'fa fa-caret-square-o-right' ? 'selected' : '' }} >&#xf152; &nbsp;&nbsp;&nbsp; fa-caret-square-o-right</option>
                                                                <option value="fa fa-eur" {{ $submenu->sub_menu_icon == 'fa fa-eur' ? 'selected' : '' }} >&#xf153; &nbsp;&nbsp;&nbsp; fa-eur</option>
                                                                <option value="fa fa-gbp" {{ $submenu->sub_menu_icon == 'fa fa-gbp' ? 'selected' : '' }} >&#xf154; &nbsp;&nbsp;&nbsp; fa-gbp</option>
                                                                <option value="fa fa-usd" {{ $submenu->sub_menu_icon == 'fa fa-usd' ? 'selected' : '' }} >&#xf155; &nbsp;&nbsp;&nbsp; fa-usd</option>
                                                                <option value="fa fa-inr" {{ $submenu->sub_menu_icon == 'fa fa-inr' ? 'selected' : '' }} >&#xf156; &nbsp;&nbsp;&nbsp; fa-inr</option>
                                                                <option value="fa fa-jpy" {{ $submenu->sub_menu_icon == 'fa fa-jpy' ? 'selected' : '' }} >&#xf157; &nbsp;&nbsp;&nbsp; fa-jpy</option>
                                                                <option value="fa fa-rub" {{ $submenu->sub_menu_icon == 'fa fa-rub' ? 'selected' : '' }} >&#xf158; &nbsp;&nbsp;&nbsp; fa-rub</option>

                                                                <option value="fa fa-krw" {{ $submenu->sub_menu_icon == 'fa fa-krw' ? 'selected' : '' }} >&#xf159; &nbsp;&nbsp;&nbsp; fa-krw</option>   
                                                                <option value="fa fa-btc" {{ $submenu->sub_menu_icon == 'fa fa-btc' ? 'selected' : '' }} >&#xf15a; &nbsp;&nbsp;&nbsp; fa-btc</option>
                                                                <option value="fa fa-file" {{ $submenu->sub_menu_icon == 'fa fa-file' ? 'selected' : '' }} >&#xf15b; &nbsp;&nbsp;&nbsp; fa-file</option>
                                                                <option value="fa fa-file-text" {{ $submenu->sub_menu_icon == 'fa fa-file-text' ? 'selected' : '' }} >&#xf15c; &nbsp;&nbsp;&nbsp; fa-file-text</option>
                                                                <option value="fa fa-sort-alpha-asc" {{ $submenu->sub_menu_icon == 'fa fa-sort-alpha-asc' ? 'selected' : '' }} >&#xf15d; &nbsp;&nbsp;&nbsp; fa-sort-alpha-asc</option>
                                                                <option value="fa fa-sort-alpha-desc" {{ $submenu->sub_menu_icon == 'fa fa-sort-alpha-desc' ? 'selected' : '' }} >&#xf15e; &nbsp;&nbsp;&nbsp; fa-sort-alpha-desc</option>
                                                                <option value="fa fa-sort-amount-asc" {{ $submenu->sub_menu_icon == 'fa fa-sort-amount-asc' ? 'selected' : '' }} >&#xf160; &nbsp;&nbsp;&nbsp; fa-sort-amount-asc</option>
                                                                <option value="fa fa-sort-amount-desc" {{ $submenu->sub_menu_icon == 'fa fa-sort-amount-desc' ? 'selected' : '' }} >&#xf161; &nbsp;&nbsp;&nbsp; fa-sort-amount-desc</option>
                                                                <option value="fa fa-sort-numeric-asc" {{ $submenu->sub_menu_icon == 'fa fa-sort-numeric-asc' ? 'selected' : '' }} >&#xf162; &nbsp;&nbsp;&nbsp; fa-sort-numeric-asc</option>
                                                                <option value="fa fa-sort-numeric-desc" {{ $submenu->sub_menu_icon == 'fa fa-sort-numeric-desc' ? 'selected' : '' }} >&#xf163; &nbsp;&nbsp;&nbsp; fa-sort-numeric-desc</option>

                                                                <option value="fa fa-thumbs-up" {{ $submenu->sub_menu_icon == 'fa fa-thumbs-up' ? 'selected' : '' }} >&#xf164; &nbsp;&nbsp;&nbsp; fa-thumbs-up</option>   
                                                                <option value="fa fa-thumbs-down" {{ $submenu->sub_menu_icon == 'fa fa-thumbs-down' ? 'selected' : '' }} >&#xf165; &nbsp;&nbsp;&nbsp; fa-thumbs-down</option>
                                                                <option value="fa fa-youtube-square" {{ $submenu->sub_menu_icon == 'fa fa-youtube-square' ? 'selected' : '' }} >&#xf166; &nbsp;&nbsp;&nbsp; fa-youtube-square</option>
                                                                <option value="fa fa-youtube" {{ $submenu->sub_menu_icon == 'fa fa-youtube' ? 'selected' : '' }} >&#xf167; &nbsp;&nbsp;&nbsp; fa-youtube</option>
                                                                <option value="fa fa-xing" {{ $submenu->sub_menu_icon == 'fa fa-xing' ? 'selected' : '' }} >&#xf168; &nbsp;&nbsp;&nbsp; fa-xing</option>
                                                                <option value="fa fa-xing-square" {{ $submenu->sub_menu_icon == 'fa fa-xing-square' ? 'selected' : '' }} >&#xf169; &nbsp;&nbsp;&nbsp; fa-xing-square</option>
                                                                <option value="fa fa-youtube-play" {{ $submenu->sub_menu_icon == 'fa fa-youtube-play' ? 'selected' : '' }} >&#xf16a; &nbsp;&nbsp;&nbsp; fa-youtube-play</option>
                                                                <option value="fa fa-dropbox" {{ $submenu->sub_menu_icon == 'fa fa-dropbox' ? 'selected' : '' }} >&#xf16b; &nbsp;&nbsp;&nbsp; fa-dropbox</option>
                                                                <option value="fa fa-stack-overflow" {{ $submenu->sub_menu_icon == 'fa fa-stack-overflow' ? 'selected' : '' }} >&#xf16c; &nbsp;&nbsp;&nbsp; fa-stack-overflow</option>
                                                                <option value="fa fa-instagram" {{ $submenu->sub_menu_icon == 'fa fa-instagram' ? 'selected' : '' }} >&#xf16d; &nbsp;&nbsp;&nbsp; fa-instagram</option>

                                                                <option value="fa fa-flickr" {{ $submenu->sub_menu_icon == 'fa fa-flickr' ? 'selected' : '' }} >&#xf16e; &nbsp;&nbsp;&nbsp; fa-flickr</option>   
                                                                <option value="fa fa-adn" {{ $submenu->sub_menu_icon == 'fa fa-adn' ? 'selected' : '' }} >&#xf170; &nbsp;&nbsp;&nbsp; fa-adn</option>
                                                                <option value="fa fa-bitbucket" {{ $submenu->sub_menu_icon == 'fa fa-bitbucket' ? 'selected' : '' }} >&#xf171; &nbsp;&nbsp;&nbsp; fa-bitbucket</option>
                                                                <option value="fa fa-bitbucket-square" {{ $submenu->sub_menu_icon == 'fa fa-bitbucket-square' ? 'selected' : '' }} >&#xf172; &nbsp;&nbsp;&nbsp; fa-bitbucket-square</option>
                                                                <option value="fa fa-tumblr" {{ $submenu->sub_menu_icon == 'fa fa-tumblr' ? 'selected' : '' }} >&#xf173; &nbsp;&nbsp;&nbsp; fa-tumblr</option>
                                                                <option value="fa fa-tumblr-square" {{ $submenu->sub_menu_icon == 'fa fa-tumblr-square' ? 'selected' : '' }} >&#xf174; &nbsp;&nbsp;&nbsp; fa-tumblr-square</option>
                                                                <option value="fa fa-long-arrow-down" {{ $submenu->sub_menu_icon == 'fa fa-long-arrow-down' ? 'selected' : '' }} >&#xf175; &nbsp;&nbsp;&nbsp; fa-long-arrow-down</option>
                                                                <option value="fa fa-long-arrow-up" {{ $submenu->sub_menu_icon == 'fa fa-long-arrow-up' ? 'selected' : '' }} >&#xf176; &nbsp;&nbsp;&nbsp; fa-long-arrow-up</option>
                                                                <option value="fa fa-long-arrow-left" {{ $submenu->sub_menu_icon == 'fa fa-long-arrow-left' ? 'selected' : '' }} >&#xf177; &nbsp;&nbsp;&nbsp; fa-long-arrow-left</option>
                                                                <option value="fa fa-long-arrow-right" {{ $submenu->sub_menu_icon == 'fa fa-long-arrow-right' ? 'selected' : '' }} >&#xf178; &nbsp;&nbsp;&nbsp; fa-long-arrow-right</option>

                                                                <option value="fa fa-apple" {{ $submenu->sub_menu_icon == 'fa fa-apple' ? 'selected' : '' }} >&#xf179; &nbsp;&nbsp;&nbsp; fa-apple</option>   
                                                                <option value="fa fa-windows" {{ $submenu->sub_menu_icon == 'fa fa-windows' ? 'selected' : '' }} >&#xf17a; &nbsp;&nbsp;&nbsp; fa-windows</option>
                                                                <option value="fa fa-android" {{ $submenu->sub_menu_icon == 'fa fa-android' ? 'selected' : '' }} >&#xf17b; &nbsp;&nbsp;&nbsp; fa-android</option>
                                                                <option value="fa fa-linux" {{ $submenu->sub_menu_icon == 'fa fa-linux' ? 'selected' : '' }} >&#xf17c; &nbsp;&nbsp;&nbsp; fa-linux</option>
                                                                <option value="fa fa-dribbble" {{ $submenu->sub_menu_icon == 'fa fa-dribbble' ? 'selected' : '' }} >&#xf17d; &nbsp;&nbsp;&nbsp; fa-dribbble</option>
                                                                <option value="fa fa-skype" {{ $submenu->sub_menu_icon == 'fa fa-skype' ? 'selected' : '' }} >&#xf17e; &nbsp;&nbsp;&nbsp; fa-skype</option>
                                                                <option value="fa fa-foursquare" {{ $submenu->sub_menu_icon == 'fa fa-foursquare' ? 'selected' : '' }} >&#xf180; &nbsp;&nbsp;&nbsp; fa-foursquare</option>
                                                                <option value="fa fa-trello" {{ $submenu->sub_menu_icon == 'fa fa-trello' ? 'selected' : '' }} >&#xf181; &nbsp;&nbsp;&nbsp; fa-trello</option>
                                                                <option value="fa fa-female" {{ $submenu->sub_menu_icon == 'fa fa-female' ? 'selected' : '' }} >&#xf182; &nbsp;&nbsp;&nbsp; fa-female</option>
                                                                <option value="fa fa-male" {{ $submenu->sub_menu_icon == 'fa fa-male' ? 'selected' : '' }} >&#xf183; &nbsp;&nbsp;&nbsp; fa-male</option>

                                                                <option value="fa fa-gratipay" {{ $submenu->sub_menu_icon == 'fa fa-gratipay' ? 'selected' : '' }} >&#xf184; &nbsp;&nbsp;&nbsp; fa-gratipay</option>   
                                                                <option value="fa fa-sun" {{ $submenu->sub_menu_icon == 'fa fa-sun' ? 'selected' : '' }} >&#xf185; &nbsp;&nbsp;&nbsp; fa-sun</option>
                                                                <option value="fa fa-moo" {{ $submenu->sub_menu_icon == 'fa fa-moo' ? 'selected' : '' }} > &#xf186; &nbsp;&nbsp;&nbsp; fa-moon</option>
                                                                <option value="fa fa-archive" {{ $submenu->sub_menu_icon == 'fa fa-archive' ? 'selected' : '' }} >&#xf187; &nbsp;&nbsp;&nbsp; fa-archive</option>
                                                                <option value="fa fa-bug" {{ $submenu->sub_menu_icon == 'fa fa-bug' ? 'selected' : '' }} >&#xf188; &nbsp;&nbsp;&nbsp; fa-bug</option>
                                                                <option value="fa fa-vk" {{ $submenu->sub_menu_icon == 'fa fa-vk' ? 'selected' : '' }} >&#xf189; &nbsp;&nbsp;&nbsp; fa-vk</option>
                                                                <option value="fa fa-weibo" {{ $submenu->sub_menu_icon == 'fa fa-weibo' ? 'selected' : '' }} >&#xf18a; &nbsp;&nbsp;&nbsp; fa-weibo</option>
                                                                <option value="fa fa-renren" {{ $submenu->sub_menu_icon == 'fa fa-renren' ? 'selected' : '' }} >&#xf18b; &nbsp;&nbsp;&nbsp; fa-renren</option>
                                                                <option value="fa fa-pagelines" {{ $submenu->sub_menu_icon == 'fa fa-pagelines' ? 'selected' : '' }} >&#xf18c; &nbsp;&nbsp;&nbsp; fa-pagelines</option>
                                                                <option value="fa fa-stack-exchange" {{ $submenu->sub_menu_icon == 'fa fa-stack-exchange' ? 'selected' : '' }} >&#xf18d; &nbsp;&nbsp;&nbsp; fa-stack-exchange</option>

                                                                <option value="fa fa-arrow-circle-o-right" {{ $submenu->sub_menu_icon == 'fa fa-arrow-circle-o-right' ? 'selected' : '' }} >&#xf18e; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-right</option>   
                                                                <option value="fa fa-arrow-circle-o-left" {{ $submenu->sub_menu_icon == 'fa fa-arrow-circle-o-left' ? 'selected' : '' }} >&#xf190; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-left</option>
                                                                <option value="fa fa-caret-square-o-left" {{ $submenu->sub_menu_icon == 'fa fa-caret-square-o-left' ? 'selected' : '' }} >&#xf191; &nbsp;&nbsp;&nbsp; fa-caret-square-o-left</option>
                                                                <option value="fa fa-dot-circle" {{ $submenu->sub_menu_icon == 'fa fa-dot-circle' ? 'selected' : '' }} >&#xf192; &nbsp;&nbsp;&nbsp; fa-dot-circle</option>
                                                                <option value="fa fa-wheelchair" {{ $submenu->sub_menu_icon == 'fa fa-wheelchair' ? 'selected' : '' }} >&#xf193; &nbsp;&nbsp;&nbsp; fa-wheelchair</option>
                                                                <option value="fa fa-vimeo-square" {{ $submenu->sub_menu_icon == 'fa fa-vimeo-square' ? 'selected' : '' }} >&#xf194; &nbsp;&nbsp;&nbsp; fa-vimeo-square</option>
                                                                <option value="fa fa-try" {{ $submenu->sub_menu_icon == 'fa fa-try' ? 'selected' : '' }} >&#xf195; &nbsp;&nbsp;&nbsp; fa-try</option>
                                                                <option value="fa fa-space-shuttle" {{ $submenu->sub_menu_icon == 'fa fa-space-shuttle' ? 'selected' : '' }} >&#xf197; &nbsp;&nbsp;&nbsp; fa-space-shuttle</option>
                                                                <option value="fa fa-slack" {{ $submenu->sub_menu_icon == 'fa fa-slack' ? 'selected' : '' }} >&#xf198; &nbsp;&nbsp;&nbsp; fa-slack</option>

                                                                <option value="fa fa-envelope-square" {{ $submenu->sub_menu_icon == 'fa fa-envelope-square' ? 'selected' : '' }} >&#xf199; &nbsp;&nbsp;&nbsp; fa-envelope-square</option>   
                                                                <option value="fa fa-wordpress" {{ $submenu->sub_menu_icon == 'fa fa-wordpress' ? 'selected' : '' }} >&#xf19a; &nbsp;&nbsp;&nbsp; fa-wordpress</option>
                                                                <option value="fa fa-openid" {{ $submenu->sub_menu_icon == 'fa fa-openid' ? 'selected' : '' }} >&#xf19b; &nbsp;&nbsp;&nbsp; fa-openid</option>
                                                                <option value="fa fa-university" {{ $submenu->sub_menu_icon == 'fa fa-university' ? 'selected' : '' }} >&#xf19c; &nbsp;&nbsp;&nbsp; fa-university</option>
                                                                <option value="fa fa-graduation-cap" {{ $submenu->sub_menu_icon == 'fa fa-graduation-cap' ? 'selected' : '' }} >&#xf19d; &nbsp;&nbsp;&nbsp; fa-graduation-cap</option>
                                                                <option value="fa fa-yahoo" {{ $submenu->sub_menu_icon == 'fa fa-yahoo' ? 'selected' : '' }} >&#xf19e; &nbsp;&nbsp;&nbsp; fa-yahoo</option>
                                                                <option value="fa fa-google" {{ $submenu->sub_menu_icon == 'fa fa-google' ? 'selected' : '' }} >&#xf1a0; &nbsp;&nbsp;&nbsp; fa-google</option>
                                                                <option value="fa fa-reddit" {{ $submenu->sub_menu_icon == 'fa fa-reddit' ? 'selected' : '' }} >&#xf1a1; &nbsp;&nbsp;&nbsp; fa-reddit</option>
                                                                <option value="fa fa-reddit-square" {{ $submenu->sub_menu_icon == 'fa fa-reddit-square' ? 'selected' : '' }} >&#xf1a2; &nbsp;&nbsp;&nbsp; fa-reddit-square</option>
                                                                <option value="fa fa-stumbleupon-circle" {{ $submenu->sub_menu_icon == 'fa fa-stumbleupon-circle' ? 'selected' : '' }} >&#xf1a3; &nbsp;&nbsp;&nbsp; fa-stumbleupon-circle</option>

                                                                <option value="fa fa-stumbleupon" {{ $submenu->sub_menu_icon == 'fa fa-stumbleupon' ? 'selected' : '' }} >&#xf1a4; &nbsp;&nbsp;&nbsp; fa-stumbleupon</option>   
                                                                <option value="fa fa-delicious" {{ $submenu->sub_menu_icon == 'fa fa-delicious' ? 'selected' : '' }} >&#xf1a5; &nbsp;&nbsp;&nbsp; fa-delicious</option>
                                                                <option value="fa fa-digg" {{ $submenu->sub_menu_icon == 'fa fa-digg' ? 'selected' : '' }} >&#xf1a6; &nbsp;&nbsp;&nbsp; fa-digg</option>
                                                                <option value="fa fa-pied-piper-pp" {{ $submenu->sub_menu_icon == 'fa fa-pied-piper-pp' ? 'selected' : '' }} >&#xf1a7; &nbsp;&nbsp;&nbsp; fa-pied-piper-pp</option>
                                                                <option value="fa fa-pied-piper-alt" {{ $submenu->sub_menu_icon == 'fa fa-pied-piper-alt' ? 'selected' : '' }} >&#xf1a8; &nbsp;&nbsp;&nbsp; fa-pied-piper-alt</option>
                                                                <option value="fa fa-drupal" {{ $submenu->sub_menu_icon == 'fa fa-drupal' ? 'selected' : '' }} >&#xf1a9; &nbsp;&nbsp;&nbsp; fa-drupal</option>
                                                                <option value="fa fa-joomla" {{ $submenu->sub_menu_icon == 'fa fa-joomla' ? 'selected' : '' }} >&#xf1aa; &nbsp;&nbsp;&nbsp; fa-joomla</option>
                                                                <option value="fa fa-language" {{ $submenu->sub_menu_icon == 'fa fa-language' ? 'selected' : '' }} >&#xf1ab; &nbsp;&nbsp;&nbsp; fa-language</option>
                                                                <option value="fa fa-fax" {{ $submenu->sub_menu_icon == 'fa fa-fax' ? 'selected' : '' }} >&#xf1ac; &nbsp;&nbsp;&nbsp; fa-fax</option>
                                                                <option value="fa fa-building" {{ $submenu->sub_menu_icon == 'fa fa-building' ? 'selected' : '' }} >&#xf1ad; &nbsp;&nbsp;&nbsp; fa-building</option>

                                                                <option value="fa fa-child" {{ $submenu->sub_menu_icon == 'fa fa-child' ? 'selected' : '' }} >&#xf1ae; &nbsp;&nbsp;&nbsp; fa-child</option>   
                                                                <option value="fa fa-paw" {{ $submenu->sub_menu_icon == 'fa fa-paw' ? 'selected' : '' }} >&#xf1b0; &nbsp;&nbsp;&nbsp; fa-paw</option>
                                                                <option value="fa fa-spoon" {{ $submenu->sub_menu_icon == 'fa fa-spoon' ? 'selected' : '' }} >&#xf1b1; &nbsp;&nbsp;&nbsp; fa-spoon</option>
                                                                <option value="fa fa-cube" {{ $submenu->sub_menu_icon == 'fa fa-cube' ? 'selected' : '' }} >&#xf1b2; &nbsp;&nbsp;&nbsp; fa-cube</option>
                                                                <option value="fa fa-cubes" {{ $submenu->sub_menu_icon == 'fa fa-cubes' ? 'selected' : '' }} >&#xf1b3; &nbsp;&nbsp;&nbsp; fa-cubes</option>
                                                                <option value="fa fa-behance" {{ $submenu->sub_menu_icon == 'fa fa-behance' ? 'selected' : '' }} >&#xf1b4; &nbsp;&nbsp;&nbsp; fa-behance</option>
                                                                <option value="fa fa-behance-square" {{ $submenu->sub_menu_icon == 'fa fa-behance-square' ? 'selected' : '' }} >&#xf1b5; &nbsp;&nbsp;&nbsp; fa-behance-square</option>
                                                                <option value="fa fa-steam" {{ $submenu->sub_menu_icon == 'fa fa-steam' ? 'selected' : '' }} >&#xf1b6; &nbsp;&nbsp;&nbsp; fa-steam</option>
                                                                <option value="fa fa-steam-square" {{ $submenu->sub_menu_icon == 'fa fa-steam-square' ? 'selected' : '' }} >&#xf1b7; &nbsp;&nbsp;&nbsp; fa-steam-square</option>
                                                                <option value="fa fa-recycle" {{ $submenu->sub_menu_icon == 'fa fa-recycle' ? 'selected' : '' }} >&#xf1b8; &nbsp;&nbsp;&nbsp; fa-recycle</option>

                                                                <option value="fa fa-car" {{ $submenu->sub_menu_icon == 'fa fa-car' ? 'selected' : '' }} >&#xf1b9; &nbsp;&nbsp;&nbsp; fa-car</option>   
                                                                <option value="fa fa-taxi" {{ $submenu->sub_menu_icon == 'fa fa-taxi' ? 'selected' : '' }} >&#xf1ba; &nbsp;&nbsp;&nbsp; fa-taxi</option>
                                                                <option value="fa fa-tree" {{ $submenu->sub_menu_icon == 'fa fa-tree' ? 'selected' : '' }} >&#xf1bb; &nbsp;&nbsp;&nbsp; fa-tree</option>
                                                                <option value="fa fa-spotify" {{ $submenu->sub_menu_icon == 'fa fa-spotify' ? 'selected' : '' }} >&#xf1bc; &nbsp;&nbsp;&nbsp; fa-spotify</option>
                                                                <option value="fa fa-deviantart" {{ $submenu->sub_menu_icon == 'fa fa-deviantart' ? 'selected' : '' }} >&#xf1bd; &nbsp;&nbsp;&nbsp; fa-deviantart</option>
                                                                <option value="fa fa-soundcloud" {{ $submenu->sub_menu_icon == 'fa fa-soundcloud' ? 'selected' : '' }} >&#xf1be; &nbsp;&nbsp;&nbsp; fa-soundcloud</option>
                                                                <option value="fa fa-database" {{ $submenu->sub_menu_icon == 'fa fa-database' ? 'selected' : '' }} >&#xf1c0; &nbsp;&nbsp;&nbsp; fa-database</option>
                                                                <option value="fa fa-file-pdf" {{ $submenu->sub_menu_icon == 'fa fa-file-pdf' ? 'selected' : '' }} >&#xf1c1; &nbsp;&nbsp;&nbsp; fa-file-pdf</option>
                                                                <option value="fa fa-file-word" {{ $submenu->sub_menu_icon == 'fa fa-file-word' ? 'selected' : '' }} >&#xf1c2; &nbsp;&nbsp;&nbsp; fa-file-word</option>
                                                                <option value="fa fa-file-excel" {{ $submenu->sub_menu_icon == 'fa fa-file-excel' ? 'selected' : '' }} >&#xf1c3; &nbsp;&nbsp;&nbsp; fa-file-excel</option>

                                                                <option value="fa fa-file-powerpoint" {{ $submenu->sub_menu_icon == 'fa fa-file-powerpoint' ? 'selected' : '' }} >&#xf1c4; &nbsp;&nbsp;&nbsp; fa-file-powerpoint</option>   
                                                                <option value="fa fa-file-image" {{ $submenu->sub_menu_icon == 'fa fa-file-image' ? 'selected' : '' }} >&#xf1c5; &nbsp;&nbsp;&nbsp; fa-file-image</option>
                                                                <option value="fa fa-file-archive" {{ $submenu->sub_menu_icon == 'fa fa-file-archive' ? 'selected' : '' }} >&#xf1c6; &nbsp;&nbsp;&nbsp; fa-file-archive</option>
                                                                <option value="fa fa-file-audio" {{ $submenu->sub_menu_icon == 'fa fa-file-audio' ? 'selected' : '' }} >&#xf1c7; &nbsp;&nbsp;&nbsp; fa-file-audio</option>
                                                                <option value="fa fa-file-video" {{ $submenu->sub_menu_icon == 'fa fa-file-video' ? 'selected' : '' }} >&#xf1c8; &nbsp;&nbsp;&nbsp; fa-file-video</option>
                                                                <option value="fa fa-file-code" {{ $submenu->sub_menu_icon == 'fa fa-file-code' ? 'selected' : '' }} >&#xf1c9; &nbsp;&nbsp;&nbsp; fa-file-code</option>
                                                                <option value="fa fa-vine" {{ $submenu->sub_menu_icon == 'fa fa-vine' ? 'selected' : '' }} >&#xf1ca; &nbsp;&nbsp;&nbsp; fa-vine</option>
                                                                <option value="fa fa-codepen" {{ $submenu->sub_menu_icon == 'fa fa-codepen' ? 'selected' : '' }} >&#xf1cb; &nbsp;&nbsp;&nbsp; fa-codepen</option>
                                                                <option value="fa fa-jsfiddle" {{ $submenu->sub_menu_icon == 'fa fa-jsfiddle' ? 'selected' : '' }} >&#xf1cc; &nbsp;&nbsp;&nbsp; fa-jsfiddle</option>
                                                                <option value="fa fa-life-ring" {{ $submenu->sub_menu_icon == 'fa fa-life-ring' ? 'selected' : '' }} >&#xf1cd; &nbsp;&nbsp;&nbsp; fa-life-ring</option>

                                                                <option value="fa fa-circle-o-notch" {{ $submenu->sub_menu_icon == 'fa fa-circle-o-notch' ? 'selected' : '' }} >&#xf1ce; &nbsp;&nbsp;&nbsp; fa-circle-o-notch</option>   
                                                                <option value="fa fa-rebel" {{ $submenu->sub_menu_icon == 'fa fa-rebel' ? 'selected' : '' }} >&#xf1d0; &nbsp;&nbsp;&nbsp; fa-rebel</option>
                                                                <option value="fa fa-empire" {{ $submenu->sub_menu_icon == 'fa fa-empire' ? 'selected' : '' }} >&#xf1d1; &nbsp;&nbsp;&nbsp; fa-empire</option>
                                                                <option value="fa fa-git-square" {{ $submenu->sub_menu_icon == 'fa fa-git-square' ? 'selected' : '' }} >&#xf1d2; &nbsp;&nbsp;&nbsp; fa-git-square</option>
                                                                <option value="fa fa-git" {{ $submenu->sub_menu_icon == 'fa fa-git' ? 'selected' : '' }} >&#xf1d3; &nbsp;&nbsp;&nbsp; fa-git</option>
                                                                <option value="fa fa-hacker-news" {{ $submenu->sub_menu_icon == 'fa fa-hacker-news' ? 'selected' : '' }} >&#xf1d4; &nbsp;&nbsp;&nbsp; fa-hacker-news</option>
                                                                <option value="fa fa-tencent-weibo" {{ $submenu->sub_menu_icon == 'fa fa-tencent-weibo' ? 'selected' : '' }} >&#xf1d5; &nbsp;&nbsp;&nbsp; fa-tencent-weibo</option>
                                                                <option value="fa fa-qq" {{ $submenu->sub_menu_icon == 'fa fa-qq' ? 'selected' : '' }} >&#xf1d6; &nbsp;&nbsp;&nbsp; fa-qq</option>
                                                                <option value="fa fa-weixin" {{ $submenu->sub_menu_icon == 'fa fa-weixin' ? 'selected' : '' }} >&#xf1d7; &nbsp;&nbsp;&nbsp; fa-weixin</option>
                                                                <option value="fa fa-paper-plane" {{ $submenu->sub_menu_icon == 'fa fa-paper-plane' ? 'selected' : '' }} >&#xf1d8; &nbsp;&nbsp;&nbsp; fa-paper-plane</option>

                                                                    
                                                                <option value="fa fa-history" {{ $submenu->sub_menu_icon == 'fa fa-history' ? 'selected' : '' }} >&#xf1da; &nbsp;&nbsp;&nbsp; fa-history</option>
                                                                <option value="fa fa-circle-thin" {{ $submenu->sub_menu_icon == 'fa fa-circle-thin' ? 'selected' : '' }} >&#xf1db; &nbsp;&nbsp;&nbsp; fa-circle-thin</option>
                                                                <option value="fa fa-header" {{ $submenu->sub_menu_icon == 'fa fa-header' ? 'selected' : '' }} >&#xf1dc; &nbsp;&nbsp;&nbsp; fa-header</option>
                                                                <option value="fa fa-paragraph" {{ $submenu->sub_menu_icon == 'fa fa-paragraph' ? 'selected' : '' }} >&#xf1dd; &nbsp;&nbsp;&nbsp; fa-paragraph</option>
                                                                <option value="fa fa-sliders" {{ $submenu->sub_menu_icon == 'fa fa-sliders' ? 'selected' : '' }} >&#xf1de; &nbsp;&nbsp;&nbsp; fa-sliders</option>
                                                                <option value="fa fa-share-alt" {{ $submenu->sub_menu_icon == 'fa fa-share-alt' ? 'selected' : '' }} >&#xf1e0; &nbsp;&nbsp;&nbsp; fa-share-alt</option>
                                                                <option value="fa fa-share-alt-square" {{ $submenu->sub_menu_icon == 'fa fa-share-alt-square' ? 'selected' : '' }} >&#xf1e1; &nbsp;&nbsp;&nbsp; fa-share-alt-square</option>
                                                                <option value="fa fa-bomb" {{ $submenu->sub_menu_icon == 'fa fa-bomb' ? 'selected' : '' }} >&#xf1e2; &nbsp;&nbsp;&nbsp; fa-bomb</option>
                                                                <option value="fa fa-futbol" {{ $submenu->sub_menu_icon == 'fa fa-futbol' ? 'selected' : '' }} >&#xf1e3; &nbsp;&nbsp;&nbsp; fa-futbol</option>

                                                                <option value="fa fa-tty" {{ $submenu->sub_menu_icon == 'fa fa-tty' ? 'selected' : '' }} >&#xf1e4; &nbsp;&nbsp;&nbsp; fa-tty</option>   
                                                                <option value="fa fa-binoculars" {{ $submenu->sub_menu_icon == 'fa fa-binoculars' ? 'selected' : '' }} >&#xf1e5; &nbsp;&nbsp;&nbsp; fa-binoculars</option>
                                                                <option value="fa fa-plug" {{ $submenu->sub_menu_icon == 'fa fa-plug' ? 'selected' : '' }} >&#xf1e6; &nbsp;&nbsp;&nbsp; fa-plug</option>
                                                                <option value="fa fa-slideshare" {{ $submenu->sub_menu_icon == 'fa fa-slideshare' ? 'selected' : '' }} >&#xf1e7; &nbsp;&nbsp;&nbsp; fa-slideshare</option>
                                                                <option value="fa fa-twitch" {{ $submenu->sub_menu_icon == 'fa fa-twitch' ? 'selected' : '' }} >&#xf1e8; &nbsp;&nbsp;&nbsp; fa-twitch</option>
                                                                <option value="fa fa-yelp" {{ $submenu->sub_menu_icon == 'fa fa-yelp' ? 'selected' : '' }} >&#xf1e9; &nbsp;&nbsp;&nbsp; fa-yelp</option>
                                                                <option value="fa fa-newspaper" {{ $submenu->sub_menu_icon == 'fa fa-newspaper' ? 'selected' : '' }} >&#xf1ea; &nbsp;&nbsp;&nbsp; fa-newspaper</option>
                                                                <option value="fa fa-wifi" {{ $submenu->sub_menu_icon == 'fa fa-wifi' ? 'selected' : '' }} >&#xf1eb; &nbsp;&nbsp;&nbsp; fa-wifi</option>
                                                                <option value="fa fa-calculator" {{ $submenu->sub_menu_icon == 'fa fa-calculator' ? 'selected' : '' }} >&#xf1ec; &nbsp;&nbsp;&nbsp; fa-calculator</option>
                                                                <option value="fa fa-paypal" {{ $submenu->sub_menu_icon == 'fa fa-paypal' ? 'selected' : '' }} >&#xf1ed; &nbsp;&nbsp;&nbsp; fa-paypal</option>

                                                                <option value="fa fa-google-wallet" {{ $submenu->sub_menu_icon == 'fa fa-google-wallet' ? 'selected' : '' }} >&#xf1ee; &nbsp;&nbsp;&nbsp; fa-google-wallet</option>   
                                                                <option value="fa fa-cc-visa" {{ $submenu->sub_menu_icon == 'fa fa-cc-visa' ? 'selected' : '' }} >&#xf1f0; &nbsp;&nbsp;&nbsp; fa-cc-visa</option>
                                                                <option value="fa fa-cc-mastercard" {{ $submenu->sub_menu_icon == 'fa fa-cc-mastercard' ? 'selected' : '' }} >&#xf1f1; &nbsp;&nbsp;&nbsp; fa-cc-mastercard</option>
                                                                <option value="fa fa-cc-discover" {{ $submenu->sub_menu_icon == 'fa fa-cc-discover' ? 'selected' : '' }} >&#xf1f2; &nbsp;&nbsp;&nbsp; fa-cc-discover</option>
                                                                <option value="fa fa-cc-amex" {{ $submenu->sub_menu_icon == 'fa fa-cc-amex' ? 'selected' : '' }} >&#xf1f3; &nbsp;&nbsp;&nbsp; fa-cc-amex</option>
                                                                <option value="fa fa-cc-paypal" {{ $submenu->sub_menu_icon == 'fa fa-cc-paypal' ? 'selected' : '' }} >&#xf1f4; &nbsp;&nbsp;&nbsp; fa-cc-paypal</option>
                                                                <option value="fa fa-cc-stripe" {{ $submenu->sub_menu_icon == 'fa fa-cc-stripe' ? 'selected' : '' }} >&#xf1f5; &nbsp;&nbsp;&nbsp; fa-cc-stripe</option>
                                                                <option value="fa fa-bell-slash" {{ $submenu->sub_menu_icon == 'fa fa-bell-slash' ? 'selected' : '' }} >&#xf1f6; &nbsp;&nbsp;&nbsp; fa-bell-slash</option>
                                                                <option value="fa fa-trash" {{ $submenu->sub_menu_icon == 'fa fa-trash' ? 'selected' : '' }} >&#xf1f8; &nbsp;&nbsp;&nbsp; fa-trash</option>

                                                                <option value="fa fa-copyright" {{ $submenu->sub_menu_icon == 'fa fa-copyright' ? 'selected' : '' }} >&#xf1f9; &nbsp;&nbsp;&nbsp; fa-copyright</option>   
                                                                <option value="fa fa-at" {{ $submenu->sub_menu_icon == 'fa fa-at' ? 'selected' : '' }} >&#xf1fa; &nbsp;&nbsp;&nbsp; fa-at</option>
                                                                <option value="fa fa-eyedropper" {{ $submenu->sub_menu_icon == 'fa fa-eyedropper' ? 'selected' : '' }} >&#xf1fb; &nbsp;&nbsp;&nbsp; fa-eyedropper</option>
                                                                <option value="fa fa-paint-brush" {{ $submenu->sub_menu_icon == 'fa fa-paint-brush' ? 'selected' : '' }} >&#xf1fc; &nbsp;&nbsp;&nbsp; fa-paint-brush</option>
                                                                <option value="fa fa-birthday-cake" {{ $submenu->sub_menu_icon == 'fa fa-birthday-cake' ? 'selected' : '' }} >&#xf1fd; &nbsp;&nbsp;&nbsp; fa-birthday-cake</option>
                                                                <option value="fa fa-area-chart" {{ $submenu->sub_menu_icon == 'fa fa-area-chart' ? 'selected' : '' }} >&#xf1fe; &nbsp;&nbsp;&nbsp; fa-area-chart</option>
                                                                <option value="fa fa-pie-chart" {{ $submenu->sub_menu_icon == 'fa fa-pie-chart' ? 'selected' : '' }} >&#xf200; &nbsp;&nbsp;&nbsp; fa-pie-chart</option>
                                                                <option value="fa fa-line-chart" {{ $submenu->sub_menu_icon == 'fa fa-line-chart' ? 'selected' : '' }} >&#xf201; &nbsp;&nbsp;&nbsp; fa-line-chart</option>
                                                                <option value="fa fa-lastfm" {{ $submenu->sub_menu_icon == 'fa fa-lastfm' ? 'selected' : '' }} >&#xf202; &nbsp;&nbsp;&nbsp; fa-lastfm</option>
                                                                <option value="fa fa-lastfm-square" {{ $submenu->sub_menu_icon == 'fa fa-lastfm-square' ? 'selected' : '' }} >&#xf203; &nbsp;&nbsp;&nbsp; fa-lastfm-square</option>

                                                                <option value="fa fa-toggle-off" {{ $submenu->sub_menu_icon == 'fa fa-toggle-off' ? 'selected' : '' }} >&#xf204; &nbsp;&nbsp;&nbsp; fa-toggle-off</option>   
                                                                <option value="fa fa-toggle-on" {{ $submenu->sub_menu_icon == 'fa fa-toggle-on' ? 'selected' : '' }} >&#xf205; &nbsp;&nbsp;&nbsp; fa-toggle-on</option>
                                                                <option value="fa fa-bicycle" {{ $submenu->sub_menu_icon == 'fa fa-bicycle' ? 'selected' : '' }} >&#xf206; &nbsp;&nbsp;&nbsp; fa-bicycle</option>
                                                                <option value="fa fa-bus" {{ $submenu->sub_menu_icon == 'fa fa-bus' ? 'selected' : '' }} >&#xf207; &nbsp;&nbsp;&nbsp; fa-bus</option>
                                                                <option value="fa fa-ioxhost" {{ $submenu->sub_menu_icon == 'fa fa-ioxhost' ? 'selected' : '' }} >&#xf208; &nbsp;&nbsp;&nbsp; fa-ioxhost</option>
                                                                <option value="fa fa-angellist" {{ $submenu->sub_menu_icon == 'fa fa-angellist' ? 'selected' : '' }} >&#xf209; &nbsp;&nbsp;&nbsp; fa-angellist</option>
                                                                <option value="fa fa-cc" {{ $submenu->sub_menu_icon == 'fa fa-cc' ? 'selected' : '' }} >&#xf20a; &nbsp;&nbsp;&nbsp; fa-cc</option>
                                                                <option value="fa fa-ils" {{ $submenu->sub_menu_icon == 'fa fa-ils' ? 'selected' : '' }} >&#xf20b; &nbsp;&nbsp;&nbsp; fa-ils</option>
                                                                <option value="fa fa-meanpath" {{ $submenu->sub_menu_icon == 'fa fa-meanpath' ? 'selected' : '' }} >&#xf20c; &nbsp;&nbsp;&nbsp; fa-meanpath</option>
                                                                <option value="fa fa-buysellads" {{ $submenu->sub_menu_icon == 'fa fa-buysellads' ? 'selected' : '' }} >&#xf20d; &nbsp;&nbsp;&nbsp; fa-buysellads</option>

                                                                <option value="fa fa-connectdevelop" {{ $submenu->sub_menu_icon == 'fa fa-connectdevelop' ? 'selected' : '' }} >&#xf20e; &nbsp;&nbsp;&nbsp; fa-connectdevelop</option>   
                                                                <option value="fa fa-dashcube" {{ $submenu->sub_menu_icon == 'fa fa-dashcube' ? 'selected' : '' }} >&#xf210; &nbsp;&nbsp;&nbsp; fa-dashcube</option>
                                                                <option value="fa fa-forumbee" {{ $submenu->sub_menu_icon == 'fa fa-forumbee' ? 'selected' : '' }} >&#xf211; &nbsp;&nbsp;&nbsp; fa-forumbee</option>
                                                                <option value="fa fa-leanpub" {{ $submenu->sub_menu_icon == 'fa fa-leanpub' ? 'selected' : '' }} >&#xf212; &nbsp;&nbsp;&nbsp; fa-leanpub</option>
                                                                <option value="fa fa-sellsy" {{ $submenu->sub_menu_icon == 'fa fa-sellsy' ? 'selected' : '' }} >&#xf213; &nbsp;&nbsp;&nbsp; fa-sellsy</option>
                                                                <option value="fa fa-shirtsinbulk" {{ $submenu->sub_menu_icon == 'fa fa-shirtsinbulk' ? 'selected' : '' }} >&#xf214; &nbsp;&nbsp;&nbsp; fa-shirtsinbulk</option>
                                                                <option value="fa fa-simplybuilt" {{ $submenu->sub_menu_icon == 'fa fa-simplybuilt' ? 'selected' : '' }} >&#xf215; &nbsp;&nbsp;&nbsp; fa-simplybuilt</option>
                                                                <option value="fa fa-skyatlas" {{ $submenu->sub_menu_icon == 'fa fa-skyatlas' ? 'selected' : '' }} >&#xf216; &nbsp;&nbsp;&nbsp; fa-skyatlas</option>
                                                                <option value="fa fa-cart-plus" {{ $submenu->sub_menu_icon == 'fa fa-cart-plus' ? 'selected' : '' }} >&#xf217; &nbsp;&nbsp;&nbsp; fa-cart-plus</option>
                                                                <option value="fa fa-cart-arrow-down" {{ $submenu->sub_menu_icon == 'fa fa-cart-arrow-down' ? 'selected' : '' }} >&#xf218; &nbsp;&nbsp;&nbsp; fa-cart-arrow-down</option>

                                                                <option value="fa fa-diamond" {{ $submenu->sub_menu_icon == 'fa fa-diamond' ? 'selected' : '' }} >&#xf219; &nbsp;&nbsp;&nbsp; fa-diamond</option>   
                                                                <option value="fa fa-ship" {{ $submenu->sub_menu_icon == 'fa fa-ship' ? 'selected' : '' }} >&#xf21a; &nbsp;&nbsp;&nbsp; fa-ship</option>
                                                                <option value="fa fa-user-secret" {{ $submenu->sub_menu_icon == 'fa fa-user-secret' ? 'selected' : '' }} >&#xf21b; &nbsp;&nbsp;&nbsp; fa-user-secret</option>
                                                                <option value="fa fa-motorcycle" {{ $submenu->sub_menu_icon == 'fa fa-motorcycle' ? 'selected' : '' }} >&#xf21c; &nbsp;&nbsp;&nbsp; fa-motorcycle</option>
                                                                <option value="fa fa-street-view" {{ $submenu->sub_menu_icon == 'fa fa-street-view' ? 'selected' : '' }} >&#xf21d; &nbsp;&nbsp;&nbsp; fa-street-view</option>
                                                                <option value="fa fa-heartbeat" {{ $submenu->sub_menu_icon == 'fa fa-heartbeat' ? 'selected' : '' }} >&#xf21e; &nbsp;&nbsp;&nbsp; fa-heartbeat</option>
                                                                <option value="fa fa-venus" {{ $submenu->sub_menu_icon == 'fa fa-venus' ? 'selected' : '' }} >&#xf221; &nbsp;&nbsp;&nbsp; fa-venus</option>
                                                                <option value="fa fa-mars" {{ $submenu->sub_menu_icon == 'fa fa-mars' ? 'selected' : '' }} >&#xf222; &nbsp;&nbsp;&nbsp; fa-mars</option>
                                                                <option value="fa fa-mercury" {{ $submenu->sub_menu_icon == 'fa fa-mercury' ? 'selected' : '' }} >&#xf223; &nbsp;&nbsp;&nbsp; fa-mercury</option>
                                                                <option value="fa fa-transgender" {{ $submenu->sub_menu_icon == 'fa fa-transgender' ? 'selected' : '' }} >&#xf224; &nbsp;&nbsp;&nbsp; fa-transgender</option>

                                                                <option value="fa fa-transgender-alt" {{ $submenu->sub_menu_icon == 'fa fa-transgender-alt' ? 'selected' : '' }} >&#xf225; &nbsp;&nbsp;&nbsp; fa-transgender-alt</option>   
                                                                <option value="fa fa-venus-double" {{ $submenu->sub_menu_icon == 'fa fa-venus-double' ? 'selected' : '' }} >&#xf226; &nbsp;&nbsp;&nbsp; fa-venus-double</option>
                                                                <option value="fa fa-mars-double" {{ $submenu->sub_menu_icon == 'fa fa-mars-double' ? 'selected' : '' }} >&#xf227; &nbsp;&nbsp;&nbsp; fa-mars-double</option>
                                                                <option value="fa fa-venus-mars" {{ $submenu->sub_menu_icon == 'fa fa-venus-mars' ? 'selected' : '' }} >&#xf228; &nbsp;&nbsp;&nbsp; fa-venus-mars</option>
                                                                <option value="fa fa-mars-stroke" {{ $submenu->sub_menu_icon == 'fa fa-mars-stroke' ? 'selected' : '' }} >&#xf229; &nbsp;&nbsp;&nbsp; fa-mars-stroke</option>
                                                                <option value="fa fa-mars-stroke-v" {{ $submenu->sub_menu_icon == 'fa fa-mars-stroke-v' ? 'selected' : '' }} >&#xf22a; &nbsp;&nbsp;&nbsp; fa-mars-stroke-v</option>
                                                                <option value="fa fa-mars-stroke-h" {{ $submenu->sub_menu_icon == 'fa fa-mars-stroke-h' ? 'selected' : '' }} >&#xf22b; &nbsp;&nbsp;&nbsp; fa-mars-stroke-h</option>
                                                                <option value="fa fa-neuter" {{ $submenu->sub_menu_icon == 'fa fa-neuter' ? 'selected' : '' }} >&#xf22c; &nbsp;&nbsp;&nbsp; fa-neuter</option>
                                                                <option value="fa fa-genderless" {{ $submenu->sub_menu_icon == 'fa fa-genderless' ? 'selected' : '' }} >&#xf22d; &nbsp;&nbsp;&nbsp; fa-genderless</option>
                                                                <option value="fa fa-facebook-official" {{ $submenu->sub_menu_icon == 'fa fa-facebook-official' ? 'selected' : '' }} >&#xf230; &nbsp;&nbsp;&nbsp; fa-facebook-official</option>

                                                                <option value="fa fa-pinterest-p" {{ $submenu->sub_menu_icon == 'fa fa-pinterest-p' ? 'selected' : '' }} >&#xf231; &nbsp;&nbsp;&nbsp; fa-pinterest-p</option>   
                                                                <option value="fa fa-whatsapp" {{ $submenu->sub_menu_icon == 'fa fa-whatsapp' ? 'selected' : '' }} >&#xf232; &nbsp;&nbsp;&nbsp; fa-whatsapp</option>
                                                                <option value="fa fa-server" {{ $submenu->sub_menu_icon == 'fa fa-server' ? 'selected' : '' }} >&#xf233; &nbsp;&nbsp;&nbsp; fa-server/option>
                                                                <option value="fa fa-user-plus" {{ $submenu->sub_menu_icon == 'fa fa-user-plus' ? 'selected' : '' }} >&#xf234; &nbsp;&nbsp;&nbsp; fa-user-plus</option>
                                                                <option value="fa fa-user-times" {{ $submenu->sub_menu_icon == 'fa fa-user-times' ? 'selected' : '' }} >&#xf235; &nbsp;&nbsp;&nbsp; fa-user-times</option>
                                                                <option value="fa fa-bed" {{ $submenu->sub_menu_icon == 'fa fa-bed' ? 'selected' : '' }} >&#xf236; &nbsp;&nbsp;&nbsp; fa-bed</option>
                                                                <option value="fa fa-viacoin" {{ $submenu->sub_menu_icon == 'fa fa-viacoin' ? 'selected' : '' }} >&#xf237; &nbsp;&nbsp;&nbsp; fa-viacoin</option>
                                                                <option value="fa fa-train" {{ $submenu->sub_menu_icon == 'fa fa-train' ? 'selected' : '' }} >&#xf238; &nbsp;&nbsp;&nbsp; fa-train</option>
                                                                <option value="fa fa-subway" {{ $submenu->sub_menu_icon == 'fa fa-subway' ? 'selected' : '' }} >&#xf239; &nbsp;&nbsp;&nbsp; fa-subway</option>
                                                                <option value="fa fa-medium" {{ $submenu->sub_menu_icon == 'fa fa-medium' ? 'selected' : '' }} >&#xf23a; &nbsp;&nbsp;&nbsp; fa-medium</option>

                                                                <option value="fa fa-y-combinator" {{ $submenu->sub_menu_icon == 'fa fa-y-combinator' ? 'selected' : '' }} >&#xf23b; &nbsp;&nbsp;&nbsp; fa-y-combinator</option>   
                                                                <option value="fa fa-optin-monster" {{ $submenu->sub_menu_icon == 'fa fa-optin-monster' ? 'selected' : '' }} >&#xf23c; &nbsp;&nbsp;&nbsp; fa-optin-monster</option>
                                                                <option value="fa fa-opencart" {{ $submenu->sub_menu_icon == 'fa fa-opencart' ? 'selected' : '' }} >&#xf23d; &nbsp;&nbsp;&nbsp; fa-opencart</option>
                                                                <option value="fa fa-expeditedssl" {{ $submenu->sub_menu_icon == 'fa fa-expeditedssl' ? 'selected' : '' }} >&#xf23e; &nbsp;&nbsp;&nbsp; fa-expeditedssl</option>
                                                                <option value="fa fa-battery-full" {{ $submenu->sub_menu_icon == 'fa fa-battery-full' ? 'selected' : '' }} >&#xf240; &nbsp;&nbsp;&nbsp; fa-battery-full</option>
                                                                <option value="fa fa-battery-three-quarters" {{ $submenu->sub_menu_icon == 'fa fa-battery-three-quarters' ? 'selected' : '' }} >&#xf241; &nbsp;&nbsp;&nbsp; fa-battery-three-quarters</option>
                                                                <option value="fa fa-battery-half" {{ $submenu->sub_menu_icon == 'fa fa-battery-half' ? 'selected' : '' }} >&#xf242; &nbsp;&nbsp;&nbsp; fa-battery-half</option>
                                                                <option value="fa fa-battery-quarter" {{ $submenu->sub_menu_icon == 'fa fa-battery-quarter' ? 'selected' : '' }} >&#xf243; &nbsp;&nbsp;&nbsp; fa-battery-quarter</option>
                                                                <option value="fa fa-battery-empty" {{ $submenu->sub_menu_icon == 'fa fa-battery-empty' ? 'selected' : '' }} >&#xf244; &nbsp;&nbsp;&nbsp; fa-battery-empty</option>
                                                                <option value="fa fa-mouse-pointer" {{ $submenu->sub_menu_icon == 'fa fa-mouse-pointer' ? 'selected' : '' }} >&#xf245; &nbsp;&nbsp;&nbsp; fa-mouse-pointer</option>

                                                                <option value="fa fa-i-cursor" {{ $submenu->sub_menu_icon == 'fa fa-i-cursor' ? 'selected' : '' }} >&#xf246; &nbsp;&nbsp;&nbsp; fa-i-cursor</option>   
                                                                <option value="fa fa-object-group" {{ $submenu->sub_menu_icon == 'fa fa-object-group' ? 'selected' : '' }} >&#xf247; &nbsp;&nbsp;&nbsp; fa-object-group</option>
                                                                <option value="fa fa-object-ungroup" {{ $submenu->sub_menu_icon == 'fa fa-object-ungroup' ? 'selected' : '' }} >&#xf248; &nbsp;&nbsp;&nbsp; fa-object-ungroup</option>
                                                                <option value="fa fa-sticky-note" {{ $submenu->sub_menu_icon == 'fa fa-sticky-note' ? 'selected' : '' }} >&#xf249; &nbsp;&nbsp;&nbsp; fa-sticky-note</option>
                                                                <option value="fa fa-cc-jcb" {{ $submenu->sub_menu_icon == 'fa fa-cc-jcb' ? 'selected' : '' }} >&#xf24b; &nbsp;&nbsp;&nbsp; fa-cc-jcb</option>
                                                                <option value="fa fa-cc-diners-club" {{ $submenu->sub_menu_icon == 'fa fa-cc-diners-club' ? 'selected' : '' }} >&#xf24c; &nbsp;&nbsp;&nbsp; fa-cc-diners-club</option>
                                                                <option value="fa fa-clone" {{ $submenu->sub_menu_icon == 'fa fa-clone' ? 'selected' : '' }} >&#xf24d; &nbsp;&nbsp;&nbsp; fa-clone</option>
                                                                <option value="fa fa-balance-scale" {{ $submenu->sub_menu_icon == 'fa fa-balance-scale' ? 'selected' : '' }} >&#xf24e; &nbsp;&nbsp;&nbsp; fa-balance-scale</option>
                                                                <option value="fa fa-hourglass" {{ $submenu->sub_menu_icon == 'fa fa-hourglass' ? 'selected' : '' }} >&#xf250; &nbsp;&nbsp;&nbsp; fa-hourglass</option>

                                                                <option value="fa fa-hourglass-start" {{ $submenu->sub_menu_icon == 'fa fa-hourglass-start' ? 'selected' : '' }} >&#xf251; &nbsp;&nbsp;&nbsp; fa-hourglass-start</option>   
                                                                <option value="fa fa-hourglass-half" {{ $submenu->sub_menu_icon == 'fa fa-hourglass-half' ? 'selected' : '' }} >&#xf252; &nbsp;&nbsp;&nbsp; fa-hourglass-half</option>
                                                                <option value="fa fa-hourglass-end" {{ $submenu->sub_menu_icon == 'fa fa-hourglass-end' ? 'selected' : '' }} >&#xf253; &nbsp;&nbsp;&nbsp; fa-hourglass-end</option>
                                                                <option value="fa fa-hourglass" {{ $submenu->sub_menu_icon == 'fa fa-hourglass' ? 'selected' : '' }} >&#xf254; &nbsp;&nbsp;&nbsp; fa-hourglass</option>
                                                                <option value="fa fa-hand-rock" {{ $submenu->sub_menu_icon == 'fa fa-hand-rock' ? 'selected' : '' }} >&#xf255; &nbsp;&nbsp;&nbsp; fa-hand-rock</option>
                                                                <option value="fa fa-hand-paper" {{ $submenu->sub_menu_icon == 'fa fa-hand-paper' ? 'selected' : '' }} >&#xf256; &nbsp;&nbsp;&nbsp; fa-hand-paper</option>
                                                                <option value="fa fa-hand-scissors" {{ $submenu->sub_menu_icon == 'fa fa-hand-scissors' ? 'selected' : '' }} >&#xf257; &nbsp;&nbsp;&nbsp; fa-hand-scissors</option>
                                                                <option value="fa fa-hand-lizard" {{ $submenu->sub_menu_icon == 'fa fa-hand-lizard' ? 'selected' : '' }} >&#xf258; &nbsp;&nbsp;&nbsp; fa-hand-lizard</option>
                                                                <option value="fa fa-hand-spock" {{ $submenu->sub_menu_icon == 'fa fa-hand-spock' ? 'selected' : '' }} >&#xf259; &nbsp;&nbsp;&nbsp; fa-hand-spock</option>
                                                                <option value="fa fa-hand-pointer" {{ $submenu->sub_menu_icon == 'fa fa-hand-pointer' ? 'selected' : '' }} >&#xf25a; &nbsp;&nbsp;&nbsp; fa-hand-pointer</option>

                                                                <option value="fa fa-hand-peace" {{ $submenu->sub_menu_icon == 'fa fa-hand-peace' ? 'selected' : '' }} >&#xf25b; &nbsp;&nbsp;&nbsp; fa-hand-peace</option>   
                                                                <option value="fa fa-trademark" {{ $submenu->sub_menu_icon == 'fa fa-trademark' ? 'selected' : '' }} >&#xf25c; &nbsp;&nbsp;&nbsp; fa-trademark</option>
                                                                <option value="fa fa-registered" {{ $submenu->sub_menu_icon == 'fa fa-registered' ? 'selected' : '' }} >&#xf25d; &nbsp;&nbsp;&nbsp; fa-registered</option>
                                                                <option value="fa fa-creative-commons" {{ $submenu->sub_menu_icon == 'fa fa-creative-commons' ? 'selected' : '' }} >&#xf25e; &nbsp;&nbsp;&nbsp; fa-creative-commons</option>
                                                                <option value="fa fa-gg" {{ $submenu->sub_menu_icon == 'fa fa-gg' ? 'selected' : '' }} >&#xf260; &nbsp;&nbsp;&nbsp; fa-gg</option>
                                                                <option value="fa fa-gg-circle" {{ $submenu->sub_menu_icon == 'fa fa-gg-circle' ? 'selected' : '' }} >&#xf261; &nbsp;&nbsp;&nbsp; fa-gg-circle</option>
                                                                <option value="fa fa-tripadvisor" {{ $submenu->sub_menu_icon == 'fa fa-tripadvisor' ? 'selected' : '' }} >&#xf262; &nbsp;&nbsp;&nbsp; fa-tripadvisor</option>
                                                                <option value="fa fa-odnoklassniki" {{ $submenu->sub_menu_icon == 'fa fa-odnoklassniki' ? 'selected' : '' }} >&#xf263; &nbsp;&nbsp;&nbsp; fa-odnoklassniki</option>
                                                                <option value="fa fa-odnoklassniki-square" {{ $submenu->sub_menu_icon == 'fa fa-odnoklassniki-square' ? 'selected' : '' }} >&#xf264; &nbsp;&nbsp;&nbsp; fa-odnoklassniki-square</option>
                                                                <option value="fa fa-get-pocket" {{ $submenu->sub_menu_icon == 'fa fa-get-pocket' ? 'selected' : '' }} >&#xf265; &nbsp;&nbsp;&nbsp; fa-get-pocket</option>

                                                                <option value="fa fa-wikipedia-w" {{ $submenu->sub_menu_icon == 'fa fa-wikipedia-w' ? 'selected' : '' }} >&#xf266; &nbsp;&nbsp;&nbsp; fa-wikipedia-w</option>   
                                                                <option value="fa fa-safari" {{ $submenu->sub_menu_icon == 'fa fa-safari' ? 'selected' : '' }} >&#xf267; &nbsp;&nbsp;&nbsp; fa-safari</option>
                                                                <option value="fa fa-chrome" {{ $submenu->sub_menu_icon == 'fa fa-chrome' ? 'selected' : '' }} >&#xf268; &nbsp;&nbsp;&nbsp; fa-chrome</option>
                                                                <option value="fa fa-firefox" {{ $submenu->sub_menu_icon == 'fa fa-firefox' ? 'selected' : '' }} >&#xf269; &nbsp;&nbsp;&nbsp; fa-firefox</option>
                                                                <option value="fa fa-opera" {{ $submenu->sub_menu_icon == 'fa fa-opera' ? 'selected' : '' }} >&#xf26a; &nbsp;&nbsp;&nbsp; fa-opera</option>
                                                                <option value="fa fa-internet-explorer" {{ $submenu->sub_menu_icon == 'fa fa-internet-explorer' ? 'selected' : '' }} >&#xf26b; &nbsp;&nbsp;&nbsp; fa-internet-explorer</option>
                                                                <option value="fa fa-television" {{ $submenu->sub_menu_icon == 'fa fa-television' ? 'selected' : '' }} >&#xf26c; &nbsp;&nbsp;&nbsp; fa-television</option>
                                                                <option value="fa fa-contao" {{ $submenu->sub_menu_icon == 'fa fa-contao' ? 'selected' : '' }} >&#xf26d; &nbsp;&nbsp;&nbsp; fa-contao</option>
                                                                <option value="fa fa-500px" {{ $submenu->sub_menu_icon == 'fa fa-500px' ? 'selected' : '' }} >&#xf26e; &nbsp;&nbsp;&nbsp; fa-500px</option>
                                                                <option value="fa fa-amazon" {{ $submenu->sub_menu_icon == 'fa fa-amazon' ? 'selected' : '' }} >&#xf270; &nbsp;&nbsp;&nbsp; fa-amazon</option>

                                                                <option value="fa fa-calendar-plus" {{ $submenu->sub_menu_icon == 'fa fa-calendar-plus' ? 'selected' : '' }} >&#xf271; &nbsp;&nbsp;&nbsp; fa-calendar-plus</option>   
                                                                <option value="fa fa-calendar-minus" {{ $submenu->sub_menu_icon == 'fa fa-calendar-minus' ? 'selected' : '' }} >&#xf272; &nbsp;&nbsp;&nbsp; fa-calendar-minus</option>
                                                                <option value="fa fa-calendar-times" {{ $submenu->sub_menu_icon == 'fa fa-calendar-times' ? 'selected' : '' }} >&#xf273; &nbsp;&nbsp;&nbsp; fa-calendar-times</option>
                                                                <option value="fa fa-calendar-check" {{ $submenu->sub_menu_icon == 'fa fa-calendar-check' ? 'selected' : '' }} >&#xf274; &nbsp;&nbsp;&nbsp; fa-calendar-check</option>
                                                                <option value="fa fa-industry" {{ $submenu->sub_menu_icon == 'fa fa-industry' ? 'selected' : '' }} >&#xf275; &nbsp;&nbsp;&nbsp; fa-industry</option>
                                                                <option value="fa fa-map-pin" {{ $submenu->sub_menu_icon == 'fa fa-map-pin' ? 'selected' : '' }} >&#xf276; &nbsp;&nbsp;&nbsp; fa-map-pin</option>
                                                                <option value="fa fa-map-signs" {{ $submenu->sub_menu_icon == 'fa fa-map-signs' ? 'selected' : '' }} >&#xf277; &nbsp;&nbsp;&nbsp; fa-map-signs</option>
                                                                <option value="fa fa-map" {{ $submenu->sub_menu_icon == 'fa fa-map' ? 'selected' : '' }} >&#xf279; &nbsp;&nbsp;&nbsp; fa-map</option>
                                                                <option value="fa fa-commenting" {{ $submenu->sub_menu_icon == 'fa fa-commenting' ? 'selected' : '' }} >&#xf27a; &nbsp;&nbsp;&nbsp; fa-commenting</option>

                                                                <option value="fa fa-houzz" {{ $submenu->sub_menu_icon == 'fa fa-houzz' ? 'selected' : '' }} >&#xf27c; &nbsp;&nbsp;&nbsp; fa-houzz</option>
                                                                <option value="fa fa-vimeo" {{ $submenu->sub_menu_icon == 'fa fa-vimeo' ? 'selected' : '' }} >&#xf27d; &nbsp;&nbsp;&nbsp; fa-vimeo</option>
                                                                <option value="fa fa-black-tie" {{ $submenu->sub_menu_icon == 'fa fa-black-tie' ? 'selected' : '' }} >&#xf27e; &nbsp;&nbsp;&nbsp; fa-black-tie</option>
                                                                <option value="fa fa-fonticons" {{ $submenu->sub_menu_icon == 'fa fa-fonticons' ? 'selected' : '' }} >&#xf280; &nbsp;&nbsp;&nbsp; fa-fonticons</option>
                                                                <option value="fa fa-reddit-alien" {{ $submenu->sub_menu_icon == 'fa fa-reddit-alien' ? 'selected' : '' }} >&#xf281; &nbsp;&nbsp;&nbsp; fa-reddit-alien</option>
                                                                <option value="fa fa-edge" {{ $submenu->sub_menu_icon == 'fa fa-edge' ? 'selected' : '' }} >&#xf282; &nbsp;&nbsp;&nbsp; fa-edge</option>
                                                                <option value="fa fa-credit-card-alt" {{ $submenu->sub_menu_icon == 'fa fa-credit-card-alt' ? 'selected' : '' }} >&#xf283; &nbsp;&nbsp;&nbsp; fa-credit-card-alt</option>
                                                                <option value="fa fa-codiepie" {{ $submenu->sub_menu_icon == 'fa fa-codiepie' ? 'selected' : '' }} >&#xf284; &nbsp;&nbsp;&nbsp; fa-codiepie</option>
                                                                <option value="fa fa-modx" {{ $submenu->sub_menu_icon == 'fa fa-modx' ? 'selected' : '' }} >&#xf285; &nbsp;&nbsp;&nbsp; fa-modx</option>

                                                                <option value="fa fa-fort-awesome" {{ $submenu->sub_menu_icon == 'fa fa-fort-awesome' ? 'selected' : '' }} >&#xf286; &nbsp;&nbsp;&nbsp; fa-fort-awesome</option>
                                                                <option value="fa fa-usb" {{ $submenu->sub_menu_icon == 'fa fa-usb' ? 'selected' : '' }} >&#xf287; &nbsp;&nbsp;&nbsp; fa-usb</option>
                                                                <option value="fa fa-product-hunt" {{ $submenu->sub_menu_icon == 'fa fa-product-hunt' ? 'selected' : '' }} >&#xf288; &nbsp;&nbsp;&nbsp; fa-product-hunt</option>
                                                                <option value="fa fa-mixcloud" {{ $submenu->sub_menu_icon == 'fa fa-mixcloud' ? 'selected' : '' }} >&#xf289; &nbsp;&nbsp;&nbsp; fa-mixcloud</option>
                                                                <option value="fa fa-scribd" {{ $submenu->sub_menu_icon == 'fa fa-scribd' ? 'selected' : '' }} >&#xf28a; &nbsp;&nbsp;&nbsp; fa-scribd</option>
                                                                <option value="fa fa-pause-circle" {{ $submenu->sub_menu_icon == 'fa fa-pause-circle' ? 'selected' : '' }} >&#xf28b; &nbsp;&nbsp;&nbsp; fa-pause-circle</option>
                                                                <option value="fa fa-stop-circle" {{ $submenu->sub_menu_icon == 'fa fa-stop-circle' ? 'selected' : '' }} >&#xf28d; &nbsp;&nbsp;&nbsp; fa-stop-circle</option>
                                                                <option value="fa fa-shopping-bag" {{ $submenu->sub_menu_icon == 'fa fa-shopping-bag' ? 'selected' : '' }} >&#xf290; &nbsp;&nbsp;&nbsp; fa-shopping-bag</option>

                                                                <option value="fa fa-shopping-basket" {{ $submenu->sub_menu_icon == 'fa fa-shopping-basket' ? 'selected' : '' }} >&#xf291; &nbsp;&nbsp;&nbsp; fa-shopping-basket</option>
                                                                <option value="fa fa-hashtag" {{ $submenu->sub_menu_icon == 'fa fa-hashtag' ? 'selected' : '' }} >&#xf292; &nbsp;&nbsp;&nbsp; fa-hashtag</option>
                                                                <option value="fa fa-bluetooth" {{ $submenu->sub_menu_icon == 'fa fa-bluetooth' ? 'selected' : '' }} >&#xf293; &nbsp;&nbsp;&nbsp; fa-bluetooth</option>
                                                                <option value="fa fa-bluetooth-b" {{ $submenu->sub_menu_icon == 'fa fa-bluetooth-b' ? 'selected' : '' }} >&#xf294; &nbsp;&nbsp;&nbsp; fa-bluetooth-b</option>
                                                                <option value="fa fa-percent" {{ $submenu->sub_menu_icon == 'fa fa-percent' ? 'selected' : '' }} >&#xf295; &nbsp;&nbsp;&nbsp; fa-percent</option>
                                                                <option value="fa fa-gitlab" {{ $submenu->sub_menu_icon == 'fa fa-gitlab' ? 'selected' : '' }} >&#xf296; &nbsp;&nbsp;&nbsp; fa-gitlab</option>
                                                                <option value="fa fa-wpbeginner" {{ $submenu->sub_menu_icon == 'fa fa-wpbeginner' ? 'selected' : '' }} >&#xf297; &nbsp;&nbsp;&nbsp; fa-wpbeginner</option>
                                                                <option value="fa fa-wpforms" {{ $submenu->sub_menu_icon == 'fa fa-wpforms' ? 'selected' : '' }} >&#xf298; &nbsp;&nbsp;&nbsp; fa-wpforms</option>
                                                                <option value="fa fa-envira" {{ $submenu->sub_menu_icon == 'fa fa-envira' ? 'selected' : '' }} >&#xf299; &nbsp;&nbsp;&nbsp; fa-envira</option>
                                                                <option value="fa fa-universal-access" {{ $submenu->sub_menu_icon == 'fa fa-universal-access' ? 'selected' : '' }} >&#xf29a; &nbsp;&nbsp;&nbsp; fa-universal-access</option>

                                                                <option value="fa fa-wheelchair-alt" {{ $submenu->sub_menu_icon == 'fa fa-wheelchair-alt' ? 'selected' : '' }} >&#xf29b; &nbsp;&nbsp;&nbsp; fa-wheelchair-alt</option>
                                                                <option value="fa fa-question-circle" {{ $submenu->sub_menu_icon == 'fa fa-question-circle' ? 'selected' : '' }} >&#xf29c; &nbsp;&nbsp;&nbsp; fa-question-circle</option>
                                                                <option value="fa fa-blind" {{ $submenu->sub_menu_icon == 'fa fa-blind' ? 'selected' : '' }} >&#xf29d; &nbsp;&nbsp;&nbsp; fa-blind</option>
                                                                <option value="fa fa-audio-description" {{ $submenu->sub_menu_icon == 'fa fa-audio-description' ? 'selected' : '' }} >&#xf29e; &nbsp;&nbsp;&nbsp; fa-audio-description</option>
                                                                <option value="fa fa-volume-control-phone" {{ $submenu->sub_menu_icon == 'fa fa-volume-control-phone' ? 'selected' : '' }} >&#xf2a0; &nbsp;&nbsp;&nbsp; fa-volume-control-phone</option>
                                                                <option value="fa fa-braille" {{ $submenu->sub_menu_icon == 'fa fa-braille' ? 'selected' : '' }} >&#xf2a1; &nbsp;&nbsp;&nbsp; fa-braille</option>
                                                                <option value="fa fa-assistive-listening-systems" {{ $submenu->sub_menu_icon == 'fa fa-assistive-listening-systems' ? 'selected' : '' }} >&#xf2a2; &nbsp;&nbsp;&nbsp; fa-assistive-listening-systems</option>
                                                                <option value="fa fa-american-sign-language-interpreting" {{ $submenu->sub_menu_icon == 'fa fa-american-sign-language-interpreting' ? 'selected' : '' }} >&#xf2a3; &nbsp;&nbsp;&nbsp; fa-american-sign-language-interpreting</option>
                                                                <option value="fa fa-deaf" {{ $submenu->sub_menu_icon == 'fa fa-deaf' ? 'selected' : '' }} >&#xf2a4; &nbsp;&nbsp;&nbsp; fa-deaf</option>
                                                                <option value="fa fa-glide" {{ $submenu->sub_menu_icon == 'fa fa-glide' ? 'selected' : '' }} >&#xf2a5; &nbsp;&nbsp;&nbsp; fa-glide</option>

                                                                <option value="fa fa-glide-g" {{ $submenu->sub_menu_icon == 'fa fa-glide-g' ? 'selected' : '' }} >&#xf2a6; &nbsp;&nbsp;&nbsp; fa-glide-g</option>
                                                                <option value="fa fa-sign-language" {{ $submenu->sub_menu_icon == 'fa fa-sign-language' ? 'selected' : '' }} >&#xf2a7; &nbsp;&nbsp;&nbsp; fa-sign-language</option>
                                                                <option value="fa fa-low-vision" {{ $submenu->sub_menu_icon == 'fa fa-low-vision' ? 'selected' : '' }} >&#xf2a8; &nbsp;&nbsp;&nbsp; fa-low-vision</option>
                                                                <option value="fa fa-viadeo" {{ $submenu->sub_menu_icon == 'fa fa-viadeo' ? 'selected' : '' }} >&#xf2a9; &nbsp;&nbsp;&nbsp; fa-viadeo</option>
                                                                <option value="fa fa-viadeo-square" {{ $submenu->sub_menu_icon == 'fa fa-viadeo-square' ? 'selected' : '' }} >&#xf2aa; &nbsp;&nbsp;&nbsp; fa-viadeo-square</option>
                                                                <option value="fa fa-snapchat" {{ $submenu->sub_menu_icon == 'fa fa-snapchat' ? 'selected' : '' }} >&#xf2ab; &nbsp;&nbsp;&nbsp; fa-snapchat</option>
                                                                <option value="fa fa-snapchat-ghost" {{ $submenu->sub_menu_icon == 'fa fa-snapchat-ghost' ? 'selected' : '' }} >&#xf2ac; &nbsp;&nbsp;&nbsp; fa-snapchat-ghost</option>
                                                                <option value="fa fa-snapchat-square" {{ $submenu->sub_menu_icon == 'fa fa-snapchat-square' ? 'selected' : '' }} >&#xf2ad; &nbsp;&nbsp;&nbsp; fa-snapchat-square</option>
                                                                <option value="fa fa-pied-piper" {{ $submenu->sub_menu_icon == 'fa fa-pied-piper' ? 'selected' : '' }} >&#xf2ae; &nbsp;&nbsp;&nbsp; fa-pied-piper</option>
                                                                <option value="fa fa-first-order" {{ $submenu->sub_menu_icon == 'fa fa-first-order' ? 'selected' : '' }} >&#xf2b0; &nbsp;&nbsp;&nbsp; fa-first-order</option>

                                                                <option value="fa fa-yoast" {{ $submenu->sub_menu_icon == 'fa fa-yoast' ? 'selected' : '' }} >&#xf2b1; &nbsp;&nbsp;&nbsp; fa-yoast</option>
                                                                <option value="fa fa-themeisle" {{ $submenu->sub_menu_icon == 'fa fa-themeisle' ? 'selected' : '' }} >&#xf2b2; &nbsp;&nbsp;&nbsp; fa-themeisle</option>
                                                                <option value="fa fa-google-plus-official" {{ $submenu->sub_menu_icon == 'fa fa-google-plus-official' ? 'selected' : '' }} >&#xf2b3; &nbsp;&nbsp;&nbsp; fa-google-plus-official</option>
                                                                <option value="fa fa-font-awesome" {{ $submenu->sub_menu_icon == 'fa fa-font-awesome' ? 'selected' : '' }} >&#xf2b4; &nbsp;&nbsp;&nbsp; fa-font-awesome</option>
                                                                <option value="fa fa-handshake" {{ $submenu->sub_menu_icon == 'fa fa-handshake' ? 'selected' : '' }} >&#xf2b5; &nbsp;&nbsp;&nbsp; fa-handshake</option>
                                                                <option value="fa fa-envelope-open" {{ $submenu->sub_menu_icon == 'fa fa-envelope-open' ? 'selected' : '' }} >&#xf2b6; &nbsp;&nbsp;&nbsp; fa-envelope-open</option>
                                                                <option value="fa fa-linode" {{ $submenu->sub_menu_icon == 'fa fa-linode' ? 'selected' : '' }} >&#xf2b8; &nbsp;&nbsp;&nbsp; fa-linode</option>
                                                                <option value="fa fa-address-book" {{ $submenu->sub_menu_icon == 'fa fa-address-book' ? 'selected' : '' }} >&#xf2b9; &nbsp;&nbsp;&nbsp; fa-address-book</option>

                                                                <option value="fa fa-address-card" {{ $submenu->sub_menu_icon == 'fa fa-address-card' ? 'selected' : '' }} >&#xf2bb; &nbsp;&nbsp;&nbsp; fa-address-card</option>
                                                                <option value="fa fa-user-circle" {{ $submenu->sub_menu_icon == 'fa fa-user-circle' ? 'selected' : '' }} >&#xf2bd; &nbsp;&nbsp;&nbsp; fa-user-circle</option>
                                                                <option value="fa fa-id-badge" {{ $submenu->sub_menu_icon == 'fa fa-id-badge' ? 'selected' : '' }} >&#xf2c1; &nbsp;&nbsp;&nbsp; fa-id-badge</option>
                                                                <option value="fa fa-id-card" {{ $submenu->sub_menu_icon == 'fa fa-id-card' ? 'selected' : '' }} >&#xf2c2; &nbsp;&nbsp;&nbsp; fa-id-card</option>
                                                                <option value="fa fa-quora" {{ $submenu->sub_menu_icon == 'fa fa-quora' ? 'selected' : '' }} >&#xf2c4; &nbsp;&nbsp;&nbsp; fa-quora</option>
                                                                <option value="fa fa-free-code-camp" {{ $submenu->sub_menu_icon == 'fa fa-free-code-camp' ? 'selected' : '' }} >&#xf2c5; &nbsp;&nbsp;&nbsp; fa-free-code-camp</option>

                                                                <option value="fa fa-telegram" {{ $submenu->sub_menu_icon == 'fa fa-telegram' ? 'selected' : '' }} >&#xf2c6; &nbsp;&nbsp;&nbsp; fa-telegram</option>
                                                                <option value="fa fa-thermometer-full" {{ $submenu->sub_menu_icon == 'fa fa-thermometer-full' ? 'selected' : '' }} >&#xf2c7; &nbsp;&nbsp;&nbsp; fa-thermometer-full</option>
                                                                <option value="fa fa-thermometer-three-quarters" {{ $submenu->sub_menu_icon == 'fa fa-thermometer-three-quarters' ? 'selected' : '' }} >&#xf2c8; &nbsp;&nbsp;&nbsp; fa-thermometer-three-quarters</option>
                                                                <option value="fa fa-thermometer-half" {{ $submenu->sub_menu_icon == 'fa fa-thermometer-half' ? 'selected' : '' }} >&#xf2c9; &nbsp;&nbsp;&nbsp; fa-thermometer-half</option>
                                                                <option value="fa fa-thermometer-quarter" {{ $submenu->sub_menu_icon == 'fa fa-thermometer-quarter' ? 'selected' : '' }} >&#xf2ca; &nbsp;&nbsp;&nbsp; fa-thermometer-quarter</option>
                                                                <option value="fa fa-thermometer-empty" {{ $submenu->sub_menu_icon == 'fa fa-thermometer-empty' ? 'selected' : '' }} >&#xf2cb; &nbsp;&nbsp;&nbsp; fa-thermometer-empty</option>
                                                                <option value="fa fa-shower" {{ $submenu->sub_menu_icon == 'fa fa-shower' ? 'selected' : '' }} >&#xf2cc; &nbsp;&nbsp;&nbsp; fa-shower</option>
                                                                <option value="fa fa-bath" {{ $submenu->sub_menu_icon == 'fa fa-bath' ? 'selected' : '' }} >&#xf2cd; &nbsp;&nbsp;&nbsp; fa-bath</option>
                                                                <option value="fa fa-podcast" {{ $submenu->sub_menu_icon == 'fa fa-podcast' ? 'selected' : '' }} >&#xf2ce; &nbsp;&nbsp;&nbsp; fa-podcast</option>
                                                                <option value="fa fa-window-maximize" {{ $submenu->sub_menu_icon == 'fa fa-window-maximize' ? 'selected' : '' }} >&#xf2d0; &nbsp;&nbsp;&nbsp; fa-window-maximize</option>

                                                                <option value="fa fa-window-minimize" {{ $submenu->sub_menu_icon == 'fa fa-window-minimize' ? 'selected' : '' }} >&#xf2d1; &nbsp;&nbsp;&nbsp; fa-window-minimize</option>
                                                                <option value="fa fa-window-restore" {{ $submenu->sub_menu_icon == 'fa fa-window-restore' ? 'selected' : '' }} >&#xf2d2; &nbsp;&nbsp;&nbsp; fa-window-restore</option>
                                                                <option value="fa fa-window-close" {{ $submenu->sub_menu_icon == 'fa fa-window-close' ? 'selected' : '' }} >&#xf2d3; &nbsp;&nbsp;&nbsp; fa-window-close</option>
                                                                <option value="fa fa-bandcamp" {{ $submenu->sub_menu_icon == 'fa fa-bandcamp' ? 'selected' : '' }} >&#xf2d5; &nbsp;&nbsp;&nbsp; fa-bandcamp</option>
                                                                <option value="fa fa-grav" {{ $submenu->sub_menu_icon == 'fa fa-grav' ? 'selected' : '' }} >&#xf2d6; &nbsp;&nbsp;&nbsp; fa-grav</option>
                                                                <option value="fa fa-etsy" {{ $submenu->sub_menu_icon == 'fa fa-etsy' ? 'selected' : '' }} >&#xf2d7; &nbsp;&nbsp;&nbsp; fa-etsy</option>
                                                                <option value="fa fa-imdb" {{ $submenu->sub_menu_icon == 'fa fa-imdb' ? 'selected' : '' }} >&#xf2d8; &nbsp;&nbsp;&nbsp; fa-imdb</option>
                                                                <option value="fa fa-ravelry" {{ $submenu->sub_menu_icon == 'fa fa-ravelry' ? 'selected' : '' }} >&#xf2d9; &nbsp;&nbsp;&nbsp; fa-ravelry</option>
                                                                <option value="fa fa-eercast" {{ $submenu->sub_menu_icon == 'fa fa-eercast' ? 'selected' : '' }} >&#xf2da; &nbsp;&nbsp;&nbsp; fa-eercast</option>

                                                                <option value="fa fa-microchip" {{ $submenu->sub_menu_icon == 'fa fa-microchip' ? 'selected' : '' }} >&#xf2db; &nbsp;&nbsp;&nbsp; fa-microchip</option>
                                                                <option value="fa fa-snowflake" {{ $submenu->sub_menu_icon == 'fa fa-snowflake' ? 'selected' : '' }} >&#xf2dc; &nbsp;&nbsp;&nbsp; fa-snowflake</option>
                                                                <option value="fa fa-superpowers" {{ $submenu->sub_menu_icon == 'fa fa-superpowers' ? 'selected' : '' }} >&#xf2dd; &nbsp;&nbsp;&nbsp; fa-superpowers</option>
                                                                <option value="fa fa-wpexplorer" {{ $submenu->sub_menu_icon == 'fa fa-wpexplorer' ? 'selected' : '' }} >&#xf2de; &nbsp;&nbsp;&nbsp; fa-wpexplorer</option>
                                                                <option value="fa fa-meetup" {{ $submenu->sub_menu_icon == 'fa fa-meetup' ? 'selected' : '' }} >&#xf2e0; &nbsp;&nbsp;&nbsp; fa-meetup</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-2 ms-3">
                                                            <input type="text" class="form-control fs-14" id="sub_menu_route_{{ $a }}" name="sub_menu_route[{{ $a }}]" placeholder="Submenu Route" value="{{ $submenu->sub_menu_route }}"/>
                                                        </div>

                                                        <div class="col-2 ms-1 mt-1 px-2">
                                                            <div class="form-check-label fs-12 float-start w-85">Publish Submenu</div>
                                                            <div class="mb-0 mh-0"> 
                                                                <div class="form-check form-check-inline fs-12 rdo-align">
                                                                    <input class="form-check-input" id="inlineRadio_{{ $a }}" type="radio" name="submenu_publish[{{ $a }}]" value="1" {{ $submenu->publish_submenu == 1 ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="inlineRadio_{{ $a }}">Yes</label>
                                                                </div>

                                                                <div class="form-check form-check-inline fs-12 rdo-align">
                                                                    <input class="form-check-input" id="inlineRadio_{{ $a }}" type="radio" name="submenu_publish[{{ $a }}]" value="0" {{ $submenu->publish_submenu == 0 ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="inlineRadio_{{ $a }}">No</label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-2 ms-0 mt-1 px-2">
                                                            <div class="form-check-label fs-12 float-start w-75">Only Admin <br/>Access</div>
                                                            <div class="mb-0"> 
                                                            <div class="form-check form-check-inline fs-12 rdo-align">
                                                                    <input class="form-check-input" id="inlineRadio_{{ $a }}" type="radio" name="admin_submenu[{{ $a }}]" value="1" {{ $submenu->only_admin_submenu == 1 ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="inlineRadio_{{ $a }}">Yes</label>
                                                                </div>

                                                                <div class="form-check form-check-inline fs-12 rdo-align">
                                                                    <input class="form-check-input" id="inlineRadio_{{ $a }}" type="radio" name="admin_submenu[{{ $a }}]" value="0" {{ $submenu->only_admin_submenu == 0 ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="inlineRadio_{{ $a }}">No</label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!--div class="col-1 text-center pe-md-5">          
                                                            <button type="button" id='delete_row_{{ $a }}' class="btn btn-danger btn-sm text-white no-radius">
                                                                <span class="nav-icon">
                                                                    <i class="icon-md cil-trash"></i>
                                                                </span>
                                                            </button>
                                                        </div-->

                                                    </li>
                                                </div>
                                                @php
                                                    $a++;
                                                    $z++;
                                                @endphp  
                                            @endforeach                                                
                                            <div class="ui-sortable-handle" id='addr{{ $submenuEditCount }}'></div>
                                        @endif
                                        </ul>

                                        <div class="row">
                                            <div class="text-end">
                                                <div id="loader" class="spinner_loader display-none text-start">
                                                    <span class="spinner float-start col-3"></span>
                                                    <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                                                </div>
                                                <button class="btn btn-dark text-white fs-12 savebtn"  type="submit" name="save" value="save">                                
                                                    <span class="nav-icon">
                                                        <i class="icon-md cil-save"></i>
                                                    </span>Save Submenu(s)
                                                </button>
                                            </div>
                                        </div>
                                        </div><!-- card-body -->
                            </div><!-- card mb-4 -->
                        </div><!-- col-md-12 -->            
                    </div>

                </form>
            </div>
        </div><!-- /.col-->
    </div><!-- /.row-->
</div>
@endsection