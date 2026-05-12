@extends('layouts.app')
@section('title')
    {{ 'Dashboard' }}
@endsection
@section('content')


    <div class="card">

        <!--        <div class="card-header">


                </div>-->

        <div class="card-body">
            @if(@$tiers->home_dashboard == "Yes")
                <div class="justify-content-center">
                    <div class="row switch-home" id="addresscolumns">
                        @if(in_array('admin-dashboard',$allowedpermissions))

                            <div class="col-md-3">
                                <a type="button" class="btn btn-outline-dark" href="/admindashboard"
                                   data-mdb-ripple-color="dark">
                                    {{$product_name}} ORDERS</a>

                            </div>


                            <div class="col-md-3">
                                <a type="button" class="btn btn-outline-dark"
                                   href="{{ route('part-admin-dashboard.index') }}" data-mdb-ripple-color="dark">
                                    {{ $orgsettings->part ?? 'Part' }} ORDERS</a>

                            </div>


                            <div class="col-md-3">
                                <a type="button" class="btn btn-outline-dark"
                                   href="{{ route('warrantyclaimsadmin.index') }}" data-mdb-ripple-color="dark">
                                    {{ $orgsettings->warranty ?? 'Warranty' }} CLAIMS</a>

                            </div>

                            <div class="col-md-3">
                                <a type="button" class="btn btn-outline-dark" href="{{ route('marketplaceadmin.index') }}"
                                   data-mdb-ripple-color="dark">
                                    {{ $orgsettings->marketplace ?? 'Marketplace' }}</a>
                            </div>
                        @endif

                        @if(in_array('boat-order-create',$allowedpermissions))
                            <div class="col-md-3">
                                <!--                                <a type="button" class="btn btn-outline-dark" href="{{ route('product-orders.index') }}" data-mdb-ripple-color="dark"
                                   style="margin: 0 auto;display: block;">Boat Orders</a>-->
                                <div class="dropdown">
                                    <a class="btn btn-secondary dropdown-toggle btn btn-outline-dark home-black-bg" type="button"
                                       id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        {{$product_name}} Orders
                                    </a>
                                    <div class="dropdown-menu " aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item btn btn-outline-dark text-center"
                                           href="/product-orders?layout=custom_layout">Custom</a>
                                        <a class="dropdown-item btn btn-outline-dark text-center"
                                           href="/product-orders?layout=summary_for_edit">Summary</a>
                                        <a class="dropdown-item btn btn-outline-dark text-center"
                                           href="/product-orders?layout=schedule_for_edit">Schedule</a>
                                        <a class="dropdown-item btn btn-outline-dark text-center"
                                           href="/product-orders?layout=payments_for_edit">Payments</a>

                                    </div>
                                </div>
                            </div>

                        @endif
                        @if(@$tiers->warranty_management == "Yes")
                            @if(in_array('warrantyclaim-list',$allowedpermissions))
                                <div class="col-md-3">
                                    <a type="button" class="btn btn-outline-dark" href="{{ route('warrantyclaims.index') }}"
                                       data-mdb-ripple-color="dark">{{ $orgsettings->warranty ?? 'Warranty' }} Claims</a>
                                </div>
                            @endif
                        @endif
                        @if(@$tiers->parts_management == "Yes")
                            @if(in_array('parts-for-all',$allowedpermissions))
                                <div class="col-md-3">
                                    <a type="button" class="btn btn-outline-dark" href="{{ route('add-parts-order.index') }}"
                                       data-mdb-ripple-color="dark">{{ $orgsettings->part ?? 'Part' }} Orders</a>
                                </div>
                            @endif
                        @endif
                        @if(in_array('marketplace-boat',$allowedpermissions))

                            <div class="col-md-3">
                                <a type="button" class="btn btn-outline-dark" href="{{route('marketplace.index')}}"
                                   data-mdb-ripple-color="dark">{{ $orgsettings->marketplace ?? 'Marketplace' }}</a>
                            </div>
                        @endif


                    </div>


                </div>
        </div>
        @if(in_array('dashboard-piechart',$allowedpermissions))
            <!------------------------------------------------------------------->
            <section id="chart-main1">
                <div class="container py-3">
                    <div class="row">
                        <div class="col-md-12 chart-box">

                                <?php foreach ($quarterpiechart as $boat => $values) {

                            if ($values[ 0 ][ 0 ] > 0 || $values[ 0 ][ 1 ] > 0 || $values[ 1 ][ 0 ] > 0 || $values[ 1 ][ 1 ] > 0 || $values[ 2 ][ 0 ] > 0 || $values[ 2 ][ 1 ] > 0 || $values[ 3 ][ 0 ] > 0 || $values[ 3 ][ 1 ] > 0){

                                ?>
                            <div class="chart1">
                                <h2>{{$product_name}} Commitment Progress <?= $boat ?></h2>
                                <div class="row">
                                    <div class="col-md-2">
                                        <canvas id="firstquarter<?=$boat?>"></canvas>
                                    </div>
                                    <div class="col-md-2">
                                        <canvas id="secondquarter<?=$boat?>"></canvas>
                                    </div>
                                    <div class="col-md-2">
                                        <canvas id="thirdquarter<?=$boat?>"></canvas>
                                    </div>
                                    <div class="col-md-2">
                                        <canvas id="fourthquarter<?=$boat?>"></canvas>
                                    </div>
                                    <div class="col-md-2">
                                        <canvas id="allquarter<?=$boat?>"></canvas>
                                    </div>

                                </div>
                            </div>

                            <?php }
                            } ?>
                                    <!--                            <img src="https://s3.ap-southeast-2.amazonaws.com/barlettapontoonboats.com.au/dashboard-landing-page/chart-1.jpg" style="width: 97%;">-->
                        </div>

                    </div>
                </div>
            </section>
        @endif
        <!------------------------>
        @if(in_array('dashboard-service-overview',$allowedpermissions))
            {{-- <section id="chart-main3" style="background-color: #f4f5fa;">
                 <div class="container py-4">
                     <div class="row">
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
        @endif
        <!------------------------>

        <section id="dashboard-main">
            <div class="container">
                <div class="row" id="dashboard-column">

                    @if(in_array('dashboard-activity',$allowedpermissions))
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
                                        {{ \Carbon\Carbon::parse($logactivity->updated_at)->timezone($userTz)->format('M jS, Y') }}
                                    </abbr>

                                </div>

                                    <?php if ($i > 9) break; $i++;
                                } ?>
                            </div>
                        </div>
                    @endif

                    <!------------------------>
                    @if(in_array('dashboard-payment-progress',$allowedpermissions))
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
                                                <canvas id="paymentprogressaud" ></canvas>
                                            </div>
                                        @endif

                                        {{-- <img style="vertical-align: middle; border-style: none;  width:100%;  margin: 0 auto;  display: block; max-width: 560px;" src="https://s3.ap-southeast-2.amazonaws.com/barlettapontoonboats.com.au/dashboard-landing-page/chart-2.jpg">--}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(in_array('dashboard-hullanouncement',$allowedpermissions))
                        <!------------------------>
                        <div class="col-md-6 dashboard-box">
                            <h2>Tojero Announcements </h2>

                            <div class="activity-box-main">

                                    <?php $i = 0; foreach ($Hullplan as $hull) { ?>

                                <div class="activity-box">
                                    <p><b>News - {{$hull->title}}</b></p>
                                    <abbr class="dat2">{{ date("M jS, Y", strtotime($hull->updated_at))}}</abbr>
                                </div>


                                    <?php if ($i > 9) break; $i++;
                                } ?>

                            </div>
                        </div>
                    @endif
                    <!------------------------>
                    @if(in_array('dashboard-brandanouncement',$allowedpermissions))
                        <div class="col-md-6 dashboard-box">
                            <h2>Brands Announcements</h2>

                            <div class="activity-box-main">
                                    <?php $i = 0; foreach ($Manufacturer as $man) { ?>
                                <div class="activity-box">
                                    <p><b>{{$man->title}}</b></p>
                                    <abbr class="dat2">{{ date("M jS, Y", strtotime($man->updated_at))}}</abbr>
                                    <!--                                        <p><b>{{date("M", strtotime($man->updated_at))}} <br>{{date("j", strtotime($man->updated_at))}}</b> <abbr>{{$man->title}}</abbr></p>-->


                                </div>

                                    <?php if ($i > 9) break; $i++;
                                } ?>


                            </div>
                        </div>
                    @endif
                </div>

            </div>

        </section>

        <!------------------------>

        @endif

    </div>

    @push('style')
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>

    @endpush
    @push('scripts')


        @if (session('show_pre_dealer_popup') && Auth::check() && Auth::user()->hasRole('Pre-Dealer') && $prospectivedata->status == 'Drafted' && $prospectivedata->status == 'Info Required')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const popup = document.createElement('div');
                    popup.style.position = 'fixed';
                    popup.style.top = '0';
                    popup.style.left = '0';
                    popup.style.width = '100vw';
                    popup.style.height = '100vh';
                    popup.style.backgroundColor = 'rgba(0,0,0,0.5)';
                    popup.style.display = 'flex';
                    popup.style.justifyContent = 'center';
                    popup.style.alignItems = 'center';
                    popup.style.zIndex = '9999';

                    popup.innerHTML = `
        <div id="pre-dealer">
            <h2>Action Required: Complete Your Application Details</h2>
            <p>
                Our records indicate that either:<br>
                - Your application is not yet fully submitted and some required details are still pending, or<br>
                - There have been updates since you last completed your details.<br><br>
                Please provide all the required information immediately to avoid any disruption.<br>
                Failure to do so may result in suspension of your account.
            </p>
            <div>
                <button class="green-btn" id="completeNowBtn">Complete Now</button>
                <button class="red-btn" id="remindMeLaterBtn" >Remind Me Later</button>
            </div>
        </div>
    `;

                    document.body.appendChild(popup);

                    document.getElementById('completeNowBtn').addEventListener('click', () => {
                        window.location.href = "{{ route('prospectivedealer.index') }}"; // Change to your actual route
                    });

                    document.getElementById('remindMeLaterBtn').addEventListener('click', () => {
                        document.body.removeChild(popup);
                    });
                });
            </script>

            @php
                // Remove session flag so popup shows only once
                session()->forget('show_pre_dealer_popup');
            @endphp

        @endif


        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>--}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>


        <script type="text/javascript">
            window.onload = function () {

                var barColors = [
                    "#a44646",
                    "#4FAE4F",
                ];

                <?php foreach ($quarterpiechart as $boat => $values) {

                if ($values[ 0 ][ 0 ] > 0 || $values[ 0 ][ 1 ] > 0 || $values[ 1 ][ 0 ] > 0 || $values[ 1 ][ 1 ] > 0 || $values[ 2 ][ 0 ] > 0 || $values[ 2 ][ 1 ] > 0 || $values[ 3 ][ 0 ] > 0 || $values[ 3 ][ 1 ] > 0){
                    ?>

                var xValues1 = ["Commitments (<?=$values[ 0 ][ 0 ]?>)", "Orders"];
                var xValues2 = ["Commitments (<?=$values[ 1 ][ 0 ]?>)", "Orders"];
                var xValues3 = ["Commitments (<?=$values[ 2 ][ 0 ]?>)", "Orders"];
                var xValues4 = ["Commitments (<?=$values[ 3 ][ 0 ]?>)", "Orders"];
                var xValues5 = ["Commitments (<?=$values[ 4 ][ 0 ]?>)", "Orders"];

                    <?php if ($values[ 0 ][ 0 ] >= $values[ 0 ][ 1 ]){ ?>
                var yValues1 = [<?= $values[ 0 ][ 0 ] - $values[ 0 ][ 1 ] ?>, <?= $values[ 0 ][ 1 ] ?>];
                <?php }else { ?>
                var yValues1 = [<?= $values[ 0 ][ 0 ] ?>, <?= $values[ 0 ][ 1 ] ?>];
                <?php } ?>
                    <?php if ($values[ 1 ][ 0 ] >= $values[ 1 ][ 1 ]) { ?>
                var yValues2 = [<?= $values[ 1 ][ 0 ] -  $values[ 1 ][ 1 ] ?>, <?= $values[ 1 ][ 1 ] ?>];
                <?php }else { ?>
                var yValues2 = [<?= $values[ 1 ][ 0 ] ?>, <?= $values[ 1 ][ 1 ] ?>];
                <?php } ?>
                    <?php if ($values[ 2 ][ 0 ] >= $values[ 2 ][ 1 ]) { ?>
                var yValues3 = [<?= $values[ 2 ][ 0 ] -  $values[ 2 ][ 1 ] ?>, <?= $values[ 2 ][ 1 ] ?>];
                <?php }else { ?>
                var yValues3 = [<?= $values[ 2 ][ 0 ] ?>, <?= $values[ 2 ][ 1 ] ?>];
                <?php } ?>
                    <?php if ($values[ 3 ][ 0 ] >= $values[ 3 ][ 1 ]) { ?>
                var yValues4 = [<?= $values[ 3 ][ 0 ] -  $values[ 3 ][ 1 ] ?>, <?= $values[ 3 ][ 1 ] ?>];
                <?php }else { ?>
                var yValues4 = [<?= $values[ 3 ][ 0 ] ?>, <?= $values[ 3 ][ 1 ] ?>];
                <?php } ?>
                    <?php if ($values[ 4 ][ 0 ] >= $values[ 4 ][ 1 ]) { ?>


                var yValues5 = [<?= $values[ 4 ][ 0 ] -  $values[ 4 ][ 1 ] ?>, <?= $values[ 4 ][ 1 ] ?>];
                <?php } else { ?>
                var yValues5 = [<?= $values[ 4 ][ 0 ]?>, <?= $values[ 4 ][ 1 ] ?>];
                <?php } ?>





                {{--  var yValues1 = [<?= $values[ 0 ][ 0 ] ?>, <?= $values[ 0 ][ 1 ] ?>];
                   var yValues2 = [<?= $values[ 1 ][ 0 ] ?>, <?= $values[ 1 ][ 1 ] ?>];
                   var yValues3 = [<?= $values[ 2 ][ 0 ] ?>, <?= $values[ 2 ][ 1 ] ?>];
                   var yValues4 = [<?= $values[ 3 ][ 0 ] ?>, <?= $values[ 3 ][ 1 ] ?>];
                   var yValues5 = [<?= $values[ 4 ][ 0 ] ?>, <?= $values[ 4 ][ 1 ] ?>];
   --}}

                new Chart("firstquarter<?= $boat ?>", {
                    type: "pie",
                    data: {
                        labels: xValues1,
                        datasets: [{
                            backgroundColor: barColors,
                            data: yValues1
                        }]
                    },
                    options: {
                        title: {
                            display: true,
                            text: "First Quarter"
                        }
                    }
                });
                new Chart("secondquarter<?= $boat ?>", {
                    type: "pie",
                    data: {
                        labels: xValues2,
                        datasets: [{
                            backgroundColor: barColors,
                            data: yValues2
                        }]
                    },
                    options: {
                        title: {
                            display: true,
                            text: "Second Quarter"
                        }
                    }
                });
                new Chart("thirdquarter<?= $boat ?>", {
                    type: "pie",
                    data: {
                        labels: xValues3,
                        datasets: [{
                            backgroundColor: barColors,
                            data: yValues3
                        }]
                    },
                    options: {
                        title: {
                            display: true,
                            text: "Third Quarter"
                        }
                    }
                });
                new Chart("fourthquarter<?= $boat ?>", {
                    type: "pie",
                    data: {
                        labels: xValues4,
                        datasets: [{
                            backgroundColor: barColors,
                            data: yValues4
                        }]
                    },
                    options: {
                        title: {
                            display: true,
                            text: "Fourth Quarter"
                        }
                    }
                });
                new Chart("allquarter<?= $boat ?>", {
                    type: "pie",
                    data: {
                        labels: xValues5,
                        datasets: [{
                            backgroundColor: barColors,
                            data: yValues5
                        }]
                    },
                    options: {
                        title: {
                            display: true,
                            text: "Annual Commitment"
                        }
                    }
                });

                <?php }
                } ?>

                var xValuesusd = ["USD Total ($<?= number_format((float)$alltotalusd,2,'.',',') ?>)", "USD Paid ($<?= number_format((float)$alldepositusd,2,'.',',') ?>)"];
                var yValuesusd = [<?= number_format((float)($alltotalusd - $alldepositusd), 2, '.', '') ?>, <?= number_format((float)$alldepositusd, 2, '.', '') ?>];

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

                var xValuesaud = ["AUD Total ($<?= number_format((float)$alltotalaud,2,'.',',') ?>)", "AUD Paid ($<?= number_format((float)$alldepositaud,2,'.',',') ?>)"];
                var yValuesaud = [<?= number_format((float)($alltotalaud - $alldepositaud),2,'.',',') ?>, <?= number_format((float)$alldepositaud,2,'.',',') ?>];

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

                const xval = ["<?=date('F',strtotime('+1 month', strtotime($fromyear)))?>", "<?=date('F',strtotime('+2 month', strtotime($fromyear)))?>", "<?=date('F',strtotime('+3 month', strtotime($fromyear)))?>", "<?=date('F',strtotime('+4 month', strtotime($fromyear)))?>","<?=date('F',strtotime('+5 month', strtotime($fromyear)))?>","<?=date('F',strtotime('+6 month', strtotime($fromyear)))?>","<?=date('F',strtotime('+7 month', strtotime($fromyear)))?>", "<?=date('F',strtotime('+8 month', strtotime($fromyear)))?>","<?=date('F',strtotime('+9 month', strtotime($fromyear)))?>","<?=date('F',strtotime('+10 month', strtotime($fromyear)))?>","<?=date('F',strtotime('+11 month', strtotime($fromyear)))?>","<?=date('F',strtotime('+12 month', strtotime($fromyear)))?>","<?=date('F',strtotime('+1 month', strtotime($fromyear)))?>"];
                const heading = ["{{$product_name}} Orders", "Part Orders"]
                const boatorders = [{{$activated_orders[date('n',strtotime('+1 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+2 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+3 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+4 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+5 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+6 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+7 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+8 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+9 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+10 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+11 month', strtotime($fromyear)))]}}, {{$activated_orders[date('n',strtotime('+12 month', strtotime($fromyear)))]}}];

                const partorders = [{{$activated_parts[date('n',strtotime('+1 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+2 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+3 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+4 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+5 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+6 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+7 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+8 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+9 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+10 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+11 month', strtotime($fromyear)))]}}, {{$activated_parts[date('n',strtotime('+12 month', strtotime($fromyear)))]}}];
                new Chart("serviceoverview", {
                    type: "line",
                    data: {
                        labels: [["<?=date('F',strtotime('+1 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+1 month', strtotime($fromyear))) ?>"], ["<?=date('F',strtotime('+2 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+2 month', strtotime($fromyear))) ?>"], ["<?=date('F',strtotime('+3 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+3 month', strtotime($fromyear))) ?>"], ["<?=date('F',strtotime('+4 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+4 month', strtotime($fromyear))) ?>"], ["<?=date('F',strtotime('+5 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+5 month', strtotime($fromyear))) ?>"], ["<?=date('F',strtotime('+6 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+6 month', strtotime($fromyear))) ?>"], ["<?=date('F',strtotime('+7 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+7 month', strtotime($fromyear))) ?>"], ["<?=date('F',strtotime('+8 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+8 month', strtotime($fromyear))) ?>"], ["<?=date('F',strtotime('+9 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+9 month', strtotime($fromyear))) ?>"],["<?=date('F',strtotime('+10 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+10 month', strtotime($fromyear))) ?>"], ["<?=date('F',strtotime('+11 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+11 month', strtotime($fromyear))) ?>"],["<?=date('F',strtotime('+12 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+12 month', strtotime($fromyear))) ?>"],["<?=date('F',strtotime('+1 month', strtotime($fromyear)))?>", "<?= date('Y',strtotime('+13 month', strtotime($fromyear))) ?>"]],
                        datasets: [{
                            label: '{{$product_name}} Orders',
                            type: "bar",
                            data: boatorders,
                            backgroundColor: "#1a4d80",
                            fill: true,
                            color:"blue",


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


                });



            }
        </script>

        {{--  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>--}}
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
                    fetch(`/product/orders-stats?type=user&financial_year=${financialYear}`)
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
                                            label: 'Part Orders',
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
