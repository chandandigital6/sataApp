<!doctype html>
<html lang="en">

<head>
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>1sattaking</title>
{{--        <meta name="csrf-token" content="{{ csrf_token() }}">--}}
        <!--     Fonts and icons     -->
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
        <!-- plugins:css -->
        <link rel="stylesheet" href="{{asset('backpanel/vendors/mdi/css/materialdesignicons.min.css')}}">
        <link rel="stylesheet" href="{{asset('backpanel/vendors/css/vendor.bundle.base.css')}}">
        <!-- endinject -->
        <!-- Plugin css for this page -->
        <link rel="stylesheet" href="{{asset('backpanel/vendors/jvectormap/jquery-jvectormap.css')}}">
        <link rel="stylesheet" href="{{asset('backpanel/vendors/flag-icon-css/css/flag-icon.min.css')}}">
        <!-- End plugin css for this page -->
        <!-- inject:css -->
        <!-- endinject -->
        <!-- Layout styles -->
        <link rel="stylesheet" href="{{asset('backpanel/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('css/admin.css')}}">
        <!-- End layout styles -->
        <link rel="shortcut icon" href="{{asset('backpanel/images/logo.jpg')}}" />
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
        @yield('custom-styles')

    </head>

<body>
<div class="container-scroller ">
    @include('admin.layouts.sidebar')
    <div class="container-fluid page-body-wrapper">
        @include('admin.layouts.topbar')
        <div class="main-panel">
            <div class="content-wrapper p-0" id="app">
                @yield('content')
            </div>
        </div>

    </div>
</div>

<script src="{{asset('js/app.js')}}" ></script>

<script src="{{asset('backpanel/js/off-canvas.js')}}"></script>
<script src="{{asset('backpanel/js/misc.js')}}"></script>
<!-- endinject -->
<!-- End custom js for this page -->
@stack('scripts')


@yield('custom-scripts')

</body>

</html>
