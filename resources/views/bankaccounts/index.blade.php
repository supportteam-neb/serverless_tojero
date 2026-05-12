@extends('layouts.app')
@section('title', 'Admin Account List')
@section('content')
    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Account List
                    <span class="float-right">
<!--                      <a class="btn green-btn btn-primary" href="{{ route('users.child') }}">Dealer Sub Accounts
                      </a>-->  <a class="btn green-btn"
                                  href="{{ route('accounts.create') }}">New Account</a>
                    </span>
                </div>
                <div class="card-body">


                    <table class="bordered dataTable" id="banktable">
                        <thead class="thead-dark">
                        <tr>
                            <th>Action</th>
                            <th>ID</th>
                            <th>Currency</th>
                            <th>Account Alias</th>
                            <th>Account Name</th>
                            <th>Bank Name</th>
                            <th>Account Number</th>
                            <th>Beneficiary Address</th>
                            <th>Bank Address</th>
                            <th>BSB</th>
                            <th>SWIFT Code</th>
                            <th>Bank ABA or Routing</th>
                            {{--<th>Account Name AUD</th>
--}}


                            {{--<th>Beneficiary Address</th>--}}


                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('style')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <style type="text/css">
            .dataTables_scrollHead {
                /*position: sticky !important;*/
                /*top: 0px;*/
                /*z-index: 99;*/
                /*background-color: white;*/
                /*box-shadow: 0px 5px 5px 0px rgba(82, 63, 105, 0.08);*/
            }

            /*For color change*/
            .table .thead-dark th {
                background-color: #232f3e !important;
            }
        </style>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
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
                border-bottom: 1px solid #676a6c;
                border-radius: 0 0 8px 8px;
            }

            .dataTables_scrollBody {
                border-left: solid 1px #676a6c;
                border-right: solid 1px #676a6c;
                border-bottom: solid 1px #676a6c;
                /*border-radius: 8px 8px 0 0;*/
            }

            table.dataTable thead th:last-child {
                border-right: none !important;
            }

            .table.table-hover td {
                border-top-width: 0;
                border-left-width: 0;
                border-right: 1px solid #dee2e6;
                border-bottom: 1px solid #dee2e6;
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

            /*For color change*/
            table.dataTable thead th, table.dataTable thead td {
                background: #232f3e !important;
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
    @endpush

    @push('scripts')
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
    @endpush
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>

        $(document).ready(function () {


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

           $('#banktable').DataTable({
                "order": [[1, "desc"]],
                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                processing: true,
                serverSide: false,
                autoWidth: false,
                scrollX: true,
                scrollCollapse: true,
                scroller: true,
                ajax: {
                    url: "{{ route('account.search') }}",
                    method: 'POST',
                    data: function (d) {
                        d.search = $('input[type="search"]').val();

                    },
                },
                    columns: [
                        {data: 'action', name: 'action', orderable: false, searchable: false},
                        {data: 'id', name: 'id'},
                        {data: 'currency', name: 'currency'},
                        {data: 'account_name', name: 'account_name'},
                        {data: 'account_name_same', name: 'account_name_same'},
                        {data: 'bank_name', name: 'bank_name'},
                        {data: "account_number", name: "account_number"},
                        {data: 'beneficiary_same', name: 'beneficiary_same'},
                        /* {data: 'bank', name: 'bank'},*/
                        {data: 'bank_address', name: 'bank_address'},
                        {data: 'bsb', name: 'bsb'},
                        {data: 'swift_code', name: 'swift_code'},
                        {data: 'bank_aba_routing', name: 'bank_aba_routing'},
                        /* {data: 'account', name: 'account'},*/



                       /* {data: 'account_name_aud', name: 'account_name_aud'},*/
                        /*{data: 'bank_aud', name: 'bank_aud'},*/

                        /*   {data: 'account_aud', name: 'account_aud'},*/
                        /*{data: 'beneficiary_aud', name: 'beneficiary_aud'},*/
                    ],

            });


            $('#banktable').on('click', '.btn-delete[data-remote]', function (e) {
                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var id = $(this).data('remote');
                if (confirm("Are you sure you want to Delete Account ID: " + id + '?')) {
                    // confirm then
                    $.ajax({
                        url: "{{ route('accounts.delete') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: {method: '_DELETE', submit: true, id: id}
                    }).always(function (data) {

                        alert('Account Deleted successfully.');
                        location.reload(true);
                    });
                }
            });

        });
    </script>
@endsection
