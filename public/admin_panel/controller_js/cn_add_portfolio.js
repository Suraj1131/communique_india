$(document).ready(function() {
   $('#portfolio_heading,#overview_heading,#architect,#client,#terms,#project_type,#strategy,#section_3_heading,#section_3_quote, #section_3_name').on('input', function () {
        var currentValue = $(this).val();
        $(this).val(capitalizeFirstLetter(currentValue));
    });
    

    
    $('#form1').validate({
            ignore: ".jqte_editor *",
            debug: false,
            rules: {
                category: {
                    required: true,
                    noSpace: true,

                },
                portfolio_heading: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },
                alt_text_banner: {
                    required: true,
                   
                },
                alt_text_portfolio_image: {
                    required: true,
                  
                },
                overview_heading: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },
                slug_url: {
                    required: true,
                    noSpace: true,
                    checkSlugFormat: true,
                     remote: {
                            url: base_url + "/admin/check-portfolio-url-exist",
                            headers: {
                                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                            },
                            type: "post",
                            data: {
                                slug_url: function() {
                                        return $("#slug_url").val();
                                    },
                                    id: function() {
                                        return $("#id").val(); 
                                    }
                                },
                        },
                },
                description_1: {
                    summernoteRequired: true,
                },
                description_2: {
                    summernoteRequired: true,
                },
               
               
                banner_image_path: {
                    required: function(element) {
                        return $(element).data('dropify').settings.defaultFile === '';
                    },
                    checkFileType: true,
                    checkFileSize: true,
                },
                portfolio_image_path: {
                    required: function(element) {
                        return $(element).data('dropify').settings.defaultFile === '';
                    },
                    checkFileType: true,
                    checkFileSize: true,
                },
                // architect: {
                //     required: true,
                //     noSpace: true,
                //     charLength: true,
                // },
                client: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },
                terms: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },
                project_type: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },
                strategy: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },
                date: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },

            },
            messages: {
                category: {
                    required: "Portfolio category required.",
                },
                alt_text_banner: {
                    required: 'Alt Text required.',
                   
                },
                alt_text_portfolio_image: {
                    required: 'Alt text required.',
                  
                },
                portfolio_heading: {
                   required: "Portfolio heading required.",
               },
                overview_heading: {
                    required: "Portfolio overview heading required.",
                },
                slug_url: {
                    required: "Portfolio slug URL required.",
                    remote: "Slug URL already exist."
                },
                description_1: {
                    summernoteRequired: "Portfolio description 1 required.",
                },
                description_2: {
                    summernoteRequired: "Portfolio description 2 required.",
                },
                banner_image_path: {
                    required: "Portfolio banner image required.",
                },
                portfolio_image_path: {
                    required: "Portfolio image required.",
                },
                // architect: {
                //     required: "Portfolio architect required.",
                // },
                client: {
                    required: "Portfolio client required.",
                },
                terms: {
                    required: "Portfolio terms required.",
                },
                project_type: {
                    required: "Portfolio project type required.",
                },
                strategy: {
                    required: "Portfolio strategy required.",
                },
                date: {
                    required: "Portfolio date required.",
                },
                
            },
            errorElement: "span",

            errorPlacement: function(error, element) {
                  if (element.attr("name") == "description_1") {
                    error.addClass("text-danger");
                    error.insertAfter($(".description_1"));
                } else if (element.attr("name") == "description_2") {
                    error.addClass("text-danger");
                    error.insertAfter($(".description_2"));
                } else if (element.attr("name") == "banner_image_path") {
                    error.addClass("text-danger");
                    error.insertAfter($(".banner_image_path"));
                } else if (element.attr("name") == "portfolio_image_path") {
                    error.addClass("text-danger");
                    error.insertAfter($(".portfolio_image_path"));
                } else {
                    error.addClass("text-danger");
                    error.insertAfter(element);
                }
            },

          

    });

    // $('#form2').validate({
    //         ignore: ".jqte_editor *",
    //         debug: false,
    //         rules: {
    //             contact_heading: {
    //                 required: true,
    //                 noSpace: true,
    //             },
    //             contact_sub_heading: {
    //                 required: true,
    //                 noSpace: true,
    //             },
    //             contact_description: {
    //                 required: true,
    //                 noSpace: true,
    //             },
    //             opening_hr: {
    //                 required: true,
    //                 noSpace: true,
    //             },
    //             closing_time: {
    //                 required: true,
    //                 noSpace: true,
    //             },
    //             email: {
    //                 required: true,
    //                 noSpace: true,
    //                 valid_email: true,
    //             },
    //             mobile: {
    //                 required: true,
                    
    //             },
    //             map_link: {
    //                 required: true,
    //                 validUrl: true,
    //             },
    //             address: {
    //                 required: true,
    //             },

    //         },
    //         messages: {
    //             contact_heading: {
    //                 required: "General settings contact heading required.",
    //             },
    //             contact_sub_heading: {
    //                 required: "General settings contact sub heading required.",
    //             },
    //             contact_description: {
    //                 required: "General settings contact description required.",
    //             },
    //             email: {
    //                 required: "General settings contact email required.",
    //             },
    //             mobile: {
    //                 required: "General settings contact mobile number required.",
    //             },
    //             map_link: {
    //                 required: "General settings contact map url required.",
    //             },
    //             address: {
    //                 required: "General settings contact address required.",
    //             },
    //             closing_time: {
    //                 required: "General settings contact clossing required.",
    //             },
    //             opening_hr: {
    //                 required: "General settings contact opening time required.",
    //             },
    //         },
    //         errorElement: "span",

    //         errorPlacement: function(error, element) {
    //                if (element.attr("name") == "section_1_image_path") {
    //                 error.addClass("text-danger");
    //                 error.insertAfter($(".section_1_image_path"));
    //             } else if (element.attr("name") == "section_1_description") {
    //                 error.addClass("text-danger");
    //                 error.insertAfter($(".section_1_description"));
    //             } else {
    //                 error.addClass("text-danger");
    //                 error.insertAfter(element);
    //             }
    //         },

    //         onkeyup: function(element) {
    //             $(element).valid();
    //         },

    //         onfocusout: function(element) {
    //                 $(element).valid();
    //         },
          

    // });
   

    $('#form3').validate({
            ignore: ".jqte_editor *",
            debug: false,
            rules: {
                section_3_heading: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },
                alt_text_section3_video_image: {
                    required: true,
                   
                },
                section_3_description: {
                    summernoteRequired: true,
                },
                section_3_quote: {
                    required: true,
                    noSpace: true,
                },
                section_3_name: {
                    required: true,
                    noSpace: true,
                    charLength: true,
                },
                section_3_video_path: {
                    required: function(element) {
                        return $(element).data('dropify').settings.defaultFile === '';
                    },
                    checkFileType: true,
                    checkFileSize: true,
                },
                section_3_video_yt_path: {
                    required: true,
                    noSpace: true,
                    youtubeUrl: true,
                },
                
            },
             messages: {
                section_3_heading: {
                    required: "Portfolio section 3 heading required.",
                },
                
                section_3_description: {
                   summernoteRequired: "Portfolio section 3 description required.",
               },
                section_3_quote: {
                    required: "Portfolio section 3 quote required.",
                },
                section_3_name: {
                    required: "Portfolio section 3 name required.",
                },
                section_3_video_path: {
                    required: "Portfolio section 3 video image required.",
                },
                section_3_video_yt_path: {
                    required: "Portfolio section 3 youtube URL required.",
                },
                
            },
           
            errorElement: "span",

            errorPlacement: function(error, element) {
               
                if (element.attr("name") == "section_3_description") {
                    error.addClass("text-danger");
                    error.insertAfter($(".section_3_description"));
                } else if (element.attr("name") == "section_3_video_path") {
                    error.addClass("text-danger");
                    error.insertAfter($(".section_3_video_path"));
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


    $(".rst1").click(function(){
        $('#description_1').summernote('code', '');
        $('#description_2').summernote('code', '');
        var drEvent1 = $('#portfolio_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input
        var drEvent2 = $('#banner_image_path').dropify().data('dropify');
        drEvent2.resetPreview(); // Reset the Dropify preview
        drEvent2.clearElement(); // Clear the Dropify input

    });
   
    $(".rst2").click(function(){
        // $('.summernote').summernote('code', '');
        $('#section_3_description').summernote('code', '');
        var drEvent1 = $('#section_3_video_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
   
});
        






function deleteClientLogo(client_logo_id) {

    if (client_logo_id != "") {
        if (confirm("Do you really want to delete this image ?")) {
            $.ajax({
                url: base_url + "/admin/portfolio-image-delete",

                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
                type: "POST",
                data: {
                    id: client_logo_id
                },
                success: function(response) {
                    if (response.status == 200) {
                        $('#img_div_' + client_logo_id).css('display', 'none');

                        toastr.options = {
                            "positionClass": "toast-bottom-right",
                            "timeOut": "5000",
                        };

                        toastr.success(response.message);


                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(response) {
                    console.log("Error:", response);
                },
            });
        }
    }
}
 

const imageInput = document.getElementById('imageInput');
const previewContainer = document.getElementById('preview');
const form = document.getElementById('form2');
const realFileInputs = document.getElementById('realFileInputs');
const resetBtn = document.getElementById('reset_button');

let selectedFiles = []; // Array of { file, altTextInput }

const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
const maxSize = 2 * 1024 * 1024; // 2MB


imageInput.addEventListener('change', function () {
    const files = Array.from(this.files);

    files.forEach(file => {
        // Validate type
        if (!allowedTypes.includes(file.type)) {
            alert(`File type ${file.type} is not allowed.`);
            return;
        }

        // Validate size
        if (file.size > maxSize) {
            alert(`File "${file.name}" exceeds 2MB limit.`);
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            const previewBox = document.createElement('div');
            previewBox.className = 'preview-box';

            const img = document.createElement('img');
            img.src = e.target.result;
            img.alt = 'preview';

            const removeIcon = document.createElement('i');
            removeIcon.className = 'mdi mdi-close-circle remove-icon';

            // Input for Alt Text
            const label = document.createElement('label');
            label.className = 'form-label required-field mt-2';
            label.textContent = `Alt Text for ${file.name}`;

            const altInput = document.createElement('input');
            altInput.type = 'text';
            altInput.className = 'form-control alt-text-input';
            altInput.name = 'alt_texts[]';
            altInput.placeholder = 'Enter Alt Text';

            removeIcon.addEventListener('click', () => {
                const index = selectedFiles.findIndex(f => f.altInput === altInput);
                if (index !== -1) {
                    selectedFiles.splice(index, 1);
                }
                previewBox.remove();
            });

            previewBox.appendChild(img);
            previewBox.appendChild(removeIcon);
            previewBox.appendChild(label);
            previewBox.appendChild(altInput);

            previewContainer.appendChild(previewBox);

            selectedFiles.push({ file, altInput });
        };

        reader.readAsDataURL(file);
    });

    this.value = ''; // Reset to allow re-selection of same files
});

// Reset button
resetBtn.addEventListener('click', function () {
    selectedFiles = [];
    previewContainer.innerHTML = '';
    realFileInputs.innerHTML = '';
    form.reset();
    $(form).validate().resetForm(); // If using jQuery Validate
});

// Form submit
form.addEventListener('submit', function (e) {
    realFileInputs.innerHTML = '';

    if (selectedFiles.length === 0) {
        alert("Please select at least one image.");
        e.preventDefault();
        return;
    }

    let hasEmptyAlt = false;

    selectedFiles.forEach(({ file, altInput }, index) => {
        if (!altInput.value.trim()) {
            altInput.classList.add('is-invalid');
            hasEmptyAlt = true;
        } else {
            altInput.classList.remove('is-invalid');
        }
    });

    if (hasEmptyAlt) {
        alert("Please provide Alt Text for all images.");
        e.preventDefault();
        return;
    }

    selectedFiles.forEach(({ file }, index) => {
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);

        const fileInput = document.createElement('input');
        fileInput.type = 'file';
        fileInput.name = 'portfolio_s2_image_path[]';
        fileInput.files = dataTransfer.files;
        fileInput.style.display = 'none';

        realFileInputs.appendChild(fileInput);
    });
});