@extends('Admin.Layouts.layout')
@section('content')

<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="header-title ">Visual Settings</h4>
                    </div>
                    <div class="card department-card">
                        <div class="card-body">
                            <form action="{{ route('visual.settings.store') }}" method="post" id="visual_settings_form" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" id="id" name="id" value="{{ !empty($visual_settings->id) ? $visual_settings->id : '' }}">
                                <div class="row">
                                    <div class="col-lg-3 ">
                                        <div class="mt-1 logo_image_path">
                                            <p class="mb-1 required-field">Header Logo ( logo with text )</p>
                                            <p class="img-note text-gray mb-1">Note: logo Size-W(218px)*H(50px) <br>
                                            Upload only jpg,jpeg,png files.</p>
                                            <input type="file" data-plugins="dropify" name="logo_image_path" size="40" accept="image/jpeg,image/jpg,image/png,image/svg+xml" data-show-remove="false" data-default-file="{{ !empty($visual_settings->logo_image_path) && Storage::exists($visual_settings->logo_image_path) ? url('/').Storage::url($visual_settings->logo_image_path) : '' }}" alt="{{ !empty($visual_settings->logo_image_name) ? $visual_settings->logo_image_name : '' }}" />
                                            @if($errors->has('logo_image_path'))
                                            <span class="text-danger"><b>*</b> {{$errors->first('logo_image_path')}}</span>
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_logo_image" id="alt_text_logo_image" value="{{ !empty($visual_settings->alt_text_logo_image) ? $visual_settings->alt_text_logo_image : '' }}">
                                            </div>
                                    </div>
                                    {{-- <div class="col-lg-3">
                                        <div class="mt-1">
                                            <input type="file" data-plugins="dropify" name="mini_logo_image_path" size="40" accept=".png, .jpg, .jpeg, .gif, .webp" data-default-file="{{ !empty($visual_settings->mini_logo_image_path) && Storage::exists($visual_settings->mini_logo_image_path) ? url('/').Storage::url($visual_settings->mini_logo_image_path) : '' }}" alt="{{ !empty($visual_settings->mini_logo_image_path) ? $visual_settings->mini_logo_image_path : '' }}" />
                                            <p class="text-center mt-2 mb-0 required-field">Mini Logo ( logo without text )</p>
                                            @if($errors->has('mini_logo_image_path'))
                                            <span class="text-danger"><b>*</b> {{$errors->first('mini_logo_image_path')}}</span>
                                            @endif
                                        </div>
                                    </div> --}}
                                    <div class="col-lg-3">
                                        <div class="mt-1 mini_logo_image_path">
                                            <p class="mb-1 required-field">Footer Logo ( logo with text )</p>
                                            <p class="img-note text-gray mb-1">Note: logo Size-W(326px)*H(75px) <br>
                                            Upload only jpg,jpeg,png files.</p>
                                            <input type="file" data-plugins="dropify" name="mini_logo_image_path" size="40" accept="image/jpeg,image/jpg,image/png,image/svg+xml" data-show-remove="false" data-default-file="{{ !empty($visual_settings->mini_logo_image_path) && Storage::exists($visual_settings->mini_logo_image_path) ? url('/').Storage::url($visual_settings->mini_logo_image_path) : '' }}" alt="{{ !empty($visual_settings->mini_logo_image_name) ? $visual_settings->mini_logo_image_name : '' }}" />
                                            @if($errors->has('mini_logo_image_path'))
                                            <span class="text-danger"><b>*</b> {{$errors->first('mini_logo_image_path')}}</span>
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_mini_logo_image" id="alt_text_mini_logo_image" value="{{ !empty($visual_settings->alt_text_mini_logo_image) ? $visual_settings->alt_text_mini_logo_image : '' }}">
                                            </div>
                                    </div>

                                    <div class="col-lg-3 ">
                                        <div class="mt-1 favicon_image_path">
                                            <p class="mb-1 required-field">Favicon Logo ( logo for browser tab )</p>
                                            <p class="img-note text-gray mb-1">Note: logo Size-W(55px)*H(55px) <br>
                                            Upload only jpg,jpeg,png files.</p>
                                            <input type="file" data-plugins="dropify" name="favicon_image_path" size="40" accept="image/jpeg,image/jpg,image/png,image/svg+xml" data-show-remove="false" data-default-file="{{ !empty($visual_settings->favicon_image_path) && Storage::exists($visual_settings->favicon_image_path) ? url('/').Storage::url($visual_settings->favicon_image_path) : '' }}" alt="{{ !empty($visual_settings->favicon_image_name) ? $visual_settings->favicon_image_name : '' }}" />
                                            @if($errors->has('favicon_image_path'))
                                            <span class="text-danger"><b>*</b> {{$errors->first('favicon_image_path')}}</span>
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_fevicon_image" id="alt_text_fevicon_image" value="{{ !empty($visual_settings->alt_text_fevicon_image) ? $visual_settings->alt_text_fevicon_image : '' }}">
                                            </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="mt-1 logo_email_image_path">
                                            <p class=" mb-1 required-field">Email Logo ( logo appear in mails )<span class="text-danger"></span></p>
                                            <p class="img-note text-gray mb-1">Note: logo Size-W(326px)*H(75px) <br>
                                            Upload only jpg,jpeg,png files.</p>
                                            <input type="file" data-plugins="dropify" name="logo_email_image_path" size="40" accept="image/jpeg,image/jpg,image/png,image/svg+xml" data-show-remove="false" data-default-file="{{ !empty($visual_settings->logo_email_image_path) && Storage::exists($visual_settings->logo_email_image_path) ? url('/').Storage::url($visual_settings->logo_email_image_path) : '' }}" alt="{{ !empty($visual_settings->logo_email_image_name) ? $visual_settings->logo_email_image_name : '' }}" />
                                            @if($errors->has('logo_email_image_path'))
                                            <span class="text-danger"><b>*</b> {{$errors->first('logo_email_image_path')}}</span>
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_logo_email_image" id="alt_text_logo_email_image" value="{{ !empty($visual_settings->alt_text_logo_email_image) ? $visual_settings->alt_text_logo_email_image : '' }}">
                                            </div>
                                    </div>
                                   
                                    

                                </div>
                               

                                <button class="btn  btn-success mt-4" type="submit"> {{ !empty($visual_settings) ? 'Update' : 'Submit' }} </button>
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
    $(".setting").addClass("menuitem-active");
    $(".visual-setting").addClass("menuitem-active");
