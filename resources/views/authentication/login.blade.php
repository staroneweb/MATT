<!DOCTYPE html>
<!--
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
    <link rel="apple-touch-icon" sizes="57x57" href="assets/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="assets/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="assets/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="assets/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="assets/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="assets/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="assets/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="assets/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="assets/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
    <!--link rel="manifest" href="assets/favicon/manifest.json"-->
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="assets/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <!-- Vendors styles-->
    <link rel="stylesheet" href="{{ asset('css/simplebar/dist/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendors/simplebar.css') }}">
    <!-- Main styles for this application-->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('css/lato_font.css') }}" rel="stylesheet">
    <!-- icons css -->
    <link rel="stylesheet" href="{{ asset('css/all.css') }}">
    <!-- We use those styles to show code examples, you should remove them in your application.-->
    <link href="{{ asset('css/examples.css') }}" rel="stylesheet">
    <script src="{{ asset('js/config.js') }}"></script>
    <script src="{{ asset('js/color-modes.js') }}"></script>
  </head>
  <style>
    .login_bg{
      background-image: url('../images/backgrounds/bg-1.jpg');
      background-repeat: no-repeat;
      background-position: center;
      background-size: cover;
    }
  </style>
  <body>
    <!--div class="bg-body-tertiary min-vh-100 d-flex flex-row align-items-center login_bg"-->
    <div class="bg-body-tertiary min-vh-100 d-flex flex-row align-items-center bg-gradiant">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="card-group d-block d-md-flex row">
              <div class="card col-md-7 p-4 mb-0">
                <div class="card-body">
                  <h1 class="teal-green">Login</h1>
                  <p class="text-body-secondary text-dark">Sign In to your account</p>

                  @if(Session::has('fail'))
                    <div class="toast align-items-center text-white bg-gradiant border-0 fade show mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                      <div class="d-flex">
                        <div class="toast-body">{{ Session::get('fail') }}</div>
                        <button class="btn-close btn-close-white me-2 m-auto" type="button" data-coreui-dismiss="toast" aria-label="Close"></button>
                      </div>
                    </div>
                  @endif

                  <form method="POST" action="{{ route('admin.authenticate') }}" id="LoginForm" >
                  @csrf 
                    <div class="mb-3 emailDiv">
                      <div class="input-group">                      
                        <span class="input-group-text bg-teal-green">
                          <i class="cil-envelope-closed icon icon-sm text-white"></i>
                        </span>
                        <input class="form-control input-border login-input-radius" type="email" placeholder="Email" name="email">
                      </div>                    
                      <div class="text-danger fs-12 font-500" id="EmailError">@error('email'){{$message}}@enderror</div>
                    </div>

                    <div class="mb-5 pwdDiv">
                      <div class="input-group">
                        <span class="input-group-text bg-teal-green">
                          <i class="cil-lock-locked icon icon-sm text-white"></i>
                        </span>
                        <input class="form-control input-border login-input-radius" type="password" placeholder="Password" name="password">
                      </div>                    
                      <div class="text-danger fs-12 font-500" id="PasswordError">@error('password'){{$message}}@enderror</div>
                    </div>
                    
                    <div class="row">
                      <!--div class="col-6">
                        <button class="btn btn-primary px-4 bg-teal-green" type="submit">Login</button>
                      </div>
                      <div class="col-6 text-end">
                        <button class="btn btn-link px-0 fs-14" type="button">Forgot password?</button>
                      </div-->
                      <div id="loader" class="spinner_loader display-none">
                        <div class="spinner float-start col-3"></div>
                        <p class="col-9 ms-2 float-start">Authenticating...</p>
                      </div>
                      <div class="col-7">
                        <button class="btn btn-primary px-4 bg-teal-green" type="submit">Login</button>                        
                      </div>
                      <div class="col-5 text-end">
                        <a href="{{ route('forgotPassword') }}" class="btn btn-link px-0 fs-14" target="_blank">Forgot password?</a>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <!--div class="card col-md-5 text-white bg-primary py-5"-->
              <div class="card col-md-5 px-0 d-flex justify-content-center align-items-center text-white bg-teal-green">
                <div class="card-body text-center centerimg">
                  <div>
                    <img src="{{ asset('images/vectors/vectors_png/vector-13.png') }}" class="custom-img" />
                    <p class="text-justify">Manual Application Testing Tool comprises modules for test case management, defect logging, execution tracking, and reporting.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- CoreUI and necessary plugins-->
    <script src="{{ asset('js/@coreui/coreui/dist/js/coreui.bundle.min.js') }}"></script>
    <script src="{{ asset('js/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script>
      /*const header = document.querySelector('header.header');      
      document.addEventListener('scroll', () => { alert("load");
        if (header) {
          header.classList.toggle('shadow-sm', document.documentElement.scrollTop > 0);
        }
      });*/

    // LOGIN AUTHENTICATION //
    $('#LoginForm').on('submit', function(event) { 
        event.preventDefault(); // Prevent the default form submission
        let form = $(this);
        let actionUrl = form.attr('action');
        let method = form.attr('method');
        let formData = form.serialize();

        // new //
        $(".spinner_loader").removeClass('display-none').addClass('display-flex');
        $('.bg-teal-green').attr('disabled', 'disabled');
        $(".pwdDiv").removeClass('mb-5').addClass('mb-4');
        // new ends //

        $.ajax({
            url: actionUrl,
            method: method,
            data: formData,
            success: function(response) {
              //window.location.href = '/admin/dashboard'; // Redirect on success
              if (response.success) {                
                if (response.role_name === 'Administrator' || response.role_name === 'administrator' || response.role_name === 'Admin' || response.role_name === 'admin') {
                  $(".spinner_loader").removeClass('display-flex').addClass('display-none');
                  $(".pwdDiv").removeClass('mb-4').addClass('mb-5');
                  window.location.href = '/dashboard'; // Redirect to admin dashboard
                } else {
                  $(".spinner_loader").removeClass('display-flex').addClass('display-none');
                  $(".pwdDiv").removeClass('mb-4').addClass('mb-5');
                  window.location.href = '/home'; // Redirect to home
                }                
              }              
            },
            error: function(response) {
              let errors = response.responseJSON.errors;
              //console.log("Error :: "+errors);
              if (errors.email) {
                $('#EmailError').text(errors.email);
                $(".emailDiv").removeClass('mb-3').addClass('mb-1');
                $('.bg-teal-green').removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
                $(".pwdDiv").removeClass('mb-4').addClass('mb-5');
                //$(".emailDiv").addClass('mb-1');
              }else{
                $('#EmailError').text('');
                $('#EmailError').html('');
                $(".emailDiv").removeClass('mb-1').addClass('mb-3');
                //$(".emailDiv").addClass('mb-3');
              }
              if (errors.password) {
                $('#PasswordError').text(errors.password);
                $(".pwdDiv").removeClass('mb-5').addClass('mb-4');
                $('.bg-teal-green').removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
                $(".pwdDiv").removeClass('mb-4').addClass('mb-5');
                //$(".pwdDiv").addClass('mb-4');
              }else{
                $('#PasswordError').text(''); 
                $('#PasswordError').html(''); 
                $(".pwdDiv").removeClass('mb-4').addClass('mb-5')
                //$(".pwdDiv").addClass('mb-5');
              }
            }
            
        });
    });     
    </script>
  </body>
</html>