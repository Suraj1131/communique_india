@section('meta_title')
    Careers | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')
    <style>
        .table>:not(caption)>*>* {
            white-space: normal !important;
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
                                <form action="{{ url('admin/career-store') }}" method="post" enctype="multipart/form-data"
                                    id="form1">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Career->id) ? $Career->id : '' }}">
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
                                                                value="{{ !empty($Career->banner_heading) ? $Career->banner_heading : '' }}" />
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
                                                            <label for="banner_image_path" class="form-label required-field">Banner
                                                                Image</label>
                                                            <p class="img-note text-gray mb-1">Note: Image
                                                                Size-W(1900px)*H(578px) <br> Upload only jpg, png & svg
                                                                files.</p>
                                                            <input type="file" data-plugins="dropify"
                                                                name="banner_image_path" id="banner_image_path"
                                                                size="40" accept="image/*"
                                                                data-default-file="{{ !empty($Career->banner_image_path) && Storage::exists($Career->banner_image_path) ? url('/') . Storage::url($Career->banner_image_path) : '' }}" />
                                                            @if ($errors->has('banner_image_path'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('banner_image_path') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" name="alt_text_banner" placeholder="Enter Alt Text" value="{{ !empty($Career->alt_text_banner) ? $Career->alt_text_banner : '' }}">
                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form1"
                                                type="submit">{{ !empty($Career) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Career))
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
                                <form action="{{ url('admin/career-store') }}" method="post" enctype="multipart/form-data"
                                    id="form2">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Career->id) ? $Career->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <div class="row">
                                                <!-- Left side (Heading + Description) -->
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2">
                                                            <label for="section_1_heading"
                                                                class="form-label required-field">Heading</label>
                                                            <input type="text" class="form-control"
                                                                id="section_1_heading" name="section_1_heading"
                                                                value="{{ !empty($Career->section_1_heading) ? $Career->section_1_heading : '' }}" />
                                                            @if ($errors->has('section_1_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('section_1_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2">
                                                            <label for="section_1_sub_heading" class="form-label required-field">Sub
                                                                Heading</label>
                                                            <input type="text" class="form-control"
                                                                id="section_1_sub_heading" name="section_1_sub_heading"
                                                                value="{{ !empty($Career->section_1_sub_heading) ? $Career->section_1_sub_heading : '' }}" />
                                                            @if ($errors->has('section_1_sub_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('section_1_sub_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12 section_1_description">
                                                            <label for="section_1_description"
                                                                class="form-label required-field">Description</label>
                                                            <textarea type="text" rows="10" class="form-control summernote" id="section_1_description"
                                                                name="section_1_description" value="">{{ !empty($Career->section_1_description) ? $Career->section_1_description : '' }}</textarea>
                                                            @if ($errors->has('section_1_description'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('section_1_description') }}</b></span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right side (Images) -->
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2 section_1_image_path">
                                                            <label for="section_1_image_path" class="form-label required-field">
                                                                Image</label>
                                                            <p class="img-note text-gray mb-1">Note: Image
                                                                Size-W(635px)*H(703px) <br> Upload only jpg, png & svg
                                                                files.</p>
                                                            <input type="file" data-plugins="dropify"
                                                                name="section_1_image_path" size="40"
                                                                accept="image/*" id="section_1_image_path"
                                                                data-default-file="{{ !empty($Career->section_1_image_path) && Storage::exists($Career->section_1_image_path) ? url('/') . Storage::url($Career->section_1_image_path) : '' }}" />
                                                            @if ($errors->has('section_1_image_path'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('section_1_image_path') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" name="alt_text" placeholder="Enter Alt Text" value="{{ !empty($Career->alt_text) ? $Career->alt_text : '' }}">
                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <div>
                                            <button class="btn btn-success" name="form2"
                                                type="submit">{{ !empty($Career) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Career))
                                                <button type="reset" class="btn btn-danger rst2"> Cancel </button>
                                            @endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="section-1-career" name="section-1-career" type="checkbox" id="flexSwitchCheckDefault" {{ in_array('section-1-career',$WebPermissionArray) ? 'checked' : ''}}>
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                            {{ in_array('section-1-career',$WebPermissionArray) ? 'ON' : 'OFF'}}
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Section 2</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/career-store') }}" method="post"
                                    enctype="multipart/form-data" id="form3">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Career->id) ? $Career->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <div class="row">
                                                <!-- Left side (Heading + Description) -->
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2">
                                                            <label for="section_2_heading"
                                                                class="form-label required-field">Heading</label>
                                                            <input type="text" class="form-control"
                                                                id="section_2_heading" name="section_2_heading"
                                                                value="{{ !empty($Career->section_2_heading) ? $Career->section_2_heading : '' }}" />
                                                            @if ($errors->has('section_2_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('section_2_heading') }}</b></span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right side (Images) -->
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2">
                                                            <label for="section_2_sub_heading" class="form-label required-field">Sub
                                                                Heading</label>
                                                            <input type="text" class="form-control"
                                                                id="section_2_sub_heading" name="section_2_sub_heading"
                                                                value="{{ !empty($Career->section_2_sub_heading) ? $Career->section_2_sub_heading : '' }}" />
                                                            @if ($errors->has('section_2_sub_heading'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('section_2_sub_heading') }}</b></span>
                                                            @endif
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form3"
                                                type="submit">{{ !empty($Career) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Career))
                                                <button type="reset" class="btn btn-danger"> Cancel </button>
                                            @endif
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="mt-0 header-title">Careers List</h4>
                            <a href="{{ url('admin/add-careers') }}"
                                class="btn btn-success waves-effect waves-light add-btn"><span class="btn-label"> <i
                                        class="fas fa-plus "></i></span>Add</a>
                        </div>
                        <div class="card">
                            <div class="card-body table-responsive department-card">
                                <table id="cims_data_table"
                                    class="table table-bordered table-bordered dt-responsiv w-100 ">
                                    <thead class="table-light">
                                        <tr role="row">
                                            <th style="width: 7%">Sr No</th>
                                            <th style="width: 10%">Job Title</th>
                                            <th style="width: 10%">Job Type</th>
                                            <th>Description</th>
                                            <th style="width: 5%">Experience</th>
                                            <th style="width: 5%">Status</th>
                                            <th style="width: 13%">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        {{-- <tr>
                                            <td>1</td>
                                            <td>QA</td>
                                            <td>Full Time</td>
                                            <td>Lorem ipsum dolor sit, amet consectetur adipisicing elit.</td>
                                            <td>5+</td>
                                            <td><a href="javascript:void(0)" data-id="9" data-table="blogs"
                                                    data-flash="Status Changed Successfully!" class="change-status fs-3"><i
                                                        class="fa fa-toggle-on tgle-on status_button" aria-hidden="true"
                                                        title=""></i></a></td>
                                            <td><a href="https://projects.m-staging.in/Furnish-My-Nest/career-details" target="_blank"> <button type="button" data-id="9"
                                                        class="btn btn-table-view" title="View"><i
                                                            class="mdi mdi-eye"></i></button></a>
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
    <script src="{{ URL::asset('admin_panel/controller_js/cn_career.js') }}"></script>
@endsection
