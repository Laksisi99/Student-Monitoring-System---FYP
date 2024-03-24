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
                        <h4 class="card-title">Create Non Academic Projects</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="basic-form">
                        <form id="project_create_form" action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
                            @method('POST')
                            @csrf
                            <div class="col-xl-12">
                                <div class="row">

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="project_name">Project Name</label>
                                        <input type="text" class="form-control" name="project_name" id="project_name"
                                            placeholder="Enter Project Name" value="{{ old('project_name') }}">
                                        @error('project_name')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="project_club">Project Club</label>
                                        <select class="form-control" id="project_club" name="project_club">
                                            @foreach ($clubs as $club)
                                                <option value="{{ $club->id }}"
                                                    {{ old('project_club') == $club->id ? 'selected' : '' }}>{{ $club->club_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('project_club')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="project_chairman">Project Chairman</label>
                                        <select class="form-control" id="project_chairman" name="project_chairman">
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}"
                                                    {{ old('project_chairman') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->first_name }} {{ $user->last_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('project_chairman')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="project_vice_chairman">Project Vice Chairman</label>
                                        <select class="form-control" id="project_vice_chairman" name="project_vice_chairman">
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}"
                                                    {{ old('project_vice_chairman') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->first_name }} {{ $user->last_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('project_vice_chairman')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6 required2">
                                        <label class="form-label" for="project_secretary">Project Secretary</label>
                                        <select class="form-control" id="project_secretary" name="project_secretary">
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}"
                                                    {{ old('project_secretary') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->first_name }} {{ $user->last_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('project_secretary')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3 col-md-6">
                                        <label class="form-label" for="remarks">Remarks</label>
                                        <textarea  class="form-control" name="remarks" id="remarks" rows="1" placeholder="Enter Remarks" >{{ old('remarks') }}</textarea>
                                        @error('remarks')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-12 required2">
                                        <div class="mb-3">
                                            <label for="file" class="form-label">Excel/CSV List Of Students</label>&nbsp;( <a href="{{ URL::asset('/share/uploads/sample/sltc_non_academic_project_members.xlsx') }}" download class="text-primary">Download Sample</a> )
                                            <input class="form-control" type="file" id="file" name="users">
                                            @error('file')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <div class="col-lg-12 ms-auto">
                                            <button type="submit" class="btn btn-primary">Create Project</button>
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
