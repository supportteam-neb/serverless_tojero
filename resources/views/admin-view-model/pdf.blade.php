<!doctype html>
<html>
<head>
    <title>PDF</title>
    <meta http-equiv="Content-Type" content="charset=utf-8"/>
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
            text-align: left;
        }

        .main-top td:nth-child(3) {
            text-align: left;
        }

        .main-top td:nth-child(4) {
            text-align: left;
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
                <span>{{$boatModules->fullcompany}}</span><br>
                <span>{{$boatModules->address}}</span><br>
                {{-- <span>Bomaderry, NSW 2541</span><br>--}}
                <span>{{$boatModules->phone}}</span>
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
                <span>Printed by: {{ $user->name }}</span><br>
                <span>{{ date('l, F j, Y') }}</span><br>
                <span>{{ date('h:i:s A') }}</span><br/>
                <span>&nbsp;</span>
            </td>
        </tr>
    </table>
</div>
<div class="main-top">
    <table style="width: 100%">
        <tr>
            <th style="background: #d8d8d8; color: #000;" colspan="5">Base Price</th>
        </tr>

        <tr>
            <td style="border: 1px solid #2d2e33;">{{ $boatYearModel }}</td>
            <td style="border: 1px solid #2d2e33;"></td>
            <td style="border: 1px solid #2d2e33;"></td>
            <td style="border: 1px solid #2d2e33;">${{ $boat_price->dealer_price }}</td>
            <td style="border: 1px solid #2d2e33;">${{ $boat_price->retail_price }}</td>

        </tr>
    </table>
    <table style="width: 100%">
        <thead>
        <tr>
            <th>Description</th>
            <th>Take%</th>
            <th style="text-align:left;">Part Number</th>
            <th style="text-align:left;">Dealer Price</th>
            <th style="text-align:left;">Retail Price</th>

        </tr>
        @foreach($bottom as $top)
            <?php //dump($top);dd(); ?>
            <tr>
                <th style="background: #d8d8d8; color: #000;"
                    colspan="5">{{ $top['name'] }}
                </th>
            </tr>
            @foreach($top['specs'] as $bottom)
                <?php
                $takePercentage = $bottom[ 'take_percent' ] * 100;
                $take = number_format((float)$takePercentage, 1, '.', '');
                $retail = number_format((float)$bottom[ 'retail_price' ], 2, '.', ',');
                $dealer = number_format((float)$bottom[ 'dealer_cost' ], 2, '.', ',');
                ?>
                <tr>
                    <td style="border: 1px solid #2d2e33;">{{ $bottom['description'] }}</td>
                    <td style="border: 1px solid #2d2e33;">{{ $take }}%</td>
                    <td style="border: 1px solid #2d2e33;">{{ $bottom['part_number'] }}</td>
                    <td style="border: 1px solid #2d2e33;">${{ $dealer }}</td>
                    <td style="border: 1px solid #2d2e33;">${{ $retail }}</td>

                </tr>
                @if(isset($bottom['trailer']) && !empty($bottom['trailer']))
                    @foreach($bottom['trailer'] as $f=> $first)

                        <tr><td>
                                <table style="width: 100%; min-width: 700px;padding:0 0px 0 20px;">
                        <tr style="background: #d8d8d8; color: #000; ">
                            <td colspan="5">{{ $first->name }}</td>
                        </tr>
                        @foreach($first->id as $s=>$second)
                            <?php
                            $takePercentageSecond = str_replace('%','',$second->take_percent);
                            $takeSecond = number_format((float)$takePercentageSecond, 1, '.', '');
                            $retailTrailer = number_format((float)$second->retail_price, 2, '.', ',');
                            $dealerTrailer = number_format((float)$second->dealer_cost, 2, '.', ',');
                            ?>
                            <tr>
                                <td style="border: 1px solid #2d2e33;">{{ $second->description }}</td>
                                <td style="border: 1px solid #2d2e33;">{{ $takeSecond }}%</td>
                                <td style="border: 1px solid #2d2e33;">{{ $second->part_number }}</td>
                                <td style="border: 1px solid #2d2e33;">${{ $dealerTrailer }}</td>
                                <td style="border: 1px solid #2d2e33;">${{ $retailTrailer }}</td>

                            </tr>
                        @endforeach
                                </table></td></tr>
                    @endforeach
                @endif
            @endforeach
        @endforeach
        </thead>
        <tbody>
        </tbody>
    </table>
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
