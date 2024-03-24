<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <title> @yield('title') | Student Monitoring System SLTC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Student Monitoring System SLTC" name="description"/>
    <meta content="SLTC" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ URL::asset('/assets/images/favicon.ico')}}">
    <meta property="og:image" content="{{ URL::asset('/assets/images/sltc.jpg')}}"/>
    @include('layouts.app-head-css')
</head>

@section('body')

    <body>
    @show
    <div id="preloader">
        <div class="loader">
            <img class="mb-3" src="{{ URL::asset('/assets/images/logo-blue.png') }}" alt="loading-Logo" width="200">
            <div class="dots">
                <div class="dot mainDot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div>
    </div>

    <!-- Begin page -->
    <div id="main-wrapper">
        @include('layouts.topbar')
        @include('layouts.sidebar')

        <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
        <div id="show"></div>
        <!-- End Page-content -->
        @include('layouts.footer')
    </div>

    @include('layouts.app-vendor-scripts')

</body>
</html>
