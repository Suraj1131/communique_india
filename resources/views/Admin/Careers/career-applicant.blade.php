@section('meta_title')
    Career Applicant | COMMUNIQUE INDIA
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
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="mt-0 header-title">Applicant Details</h4>
                        </div>
                        <div class="card">
                            <div class="card-body table-responsive department-card">
                                <!-- Controls aligned to the right -->
                                <div class="d-flex justify-content-end align-items-center gap-3 mb-2">
                                    <button class="btn btn-danger bulk_delete">Delete</button>
                                </div>
                                <table id="cims_data_table" class="table table-bordered table-bordered dt-responsiv w-100 ">
                                    <thead class="table-light">
                                        <tr role="row">
                                            <th style="width: 3%"><input type="checkbox" id="selectAll" class="me-1" onclick="toggleAll(this)"></th>
                                            <th style="width: 6%">Sr No</th>
                                            <th style="width: 10%">Date</th>
                                            <th style="width: 10%">Job Title</th>
                                            <th>Name</th>
                                            <th style="width: 10%">Email</th>
                                            <th style="width: 10%">Mobile No.</th>
                                             <th style="width: 10%">Message</th>
                                            <th style="width: 13%">Attachement</th>
                                            <th style="width: 5%">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        {{-- <tr>
                                            <td><input type="checkbox" class="row-checkbox form-check-input"></td>
                                            <td>1</td>
                                            <td>10-05-2025</td>
                                            <td>QA</td>
                                            <td>John Doe</td>
                                            <td>john@gmail.com</td>
                                            <td>9874563210</td>
                                            <td><a href="">Resume Download</a></td>
                                            <td>
                                                <a href="javascript:void;"> <button type="button" data-id="9" class="btn btn-table-edit" title="Edit"><i class="mdi mdi-pencil"></i></button></a>
                                                <a href="javascript:void;" data-id="9" data-table="blogs"
                                                    data-flash="Data Deleted Successfully!" class="btn btn-table-delete"
                                                    title="Delete"><i class="mdi mdi-trash-can"></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><input type="checkbox" class="row-checkbox form-check-input"></td>
                                            <td>2</td>
                                            <td>12-12-2025</td>
                                            <td>BA</td>
                                            <td>John Doe</td>
                                            <td>john@gmail.com</td>
                                            <td>9874563210</td>
                                            <td><a href="">Resume Download</a></td>
                                            <td>
                                                <a href="javascript:void;"> <button type="button" data-id="9" class="btn btn-table-edit" title="Edit"><i class="mdi mdi-pencil"></i></button></a>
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
                height: 100
            });
        });
    </script>
     <script>
    function toggleAll(source) {
      const checkboxes = document.querySelectorAll('.row-checkbox');
      checkboxes.forEach(cb => cb.checked = source.checked);
    }

    function deleteSelected() {
      const checkboxes = document.querySelectorAll('.row-checkbox:checked');
      if (checkboxes.length === 0) {
        alert("Please select at least one row to delete.");
        return;
      }

      if (!confirm("Are you sure you want to delete the selected row(s)?")) return;

      checkboxes.forEach(cb => {
        cb.closest("tr").remove();
      });

      // Uncheck select all if no rows are left
      document.getElementById("selectAll").checked = false;
    }
  </script>
  <script src="{{ URL::asset('admin_panel/controller_js/cn_career_applicant.js') }}"></script>
  <script>
    $(document).ready(function() {
        let selectedApplicants = new Set();
        
          $('#selectAll').click(function () {
                let isChecked = $(this).is(':checked');
                $('.contact_enq_id').prop('checked', isChecked);
            });
            
            $('body').on('click', '.contact_enq_id', function () {
                let allChecked = $('.contact_enq_id').length === $('.contact_enq_id:checked').length;
                $('#selectAll').prop('checked', allChecked);
            });
    });
    $('.bulk_delete').on('click', function () {
        let ids = [];
        let all = $('#selectAll').is(':checked') ? 'all' : '';
        $('.contact_enq_id:checked').each(function () {
            ids.push($(this).val());
        });
        
        if (ids.length === 0) {
            toastr.error("Please select at least one item to delete.");
            return;
        }

          if (!confirm("Are you sure you want to delete the selected items? This action cannot be undone.")) {
                return; // User cancelled, stop the process
            }


        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Add your CSRF token here
            },
            type: "POST",
            url: base_url + "/admin/delete-career-data",
            data: { 
                all:all,
                ids: ids.join(',') 
            },
            dataType: "json",
            beforeSend: function () {
                // Optional: show a loader
            },
            success: function (response) {
                if (response.status) {
                    toastr.success("Items deleted successfully.");
                    setTimeout(function() {
                        window.location.reload();
                    }, 2000);
                } else {
                    toastr.error("Failed to delete items.");
                }
            },
            error: function () {
                toastr.error("An error occurred during the request.");
            }
        });
    });
  </script>
@endsection
