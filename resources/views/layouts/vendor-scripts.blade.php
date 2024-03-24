    <script src="{{ URL::asset('/assets/vendor/global/global.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/custom.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/dlabnav-init.js') }}"></script>
    <script src="{{ URL::asset('/assets/vendor/toastr/js/toastr.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/plugins-init/toastr-init.js') }}"></script>
    @yield('script')
    @yield('script-bottom')
    @include('../layouts/toastr');
