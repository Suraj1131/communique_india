@section('meta_title') Add Blogs | COMMUNIQUE INDIA  @endsection
@extends('Admin.Layouts.layout')
@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="header-title ">Add Blog</h4>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary waves-effect waves-light add-btn"><span class="btn-label"> <i class="fas fa-long-arrow-alt-left"></i></span>Back</a>
                    </div>
                    <div class="card department-card">
                        <div class="card-body">
                           <form action="{{route('blogs.store')}}" method="post" id="add-blogs-form" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" class="form-control" id="id" name="id" value="{{!empty($Blogs->id)?$Blogs->id:''}}">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="mb-2 col-12">
                                                <label for="heading" class="form-label required-field">Heading</label>
                                                <input type="text" class="form-control" id="heading" name="heading" value="{{!empty($Blogs->heading)?$Blogs->heading:old('heading')}}">
                                                @if($errors->has('heading'))
                                                <span class="text-danger"><b>{{ $errors->first('heading') }}</b></span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="mb-2 col-12">
                                                <label for="slug_url" class="form-label required-field">Slug URL</label>
                                                 <input type="text" class="form-control" id="slug_url" name="slug_url" value="{{!empty($Blogs->slug_url)?$Blogs->slug_url:old('slug_url')}}" >
                                                    <span class="text-danger d-none" id="slug_url_existence_message"></span>
                                                @if($errors->has('slug_url'))
                                                        <span class="text-danger"><b>{{ $errors->first('slug_url') }}</b></span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row">

                                            <div class="mb-2 col-6">
                                                <label for="date" class="form-label required-field">Date</label>
                                                <input type="date" class="form-control " id="date" name="date" value="{{!empty($Blogs->date)?$Blogs->date:old('date')}}" max="{{ date('Y-m-d') }}">
                                                    @if($errors->has('date'))
                                                     <span class="text-danger"><b>{{ $errors->first('date') }}</b></span>
                                                    @endif
                                            </div>
                                            <div class="mb-2 col-6">
                                                <label for="added_by" class="form-label required-field">Author</label>
                                                <input type="text" class="form-control" id="added_by" name="added_by" value="{{!empty($Blogs->added_by)?$Blogs->added_by:old('added_by')}}">
                                                @if($errors->has('added_by'))
                                                <span class="text-danger"><b>{{ $errors->first('added_by') }}</b></span>
                                               @endif
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="mb-0 col-12 short_description">
                                                <label for="short_description" class="form-label required-field">Short Description</label>
                                                <textarea type="text" rows="5" class="form-control summernote" id="short_description" name="short_description" 
                                                value="">{{ !empty($Blogs->short_description) ? $Blogs->short_description : old('short_description') }}</textarea>
                                                    @if($errors->has('short_description'))
                                                    <span class="text-danger"><b>{{ $errors->first('short_description') }}</b></span>
                                                   @endif
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="mt-2 col-12 long_description">
                                                <label for="long_description" class="form-label required-field">Brief Description</label>
                                                <textarea type="text" rows="5" class="form-control summernote" id="long_description" name="long_description" 
                                                value="">{{ !empty($Blogs->long_description) ? $Blogs->long_description : old('long_description') }}</textarea>
                                                @if($errors->has('long_description'))
                                                    <span class="text-danger"><b>{{ $errors->first('long_description') }}</b></span>
                                                @endif
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-4 add-ticket-image-upload">
                                        <div class="mt-0 blog_image_path">
                                            <p class="mb-0 required-field"> Blog Image </p>
                                            <p class="img-note text-gray mb-1">Note: Image Size-W(915px)*H(762px) <br> Upload only jpg, jpeg, png & svg files.</p>
                                            <input type="file" data-plugins="dropify" name="blog_image_path" id="blog_image_path" size="40" accept="image/*" data-default-file="{{ !empty($Blogs->blog_image_path) && Storage::exists($Blogs->blog_image_path) ? url('/').Storage::url($Blogs->blog_image_path) : '' }}" />
                                            @if($errors->has('blog_image_path'))
                                            <span class="text-danger"><b>{{ $errors->first('blog_image_path') }}</b></span>
                                            @endif
                                            

                                        </div>
                                        <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" name="alt_text" id="alt_text" maxlength="255" class="form-control" placeholder="Enter Alt Text" value="{{ !empty($Blogs->alt_text) ? $Blogs->alt_text : old('alt_text') }}">
                                            </div>
                                    </div>

                                    <div class="my-2">
                                        <label for="meta_title" class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" id="meta_title" name="meta_title"value="{{!empty($Blogs->meta_title)?$Blogs->meta_title:old('meta_title')}}">
                                    </div>

                                    <div class="mb-2">
                                        <label for="meta_keyword" class="form-label">Meta Keywords</label>
                                        <input type="text" class="form-control" id="meta_keyword" name="meta_keyword"value="{{!empty($Blogs->meta_keyword)?$Blogs->meta_keyword:old('meta_keyword')}}">
                                    </div>

                                    <div class="mb-2">
                                        <label for="meta_description" class="form-label">Meta Description</label>
                                        <textarea class="form-control" rows="3" id="meta_description" name="meta_description">{{!empty($Blogs->meta_description)?$Blogs->meta_description:old('meta_description')}}</textarea>
                                    </div>


                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <button class="btn btn-success" name="blog_section_1" type="submit">{{ !empty($Blogs) ? 'Update' : 'Submit' }}</button>
                                        @if(empty($Blogs)) <button type="reset" class="btn btn-danger reset-button"> Cancel </button> @endif
                                    </div>
                                </div>


                            </form>
                        </div>
                    </div>
                </div>

                {{-- <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="header-title ">SEO Content</h4>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <form action="{{route('blogs.store')}}" method="post">
                                @csrf
                                <input type="hidden" class="form-control" id="id" name="id" value="{{!empty($Blogs->id)?$Blogs->id:''}}">

                                <div class="mb-2">
                                    <label for="meta_title" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"value="{{!empty($Blogs->meta_title)?$Blogs->meta_title:''}}">
                                </div>

                                <div class="mb-2">
                                    <label for="meta_keyword" class="form-label">Meta Keywords</label>
                                    <input type="text" class="form-control" id="meta_keyword" name="meta_keyword"value="{{!empty($Blogs->meta_keyword)?$Blogs->meta_keyword:''}}">
                                </div>

                                <div class="mb-2">
                                    <label for="meta_description" class="form-label">Description</label>
                                    <textarea class="form-control" rows="3" id="meta_description" name="meta_description">{{!empty($Blogs->meta_description)?$Blogs->meta_description:''}}</textarea>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <button class="btn btn-success" type="submit" name="blog_section_2">{{ !empty($Blogs) ? 'Update' : 'Submit' }}</button>
                                                @if(empty($Blogs)) <button type="reset" class="btn btn-danger "> Cancel </button> @endif
                                            </div>
                                            <!-- Bootstrap Switch -->

                                        </div>

                            </form>
                        </div>
                    </div>

                </div> --}}
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(".Blog").addClass("menuitem-active");
</script>

