@section('meta_title')
    About Us | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')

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
                                <form action="{{ url('admin/about-store') }}" method="post" enctype="multipart/form-data"
                                    id="form1">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($About->id) ? $About->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <div class="row">
                                                <!-- Left side (Heading + Description) -->
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2">
                                                            <label for="banner_heading" class="form-label required-field">Heading</label>
                                                            <input type="text" class="form-control" id="banner_heading"
                                                                name="banner_heading"
                                                                value="{{ !empty($About->banner_heading) ? $About->banner_heading : '' }}" />
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right side (Images) -->
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2 banner_image_path">
                                                            <label for="banner_image_path" class="form-label required-field">Banner
                                                                Image</label>
                                                            <p class="img-note text-gray mb-1">Note: Image
                                                                Size-W(1900px)*H(578px)  <br> Upload only jpg, jpeg, png & svg files.</p>
                                                            <input type="file" data-plugins="dropify"
                                                                name="banner_image_path" id="banner_image_path"
                                                                size="40" accept="image/*"
                                                                data-default-file="{{ !empty($About->banner_image_path) && Storage::exists($About->banner_image_path) ? url('/') . Storage::url($About->banner_image_path) : '' }}" />
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
<div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_banner" id="alt_text_banner" value="{{ !empty($About->alt_text_banner) ? $About->alt_text_banner : '' }}">
                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form1"
                                                type="submit">{{ !empty($About) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($About))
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
                            <h4 class="header-title ">Section 1 - About Us</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/about-store') }}" method="post" enctype="multipart/form-data"
                                    id="form2">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($About) ? $About->id : '' }}">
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
                                                                value="{{ !empty($About->section_1_heading) ? $About->section_1_heading : '' }}" />
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <label for="section_1_sub_heading" class="form-label required-field">Sub
                                                                Heading</label>
                                                            <input type="text" class="form-control"
                                                                id="section_1_sub_heading" name="section_1_sub_heading"
                                                                value="{{ !empty($About->section_1_sub_heading) ? $About->section_1_sub_heading : '' }}" />
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-12 section_1_description">
                                                            <label for="section_1_description"
                                                                class="form-label required-field">Description</label>
                                                            <textarea rows="5" class="form-control summernote" id="section_1_description" name="section_1_description">{{ !empty($About->section_1_description) ? $About->section_1_description : '' }}</textarea>
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right side (Images) -->
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-0 mt-2 section_1_center_image_path">
                                                            <label for="section_1_center_image_path"
                                                                class="form-label required-field">Center
                                                                Image</label>
                                                            <p class="img-note text-gray mb-1">Note: Image
                                                                Size-W(480px)*H(563px)  <br> Upload only jpg, jpeg, png & svg files.</p>
                                                            <input type="file" data-plugins="dropify"
                                                                name="section_1_center_image_path"
                                                                id="section_1_center_image_path" size="40"
                                                                accept="image/*"
                                                                data-default-file="{{ !empty($About->section_1_center_image_path) && Storage::exists($About->section_1_center_image_path) ? url('/') . Storage::url($About->section_1_center_image_path) : '' }}" />
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s1_center_image" id="alt_text_s1_center_image" value="{{ !empty($About->alt_text_s1_center_image) ? $About->alt_text_s1_center_image : '' }}">
                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row mb-2">

                                        <div class="col-lg-4">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="mb-2">
                                                        <label for="s1_c1_heading" class="form-label required-field">Heading</label>
                                                        <input type="text" class="form-control" id="s1_c1_heading"
                                                            name="s1_c1_heading"
                                                            value="{{ !empty($About->s1_c1_heading) ? $About->s1_c1_heading : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="s1_c1_description"
                                                            class="form-label required-field">Description</label>
                                                        <textarea rows="10" class="form-control" id="s1_c1_description" name="s1_c1_description">{{ !empty($About->s1_c1_description) ? $About->s1_c1_description : '' }}</textarea>
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="mb-2">
                                                        <label for="s1_c2_heading" class="form-label required-field">Heading</label>
                                                        <input type="text" class="form-control" id="s1_c2_heading"
                                                            name="s1_c2_heading"
                                                            value="{{ !empty($About->s1_c2_heading) ? $About->s1_c2_heading : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="s1_c2_description"
                                                            class="form-label required-field">Description</label>
                                                        <textarea rows="10" class="form-control" id="s1_c2_description" name="s1_c2_description">{{ !empty($About->s1_c2_description) ? $About->s1_c2_description : '' }}</textarea>
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="mb-2">
                                                        <label for="s1_c3_heading" class="form-label required-field">Heading</label>
                                                        <input type="text" class="form-control" id="s1_c3_heading"
                                                            name="s1_c3_heading"
                                                            value="{{ !empty($About->s1_c3_heading) ? $About->s1_c3_heading : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="s1_c3_description"
                                                            class="form-label required-field">Description</label>
                                                        <textarea rows="10" class="form-control" id="s1_c3_description" name="s1_c3_description">{{ !empty($About->s1_c3_description) ? $About->s1_c3_description : '' }}</textarea>
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form2"
                                                type="submit">{{ !empty($About) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($About))
                                                <button type="reset" class="btn btn-danger rst2"> Cancel </button>
                                            @endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="section-1-about-us" name="section-1-about-us" type="checkbox" id="flexSwitchCheckDefault"
                                            {{ in_array('section-1-about-us',$WebPermissionArray) ? 'checked' : ''}}
                                            >
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                            {{ in_array('section-1-about-us',$WebPermissionArray) ? 'ON' : 'OFF'}}
                                            
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="row">
                    <div class="col-12">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Section 2</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/about-store') }}" method="post"
                                    enctype="multipart/form-data" id="form3">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($About) ? $About->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <div class="row">
                                                <!-- Left side (Heading + Description) -->
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-4 mb-2">
                                                            <label for="section_2_top_heading" class="form-label required-field">Top
                                                                Heading</label>
                                                            <input type="text" class="form-control"
                                                                id="section_2_top_heading" name="section_2_top_heading"
                                                                value="{{ !empty($About->section_2_top_heading) ? $About->section_2_top_heading : '' }}">
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="col-8 mb-2">
                                                            <label for="section_2_heading"
                                                                class="form-label required-field">Heading</label>
                                                            <input type="text" class="form-control"
                                                                id="section_2_heading" name="section_2_heading"
                                                                value="{{ !empty($About->section_2_heading) ? $About->section_2_heading : '' }}">
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-12 mb-2 section_2_description">
                                                            <label for="section_2_description"
                                                                class="form-label required-field">Description</label>
                                                            <textarea rows="5" class="form-control summernote" id="section_2_description" name="section_2_description">{{ !empty($About->section_2_description) ? $About->section_2_description : '' }}</textarea>
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                </div>

                                                <!-- Right side (Images) -->
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2 s2_before_image_path">
                                                            <label for="s2_before_image_path" class="form-label required-field">Before
                                                                Image</label>
                                                            <p class="img-note text-gray mb-1">Note: Image
                                                                Size-W(672px)*H(560px)  <br> Upload only jpg, jpeg, png & svg files.</p>
                                                            <input type="file" data-plugins="dropify"
                                                                name="s2_before_image_path" id="s2_before_image_path"
                                                                size="40" accept="image/*"
                                                                data-default-file="{{ !empty($About->s2_before_image_path) && Storage::exists($About->s2_before_image_path) ? url('/') . Storage::url($About->s2_before_image_path) : '' }}" />
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_before_image" id="alt_text_s2_before_image" value="{{ !empty($About->alt_text_s2_before_image) ? $About->alt_text_s2_before_image : '' }}">
                                            </div>
                                                        <div class="col-md-12 mb-2 s2_after_image_path">
                                                            <label for="s2_after_image_path" class="form-label required-field">After
                                                                Image</label>
                                                            <p class="img-note text-gray mb-1">Note: Image
                                                                Size-W(672px)*H(560px)  <br> Upload only jpg, jpeg, png & svg files.</p>
                                                            <input type="file" data-plugins="dropify"
                                                                id="s2_after_image_path" name="s2_after_image_path"
                                                                size="40" accept="image/*"
                                                                data-default-file="{{ !empty($About->s2_after_image_path) && Storage::exists($About->s2_after_image_path) ? url('/') . Storage::url($About->s2_after_image_path) : '' }}" />
                                                            @if ($errors->has('s1_banner_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_s2_after_image" id="alt_text_s2_after_image" value="{{ !empty($About->alt_text_s2_after_image) ? $About->alt_text_s2_after_image : '' }}">
                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form3"
                                                type="submit">{{ !empty($About) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($About))
                                                <button type="reset" class="btn btn-danger rst3"> Cancel </button>
                                            @endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="section-2-about-us" name="section-2-about-us" type="checkbox" id="flexSwitchCheckDefault" {{ in_array('section-2-about-us',$WebPermissionArray) ? 'checked' : ''}}>
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                            {{ in_array('section-2-about-us',$WebPermissionArray) ? 'ON' : 'OFF'}}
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
                            <h4 class="header-title ">Section 3 - Portfolio</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/about-store') }}" method="post"
                                    enctype="multipart/form-data" id="form4">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($About) ? $About->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="s3_portfolio_heading" class="form-label required-field">Heading</label>
                                                    <input type="text" class="form-control" id="s3_portfolio_heading"
                                                        name="s3_portfolio_heading"
                                                        value="{{ !empty($About->s3_portfolio_heading) ? $About->s3_portfolio_heading : '' }}" />
                                                    @if ($errors->has('s1_banner_heading'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                    @endif
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="s3_portfolio_sub_heading" class="form-label required-field">Sub
                                                        Heading</label>
                                                    <input type="text" class="form-control"
                                                        id="s3_portfolio_sub_heading" name="s3_portfolio_sub_heading"
                                                        value="{{ !empty($About->s3_portfolio_sub_heading) ? $About->s3_portfolio_sub_heading : '' }}" />
                                                    @if ($errors->has('s1_banner_heading'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form4"
                                                type="submit">{{ !empty($About) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($About))
                                                <button type="reset" class="btn btn-danger"> Cancel </button>
                                            @endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="section-3-portfolio" name="section-3-portfolio" type="checkbox" id="flexSwitchCheckDefault" {{ in_array('section-3-portfolio',$WebPermissionArray) ? 'checked' : ''}}>
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">{{ in_array('section-3-portfolio',$WebPermissionArray) ? 'ON' : 'OFF'}}</label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 4 - Process --}}
                <div class="row">
                    <div class="col-12">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Section 4 - Process</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/about-store') }}" method="post"
                                    enctype="multipart/form-data" id="form5">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($About) ? $About->id : '' }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <label for="s4_process_heading" class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" id="s4_process_heading"
                                                    name="s4_process_heading"
                                                    value="{{ !empty($About->s4_process_heading) ? $About->s4_process_heading : '' }}" />
                                                @if ($errors->has('s1_banner_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                @endif
                                            </div>


                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <label for="s4_process_sub_heading" class="form-label required-field">Sub Heading</label>
                                                <input type="text" class="form-control" id="s4_process_sub_heading"
                                                    name="s4_process_sub_heading"
                                                    value="{{ !empty($About->s4_process_sub_heading) ? $About->s4_process_sub_heading : '' }}" />
                                                @if ($errors->has('s1_banner_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                @endif
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-lg-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="mb-2">
                                                        <label for="s4_process_c1_heading"
                                                            class="form-label required-field">Heading</label>
                                                        <input type="text" class="form-control"
                                                            id="s4_process_c1_heading" name="s4_process_c1_heading"
                                                            value="{{ !empty($About->s4_process_c1_heading) ? $About->s4_process_c1_heading : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2 s4_process_c1_description">
                                                        <label for="s4_process_c1_description"
                                                            class="form-label required-field">Description</label>
                                                            <p class="img-note text-gray mb-1">Note: Min 33 characters required.</p>
                                                        <textarea type="text" rows="5" class="form-control " id="s4_process_c1_description"
                                                            name="s4_process_c1_description" value="">{{ !empty($About->s4_process_c1_description) ? $About->s4_process_c1_description : '' }}</textarea>
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2 s4_process_c1_image_path">
                                                        <label for="s4_process_c1_image_path"
                                                            class="form-label required-field">Image</label>
                                                        <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                             <br> Upload only jpg, jpeg, png & svg files.
                                                        </p>
                                                        <input type="file" data-plugins="dropify"
                                                            name="s4_process_c1_image_path" size="40"
                                                            id="s4_process_c1_image_path" accept="image/*"
                                                            data-default-file="{{ !empty($About->s4_process_c1_image_path) && Storage::exists($About->s4_process_c1_image_path) ? url('/') . Storage::url($About->s4_process_c1_image_path) : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_process_c1_image" id="alt_text_process_c1_image" value="{{ !empty($About->alt_text_process_c1_image) ? $About->alt_text_process_c1_image : '' }}">
                                            </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="mb-2">
                                                        <label for="s4_process_c2_heading"
                                                            class="form-label required-field">Heading</label>
                                                        <input type="text" class="form-control"
                                                            id="s4_process_c2_heading" name="s4_process_c2_heading"
                                                            value="{{ !empty($About->s4_process_c2_heading) ? $About->s4_process_c2_heading : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2 s4_process_c2_description">
                                                        <label for="s4_process_c2_description"
                                                            class="form-label required-field">Description</label>
                                                            <p class="img-note text-gray mb-1">Note: Min 33 characters required.</p>
                                                        <textarea type="text" rows="5" class="form-control " id="s4_process_c2_description"
                                                            name="s4_process_c2_description" value="">{{ !empty($About->s4_process_c2_description) ? $About->s4_process_c2_description : '' }}</textarea>
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2 s4_process_c2_image_path">
                                                        <label for="s4_process_c2_image_path"
                                                            class="form-label required-field">Image</label>
                                                        <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                             <br> Upload only jpg, jpeg, png & svg files.
                                                        </p>
                                                        <input type="file" data-plugins="dropify"
                                                            id="s4_process_c2_image_path" name="s4_process_c2_image_path"
                                                            size="40" accept="image/*"
                                                            data-default-file="{{ !empty($About->s4_process_c2_image_path) && Storage::exists($About->s4_process_c2_image_path) ? url('/') . Storage::url($About->s4_process_c2_image_path) : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_process_c2_image" id="alt_text_process_c2_image" value="{{ !empty($About->alt_text_process_c2_image) ? $About->alt_text_process_c2_image : '' }}">
                                            </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="mb-2">
                                                        <label for="s4_process_c3_heading"
                                                            class="form-label required-field">Heading</label>
                                                        <input type="text" class="form-control"
                                                            id="s4_process_c3_heading" name="s4_process_c3_heading"
                                                            value="{{ !empty($About->s4_process_c3_heading) ? $About->s4_process_c3_heading : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2 s4_process_c3_description">
                                                        <label for="s4_process_c3_description"
                                                            class="form-label required-field">Description</label>
                                                            <p class="img-note text-gray mb-1">Note: Min 33 characters required.</p>
                                                        <textarea type="text" rows="5" class="form-control " id="s4_process_c3_description"
                                                            name="s4_process_c3_description" value="">{{ !empty($About->s4_process_c3_description) ? $About->s4_process_c3_description : '' }}</textarea>
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2 s4_process_c3_image_path">
                                                        <label for="s4_process_c3_image_path"
                                                            class="form-label required-field">Image</label>
                                                        <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                             <br> Upload only jpg, jpeg, png & svg files.
                                                        </p>
                                                        <input type="file" data-plugins="dropify"
                                                            id="s4_process_c3_image_path" name="s4_process_c3_image_path"
                                                            size="40" accept="image/*"
                                                            data-default-file="{{ !empty($About->s4_process_c3_image_path) && Storage::exists($About->s4_process_c3_image_path) ? url('/') . Storage::url($About->s4_process_c3_image_path) : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_process_c3_image" id="alt_text_process_c3_image" value="{{ !empty($About->alt_text_process_c3_image) ? $About->alt_text_process_c2_image : '' }}">
                                            </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="mb-2">
                                                        <label for="s4_process_c4_heading"
                                                            class="form-label required-field">Heading</label>
                                                        <input type="text" class="form-control"
                                                            id="s4_process_c4_heading" name="s4_process_c4_heading"
                                                            value="{{ !empty($About->s4_process_c4_heading) ? $About->s4_process_c4_heading : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="s4_process_c4_description"
                                                            class="form-label required-field">Description</label>
                                                            <p class="img-note text-gray mb-1">Note: Min 33 characters required.</p>
                                                        <textarea type="text" rows="5" class="form-control " id="s4_process_c4_description"
                                                            name="s4_process_c4_description" value="">{{ !empty($About->s4_process_c4_description) ? $About->s4_process_c4_description : '' }}</textarea>
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2 s4_process_c4_image_path">
                                                        <label for="s4_process_c4_image_path"
                                                            class="form-label required-field">Image</label>
                                                        <p class="img-note text-gray mb-1">Note: Image Size-W(60px)*H(50px)
                                                             <br> Upload only jpg, jpeg, png & svg files.
                                                        </p>
                                                        <input type="file" data-plugins="dropify"
                                                            id="s4_process_c4_image_path" name="s4_process_c4_image_path"
                                                            size="40" accept="image/*"
                                                            data-default-file="{{ !empty($About->s4_process_c4_image_path) && Storage::exists($About->s4_process_c4_image_path) ? url('/') . Storage::url($About->s4_process_c4_image_path) : '' }}" />
                                                        @if ($errors->has('s1_banner_heading'))
                                                            <span
                                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_process_c4_image" id="alt_text_process_c4_image" value="{{ !empty($About->alt_text_process_c4_image) ? $About->alt_text_process_c4_image : '' }}">
                                            </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form5"
                                                type="submit">{{ !empty($About) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($About))
                                                <button type="reset" class="btn btn-danger rst4"> Cancel </button>
                                            @endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="section-4-process" name="section-4-process" type="checkbox" id="flexSwitchCheckDefault" {{ in_array('section-4-process',$WebPermissionArray) ? 'checked' : ''}}>
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                            {{ in_array('section-4-process',$WebPermissionArray) ? 'ON' : 'OFF'}}
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="row">
                    <div class="col-12">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Section 5 - Our Team</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/about-store') }}" method="post"
                                    enctype="multipart/form-data" id="form6">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($About) ? $About->id : '' }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <label for="s5_our_team_heading" class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" id="s5_our_team_heading"
                                                    name="s5_our_team_heading"
                                                    value="{{ !empty($About->s5_our_team_heading) ? $About->s5_our_team_heading : '' }}" />
                                                @if ($errors->has('s1_banner_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                @endif
                                            </div>


                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <label for="s5_our_team_sub_heading" class="form-label required-field">Sub
                                                    Heading</label>
                                                <input type="text" class="form-control" id="s5_our_team_sub_heading"
                                                    name="s5_our_team_sub_heading"
                                                    value="{{ !empty($About->s5_our_team_sub_heading) ? $About->s5_our_team_sub_heading : '' }}" />
                                                @if ($errors->has('s1_banner_heading'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                                @endif
                                            </div>
                                        </div>

                                    </div>





                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form6"
                                                type="submit">{{ !empty($About) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($About))
                                                <button type="reset" class="btn btn-danger"> Cancel </button>
                                            @endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="section-5-our-team" name="section-5-our-team" type="checkbox" id="flexSwitchCheckDefault" {{ in_array('section-5-our-team',$WebPermissionArray) ? 'checked' : ''}}>
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                            {{ in_array('section-5-our-team',$WebPermissionArray) ? 'ON' : 'OFF'}}
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">{{ !empty($TeamMember->id) ? 'Edit' : 'Add' }} Team Member</h4>
                        </div>
                        <div class="card department-card">
                            <form action="{{ url('admin/about-store') }}" method="post" id="form7"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" class="form-control" id="id" name="id"
                                    value="{{ !empty($TeamMember->id) ? $TeamMember->id : '' }}">
                                <div class="card-body">
                                    <div class="mb-2">
                                        <label for="name" class="form-label required-field">Name</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ !empty($TeamMember->name) ? $TeamMember->name : '' }}" />
                                        @if ($errors->has('s1_banner_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="designation" class="form-label required-field">Designation</label>
                                        <input type="text" class="form-control" id="designation" name="designation"
                                            value="{{ !empty($TeamMember->designation) ? $TeamMember->designation : '' }}" />
                                        @if ($errors->has('s1_banner_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="facebook_url" class="form-label required-field">Facebook URL</label>
                                        <input type="text" class="form-control" id="facebook_url" name="facebook_url"
                                            value="{{ !empty($TeamMember->facebook_url) ? $TeamMember->facebook_url : '' }}" />
                                        @if ($errors->has('s1_banner_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="instagram_url" class="form-label required-field">Instagram URL</label>
                                        <input type="text" class="form-control" id="instagram_url"
                                            name="instagram_url"
                                            value="{{ !empty($TeamMember->instagram_url) ? $TeamMember->instagram_url : '' }}" />
                                        @if ($errors->has('s1_banner_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="twitter_url" class="form-label required-field">X URL</label>
                                        <input type="text" class="form-control" id="twitter_url" name="twitter_url"
                                            value="{{ !empty($TeamMember->twitter_url) ? $TeamMember->twitter_url : '' }}" />
                                        @if ($errors->has('s1_banner_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <label for="linkedin_url" class="form-label required-field">LinkedIn URL</label>
                                        <input type="text" class="form-control" id="linkedin_url" name="linkedin_url"
                                            value="{{ !empty($TeamMember->linkedin_url) ? $TeamMember->linkedin_url : '' }}" />
                                        @if ($errors->has('s1_banner_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2 profile_image_path">
                                        <label for="profile_image_path" class="form-label required-field">Profile Image</label>
                                        <p class="img-note text-gray mb-1">Note: Image Size-W(309px)*H(295px)  <br> Upload only jpg, jpeg, png & svg files.</p>
                                        <input type="file" data-plugins="dropify" name="profile_image_path"
                                            id="profile_image_path" size="40" accept="image/*"
                                            data-default-file="{{ !empty($TeamMember->profile_image_path) && Storage::exists($TeamMember->profile_image_path) ? url('/') . Storage::url($TeamMember->profile_image_path) : '' }}" />
                                        @if ($errors->has('s1_banner_heading'))
                                            <span
                                                class="text-danger"><b>{{ $errors->first('s1_banner_heading') }}</b></span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_profile_image" id="alt_text_profile_image" value="{{ !empty($TeamMember->alt_text_profile_image) ? $TeamMember->alt_text_profile_image : '' }}">
                                            </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form7"
                                                type="submit">{{ !empty($TeamMember) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($TeamMember))
                                                <button type="reset" class="btn btn-danger rst5"> Cancel </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="mt-0 header-title">Team List</h4>
                        </div>
                        <div class="card">
                            <div class="card-body table-responsive department-card">
                                <table id="cims_data_table"
                                    class="table table-bordered table-bordered dt-responsiv w-100 ">
                                    <thead class="table-light">
                                        <tr role="row">
                                            <th style="width: 9%">Sr No</th>
                                            <th>Name</th>
                                            <th style="width: 20%">Designation</th>
                                            <th style="width: 5%">Status</th>
                                            <th style="width: 14%">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        {{-- <tr>
                                            <td>1</td>
                                            <td>John Doe</td>
                                            <td>Founder</td>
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
                                        </tr> --}}
                                    </tbody>
                                </table>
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
                            <form action="{{ url('admin/about-store') }}" method="post" id="form8"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" class="form-control" id="id" name="id"
                                    value="{{ !empty($About->id) ? $About->id : '' }}">

                                <div class="mb-2">
                                    <label for="meta_title" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"
                                        value="{{ !empty($About->meta_title) ? $About->meta_title : '' }}">
                                </div>

                                <div class="mb-2">
                                    <label for="meta_keyword" class="form-label">Meta Keywords</label>
                                    <input type="text" class="form-control" id="meta_keyword" name="meta_keyword"
                                        value="{{ !empty($About->meta_keyword) ? $About->meta_keyword : '' }}">
                                </div>

                                <div class="mb-2">
                                    <label for="meta_description" class="form-label">Meta Description</label>
                                    <textarea class="form-control" rows="3" id="meta_description" name="meta_description">{{ !empty($About->meta_description) ? $About->meta_description : '' }}</textarea>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <button class="btn btn-success" name="form8"
                                            type="submit">{{ !empty($About) ? 'Update' : 'Submit' }}</button>
                                        @if (empty($About))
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
    <script src="{{ URL::asset('admin_panel/controller_js/cn_about.js') }}"></script>
@endsection
