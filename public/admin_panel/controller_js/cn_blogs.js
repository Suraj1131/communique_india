$(function () {
    var table = $('#cims_data_table').DataTable({
        processing: true,
        serverSide: true,
        
        ajax: base_url + "/admin/blogs/data-table",
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex'
        },
        {
            data: 'date',
            name: 'date'
        },
        {
            data: 'added_by',
            name: 'added_by'
        },
        {
            data: 'heading',
            name: 'heading'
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



$(document).ready(function() {
    $('#blog_banner_heading').on('input', function() {
        var currentValue = $(this).val();
        $(this).val(capitalizeFirstLetter(currentValue));
    });
    
    $('#blogpage').validate({
            ignore: ".jqte_editor *",
            debug: false,
            rules: {
                blog_banner_heading: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },

                alt_text: {
                    required: true,
                },
                
                blog_banner_image_path: {
                    required: function(element) {
                        return $(element).data('dropify').settings.defaultFile === '';
                    },
                    checkFileType: true,
                    checkFileSize: true,
                },

            },
            messages: {
                blog_banner_heading: {
                    required: "Blog banner heading required.",
                },
                alt_text: {
                    required: "Banner alt text required.",
                },
                
                blog_banner_image_path: {
                    required: "Blog banner image required.",
                },
            },
            errorElement: "span",

            errorPlacement: function(error, element) {
                if (element.attr("name") == "blog_banner_image_path") {
                    error.addClass("text-danger");
                    error.insertAfter($(".blog_banner_image_path"));
                } else {
                    error.addClass("text-danger");
                    error.insertAfter(element);
                }
            },

            onkeyup: function(element) {
                $(element).valid();
            },

            onfocusout: function(element) {
                if ($(element).attr("name") !== "blog_banner_image_path") {
                    $(element).valid();
                }
            },

    });

    $(".reset-button").click(function(){

        var drEvent1 = $('#blog_banner_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
});