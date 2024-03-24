<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <title> @yield('title') | Student Monitoring System SLTC</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta content="Student Monitoring System SLTC" name="description"/>
        <meta content="SLTC" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ URL::asset('/assets/images/favicon.ico')}}">
        <meta property="og:image" content="https://sltc.ac.lk/wp-content/uploads/elementor/thumbs/logo-1-qhtr1m2xx7hk0xjdkg6ygpx60fonl3gxzbt8opqwhs.png"/>
        @include('layouts.head-css')
  </head>

    @yield('body')

    @yield('content')

    @include('layouts.vendor-scripts')
    </body>
</html>

