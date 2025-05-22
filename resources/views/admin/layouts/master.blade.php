<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Default Title')</title>    
</head>
@include('admin.layouts.header')
@include('admin.layouts.sidebar')    
@yield('content') 
@include('admin.layouts.footer')
</body>
</html>

