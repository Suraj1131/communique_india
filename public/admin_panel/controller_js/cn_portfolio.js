
$(function () {
    var table = $('#cims_data_table').DataTable({
        processing: true,
        serverSide: true,

        ajax: base_url + "/admin/portfolio-list",
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex'
        },

        {
            data: 'category',
            name: 'category',
            searchable: true
        },
        {
            data: 'portfolio_heading',
            name: 'portfolio_heading',
            searchable: true
        },

        {
            data: 'status',
            name: 'status',
            orderable: false,
            searchable: false
        },
        {
            data: 'action',
            name: 'action',
            orderable: false,
            searchable: false
        },
        ]
    });

    function reload_table() {
        table.DataTable().ajax.reload(null, false);
    }
})

$(document).ready(function () {
    $('#banner_heading').on('input', function () {
        var currentValue = $(this).val();
        $(this).val(capitalizeFirstLetter(currentValue));
    });





    $('#form1').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            banner_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            alt_text_banner: {
                required: true,
            },
            banner_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },

        },
        messages: {
            banner_heading: {
                required: "Portfolio banner name required.",
            },
            alt_text_banner: {
                required: "Portfolio banner alt text required.",
            },
            banner_image_path: {
                required: "Portfolio banner image required.",
            },

        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "banner_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".banner_image_path"));
            } else {
                error.addClass("text-danger d-block");
                error.insertAfter(element);
            }
        },



    });



    $(".rst1").click(function () {
        var drEvent1 = $('#banner_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });


});
