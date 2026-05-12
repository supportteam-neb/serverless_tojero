$(document).on('click', "#add-bailment", function () {
    var options = {
        'backdrop': 'static'

    };
    $('#add-new-modal-bailment').modal(options)
})







$(document).on('click', '#show-attachment-prospective', function () {


    //console.log($(this).data('itemId'));
    var attachment_id = $(this).data('itemId');
    $.ajax({
        url: "{{url('prospectivedealer/GetAttachments')}}",
        type: "POST",
        data: {
            attachment_id: attachment_id,
            _token: '{{csrf_token()}}',
        },
        success: function (res) {

            window.open(res, '_blank');
        }
    });
});

$(function () {
    $("input[type=checkbox][id^=bailment_share_row]").on('change', function () {
        var isChecked = $(this).is(':checked');

        if (isChecked)
            $(this).val(1);
        else {
            $(this).val(0);
        }
        //alert($hiddenInput.val());
    });
});

$(document).on('click', "#add-item-proposed", function () {
    var options = {
        'backdrop': 'static'
    };
    $('#uploadModal').modal(options)
})

$(document).on('click', "#edit-item", function () {
    $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
    var options = {
        'backdrop': 'static'
    };
    $('#edit-modal-bailment').modal(options)
})

$('#edit-modal-bailment').on('show.bs.modal', function () {
    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
    var row = el.closest(".data-row");


    // get the data
    var bailment_id = el.data('item-id');
    console.log($('#bailment_name_row' + bailment_id).text());

    $('#newbailment_surname_edit').val($('#bailment_surname_row' + bailment_id).text());

    $('#newbailment_name_edit').val($('#bailment_name_row' + bailment_id).text());
    $('#newbailment_age_edit').val($('#bailment_age_row' + bailment_id).text());
    $('#newbailment_dob_edit').val($('#bailment_dob_row' + bailment_id).text());
    $('#newbailment_drno_edit').val($('#bailment_drno_row' + bailment_id).text());
    $('#newbailment_drexpiry_edit').val($('#bailment_drexpiry_row' + bailment_id).text());
    $('#newbailment_work_edit').val($('#bailment_work_row' + bailment_id).text());
    $('#newbailment_mobile_edit').val($('#bailment_mobile_row' + bailment_id).text());
    $('#newbailment_email_edit').val($('#bailment_email_row' + bailment_id).text());
    $('#newbailment_residence_edit').val($('#bailment_residence_row' + bailment_id).text());

    $('#newbailment_city_edit').val($('#bailment_city_row' + bailment_id).text());
    $('#newbailment_state_edit').val($('#bailment_state_row' + bailment_id).text());
    $('#newbailment_country_edit').val($('#bailment_country_row' + bailment_id).text());
    $('#newbailment_zip_edit').val($('#bailment_zip_row' + bailment_id).text());
    $('#newbailment_yearsliving_edit').val($('#bailment_yearsliving_row' + bailment_id).text());

    $('#newbailment_dateappointed_edit').val($('#bailment_dateappointed_row' + bailment_id).text());
    var share = $('#bailment_share_row' + bailment_id).text();

    if (share.trim() == "Yes") {
        $('#newbailment_share_edityes').prop('checked', true);
    } else {
        $('#newbailment_share_editno').prop('checked', true);
    }


    $('#newbailment_ownership_edit').val($('#bailment_ownership_row' + bailment_id).text());
    $('#bailment_id_edit').val(bailment_id);


});

// on modal hide
$('#edit-modal-bailment').on('hide.bs.modal', function () {
    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
    $("#edit-form").trigger("reset");
});
