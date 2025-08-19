$(function () {
    var table = $('#cims_data_table').DataTable({
        processing: true,
        serverSide: true,

        ajax: base_url + "/admin/team-member",
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex'
        },


        {
            data: 'name',
            name: 'name'
        },
        {
            data: 'designation',
            name: 'designation'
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

    $('#banner_heading,#section_1_heading,#section_1_sub_heading,#s1_c1_heading,#s1_c1_description,#s1_c2_heading,#s1_c2_description,#s1_c3_heading,#s1_c3_description, #section_2_top_heading,#section_2_heading,#s3_portfolio_heading,#s3_portfolio_sub_heading,#s4_process_heading,#s4_process_sub_heading,#s4_process_c1_heading,#s4_process_c1_description,#s4_process_c2_heading,#s4_process_c2_description,#s4_process_c3_heading,#s4_process_c3_description,#s4_process_c4_heading,#s4_process_c4_description,#s5_our_team_heading,#s5_our_team_sub_heading,#name,#designation').on('input', function () {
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
            banner_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            alt_text_banner: {
                required: true,
            },
        },
        messages: {
            banner_heading: {
                required: "About us banner heading required.",
            },
            banner_image_path: {
                required: "About us banner image required.",
            },
             alt_text_banner: {
                required: 'Alt Text required',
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
            section_1_description: {
                summernoteRequired: true,
            },
            section_1_center_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s1_c1_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s1_c1_description: {
                required: true,
                noSpace: true,
            },
            s1_c2_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s1_c2_description: {
                required: true,
                noSpace: true,
            },
            s1_c3_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s1_c3_description: {
                required: true,
                noSpace: true,
            },
            alt_text_s1_center_image:{
                required:true
            }

        },
        messages: {
            section_1_heading: {
                required: "About us section 1 heading required.",
            },
            section_1_sub_heading: {
                required: "About us section 1 sub heading required.",
            },
            section_1_description: {
                summernoteRequired: "About us section 1 description required.",
            },
            section_1_center_image_path: {
                required: "About us section 1 center image required.",
            },
            s1_c1_heading: {
                required: "About us section 1 card 1 heading required.",
            },
            s1_c1_description: {
                required: "About us section 1 card 1 description required.",
            },
            s1_c2_heading: {
                required: "About us section 1 card 2 heading required.",
            },
            s1_c2_description: {
                required: "About us section 1 card 2 description required.",
            },
            s1_c3_heading: {
                required: "About us section 1 card 3 heading required.",
            },
            s1_c3_description: {
                required: "About us section 1 card 3 description required.",
            },
            alt_text_s1_center_image:{
                required:'Alt Text required'
            }
        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "section_1_description") {
                error.addClass("text-danger");
                error.insertAfter($(".section_1_description"));
            } else if (element.attr("name") == "section_1_center_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".section_1_center_image_path"));
            } else {
                error.addClass("text-danger");
                error.insertAfter(element);
            }
        },

        onkeyup: function (element) {
            $(element).valid();
        },

        onfocusout: function (element) {
            if ($(element).attr("name") !== "banner_image_path") {
                $(element).valid();
            }
        },


    });

    $('#form3').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            section_2_top_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            section_2_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            section_2_description: {
                summernoteRequired: true,
            },
            s2_before_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },

            s2_after_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            alt_text_s2_before_image:{
                required:true
            },
            alt_text_s2_after_image:{
                required:true
            },

        },
        messages: {
            section_2_top_heading: {
                required: "About us section 2 top heading required.",
            },
            section_2_heading: {
                required: "About us section 2 heading required.",
            },
            section_2_description: {
                summernoteRequired: "About us section 2 description required.",
            },
            s2_before_image_path: {
                required: "About us section 2 before image required.",
            },
            s2_after_image_path: {
                required: "About us section 2 after image required.",
            },
             alt_text_s2_before_image:{
                required:"Alt text required."
            },
            alt_text_s2_after_image:{
                required:"Alt text required."
            },

        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "section_2_description") {
                error.addClass("text-danger");
                error.insertAfter($(".section_2_description"));
            } else if (element.attr("name") == "s2_before_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_before_image_path"));
            } else if (element.attr("name") == "s2_after_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s2_after_image_path"));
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
            s3_portfolio_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s3_portfolio_sub_heading: {
                required: true,
                noSpace: true,
            },


        },
        messages: {
            s3_portfolio_heading: {
                required: "About us section 3 portfolio heading required.",
            },
            s3_portfolio_sub_heading: {
                required: "About us section 3 portfolio sub heading required.",
            },


        },
        errorElement: "span",

        errorPlacement: function (error, element) {

            error.addClass("text-danger d-block");
            error.insertAfter(element);

        },

    });

    $('#form5').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s4_process_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_process_sub_heading: {
                required: true,
                noSpace: true,
            },
            s4_process_c1_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_process_c1_description: {
                required: true,
                noSpace: true,
            },
            s4_process_c1_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s4_process_c2_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_process_c2_description: {
                required: true,
                noSpace: true,
            },
            s4_process_c2_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s4_process_c3_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_process_c3_description: {
                required: true,
                noSpace: true,
            },
            s4_process_c3_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            s4_process_c4_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s4_process_c4_description: {
                required: true,
                noSpace: true,
            },
            s4_process_c4_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            alt_text_process_c1_image:{
                required:true
            },
            alt_text_process_c2_image:{
                required:true
            },
            alt_text_process_c3_image:{
                required:true
            },
            alt_text_process_c4_image:{
                required:true
            }
        },
        messages: {
            s4_process_heading: {
                required: "About us section 4 process heading required.",
            },
            s4_process_sub_heading: {
                required: "About us section 4 process sub heading required.",
            },
            s4_process_c1_heading: {
                required: "About us section 4 card 1 heading required.",
            },
            s4_process_c1_description: {
                required: "About us section 4 card 1 description required.",
            },
            s4_process_c1_image_path: {
                required: "About us section 4 card 1 image required.",
            },
            s4_process_c2_heading: {
                required: "About us section 4 card 2 heading required.",
            },
            s4_process_c2_description: {
                required: "About us section 4 card 2 description required.",
            },
            s4_process_c2_image_path: {
                required: "About us section 4 card 2 image required.",
            },
            s4_process_c3_heading: {
                required: "About us section 4 card 3 heading required.",
            },
            s4_process_c3_description: {
                required: "About us section 4 card 3 description required.",
            },
            s4_process_c3_image_path: {
                required: "About us section 4 card 3 image required.",
            },
            s4_process_c4_heading: {
                required: "About us section 4 card 4 heading required.",
            },
            s4_process_c4_description: {
                required: "About us section 4 card 4 description required.",
            },
            s4_process_c4_image_path: {
                required: "About us section 4 card 4 image required.",
            },
            alt_text_process_c1_image:{
                required:"Alt text required."
            },
            alt_text_process_c2_image:{
                required:"Alt text required."
            },
            alt_text_process_c3_image:{
                required:"Alt text required."
            },
            alt_text_process_c4_image:{
                required:"Alt text required."
            }

        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "s4_process_c1_image_path") {
                error.addClass("text-danger");
                error.insertAfter($(".s4_process_c1_image_path"));
            } else if (element.attr("name") == "s4_process_c2_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s4_process_c2_image_path"));
            } else if (element.attr("name") == "s4_process_c3_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s4_process_c3_image_path"));
            } else if (element.attr("name") == "s4_process_c4_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".s4_process_c4_image_path"));
            } else {
                error.addClass("text-danger d-block");
                error.insertAfter(element);
            }
        },



    });

    $('#form6').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            s5_our_team_heading: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            s5_our_team_sub_heading: {
                required: true,
                noSpace: true,
            },
           
        },
        messages: {
            s5_our_team_heading: {
                required: "About us section 5 our team heading required.",
            },
            s5_our_team_sub_heading: {
                required: "About us section 5 our team sub heading required.",
            },
           
        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            error.addClass("text-danger d-block");
            error.insertAfter(element);
        },



    });

    $('#form7').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            designation: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            facebook_url: {
                required: true,
                noSpace: true,
                validUrl: true,
            },
            instagram_url: {
                required: true,
                noSpace: true,
                validUrl: true,
            },
            twitter_url: {
                required: true,
                noSpace: true,
                validUrl: true,
            },
            linkedin_url: {
                required: true,
                noSpace: true,
                validUrl: true,
            },
            profile_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
             alt_text_profile_image:{
                required:true
            }

        },
        messages: {
            name: {
                required: "About us team member name required.",
            },
            designation: {
                required: "About us team member designation required.",
            },
            facebook_url: {
                required: "About us team member facebook URL required.",
            },
            instagram_url: {
                required: "About us team member instagram URL required.",
            },
            twitter_url: {
                required: "About us team member X URL required.",
            },
            linkedin_url: {
                required: "About us team member linkedIn URL required.",
            },
            profile_image_path: {
                required: "About us team member profile image required.",
            },
             alt_text_profile_image:{
                required:'Alt text required.'
            }
        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "profile_image_path") {
                error.addClass("text-danger");
                error.insertAfter($(".profile_image_path"));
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
    $(".rst2").click(function () {
        $('#section_1_description').summernote('code', '');
        var drEvent1 = $('#section_1_center_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
    $(".rst3").click(function () {
        $('#section_2_description').summernote('code', '');
        var drEvent = $('#s2_before_image_path').dropify().data('dropify');
        drEvent.resetPreview(); // Reset the Dropify preview
        drEvent.clearElement(); // Clear the Dropify input
        var drEvent1 = $('#s2_after_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
    $(".rst4").click(function () {
        var drEvent = $('#s4_process_c1_image_path').dropify().data('dropify');
        drEvent.resetPreview(); // Reset the Dropify preview
        drEvent.clearElement(); // Clear the Dropify input
        var drEvent1 = $('#s4_process_c2_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input
        var drEvent2 = $('#s4_process_c3_image_path').dropify().data('dropify');
        drEvent2.resetPreview(); // Reset the Dropify preview
        drEvent2.clearElement(); // Clear the Dropify input
        var drEvent3 = $('#s4_process_c4_image_path').dropify().data('dropify');
        drEvent3.resetPreview(); // Reset the Dropify preview
        drEvent3.clearElement(); // Clear the Dropify input

    });
    $(".rst5").click(function () {
        var drEvent1 = $('#profile_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });

});
