@section('meta_title')
    Add Services | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')
    <style>
        .table>:not(caption)>*>* {
            white-space: normal !important;
        }
    </style>
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">{{ !empty($Services) ? 'Edit' : 'Add' }} Services</h4>
                            <a href="{{ url('admin/services') }}" class="btn btn-secondary waves-effect waves-light add-btn"><span
                                    class="btn-label"> <i class="fas fa-long-arrow-alt-left"></i></span>Back</a>
                        </div>
                        <div class="card department-card">
                            <div class="card-body">
                                <form action="{{ url('admin/services-store') }}" method="post"
                                    enctype="multipart/form-data" id="form1">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Services->id) ? $Services->id : '' }}">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <label for="service_name" class="form-label required-field">Service Name</label>
                                                    <input type="text" class="form-control" id="service_name" name="service_name"
                                                        value="{{ !empty($Services->service_name) ? $Services->service_name : '' }}">
                                                        @if ($errors->has('service_name'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('service_name') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <label for="slug_url" class="form-label required-field">Slug URL</label>
                                                    <input type="text" class="form-control" id="slug_url" name="slug_url"
                                                        value="{{ !empty($Services->slug_url) ? $Services->slug_url : '' }}">
                                                        @if ($errors->has('slug_url'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('slug_url') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="mt-2 col-12 description_1">
                                                    <label for="description_1" class="form-label required-field">Description 1</label>
                                                    <textarea type="text" rows="5" class="form-control summernote" id="description_1" name="description_1" value="">{{ !empty($Services->description_1) ? $Services->description_1 : '' }}</textarea>
                                                    @if ($errors->has('description_1'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('description_1') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 description_2">
                                                    <label for="description_2" class="form-label required-field">Description 2</label>
                                                    <textarea type="text" rows="5" class="form-control summernote" id="description_2" name="description_2" value="">{{ !empty($Services->description_2) ? $Services->description_2 : '' }}</textarea>
                                                    @if ($errors->has('description_2'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('description_2') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                {{-- <div class="mb-2 col-12">
                                                <label class="form-label">Key Points <span
                                                        class="text-danger fw-bold">*</span></label>
                                                <div id="keypoints-container">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <input type="text" class="form-control me-2" name="key_point[]"
                                                            placeholder="Enter Key Point">
                                                        <button type="button"
                                                            class="btn btn-success btn-sm add-keypoint">+</button>
                                                    </div>
                                                </div>
                                            </div> --}}

                                            <div class="mt-2 col-12">
                                                <label class="form-label">Key Points <span class="text-danger fw-bold">*</span></label>
                                                <div id="keypoints-container">
                                                    @if(!empty($Services->key_point))
                                                        @foreach(json_decode($Services->key_point, true) as $index => $point)
                                                            <div class="d-flex align-items-center mb-2">
                                                                <input type="text" class="form-control me-2" name="key_point[]" value="{{ $point }}" placeholder="Enter Key Point">
                                                                @if($index == 0)
                                                                    <button type="button" class="btn btn-success btn-sm add-keypoint">+</button>
                                                                @else
                                                                    <button type="button" class="btn btn-danger btn-sm remove-keypoint">−</button>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="d-flex align-items-center mb-2">
                                                            <input type="text" class="form-control me-2" name="key_point[]" placeholder="Enter Key Point">
                                                            <button type="button" class="btn btn-success btn-sm add-keypoint">+</button>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            </div>

                                            


                                        </div>
                                        <div class="col-4 add-ticket-image-upload">
                                            <div class="mt-0 banner_image_path">
                                                <p class="mb-1 required-field">Card/Banner Image </p>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(1900px)*H(578px) <br> Upload only jpg, png & svg files.</p>
                                                <input type="file" data-plugins="dropify" name="banner_image_path" id="banner_image_path"
                                                    size="40" accept="image/*"
                                                    data-default-file="{{ !empty($Services->banner_image_path) && Storage::exists($Services->banner_image_path) ? url('/') . Storage::url($Services->banner_image_path) : '' }}" />
                                                    @if ($errors->has('banner_image_path'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('banner_image_path') }}</b></span>
                                                    @endif

                                            </div>
                                            <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" name="alt_text_banner" class="form-control" placeholder="Enter Alt Text" value="{{ !empty($Services->alt_text_banner) ? $Services->alt_text_banner : '' }}">
                                            </div>
                                            <div class="mt-2 service_image_path">
                                                <p class="mb-1 required-field"> Service Image </p>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(919px)*H(565px) <br> Upload only jpg, png & svg files.</p>
                                                <input type="file" data-plugins="dropify" name="service_image_path" id="service_image_path"
                                                    size="40" accept="image/*"
                                                    data-default-file="{{ !empty($Services->service_image_path) && Storage::exists($Services->service_image_path) ? url('/') . Storage::url($Services->service_image_path) : '' }}" />
                                                    @if ($errors->has('service_image_path'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('service_image_path') }}</b></span>
                                                    @endif

                                            </div>
                                            <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text" value="{{ !empty($Services->alt_text) ? $Services->alt_text : '' }}">
                                            </div>
                                            
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                            <div>
                                                <input type="hidden" name="form1" value="1">
                                                <button class="btn btn-success" type="submit">{{ !empty($Services) ? 'Update' : 'Submit' }}</button>
                                                @if (empty($Services))<button type="reset" class="btn btn-danger rst1"> Cancel </button>@endif
                                            </div>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Images</h4>
                        </div>
                        <div class="card">
                            {{-- <div class="card-body">
                                <form action="{{ url('admin/services-store') }}" method="post" id="form2"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" id="service_id" name="service_id" value="">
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

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <button class="btn btn-success" name="form2" type="submit">Submit</button>
                                                <button type="reset" class="btn btn-danger"> Cancel </button>
                                            </div>
                                            <!-- Bootstrap Switch -->
                                        {{-- <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">OFF</label>
                                        </div> --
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
                            </div> --}}
                            <div class="card-body">
                                <form action="{{ url('admin/services-store') }}" method="post" id="form2" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id"
                                        name="id" value="{{ !empty($Services->id) ? $Services->id : '' }}">
                                    
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="image-uploader col-12">
                                                <div class="image-uploader col-4">
                                                    <label for="imageInput" class="form-label">Upload Logo Images <span class="text-danger fw-bold">*</span></label><br>
                                                    <p class="img-note text-gray mb-1">Note: Image Size-W(150px)*H(150px)</p>
                                                    <input type="file" name="service_s2_image_path[]"  id="imageInput" multiple accept="image/*">
                                                    @if($errors->has('service_s2_image_path'))
                                                    <span class="text-danger"><b>{{ $errors->first('service_s2_image_path') }}</b></span>
                                                    @endif
                                                </div>
                                                    <div id="preview" class="preview-container">    
                                                    </div>
                                                
                                                    <div id="realFileInputs"></div>
                                                    
                                                </div>
                                            </div>
                                        </div> 

                                        
                                    </div>
                                   <input type="hidden" name="form2" value="1">
                                    <button type="submit" id="submit_btn"  class="btn btn-success mb-2"> {{ !empty($ServiceImagesLogo)&&$ServiceImagesLogo->count()>0  ? 'Update' : 'Submit' }} </button>
                                     <button type="reset" class="btn btn-danger mb-2" id="reset_button"> Cancel </button> 
                                </form>

                                    @if (!empty($ServiceImagesLogo)&&$ServiceImagesLogo->count()>0 )
                                        @foreach ($ServiceImagesLogo as $ServiceImages)
                                            <div style="position: relative; display: inline-block; margin-right:10px" id="img_div_{{$ServiceImages->id}}">
                                                <img class="preview-box" src="{{ !empty($ServiceImages->service_s2_image_path)  ? url('/').Storage::url($ServiceImages->service_s2_image_path) : asset('/front/images/about-us-img-1.jpg') }}" alt="{{!empty($ServiceImages->service_s2_image_name)?$ServiceImages->service_s2_image_name:''}}">
                                                {{-- <span class="remove-icon" onclick="deleteClientLogo({{$ServiceImages->id}})">&times;</span> --}}
                                                <i class="mdi mdi-close-circle remove-icon" onclick="deleteClientLogo({{$ServiceImages->id}})"></i>
                                                <div class="mb-2">
                                                <p for="meta_title" class="form-label">Alt Text: <strong>

                                                    {{!empty($ServiceImages->alt_text)?$ServiceImages->alt_text:'not available'}}

                                                </strong></p>
                                            </div>
                                            </div>
                                        @endforeach
                                    @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">FAQ </h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/services-store') }}" method="post"
                                    enctype="multipart/form-data" id="form3">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Services) ? $Services->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="faq_heading" class="form-label required-field">Heading</label>
                                                    <input type="text" class="form-control" id="faq_heading"
                                                        name="faq_heading" value="{{ !empty($Services->faq_heading) ? $Services->faq_heading : '' }}" />
                                                        @if ($errors->has('faq_heading'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('faq_heading') }}</b></span>
                                                    @endif
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="faq_description" class="form-label required-field">Description</label>
                                                    <textarea rows="5" type="text" class="form-control faq_description" placeholder="Enter Description" id="faq_description"
                                                    name="faq_description" value="">{{ !empty($Services->faq_description) ? $Services->faq_description : '' }}</textarea>
                                                    @if ($errors->has('faq_description'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('faq_description') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <input type="hidden" name="form3" value="1">
                                                <button class="btn btn-success" type="submit">{{ !empty($Services) ? 'Update' : 'Submit' }}</button>
                                                @if (empty($Services))<button type="reset" class="btn btn-danger"> Cancel </button>@endif
                                            </div>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">{{ !empty($ServiceFAQs) ? 'Edit' : 'Add' }} FAQ</h4>
                        </div>
                        <div class="card department-card">
                            <div class="card-body">
                                <form action="{{ url('admin/services-store') }}" method="post"
                                    enctype="multipart/form-data" id="form4">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Services) ? $Services->id : '' }}">
                                        <input type="hidden" class="form-control" id="faq_id"
                                        name="faq_id" value="{{ !empty($ServiceFAQs->id) ? $ServiceFAQs->id : '' }}">
                                    <div class="row">
                                        <div class="col-12">
                                            <label for="faq_question" class="form-label">Question <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <input type="text" class="form-control " name="faq_question"
                                                id="faq_question" placeholder="What is lorem ispum?" value="{{ !empty($ServiceFAQs->faq_question) ? $ServiceFAQs->faq_question : '' }}">
                                                @if ($errors->has('faq_question'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('faq_question') }}</b></span>
                                                    @endif

                                            <div class="faq_answer mt-2">
                                                <label for="faq_answer" class="form-label"> Answer <span
                                                        class="text-danger fw-bold">*</span></label>
                                                <textarea rows="15" type="text" class="form-control" placeholder="Enter Answer" id="faq_answer"
                                                    name="faq_answer" value="">{{ !empty($ServiceFAQs->faq_answer) ? $ServiceFAQs->faq_answer : '' }}</textarea>
                                                    @if ($errors->has('faq_answer'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('faq_answer') }}</b></span>
                                                    @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                            <div>
                                                <input type="hidden" name="form4" value="1">
                                                <button class="btn btn-success"  type="submit">{{ !empty($ServiceFAQs) ? 'Update' : 'Submit' }}</button>
                                                @if (empty($ServiceFAQs))<button type="reset" class="btn btn-danger"> Cancel </button>@endif
                                            </div>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="mt-0 header-title">FAQ List</h4>
                        </div>
                        <div class="card">
                            <div class="card-body table-responsive department-card">
                                <table id="cims_data_table"
                                    class="table table-bordered table-bordered dt-responsiv w-100 ">
                                    <thead class="table-light">
                                        <tr role="row">
                                            <th style="width: 9%">Sr No</th>
                                            <th style="width: 21%">Question</th>
                                            <th style="width: 45%">Answer</th>
                                            <th style="width: 5%">Status</th>
                                            <th style="width: 14%">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>What is lorem ispum?</td>
                                            <td>Lorem ipsum dolor sit amet consectetur adipisicing elit.</td>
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

                    <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="header-title ">SEO Content</h4>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ url('admin/services-store') }}"
                                method="post" id="form5" enctype="multipart/form-data">
                                @csrf
                                 <input type="hidden" class="form-control" id="id"
                                    name="id" value="{{ !empty($Services->id) ? $Services->id : '' }}">

                                <div class="mb-2">
                                    <label for="meta_title" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ !empty($Services->meta_title) ? $Services->meta_title : '' }}">
                                </div>

                                <div class="mb-2">
                                    <label for="meta_keyword" class="form-label">Meta Keywords</label>
                                    <input type="text" class="form-control" id="meta_keyword" name="meta_keyword" value="{{ !empty($Services->meta_keyword) ? $Services->meta_keyword : '' }}">
                                </div>

                                <div class="mb-2">
                                    <label for="meta_description" class="form-label">Meta Description</label>
                                    <textarea class="form-control" rows="3" id="meta_description" name="meta_description">{{ !empty($Services->meta_description) ? $Services->meta_description : '' }}</textarea>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <input type="hidden" name="form5" value="1">
                                                <button class="btn btn-success" type="submit">{{ !empty($Services) ? 'Update' : 'Submit' }}</button>
                                                @if (empty($Services))<button type="reset" class="btn btn-danger"> Cancel </button>@endif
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
@endsection

@section('script')
{{-- <script>
  const imageInput = document.getElementById('imageInput');
  const previewContainer = document.getElementById('preview');

  imageInput.addEventListener('change', function () {
    const files = Array.from(this.files);

    files.forEach(file => {
      const reader = new FileReader();

      reader.onload = function (e) {
        // Create container div
        const previewBox = document.createElement('div');
        previewBox.className = 'preview-box';

        // Create image element
        const img = document.createElement('img');
        img.src = e.target.result;
        img.alt = 'preview';

        // Remove icon
        const removeIcon = document.createElement('i');
        removeIcon.className = 'mdi mdi-close-circle remove-icon';
        removeIcon.addEventListener('click', () => {
          previewBox.remove();
        });

        // Label for alt text
        const label = document.createElement('label');
        label.className = 'form-label required-field';
        label.textContent = `Alt Text for ${file.name}`;

        // Input field
        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control';
        input.name = 'alt_texts[]';
        input.placeholder = 'Enter Alt Text';

        // Append all to preview box
        previewBox.appendChild(img);
        previewBox.appendChild(removeIcon);
        previewBox.appendChild(label);
        previewBox.appendChild(input);

        // Append preview box to main container
        previewContainer.appendChild(previewBox);
      };

      reader.readAsDataURL(file);
    });

    // Reset the input to allow re-selection of same file(s)
    this.value = '';
  });
</script>--}}

    <script>
        $(".Services").addClass("menuitem-active");
    </script>

    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 300
            });
        });
    </script>
    <script src="{{ URL::asset('admin_panel/controller_js/cn_add_service.js') }}"></script>


    {{-- <script>
        $(document).ready(function() {
            $("#email").on("keyup", function() {
                $.ajax({
                    type: "get",
                    url: "{{ url('/admin/system-user/check-user-exist') }}",
                    data: {
                        email: $(this).val(),
                        user_id: $("#id").val()
                    },
                    success: function(response) {
                        if (response.trim() == "true") {
                            $("#submit-btn").attr("disabled", true);
                            $("#email_existence_message").removeClass("d-none");
                            $("#email_existence_message").html(
                                "<b>*</b> This Email has already been taken");
                        } else {
                            $("#email_existence_message").addClass("d-none");
                            $("#email_existence_message").html("");
                            $("#submit-btn").removeAttr("disabled");
                        }
                    }
                })
            })
        })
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
    </script> --}}

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const keypointsContainer = document.getElementById('keypoints-container');

            keypointsContainer.addEventListener('click', function(e) {
                // Add new input
                if (e.target.classList.contains('add-keypoint')) {
                    const newInput = document.createElement('div');
                    newInput.classList.add('d-flex', 'align-items-center', 'mb-2');
                    newInput.innerHTML = `
                    <input type="text" class="form-control me-2" name="keypoints[]" placeholder="Enter Key Point">
                    <button type="button" class="btn btn-danger btn-sm remove-keypoint">−</button>
                `;
                    keypointsContainer.appendChild(newInput);
                }

                // Remove input
                if (e.target.classList.contains('remove-keypoint')) {
                    e.target.closest('div').remove();
                }
            });
        });
    </script> --}}

   

@endsection