</script>

<script>
    $(document).ready(function () {


        $.validator.addMethod("checkFileType", function(value, element) {
            if (!element.files || !element.files[0]) {
                return true;
            }
            var fileType = element.files[0].type;
            var validExtensions = ['image/jpeg', 'image/jpg', 'image/png','image/svg+xml']; // Allowed file extensions
            return validExtensions.includes(fileType.toLowerCase());
        }, "Please select a valid image file (jpg, jpeg, png,svg).");

        $.validator.addMethod(
            "checkFileSize",
            function (value, element) {
                if (!element.files || !element.files[0]) return true; // Skip validation if no file is selected
                const maxSize = 4 * 1024 * 1024; // 4 MB in bytes
                return element.files[0].size <= maxSize; // Check if file size exceeds the limit
            },
            "File size must be less than 4 MB."
        );

        // Initialize form validation
        $("#visual_settings_form").validate({
            ignore: ".note-editor *", // Ignore Summernote editor elements
            debug: false,
            rules: {
                
                logo_image_path: {
                    required: function (element) {
                        return !$(element).data('dropify').settings.defaultFile;
                    },
                    checkFileType: true,
                    checkFileSize: true,
                },
                mini_logo_image_path: {
                    required: function (element) {
                        return !$(element).data('dropify').settings.defaultFile;
                    },
                  //  checkFileType: true,
                  //  checkFileSize: true,
                },
                logo_email_image_path: {
                    required: function (element) {
                        return !$(element).data('dropify').settings.defaultFile;
                    },
                    checkFileType: true,
                    checkFileSize: true,
                },
                favicon_image_path: {
                    required: function (element) {
                        return !$(element).data('dropify').settings.defaultFile;
                    },
                    checkFileType: true,
                    checkFileSize: true,
                },
                alt_text_logo_image: {
                    required: true,
                },
                alt_text_mini_logo_image: {
                    required: true,
                },
                alt_text_fevicon_image: {
                    required: true,
                },
                alt_text_logo_email_image: {
                    required: true,
                },
            },
            messages: {
                logo_image_path: {
                    required: "Full logo is required.",
                },
                mini_logo_image_path: {
                    required: "Mini logo is required.",
                },
                logo_email_image_path: {
                    required: "Email logo is required.",
                },
                favicon_image_path: {
                    required: "Favicon logo is required.",
                },
                alt_text_logo_image_path: {
                    required: 'Alt text required.',
                },
                alt_text_mini_logo_image: {
                    required: 'Alt text required.',
                },
                alt_text_fevicon_image: {
                    required: 'Alt text required.',
                },
                alt_text_logo_email_image: {
                    required: 'Alt text required.',
                },
                
            },
            errorElement: "span",
            errorPlacement: function (error, element) {
                error.addClass("text-danger");
                if (element.attr("name") === "logo_image_path") {
                    error.insertAfter($(".logo_image_path"));
                } else if (element.attr("name") === "favicon_image_path") {
                    error.insertAfter($(".favicon_image_path"));
                } else if (element.attr("name") === "logo_email_image_path") {
                    error.insertAfter($(".logo_email_image_path"));
                }else if (element.attr("name") === "mini_logo_image_path") {
                    error.insertAfter($(".mini_logo_image_path"));
                } else {
                    error.insertAfter(element);
                }
            },
            onkeyup: function (element) {
                $(element).valid(); // Validate field on keyup
            },
            onfocusout: function (element) {
                if ($(element).attr("name") !== "mini_logo_image_path") {
                    $(element).valid(); // Validate field on focus out
                }
            },
        });
    });
</script>

@endsection