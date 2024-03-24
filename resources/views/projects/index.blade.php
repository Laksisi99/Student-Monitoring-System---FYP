@extends('layouts.app')

@section('title')
    @lang('translation.non_academic_projects')
@endsection

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card" id="accordion-three">
                <div class="card-header flex-wrap d-flex justify-content-between px-3">
                    <div>
                        <h4 class="card-title">List Of @lang('translation.non_academic_projects')</h4>
                    </div>
                    <ul class="nav nav-tabs dzm-tabs" id="myTab-2" role="tablist">
                        <a href="{{ route('projects.create') }}">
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
                                            <th>Project Name</th>
                                            <th>Project Club</th>
                                            <th>Project Chairman</th>
                                            <th>Vice Chairman</th>
                                            <th>Secretary</th>
                                            <th>Remarks</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($projects as $project)
                                            <tr>
                                                <td class="text-center">{{ $project->project_name }}</td>
                                                <td class="text-center">{{ $project->club_name }}</td>
                                                <td class="text-center">{{ $project->chairman_name }}</td>
                                                <td class="text-center">{{ $project->vice_chairman_name }}</td>
                                                <td class="text-center">{{ $project->secretary_name }}</td>
                                                <td class="text-center">{{ $project->remarks ?: 'N/A' }}</td>
                                                <td class="text-center">
                                                    <div class="d-flex">
                                                        <a href="javascript:void(0);"
                                                        class="btn btn-info shadow btn-xs sharp me-1 align-middle data-view" data-url="{{ route('projects.view', ['id'=> $project->id]) }}"><i
                                                            class="fa fa-eye"></i></a>
                                                        <a href="javascript:void(0);"
                                                            class="btn btn-danger shadow btn-xs sharp align-middle data-delete"
                                                            data-url="{{ route('projects.destroy', ['id' => $project->id]) }}"><i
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
    <script src="{{ URL::asset('/assets/js/main/projects.js') }}"></script>
@endsection
