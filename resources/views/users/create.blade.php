@extends('layouts.app')

@section('title')
    Add @lang('translation.'. $type) From
@endsection

@section('css')
@endsection

@section('content')

<div class="row">
    <div class="col-xl-12 col-lg-12">
        <div class="card">
            <div class="card-header flex-wrap d-flex justify-content-between px-3">
                <div>
                    <h4 class="card-title">Upload @lang('translation.'. $type)</h4>
                </div>
                <ul class="nav nav-tabs dzm-tabs" id="myTab-2" role="tablist">
                    <a href="{{ URL::asset('/share/uploads/sample/sltc_sms_users_sample_v1.xlsx') }}" download>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Download Sample</button>
                    </a>
                </ul>
            </div>
            <div class="card-body">
                <div class="basic-form">
                    <form class="" action="{{ route('users.store', ['type' => $type]) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row align-items-center">
                            <div class="mb-3">
                                <label for="formFile" class="form-label">Excel/CSV List Of @lang('translation.'. $type)</label>
                                <input class="form-control" type="file" id="formFile" name="users">
                                @error('users')
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary mb-2">Submit</button>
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