<script>
  $(document).ready(function() {
    $('.summernote').summernote({
      height: 200
    });
  });
</script>
<script>
    document.getElementById('date').addEventListener('click', function () {
        this.showPicker?.(); // Opens native date picker (works in Chrome/Edge)
    });
</script>

{{-- 
<script>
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
                        $("#email_existence_message").html("<b>*</b> This Email has already been taken");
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


<script>
    $(document).ready(function() {

        function capitalizeFirstLetter(string) {
            // capitalize the first letter
            return string.charAt(0).toUpperCase() + string.slice(1);
        }
        // Event handler for input on heading field
        $('#heading,#meta_title,#meta_keyword,#meta_description,#added_by')
            .on('input', function() {
                var currentValue = $(this).val();
                $(this).val(capitalizeFirstLetter(currentValue));
            });



        function stripTagsAndNbsp(input) {
            // Replace &nbsp; with spaces and remove HTML tags
            return input.replace(/&nbsp;/g, ' ').replace(/<\/?[^>]+(>|$)/g, "").trim();
        }

        // Validator for checking valid Summernote content (no empty or blank entries)
        $.validator.addMethod("summernoteRequired", function(value, element) {
            var summernoteContent = $(element).summernote('code')
        .trim(); // Get the content from Summernote

            // Strip tags, replace &nbsp;, and remove extra spaces/newlines
            var strippedContent = stripTagsAndNbsp(summernoteContent).replace(/\s+/g, '');

            // Check if content is empty or meaningless (e.g., just <br> or empty tags)
            var isInvalid = strippedContent.length === 0 || strippedContent === '<br>' ||
                strippedContent === '';

            return !isInvalid; // Return true if valid content exists
        }, "This field is required.");

        $.validator.addMethod("checkFileType", function(value, element) {
            if (!element.files || !element.files[0]) {
                return true;
            }
            var fileType = element.files[0]['type'];
            var validExtensions = ['image/jpeg', 'image/jpg', 'image/png','image/svg+xml']; // Allowed file extensions
            return validExtensions.includes(fileType.toLowerCase());
        }, "Please select a valid image file (jpg, jpeg, png).");

        // Validator to check for leading/trailing spaces and prevent empty space entries
        $.validator.addMethod("noSpace", function(value, element) {
            return $.trim(value).length > 0; // Check if the trimmed value is not empty
        }, "This field should not contain spaces.");

          // Custom validator for slug format (lowercase letters, numbers, and hyphens only)
          $.validator.addMethod("checkSlugFormat", function (value) {
            return /^[a-z0-9-]+$/.test(value);
        }, "Slug can only contain lowercase letters, numbers and hyphens.");

        $.validator.addMethod(
            "checkFileSize",
            function (value, element) {
                if (!element.files || !element.files[0]) return true; // Skip validation if no file is selected
                const maxSize = 4 * 1024 * 1024; // 4 MB in bytes
                return element.files[0].size <= maxSize; // Check if file size exceeds the limit
            },
            "File size must be less than 4 MB."
        );

             // Custom validator for video file type
             $.validator.addMethod("checkvideoType", function(value, element) {
            const file = element.files[0];
            if (!file) return true; // No file selected yet

            // List of valid MIME types for MP4, FLV, AVCHD, MOV, and MPEG-4
            const validTypes = ["video/mp4", "video/x-flv", "video/quicktime", "video/x-m4v", "video/mpeg"];

            return validTypes.includes(file.type);
        }, "Please upload a valid video file (MP4, FLV, AVCHD, MOV, MPEG-4).");


    // Custom validator for video file size (Max: 50MB)
    $.validator.addMethod("checkvideoSize", function(value, element) {
        const file = element.files[0];
        if (!file) return true; // No file selected yet

        const maxSize = 20 * 1024 * 1024; // 20 MB
        return file.size <= maxSize;
    }, "Please upload a video smaller than 15 MB.");

        $.validator.addMethod("charLength", function(value, element) {
            // Strip HTML tags and spaces for accurate count
            var strippedContent = value.replace(/<\/?[^>]+(>|$)/g, "").trim();
            const length = strippedContent.length;
            return length <= 100; // Ensure length is within 300-500
        }, "Please enter no more than 100 characters.");

        $.validator.addMethod("notDefaultColor", function (value, element) {
            return value !== "#ffffff"; // Ensure the color is not white
        }, "Please select a valid color.");

        var checkCategoryUrl="{{ url('admin/blogs/check-url-exist') }}";
              // Initialize form validation
        $("#add-blogs-form").validate({
            ignore: ".note-editor *", // Ignore Summernote editor elements
            debug: false,
            rules: {
                
                heading: {
                    required: true,
                    noSpace: true,
                },
                added_by: {
                    required: true,
                    noSpace: true,
                },
                slug_url: {
                    required: true,
                    checkSlugFormat: true,
                    noSpace: true,
                    remote: {
                            url: checkCategoryUrl,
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
                date: {
                    required: true,
                },
                alt_text: {
                    required: true,
                },
                short_description: {
                    summernoteRequired:true
                },
                long_description: {
                    summernoteRequired:true
                },
               
                blog_image_path: {
                    required: function (element) {
                        return !$(element).data('dropify').settings.defaultFile;
                    },
                    checkFileType: true,
                    checkFileSize: true,
                },
            },
            messages: {
                
                heading: {
                    required: "Please enter heading.",
                },
                added_by: {
                    required: "Please enter author name.",
                },
                slug_url: {
                    required: "Slug URL is required.",
                    remote: "Slug URL already exist."
               
                },
                date: {
                    required: "Please select date.",
                },
                alt_text: {
                    required: "Please enter image alt text.",
                },
                short_description: {
                    summernoteRequired:'Short description is required.'
                },
                long_description: {
                    summernoteRequired:'Long description is required.'
                },
               
                blog_image_path: {
                    required: 'Blog image is required.'
                },
            },
            errorElement: "span",
            errorPlacement: function (error, element) {
                error.addClass("text-danger");
                if (element.attr("name") === "blog_image_path") {
                    error.insertAfter($(".blog_image_path"));
                } else if (element.attr("name") === "short_description") {
                    error.insertAfter($(".short_description"));
                } else if (element.attr("name") === "long_description") {
                    error.insertAfter($(".long_description"));
                } else {
                    error.insertAfter(element);
                }
            },
            onkeyup: function (element) {
                $(element).valid(); // Validate field on keyup
            },
            onfocusout: function (element) {
                if ($(element).attr("name") !== "blog_image_path") {
                    $(element).valid(); // Validate field on focus out
                }
            },
        });

    });
</script>


<script>
    $(".reset-button").click(function(){
        $('.summernote').summernote('code', '');
        $('#long_description').summernote('code', '');

        $(".dropify-clear").trigger("click");

        // Reset the Dropify input for the first field
        var drEvent1 = $('#blog_image_path').dropify().data('dropify');
        drEvent1.resetPreview(); // Reset the Dropify preview
        drEvent1.clearElement(); // Clear the Dropify input
        
    });
    
</script>
@endsection