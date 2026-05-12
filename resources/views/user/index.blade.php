@extends($extend)
@section('title', 'Admin List')
@section($showcontent)
    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('error'))
                <div class="alert alert-danger">
                    <p>{!! \Session::get('error') !!}</p>
                </div>
            @endif
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin List
                    <span class="float-right">
<!--                      <a class="btn green-btn btn-primary" href="{{ route('users.child') }}">Dealer Sub Accounts
                      </a>-->  <a class="btn green-btn btn-primary"
                                  href="{{ route('users.create') }}?page=admin_create">New User</a>
                    </span>
                </div>
                <div class="card-body">

                    <div style="float: right;cursor: pointer;" id="additional">
                        <h6>
                            <span id="filtersCollapseIcon"> Additional Filters
                                <i class="fa fa-minus"></i></span>
                        </h6>
                    </div>
                    <div class="row" id="advance_filter" style="">

                        <div class="col-md-2" style="display: inline;max-width: 12.66667% !important;"></div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name"><strong>Country</strong></label>
                                <select name="filter_country" id="filter_country" class="form-control" required>
                                    <option value="">Select Country</option>
                                    @foreach($filterForCountry as $countries)
                                        <option value="{{ $countries->id }}">{{ $countries->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name"><strong>Roles</strong></label>
                                <select name="filter_role" id="filter_role" class="form-control" required>
                                    <option value="">Select Roles</option>
                                    @foreach($filterForRoles as $roles)
                                        <option value="{{ $roles->id }}">{{ $roles->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2" style="display: inline;height: 96px;line-height: 96px">

                            <div class="form-group">
                                <button type="button" name="filter" id="filter"
                                        class="btn btn-info inside_filter green-btn">
                                    Filter
                                </button>
                                <button type="button" name="reset" id="reset" class="btn btn-default red-btn"
                                        style="background: #a44646 !important; border-color: #a44646 !important;">Reset
                                </button>
                            </div>
                        </div>
                    </div>

                    <table class="bordered dataTable" id="usertable">
                        <thead class="thead-dark">
                        <tr>
                            <!--                            <th width="1%"></th>-->
                            <th width="2%">Action</th>
                            <th width="2%">ID</th>
                            <th width="10%">Name</th>
                            <th width="10%">Email</th>
                            <th width="5%">Phone</th>
                            <th width="5%">State</th>
                            <th width="5%">Country</th>
{{--                            <th width="5%">Boat</th>--}}
{{--                            <th width="5%">Libraries</th>--}}
{{--                            <th width="5%">Parts</th>--}}
{{--                            <th width="5%">News</th>--}}
                            <th width="2%">Roles</th>
                        </tr>
                        </thead>
                        <tbody id="tbody">
                        {{--@foreach ($data as $key => $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if(!empty($user->getRoleNames()))
                                        @foreach($user->getRoleNames() as $val)
                                            <label class="badge badge-dark">{{ $val }}</label>
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-success" href="{{ route('users.show',$user->id) }}">Show</a>
                                    @can('user-edit')
                                        <a class="btn btn-primary" href="{{ route('users.edit',$user->id) }}">Send email</a>
                                    @endcan
                                    <a class="btn btn-secondary" href="{{ route('users.edit',$user->id) }}">Edit</a>
                                    @can('user-delete')
                                        {!! Form::open(['method' => 'DELETE','route' => ['users.destroy', $user->id],'style'=>'display:inline']) !!}
                                        {!! Form::submit('Delete', ['class' => 'btn btn-danger', 'onclick' => 'return confirm("Are you Sure?")']) !!}
                                        {!! Form::close() !!}
                                    @endcan
                                </td>
                            </tr>
                        @endforeach--}}
                        </tbody>
                    </table>
                    {{--{{ $data->render() }}--}}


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
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    @endpush

    @push('scripts')
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/admin-dashboard-index.js') }}"></script>
    @endpush
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript">
        $('#filter_country').select2();
        $('#filter_role').select2();

        function format(d) {
            // `d` is the original data object for the row
            //console.log(d);
            var parent_id = d.id;
            var pid = '';
            $("<div></div>").html(parent_id).find("a").each(function () {
                pid = $(this).text();
            })
            var childtable = '';

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: '/Users/fetchChildUsers',
                type: 'POST',
                async: false,
                data: {
                    parent_id: pid,
                },
                success: function (result) {

                    childtable = result;

                }
            });

            return childtable;
        }

        $(document).ready(function () {
            $('#filtersCollapseIcon').on('click', function () {
                $("i", this).toggleClass("fa-plus");
            });

            $('#additional').on('click', function () {
                $('#advance_filter').toggle();
                $('#lay_column').toggle();
                $('#usertable_filter').toggle();
                $('#usertable_length').toggle();
                $('.toolbar').toggle();

            });

            // Add event listener for opening and closing details
            $('#usertable tbody').on('click', 'td.details-control', function () {
                var tr = $(this).closest('tr');
                var table = $('#usertable').DataTable();
                var row = table.row(tr);

                if (row.child.isShown()) {
                    // This row is already open - close it
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    //  console.log(row.data());
                    table.rows().every(function () {
                        var row = this;
                        if (row.child.isShown()) {
                            row.child.hide();
                            $(this.node()).removeClass('shown');
                            // disable close child rows button
                            //   $(".close-child-rows").addClass("disable-button");
                        }
                    });
                    // Open this row
                    row.child(format(row.data())).show();
                    tr.addClass('shown');
                }
            });

            var tableId = 'usertable', filter_table;

            $('#reset').click(function () {
                location.reload(true);
            });

            $('#filter').on('click', function () {
                let country = $('#filter_country').val();
                let role = $('#filter_role').val();
                if (country != '' || role != '') {
                    fill_datatable(country, role)
                } else {
                    alert('Select One Filter Option');
                }
            });

            function fill_datatable(country = '', role = '') {
                $('#usertable').DataTable().destroy();

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                filter_table = $('#usertable').DataTable({
                    ajax: {
                        url: "{{route('admin.filterSearch')}}",
                        type: "POST",
                        data: function (d) {
                            d.country = country,
                                d.role = role,
                                d.type = 'admin'
                        },
                    },
                    "order": [[0, "desc"]],
                    "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                    processing: true,
                    serverSide: false,
                    autoWidth: false,
                    scrollX: true,
                    scrollCollapse: true,
                    scroller: true,
                    columns: [
                        /* {
                             "className": 'details-control',
                             "orderable": false,
                             "searchable": false,
                             "data": "parentchild",
                             "defaultContent": ''
                         },*/
                        {data: 'action', name: 'action', orderable: false, searchable: false},
                        {data: 'id', name: 'id', width: '3%'},
                        {data: "name", name: "name"},
                        {data: 'email', name: 'email'},
                        {data: 'phone', name: 'phone'},
                        {data: 'state', name: 'state'},
                        {data: 'country', name: 'country'},
                        // {
                        //     data: 'boats', className: 'boats', render: function (data) {
                        //         let str = data.split(',');
                        //         let names = '';
                        //
                        //         // for (let i = 0; i < str.length; i++) {
                        //         //     let boats = str[i].split(' ');
                        //         //     names += '<label class="badge badge-dark">' + boats[0] + '</label> ';
                        //         // }
                        //         for (let i = 0; i < str.length; i++) {
                        //             let library = str[i].split(' ');
                        //             if (library == 'T') {
                        //                 names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + library[0] + '</label> ';
                        //             }
                        //             if (library == 'S') {
                        //                 names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + library[0] + '</label> ';
                        //             }
                        //             if (library == 'M') {
                        //                 names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + library[0] + '</label> ';
                        //             }
                        //             if (library == 'A') {
                        //                 names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + library[0] + '</label> ';
                        //             }
                        //             if (library == 'B') {
                        //                 names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + library[0] + '</label> ';
                        //             }
                        //         }
                        //         return names;
                        //     }
                        // },
                        // {
                        //     data: 'libraries', className: 'libraries', render: function (data) {
                        //         let str = data.split(',');
                        //         let names = '';
                        //         for (let i = 0; i < str.length; i++) {
                        //             let library = str[i].split(' ');
                        //             if (library == 'I') {
                        //                 names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + library[0] + '</label> ';
                        //             }
                        //             if (library == 'T') {
                        //                 names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + library[0] + '</label> ';
                        //             }
                        //             if (library == 'S') {
                        //                 names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + library[0] + '</label> ';
                        //             }
                        //             if (library == 'M') {
                        //                 names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + library[0] + '</label> ';
                        //             }
                        //             if (library == 'A') {
                        //                 names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + library[0] + '</label> ';
                        //             }
                        //         }
                        //         return names;
                        //     }
                        // },
                        // {
                        //     data: 'parts', className: 'parts', render: function (data) {
                        //         // if (data != "") {
                        //         //     let str = data.split(',');
                        //         //     let names = '';
                        //         //
                        //         //     for (let i = 0; i < str.length; i++) {
                        //         //         names += '<label class="badge badge-dark">' + str[i] + '</label> ';
                        //         //     }
                        //         //     return names;
                        //         // }
                        //         let str = data.split(',');
                        //         let names = '';
                        //         for (let i = 0; i < str.length; i++) {
                        //             let parts = str[i].split(' ');
                        //             if (parts == 'T') {
                        //                 names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + parts[0] + '</label> ';
                        //             }
                        //             if (parts == 'S') {
                        //                 names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + parts[0] + '</label> ';
                        //             }
                        //             if (parts == 'M') {
                        //                 names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + parts[0] + '</label> ';
                        //             }
                        //             if (parts == 'A') {
                        //                 names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + parts[0] + '</label> ';
                        //             }
                        //             if (parts == 'B') {
                        //                 names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + parts[0] + '</label> ';
                        //             }
                        //             if (parts == 'I') {
                        //                 names += '<label title="Indmar" class="badge badge-dark" style="background-color: #db0019 !important;">' + parts[0] + '</label> ';
                        //             }
                        //         }
                        //         return names;
                        //
                        //     }
                        // },
                        // {
                        //     data: 'news', className: 'news', render: function (data) {
                        //         if (data != "") {
                        //             let str = data.split(',');
                        //             //let arr = str.splice(-1);
                        //             let names = '';
                        //
                        //             for (let i = 0; i < str.length; i++) {
                        //                 let news = str[i].split(' ');
                        //                 if (news == 'I') {
                        //                     names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + news[0] + '</label> ';
                        //                 }
                        //                 if (news == 'T') {
                        //                     names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + news[0] + '</label> ';
                        //                 }
                        //                 if (news == 'S') {
                        //                     names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + news[0] + '</label> ';
                        //                 }
                        //                 if (news == 'M') {
                        //                     names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + news[0] + '</label> ';
                        //                 }
                        //                 if (news == 'A') {
                        //                     names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + news[0] + '</label> ';
                        //                 }
                        //             }
                        //             return names;
                        //         }
                        //     },
                        // },
                        {
                            data: 'roles', className: 'roles', render: function (data) {
                                let names = '<label class="badge badge-dark">' + data.map(x => x.name) + '</label>';
                                return names;
                            }
                        },
                    ]
                });
            }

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
                autoWidth: false,
                scrollX: true,
                scrollCollapse: true,
                scroller: true,
                ajax: {
                    url: "{{ route('admin.search') }}",
                    method: 'POST',
                    data: function (d) {
                        // d.email = $('.searchEmail').val(),
                        d.search = $('input[type="search"]').val(),
                            d.type = "admin"
                        //console.
                    }
                },
                dom: 'l<"toolbar">frtip',
                initComplete: function (settings) {

                    $("div.toolbar")
                        .html('<span style="margin-left: 20px;"><input type="checkbox" id="delete_status" /> Only Deleted Users</span>');
                },
                columns: [
                    /* {
                         "className": 'details-control',
                         "orderable": false,
                         "searchable": false,
                         "data": "parentchild",
                         "defaultContent": ''
                     },*/
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                    {data: 'id', name: 'id', width: '3%'},
                    {data: "name", name: "name"},
                    {data: 'email', name: 'email'},
                    {data: 'phone', name: 'phone'},
                    {data: 'state', name: 'state'},
                    {data: 'country', name: 'country'},
                    // {
                    //     data: 'boats', className: 'boats', render: function (data) {
                    //         let str = data.split(',');
                    //         let names = '';
                    //
                    //         for (let i = 0; i < str.length; i++) {
                    //             let boats = str[i].split(' ');
                    //             if (boats == 'T') {
                    //                 names += '<label title="Tige" class="badge badge-dark T" style="background-color: #ea4e05 !important;">' + boats[0] + '</label> ';
                    //             }
                    //             if (boats == 'S') {
                    //                 names += '<label title="Supra" class="badge badge-dark S" style="background-color: #03262f !important;">' + boats[0] + '</label> ';
                    //             }
                    //             if (boats == 'M') {
                    //                 names += '<label title="Moomba" class="badge badge-dark M" style="background-color: #61a229 !important;">' + boats[0] + '</label> ';
                    //             }
                    //             if (boats == 'A') {
                    //                 names += '<label title="ATX" class="badge badge-dark A" style="background-color: #009fd0 !important;">' + boats[0] + '</label> ';
                    //             }
                    //             if (boats == 'B') {
                    //                 names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + boats[0] + '</label> ';
                    //             }
                    //             //return names.join("<br/>");
                    //         }
                    //         return names;
                    //     }
                    // },
                    // {
                    //     data: 'libraries', className: 'libraries', render: function (data) {
                    //         let str = data.split(',');
                    //         let names = '';
                    //         for (let i = 0; i < str.length; i++) {
                    //             let library = str[i].split(' ');
                    //             if (library == 'I') {
                    //                 names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + library[0] + '</label> ';
                    //             }
                    //             if (library == 'T') {
                    //                 names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + library[0] + '</label> ';
                    //             }
                    //             if (library == 'S') {
                    //                 names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + library[0] + '</label> ';
                    //             }
                    //             if (library == 'M') {
                    //                 names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + library[0] + '</label> ';
                    //             }
                    //             if (library == 'A') {
                    //                 names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + library[0] + '</label> ';
                    //             }
                    //         }
                    //         return names;
                    //     }
                    // },
                    // {
                    //     data: 'parts', className: 'parts', render: function (data) {
                    //         let str = data.split(',');
                    //         let names = '';
                    //         for (let i = 0; i < str.length; i++) {
                    //             let parts = str[i].split(' ');
                    //             if (parts == 'T') {
                    //                 names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + parts[0] + '</label> ';
                    //             }
                    //             if (parts == 'S') {
                    //                 names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + parts[0] + '</label> ';
                    //             }
                    //             if (parts == 'M') {
                    //                 names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + parts[0] + '</label> ';
                    //             }
                    //             if (parts == 'A') {
                    //                 names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + parts[0] + '</label> ';
                    //             }
                    //             if (parts == 'B') {
                    //                 names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + parts[0] + '</label> ';
                    //             }
                    //             if (parts == 'I') {
                    //                 names += '<label title="Indmar" class="badge badge-dark" style="background-color: #db0019 !important;">' + parts[0] + '</label> ';
                    //             }
                    //         }
                    //         return names;
                    //     }
                    // },
                    // {
                    //     data: 'news', className: 'news', render: function (data) {
                    //         if (data != "") {
                    //             let str = data.split(',');
                    //             //let arr = str.splice(-1);
                    //             let names = '';
                    //
                    //             for (let i = 0; i < str.length; i++) {
                    //                 let news = str[i].split(' ');
                    //                 if (news == 'I') {
                    //                     names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + news[0] + '</label> ';
                    //                 }
                    //                 if (news == 'T') {
                    //                     names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + news[0] + '</label> ';
                    //                 }
                    //                 if (news == 'S') {
                    //                     names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + news[0] + '</label> ';
                    //                 }
                    //                 if (news == 'M') {
                    //                     names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + news[0] + '</label> ';
                    //                 }
                    //                 if (news == 'A') {
                    //                     names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + news[0] + '</label> ';
                    //                 }
                    //             }
                    //             return names;
                    //         }
                    //     },
                    // },
                    {
                        data: 'roles', className: 'roles', render: function (data) {
                            // data is your array of roles, do what you like with it
                            let names = '<label class="badge badge-dark">' + data.map(x => x.name) + '</label>';
                            //return names.join("<br/>");
                            return names;

                        }
                    },

                ]
            });

            $('#editable_filter input').unbind();
            $('#editable_filter input').bind('keyup', function (e) {
                if (e.keyCode == 13) {
                    table.search(this.value).draw();
                }
            });

            $('#usertable').on('click', '.btn-delete[data-remote]', function (e) {
                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var id = $(this).data('remote');
                if (confirm("Are you sure you want to Delete User ID: " + id + '?')) {
                    // confirm then
                    $.ajax({
                        url: "{{ route('users.delete') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: {method: '_DELETE', submit: true, id: id}
                    }).always(function (data) {

                        alert('User Deleted successfully.');
                        location.reload(true);
                    });
                }
            });

            $('#usertable').on('click', '.btn-enable[data-remote]', function (e) {
                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var id = $(this).data('remote');
                if (confirm("Are you sure you want to Enable User ID: " + id + '?')) {
                    // confirm then
                    $.ajax({
                        url: "{{ route('users.enableuser') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: {method: '_DELETE', submit: true, id: id}
                    }).always(function (data) {

                        alert('User Enabled');
                        location.reload(true);
                    });
                }
            });

            $('#usertable').on('click', '.btn-banned[data-remote]', function (e) {
                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var id = $(this).data('remote');
                if (confirm("Are you sure you want to Unblock User ID: " + id + '?')) {
                    // confirm then
                    $.ajax({
                        url: "{{ route('users.banned') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: {method: '_DELETE', submit: true, id: id}
                    }).always(function (data) {

                        alert('User Unlocked Successfully.');
                        location.reload(true);
                    });
                }
            });


            $("#usertable_filter").css('display', 'show');
            $(".toolbar").css('display', 'show');
            $("#usertable_length").css('display', 'show');

        });

        $(document).on('click', "#delete_status", function () {

            if (!$(this).is(":checked")) {
                location.reload();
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
                autoWidth: false,
                scrollX: true,
                scrollCollapse: true,
                scroller: true,
                ajax: {
                    url: "{{ route('users.deletesearch') }}",
                    method: 'POST',
                    data: function (d) {
                        // d.email = $('.searchEmail').val(),
                        d.search = $('input[type="search"]').val(),
                            d.type = 'admin'
                        //console.
                    }
                },
                dom: 'l<"toolbar">frtip',
                initComplete: function (settings) {

                    $("div.toolbar")
                        .html('<span style="margin-left: 20px;"><input type="checkbox" checked id="delete_status" /> Only Deleted Users</span>');
                },
                columns: [
                    // {
                    //     "className": 'details-control',
                    //     "orderable": false,
                    //     "searchable": false,
                    //     "data": "parentchild",
                    //     "defaultContent": ''
                    // },

                    {data: 'action', name: 'action', orderable: false, searchable: false},
                    {data: 'id', name: 'id', width: '3%'},
                    {data: "name", name: "name"},
                    {data: 'email', name: 'email'},
                    {data: 'phone', name: 'phone'},
                    {data: 'state', name: 'state'},
                    {data: 'country', name: 'country'},
                    {
                        data: 'roles', className: 'roles', render: function (data) {
                            // data is your array of roles, do what you like with it
                            let names = '<label class="badge badge-dark">' + data.map(x => x.name) + '</label>';
                            //return names.join("<br/>");
                            return names;

                        }
                    },

                ]
            });

        }
    </script>
@endsection
