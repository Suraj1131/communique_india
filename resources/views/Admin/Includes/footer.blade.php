<!-- Footer Start -->
<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <script>
                    document.write(new Date().getFullYear())
                </script> &copy; Furnish My Nest | Design by - <a style="color: #7c787d !important; font-weight: 500" target="_blank" href="https://www.mplussoft.com/">Mplussoft</a>
            </div>

        </div>
    </div>
</footer>
<!-- end Footer -->


<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>

<!-- Vendor -->
<script src="{{URL::asset('package_assets/libs/jquery/jquery.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/simplebar/simplebar.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/node-waves/waves.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/waypoints/lib/jquery.waypoints.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/jquery.counterup/jquery.counterup.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/feather-icons/feather.min.js')}}"></script>

<!--Morris Chart-->
{{-- <script src="{{URL::asset('package_assets/libs/morris.js06/morris.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/chart.js/Chart.bundle.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/raphael/raphael.min.js')}}"></script>

<!-- Init js -->
<script src="{{URL::asset('package_assets/js/pages/chartjs.init.js')}}"></script>
<script src="{{URL::asset('package_assets/js/pages/morris.init.js')}}"></script> --}}

<!-- App js -->
<script src="{{URL::asset('package_assets/js/app.min.js')}}"></script>

<!-- knob plugin -->
<script src="{{URL::asset('package_assets/libs/jquery-knob/jquery.knob.min.js')}}"></script>

<!-- Dashboar init js-->
<script src="{{URL::asset('package_assets/js/pages/dashboard.init.js')}}"></script>

<!-- App js-->
<script src="{{URL::asset('package_assets/js/pages/datatables.init.js')}}"></script>

<!-- third party js -->
<script src="{{URL::asset('package_assets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/datatables.net-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/datatables.net-buttons/js/buttons.flash.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/datatables.net-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/datatables.net-select/js/dataTables.select.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/pdfmake/build/pdfmake.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/pdfmake/build/vfs_fonts.js')}}"></script>
<!-- third party js ends -->

<!-- Plugins js -->
<script src="{{URL::asset('package_assets/libs/dropzone/min/dropzone.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/dropify/js/dropify.min.js')}}"></script>
<script src="{{URL::asset('package_assets/libs/tippy.js/tippy.all.min.js')}}"></script>
<!-- <script src="assets/libs/tippy.js/tippy.all.min.js"></script> -->

<!-- Init js-->
<script src="{{URL::asset('package_assets/js/pages/form-fileuploads.init.js')}}"></script>

<!-- Toaster Js -->
<script src="{{ URL::asset('package_assets/libs/toastr/build/toastr.min.js') }}"></script>

<!-- Common Delete And Status Change Js -->
<script src="{{ URL::asset('admin_panel/Common/common.js') }}"></script>

<!-- Validation Js -->
<script src="{{ URL::asset('package_assets/libs/validation/validate.min.js') }}"></script>

<!-- Summernote Js -->
<script src="{{ URL::asset('package_assets/libs/summernote/summernote.min.js') }}"></script>

<script src="{{ URL::asset('admin_panel\controller_js\customValidationAdmin.js') }}"></script>

<script>
    $('.required-field').append('<span class="text-danger">*</span>');
</script>

<!-- Toaster Code -->
<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-bottom-right",
    }

    @if(Session::has('success'))
    toastr.success("{{ Session::get('success') }}");
    @endif

    @if(Session::has('info'))
    toastr.info("{{ Session::get('info') }}");
    @endif

    @if(Session::has('warning'))
    toastr.warning("{{ Session::get('warning') }}");
    @endif

    @if(Session::has('error'))
    toastr.error("{{ Session::get('error') }}");
    @endif
</script>
@if(!empty($scrollToForm))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let targetId = "{{ $scrollToForm }}";
            console.log("Scrolling to:", targetId);

            const el = document.getElementById(targetId);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        });
    </script>
@endif

<script>
    function success_toast(title = '', message = '') {
        toastr.success(message);
    }

    function error_toast(title = '', message = '') {
        toastr.error(message);
    }
</script>
<script>
    var base_url = "{{url('/')}}";
    $('.web-section-switch').change(function (e) {
        var section = $(this).val();
        if ($(this).is(':checked')) {
            // It is checked
            var section_status = 'on';
            console.log(section + 'Switch is ON');
        } else {
            // It is not checked
            var section_status = 'off';
            console.log(section + 'Switch is OFF');
        }
        if(section_status == 'on' || section_status == 'off'){
            
            $.ajax({
                headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token in header
						},
                type: "post",
                url: base_url + "/admin/change-web-section-status",
                data: {
                    section:section,
                    section_status:section_status
                },
                dataType: "json",
                beforeSend:function(){

                },
                success: function (response) {
                    if(response.status){
                        toastr.success("Status updated successfully");
                        setTimeout(function() {
                            location.reload(); // Refreshes the page
                        }, 3000); 
                    }else{
                        toastr.error(response.message)
                    }
                }
            });
        }
    });

</script>
@yield('script')