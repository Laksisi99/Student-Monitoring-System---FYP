@extends('layouts.guest')

@section('css')
@endsection

@section('title')
    @lang('translation.login')
@endsection

@section('content')

    <body class="body  h-100">
        <div class="authincation d-flex flex-column flex-lg-row flex-column-fluid">
            <div class="login-aside text-center  d-flex flex-column flex-row-auto">
                <div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
                    <div class="text-center mb-lg-4 mb-2 pt-5 logo">
                        <img src="{{ URL::asset('/assets/images/logo-white.png') }}" alt="">
                    </div>
                    <h3 class="mb-2 text-white">Welcome back!</h3>
                    <p class="mb-4">SLTC Research University is a Private<br>University in Sri Lanka.</p>
                </div>
                <div class="aside-image position-relative"
                    style="background-image:url({{ URL::asset('/assets/images/background/graduate-pic-1.png') }});">

                </div>
            </div>
            <div
                class="container flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
                <div class="d-flex justify-content-center h-100 align-items-center">
                    <div class="authincation-content style-2">
                        <div class="row no-gutters">
                            <div class="col-xl-12 tab-content">
                                <div id="sign-up" class="auth-form tab-pane fade show active  form-validation">
                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf
                                        <div class="text-center mb-4">
                                            <h3 class="text-center mb-2 text-black">Sign In</h3>
                                            {{-- <span>Your Social Campaigns</span> --}}
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label mb-2 fs-13 label-color font-w500">Email
                                                Address</label>
                                            <input type="email" class="form-control" id="email" name="email"
                                                value="{{ old('email') }}" placeholder="Enter Email Address">
                                            @error('email')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="password"
                                                class="form-label mb-2 fs-13 label-color font-w500">Password</label>
                                            <input type="password" class="form-control" id="password" name="password"
                                                placeholder="Enter Password">
                                            @error('password')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <input id="remember_me" type="checkbox"
                                                class="align-middle rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                                                name="remember">
                                            <span
                                                class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                                        </div>

                                        <button class="btn btn-block btn-primary" type="submit">Sign In</button>
                                    </form>
                                    <div class="new-account mt-3 text-center">
                                        <a href="javascript:void(0);" class="text-primary mb-4" id="forgotPass">Forgot Password
                                            ?</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Forgot Password Modal -->
        <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="forgotPasswordModalLabel">Reset Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('reset.password') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="emailAddress">Email Address</label>
                                <input type="email" class="form-control" id="emailAddress" name="email" placeholder="Enter Your Email Address" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('script')

    <script>
        $(document).ready(function() {
            $('#forgotPass').click(function() {
                $('#forgotPasswordModal').modal('show');
            });
        });
    </script>
    @endsection
