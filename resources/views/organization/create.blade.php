@extends('layouts.app')

@section('title')
    @lang('translation.create_course_form')
@endsection

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h4 class="card-title">Create Organization</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="basic-form">
                        <form class="" action="{{ route('organization.store') }}" method="POST">
                            @method('POST')
                            @csrf

                            <div class="col-xl-12">
                                <div class="row">

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="club_name">Club Name</label>
                                        <input type="text" class="form-control" name="club_name" id="club_name"
                                            placeholder="Enter Club Name" value="{{ old('club_name') }}">
                                        @error('club_name')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="organization_code">Organization Code</label>
                                        <input type="text" class="form-control" name="organization_code" id="organization_code"
                                            placeholder="Enter Organization Code" value="{{ old('organization_code') }}">
                                        @error('organization_code')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="organization_name">Organization Name</label>
                                        <input type="text" class="form-control" name="organization_name"
                                            id="organization_name" placeholder="Enter Organization Name"
                                            value="{{ old('organization_name') }}">
                                        @error('organization_name')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="organization_type">Type</label>
                                        <input type="text" class="form-control" name="organization_type" id="organization_type"
                                            placeholder="Enter Type" value="{{ old('organization_type') }}">
                                        @error('organization_type')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="non_academic_staff">Non Academic Staff</label>
                                        <select class="form-control" id="non_academic_staff" name="non_academic_staff">
                                            @foreach ($staff as $lecture)
                                                <option value="{{ $lecture->id }}"
                                                    {{ old('non_academic_staff') == $lecture->id ? 'selected' : '' }}>
                                                    {{ __('translation.' . $lecture->prefix) }}&nbsp;{{ $lecture->initials }}&nbsp;{{ $lecture->first_name }}&nbsp;{{ $lecture->last_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('non_academic_staff')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mb-3 row">
                                        <div class="col-lg-12 ms-auto">
                                            <button type="submit" class="btn btn-primary">Create Organization</button>
                                        </div>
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
