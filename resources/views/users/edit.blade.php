<div class="modal fade" id="edituser" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myExtraLargeModalLabel">Edit @lang('translation.' . $type)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="user_edit_from">
                    <div class="row">
                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                            <label for="prefix" class="form-label">Prefix</label>
                            <select class="form-select form-modal-select2" name="prefix" id="prefix">
                                <option value="">Select</option>
                                @foreach ($prefix as $key => $value)
                                    <option value="{{ $key }}" {{ $user->prefix == $key ? 'selected' : '' }}>
                                        {{ $value }}</option>
                                @endforeach
                            </select>
                            <span class="invalid-feedback" role="alert"><strong id="prefix_error_mg"></strong></span>
                            </div>
                        </div>

                        <div class="form-group required2 col-xl-6">

                            <div class="mt-3">
                                <label for="initials" class="form-label">Initials</label>
                                <input name="initials" type="text"
                                    class="form-control" value="{{ $user->initials }}" id="initials" placeholder="Enter Initials">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="initials_error_mg"></strong></span>
                            </div>

                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input name="first_name" type="text"
                                    class="form-control " value="{{ $user->first_name }}" id="first_name" placeholder="Enter First Name">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="first_name_error_mg"></strong></span>
                            </div>
                        </div>

                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input name="last_name" type="text"
                                    class="form-control" value="{{ $user->last_name }}" id="last_name" placeholder="Enter First Name">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="last_name_error_mg"></strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label for="email" class="form-label">Email</label>
                                <input name="email" type="text"
                                    class="form-control" value="{{ $user->email }}" id="email" placeholder="Enter Email">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="email_error_mg"></strong></span>
                            </div>
                        </div>

                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label for="mobile_number" class="form-label">Mobile Number</label>
                                <input name="mobile_number" type="text"
                                    class="form-control" value="{{ $user->phone_number }}" id="mobile_number"
                                    placeholder="Enter Mobile Number">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="mobile_number_error_mg"></strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label for="identity_no" class="form-label">Identity Number</label>
                                <input name="identity_no" type="text"
                                    class="form-control" value="{{ $user->nic }}" id="identity_no" placeholder="NIC / Passport">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="identity_no_error_mg"></strong></span>
                            </div>
                        </div>

                        <div class="form-group col-xl-6">
                            <div class="mt-3">
                                <label for="batch_code" class="form-label">Batch Code</label>
                                <input name="batch_code" type="text"
                                    class="form-control" value="{{ $user->batch_code }}" id="batch_code" placeholder="Batch Code">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="batch_code_error_mg"></strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-6">
                            <div class="mt-3">
                                <label for="register_number" class="form-label">Register Number</label>
                                <input name="register_number" type="text"
                                    class="form-control" value="{{ $user->register_number }}" id="register_number" placeholder="Register Number">
                                <span class="invalid-feedback" role="alert"><strong
                                        id="register_number_error_mg"></strong></span>
                            </div>
                        </div>

                        <div class="form-group required2 col-xl-6">
                            <div class="mt-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea name="address" type="text"
                                    class="form-control" id="address" placeholder="Address" rows="1">{{ $user->address }}</textarea>
                                <span class="invalid-feedback" role="alert"><strong
                                        id="address_error_mg"></strong></span>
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
                <button type="button" class="btn btn-danger waves-effect waves-light reset-button">Reset Password</button>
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
                url: '{{ route('users.update', ['type' => $type, 'id' => $user->id]) }}',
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

        var submitBtn = $('.reset-button').on('click', function() {
            submitBtn.prop('disabled', true);
            var loader = $('#loading');
            loader.css('visibility', 'visible');
            $.ajax({
                type: 'PUT',
                url: '{{ route('users.reset.password', ['type' => $type, 'id' => $user->id]) }}',
                data: {
                    reset : true,
                },
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                success: function(response) {
                    loader.css('visibility', 'hidden');
                    submitBtn.prop('disabled', false);
                    $('#edituser').modal('hide');
                    window.location.reload();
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
