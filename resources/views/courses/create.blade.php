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
                        <h4 class="card-title">Create New Courses</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="basic-form">
                        <form class="" action="{{ route('courses.store') }}" method="POST">
                            @method('POST')
                            @csrf

                            <div class="col-xl-12">
                                <div class="row">

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="courses_name">Course Name</label>
                                        <input type="text" class="form-control" name="courses_name" id="courses_name"
                                            placeholder="Enter Course Name" value="{{ old('courses_name') }}">
                                        @error('courses_name')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="courses_code">Course Code</label>
                                        <input type="text" class="form-control" name="courses_code" id="courses_code"
                                            placeholder="Enter Course Code" value="{{ old('courses_code') }}">
                                        @error('courses_code')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="number_of_assessment">Number Of Assessment</label>
                                        <input type="number" class="form-control" name="number_of_assessment"
                                            id="number_of_assessment" placeholder="Number Of Assessment" value="{{ old('number_of_assessment') }}">
                                        @error('number_of_assessment')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="course_credit">Course Credit</label>
                                        <input type="number" class="form-control" name="course_credit" id="course_credit"
                                            placeholder="Course Credit" value="{{ old('course_credit') }}">
                                        @error('course_credit')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="course_type">Course Type</label>
                                        <select class="form-control" name="course_type" id="course_type" value="{{ old('course_type') }}">
                                            @foreach ($course_types as $key => $value)
                                                <option value="{{ $key }}"
                                                    {{ old('course_type') == $key ? 'selected' : '' }}>{{ $value }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('course_type')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="course_type">Syllabus</label>
                                        <select class="form-control" name="syllabus" id="syllabus" value="{{ old('syllabus') }}">
                                            @foreach ($syllabus as $key => $value)
                                                <option value="{{ $key }}"
                                                    {{ old('syllabus') == $key ? 'selected' : '' }}>{{ $value }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('syllabus')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="course_owner">Course Owner</label>
                                        <select class="form-control" id="course_owner" name="course_owner">
                                            @foreach ($lectures as $lecture)
                                                <option value="{{ $lecture->id }}"
                                                    {{ old('course_owner') == $lecture->id ? 'selected' : '' }}>
                                                    {{ __('translation.' . $lecture->prefix) }}&nbsp;{{ $lecture->initials }}&nbsp;{{ $lecture->first_name }}&nbsp;{{ $lecture->last_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('course_owner')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="course_assistant">Course Assistant</label>
                                        <select class="form-control" id="course_assistant" name="course_assistant">
                                            @foreach ($academic_staff as $lecture)
                                                <option value="{{ $lecture->id }}"
                                                    {{ old('course_assistant') == $lecture->id ? 'selected' : '' }}>
                                                    {{ __('translation.' . $lecture->prefix) }}&nbsp;{{ $lecture->initials }}&nbsp;{{ $lecture->first_name }}&nbsp;{{ $lecture->last_name }}</option>
                                            @endforeach
                                        </select>

                                        @error('course_assistant')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mb-3 row">
                                        <div class="col-lg-12 ms-auto">
                                            <button type="submit" class="btn btn-primary">Create Course</button>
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
