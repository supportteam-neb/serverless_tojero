<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap"
        rel="stylesheet">
    <title>{{ $title }}</title>
    <style>

        .nunito-sans-<uniquifier>  {
            font-family: "Nunito Sans", sans-serif !important;
            font-optical-sizing: auto;
            font-weight: < weight >;
            font-style: normal;
            font-variation-settings: "wdth" 100,
            "YTLC" 500;
        }

        #showcontent p {
            width: 100% !important;
            /* display: inherit !important*/;
            font-family: "Nunito Sans", sans-serif !important;
            font-size: 14PX;
            page-break-inside: avoid !important;
            break-inside: avoid;
            color: #858796;
            white-space: initial !important;
            text-align: left;
            line-height: 15px;
            clear: both !important;
            /*flex-direction: column;*/

        }

        #showcontent b, #showcontent strong {
            font-weight: bolder;
            color: #1a4d80;
            font-family: "Nunito Sans", sans-serif !important;
        }

        /*#showcontent img {
                    page-break-inside: avoid;
                    break-inside: avoid;
                    max-width: 600px !important;
                    height: auto !important;
                    width: auto !important;
                }
        */
        #showcontent .box {
            break-inside: avoid;
            font-family: "Nunito Sans", sans-serif;
            color: #1a4d80;
        }

        #showcontent .box img {
            width: 100% !important;
            height: auto !important;
            page-break-inside: avoid;
            break-inside: avoid;
            vertical-align: text-bottom;
            margin: 0 !important;
            padding: 0 !important;
        }

        #showcontent .box + p, #showcontent .box + div {
            page-break-before: always;
            color: #858796;
            font-family: "Nunito Sans", sans-serif !important;
            margin: 0 !important;
            padding: 0 !important;

        }

        /
        Optional: control paragraphs also

        /
        /* #showcontent p {
                    page-break-inside: avoid;
                    font-family: "Nunito Sans", sans-serif !important;
                    color:#858796;
        }
        */

        #showcontent h1 {
            page-break-after: avoid;
            color: #2162a3 !important;
            font-family: "Nunito Sans", sans-serif !important;
        }

        #myVid {
            display: inline-block !important;
        }

        #showcontent #myVid img {
        }

        #showcontent p:nth-child(2) {
            display: block;
            clear: both;

        }
    </style>


</head>
<body>

<div id="showcontent">
    <h1 style="color:#1a4d80; font-family: 'Nunito Sans', sans-serif !important;">{{ $title }}</h1>
    <div>{!! $content !!}</div>
</div>
</body>
</html>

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
