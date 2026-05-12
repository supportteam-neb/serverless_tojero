<!doctype html>
<html>
<head>
    <title>PDF</title>
    <meta http-equiv="Content-Type" content="charset=utf-8"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style type="text/css">
        @font-face {
            font-family: 'yourfont'; /
        src: url({{ storage_path('fonts/Roboto-Regular.ttf') }}) format('truetype');
            font-weight: 400;
            font-style: normal;

        }

        body {
            font-family: 'Poppins', sans-serif;

        }

        .main-top {
            margin: 0 0 30px;
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            color: #000;
            text-decoration: none;
            font-style: italic;

        }

        .main-top th {
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            text-align: left;
            font-style: italic;
            border-bottom: 1px solid #000;
        }

        .main-top td {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            line-height: 1em;
        }

        .main-top td:nth-child(n) {
            text-align: left;
        }

        .main-top td:nth-child(2) {
            text-align: right;
        }

        .main-top td:nth-child(3) {
            text-align: right;
        }

        .main-top td:nth-child(4) {
            text-align: right;
        }

        .top-header td {
            text-align: left;
            font-size: 12px;
        }

        .top-header td:nth-child(1) {
            text-align: left;
        }

        .top-header td:nth-child(2) {
            text-align: center;
        }

        .top-header td:nth-child(3) {
            text-align: right;
        }

        .top-header p {
            line-height: 1em;
        }

        .top-header span {
            line-height: 1em;
            font-size: 12px;
        }

        .top-header table {
            border: 1px solid #000;
            margin-bottom: 50px;
        }

        .main-top2 table {
            width: 100%;
            border-collapse: collapse;
        }

        .main-top2 td, .main-top2 th {
            border: 1px solid #ddd;
            padding: 0px;
        }

        .main-top2 th {
            font-family: 'Poppins', sans-serif;
            text-align: left;
            font-size: 12px;

        }


        .main-top2 td:nth-child(n) {
            text-align: left;
        }

        .main-top2 td:nth-child(2) {
            text-align: right;
        }

        .main-top2 td:nth-child(3) {
            text-align: right;
        }

        .main-top2 td:nth-child(4) {
            text-align: right;
        }

        .manuf-1 th {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            text-align: left;


        }

        .main-top2 td {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            line-height: 1em;
        }

        .manufacturer-tagline {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            text-align: left;
            font-style: italic;
            text-decoration: none;
            font-weight: bold;


        }


    </style>

</head>
<body>

<div class="top-header">


    <table style="width: 100%">
    <tr>
        <td>

            <span>{{ $parent->name }}</span><br>
            <span>Printed By: {{ $user->name }}</span><br>
            <span>{{ $user->phone }}</span>
        </td>
        <td>
            @if($bucketimagelogo)

                <p style="text-align: center"><img src="{{ $bucketimagelogo }}" class="" alt="Tojero" height="35px" width="80px"></p>

            @else
                <p style="text-align: center"><img src="{{ public_path('img/img_1.png') }}" class="" alt="Tojero" height="35px" width="80px"></p>
            @endif
            {{-- <p><img src="{{ public_path('img/img_1.png') }}" class="" alt="Hullplan" height="35px" width="80px"></p>--}}
        </td>
        <td>
            <span>{{ $user->address }}</span><br>
            <span>{{ $user->state }} <?php echo "$country->name($country->sortname)"; ?></span><br>
            <span>{{ $user->city }} {{ $user->zip }}</span><br>


        </td>

    </tr>
    </table>
</div>
<?php //dump($boat); ?>

{{--<h1 style=" text-align: center;">{{ $boat->mfg. ' ' . $boat->year.' '. $boat->model}}</h1>--}}

{{--<p style="font-size: 20px; margin-bottom: 20px"><u>Manufacturer Options</u></p>--}}


