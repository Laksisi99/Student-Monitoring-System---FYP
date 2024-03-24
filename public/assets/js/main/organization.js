$(document).ready(function () {
    // Delete Data
    $(document).on("click", ".data-delete", function () {
        var url = $(this).data("url");
        var csrf_token = $("#csrf_token").val();

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel!",
            confirmButtonClass: "btn btn-primary mt-2",
            cancelButtonClass: "btn btn-danger ms-2 mt-2",
            buttonsStyling: false,
        }).then(function (result) {
            if (result.value) {
                // Send the delete request
                $.ajax({
                    url: url,
                    type: "delete",
                    headers: {
                        "X-CSRF-TOKEN": csrf_token,
                    },
                    success: function (response) {
                        if (response.success == false) {
                            toastr.error(response.message);
                        } else {
                            Swal.fire({
                                title: "Deleted!",
                                text: response.message,
                                type: "success",
                            }).then(function () {
                                window.location.reload();
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        toastr.error("Deleted Failed!");
                    },
                });
            } else if (result.dismiss === Swal.DismissReason.cancel) {
            }
        });
    });

    // Data View
    $(document).on("click", ".data-view", function () {
        var url = $(this).data("url");
        var csrf_token = $("#csrf_token").val();

        $.ajax({
            url: url,
            type: "get",
            headers: {
                "X-CSRF-TOKEN": csrf_token,
            },
            success: function (response) {
                if (response.modalContent) {
                    var modalContent = response.modalContent;
                    $("#show").empty();
                    $("#show").append(modalContent);
                    $("#viewProjects").modal("show");
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr, status, error) {
                console.log(error);
            },
        });
    });

    // Data Edit
    $(document).on("click", ".data-edit", function () {
        var url = $(this).data("url");
        var csrf_token = $("#csrf_token").val();

        $.ajax({
            url: url,
            type: "get",
            headers: {
                "X-CSRF-TOKEN": csrf_token,
            },
            success: function (response) {
                if (response.modalContent) {
                    var modalContent = response.modalContent;
                    $("#show").empty();
                    $("#show").append(modalContent);
                    $("#editOrganization").modal("show");
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr, status, error) {
                console.log(error);
            },
        });
    });

    // Data View
    $(document).on("click", ".data-project-view", function () {
        var url = $(this).data("url");
        var csrf_token = $("#csrf_token").val();

        $.ajax({
            url: url,
            type: "get",
            headers: {
                "X-CSRF-TOKEN": csrf_token,
            },
            success: function (response) {
                if (response.modalContent) {
                    var modalContent = response.modalContent;
                    $("#showProjectDetails").empty();
                    $("#showProjectDetails").append(modalContent);
                    $("#viewProjectsDetails").modal("show");
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr, status, error) {
                console.log(error);
            },
        });
    });
});
