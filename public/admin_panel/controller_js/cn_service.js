
$(function () {
    var table = $('#cims_data_table').DataTable({
        processing: true,
        serverSide: true,

        ajax: base_url + "/admin/services-list",
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex'
        },

        {
            data: 'service_name',
            name: 'service_name',
            searchable: false
        },

        {
            data: 'status',
            name: 'status',
            orderable: false,
            searchable: false
        },
        {
            data: 'action',
            name: 'action',
            orderable: false,
            searchable: false
        },
        ]
    });

    function reload_table() {
        table.DataTable().ajax.reload(null, false);
    }
})


