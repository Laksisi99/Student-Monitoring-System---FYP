<link rel="stylesheet" href="{{ URL::asset('/assets/vendor/select2/css/select2.min.css') }}">
<div class="modal fade" id="editOrganization" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myExtraLargeModalLabel">Edit Organization - {{ $organization->organization_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="organization_edit_from">

                    <form id="organization_edit_from">
                        <div class="row">
                            <div class="form-group required2 col-xl-6">
                                <div class="mt-3">
                                    <label class="form-label" for="club_name">Club Name</label>
                                    <input type="text" class="form-control" name="club_name" id="club_name"
                                        placeholder="Enter Club Name" value="{{ $organization->club_name }}">
                                    <span class="invalid-feedback" role="alert"><strong id="club_name_error_msg"></strong></span>
                                </div>
                            </div>

                            <div class="form-group required2 col-xl-6">
                                <div class="mt-3">
                                    <label class="form-label" for="organization_code">Organization Code</label>
                                    <input type="text" class="form-control" name="organization_code" id="organization_code"
                                        placeholder="Enter Organization Code" value="{{ $organization->organization_code }}">
                                    <span class="invalid-feedback" role="alert"><strong id="organization_code_error_msg"></strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group required2 col-xl-6">
                                <div class="mt-3">
                                    <label class="form-label" for="organization_name">Organization Name</label>
                                    <input type="text" class="form-control" name="organization_name" id="organization_name"
                                        placeholder="Enter Organization Name" value="{{ $organization->organization_name }}">
                                    <span class="invalid-feedback" role="alert"><strong id="organization_name_error_msg"></strong></span>
                                </div>
                            </div>

                            <div class="form-group required2 col-xl-6">
                                <div class="mt-3">
                                    <label class="form-label" for="organization_type">Type</label>
                                    <input type="text" class="form-control" name="organization_type" id="organization_type"
                                        placeholder="Enter Type" value="{{ $organization->type }}">
                                    <span class="invalid-feedback" role="alert"><strong id="organization_type_error_msg"></strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label class="form-label" for="non_academic_staff">Non Academic Staff</label>
                                <select class="form-select" id="non_academic_staff" name="non_academic_staff">
                                    @foreach ($staff as $lecture)
                                        <option value="{{ $lecture->id }}"
                                            {{  $organization->staff_id == $lecture->id ? 'selected' : '' }}>
                                            {{ __('translation.' . $lecture->prefix) }}&nbsp;{{ $lecture->initials }}&nbsp;{{ $lecture->first_name }}&nbsp;{{ $lecture->last_name }}</option>
                                    @endforeach
                                </select>
                                <span class="invalid-feedback" role="alert"><strong id="non_academic_staff_error_msg"></strong></span>
                            </div>
                        </div>

                    </form>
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
                url: '{{ route('organization.update', ['id' => $organization->id]) }}',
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
