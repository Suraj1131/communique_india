@section('meta_title')
    Portfolio | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')

   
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
                                <form action="{{ url('admin/portfolio-banner-store') }}" method="post" enctype="multipart/form-data" id="form1">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($PortfolioBanner->id) ? $PortfolioBanner->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <div class="row">
                                                <!-- Left side (Heading + Description) -->
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2">
                                                            <label for="banner_heading" class="form-label required-field">Heading</label>
                                                            <input type="text" class="form-control" id="banner_heading"
                                                                name="banner_heading" value="{{ !empty($PortfolioBanner->banner_heading) ? $PortfolioBanner->banner_heading : '' }}" />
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
                                                                Size-W(1900px)*H(578px) <br> Upload only jpg, png & svg files.</p>
                                                            <input type="file" data-plugins="dropify" name="banner_image_path" id="banner_image_path"
                                                                size="40" accept="image/*"
                                                                data-default-file="{{ !empty($PortfolioBanner->banner_image_path) && Storage::exists($PortfolioBanner->banner_image_path) ? url('/') . Storage::url($PortfolioBanner->banner_image_path) : '' }}" />
                                                                 @if ($errors->has('banner_image_path'))
                                                                <span
                                                                    class="text-danger"><b>{{ $errors->first('banner_image_path') }}</b></span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_banner" value="{{ !empty($PortfolioBanner->alt_text_banner) ? $PortfolioBanner->alt_text_banner : '' }}">
                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <button class="btn btn-success" name="form1" type="submit">{{ !empty($PortfolioBanner) ? 'Update' : 'Submit' }}</button>
                                                @if (empty($PortfolioBanner))<button type="reset" class="btn btn-danger rst1"> Cancel </button>@endif
                                            </div>
                                            <!-- Bootstrap Switch -->
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="mt-0 header-title">Portfolio List</h4>
                            <a href="{{ url('admin/add-portfolio') }}"
                                class="btn btn-success waves-effect waves-light add-btn"><span class="btn-label"> <i
                                        class="fas fa-plus "></i></span>Add</a>
                        </div>
                        <div class="card">
                            <div class="card-body table-responsive department-card">
                                <table id="cims_data_table" class="table table-bordered table-bordered dt-responsiv w-100 ">
                                    <thead class="table-light">
                                        <tr role="row">
                                            <th style="width: 5%">Sr No</th>
                                            <th style="width: 15%">Category</th>
                                            <th>Heading</th>
                                            <th style="width: 5%">Status</th>
                                            <th style="width: 10%">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        {{-- <tr>
                                            <td>1</td>
                                            <td>Architect</td>
                                            <td>Residential Design</td>
                                            <td><a href="javascript:void(0)" data-id="9" data-table="blogs"
                                                    data-flash="Status Changed Successfully!" class="change-status fs-3"><i
                                                        class="fa fa-toggle-on tgle-on status_button" aria-hidden="true"
                                                        title=""></i></a></td>
                                            <td><a href="javascript:void;"> <button type="button" data-id="9"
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
<script src="{{ URL::asset('admin_panel/controller_js/cn_portfolio.js') }}"></script>
@endsection
