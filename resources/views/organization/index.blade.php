@extends('layouts.app')

@section('title')
    @lang('translation.club_and_organization')
@endsection

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card" id="accordion-three">
                <div class="card-header flex-wrap d-flex justify-content-between px-3">
                    <div>
                        <h4 class="card-title">List Of @lang('translation.club_and_organization')</h4>
                    </div>
                    <ul class="nav nav-tabs dzm-tabs" id="myTab-2" role="tablist">
                        <a href="{{ route('organization.create') }}">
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
                                            <th>Club Name</th>
                                            <th>Organization Code</th>
                                            <th>Organization Name</th>
                                            <th>Type</th>
                                            <th>Non Academic Staff</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($organizations as $organization)
                                            <tr>
                                                <td>{{ $organization->club_name }}</td>
                                                <td>{{ $organization->organization_name }}</td>
                                                <td>{{ $organization->organization_code }}</td>
                                                <td>{{ $organization->type }}</td>
                                                <td>{{ $organization->staff_name }}</td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="javascript:void(0);"
                                                        class="btn btn-info shadow btn-xs sharp me-1 align-middle data-view" data-url="{{ route('organization.view', ['id'=> $organization->id]) }}"><i
                                                            class="fa fa-eye"></i></a>
                                                        <a href="javascript:void(0);"
                                                            class="btn btn-primary shadow btn-xs sharp me-1 align-middle data-edit"
                                                            data-url="{{ route('organization.edit', ['id' => $organization->id]) }}"><i
                                                                class="fas fa-pencil-alt"></i></a>
                                                        <a href="javascript:void(0);"
                                                            class="btn btn-danger shadow btn-xs sharp align-middle data-delete"
                                                            data-url="{{ route('organization.destroy', ['id' => $organization->id]) }}"><i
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
                    <div id="showProjectDetails"></div>
                </div>
                <!-- /tab-content -->
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ URL::asset('/assets/js/main/organization.js') }}"></script>
@endsection