<div class="main-top">
    {{--    <p class="h3 text-center"><u>{{ $boat->mfg . ' ' . $boat->year.' '. $boat->model }}</u></p>--}}

    <?php
    ?>
    <?php
    if ($permission == 'retail_deliver') {
    $retail = $retailbaseper / 100;
    $boatPrice = $retail * $retail_price;
    $retailFinal = $boatPrice + $retail_price;
    $retailFinalPrice = number_format((float)$retailFinal, 2, '.', ',');

    $dealer = $baseper / 100;
    $dealerPrice = $dealer * $dealer_price;
    $dealerFinal = $dealerPrice + $dealer_price;
    $dealerFinalPrice = number_format((float)$dealerFinal, 2, '.', ',');
    ?>
    <table style="width: 100%">
        <thead>
        <tr>
            <th width="50%">Description</th>
            <th width="26%" style="">Part Number</th>
            <th width="12%" style="">Dealer Price</th>
            <th width="12%" style="">Retail Price</th>

        </tr>
        </thead>
        <tr>
            <th style="background: #d8d8d8; color: #000;"
                colspan="4">Base Price
            </th>
        </tr>
        <tr>
            <td style="border: 1px solid #2d2e33;" width="50%">{{ $boatYearModel }}</td>
            <td style="border: 1px solid #2d2e33;" width="26%"></td>
            <td style="text-align: right;border: 1px solid #2d2e33;" width="12%";>${{ $dealerFinalPrice }}</td>
            <td style="text-align: right;border: 1px solid #2d2e33;" width="12%">${{ $retailFinalPrice }}</td>

        </tr>
    </table>
    <br>
    <table style="width: 100%">
        <thead>
        <tr>
            <th width="50%">Description</th>
            <th width="26%" style="">Part Number</th>
            <th width="12%" style="">Dealer Price</th>
            <th width="12%" style="">Retail Price</th>

        </tr>
        </thead>
        <tbody>
        @foreach($bottom as $top)
            <?php //dump($top);dd();

                $enchinecheck = strpos($top['name'], "Engine");
                if ($enchinecheck == true) {

                    $retail = $retailengineper / 100;
                    $dealer = $engineper / 100;

                }else{
                    $retail = $retail_per / 100;
                    $dealer = $per / 100;


                }
                ?>
            <tr>
                <th style=" background: #d8d8d8; color: #000;"
                    colspan="4">{{ $top['name'] }}
                </th>
            </tr>
            @foreach($top['specs'] as $bottom)
                <?php
                $retailTotal = $retail * $bottom[ 'retail_price' ];
                $final = $retailTotal + $bottom[ 'retail_price' ];
                $retailParent = number_format((float)$final, 2, '.', ',');

                $dealerTotal = $dealer * $bottom[ 'dealer_cost' ];
                $dealerFinal = $dealerTotal + $bottom[ 'dealer_cost' ];
                $dealerParent = number_format((float)$dealerFinal, 2, '.', ',');
                ?>
                <tr>
                    <td width="50%" style="border: 1px solid #2d2e33;">{{ $bottom['description'] }}</td>
                    <td width="26%" style="border: 1px solid #2d2e33;text-align: left">{{ $bottom['part_number'] }}</td>
                    <td width="12%" style="border: 1px solid #2d2e33;text-align: right;">${{ $dealerParent }}</td>
                    <td width="12%" style="border: 1px solid #2d2e33;text-align: right;">${{ $retailParent }}</td>

                </tr>
                @if(isset($bottom['trailer']) && !empty($bottom['trailer']))
                    @foreach($bottom['trailer'] as $f=> $first)
                        <tr><td>
                                <table style="width: 100%; min-width: 700px;padding:0 0px 0 20px;">
                        <tr style="background: #d8d8d8; color: #000; ">
                            <td colspan="4">{{ $first->name }}</td>
                        </tr>
                        <?php ?>
                        @foreach($first->id as $s=>$second)
                            <?php
                            $retailTotal = $retail * (float)$second->retail_price;
                            $retailFinal = number_format((float)$retailTotal + (float)$second->retail_price, 2, '.', ',');

                            $dealerTotal = $dealer * (float)$second->dealer_cost;
                            $dealerFinal = number_format((float)$dealerTotal + (float)$second->dealer_cost, 2, '.', ',');
                            ?>
                            <tr>
                                <td width="50%" style="border: 1px solid #2d2e33;">{{ $second->description }}</td>
                                <td width="26%" style="border: 1px solid #2d2e33;text-align: left">{{ $second->part_number }}</td>
                                <td width="12%" style="text-align: right;border: 1px solid #2d2e33;">${{ $dealerFinal }}</td>
                                <td width="12%" style="text-align: right;border: 1px solid #2d2e33;">${{ $retailFinal }}</td>

                            </tr>
                        @endforeach
                                </table></td></tr>
                    @endforeach
                @endif
            @endforeach
        @endforeach
        </tbody>
    </table>
    <?php
    //dd();
    }

    elseif ($permission == 'retail_permission') {
    $retail = $retailbaseper / 100;
    $boatPrice = $retail * $price;
    $final = $boatPrice + $price;
    $finalPrice = number_format((float)$final, 2, '.', ',');
    ?>
    <table style="width: 100%">
        <thead>
        <tr>
            <th width="50%">Description</th>
            <th width="35%" style="">Part Number</th>
            <th width="15%" style="">Retail Price</th>

        </tr>
        </thead>
        <tr>
            <th style="background: #d8d8d8; color: #000;"
                colspan="3">Base Price
            </th>
        </tr>
        <tr>
            <td style="border: 1px solid #2d2e33;" width="50%">{{ $boatYearModel }}</td>
            <td style="border: 1px solid #2d2e33;" width="35%"></td>
            <td style="text-align: right;border: 1px solid #2d2e33;" width="15%">${{ $finalPrice }}</td>

        </tr>
    </table>
    <br>

    <table style="width: 100%">
        <thead>
        <tr>
            <th width="50%">Description</th>
            <th width="35%" style="">Part Number</th>
            <th width="15%" style="">Retail Price</th>

        </tr>
        </thead>
        <tbody>
        @foreach($bottom as $top)
            <?php //dump($top);dd();

                $enchinecheck = strpos($top['name'], "Engine");
                if ($enchinecheck == true) {

                    $retail = $retailengineper / 100;

                }else{
                    $retail = $retail_per / 100;


                }

                ?>
            <tr>
                <th style=" background: #d8d8d8; color: #000;"
                    colspan="3">{{ $top['name'] }}
                </th>
            </tr>
            @foreach($top['specs'] as $bottom)
                <?php

                $total = $retail * $bottom[ 'retail_price' ];
                $final = $total + $bottom[ 'retail_price' ];
                $parent = number_format((float)$final, 2, '.', '');
                ?>
                <tr>
                    <td width="50%" style="border: 1px solid #2d2e33;">{{ $bottom['description'] }}</td>
                    <td width="35%" style="text-align: left;border: 1px solid #2d2e33;">{{ $bottom['part_number'] }}</td>
                    <td width="15%" style="text-align: right;border: 1px solid #2d2e33;">${{ $parent }}</td>

                </tr>
                @if(isset($bottom['trailer']) && !empty($bottom['trailer']))
                    @foreach($bottom['trailer'] as $f=> $first)
                        <tr><td>
                                <table style="width: 100%; min-width: 700px;padding:0 0px 0 20px;">
                        <tr style="background: #d8d8d8; color: #000; ">
                            <td colspan="3">{{ $first->name }}</td>
                        </tr>
                        <?php ?>
                        @foreach($first->id as $s=>$second)
                            <?php
                            $total = $retail * (float)$second->retail_price;
                            $final = number_format((float)$total + (float)$second->retail_price, 2, '.', ',');
                            ?>
                            <tr>
                                <td width="50%" style="border: 1px solid #2d2e33;">{{ $second->description }}</td>
                                <td width="35%" style="text-align: left;border: 1px solid #2d2e33;">{{ $second->part_number }}</td>
                                <td width="15%" style="text-align: right;border: 1px solid #2d2e33;">${{ $final }}</td>

                            </tr>
                        @endforeach
                                </table></td></tr>
                    @endforeach

                @endif
            @endforeach

        @endforeach
        </tbody>
    </table>
    <?php
    }

    elseif ($permission == 'deliver_permission') {

        $retail = $baseper / 100;
        $boatPrice = $retail * $price;
        $final = $boatPrice + $price;
        $finalPrice = number_format((float)$final, 2, '.', ',');
    ?>
    {{--    background: #d8d8d8; color: #000;--}}
    <table style="width: 100%">
        <thead>
        <tr>
            <th width="50%">Description</th>
            <th width="35%" style="">Part Number</th>
            <th width="15%" style="">Dealer Price</th>

        </tr>
        </thead>
        <tr>
            <th style="background: #d8d8d8; color: #000;"
                colspan="3">Base Price
            </th>
        </tr>
        <tr>

            <td style="border: 1px solid #2d2e33;" width="50%">{{ $boatYearModel }}</td>
            <td style="border: 1px solid #2d2e33;" width="35%"></td>
            <td style="border: 1px solid #2d2e33;" width="15%">${{ $finalPrice }}</td>

        </tr>
    </table>
    <br>

    <table style="width: 100%">
        <thead>
        <tr>
            <th width="50%">Description</th>
            <th width="35%" style="">Part Number</th>
            <th width="15%" style="">Dealer Price</th>

        </tr>
        </thead>
        <tbody>
        @foreach($bottom as $top)
            <?php //dump($top);dd();

                $enchinecheck = strpos($top['name'], "Engine");
            if ($enchinecheck == true) {

                $retail = $engineper / 100;

            }else{
                $retail = $per / 100;


            }

 ?>
            <tr>
                <th style=" background: #d8d8d8; color: #000;"
                    colspan="3">{{ $top['name'] }}
                </th>
            </tr>
            @foreach($top['specs'] as $bottom)
                <?php

                $total = $retail * $bottom[ 'dealer_cost' ];
                $final = $total + $bottom[ 'dealer_cost' ];
                $parent = number_format((float)$final, 2, '.', ',');
                ?>
                <tr>
                    <td width="50%" style="border: 1px solid #2d2e33;">{{ $bottom['description'] }}</td>
                    <td width="35%" style="border: 1px solid #2d2e33;text-align: left;">{{ $bottom['part_number'] }}</td>
                    <td width="15%" style="border: 1px solid #2d2e33;">${{ $parent }}</td>

                </tr>
                @if(isset($bottom['trailer']) && !empty($bottom['trailer']))
                    @foreach($bottom['trailer'] as $f=> $first)

                        <tr><td>
                                <table style="width: 100%; min-width: 700px;padding:0 0px 0 20px;">
                        <tr style="background: #d8d8d8; color: #000; ">
                            <td colspan="3">{{ $first->name }}</td>
                        </tr>
                        <?php ?>
                        @foreach($first->id as $s=>$second)
                            <?php
                            $total = $retail * (float)$second->dealer_cost;
                            $final = number_format((float)$total + (float)$second->dealer_cost, 2, '.', ',');
                            ?>
                            <tr>
                                <td width="50%" style="border: 1px solid #2d2e33;">{{ $second->description }}</td>
                                <td width="35%" style="border: 1px solid #2d2e33;text-align: left;">{{ $second->part_number }}</td>
                                <td width="15%" style="border: 1px solid #2d2e33;">${{ $final }}</td>

                            </tr>
                        @endforeach
                                </table></td></tr>
                    @endforeach

                @endif
            @endforeach

        @endforeach
        </tbody>
    </table>
    <?php
    }
    ?>

</div>

<script type="text/php">
    if ( isset($pdf) ) {
        // OLD
        // $font = Font_Metrics::get_font("helvetica", "bold");
        // $pdf->page_text(72, 18, "{PAGE_NUM} of {PAGE_COUNT}", $font, 6, array(255,0,0));
        // v.0.7.0 and greater
        $x = 430;
        $y = 820;
        $text = date('l, F j, Y h:i:s A');
        $font = $fontMetrics->get_font("helvetica", "normal");
        $size = 8;
        $color = array('black',0,0);
        $word_space = 0.0;  //  default
        $char_space = 0.0;  //  default
        $angle = 0.0;   //  default
        $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
    }
</script>
</body>

</html>
