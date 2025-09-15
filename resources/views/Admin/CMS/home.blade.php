@section('meta_title')
Home | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">

            <div class="col-12">
                <div class="mb-2 justify-content-between d-flex align-items-center">
                    <h4 class="header-title ">Client Logos</h4>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ url('admin/services-store') }}" method="post" id="form2"
                            enctype="multipart/form-data">

                            <input type="hidden" id="service_id" name="service_id" value="">
                            <div class="row">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="image-uploader col-12">
                                            <div class="image-uploader col-4">
                                                <label for="service_s2_image_path" class="form-label">Upload Logos <span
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

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <button class="btn btn-success" name="form2" type="submit">Submit</button>
                                    <button type="reset" class="btn btn-danger"> Cancel </button>
                                </div>
                                <!-- Bootstrap Switch -->
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
                                    <label class="form-check-label" for="flexSwitchCheckDefault"
                                        id="switchLabel">OFF</label>
                                </div>
                            </div>
                        </form>

                        <!-- Static uploaded logos preview (example only, can be removed or replaced) -->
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
                    </div>
                </div>
            </div>

            
            <div class="col-12">
                <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="mt-0 header-title">Our Work </h4>
                            <a href="{{ url('admin/add-work') }}"
                                class="btn btn-success waves-effect waves-light add-btn"><span class="btn-label"> <i
                                        class="fas fa-plus "></i></span>Add</a>
                        </div>
                <div class="card">
                    <div class="card-body table-responsive department-card">
                        <table id="cims_data_table"
                            class="table table-bordered table-bordered dt-responsiv w-100 ">
                            <thead class="table-light">
                                <tr role="row">
                                    <th style="width: 9%">Sr No</th>
                                    <th>Heading</th>
                                    <th style="width: 5%">Status</th>
                                    <th style="width: 14%">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>John Doe</td>
                                    <td><a href="javascript:void(0)" data-id="9" data-table="blogs"
                                            data-flash="Status Changed Successfully!"
                                            class="change-status fs-3"><i
                                                class="fa fa-toggle-on tgle-on status_button" aria-hidden="true"
                                                title=""></i></a></td>
                                    <td>
                                        <a href="javascript:void;"> <button type="button" data-id="9"
                                                class="btn btn-table-edit" title="Edit"><i
                                                    class="mdi mdi-pencil"></i></button></a>
                                        <a href="javascript:void;" data-id="9" data-table="blogs"
                                            data-flash="Data Deleted Successfully!" class="btn btn-table-delete"
                                            title="Delete"><i class="mdi mdi-trash-can"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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