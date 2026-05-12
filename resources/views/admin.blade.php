@extends('layouts.app')
@section('title')
    {{ 'Dashboard' }}
@endsection
@section('content')


    <div class="card">

        <!--        <div class="card-header">


                </div>-->

        <div class="card-body">

            <div class="justify-content-center">
                @if(@$tiers->home_dashboard == "Yes")
                    <div class="row home-page-tab" id="addresscolumns">
                        @if(in_array('admin-dashboard',$allowedpermissions))
                            @if(in_array('boat-admin',$allowedpermissions))
                                <div class="col-md-3">
                                    <div class="dropdown">
                                        <a class="btn btn-secondary dropdown-toggle btn btn-outline-dark home-black-bg" type="button"
                                           id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                           aria-expanded="false">
                                            {{$product_name}} ORDERS
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item btn btn-outline-dark text-center"
                                               href="/admindashboard?layout=custom">Custom</a>
                                            <a class="dropdown-item text-center" href="/admindashboard?layout=summary">Summary</a>
                                            <a class="dropdown-item text-center"
                                               href="/admindashboard?layout=schedule">Schedule</a>
                                            <a class="dropdown-item text-center"
                                               href="/admindashboard?layout=payments">Payments</a>
                                            <a class="dropdown-item text-center" href="/admindashboard?layout=marketplace">Marketplace</a>
                                        </div>
                                    </div>

                                    <br/>

                                </div>
                            @endif
                        @endif

                        @if(in_array('parts-admin',$allowedpermissions))
                            @if(@$tiers->parts_management == "Yes")
                                <div class="col-md-3">
                                    <a type="button" class="btn btn-outline-dark"
                                       href="{{ route('part-admin-dashboard.index') }}" data-mdb-ripple-color="dark">
                                        {{ $orgsettings->part ?? 'Parts' }} ORDERS</a>
                                </div>
                            @endif
                        @endif
                        @if(in_array('warrantyclaim-admin',$allowedpermissions))
                            @if(@$tiers->warranty_management == "Yes")
                                <div class="col-md-3">
                                    <a type="button" class="btn btn-outline-dark"
                                       href="{{ route('warrantyclaimsadmin.index') }}" data-mdb-ripple-color="dark">
                                        {{ $orgsettings->warranty ?? 'Warranty' }} CLAIMS</a>
                                </div>
                            @endif

                        @endif
                        @if(in_array('marketplace-admin',$allowedpermissions))
                            <div class="col-md-3">
                                <a type="button" class="btn btn-outline-dark" href="{{ route('marketplaceadmin.index') }}"
                                   data-mdb-ripple-color="dark">
                                    {{ $orgsettings->marketplace ?? 'Marketplace' }}</a>
                            </div>
                        @endif

                        @endif

                        @if(in_array('boat-order-create',$allowedpermissions))
                            <div class="column">
                                <div class="card">
                                    <br/>
                                    <a type="button" class="btn btn-outline-dark" href="{{ route('product-orders.index') }}"
                                       data-mdb-ripple-color="dark">{{$product_name}} Orders</a>
                                </div>
                            </div>
                        @endif
                        @if(@$tiers->warranty_management == "Yes")
                            @if(in_array('warrantyclaim-list',$allowedpermissions))
                                <div class="column">
                                    <div class="card">
                                        <br/>
                                        <a type="button" class="btn btn-outline-dark"
                                           href="{{ route('warrantyclaims.index') }}"
                                           data-mdb-ripple-color="dark">{{ $orgsettings->warranty ?? 'Warranty' }} Claims</a>
                                    </div>
                                </div>
                            @endif
                        @endif
                        @if(@$tiers->parts_management == "Yes")
                            @if(in_array('parts-for-all',$allowedpermissions))
                                <div class="column">
                                    <div class="card">
                                        <br/>
                                        <a type="button" class="btn btn-outline-dark"
                                           href="{{ route('add-parts-order.index') }}" data-mdb-ripple-color="dark">{{ $orgsettings->part ?? 'Part' }} Orders</a>
                                    </div>
                                </div>
                            @endif
                        @endif

                        @if(in_array('marketplace-boat',$allowedpermissions))

                            <div class="column">
                                <div class="card">
                                    <br/>
                                    <a type="button" class="btn btn-outline-dark" href="{{route('marketplace.index')}}"
                                       data-mdb-ripple-color="dark">{{ $orgsettings->marketplace ?? 'Marketplace' }}</a>
                                </div>
                            </div>
                        @endif


                    </div>

                    <!------------------------>

                    {{--  <section id="chart-main3" style="background-color: #f4f5fa;">
                          <div class="container py-4">
                              <div class="">
                                  <div class="col-md-12 chart-box">
                                      <div class="chart2">
                                          <h2>Orders</h2>
                                          <canvas id="serviceoverview" style="width:100%;" height="350"></canvas>
                                          --}}{{-- <img src="https://s3.ap-southeast-2.amazonaws.com/barlettapontoonboats.com.au/dashboard-landing-page/chart3.jpg" style="width: 97%;">--}}{{--
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </section>--}}
                    <section id="chart-main3">
                        <div class="container py-4">
                            <div class="">
                                <div class="col-md-12 chart-box">
                                    <div class="chart2">
                                        <h2>Orders</h2>
                                        <select id="financialYearSelect">
                                            <option value="current">Last 12 Months (Rolling)</option>
                                        </select>
                                        <canvas id="ordersChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!------------------------>

                    <!------------------------>

                    <section id="dashboard-main">
                        <div class="container">
                            <div class="row" id="dashboard-column">

                                <div class="col-md-6 dashboard-box1">
                                    <h2>Transactions - USD</h2>
                                    <div class="billing">
                                        <div class="billing-box">

                                            <div class="billing-inner">
                                                <div class="bill-box">
                                                    $<?= number_format((float)$todayusd, 2, '.', ',') ?>
                                                    <br><abbr>Today</abbr></div>
                                                <div class="bill-box bill1">
                                                    $<?= number_format((float)$monthusd, 2, '.', ',') ?><br><abbr>This
                                                        Month</abbr></div>
                                                <div class="bill-box bill2">
                                                    $<?= number_format((float)$yearusd, 2, '.', ',') ?><br><abbr>This
                                                        Year</abbr></div>
                                                <div class="bill-box bill3">
                                                    $<?= number_format((float)$alldepositusd, 2, '.', ',') ?><br><abbr>All
                                                        Time</abbr></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-6 dashboard-box1">
                                    <h2>Transactions - AUD</h2>
                                    <div class="billing">
                                        <div class="billing-box">

                                            <div class="billing-inner">
                                                <div class="bill-box">
                                                    $<?= number_format((float)$todayaud, 2, '.', ',') ?>
                                                    <br><abbr>Today</abbr></div>
                                                <div class="bill-box bill1">
                                                    $<?= number_format((float)$monthaud, 2, '.', ',') ?><br><abbr>This
                                                        Month</abbr></div>
                                                <div class="bill-box bill2">
                                                    $<?= number_format((float)$yearaud, 2, '.', ',') ?><br><abbr>This
                                                        Year</abbr></div>
                                                <div class="bill-box bill3">
                                                    $<?= number_format((float)$alldepositaud, 2, '.', ',') ?><br><abbr>All
                                                        Time</abbr></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------------------>

                    <section id="dashboard-main">
                        <div class="container">
                            <div class="row" id="dashboard-column">

                                <div class="col-md-6 dashboard-box1">
                                    <h2>Activity</h2>
                                    <div class="activity-box-main">

                                        <?php $i = 0; foreach ($logactivities as $logactivity) { ?>
                                        <div class="activity-box">
                                            <p><b>{{$logactivity->name}}</b></p>
                                            <p>{!! html_entity_decode($logactivity->subject) !!}</p>
                                            @php
                                                $userTz = auth()->user()->timezone ?? config('app.timezone');
                                            @endphp

                                            <abbr class="dat2">
                                                {{ \Carbon\Carbon::parse($logactivity->updated_at,'UTC')->timezone($userTz)->format('M jS, Y') }}
                                            </abbr>
                                        </div>

                                            <?php if ($i > 9) break; $i++;
                                        } ?>
                                    </div>
                                </div>


                                <!------------------------>

                                <div class="col-md-6 dashboard-box1">
                                    <div class="payment-progress">
                                        <h2>Payment Progress</h2>
                                        <div class="chart-box payment">

                                            <div class="row">
                                                <div class="col-md-3">
                                                    <canvas id="paymentprogressusd"></canvas>
                                                </div>
                                                @if(@$alltotalaud > 0)
                                                    <div class="col-md-3">
                                                        <canvas id="paymentprogressaud"></canvas>
                                                    </div>
                                                @endif
                                                {{-- <img style="vertical-align: middle; border-style: none;  width:100%;  margin: 0 auto;  display: block; max-width: 560px;" src="https://s3.ap-southeast-2.amazonaws.com/barlettapontoonboats.com.au/dashboard-landing-page/chart-2.jpg">--}}
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!------------------------>
                                <div class="col-md-6 dashboard-box">
                                    <h2>Tojero Announcements </h2>
                                    <div class="activity-box-main">

                                        <?php $i = 0; foreach ($Hullplan as $hull) { ?>

                                        <div class="activity-box">
                                            <p><b>News - {{$hull->title}}</b></p>

                                            @php
                                                $userTz = auth()->user()->timezone ?? config('app.timezone');
                                            @endphp

                                            <abbr class="dat2">
                                                {{ \Carbon\Carbon::parse($hull->updated_at,'UTC')->timezone($userTz)->format('M jS, Y') }}
                                            </abbr>
                                        </div>


                                            <?php if ($i > 9) break; $i++;
                                        } ?>

                                    </div>
                                </div>

                                <!------------------------>

                                <div class="col-md-6 dashboard-box">
                                    <h2>Brands Announcements</h2>
                                    <div class="activity-box-main">
                                        <?php $i = 0; foreach ($Manufacturer as $man) { ?>
                                        <div class="activity-box">
                                            <p><b>{{$man->title}}</b></p>
                                            @php
                                                $userTz = auth()->user()->timezone ?? config('app.timezone');
                                            @endphp

                                            <abbr class="dat2">
                                                {{ \Carbon\Carbon::parse($man->updated_at,'UTC')->timezone($userTz)->format('M jS, Y') }}
                                            </abbr>

                                        </div>

                                            <?php if ($i > 9) break; $i++;
                                        } ?>


                                    </div>
                                </div>

                            </div>
                        </div>
                    </section>

                    <!------------------------>


                    <div class="world">

                        <div class="map"></div>
                        <div></div>
                    </div>
            </div>
        </div>
    </div>


    @push('style')

    @endpush
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-mousewheel/3.1.13/jquery.mousewheel.min.js"
                charset="utf-8"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.2.7/raphael.min.js" charset="utf-8"></script>

        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.mapael.js') }}"></script>
        <script src="https://rawgit.com/aterrien/jQuery-Knob/master/dist/jquery.knob.min.js"
                charset="utf-8"></script>

        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/world_countries.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
        <script type="text/javascript">

            window.onload = function () {

                var barColors = [
                    "#a44646",
                    "#4FAE4F",
                ];
                var xValuesusd = ["USD Total ($<?= number_format((float)$alltotalusd, 2, '.',
                    ',') ?>)", "USD Paid ($<?= number_format((float)$alldepositusd, 2, '.', ',') ?>)"];
                var yValuesusd = [<?= number_format((float)($alltotalusd - $alldepositusd), 2, '.',
                    '') ?>, <?= number_format((float)$alldepositusd, 2, '.', '') ?>];

                new Chart("paymentprogressusd", {
                    type: "pie",
                    data: {
                        labels: xValuesusd,
                        datasets: [{
                            backgroundColor: barColors,
                            data: yValuesusd
                        }]
                    },
                    options: {
                        title: {
                            display: true,
                            text: "USD"
                        }
                    }
                });

                var xValuesaud = ["AUD Total ($<?= number_format((float)$alltotalaud, 2, '.',
                    '') ?>)", "AUD Paid ($<?= number_format((float)$alldepositaud, 2, '.', '') ?>)"];
                var yValuesaud = [<?= number_format((float)($alltotalaud - $alldepositaud), 2, '.',
                    '') ?>, <?= number_format((float)$alldepositaud, 2, '.', '') ?>];

                new Chart("paymentprogressaud", {
                    type: "pie",
                    data: {
                        labels: xValuesaud,
                        datasets: [{
                            backgroundColor: barColors,
                            data: yValuesaud
                        }]
                    },
                    options: {
                        title: {
                            display: true,
                            text: "AUD"
                        }
                    }
                });


                /*const xval = ["<?= date('F', strtotime('+1 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+2 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+3 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+4 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+5 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+6 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+7 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+8 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+9 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+10 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+11 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+12 month', strtotime($fromyear))) ?>", "<?= date('F',
                    strtotime('+1 month', strtotime($fromyear))) ?>"];
                    const heading = ["{{$product_name}} Orders", "Part Orders"]
                    const boatorders = [{{$activated_orders[date('n',strtotime('+1 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+2 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+3 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+4 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+5 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+6 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+7 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+8 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+9 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+10 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+11 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+12 month', strtotime($fromyear)))]}}];

                    const partorders = [{{$activated_parts[date('n',strtotime('+1 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+2 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+3 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+4 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+5 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+6 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+7 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+8 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+9 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+10 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+11 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+12 month', strtotime($fromyear)))]}}];
                    new Chart("serviceoverview", {
                        type: "line",
                        data: {
                            labels: [["<?= date('F', strtotime('+1 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+1 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+2 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+2 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+3 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+3 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+4 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+4 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+5 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+5 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+6 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+6 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+7 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+7 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+8 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+8 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+9 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+9 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+10 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+10 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+11 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+11 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+12 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+12 month', strtotime($fromyear))) ?>"], ["<?= date('F',
                    strtotime('+1 month', strtotime($fromyear))) ?>", "<?= date('Y',
                    strtotime('+13 month', strtotime($fromyear))) ?>"]],
                            datasets: [{
                                label: 'Boat Orders',
                                type: "bar",
                                data: boatorders,
                                backgroundColor: "#1a4d80",
                                fill: true,
                                color: "blue",


                            }, {
                                label: 'Part Orders',
                                type: "bar",
                                data: partorders,
                                borderColor: "#E5E4E5",
                                backgroundColor: "#000",
                                fill: false
                            }]
                        },
                        options: {
                            legend: {display: true},
                            title: {
                                display: true,
                                text: "Service Overview"
                            }
                        }


                    });*/


            }
            $(function () {


                // Default plots params
                /*var plots = {
                    "paris": {
                        "latitude": 48.86,
                        "longitude": 2.3444,
                        "text": {
                            "position": "left",
                            "content": "Paris",
                            attrs: {
                                fill: "green",
                                "font-weight": "normal"
                            },
                            attrsHover: {
                                fill: "green",
                                "font-weight": "bold"
                            }

                        },
                        "href": "http://en.wikipedia.org/w/index.php?search=Paris"
                    },
                    "newyork": {
                        "latitude": 40.667,
                        "longitude": -73.833,
                        "text": {
                            "content": "New york"
                        },
                        "href": "http://en.wikipedia.org/w/index.php?search=New York"
                    },
                    "tokyo": {
                        "latitude": 35.687418,
                        "longitude": 139.692306,
                        "text": {
                            "content": "Tokyo"
                        },
                        "href": "http://en.wikipedia.org/w/index.php?search=Tokyo"
                    }
                };*/

                var plots = <?= json_encode($dealers) ?>;

                // Mapael initialisation
                $world = $(".world");
                $world.mapael({
                    map: {
                        name: "world_countries",
                        defaultArea: {
                            attrs: {
                                fill: "white",
                                stroke: "grey",

                            },
                            attrsHover: {
                                fill: "#b4b4b4",
                                stroke: "grey",

                            }
                        },
                        defaultPlot: {
                            text: {
                                attrs: {
                                    fill: "blue",
                                    "font-weight": "normal"
                                },
                                attrsHover: {
                                    fill: "#fff",
                                    "font-weight": "bold"
                                }
                            }
                        }
                        , zoom: {
                            enabled: true
                            , step: 0.2
                            , maxLevel: 100
                        }
                    },
                    legend: {
                        plot: {
                            title: "Users",
                            slices: [{
                                size: 10,
                                attrs: {
                                    fill: "green"
                                },
                                label: "Dealers",
                                sliceValue: "Dealers",
                                "stroke-width": "2",

                            }, {
                                size: 10,
                                attrs: {
                                    fill: "red"
                                },
                                label: "Prospective Dealers",
                                sliceValue: "Prospective Dealers",
                                "stroke-width": "2",

                            }]
                        }
                    },
                    plots: $.extend(true, {}, plots),
                    //areas: data[2003]['areas']
                });

                var defaultPlotSize = 10;
                /*  $(".world").on("zoom.mapael", function() {

                      var zoomLevel = $(".world").data()["mapael"].zoomData.zoomLevel;

                      $(".world").trigger('update', [{
                          "mapOptions": {
                              legend: {
                                  plot: {
                                      slices: [{
                                          size: 10 / (1 + 0.25 * zoomLevel)
                                      }, {
                                          size: 20 / (1 + 0.25 * zoomLevel)
                                      }, {
                                          size: 50 / (1 + 0.25 * zoomLevel)
                                      }, {
                                          size: 80 / (1 + 0.25 * zoomLevel)
                                      }]
                                  }
                              }
                          }
                      }]);
                  });*/

                $('.world').on('afterZoom', function () {
                    var zoomLevel = $(".world").data()["mapael"].zoomData.zoomLevel;
                    var size = defaultPlotSize * Math.pow(0.95, $(".world").data()["mapael"].zoomData.zoomLevel);
                    console.log(size);
                    $(this).trigger('update', [{
                        "mapOptions": {
                            legend: {
                                plot: {
                                    slices: [{
                                        size: 10 / (1 + 0.25 * zoomLevel)
                                    },
                                        {
                                            size: 10 / (1 + 0.25 * zoomLevel)
                                        }]
                                }
                            }
                        },
                        /* map: {
                             defaultArea: { size: 3, }
                         }*/
                    }])
                })
            });
        </script>


        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                let chartInstance;

                const chartCanvasEl = document.getElementById('ordersChart');
                const selectElement = document.getElementById('financialYearSelect');

                if (!chartCanvasEl || !selectElement) {
                    console.error("Required DOM elements not found.");
                    return;
                }

                const chartCanvas = chartCanvasEl.getContext('2d');

                function getMonthYearString(date) {
                    const shortMonth = date.toLocaleString('en-US', { month: 'short' }).slice(0, 3); // "Sep", not "Sept"
                    return `${shortMonth} ${date.getFullYear()}`;
                }

                function generateRollingMonths() {
                    const months = [];
                    const date = new Date();
                    date.setDate(1); // current month

                    for (let i = 0; i < 12; i++) {
                        months.unshift(getMonthYearString(date));
                        date.setMonth(date.getMonth() - 1);
                    }
                    return months;
                }





                function generateFinancialMonths(startYear) {
                    const months = [];
                    const date = new Date(`${startYear}-07-01`);
                    for (let i = 0; i < 12; i++) {
                        months.push(getMonthYearString(date));
                        date.setMonth(date.getMonth() + 1);
                    }
                    return months;
                }


                function mapToFullMonths(allMonths, dataset) {
                    return allMonths.map(month => parseInt(dataset[month]) || 0);
                }

                function fetchData(financialYear = 'current') {
                    fetch(`/product/orders-stats?type=admin&financial_year=${financialYear}`)
                        .then(res => res.json())
                        .then(data => {
                            // Populate dropdown once
                            if (selectElement.options.length === 1) {
                                data.years.forEach(year => {
                                    const opt = document.createElement('option');
                                    opt.value = year;
                                    opt.text = `${year}-${year + 1}`;
                                    selectElement.appendChild(opt);
                                });
                            }

                            const months = financialYear === 'current'
                                ? generateRollingMonths()
                                : generateFinancialMonths(financialYear);

                            const boatOrders = mapToFullMonths(months, data.product_orders);
                            const partOrders = mapToFullMonths(months, data.part_orders);
                            const warranties = mapToFullMonths(months, data.warranties);
                            console.log('Expected Months:', months);
                            console.log('Incoming Orders:', data.product_orders);
                            if (chartInstance) chartInstance.destroy();

                            chartInstance = new Chart(chartCanvas, {
                                type: 'bar',
                                data: {
                                    labels: months,
                                    datasets: [
                                        {
                                            label: @json($product_name . ' Orders'),
                                            data: boatOrders,
                                            backgroundColor: '#4FAE4F'
                                        },
                                        {
                                            label: '{{ $orgsettings->part ?? 'Part' }} Orders',
                                            data: partOrders,
                                            backgroundColor: '#1a4d80'
                                        },
                                        {
                                            label: 'Warranties',
                                            data: warranties,
                                            backgroundColor: '#a44646'
                                        }
                                    ]
                                },
                                options: {
                                    responsive: true,
                                    scales: {
                                        x: {
                                            title: {
                                                display: true,
                                                text: 'Month'
                                            }
                                        },
                                        y: {
                                            beginAtZero: true,
                                            title: {
                                                display: true,
                                                text: 'Number of Orders'
                                            },
                                            ticks: {
                                                stepSize: 1,
                                                callback: value => Number.isInteger(value) ? value : ''
                                            }
                                        }
                                    }
                                }
                            });
                        })
                        .catch(error => {
                            console.error('Failed to fetch chart data:', error);
                            alert("Error loading chart data. Please try again.");
                        });
                }

                // Initial chart load
                fetchData();

                // Handle year selection change
                selectElement.addEventListener('change', () => {
                    fetchData(selectElement.value);
                });
            });
        </script>
    @endpush
@endsection
