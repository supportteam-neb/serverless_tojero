$(document).ready(function () {

    function numberFormat(amount) {
        if (amount == null || isNaN(amount)) return '$0.00';
        return '$' + Number(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    }

    $('#boats').on('change', function () {
        let idBoat = this.value;
        $("#years").html('');

        $.ajax({
            url: '/product/fetch-years',
            type: 'POST',
            data: {
                boat_id: idBoat,
            },
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (result) {

                $('#years').html('<option value="">Select Year</option>');
                $.each(result.years, function (key, value) {
                    if(value.year_visible == "1") {
                        $("#years").append('<option value="' + value
                            .id + '">' + value.year + '</option>');
                    }
                });
                $('#models').html('<option value="">Select Model</option>');
            }
        });
    });

    $('#years').on('change', function () {
        var idYears = this.value;
        var idBoat = $('#boats').val();
        $("#models").html('');
        $.ajax({
            url: '/product/fetch-models',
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

    $('#models').on('change', function () {
        var idModels = this.value;
        $('#tbl-form .text-center').html('');
        $("#order").html('');
        $('#tbl-form').html();
        var idBoat = $('#boats').val();
        $('#display_none').show();
        $('#unique_id').val('');
        $('#po').val('');
        let dealer_id = $('#dealerselect').val();
        $.ajax({
            url: '/product/fetch-models-options',
            type: 'POST',
            data: {
                model_id: idModels,
                boat_id: idBoat,
                dealer_id: dealer_id,
            },
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (res) {
                //console.log(res.models_specs.modeloption);
                var baseper = res.baseper;
                var retailbaseper = res.retailbaseper;
                var engineper = res.engineper;
                var retailengineper = res.retailengineper;
                var percentage = res.per;
                var retailpercentage = res.retailper;

                $.each(res.models_specs, function (key, value) {
                    var show_model_clip_images = '';
                    if (value.imagescount > 0) {
                        show_model_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-slider" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                    }

                    $('#order').append('<thead class="thead-dark"><tr><th colspan="6" id="header_' + value.id + '">' + value.name + show_model_clip_images +'</th></tr></thead>');
                    $('#order').append('<tr><td></td><td>Description</td><td>Part Number</td><td>Take%</td><td class="text-right" style="display: none" id="dealer_column">Dealer Price</td><td  class="text-right" >Retail Price</td></tr>');


                    /*     var ok = $('.table-form').append('<tr id="89"></tr>').val();
                         var oka = $('.table-form').append('<tr id="89"></tr>').text();
                         var okay = $('.table-form').find('thead-dark').append('tr').append('th').text();
                         console.log(ok);
                         console.log(oka);*/
                    //console.log(oky);
                    //console.log(okay);

                    $.each(value.specs, function (k, v) {
                        var take = (v.take_percent * 100);
                        //if (percentage > 0) {
                        var engine = "Engine";
                        if (value.name.indexOf(engine) != -1) {
                            v.dealer_price = v.dealer_price ?? 0;
                            v.retail_price = v.retail_price ?? 0;
                            var newrdealerp = (engineper / 100) * v.dealer_price;

                            var newdealerprice = parseFloat(newrdealerp) + parseFloat(v.dealer_price);


                            var newrretailp = (retailengineper / 100) * v.retail_price;

                            var newretailprice = parseFloat(newrretailp) + parseFloat(v.retail_price);

                        } else {
                            v.dealer_price = v.dealer_price ?? 0;
                            v.retail_price = v.retail_price ?? 0;
                            var newrdealerp = (percentage / 100) * v.dealer_price;

                            var newdealerprice = parseFloat(newrdealerp) + parseFloat(v.dealer_price);


                            var newrretailp = (retailpercentage / 100) * v.retail_price;

                            var newretailprice = parseFloat(newrretailp) + parseFloat(v.retail_price);

                        }
                        var show_clip_images = '';
                        if (v.imagescount > 0) {
                            show_clip_images = '<span style="float: right"><a id="show-image-slider" data-item-id="' + v.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                        }
                        //}
                        var mustselect = "Must Select 1";
                        var select1or0 = "Select 0 or 1";
                        var select0ormore = "Select 0 or more";
                        var selectAtLeastOne = 'Must Select at least 1';
                        var mustSelectAll = 'Must Select All';
                        var childtrailers = "Manufacturer Options for Trailer (Must Select 1)";
                        var child_product = "";
                        var viewchild = "";
                        if (value.name.indexOf(mustselect) != -1) {
                            //  console.log(mustselect + " found");

                            if (value.name.indexOf(childtrailers) != -1) {

                                child_product = '<a href="#" id="add-item-new" data-item-id="' + v.id + '" title="View/Edit Child Order"><i style="font-size:24px" class="fa">&#xf013;</i></a>';

                                if (v.description.indexOf('No Trailer') == -1) {

                                    viewchild = '<span style="float: right">' + child_product + '</span>';
                                }

                            }


                            $('#order').append('<tr class="data-row" id="' + value.id + '"><td>' +
                                '<input required  name="userselected[]" class="' + "check_" + value.id + '" type="checkbox" id="' + v.id + '" value="' + v.id + '" ></td>' +
                                '<td>' + v.description  +
                                (v.solid_color
                                        ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                        : ''
                                )  + show_clip_images + viewchild + '</td><td>' + v.part_number + '</td>' + '<td>' + parseFloat((take.toFixed(1))) + '</td><td class="text-right" style="display: none" id="dealer_column">' + numberFormat(newdealerprice) + '</td><td class="text-right">' + numberFormat(newretailprice) + '</tr>');

                        }

                        if (value.name.indexOf(select1or0) != -1) {
                            // console.log(mustselect + " found");

                            $('#order').append('<tr><td>' +
                                '<input  name="userselected[]" class="' + "check1or0_" + value.id + '" type="checkbox" id="' + v.id + '" value="' + v.id + '"></td>' +
                                '<td>' + v.description  +
                                (v.solid_color
                                        ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                        : ''
                                )  + show_clip_images + '</td><td>' + v.part_number + '</td><td>' + parseFloat((take.toFixed(1))) + '</td><td class="text-right" style="display: none" id="dealer_column">' + numberFormat(newdealerprice) + '</td><td class="text-right">' + numberFormat(newretailprice) +
                                '</tr>');

                        }

                        if (value.name.indexOf(select0ormore) != -1) {
                            // console.log(mustselect + " found");

                            $('#order').append('<tr class="data-row" id="' + value.id + '"><td>' +
                                '<input name="userselected[]" class="' + "check0ormore_" + value.id + '" type="checkbox" id="' + v.id + '" value="' + v.id + '"></td>' +
                                '<td>' + v.description  +
                                (v.solid_color
                                        ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                        : ''
                                )  + show_clip_images + '</td><td>' + v.part_number + '</td><td>' + parseFloat((take.toFixed(1))) + '</td><td class="text-right" style="display: none" id="dealer_column">' + numberFormat(newdealerprice) + '</td><td class="text-right">' + numberFormat(newretailprice) + '</tr>');
                        }

                        if (value.name.indexOf(selectAtLeastOne) != -1) {

                            $('#order').append('<tr>' +
                                '<td><input required name="userselected[]" class="checkAtLeastOne_' + value.id + '" type="checkbox" id="' + v.id + '" value="' + v.id + '"></td>' +
                                '<td>' + v.description  +
                                (v.solid_color
                                        ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                        : ''
                                )  + show_clip_images + '</td>' +
                                '<td>' + v.part_number + '</td>' +
                                '<td>' + parseFloat((take.toFixed(1))) + '</td>' +
                                '<td class="text-right" style="display: none" id="dealer_column">' + numberFormat(newdealerprice) + '</td>' +
                                '<td class="text-right">' + numberFormat(newretailprice) +
                                '</tr>');

                            //$('.selectAtLeastOne_' + value.id).remove();
                        }

                        if (value.name.indexOf(mustSelectAll) != -1) {
                            $('#order').append('<tr>' +
                                '<td><input required name="userselected[]" class="checkSelectAll_' + value.id + '" type="checkbox" id="' + v.id + '" value="' + v.id + '"></td>' +
                                '<td>' + v.description  +
                                (v.solid_color
                                        ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                        : ''
                                )  + show_clip_images + '</td>' +
                                '<td>' + v.part_number + '</td>' +
                                '<td>' + parseFloat((take.toFixed(1))) + '</td>' +
                                '<td class="text-right" style="display: none" id="dealer_column">' + numberFormat(newdealerprice) + '</td>' +
                                '<td class="text-right">' + numberFormat(newretailprice) +
                                '</tr>');
                        }
                    });
                    //$('#order').append('');
                });

                $('#tbl-form .text-center').append('<button type="button" class="btn green-btn btn-lg-gap" id="save-later" >Save</button>');
                $('#tbl-form .text-center').append('<button type="button" class="btn green-btn btn-lg-gap" id="server-save">Submit</button>');
                $('#tbl-form .text-center').append('<button type="submit" class="btn red-btn btn-lg-gap" id="cancel">Cancel</button>');
            }
        });
    });

    $('#order').on("click", "input[class^='check']", function () {
        //   $('.check1').not(this).prop('checked', false);

        // if ($(this).prop('checked')) {
        // do what you need here
        var checkid = $(this).attr("class");
        var classname = "check0ormore_";
        var atLeast = 'checkAtLeastOne_';
        var Selectall = 'checkSelectAll_';
        var Select1or0 = 'check1or0_';
        var mustselect = 'check_';


        if (checkid.indexOf(Select1or0) != -1) {
            //no validation for 0 or more selection
            $('.' + checkid).not(this).prop('checked', false);

        }

        if (checkid.indexOf(classname) != -1) {
            //no validation for 0 or more selection

            if ($('.' + checkid).is(':checked')) {
                $('.' + checkid).prop('required', false);

            } else {
                $('.' + checkid).prop('required', false);
            }


        }

        if (checkid.indexOf(mustselect) != -1) {

            if ($('.' + checkid).is(':checked')) {
                $('.' + checkid).prop('required', false);
                $('.' + checkid).not(this).prop('checked', false);
            } else {
                $('.' + checkid).prop('required', true);
            }

        }


        if (checkid.indexOf(Selectall) != -1) {
            //Must Select All

            var id = $(this).attr('id');
            if ($('#' + id).is(':checked')) {


                $('#' + id).prop('required', false);
                //
            } else {
                //  $('.' + checkid).prop('required', true);
                $('#' + id).prop('required', true);
            }


        }
        if (checkid.indexOf(atLeast) != -1) {
            //$('.' + checkid).not(this).prop('checked', false);
            if ($('.' + checkid).is(':checked')) {
                $('.' + checkid).prop('required', false);
            } else {
                $('.' + checkid).prop('required', true);
            }
            // $('.' + checkid).not(this).prop('required', false);
        }
        /*  else {
              $('.' + checkid).not(this).prop('checked', false);
              $('.' + checkid).not(this).prop('required', false);
              //  alert(checkid);
              //  }
          }*/
    });

    $('#tbl-form').on('click', '#save-later', function () {
        let idModels = $('#models').val()
        let idYears = $('#years option:selected').text();
        let idBoats = $('#boats option:selected').text();
        let modalName = $('#models option:selected').text();
        let status;
        let boat_id = $('#boats option:selected').val();
        let dealer_id = $('#dealerselect').val();
        var validate_unique = $('#unique_id').val().length;
        if (validate_unique === 0) {
            alert('Please Enter Unique ID');
            return false;
        }

        event.preventDefault();
        let modeslsepecIDS = $("#order input:checkbox:checked").map(function () {
            return $(this).val();
        }).get(); // <----

        if (modeslsepecIDS.length == 0) {
            alert('Select at least one option');
            return false;
        }

        $.ajax({
            url: '/product/fetch-product-order-insert',
            type: 'POST',
            data: {
                model_id: idModels,
                data: modeslsepecIDS,
                status: 0,
                idBoats: idBoats,
                idYears: idYears,
                modalName: modalName,
                uid: $('#unique_id').val(),
                po: $('#po').val(),
                boat_id:boat_id,
                dealer_id:dealer_id,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'json',
            success: function (res) {
                $(location).prop('href', '/' + res);
            }
        });
    })

    // $('#tbl-form').on('submit', '#server-save', function () {
    $('#tbl-form').on('click', '#server-save', function () {
        let idModels = $('#models').val()
        let idYears = $('#years option:selected').text();
        let idBoats = $('#boats option:selected').text();
        let modalName = $('#models option:selected').text();
        let status;
        let mfg;
        let boat_id = $('#boats option:selected').val();
        let dealer_id = $('#dealerselect').val();
        var validate_unique = $('#unique_id').val().length;
        if (validate_unique === 0) {
            alert('Please Enter Unique ID');
            $('#unique_id').focus();
            return false;
        }
        var required_check = 0;
        $('form#tbl-form').find('input:checkbox').each(function () {
            if (!$(this).prop('required')) {
                // console.log("NR");
            } else {


                var class_name = $(this).attr("class");
                const classarray = class_name.split("_");
                var mainid = classarray[1];
                var header_text = $('#header_' + mainid).text();
                alert(header_text + " Required");
                $(this).focus();
                required_check = 1;
                return false;
            }
        });


        event.preventDefault();
        if (required_check == 0) {
            var modeslsepecIDS = $("#order input:checkbox:checked").map(function () {
                return $(this).val();
            }).get(); // <----
            $("#save-later").prop("disabled", true);
            $("#server-save").prop("disabled", true);
            $("#cancel").prop("disabled", true);
            $("body").css("opacity", "0.5");
            $(".show-spinner").css('display', 'block');
            $.ajax({
                url: '/product/fetch-product-order-insert',
                type: 'POST',
                data: {
                    model_id: idModels,
                    data: modeslsepecIDS,
                    status: 1,
                    mfg: mfg,
                    idBoats: idBoats,
                    idYears: idYears,
                    modalName: modalName,
                    uid: $('#unique_id').val(),
                    po: $('#po').val(),
                    boat_id:boat_id,
                    dealer_id:dealer_id,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function (res) {

                    if(dealer_id.length == 0) {
                        $(location).prop('href', '/product-orders');
                    }else {
                        $(location).prop('href', '/admindashboard');
                    }
                }
            });
        }

    });

    $('#order').on('click', '#server-edit', function () {
        var id = this.value;
        $.ajax({
            url: '/product/fetch-product-order-edit',
            type: "POST",
            data: {
                model_id: id,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'json',
            success: function (res) {
                console.log(res);
            }
        });
    });

    $('#tbl-form').on('click', '#cancel', function () {

        let dealer_id = $('#dealerselect').val();
        if(dealer_id.length == 0) {
            $(location).prop('href', '/product-orders');
        }else {
            $(location).prop('href', '/admindashboard');
        }
    });

    $(document).on('click', "#add-item-new", function () {
        var options = {
            'backdrop': 'static'
        };
        $(this).addClass('new-item-trigger-clicked');
        $('#add-new-modal').modal(options)
    })


    $('#add-new-modal').on('show.bs.modal', function () {

        var dl = $(".new-item-trigger-clicked");
        var row = dl.closest(".data-row");
        var model_option_id = dl.data('item-id');
        console.log(model_option_id);

    });

    // on modal hide
    $('#add-new-modal').on('hide.bs.modal', function () {
        $('.new-item-trigger-clicked').removeClass('new-item-trigger-clicked')
        $("#add-form").trigger("reset");
    })



    // on modal hide
    $('#lightbox4').on('hide.bs.modal', function () {
        $('.image-item-trigger-clicked').removeClass('image-item-trigger-clicked')

    })


    $(document).on('change', "#dealer_cost", function () {
        var isChecked = $("#dealer_cost").is(":checked");
        if (isChecked) {

            var allElements = document.querySelectorAll('[id="dealer_column"]');
            new_display_value = "table-cell";
            for (i = 0; i < allElements.length; i++) {
                allElements[i].style.display = new_display_value;
            }
            // $("#dealer_column").css({"display": "block"});
        } else {

            var allElements = document.querySelectorAll('[id="dealer_column"]');
            new_display_value = "none";
            for (i = 0; i < allElements.length; i++) {
                allElements[i].style.display = new_display_value;
            }
            //$("#dealer_column").css({"display": "none"});
        }

    })
})
;

