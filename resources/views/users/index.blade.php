@extends('layouts.app')

@section('title')
    @lang('translation.' . $type)
@endsection

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card" id="accordion-three">
                <div class="card-header flex-wrap d-flex justify-content-between px-3">
                    <div>
                        <h4 class="card-title">List Of @lang('translation.' . $type)</h4>
                    </div>
                    <ul class="nav nav-tabs dzm-tabs" id="myTab-2" role="tablist">
                        <a href="{{ route('users.create', ['type' => $type]) }}">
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
                                <table id="users_table" class="display table" style="min-width: 845px">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Name</th>
                                            <th>Register Number</th>
                                            <th>NIC</th>
                                            <th>Batch</th>
                                            <th>Mobile</th>
                                            <th>Email</th>
                                            <th>Address</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            <tr>
                                                @if ($user->avatar)
                                                    <td><img class="rounded-circle" width="35"
                                                            src="{{ URL::asset('/assets/images/profile/' . $user->avatar) }}"
                                                            alt=""></td>
                                                @else
                                                    <td><img class="rounded-circle" width="35"
                                                            src="{{ URL::asset('/assets/images/user.jpg') }}"
                                                            alt=""></td>
                                                @endif
                                                <td>{{ __('translation.' . $user->prefix) }}&nbsp;{{ $user->initials }}&nbsp;{{ $user->first_name }}&nbsp;{{ $user->last_name }}
                                                </td>
                                                <td>{{ $user->register_number ?: 'N/A' }}</td>
                                                <td>{{ $user->nic }}</td>
                                                <td>{{ $user->batch_code ?: 'N/A' }}</td>
                                                <td><a
                                                        href="javascript:void(0);"><strong>{{ $user->phone_number }}</strong></a>
                                                </td>
                                                <td><a href="javascript:void(0);"><strong>{{ $user->email }}</strong></a>
                                                </td>
                                                <td>{{ $user->address }}</td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="{{ route('users.view', ['type' => $type, 'id' => $user->id]) }}"
                                                            class="btn btn-info shadow btn-xs sharp me-1 align-middle"><i
                                                                class="fa fa-eye"></i></a>
                                                        <a href="javascript:void(0);"
                                                            class="btn btn-primary shadow btn-xs sharp me-1 align-middle data-edit" data-url="{{ route('users.edit', ['type' => $type, 'id' => $user->id]) }}"><i
                                                                class="fas fa-pencil-alt"></i></a>
                                                        <a href="javascript:void(0);"
                                                            class="btn btn-danger shadow btn-xs sharp align-middle data-delete" data-url="{{ route('users.destroy', ['type' => $type, 'id' => $user->id]) }}"><i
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
    <script src="{{ URL::asset('/assets/js/main/users.js') }}"></script>
@endsection
