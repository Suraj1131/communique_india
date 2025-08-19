
$(document).ready(function () {
    $('#legalpageform').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            page_name: {
                required: true,
            },
            description: {
                summernoteRequired: true,
            },
            banner_image: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
        },
        messages: {
            page_name: {
                required: "Legal page name required.",
            },
            description: {
                summernoteRequired: "Legal page description required.",
            },
            banner_image: {
                required: "Legal page banner image required.",
            },
        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "description") {
                error.addClass("text-danger");
                error.insertAfter($(".description"));
            } else if (element.attr("name") == "banner_image") {
                error.addClass("text-danger");
                error.insertAfter($(".banner_image"));
            } else {
                error.addClass("text-danger");
                error.insertAfter(element);
            }
        },

        onkeyup: function (element) {
            $(element).valid();
        },

        onfocusout: function (element) {
            if ($(element).attr("name") !== "description") {
                $(element).valid();
            }
            if ($(element).attr("name") !== "banner_image") {
                $(element).valid();
            }
        }

    });

    $(".reset-button").click(function () {
        $('#description').summernote('code', '');
        var drEvent1 = $('#banner_image').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input
    });


});

// $(document).ready(function () {
//     $('#page_name').change(function () {
//         var selectedPage = $(this).val();
//         $.ajax({
//             url: base_url + "/admin/get-legal-content",
//             type: 'GET',
//             data: {
//                 page: selectedPage,
//                 _token: '{{ csrf_token() }}'
//             },
//             success: function (response) {
//                 // Set Summernote description
//                 $('#description').summernote('code', response.description || '');
//                 $('#submitbtn').text(response.description ? 'Update' : 'Submit');
//                 $('#resetbtn').toggleClass('d-none', !!response.description);

//                 // Replace the entire file input to force Dropify reinit
//                 let newInput = `
//                     <input type="file"
//                         data-plugins="dropify"
//                         name="banner_image"
//                         id="banner_image"
//                         size="40"
//                         accept="image/*"
//                         ${response.banner_image ? `data-default-file="${response.banner_image}"` : ''} />
//                 `;
//                 $('.banner_image').html(`
//                     <label for="banner_image" class="form-label">Banner Image</label>
//                     <p class="img-note text-gray mb-1">Note: Image Size-W(1900px)*H(578px)<br>Upload only jpg, png & jpeg files.</p>
//                     ${newInput}
//                 `);

//                 // Reinitialize Dropify on the new input
//                 $('#banner_image').dropify();
//             },


//             error: function (xhr, status, error) {
//                 console.error(error);
//                 $('#submitbtn').text('Submit');
//                 $('#resetbtn').removeClass('d-none');
//             }
//         });
//     });
// });



$(document).ready(function () {
    $('#page_name').change(function () {
        var selectedPage = $(this).val();

        $.ajax({
            url: base_url + "/admin/get-legal-content",
            type: 'GET',
            data: {
                page: selectedPage,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                // === Set Description ===
                const hasDescription = !!response.description;
                $('#description').summernote('code', hasDescription ? response.description : '');
                $('#alt_text_banner').val(response.alt_text_banner);
                $('#submitbtn').text(hasDescription ? 'Update' : 'Submit');
                $('#resetbtn').toggleClass('d-none', hasDescription);

                // === Build Dropify input ===
                let inputHTML = `
                    <input type="file"
                           data-plugins="dropify"
                           name="banner_image"
                           id="banner_image"
                           size="40"
                           accept="image/*"
                           ${response.banner_image ? `data-default-file="${response.banner_image}"` : ''} />
                `;

                $('.banner_image').html(`
                    <label for="banner_image" class="form-label">Banner Image</label>
                    <p class="img-note text-gray mb-1">
                        Note: Image Size-W(1900px)*H(578px)<br>
                        Upload only jpg, png & jpeg files.
                    </p>
                    ${inputHTML}
                `);

                // Re-initialize Dropify
                $('#banner_image').dropify();
            },

            error: function (xhr, status, error) {
                console.error(error);
                $('#submitbtn').text('Submit');
                $('#resetbtn').removeClass('d-none');

                // Optional: Reset fields completely
                $('#description').summernote('code', '');
                let emptyInput = `
                <label for="banner_image" class="form-label">Banner Image</label>
                    <p class="img-note text-gray mb-1">
                        Note: Image Size-W(1900px)*H(578px)<br>
                        Upload only jpg, png & jpeg files.
                    </p>
                    <input type="file"
                        data-plugins="dropify"
                        name="banner_image"
                        id="banner_image"
                        size="40"
                        accept="image/*" />
                `;
                $('.banner_image').html(emptyInput);
                $('#banner_image').dropify();
            }
        });
    });
});



// success: function(response) {
//     //$('#content').val(response.description);
//     if(response.description){

//         $('#description').summernote('code', response.description)
//         $('#submitbtn').text('Update');
//         $('#resetbtn').addClass('d-none');
//         // $('.addbtns').addClass('d-none');
//         // $('.editbtns').removeClass('d-none');
//     }else{
//         $('#description').summernote('code', '')
//         $('#submitbtn').text('Submit');
//         $('#resetbtn').removeClass('d-none');
//         // $('.addbtns').removeClass('d-none');
//         // $('.editbtns').addClass('d-none');

//     }
// },

// $('.addbtns').removeClass('d-none');
// $('.editbtns').addClass('d-none');