@extends('layouts.app')

@section('title')
    @lang('translation.change_password')
@endsection

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h4 class="card-title">@if($user->is_initial_login) Please Your Temporary Password @else Change Your Password @endif</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="basic-form">
                        <form class="" action="{{ route('change.password.update') }}" method="POST">
                            @method('PUT')
                            @csrf
                            <div class="col-xl-6">
                                <div class="mb-3 row">
                                    <label class="col-lg-4 col-form-label" for="current_password">Current Password
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="password" class="form-control" name="current_password"
                                            id="current_password" placeholder="Choose a safe one..">
                                        @error('current_password')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-lg-4 col-form-label" for="password">New Password
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="password" name="password" class="form-control" id="password"
                                            placeholder="Choose a safe one..">
                                        @error('password')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-lg-4 col-form-label" for="confirm_password">Confirm Password
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="password" class="form-control" name="confirm_password"
                                            id="confirm_password" placeholder="Choose a safe one..">
                                        @error('confirm_password')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-lg-8 ms-auto">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
