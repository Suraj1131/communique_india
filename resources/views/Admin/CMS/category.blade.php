@section('meta_title')
    Category | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')
<div class="content-page">
    <div class="content">
        <!-- Start Content-->
        <div class="container-fluid">
 
            <div class="row">
                <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="header-title ">{{ !empty($category) ? 'Edit' : 'Add' }} Category</h4>
                    </div>
                </div>
 
 
                <div class="col-4">
                    <div class="card department-card">
                        <div class="card-body">
 
                            <form id="categoryForm" name="categoryForm" action="{{url('admin/category-store')}}" method="post" enctype="multipart/form-data" >
                                @csrf
                                <input type="hidden" name="id" id="id" value="{{!empty($category->id) ? ($category->id) : ''}}">
                               
                                <div class="row">
                                    <div class="mb-2 col-12">
                                        <label for="category" class="form-label required-field">Category Name</label>
                                        <input type="text" class="form-control" name="category" id="category" placeholder="Enter Category Name" value="{{!empty($category->category) ? $category->category : ''}}">
 
                                    </div>
                                    <label id="category_image-error" class="text-danger" for="category_image"></label>
 
                                </div>
 
 
 
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <button class="btn btn-success" type="submit">{{ !empty($category) ? 'Update' : 'Submit' }}</button>
                                         @if (empty($category))<button type="reset" class="btn btn-danger"> Cancel </button>@endif
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-8">
                    <!-- <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="mt-0 header-title">System User</h4>
                        <a href="{{ url('admin/system-user/add') }}" class="btn btn-success waves-effect waves-light add-btn"><span class="btn-label"> <i class="fas fa-plus "></i></span>Add</a>
                    </div> -->
                    <div class="card">
                        <div class="card-body table-responsive department-card">
                            <table id="cims_data_table" class="table table-bordered table-bordered dt-responsiv w-100 ">
                                <thead class="table-light">
                                    <tr role="row">
                                        <th width="10%">Sr No</th>
                                        <th>Category Name</th>
                                        <th width="10%">Status</th>
                                        <th width="10%">Action</th>
                                    </tr>
                                </thead>
 
                                <tbody>
                                   {{-- <tr>
                                        <td>1</td>
                                        <td>Beauty</td>
                                        <td><a href="javascript:void(0)" data-id="9" data-table="blogs" data-flash="Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-on tgle-on status_button" aria-hidden="true" title=""></i></a></td>
                                        <td>
                                            <a href="javascript:void;"> <button type="button" data-id="9" class="btn btn-table-edit" title="Edit"><i class="mdi mdi-pencil"></i></button></a>
                                            <a href="javascript:void;" data-id="9" data-table="blogs" data-flash="Data Deleted Successfully!" class="btn btn-table-delete" title="Delete"><i class="mdi mdi-trash-can"></i></a>
                                        </td>
                                    </tr> --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
 
                </div>
            </div> <!-- container-fluid -->
        </div>
    </div>
</div>
    @endsection
 
    @section('script')
    <script>
        $(".master").addClass("menuitem-active");
        $("#master").addClass("show");
        $(".category").addClass("menuitem-active");
        $(".category a").addClass("active");
    </script>
    {{-- <script src="{{ asset('controller_js/cn_category_master.js') }}"></script> --}}
    <script src="{{ URL::asset('admin_panel/controller_js/cn_category.js') }}"></script>
    @endsection