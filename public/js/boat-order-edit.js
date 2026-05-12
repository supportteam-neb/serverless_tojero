$(document).ready(function () {

    $('#order').on("click", "input[class^='check']", function () {

        var checkid = $(this).attr("class");
        var classname = "check0ormore_";
        var atLeast = 'checkAtLeastOne_';
        var Selectall = 'checkSelectAll_';
        var Select1or0 = 'check1or0_';

       /* if ($('.' + checkid).is(':checked')) {

            $('.' + checkid).prop('required', false);

        } else {
            $('.' + checkid).prop('required', true);
        }
*/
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
    });


    $('#saveboat').on('click', function (e) {


        $('form#formboat').find('input:checkbox').each(function(){
            if(!$(this).prop('required')){
                // console.log("NR");
            } else {


                var class_name = $(this).attr("class");
                const classarray = class_name.split("_");
                var mainid = classarray[1];
                var header_text = $('#header_'+mainid).text();
                alert(header_text+" Required");
                $(this).focus();
                return false;
            }
        });
    });

});

