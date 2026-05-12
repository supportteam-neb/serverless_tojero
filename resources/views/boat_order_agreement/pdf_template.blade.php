<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $agreement->title ?? 'Agreement Form' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
    body {
            margin:0px;
            font-family: 'Poppins', sans-serif;
    }
    strong {font-family: 'Poppins', sans-serif;}
    abbr {  font-family: Arial, sans-serif;}
    table {
        width: 100%;
            border-collapse: collapse;
    }
        .site-logos img {
            width: 150px;
        }

        .site-logos table, th, td {
            border-collapse: collapse;
            border: none;
            border: 1px solid white;
        }

        .font-big1 {
            font-size: 15px !important;
            line-height: 12px;
        }

        .font-small {
            font-size: 10px !important;
            /*color:#565555;*/
            color:#000;
        }
        .bill-inn-text  { line-height: 11px !important; font-size:11px; }
        .site-logos { line-height: 10px !important;  }
        .vin-text{ width:400px; margin-bottom:80px; }
        .vin-text span { float:right; }
        .in-wit { padding:50px 0; }
        .text-right { text-align:right; font-size:12px; }
        .text-center { text-align:center;  }
        .bill-tagline { font-size:14px; font-family: 'Poppins', sans-serif; padding:20px 0; }
        .sale-Agreement {font-family: font-family: 'Poppins', sans-serif;}
        .sale-Agreement p {font-family: 'Poppins', sans-serif;  line-height:1em; font-size: 12px;}
        .sale-Agreement h4 {font-size: 20px;font-family: 'Poppins', sans-serif; }
        .sale-Agreement h5 {font-size: 16px; padding: 0 0; margin:15px 0;font-family: 'Poppins', sans-serif;}
        .line { background:#8e8e8e; width:100%; height:1px; margin-top:20px;font-family: 'Poppins', sans-serif; }
        .points ul { margin:0; padding:0 10px; }
        .points li {
            list-style-type: disc;
            font-size: 12px;
            font-family: 'Poppins', sans-serif;
        }

        #boat-order-agreement h1 {
            color: #365f91;
            font-size: 10pt;
            margin-bottom: 10px;
            font-family: 'Poppins', sans-serif;
        }

        #boat-order-agreement h2 {
            font-size: 9pt;
            margin-top: 20px;
            margin-bottom: 5px;
            color: #4f81bd;
            font-family: 'Poppins', sans-serif;
        }
        .Signature-main { line-height:1.1em; }

        p {
            margin: 5px 0;
            font-size: 12px;
            font-family: 'Poppins', sans-serif;
            color: #000;
            line-height:1em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0px;
            margin-bottom: 20px;
        }

        .signature {
            margin-top: 40px;
        }

        .signature div {
            display: inline-block;
            width: 45%;
            text-align: center;
        }

        .placeholder {
            background: #fff3cd;
            border: 1px solid #ffecb5;
            padding: 2px 6px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
@php
    // PRODUCT LOGO HTML
    if (!empty($bucketimagelogo)) {
        $productLogo = '<img src="' . $bucketimagelogo . '" height="60">';
    } else {
        $productLogo = '<img src="' . public_path('img/img_1.png') . '" height="60">';
    }


@endphp

<div class="section">

    <div class="site-logos">
        <table style="width: 100%; margin-bottom:20px;" border="0">
            @if (isset($branding) && $branding != null)
                <tr>
                    {{-- <td>
                         @if(@$bucketimagelogo)
                             <p style="text-align: left;">
                                 <img src="{{ @$bucketimagelogo }}" alt="Tojero">
                             </p>
                         @else
                             <p style="text-align: left;">
                                 <img src="{{ public_path('img/img_1.png') }}" alt="Tojero" height="35" width="80">
                             </p>
                         @endif
                     </td>--}}
                    <td class="text-right">
                        <span class="font-big1">{{ @$branding->fullcompany }}</span><br>
                        <span class="font-big1">{{ @$branding->phone }}</span><br>
                        <span class="font-small">Remittance Address:</span><br>
                        <span class="font-small">{{ @$branding->company }}</span><br>
                        <span class="font-small">{{ @$branding->address }}</span><br>
                        <span class="font-small">{{ @$branding->abn_label ?? 'ABN' }} {{ @$branding->abn }}</span><br>
                    </td>
                </tr>

            @elseif(@$brand)
                <tr>
                    <td>
                        @if(@$bucketimagelogo)
                            <p style="text-align: left;">
                                <img src="{{ @$bucketimagelogo }}" alt="Tojero">
                            </p>
                        @else
                            <p style="text-align: left;">
                                <img src="{{ public_path('img/img_1.png') }}" alt="Tojero" height="35" width="80">
                            </p>
                        @endif
                    </td>
                    <td class="text-right">
                        <span class="font-big1">{{ @$brand->fullcompany }}</span><br>
                        <span class="font-big1">{{ @$brand->phone }}</span><br>
                        <span class="font-small">Remittance Address:</span><br>
                        <span class="font-small">{{ @$brand->company }}</span><br>
                        <span class="font-small">{{ @$brand->address }}</span><br>
                        <span class="font-small">ABN {{ @$brand->abn }}</span><br>
                    </td>
                </tr>

            @else
                <tr>
                    <td></td>
                    <td style="text-align: center;">
                        @if(@$bucketimagelogo)
                            <p><img src="{{ @$bucketimagelogo }}" alt="Tojero"></p>
                        @else
                            <p><img src="{{ public_path('img/img_1.png') }}" alt="Tojero" height="35" width="80"></p>
                        @endif
                    </td>
                    <td></td>
                </tr>
            @endif
        </table>

    </div>

    <div id="boat-order-agreement">

        @php
            // ✅ Build branding HTML block first
            if ($branding) {
                $brandingHtml = '

                    <td>
                        <span class="font-big1">' . e($branding->fullcompany) . '</span><br>
                        <span class="font-big1">' . e($branding->phone) . '</span><br>
                        <span class="font-small">Remittance Address:</span><br>
                        <span class="font-small">' . e($branding->company) . '</span><br>
                        <span class="font-small">' . e($branding->address) . '</span>
                    </td>';
                $buyer = $branding->fullcompany .', '. $branding->phone.', '. $branding->company.', '. $branding->address;
            } else {
                $brandingHtml = '<td>
                        <span class="font-big1">' . e($brand->fullcompany) . '</span><br>
                        <span class="font-big1">' . e($brand->phone) . '</span><br>
                        <span class="font-small">Remittance Address:</span><br>
                        <span class="font-small">' . e($brand->company) . '</span><br>
                        <span class="font-small">' . e($brand->address) . '</span>
                    </td>';
                 $buyer = $brand->fullcompany .', '. $brand->phone.', '. $brand->company.', '. $brand->address;
            }

            // ✅ Define placeholder replacements safely
            $replacements = [
                 '{product_logo}' => $productLogo,

                '{customer_name}' => $userType === 'customer' ? ($user->name ?? 'Customer') : '',
                '{dealer_name}'   => $userType === 'dealer' ? ($user->name ?? 'Dealer') : '',
                '{order_id}'      => $boatOrder->id ?? '',
                '{hull_id}'       => $boatOrder->hull_id ?? '',
                '{date}'          => now()->format('F d, Y'),
                '{branding}'      => $brandingHtml,
                '{make_model}'    => $boatOrder->mfg .' '. $boatOrder->model ?? '',
                '{trailer_vin}'   => $boatOrder->trailer_id ?? '',
                '{engine_number}' => $boatOrder->engine_no ?? '',
                '{year}'          => $boatOrder->year ?? '',
                '{abn}'           => $branding->abn ?? '',
                '{buyer}'         => $buyer ?? '',
                '{seller}'        => $seller ?? '',
            ];

            // ✅ Perform the replacements in the agreement HTML
            $html = str_replace(array_keys($replacements), array_values($replacements), $rawHtml);

        @endphp

        {!! $html !!}
    </div>
</div>
</body>
</html>
