$(document).ready(function () {
    $('#part').on('change', function () {
        let part_id = this.value;
        $("#part_year").css("display", "block");

    });

    $(".add-more").click(function () {
        let html = $(".copy").html();
        $(".after-add-more").after(html);
    });


    $("body").on("click", ".remove", function () {
        $(this).parents(".control-group").remove();
    });

});
