    <script src="{{ URL::asset('/assets/vendor/global/global.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/vendor/jquery-nice-select/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/vendor/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/plugins-init/select2-init.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/plugins-init/sweetalert.init.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/custom.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/dlabnav-init.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/demo.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/styleSwitcher.js') }}"></script>
    <script src="{{ URL::asset('/assets/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/plugins-init/datatables.init.js') }}"></script>
    <script src="{{ URL::asset('/assets/vendor/toastr/js/toastr.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/plugins-init/toastr-init.js') }}"></script>
    @yield('script')
    @yield('script-bottom')
    @include('../layouts/toastr');
