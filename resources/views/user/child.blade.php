@extends('layouts.app')
@section('title', 'Admin Child User Dashboard')
@section('content')

    <style type="text/css">
        table.dataTable tbody th, table.dataTable tbody td {
            font-size: 14px !important;
            font-weight: 500;
        }

        table.dataTable tbody th, table.dataTable tbody th {
            font-size: 14px !important;
            font-weight: 700 !important;
            color: black;
        }

        #editable {
            font-size: 12px;
            text-align: center;
        }

        .table td, .table th {
            padding: 7px !important;
        }

        .container {
            /*max-width: 96% !important;*/
        }
    </style>
    <div class="container boat-orders-new inner-main main-admindash">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    Admin Child User Dashboard
                    <span class="float-right">
                        <a class="btn green-btn" href="{{ route('users.dealers') }}">Back</a>
                     </span>
                </div>
                <div class="card-body">
                    <div class="row" id="advance_filter">

                        <div class='col-sm-12 row'>

                            <div class="col-md-2" style="display: inline;height: 96px;line-height: 96px"></div>
                            <div class="col-md-6" style="display: inline;">
                                <div class="form-group">
                                    <label for="name"><strong>Parent Users</strong></label>
                                    <select name="filter_user" id="filter_user" class="form-control" required>
                                        <option value="">Select User</option>
                                        @foreach ($usersdealer as $data)
                                            <option value="{{$data->id}}">
                                                {{$data->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-4" style="display: inline;height: 96px;line-height: 96px">

                                <div class="form-group">

                                    <button type="button" name="filter" id="filter" class="btn green-btn">Show Child
                                    </button>

                                    <button type="button" name="reset" id="reset" class="btn btn-default red-btn" style="background: #a44646 !important; border-color: #a44646 !important;">Reset
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="priority">
                        <table class="bordered dataTable dataTables_scrollBody" id="usertable">
                            <thead class="thead-dark">
                            <tr>
                                <th width="5%">Action</th>
                                <!--                           <th>ID</th>-->
                                <th width="40%">Name</th>
                                <th width="40%">Email</th>
                                <!--                            <th>Phone</th>
                                                            <th>State</th>
                                                            <th>Country</th>-->

                            </tr>
                            </thead>
                            <tbody id="tbody">

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
    @push('style')
        {{-- <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>--}}

        <link rel="stylesheet" type="text/css"
              href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>
        <link rel="stylesheet" type="text/css"
              href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>

        <style type="text/css">
            .container.inner-main.main-admindash table.dataTable thead th, table.dataTable thead td {
                background: #232f3e !important;
                border-right: 1.5px solid #fff;
                color: #fff;
                border-radius: 0px;
                border-left: none;
                border-top: none;
                border-bottom: none;

            }
            .dataTables_scrollHeadInner .bordered.dataTable.no-footer {
                border: 1px solid #000;
                border-radius: 8px 8px 0 0;
                border-top: none;
            }
            table tr:first-child th:last-child {
                border-right: 1px solid #000 !important;
            }

            .dataTables_scroll th:first-child {
                border-radius: 6px 0 0 0 !important;
            }
            .dataTables_scroll th:last-child {
                border-radius: 0px 6px 0 0 !important;
            }
            .table .thead-dark th {
                color: #fff;
                background-color: #2162a3;
                border-right: 1px solid #fff;
                border-radius: 0px;
                border-bottom: none;
                border-top: none;
                border-left: none;
                padding: 10px 18px;
            }
            table.dataTable thead th, table.dataTable thead td {
                /* background: #1a4d80 !important; */
                /* background: linear-gradient(0deg, rgb(10, 50, 99) 0%, rgb(24, 101, 163) 50%, rgb(12, 49, 92) 100%) !important; */
                border-right: 1.5px solid #fff;
                color: #fff;
                border-radius: 0px;
                border-left: none;
                border-top: none;
                border-bottom: none;
            }
            .dataTables_wrapper.no-footer .dataTables_scrollBody {
                border-bottom: 1px solid #111;
                border-radius: 8px 8px 8px 8px;
            }

            .dataTables_scrollBody {
                border-left: solid 1px #676a6c;
                border-right: solid 1px #676a6c;
                border-bottom: solid 1px #676a6c;
                border-radius: 8px 8px 8px 8px;
            }
            table.dataTable thead th:last-child {
                border-right: none !important;
            }

            /* This is the important CSS */
            table.dataTable {
                table-layout: fixed;
                width: 100%;
                white-space: nowrap;
                overflow: hidden;
                font-size: 13px;

            }

            table.dataTable th {
                white-space: nowrap;
                overflow: hidden;
            }

            table.dataTable td {
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* CSS below is for appearance only */

            table.dataTable thead th {
                text-align: left;

                padding-top: 0.85rem; /* Centering the text */
                padding-bottom: 0.5rem; /* Centering the text */
                white-space: nowrap !important;
            }


            table.bordered th {
                border-right: 1px solid whitesmoke;
            }


            table.bordered th:last-child {
                border-right-width: 0;
            }

            table.bordered td {
                border-top-width: 0;
                border-left-width: 0;
                border-right: 1.5px solid #dee2e6;
                border-bottom: 1px solid #dee2e6;
            }

            table.bordered td:last-child {
                border-right-width: 0;
            }

            .dataTables_scrollHead {

                background: transparent !important;
                border-left: none !important;
                border-right: none !important;
                border-top-left-radius: 5px;
                border-top-right-radius: 5px;
            }
            table.dataTable thead th, table.dataTable thead td {
                border-bottom: none !important;
            }
            #delete_status {
                margin-top: 9px !important;
            }
            .toolbar span {
                color: #1a4d80;
            }
            .container.inner-main th {
                /*border-radius: 6px !important;*/
            }
            .container th {
                /*border-radius: 6px !important;*/
            }
            .dataTables_wrapper .dataTables_filter {
                float: right;
                text-align: right;
                color: #1a4d80 !important;
            }
            #usertable_filter [type="search"] {
                outline-offset: -2px;
                -webkit-appearance: none;
                border: 2px solid #232f3e !important;
                box-shadow: 3px 3px 5px #ccc;
                border-radius: 5px;
            }
            #usertable_filter label {
                color: #1a4d80;
            }
            #usertable_filter:focus-visible {
                outline: none !important;
            }
            #usertable_filter input:focus-visible {
                outline: none !important;
            }

            .dataTables_scrollHead table {
                border: none;
                margin-top: 0px !important;
            }

            .dataTables_scrollHead thead th {
                border-top: none;
                border-bottom: none;
            }

            .dataTables_scrollHeadInner, .table {
                width: 100% !important
            }


            .dataTables_scrollBody {

                border-left: solid 1px #676a6c;
                border-right: solid 1px #676a6c;
                border-bottom: solid 1px #676a6c;

            }

            th, td {
                white-space: nowrap;
            }

            .container.boat-orders-new table.dataTable tbody td a {

                text-align: center !important;
                float: none !important;
            }

            .ui-widget-header {
                border: none;
                background: transparent;
                color: #333333;
                font-weight: bold;
            }

            #editable_next {
                color: #fff !important;
            }

            .ui-state-disabled, .ui-widget-content .ui-state-disabled, .ui-widget-header .ui-state-disabled {
                opacity: 100% !important;
                filter: Alpha(Opacity=35);
                background-image: none;
            }

            #editable_previous {
                color: #fff !important;
                background: #000;
            }

            .dataTables_wrapper .dataTables_paginate .fg-button {
                box-sizing: border-box;
                display: inline-block;
                min-width: 1.5em;
                padding: .5em;
                margin-left: 2px;
                text-align: center;
                text-decoration: none !important;
                cursor: pointer;
                *cursor: hand;
                border: 1px solid transparent;
                background: #000 !important;
                color: #fff !important;
            }

            @media all and (max-width: 450px) {
                #advance_filter .col-sm-12.row {
                    padding-right: 0;
                }

                .dropdown-menu li {
                    margin: 5px 10px;
                }

                .dropdown-menu[x-placement^="bottom"], .dropdown-menu[x-placement^="left"], .dropdown-menu[x-placement^="right"], .dropdown-menu[x-placement^="top"] {
                    right: auto;
                    bottom: auto;
                    columns: auto 1 !important;
                    width: 90% !important;
                }

                .dropdown-menu.show li {
                    display: block;
                    margin: 5px 10px;
                }

                .container.boat-orders-new .btn.btn-default.btn-sm.dropdown-toggle {
                    width: 100%;
                    left: -21px !important;
                    position: relative;
                    padding: 10px;
                }
            }

            @media screen and (max-width: 410px) {
                table.dataTable thead th {
                    text-align: left;
                    padding-top: 0.85rem;
                    padding-bottom: 0.5rem;
                    white-space: nowrap !important;
                    width: 200px !important;
                }
            }

            @media all and (max-width: 450px) {
                table.dataTable thead th {
                    width: 200px !important;
                }
            }

        </style>
        <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
        <link rel="stylesheet" type="text/css"
              href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush

    @push('scripts')

        <script type="text/javascript"
                src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                defer></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function () {

                $('.t1').keyup(function () {
                    var str = $('.t1').val();
                    var upper_text = new RegExp('[A-Z]');
                    var lower_text = new RegExp('[a-z]');
                    var number_check = new RegExp('[0-9]');
                    var special_char = new RegExp('[!/\'^�$%&*()}{@#~?><>,|=_+�-\]');
                    var spaces = new RegExp('\\s');
                    var flag = 'T';
                    if (!str.match(spaces)) {
                        $('#d17').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> Spaces are not allowed ");
                        $('#d17').css("color", "green");
                    } else {
                        $('#d17').css("color", "red");
                        $('#d17').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> Spaces are not allowed");
                        flag = 'F';
                    }
                    if (str.match(upper_text)) {
                        $('#d12').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 uppercase character (min) ");
                        $('#d12').css("color", "green");
                    } else {
                        $('#d12').css("color", "red");
                        $('#d12').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 uppercase character (min)");
                        flag = 'F';
                    }
                    if (str.match(lower_text)) {
                        $('#d13').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span>1 lowercase character (min)");
                        $('#d13').css("color", "green");
                    } else {
                        $('#d13').css("color", "red");
                        $('#d13').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 lowercase character (min)");
                        flag = 'F';
                    }
                    if (str.match(special_char)) {
                        $('#d14').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 special character (min) ");
                        $('#d14').css("color", "green");
                    } else {
                        $('#d14').css("color", "red");
                        $('#d14').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 special character (min) ");
                        flag = 'F';
                    }
                    if (str.match(number_check)) {
                        $('#d15').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 numeric character (min)");
                        $('#d15').css("color", "green");
                    } else {
                        $('#d15').css("color", "red");
                        $('#d15').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 numeric character (min) ");
                        flag = 'F';
                    }
                    if (str.length > 7) {
                        $('#d16').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 8 Characters (min) ");
                        $('#d16').css("color", "green");
                    } else {
                        $('#d16').css("color", "red");
                        $('#d16').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 8 Characters (min) ");
                        flag = 'F';
                    }
                    if (flag == 'T') {
                        $("#d1").fadeOut();
                        $('#display_box').css("color", "green");
                        $('#display_box').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> " + str);
                    } else {
                        $("#d1").show();
                        $('#display_box').css("color", "red");
                        $('#display_box').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> " + str);
                    }
                });
                $('.t1').blur(function () {
                    $("#d1").fadeOut();
                });
                $('.t1').focus(function () {
                    $("#d1").show();
                });
                $("#ckb").change(function () {
                    var ckb_status = $("#ckb").prop('checked');
                    if (ckb_status) {
                        $('.t1').prop('type', 'text');
                    } else {
                        $('.t1').prop('type', 'password');
                    }
                });
                $('#eye').click(function () {
                    $('.t1').attr('type', $('.t1').is(':password') ? 'text' : 'password');
                    if ($('.t1').attr('type') === 'password') {
                        $('#eye').removeClass('fa-eye').addClass('fa-eye-slash');
                    } else {
                        $('#eye').removeClass('fa-eye-slash').addClass('fa-eye');
                    }
                });

                $('.t2').keyup(function () {
                    var str = $('.t2').val();
                    var upper_text = new RegExp('[A-Z]');
                    var lower_text = new RegExp('[a-z]');
                    var number_check = new RegExp('[0-9]');
                    var special_char = new RegExp('[!/\'^�$%&*()}{@#~?><>,|=_+�-\]');
                    var spaces = new RegExp('\\s');
                    var flag = 'T';
                    if (!str.match(spaces)) {
                        $('#d18').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> Spaces are not allowed ");
                        $('#d18').css("color", "green");
                    } else {
                        $('#d18').css("color", "red");
                        $('#d18').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> Spaces are not allowed");
                        flag = 'F';
                    }
                    if (str.match(upper_text)) {
                        $('#d19').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 uppercase character (min) ");
                        $('#d19').css("color", "green");
                    } else {
                        $('#d19').css("color", "red");
                        $('#d19').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 uppercase character (min)");
                        flag = 'F';
                    }
                    if (str.match(lower_text)) {
                        $('#d20').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span>1 lowercase character (min)");
                        $('#d20').css("color", "green");
                    } else {
                        $('#d20').css("color", "red");
                        $('#d20').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 lowercase character (min)");
                        flag = 'F';
                    }
                    if (str.match(special_char)) {
                        $('#d21').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 special character (min) ");
                        $('#d21').css("color", "green");
                    } else {
                        $('#d21').css("color", "red");
                        $('#d21').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 special character (min) ");
                        flag = 'F';
                    }
                    if (str.match(number_check)) {
                        $('#d22').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 numeric character (min)");
                        $('#d22').css("color", "green");
                    } else {
                        $('#d22').css("color", "red");
                        $('#d22').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 numeric character (min) ");
                        flag = 'F';
                    }
                    if (str.length > 7) {
                        $('#d23').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 8 Characters (min) ");
                        $('#d23').css("color", "green");
                    } else {
                        $('#d23').css("color", "red");
                        $('#d23').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 8 Characters (min) ");
                        flag = 'F';
                    }
                    if (flag == 'T') {
                        $("#d2").fadeOut();
                        $('#display_box').css("color", "green");
                        $('#display_box').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> " + str);
                    } else {
                        $("#d2").show();
                        $('#display_box').css("color", "red");
                        $('#display_box').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> " + str);
                    }
                });
                $('.t2').blur(function () {
                    $("#d2").fadeOut();
                });
                $('.t2').focus(function () {
                    $("#d2").show();
                });
                $("#ckb").change(function () {
                    var ckb_status = $("#ckb").prop('checked');
                    if (ckb_status) {
                        $('.t2').prop('type', 'text');
                    } else {
                        $('.t2').prop('type', 'password');
                    }
                });
                $('#eyes').click(function () {
                    $('.t2').attr('type', $('.t2').is(':password') ? 'text' : 'password');
                    if ($('.t2').attr('type') === 'password') {
                        $('#eyes').removeClass('fa-eye').addClass('fa-eye-slash');
                    } else {
                        $('#eyes').removeClass('fa-eye-slash').addClass('fa-eye');
                    }
                });


                $('#filter_user').select2({
                    placeholder: "Select Status",
                    width: "resolve",
                    templateResult: function(data) {
                        return data.text;
                    },
                    sorter: function(data) {
                        return data.sort(function(a, b) {
                            return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                        });
                    }
                });

                $('#filter').click(function () {

                    var filter_user = $('#filter_user').val();


                    if (filter_user != '') {
                        // $('#editable').DataTable().destroy();
                        fill_datatable(filter_user);

                    } else {
                        alert('Select One filter option');
                    }
                });

                $('#reset').click(function () {

                    $('#filter_user').val('');
                    $('#usertable').DataTable().destroy();
                    location.reload(true);
                    //   fill_datatable();
                });

                $('#add-submit').on('click', function (event) {

                    event.preventDefault();
                    var name = $('input[name="modal_name_new"]').val();
                    var email = $('input[name="modal_email_new"]').val();
                    var pass = $('input[name="modal_password"]').val();

                    if (name == "") {
                        $('input[name="modal_name_new"]').focus();
                        $("#new_error").text('Please Enter Name');
                        return false
                    }
                    if (email == "") {
                        $('input[name="modal_email_new"]').focus();
                        $("#new_error").text('Please Enter Email');
                        return false
                    }
                    if(IsEmail(email)==false){
                        $('input[name="modal_email_new"]').focus();
                        $("#new_error").text('Please Enter Valid Email');
                        return false
                    }
                    if (pass == "") {
                        $('input[name="modal_password"]').focus();
                        $("#new_error").text('Please Enter Password');
                        return false
                    }

                    $.ajax({
                        url: "{{url('users/storecompanyuseraddchilduser')}}",
                        type: "POST",
                        data: {
                            name: name,
                            email, email,
                            password: pass,
                            dealer_id:$('#filter_user').val(),
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            if (res == 1) {

                                $("#new_error").text('Email Already Present');
                                $('input[name="modal_email_new"]').focus();
                                return false;
                                event.preventDefault();
                            } else {

                                alert("Sub Account Created successfully.");
                                $("#new_error").text('');

                                $("#add_new_parentchild").trigger("reset");
                                $('#add-new-child').modal('hide');
                                fill_datatable($('#filter_user').val());
                            }
                        },
                        error: function (jqXHR, exception) {
                            if (jqXHR.status === 422) {
                                alert('Invalid Details');
                            }
                            if (jqXHR.status === 500) {
                                alert('Please Click on Add an Invoice Button to Begin');
                            }
                        }
                    });

                })


                // on modal hide
                $('#edit-modal').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#add_new_parentchild").trigger("reset");
                })

            });



            $(document).on('click', "#add_child", function () {
                var options = {
                    'backdrop': 'static'
                };
                $("#add_new_parentchild").trigger("reset");
                $("#new_error").text('');
                $('#add-new-child').modal(options)
            });

            $(document).on('click', "#delete-item", function () {
                $(this).addClass('delete-item-trigger-clicked');
                var dl = $(".delete-item-trigger-clicked");
                var row = dl.closest(".data-row");
                var user_id = dl.data('item-id');

                if (confirm("Are you sure you want to Delete User: " + user_id + '?')) {
                    $.ajax({
                        url: "{{url('users/deletechilduser')}}",
                        type: "POST",
                        data: {
                            user_id: user_id,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            //alert('Customer Deleted successfully.');
                            //alert('Sub Account Deleted');
                            alert('Sub Account Deleted successfully.');
                            $('.delete-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                            fill_datatable($('#filter_user').val());
                            event.preventDefault();
                        }
                    });
                }else {
                    $('.delete-item-trigger-clicked').removeClass('delete-item-trigger-clicked')

                }
            })

            // on modal hide
            $('#edit-modal').on('hide.bs.modal', function () {
                $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                $("#modelformoptions").trigger("reset");
            })

            $(document).on('click', "#edit-item-child", function () {
                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#edit-modal').modal(options)
            })

            // on modal show
            $('#edit-modal').on('show.bs.modal', function () {
                var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                var row = el.closest(".data-row");

                // get the data
                var user_id = el.data('item-id');

                var name = row.children(".child_name").text();
                var email = row.children(".child_email").text();


                // fill the data in the input fields
                $("#modal-input-name").val(name);
                $("#modal-input-email").val(email);
                $("#modal-input-spec-id").val(user_id);
                $('#edit-submit-user').one('click', function (event) {

                    var data = new FormData(document.getElementById("modelformoptions"));
                    $.ajax({
                        url: "{{url('users/editchilduser')}}",
                        type: "POST",
                        data: data,
                        enctype: 'multipart/form-data',
                        processData: false,  // tell jQuery not to process the data
                        contentType: false,   // tell jQuery not to set contentType
                        dataType: "json",
                        success: function (res) {
                            alert('Sub Account Edited successfully.');
                            fill_datatable($('#filter_user').val());
                            event.preventDefault();
                        },
                        error: function (jqXHR, exception) {
                            if (jqXHR.status === 422) {
                                alert('Invalid Password');
                            }
                            if (jqXHR.status === 500) {
                                alert('Please Click on Add an Invoice Button to Begin');
                            }
                        }
                    });
                });
            })

            function fill_datatable(filter_user = '') {
                $('#usertable').DataTable().destroy();
                //$('#priority').DataTable().destroy();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var table = $('#usertable').DataTable({
                    "order": [[0, "desc"]],
                    "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                    processing: true,
                    serverSide: false,
                    dom: 'l<"toolbar">frtip',
                    ajax: {
                        url: "{{ route('users.getchilds') }}",
                        method: 'POST',
                        data: function (d) {
                            d.user_id = filter_user,
                                // d.email = $('.searchEmail').val(),
                                d.search = $('input[type="search"]').val()
                            //console.
                        },
                    },
                    columns: [
                        {data: 'action', name: 'action', orderable: false, searchable: false},
                        //    {data: 'id', name: 'id', width: '3%'},
                        {data: "name", name: "name",className:"child_name"},
                        {data: 'email', name: 'email',className:"child_email"},
                        //   {data: 'phone', name: 'phone'},
                        //   {data: 'state', name: 'state'},
                        //   {data: 'country', name: 'country'},

                    ],
                    initComplete: function(){


                        $("div.toolbar").html('<span style="float:left;margin-left: 20px;"><input type="checkbox" id="delete_status" /> Only Deleted Users</span><button class="btn green-btn" style="float: right;margin-left: 20px;" type="button" id="add_child">Add New</button>');
                    },
                    createdRow: function (row, data, dataIndex) {
                        $(row).attr('data-item-id', data.id);
                        $(row).attr('class', 'data-row');
                    }
                });




            }

            $(document).on('click', "#delete_status", function () {

                if (!$(this).is(":checked")) {
                    fill_datatable($('#filter_user').val());
                } else {
                    var delete_status = 1;
                    fill_deleted(delete_status);

                }
            });

            function fill_deleted(delete_status = '') {

                $('#usertable').DataTable().destroy();


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var table = $('#usertable').DataTable({
                    "order": [[0, "desc"]],
                    "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                    processing: true,
                    serverSide: false,
                    ajax: {
                        url: "{{ route('users.deletesearchdealer') }}",
                        method: 'POST',
                        data: function (d) {
                            // d.email = $('.searchEmail').val(),
                            d.user_id = $('#filter_user').val()
                            d.search = $('input[type="search"]').val()
                            //console.
                        }
                    },
                    dom: 'l<"toolbar">frtip',
                    initComplete: function (settings) {

                        $("div.toolbar")
                            .html('<span style="margin-left: 20px;"><input type="checkbox" checked id="delete_status" /> Only Deleted Users</span>');
                    },
                    columns: [
                        {data: 'action', name: 'action', orderable: false, searchable: false},
                        //    {data: 'id', name: 'id', width: '3%'},
                        {data: "name", name: "name",className:"child_name"},
                        {data: 'email', name: 'email',className:"child_email"},
                        //   {data: 'phone', name: 'phone'},
                        //   {data: 'state', name: 'state'},
                        //   {data: 'country', name: 'country'},

                    ],
                });

            }

            $('#usertable').on('click', '.btn-enable[data-remote]', function (e) {
                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                if (confirm("Are you sure?")) {
                    var id = $(this).data('remote');
                    // confirm then
                    $.ajax({
                        url: "{{ route('users.enableuser') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: {method: '_DELETE', submit: true, id: id}
                    }).always(function (data) {

                        alert('User Enabled');
                        fill_datatable($('#filter_user').val());
                    });
                }
            });

            function IsEmail(email) {
                var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                if(!regex.test(email)) {
                    return false;
                }else{
                    return true;
                }
            }

        </script>
    @endpush

    <!-- Attachment Modal -->
    <div class="modal fade" id="add-new-child" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
         aria-hidden="true">
        <form name="add_new_parentchild" id="add_new_parentchild">
            <div class="modal-dialog modal-lg" role="document">

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="edit-modal-label">Add New Child User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body" id="attachment-body-content">

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">
                                <span id="new_error" style="color: red;"></span>
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Name</label>
                                    <input type="text" name="modal_name_new" class="form-control"
                                           id="modal_name_new" required>
                                </div>
                                <!-- /desc -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Email</label>
                                    <input type="email" name="modal_email_new" class="form-control"
                                           id="modal_email_new" required>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Password</label>
                                    <div class="form-label-group input-group">
                                        <input placeholder="Password" class="form-control password t1" id="modal_password" required
                                               name="modal_password" type="password" pattern="^(?=.*?[A-Z])(?=(.*[a-z]){1,})(?=(.*[\d]){1,})(?=(.*[\W]){1,})(?!.*\s).{8,}$">
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i id="eye" class="far fa-eye-slash"></i>
                                            </span>
                                        </div>
                                        <ul id="d1" class="list-group" style="margin-top: 35px">
                                            <li class="list-group-item list-group-item-success">Password Conditions</li>
                                            <li class="list-group-item" id=d12>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 uppercase
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d13>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 lowercase
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d14>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 special
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d15>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 numeric
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d16>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 8 Characters
                                                (min)
                                            </li>
                                            <li class="list-group-item" id=d17>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> Spaces are not
                                                allowed
                                            </li>
                                        </ul>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn green-btn" id="add-submit">Submit
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                    </div>


                </div>


            </div>
        </form>
    </div>
    <!-- /Attachment Modal -->


    <!-- Attachment Modal -->
    <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Edit Sub Account</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method='post' action='' enctype="multipart/form-data" id="modelformoptions">
                    <div class="modal-body" id="attachment-body-content">

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">

                                <!-- desc -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Name</label>
                                    <input type="text" name="modal-input-name" class="form-control"
                                           id="modal-input-name" required>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-email">Email</label>
                                    <input type="text" name="modal-input-email" class="form-control"
                                           id="modal-input-email" disabled>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label" for="password">Password</label>
                                    <div class="form-label-group input-group">
                                        <input placeholder="Password" class="form-control password t2" id="modal-input-passsword"
                                               name="modal-input-password" type="password" pattern="^(?=.*?[A-Z])(?=(.*[a-z]){1,})(?=(.*[\d]){1,})(?=(.*[\W]){1,})(?!.*\s).{8,}$">
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i id="eyes" class="far fa-eye-slash"></i>
                                            </span>
                                        </div>
                                        <ul id="d2" class="list-group" style="margin-top: 35px">
                                            <li class="list-group-item list-group-item-success">Password Conditions</li>
                                            <li class="list-group-item" id=d18>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 uppercase
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d19>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 lowercase
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d20>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 special
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d21>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 numeric
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d22>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 8 Characters
                                                (min)
                                            </li>
                                            <li class="list-group-item" id=d23>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> Spaces are not
                                                allowed
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="modal-input-spec-id" class="form-control" id="modal-input-spec-id"
                               required>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn green-btn" id="edit-submit-user" data-dismiss="modal">Update
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Attachment Modal -->
@endsection
