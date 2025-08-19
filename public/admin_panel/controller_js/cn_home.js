$(function () {
    var table = $('#cims_data_table').DataTable({
        processing: true,
        serverSide: true,

        ajax: base_url + "/admin/gallery-list",
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex'
        },

        {
            data: 'photo',
            name: 'photo',
            searchable: false
        },
        {
            data: 'name',
            name: 'name'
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

    $('#s1_banner_heading,#s1_banner_sub_heading,#s1_banner_button_name,#s2_banner_heading,#s2_banner_sub_heading,#s2_banner_button_name,#s3_banner_heading,#s3_banner_sub_heading,#s3_banner_button_name,#s2_aboutus_top_heading,#s2_aboutus_heading,#s2_aboutus_card_name,#s2_aboutus_category_c1_heading,#s2_aboutus_category_c2_heading,#s2_aboutus_category_c3_heading,#s2_aboutus_category_c4_heading,#s2_aboutus_counter_c1_name,#s2_aboutus_counter_c1_count,#s2_aboutus_counter_c2_name,#s2_aboutus_counter_c2_count,#s2_aboutus_counter_c3_name,#s2_aboutus_counter_c3_count,#s2_aboutus_counter_c4_name,#s2_aboutus_counter_c4_count,#s3_service_heading,#s3_service_sub_heading,#s4_chooseus_top_heading,#s4_chooseus_heading,#s4_chooseus_description,#s4_chooseus_button_name,#s4_chooseus_c1_heading,#s4_chooseus_c1_description,#s4_chooseus_c2_heading,#s4_chooseus_c2_description,#s4_chooseus_c3_heading,#s4_chooseus_c3_description,#s4_chooseus_c4_heading,#s4_chooseus_c4_description,#s4_chooseus_c5_heading,#s4_chooseus_c5_description,#s4_chooseus_c6_heading,#s4_chooseus_c6_description,#s5_process_heading,#s5_process_sub_heading,#s6_feedback_heading,#s6_feedback_sub_heading,#s7_call_heading,#s7_call_sub_heading,#s7_button_name,#s8_blog_heading,#s8_blog_sub_heading').on('input', function () {
        var currentValue = $(this).val();
        $(this).val(capitalizeFirstLetter(currentValue));
    });

    $('#form1').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s1_banner_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s1_banner_sub_heading: {
                required: true,
                noSpace: true,
            },
            s1_banner_button_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s1_banner_button_url: {
                required: true,
                noSpace: true,
                validUrl: true,
            },
            s1_banner_media_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkbothfileType: true,
                checkbothfileSize: true,
                // checkvideoType: true,
                // checkvideoSize: true,
            },
            alt_text_s1_banner:{
                required : true
            },
          
        },
        messages: {
            s1_banner_heading: {
                required: "Home section 1 card 1 banner heading required.",
            },
            s1_banner_sub_heading: {
                required: "Home section 1 card 1 banner sub heading required.",
            },
            s1_banner_button_name: {
                required: "Home section 1 card 1 banner button name required.",
            },
            s1_banner_button_url: {
                required: "Home section 1 card 1 banner button URL required.",
            },
            s1_banner_media_path: {
                required: "Home section 1 card 1 banner media required.",
            },
            alt_text_s1_banner:{
                required : 'Alt text required.'
            },
            // alt_text_s2_banner:{
            //     required : 'Alt text required.'
            // },
            // alt_text_s3_banner:{
            //     required : 'Alt text required.'
            // }
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            if (element.attr("name") == "s1_banner_media_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s1_banner_media_path"));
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
            s2_banner_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_banner_sub_heading: {
                required: true,
                noSpace: true,
            },
            s2_banner_button_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_banner_button_url: {
                required: true,
                noSpace: true,
                validUrl: true,
            },
            s2_banner_media_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                 checkbothfileType: true,
                checkbothfileSize: true,
                // checkvideoType: true,
                // checkvideoSize: true,
            },
            alt_text_s2_banner:{
                required : true
            },
            
        },
        messages: {
            s2_banner_heading: {
                required: "Home section 1 card 2 banner heading required.",
            },
            s2_banner_sub_heading: {
                required: "Home section 1 card 2 banner sub heading required.",
            },
            s2_banner_button_name: {
                required: "Home section 1 card 2 banner button name required.",
            },
            s2_banner_button_url: {
                required: "Home section 1 card 2 banner button URL required.",
            },
            s2_banner_media_path: {
                required: "Home section 1 card 2 banner media required.",
            },
            alt_text_s2_banner:{
                required : 'Alt text required'
            },
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            if (element.attr("name") == "s2_banner_media_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_banner_media_path"));
            } else {
                error.addClass("text-danger d-block");
                error.insertAfter(element);
            }
        },
    });

    $('#form3').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s3_banner_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s3_banner_sub_heading: {
                required: true,
                noSpace: true,
            },
            s3_banner_button_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s3_banner_button_url: {
                required: true,
                noSpace: true,
                validUrl: true,
            },
            s3_banner_media_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                 checkbothfileType: true,
                checkbothfileSize: true,
                // checkvideoType: true,
                // checkvideoSize: true,
            },
            alt_text_s3_banner:{
                required : true
            }
        },
        messages: {
            s3_banner_heading: {
                required: "Home section 1 card 3 banner heading required.",
            },
            s3_banner_sub_heading: {
                required: "Home section 1 card 3 banner sub heading required.",
            },
            s3_banner_button_name: {
                required: "Home section 1 card 3 banner button name required.",
            },
            s3_banner_button_url: {
                required: "Home section 1 card 3 banner button URL required.",
            },
            s3_banner_media_path: {
                required: "Home section 1 card 3 banner media required.",
            },
            alt_text_s3_banner:{
                required : 'Alt text required.'
            }
        },
        errorElement: "span",
        errorPlacement: function (error, element) {
            if (element.attr("name") == "s3_banner_media_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s3_banner_media_path"));
            } else {
                error.addClass("text-danger d-block");
                error.insertAfter(element);
            }
        },
    });

    $('#form4').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s2_aboutus_top_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_description: {
                summernoteRequired: true,
            },
            s2_aboutus_card_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_main_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s2_aboutus_card_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s2_aboutus_category_c1_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_category_c1_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s2_aboutus_category_c2_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },

            s2_aboutus_category_c2_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s2_aboutus_category_c3_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },

            s2_aboutus_category_c3_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s2_aboutus_category_c4_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },

            s2_aboutus_category_c4_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s2_aboutus_counter_c1_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_counter_c1_count: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_counter_c1_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s2_aboutus_counter_c2_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_counter_c2_count: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_counter_c2_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s2_aboutus_counter_c3_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_counter_c3_count: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_counter_c3_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s2_aboutus_counter_c4_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_counter_c4_count: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s2_aboutus_counter_c4_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            alt_text_s2_aboutus_main:{
                required : true
            },
            alt_text_s2_aboutus_card:{
                required : true,
            },
            alt_text_s2_aboutus_category_c1_image:{
                required : true
            },
            alt_text_s2_aboutus_category_c2_image:{
                required : true
            },
            alt_text_s2_aboutus_category_c3_image:{
                required : true
            },
            alt_text_s2_aboutus_category_c4_image:{
                required : true
            },
            alt_text_s2_aboutus_counter_c1_image:{
                required : true
            },
            alt_text_s2_aboutus_counter_c2_image:{
                required : true
            },
            alt_text_s2_aboutus_counter_c3_image:{
                required : true
            },
            alt_text_s2_aboutus_counter_c4_image:{
                required : true
            },
          
        },
        messages: {
            s2_aboutus_top_heading: {
                required: "Home section 2 top heading required.",
            },
            s2_aboutus_heading: {
                required: "Home section 2 heading required.",
            },
            s2_aboutus_description: {
                summernoteRequired: "Home section 2 description required.",
            },
            s2_aboutus_card_name: {
                required: "Home section 2 card name required.",
            },
            s2_aboutus_main_path: {
                required: "Home section 2 image required.",
            },
            s2_aboutus_card_path: {
                required: "Home section 2 card image required.",
            },
            s2_aboutus_category_c1_heading: {
                required: "Home section 2 category card 1 heading required.",
            },
            s2_aboutus_category_c1_image_path: {
                required: "Home section 2 category card 1 image required.",
            },
            s2_aboutus_category_c2_heading: {
                required: "Home section 2 category card 2 heading required.",
            },
            s2_aboutus_category_c2_image_path: {
                required: "Home section 2 category card 2 image required.",
            },
            s2_aboutus_category_c3_heading: {
                required: "Home section 2 category card 3 heading required.",
            },
            s2_aboutus_category_c3_image_path: {
                required: "Home section 2 category card 3 image required.",
            },
            s2_aboutus_category_c4_heading: {
                required: "Home section 2 category card 4 heading required.",
            },
            s2_aboutus_category_c4_image_path: {
                required: "Home section 2 category card 4 image required.",
            },
            s2_aboutus_counter_c1_name: {
                required: "Home section 2 counter card 1 name required.",
            },
            s2_aboutus_counter_c1_count: {
                required: "Home section 2 counter card 1 count required.",
            },
            s2_aboutus_counter_c1_image_path: {
                required: "Home section 2 counter card 1 image required.",
            },
            s2_aboutus_counter_c2_name: {
                required: "Home section 2 counter card 2 name required.",
            },
            s2_aboutus_counter_c2_count: {
                required: "Home section 2 counter card 2 count required.",
            },
            s2_aboutus_counter_c2_image_path: {
                required: "Home section 2 counter card 2 image required.",
            },
            s2_aboutus_counter_c3_name: {
                required: "Home section 2 counter card 3 name required.",
            },
            s2_aboutus_counter_c3_count: {
                required: "Home section 2 counter card 3 count required.",
            },
            s2_aboutus_counter_c3_image_path: {
                required: "Home section 2 counter card 3 image required.",
            },
            s2_aboutus_counter_c4_name: {
                required: "Home section 2 counter card 4 name required.",
            },
            s2_aboutus_counter_c4_count: {
                required: "Home section 2 counter card 4 count required.",
            },
            s2_aboutus_counter_c4_image_path: {
                required: "Home section 2 counter card 4 image required.",
            },

        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "s2_aboutus_description") {
                error.addClass("text-danger");
                error.insertAfter($(".s2_aboutus_description"));
            } else if (element.attr("name") == "s2_aboutus_main_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_aboutus_main_path"));
            } else if (element.attr("name") == "s2_aboutus_card_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_aboutus_card_path"));
            } else if (element.attr("name") == "s2_aboutus_category_c1_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_aboutus_category_c1_image_path"));
            } else if (element.attr("name") == "s2_aboutus_category_c2_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_aboutus_category_c2_image_path"));
            } else if (element.attr("name") == "s2_aboutus_category_c3_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_aboutus_category_c3_image_path"));
            } else if (element.attr("name") == "s2_aboutus_category_c4_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_aboutus_category_c4_image_path"));
            } else if (element.attr("name") == "s2_aboutus_counter_c1_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_aboutus_counter_c1_image_path"));
            } else if (element.attr("name") == "s2_aboutus_counter_c2_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_aboutus_counter_c2_image_path"));
            } else if (element.attr("name") == "s2_aboutus_counter_c3_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_aboutus_counter_c3_image_path"));
            } else if (element.attr("name") == "s2_aboutus_counter_c4_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_aboutus_counter_c4_image_path"));
            } else {
                error.addClass("text-danger d-block");
                error.insertAfter(element);
            }
        },



    });

    $('#form5').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s3_service_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s3_service_sub_heading: {
                required: true,
                noSpace: true,
            },


        },
        messages: {
            s3_service_heading: {
                required: "Home section 3 services heading required.",
            },
            s3_service_sub_heading: {
                required: "Home section 3 services sub heading required.",
            },


        },
        errorElement: "span",

        errorPlacement: function (error, element) {

            error.addClass("text-danger d-block");
            error.insertAfter(element);

        },

    });


    $('#form6').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s4_chooseus_top_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_chooseus_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_chooseus_description: {
                required: true,
                noSpace: true,
            },
            s4_chooseus_button_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_chooseus_button_url: {
                required: true,
                noSpace: true,
                validUrl: true,
            },
            s4_chooseus_center_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },

            s4_chooseus_c1_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_chooseus_c1_description: {
                required: true,
                noSpace: true,
            },
            s4_chooseus_c1_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s4_chooseus_c2_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_chooseus_c2_description: {
                required: true,
                noSpace: true,
            },

            s4_chooseus_c2_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s4_chooseus_c3_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_chooseus_c3_description: {
                required: true,
                noSpace: true,
            },

            s4_chooseus_c3_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s4_chooseus_c4_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_chooseus_c4_description: {
                required: true,
                noSpace: true,
            },

            s4_chooseus_c4_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s4_chooseus_c5_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_chooseus_c5_description: {
                required: true,
                noSpace: true,
            },
            s4_chooseus_c5_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s4_chooseus_c6_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_chooseus_c6_description: {
                required: true,
                noSpace: true,
            },
            s4_chooseus_c6_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            alt_text_s4_chooseus_center_image:{
                required : true
            },
            alt_text_s4_chooseus_c1_image:{
                required : true
            },
            alt_text_s4_chooseus_c2_image:{
                required : true
            },
            alt_text_s4_chooseus_c3_image:{
                required : true
            },
            alt_text_s4_chooseus_c4_image:{
                required : true
            },
            alt_text_s4_chooseus_c5_image:{
                required : true
            },
            alt_text_s4_chooseus_c6_image:{
                required : true
            },
            

        },
        messages: {
            s4_chooseus_top_heading: {
                required: "Home section 4 top heading required.",
            },
            s4_chooseus_heading: {
                required: "Home section 4 heading required.",
            },
            s4_chooseus_description: {
                required: "Home section 4 description required.",
            },
            s4_chooseus_button_name: {
                required: "Home section 4 button name required.",
            },
            s4_chooseus_button_url: {
                required: "Home section 4 button URL required.",
            },
            s4_chooseus_center_image_path: {
                required: "Home section 4 center image required.",
            },
            s4_chooseus_c1_heading: {
                required: "Home section 4 card 1 heading required.",
            },
            s4_chooseus_c1_description: {
                required: "Home section 4 card 1 description required.",
            },
            s4_chooseus_c1_image_path: {
                required: "Home section 4 card 1 image required.",
            },
            s4_chooseus_c2_heading: {
                required: "Home section 4 card 2 heading required.",
            },
            s4_chooseus_c2_description: {
                required: "Home section 4 card 2 description required.",
            },
            s4_chooseus_c2_image_path: {
                required: "Home section 4 card 2 image required.",
            },
            s4_chooseus_c3_heading: {
                required: "Home section 4 card 3 heading required.",
            },
            s4_chooseus_c3_description: {
                required: "Home section 4 card 3 description required.",
            },
            s4_chooseus_c3_image_path: {
                required: "Home section 4 card 3 image required.",
            },
            s4_chooseus_c4_heading: {
                required: "Home section 4 card 4 heading required.",
            },
            s4_chooseus_c4_description: {
                required: "Home section 4 card 4 description required.",
            },
            s4_chooseus_c4_image_path: {
                required: "Home section 4 card 4 image required.",
            },
            s4_chooseus_c5_heading: {
                required: "Home section 4 card 5 heading required.",
            },
            s4_chooseus_c5_description: {
                required: "Home section 4 card 5 description required.",
            },
            s4_chooseus_c5_image_path: {
                required: "Home section 4 card 5 image required.",
            },
            s4_chooseus_c6_heading: {
                required: "Home section 4 card 6 heading required.",
            },
            s4_chooseus_c6_description: {
                required: "Home section 4 card 6 description required.",
            },
            s4_chooseus_c6_image_path: {
                required: "Home section 4 card 6 image required.",
            },


        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "s4_chooseus_center_image_path") {
                error.addClass("text-danger");
                error.insertAfter($(".s4_chooseus_center_image_path"));
            } else if (element.attr("name") == "s4_chooseus_c1_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s4_chooseus_c1_image_path"));
            } else if (element.attr("name") == "s4_chooseus_c2_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s4_chooseus_c2_image_path"));
            } else if (element.attr("name") == "s4_chooseus_c3_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s4_chooseus_c3_image_path"));
            } else if (element.attr("name") == "s4_chooseus_c4_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s4_chooseus_c4_image_path"));
            } else if (element.attr("name") == "s4_chooseus_c5_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s4_chooseus_c5_image_path"));
            } else if (element.attr("name") == "s4_chooseus_c6_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s4_chooseus_c6_image_path"));
            } else {
                error.addClass("text-danger d-block");
                error.insertAfter(element);
            }
        },



    });

    $('#form7').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s5_process_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s5_process_sub_heading: {
                required: true,
                noSpace: true,
            },


        },
        messages: {
            s5_process_heading: {
                required: "Home section 5 process heading required.",
            },
            s5_process_sub_heading: {
                required: "Home section 5 process sub heading required.",
            },

        },
        errorElement: "span",

        errorPlacement: function (error, element) {

            error.addClass("text-danger d-block");
            error.insertAfter(element);

        },



    });

    $('#form8').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s6_feedback_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s6_feedback_sub_heading: {
                required: true,
                noSpace: true,
            },


        },
        messages: {
            s6_feedback_heading: {
                required: "Home section 6 client feedback heading required.",
            },
            s6_feedback_sub_heading: {
                required: "Home section 6 client feedback sub heading required.",
            },

        },
        errorElement: "span",

        errorPlacement: function (error, element) {

            error.addClass("text-danger d-block");
            error.insertAfter(element);

        },



    });

    $('#form9').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s7_call_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s7_call_sub_heading: {
                required: true,
                noSpace: true,
            },
            s7_button_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s7_button_url: {
                required: true,
                noSpace: true,
                validUrl: true,
            },

            s7_call_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            alt_text_s7_call_image_path:{
                required : true
            }

        },
        messages: {
            s7_call_heading: {
                required: "Home section 7 call to action heading required.",
            },
            s7_call_sub_heading: {
                required: "Home section 7 call to action sub heading required.",
            },
            s7_button_name: {
                required: "Home section 7 call to action button name required.",
            },
            s7_button_url: {
                required: "Home section 7 call to action button URL required.",
            },
            s7_call_image_path: {
                required: "Home section 7 call to action image required.",
            },

        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "s7_call_image_path") {
                error.addClass("text-danger");
                error.insertAfter($(".s7_call_image_path"));
            } else {
                error.addClass("text-danger d-block");
                error.insertAfter(element);
            }
        },



    });

    $('#form10').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s8_blog_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s8_blog_sub_heading: {
                required: true,
                noSpace: true,
            },
        },
        messages: {
            s8_blog_heading: {
                required: "Home section 8 blog heading required.",
            },
            s8_blog_sub_heading: {
                required: "Home section 8 blog sub heading required.",
            },


        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            error.addClass("text-danger d-block");
            error.insertAfter(element);
        },



    });

    $(".rst1").click(function () {
        var drEvent1 = $('#s1_banner_media_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input


    });
    $(".rst2").click(function () {
        // $('#section_1_description').summernote('code', '');
        var drEvent1 = $('#s2_banner_media_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
    $(".rst3").click(function () {
        // 
        var drEvent1 = $('#s3_banner_media_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input


    });
    $(".rst4").click(function () {
        $('#s2_aboutus_description').summernote('code', '');
        var drEvent = $('#s2_aboutus_main_path').dropify().data('dropify');
        drEvent.resetPreview(); // Reset the Dropify preview
        drEvent.clearElement(); // Clear the Dropify input
        var drEvent1 = $('#s2_aboutus_card_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input
        var drEvent2 = $('#s2_aboutus_category_c1_image_path').dropify().data('dropify');
        drEvent2.resetPreview(); // Reset the Dropify preview
        drEvent2.clearElement(); // Clear the Dropify input
        var drEvent3 = $('#s2_aboutus_category_c2_image_path').dropify().data('dropify');
        drEvent3.resetPreview(); // Reset the Dropify preview
        drEvent3.clearElement(); // Clear the Dropify input
        var drEvent4 = $('#s2_aboutus_category_c3_image_path').dropify().data('dropify');
        drEvent4.resetPreview(); // Reset the Dropify preview
        drEvent4.clearElement(); // Clear the Dropify input
        var drEvent5 = $('#s2_aboutus_category_c4_image_path').dropify().data('dropify');
        drEvent5.resetPreview(); // Reset the Dropify preview
        drEvent5.clearElement(); // Clear the Dropify input
        var drEvent6 = $('#s2_aboutus_counter_c1_image_path').dropify().data('dropify');
        drEvent6.resetPreview(); // Reset the Dropify preview
        drEvent6.clearElement(); // Clear the Dropify input
        var drEvent7 = $('#s2_aboutus_counter_c2_image_path').dropify().data('dropify');
        drEvent7.resetPreview(); // Reset the Dropify preview
        drEvent7.clearElement(); // Clear the Dropify input
        var drEvent8 = $('#s2_aboutus_counter_c3_image_path').dropify().data('dropify');
        drEvent8.resetPreview(); // Reset the Dropify preview
        drEvent8.clearElement(); // Clear the Dropify input
        var drEvent9 = $('#s2_aboutus_counter_c4_image_path').dropify().data('dropify');
        drEvent9.resetPreview(); // Reset the Dropify preview
        drEvent9.clearElement(); // Clear the Dropify input

    });

    $(".rst5").click(function () {
        var drEvent1 = $('#profile_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
    $(".rst6").click(function () {
        var drEvent1 = $('#profile_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });

});
