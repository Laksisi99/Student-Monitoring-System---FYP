@extends('layouts.app')

@section('title')
    Assessment View
@endsection

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card">
                <div class="card-header flex-wrap d-flex justify-content-between px-3">
                    <div>
                        <h4 class="card-title">{{ $assessment->course_name }}</h4>
                    </div>
                    <ul class="nav nav-tabs dzm-tabs" id="myTab-2" role="tablist">
                        <a href="{{ URL::asset('/share/uploads/sample/sltc_sms_assessment_results_sample_v1.xlsx') }}"
                            download>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#exampleModal">Download Sample</button>
                        </a>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="basic-form">
                        <form class="" action="{{ route('assessments.results.store', ['id' => $assessment->id]) }}"
                            method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row align-items-center">
                                <div class="mb-3">
                                    <label for="formFile" class="form-label">Excel/CSV List Of Students Results For
                                        {{ $assessment->batch_code }}</label>
                                    <input class="form-control" type="file" id="formFile" name="result">
                                    @error('result')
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

                <div class="tab-content" id="myTabContent-2">
                    <div class="tab-pane fade show active" id="withoutSpace" role="tabpanel" aria-labelledby="home-tab-2">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="data_table" class="display table" style="min-width: 845px">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Name</th>
                                            <th>Register Number</th>
                                            <th>Email</th>
                                            <th>Batch</th>
                                            <th>Result</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($assessment_results as $assessment_result)
                                            <tr>
                                                @if ($assessment_result->avatar)
                                                    <td><img class="rounded-circle" width="35"
                                                            src="{{ URL::asset('/assets/images/profile/' . $assessment_result->avatar) }}"
                                                            alt=""></td>
                                                @else
                                                    <td><img class="rounded-circle" width="35"
                                                            src="{{ URL::asset('/assets/images/user.jpg') }}"
                                                            alt="">
                                                    </td>
                                                @endif
                                                <td>{{ $assessment_result->user_name }}</td>
                                                <td>{{ $assessment_result->register_number }}</td>
                                                <td>{{ $assessment_result->user_email }}</td>
                                                <td>{{ $assessment_result->batch_code }}</td>
                                                <td>{{ $assessment_result->result ? : 'N/A' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
