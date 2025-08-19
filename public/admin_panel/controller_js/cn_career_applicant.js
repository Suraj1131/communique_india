var table = $('#cims_data_table').DataTable({
    ordering: false,
    processing: true,
    serverSide: true,
    paging: true,
    searching: true,
    destroy: true,
    clear: true,
    deferRender: true,

    ajax: {
        url: base_url + "/admin/applicant-list",
        type: "GET", // or POST depending on your Laravel route
        data: function (d) {
            // Collect selected checkbox values
            let selectedIds = $('.contact_enq_id:checked').map(function () {
                return $(this).val();
            }).get();

            // If 'selectAll' is checked, inform backend
            d.select_all = $('#selectAll').is(':checked') ? 1 : 0;
            d.selected_ids = selectedIds;
        }
    },

    columns: [
        { data: 'check', name: 'check' },
        { data: 'DT_RowIndex', name: 'DT_RowIndex' },
        { data: 'date', name: 'date', searchable: true },
        { data: 'job_title', name: 'job_title', searchable: true },
        { data: 'name', name: 'name', searchable: true },
        { data: 'email', name: 'email', searchable: true },
        { data: 'mobile', name: 'mobile', searchable: true },
        { data: 'message', name: 'message', searchable: true },
        { data: 'resume', name: 'resume', searchable: true },
        { data: 'action', name: 'action', searchable: false }
    ]
});
