

$(document).ready(function () {
    $('#job_title').on('input', function () {
        var currentValue = $(this).val();
        $(this).val(capitalizeFirstLetter(currentValue));
    });


    $('#form1').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            job_title: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            slug_url: {
                required: true,
                noSpace: true,
                checkSlugFormat: true,
                remote: {
                    url: base_url + "/admin/check-career-url-exist",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                    type: "post",
                    data: {
                        slug_url: function () {
                            return $("#slug_url").val();
                        },
                        id: function () {
                            return $("#id").val();
                        }
                    },
                },
            },
            experience: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            job_type: {
                required: true,
                noSpace: true,
            },
            short_description: {
                summernoteRequired: true,
            },
            long_description: {
                summernoteRequired: true,

            },
            key_responsibilities: {
                summernoteRequired: true,

            },
            requirements: {
                summernoteRequired: true,

            },
            perks_benefits: {
                summernoteRequired: true,
            },

        },
        messages: {
            job_title: {
                required: "Career job title required.",
            },
            slug_url: {
                required: "Career slug URL required.",
                remote: "Slug URL already exist."
            },
            experience: {
                required: "Career experience required.",
            },
            job_type: {
                required: "Career job type required.",
            },
            short_description: {
                summernoteRequired: "Career short description required.",
            },
            long_description: {
                summernoteRequired: "Career long description required.",
            },
            key_responsibilities: {
                summernoteRequired: "Career key responsibilities required.",
            },
            requirements: {
                summernoteRequired: "Career requirements required.",
            },
            perks_benefits: {
                summernoteRequired: "Career perks and benefits required.",
            },


        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "short_description") {
                error.addClass("text-danger");
                error.insertAfter($(".short_description"));
            } else if (element.attr("name") == "long_description") {
                error.addClass("text-danger");
                error.insertAfter($(".long_description"));
            } else if (element.attr("name") == "key_responsibilities") {
                error.addClass("text-danger");
                error.insertAfter($(".key_responsibilities"));
            } else if (element.attr("name") == "requirements") {
                error.addClass("text-danger");
                error.insertAfter($(".requirements"));
            } else if (element.attr("name") == "perks_benefits") {
                error.addClass("text-danger");
                error.insertAfter($(".perks_benefits"));
            } else {
                error.addClass("text-danger");
                error.insertAfter(element);
            }
        },

        onkeyup: function (element) {
            $(element).valid();
        },

        onfocusout: function (element) {
            $(element).valid();
        },


    });




    $(".rst1").click(function () {
        // $('.summernote').summernote('code', '');
        $('#short_description').summernote('code', '');
        $('#long_description').summernote('code', '');
        $('#key_responsibilities').summernote('code', '');
        $('#requirements').summernote('code', '');
        $('#perks_benefits').summernote('code', '');

    });



});
