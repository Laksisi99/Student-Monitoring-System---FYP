@extends('layouts.app')

@section('title')
    @lang('translation.create_assessments_form')
@endsection

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h4 class="card-title">Create New Assessment</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="basic-form">
                        <form class="" action="{{ route('assessments.store') }}" method="POST">
                            @method('POST')
                            @csrf

                            <div class="col-xl-12">
                                <div class="row">

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="course_name">Course Name</label>
                                        <select class="form-control" id="course_name" name="course_name">
                                            @foreach ($courses as $course)
                                                <option value="{{ $course->id }}"
                                                    {{ old('course_name') == $course->id ? 'selected' : '' }}>{{ $course->name }}&nbsp;({{ $course->code }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('course_name')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="batch_code">Batch</label>
                                        <select class="form-control" id="batch_code" name="batch_code">
                                            @foreach ($batches as $batche)
                                                <option value="{{ $batche->batch_code }}"
                                                    {{ old('batch_code') == $batche->batch_code ? 'selected' : '' }}>{{ $batche->batch_code }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('batch_code')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="assessment_type">Assessment Type</label>
                                        <select class="form-control" name="assessment_type" id="assessment_type" value="{{ old('assessment_type') }}">
                                            @foreach ($assessment_type as $key => $value)
                                                <option value="{{ $key }}"
                                                    {{ old('assessment_type') == $key ? 'selected' : '' }}>{{ $value }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('assessment_type')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="semester">Semester</label>
                                        <input type="number" min="1" max="8" class="form-control" name="semester" id="semester"
                                            placeholder="" value="{{ old('semester') }}" required>
                                        @error('semester')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mb-3 row">
                                        <div class="col-lg-12 ms-auto">
                                            <button type="submit" class="btn btn-primary">Create Assessment</button>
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
