@extends('layouts.app')

@section('title')
    @lang('translation.error')
@endsection

@section('css')
@endsection

@section('content')
<div class="vh-100" data-typography="poppins" data-theme-version="light" data-layout="vertical" data-nav-headerbg="color_2" data-headerbg="color_3" data-sidebar-style="full" data-sidebarbg="color_2" data-sidebar-position="fixed" data-header-position="fixed" data-container="wide" direction="ltr" data-primary="color_1">
    <div class="authincation h-100" style="background-image: url({{ URL::asset('/assets/images/student-bg.jpg') }}); background-repeat:no-repeat; background-size:cover;">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-lg-6 col-sm-12">
                    <div class="form-input-content  error-page">
						<h1 class="error-text text-primary">403</h1>
						<h4> Forbidden Error!</h4>
						<p>You do not have permission to view this resource.</p>
                        <a class="btn btn-primary" href="{{ route('dashboard') }}">Back to Home</a>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-12">
					<img class="w-100" src="{{ URL::asset('/assets/images/svg/student.svg') }}" alt="">
				</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')

@endsection
