<link rel="stylesheet" href="{{ URL::asset('/assets/vendor/select2/css/select2.min.css') }}">
<div class="modal fade" id="courses" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myExtraLargeModalLabel">Edit Courses : </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="user_edit_from">

                    <div class="row">
                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label class="form-label" for="courses_name">Course Name</label>
                                <input type="text" class="form-control" name="courses_name" id="courses_name"
                                    placeholder="Enter Course Name" value="{{ $course->name }}">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="courses_name_error_mg"></strong></span>
                            </div>
                        </div>

                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label class="form-label" for="courses_code">Course Code</label>
                                <input type="text" class="form-control" name="courses_code" id="courses_code"
                                    placeholder="Enter Course Code" value="{{ $course->code }}">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="courses_code_error_mg"></strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label class="form-label" for="number_of_assessment">Number Of Assessment</label>
                                <input type="number" class="form-control" name="number_of_assessment"
                                    id="number_of_assessment" placeholder="Number Of Assessment" value="{{ $course->number_of_assessment }}">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="number_of_assessment_error_mg"></strong></span>
                            </div>
                        </div>

                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label class="form-label" for="course_credit">Course Credit</label>
                                <input type="number" class="form-control" name="course_credit" id="course_credit"
                                    placeholder="Course Credit" value="{{ $course->credit }}">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="course_credit_error_mg"></strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label class="form-label" for="course_type">Course Type</label>
                                <select class="form-control" name="course_type" id="course_type" value="{{ old('course_type') }}">
                                    @foreach ($course_types as $key => $value)
                                        <option value="{{ $key }}"
                                            {{ $course->types == $key ? 'selected' : '' }}>{{ $value }}
                                        </option>
                                    @endforeach
                                </select>

                                <span class="invalid-feedback" role="alert"><strong
                                        id="course_type_error_mg"></strong></span>
                            </div>
                        </div>


                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label class="form-label" for="course_type">Syllabus</label>
                                <select class="form-control" name="syllabus" id="syllabus" value="{{ old('syllabus') }}">
                                    @foreach ($syllabus as $key => $value)
                                        <option value="{{ $key }}"
                                            {{ $course->syllabus == $key ? 'selected' : '' }}>{{ $value }}
                                        </option>
                                    @endforeach
                                </select>

                                <span class="invalid-feedback" role="alert"><strong
                                        id="syllabus_error_mg"></strong></span>
                            </div>
                        </div>

                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label class="form-label" for="course_owner">Course Owner</label>
                                <select class="form-select" id="course_owner" name="course_owner">
                                    @foreach ($lectures as $lecture)
                                        <option value="{{ $lecture->id }}"
                                            {{ $course->owner_id == $lecture->id ? 'selected' : '' }}>
                                            {{ __('translation.' . $lecture->prefix) }}&nbsp;{{ $lecture->initials }}&nbsp;{{ $lecture->first_name }}&nbsp;{{ $lecture->last_name }}</option>
                                    @endforeach
                                </select>
                                <span class="invalid-feedback" role="alert"><strong
                                        id="mobile_number_error_mg"></strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label class="form-label" for="course_assistant">Course Assistant</label>
                                <select class="form-select" id="course_assistant" name="course_assistant">
                                    @foreach ($academic_staff as $lecture)
                                        <option value="{{ $lecture->id }}"
                                            {{  $course->assistant_id == $lecture->id ? 'selected' : '' }}>
                                            {{ __('translation.' . $lecture->prefix) }}&nbsp;{{ $lecture->initials }}&nbsp;{{ $lecture->first_name }}&nbsp;{{ $lecture->last_name }}</option>
                                    @endforeach
                                </select>
                                <span class="invalid-feedback" role="alert"><strong
                                        id="identity_no_error_mg"></strong></span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="spinner-border text-danger m-1" id="loading" role="status"
                    style="visibility: hidden;">
                    <span class="sr-only">Loading...</span>
                </div>
                <button type="button" class="btn btn-outline-danger waves-effect waves-light"
                    data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success waves-effect waves-light submit-button">Save
                    changes</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var submitBtn = $('.submit-button').on('click', function() {

            submitBtn.prop('disabled', true);
            var formData = $('form').serialize();
            var loader = $('#loading');
            loader.css('visibility', 'visible');
            $('.form-select').removeClass('is-invalid');
            $('.form-control').removeClass('is-invalid');
            $.ajax({
                type: 'PUT',
                url: '{{ route('courses.update', ['id' => $course->id]) }}',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                success: function(response) {
                    loader.css('visibility', 'hidden');
                    submitBtn.prop('disabled', false);
                    if (response.success == false) {
                        // Handle
                        toastr.error("Form errors encountered. Please review.");
                        $.each(response.errorMessages, function(fieldName, errorMessages) {
                            $('#' + fieldName).addClass('is-invalid');
                            $('#' + fieldName + '_error_mg').text(errorMessages);
                        });
                    } else {
                        // Success
                        $('#edituser').modal('hide');
                        //toastr.success(response.message);
                        window.location.reload();
                        //var dataTable = $('#datatable').DataTable();
                        //dataTable.ajax.reload();
                    }
                },
                error: function(xhr, status, error) {
                    // Handle
                    loader.css('visibility', 'hidden');
                    submitBtn.prop('disabled', false);
                    window.location.reload();
                }
            });
        });
    });
</script>
<script src="{{ URL::asset('/assets/vendor/select2/js/select2.full.min.js') }}"></script>
<script src="{{ URL::asset('/assets/js/plugins-init/select2-init.js') }}"></script>
