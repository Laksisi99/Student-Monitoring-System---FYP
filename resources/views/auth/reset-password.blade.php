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
                    <h3 class="mb-2 text-white">Chnage Password</h3>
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
                                    <form method="POST" action="{{ route('reset.password.update') }}">
                                        @csrf
                                        <input type="hidden" name="token" value="{{ $token }}">
                                        <input type="hidden" name="email" value="{{ $email }}"> <!-- Corrected typo in 'email' -->
                                        <div class="text-center mb-4">
                                            <h3 class="text-center mb-2 text-black">Change Your Password</h3>
                                        </div>

                                        <div class="mb-3">
                                            <label for="password" class="form-label mb-2 fs-13 label-color font-w500">New Password</label>
                                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" required>
                                            @error('password')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="password_confirmation" class="form-label mb-2 fs-13 label-color font-w500">Confirm Password</label>
                                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
                                            @error('password_confirmation')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <button class="btn btn-block btn-primary" type="submit">Change Password</button>
                                    </form>
                                </div>
                            </div>
                        </div>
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
