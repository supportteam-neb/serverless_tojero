@extends('layouts.app')
@section('title', ($orgsettings->dealers ?? 'Dealer').' Dashboard')
@section('content')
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
                <div class="card-header" style="background: #232f3e !important;">{{ $orgsettings->dealers ?? 'Dealer' }} Dashboard
                    <span class="float-right">
                      <a class="btn green-btn btn-primary" href="{{ route('users.child') }}">{{ $orgsettings->dealers ?? 'Dealer' }} Sub Accounts
                      </a>  <a class="btn green-btn btn-primary" href="{{ route('users.create') }}?page=dealer_create">New {{ $orgsettings->dealers ?? 'Dealer' }}</a>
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
                        <div class="col-md-2" style="display: inline;">
                            <div class="form-group">
                                <label for="name"><strong>Brand</strong></label>
                                <select name="filter_mfg" id="filter_mfg" class="form-control"
                                        multiple="multiple" required>
                                    <!--                                            <option value="">Select Brands</option>-->
                                    @foreach ($boats as $key => $boat)
                                        <option value="{{$boat->name}}">
                                            {{$boat->name}}
                                        </option>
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
                    <div id="alert_box2" class="alert alert-danger alert-dismissible fade show" role="alert" style="display: none"></div>
                    <div id="alert_box" class="alert alert-success alert-dismissible fade show" role="alert" style="display: none"></div>
                    <table class="table" id="usertable">
                        <thead class="thead-dark">
                        <tr>
                            <th></th>
                            <th>Action</th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>State</th>
                            <th>Country</th>
                            <th>Boat</th>
                            <th>Libraries</th>
                            <th>Parts</th>
                            <th>News</th>
                            <th>Warranty</th>
                            <th>Roles</th>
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
                position: sticky !important;
                top: 0px;
                z-index: 99;
                background-color: white;
                box-shadow: 0px 5px 5px 0px rgba(82, 63, 105, 0.08);
            }

            /*For color change*/
            .table .thead-dark th {
                background-color: #232f3e !important;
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script type="text/javascript">
        $('#filter_country').select2();
        $('#filter_role').select2();
       // $('#filter_mfg').select2();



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
                        url: "{{route('User.filtersearch')}}",
                        type: "POST",
                        data: function (d) {
                            d.country = country, d.role = role
                        },
                    },
                    "order": [[0, "desc"]],
                    "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                    columns: [
                        {
                            "className": 'details-control',
                            "orderable": false,
                            "searchable": false,
                            "data": "parentchild",
                            "defaultContent": ''
                        },
                        {data: 'action', name: 'action', orderable: false, searchable: false},
                        {data: 'id', name: 'id', width: '3%'},
                        {data: "name", name: "name"},
                        {data: 'email', name: 'email'},
                        {data: 'phone', name: 'phone'},
                        {data: 'state', name: 'state'},
                        {data: 'country', name: 'country'},
                        {
                            data: 'boats', className: 'boats', render: function (data) {
                                let str = data.split(',');
                                let names = '';

                                // for (let i = 0; i < str.length; i++) {
                                //     let boats = str[i].split(' ');
                                //     names += '<label class="badge badge-dark">' + boats[0] + '</label> ';
                                // }
                                for (let i = 0; i < str.length; i++) {
                                    let library = str[i].split(' ');
                                    if (library == 'T') {
                                        names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'S') {
                                        names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'M') {
                                        names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'A') {
                                        names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'B') {
                                        names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + library[0] + '</label> ';
                                    }
                                }
                                return names;
                            }
                        },
                        {
                            data: 'libraries', className: 'libraries', render: function (data) {
                                let str = data.split(',');
                                let names = '';
                                for (let i = 0; i < str.length; i++) {
                                    let library = str[i].split(' ');
                                    if (library == 'I') {
                                        names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'T') {
                                        names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'S') {
                                        names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'M') {
                                        names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'A') {
                                        names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'B') {
                                        names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'O') {
                                        names += '<label title="Boatmate" class="badge badge-dark" style="background-color: #0e3054 !important;">B</label> ';
                                    }
                                    if (library == 'P') {
                                        names += '<label title="PCM" class="badge badge-dark" style="background-color: #e41933 !important;">' + library[0] + '</label> ';
                                    }
                                }
                                return names;
                            }
                        },
                        {
                            data: 'parts', className: 'parts', render: function (data) {
                                // if (data != "") {
                                //     let str = data.split(',');
                                //     let names = '';
                                //
                                //     for (let i = 0; i < str.length; i++) {
                                //         names += '<label class="badge badge-dark">' + str[i] + '</label> ';
                                //     }
                                //     return names;
                                // }
                                let str = data.split(',');
                                let names = '';
                                for (let i = 0; i < str.length; i++) {
                                    let parts = str[i].split(' ');
                                    if (parts == 'T') {
                                        names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + parts[0] + '</label> ';
                                    }
                                    if (parts == 'S') {
                                        names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + parts[0] + '</label> ';
                                    }
                                    if (parts == 'M') {
                                        names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + parts[0] + '</label> ';
                                    }
                                    if (parts == 'A') {
                                        names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + parts[0] + '</label> ';
                                    }
                                    if (parts == 'B') {
                                        names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + parts[0] + '</label> ';
                                    }
                                    if (parts == 'I') {
                                        names += '<label title="Indmar" class="badge badge-dark" style="background-color: #db0019 !important;">' + parts[0] + '</label> ';
                                    }
                                }
                                return names;

                            }
                        },
                        {
                            data: 'news', className: 'news', render: function (data) {
                                if (data != "") {
                                    let str = data.split(',');
                                    //let arr = str.splice(-1);
                                    let names = '';

                                    for (let i = 0; i < str.length; i++) {
                                        let news = str[i].split(' ');
                                        if (news == 'I') {
                                            names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + news[0] + '</label> ';
                                        }
                                        if (news == 'T') {
                                            names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + news[0] + '</label> ';
                                        }
                                        if (news == 'S') {
                                            names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + news[0] + '</label> ';
                                        }
                                        if (news == 'M') {
                                            names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + news[0] + '</label> ';
                                        }
                                        if (news == 'A') {
                                            names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + news[0] + '</label> ';
                                        }
                                        if (news == 'B') {
                                            names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + news[0] + '</label> ';
                                        }
                                    }
                                    return names;
                                }
                            },
                        },
                        {
                            data: 'warranty', className: 'warranty', render: function (data) {
                                let str = data.split(',');
                                let names = '';
                                for (let i = 0; i < str.length; i++) {
                                    let library = str[i].split(' ');
                                    if (library == 'T') {
                                        names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'S') {
                                        names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'M') {
                                        names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'A') {
                                        names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + library[0] + '</label> ';
                                    }
                                    if (library == 'B') {
                                        names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + library[0] + '</label> ';
                                    }
                                }
                                return names;
                            }
                        },
                        {
                            data: 'roles', className: 'roles', render: function (data) {
                                let names = '<label class="badge badge-dark">' + data.map(x => x.name) + '</label>';
                                return names;
                            }
                        },
                        {data: 'boatsearch', name: 'boatsearch',visible:false},
                    ]
                });
            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var table = $('#usertable').DataTable({
                "order": [[2, "desc"]],
                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                processing: true,
                serverSide: false,
                autoWidth: false,
                scrollX: true,
                scrollCollapse: true,
                scroller: true,
                ajax: {
                    url: "{{ route('user.search') }}",
                    method: 'POST',
                    data: function (d) {
                        // d.email = $('.searchEmail').val(),
                        d.search = $('input[type="search"]').val()
                        //console.
                    }
                },
                dom: 'l<"toolbar">frtip',
                initComplete: function (settings) {

                    $("div.toolbar")
                        .html('<span style="margin-left: 20px;"><input type="checkbox" id="delete_status" /> Only Deleted Users</span>');
                },
                columns: [
                    {
                        "className": 'details-control',
                        "orderable": false,
                        "searchable": false,
                        "data": "parentchild",
                        "defaultContent": ''
                    },
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                    {data: 'id', name: 'id', width: '3%'},
                    {data: "name", name: "name"},
                    {data: 'email', name: 'email'},
                    {data: 'phone', name: 'phone'},
                    {data: 'state', name: 'state'},
                    {data: 'country', name: 'country'},
                    {
                        data: 'boats', className: 'boats', render: function (data) {
                            let str = data.split(',');
                            let names = '';

                            for (let i = 0; i < str.length; i++) {
                                let boats = str[i].split(' ');
                                if (boats == 'T') {
                                    names += '<label title="Tige" class="badge badge-dark T" style="background-color: #ea4e05 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'S') {
                                    names += '<label title="Supra" class="badge badge-dark S" style="background-color: #03262f !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'M') {
                                    names += '<label title="Moomba" class="badge badge-dark M" style="background-color: #61a229 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'A') {
                                    names += '<label title="ATX" class="badge badge-dark A" style="background-color: #009fd0 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'B') {
                                    names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + boats[0] + '</label> ';
                                }
                                //return names.join("<br/>");
                            }
                            return names;
                        }
                    },
                    {
                        data: 'libraries', className: 'libraries', render: function (data) {
                            let str = data.split(',');
                            let names = '';
                            for (let i = 0; i < str.length; i++) {
                                let library = str[i].split(' ');
                                if (library == 'I') {
                                    names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + library[0] + '</label> ';
                                }
                                if (library == 'T') {
                                    names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + library[0] + '</label> ';
                                }
                                if (library == 'S') {
                                    names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + library[0] + '</label> ';
                                }
                                if (library == 'M') {
                                    names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + library[0] + '</label> ';
                                }
                                if (library == 'A') {
                                    names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + library[0] + '</label> ';
                                }
                                if (library == 'B') {
                                    names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + library[0] + '</label> ';
                                }
                                if (library == 'O') {
                                    names += '<label title="Boatmate" class="badge badge-dark" style="background-color: #0e3054 !important;">B</label> ';
                                }
                                if (library == 'P') {
                                    names += '<label title="PCM" class="badge badge-dark" style="background-color: #e41933 !important;">' + library[0] + '</label> ';
                                }

                            }
                            return names;
                        }
                    },
                    {
                        data: 'parts', className: 'parts', render: function (data) {
                            let str = data.split(',');
                            let names = '';
                            for (let i = 0; i < str.length; i++) {
                                let parts = str[i].split(' ');
                                if (parts == 'T') {
                                    names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + parts[0] + '</label> ';
                                }
                                if (parts == 'S') {
                                    names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + parts[0] + '</label> ';
                                }
                                if (parts == 'M') {
                                    names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + parts[0] + '</label> ';
                                }
                                if (parts == 'A') {
                                    names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + parts[0] + '</label> ';
                                }
                                if (parts == 'B') {
                                    names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + parts[0] + '</label> ';
                                }
                                if (parts == 'I') {
                                    names += '<label title="Indmar" class="badge badge-dark" style="background-color: #db0019 !important;">' + parts[0] + '</label> ';
                                }
                            }
                            return names;
                        }
                    },
                    {
                        data: 'news', className: 'news', render: function (data) {

                            if (data) {
                                let str = data.split(',');
                                //let arr = str.splice(-1);
                                let names = '';

                                for (let i = 0; i < str.length; i++) {
                                    let news = str[i].split(' ');
                                    if (news == 'I') {
                                        names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + news[0] + '</label> ';
                                    }
                                    if (news == 'T') {
                                        names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + news[0] + '</label> ';
                                    }
                                    if (news == 'S') {
                                        names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + news[0] + '</label> ';
                                    }
                                    if (news == 'M') {
                                        names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + news[0] + '</label> ';
                                    }
                                    if (news == 'A') {
                                        names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + news[0] + '</label> ';
                                    }
                                    if (news == 'B') {
                                        names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + news[0] + '</label> ';
                                    }
                                }
                                return names;
                            }
                            else {
                                return '';
                            }
                        },
                    },
                    {
                        data: 'warranty', className: 'warranty', render: function (data) {
                            let str = data.split(',');
                            let names = '';
                            for (let i = 0; i < str.length; i++) {
                                let boats = str[i].split(' ');
                                if (boats == 'T') {
                                    names += '<label title="Tige" class="badge badge-dark T" style="background-color: #ea4e05 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'S') {
                                    names += '<label title="Supra" class="badge badge-dark S" style="background-color: #03262f !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'M') {
                                    names += '<label title="Moomba" class="badge badge-dark M" style="background-color: #61a229 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'A') {
                                    names += '<label title="ATX" class="badge badge-dark A" style="background-color: #009fd0 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'B') {
                                    names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + boats[0] + '</label> ';
                                }
                                //return names.join("<br/>");
                            }
                            return names;
                        }
                    },
                    {
                        data: 'roles', className: 'roles', render: function (data) {
                            // data is your array of roles, do what you like with it
                            let names = '<label class="badge badge-dark">' + data.map(x => x.name) + '</label>';
                            //return names.join("<br/>");
                            return names;

                        }
                    },
                    {data: 'boatsearch', name: 'boatsearch',visible:false},

                ]
            });



            $('#filter_mfg').select2({
                multiple: true,
                closeOnSelect: true,
                placeholder: "Select Brands"
            }).on('change', function (e) {

                var data = $.map($(this).select2('data'), function (value, key) {
                    //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;

                    if (value.text !== '') {
                        return $.fn.dataTable.util.escapeRegex(value.text.trim());
                        //return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                console.log(val);
                table.column(13).search( val ? val : '', true, false ).draw();
                //table.column(13).search(val ? '^' + val + '$' : '', true, false).draw();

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

            $('#usertable').on('click', '.btn-banned[data-remote]', function (e) {
                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var id = $(this).data('remote');
                if (confirm("Are you sure you want to Remove Banned User ID: " + id + '?')) {
                    // confirm then
                    $.ajax({
                        url: "{{ route('users.banned') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: {method: '_DELETE', submit: true, id: id}
                    }).always(function (data) {

                        alert('User Un Banned successfully.');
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

                        if(data == 1) {
                            $('#alert_box2').show().text('Max {{ $orgsettings->dealers ?? 'Dealer' }} Count Exceeded.').delay(5000).fadeOut();
                        }else {
                            $('#alert_box').show().text('User ID: ' + id + ' Restored Successfully').delay(5000).fadeOut();
                            $('#ordertrans' + lead_id).remove();
                        }
                      //  console.log(data);
                     //   alert('User Enabled');
                        //location.reload(true);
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
                    url: "{{ route('users.deletesearchdealer') }}",
                    method: 'POST',
                    data: function (d) {
                        // d.email = $('.searchEmail').val(),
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
                    {
                        "className": 'details-control',
                        "orderable": false,
                        "searchable": false,
                        "data": "parentchild",
                        "defaultContent": ''
                    },
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                    {data: 'id', name: 'id', width: '3%'},
                    {data: "name", name: "name"},
                    {data: 'email', name: 'email'},
                    {data: 'phone', name: 'phone'},
                    {data: 'state', name: 'state'},
                    {data: 'country', name: 'country'},
                    {
                        data: 'boats', className: 'boats', render: function (data) {
                            let str = data.split(',');
                            let names = '';

                            for (let i = 0; i < str.length; i++) {
                                let boats = str[i].split(' ');
                                if (boats == 'B') {
                                    names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'T') {
                                    names += '<label title="Tige" class="badge badge-dark T" style="background-color: #ea4e05 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'S') {
                                    names += '<label title="Supra" class="badge badge-dark S" style="background-color: #03262f !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'M') {
                                    names += '<label title="Moomba" class="badge badge-dark M" style="background-color: #61a229 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'A') {
                                    names += '<label title="ATX" class="badge badge-dark A" style="background-color: #009fd0 !important;">' + boats[0] + '</label> ';
                                }
                                //return names.join("<br/>");
                            }
                            return names;
                        }
                    },
                    {
                        data: 'libraries', className: 'libraries', render: function (data) {
                            let str = data.split(',');
                            //let str = data.split(',');
                            let names = '';
                            for (let i = 0; i < str.length; i++) {
                                let libraries = str[i].split(' ');
                                if (libraries == 'I') {
                                    names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + libraries[0] + '</label> ';
                                }
                                if (libraries == 'T') {
                                    names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + libraries[0] + '</label> ';
                                }
                                if (libraries == 'S') {
                                    names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + libraries[0] + '</label> ';
                                }
                                if (libraries == 'M') {
                                    names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + libraries[0] + '</label> ';
                                }
                                if (libraries == 'A') {
                                    names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + libraries[0] + '</label> ';
                                }
                                if (libraries == 'B') {
                                    names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + libraries[0] + '</label> ';
                                }
                                if (libraries == 'O') {
                                    names += '<label title="Boatmate" class="badge badge-dark" style="background-color: #0e3054 !important;">B</label> ';
                                }
                                if (libraries == 'P') {
                                    names += '<label title="PCM" class="badge badge-dark" style="background-color: #e41933 !important;">' + libraries[0] + '</label> ';
                                }
                            }

                            return names;
                        }

                    },
                    {
                        data: 'parts', className: 'parts', render: function (data) {
                            //if(typeof data != "undefined") {
                            let str = data.split(',');
                            let names = '';
                            for (let i = 0; i < str.length; i++) {
                                let parts = str[i].split(' ');
                                if (parts == 'T') {
                                    names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + parts[0] + '</label> ';
                                }
                                if (parts == 'S') {
                                    names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + parts[0] + '</label> ';
                                }
                                if (parts == 'M') {
                                    names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + parts[0] + '</label> ';
                                }
                                if (parts == 'A') {
                                    names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + parts[0] + '</label> ';
                                }
                                if (parts == 'B') {
                                    names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + parts[0] + '</label> ';
                                }
                                if (parts == 'I') {
                                    names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + parts[0] + '</label> ';
                                }
                            }
                            return names;
                            //}
                        }
                    },
                    {
                        data: 'news', className: 'news', render: function (data) {
                            if (data != "") {
                                let str = data.split(',');
                                let arr = str.splice(-1);
                                let names = '';

                                for (let i = 0; i < str.length; i++) {
                                    let news = str[i].split(' ');
                                    if (news == 'I') {
                                        names += '<label title="Indmar" class="badge badge-dark" style="background-color: #ed1c24 !important;">' + news[0] + '</label> ';
                                    }
                                    if (news == 'T') {
                                        names += '<label title="Tige" class="badge badge-dark" style="background-color: #ea4e05 !important;">' + news[0] + '</label> ';
                                    }
                                    if (news == 'S') {
                                        names += '<label title="Supra" class="badge badge-dark" style="background-color: #03262f !important;">' + news[0] + '</label> ';
                                    }
                                    if (news == 'M') {
                                        names += '<label title="Moomba" class="badge badge-dark" style="background-color: #61a229 !important;">' + news[0] + '</label> ';
                                    }
                                    if (news == 'A') {
                                        names += '<label title="ATX" class="badge badge-dark" style="background-color: #009fd0 !important;">' + news[0] + '</label> ';
                                    }
                                    if (news == 'B') {
                                        names += '<label title="ATX" class="badge badge-dark" style="background-color: #b68825 !important;">' + news[0] + '</label> ';
                                    }
                                }
                                return names;
                            }
                        },
                    },
                    {
                        data: 'warranty', className: 'warranty', render: function (data) {
                            let str = data.split(',');
                            let names = '';
                            for (let i = 0; i < str.length; i++) {
                                let boats = str[i].split(' ');
                                if (boats == 'T') {
                                    names += '<label title="Tige" class="badge badge-dark T" style="background-color: #ea4e05 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'S') {
                                    names += '<label title="Supra" class="badge badge-dark S" style="background-color: #03262f !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'M') {
                                    names += '<label title="Moomba" class="badge badge-dark M" style="background-color: #61a229 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'A') {
                                    names += '<label title="ATX" class="badge badge-dark A" style="background-color: #009fd0 !important;">' + boats[0] + '</label> ';
                                }
                                if (boats == 'B') {
                                    names += '<label title="Barletta" class="badge badge-dark" style="background-color: #b68825 !important;">' + boats[0] + '</label> ';
                                }
                            }
                            return names;
                        }
                    },
                    {
                        data: 'roles', className: 'roles', render: function (data) {
                            // data is your array of roles, do what you like with it
                            let names = '<label class="badge badge-dark">' + data.map(x => x.name) + '</label>';
                            //return names.join("<br/>");
                            return names;

                        }
                    },
                    {data: 'boatsearch', name: 'boatsearch',visible:false},

                ]
            });

        }
    </script>
@endsection
