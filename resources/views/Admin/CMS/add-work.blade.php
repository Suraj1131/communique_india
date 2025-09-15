@extends('Admin.Layouts.layout')
@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="col-12">
                <div class="mb-1 justify-content-between d-flex align-items-center">
                    <h4 class="header-title">Work Details</h4>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary waves-effect waves-light add-btn"><span class="btn-label"> <i class="fas fa-long-arrow-alt-left"></i></span>Back</a>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="#" method="post" enctype="multipart/form-data" id="form2">
                            <input type="hidden" class="form-control" id="id" name="id" value="" />

                            <div class="row">
                                <div class="mb-2 col-12">
                                    <div class="row">
                                        <!-- Left side (Heading + Description) -->
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="col-md-6 mb-2">
                                                    <label for="section_1_heading" class="form-label required-field">Heading 1</label>
                                                    <input type="text" class="form-control" id="section_1_heading" name="section_1_heading" value="" />
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label for="section_1_sub_heading" class="form-label required-field"> Heading 2</label>
                                                    <input type="text" class="form-control" id="section_1_sub_heading" name="section_1_sub_heading" value="" />
                                                </div>
                                                <div class="col-md-12 section_1_description">
                                                    <label for="section_1_description" class="form-label required-field">Description</label>
                                                    <textarea rows="5" class="form-control summernote" id="section_1_description" name="section_1_description"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right side (Images) -->
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-12 mb-0 mt-2 section_1_center_image_path">
                                                    <label for="section_1_center_image_path" class="form-label required-field"> Image</label>
                                                    <input
                                                        type="file"
                                                        data-plugins="dropify"
                                                        name="section_1_center_image_path"
                                                        id="section_1_center_image_path"
                                                        size="40"
                                                        accept="image/*"
                                                        data-default-file="" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Three Columns Section -->
                            <div class="row my-2" id="cardContainer">
                                <!-- First Card -->
                                <div class="col-lg-4">
                                    <div class="card position-relative">
                                        <div class="card-body">
                                            <!-- Plus Button -->
                                            <button type="button" class="btn btn-success btn-sm position-absolute top-0 end-0 mx-2 my-1 add-card">+</button>

                                            <div class="mb-2">
                                                <label for="s1_c1_heading" class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" name="s1_c1_heading[]" value="" />
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label required-field">Count</label>
                                                <input type="text" class="form-control" name="s1_c1_count[]" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="image-uploader col-12">
                                            <div class="image-uploader col-4">
                                                <label for="service_s2_image_path" class="form-label">Upload Images <span
                                                        class="text-danger fw-bold">*</span></label><br>
                                                <p class="img-note text-gray mb-1">Note: Image
                                                    Size-W(447px)*H(332px) <br> Upload only jpg, png & svg files.</p>
                                                <input type="file" name="service_s2_image_path[]"
                                                    id="imageInput" multiple accept="image/*">
                                                <span
                                                    class="text-danger"><b><!-- Error message here if needed --></b></span>
                                            </div>

                                            <div id="preview" class="preview-container"></div>
                                            <div id="realFileInputs"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div style="position: relative; display: inline-block; margin-right:10px" id="img_div_1">
                            <img class="preview-box" src="{{ URL::asset('package_assets/images/login-bg.jpg') }}"
                                alt="Client Logo">
                            <span class="remove-icon" onclick="deleteClientLogo(1)">&times;</span>
                        </div>
                        <div style="position: relative; display: inline-block; margin-right:10px" id="img_div_2">
                            <img class="preview-box" src="{{ URL::asset('package_assets/images/login-bg2.jpg') }}"
                                alt="Client Logo">
                            <span class="remove-icon" onclick="deleteClientLogo(2)">&times;</span>
                        </div>

                            <!-- Buttons + Switch -->
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div>
                                    <button class="btn btn-success" name="form2" type="submit">Submit</button>
                                    <button type="reset" class="btn btn-danger rst2">Cancel</button>
                                </div>


                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>
    </div>







</div>
</div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 200
        });
    });
</script>
<script>
    const container = document.getElementById("cardContainer");

    // Add new card
    container.addEventListener("click", function(e) {
        if (e.target.classList.contains("add-card")) {
            const col = document.createElement("div");
            col.className = "col-lg-4";

            col.innerHTML = `
        <div class="card position-relative">
          <div class="card-body">
            <!-- Minus Button -->
            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 mx-2 my-1 remove-card">-</button>

            <div class="mb-2">
              <label class="form-label required-field">Heading</label>
              <input type="text" class="form-control" name="s1_c1_heading[]" value="" />
            </div>
            <div class="mb-2">
              <label class="form-label required-field">Count</label>
              <input type="text" class="form-control" name="s1_c1_count[]" />
            </div>
          </div>
        </div>
      `;
            container.appendChild(col);
        }

        // Remove card
        if (e.target.classList.contains("remove-card")) {
            e.target.closest(".col-lg-4").remove();
        }
    });
</script>
<script>
    const imageInput = document.getElementById('imageInput');
    const previewContainer = document.getElementById('preview');
    const form = document.getElementById('collaborationform');
    const realFileInputs = document.getElementById('realFileInputs');
    const resetBtn = document.getElementById('reset_button');

    let selectedFiles = [];

    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    const maxSize = 2 * 1024 * 1024; // 2MB
    // const maxFiles = 5;

    imageInput.addEventListener('change', function() {
        Array.from(this.files).forEach(file => {
            // Check total count
            // if (selectedFiles.length >= maxFiles) {
            //   alert(`You can only upload up to ${maxFiles} images.`);
            //   return;
            // }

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

            selectedFiles.push(file);

            const reader = new FileReader();
            reader.onload = function(e) {
                const box = document.createElement('div');
                box.className = 'preview-box';

                box.innerHTML = `
            <img src="${e.target.result}" alt="preview">
            <i class="mdi mdi-close-circle remove-icon"></i>
          `;

                box.querySelector('.remove-icon').addEventListener('click', () => {
                    const index = Array.from(previewContainer.children).indexOf(box);
                    selectedFiles.splice(index, 1);
                    box.remove();
                });

                previewContainer.appendChild(box);
            };
            reader.readAsDataURL(file);
        });

        this.value = '';
    });

    // Reset functionality
    resetBtn.addEventListener('click', function() {
        // Clear selected files and previews
        selectedFiles = [];
        previewContainer.innerHTML = '';
        realFileInputs.innerHTML = '';

        // Clear any validation errors
        form.reset();
        $(form).validate().resetForm(); // Reset validation states
    });




    form.addEventListener('submit', function(e) {
        // Clear old inputs
        realFileInputs.innerHTML = '';

        if (selectedFiles.length === 0) {
            alert("Please select at least one image.");
            e.preventDefault(); // prevent submission
            return;
        }

        selectedFiles.forEach((file, index) => {
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);

            const input = document.createElement('input');
            input.type = 'file';
            input.name = 'collaboration_logo_img_path[]';
            input.files = dataTransfer.files;
            input.style.display = 'none';

            realFileInputs.appendChild(input);
        });
    });
</script>
<script src="{{ URL::asset('admin_panel/controller_js/cn_home.js') }}"></script>
@endsection