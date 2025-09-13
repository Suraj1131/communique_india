@section('meta_title')
    Home | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                @php
                    $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
                @endphp

                {{-- Banner Section Homepage --}}
                <div class="row">
                    <div class="col-12">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Section 1 - Banner</h4>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">
                                <div class="card">
                                    <form action="{{ url('/admin/home-store') }}" method="post" id="form1"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" class="form-control" id="id" name="id"
                                            value="{{ !empty($Home->id) ? $Home->id : '' }}">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s1_banner_heading"
                                                    class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" id="s1_banner_heading"
                                                    name="s1_banner_heading"
                                                    value="{{ !empty($Home->s1_banner_heading) ? $Home->s1_banner_heading : '' }}" />
                                                @if ($errors->has('s1_banner_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s1_banner_sub_heading" class="form-label required-field">Sub
                                                    Heading</label>
                                                <input type="text" class="form-control" id="s1_banner_sub_heading"
                                                    name="s1_banner_sub_heading"
                                                    value="{{ !empty($Home->s1_banner_sub_heading) ? $Home->s1_banner_sub_heading : '' }}" />
                                                @if ($errors->has('s1_banner_sub_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s1_banner_sub_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s1_banner_button_name" class="form-label required-field">Button
                                                    Name</label>
                                                <input type="text" class="form-control" id="s1_banner_button_name"
                                                    name="s1_banner_button_name"
                                                    value="{{ !empty($Home->s1_banner_button_name) ? $Home->s1_banner_button_name : '' }}" />
                                                @if ($errors->has('s1_banner_button_name'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s1_banner_button_name') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s1_banner_button_url"
                                                    class="form-label required-field">URL</label>
                                                <input type="text" class="form-control" id="s1_banner_button_url"
                                                    name="s1_banner_button_url"
                                                    value="{{ !empty($Home->s1_banner_button_url) ? $Home->s1_banner_button_url : '' }}" />
                                                @if ($errors->has('s1_banner_button_url'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s1_banner_button_url') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s1_banner_media_path">
                                                <label for="s1_banner_media_path" class="form-label required-field">Banner
                                                    Image/Video</label>
                                                <p class="img-note text-gray mb-1">Note: Image/Video Size-W(1900px)*H(910px)
                                                    <br>
                                                    Upload only jpg,jpeg,png & mp4 files.</p>
                                                <input type="file" data-plugins="dropify" name="s1_banner_media_path"
                                                    id="s1_banner_media_path" size="40" accept="image/*,video/*"
                                                    data-default-file="{{ !empty($Home->s1_banner_media_path) && Storage::exists($Home->s1_banner_media_path) ? url('/') . Storage::url($Home->s1_banner_media_path) : '' }}" />
                                                @if ($errors->has('s1_banner_media_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s1_banner_media_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s1_banner" id="alt_text_s1_banner" value="{{ !empty($Home->alt_text_s1_banner) ? $Home->alt_text_s1_banner : '' }}">
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <button class="btn btn-success" name="form1"
                                                        type="submit">{{ !empty($Home) ? 'Update' : 'Submit' }}</button>
                                                    @if (empty($Home))
                                                        <button type="reset" class="btn btn-danger rst1"> Cancel </button>
                                                    @endif

                                                </div>
                                    </form>
                                    <!-- Bootstrap Switch -->
                                    <div class="form-check form-switch">
                                        <input class="form-check-input web-section-switch" value="section-1-banner-1"
                                            name="section-1-banner-1" type="checkbox" id="flexSwitchCheckDefault"
                                            {{ in_array('section-1-banner-1', $WebPermissionArray) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="flexSwitchCheckDefault" id="switchLabel">
                                            {{ in_array('section-1-banner-1', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                        </label>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('/admin/home-store') }}" method="post" id="form2"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Home->id) ? $Home->id : '' }}">
                                    <div class="mb-2">
                                        <label for="s2_banner_heading" class="form-label required-field">Heading</label>
                                        <input type="text" class="form-control" id="s2_banner_heading"
                                            name="s2_banner_heading"
                                            value="{{ !empty($Home->s2_banner_heading) ? $Home->s2_banner_heading : '' }}" />
                                        @if ($errors->has('s2_banner_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s2_banner_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="s2_banner_sub_heading" class="form-label required-field">Sub
                                            Heading</label>
                                        <input type="text" class="form-control" id="s2_banner_sub_heading"
                                            name="s2_banner_sub_heading"
                                            value="{{ !empty($Home->s2_banner_sub_heading) ? $Home->s2_banner_sub_heading : '' }}" />
                                        @if ($errors->has('s2_banner_sub_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s2_banner_sub_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="s2_banner_button_name" class="form-label required-field">Button
                                            Name</label>
                                        <input type="text" class="form-control" id="s2_banner_button_name"
                                            name="s2_banner_button_name"
                                            value="{{ !empty($Home->s2_banner_button_name) ? $Home->s2_banner_button_name : '' }}" />
                                        @if ($errors->has('s2_banner_button_name'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s2_banner_button_name') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="s2_banner_button_url" class="form-label required-field">URL</label>
                                        <input type="text" class="form-control" id="s2_banner_button_url"
                                            name="s2_banner_button_url"
                                            value="{{ !empty($Home->s2_banner_button_url) ? $Home->s2_banner_button_url : '' }}" />
                                        @if ($errors->has('s2_banner_button_url'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s2_banner_button_url') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2 s2_banner_media_path">
                                        <label for="s2_banner_media_path" class="form-label required-field">Banner
                                            Image/Video</label>
                                        <p class="img-note text-gray mb-1">Note: Image/Video Size-W(1900px)*H(910px) <br>
                                            Upload only jpg,jpeg,png & mp4 files.</p>
                                        <input type="file" data-plugins="dropify" name="s2_banner_media_path"
                                            id="s2_banner_media_path" size="40" accept="image/*,video/*"
                                            data-default-file="{{ !empty($Home->s2_banner_media_path) && Storage::exists($Home->s2_banner_media_path) ? url('/') . Storage::url($Home->s2_banner_media_path) : '' }}" />
                                        @if ($errors->has('s2_banner_media_path'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s2_banner_media_path') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                                <label for="meta_title" class="form-label  required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_banner" id="alt_text_s2_banner" value="{{ !empty($Home->alt_text_s2_banner) ? $Home->alt_text_s2_banner : '' }}">
                                            </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form2"
                                                type="submit">{{ !empty($Home) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Home))
                                                <button type="reset" class="btn btn-danger rst2"> Cancel </button>
                                            @endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="section-1-banner-2"
                                                name="section-1-banner-2" type="checkbox" id="flexSwitchCheckDefault"
                                                {{ in_array('section-1-banner-2', $WebPermissionArray) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                                {{ in_array('section-1-banner-2', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('/admin/home-store') }}" method="post" id="form3"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Home->id) ? $Home->id : '' }}">
                                    <div class="mb-2">
                                        <label for="s3_banner_heading" class="form-label required-field">Heading</label>
                                        <input type="text" class="form-control" id="s3_banner_heading"
                                            name="s3_banner_heading"
                                            value="{{ !empty($Home->s3_banner_heading) ? $Home->s3_banner_heading : '' }}" />
                                        @if ($errors->has('s3_banner_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s3_banner_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="s3_banner_sub_heading" class="form-label required-field">Sub
                                            Heading</label>
                                        <input type="text" class="form-control" id="s3_banner_sub_heading"
                                            name="s3_banner_sub_heading"
                                            value="{{ !empty($Home->s3_banner_sub_heading) ? $Home->s3_banner_sub_heading : '' }}" />
                                        @if ($errors->has('s3_banner_sub_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s3_banner_sub_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="s3_banner_button_name" class="form-label required-field">Button
                                            Name</label>
                                        <input type="text" class="form-control" id="s3_banner_button_name"
                                            name="s3_banner_button_name"
                                            value="{{ !empty($Home->s3_banner_button_name) ? $Home->s3_banner_button_name : '' }}" />
                                        @if ($errors->has('s3_banner_button_name'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s3_banner_button_name') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="s3_banner_button_url" class="form-label required-field">URL</label>
                                        <input type="text" class="form-control" id="s3_banner_button_url"
                                            name="s3_banner_button_url"
                                            value="{{ !empty($Home->s3_banner_button_url) ? $Home->s3_banner_button_url : '' }}" />
                                        @if ($errors->has('s3_banner_button_url'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s3_banner_button_url') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2 s3_banner_media_path">
                                        <label for="s3_banner_media_path" class="form-label required-field">Banner
                                            Image/Video</label>
                                        <p class="img-note text-gray mb-1">Note: Image/Video Size-W(1900px)*H(910px) <br>
                                            Upload only jpg,jpeg,png & mp4 files.</p>
                                        <input type="file" data-plugins="dropify" name="s3_banner_media_path"
                                            id="s3_banner_media_path" size="40" accept="image/*,video/*"
                                            data-default-file="{{ !empty($Home->s3_banner_media_path) && Storage::exists($Home->s3_banner_media_path) ? url('/') . Storage::url($Home->s3_banner_media_path) : '' }}" />
                                        @if ($errors->has('s3_banner_media_path'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s3_banner_media_path') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s3_banner" id="alt_text_s3_banner" value="{{ !empty($Home->alt_text_s3_banner) ? $Home->alt_text_s3_banner : '' }}">
                                            </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form3"
                                                type="submit">{{ !empty($Home) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Home))
                                                <button type="reset" class="btn btn-danger rst3"> Cancel </button>
                                            @endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="section-1-banner-3"
                                                name="section-1-banner-3" type="checkbox" id="flexSwitchCheckDefault"
                                                {{ in_array('section-1-banner-3', $WebPermissionArray) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                                {{ in_array('section-1-banner-3', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-12">
                <div class="mb-1 justify-content-between d-flex align-items-center">
                    <h4 class="header-title ">Section 2 - About Us</h4>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ url('/admin/home-store') }}" method="post" enctype="multipart/form-data"
                            id="form4">

                            @csrf
                            <input type="hidden" class="form-control" id="id" name="id"
                                value="{{ !empty($HomeAbout->id) ? $HomeAbout->id : '' }}">
                            <div class="row">
                                <div class="mb-2 col-12">

                                    <div class="row">
                                        <div class="col-8">
                                            <div class="row mb-2">
                                                <div class="col-4">
                                                    <label for="s2_aboutus_top_heading"
                                                        class="form-label required-field">Top Heading</label>
                                                    <input type="text" class="form-control"
                                                        id="s2_aboutus_top_heading" name="s2_aboutus_top_heading"
                                                        value="{{ !empty($HomeAbout->s2_aboutus_top_heading) ? $HomeAbout->s2_aboutus_top_heading : '' }}">
                                                    @if ($errors->has('s2_aboutus_top_heading'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('s2_aboutus_top_heading') }}</b></span>
                                                    @endif
                                                </div>
                                                <div class="col-8">
                                                    <label for="s2_aboutus_heading"
                                                        class="form-label required-field">Heading</label>
                                                    <input type="text" class="form-control" id="s2_aboutus_heading"
                                                        name="s2_aboutus_heading"
                                                        value="{{ !empty($HomeAbout->s2_aboutus_heading) ? $HomeAbout->s2_aboutus_heading : '' }}">
                                                    @if ($errors->has('s2_aboutus_heading'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('s2_aboutus_heading') }}</b></span>
                                                    @endif
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="mb-0 col-12 s2_aboutus_description">
                                                    <label for="s2_aboutus_description"
                                                        class="form-label">Description</label><span
                                                        class="text-danger">*</span>
                                                    <textarea type="text" rows="5" class="form-control summernote" id="s2_aboutus_description"
                                                        name="s2_aboutus_description" value="">{{ !empty($HomeAbout->s2_aboutus_description) ? $HomeAbout->s2_aboutus_description : '' }}</textarea>
                                                    @if ($errors->has('s2_aboutus_description'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('s2_aboutus_description') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="mb-3 mt-3 col-12">
                                                    <label for="s2_aboutus_card_name"
                                                        class="form-label required-field">Card Name</label>
                                                    <input type="text" class="form-control" id="s2_aboutus_card_name"
                                                        name="s2_aboutus_card_name"
                                                        value="{{ !empty($HomeAbout->s2_aboutus_card_name) ? $HomeAbout->s2_aboutus_card_name : '' }}">
                                                    @if ($errors->has('s2_aboutus_card_name'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('s2_aboutus_card_name') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>




                                        </div>
                                        <div class="col-4 add-ticket-image-upload">
                                            <div class="mt-0 s2_aboutus_main_path">
                                                <p class="mb-1 required-field">Image </p>
                                                <p class="img-note text-gray mb-1">Note: Image
                                                    Size-W(700px)*H(566px) <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify" name="s2_aboutus_main_path"
                                                    size="40" id="s2_aboutus_main_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeAbout->s2_aboutus_main_path) && Storage::exists($HomeAbout->s2_aboutus_main_path) ? url('/') . Storage::url($HomeAbout->s2_aboutus_main_path) : '' }}" />
                                                @if ($errors->has('s2_aboutus_main_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_main_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_aboutus_main" id="alt_text_s2_aboutus_main" value="{{ !empty($HomeAbout->alt_text_s2_aboutus_main) ? $HomeAbout->alt_text_s2_aboutus_main : '' }}">
                                            </div>
                                            <div class="mt-2 s2_aboutus_card_image_path">
                                                <p class="mb-1 required-field "> Card Image </p>
                                                <p class="img-note text-gray mb-1">Note: Image
                                                    Size-W(150px)*H(150px) <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s2_aboutus_card_image_path" size="40"
                                                    id="s2_aboutus_card_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeAbout->s2_aboutus_card_image_path) && Storage::exists($HomeAbout->s2_aboutus_card_image_path) ? url('/') . Storage::url($HomeAbout->s2_aboutus_card_image_path) : '' }}" />
                                                @if ($errors->has('s2_aboutus_card_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_card_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_aboutus_card" id="alt_text_s2_aboutus_card" value="{{ !empty($HomeAbout->alt_text_s2_aboutus_card) ? $HomeAbout->alt_text_s2_aboutus_card : '' }}">
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="mb-1 justify-content-between d-flex align-items-center">
                                    <h4 class="header-title ">Category</h4>
                                </div>
                                <div class="col-lg-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s2_aboutus_category_c1_heading"
                                                    class="form-label required-field">Name</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_category_c1_heading"
                                                    name="s2_aboutus_category_c1_heading"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_category_c1_heading) ? $HomeAbout->s2_aboutus_category_c1_heading : '' }}" />
                                                @if ($errors->has('s2_aboutus_category_c1_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_category_c1_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s2_aboutus_category_c1_image_path">
                                                <label for="s2_aboutus_category_c1_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s2_aboutus_category_c1_image_path" size="40"
                                                    id="s2_aboutus_category_c1_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeAbout->s2_aboutus_category_c1_image_path) && Storage::exists($HomeAbout->s2_aboutus_category_c1_image_path) ? url('/') . Storage::url($HomeAbout->s2_aboutus_category_c1_image_path) : '' }}" />
                                                @if ($errors->has('s2_aboutus_category_c1_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_category_c1_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_aboutus_category_c1_image" id="alt_text_s2_aboutus_category_c1_image" value="{{ !empty($HomeAbout->alt_text_s2_aboutus_category_c1_image) ? $HomeAbout->alt_text_s2_aboutus_category_c1_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s2_aboutus_category_c2_heading"
                                                    class="form-label required-field">Name</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_category_c2_heading"
                                                    name="s2_aboutus_category_c2_heading"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_category_c2_heading) ? $HomeAbout->s2_aboutus_category_c2_heading : '' }}" />
                                                @if ($errors->has('s2_aboutus_category_c2_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_category_c2_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s2_aboutus_category_c2_image_path">
                                                <label for="s2_aboutus_category_c2_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s2_aboutus_category_c2_image_path" size="40"
                                                    id="s2_aboutus_category_c2_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeAbout->s2_aboutus_category_c2_image_path) && Storage::exists($HomeAbout->s2_aboutus_category_c2_image_path) ? url('/') . Storage::url($HomeAbout->s2_aboutus_category_c2_image_path) : '' }}" />
                                                @if ($errors->has('s2_aboutus_category_c2_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_category_c2_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_aboutus_category_c2_image" id="alt_text_s2_aboutus_category_c2_image" value="{{ !empty($HomeAbout->alt_text_s2_aboutus_category_c2_image) ? $HomeAbout->alt_text_s2_aboutus_category_c2_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s2_aboutus_category_c3_heading"
                                                    class="form-label required-field">Name</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_category_c3_heading"
                                                    name="s2_aboutus_category_c3_heading"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_category_c3_heading) ? $HomeAbout->s2_aboutus_category_c3_heading : '' }}" />
                                                @if ($errors->has('s2_aboutus_category_c3_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_category_c3_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s2_aboutus_category_c3_image_path">
                                                <label for="s2_aboutus_category_c3_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s2_aboutus_category_c3_image_path" size="40"
                                                    id="s2_aboutus_category_c3_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeAbout->s2_aboutus_category_c3_image_path) && Storage::exists($HomeAbout->s2_aboutus_category_c3_image_path) ? url('/') . Storage::url($HomeAbout->s2_aboutus_category_c3_image_path) : '' }}" />
                                                @if ($errors->has('s2_aboutus_category_c3_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_category_c3_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_aboutus_category_c3_image" id="alt_text_s2_aboutus_category_c3_image" value="{{ !empty($HomeAbout->alt_text_s2_aboutus_category_c3_image) ? $HomeAbout->alt_text_s2_aboutus_category_c3_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s2_aboutus_category_c4_heading"
                                                    class="form-label required-field">Name</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_category_c4_heading"
                                                    name="s2_aboutus_category_c4_heading"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_category_c4_heading) ? $HomeAbout->s2_aboutus_category_c4_heading : '' }}" />
                                                @if ($errors->has('s2_aboutus_category_c4_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_category_c4_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s2_aboutus_category_c4_image_path">
                                                <label for="s2_aboutus_category_c4_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s2_aboutus_category_c4_image_path" size="40"
                                                    id="s2_aboutus_category_c4_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeAbout->s2_aboutus_category_c4_image_path) && Storage::exists($HomeAbout->s2_aboutus_category_c4_image_path) ? url('/') . Storage::url($HomeAbout->s2_aboutus_category_c4_image_path) : '' }}" />
                                                @if ($errors->has('s2_aboutus_category_c4_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_category_c4_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_aboutus_category_c4_image" id="alt_text_s2_aboutus_category_c4_image" value="{{ !empty($HomeAbout->alt_text_s2_aboutus_category_c4_image) ? $HomeAbout->alt_text_s2_aboutus_category_c4_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="mb-1 justify-content-between d-flex align-items-center">
                                    <h4 class="header-title ">Counter Section</h4>
                                </div>
                                <div class="col-lg-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s2_aboutus_counter_c1_name"
                                                    class="form-label required-field">Name</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_counter_c1_name" name="s2_aboutus_counter_c1_name"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_counter_c1_name) ? $HomeAbout->s2_aboutus_counter_c1_name : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c1_name'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c1_name') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s2_aboutus_counter_c1_count"
                                                    class="form-label required-field">Count</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_counter_c1_count" name="s2_aboutus_counter_c1_count"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_counter_c1_count) ? $HomeAbout->s2_aboutus_counter_c1_count : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c1_count'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c1_count') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s2_aboutus_counter_c1_image_path">
                                                <label for="s2_aboutus_counter_c1_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(22px)*H(22px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s2_aboutus_counter_c1_image_path" size="40"
                                                    id="s2_aboutus_counter_c1_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeAbout->s2_aboutus_counter_c1_image_path) && Storage::exists($HomeAbout->s2_aboutus_counter_c1_image_path) ? url('/') . Storage::url($HomeAbout->s2_aboutus_counter_c1_image_path) : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c1_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c1_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_aboutus_counter_c1_image" id="alt_text_s2_aboutus_counter_c1_image" value="{{ !empty($HomeAbout->alt_text_s2_aboutus_counter_c1_image) ? $HomeAbout->alt_text_s2_aboutus_counter_c1_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s2_aboutus_counter_c2_name"
                                                    class="form-label required-field">Name</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_counter_c2_name" name="s2_aboutus_counter_c2_name"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_counter_c2_name) ? $HomeAbout->s2_aboutus_counter_c2_name : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c2_name'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c2_name') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s2_aboutus_counter_c2_count"
                                                    class="form-label required-field">Count</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_counter_c2_count" name="s2_aboutus_counter_c2_count"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_counter_c2_count) ? $HomeAbout->s2_aboutus_counter_c2_count : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c2_count'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c2_count') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s2_aboutus_counter_c2_image_path">
                                                <label for="s2_aboutus_counter_c2_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(22px)*H(22px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s2_aboutus_counter_c2_image_path" size="40"
                                                    id="s2_aboutus_counter_c2_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeAbout->s2_aboutus_counter_c2_image_path) && Storage::exists($HomeAbout->s2_aboutus_counter_c2_image_path) ? url('/') . Storage::url($HomeAbout->s2_aboutus_counter_c2_image_path) : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c2_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c2_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_aboutus_counter_c2_image" id="alt_text_s2_aboutus_counter_c2_image" value="{{ !empty($HomeAbout->alt_text_s2_aboutus_counter_c2_image) ? $HomeAbout->alt_text_s2_aboutus_counter_c2_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s2_aboutus_counter_c3_name"
                                                    class="form-label required-field">Name</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_counter_c3_name" name="s2_aboutus_counter_c3_name"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_counter_c3_name) ? $HomeAbout->s2_aboutus_counter_c3_name : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c3_name'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c3_name') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s2_aboutus_counter_c3_count"
                                                    class="form-label required-field">Count</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_counter_c3_count" name="s2_aboutus_counter_c3_count"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_counter_c3_count) ? $HomeAbout->s2_aboutus_counter_c3_count : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c3_count'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c3_count') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s2_aboutus_counter_c3_image_path">
                                                <label for="s2_aboutus_counter_c3_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(22px)*H(22px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s2_aboutus_counter_c3_image_path" size="40"
                                                    id="s2_aboutus_counter_c3_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeAbout->s2_aboutus_counter_c3_image_path) && Storage::exists($HomeAbout->s2_aboutus_counter_c3_image_path) ? url('/') . Storage::url($HomeAbout->s2_aboutus_counter_c3_image_path) : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c3_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c3_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_aboutus_counter_c3_image" id="alt_text_s2_aboutus_counter_c3_image" value="{{ !empty($HomeAbout->alt_text_s2_aboutus_counter_c3_image) ? $HomeAbout->alt_text_s2_aboutus_counter_c3_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s2_aboutus_counter_c4_name"
                                                    class="form-label required-field">Name</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_counter_c4_name" name="s2_aboutus_counter_c4_name"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_counter_c4_name) ? $HomeAbout->s2_aboutus_counter_c4_name : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c4_name'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c4_name') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s2_aboutus_counter_c4_count"
                                                    class="form-label required-field">Count</label>
                                                <input type="text" class="form-control"
                                                    id="s2_aboutus_counter_c4_count" name="s2_aboutus_counter_c4_count"
                                                    value="{{ !empty($HomeAbout->s2_aboutus_counter_c4_count) ? $HomeAbout->s2_aboutus_counter_c4_count : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c4_count'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c4_count') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s2_aboutus_counter_c4_image_path">
                                                <label for="s2_aboutus_counter_c4_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(22px)*H(22px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s2_aboutus_counter_c4_image_path" size="40"
                                                    id="s2_aboutus_counter_c4_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeAbout->s2_aboutus_counter_c4_image_path) && Storage::exists($HomeAbout->s2_aboutus_counter_c4_image_path) ? url('/') . Storage::url($HomeAbout->s2_aboutus_counter_c4_image_path) : '' }}" />
                                                @if ($errors->has('s2_aboutus_counter_c4_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s2_aboutus_counter_c4_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_aboutus_counter_c4_image" id="alt_text_s2_aboutus_counter_c4_image" value="{{ !empty($HomeAbout->alt_text_s2_aboutus_counter_c4_image) ? $HomeAbout->alt_text_s2_aboutus_counter_c4_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button class="btn btn-success" name="form4"
                                        type="submit">{{ !empty($HomeAbout) ? 'Update' : 'Submit' }}</button>
                                    @if (empty($HomeAbout))
                                        <button type="reset" class="btn btn-danger rst4"> Cancel </button>
                                    @endif
                                </div>
                                <!-- Bootstrap Switch -->
                                <div class="form-check form-switch">
                                    <input class="form-check-input web-section-switch" value="section-2-about-us-counter"
                                        name="section-2-about-us-counter" type="checkbox" id="flexSwitchCheckDefault"
                                        {{ in_array('section-2-about-us-counter', $WebPermissionArray) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexSwitchCheckDefault" id="switchLabel">
                                        {{ in_array('section-2-about-us-counter', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>



        {{-- Section 3 - Services --}}

        <div class="row">
            <div class="col-12">
                <div class="mb-1 justify-content-between d-flex align-items-center">
                    <h4 class="header-title ">Section 3 - Services</h4>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ url('/admin/home-store') }}" method="post" enctype="multipart/form-data"
                            id="form5">
                            @csrf
                            <input type="hidden" class="form-control" id="id" name="id"
                                value="{{ !empty($HomeAbout->id) ? $HomeAbout->id : '' }}">
                            <div class="row">
                                <div class="mb-2 col-12">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="s3_service_heading"
                                                class="form-label required-field">Heading</label>
                                            <input type="text" class="form-control" id="s3_service_heading"
                                                name="s3_service_heading"
                                                value="{{ !empty($HomeAbout->s3_service_heading) ? $HomeAbout->s3_service_heading : '' }}" />
                                            @if ($errors->has('s3_service_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s3_service_heading') }}</b></span>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label for="s3_service_sub_heading" class="form-label required-field">Sub
                                                Heading</label>
                                            <input type="text" class="form-control" id="s3_service_sub_heading"
                                                name="s3_service_sub_heading"
                                                value="{{ !empty($HomeAbout->s3_service_sub_heading) ? $HomeAbout->s3_service_sub_heading : '' }}" />
                                            @if ($errors->has('s3_service_sub_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s3_service_sub_heading') }}</b></span>
                                            @endif
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button class="btn btn-success" name="form5"
                                        type="submit">{{ !empty($HomeAbout) ? 'Update' : 'Submit' }}</button>
                                    @if (empty($HomeAbout))
                                        <button type="reset" class="btn btn-danger "> Cancel </button>
                                    @endif
                                </div>
                                <!-- Bootstrap Switch -->
                                <div class="form-check form-switch">
                                    <input class="form-check-input web-section-switch" value="section-3-services"
                                        name="section-3-services" type="checkbox" id="flexSwitchCheckDefault"
                                        {{ in_array('section-3-services', $WebPermissionArray) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexSwitchCheckDefault" id="switchLabel">
                                        {{ in_array('section-3-services', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 4 - Why Choose Us --}}
        <div class="row">
            <div class="col-12">
                <div class="mb-1 justify-content-between d-flex align-items-center">
                    <h4 class="header-title ">Section 4 - Why Choose Us</h4>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ url('/admin/home-store') }}" method="post" enctype="multipart/form-data"
                            id="form6">
                            @csrf
                            <input type="hidden" class="form-control" id="id" name="id"
                                value="{{ !empty($HomeChooseUs->id) ? $HomeChooseUs->id : '' }}">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-4">
                                            <label for="s4_chooseus_top_heading" class="form-label required-field">Top
                                                Heading</label>
                                            <input type="text" class="form-control" id="s4_chooseus_top_heading"
                                                name="s4_chooseus_top_heading"
                                                value="{{ !empty($HomeChooseUs->s4_chooseus_top_heading) ? $HomeChooseUs->s4_chooseus_top_heading : '' }}">
                                            @if ($errors->has('s4_chooseus_top_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s4_chooseus_top_heading') }}</b></span>
                                            @endif
                                        </div>
                                        <div class="col-8">
                                            <label for="s4_chooseus_heading"
                                                class="form-label required-field">Heading</label>
                                            <input type="text" class="form-control" id="s4_chooseus_heading"
                                                name="s4_chooseus_heading"
                                                value="{{ !empty($HomeChooseUs->s4_chooseus_heading) ? $HomeChooseUs->s4_chooseus_heading : '' }}">
                                            @if ($errors->has('s4_chooseus_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s4_chooseus_heading') }}</b></span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mb-2 custTextArea mt-2">
                                        <label for="s4_chooseus_description"
                                            class="form-label required-field">Description</label>
                                        <textarea type="text" rows="4" class="form-control " id="s4_chooseus_description"
                                            name="s4_chooseus_description" value="">{{ !empty($HomeChooseUs->s4_chooseus_description) ? $HomeChooseUs->s4_chooseus_description : '' }}</textarea>
                                        @if ($errors->has('s4_chooseus_description'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s4_chooseus_description') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="s4_chooseus_button_name" class="form-label required-field">Button
                                                Name</label>
                                            <input type="text" class="form-control" id="s4_chooseus_button_name"
                                                name="s4_chooseus_button_name"
                                                value="{{ !empty($HomeChooseUs->s4_chooseus_button_name) ? $HomeChooseUs->s4_chooseus_button_name : '' }}" />
                                            @if ($errors->has('s4_chooseus_button_name'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s4_chooseus_button_name') }}</b></span>
                                            @endif
                                        </div>
                                        <div class="col-6">
                                            <label for="s4_chooseus_button_url"
                                                class="form-label required-field">URL</label>
                                            <input type="text" class="form-control" id="s4_chooseus_button_url"
                                                name="s4_chooseus_button_url"
                                                value="{{ !empty($HomeChooseUs->s4_chooseus_button_url) ? $HomeChooseUs->s4_chooseus_button_url : '' }}" />
                                            @if ($errors->has('s4_chooseus_button_url'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s4_chooseus_button_url') }}</b></span>
                                            @endif
                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-4">
                                    <div class=" mb-2 s4_chooseus_center_image_path">
                                        <label for="s4_chooseus_center_image_path"
                                            class="form-label required-field">Center Image</label>
                                        <p class="img-note text-gray mb-1">Note: Image Size-W(309px)*H(295px) <br> Upload
                                            only jpg, jpeg, png & svg files.</p>
                                        <input type="file" data-plugins="dropify" name="s4_chooseus_center_image_path"
                                            size="40" accept="image/*" id="s4_chooseus_center_image_path"
                                            data-default-file="{{ !empty($HomeChooseUs->s4_chooseus_center_image_path) && Storage::exists($HomeChooseUs->s4_chooseus_center_image_path) ? url('/') . Storage::url($HomeChooseUs->s4_chooseus_center_image_path) : '' }}" />
                                        @if ($errors->has('s4_chooseus_center_image_path'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s4_chooseus_center_image_path') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s4_chooseus_center_image" id="alt_text_s4_chooseus_center_image" value="{{ !empty($HomeChooseUs->alt_text_s4_chooseus_center_image) ? $HomeChooseUs->alt_text_s4_chooseus_center_image : '' }}">
                                            </div>
                                </div>

                            </div>



                            <div class="row mt-2">
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c1_heading"
                                                    class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" id="s4_chooseus_c1_heading"
                                                    name="s4_chooseus_c1_heading"
                                                    value="{{ !empty($HomeChooseUs->s4_chooseus_c1_heading) ? $HomeChooseUs->s4_chooseus_c1_heading : '' }}" />
                                                @if ($errors->has('s4_chooseus_c1_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c1_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c1_description"
                                                    class="form-label required-field">Description</label>
                                                <textarea type="text" rows="5" class="form-control " id="s4_chooseus_c1_description"
                                                    name="s4_chooseus_c1_description" value="">{{ !empty($HomeChooseUs->s4_chooseus_c1_description) ? $HomeChooseUs->s4_chooseus_c1_description : '' }}</textarea>
                                                @if ($errors->has('s4_chooseus_c1_description'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c1_description') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s4_chooseus_c1_image_path">
                                                <label for="s4_chooseus_c1_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s4_chooseus_c1_image_path" size="40"
                                                    id="s4_chooseus_c1_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeChooseUs->s4_chooseus_c1_image_path) && Storage::exists($HomeChooseUs->s4_chooseus_c1_image_path) ? url('/') . Storage::url($HomeChooseUs->s4_chooseus_c1_image_path) : '' }}" />
                                                @if ($errors->has('s4_chooseus_c1_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c1_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s4_chooseus_c1_image" id="alt_text_s4_chooseus_c1_image" value="{{ !empty($HomeChooseUs->alt_text_s4_chooseus_c1_image) ? $HomeChooseUs->alt_text_s4_chooseus_c1_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c2_heading"
                                                    class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" id="s4_chooseus_c2_heading"
                                                    name="s4_chooseus_c2_heading"
                                                    value="{{ !empty($HomeChooseUs->s4_chooseus_c2_heading) ? $HomeChooseUs->s4_chooseus_c2_heading : '' }}" />
                                                @if ($errors->has('s4_chooseus_c2_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c2_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c2_description"
                                                    class="form-label required-field">Description</label>
                                                <textarea type="text" rows="5" class="form-control " id="s4_chooseus_c2_description"
                                                    name="s4_chooseus_c2_description" value="">{{ !empty($HomeChooseUs->s4_chooseus_c2_description) ? $HomeChooseUs->s4_chooseus_c2_description : '' }}</textarea>
                                                @if ($errors->has('s4_chooseus_c2_description'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c2_description') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s4_chooseus_c2_image_path">
                                                <label for="s4_chooseus_c2_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s4_chooseus_c2_image_path" size="40"
                                                    id="s4_chooseus_c2_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeChooseUs->s4_chooseus_c2_image_path) && Storage::exists($HomeChooseUs->s4_chooseus_c2_image_path) ? url('/') . Storage::url($HomeChooseUs->s4_chooseus_c2_image_path) : '' }}" />
                                                @if ($errors->has('s4_chooseus_c2_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c2_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s4_chooseus_c2_image" id="alt_text_s4_chooseus_c2_image" value="{{ !empty($HomeChooseUs->alt_text_s4_chooseus_c2_image) ? $HomeChooseUs->alt_text_s4_chooseus_c2_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c3_heading"
                                                    class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" id="s4_chooseus_c3_heading"
                                                    name="s4_chooseus_c3_heading"
                                                    value="{{ !empty($HomeChooseUs->s4_chooseus_c3_heading) ? $HomeChooseUs->s4_chooseus_c3_heading : '' }}" />
                                                @if ($errors->has('s4_chooseus_c3_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c3_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c3_description"
                                                    class="form-label required-field">Description</label>
                                                <textarea type="text" rows="5" class="form-control " id="s4_chooseus_c3_description"
                                                    name="s4_chooseus_c3_description" value="">{{ !empty($HomeChooseUs->s4_chooseus_c3_description) ? $HomeChooseUs->s4_chooseus_c3_description : '' }}</textarea>
                                                @if ($errors->has('s4_chooseus_c3_description'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c3_description') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s4_chooseus_c3_image_path">
                                                <label for="s4_chooseus_c3_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s4_chooseus_c3_image_path" size="40"
                                                    id="s4_chooseus_c3_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeChooseUs->s4_chooseus_c3_image_path) && Storage::exists($HomeChooseUs->s4_chooseus_c3_image_path) ? url('/') . Storage::url($HomeChooseUs->s4_chooseus_c3_image_path) : '' }}" />
                                                @if ($errors->has('s4_chooseus_c3_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c3_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s4_chooseus_c3_image" id="alt_text_s4_chooseus_c3_image" value="{{ !empty($HomeChooseUs->alt_text_s4_chooseus_c3_image) ? $HomeChooseUs->alt_text_s4_chooseus_c3_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c4_heading"
                                                    class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" id="s4_chooseus_c4_heading"
                                                    name="s4_chooseus_c4_heading"
                                                    value="{{ !empty($HomeChooseUs->s4_chooseus_c4_heading) ? $HomeChooseUs->s4_chooseus_c4_heading : '' }}" />
                                                @if ($errors->has('s4_chooseus_c4_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c4_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c4_description"
                                                    class="form-label required-field">Description</label>
                                                <textarea type="text" rows="5" class="form-control " id="s4_chooseus_c4_description"
                                                    name="s4_chooseus_c4_description" value="">{{ !empty($HomeChooseUs->s4_chooseus_c4_description) ? $HomeChooseUs->s4_chooseus_c4_description : '' }}</textarea>
                                                @if ($errors->has('s4_chooseus_c4_description'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c4_description') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s4_chooseus_c4_image_path">
                                                <label for="s4_chooseus_c4_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s4_chooseus_c4_image_path" size="40"
                                                    id="s4_chooseus_c4_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeChooseUs->s4_chooseus_c4_image_path) && Storage::exists($HomeChooseUs->s4_chooseus_c4_image_path) ? url('/') . Storage::url($HomeChooseUs->s4_chooseus_c4_image_path) : '' }}" />
                                                @if ($errors->has('s4_chooseus_c4_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c4_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s4_chooseus_c4_image" id="alt_text_s4_chooseus_c4_image" value="{{ !empty($HomeChooseUs->alt_text_s4_chooseus_c4_image) ? $HomeChooseUs->alt_text_s4_chooseus_c4_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c5_heading"
                                                    class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" id="s4_chooseus_c5_heading"
                                                    name="s4_chooseus_c5_heading"
                                                    value="{{ !empty($HomeChooseUs->s4_chooseus_c5_heading) ? $HomeChooseUs->s4_chooseus_c5_heading : '' }}" />
                                                @if ($errors->has('s4_chooseus_c5_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c5_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c5_description"
                                                    class="form-label required-field">Description</label>
                                                <textarea type="text" rows="5" class="form-control " id="s4_chooseus_c5_description"
                                                    name="s4_chooseus_c5_description" value="">{{ !empty($HomeChooseUs->s4_chooseus_c5_description) ? $HomeChooseUs->s4_chooseus_c5_description : '' }}</textarea>
                                                @if ($errors->has('s4_chooseus_c5_description'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c5_description') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s4_chooseus_c5_image_path">
                                                <label for="s4_chooseus_c5_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s4_chooseus_c5_image_path" size="40"
                                                    id="s4_chooseus_c5_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeChooseUs->s4_chooseus_c5_image_path) && Storage::exists($HomeChooseUs->s4_chooseus_c5_image_path) ? url('/') . Storage::url($HomeChooseUs->s4_chooseus_c5_image_path) : '' }}" />
                                                @if ($errors->has('s4_chooseus_c5_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c5_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s4_chooseus_c5_image" id="alt_text_s4_chooseus_c5_image" value="{{ !empty($HomeChooseUs->alt_text_s4_chooseus_c5_image) ? $HomeChooseUs->alt_text_s4_chooseus_c5_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c6_heading"
                                                    class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" id="s4_chooseus_c6_heading"
                                                    name="s4_chooseus_c6_heading"
                                                    value="{{ !empty($HomeChooseUs->s4_chooseus_c6_heading) ? $HomeChooseUs->s4_chooseus_c6_heading : '' }}" />
                                                @if ($errors->has('s4_chooseus_c6_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c6_heading') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="s4_chooseus_c6_description"
                                                    class="form-label required-field">Description</label>
                                                <textarea type="text" rows="5" class="form-control " id="s4_chooseus_c6_description"
                                                    name="s4_chooseus_c6_description" value="">{{ !empty($HomeChooseUs->s4_chooseus_c6_description) ? $HomeChooseUs->s4_chooseus_c6_description : '' }}</textarea>
                                                @if ($errors->has('s4_chooseus_c6_description'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c6_description') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2 s4_chooseus_c6_image_path">
                                                <label for="s4_chooseus_c6_image_path"
                                                    class="form-label required-field">Image</label>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                    <br> Upload only jpg, jpeg, png & svg files.
                                                </p>
                                                <input type="file" data-plugins="dropify"
                                                    name="s4_chooseus_c6_image_path" size="40"
                                                    id="s4_chooseus_c6_image_path" accept="image/*"
                                                    data-default-file="{{ !empty($HomeChooseUs->s4_chooseus_c6_image_path) && Storage::exists($HomeChooseUs->s4_chooseus_c6_image_path) ? url('/') . Storage::url($HomeChooseUs->s4_chooseus_c6_image_path) : '' }}" />
                                                @if ($errors->has('s4_chooseus_c6_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s4_chooseus_c6_image_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s4_chooseus_c6_image" id="alt_text_s4_chooseus_c6_image" value="{{ !empty($HomeChooseUs->alt_text_s4_chooseus_c6_image) ? $HomeChooseUs->alt_text_s4_chooseus_c6_image : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button class="btn btn-success" name="form6"
                                        type="submit">{{ !empty($HomeChooseUs) ? 'Update' : 'Submit' }}</button>
                                    @if (empty($HomeChooseUs))
                                        <button type="reset" class="btn btn-danger rst5"> Cancel </button>
                                    @endif
                                </div>
                                <!-- Bootstrap Switch -->
                                <div class="form-check form-switch">
                                    <input class="form-check-input web-section-switch" value="section-4-why-choose-us"
                                        name="section-4-why-choose-us" type="checkbox" id="flexSwitchCheckDefault"
                                        {{ in_array('section-4-why-choose-us', $WebPermissionArray) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexSwitchCheckDefault" id="switchLabel">
                                        {{ in_array('section-4-why-choose-us', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 5 --}}
        <div class="row">
            <div class="col-12">
                <div class="mb-1 justify-content-between d-flex align-items-center">
                    <h4 class="header-title ">Section 5 - Process </h4>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ url('/admin/home-store') }}" method="post" enctype="multipart/form-data"
                            id="form7">
                            @csrf
                            <input type="hidden" class="form-control" id="id" name="id"
                                value="{{ !empty($Home->id) ? $Home->id : '' }}">
                            <div class="row">
                                <div class="mb-2 col-12">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="s5_process_heading"
                                                class="form-label required-field">Heading</label>
                                            <input type="text" class="form-control" id="s5_process_heading"
                                                name="s5_process_heading"
                                                value="{{ !empty($Home->s5_process_heading) ? $Home->s5_process_heading : '' }}" />
                                            @if ($errors->has('s5_process_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s5_process_heading') }}</b></span>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label for="s5_process_sub_heading" class="form-label required-field">Sub
                                                Heading</label>
                                            <input type="text" class="form-control" id="s5_process_sub_heading"
                                                name="s5_process_sub_heading"
                                                value="{{ !empty($Home->s5_process_sub_heading) ? $Home->s5_process_sub_heading : '' }}" />
                                            @if ($errors->has('s5_process_sub_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s5_process_sub_heading') }}</b></span>
                                            @endif
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button class="btn btn-success" name="form7"
                                        type="submit">{{ !empty($Home) ? 'Update' : 'Submit' }}</button>
                                    @if (empty($Home))
                                        <button type="reset" class="btn btn-danger"> Cancel </button>
                                    @endif
                                </div>
                                <!-- Bootstrap Switch -->
                                <div class="form-check form-switch">
                                    <input class="form-check-input web-section-switch" value="section-5-process"
                                        name="section-5-process" type="checkbox" id="flexSwitchCheckDefault"
                                        {{ in_array('section-5-process', $WebPermissionArray) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexSwitchCheckDefault" id="switchLabel">
                                        {{ in_array('section-5-process', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        {{-- Section 6- Client Feedback --}}
        <div class="row">
            <div class="col-12">
                <div class="mb-1 justify-content-between d-flex align-items-center">
                    <h4 class="header-title ">Section 6 - Client Feedback </h4>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ url('/admin/home-store') }}" method="post" enctype="multipart/form-data"
                            id="form8">
                            @csrf
                            <input type="hidden" class="form-control" id="id" name="id"
                                value="{{ !empty($Home->id) ? $Home->id : '' }}">
                            <div class="row">
                                <div class="mb-2 col-12">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="s6_feedback_heading"
                                                class="form-label required-field">Heading</label>
                                            <input type="text" class="form-control" id="s6_feedback_heading"
                                                name="s6_feedback_heading"
                                                value="{{ !empty($Home->s6_feedback_heading) ? $Home->s6_feedback_heading : '' }}" />
                                            @if ($errors->has('s6_feedback_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s6_feedback_heading') }}</b></span>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label for="s6_feedback_sub_heading" class="form-label required-field">Sub
                                                Heading</label>
                                            <input type="text" class="form-control" id="s6_feedback_sub_heading"
                                                name="s6_feedback_sub_heading"
                                                value="{{ !empty($Home->s6_feedback_sub_heading) ? $Home->s6_feedback_sub_heading : '' }}" />
                                            @if ($errors->has('s6_feedback_sub_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s6_feedback_sub_heading') }}</b></span>
                                            @endif
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button class="btn btn-success" name="form8"
                                        type="submit">{{ !empty($Home) ? 'Update' : 'Submit' }}</button>
                                    @if (empty($Home))
                                        <button type="reset" class="btn btn-danger"> Cancel </button>
                                    @endif
                                </div>
                                <!-- Bootstrap Switch -->
                                <div class="form-check form-switch">
                                    <input class="form-check-input web-section-switch" value="section-6-client-feedback"
                                        name="section-6-client-feedback" type="checkbox" id="flexSwitchCheckDefault"
                                        {{ in_array('section-6-client-feedback', $WebPermissionArray) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexSwitchCheckDefault" id="switchLabel">
                                        {{ in_array('section-6-client-feedback', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 7 - Call to Action --}}

        <div class="row">
            <div class="col-12">
                <div class="mb-1 justify-content-between d-flex align-items-center">
                    <h4 class="header-title ">Section 7 - Call to Action</h4>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ url('/admin/home-store') }}" method="post" enctype="multipart/form-data"
                            id="form9">
                            @csrf
                            <input type="hidden" class="form-control" id="id" name="id"
                                value="{{ !empty($Home->id) ? $Home->id : '' }}">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="row mb-2">
                                        <div class="col-6">
                                            <label for="s7_call_heading"
                                                class="form-label required-field">Heading</label>
                                            <input type="text" class="form-control" id="s7_call_heading"
                                                name="s7_call_heading"
                                                value="{{ !empty($Home->s7_call_heading) ? $Home->s7_call_heading : '' }}">
                                            @if ($errors->has('s7_call_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s7_call_heading') }}</b></span>
                                            @endif
                                        </div>
                                        <div class="col-6">
                                            <label for="s7_call_sub_heading" class="form-label required-field">Sub
                                                Heading</label>
                                            <input type="text" class="form-control" id="s7_call_sub_heading"
                                                name="s7_call_sub_heading"
                                                value="{{ !empty($Home->s7_call_sub_heading) ? $Home->s7_call_sub_heading : '' }}">
                                            @if ($errors->has('s7_call_sub_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s7_call_sub_heading') }}</b></span>
                                            @endif
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="s7_button_name" class="form-label required-field">Button
                                                Name</label>
                                            <input type="text" class="form-control" id="s7_button_name"
                                                name="s7_button_name"
                                                value="{{ !empty($Home->s7_button_name) ? $Home->s7_button_name : '' }}">
                                            @if ($errors->has('s7_button_name'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s7_button_name') }}</b></span>
                                            @endif
                                        </div>
                                        <div class="col-6">
                                            <label for="s7_button_url" class="form-label required-field">Button
                                                URL</label>
                                            <input type="text" class="form-control" id="s7_button_url"
                                                name="s7_button_url"
                                                value="{{ !empty($Home->s7_button_url) ? $Home->s7_button_url : '' }}">
                                            @if ($errors->has('s7_button_url'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s7_button_url') }}</b></span>
                                            @endif
                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-4">
                                    <div class=" mb-2 s7_call_image_path">
                                        <label for="s7_call_image_path" class="form-label required-field">Background
                                            Image</label>
                                        <p class="img-note text-gray mb-1">Note: Image Size-W(1900px)*H(800px) <br> Upload
                                            only jpg, jpeg, png & svg files.</p>
                                        <input type="file" data-plugins="dropify" name="s7_call_image_path"
                                            size="40" accept="image/*" id="s7_call_image_path"
                                            data-default-file="{{ !empty($Home->s7_call_image_path) && Storage::exists($Home->s7_call_image_path) ? url('/') . Storage::url($Home->s7_call_image_path) : '' }}" />
                                        @if ($errors->has('s7_call_image_path'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s7_call_image_path') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s7_call_image_path" id="alt_text_s7_call_image_path" value="{{ !empty($Home->alt_text_s7_call_image_path) ? $Home->alt_text_s7_call_image_path : '' }}">
                                            </div>

                                </div>

                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button class="btn btn-success" name="form9"
                                        type="submit">{{ !empty($Home) ? 'Update' : 'Submit' }}</button>
                                    @if (empty($Home))
                                        <button type="reset" class="btn btn-danger rst6"> Cancel </button>
                                    @endif
                                </div>
                                <!-- Bootstrap Switch -->
                                <div class="form-check form-switch">
                                    <input class="form-check-input web-section-switch" value="section-7-call-to-action"
                                        name="section-7-call-to-action" type="checkbox" id="flexSwitchCheckDefault"
                                        {{ in_array('section-7-call-to-action', $WebPermissionArray) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexSwitchCheckDefault" id="switchLabel">
                                        {{ in_array('section-7-call-to-action', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 8 - Blogs --}}

        <div class="row">
            <div class="col-12">
                <div class="mb-1 justify-content-between d-flex align-items-center">
                    <h4 class="header-title ">Section 8 - Blogs</h4>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ url('/admin/home-store') }}" method="post" enctype="multipart/form-data"
                            id="form10">
                            @csrf
                            <input type="hidden" class="form-control" id="id" name="id"
                                value="{{ !empty($Home->id) ? $Home->id : '' }}">
                            <div class="row">
                                <div class="mb-2 col-12">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="s8_blog_heading"
                                                class="form-label required-field">Heading</label>
                                            <input type="text" class="form-control" id="s8_blog_heading"
                                                name="s8_blog_heading"
                                                value="{{ !empty($Home->s8_blog_heading) ? $Home->s8_blog_heading : '' }}" />
                                            @if ($errors->has('s8_blog_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s8_blog_heading') }}</b></span>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label for="s8_blog_sub_heading" class="form-label required-field">Sub
                                                Heading</label>
                                            <input type="text" class="form-control" id="s8_blog_sub_heading"
                                                name="s8_blog_sub_heading"
                                                value="{{ !empty($Home->s8_blog_sub_heading) ? $Home->s8_blog_sub_heading : '' }}" />
                                            @if ($errors->has('s8_blog_sub_heading'))
                                                <span
                                                    class="text-danger"><b>{{ $errors->first('s8_blog_sub_heading') }}</b></span>
                                            @endif
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button class="btn btn-success" name="form10"
                                        type="submit">{{ !empty($Home) ? 'Update' : 'Submit' }}</button>
                                    @if (empty($Home))
                                        <button type="reset" class="btn btn-danger"> Cancel </button>
                                    @endif
                                </div>
                                <!-- Bootstrap Switch -->
                                <div class="form-check form-switch">
                                    <input class="form-check-input web-section-switch" value="section-8-blogs"
                                        name="section-8-blogs" type="checkbox" id="flexSwitchCheckDefault"
                                        {{ in_array('section-8-blogs', $WebPermissionArray) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexSwitchCheckDefault" id="switchLabel">
                                        {{ in_array('section-8-blogs', $WebPermissionArray) ? 'ON' : 'OFF' }}
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-12">
            <div class="mb-2 justify-content-between d-flex align-items-center">
                <h4 class="header-title ">SEO Content</h4>
            </div>
            <div class="card">
                <div class="card-body">
                    <form action="{{ url('/admin/home-store') }}" method="post" enctype="multipart/form-data"
                        id="form11">
                        @csrf
                        <input type="hidden" class="form-control" id="id" name="id" value="1">

                        <div class="mb-2">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title"
                                value="{{ !empty($Home->meta_title) ? $Home->meta_title : '' }}">
                        </div>

                        <div class="mb-2">
                            <label for="meta_keyword" class="form-label">Meta Keywords</label>
                            <input type="text" class="form-control" id="meta_keyword" name="meta_keyword"
                                value="{{ !empty($Home->meta_keyword) ? $Home->meta_keyword : '' }}">
                        </div>

                        <div class="mb-2">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea class="form-control" rows="3" id="meta_description" name="meta_description">{{ !empty($Home->meta_description) ? $Home->meta_description : '' }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button class="btn btn-success" name="form11"
                                    type="submit">{{ !empty($Home) ? 'Update' : 'Submit' }}</button>
                                @if (empty($Home))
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
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 200
            });
        });
    </script>
    <script src="{{ URL::asset('admin_panel/controller_js/cn_home.js') }}"></script>
@endsection
