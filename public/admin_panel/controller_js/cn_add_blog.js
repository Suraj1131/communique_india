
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

$(document).ready(function() {
    $('#pump_name,#address,#photo_name').on('input', function() {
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
                    required: "General settings banner name required.",
                },
                
                banner_image_path: {
                    required: "General settings banner image required.",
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
                contact_heading: {
                    required: true,
                    noSpace: true,
                },
                contact_sub_heading: {
                    required: true,
                    noSpace: true,
                },
                contact_description: {
                    required: true,
                    noSpace: true,
                },
                opening_hr: {
                    required: true,
                    noSpace: true,
                },
                closing_time: {
                    required: true,
                    noSpace: true,
                },
                email: {
                    required: true,
                    noSpace: true,
                    valid_email: true,
                },
                mobile: {
                    required: true,
                    
                },
                map_link: {
                    required: true,
                    validUrl: true,
                },
                address: {
                    required: true,
                },

            },
            messages: {
                contact_heading: {
                    required: "General settings contact heading required.",
                },
                contact_sub_heading: {
                    required: "General settings contact sub heading required.",
                },
                contact_description: {
                    required: "General settings contact description required.",
                },
                email: {
                    required: "General settings contact email required.",
                },
                mobile: {
                    required: "General settings contact mobile number required.",
                },
                map_link: {
                    required: "General settings contact map url required.",
                },
                address: {
                    required: "General settings contact address required.",
                },
                closing_time: {
                    required: "General settings contact clossing required.",
                },
                opening_hr: {
                    required: "General settings contact opening time required.",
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
    var existingMobileNumber = $("#mobile").val();
    if (existingMobileNumber) {
        itiMobile.setNumber(existingMobileNumber);
    }

    $('#form3').validate({
            ignore: ".jqte_editor *",
            debug: false,
            rules: {
                facebook_url: {
                    validUrl: true,
                },
                linkedin_url: {
                    validUrl: true,
                },
                instagram_url: {
                    validUrl: true,
                },
                twitter_url: {
                    validUrl: true,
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

     $('#form4').validate({
            ignore: ".jqte_editor *",
            debug: false,
            rules: {
                support_heading: {
                    required: true,
                    noSpace: true,
                },
                support_helpline_no: {
                    required: true,
                    noSpace: true,
                   
                },
                support_button_name: {
                    required: true,
                    noSpace: true,
                },
                support_button_url: {
                    required: true,
                    noSpace: true,
                },
               
                support_image_path: {
                    required: function(element) {
                        return $(element).data('dropify').settings.defaultFile === '';
                    },
                    checkFileType: true,
                    checkFileSize: true,
                },

            },
            messages: {
                support_heading: {
                    required: "General settings support heading required.",
                },
                support_helpline_no: {
                    required: "General settings support helpline number required.",
                },
                support_button_name: {
                    required: "General settings support button name required.",
                },
                support_button_url: {
                    required: "General settings support button URL required.",
                },
                support_image_path: {
                    required: "General settings support image required.",
                },
                
            },
            errorElement: "span",

            errorPlacement: function(error, element) {
                if (element.attr("name") == "support_image_path") {
                    error.addClass("text-danger d-block");
                    error.insertAfter($(".support_image_path"));
                } else {
                    error.addClass("text-danger d-block");
                    error.insertAfter(element);
                }
            },
            

          

    });
   

    $(".rst1").click(function(){
        var drEvent1 = $('#banner_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
   
    $(".rst4").click(function(){
        var drEvent1 = $('#support_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
   
});
        