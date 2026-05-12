@extends('layoutmaster.app')
@section('title')
    {{ 'Dashboard' }}
@endsection
@section('content')

    <style type="text/css">

        .back_button {
            color: #fff;
            background-color: #4e73df;
            border-color: #4e73df;
            position: absolute;
            float: right;
            margin: 2px auto;

        }

        li.nav-item.back {
            /* display: block; */
            right: 82px;
            /* width: 300px; */
            position: absolute;
        }

        /* Float four columns side by side */
        .column {
            float: left;
            width: 25%;
            padding: 10px 10px;
        }

        /* Remove extra left and right margins, due to padding */
        .row {
            margin: 0 -5px;
        }

        /* Clear floats after the columns */
        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        /* Responsive columns */
        @media screen and (max-width: 600px) {
            .column {
                width: 100%;
                display: block;
                margin-bottom: 20px;
            }
        }

        /* Style the counter cards */
        .card {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            padding: 16px;

            background-color: white;
        }

        i:hover {
            cursor: pointer;
        }
    </style>
    <div class="card">

        <!--        <div class="card-header">


                </div>-->

        <div class="card-body">

            <div class="justify-content-center">


            </div>
        </div>


    </div>

    @push('style')
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
        <style>
            .col-md-6.dashboard-box1 h2 {
                font-size: 22px;
                border-bottom: 1px solid #ccc;
                padding-bottom: 15px;
                margin-bottom: 0px;
                padding-left: 10px;
                margin: 0 0px;
                font-weight: bold;
                background: #fff;
                border-radius: 8px 8px 0 0;
                padding-top: 10px;
            }

            .col-md-6.dashboard-box1 .activity-box-main {
                height: 386px;
            }

            #dashboard-main {
                padding-top: 40px;
            }

            .col-md-6.dashboard-box1 {
                height: 100%;
                margin-bottom: 40px !important;
                margin-top: 0px !important;
            }

            .chart-box.payment {
                height: 386px;
            }

            .col-md-6.dashboard-box {
                flex: 0 0 50%;
                max-width: 50%;
                margin: 20px 0px;
                height: 536px;
                border-radius: 8px;
                position: relative;
                margin-top: 0px !important;
                margin-bottom: 40px !important;
                height: 100%;
            }

            .col-md-6.dashboard-box h2 {
                font-size: 22px;
                border-bottom: 1px solid #ccc;
                padding-bottom: 15px;
                margin-bottom: 0px;
                padding-left: 10px;
                margin: 0 0px;
                font-weight: bold;
                background: #fff;
                border-radius: 8px 8px 0 0;
                padding-top: 10px;
            }

            .payment-progress {
                background: #fff;
                border-radius: 8px;
                padding: 15px 0px;
                box-shadow: 5px 5px 5px #efefef;
            }

            img {
                vertical-align: middle;
                border-style: none;
                width: 100%;
            }

            #addresscolumns a {
                padding: 14px 20px;
                border-radius: 0;
                background: #1a4d80 !important;
                color: #fff;
                transition: ;
                text-transform: uppercase;
                font-size: 17px;
                margin: 0 0 !important;
                border-radius: 8px;
            }

            .bill-box {
                width: 50%;
                float: left;
                border-right: 1px solid #ccc;
                padding: 20px 20px;
                border-bottom: 1px solid #ccc;
                font-size: 22px;

            }

            .billing-box {
                background: #fff;
                border-radius: 8px;
                display: inline-table;
                width: 100%;
                height: 100%;
                padding: 15px 0px;
                box-shadow: 5px 5px 5px #efefef;
            }

            .billing-box h2 {
                font-size: 22px;
                border-bottom: 1px solid #ccc;
                padding-bottom: 10px;
                margin-bottom: 0px;
                padding-left: 10px;
                margin: 0 0px;
                font-weight: bold;
            }

            .billing-inner abbr {
                color: #808184;
                font-size: 15px;
            }

            .activity-box-main {
                background: #fff;
                border-radius: 0 0 8px 8px;
                display: ;
                width: 100%;
                height: 386px;
                padding: 15px 10px;
                overflow-y: scroll;
                box-shadow: 5px 5px 5px #efefef;
            }

            .activity-box-main h2 {
                font-size: 22px;
                border-bottom: 1px solid #ccc;
                padding-bottom: 10px;
                margin-bottom: 20px;
            }

            .latest-newsbox {
                background: #fff;
                border-radius: 0 0 8px 8px;
                width: 100%;
                padding: 15px 10px;
                height: 450px;
                overflow-y: scroll !important;
                box-shadow: 5px 5px 5px #efefef;
            }

            .latest-newsbox h2 {
                font-size: 22px;
                border-bottom: 1px solid #ccc;
                padding-bottom: 10px;
                margin-bottom: 20px;
            }

            .activity-box p {
                margin: 2px 0;
                color: #000;
            }

            .activity-box {
                border-bottom: 1px solid #ccc;
                margin-bottom: 10px;
                padding-bottom: 10px;
            }

            .bill-box.bill1 {
                border-right: none;
            }

            .bill-box.bill2 {
                border-bottom: none;
            }

            .bill-box.bill3 {
                border-bottom: none;
                border-right: none;
            }

            #addresscolumns .card {
                box-shadow: none !important;
                padding: 0px;
                background-color: none !important;
            }

            .dashboard-news b {
                float: left;
                text-align: center;
                color: #000;
            }

            .dashboard-news abbr {
                float: left;
                width: 80%;
                margin-left: 10px;
                color: #528bb4;
            }

            .dashboard-news ul {
                margin: 0;
                padding: 0;
            }

            .dashboard-news li {
                margin: 0;
                padding: 10px;
                list-style: none;
                border-bottom: 1px solid #ccc;
                display: inline-block;
                width: 100%;
            }

            .chart1 h2 {
                font-size: 22px !important;
                padding-bottom: 15px;
            }

            .chart2 h2 {
                font-size: 22px !important;
                padding-bottom: 15px;
            }

            .chart3 h2 {
                font-size: 22px !important;
                padding-bottom: 15px;
            }

            .payment-progress {
                background: #fff;
                border-radius: 8px;
                display: inline-table;
                width: 100%;
                height: 100%;
                padding: 0px 0px;
            }

            .payment-progress h2 {
                font-size: 22px;
                border-bottom: 1px solid #ccc;
                padding-bottom: 10px;
                margin-bottom: 20px;
                padding: 0px 10px 10px;
                margin: 0 0px;
                font-weight: bold;
            }

            .chart1 {
                background: #fff;
                box-shadow: 5px 5px 5px #efefef;
                border-radius: 8px;
                margin-bottom: 20px;
                padding-bottom: 20px;
            }

            .chart1 h2 {
                font-size: 22px;
                padding: 20px 10px 10px;
                border-bottom: 1px solid #ccc;
                font-weight: bold;
            }

            .chart2 {
                background: #fff;
                box-shadow: 5px 5px 5px #efefef;
                border-radius: 8px;
            }

            .chart2 h2 {
                font-size: 22px;
                padding: 20px 10px 10px;
                border-bottom: 1px solid #ccc;
                font-weight: bold;
            }

            .refresh-icon {
                width: 25px;
                float: right;
                position: relative;
                top: -50px;
            }

            .refresh-img {
                width: 21px;
                position: absolute;
                top: 13px;
                right: 10px;
            }

            #chart-main1 {
                padding-top: 30px;
            }

            @media only screen and (max-width: 1200px) {
                .col-md-6.dashboard-box1 {
                    flex: inherit;
                    max-width: inherit;
                    margin: 20px 10px;

                    border-radius: 8px;
                }

                .col-md-6.dashboard-box {
                    flex: inherit;
                    max-width: inherit;
                    margin: 20px 10px;
                    border-radius: 8px;
                }
            }

            @media only screen and (max-width: 450px) {
                .chart-box.payment {
                    height: auto;
                    padding-bottom: 20px;
                }

                #addresscolumns .col-md-3 {
                    height: 64px;
                }

                .chart1 {
                    background: #fff;
                    box-shadow: 5px 5px 5px #efefef;
                    border-radius: 8px;
                    margin-bottom: 20px;
                    padding-bottom: 20px;
                }

                .col-md-6.dashboard-box1 {
                    flex: inherit;
                    max-width: inherit;
                    margin: 0px 10px;
                    border-radius: 8px;
                }

                .col-md-6.dashboard-box {
                    flex: inherit;
                    max-width: inherit;
                    margin: 0px 10px;
                    border-radius: 8px;
                }

                .col-md-6.dashboard-box {
                    margin-top: 10px !important;
                }

                #addresscolumns .card {
                    height: 30px !important;
                }

                #addresscolumns a {
                    padding: 15px 10px;
                    border-radius: 0;
                    background: #000;
                    color: #fff;
                    transition: ;
                    text-transform: uppercase;
                    font-size: 16px;
                    margin: 0 0 !important;
                }

                .col-md-6.dashboard-box h2 {
                    font-size: 16px;
                }

                .col-md-6.dashboard-box1 h2 {
                    font-size: 16px;
                }

                .refresh-img {
                    width: 21px;
                    position: absolute;
                    top: 13px;
                    right: 12px;
                }

                .col-md-6.dashboard-box1 {
                    margin: 20px auto;
                }

                #dashboard-main {
                    padding-top: 10px;
                }
            }

            .canvasjs-chart-credit {
                display: none !important;
            }

            #addresscolumns .dropdown-menu.show .dropdown-item.btn.btn-outline-dark {
                border-radius: 0 !important;
                background: #fff !important;
                color: #2e2f37 !important;
                font-size: 16px !important;
                margin: 0px 0 0px !important;
                padding: 5px 0;
                border: 1px solid #fff !important;
                text-transform: none;
            }

            #addresscolumns .dropdown-menu.show .dropdown-item.btn.btn-outline-dark:hover {
                background: #eaecf4 !important;
                color: #000 !important;

            }

            .dropdown.show .dropdown-menu.show {
                border: 1px solid #2162a3;
                background: transparent;
            }

            .chart1 .row {
                margin-left: 35px;
            }

            @media screen and (max-width: 1250px) {
                .chart1 .col-md-2 {
                    margin-right: 10px !important;
                }
            }

            @media screen and (max-width: 810px) {
                .chart1 .col-md-2 {
                    margin-right: 10px !important;
                    margin-left: 10px !important;
                }

                #addresscolumns a {
                    padding: 20px 10px;
                    font-size: 14px;
                }

                #addresscolumns .card {
                    box-shadow: none !important;
                    padding: 0px;
                    background-color: none !important;
                    height: 28px !important;
                }
            }

            @media screen and (max-width: 600px) {
                .chart1 .col-md-2 {
                    margin-right: 20px !important;
                    margin-left: 20px !important;
                }

                .chart1 .row {
                    margin-left: 15px;
                }

                .chart1 h2 {
                    font-size: 16px !important;
                }

                #chart-main3 .container.py-4 {
                    padding-left: 0 !important;
                }
            }


            .payment-progress .chart-box .row {
                margin: 0 18% !important;
                width: 100% !important;
            }

            #addresscolumns .card {
                height: 90px !important;
            }

            @media screen and (max-width: 600px) {


                .payment-progress .chart-box .row {
                    margin: 0 0 !important;
                    width: 100% !important;
                }
            }

        </style>
    @endpush
    @push('scripts')


    @endpush
@endsection
