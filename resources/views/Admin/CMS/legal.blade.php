@section('meta_title')
    Legal Content | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">

                <div class="row">
                    {{-- <div class="col-12">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Banner Section</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('system-user.store') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($system_user) ? $system_user->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <div class="row">
                                                <!-- Left side (Heading + Description) -->
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2">
                                                            <label for="heading" class="form-label">Heading</label>
                                                            <input type="text" class="form-control" id="heading"
                                                                name="heading" value="" />
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right side (Images) -->
                                                
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" type="submit">Submit</button>
                                            <button type="reset" class="btn btn-danger"> Cancel </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div> --}}
                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Legal Content</h4>
                        </div>
                    </div>


                    <div class="col-12">
                        <div class="card department-card">
                            <div class="card-body">

                                <form action="{{ url('/admin/legal-content-store') }}" method="post" enctype="multipart/form-data" id="legalpageform">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id" value="{{ !empty($system_user) ? $system_user->id : '' }}">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="mb-2 col-12">
                                                    <label class=" required-field" for="page_name">Pages </label>
                                                    <select class="form-select" id="page_name" name="page_name">
                                                        <option value="">Select page</option>
                                                        <option value="privacy_policy">Privacy Policy</option>
                                                        <option value="terms_and_conditions">Terms and Conditions</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="row">
                                                    <div class="col-md-12 banner_image">
                                                        <label for="banner_image" class="form-label required-field">Banner Image</label>
                                                        <p class="img-note text-gray mb-1">Note: Image Size-W(1900px)*H(578px)  <br> Upload only jpg, jpeg, png & svg files.</p>
                                                        <input type="file" data-plugins="dropify" name="banner_image" id="banner_image" size="40" accept="image/*" data-default-file="" />
                                                    </div>

                                                </div>
                                                <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" name="alt_text_banner" id="alt_text_banner" placeholder="Enter Alt Text" value="{{ !empty($Services->alt_text_banner) ? $Services->alt_text_banner : '' }}">
                                            </div>
                                            </div>


                                            <div class="row mt-2">
                                                <div class="col-12 description">
                                                    <label for="description" class="form-label required-field">Description</label>
                                                    <textarea type="text" rows="5" class="form-control summernote" id="description" name="description"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <div>
                                            <button class="btn btn-success" type="submit" id="submitbtn">
                                                {{ !empty($system_user) ? 'Update' : 'Submit' }} 
                                            </button>
                                            @if (empty($system_user))
                                                <button type="reset" id="resetbtn" class="btn btn-danger reset-button"> Cancel </button>
                                            @endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">OFF</label>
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
                height: 250
            });
        });
    </script>

    <script src="{{ URL::asset('admin_panel/controller_js/cn_legal_pages.js') }}"></script>
@endsection
