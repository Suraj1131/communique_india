
$(function () {
    var table = $('#cims_data_table').DataTable({
        processing: true,
        serverSide: true,

        ajax: base_url + "/admin/portfolio-categories",
        columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            searchable: true
        },

        {
            data: 'category',
            name: 'category',
            searchable: true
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

$(document).ready(function () {
    $('#category').on('input', function () {
        var currentValue = $(this).val();
        $(this).val(capitalizeFirstLetter(currentValue));
    });





    $('#categoryForm').validate({
        ignore: ".jqte_editor *",
        debug: false,
        rules: {
            category: {
                required: true,
                noSpace: true,
                charLength: true,
                remote: {
                            url: base_url + "/admin/check-category-exist",
                            headers: {
                                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                            },
                            type: "post",
                            data: {
                                category: function() {
                                        return $("#category").val();
                                    },
                                    id: function() {
                                        return $("#id").val(); 
                                    }
                                },
                        },
                
            },
        },
        messages: {
            category: {
                required: "Portfolio category name required.",
                remote: "Portfolio category already exist."
            },
        },
        errorElement: "span",

        errorPlacement: function (error, element) {
            error.addClass("text-danger d-block");
            error.insertAfter(element);
        },
    });

});
