@section('meta_title')
    Add Career | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Add Careers</h4>
                            <a href="{{ url()->previous() }}" class="btn btn-secondary waves-effect waves-light add-btn"><span
                                    class="btn-label"> <i class="fas fa-long-arrow-alt-left"></i></span>Back</a>
                        </div>
                        <div class="card department-card">
                            <div class="card-body">
                                <form action="{{ url('admin/career-details-store') }}" method="post"
                                    enctype="multipart/form-data" id="form1">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($CareerList->id) ? $CareerList->id : '' }}">
                                    <div class="row">
                                        <div class="col-3">
                                            <label for="job_title" class="form-label">Job Title <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <input type="text" class="form-control" name="job_title"
                                                id="job_title" placeholder="Enter Job Title" value="{{ !empty($CareerList->job_title) ? $CareerList->job_title : '' }}">
                                                @if ($errors->has('job_title'))
                                                    <span class="text-danger"><b>{{ $errors->first('job_title') }}</b></span>
                                                @endif
                                        </div>
                                        <div class="col-3">
                                            <label for="slug_url" class="form-label">Slug URL <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <input type="text" class="form-control" name="slug_url"
                                                id="slug_url" placeholder="Enter URL" value="{{ !empty($CareerList->slug_url) ? $CareerList->slug_url : '' }}">
                                                @if ($errors->has('slug_url'))
                                                    <span class="text-danger"><b>{{ $errors->first('slug_url') }}</b></span>
                                                @endif
                                        </div>
                                        <div class="col-3">
                                            <label for="experience" class="form-label">Experience <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <input type="text" class="form-control" name="experience"
                                                id="experience" placeholder="Enter Experience" value="{{ !empty($CareerList->experience) ? $CareerList->experience : '' }}">
                                                @if ($errors->has('experience'))
                                                    <span class="text-danger"><b>{{ $errors->first('experience') }}</b></span>
                                                @endif
                                        </div>
                                        <div class="col-3">
                                            <label for="job_type" class="form-label">Job Type <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <select class="form-control" name="job_type" id="job_type" required>
                                                <option value="">Select Job Type</option>
                                                <option value="Full-Time"{{ !empty($CareerList->job_type) && $CareerList->job_type=='Full-Time'?'selected' : '' }}>Full-Time</option>
                                                <option value="Part-Time"{{ !empty($CareerList->job_type) && $CareerList->job_type=='Part-Time'?'selected' : '' }}>Part-Time</option>
                                            </select>
                                            @if ($errors->has('job_type'))
                                                    <span class="text-danger"><b>{{ $errors->first('job_type') }}</b></span>
                                                @endif
                                        </div>
                                        


                                        <div class="mt-2 col-6 short_description">
                                            <label for="short_description" class="form-label">Short Description <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <textarea class="form-control summernote" id="short_description" name="short_description" rows="12"
                                                placeholder="Enter job description">{{ !empty($CareerList->short_description) ? $CareerList->short_description : '' }}</textarea>
                                                @if ($errors->has('short_description'))
                                                    <span class="text-danger"><b>{{ $errors->first('short_description') }}</b></span>
                                                @endif
                                        </div>
                                        <div class="mt-2 col-6 long_description">
                                            <label for="long_description" class="form-label">Description <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <textarea class="form-control summernote" id="long_description" name="long_description" rows="12"
                                                placeholder="Enter job description">{{ !empty($CareerList->long_description) ? $CareerList->long_description : '' }}</textarea>
                                                @if ($errors->has('long_description'))
                                                    <span class="text-danger"><b>{{ $errors->first('long_description') }}</b></span>
                                                @endif
                                        </div>
                                        <div class="mt-2 col-6 key_responsibilities">
                                            <label for="key_responsibilities" class="form-label">Key Responsibilities <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <textarea class="form-control summernote" id="key_responsibilities" name="key_responsibilities" rows="12"
                                                placeholder="Enter job description">{{ !empty($CareerList->key_responsibilities) ? $CareerList->key_responsibilities : '' }}</textarea>
                                                @if ($errors->has('key_responsibilities'))
                                                    <span class="text-danger"><b>{{ $errors->first('key_responsibilities') }}</b></span>
                                                @endif
                                        </div>
                                        <div class="mt-2 col-6 requirements">
                                            <label for="requirements" class="form-label">Requirements <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <textarea class="form-control summernote" id="requirements" name="requirements" rows="12"
                                                placeholder="Enter job description">{{ !empty($CareerList->requirements) ? $CareerList->requirements : '' }}</textarea>
                                                @if ($errors->has('requirements'))
                                                    <span class="text-danger"><b>{{ $errors->first('requirements') }}</b></span>
                                                @endif
                                        </div>
                                        <div class="mt-2 col-6 perks_benefits">
                                            <label for="perks_benefits" class="form-label">Perks & Benefits <span
                                                    class="text-danger fw-bold">*</span></label>
                                            <textarea class="form-control summernote" id="perks_benefits" name="perks_benefits" rows="12"
                                                placeholder="Enter job description">{{ !empty($CareerList->perks_benefits) ? $CareerList->perks_benefits : '' }}</textarea>
                                                @if ($errors->has('perks_benefits'))
                                                    <span class="text-danger"><b>{{ $errors->first('perks_benefits') }}</b></span>
                                                @endif
                                        </div>


                                        <div class="my-2">
                                            <label for="meta_title" class="form-label">Meta Title</label>
                                            <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ !empty($CareerList->meta_title) ? $CareerList->meta_title : '' }}">
                                        </div>

                                        <div class="mb-2">
                                            <label for="meta_keyword" class="form-label">Meta Keywords</label>
                                            <input type="text" class="form-control" id="meta_keyword" name="meta_keyword" value="{{ !empty($CareerList->meta_keyword) ? $CareerList->meta_keyword : '' }}">
                                        </div>

                                        <div class="mb-2">
                                            <label for="meta_description" class="form-label">Meta Description</label>
                                            <textarea class="form-control" rows="3" id="meta_description" name="meta_description">{{ !empty($CareerList->meta_description) ? $CareerList->meta_description : '' }}</textarea>
                                        </div>




                                    </div>


                                    <div class="d-flex justify-content-between align-items-center ">
                                            <div>
                                                <button class="btn btn-success" name="form1" type="submit">{{ !empty($CareerList) ? 'Update' : 'Submit' }}</button>
                                                @if (empty($CareerList))<button type="reset" class="btn btn-danger rst1"> Cancel </button>@endif
                                            </div>
                                        </div>
                                    </div>
                                </form>
                        </div>
                    </div>

                    {{-- <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="header-title ">SEO Content</h4>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <form action="https://projects.m-staging.in/PARClinical_website/admin/about-submit"
                                method="post" id="form2" enctype="multipart/form-data">
                                <input type="hidden" name="_token" value="pgQHJ1GugQE9ejV9kfOratJxSTbbbKahKC3x1Z2B"
                                    autocomplete="off"> <input type="hidden" class="form-control" id="id"
                                    name="id" value="1">

                                <div class="mb-2">
                                    <label for="meta_title" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title">
                                </div>

                                <div class="mb-2">
                                    <label for="meta_keyword" class="form-label">Meta Keywords</label>
                                    <input type="text" class="form-control" id="meta_keyword" name="meta_keyword">
                                </div>

                                <div class="mb-2">
                                    <label for="meta_description" class="form-label">Description</label>
                                    <textarea class="form-control" rows="3" id="meta_description" name="meta_description"></textarea>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <button class="btn btn-success" name="form2" type="submit">Submit</button>
                                                <button type="reset" class="btn btn-danger"> Cancel </button>
                                            </div>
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
        $(".Careers").addClass("menuitem-active");
    </script>

    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 200
            });
        });
    </script>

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

    <script src="{{ URL::asset('admin_panel/controller_js/cn_add_career.js') }}"></script>
@endsection
