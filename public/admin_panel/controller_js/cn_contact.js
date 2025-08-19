
$(function () {
    var table = $('#cims_data_table').DataTable({
        processing: true,
        serverSide: true,

        ajax: base_url + "/admin/contact-list",
        columns: [
            {
                data: 'check',
                name: 'check',
                orderable: false,
            },
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },

            {
                data: 'date',
                name: 'date',
                searchable: true
            },
            {
                data: 'name',
                name: 'name',
                searchable: true
            },
            {
                data: 'email',
                name: 'email',
                searchable: true
            },
            {
                data: 'mobile',
                name: 'mobile',
                searchable: true
            },
            {
                data: 'subject',
                name: 'subject',
                searchable: true
            },
            {
                data: 'message',
                name: 'message'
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
