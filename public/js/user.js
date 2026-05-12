$(document).ready(function () {

    //Get states of the country
    $('#country').on('change', function () {
        let idCountry = this.value;
        $("#state").html('');
        $.ajax({
            url: '/api/fetch-states',
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                country_id: idCountry,
            },
            success: function (result) {
                $('#state').html('<option value="">Select State</option>');
                $.each(result.states, function (key, value) {
                    $("#state").append('<option value="' + value
                        .id + '">' + value.name + '</option>');
                });
                $('#city').html('<option value="">Select City</option>');
            }
        });
    });

    //Get cities from the states
    $('#state').on('change', function () {
        let idState = this.value;
        $("#city").html('');
        $.ajax({
            url: '/api/fetch-cities',
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                state_id: idState,
            },
            success: function (res) {
                $('#city').html('<option value="">Select City</option>');
                $.each(res.cities, function (key, value) {
                    $("#city").append('<option value="' + value
                        .id + '">' + value.name + '</option>');
                });
            }
        });
    });

    $('.check').on('click', function () {
        $('.check').not(this).prop('required', false);
    });
    $(".uncheck").click(function(){
        $('.check').not(this).prop('required', true);
        $(".check").prop("checked", false);
    });

});
