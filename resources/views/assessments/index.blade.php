@extends('layouts.app')

@section('title')
    @lang('translation.assessments')
@endsection

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card" id="accordion-three">
                <div class="card-header flex-wrap d-flex justify-content-between px-3">
                    <div>
                        <h4 class="card-title">List Of @lang('translation.assessments')</h4>
                    </div>
                    <ul class="nav nav-tabs dzm-tabs" id="myTab-2" role="tablist">
                        <a href="{{ route('assessments.create') }}">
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
                                            <th>Assessments Type</th>
                                            <th>Semester</th>
                                            <th>Batch</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($assessments as $assessment)
                                            <tr>
                                                <td>{{ $assessment->course_name }}</td>
                                                <td>{{ $assessment->course_code }}</td>
                                                <td>{{ __('translation.' . $assessment->assessment_type) }}</td>
                                                <td>Semester {{ $assessment->semester }}</td>
                                                <td>{{ $assessment->batch_code }}</td>
                                                <td>
                                                    @if($assessment->status == 'pending')
                                                    <span class="badge badge-pill badge-warning"> {{ __('translation.' . $assessment->status) }}</span>
                                                    @elseif($assessment->status == 'finalized')
                                                    <span class="badge badge-pill badge-info"> {{ __('translation.' . $assessment->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="{{ route('assessments.view', ['id' => $assessment->id]) }}"
                                                            class="btn btn-info shadow btn-xs sharp me-1 align-middle"><i
                                                                class="fa fa-eye"></i></a>

                                                        <a href="javascript:void(0);"
                                                            class="btn btn-danger shadow btn-xs sharp align-middle data-delete"
                                                            data-url="{{ route('assessments.destroy', ['id' => $assessment->id]) }}"><i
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
    <script src="{{ URL::asset('/assets/js/main/assessments.js') }}"></script>
@endsection
