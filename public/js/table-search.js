$(document).ready(function () {
    $('#editable').DataTable( {
        "paging":   false,
        "ordering": true,
         "info":     false,

        "order": [[11, "desc"]],
        // "ordering": true,
        // columnDefs: [{
        //     orderable: false,
        //     targets: "no-sort"
        // }]

    } );
});
