
$(function () {
    const serviceId = $('#id').val(); // ensure this input exists and has the correct value
    const table = $('#cims_data_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: base_url + "/admin/services-faq-list",
            type: 'POST',
            data: {
                service_id: serviceId,
                _token: $('meta[name="csrf-token"]').attr('content') // add CSRF token if required
            }
        },
        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'faq_question',
                name: 'faq_question',
                searchable: false
            },
            {
                data: 'faq_answer',
                name: 'faq_answer',
                searchable: false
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
            }
        ]
    });

    // Reload function for external triggers
    window.reloadFaqTable = function () {
        table.ajax.reload(null, false); // false = keep current pagination
    };
});


$(document).ready(function () {
    $('#service_name,#faq_heading,#faq_description,#faq_question,#faq_answer').on('input', function () {
        var currentValue = $(this).val();
        $(this).val(capitalizeFirstLetter(currentValue));
    });



    $('#form1').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            service_name: {
                required: true,
                noSpace: true,
                charLength: true,
            },
             alt_text: {
                required: true,
            },
             alt_text_banner: {
                required: true,
            },
            slug_url: {
                required: true,
                noSpace: true,
                checkSlugFormat: true,
                remote: {
                    url: base_url + "/admin/check-service-url-exist",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                    type: "post",
                    data: {
                        slug_url: function () {
                            return $("#slug_url").val();
                        },
                        id: function () {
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
            "key_point[]": {
                required: true,
                noSpace: true,
            },
            banner_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,
            },
            service_image_path: {
                required: function (element) {
                    return $(element).data('dropify').settings.defaultFile === '';
                },
                checkFileType: true,
                checkFileSize: true,

            },


        },
        messages: {
            service_name: {
                required: "Service name required.",
            },
             alt_text: {
                required: 'Service alt text required',
            },
             alt_text_banner: {
                required: 'Banner alt text required',
            },
            slug_url: {
                required: "Service slug URL required.",
                remote: "Slug URL already exist."
            },
            description_1: {
                summernoteRequired: "Service description 1 required.",
            },
            description_2: {
                summernoteRequired: "Service description 2 required.",
            },
            "key_point[]": {
                required: "Service key point required.",
            },
            key_point: {
                required: "Service key point required.",
            },
            banner_image_path: {
                required: "Service banner image required.",
            },
            service_image_path: {
                required: "Service image required.",
            },

        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            if (element.attr("name") == "description_1") {
                error.addClass("text-danger");
                error.insertAfter($(".description_1"));
            } else if (element.attr("name") == "description_2") {
                error.addClass("text-danger");
                error.insertAfter($(".description_2"));
            } else if (element.attr("name") == "banner_image_path") {
                error.addClass("text-danger");
                error.insertAfter($(".banner_image_path"));
            } else if (element.attr("name") == "service_image_path") {
                error.addClass("text-danger");
                error.insertAfter($(".service_image_path"));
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
            faq_heading: {
                required: true,
                charLength: true,
            },
            faq_description: {
                required: true,
            },
        },
        messages: {
            faq_heading: {
                required: "Service FAQ heading required.",
            },
            faq_description: {
                required: "Service FAQ description required.",
            },
        },

        errorElement: "span",

        errorPlacement: function (error, element) {

            if (element.attr("name") == "faq_description") {
                error.addClass("text-danger");
                error.insertAfter($(".faq_description"));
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

    $('#form4').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            faq_question: {
                required: true,
                // validUrl: true,
            },
            faq_answer: {
                required: true,
            },
        },
        messages: {
            faq_question: {
                required: "Service FAQ question required.",
            },
            faq_answer: {
                required: "Service FAQ answer required.",
            },
        },

        errorElement: "span",

        errorPlacement: function (error, element) {

            // if (element.attr("name") == "faq_answer") {
            //     error.addClass("text-danger");
            //     error.insertAfter($(".faq_answer"));
            // } else {
            error.addClass("text-danger");
            error.insertAfter(element);
            // }
        },

        onkeyup: function (element) {
            $(element).valid();
        },

        onfocusout: function (element) {
            $(element).valid();
        },

    });


    $(".rst1").click(function () {
        $('#description_1').summernote('code', '');
        $('#description_2').summernote('code', '');
        var drEvent1 = $('#banner_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input
        var drEvent2 = $('#service_image_path').dropify().data('dropify');
        drEvent2.resetPreview(); // Reset the Dropify preview
        drEvent2.clearElement(); // Clear the Dropify input

    });


});








function deleteClientLogo(client_logo_id) {

    if (client_logo_id != "") {
        if (confirm("Do you really want to delete this image ?")) {
            $.ajax({
                url: base_url + "/admin/service-image-delete",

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



// const imageInput = document.getElementById('imageInput');
// const previewContainer = document.getElementById('preview');
// const form = document.getElementById('form2');
// const realFileInputs = document.getElementById('realFileInputs');
// const resetBtn = document.getElementById('reset_button');

// let selectedFiles = [];

// const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
// const maxSize = 2 * 1024 * 1024; // 2MB
// // const maxFiles = 5;

// imageInput.addEventListener('change', function () {
//     Array.from(this.files).forEach(file => {
//         // Check total count
//         // if (selectedFiles.length >= maxFiles) {
//         //   alert(`You can only upload up to ${maxFiles} images.`);
//         //   return;
//         // }

//         // Validate type
//         if (!allowedTypes.includes(file.type)) {
//             alert(`File type ${file.type} is not allowed.`);
//             return;
//         }

//         // Validate size
//         if (file.size > maxSize) {
//             alert(`File "${file.name}" exceeds 2MB limit.`);
//             return;
//         }

//         selectedFiles.push(file);

//         const reader = new FileReader();
//         reader.onload = function (e) {
//             const box = document.createElement('div');
//             box.className = 'preview-box';

//             box.innerHTML = `
//             <img src="${e.target.result}" alt="preview">
//             <i class="mdi mdi-close-circle remove-icon"></i>
//           `;

//             box.querySelector('.remove-icon').addEventListener('click', () => {
//                 const index = Array.from(previewContainer.children).indexOf(box);
//                 selectedFiles.splice(index, 1);
//                 box.remove();
//             });

//             previewContainer.appendChild(box);
//         };
//         reader.readAsDataURL(file);
//     });

//     this.value = '';
// });

// // Reset functionality
// resetBtn.addEventListener('click', function () {
//     // Clear selected files and previews
//     selectedFiles = [];
//     previewContainer.innerHTML = '';
//     realFileInputs.innerHTML = '';

//     // Clear any validation errors
//     form.reset();
//     $(form).validate().resetForm();  // Reset validation states
// });




// form.addEventListener('submit', function (e) {
//     // Clear old inputs
//     realFileInputs.innerHTML = '';

//     if (selectedFiles.length === 0) {
//         alert("Please select at least one image.");
//         e.preventDefault(); // prevent submission
//         return;
//     }

//     selectedFiles.forEach((file, index) => {
//         const dataTransfer = new DataTransfer();
//         dataTransfer.items.add(file);

//         const input = document.createElement('input');
//         input.type = 'file';
//         input.name = 'service_s2_image_path[]';
//         input.files = dataTransfer.files;
//         input.style.display = 'none';

//         realFileInputs.appendChild(input);
//     });
// });



// document.addEventListener('DOMContentLoaded', function () {
//     const keypointsContainer = document.getElementById('keypoints-container');

//     keypointsContainer.addEventListener('click', function (e) {
//         // Add keypoint
//         if (e.target.classList.contains('add-keypoint')) {
//             const newInput = document.createElement('div');
//             newInput.classList.add('d-flex', 'align-items-center', 'mb-2');
//             newInput.innerHTML = `
//                     <input type="text" class="form-control me-2" name="key_point[]" placeholder="Enter Key Point">
//                     <button type="button" class="btn btn-danger btn-sm remove-keypoint">−</button>
//                 `;
//             keypointsContainer.appendChild(newInput);
//         }

//         // Remove keypoint
//         if (e.target.classList.contains('remove-keypoint')) {
//             e.target.closest('div').remove();
//         }
//     });
// });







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
        fileInput.name = 'service_s2_image_path[]';
        fileInput.files = dataTransfer.files;
        fileInput.style.display = 'none';

        realFileInputs.appendChild(fileInput);
    });
});

// Keypoints logic
document.addEventListener('DOMContentLoaded', function () {
    const keypointsContainer = document.getElementById('keypoints-container');

    keypointsContainer.addEventListener('click', function (e) {
        if (e.target.classList.contains('add-keypoint')) {
            const newInput = document.createElement('div');
            newInput.classList.add('d-flex', 'align-items-center', 'mb-2');
            newInput.innerHTML = `
                <input type="text" class="form-control me-2" name="key_point[]" placeholder="Enter Key Point">
                <button type="button" class="btn btn-danger btn-sm remove-keypoint">−</button>
            `;
            keypointsContainer.appendChild(newInput);
        }

        if (e.target.classList.contains('remove-keypoint')) {
            e.target.closest('div').remove();
        }
    });
});
