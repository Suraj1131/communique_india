
$(function () {
    var table = $('#cims_data_table').DataTable({
        processing: true,
        serverSide: true,
        
        ajax: base_url + "/admin/career-list",
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex'
        },
       
        {
            data: 'job_title',
            name: 'job_title',
            searchable: false
        },
        {
            data: 'job_type',
            name: 'job_type'
        },
        {
            data: 'short_description',
            name: 'short_description'
        },
        {
            data: 'experience',
            name: 'experience'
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
    $('#banner_heading,#section_1_heading,#section_1_sub_heading,#section_2_heading,#section_2_sub_heading').on('input', function() {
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
                    required: function(element) {
                        return $(element).data('dropify').settings.defaultFile === '';
                    },
                    checkFileType: true,
                    checkFileSize: true,
                },

            },
            messages: {
                banner_heading: {
                    required: "Career banner name required.",
                },
                banner_heading: {
                    required: "Banner image alt text required.",
                },
                banner_image_path: {
                    required: "Career banner image required.",
                },
                
            },
            errorElement: "span",

            errorPlacement: function(error, element) {
                if (element.attr("name") == "banner_image_path") {
                    error.addClass("text-danger d-block");
                    error.insertAfter($(".banner_image_path"));
                } else {
                    error.addClass("text-danger d-block");
                    error.insertAfter(element);
                }
            },

          

    });

    $('#form2').validate({
            ignore: ".jqte_editor *",
            debug: false,
            rules: {
                section_1_heading: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },
                section_1_sub_heading: {
                    required: true,
                    noSpace: true,
                },
                alt_text: {
                    required: true,
                },
                section_1_description: {
                    summernoteRequired: true,
                },
                section_1_image_path:{
                     required: function(element) {
                        return $(element).data('dropify').settings.defaultFile === '';
                    },
                    checkFileType: true,
                    checkFileSize: true,
                }

            },
            messages: {
                section_1_heading: {
                    required: "Career section 1 heading required.",
                },
                section_1_sub_heading: {
                    required: "Career section 1 sub heading required.",
                },
                alt_text: {
                    required: "Career alt text required.",
                },
                section_1_description: {
                    summernoteRequired: "Career section 1 description required.",
                },
                section_1_image_path: {
                    required: "Career section 1 image required.",
                },
            },
            errorElement: "span",

            errorPlacement: function(error, element) {
                 if (element.attr("name") == "section_1_image_path") {
                    error.addClass("text-danger d-block");
                    error.insertAfter($(".section_1_image_path"));
                } else if (element.attr("name") == "section_1_description") {
                    error.addClass("text-danger d-block");
                    error.insertAfter($(".section_1_description"));
                } else {
                    error.addClass("text-danger");
                    error.insertAfter(element);
                }
            },

            onkeyup: function(element) {
                $(element).valid();
            },

            onfocusout: function(element) {
                    $(element).valid();
            },
          

    });
   

    $('#form3').validate({
            ignore: ".jqte_editor *",
            debug: false,
            rules: {
                section_2_heading: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },
                section_2_sub_heading: {
                    required: true,
                    noSpace: true,
                },
               
            },
            messages: {
                section_2_heading: {
                    required: "Career section 2 heading required.",
                },
                section_2_sub_heading: {
                    required: "Career section 2 sub heading required.",
                },
            },
           
            errorElement: "span",

            errorPlacement: function(error, element) {
               
                    error.addClass("text-danger");
                    error.insertAfter(element);
            },

            onkeyup: function(element) {
                $(element).valid();
            },

            onfocusout: function(element) {
                    $(element).valid();
            },

    });


   

    $(".rst1").click(function(){
        var drEvent1 = $('#banner_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
   
    $(".rst2").click(function(){
        $('.summernote').summernote('code', '');
        // $('#long_description').summernote('code', '');
        var drEvent1 = $('#section_1_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
   
});
        