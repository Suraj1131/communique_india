@section('meta_title') Contact Enquiry | COMMUNIQUE INDIA  @endsection
@extends('Admin.Layouts.layout')
@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="mt-0 header-title">Contact Enquiry</h4>
                    </div>
                    <div class="card">
                        <div class="card-body table-responsive department-card">
                            <div class="d-flex justify-content-end align-items-center gap-3 mb-2">
                                    <button class="btn btn-danger contact_bulk_delete">Delete</button>
                                </div>
                            <table id="cims_data_table" class="table table-bordered table-bordered dt-responsiv w-100 ">
                                <thead class="table-light">
                                    <tr role="row">
                                        <th ><input type="checkbox" id="selectAll" class="me-1" onclick="toggleAll(this)"></th>
                                        <th >Sr No</th>
                                        <th >Date</th>
                                        <th >Name</th>
                                        <th >Email</th>
                                        <th >Mobile No</th>
                                        <th >Subject</th>
                                        <th >Message</th>
                                        <th >Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                   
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
  <script src="{{ URL::asset('admin_panel/controller_js/cn_contact.js') }}"></script>

  <script>
    $(document).ready(function() {
          $('#selectAll').click(function () {
                let isChecked = $(this).is(':checked');
                $('.contact_enq_id').prop('checked', isChecked);
            });
            
            $('body').on('click', '.contact_enq_id', function () {
                let allChecked = $('.contact_enq_id').length === $('.contact_enq_id:checked').length;
                $('#selectAll').prop('checked', allChecked);
            });
    });
  

    $('.contact_bulk_delete').on('click', function () {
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
            url: base_url + "/admin/delete-contact-us-data",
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