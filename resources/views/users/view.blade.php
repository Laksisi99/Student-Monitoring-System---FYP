@extends('layouts.app')

@section('title')
    @lang('translation.profile')
@endsection

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="profile card card-body px-3 pt-3 pb-0">
                <div class="profile-head">
                    <div class="photo-content">
                        <div class="cover-photo rounded"></div>
                    </div>
                    <div class="profile-info">
                        <div class="profile-photo">
                            @if ($user->avatar)
                                <td><img class="img-fluid rounded-circle"
                                        src="{{ URL::asset('/assets/images/profile/' . $user->avatar) }}" alt="">
                                </td>
                            @else
                                <td><img class="img-fluid rounded-circle" src="{{ URL::asset('/assets/images/user.jpg') }}"
                                        alt=""></td>
                            @endif
                        </div>
                        <div class="profile-details">
                            <div class="profile-name px-3 pt-2">
                                <h4 class="text-primary mb-0">
                                    {{ __('translation.' . $user->prefix) }}&nbsp;{{ $user->initials }}&nbsp;{{ $user->first_name }}&nbsp;{{ $user->last_name }}
                                </h4>
                                <p>
                                    @foreach ($user->roles as $role)
                                        <span>{{ __('translation.' . $role->name) }}</span>
                                    @endforeach
                                    @if ($user->batch_code)
                                        /{{ $user->batch_code }}
                                    @endif
                                </p>
                            </div>
                            <div class="profile-email px-2 pt-2">
                                <h4 class="text-muted mb-0">{{ $user->email }}</h4>
                                <p>Email</p>
                            </div>
                            <div class="profile-email px-2 pt-2">
                                <h4 class="text-muted mb-0">{{ $user->phone_number }}</h4>
                                <p>Mobile</p>
                            </div>
                            <div class="profile-email px-2 pt-2">
                                <h4 class="text-muted mb-0">{{ $user->address }}</h4>
                                <p>Address</p>
                            </div>
                            <div class="ms-auto">
                                @foreach ($user->roles as $role)
                                    @if ($role->name == 'student')
                                        <div class="profile-email px-2 pt-2">
                                            <h4 class="text-muted mb-0 gpa-area">0.0</h4>
                                            <p>GPA</p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

    @if (isset($results))
        <div class="row">
            <div class="col-lg-9">
                <div class="card">
                    @foreach ($semesters as $semester)
                    <div class="card-header flex-wrap d-flex justify-content-between px-3">
                        <div>
                            <h4 class="card-title">Results for Semester {{ $semester }}</h4>
                        </div>
                    </div>
                    <input type="hidden" name="token" value="{{ csrf_token() }}" id="csrf_token">
                    <div class="tab-content" id="myTabContent-2">
                        <div class="tab-pane fade show active" id="withoutSpace" role="tabpanel"
                            aria-labelledby="home-tab-2">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table id="data_table" class="display table" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                <th>Course Code</th>
                                                <th>Course Name</th>
                                                <th>Current Grade</th>
                                                <th>Current Grade Points</th>
                                                <th>Current Prediction</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($final_result[$semester] as $result)
                                                <tr>
                                                    <td>{{ $result->course_code }}</td>
                                                    <td>{{ $result->course_name }}</td>
                                                    <td class="text-center">{{ $result->course_result ?: 'N/A' }}</td>
                                                    <td class="text-center grade-points">
                                                        {{ $result->grade_points }}
                                                    </td>
                                                    <td class="text-center">{{ $result->prediction_label ?: 'N/A' }}</td>
                                                    <td class="text-center">
                                                        <div class="d-flex">
                                                            <a href="javascript:void(0);"
                                                                data-url="{{ route('users.results.view', ['type' => $type, 'id' => $user->id, 'course_id' => $result->course_id]) }}"
                                                                class="btn btn-info shadow btn-xs sharp me-1 align-middle data-show"><i
                                                                    class="fa fa-eye"></i></a>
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

                    @endforeach

                    <p class="px-3 text-primary"><b>PREDICTION FOR THE NEXT SEMESTER : {{ $semester_prediction }}</b></p>

                </div>

            </div>

            <div class="col-lg-3">
                <div class="card">
                    <div class="card-header flex-wrap d-flex justify-content-between px-3">
                        <div>
                            <h4 class="card-title">Degree Prediction</h4>
                        </div>
                    </div>
                    <div class="card-body px-3">
                        @if ($degree_prediction)
                            <p><span>Recommended : </span> {{ __('translation.' . $degree_prediction) }}</p>
                        @endif
                        <table>
                            @foreach ($degreePredictions as $type => $percentage)
                                <tr>
                                    <td>{{ __('translation.' . $type) }}</td>
                                    <td>&nbsp;:&nbsp;</td>
                                    <td>{{ $percentage . '%' }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9">
                <div class="card">
                    <div class="card-header flex-wrap d-flex justify-content-between px-3">
                        <div>
                            <h4 class="card-title">Your Erolled Non Academic Projects</h4>
                        </div>
                    </div>
                    <input type="hidden" name="token" value="{{ csrf_token() }}" id="csrf_token">
                    <div class="tab-content" id="myTabContent-2">
                        <div class="tab-pane fade show active" id="withoutSpace" role="tabpanel"
                            aria-labelledby="home-tab-2">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table id="data_table" class="display table" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                <th>Project Name</th>
                                                <th>Club Name</th>
                                                <th>Organization Name</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($projects as $project)
                                                <tr>
                                                    <td>{{ $project->project_name }}</td>
                                                    <td>{{ $project->club_name }}</td>
                                                    <td>{{ $project->organization_name }}</td>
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
    @else
        @if ($user->hasRole('lecturer'))
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header flex-wrap d-flex justify-content-between px-3">
                            <div>
                                <h4 class="card-title">Courses</h4>
                            </div>
                        </div>
                        <div class="tab-content" id="myTabContent-2">
                            <div class="tab-pane fade show active" id="withoutSpace" role="tabpanel"
                                aria-labelledby="home-tab-2">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table id="data_table" class="display table" style="min-width: 845px">
                                            <thead>
                                                <tr>
                                                    <th>Course Name</th>
                                                    <th>Course Code</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($courses as $course)
                                                    <tr>
                                                        <td>{{ $course->name }}</td>
                                                        <td>{{ $course->code }}</td>
                                                        <td>
                                                            <a href="javascript:void(0);"
                                                                class="btn btn-info shadow btn-xs sharp me-1 align-middle view-course-students"
                                                                data-url="{{ route('user.courses.view', ['type' => $type, 'id' => $course->id]) }}"><i
                                                                    class="fa fa-eye"></i></a>
                                                        </td>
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
            <div id="show_students"></div>
        @endif
    @endif
@endsection

@section('script')
    <script src="{{ URL::asset('/assets/js/main/users.js') }}"></script>
@endsection
