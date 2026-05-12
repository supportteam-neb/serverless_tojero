$(document).ready(function () {

    $('#summary').on("click", "i[id^='delorder_']", function (e) {

        var bid = this.id;

        var result = bid.split('_');

        if (confirm("Are you sure you want to Delete Order ID:" + result[1] + "?")) {
            $.ajax({
                url: '/Orders/OrderDelete',
                type: 'POST',
                data: {
                    data: bid,
                },
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {

                    // alert(JSON.stringify(res))
                    console.log(res);
                    $('#ordertrans' + result[1]).remove();
                    $('#alert_box').show().text('Order Deleted successfully.').delay(5000).fadeOut();
                }
            });

            //$("#transaction_details tr:eq(2)").remove();

            e.preventDefault();
        }
    });

    $('#editable').on("click", "i[id^='delorder_']", function (e) {

        var bid = this.id;

        var result = bid.split('_');

        if (confirm("Are you sure you want to Delete Order ID: " + result[1] + "?")) {
            $.ajax({
                url: '/Orders/OrderDelete',
                type: 'POST',
                data: {
                    data: bid,
                },
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {

                    // alert(JSON.stringify(res))
                    console.log(res);
                    $('#ordertrans' + result[1]).remove();
                    $('#alert_box').show().text('Order Deleted successfully.').delay(5000).fadeOut();
                }
            });

            //$("#transaction_details tr:eq(2)").remove();

            e.preventDefault();
        }
    });

    /*$('#editable').DataTable({
        "order": [[13, "desc"]],
        "paging":   false,

    });*/

});
