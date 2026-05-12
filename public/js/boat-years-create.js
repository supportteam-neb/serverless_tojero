$(document).ready(function () {
    $('#boats').on('change', function () {
        var idBoat = this.value;
        $("#boat_years").css("display", "block");

    });

    $(".add-more").click(function () {
        var html = $(".copy").html();
        $(".after-add-more").after(html);
    });


    $("body").on("click", ".remove", function () {
        $(this).parents(".control-group").remove();
    });

});
