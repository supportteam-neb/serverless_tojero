@extends('layouts.app')
@section('title', 'Briefs')
@section('content')
    @php
        $userTz = auth()->user()->timezone ?? config('app.timezone');
    @endphp
    <div class="container inner-main">
        <div class="">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">All Briefs
                    <span class="float-right">
                        <a class="btn btn-primary green-btn" href="javascript:;" id="delete_all">Mark All Read</a>
                    </span>
                </div>
                <div class="card-body" align="center">
                    <?php
                    //dump($read);
                    ?>

                    {{--                    <h3 class="m-b-50 heading-line">Notifications <i class="fa fa-bell text-muted"></i></h3>--}}
                    <div class="notification-ui_dd-content" style="width: 60%;text-align: left;">
                        @if(!empty($read))
                            <h5><b>Briefs for you </b></h5>
                            @foreach($read as $msg)
                                    <?php
                                    $var = strtok($msg[ 'type' ], '-')
                                    ?>
                                @switch($var)
                                    @case('boat')
                                        <div class="notification-list border-left-primary content_unreadprev">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                    <a href="{{ url('admindashboard/'.$msg['order_id'].'/edit') }}"
                                                       target="_blank">
                                                            <?php
                                                            $initialCapital = str_replace('-', ' ',
                                                                strtolower($msg[ 'type' ]));
                                                            echo '<b>' . ucwords(strtolower($initialCapital)) . '</b>';
                                                            ?>
                                                    </a>
                                                    -  {!! html_entity_decode($msg['title']) !!}
                                                    <p class="text-muted">
                                                        <small> {{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                                {{--<input name="read_" type="checkbox" title="Mark as Read"
                                                       id="{{ $msg['id'] }}">--}}

                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasreadnew" data-id="{{ $msg['id'] }}" title="Mark as read"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('part')
                                        <div class="notification-list border-left-primary content_unreadprev">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                    <a href="{{ url('part-admin-dashboard/'.$msg['order_id'].'/edit') }}"
                                                       target="_blank">
                                                            <?php
                                                            $initialCapital = str_replace('-', ' ',
                                                                strtolower($msg[ 'type' ]));
                                                            echo '<b>' . ucwords(strtolower($initialCapital)) . '</b>';
                                                            ?>
                                                    </a>
                                                    -  {!! html_entity_decode($msg['title']) !!}
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                                {{--<input name="read_" type="checkbox" title="Mark as Read"
                                                       id="{{ $msg['id'] }}">--}}

                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasreadnew" data-id="{{ $msg['id'] }}" title="Mark as read"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('customer')
                                        <div class="notification-list border-left-primary content_unreadprev">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                    <a href="{{ url('customer/'.$msg['order_id'].'/edit') }}"
                                                       target="_blank">
                                                            <?php
                                                            $initialCapital = str_replace('-', ' ',
                                                                strtolower($msg[ 'type' ]));
                                                            echo '<b>' . ucwords(strtolower($initialCapital)) . '</b>';
                                                            ?>
                                                    </a>- {!! html_entity_decode($msg['title']) !!}.
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">

                                                {{--<input name="read_" type="checkbox" title="Mark as Read"
                                                       id="{{ $msg['id'] }}">--}}

                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasreadnew" data-id="{{ $msg['id'] }}" title="Mark as read"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('priority')
                                        <div class="notification-list border-left-primary content_unreadprev">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                    <a href="{{ url('product-orders/priority') }}" target="_blank">
                                                        <b>Boat Priority</b>
                                                    </a>
                                                    -  {!! html_entity_decode($msg['title']) !!}
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                                {{--<input name="read_" type="checkbox" title="Mark as Read"
                                                       id="{{ $msg['id'] }}">--}}

                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasreadnew" data-id="{{ $msg['id'] }}" title="Mark as read"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('warranty')
                                        <div class="notification-list border-left-primary content_unreadprev">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                    <a href="{{ url('warrantyclaimsadmin/'.$msg['order_id'].'/edit') }}"
                                                       target="_blank">
                                                            <?php
                                                            $initialCapital = str_replace('-', ' ',
                                                                strtolower($msg[ 'type' ]));
                                                            echo '<b>' . ucwords(strtolower($initialCapital)) . '</b>';
                                                            ?>
                                                    </a>
                                                    -  {!! html_entity_decode($msg['title']) !!}
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                                {{--<input name="read_" type="checkbox" title="Mark as Read"
                                                       id="{{ $msg['id'] }}">--}}

                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasreadnew" data-id="{{ $msg['id'] }}" title="Mark as read"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('news')
                                        <div class="notification-list border-left-primary notification-primary content_unreadprev">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                        <?php
                                                        $initialCapital = str_replace('-', ' ',
                                                            strtolower($msg[ 'type' ]));
                                                        $initialCapital = str_replace('admin', '', $initialCapital);
                                                        echo '<b>' . ucwords(strtolower($initialCapital)) . '</b>';
                                                        ?> -
                                                    <a href="{{ url('notification-admin/'. $msg['order_id'])  }}"
                                                       {{--target="_blank"--}} onclick="notificationPost({{ $msg['order_id'] }})">
                                                       -  {!! html_entity_decode($msg['title']) !!}
                                                    </a>
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                               {{-- <input name="read_" type="checkbox" title="Mark as Read"
                                                       id="{{ $msg['id'] }}">--}}
                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasreadnew" data-id="{{ $msg['id'] }}" title="Mark as read"></span>
                                            </div>
                                        </div>
                                        @break
                                @endswitch
                            @endforeach
                        @else
                            {{--                            <h5><b>New for you</b></h5>--}}
                            {{--                            <p>Notification not available</p>--}}
                        @endif

                        @if(!empty($unread))
                            <h5><b>Previous Briefs</b></h5>
                            @foreach($unread as $msg)
                                    <?php
                                    $var = strtok($msg[ 'type' ], '-')
                                    ?>
                                @switch($var)
                                    @case('boat')
                                        <div class="notification-list border-left-warning">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                    <a href="{{ url('admindashboard/'.$msg['order_id'].'/edit') }}"
                                                       target="_blank">
                                                            <?php
                                                            $initialCapital = str_replace('-', ' ',
                                                                strtolower($msg[ 'type' ]));
                                                            echo '<b>' . ucwords(strtolower($initialCapital)) . '</b>';
                                                            ?>
                                                    </a>
                                                     -  {!! html_entity_decode($msg['title']) !!}
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                               {{-- <input name="unread_" type="checkbox" title="Mark as Unread"
                                                       id="{{ $msg['id'] }}" checked>--}}
                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasunreadnew" data-id="{{ $msg['id'] }}" title="Mark as Unread"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('part')
                                        <div class="notification-list border-left-warning">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                    <a href="{{ url('part-admin-dashboard/'.$msg['order_id'].'/edit') }}"
                                                       target="_blank">
                                                            <?php
                                                            $initialCapital = str_replace('-', ' ',
                                                                strtolower($msg[ 'type' ]));
                                                            echo '<b>' . ucwords(strtolower($initialCapital)) . '</b>';
                                                            ?>
                                                    </a>
                                                    -  {!! html_entity_decode($msg['title']) !!}
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                                {{--<input name="unread_" type="checkbox" title="Mark as Unread"
                                                       id="{{ $msg['id'] }}" checked>--}}
                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasunreadnew" data-id="{{ $msg['id'] }}" title="Mark as Unread"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('customer')
                                        <div class="notification-list border-left-warning">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                    <a href="{{ url('customer/'.$msg['order_id'].'/edit') }}"
                                                       target="_blank">
                                                            <?php
                                                            $initialCapital = str_replace('-', ' ',
                                                                strtolower($msg[ 'type' ]));
                                                            echo '<b>' . ucwords(strtolower($initialCapital)) . '</b>';
                                                            ?>
                                                    </a>
                                                    -  {!! html_entity_decode($msg['title']) !!}.
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                               {{-- <input name="unread_" type="checkbox" title="Mark as Unread"
                                                       id="{{ $msg['id'] }}" checked>--}}
                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasunreadnew" data-id="{{ $msg['id'] }}" title="Mark as Unread"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('priority')
                                        <div class="notification-list border-left-warning ">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                    <a href="{{ url('product-orders/priority') }}" target="_blank">
                                                        <b>Boat Priority</b>
                                                    </a>
                                                    -  {!! html_entity_decode($msg['title']) !!}
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                                {{--<input name="unread_" type="checkbox" title="Mark as Read"
                                                       id="{{ $msg['id'] }}" checked>--}}
                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasunreadnew" data-id="{{ $msg['id'] }}" title="Mark as Unread"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('warranty')
                                        <div class="notification-list border-left-warning">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                    <a href="{{ url('warrantyclaimsadmin/'.$msg['order_id'].'/edit') }}"
                                                       target="_blank">
                                                            <?php
                                                            $initialCapital = str_replace('-', ' ',
                                                                strtolower($msg[ 'type' ]));
                                                            echo '<b>' . ucwords(strtolower($initialCapital)) . '</b>';
                                                            ?>
                                                    </a>
                                                    -  {!! html_entity_decode($msg['title']) !!}
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                                {{--<input name="unread_" type="checkbox" title="Mark as Read"
                                                       id="{{ $msg['id'] }}" checked>--}}
                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasunreadnew" data-id="{{ $msg['id'] }}" title="Mark as Unread"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('news')
                                        <div class="notification-list border-left-warning notification-secondary">
                                            <div class="notification-list_content">
                                                <div class="notification-list_img"></div>
                                                <div class="notification-list_detail">
                                                        <?php
                                                        $initialCapital = str_replace('-', ' ',
                                                            strtolower($msg[ 'type' ]));
                                                        $initialCapital = str_replace('admin', '', $initialCapital);
                                                        echo '<b>' . ucwords(strtolower($initialCapital)) . '</b>';
                                                        ?> -
                                                    <a href="{{ url('notification-admin/'. $msg['order_id'])  }}"
                                                       {{--target="_blank"--}} onclick="notificationPost({{ $msg['order_id'] }})">
                                                        {!! html_entity_decode($msg['title']) !!}
                                                    </a>
                                                    <p class="text-muted">
                                                        <small>{{ \Carbon\Carbon::parse($msg['updated'],'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}{{--{{ date($msg['updated']) }}--}}</small>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="notification-list_feature-img">
                                               {{-- <input name="unread_" type="checkbox" title="Mark as Read"
                                                       id="{{ $msg['id'] }}" checked>--}}
                                                <span style="cursor:pointer;-webkit-text-fill-color:#a44646;" id="markasunreadnew" data-id="{{ $msg['id'] }}" title="Mark as Unread"></span>
                                            </div>
                                        </div>
                                        @break
                                @endswitch
                            @endforeach
                        @else
                            <h5><b>Previous Catch Up!</b></h5>
                            <p>No Previous Catch Up!</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
    <style type="text/css">

        .notification-list_detail {
            position: relative;
            left: 0px;
        }
        .notification-list_detail img {
            position: absolute;
            width: 60px;
            height: 40px;
            left: -69px;
        }
        .notification-list_detail .text-muted {
            color: #858796 !important;
            text-align: left;
        }

        @media screen and (max-width:500px) {
            .notification-ui_dd-content {
                width: 100% !important;
            }
            .notification-list_detail {
                position: relative;
                left: 0px;
            }
            .notification-list_detail img {
                position: relative;
                width: 60px;
                height: 40px;
                left: 0;
                display: block;
                margin: 10px;
            }
            .text-muted {
                text-align: center !important;
                margin: 0 auto;
                position: relative;
                left: 0;
                right: 0;
            }

        }


    </style>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#delete_all').on('click', function () {
                $.ajax({
                    url: "{{url('/notify/notification-message-center/delete')}}",
                    type: 'DELETE',
                    data: {
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        console.log(result)
                        location.reload();
                        //$('#badge_value').text(result);
                    }
                });
            });

            $(document).on("click", "#markasreadnew", function () {
                let id = $(this).attr("data-id");
                $.ajax({
                    url: '/notify/notification-message-center/readUser/' + id,
                    type: 'POST',
                    data: {
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    cache: false,
                    success: function (result) {
                        location.reload(true);
                    },
                });
            });

            $(document).on('change', "input[name^='read_']", function () {
                let id = $(this).attr("id");
                $.ajax({
                    url: '/notify/notification-message-center/readUser/' + id,
                    type: 'POST',
                    data: {
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    cache: false,
                    success: function (result) {
                        location.reload(true);
                    },
                });
            });

            $(document).on("click", "#markasunreadnew", function () {
                let id = $(this).attr("data-id");
                $.ajax({
                    url: '/notify/notification-message-center/unreadUser/' + id,
                    type: 'POST',
                    data: {
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    cache: false,
                    success: function (result) {
                        location.reload(true);
                    },
                });
            });
            $(document).on('change', "input[name^='unread_']", function () {
                let id = $(this).attr("id");
                $.ajax({
                    url: '/notify/notification-message-center/unreadUser/' + id,
                    type: 'POST',
                    data: {
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    cache: false,
                    success: function (result) {
                        location.reload(true);
                    }
                });
            });
        });

        function notificationPost(id) {
            $.ajax({
                url: '/notify/notification-message-center/clickUpdate/' + id,
                type: 'POST',
                data: {
                    _token: '{{csrf_token()}}',
                    user_id: {{ \Illuminate\Support\Facades\Auth::id() }},
                    item_id: id,
                },
                dataType: 'json',
                cache: false,
                success: function (result) {
                    console.log(result)
                    //location.reload(true);
                },
            });
        }
    </script>
@endsection
