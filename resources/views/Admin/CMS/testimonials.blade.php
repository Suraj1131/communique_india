@section('meta_title')
    Add Testimonials | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')
    <style>
        .table>:not(caption)>*>* {
            white-space: normal !important;
        }

        #starRatingDisplay i {
            margin-right: 4px;
        }
    </style>
    @php
        $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
    @endphp
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Banner Section</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/testimonials-store') }}" method="post"
                                    enctype="multipart/form-data" id="form1">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Testimonial->id) ? $Testimonial->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <div class="row">
                                                <!-- Left side (Heading + Description) -->
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2">
                                                            <label for="banner_heading"
                                                                class="form-label required-field">Heading</label>
                                                            <input type="text" class="form-control" id="banner_heading"
                                                                name="banner_heading"
                                                                value="{{ !empty($Testimonial->banner_heading) ? $Testimonial->banner_heading : '' }}" />
                                                            @if ($errors->has('banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right side (Images) -->
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2 banner_image_path">
                                                            <label for="banner_image_path"
                                                                class="form-label required-field">Banner Image</label>
                                                            <p class="img-note text-gray mb-1">Note: Image
                                                                Size-W(1900px)*H(578px) <br> Upload only jpg, jpeg, png &
                                                                svg files.</p>
                                                            <input type="file" data-plugins="dropify"
                                                                name="banner_image_path" id="banner_image_path"
                                                                size="40" accept="image/*"
                                                                data-default-file="{{ !empty($Testimonial->banner_image_path) && Storage::exists($Testimonial->banner_image_path) ? url('/') . Storage::url($Testimonial->banner_image_path) : '' }}" />
                                                            @if ($errors->has('banner_image_path'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('banner_image_path') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="meta_title" class="form-label required-field">Alt
                                                                Text</label>
                                                            <input type="text" class="form-control" 
                                                                placeholder="Enter Alt Text" name="alt_text_banner" id="alt_text_banner" value="{{ !empty($Testimonial->alt_text_banner) ? $Testimonial->alt_text_banner : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form1"
                                                type="submit">{{ !empty($Testimonial) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Testimonial))
                                                <button type="reset" class="btn btn-danger rst1"> Cancel </button>
                                            @endif
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Section 1</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/testimonials-store') }}" method="post"
                                    enctype="multipart/form-data" id="form2">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Testimonial) ? $Testimonial->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <div class="row">
                                                <!-- Left side (Heading + Description) -->
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-2">
                                                            <label for="section_1_heading"
                                                                class="form-label required-field">Heading</label>
                                                            <input type="text" class="form-control"
                                                                id="section_1_heading" name="section_1_heading"
                                                                value="{{ !empty($Testimonial->section_1_heading) ? $Testimonial->section_1_heading : '' }}" />
                                                            @if ($errors->has('section_1_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('section_1_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <label for="section_1_sub_heading"
                                                                class="form-label required-field">Sub Heading</label>
                                                            <input type="text" class="form-control"
                                                                id="section_1_sub_heading" name="section_1_sub_heading"
                                                                value="{{ !empty($Testimonial->section_1_sub_heading) ? $Testimonial->section_1_sub_heading : '' }}" />
                                                            @if ($errors->has('section_1_sub_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('section_1_sub_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-12 mb-2">
                                                            <label for="section_1_yt_url"
                                                                class="form-label required-field">YouTube URL</label>
                                                            <input type="text" class="form-control"
                                                                id="section_1_yt_url" name="section_1_yt_url"
                                                                value="{{ !empty($Testimonial->section_1_yt_url) ? $Testimonial->section_1_yt_url : '' }}" />
                                                            @if ($errors->has('section_1_yt_url'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('section_1_yt_url') }}</b></span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right side (Images) -->
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2 section_1_image_path">
                                                            <label for="section_1_image_path"
                                                                class="form-label required-field">Banner
                                                                Image</label>
                                                            <p class="img-note text-gray mb-1">Note: Image
                                                                Size-W(1900px)*H(578px) <br> Upload only jpg, jpeg, png &
                                                                svg files.</p>
                                                            <input type="file" data-plugins="dropify"
                                                                name="section_1_image_path" id="section_1_image_path"
                                                                size="40" accept="image/*"
                                                                data-default-file="{{ !empty($Testimonial->section_1_image_path) && Storage::exists($Testimonial->section_1_image_path) ? url('/') . Storage::url($Testimonial->section_1_image_path) : '' }}" />
                                                            @if ($errors->has('section_1_image_path'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('section_1_image_path') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-2">
                                                            <label for="meta_title" class="form-label required-field">Alt
                                                                Text</label>
                                                            <input type="text" class="form-control"
                                                                placeholder="Enter Alt Text" id="alt_text_section1_image" name="alt_text_section1_image" value="{{ !empty($Testimonial->alt_text_section1_image) ? $Testimonial->alt_text_section1_image : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form2"
                                                type="submit">{{ !empty($Testimonial) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Testimonial))
                                                <button type="reset" class="btn btn-danger rst2"> Cancel </button>
                                            @endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch"
                                                value="section-1-testimonial" name="section-1-testimonial"
                                                type="checkbox" id="flexSwitchCheckDefault"
                                                {{ in_array('section-1-testimonial', $WebPermissionArray) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                                {{ in_array('section-1-testimonial', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>



                    <div class="col-4">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">{{ !empty($TestimonialList) ? 'Edit' : 'Add' }} Testimonials</h4>
                        </div>
                        <div class="card department-card">
                            <div class="card-body">
                                <form action="{{ url('admin/testimonials-store') }}" method="post"
                                    enctype="multipart/form-data" id="form3">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($TestimonialList) ? $TestimonialList->id : '' }}">
                                    <div class="row">
                                        <div class="col-12">
                                            <label for="testimonial_name" class="form-label">Name <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <input type="text" class="form-control" name="testimonial_name"
                                                id="testimonial_name" placeholder="Enter Name"
                                                value="{{ !empty($TestimonialList->testimonial_name) ? $TestimonialList->testimonial_name : '' }}">
                                            @if ($errors->has('testimonial_name'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('testimonial_name') }}</b></span>
                                            @endif
                                        </div>

                                        <div class="col-12 mt-2">
                                            <label for="testimonial_location" class="form-label">Location <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <input type="text" class="form-control " name="testimonial_location"
                                                id="testimonial_location" placeholder="Enter Location"
                                                value="{{ !empty($TestimonialList->testimonial_location) ? $TestimonialList->testimonial_location : '' }}">
                                            @if ($errors->has('testimonial_location'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('testimonial_location') }}</b></span>
                                            @endif
                                        </div>

                                        <div class="col-12 testimonial_description  mt-2">
                                            <label for="testimonial_description" class="form-label">Description <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <textarea class="form-control" id="testimonial_description" name="testimonial_description" rows="6"
                                                placeholder="Enter Description">{{ !empty($TestimonialList->testimonial_description) ? $TestimonialList->testimonial_description : '' }}</textarea>
                                            @if ($errors->has('testimonial_description'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('testimonial_description') }}</b></span>
                                            @endif
                                        </div>

                                        <div class="col-12 mt-2">
                                            <label for="testimonial_rating" class="form-label">Ratings <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <select class="form-control " name="testimonial_rating"
                                                id="testimonial_rating" required>
                                                <option value="">Select Rating</option>
                                                <option
                                                    value="1"{{ !empty($TestimonialList->testimonial_rating) && $TestimonialList->testimonial_rating == '1' ? 'selected' : '' }}>
                                                    1</option>
                                                <option
                                                    value="2"{{ !empty($TestimonialList->testimonial_rating) && $TestimonialList->testimonial_rating == '2' ? 'selected' : '' }}>
                                                    2</option>
                                                <option
                                                    value="3"{{ !empty($TestimonialList->testimonial_rating) && $TestimonialList->testimonial_rating == '3' ? 'selected' : '' }}>
                                                    3</option>
                                                <option
                                                    value="4"{{ !empty($TestimonialList->testimonial_rating) && $TestimonialList->testimonial_rating == '4' ? 'selected' : '' }}>
                                                    4</option>
                                                <option
                                                    value="5"{{ !empty($TestimonialList->testimonial_rating) && $TestimonialList->testimonial_rating == '5' ? 'selected' : '' }}>
                                                    5</option>
                                            </select>
                                            @if ($errors->has('testimonial_rating'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('testimonial_rating') }}</b></span>
                                            @endif
                                        </div>

                                        <div class="col-md-12 testimonial_profile_image_path  mt-2">
                                            <label for="testimonial_profile_image_path"
                                                class="form-label required-field">Profile
                                                Image</label>
                                            <p class="img-note text-gray mb-1">Note: Image
                                                Size-W(1900px)*H(578px) <br> Upload only jpg, jpeg, png & svg files.</p>
                                            <input type="file" data-plugins="dropify"
                                                name="testimonial_profile_image_path" id="testimonial_profile_image_path"
                                                size="40" accept="image/*"
                                                data-default-file="{{ !empty($TestimonialList->testimonial_profile_image_path) && Storage::exists($TestimonialList->testimonial_profile_image_path) ? url('/') . Storage::url($TestimonialList->testimonial_profile_image_path) : '' }}" />
                                            @if ($errors->has('testimonial_profile_image_path'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('testimonial_profile_image_path') }}</b></span>
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                            <label for="meta_title" class="form-label required-field">Alt Text</label>
                                            <input type="text" name="alt_text_profile_image" id="alt_text_profile_image" class="form-control" placeholder="Enter Alt Text" value="{{ !empty($TestimonialList->alt_text_profile_image) ? $TestimonialList->alt_text_profile_image : '' }}">
                                        </div>






                                    </div>


                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <div>
                                            <button class="btn btn-success" name="form3"
                                                type="submit">{{ !empty($TestimonialList) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($TestimonialList))
                                                <button type="reset" class="btn btn-danger rst3"> Cancel </button>
                                            @endif
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="mt-0 header-title">Testimonials List</h4>

                        </div>
                        <div class="card">
                            <div class="card-body table-responsive department-card">
                                <table id="cims_data_table"
                                    class="table table-bordered table-bordered dt-responsiv w-100 ">
                                    <thead class="table-light">
                                        <tr role="row">
                                            <th style="width: 9%">Sr No</th>
                                            <th style="width: 15%">Name</th>
                                            <th style="width: 10%">Location</th>
                                            <th>Description</th>
                                            <th style="width: 5%">Status</th>
                                            <th style="width: 14%">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        {{-- <tr>
                                            <td>1</td>
                                            <td>John Doe</td>
                                            <td>USA</td>
                                            <td>Lorem ipsum dolor sit amet consectetur, adipisicing elit. </td>
                                            <td><a href="javascript:void(0)" data-id="9" data-table="blogs"
                                                    data-flash="Status Changed Successfully!" class="change-status fs-3"><i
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
                                        </tr> --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Client Logo</h4>
                        </div>
                        <div class="card">
                            {{-- <div class="card-body">
                                <form action="{{ url('admin/testimonials-store') }}" method="post" id="form4"
                                    enctype="multipart/form-data" >
                                    @csrf
                                    <input type="hidden" id="testimonial_id" name="testimonial_id" value="">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="image-uploader col-12">
                                                    <div class="image-uploader col-4">
                                                        <label for="imageInput" class="form-label">Upload Logo <span
                                                                class="text-danger fw-bold">*</span></label><br>
                                                        <p class="img-note text-gray mb-1">Note: Image
                                                            Size-W(100px)*H(100px) <br> Upload only jpg, png & svg files.</p>
                                                        <input type="file" name="testimonial_client_image_path[]"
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
                                                <button class="btn btn-success" name="form4" type="submit">Submit</button>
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
                            </div> --}}
                            <div class="card-body">
                                <form action="{{ url('admin/testimonials-store') }}" method="post" id="form4"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="image-uploader col-12">
                                                    <div class="image-uploader col-4">
                                                        <label for="imageInput" class="form-label">Upload Logo Images
                                                            <span class="text-danger fw-bold">*</span></label><br>
                                                        <p class="img-note text-gray mb-1">Note: Image
                                                            Size-W(150px)*H(150px) <br> Upload only jpg, jpeg, png & svg
                                                            files.</p>
                                                        {{-- <input type="file" name="testimonial_client_image_path[]"  id="imageInput" multiple accept="image/*"> --}}
                                                        <input type="file" name="testimonial_client_image_path[]"
                                                            id="imageInput" multiple accept="image/*">
                                                        {{-- <div id="altTextContainer"></div> --}}

                                                        @if ($errors->has('testimonial_client_image_path'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('testimonial_client_image_path') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div id="preview" class="preview-container">
                                                    </div>

                                                    <div id="realFileInputs"></div>

                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <button type="submit" id="submit_btn" name="form4" class="btn btn-success mb-2">
                                        {{ !empty($TestimonialClientLogo) && $TestimonialClientLogo->count() > 0 ? 'Update' : 'Submit' }}
                                    </button>
                                    <button type="reset" class="btn btn-danger mb-2" id="reset_button"> Cancel
                                    </button>
                                </form>

                                @if (!empty($TestimonialClientLogo) && $TestimonialClientLogo->count() > 0)
                                    @foreach ($TestimonialClientLogo as $TestimonialClient)
                                        <div style="position: relative; display: inline-block; margin-right:10px"
                                            id="img_div_{{ $TestimonialClient->id }}">
                                            <img class="preview-box"
                                                src="{{ !empty($TestimonialClient->testimonial_client_image_path) ? url('/') . Storage::url($TestimonialClient->testimonial_client_image_path) : asset('/front/images/about-us-img-1.jpg') }}"
                                                alt="{{ !empty($TestimonialClient->testimonial_client_image_name) ? $TestimonialClient->testimonial_client_image_name : '' }}">
                                            {{-- <span class="remove-icon" onclick="deleteClientLogo({{$TestimonialClient->id}})">&times;</span> --}}
                                            <i class="mdi mdi-close-circle remove-icon"
                                                onclick="deleteClientLogo({{ $TestimonialClient->id }})"></i>
                                            <div class="mb-2">
                                                <p for="meta_title" class="form-label">Alt Text: <strong>{{ !empty($TestimonialClient->alt_text)?$TestimonialClient->alt_text:'-' }}</strong></p>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">SEO Content</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/testimonials-store') }}" method="post" id="form5"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Testimonial->id) ? $Testimonial->id : '' }}">

                                    <div class="mb-2">
                                        <label for="meta_title" class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" id="meta_title" name="meta_title"
                                            value="{{ !empty($Testimonial->meta_title) ? $Testimonial->meta_title : '' }}">
                                    </div>

                                    <div class="mb-2">
                                        <label for="meta_keyword" class="form-label">Meta Keywords</label>
                                        <input type="text" class="form-control" id="meta_keyword" name="meta_keyword"
                                            value="{{ !empty($Testimonial->meta_keyword) ? $Testimonial->meta_keyword : '' }}">
                                    </div>

                                    <div class="mb-2">
                                        <label for="meta_description" class="form-label">Meta Description</label>
                                        <textarea class="form-control" rows="3" id="meta_description" name="meta_description">{{ !empty($Testimonial->meta_description) ? $Testimonial->meta_description : '' }}</textarea>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form5"
                                                type="submit">{{ !empty($Testimonial) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Testimonial))
                                                <button type="reset" class="btn btn-danger"> Cancel </button>
                                            @endif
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
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 200
            });
        });
    </script>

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
    </script> --}}


    {{-- 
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

    <!-- <script>
        const imageInput = document.getElementById('imageInput');
        const previewContainer = document.getElementById('preview');
        const addedFiles = new Set();

        imageInput.addEventListener('change', function(event) {
            const files = Array.from(event.target.files);

            files.forEach((file) => {
                if (addedFiles.has(file.name)) return;
                addedFiles.add(file.name);

                const reader = new FileReader();

                reader.onload = function(e) {
                    // Create preview-box div
                    const previewBox = document.createElement('div');
                    previewBox.className = 'preview-box';

                    // Create image
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'preview';

                    // Create close icon
                    const closeIcon = document.createElement('i');
                    closeIcon.className = 'mdi mdi-close-circle remove-icon';
                    closeIcon.style.cursor = 'pointer';

                    // Remove preview-box on icon click
                    closeIcon.addEventListener('click', function() {
                        previewBox.remove();
                        addedFiles.delete(file.name);
                    });

                    // Create label
                    const label = document.createElement('label');
                    label.className = 'form-label required-field';
                    label.textContent = `Alt Text for ${file.name}`;

                    // Create input
                    const input = document.createElement('input');
                    input.type = 'text';
                    input.className = 'form-control';
                    input.name = 'alt_texts[]';
                    input.placeholder = 'Enter Alt Text';

                    // Append all to previewBox
                    previewBox.appendChild(img);
                    previewBox.appendChild(closeIcon);
                    previewBox.appendChild(label);
                    previewBox.appendChild(input);

                    // Append previewBox to container
                    previewContainer.appendChild(previewBox);
                };

                reader.readAsDataURL(file);
            });
        });
    </script> -->



    <script src="{{ URL::asset('admin_panel/controller_js/cn_testimonial.js') }}"></script>
@endsection
