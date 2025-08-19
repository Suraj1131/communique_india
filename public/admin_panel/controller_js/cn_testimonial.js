$(function () {
    var table = $('#cims_data_table').DataTable({
        processing: true,
        serverSide: true,

        ajax: base_url + "/admin/testimonial-list",
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex'
        },

        {
            data: 'testimonial_name',
            name: 'testimonial_name',
            searchable: true
        },
        {
            data: 'testimonial_location',
            name: 'testimonial_location',
            searchable: true
        },
        {
            data: 'testimonial_description',
            name: 'testimonial_description',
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
    $('#banner_heading,#section_1_heading,#section_1_sub_heading,#testimonial_name,#testimonial_location,#testimonial_description,#testimonial_rating').on('input', function () {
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
                required: "Testimonial banner heading required.",
            },

            banner_image_path: {
                required: "Testimonial banner image required.",
            },
             alt_text_banner: {
                required: 'Please enter alt text.',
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
            section_1_yt_url: {
                required: true,
                noSpace: true,
                youtubeUrl: true,
            },
            section_1_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            alt_text_section1_image: {
                required: true,
            },

        },
        messages: {
            section_1_heading: {
                required: "Testimonial section 1 heading required.",
            },
            section_1_sub_heading: {
                required: "Testimonial section 1 sub heading required.",
            },
            section_1_yt_url: {
                required: "Testimonial section 1 youtube URL required.",
            },
            section_1_image_path: {
                required: "Testimonial section 1 banner image required.",
            },
            alt_text_section1_image: {
                required: 'Alt text required',
            },
        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "section_1_image_path") {
                error.addClass("text-danger");
                error.insertAfter($(".section_1_image_path"));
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


    $('#form3').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            testimonial_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            testimonial_location: {
                required: true,
                noSpace: true,
            },
            testimonial_description: {
                required: true,
                noSpace: true,
            },
            testimonial_rating: {
                required: true,
                noSpace: true,
                charLength: true,
            },
            testimonial_profile_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
             alt_text_profile_image: {
                required: true,
            },
        },
        messages: {
            testimonial_name: {
                required: "Testimonial name required.",
            },
            testimonial_location: {
                required: "Testimonial location required.",
            },
            testimonial_description: {
                required: "Testimonial description required.",
            },
            testimonial_rating: {
                required: "Testimonial rating required.",
            },
            testimonial_profile_image_path: {
                required: "Testimonial profile image required.",
            },
            alt_text_banner: {
                required: 'Enter alt text for profile image.',
            },
        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "testimonial_profile_image_path") {
                error.addClass("text-danger");
                error.insertAfter($(".testimonial_profile_image_path"));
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
        var drEvent1 = $('#banner_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
    $(".rst2").click(function () {
        var drEvent1 = $('#section_1_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });
    $(".rst3").click(function () {
        var drEvent1 = $('#testimonial_profile_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });

    $(".rst4").click(function () {
        $('.summernote').summernote('code', '');
        // $('#long_description').summernote('code', '');
        var drEvent1 = $('#support_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input

    });

});


function deleteClientLogo(client_logo_id) {

    if (client_logo_id != "") {
        if (confirm("Do you really want to delete this image ?")) {
            $.ajax({
                url: base_url + "/admin/testimonial-client-delete",

                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
                type: "POST",
                data: {
                    id: client_logo_id
                },
                success: function (response) {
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
                error: function (response) {
                    console.log("Error:", response);
                },
            });
        }
    }
}
    
const imageInput = document.getElementById('imageInput');
const previewContainer = document.getElementById('preview');
const form = document.getElementById('form4');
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
        fileInput.name = 'testimonial_client_image_path[]';
        fileInput.files = dataTransfer.files;
        fileInput.style.display = 'none';

        realFileInputs.appendChild(fileInput);
    });
});