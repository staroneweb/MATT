<!DOCTYPE html><!--
* CoreUI - Free Bootstrap Admin Template
* @version v5.1.1
* @link https://coreui.io/product/free-bootstrap-admin-template/
* Copyright (c) 2024 creativeLabs Łukasz Holeczek
* Licensed under MIT (https://github.com/coreui/coreui-free-bootstrap-admin-template/blob/main/LICENSE)
-->
<html lang="en">
  <head>
    <base href="./">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="description" content="CoreUI - Open Source Bootstrap Admin Template">
    <meta name="author" content="Łukasz Holeczek">
    <meta name="keyword" content="Bootstrap,Admin,Template,Open,Source,jQuery,CSS,HTML,RWD,Dashboard">
    <title>Manual Application Testing Tool </title>
    <link rel="icon" type="image/png" href="{{ asset('assets/favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <!--meta name="msapplication-TileImage" content="{{ asset('assets/favicon/ms-icon-144x144.png') }}"-->
    <meta name="theme-color" content="#ffffff">
    <!-- Vendors styles-->
    <link rel="stylesheet" href="{{ asset('css/simplebar/dist/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendors/simplebar.css') }}">
    <!-- Main styles for this application-->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <!-- icons css -->
    <link href="{{ asset('css/all.css') }}" rel="stylesheet" >
    <!-- We use those styles to show code examples, you should remove them in your application.-->
    <link href="{{ asset('css/examples.css') }}" rel="stylesheet">    
    <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet" />

    <!--link href="{{ asset('css/@coreui/chartjs/dist/css/coreui-chartjs.css') }}" rel="stylesheet"-->
    <link href="{{ asset('css/lato_font.css') }}" rel="stylesheet">
    <link rel="preload" href="{{ asset('fonts/CoreUI-Icons-Free.woff2') }}" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="{{ asset('fonts/CoreUI-Icons-Free.woff') }}" as="font" type="font/woff" crossorigin="anonymous">
    <link href="{{ asset('css/fontawesome.min.css') }}" rel="stylesheet" >
    <link href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet" >
    <link href="{{ asset('css/fontawesomeicons.min.css') }}" rel="stylesheet" >
    <link href="{{ asset('css/dropzone.css') }}" rel="stylesheet" >
    <!--link href="{{ asset('css/summernote.min.css') }}" rel="stylesheet" -->
    <link href="{{ asset('css/summernote-bs5.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/summernote-custom.css') }}" rel="stylesheet">

    <link href="{{ asset('css/jquery-ui.css') }}" rel="stylesheet" >
    <meta name="csrf-token" content="{{ csrf_token() }}">
  </head>
 <body>
<!-- SESSION PROJECT TOAST -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div class="toast hide mb-4 float-end" id="liveToast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header bg-gradiant">
      <div class="docs-placeholder-img rounded me-2" >
        <img src="{{ asset('assets/favicon/favicon.ico') }}" width="20" height="20"/>
      </div>
      <strong class="me-auto text-white">Manual Application Testing Tool</strong>
      <button class="btn-close" type="button" data-coreui-dismiss="toast" aria-label="Close"><i class="fa fa-times text-white fs-12"></i></button>
    </div>
    <!--div class="progress" >
      <div id="toastProgressBar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
    </div-->
    <div class="toast-body"> You can now access and manage all tasks and resources for <span class="text-dark font-600 toast-msg"></span> project.</div>
  </div>
</div>
</div>
<div id="loader-wrapper" style="display: none;">
  <div id="middle_loader" class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'loader1' : 'middle_loader' }}" ></div>
</div>

<div id="loader-overlay" class="gif-loader-overlay" style="display: none;">
  <div class="gif_loader" id="gif_loader">
      <img src="{{ asset('assets/img/gifloader.gif') }}" alt="Loading...">
  </div>
</div>

