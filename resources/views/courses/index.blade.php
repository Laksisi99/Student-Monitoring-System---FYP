@extends('layouts.app')

@section('title')
    @lang('translation.courses')
@endsection

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card" id="accordion-three">
                <div class="card-header flex-wrap d-flex justify-content-between px-3">
                    <div>
                        <h4 class="card-title">List Of @lang('translation.courses')</h4>
                    </div>
                    <ul class="nav nav-tabs dzm-tabs" id="myTab-2" role="tablist">
                        <a href="{{ route('courses.create') }}">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#exampleModal">+ ADD</button>
                        </a>
                    </ul>
                </div>

                <!-- /tab-content -->
                <input type="hidden" name="token" value="{{ csrf_token() }}" id="csrf_token">
                <div class="tab-content" id="myTabContent-2">
                    <div class="tab-pane fade show active" id="withoutSpace" role="tabpanel" aria-labelledby="home-tab-2">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="data_table" class="display table" style="min-width: 845px">
                                    <thead>
                                        <tr>
                                            <th>Course Name</th>
                                            <th>Course Code</th>
                                            <th>Course Credits</th>
                                            <th>Number Of Assessment</th>
                                            <th>Course Type</th>
                                            <th>Syllabus</th>
                                            <th>Course Owner</th>
                                            <th>Course Assistant</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($courses as $course)
                                            <tr>
                                                <td>{{ $course->name }}</td>
                                                <td>{{ $course->code }}</td>
                                                <td>{{ $course->credit }}</td>
                                                <td>{{ $course->number_of_assessment }}</td>
                                                <td>{{ __('translation.' . $course->type) }}</td>
                                                <td>{{ __('translation.' . $course->syllabus) }}</td>
                                                <td>{{ $course->owner_name }}</td>
                                                <td>{{ $course->assistant_name }}</td>
                                                <td>
                                                    <div class="d-flex">
                                                        {{-- <a href="{{ route('courses.view', ['id'=> $course->id]) }}"
                                                        class="btn btn-info shadow btn-xs sharp me-1 align-middle"><i
                                                            class="fa fa-eye"></i></a> --}}
                                                        <a href="javascript:void(0);"
                                                            class="btn btn-primary shadow btn-xs sharp me-1 align-middle data-edit"
                                                            data-url="{{ route('courses.edit', ['id' => $course->id]) }}"><i
                                                                class="fas fa-pencil-alt"></i></a>
                                                        <a href="javascript:void(0);"
                                                            class="btn btn-danger shadow btn-xs sharp align-middle data-delete"
                                                            data-url="{{ route('courses.destroy', ['id' => $course->id]) }}"><i
                                                                class="fa fa-trash"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /tab-content -->
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('/assets/js/main/courses.js') }}"></script>
@endsection
