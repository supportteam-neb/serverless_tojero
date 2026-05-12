@extends('layouts.app')
@section('title', 'Edit Boat Quote')
@section('content')
    <div class="container edit-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <style type="text/css">

                #dealer_cost:focus {
                    box-shadow: none !important;
                }

               /* #dealer_column {
                    border-bottom: 1px solid #fff !important;
                    border-left: 1px solid #fff !important;
                    border-right: 1px solid #fff !important;
                    border-top: 1px solid #e3e6f0 !important;
                    margin-top: -1px !important;
                }*/

                #dealer_cost {
                    height: auto !important;
                    width: auto !important;
                    margin: 10px 0;
                }

                .invoice_items tr {
                    border-style: hidden;
                }

                .invoice_items tr {
                    /*border-style: solid;*/
                    border-left: 1px solid #e3e6f0 !important;
                    border-right: 1px solid #e3e6f0 !important;
                    /*border-top: none !important;*/
                    /*border-bottom: none !important;*/
                }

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

                .overlay {
                    position: fixed;
                    top: 0;
                    bottom: 0;
                    left: 0;
                    right: 0;
                    background: rgba(0, 0, 0, 0.7);
                    transition: opacity 500ms;
                    visibility: hidden;
                    opacity: 0;
                }

                .overlay:target {
                    visibility: visible;
                    opacity: 1;
                }

                .popup {
                    margin: 150px auto;
                    padding: 20px;
                    background: red;
                    border-radius: 5px;
                    width: 50%;
                    height: 325px;
                    position: relative;
                    transition: all 5s ease-in-out;
                }

                .popup h2 {
                    /*margin-top: 0;*/
                    color: white;
                    font-family: Tahoma, Arial, sans-serif;
                }

                .popup .close {
                    position: absolute;
                    top: 250px;
                    left: 300px;
                    transition: all 200ms;
                    font-size: 30px;
                    font-weight: bold;
                    text-decoration: none;
                    color: white;
                }

                .popup .close:hover {
                    color: #06D85F;
                }

                .popup .content {
                    max-height: 30%;
                    /*overflow: auto;*/
                    color: white;
                    text-decoration-color: red;
                }

                @media screen and (max-width: 700px) {

                    .popup {
                        width: 100%;
                    }
                }

                /*#invoice .invoice_items td:nth-of-type(1) {*/
                /*    border-left: 1px solid #e3e6f0 !important;*/
                /*    display: flow-root list-item;*/
                /*    width: 100% !important;*/
                /*    height: 31px !important;*/
                /*    list-style: none;*/
                /*    border-bottom: 1px solid #fff !important;*/
                /*    border-top: 1px solid #fff !important;*/
                /*    border-right: 1px solid #fff !important;*/
                /*}*/

                #marketplacemedia strong {
                    font-size: 18px;
                    color: #2162a3;
                }

                #update-marketprice {
                    margin-top: 0px;
                    padding: 4px 20px;
                    border: 1px solid #46a546 !important;
                }
            </style>

            <div class="card">
                <div class="card-header">
                    {{--Edit Boat Orders
                    <span class="float-right">
                        <a class="btn btn-primary" href="{{ route('boat-orders.index') }}">Back</a>
                     </span>--}}
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true">
                                Edit {{$product_name}} Quote ID: QO{{$data->order_id}}
                                : {{ $data->mfg. ' '.$data->year.' '. $data->model }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="generalnotes-tab" data-toggle="tab" href="#generalnotes" role="tab"
                               aria-controls="generalnotes" aria-selected="false">General Notes</a>
                        </li>


                        <li class="nav-item back float-right1">
                            <a id="pdfdownload" style="cursor: pointer;" title="PDF" href="{{ url("/product-orders/".$data->order_id."/pdfquote") }}" class="btn btn-primary ">Download PDF</a>
                            <a id="convert_to_invoice" class="btn btn-primary green-btn" style="cursor: pointer;" title="Convert to Order">Convert to Order</a>
                            <a onclick="history.go(-1); return false;" class="btn btn-primary  black-btn btn-main">Back</a>
                        </li>

                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <button class="scroll1" onclick="tobottom()"><i class="fa fa-angle-down"></i></button>
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab" style="clear: both;">
                            <form enctype="multipart/form-data" class="form-post" method="post" name=""
                                  action="{{ route('product-quote.updatequote',["id" => $data->order_id]) }}" id="formboat">
                                {{ method_field('POST') }}
                                @csrf
                                <input type="hidden" value="{{ $m_id }}" name="model_id">
                                <input type="hidden" value="{{ $data->mfg }}" name="idBoats">
                                <input type="hidden" value="{{ $data->mfg_status }}" name="mfg_status">
                                <div class="row">
                                    <div class="col-md-4">
                                        <b>Brand</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="{{ $data->mfg }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <b>Year</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="{{ $data->year }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <b>Model</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="{{ $data->model }}" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <?php
                                    $disabled = '';

                                    ?>
                                    <div class="col-md-4">
                                        <b>Unique ID</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="{{ $data->unique_id }}"
                                                   name="unique_id" required {{$disabled}}>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <b>PO #</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="{{ $data->po }}"
                                                   name="po" {{$disabled}}>
                                        </div>
                                    </div>
                                    @if(in_array('dealer-price',$allowedpermissions))
                                        <div class="col-md-3">

                                            <div class="">
                                                <b>DC</b> <input type="checkbox" class="" value=""
                                                                 name="dealer_cost" id="dealer_cost">

                                                <b>Only DC</b> <input  type="checkbox" class="" value="" name="onlydealer_cost" id="onlydealer_cost">

                                            </div>
                                        </div>
                                    @endif
                                </div>


                                <table class="table table-bordered table-hove table-form" style="width: 100%">
                                    <thead>

                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td width="6%"></td>
                                        <td width="64%"></td>
                                        <td width="14%"></td>
                                        <td width="6%"></td>
                                        <td width="100%" style="display: none" id="dealer_column"><b>Dealer
                                                Price</b></td>
                                        <td width="6%" id="oldretail_column"><strong>Retail Price</strong></td>


                                    </tr>

                                    <tr>
                                        <td width="6%"></td>
                                        <td  class="order-text"><abbr>{{$product_name}} Base </abbr><b></b></td>

                                        <td width="14%"></td>
                                        <td width="6%"></td>
                                        <td  class="text-right" id="dealer_column"
                                             style="display: none;">
                                            ${{number_format((float)$basedealerprice,2,'.',',')}}</td>
                                        <td width="6%" class="text-right" id="oldretail_column"
                                        >${{number_format((float)$baseretailprice,2,'.',',')}}</td>

                                    </tr>
                                    <tr>
                                        <td width="6%"></td>
                                        <td  class="order-text"><abbr>Boat Manufacturer Options </abbr><b></b></td>

                                        <td width="14%"></td>
                                        <td width="6%"></td>
                                        <td  class="text-right" id="dealer_column"
                                             style="display: none;">
                                            ${{number_format((float)$mandealerprice,2,'.',',')}}</td>
                                        <td width="6%" class="text-right" id="oldretail_column"
                                        >${{number_format((float)$manretailprice,2,'.',',')}}</td>

                                    </tr>
                                    <tr>
                                        <td width="6%"></td>
                                        <td  class="order-text"><abbr>Misc Options </abbr><b></b></td>

                                        <td width="14%"></td>
                                        <td width="6%"></td>
                                        <td  class="text-right" id="dealer_column"
                                             style="display: none;">
                                        </td>
                                        <td width="6%" class="text-right" id="oldretail_column"
                                        >${{number_format((float)$boatitemstotal,2,'.',',')}}</td>

                                    </tr>

                                    <tr>
                                        <td width="6%"></td>
                                        <td  class="order-text"><abbr>Total </abbr><b></b></td>

                                        <td width="14%"></td>
                                        <td width="6%"></td>
                                        <td  class="text-right" id="dealer_column"
                                             style="display: none;">
                                            ${{number_format((float)($basedealerprice+$mandealerprice),2,'.',',')}}
                                        </td>
                                        <td width="6%" class="text-right" id="oldretail_column"
                                        >${{number_format((float)($baseretailprice+$manretailprice+$boatitemstotal),2,'.',',')}}</td>

                                    </tr>
                                    </tbody>

                                </table>
                                <?php

                                if ($data->mfg_status != 'Ordered' && $data->mfg_status != 'Ordered (A)') { ?>
                                <div class="table-responsive">
                                    <table class="table table-hover" id="order">
                                        @php

                                            $percent = $percentage;
                                            $retailpercent = $userretailpercentage;
                                        @endphp
                                        @foreach($formoptions as $points)
                                            @php

                                                $show_model_clip_images = '';
                                                if($points['imagescount'] > 0)
                                                {
                                                $show_model_clip_images = '<span><a id="show-image-model-slider" data-item-id="'.$points['id'].'" style="margin: 0 auto;display: inline;cursor: pointer;margin-left:20px;color:white;" ><i class="fas fa-paperclip"></i></a></span>';
                                                }
                                            @endphp
                                            <thead class="thead-dark">
                                            <tr>
                                                <th id="header_{{ $points['id'] }}"
                                                    colspan="6">{{ $points['name'] }} <?php echo htmlspecialchars_decode($show_model_clip_images) ?></th>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td><strong>Description</strong></td>
                                                <td><strong>Part Number</strong></td>
                                                <td><strong>Take%</strong></td>
                                                <td style="display: none" id="dealer_column"><b>Dealer
                                                        Price</b></td>
                                                <td id="oldretail_column"><strong>Retail Price</strong></td>


                                            </tr>

                                                <?php $specs = $points[ 'specs' ]; $normal = array_flip($userselectedoptions);  $filtered = array_filter($specs,
                                                function ($el) use ($normal) {
                                                    return isset($normal[ $el->id ]);
                                                }); ?>
                                                <?php
                                                //dump($specs);
                                                //$nor = array_flip($userselectedoptions);
                                                //dd($filtered);

                                                ?>
                                            @foreach($specs as $desc)

                                                @php
                                                    $show_clip_images = '';
                                                         if($desc->imagescount > 0)
                                                         {
                                                             $show_clip_images = '<span style="float: right"><a id="show-image-slider" data-item-id="'.$desc->id.'" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>';
                                                         }
                                                             $model_option_id = $desc->id;
                                                             if($parent_model_options_id == $model_option_id){

                                                                 $desc->dealer_cost = (float)$desc->dealer_cost;

                                                                  $dealer = ($userpercentage / 100) * (float)$desc->dealer_cost;
                                                                 $dealerPercent = ($dealer) + (float)($desc->dealer_cost) + $child_price;


                                                                  $retail = ($userretailpercentage / 100) * (float)$desc->retail_price;
                                                                 $retailPercent = ($retail) + (float)($desc->retail_price) + $child_retail_price;
                                                             }else{

                                                                  $enchinecheck = strpos($points[ 'name' ], "Engine");
                                                         if ($enchinecheck == true) {

                                                               $dealer = ($engineper / 100) * (float)$desc->dealer_cost;
                                                                 $dealerPercent = ($dealer) + (float)($desc->dealer_cost);

                                                                   $retail = ($retailengineper / 100) * (float)$desc->retail_price;
                                                                 $retailPercent = ($retail) + (float)($desc->retail_price);
                                                         } else{

                                                                 $dealer = ($userpercentage / 100) * (float)$desc->dealer_cost;
                                                                 $dealerPercent = ($dealer) + (float)($desc->dealer_cost);

                                                                   $retail = ($retailpercent / 100) * (float)$desc->retail_price;
                                                                 $retailPercent = ($retail) + (float)($desc->retail_price);

                                                             }
                                                             }
                                                                 $takePercent = ((float)$desc->take_percent * 100);



                                                @endphp


                                                    <?php
                                                    $mustSelect = "Must Select 1";
                                                    $select1Or0 = "Select 0 or 1";
                                                    $select0OrMore = "Select 0 or more";
                                                    $selectAtLeastOne = 'Must Select at least 1';
                                                    $mustSelectAll = 'Must Select All';
                                                    $childtrailers = "Manufacturer Options for Trailer (Must Select 1)";
                                                    $child_product = "";
                                                    $viewchild = "";

                                                    $position1 = strpos($points[ 'name' ], $mustSelect);
                                                if ($position1 == true) {

                                                    if (strpos($points[ 'name' ], $childtrailers) !== false) {

                                                        $child_product = '<a href="#" id="add-item-new" data-item-id="' . $desc->id . '" title="View/Edit Child Order" class="' . $points[ 'id' ] . '"><i style="font-size:24px" class="fa">&#xf013;</i></a>';
                                                        /*if (strpos($desc->description, 'No Trailer') === false &&  $child_order == 1) {*/
                                                        if (strpos($desc->description, 'No Trailer') === false) {

                                                            $viewchild = '<span style="float: right">' . $child_product . '</span>';
                                                        }

                                                    }

                                                    ?>
                                                <tr class="data-row" id="{{$desc->id}}">
                                                    <td width="4%">
                                                        <input @if(count($filtered) == 0) required
                                                               @endif data-id="{{ $points['id'] }}" type="checkbox"
                                                               class="check_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if((is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) || $parent_model_options_id == $model_option_id) checked
                                                            @endif >
                                                    </td>
                                                    <td width="64%">{{ $desc->description  }} <?php echo htmlspecialchars_decode($show_clip_images) ?><?php echo htmlspecialchars_decode($viewchild) ?> @if(!empty($desc->solid_color))
                                                            <span  class="colorsolid" style="background-color:{{ $desc->solid_color }};" data-color="{{ $desc->description }}"></span>
                                                        @endif</td>
                                                    <td width="14%">{{ $desc->part_number }}</td>
                                                    <td width="6%">{{ round($takePercent, 1) }}</td>

                                                    <td width="100%" class="text-right" id="dealer_column"
                                                        style="display: none;border: 1px solid #2d2e33">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td width="6%" class="text-right" id="oldretail_column"
                                                    >${{number_format((float)$retailPercent,2,'.',',')}}</td>
                                                    <!--                                                <td class="text-right"
                                                    id="trailer_{{$desc->id}}">{{--{{ '$'.$retailsPercent }}--}}</td>-->

                                                </tr>
                                                    <?php
                                                }
                                                    $position2 = strpos($points[ 'name' ], $select1Or0);
                                                if ($position2 == true) {
                                                    ?>
                                                <tr>
                                                    <td width="4%">
                                                        <input type="checkbox" class="check1or0_{{$points['id']}}"
                                                               id="{{$desc->id}}"
                                                               value="{{$desc->id}}" name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked
                                                            @endif >
                                                    </td>
                                                    <td width="64%">{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?> @if(!empty($desc->solid_color))
                                                            <span  class="colorsolid" style="background-color:{{ $desc->solid_color }};" data-color="{{ $desc->description }}"></span>
                                                        @endif</td>
                                                    <td width="14%">{{ $desc->part_number }}</td>
                                                    <td width="6%">{{ round($takePercent, 1) }}</td>

                                                    <td width="100%" class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td width="6%" class="text-right" id="oldretail_column">
                                                        ${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                                </tr>
                                                    <?php
                                                }
                                                    $position3 = strpos($points[ 'name' ], $select0OrMore);
                                                if ($position3 == true) {
                                                    ?>
                                                <tr>
                                                    <td width="4%">
                                                        <input type="checkbox" class="check0ormore_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked
                                                            @endif >
                                                    </td>
                                                    <td width="64%">{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?> @if(!empty($desc->solid_color))
                                                            <span  class="colorsolid" style="background-color:{{ $desc->solid_color }};" data-color="{{ $desc->description }}"></span>
                                                        @endif</td>
                                                    <td width="14%">{{ $desc->part_number }}</td>
                                                    <td width="6%">{{ round($takePercent, 1) }}</td>

                                                    <td width="100%" class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td width="6%" class="text-right" id="oldretail_column"
                                                    >${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                                </tr>
                                                    <?php
                                                }
                                                    $position4 = strpos($points[ 'name' ], $selectAtLeastOne);
                                                if ($position4 == true) {
                                                    ?>
                                                <tr>
                                                    <td width="4%">
                                                        <input @if(count($filtered) == 0) required
                                                               @endif type="checkbox"
                                                               class="checkAtLeastOne_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked
                                                            @endif >
                                                    </td>
                                                    <td width="64%">{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?> @if(!empty($desc->solid_color))
                                                            <span  class="colorsolid" style="background-color:{{ $desc->solid_color }};" data-color="{{ $desc->description }}"></span>
                                                        @endif</td>
                                                    <td width="14%">{{ $desc->part_number }}</td>
                                                    <td width="6%">{{ round($takePercent, 1) }}</td>

                                                    <td width="100%" class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td width="6%" class="text-right" id="oldretail_column"
                                                    >${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                                </tr>
                                                    <?php
                                                }
                                                    $position5 = strpos($points[ 'name' ], $mustSelectAll);
                                                if ($position5 == true) {
                                                    ?>
                                                <tr>
                                                    <td width="4%">
                                                        <input type="checkbox"
                                                               class="checkSelectAll_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked
                                                               @else required @endif >
                                                    </td>
                                                    <td width="64%">{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?> @if(!empty($desc->solid_color))
                                                            <span  class="colorsolid" style="background-color:{{ $desc->solid_color }};" data-color="{{ $desc->description }}"></span>
                                                        @endif</td>
                                                    <td width="14%">{{ $desc->part_number }}</td>
                                                    <td width="6%">{{ round($takePercent, 1) }}</td>

                                                    <td width="100%" class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td width="6%" class="text-right" id="oldretail_column"
                                                    >${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                                </tr>
                                                    <?php
                                                }
                                                    ?>

                                            @endforeach
                                            @endforeach
                                            {{--                                </table>--}}
                                            {{--                                <table class="table table-bordered table-hover" id="boat_custom_items">--}}
                                            <thead class="thead-dark">
                                            <tr>
                                                <th colspan="4"
                                                    style="background-color: transparent !important; color: #ffffff;height: 15px;border: none !important;"
                                                    height="15px"></th>
                                            </tr>
                                            <tr>
                                                <th id="header_custom" colspan="6">Miscellaneous Items</th>
                                            </tr>
                                            </thead>
                                            <tr>
                                                <td width="4%"></td>
                                                <td width="64%"><strong>Description</strong></td>
                                                <td width="14%"><strong>Part Number</strong></td>
                                                <td width="6%"><strong>Take%</strong></td>
                                                <td width="100%" style="display: none" id="dealer_column"><strong>Dealer
                                                        Price</strong></td>
                                                <td width="6%" class="" id="oldretail_column"><strong>Retail
                                                        Price</strong></td>

                                            </tr>

                                            @foreach($customboatitems as $customboatitem)
                                                <tr class="data-row row1" data-id="{{@$customboatitem->id}}"
                                                    id="specs_{{@$customboatitem->id}}">
                                                    <td class="align-middle" style="text-align: center;">
                                                        <a href="javascript:;" id="edit-miscellaneous-item"
                                                           {{--data-toggle="modal" data-target=""--}}
                                                           data-item-id="{{@$customboatitem->id}}"
                                                           style="margin: 0 auto;display: inline;cursor: pointer"
                                                           title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>&nbsp;&nbsp;&nbsp;
                                                        <a id="delete-custom-item"
                                                           data-item-id="{{@$customboatitem->id}}"
                                                           style="margin: 0 auto;display: inline;color:red;cursor: pointer;"
                                                           title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </td>

                                                    <td class="align-middle description">{{@$customboatitem->description}}</td>
                                                    <td class="align-middle part">{{@$customboatitem->part_number}}</td>
                                                    <td><strong>&nbsp;</strong></td>
                                                    <td style="border: 1px solid #2d2e33;display: none;" class=""
                                                        id="dealer_column">&nbsp;
                                                    </td>
                                                    <td class="align-middle dealer_pricecustom text-right">
                                                        ${{number_format((float)@$customboatitem->price,2,'.',',')}}</td>


                                                </tr>

                                        @endforeach

                                    </table>
                                </div>

                                    <?php
                                }

                                if (($data->mfg_status == 'Drafted' || $data->mfg_status == 'Ordered' || $data->mfg_status == 'Quote')) {
                                    ?>
                                @if($data->status == 0)
                                    <div class="text-center"> <span class="btn black-btn"
                                                                    id="add_custom" style="background-color: #e3872b;">Add Custom</span>
                                    </div>
                                    <br/>
                                    <div class="text-center">
                                        <button formnovalidate type="submit" class="btn green-btn"
                                                name="action" value="later" style="background-color: #e3b52b;">
                                            Save
                                        </button>
                                        <button formnovalidate type="submit" class="btn green-btn"
                                                name="action" value="draft_stay">
                                            Save and Close
                                        </button>
                                        {{-- <button type="submit" class="btn green-btn " name="action" value="save"
                                                 id="saveboat">
                                             Submit
                                         </button>--}}

                                        <a href="{{ route('product-order.quoteindex') }}"
                                           class="btn red-btn"
                                           id="cancel">Cancel</a>
                                    </div>
                                @else
                                    <div class="text-center"> <span class="btn black-btn"
                                                                    id="add_custom" style="background-color: #e3872b;">Add Custom</span>
                                    </div>
                                    <br/>
                                    <div class="text-center">
                                        <button type="submit" class="btn green-btn" name="action" value="stay"
                                                id="" style="color: #e3b52b;">
                                            Save
                                        </button>
                                        <button type="submit" class="btn green-btn" name="action" value="save"
                                                id="saveboat">
                                            Save and Close
                                        </button>
                                        <a href="{{ route('product-order.quoteindex') }}"
                                           class="btn red-btn"
                                           id="cancel">Cancel</a>
                                    </div>
                                @endif

                                <?php } elseif($data->mfg_status != 'Drafted' || $data->mfg_status != 'Ordered' || $data->mfg_status != 'Ordered (A)' || $data->mfg_status != 'PreProduction') { ?>

                                <div class="text-center"> <span class="btn black-btn"
                                                                id="add_custom" style="background-color: #e3872b;">Add Custom</span>
                                </div>
                                <br/>
                                <?php } if ($data->mfg_status == "PreProduction") { ?>


                                <div class="text-center">

                                    {{--                                            <button type="submit" class="btn btn-warning " name="action" value="pre"--}}
                                    {{--                                                    id="">--}}
                                    {{--                                                Save--}}
                                    {{--                                            </button>--}}
                                    <button type="submit" class="btn green-btn" name="action" value="stay" id=""
                                            style="color: #e3b52b;">
                                        Save
                                    </button>
                                    <button type="button" class="btn green-btn " name="actions" value="pre"
                                            id="action2" id="saveboat">
                                        Save and Close
                                    </button>

                                    <a href="{{ route('product-order.quoteindex') }}"
                                       class="btn red-btn"
                                       id="cancel">Cancel</a>
                                </div>
                                @if($data->status == 1)
                                    <input type="hidden" id="action" name="action"/>
                                @endif
                                <?php } ?>


                            </form>


                        </div>

                        <div class="tab-pane fade {{ !empty(old('tab')) && old('tab') == 'generalnotes-tab' ? 'show active' : '' }}"
                             id="generalnotes" role="tabpanel" aria-labelledby="generalnotes-tab">
                            <div id="generalnotes_details" class="col-md-12">
                                <div class="table-responsive">
                                    <div class="">
                                        <span><strong>General Notes</strong></span>
                                        <button  class="btn green-btn btn-main" href="#"
                                                 id="add_general_notes" style="float:right;border: 1px solid #46a546 !important">Add
                                            Note
                                        </button>
                                    </div>
                                    <br>
                                    <table class="table table-on-create" id="generalnotes-table"
                                           style="margin-top: 30px;">
                                        <thead class="thead-dark table-bordered">
                                        <tr class="">
                                            <th width="5%"></th>
                                            <th width="3%">ID</th>
                                            <th width="10%">Date</th>
                                            <th width="20%">From</th>
                                            <th>Note</th>

                                        </tr>
                                        </thead>
                                        <?php $count = 1; ?>

                                        @foreach($generalnotes as $value => $option)
                                            {{--  {{ dump($data[$value]) }}--}}
                                            <tr class="data-row" id="tr_{{$count}}">
                                                    <?php //dd($data); ?>
                                                <td></td>
                                                <td class="c">{{ $count }}</td>
                                                <td style="display: none;"
                                                    class="result_id">{{ $option->id}}</td>
                                                <td class="created_from"><?php echo date('m/d/Y',
                                                        strtotime($option->created_at)); ?></td>
                                                <td class="created_by">{{$option->name}}</td>
                                                <td class="notes_desc">{{$option->notes}}</td>

                                                    <?php $count++; ?>
                                            </tr>
                                        @endforeach

                                    </table>
                                </div>
                            </div>

                            <div class="modal fade" id="addgeneral_notes" tabindex="-1" role="dialog"
                                 aria-labelledby="addgeneral_notes-label"
                                 aria-hidden="true">
                                <div class="modal-dialog modal-sm" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addgeneral_notes-label">Add Note</h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close"><span
                                                    aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body" id="attachment-body-content">
                                            <div class="card text-white bg-dark mb-0">
                                                <!-- desc -->
                                                <div class="form-group">
                                                    <label class="col-form-label"
                                                           for="modal-input-general-id">Note:</label>
                                                    <textarea class="form-control rounded-0"
                                                              name="generalnote-description"
                                                              id="generalnote-description" rows="10"></textarea>
                                                </div><!-- /desc -->

                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn green-btn" id="generalnote-submit"
                                                    data-dismiss="modal">
                                                Submit
                                            </button>
                                            <button type="button" class="btn red-btn"
                                                    data-dismiss="modal">Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div id="jsScroll" class="scroll" onclick="scrollToTop();">
                        <i class="fa fa-angle-up"></i>
                    </div>
                </div>
            </div>

            <!-- Attachment Modal -->
            <div class="modal fade" id="add-new-cutom" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">Add Custom</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="add-form-custom" class="form-horizontal" method="POST" action="">
                            <div class="modal-body" id="attachment-body-content">

                                <div class="card text-white bg-dark mb-0">
                                    <div class="card-body">
                                        <span id="new_error" style="color: red;"></span>
                                        <!-- desc -->
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-desc-new">Description</label>
                                            <input type="text" name="modal-input-desc-new" class="form-control"
                                                   id="modal-input-desc-new" required>
                                        </div>
                                        <!-- /desc -->

                                        <!-- dealer_price -->
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-dealer_price-new">
                                                Price($)</label>
                                            <input type="number" name="modal-input-dealer_price-new"
                                                   class="form-control"
                                                   id="modal-input-dealer_price-new" required>
                                        </div>
                                        <!-- /dealer_price -->
                                        <!-- part_number -->
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-part-number-new">Part
                                                Number</label>
                                            <input type="text" name="modal-input-part-number-new" class="form-control"
                                                   id="modal-input-part-number-new" required>
                                        </div>
                                        <!-- /part_number -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary green-btn" id="add-submit-custom"
                                        data-dismiss="modal" style="border: 1px solid #46a546 !important">Submit
                                </button>
                                <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                            </div>

                        </form>
                    </div>


                </div>
            </div>
            <!-- /Attachment Modal -->
            <div class="modal fade" id="editMiscellaneousModal" tabindex="-1" role="dialog"
                 aria-labelledby="editMiscellaneousModal-label" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editMiscellaneousModal-label">Edit Custom</h5>
                            <button type="button" class="close" aria-label="Close"><span
                                    aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="miscellaneousItems">
                            <div class="modal-body" id="attachment-body-contents">

                                <div class="card text-white bg-dark mb-0">
                                    <div class="card-body">
                                        <span id="new_error" style="color: red;"></span>
                                        <!-- desc -->
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-desc-new">Description</label>
                                            <input type="text" name="modal-input-desc" class="form-control"
                                                   id="modal-input-desc">
                                        </div>
                                        <!-- /desc -->

                                        <!-- dealer_price -->
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-dealer_price-new">
                                                Price($)</label>
                                            <input type="text" name="modal-input-dealer_price"
                                                   class="form-control"
                                                   id="modal-input-dealer_price">
                                        </div>
                                        <!-- /dealer_price -->
                                        <!-- part_number -->
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-part-number-new">Part
                                                Number</label>
                                            <input type="text" name="modal-input-part-number" class="form-control"
                                                   id="modal-input-part-number">
                                        </div>
                                        <!-- /part_number -->
                                    </div>
                                </div>
                                <input type="hidden" name="modal-input-spec-id" class="form-control"
                                       id="modal-input-spec-id"
                                       required>

                            </div>

                            <div class="modal-footer">
                                <button style="border: 1px solid #46a546 !important" type="submit" class="btn green-btn"
                                        id="edit-miscellaneous-submit" data-dismiss="modal">Update
                                </button>
                                <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!--            <div class="modal fade" id="ShowInvoiceSelect" tabindex="-1"
                             aria-labelledby="ShowInvoiceSelect" aria-hidden="true" data-backdrop="static"
                             data-keyboard="false">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Invoice PDF</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">


                                        <div class="form-group">
                                            <label for="name"><strong>Select Options</strong></label>

                                            <select name="selectcurrency" class="form-control" id="selectcurrency"
                                                    multiple="multiple" required>

                                                <option value="">Select</option>
                                                <option value="USD">USD</option>
                                                <option value="AUD">AUD</option>

                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="name"><strong>Select Options</strong></label>

                                            <select name="selectinvoice" class="form-control" id="selectinvoice" required>

                                                <option value="">Select</option>
                                                <option value="SWIFT">SWIFT Code</option>
                                                <option value="BSB">BSB</option>
                                            </select>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn green-btn" id="invoicedcsubmit">Submit
                                            </button>
                                            <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>-->


            <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css"
                  rel="stylesheet">
            @push('scripts')
                <script src="{{ \Illuminate\Support\Facades\URL::asset('js/boat-order-edit.js') }}"></script>
                <script src='https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.5/jquery-ui.min.js'></script>

                <script
                    src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
                <script src='https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.5/jquery-ui.min.js'></script>
                <script>

                    $(document).on('click', "#add_custom", function () {
                        var options = {
                            'backdrop': 'static'
                        };
                        $('#add-new-cutom').modal(options)
                    });

                    $('#selectinvoice').select2({
                        placeholder: "Select",
                        width: "resolve",
                        templateResult: function (data) {
                            return data.text;
                        },
                        sorter: function (data) {
                            return data.sort(function (a, b) {
                                return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                            });
                        }
                    });

                    /*  $(document).on('click', "#invoicepdfshow", function () {
                          var options = {
                              'backdrop': 'static'
                          };
                          $('#ShowInvoiceSelect').modal(options)
                      });*/

                    $(document).on('change', "#dealer_cost", function (){


                        if($("#onlydealer_cost").is(":checked"))
                        {
                            $("#onlydealer_cost").trigger('click');
                            $("#dealer_cost").trigger('click');
                        }
                        var isChecked = $("#dealer_cost").is(":checked");
                        if (isChecked) {

                            var allElements= document.querySelectorAll('[id="dealer_column"]');
                            new_display_value = "table-cell";
                            for(i=0;i<allElements.length;i++){
                                allElements[i].style.display=new_display_value;
                            }

                            var allElements = document.querySelectorAll('[id="olddealer_column"]');

                            for (i = 0; i < allElements.length; i++) {
                                allElements[i].style.display = new_display_value;
                            }

                            $("#dealer_show").css({"display": "block"});

                            $("#pdfdownload").attr("href", "/product-orders/{{$boat->order_id}}/pdfquote?showdealer=1");

                            //Show
                            $('#show_color').css('display', 'block');
                            $('#show_engine').css('display', 'block');
                            $('#show_engine_no').css('display', 'block');
                            $('#show_trailer').css('display', 'block');
                            $('#show_order').css('display', 'block');
                            $('#show_req_ship').css('display', 'block');
                            $('#show_order_date').css('display', 'block');
                            $('#show_planned_pre').css('display', 'block');
                            $('#show_est_build').css('display', 'block');
                            $('#show_est_completion').css('display', 'block');
                            $('#show_boat_cut').css('display', 'block');
                            $('#show_shipment').css('display', 'block');
                            $('#show_arrival').css('display', 'block');
                            $('#show_planned').css('display', 'block');
                        } else {

                            var allElements= document.querySelectorAll('[id="dealer_column"]');
                            new_display_value = "none";
                            for(i=0;i<allElements.length;i++){
                                allElements[i].style.display=new_display_value;
                            }

                            var allElements = document.querySelectorAll('[id="olddealer_column"]');
                            for (i = 0; i < allElements.length; i++) {
                                allElements[i].style.display = new_display_value;
                            }
                            $("#dealer_show").css({"display": "none"});
                            $("#pdfdownload").attr("href", "/product-orders/{{$boat->order_id}}/pdfquote?showdealer=0");

                            //Hide
                            $('#show_color').css('display', 'none');
                            $('#show_engine').css('display', 'none');
                            $('#show_engine_no').css('display', 'none');
                            $('#show_trailer').css('display', 'none');
                            $('#show_order').css('display', 'none');
                            $('#show_req_ship').css('display', 'none');
                            $('#show_order_date').css('display', 'none');
                            $('#show_planned_pre').css('display', 'none');
                            $('#show_est_build').css('display', 'none');
                            $('#show_est_completion').css('display', 'none');
                            $('#show_boat_cut').css('display', 'none');
                            $('#show_shipment').css('display', 'none');
                            $('#show_arrival').css('display', 'none');
                            $('#show_planned').css('display', 'none');
                        }

                    })


                    $(document).on('change', "#onlydealer_cost", function (){

                        if($("#dealer_cost").is(":checked"))
                        {
                            $("#dealer_cost").trigger('click');
                            $("#onlydealer_cost").trigger('click');
                        }
                        var isChecked = $("#onlydealer_cost").is(":checked");
                        if (isChecked) {

                            var allElements= document.querySelectorAll('[id="dealer_column"]');
                            new_display_value = "table-cell";
                            for(i=0;i<allElements.length;i++){
                                allElements[i].style.display=new_display_value;
                            }

                            var allElements= document.querySelectorAll('[id="olddealer_column"]');
                            new_display_value = "table-cell";
                            for(i=0;i<allElements.length;i++){
                                allElements[i].style.display=new_display_value;
                            }


                            var allElements = document.querySelectorAll('[id="oldretail_column"]');
                            new_display_value = "none";
                            for (i = 0; i < allElements.length; i++) {
                                allElements[i].style.display = new_display_value;
                            }

                            $("#dealer_show").css({"display": "block"});
                            $("#retail_show").css({"display": "none"});

                            $("#pdfdownload").attr("href", "/product-orders/{{$boat->order_id}}/pdfquote?showdealer=2");

                            //Show
                            $('#show_color').css('display', 'block');
                            $('#show_engine').css('display', 'block');
                            $('#show_engine_no').css('display', 'block');
                            $('#show_trailer').css('display', 'block');
                            $('#show_order').css('display', 'block');
                            $('#show_req_ship').css('display', 'block');
                            $('#show_order_date').css('display', 'block');
                            $('#show_planned_pre').css('display', 'block');
                            $('#show_est_build').css('display', 'block');
                            $('#show_est_completion').css('display', 'block');
                            $('#show_boat_cut').css('display', 'block');
                            $('#show_shipment').css('display', 'block');
                            $('#show_arrival').css('display', 'block');
                            $('#show_planned').css('display', 'block');
                        } else {

                            var allElements= document.querySelectorAll('[id="dealer_column"]');
                            new_display_value = "none";
                            for(i=0;i<allElements.length;i++){
                                allElements[i].style.display=new_display_value;
                            }

                            var allElements= document.querySelectorAll('[id="olddealer_column"]');
                            new_display_value = "none";
                            for(i=0;i<allElements.length;i++){
                                allElements[i].style.display=new_display_value;
                            }

                            var allElements = document.querySelectorAll('[id="oldretail_column"]');
                            new_display_value = "table-cell";
                            for (i = 0; i < allElements.length; i++) {
                                allElements[i].style.display = new_display_value;
                            }
                            $("#dealer_show").css({"display": "none"});
                            $("#retail_show").css({"display": "block"});

                            $("#pdfdownload").attr("href", "/product-orders/{{$boat->order_id}}/pdfquote?showdealer=0");

                            //Hide
                            $('#show_color').css('display', 'none');
                            $('#show_engine').css('display', 'none');
                            $('#show_engine_no').css('display', 'none');
                            $('#show_trailer').css('display', 'none');
                            $('#show_order').css('display', 'none');
                            $('#show_req_ship').css('display', 'none');
                            $('#show_order_date').css('display', 'none');
                            $('#show_planned_pre').css('display', 'none');
                            $('#show_est_build').css('display', 'none');
                            $('#show_est_completion').css('display', 'none');
                            $('#show_boat_cut').css('display', 'none');
                            $('#show_shipment').css('display', 'none');
                            $('#show_arrival').css('display', 'none');
                            $('#show_planned').css('display', 'none');
                        }

                    })


                </script>
            @endpush
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script>


                $(document).on('click', "#add_general_notes", function () {

                    $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#addgeneral_notes').modal(options);
                });

                $('#addgeneral_notes').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#edit-form").trigger("reset");
                })

                $('#generalnote-submit').on('click', function () {

                    var note_desc = $("#generalnote-description").val();

                    if (note_desc == "") {
                        alert('Please enter description');
                        return false;
                    }

                    $.ajax({
                        url: '/generalnotes/add-new-note',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'order_id' : {{$boat->order_id}},
                            'note_desc': note_desc,
                            'user_id': {{$boat->user_id}},
                            'type':'quote',

                        },
                        success: function (result) {


                            let table_counter = 0;
                            let last_counter = $('#notes-table tr').last().attr('id');
                            if (typeof last_counter === "undefined") {
                                last_counter = "";
                            }
                            if (last_counter !== "") {
                                const myArray = last_counter.split("_");
                                let last = myArray[1];
                                table_counter = parseInt(last) + 1;
                            } else {
                                table_counter = parseInt(table_counter) + 1;
                            }


                            var datespl = result.created_at.split(" ");
                            dteSplit = datespl[0].split("-");
                            yr = dteSplit[0]; //special yr format, take last 2 digits
                            month = dteSplit[1];
                            day = dteSplit[2];

                            finalDate = month + "/" + day + "/" + yr;

                            let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                '<td></td>' +
                                '<td class="c">' + table_counter + '</td>' +
                                '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                                '<td class="created_date">' + finalDate + '</td>' +
                                '<td class="created_by">' + result.name + '</td>' +
                                '<td id="notes_desc" class="notes_desc" data-value="' + result + '">' + result.notes + '</td>' +
                                '</tr>';

                            $("#generalnote-description").val('');
                            $('#generalnotes-table').append(html);



                        }
                    });

                });

                function copyText() {
                    var copyText = document.getElementById("bolnumber");
                    copyText.select();
                    copyText.setSelectionRange(0, 99999);
                    navigator.clipboard.writeText(copyText.value);
                }

                $(document).ready(function () {

                    $(document).on('click', "#invoicepdfshow", function () {
                        /*var options = {
                               'backdrop': 'static'
                           };
                           $('#ShowInvoiceSelect').modal(options)*/

                        $.ajax({
                            url: "{{url('invoice/Getdcpreferences')}}",
                            type: "POST",
                            data: {

                                order_id: {{$boat->order_id}},
                                type: "boat",
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {

                                if(res == "0")
                                {
                                    alert("Please add DC Invoice Preferences");
                                    return false;
                                }

                                var data = res.selectinvoice;
                                var currencyn = res.selectcurrency;
                                var currency = currencyn.toString().split(',');



                                var showexchange = 0;
                                var showcurrency = 1;
                                @if( @$invoice->exchange_rate != "")

                                    showexchange = res.selectexchange;;

                                showcurrency = res.showcurrency;
                                @endif
                                if (data == "SWIFT" && currency.length == 2) {

                                    window.open('/admindashboard/{{$boat->order_id}}/invoicepdf?show=1&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                                } else if (data == "BSB" && currency.length == 2) {

                                    window.open('/admindashboard/{{$boat->order_id}}/invoicepdf?show=2&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                } else if (data == "SWIFT" && (currency[0] == "USD")) {

                                    window.open('/admindashboard/{{$boat->order_id}}/invoicepdf?show=3&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                } else if (data == "BSB" && (currency[0] == "AUD")) {

                                    window.open('/admindashboard/{{$boat->order_id}}/invoicepdf?show=4&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                                } else if (data == "SWIFT" && (currency[0] == "AUD")) {

                                    window.open('/admindashboard/{{$boat->order_id}}/invoicepdf?show=5&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                } else if (data == "BSB" && (currency[0] == "USD")) {

                                    window.open('/admindashboard/{{$boat->order_id}}/invoicepdf?show=6&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                }

                            },
                            error: function (jqXHR, exception) {

                            },
                        });


                    });

                    $('#editschedule').on('click', '#cancel', function (e) {

                        $(location).prop('href', '{{ '/product-orders' }}');
                        e.preventDefault();
                    });

                    var req_freight_service = $('#freight_service').find(":selected").val();
                    if (req_freight_service == '') {
                        //$('#track').attr('href', 'javascript:void(0):;');
                        $('#track').css('pointer-events', 'none');
                        $('#track').css('cursor', 'default');
                    } else {
                        $('#track').css('pointer-events', 'all');
                        $('#track').css('cursor', 'pointer');
                        $('#track').attr('href', req_freight_service);
                    }
                    $('#freight_service').on('change', function () {
                        var req_freight_service = $('#freight_service').find(":selected").val();
                        if (req_freight_service == '') {
                            $('#track').css('pointer-events', 'none');
                            $('#track').css('cursor', 'default');
                        } else {
                            $('#track').css('pointer-events', 'all');
                            $('#track').css('cursor', 'pointer');
                            $('#track').attr('href', req_freight_service);
                        }
                    });


                    $(document).on('click', "#invoicedcsubmit", function (e) {

                        var data = $("#selectinvoice").val();

                        var currency = $("#selectcurrency").val();


                        if (currency == "") {
                            alert('Please select one  option');
                            return false;
                            e.preventDefault();
                        }

                        if (data == "") {
                            alert('Please select one Bank option');
                            return false;
                            e.preventDefault();
                        }

                        if (data == "SWIFT" && currency.length == 2) {

                            window.open('/admindashboard/{{$boat->order_id}}/invoicepdf?show=1', '_blank');
                        } else if (data == "BSB" && currency.length == 2) {

                            window.open('/admindashboard/{{$boat->order_id}}/invoicepdf?show=2', '_blank');

                        } else if (data == "SWIFT" && (currency[0] == "USD")) {

                            window.open('/admindashboard/{{$boat->order_id}}/invoicepdf?show=3', '_blank');

                        } else if (data == "BSB" && (currency[0] == "AUD")) {

                            window.open('/admindashboard/{{$boat->order_id}}/invoicepdf?show=4', '_blank');
                        }


                        // $("#selectinvoice").val('');
                        $('#ShowInvoiceSelect').modal('hide');
                    });

                    $(document).on('click', "#convert_to_invoice", function () {

                        if (confirm("Are you sure you want to Convert Quote ID: {{$data->order_id}} to Order?")) {
                            $.ajax({
                                url: '/productquote/ConvertoInvoice',
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    'order_id': {{$data->order_id}},
                                },
                                success: function (result) {

                                    window.location.href = "/product-orders/quoteindex";
                                }
                            });
                        }

                    });



                    // on modal hide
                    $('#lightbox4').on('hide.bs.modal', function () {
                        $('.image-item-trigger-clicked').removeClass('image-item-trigger-clicked')

                    });

                    $('#check_all').on('click', function () {
                        if ($(this).is(':checked', true)) {
                            $(".checkbox").prop('checked', true);
                        } else {
                            $(".checkbox").prop('checked', false);
                        }
                    });

                    $('.checkbox').on('click', function () {
                        if ($('.checkbox:checked').length == $('.checkbox').length) {
                            $('#check_all').prop('checked', true);
                        } else {
                            $('#check_all').prop('checked', false);
                        }
                    });



                    // on modal hide
                    $('#add-new-cutom').on('hide.bs.modal', function () {
                        $("#add-new-cutom").trigger("reset");
                    })

                    // on modal show
                    $('#add-new-cutom').on('show.bs.modal', function () {

                    });
                    $('#add-form-custom').on('click', '#add-submit-custom', function (event) {
                        //event.preventDefault();

                        var descnew = $('input[name="modal-input-desc-new"]').val();
                        var dealernew = $('input[name="modal-input-dealer_price-new"]').val();
                        var partnew = $('input[name="modal-input-part-number-new"]').val();
                        var order_id = {{$boat->order_id}};

                        //Validation
                        if (descnew == "") {
                            alert('Please enter description');
                            $('#modal-input-desc-new').focus();
                            //$("#new_error").text('Please Enter description');
                            return false;
                        } else if (dealernew.length == '') {
                            alert('Please enter price');
                            $('input[name="modal-input-dealer_price-new"]').focus();
                            return false;
                        } else if (partnew.length == '') {
                            alert('Please enter part number');
                            $('input[name="modal-input-part-number-new"]').focus();
                            return false;
                        } //else {


                        $.ajax({
                            url: "{{route('product-quote.addcustom')}}",
                            type: "POST",
                            data: {
                                descnew: descnew,
                                price: dealernew,
                                partnew: partnew,
                                order_id: order_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Miscellaneous Item added successfully.');
                                $('.boat_custom_items').append(res);
                                location.reload();
                                $('input[name="modal-input-desc-new"]').val('');
                                $('input[name="modal-input-dealer_price-new"]').val('');
                                $('input[name="modal-input-part-number-new"]').val('');
                                event.preventDefault();
                            }
                        });
                        //}
                    })

                    $(document).on('click', "#edit-miscellaneous-item", function () {
                        $(this).addClass('edit-miscellaneous-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                        var options = {
                            'backdrop': 'static'
                        };
                        $('#editMiscellaneousModal').modal(options)
                    })
                    $('#editMiscellaneousModal').on('hide.bs.modal', function () {
                        $('.edit-miscellaneous-item-trigger-clicked').removeClass('edit-miscellaneous-item-trigger-clicked')
                    })

                    $('#editMiscellaneousModal').on('show.bs.modal', function () {
                        var el = $(".edit-miscellaneous-item-trigger-clicked"); // See how its usefull right here?
                        var row = el.closest(".data-row");
                        var model_spec_id = el.data('item-id');

                        var part_desc = row.children(".description").text();
                        var retail_price = row.children(".dealer_pricecustom").text().replace(',', '');

                        let finalPrice = parseFloat(retail_price.replace('$', ''));

                        var part_number = row.children(".part").text();
                        $('#modal-input-desc').val(part_desc);
                        $('#modal-input-dealer_price').val(finalPrice);
                        $("#modal-input-part-number").val(part_number);
                        $("#modal-input-spec-id").val(model_spec_id);


                    });

                    $('#edit-miscellaneous-submit').on('click', function (e) {

                        var el = $(".edit-miscellaneous-item-trigger-clicked"); // See how its usefull right here?
                        var row = el.closest(".data-row");
                        var model_spec_id = el.data('item-id');

                        var part_desc = row.children(".description").text();
                        var retail_price = row.children(".dealer_pricecustom").text().replace(',', '');;
                        let finalPrice = retail_price.replace('$', '');
                        var part_number = row.children(".part").text();
                        //e.preventDefault();
                        var desc = $("#modal-input-desc").val();
                        var dealer = $("#modal-input-dealer_price").val();
                        var part = $("#modal-input-part-number").val();
                        if (desc.length == "") {
                            alert('Please enter description');
                            $('#modal-input-desc').focus();
                            return false;
                        }
                        if (dealer.length == "") {
                            alert('Please enter price');
                            $('#modal-input-dealer_price').focus();
                            return false;
                        }
                        if (part.length == "") {
                            alert('Please enter part number');
                            $('#modal-input-part-number').focus();
                            return false;
                        }
                        var model_option_spec_id = $("#modal-input-spec-id").val();
                        $.ajax({
                            url: "{{url('/product/product-quote/update-miscellaneous-items')}}",
                            type: "POST",
                            data: {
                                model_option_spec_id: model_option_spec_id,
                                desc: desc,
                                dealer: dealer,
                                part: part,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Miscellaneous Item edited successfully.')
                                location.reload();
                                let price = parseInt(res.price)
                                $("#specs_" + model_option_spec_id).html('' +
                                    '<td class="align-middle" style="text-align: center;">' +
                                    '<a id="edit-miscellaneous-item" data-item-id="' + model_option_spec_id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit">' +
                                    '<i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;' +
                                    '<a id="delete-custom-item" data-item-id="' + model_option_spec_id + '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" >' +
                                    '<i class="fas fa-trash"></i></a>' +
                                    '</td>' +
                                    '<td class="align-middle description">' + res.description + '</td>' +
                                    '<td class="align-middle part">' + res.part_number + '</td>' +
                                    '<td width="5%"><strong></strong></td>' +
                                    '<td class="align-middle dealer_pricecustom text-right">$' + price.toFixed(2) + '</td>' +

                                    '');
                                $('#modal-input-desc').val(part_desc);
                                //e.preventDefault();
                            }
                        });

                    });

                    $(document).on('click', "#delete-custom-item", function () {
                        $(this).addClass('delete-item-trigger-clicked');
                        var dl = $(".delete-item-trigger-clicked");
                        var row = dl.closest(".data-row");
                        var boat_item_id = dl.data('item-id');
                        var desc = row.children(".description").text();
                        var item_id = $(this).data('item-id');
                        if (confirm("Are you sure you want to Delete ID: " + item_id + "?")) {
                            $.ajax({
                                url: "{{route('product-quote.deletecustom')}}",
                                type: "POST",
                                data: {
                                    boat_item_id: boat_item_id,
                                    order_id: {{$boat->order_id}},
                                    desc: desc,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {
                                    alert('Miscellaneous Item deleted successfully');
                                    $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                    $('#specs_' + boat_item_id).remove();
                                    //event.preventDefault();
                                }
                            });
                        }
                    })


                    $(document).on('click', '#show-attachment-marketplace', function () {


                        //console.log($(this).data('itemId'));
                        var marketplace_attachment_id = $(this).data('itemId');
                        $.ajax({
                            url: "{{url('marketplace/GetAttachments')}}",
                            type: "POST",
                            data: {
                                marketplace_attachment_id: marketplace_attachment_id,
                                _token: '{{csrf_token()}}',
                            },
                            success: function (res) {

                                window.open(res, '_blank');
                            }
                        });
                    });

                    $(document).on('click', "#default", function () {
                        var marketplace_attachment_id = $(this).data('itemId');
                        event.preventDefault();
                        if (confirm("Are you sure you want to set default Media?")) {
                            $.ajax({
                                url: "{{url('/marketplace/setdefault')}}",
                                type: "POST",
                                data: {
                                    order_id: {{$boat->order_id}},
                                    marketplace_attachment_id: marketplace_attachment_id,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {

                                    location.reload();
                                }
                            });
                        }
                    });

                    /*   $('#sel1').on('change', function () {
                               if($('#sel1').val() != "") {

                                   window.location = "edit#popup1";
                                   return false;
                               }
                       });*/

                    $('#action2').on('click', function (e) {

                        e.preventDefault();
                        if ($('#sel1').val() != "") {

                            window.location = "edit#popup1";


                        } else {

                            var action = $('#action2').val();


                            $("#action").val(action);


                            $("#formboat").submit();
                        }


                    });


                    $('#confdate').on('click', function (e) {

                        e.preventDefault();
                        window.location = "edit#popupconf";


                    });


                    $('#closeok').on('click', function () {
                        var action = $('#action2').val();


                        $("#action").val(action);

                        $("#formboat").submit();
                    });

                    $('#closecancel').on('click', function (e) {

                        $(location).prop('href', '{{ '/product-orders' }}');
                        e.preventDefault();
                        return false;
                    });

                    $('#confdate').on('click', function (e) {

                        e.preventDefault();
                        $('#popupconf').css('display', 'block');
                        window.location = "edit#popupconf";

                    });

                    $('#popupconf').on('click', function (e) {

                        e.preventDefault();
                        $('#popupconf').css('display', 'none');
                        window.location = "";

                    });

                    $('#closeconf').on('click', function (e) {

                        window.location = "";
                        e.preventDefault();
                        return false;
                    });
                    $(document).keydown(function (e) {
                        // ESCAPE key pressed
                        if (e.keyCode == 27) {
                            $('#popupconf').css('display', 'none');
                            window.location = "";
                        }
                    });

                    /* $('#schedule-tab').on('click', function () {


                         $.ajax({
                             url: "{{url('product/GetBoatSchedule')}}",
                            type: "POST",
                            data: {
                                order_id: <?= $data->order_id ?>,
                                _token: '{{csrf_token()}}',
                            },
                            success: function (res) {

                                $('#schedule').html(res);

                            }
                        });
                    });*/


                    // $('#myTab a[href="#{{ old('tab') }}"]').tab('show')


                    // on modal hide
                    $('#add-new-modal').on('hide.bs.modal', function () {

                        $(".new-item-trigger-clicked").removeClass('new-item-trigger-clicked');
                        $("#add-form").trigger("reset");
                    });
                    var required = 0;
                    $('#add-submit').on('click', function (event) {

                        $('form#add-form').find('input').each(function () {
                            if (!$(this).prop('required')) {
                                //  console.log("not required");
                                required = 1;
                            } else {


                                var class_name = $(this).attr("class");


                                const classarray = class_name.split("_");
                                var mainid = classarray[1];
                                var header_text = $('.childheader_' + mainid).text();

                                alert(header_text + " Required");
                                $(this).focus();
                                required = 2;
                                return false;


                                event.preventDefault();

                            }
                        });

                        if (required == 1) {
                            // data_array = $("#add-form").serialize();
                            var data_array = $("#add-form input:checkbox:checked").map(function () {
                                return $(this).val();
                            }).get();
                            var model_option_specification_id = $('#model_option_specification_id').val();
                            var user_percentage = $('#user_percentage').val();
                            var user_retail_percentage = $('#userretailpercentage').val();
                            $.ajax({
                                url: "{{url('product/StoreChildProductquote')}}",
                                type: "POST",
                                data: {
                                    order_id: <?= $data->order_id ?>,
                                    user_id: <?= $data->user_id ?>,
                                    child_product: data_array,
                                    model_option_specification_id: model_option_specification_id,
                                    user_percentage: user_percentage,
                                    user_retail_percentage: user_retail_percentage,
                                    _token: '{{csrf_token()}}',
                                },
                                success: function (res) {

                                    $('#trailer_' + model_option_specification_id).text(res);
                                    alert('Options Added');
                                    $('#add-new-modal').modal('toggle');
                                    //location.reload();
                                    return false;
                                }
                            });

                            return false;

                            event.preventDefault();
                        }
                        return false;
                    });

                    $('#child_product').on("click", "input[class^='check']", function () {

                        var checkid = $(this).attr("class");
                        var classname = "checkoormore_";
                        var atLeast = 'checkAtLeastOne_';
                        var Selectall = 'checkSelectAll_';
                        var Select1or0 = 'checkSelect1or0_';

                        if ($('.' + checkid).is(':checked')) {

                            $('.' + checkid).prop('required', false);

                        } else {
                            $('.' + checkid).prop('required', true);
                        }

                        if (checkid.indexOf(classname) != -1) {
                            //     //no validation for 0 or more selection
                        } else if (checkid.indexOf(Selectall) != -1) {
                            //Must Select All
                            $('.' + checkid).not(this).prop('required', true);

                        } else if (checkid.indexOf(atLeast) != -1) {

                            $('.' + checkid).not(this).prop('required', false);
                        } else if (checkid.indexOf(Select1or0) != -1) {

                            $('.' + checkid).not(this).prop('checked', false);
                            $('.' + checkid).prop('required', false);
                        } else {
                            $('.' + checkid).not(this).prop('checked', false);
                            $('.' + checkid).not(this).prop('required', false);
                            //  alert(checkid);
                        }
                    });



                });
                $(document).on('click', "#add-item-new", function (e) {

                    $(this).addClass('new-item-trigger-clicked');
                    var dl = $(".new-item-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var model_option_specification_id = dl.data('item-id');
                    var class_name = $(this).attr('class');
                    const clas = class_name.split(" ");


                    var checked = ($('#dealer_cost').is(':checked'));

                    var showdealer = '';
                    if (checked == 0) {

                        showdealer = 0;
                    } else {

                        showdealer = 1;
                    }

                    $.ajax({
                        url: "{{url('product/GetChildProductQuote')}}",
                        type: "POST",
                        data: {
                            order_id: <?= $data->order_id ?>,
                            user_id: <?= $data->user_id ?>,
                            boat_name: "<?= $data->mfg ?>",
                            model_option_specification_id: model_option_specification_id,
                            showdealer: showdealer,
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            // alert(JSON.stringify(res))
                            // console.log(res);
                            var options = {
                                'backdrop': 'static'
                            };
                            $(".check_" + clas[0]).attr("checked", false);
                            $(":checkbox[value=" + model_option_specification_id + "]").attr('checked', true);
                            //$("#" + model_option_specification_id).attr("checked", true);
                            $('#child_product').html(res);
                            $('#add-new-modal').modal(options)

                        }
                    });
                    e.preventDefault();

                });


            </script>


            <!-- Attachment Modal -->
            <div class="modal fade" id="add-new-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">Child Product</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="add-form" class="needs-validation" class="form-horizontal" method="POST" action="">
                            <div class="modal-body" id="attachment-body-content">

                                <input type="hidden" id="user_percentage" value="<?=$userpercentage?>">
                                <input type="hidden" name="userretailpercentage" id="userretailpercentage"
                                       value="{{$userretailpercentage}}"/>
                                <table class="table table-bordered table-hover" id="child_product">
                                </table>

                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary" id="add-submit" data-dismiss="modal">
                                    Submit
                                </button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>

                        </form>
                    </div>


                </div>
            </div>


            <div id="lightbox4" class="modal fade" role="dialog" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal-lg modalCenter" role="document">
                    <!--modal-xl modal-lg-->
                    <div class="modal-content">
                        <div class="modal-body">
                            <div id="demoslider" class="carousel slide" data-ride="carousel">


                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
