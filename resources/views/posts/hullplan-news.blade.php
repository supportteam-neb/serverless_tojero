@extends('layouts.app')
@section('title', 'Help')
@section('content')
    @php
        $userTz = auth()->user()->timezone ?? config('app.timezone');
    @endphp
    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Help</div>
                <div class="card-body">
                    <table class="table table-editable" id="editable">
                        <thead class="thead-dark">
                        <tr>
                            <th>Title</th>
                            <th>Published At</th>
                            <th>Message</th>
                        </tr>
                        </thead>
                        <tbody id="tbody">
                        @foreach($hullplan as $value)
                            <tr>
                                <td width="20%"><a href="{{ url('/posts/hullplan/'. $value->id) }}">{{ $value->title }}</a></td>
                                <td width="10%">{{ \Carbon\Carbon::parse($value->created_at,'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ $value->created_at }}--}}</td>
                                <td width="70%"><?php echo html_entity_decode($value->body); ?></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @push('style')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <style>
            mark {
                padding: 0;
                background: #f1c40f;
            }
            .table-editable .col-md-5.text-center.text-dark {
                max-width: 100%;
            }
            @media only screen and (max-width: 450px) {
                #editable #news-main .col-md-5.text-center.text-dark {
                    width: 100% !important;
                    max-width: 100% !important;
                    flex: 0 0 100% !important;
                }
            }
            /* top-left border-radius */
            table tr:first-child th:first-child {
                border-top-left-radius: 8px;
            }

            /* top-right border-radius */
            table tr:first-child th:last-child {
                border-top-right-radius: 8px;
            }

            /* bottom-left border-radius */
            table tr:last-child td:first-child {
                border-bottom-left-radius: 6px;
            }

            /* bottom-right border-radius */
            table tr:last-child td:last-child {
                border-bottom-right-radius: 6px;
            }
            .dataTables_wrapper.no-footer .dataTables_scrollBody {
                border-bottom: 1px solid #111;
                border-radius: 8px 8px 8px 8px;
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
            table.dataTable.no-footer {
                border-bottom: 0 ;
            }
            #editable_filter [type="search"] {
                outline-offset: -2px;
                -webkit-appearance: none;
                border: 2px solid #1a4d80 !important;
                box-shadow: 3px 3px 5px #ccc;
                border-radius: 5px;
            }
            #editable_filter label {
                color: #1a4d80;
            }
            #editable_filter:focus-visible {
                outline: none !important;
            }
            #editable_filter input:focus-visible {
                outline: none !important;
            }
        </style>
    @endpush
    @push('scripts')
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
        <script src="https://cdn.jsdelivr.net/mark.js/8.6.0/jquery.mark.min.js"></script>
        <script src="https://cdn.jsdelivr.net/datatables.mark.js/2.0.0/datatables.mark.min.js"></script>


        <script>
            $(document).ready(function () {
                $('#editable').DataTable({
                    order: [[0, "desc"]],
                    lengthMenu: [[50, 100, -1], [50, 100, "View All"]],
                    lengthChange: false,
                    mark: true,
                    ordering: false,
                   //  destroy: true,
                   //  autoWidth: false,
                   //  deferRender: true,
                   //  scrollX: true,
                   //  scrollCollapse: true,
                   //  scroller: true,
                   //  bSearchable: false,
                   //  bSortable: false,
                });
                // table.on( 'draw', function () {
                //     var body = $( table.table().body() );
                //
                //     body.unhighlight();
                //     body.highlight( table.search() );
                // } );
                {{--$.ajaxSetup({--}}
                {{--    headers: {--}}
                {{--        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
                {{--    }--}}

                {{--});--}}
                {{--var response = '';--}}
                {{--$.ajax({--}}
                {{--    type: "POST",--}}
                {{--    url: "{{ route('viewAllPosts') }}",--}}
                {{--    async: false,--}}
                {{--    success: function (text) {--}}
                {{--        response = text.data;--}}
                {{--    }--}}
                {{--});--}}
                {{--var columnDefs = [--}}
                {{--    {--}}
                {{--        title: "Title",--}}
                {{--        width: "20%",--}}
                {{--        data: null,--}}
                {{--        targets: 0,--}}
                {{--        render: function (data) {--}}
                {{--            return (data['title']);--}}
                {{--        }--}}
                {{--    },--}}
                {{--    {--}}
                {{--        title: "Publish At",--}}
                {{--        width: "10%",--}}
                {{--        data: null,--}}
                {{--        targets: 1,--}}
                {{--        render: function (data) {--}}
                {{--            return (data['created_at']);--}}
                {{--        }--}}
                {{--    },--}}
                {{--    {--}}
                {{--        title: "Body",--}}
                {{--        width: "80%",--}}
                {{--        data: null,--}}
                {{--        targets: 2,--}}
                {{--        render: function (data, type, row, meta) {--}}
                {{--            return (data['body']);--}}
                {{--            //return data.body.replace(/^(\d+).(\d+)(.*\n*)*/g);--}}
                {{--        }--}}
                {{--    },--}}
                {{--];--}}
                {{--$('#editable').DataTable({--}}
                {{--    "order": [[0, "desc"]],--}}
                {{--    "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],--}}
                {{--    destroy: true,--}}
                {{--    autoWidth: false,--}}
                {{--    columnDefs: columnDefs,--}}
                {{--    deferRender: true,--}}
                {{--    scrollX: true,--}}
                {{--    scrollCollapse: true,--}}
                {{--    scroller: true,--}}
                {{--    data: response,--}}
                {{--    bSearchable:false,--}}
                {{--    bSortable:false,--}}
                {{--});--}}
            });
        </script>
    @endpush
@endsection
