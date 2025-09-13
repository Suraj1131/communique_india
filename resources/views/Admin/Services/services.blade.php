@section('meta_title') Services | COMMUNIQUE INDIA  @endsection
@extends('Admin.Layouts.layout')
@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="mt-0 header-title">Services List</h4>
                        <a href="{{ url('admin/add-services') }}" class="btn btn-success waves-effect waves-light add-btn"><span class="btn-label"> <i class="fas fa-plus "></i></span>Add</a>
                    </div>
                    <div class="card">
                        <div class="card-body table-responsive department-card">
                            <table id="cims_data_table" class="table table-bordered table-bordered dt-responsiv w-100 ">
                                <thead class="table-light">
                                    <tr role="row">
                                        <th style="width: 5%">Sr No</th>
                                        <th>Service Name</th>
                                        <th style="width: 5%">Status</th>
                                        <th style="width: 10%">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    {{-- <tr>
                                        <td>1</td>
                                        <td>Design</td>
                                        <td><a href="javascript:void(0)" data-id="9" data-table="blogs" data-flash="Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-on tgle-on status_button" aria-hidden="true" title=""></i></a></td>
                                        <td><a href="https://projects.m-staging.in/Furnish-My-Nest/services" target="_blank"> <button type="button" data-id="9" class="btn btn-table-view" title="View"><i class="mdi mdi-eye"></i></button></a>
                                            <a href="javascript:void;"> <button type="button" data-id="9" class="btn btn-table-edit" title="Edit"><i class="mdi mdi-pencil"></i></button></a>
                                            <a href="javascript:void;" data-id="9" data-table="blogs" data-flash="Data Deleted Successfully!" class="btn btn-table-delete" title="Delete"><i class="mdi mdi-trash-can"></i></a>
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
<script src="{{ URL::asset('admin_panel/controller_js/cn_service.js') }}"></script>
@endsection