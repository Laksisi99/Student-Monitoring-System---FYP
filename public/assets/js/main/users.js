$(document).ready(function () {
    // User Delete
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

    // Edit User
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
                    $("#edituser").modal("show");
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr, status, error) {
                console.log(error);
            },
        });
    });

    $(document).on("click", ".data-show", function () {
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
                    $("#showResults").modal("show");
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr, status, error) {
                console.log(error);
            },
        });
    });

    $(document).on("click", ".view-course-students", function () {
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
                    $("#show_students").empty();
                    $("#show_students").append(modalContent);
                    $("#showStudents").modal("show");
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
document.addEventListener('DOMContentLoaded', function() {
    const gradePoints = [3.3, 1.0, 4.0, 2.3, 3.0, 4.0, 4.0, 4.0, 2.0, 2.0];
    const creditHours = [4, 4, 4, 4, 4, 4, 4, 4, 2, 2];

    const gpaArea = document.querySelector('.gpa-area');
    const gradePointElements = document.querySelectorAll('.grade-points');

    let totalPoints = 0;
    let totalCreditHours = 0;

    gradePointElements.forEach((element, index) => {
        const gradePoint = parseFloat(element.innerText) || 0;
        const creditHour = creditHours[index];

        totalPoints += gradePoint * creditHour;
        totalCreditHours += creditHour;
    });

    const gpa = totalPoints / totalCreditHours;
    gpaArea.innerText = gpa.toFixed(2);
});
