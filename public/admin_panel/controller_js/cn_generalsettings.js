
$(document).ready(function () {
    $('#banner_heading,#contact_heading,#contact_sub_heading,#contact_description,#support_heading,#support_button_name').on('input', function () {
        var currentValue = $(this).val();
        $(this).val(capitalizeFirstLetter(currentValue));
    });

    var contactMobileInput = document.querySelector("#mobile");
    // Initialize intl-tel-input for both fields
    var itiMobile = intlTelInput(contactMobileInput, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js", // Required for formatting
    });

    var helplineMobileInput = document.querySelector("#support_helpline_no");
    // Initialize intl-tel-input for both fields
    var helplineitiMobile = intlTelInput(helplineMobileInput, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js", // Required for formatting
    });

    // Add custom validation method for intl phone number
    $.validator.addMethod('intlphone', function (value, element) {
        return itiMobile.isValidNumber(); // Check if the number is valid using intl-tel-input
    }, 'Please enter a valid phone number.');

    $.validator.addMethod('helplineintlphone', function (value, element) {
        return helplineitiMobile.isValidNumber(); // Check if the number is valid using intl-tel-input
    }, 'Please enter a valid phone number.');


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
                required: "General settings banner name required.",
            },

            banner_image_path: {
                required: "General settings banner image required.",
            },
            alt_text_banner: {
                required: 'Alt text required.',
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
            contact_heading: {
                required: true,
                noSpace: true,
                charLength: true,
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
                charLength: true,
            },
            // closing_time: {
            //     required: true,
            //     noSpace: true,
            //     charLength: true,
            // },
            email: {
                required: true,
                noSpace: true,
                valid_email: true,
            },
            mobile: {
                required: true,
                intlphone: true,
            },
            map_link: {
                required: true,
                //validUrl: true,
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
             alt_text_support_image: {
                required: 'Alt text required',
            },
        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            error.addClass("text-danger");
            error.insertAfter(element);
        },

        onkeyup: function (element) {
            $(element).valid();
        },

        onfocusout: function (element) {
            $(element).valid();
        },
        submitHandler: function (form) {

            // Get full mobile number with country code
            var mobileNumberWithCountryCode = itiMobile.getNumber();
            // Set the value of the input field
            $("#mobile").val(mobileNumberWithCountryCode);
            // Submit the form
            form.submit();
        }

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

        errorPlacement: function (error, element) {

            error.addClass("text-danger");
            error.insertAfter(element);
        },

        onkeyup: function (element) {
            $(element).valid();
        },

        onfocusout: function (element) {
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
                charLength: true,
            },
            support_helpline_no: {
                required: true,
                noSpace: true,
                helplineintlphone: true,
            },
            support_button_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            support_button_url: {
                required: true,
                noSpace: true,
                validUrl: true,
            },

            support_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
              alt_text_support_image: {
                required: true,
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
              alt_text_support_image: {
                required: 'Alt text required',
            },

        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "support_image_path") {
                error.addClass("text-danger d-block");
                error.insertAfter($(".support_image_path"));
            } else {
                error.addClass("text-danger d-block");
                error.insertAfter(element);
            }
        },
        submitHandler: function (form) {

            // Get full mobile number with country code
            var helplinemobileNumberWithCountryCode = helplineitiMobile.getNumber();
            // Set the value of the input field
            $("#support_helpline_no").val(helplinemobileNumberWithCountryCode);
            // Submit the form
            form.submit();
        }



    });
    var existinghelplineMobileNumber = $("#support_helpline_no").val();
    if (existinghelplineMobileNumber) {
        helplineitiMobile.setNumber(existinghelplineMobileNumber);
    }

    $(".rst1").click(function () {
        var drEvent1 = $('#banner_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });

    $(".rst4").click(function () {
        var drEvent1 = $('#support_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });

});
