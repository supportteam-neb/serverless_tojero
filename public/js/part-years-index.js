$(document).ready(function () {

    $('#part').on('change', function () {
        let part_id = this.value;
        $("#year").html('');
        $.ajax({
            url: '/api/fetch-years',
            type: 'POST',
            data: {
                part_id: part_id,
            },
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (result) {

                console.log(result);
                // $('#year').html('<option value="">Select Year</option>');
                // $.each(result.years, function (key, value) {
                //     $("#years").append('<option value="' + value.id + '">' + value.year + '</option>');
                // });
                // $('#model').html('<option value="">Select Model</option>');
            }
        });
    });

    $('#years').on('change', function () {
        var idYears = this.value;
        var idBoat = $('#boats').val();
        $("#models").html('');
        $.ajax({
            url: '/api/fetch-models',
            type: 'POST',
            data: {
                year_id: idYears,
                boat_id: idBoat,
            },
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (res) {
                $('#models').html('<option value="">Select Model</option>');
                $.each(res.models, function (key, value) {
                    $("#models").append('<option value="' + value
                        .id + '">' + value.name + '</option>');
                });
            }
        });
    });
});
